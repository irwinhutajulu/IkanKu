<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form id="login-form" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- Hidden fields for GPS -->
        <input type="hidden" name="latitude" id="latitude" value="">
        <input type="hidden" name="longitude" id="longitude" value="">

        <!-- Geo error message -->
        <div id="geo-error" class="mt-3 text-sm text-red-600 hidden" role="alert"></div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button id="login-button" class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Script: require geolocation before submit -->
    <script>
        (function () {
            const form = document.getElementById('login-form');
            const btn = document.getElementById('login-button');
            const geoError = document.getElementById('geo-error');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            function showError(msg) {
                geoError.textContent = msg;
                geoError.classList.remove('hidden');
            }

            form.addEventListener('submit', function (e) {
                // Prevent immediate submit; request geolocation first
                e.preventDefault();
                geoError.classList.add('hidden');

                if (!navigator.geolocation) {
                    showError('Geolocation is not supported by your browser. Login requires location permission.');
                    return;
                }

                // Disable button to avoid double submit
                btn.setAttribute('disabled', 'disabled');

                navigator.geolocation.getCurrentPosition(function (position) {
                    // success: set hidden inputs and submit form
                    latInput.value = position.coords.latitude;
                    lngInput.value = position.coords.longitude;
                    form.submit();
                }, function (err) {
                    // error: show message, re-enable button
                    if (err.code === err.PERMISSION_DENIED) {
                        showError('Izin lokasi ditolak. Login diblokir tanpa izin lokasi.');
                    } else if (err.code === err.TIMEOUT) {
                        showError('Pengambilan lokasi timeout. Coba lagi.');
                    } else {
                        showError('Gagal mengambil lokasi. Coba lagi.');
                    }
                    btn.removeAttribute('disabled');
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            });
        })();
    </script>
</x-guest-layout>
