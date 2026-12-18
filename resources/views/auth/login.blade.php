<x-authentication-layout>
    <div class="flex items-center justify-center h-16 px-4 sm:px-6 lg:px-8">
        <!-- Logo -->
        <a class="block" href="{{ route('dashboard') }}">

            <img width="120" height="65" src="{{ asset('images/logo2.png') }}" alt="" srcset="">

        </a>
    </div>
    <br>
    <h1 class="text-center text-3x mt-10 text-slate-800 dark:text-slate-100 font-bold mb-6">
        {{ __('BUKU TAMU BBPOM BANJARMASIN') }}
    </h1>

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif
    @if (session()->has('success'))
        @include('components.alert-success')
    @endif
    @if (session()->has('error'))
        @include('components.alert-danger')
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="space-y-4">
            <div>
                <x-jet-label for="email" value="{{ __('Email') }}" />
                <x-jet-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            </div>
            <div x-data="{ show: false }">
                <x-jet-label for="password" value="{{ __('Password') }}" />
                <div class="relative">
                    <x-jet-input id="password" type="password" x-bind:type="show ? 'text' : 'password'"
                        name="password" class="pr-10" required autocomplete="current-password" />
                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                        x-bind:aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                        x-bind:title="show ? 'Sembunyikan password' : 'Tampilkan password'">
                        {{-- mata terbuka --}}
                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{-- mata dicoret --}}
                        <svg x-show="show" style="display:none;" class="w-5 h-5" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <div class="mr-1">
                    {{-- <a class="text-sm underline hover:no-underline" href="{{ route('password.request') }}">
                        {{ __('Forgot Password?') }}
                    </a> --}}
                </div>
            @endif
            <x-jet-button class="ml-3 text-green">
                {{ __('Login') }}
            </x-jet-button>
        </div>
    </form>
    <x-jet-validation-errors class="mt-4" />

</x-authentication-layout>
