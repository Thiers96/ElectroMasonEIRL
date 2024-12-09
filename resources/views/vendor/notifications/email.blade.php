@component('mail::message')
# ¡Hola!

Haz clic en el botón de abajo para verificar tu dirección de correo electrónico.

@component('mail::button', ['url' => $actionUrl])
Verificar correo electrónico
@endcomponent

Si no creaste una cuenta, no se requiere realizar ninguna acción adicional.

Gracias,<br>
{{ config('app.name') }}
@endcomponent