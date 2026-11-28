@extends('layout')
@php($title = ['login' => 'Masuk ke akun', 'forgot' => 'Lupa kata sandi', 'reset' => 'Atur ulang kata sandi'][$mode])
@php($email = old('email', request()->query('email', '')))
@section('title', $title)
@section('content')
<div class="form-card">
    <h1>{{ $title }}</h1>
    <p class="subtle">{{ match($mode) {
        'login' => 'Gunakan email instansi untuk membuka ruang kerja Anda.',
        'forgot' => 'Masukkan email akun Anda untuk menerima tautan pemulihan.',
        'reset' => 'Pilih kata sandi baru dengan minimal 12 karakter.'
    } }}</p>
    @include('master.feedback')
    <form method="post" action="{{ route(['login'=>'login','forgot'=>'password.email','reset'=>'password.update'][$mode]) }}">
        @csrf
        @if($mode === 'reset')<input type="hidden" name="token" value="{{ request()->route('token') }}">@endif
        <label for="email">Email instansi</label>
        <input id="email" type="email" name="email" autocomplete="username" placeholder="nama@instansi.id" required value="{{ is_string($email) ? $email : '' }}">
        @if($mode !== 'forgot')
            <div class="label-row"><label for="password">Kata sandi{{ $mode === 'reset' ? ' baru' : '' }}</label>
                @if($mode === 'login')<a href="{{ route('password.request') }}">Lupa kata sandi?</a>@endif
            </div>
            <div class="password-field"><input id="password" type="password" name="password" autocomplete="{{ $mode === 'login' ? 'current-password' : 'new-password' }}" required>
                <button type="button" hidden data-toggle-password aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi"><x-icon name="eye" /></button>
            </div>
        @endif
        @if($mode === 'reset')
            <label for="confirmation">Konfirmasi kata sandi</label>
            <input id="confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        @endif
        <button class="primary">{{ ['login'=>'Masuk','forgot'=>'Kirim tautan pemulihan','reset'=>'Simpan kata sandi'][$mode] }} <x-icon name="arrow" /></button>
    </form>
    @if($mode !== 'login')<a class="back" href="{{ route('login') }}">← Kembali ke halaman masuk</a>@endif
</div>
@endsection
