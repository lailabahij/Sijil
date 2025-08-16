<section>
    <style>
        section {
            background-color: #ddd;
            border-radius: 12px;
            padding: 2rem;
            max-width: 900px;
            margin: 2rem auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            direction: rtl;
        }

        .profile-wrapper {
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 768px) {
            .profile-wrapper {
                flex-direction: row;
                gap: 2rem;
            }

            @media (min-width: 768px) {
    .profile-wrapper {
        flex-direction: row-reverse; /* ← Change ceci */
        gap: 2rem;
        font-family: ArabsWell !important;
    }

    .profile-image {
        flex: 1;
    }

    .profile-form {
        flex: 2;
        font-size: 15px;
        font-family: ArabsWell !important;
    }
}

        }

        .profile-image img {
            width: 100%;
            border-radius: 12px;
            object-fit: cover;
        }
    /*style de button */
        .btn-primary {
        background-color:  rgb(11, 6, 78); /* Indigo */
        color: #ffffff;
        padding: 0.75rem 1.5rem;
        font-family: ArabsWell !important;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
        background-color: #4338ca; /* Darker indigo */
        transform: translateY(-2px);
    }

    .btn-primary:active {
        background-color: #3730a3;
        transform: scale(0.98);
    }

    .btn-primary:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.5);
    }
    h2 {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1f2937; /* Gris foncé */
    margin-bottom: 0.5rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    text-align: center
}

/* Texte sous le titre */
header p {
    font-size: 1rem;
    color: #4b5563; /* Gris moyen */
    margin-bottom: 1.5rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Label du formulaire */
label {
    display: inline-block;
    font-weight: bold;
    color: #374151; /* Gris sombre */
    margin-bottom: 0.25rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 0.95rem;
}
        /* ... (le reste de tes styles ne change pas) ... */
    </style>

    <div class="profile-wrapper">
        <!-- Partie image -->
        <div class="profile-image">
            <img src="images/mahkama.jpg" alt="صورة الملف الشخصي">
        </div>

        <!-- Partie formulaire -->
        <div class="profile-form">
            <header>
                <h2>{{ __('معلومات الملف الشخصي') }}</h2>
                <p><strong>{{ __("تحديث معلومات الملف الشخصي وعنوان البريد الإلكتروني لحسابك ")}}</strong></p>
            </header>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('patch')

                <div>
                    <x-input-label  for="name" :value="__('الاسم')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div >
                    <strong><x-input-label for="email" :value="__('البريد الإلكتروني')" /></strong>
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div>
                            <p class="text-sm mt-2 text-gray-800">
                                {{ __('Your email address is unverified.') }}

                                <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="btn-primary">حفظ</button>

                    @if (session('status') === 'profile-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">
                            {{ __('Saved.') }}
                        </p>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>
