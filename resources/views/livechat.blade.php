@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="grid lg:grid-cols-4 gap-6">

        {{-- SIDEBAR --}}
        <div class="lg:col-span-1">

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 text-white">

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-2xl">

                            👨‍💻

                        </div>

                        <div>

                            <h2 class="font-bold text-xl">

                                Live Support

                            </h2>

                            <p class="text-blue-100 text-sm">

                                Agent Online
                            </p>

                        </div>

                    </div>

                </div>

                {{-- CUSTOMER INFO --}}
                <div class="p-6 space-y-5">

                    <div>

                        <p class="text-sm text-gray-500 mb-1">

                            Customer Name

                        </p>

                        <h3 class="font-bold text-lg text-gray-800">

                            {{ $session->name }}

                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500 mb-1">

                            Email

                        </p>

                        <h3 class="font-semibold text-gray-700">

                            {{ $session->email }}

                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500 mb-1">

                            Phone

                        </p>

                        <h3 class="font-semibold text-gray-700">

                            {{ $session->phone }}

                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500 mb-1">

                            Status

                        </p>

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                            Connected
                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- CHAT --}}
        <div class="lg:col-span-3">

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-gradient-to-r from-indigo-600 to-blue-700 p-5 text-white flex items-center justify-between">

                    <div>

                        <h2 class="text-2xl font-bold">

                            Realtime Live Chat

                        </h2>

                        <p class="text-blue-100 text-sm">

                            Session ID:
                            #{{ $session->id }}

                        </p>

                    </div>

                    <div class="flex items-center gap-2">

                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>

                        <span>

                            Online
                        </span>

                    </div>

                </div>

                {{-- CHAT BODY --}}
                <div id="chatBox"
                     class="h-[550px] overflow-y-auto bg-gray-100 p-6 space-y-4">

                    {{-- SYSTEM --}}
                    <div class="flex justify-center">

                        <div class="bg-blue-100 text-blue-700 px-5 py-3 rounded-full text-sm">

                            You are now connected with service desk

                        </div>

                    </div>

                </div>

                {{-- TYPING --}}
                <div id="typingBox"
                     class="px-6 py-2 text-sm text-gray-500 hidden">

                    Agent is typing...

                </div>

                {{-- INPUT --}}
                <div class="border-t bg-white p-5">

                    <form id="chatForm"
                          class="flex gap-3">

                        <input
                            type="text"
                            id="message"
                            placeholder="Type your message..."
                            class="flex-1 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-200 outline-none"
                            autocomplete="off"
                        >

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-bold transition">

                            Send

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- JQUERY --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- SOCKET.IO --}}
<script src="http://127.0.0.1:3000/socket.io/socket.io.js"></script>

<script>

const socket = io('http://127.0.0.1:3000');

const sessionId = "{{ $session->id }}";

const chatBox =
    document.getElementById('chatBox');

/**
 * CONNECT
 */
socket.on('connect', function(){

    console.log(
        'CONNECTED'
    );

    socket.emit(
        'join-room',
        sessionId
    );
});

/**
 * SEND MESSAGE
 */
$('#chatForm').submit(function(e){

    e.preventDefault();

    let message =
        $('#message').val();

    if(message == ''){

        return;
    }

    /**
     * APPEND OWN
     */
    chatBox.innerHTML +=
    '<div class="flex justify-end mb-3">' +
        '<div class="bg-blue-600 text-white px-5 py-3 rounded-3xl">' +
            message +
        '</div>' +
    '</div>';

    /**
     * SOCKET SEND
     */
    socket.emit('send-message', {

        session_id: sessionId,

        sender: 'customer',

        message: message
    });

    /**
     * CLEAR
     */
    $('#message').val('');

    /**
     * SCROLL
     */
    chatBox.scrollTop =
        chatBox.scrollHeight;
});

/**
 * RECEIVE MESSAGE
 */
socket.on('receive-message', function(data){

    console.log(data);

    /**
     * SKIP OWN
     */
    if(data.sender == 'customer'){

        return;
    }

    /**
     * APPEND
     */
    chatBox.innerHTML +=
    '<div class="flex justify-start mb-3">' +
        '<div class="bg-white px-5 py-3 rounded-3xl shadow">' +
            data.message +
        '</div>' +
    '</div>';

    chatBox.scrollTop =
        chatBox.scrollHeight;
});

</script>

@endsection