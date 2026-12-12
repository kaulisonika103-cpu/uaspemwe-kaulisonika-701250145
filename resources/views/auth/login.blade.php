@extends('layouts.public')
@section('title', 'Masuk - '.config('app.name'))

@section('body')
<div class="login">
    <div class="box">
        <h1>Masuk</h1>
        <p class="sub">Panel pengelolaan {{ config('app.name') }}</p>
        <form method="post" action="{{ route('login.attempt') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                @error('email')<span class="err">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" required>
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="btn dark" type="submit" style="width:100%">Masuk</button>
        </form>
        <p style="margin-top:1.2rem;text-align:center"><a href="{{ route('home') }}">Kembali ke beranda</a></p>
    </div>
</div>
@endsection
