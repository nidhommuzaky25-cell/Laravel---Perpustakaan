<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Library App' }}</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{ $styles ?? '' }}
</head>
<body class="bg-gray-50 font-[Poppins]">
    <x-user.navbar />

    <main>
        {{ $hero ?? '' }}

        <div class="px-4 py-4 md:px-8 md:py-8 lg:px-12">
            {{ $slot }}
        </div>
    </main>

    <x-user.footer />
    {{ $scripts ?? '' }}
</body>
</html>
