# Capturas recomendadas para entregar

1. `http://localhost:8000/register` con widget reCAPTCHA v2 visible.
2. Error de registro sin marcar reCAPTCHA.
3. `http://localhost:8000/login` con CAPTCHA local visible.
4. Error de login con CAPTCHA incorrecto o vacío.
5. `http://localhost:8000/contact` con honeypot oculto y CAPTCHA local visible.
6. Terminal con `php artisan test --filter=CaptchaProtectionTest` en verde.
7. Terminal con `php artisan route:list` mostrando rutas de auth, contacto y captcha.
8. Archivo `.env` mostrando claves ocultas o tapadas, no la secret key completa.
