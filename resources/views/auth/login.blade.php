<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-yellow-200 via-yellow-400 to-yellow-600">

        <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8 border border-yellow-300">
            
            <!-- Logo / Judul -->
            <div class="text-center mb-6">
                <h1 class="text-3xl font-extrabold text-yellow-600 tracking-wide">
                    TOKO EMAS
                </h1>
                <p class="text-gray-500 text-sm mt-1">Emas Kuning Berkualitas</p>
                <div class="w-16 h-1 bg-yellow-500 mx-auto mt-3 rounded-full"></div>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-center text-green-600" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-yellow-700 font-semibold"/>
                    <x-text-input 
                        id="email" 
                        class="block mt-1 w-full rounded-lg border-yellow-300 focus:border-yellow-500 focus:ring-yellow-500"
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required autofocus autocomplete="username" 
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-yellow-700 font-semibold"/>

                    <x-text-input 
                        id="password" 
                        class="block mt-1 w-full rounded-lg border-yellow-300 focus:border-yellow-500 focus:ring-yellow-500"
                        type="password"
                        name="password"
                        required autocomplete="current-password" 
                    />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" 
                            class="rounded border-yellow-300 text-yellow-600 shadow-sm focus:ring-yellow-500" 
                            name="remember">
                        <span class="ms-2 text-sm text-gray-600">
                            {{ __('Remember me') }}
                        </span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-yellow-700 hover:text-yellow-900 font-medium" 
                           href="{{ route('password.request') }}">
                            {{ __('Forgot Password?') }}
                        </a>
                    @endif

                    <button type="submit"
                        class="ms-3 px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:scale-105">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="text-center mt-6 text-xs text-gray-400">
                © {{ date('Y') }} Toko Emas - Semua Hak Dilindungi
            </div>
        </div>

    </div>
</x-guest-layout>