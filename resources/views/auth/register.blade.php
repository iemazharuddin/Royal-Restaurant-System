<x-guest-layout>
    <div class="mb-2 text-center">
        <h1 class="text-sm font-bold text-white" style="font-family: 'Playfair Display', serif;"> Create Account </h1>
        <p class="mt-0.5 text-[9px] text-gray-400"> Join Royal Restaurant today</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-2">
            <label for="name" class="mb-0.5 block text-[9px] font-medium text-gray-200">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus autocomplete="name" class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]">

            @error('name')
            <p class="mt-0.5 text-[8px] text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-2">
            <label for="email" class="mb-0.5 block text-[9px] font-medium text-gray-200"> Email Address </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autocomplete="username"class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]">
            @error('email')
            <p class="mt-0.5 text-[8px] text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-2">
            <label for="password" class="mb-0.5 block text-[9px] font-medium text-gray-200"> Password </label>
            <input id="password" type="password" name="password" placeholder="Create password" required  autocomplete="new-password" class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]">

            @error('password')
            <p class="mt-0.5 text-[8px] text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-2">
            <label for="password_confirmation" class="mb-0.5 block text-[9px] font-medium text-gray-200">  Confirm Password </label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm your password" required autocomplete="new-password" class="w-full rounded-lg border border-white/15 bg-[#252525] px-2 py-1.5 text-[10px] text-white outline-none focus:border-[#d4af37]">
        </div>

        <button type="submit" class="mt-0.5 flex min-h-[28px] w-full items-center justify-center rounded-full bg-[#d4af37] px-3 py-1.5 text-[10px] font-bold text-black transition hover:bg-[#f0cf65]">
            <i class="fas fa-user-plus mr-1"></i> Create Account </button>
    </form>

    <div class="mt-2 border-t border-white/10 pt-2 text-center">
        <p class="text-[8px] text-gray-400"> Already have an account?
            <a href="{{ route('login') }}" class="ml-1 font-semibold text-[#e3c253] hover:text-[#ffe3a3]"> Sign In </a>
        </p>
    </div>
</x-guest-layout>