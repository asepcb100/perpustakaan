@extends('errors.layout')

@section('title', 'Layanan Tidak Tersedia')
@section('code', '503')
@section('heading', 'Layanan Sedang Tidak Tersedia')
@section('message', 'Sistem sedang dalam pemeliharaan atau mengalami gangguan sementara. Mohon maaf atas ketidaknyamanan ini, silakan coba lagi nanti.')

@section('actions')
<button type="button" onclick="window.location.reload()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">
    Coba Lagi
</button>
<a href="{{ route('home') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 hover:border-[#2563EB] text-sm font-semibold text-slate-700 hover:text-[#2563EB] transition">
    Ke Beranda
</a>
@endsection
