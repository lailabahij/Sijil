<x-guest-layout>
    <style>
        body {
            background-color:  rgb(11, 6, 78); /* Bordeaux foncé */
            font-family: ArabsWell !important;
            color: #fff;
        }

        .form-title {
            text-align: center;
            color: black;
            font-size: 2.5rem;
            margin: 2rem 0 1rem;
            font-weight: bold;
        }

        form {
            background-color: #ddd; /* Fond blanc */
            padding: 3rem;
            border-radius: 12px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); /* Ombre plus accentuée */
            transition: all 0.3s ease;
        }

        form:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25); /* Ombre plus accentuée au survol */
        }

        label {
    color: black;
    font-size: 50%; /* Taille de police ajustée */
    font-weight: bold; /* Ajout du gras */
    margin-bottom: 0.5rem;
    display: block;
    text-align: center; /* Centrer le texte du label */
}



        .text-sm {
            font-size: 0.875rem;
            color: #666;
        }

        .text-gray-600 {
            color: #555 !important;
        }

        .hover\:text-gray-900:hover {
            color: #000 !important;
        }

        .x-primary-button {
            background-color:  rgb(11, 6, 78); /* Rouge foncé sérieux */
            color: white;
            border-radius: 8px;
            padding: 12px 25px;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .x-primary-button:hover {
            background-color: #a80000;
            transform: scale(1.05);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        input, textarea {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            width: 100%;
            font-size: 1rem;
            background-color: #666;
            transition: border 0.3s ease, background-color 0.3s ease;
            margin-bottom: 1rem;
        }

        input:focus, textarea:focus {
            outline: none;
            border: 1px solid #8B0000;
            background-color: #fff;
        }

        .input-error {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .custom-button {
            background-color:  #10283e; /* vert élégant */
            color: white;
            padding: 12px 20px;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .custom-button:hover {
            background-color:#ca9709 /* vert plus foncé */
            transform: scale(1.05);
        }

        .custom-button:focus {
            outline: none;
            box-shadow: 0 0 0 4px #ca9709;
        }

    </style>

    <p style="text-align: center; font-size: medium; display: flex; justify-content: center; align-items: center; gap: 10px;">
        <span class="form-title">نظام تسجيل الرسائل <i class="fas fa-crosshairs fa-lg"></i></span>
        <img src="images/auction.png" alt="" width="30px" height="30px">
    </p>



    <hr>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('اسم المستخدم')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 input-error" />
        </div>

        <!-- Password -->
        <div class="mt-4 ">
            <x-input-label for="password" :value="__('الرقم السري ')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 input-error" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('تذكرني') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __(' ?هل نسيت كلمة السر ') }}
                </a>
            @endif

            <x-primary-button class="ms-3 custom-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24" style="margin-left: 8px;">
                    <path d="M10 17l5-5-5-5v10z"/>
                </svg>

                {{ __('تسجيل الدخول') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
