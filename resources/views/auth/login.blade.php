@extends('auth.layout')
@section('title','Iniciar sesión')
@section('sub','Deja de adivinar. Empieza a optimizar.')
@section('content')
<form method="POST" action="{{ route('login') }}">@csrf
<label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
<label>Contraseña</label><input type="password" name="password" required>
<button class="btn">Continuar</button>
</form>
<p class="alt">Te enviaremos un código de 6 dígitos para verificar tu acceso.<br>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
@endsection
