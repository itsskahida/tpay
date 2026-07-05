<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Tera Pay')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Alpine -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body {
            background: #f4f7f6;
            font-family: sans-serif;
        }

        .navbar {
            background: #009688;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .1);
            padding: 1rem;
        }

        .navbar-menu a {
            padding: .5rem 1rem;
            border-radius: .5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            transition: .2s;
        }

        .navbar-menu a:hover {
            background: #00796b;
        }

        .navbar-mobile {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            height: 100%;
            background: #009688;
            transition: .3s;
            z-index: 999;
            padding-top: 6rem;
        }

        .navbar-mobile.open {
            right: 0;
        }

        main {
            margin-top: 6rem;
            padding: 1.5rem;
        }
    </style>

</head>

<body id="appBody" class="hidden">
    <div id="loadingScreen" class="fixed inset-0 flex items-center justify-center bg-white z-50">
        <div class="text-center">
            <div
                class="w-10 h-10 border-4 border-green-500 border-t-transparent rounded-full animate-spin mx-auto mb-3">
            </div>
            <p class="text-gray-600 text-sm">Memuat dashboard...</p>
        </div>
    </div>

    <!-- NAVBAR -->

    <nav class="navbar flex justify-between items-center">

        <div class="flex items-center gap-3">

            <span id="hamburger" class="material-icons cursor-pointer md:hidden">
                menu
            </span>

            <span class="text-xl font-bold">
                Tera Pay PANEL
            </span>

        </div>

        <!-- MENU DESKTOP -->

        <div class="navbar-menu hidden md:flex gap-2">

            <a href="#">
                <span class="material-icons">dashboard</span>
            </a>

            <a href="#">
                <span class="material-icons">payments</span>
            </a>

            <a href="#">
                <span class="material-icons">summarize</span>
            </a>

            <a href="#">
                <span class="material-icons">groups</span>
            </a>

        </div>


        <!-- USER + LOGOUT -->

        <div x-data="{ open: false }" class="relative">

            <button @click="open=!open" class="flex items-center gap-2 bg-gray-800 px-3 py-2 rounded-md text-white">

                <span class="material-icons">
                    account_circle
                </span>

                <span>
                    <span id="userName">Loading...</span>
                </span>

                <span class="material-icons text-sm">
                    expand_more
                </span>

            </button>

            <!-- DROPDOWN -->

            <div x-show="open" @click.outside="open=false" x-transition
                class="absolute right-0 mt-2 w-40 bg-white text-gray-700 shadow-lg rounded-lg overflow-hidden">

                <button onclick="logout()" class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center gap-2">

                    <span class="material-icons text-sm">
                        logout
                    </span>

                    Logout

                </button>

            </div>

        </div>

    </nav>


    <!-- MOBILE MENU -->

    <div id="mobileMenu" class="navbar-mobile overflow-y-auto">

        <div class="flex flex-col gap-2 px-4 text-white">

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-700">

                <span class="material-icons">dashboard</span>

                Dashboard

            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-700">

                <span class="material-icons">payments</span>

                Pembayaran

            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-700">

                <span class="material-icons">summarize</span>

                Laporan

            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-teal-700">

                <span class="material-icons">groups</span>

                Data Siswa

            </a>

            <form method="POST" action="#">
                @csrf

                <button type="submit"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600 w-full text-left">

                    <span class="material-icons">logout</span>

                    Logout

                </button>

            </form>

        </div>

    </div>


    <!-- CONTENT -->

    <main class="max-w-7xl mx-auto">

        @yield('content')

    </main>


    <script>
        const burger = document.getElementById('hamburger')
        const mobile = document.getElementById('mobileMenu')

        burger.onclick = () => {
            mobile.classList.toggle('open')
        }

        async function loadUser() {
            const token = localStorage.getItem('tpay_token');

            if (!token) {
                window.location.href = '/';
                return;
            }

            try {
                const res = await fetch('https://spmb.skahida.my.id/api/auth/me', {
                    headers: {
                        'Authorization': 'Bearer ' + token
                    }
                });

                if (!res.ok) {
                    localStorage.clear();
                    window.location.href = '/';
                    return;
                }

                const json = await res.json();

                if (!json.user) {
                    localStorage.clear();
                    window.location.href = '/';
                    return;
                }

                // ✅ Set nama user
                document.getElementById('userName').innerText = json.user.name;

                // ✅ Tampilkan dashboard
                document.getElementById('appBody').classList.remove('hidden');

                // ✅ Hapus loading
                document.getElementById('loadingScreen').remove();

            } catch (err) {
                console.error(err);
                localStorage.clear();
                window.location.href = '/';
            }
        }

        loadUser();

        async function logout() {
            const token = localStorage.getItem('tpay_token');

            // 🔥 Optional: loading effect
            document.body.classList.add('opacity-50');

            try {
                await fetch('https://spmb.skahida.my.id/api/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
            } catch (err) {
                console.error(err);
            }

            // 🔥 hapus token
            localStorage.clear();

            // 🔥 smooth redirect
            document.body.classList.add('fade-out');

            setTimeout(() => {
                window.location.href = '/';
            }, 400);
        }
    </script>

</body>

</html>
