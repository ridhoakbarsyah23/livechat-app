@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Master Customer

            </h1>

            <p class="text-gray-500 mt-1">

                Sensitive data hidden by default

            </p>

        </div>

        <a href="/workspace"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition">

            Back to Workspace

        </a>

    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 text-sm text-gray-600">

                    <tr>

                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">UUID</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Password</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Cell</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($customers as $c)

                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- PHOTO --}}
                        <td class="px-4 py-3">

                            <img src="{{ $c['picture'] }}"
                                 class="w-10 h-10 rounded-full">

                        </td>

                        {{-- NAME --}}
                        <td class="px-4 py-3 font-medium text-gray-800">

                            {{ $c['name'] }}

                        </td>

                        {{-- EMAIL --}}
                        <td class="px-4 py-3 text-gray-600">

                            {{ $c['email'] }}

                        </td>

                        {{-- UUID --}}
                        <td class="px-4 py-3 text-xs">

                            <div class="flex items-center gap-2">

                                <span id="uuid-{{ $loop->index }}"
                                      class="text-gray-400 select-none">

                                    ************

                                </span>

                                <button
                                    onclick="toggleField('uuid-{{ $loop->index }}', '{{ $c['uuid'] }}', this)"
                                    class="text-gray-500 hover:text-blue-600 transition"
                                >

                                    {{-- EYE ICON --}}
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-5 h-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                        <circle cx="12" cy="12" r="3"/>

                                    </svg>

                                </button>

                            </div>

                        </td>

                        {{-- USERNAME --}}
                        <td class="px-4 py-3 text-gray-700">

                            {{ $c['username'] }}

                        </td>

                        {{-- PASSWORD --}}
                        <td class="px-4 py-3 text-sm">

                            <div class="flex items-center gap-2">

                                <span id="pass-{{ $loop->index }}"
                                      class="text-gray-400 select-none">

                                    ********

                                </span>

                                <button
                                    onclick="toggleField('pass-{{ $loop->index }}', '{{ $c['password'] }}', this)"
                                    class="text-gray-500 hover:text-blue-600 transition"
                                >

                                    {{-- EYE ICON --}}
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-5 h-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                        <circle cx="12" cy="12" r="3"/>

                                    </svg>

                                </button>

                            </div>

                        </td>

                        {{-- PHONE --}}
                        <td class="px-4 py-3 text-gray-600">

                            {{ $c['phone'] }}

                        </td>

                        {{-- CELL --}}
                        <td class="px-4 py-3 text-gray-600">

                            {{ $c['cell'] }}

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="flex justify-center mt-6 gap-2">

        @for($i = 1; $i <= 10; $i++)

            <a href="/master-customers?page={{ $i }}"
               class="px-4 py-2 rounded-xl border transition
               {{ $page == $i ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-100' }}">

                {{ $i }}

            </a>

        @endfor

    </div>

</div>

{{-- SCRIPT --}}
<script>

function toggleField(id, value, btn) {

    const el = document.getElementById(id);

    const isHidden = el.dataset.show !== "true";

    if (isHidden) {

        el.innerHTML = value;
        el.dataset.show = "true";

        // eye-off icon
        btn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8"/>
                <path d="M1 1l22 22"/>

            </svg>
        `;

    } else {

        el.innerHTML = "************";
        el.dataset.show = "false";

        // eye icon
        btn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                <circle cx="12" cy="12" r="3"/>

            </svg>
        `;
    }
}

</script>

@endsection