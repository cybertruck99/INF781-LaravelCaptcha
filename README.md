# INF781-LaravelCaptcha

Proyecto de laboratorio para INF781 - Seguridad de Software. Implementa protección contra bots en Laravel:

- Registro con Google reCAPTCHA v2 checkbox y verificación server-side.
- Login con CAPTCHA local usando `mews/captcha`.
- Contacto público con honeypot + rate limiting + CAPTCHA local.
- Pruebas funcionales con PHPUnit.

## Requisitos

- PHP 8.3 o superior.
- Composer 2.7 o superior.
- Node.js 20 o superior con npm.
- PostgreSQL 15 o superior.
- Extensiones PHP: `gd`, `mbstring`, `pdo_pgsql`, `openssl`, `curl`, `fileinfo`.

## Instalación

```cmd
cd INF781-LaravelCaptcha
copy .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Aplicación:

```txt
http://localhost:8000
```

## Base de datos PostgreSQL

Crear la base de datos antes de migrar:

```cmd
psql -U postgres -c "CREATE DATABASE inf781_captcha;"
```

Configurar `.env` según tu contraseña local:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inf781_captcha
DB_USERNAME=postgres
DB_PASSWORD=admin
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

## reCAPTCHA v2

En `.env` colocar claves reales o de prueba:

```env
RECAPTCHA_SITE_KEY=tu_site_key
RECAPTCHA_SECRET_KEY=tu_secret_key
```

Para desarrollo, registrar los dominios:

```txt
localhost
127.0.0.1
```

Después de cambiar `.env`:

```cmd
php artisan optimize:clear
php artisan serve
```

## Usuario demo

El seeder crea este usuario para probar login:

```txt
Correo: usuario@example.com
Contraseña: password123
```

Ejecutar:

```cmd
php artisan db:seed
```

## Rutas principales

| Ruta | Protección |
|---|---|
| `/register` | Google reCAPTCHA v2 checkbox + verificación server-side |
| `/login` | CAPTCHA local `mews/captcha` |
| `/contact` | Honeypot + `throttle:5,1` + CAPTCHA local |
| `/dashboard` | Ruta autenticada |

## Pruebas

```cmd
php artisan test --filter=CaptchaProtectionTest
```

## Capturas requeridas

Guardar capturas en `public/screenshots/` o pegarlas en el informe:

1. `/register`: widget “No soy un robot”.
![Registro reCAPTCHA](public/screenshots/img2.png)
2. `/register`: error al registrar sin marcar reCAPTCHA.
![Registro reCAPTCHA](public/screenshots/img1.png)
3. `/login`: CAPTCHA local visible.
![Login reCAPTCHA](public/screenshots/img4.png)
4. `/login`: error con CAPTCHA vacío o incorrecto.
![Login reCAPTCHA](public/screenshots/img3.png)
5. `/contact`: formulario con CAPTCHA local.
![Contact reCAPTCHA](public/screenshots/img5.png)
![Contact reCAPTCHA](public/screenshots/img6.png)
6. Terminal con `php artisan test --filter=CaptchaProtectionTest` en verde.
7. `php artisan route:list` mostrando `/register`, `/login`, `/contact` y `/captcha/default`.

## Análisis crítico

### 1. Amenazas mitigadas

El registro protegido con reCAPTCHA reduce creación masiva de cuentas falsas, spam y abuso automatizado. El login con CAPTCHA local reduce fuerza bruta y credential stuffing. El formulario de contacto reduce spam y abuso mediante honeypot, rate limiting y CAPTCHA. La amenaza residual es que CAPTCHA no detiene ataques humanos, granjas de CAPTCHA, phishing, robo de credenciales ni vulnerabilidades internas del sistema.

### 2. reCAPTCHA v2 frente a mews/captcha

reCAPTCHA v2 ofrece mayor seguridad porque usa señales del navegador y verificación externa, pero depende de Google y puede afectar privacidad. `mews/captcha` funciona localmente, no envía datos a terceros y es útil en sistemas internos, pero es menos resistente frente a OCR moderno y tiene menor accesibilidad. Usaría reCAPTCHA en registro público y `mews/captcha` en login o sistemas académicos de bajo riesgo.

### 3. Formas de eludir CAPTCHA

Un CAPTCHA puede eludirse con OCR o modelos de visión artificial. También puede eludirse mediante granjas humanas que resuelven desafíos manualmente. Para reducir estos ataques se debe combinar CAPTCHA con rate limiting, MFA, bloqueo temporal, monitoreo y análisis de comportamiento.

### 4. Privacidad de reCAPTCHA

reCAPTCHA puede recopilar datos como IP, cookies, navegador e interacción del usuario. Esto genera dependencia de Google y posibles cuestionamientos bajo GDPR si no se informa claramente al usuario. Por eso debe mencionarse en la política de privacidad y usarse solo cuando sea necesario.

## Autor

Carlos Manuel Mamani Uño - INF781 Seguridad de Software

## Licencia

MIT

### Nota de compatibilidad CAPTCHA local

El CAPTCHA local usa `mews/captcha` y requiere `intervention/image` en versión 3.x. Si aparece el error `Call to undefined method Intervention\Image\ImageManager::create()`, ejecutar:

```bash
composer require intervention/image:^3.7 -W
php artisan optimize:clear
```

Luego probar `http://localhost:8000/captcha/default`.
