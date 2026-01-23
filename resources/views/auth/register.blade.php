<x-guest-layout>
    <x-slot name="title">สร้างบัญชีใหม่</x-slot>
    <x-slot name="subtitle">เริ่มต้นการบริหารจัดการอย่างเป็นระบบ</x-slot>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
            <input id="name" class="input-elegant block w-full" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
            <input id="email" class="input-elegant block w-full" type="email" name="email" :value="old('email')"
                required autocomplete="username" placeholder="john@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Password</label>
            <input id="password" class="input-elegant block w-full" type="password" name="password" required
                autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Confirm
                Password</label>
            <input id="password_confirmation" class="input-elegant block w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="btn-elegant">
                Create Account
            </button>
        </div>

        <p class="text-center text-sm font-bold text-gray-400 mt-8">
            มีบัญชีอยู่แล้ว? <a href="{{ route('login') }}"
                class="text-emerald-600 hover:text-emerald-700 no-underline">เข้าสู่ระบบที่นี่</a>
        </p>
    </form>
</x-guest-layout>