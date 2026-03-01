<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Library - @yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <x-admin.navbar />

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <x-admin.sidebar />

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto px-4 py-4 md:px-8 md:py-8">
            @yield('content')
        </main>
    </div>


    @stack('scripts')
</body>

</html>

<script>
    setTimeout(() => {
        const alertElement = document.getElementsByClassName('alert')[0];
        if (alertElement) {
            alertElement.style.display = 'none';
        }
    }, 3000);
</script>