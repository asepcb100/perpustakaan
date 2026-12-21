@extends('errors.layout')

@section('title', 'Tidak Diizinkan')
@section('code', '401')
@section('heading', 'Akses Memerlukan Login')
@section('message', 'Anda harus masuk terlebih dahulu untuk mengakses halaman ini.')

@section('actions')
    <a href="{{ route('login') }}"
       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#162D4A] text-white text-sm font-semibold shadow-sm transition">
        Masuk Sekarang
    </a>
    <a href="{{ url('/') }}"
       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
        Kembali ke Beranda
    </a>
@endsection