@extends('layouts.app')
@section('title', 'Login Sistem Inventaris Lab')
@section('content')
<h1>Login Sistem Inventaris Lab</h1>
<p class="muted">Gunakan akun uji dari seeder: admin@lab.test atau staff@lab.test.</p>
<form method="POST" action="{{ route('login.process') }}">
    @csrf
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}"
        placeholder="admin@lab.test">
    @error('email')
    <div class="alert-error">{{ $message }}</div>
    @enderror
    <label>Password</label>
    <input type="password" name="password" placeholder="password123">
    @error('password')
    <div class="alert-error">{{ $message }}</div>
    @enderror
    <label>
        <input type="checkbox" name="remember" value="1" style="width:auto;"> Ingat saya
    </label>
    <button type="submit">Login</button>
</form>
@endsection