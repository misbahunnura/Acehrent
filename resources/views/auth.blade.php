@extends('layouts.app')
@section('title', $mode === 'daftar' ? 'Daftar' : 'Masuk')
@section('content')
<section class="section">
<form method="POST" action="{{ $mode === 'daftar' ? route('register') : route('login') }}" style="max-width:380px;margin:auto;display:grid;gap:12px">
    @csrf
    <h1>{{ $mode === 'daftar' ? 'Daftar akun' : 'Masuk' }}</h1>
    @foreach($errors->all() as $error)<p style="color:#b00020">{{ $error }}</p>@endforeach
    @if($mode === 'daftar')<input name="name" placeholder="Nama" value="{{ old('name') }}" required style="padding:12px">@endif
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required style="padding:12px">
    <input type="password" name="password" placeholder="Password (minimal 8 karakter)" required style="padding:12px">
    @if($mode === 'daftar')<input type="password" name="password_confirmation" placeholder="Ulangi password" required style="padding:12px">@endif
    <button class="button">{{ $mode === 'daftar' ? 'Daftar' : 'Masuk' }}</button>
    @if($mode === 'daftar')<a href="{{ route('login') }}">Sudah punya akun? Masuk</a>
    @else<a href="{{ route('register') }}">Belum punya akun? Daftar</a>@endif
</form>
</section>
@endsection
