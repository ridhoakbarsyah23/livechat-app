@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">

                    Service Desk

                </h1>

                <p class="text-gray-500 mt-1">

                    Welcome back,
                    <span class="font-semibold text-gray-700">

                        {{ session('agent_name') }}

                    </span>

                </p>

            </div>

            <div class="flex flex-wrap gap-3">

                {{-- MASTER CUSTOMER --}}
                <a href="/master-customers"
                    class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-xl transition">

                    Customers

                </a>

            </div>

        </div>

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-5">

                {{ session('success') }}

            </div>
        @endif

        {{-- STATS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">

                <p class="text-sm text-gray-500">
                    Total Queue
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ count($sessions) }}
                </h2>

            </div>

            <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">

                <p class="text-sm text-gray-500">
                    Waiting
                </p>

                <h2 class="text-3xl font-bold text-yellow-500 mt-2">
                    {{ $sessions->where('status', 'waiting')->count() }}
                </h2>

            </div>

            <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100">

                <p class="text-sm text-gray-500">
                    Active Chat
                </p>

                <h2 class="text-3xl font-bold text-green-500 mt-2">
                    {{ $sessions->where('status', 'active')->count() }}
                </h2>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="flex items-center justify-between px-6 py-4 border-b bg-gray-50">

                <div>

                    <h2 class="text-lg font-semibold text-gray-800">
                        Customer Queue
                    </h2>

                    <p class="text-sm text-gray-500">
                        List of incoming customer chats
                    </p>

                </div>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 text-gray-600 text-sm">

                        <tr>

                            <th class="text-left px-6 py-4">Customer</th>
                            <th class="text-left px-6 py-4">Contact</th>
                            <th class="text-left px-6 py-4">Date</th>
                            <th class="text-left px-6 py-4">Status</th>
                            <th class="text-left px-6 py-4">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($sessions as $item)

                            <tr class="border-b hover:bg-gray-50 transition">

                                <td class="px-6 py-4">

                                    <div class="font-semibold text-gray-800">

                                        {{ $item->name }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        #{{ $item->id }}

                                    </div>

                                </td>

                                <td class="px-6 py-4">

                                    <div class="text-gray-700">

                                        {{ $item->email }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        {{ $item->phone }}

                                    </div>

                                </td>

                                <td class="px-6 py-4 text-gray-600 text-sm">

                                    {{ $item->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB

                                </td>

                                <td class="px-6 py-4">

                                    @if ($item->status == 'waiting')
                                        <span class="bg-yellow-100 text-yellow-700 text-sm px-3 py-1 rounded-full">
                                            Waiting
                                        </span>

                                    @elseif($item->status == 'active')
                                        <span class="bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full">
                                            Active
                                        </span>

                                    @else
                                        <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full">
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    <a href="/agent-chat/{{ $item->id }}"
                                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition">

                                        Open Chat

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-16">

                                    <div class="flex flex-col items-center">

                                        <div class="text-5xl mb-4">💬</div>

                                        <h3 class="text-lg font-semibold text-gray-700">
                                            No Customer Queue
                                        </h3>

                                        <p class="text-gray-500 text-sm mt-1">
                                            Waiting for incoming customer chats
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- SOCKET.IO --}}
    <script>
        const socket = io('http://localhost:3000');

        socket.emit('agent-online', {

            id: "{{ session('agent_id') }}",
            name: "{{ session('agent_name') }}"

        });

        console.log('AGENT ONLINE');
    </script>

@endsection