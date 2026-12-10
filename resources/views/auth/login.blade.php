<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-bold text-white sm:text-xl" style="font-family: 'Playfair Display', serif;">Welcome Back</h1>
        <p class="mt-1 text-xs text-gray-400">Sign in to your account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-xs font-medium text-gray-200">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus autocomplete="username" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">
            @error('email')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-xs font-medium text-gray-200">Password</label>
            <div class="auth-password-field">
                <input id="password" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password" class="w-full rounded-xl border border-white/15 bg-[#252525] px-3.5 py-3 text-sm text-white outline-none focus:border-[#d4af37]">
                <button type="button" class="auth-password-toggle" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>

            @error('password')
                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="flex items-center gap-2 text-xs text-gray-300">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-500">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-[#d4af37] px-5 py-3 text-sm font-bold text-black transition hover:bg-[#f0cf65]">
            <i class="fas fa-sign-in-alt"></i>
            <span>Sign In</span>
        </button>
    </form>

    <div class="mt-5 border-t border-white/10 pt-4 text-center">
        <p class="text-xs text-gray-400">Don't have an account?
            <a href="{{ route('register') }}" class="ml-1 font-semibold text-[#e3c253] hover:text-[#ffe3a3]">Create Account</a>
        </p>
    </div>
</x-guest-layout>