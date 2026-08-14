<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e‑GeRAI Report</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Vite generated CSS (if any) -->
    @if (app()->environment('local'))
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="/report/assets/index.css">
    @endif
</head>
<body>
    <div id="root"></div>
    @if (app()->environment('local'))
        @vite('resources/js/app.tsx')
    @else
        <script type="module" src="/report/assets/index.js"></script>
    @endif
</body>
</html>
