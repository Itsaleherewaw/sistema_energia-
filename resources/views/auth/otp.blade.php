@extends('auth.layout')
@section('title','Verificación')
@section('sub','Ingresa el código enviado a '.($email ?? 'tu correo'))
@section('content')
@if(session('mail_error'))<div class="err">No se pudo enviar el correo. Revisa MAIL_* en .env y el detalle en storage/logs/laravel.log.</div>@endif
@if(session('dev_code'))<div class="dev">Modo desarrollo: tu código es <b>{{ session('dev_code') }}</b><br>(también está en <code>storage/logs/laravel.log</code>). Configura MAIL_* en <code>.env</code> para recibirlo por correo.</div>@endif
<form method="POST" action="{{ route('otp') }}">@csrf
<label>Código de 6 dígitos</label>
<input class="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="\d{6}" required autofocus>
<button class="btn">Verificar y entrar</button>
</form>
<form method="POST" action="{{ route('otp.resend') }}" class="alt">@csrf
El código vence en 5 minutos. <button class="ln">Reenviar código</button> · <a href="{{ route('login') }}">Volver</a></form>
@endsection
