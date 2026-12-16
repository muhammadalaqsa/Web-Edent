@if ($embed = $sample->embedUrl())
    <iframe class="w-full aspect-video" src="{{ $embed }}" loading="lazy" allowfullscreen></iframe>
@else
    <video class="w-full aspect-video bg-black" src="{{ $sample->video_url }}" controls preload="metadata"></video>
@endif
