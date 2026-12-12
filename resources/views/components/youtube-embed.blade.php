@props(['youtubeId', 'title' => 'Video Profil SMK N 1 Surakarta'])

@if(preg_match('/^[A-Za-z0-9_-]{11}$/', (string) $youtubeId) === 1)
    <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
        <iframe
            src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
            title="{{ $title }}"
            loading="lazy"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
        ></iframe>
    </div>
@endif
