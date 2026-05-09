@extends('layouts.app')

@section('content')

<div class="min-h-[80vh] flex items-center justify-center bg-gray-50 px-4">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-8 text-white text-center">

            <div class="w-20 h-20 mx-auto bg-white/20 rounded-full flex items-center justify-center text-4xl mb-4 shadow-inner">
                💬
            </div>

            <h1 class="text-3xl md:text-4xl font-bold mb-1">
                Service Desk Queue
            </h1>

            <p class="text-blue-100 text-sm md:text-base">
                We’re connecting you to the next available agent
            </p>

        </div>

        {{-- BODY --}}
        <div class="p-6 md:p-10 space-y-8">

            {{-- CUSTOMER INFO --}}
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 md:p-6">

                <div class="grid sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide">
                            Customer Name
                        </p>
                        <h3 class="font-semibold text-gray-800 text-lg mt-1">
                            {{ $session->name }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide">
                            Email
                        </p>
                        <h3 class="font-semibold text-gray-800 text-lg mt-1 break-all">
                            {{ $session->email }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide">
                            Phone
                        </p>
                        <h3 class="font-semibold text-gray-800 text-lg mt-1">
                            {{ $session->phone }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wide">
                            Status
                        </p>

                        <span class="inline-flex items-center gap-2 mt-1 bg-yellow-100 text-yellow-700 px-4 py-1.5 rounded-full text-sm font-semibold">
                            <span class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                            Waiting for agent
                        </span>
                    </div>

                </div>

            </div>

            {{-- LOADING --}}
            <div class="flex flex-col items-center text-center">

                <div class="relative w-20 h-20 mb-5">
                    <div class="absolute inset-0 border-4 border-blue-100 rounded-full"></div>
                    <div class="absolute inset-0 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                </div>

                <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">
                    Finding an available agent
                </h2>

                <p class="text-gray-500 text-sm md:text-base max-w-md">
                    Please stay on this page. We are connecting you to the best available service desk.
                </p>

            </div>

            {{-- TIMER --}}
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 text-center">

                <p class="text-gray-500 text-sm mb-2">
                    Estimated waiting time
                </p>

                <h1 id="timer" class="text-4xl md:text-5xl font-extrabold text-blue-700 tracking-tight">
                    03:00
                </h1>

                <p class="text-xs text-gray-400 mt-2">
                    Average response may vary depending on queue
                </p>

            </div>

        </div>

    </div>

</div>

<script>

    const socket = io('http://localhost:3000');
    const sessionId = "{{ $session->id }}";

    socket.emit('join-room', sessionId);
    socket.emit('find-agent', { session_id: sessionId });

    let totalSeconds = 180;
    const timerElement = document.getElementById('timer');

    const countdown = setInterval(() => {

        const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
        const seconds = String(totalSeconds % 60).padStart(2, '0');

        timerElement.innerHTML = `${minutes}:${seconds}`;

        totalSeconds--;

        if (totalSeconds < 0) {
            clearInterval(countdown);
            alert('No service desk available');
            window.location.href = '/';
        }

    }, 1000);

    socket.on('agent-found', function (data) {

        if (data.session_id == sessionId) {

            clearInterval(countdown);
            window.location.href = '/livechat/' + sessionId;

        }

    });

</script>

@endsection