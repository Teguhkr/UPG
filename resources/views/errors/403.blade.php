@extends('errors.layout')

@section('code', '403')
@section('code_class', 'err-code--alert')
@section('title', 'Akses Dibatasi')
@section('eyebrow', 'Kesalahan 403 · Akses Dibatasi')
@section('heading', 'Akses Tidak Diizinkan')
@section('mascot_message', 'Halaman ini khusus untuk pengelola yang memiliki kewenangan resmi di UPG KKP.')
@section('description', 'Akun Anda tidak memiliki hak akses untuk membuka halaman atau tindakan ini. Silakan kembali ke beranda portal publik atau hubungi administrator UPG KKP jika Anda memerlukan bantuan.')

@section('secondary_action')
  <a href="{{ url('/profil/hubungi-upg-kkp') }}" class="err-btn err-btn-outline">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
    Hubungi UPG KKP
  </a>
@endsection
