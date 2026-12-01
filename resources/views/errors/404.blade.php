@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman Tidak Ditemukan')
@section('eyebrow', 'Kesalahan 404 · Halaman Tidak Ditemukan')
@section('heading', 'Halaman Tidak Tersedia')
@section('mascot_message', 'Maaf, halaman yang Anda tuju tidak ditemukan atau tautannya telah berpindah.')
@section('description', 'Tautan mungkin sudah berubah sejak pembaruan portal UPG KKP. Gunakan kotak pencarian di bawah atau kembali ke beranda untuk menemukan regulasi dan informasi yang Anda cari.')

@section('extra_action')
  <form action="{{ url('/cari') }}" method="GET" class="err-search" role="search">
    <input type="text" name="q" placeholder="Cari artikel, peraturan, atau FAQ..." aria-label="Cari di Portal UPG KKP" required />
    <button type="submit">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35 -4.35"/></svg>
      Cari
    </button>
  </form>
@endsection

@section('secondary_action')
  <a href="{{ url('/profil/hubungi-upg-kkp') }}" class="err-btn err-btn-outline">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14l11 -11"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/></svg>
    Hubungi UPG KKP
  </a>
@endsection
