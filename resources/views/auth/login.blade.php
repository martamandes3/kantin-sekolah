<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kantin SMA Maniamas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#161614',
                        accent: '#5FB5D6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#161614] text-white flex items-center justify-center min-h-screen">
    <div class="w-full max-w-[360px] p-6">
        <h1 class="text-2xl font-bold mb-6 text-center">Masuk ke Kantin</h1>
        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">Login (No HP/Email)</label>
                <input type="text" name="login" class="w-full bg-transparent border border-gray-600 rounded px-3 py-2 focus:border-[#5FB5D6] outline-none" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password" class="w-full bg-transparent border border-gray-600 rounded px-3 py-2 focus:border-[#5FB5D6] outline-none" required>
            </div>
            <button type="submit" class="w-full bg-[#5FB5D6] text-[#161614] font-bold py-2 rounded">Masuk</button>
        </form>
        <p class="text-center mt-4 text-sm text-gray-400">Belum punya akun? <a href="{{ route('register') }}" class="text-[#5FB5D6]">Daftar</a></p>
    </div>
</body>
</html>
