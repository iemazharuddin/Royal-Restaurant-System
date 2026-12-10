<x-guest-layout>
    <div class="mb-2 text-center">
        <h1 class="text-sm font-bold text-white" style="font-family: 'Playfair Display', serif;"> Welcome Back </h1>
        <p class="mt-0.5 text-[9px] text-gray-400"> Sign in to your account</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-2">
            <label for="email" class="mb-0.5 block text-[9px] font-medium text-gray-200">Email Address </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"required autofocus autocomplete="username"  class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]" >
            @error('email')
                <p class="mt-0.5 text-[8px] text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-2">
            <label for="password" class="mb-0.5 block text-[9px] font-medium text-gray-200"> Password  </label>
            <input id="password"type="password" name="password" placeholder="Enter your password" required autocomplete="current-password"  class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]" >

            @error('password')
                <p class="mt-0.5 text-[8px] text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-2 flex items-center justify-between gap-2">
            <label for="remember_me" class="flex items-center gap-1 text-[8px] text-gray-300">
                <input id="remember_me" type="checkbox" name="remember" class="h-2.5 w-2.5 rounded border-gray-500" >  Remember me </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[8px]"> Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="flex min-h-[28px] w-full items-center justify-center rounded-full bg-[#d4af37] px-3 py-1.5 text-[10px] font-bold text-black transition hover:bg-[#f0cf65]" >
            <i class="fas fa-sign-in-alt mr-1"></i> Sign In </button>
    </form>

    <div class="mt-2 border-t border-white/10 pt-2 text-center">
        <p class="text-[8px] text-gray-400"> Don't have an account?
            <a href="{{ route('register') }}" class="ml-1 font-semibold text-[#e3c253] hover:text-[#ffe3a3]">  Create Account </a>
        </p>
    </div>
</x-guest-layout>