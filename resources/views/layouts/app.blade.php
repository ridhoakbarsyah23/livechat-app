<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Live Chat App</title>

    {{-- TAILWIND --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- SOCKET.IO --}}
    <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>

    {{-- SWEETALERT2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-blue-600 shadow-lg">

        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            {{-- LOGO --}}
            <h1 class="text-2xl font-bold text-white">
                Live Chat App
            </h1>

            {{-- MENU --}}
            <div class="flex items-center gap-6">

                {{-- BELUM LOGIN --}}
                @if(!session('agent_id'))

                    <a href="/" class="text-white hover:text-yellow-300 transition">
                        Register
                    </a>

                    <a href="/login" class="text-white hover:text-yellow-300 transition">
                        Login
                    </a>

                @endif

                {{-- WORKSPACE --}}
                <a href="/workspace" class="text-white hover:text-yellow-300 transition">
                    Workspace
                </a>

                {{-- SUDAH LOGIN --}}
                @if(session('agent_id'))

                    <span class="text-white text-sm">
                        Hi, {{ session('agent_name') }}
                    </span>

                    {{-- LOGOUT BUTTON --}}
                    <button onclick="confirmLogout()"
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">

                        Logout

                    </button>

                @endif

            </div>

        </div>

    </nav>

    {{-- GLOBAL ALERT SUCCESS --}}
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    {{-- GLOBAL ALERT ERROR --}}
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: "{{ session('error') }}",
            timer: 2500,
            showConfirmButton: false
        });
    </script>
    @endif

    {{-- CONTENT --}}
    <div class="p-6">

        @yield('content')

    </div>

    {{-- LOGOUT CONFIRMATION --}}
    <script>

        function confirmLogout() {

            Swal.fire({

                title: 'Are you sure?',
                text: "You will be logged out from system",
                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',

                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel',

                reverseButtons: true,

                allowOutsideClick: false,

                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-5 py-2',
                    cancelButton: 'rounded-xl px-5 py-2'
                }

            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({

                        title: 'Logging out...',
                        text: 'Please wait',
                        timer: 1200,
                        showConfirmButton: false,
                        allowOutsideClick: false,

                        didOpen: () => {
                            Swal.showLoading();
                        }

                    });

                    setTimeout(() => {
                        window.location.href = '/logout';
                    }, 1200);
                }

            });

        }

    </script>

</body>

</html>