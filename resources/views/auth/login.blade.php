<x-guest-layout>
    <x-slot name="title">เข้าสู่ระบบ</x-slot>
    <x-slot name="subtitle">จัดการร้านค้าของคุณด้วยความแม่นยำ</x-slot>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input id="email" class="input-elegant block w-full" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" placeholder="name@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-emerald-600 hover:text-emerald-700 no-underline"
                        href="{{ route('password.request') }}">
                        Forgot?
                    </a>
                @endif
            </div>
            <input id="password" class="input-elegant block w-full" type="password" name="password" required
                autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox"
                class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded" name="remember">
            <label for="remember_me" class="ml-2 block text-sm font-bold text-gray-500">Stay signed in</label>
        </div>

        <div>
            <button type="submit" class="btn-elegant">
                Sign in to System
            </button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-sm font-bold text-gray-400 mt-8">
                ยังไม่มีบัญชี? <a href="{{ route('register') }}"
                    class="text-emerald-600 hover:text-emerald-700 no-underline">สร้างบัญชีใหม่ที่นี่</a>
            </p>
        @endif
    </form>
</x-guest-layout>