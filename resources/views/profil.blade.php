@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<section class="section" style="max-width:480px;margin:auto">
    <h1>Profil saya</h1>
    @if(session('sukses'))<p style="color:green">{{ session('sukses') }}</p>@endif
    @foreach($errors->all() as $error)<p style="color:#b00020">{{ $error }}</p>@endforeach
    <form method="POST" action="{{ route('profile.update') }}" style="display:grid;gap:14px;background:#fff;border:1px solid #e8e0d4;border-radius:16px;padding:24px">
        @csrf @method('PATCH')
        <label>Nama<input name="name" value="{{ old('name', $user->name) }}" required style="display:block;box-sizing:border-box;width:100%;padding:10px"></label>
        <label>Nomor HP / WhatsApp<input name="phone" value="{{ old('phone', $user->phone) }}" required style="display:block;box-sizing:border-box;width:100%;padding:10px"></label>
        <label>Alamat<textarea name="address" rows="3" required style="display:block;box-sizing:border-box;width:100%;padding:10px">{{ old('address', $user->address) }}</textarea></label>
        <button class="button">Simpan profil</button>
    </form>
    <p><a href="{{ route('rentals.index') }}">Lihat pesanan saya</a></p>
</section>
@endsection
