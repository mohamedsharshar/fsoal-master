@php
    $state = $getState();

    // Extract YouTube video ID from normal or short URLs
    if (
        preg_match(
            '/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
            $state,
            $matches,
        )
    ) {
        $youtubeId = $matches[1];
        $embedUrl = "https://www.youtube.com/embed/{$youtubeId}";
    } else {
        $youtubeId = null;
        $embedUrl = null;
    }
@endphp

@if ($embedUrl)
    <div class="mt-6">
        <div class="bg-black rounded-lg overflow-hidden shadow-lg aspect-video max-w-2xl mx-auto">
            <iframe src="{{ $embedUrl }}" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen class="w-full h-full" style="min-height: 368px;"></iframe>
        </div>
        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Video ID:
            <code class="px-1 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">{{ $youtubeId }}</code>
        </div>
    </div>
@else
    <p class="text-sm text-gray-500 italic text-center mt-4">Invalid or missing YouTube link.</p>
@endif
