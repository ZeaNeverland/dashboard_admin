<!DOCTYPE html>
<html lang="en" translate="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta http-equiv="Content-Language" content="en">
    <meta name="language" content="English">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // Force prevent translation
        if (typeof google !== 'undefined' && google.translate) {
            google.translate.Element = function() {};
        }
    </script>
</head>

<body class="notranslate transition-colors duration-200" translate="no" style="background-color: var(--bg-primary); color: var(--text-primary);">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            @include('components.header')

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>

        <!-- Right Sidebar (Notifications & Contacts) -->
        @include('components.right-sidebar')
    </div>
</body>

</html>
