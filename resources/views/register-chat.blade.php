@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-10">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">

        {{-- HEADER --}}
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">

                💬

            </div>

            <h1 class="text-3xl font-bold text-gray-800">

                Live Chat

            </h1>

            <p class="text-gray-500 mt-2 text-sm">

                Start conversation with our support team

            </p>

        </div>

        {{-- ERROR --}}
        @if(session('error'))

            <div class="bg-red-100 border border-red-200 text-red-600 text-sm p-3 rounded-xl mb-5">

                {{ session('error') }}

            </div>

        @endif

        <form method="POST"
              action="/register-chat"
              class="space-y-4">

            @csrf

            {{-- NAME --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Full Name

                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    required
                >

            </div>

            {{-- EMAIL --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Email

                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="example@gmail.com"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    required
                >

            </div>

            {{-- PHONE --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Phone

                </label>

                <input
                    type="text"
                    name="phone"
                    placeholder="08xxxxxxxxxx"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    required
                >

            </div>

            {{-- PASSWORD --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Password

                </label>

                <div class="relative">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="••••••••"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required
                    >

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600"
                    >

                        {{-- EYE OPEN --}}
                        <svg id="eyeOpen"
                             xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5
                                     c4.478 0 8.268 2.943 9.542 7
                                     -1.274 4.057-5.064 7-9.542 7
                                     -4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>

                        {{-- EYE OFF --}}
                        <svg id="eyeOff"
                             xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 hidden"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 3l18 18"/>
                        </svg>

                    </button>

                </div>

            </div>

            {{-- CAPTCHA --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">

                    Captcha

                </label>

                <div class="flex gap-2 mb-3">

                    <div id="captchaBox"
                         class="flex-1 bg-gray-100 border border-gray-300 rounded-xl py-3 text-center text-xl font-bold tracking-[5px] text-blue-600">
                    </div>

                    <button
                        type="button"
                        onclick="generateCaptcha()"
                        class="px-4 rounded-xl bg-gray-200 hover:bg-gray-300 transition"
                    >
                        ↻
                    </button>

                </div>

                <input
                    type="text"
                    name="captcha"
                    placeholder="Enter captcha"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                    required
                >

            </div>

            {{-- BUTTON --}}
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition"
            >

                Start Chat

            </button>

        </form>

        {{-- LOGIN --}}
        <div class="mt-6 text-center text-sm text-gray-500">

            Agent account?

            <a href="/login"
               class="text-blue-600 font-semibold hover:underline">

                Login

            </a>

        </div>

    </div>

</div>

{{-- SCRIPT --}}
<script>

    function togglePassword() {

        const password = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeOff = document.getElementById('eyeOff');

        if(password.type === 'password') {

            password.type = 'text';

            eyeOpen.classList.add('hidden');
            eyeOff.classList.remove('hidden');

        } else {

            password.type = 'password';

            eyeOpen.classList.remove('hidden');
            eyeOff.classList.add('hidden');
        }
    }

    function generateCaptcha(){

        $.ajax({

            url: '/generate-captcha',

            type: 'GET',

            success: function(response){

                $('#captchaBox').html(
                    response.captcha
                );
            }
        });
    }

    generateCaptcha();

</script>

@endsection