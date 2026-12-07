@extends('auth.layout')
@section('title','Registro')
@section('sub','Crea tu cuenta')
@section('content')
<form method="POST" action="{{ route('register') }}">@csrf
<label>Nombre</label><input name="name" value="{{ old('name') }}" required autofocus>
<label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Contraseña (mín. 8 caracteres)</label><input type="password" name="password" required>
<label>Repite la contraseña</label><input type="password" name="password_confirmation" required>
<button class="btn">Crear cuenta</button>
</form>
<p class="alt">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
@endsection
