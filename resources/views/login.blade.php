@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-white to-indigo-50 px-4">

    <div class="w-full max-w-md">

        {{-- CARD --}}
        <div class="bg-white/70 backdrop-blur-2xl border border-white/40 shadow-2xl rounded-3xl p-8">

            {{-- HEADER --}}
            <div class="text-center mb-8">

                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-bold text-2xl">A</span>
                </div>

                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">
                    Welcome Back
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Login ke akun agent kamu
                </p>

            </div>

            {{-- ERROR --}}
            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-600 text-sm p-3 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/login" id="loginForm">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-5">
                    <label class="text-sm font-medium text-gray-600">Email</label>

                    <div class="relative mt-2">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            ✉️
                        </span>

                        <input
                            type="email"
                            name="email"
                            placeholder="name@email.com"
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm"
                            required
                        >
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="mb-4">
                    <label class="text-sm font-medium text-gray-600">Password</label>

                    <div class="relative mt-2">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-sm"
                            required
                        >

                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition">

                            👁️

                        </button>

                    </div>
                </div>

                {{-- LINKS --}}
                <div class="flex justify-between items-center text-sm mb-6">

                    <a href="/register-chat" class="text-blue-600 hover:underline font-medium">
                        Daftar sebagai customer
                    </a>

                    <span class="text-gray-400 text-xs">
                        Live Chat System
                    </span>

                </div>

                {{-- BUTTON --}}
                <button
                    type="submit"
                    id="loginBtn"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:opacity-90 text-white font-semibold py-3 rounded-xl transition-all shadow-lg hover:shadow-xl active:scale-[0.98]"
                >
                    Login
                </button>

            </form>

            {{-- FOOTER --}}
            <p class="text-center mt-6 text-xs text-gray-400">
                Akses agent hanya untuk user terotorisasi
            </p>

        </div>

    </div>

</div>

{{-- SCRIPT --}}
<script>

    function togglePassword() {

        const password = document.getElementById('password');

        if (password.type === 'password') {
            password.type = 'text';
        } else {
            password.type = 'password';
        }

    }

    const form = document.getElementById('loginForm');
    const btn = document.getElementById('loginBtn');

    form.addEventListener('submit', function () {
        btn.innerHTML = "Logging in...";
        btn.disabled = true;
        btn.classList.add("opacity-70", "cursor-not-allowed");
    });

</script>

@endsection