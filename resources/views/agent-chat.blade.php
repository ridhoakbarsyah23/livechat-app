@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- HEADER --}}
        <div class="bg-blue-600 text-white p-6">

            <h1 class="text-3xl font-bold">

                Agent Live Chat

            </h1>

            <p class="text-blue-100">

                Customer:
                {{ $session->name }}

            </p>

        </div>

        {{-- CHAT --}}
        <div id="chatBox"
             class="h-[500px] overflow-y-auto bg-gray-100 p-6 space-y-4">

        </div>

        {{-- TYPING --}}
        <div id="typingBox"
             class="px-5 py-2 text-gray-500 hidden">

            Customer typing...

        </div>

        {{-- INPUT --}}
        <div class="border-t p-5">

            <form id="chatForm"
                  class="flex gap-3">

                <input
                    type="text"
                    id="message"
                    class="flex-1 border rounded-2xl px-5 py-4"
                    placeholder="Type message..."
                >

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-8 rounded-2xl">

                    Send

                </button>

            </form>

        </div>

    </div>

</div>

{{-- JQUERY --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- SOCKET.IO --}}
<script src="http://127.0.0.1:3000/socket.io/socket.io.js"></script>

<script>

    /**
     * SOCKET
     */
    const socket =
        io('http://127.0.0.1:3000');

    /**
     * SESSION
     */
    const sessionId =
        "{{ $session->id }}".toString();

    /**
     * CHAT BOX
     */
    const chatBox =
        document.getElementById('chatBox');

    /**
     * CONNECT
     */
    socket.on('connect', () => {

        console.log(
            'AGENT CONNECTED'
        );

        /**
         * JOIN ROOM
         */
        socket.emit(
            'join-room',
            sessionId
        );

        console.log(
            'AGENT JOIN:',
            sessionId
        );
    });

    /**
     * DEBUG ALL EVENT
     */
    socket.onAny((event, data) => {

        console.log(
            'EVENT:',
            event,
            data
        );
    });

    /**
     * SEND MESSAGE
     */
    $('#chatForm').submit(function(e){

        /**
         * PREVENT RELOAD
         */
        e.preventDefault();

        /**
         * MESSAGE
         */
        let message =
            $('#message').val();

        /**
         * EMPTY
         */
        if(message.trim() == ''){

            return;
        }

        /**
         * APPEND OWN MESSAGE
         */
        chatBox.innerHTML += `

            <div class="flex justify-end">

                <div class="bg-blue-600 text-white px-5 py-3 rounded-3xl">

                    ${message}

                </div>

            </div>
        `;

        /**
         * SEND SOCKET
         */
        socket.emit('send-message', {

            session_id: sessionId,

            sender: 'agent',

            message: message
        });

        console.log(
            'SEND:',
            message
        );

        /**
         * CLEAR
         */
        $('#message').val('');

        /**
         * AUTO SCROLL
         */
        chatBox.scrollTop =
            chatBox.scrollHeight;
    });

    /**
     * RECEIVE MESSAGE
     */
    socket.on('receive-message', function(data){

        console.log(
            'RECEIVE:',
            data
        );

        /**
         * ONLY THIS SESSION
         */
        if(
            String(data.session_id)
            !== String(sessionId)
        ){
            return;
        }

        /**
         * SKIP OWN
         */
        if(data.sender === 'agent'){

            return;
        }

        /**
         * APPEND CUSTOMER MESSAGE
         */
        chatBox.innerHTML += `

            <div class="flex justify-start">

                <div class="bg-white px-5 py-3 rounded-3xl shadow">

                    ${data.message}

                </div>

            </div>
        `;

        /**
         * AUTO SCROLL
         */
        chatBox.scrollTop =
            chatBox.scrollHeight;
    });

    /**
     * TYPING
     */
    $('#message').keyup(function(){

        socket.emit('typing', {

            session_id: sessionId
        });
    });

    /**
     * SHOW TYPING
     */
    socket.on('show-typing', function(data){

        if(
            String(data.session_id)
            === String(sessionId)
        ){

            $('#typingBox')
                .removeClass('hidden');

            setTimeout(() => {

                $('#typingBox')
                    .addClass('hidden');

            }, 1000);
        }
    });

</script>

@endsection