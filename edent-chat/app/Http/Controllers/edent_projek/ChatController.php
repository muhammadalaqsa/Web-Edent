<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /** Jumlah pesan belum dibaca untuk user yang login (dipakai badge sidebar). */
    public static function unreadCount(): int
    {
        try {
            foreach (['editor', 'client'] as $g) {
                if (Auth::guard($g)->check()) {
                    return DB::table('message as m')
                        ->join('chat as c', 'm.chat_id', '=', 'c.chat_id')
                        ->where('c.' . $g . '_id', Auth::guard($g)->id())
                        ->where('m.is_read', 0)
                        ->where('m.sender_role', '<>', $g)
                        ->count();
                }
            }
        } catch (\Throwable $e) {
            // kolom sender_role belum dibuat: jangan merusak halaman lain
        }
        return 0;
    }

    private function me(): array
    {
        foreach (['editor', 'client'] as $g) {
            if (Auth::guard($g)->check()) return [$g, (int) Auth::guard($g)->id()];
        }
        abort(403);
    }

    private function ownChat(int $chat, string $role, int $id)
    {
        return DB::table('chat')->where('chat_id', $chat)->where($role . '_id', $id)->first() ?? abort(404);
    }

    private function format($m, string $role): array
    {
        return [
            'id'      => (int) $m->message_id,
            'mine'    => $m->sender_role === $role,
            'content' => $m->content,
            'time'    => Carbon::parse($m->created_at)->format('H:i'),
        ];
    }

    private function markRead(int $chat, string $role): void
    {
        DB::table('message')->where('chat_id', $chat)
            ->where('sender_role', '<>', $role)->where('is_read', 0)->update(['is_read' => 1]);
    }

    /** Daftar percakapan + (opsional) ruang chat yang sedang dibuka. */
    public function index(?int $chat = null)
    {
        [$role, $id] = $this->me();
        $other = $role === 'client' ? 'editor' : 'client';

        $chats = DB::table('chat as c')
            ->join($other . ' as o', 'c.' . $other . '_id', '=', 'o.' . $other . '_id')
            ->where('c.' . $role . '_id', $id)
            ->selectRaw(
                'c.chat_id, o.name,
                 (SELECT m1.content FROM message m1 WHERE m1.chat_id = c.chat_id ORDER BY m1.message_id DESC LIMIT 1) AS last_message,
                 (SELECT COUNT(*) FROM message m2 WHERE m2.chat_id = c.chat_id AND m2.is_read = 0 AND m2.sender_role <> ?) AS unread,
                 COALESCE((SELECT MAX(m3.created_at) FROM message m3 WHERE m3.chat_id = c.chat_id), c.created_at) AS last_at',
                [$role]
            )
            ->orderByDesc('last_at')->get();

        $active = $partner = null;
        $messages = [];

        if ($chat) {
            $active  = $this->ownChat($chat, $role, $id);
            $partner = DB::table($other)->where($other . '_id', $active->{$other . '_id'})->first();
            $this->markRead($chat, $role);
            $messages = DB::table('message')->where('chat_id', $chat)->orderBy('message_id')->get()
                ->map(fn ($m) => $this->format($m, $role))->values();
        }

        return view('chat.index', compact('role', 'other', 'chats', 'active', 'partner', 'messages'));
    }

    /** Pesan baru sejak id tertentu (polling). */
    public function poll(Request $request, int $chat)
    {
        [$role, $id] = $this->me();
        $this->ownChat($chat, $role, $id);

        $rows = DB::table('message')->where('chat_id', $chat)
            ->where('message_id', '>', (int) $request->query('after', 0))
            ->orderBy('message_id')->get();

        $this->markRead($chat, $role);

        return response()->json($rows->map(fn ($m) => $this->format($m, $role))->values());
    }

    public function send(Request $request, int $chat)
    {
        [$role, $id] = $this->me();
        $this->ownChat($chat, $role, $id);

        $data = $request->validate(['content' => 'required|string|max:2000']);

        $mid = DB::table('message')->insertGetId([
            'chat_id'     => $chat,
            'sender_id'   => $id,
            'sender_role' => $role,
            'content'     => trim($data['content']),
            'is_read'     => 0,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        DB::table('chat')->where('chat_id', $chat)->update(['updated_at' => now()]);

        return response()->json($this->format(DB::table('message')->where('message_id', $mid)->first(), $role));
    }

    /** Client memulai (atau melanjutkan) percakapan dengan seorang editor. */
    public function start(int $id)
    {
        DB::table('editor')->where('editor_id', $id)->exists() || abort(404);
        $client = Auth::guard('client')->id();

        $chatId = DB::table('chat')->where('client_id', $client)->where('editor_id', $id)->value('chat_id')
            ?? DB::table('chat')->insertGetId([
                'client_id' => $client, 'editor_id' => $id,
                'created_at' => now(), 'updated_at' => now(),
            ]);

        return redirect()->route('chat.show', $chatId);
    }
}
