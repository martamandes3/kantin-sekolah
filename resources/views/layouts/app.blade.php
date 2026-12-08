<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin SMA Maniamas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 min-h-screen">
    <nav class="bg-white shadow-md p-4 sticky top-0 z-50">
        <div class="max-w-md mx-auto flex justify-between items-center">
            <h1 class="font-bold text-lg text-blue-600">Kantin SMA Maniamas</h1>
            @if(session('user'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-red-600">Keluar</button>
                </form>
            @endif
        </div>
    </nav>
    
    <main class="max-w-md mx-auto p-4 pb-20">
        @yield('content')
    </main>
</body>
</html>