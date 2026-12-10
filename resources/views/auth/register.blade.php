<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-bold text-white sm:text-xl" style="font-family: 'Playfair Display', serif;">Create Account</h1>
        <p class="mt-1 text-xs text-gray-400">Join Royal Restaurant today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-xs font-medium text-gray-200">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus autocomplete="name" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">

            @error('name')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-xs font-medium text-gray-200">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autocomplete="username" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">
            @error('email')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-xs font-medium text-gray-200">Password</label>
            <div class="auth-password-field">
                <input id="password" type="password" name="password" placeholder="Create password" required autocomplete="new-password" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">
                <button type="button" class="auth-password-toggle" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>

            @error('password')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-xs font-medium text-gray-200">Confirm Password</label>
            <div class="auth-password-field">
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm your password" required autocomplete="new-password" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">
                <button type="button" class="auth-password-toggle" data-password-toggle aria-controls="password_confirmation" aria-label="Show password" aria-pressed="false">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-[#d4af37] px-5 py-3 text-sm font-bold text-black transition hover:bg-[#f0cf65]">
            <i class="fas fa-user-plus"></i>
            <span>Create Account</span>
        </button>
    </form>

    <div class="mt-5 border-t border-white/10 pt-4 text-center">
        <p class="text-xs text-gray-400">Already have an account?
            <a href="{{ route('login') }}" class="ml-1 font-semibold text-[#e3c253] hover:text-[#ffe3a3]">Sign In</a>
        </p>
    </div>
</x-guest-layout>