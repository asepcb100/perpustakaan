@extends('errors.layout')

@section('title', 'Sesi Berakhir')
@section('code', '419')
@section('heading', 'Sesi Telah Berakhir')
@section('message', 'Halaman ini terlalu lama dibuka atau token keamanan tidak lagi berlaku. Silakan muat ulang halaman lalu coba kembali.')

@section('actions')
<button type="button" onclick="window.location.reload()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
    Muat Ulang
</button>
<a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 hover:border-[#2563EB] text-sm font-semibold text-slate-700 hover:text-[#2563EB] transition">
    Ke Beranda
</a>
@endsection
