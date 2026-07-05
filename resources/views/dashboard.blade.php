@extends('layouts.app')

@section('title', 'Dashboard Tera Pay')

@section('content')

    <!-- HEADER DASHBOARD -->

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Dashboard Keuangan
            </h1>

            <p class="text-sm text-gray-500">
                Sistem pembayaran sekolah Tera Pay
            </p>
        </div>

        <a href="#"
            class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition">

            <span class="material-icons text-sm">
                add
            </span>

            Transaksi Baru

        </a>

    </div>


    <!-- SUMMARY KEUANGAN -->

    <div class="grid md:grid-cols-4 gap-6 mb-10">

        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 text-sm">Pemasukan Hari Ini</span>
                <span class="material-icons text-green-500">payments</span>
            </div>
            <p class="text-2xl font-bold mt-2">Rp 0</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 text-sm">Pemasukan Bulan Ini</span>
                <span class="material-icons text-blue-500">calendar_month</span>
            </div>
            <p class="text-2xl font-bold mt-2">Rp 0</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 text-sm">SPP Belum Lunas</span>
                <span class="material-icons text-red-500">warning</span>
            </div>
            <p class="text-2xl font-bold mt-2">0 Siswa</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="flex items-center justify-between">
                <span class="text-gray-500 text-sm">Transaksi Hari Ini</span>
                <span class="material-icons text-purple-500">receipt_long</span>
            </div>
            <p class="text-2xl font-bold mt-2">0</p>
        </div>

    </div>


    <!-- MENU UTAMA KEUANGAN -->

    <h2 class="text-lg font-semibold text-gray-700 mb-4">
        Menu Keuangan
    </h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">

        <a href="#"
            class="flex flex-col items-center text-center text-green-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-green-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                point_of_sale
            </span>

            <span class="text-lg font-semibold">
                Kasir Pembayaran
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Transaksi pembayaran siswa
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-blue-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-blue-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                payments
            </span>

            <span class="text-lg font-semibold">
                SPP
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Pembayaran bulanan siswa
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-purple-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-purple-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                how_to_reg
            </span>

            <span class="text-lg font-semibold">
                Pendaftaran
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Pembayaran biaya masuk
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-orange-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-orange-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                volunteer_activism
            </span>

            <span class="text-lg font-semibold">
                Infaq & Seragam
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Pembayaran perlengkapan
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-pink-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-pink-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                account_balance_wallet
            </span>

            <span class="text-lg font-semibold">
                Pembayaran Lain
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Ujian, kegiatan, dll
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-indigo-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-indigo-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                history
            </span>

            <span class="text-lg font-semibold">
                Riwayat Transaksi
            </span>

            <p class="text-xs text-gray-500 mt-1">
                History pembayaran
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-teal-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-teal-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                groups
            </span>

            <span class="text-lg font-semibold">
                Data Siswa
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Manajemen siswa
            </p>

        </a>


        <a href="#"
            class="flex flex-col items-center text-center text-red-600 p-6 rounded-lg shadow-lg hover:scale-105 hover:bg-red-50 transition-all">

            <span class="material-icons text-5xl mb-2">
                summarize
            </span>

            <span class="text-lg font-semibold">
                Laporan Keuangan
            </span>

            <p class="text-xs text-gray-500 mt-1">
                Rekap pemasukan
            </p>

        </a>

    </div>

@endsection
