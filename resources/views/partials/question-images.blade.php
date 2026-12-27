{{-- Every picture in public/assets/question-images can be used in a question by its path. --}}
@php
    $dir    = public_path('assets/question-images');
    $images = collect(is_dir($dir) ? scandir($dir) : [])
        ->filter(fn ($file) => preg_match('/\.(png|jpe?g|webp|gif)$/i', $file))
        ->map(fn ($file) => ['path' => 'assets/question-images/'.$file, 'name' => $file, 'size' => filesize($dir.DIRECTORY_SEPARATOR.$file)])
        ->values();
@endphp
<script>NEET.imageFolder = @json($images);</script>
