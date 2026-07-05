<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tera Pay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS -->
    <script src="https://unpkg.com/alpinejs" defer></script>

    <!-- Tambahkan SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: url("/assets/bg/smk.jpeg") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            padding: 10px;
            overflow: hidden;
        }

        /* overlay gelap */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }

        /* scroll hanya di card */
        .card-container {
            max-height: 85vh;
            overflow-y: auto;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(21, 163, 75, 0.6);
            }

            70% {
                transform: scale(1.1);
                box-shadow: 0 0 0 15px rgba(21, 163, 75, 0);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(21, 163, 75, 0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out forwards;
        }

        .animate-fadeOut {
            animation: fadeOut 0.5s ease-in forwards;
        }

        @keyframes fadeUpDown {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            /* gerak naik 10px */
            100% {
                transform: translateY(0);
            }
        }

        .animate-fadeUpDown {
            animation: fadeUpDown 2s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .spinner {
            width: 18px;
            height: 18px;
            border: 2px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        /* fade out lebih lama */
    </style>
</head>

<body>
    <!-- CARD LOGIN -->
    <div
        class="bg-white/90 backdrop-blur-md w-full max-w-sm sm:max-w-md rounded-2xl p-6 sm:p-8 shadow-2xl text-center border border-gray-100 animate-[fadeIn_0.8s_ease-in-out] card-container">

        <!-- LOGO -->
        <img src="/assets/logo/logo.png" class="mx-auto mb-3 w-20 h-20 rounded-full shadow-sm">

        <h1 class="text-2xl sm:text-3xl font-semibold text-gray-800 mb-5">
            Tera Pay
        </h1>

        <!-- FORM -->
        <form id="loginForm" class="space-y-4 text-left">
            @csrf

            <!-- Username -->
            <div class="space-y-1.5">

                <label class="block text-sm font-semibold text-gray-700">
                    Username / NISN
                </label>

                <div class="relative">

                    <span class="material-icons-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        account_circle
                    </span>

                    <input type="text" name="login" id="loginInput" placeholder="Contoh: johndoe / 0058293912"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white
                               pl-10 pr-3 py-2.5 text-sm text-gray-700
                               placeholder:text-gray-400
                               focus:border-green-600 focus:ring-2 focus:ring-green-200
                               transition duration-200">

                </div>

                <p class="text-xs text-gray-500 flex items-center gap-1">
                    <span class="material-icons-outlined text-xs">info</span>
                    Gunakan Username / NISN
                </p>

            </div>


            <!-- PASSWORD -->
            <div x-data="{ show: false }">

                <label class="block text-gray-700 mb-1 font-medium">
                    Password
                </label>

                <div class="relative flex items-center">

                    <span class="material-icons-outlined absolute left-3 text-gray-500">
                        lock
                    </span>

                    <input :type="show ? 'text' : 'password'" name="password" id="passwordInput" placeholder="••••••••"
                        required
                        class="w-full border border-gray-300 focus:border-green-600
                               focus:ring focus:ring-green-200
                               p-2.5 pl-10 pr-10 rounded-lg text-sm outline-none transition">

                    <span @click="show = !show"
                        class="material-icons-outlined absolute right-3 text-gray-500 cursor-pointer">

                        <span x-text="show ? 'visibility_off' : 'visibility'"></span>

                    </span>

                </div>

            </div>


            <!-- BUTTON -->
            <button id="loginButton" type="submit"
                class="w-full bg-[#15a34b] hover:bg-[#0e7a38] text-white py-2.5
           rounded-lg font-semibold shadow-md flex items-center
           justify-center gap-2 transition text-sm sm:text-base">

                <!-- ICON / SPINNER -->
                <span id="loginIcon" class="material-icons-outlined text-white text-base">
                    login
                </span>

                <span id="loginText">Masuk ke Tera Pay</span>

            </button>

        </form>

    </div>


    <!-- FLOATING WHATSAPP -->
    <a href="https://wa.me/6287897315639" target="_blank" title="Hubungi Admin TPay"
        class="fixed bottom-24 sm:bottom-20 right-4 bg-[#15a34b]
               hover:bg-[#0e7a38] text-white w-14 h-14 rounded-full
               flex items-center justify-center text-2xl shadow-lg
               animate-[pulse_2s_infinite]">

        <span class="material-icons-outlined">
            support_agent
        </span>

    </a>


    <!-- FOOTER -->
    <div
        class="fixed bottom-3 w-full text-center text-white text-xs font-medium animate-[fadeInUp_2s_ease-in-out_infinite_alternate]">

        Tera Pay © {{ date('Y') }}
        <span class="mx-1">•</span>
        Website dibuat oleh
        <a href="https://skahida.github.io" target="_blank" class="text-green-200 hover:text-gray-100 font-semibold">

            TeraDev

        </a>

    </div>

    <script>
        // Helper function untuk Swal toast
        function showToast(message, type = 'success', duration = 5000) {
            const icons = {
                success: '✅',
                error: '❌',
                info: 'ℹ️'
            };

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: type,
                title: message,
                showConfirmButton: false,
                timer: duration,
                timerProgressBar: true,
                iconColor: type === 'success' ? '#22c55e' : type === 'error' ? '#ef4444' : '#3b82f6',
                background: '#ffffff',
                color: '#111827',
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
        }

        const form = document.getElementById('loginForm');
        const button = document.getElementById('loginButton');
        const icon = document.getElementById('loginIcon');
        const text = document.getElementById('loginText');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const login = document.getElementById('loginInput').value;
            const password = document.getElementById('passwordInput').value;

            // 🔥 Aktifkan loading
            button.disabled = true;
            button.classList.add('opacity-70', 'cursor-not-allowed');

            icon.classList.remove('material-icons-outlined');
            icon.innerHTML = ''; // kosongkan icon
            icon.classList.add('spinner');

            text.innerText = 'Loading...';

            try {
                const res = await fetch('https://spmb.skahida.my.id/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        username: login,
                        password: password
                    }),
                });

                const json = await res.json();

                if (!res.ok) {
                    showToast(json.message || 'Cek username/password!', 'error', 7000);

                    // ❌ Reset tombol
                    resetButton();
                    return;
                }

                localStorage.setItem('tpay_token', json.token);

                showToast('Mengalihkan ke dashboard...', 'success', 5000);

                setTimeout(() => {
                    window.location.href = '/dashboard';
                }, 5000);

            } catch (err) {
                console.error(err);
                showToast('Tidak bisa terhubung ke server!', 'error', 7000);

                // ❌ Reset tombol
                resetButton();
            }
        });

        // 🔄 function reset
        function resetButton() {
            button.disabled = false;
            button.classList.remove('opacity-70', 'cursor-not-allowed');

            icon.classList.remove('spinner');
            icon.classList.add('material-icons-outlined');
            icon.innerHTML = 'login';

            text.innerText = 'Masuk ke Tera Pay';
        }

        async function checkAuth() {
            const token = localStorage.getItem('tpay_token');

            if (!token) return; // gak ada token, biarin di login

            try {
                const res = await fetch('https://spmb.skahida.my.id/api/auth/me', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                if (res.ok) {
                    // ✅ token valid → langsung ke dashboard
                    window.location.href = '/dashboard';
                } else {
                    // ❌ token invalid → hapus
                    localStorage.removeItem('tpay_token');
                }

            } catch (err) {
                console.error(err);
                localStorage.removeItem('tpay_token');
            }
        }

        checkAuth();
    </script>

</body>

</html>
