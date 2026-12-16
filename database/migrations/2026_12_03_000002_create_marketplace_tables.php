<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editor_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedTinyInteger('delivery_days')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('samples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('editor_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('video_url'); // link YouTube atau URL file .mp4
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('editor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->unsignedBigInteger('price');
            $table->text('brief');
            // pending_payment | paid | in_progress | delivered | completed | cancelled
            $table->string('status', 20)->default('pending_payment')->index();
            $table->string('delivery_url')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('method', 10);            // dana | gopay
            $table->unsignedBigInteger('amount');
            $table->string('status', 10)->default('pending')->index(); // pending | paid | failed
            $table->string('reference')->unique();
            $table->text('payment_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        // 1 baris = 1 pengunjung unik per hari
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_key', 64);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('path')->nullable();
            $table->date('visited_on');
            $table->timestamps();
            $table->unique(['visitor_key', 'visited_on']);
        });
    }

    public function down(): void
    {
        foreach (['visits', 'messages', 'payments', 'orders', 'samples', 'services'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
