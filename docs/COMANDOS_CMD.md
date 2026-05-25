# Comandos CMD para ejecutar el laboratorio

Usar estos comandos en Windows CMD, ajustando la ruta si corresponde.

```cmd
cd C:\Users\manue\INF781
```

Extraer el ZIP desde el explorador de Windows o con:

```cmd
tar -xf INF781-LaravelCaptcha.zip
cd INF781-LaravelCaptcha
```

Preparar entorno:

```cmd
copy .env.example .env
composer install
npm install
php artisan key:generate
```

Crear la base PostgreSQL:

```cmd
psql -U postgres -c "CREATE DATABASE inf781_captcha;"
```

Migrar y compilar assets:

```cmd
php artisan migrate
npm run build
```

Ejecutar pruebas:

```cmd
php artisan test --filter=CaptchaProtectionTest
```

Levantar servidor:

```cmd
php artisan serve
```

Abrir en navegador:

```text
http://localhost:8000
http://localhost:8000/register
http://localhost:8000/login
http://localhost:8000/contact
```
