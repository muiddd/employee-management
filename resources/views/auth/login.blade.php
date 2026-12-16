<x-guest-layout>
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <!-- Header Brand -->
        <div class="bg-blue-600 px-8 py-6 text-white">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-xl font-bold leading-tight">Employee Management</h1>
                    <p class="text-xs text-blue-100">Sistem Manajemen Data Pegawai</p>
                </div>
            </div>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-slate-800">Masuk ke Akun Anda</h2>
                <p class="text-sm text-slate-500 mt-1">Silakan masukkan email dan kata sandi untuk mengakses dashboard.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@company.com"
                        class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5 px-3.5"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5 px-3.5"
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm rounded-lg shadow-sm transition duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Masuk ke Aplikasi
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>