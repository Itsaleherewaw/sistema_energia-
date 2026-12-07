# Modelo numérico de consumo energético (Laravel 11)

## Instalación
1. `composer create-project laravel/laravel energia`
2. Copia el contenido de esta carpeta sobre `energia/` (acepta sobrescribir `routes/web.php` y `DatabaseSeeder.php`).
3. `cd energia && php artisan migrate --seed`   (Laravel 11 usa SQLite por defecto)
4. `php artisan serve` → http://127.0.0.1:8000

## Estructura
- `app/Services/EnergyModel.php` → función f(x), Bisección y Newton-Raphson
- `app/Http/Controllers/EnergyController.php` → parámetros, guardado y escenarios
- `app/Models/Appliance.php` + migración + seeder (15 equipos del informe)
- `resources/views/energy.blade.php` → interfaz

## Login con OTP
- Registro en `/registro`; luego `/login` (correo + contraseña) → código de 6 dígitos → dashboard.
- El código vence en 5 min, máx. 5 intentos, reenvío cada 30 s. Se guarda hasheado en la caché (no requiere migraciones nuevas).
- Con `MAIL_MAILER=log` (por defecto) y `APP_ENV=local`, el código se muestra en pantalla y en `storage/logs/laravel.log`.
- Para enviarlo por correo real, edita `.env` (ejemplo Mailtrap/Gmail SMTP):
  `MAIL_MAILER=smtp`, `MAIL_HOST=...`, `MAIL_PORT=587`, `MAIL_USERNAME=...`, `MAIL_PASSWORD=...`, `MAIL_FROM_ADDRESS=...`

## Enviar el OTP por Gmail
1. Activa la verificación en 2 pasos en tu cuenta Google y crea una "Contraseña de aplicación" (16 caracteres).
2. En `.env`:
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=tucorreo@gmail.com
   MAIL_PASSWORD=la_contraseña_de_aplicación_sin_espacios
   MAIL_FROM_ADDRESS="tucorreo@gmail.com"
   MAIL_FROM_NAME="EnergíaHogar"
3. `php artisan config:clear` y reinicia `php artisan serve`.
