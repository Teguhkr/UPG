@extends('errors.layout')

@section('code', '500')
@section('code_class', 'err-code--alert')
@section('title', 'Gangguan Server Sementara')
@section('eyebrow', 'Kesalahan 500 · Gangguan Sistem')
@section('heading', 'Terjadi Gangguan Sementara')
@section('mascot_message', 'Mohon maaf, server sedang mengalami kendala teknis. Silakan coba muat ulang beberapa saat lagi.')
@section('description', 'Permintaan Anda belum dapat diproses saat ini. Anda dapat memuat ulang halaman atau kembali ke beranda portal UPG KKP.')

@section('secondary_action')
  <button type="button" onclick="window.location.reload()" class="err-btn err-btn-outline">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
    Muat Ulang Halaman
  </button>
@endsection
