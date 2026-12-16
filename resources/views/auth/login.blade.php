<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h1 class="font-esoteric text-lg tracking-[0.2em] text-[#c5a455] uppercase">Sign In</h1>
        <div class="w-12 h-px bg-gradient-to-r from-transparent via-[#8b0000] to-transparent mx-auto mt-2"></div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[10px] uppercase tracking-widest text-gray-500 font-esoteric" />
            <x-text-input id="email" class="block mt-1.5 w-full bg-black border-[#1a1a1a] text-gray-300 rounded-none text-sm focus:border-[#8b0000] focus:ring-0 transition-colors placeholder-gray-700" placeholder="you@blackmarch.id" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" class="text-[10px] uppercase tracking-widest text-gray-500 font-esoteric" />
                @if (Route::has('password.request'))
                    <a class="text-[9px] text-gray-600 hover:text-[#c5a455] transition-colors tracking-wider" href="{{ route('password.request') }}">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-1.5 w-full bg-black border-[#1a1a1a] text-gray-300 rounded-none text-sm focus:border-[#8b0000] focus:ring-0 transition-colors placeholder-gray-700"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none group">
            <input id="remember_me" type="checkbox" class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3.5 h-3.5" name="remember">
            <span class="ms-2 text-[10px] uppercase tracking-widest text-gray-600 group-hover:text-gray-400 transition-colors">{{ __('Remember me') }}</span>
        </label>

        <!-- Submit -->
        <button type="submit" class="w-full mt-2 bg-[#8b0000] hover:bg-[#a51515] text-white font-esoteric text-xs uppercase tracking-[0.25em] py-2.5 rounded-sm border border-[#5c0000] hover:shadow-[0_0_20px_rgba(139,0,0,0.4)] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#8b0000]/50">
            Enter the Vault
        </button>
    </form>

    <p class="mt-5 text-center text-[9px] tracking-widest text-gray-700 uppercase font-esoteric">
        Restricted Area — Curators Only
    </p>
</x-guest-layout>
