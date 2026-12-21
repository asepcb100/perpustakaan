@extends('errors.layout')

@section('title', 'Akses Dilarang')
@section('code', '403')
@section('heading', 'Akses Dilarang')
@section('message', 'Anda tidak memiliki izin untuk membuka halaman ini. Silakan kembali ke beranda atau hubungi petugas perpustakaan jika Anda merasa ini adalah kesalahan.')

@section('actions')
<a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">
    Ke Beranda
</a>
<a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 hover:border-[#2563EB] text-sm font-semibold text-slate-700 hover:text-[#2563EB] transition">
    Masuk sebagai Anggota
</a>
@endsection
