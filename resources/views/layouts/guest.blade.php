<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — {{ config('app.name', 'Employee Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-800">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-gradient-to-br from-slate-900 via-slate-800 to-blue-950">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
        <p class="mt-6 text-xs text-slate-400 text-center">
            &copy; {{ date('Y') }} Employee Management &middot; Sistem Manajemen Data Pegawai
        </p>
    </div>
</body>
</html> 