# INF781-LaravelCaptcha

Proyecto de laboratorio para **INF781 - Seguridad de Software**. Implementa mecanismos CAPTCHA en Laravel para reducir abuso automatizado en formularios sensibles:

- Registro protegido con **Google reCAPTCHA v2 checkbox** y verificación server-side.
- Login protegido con **mews/captcha** local.
- Contacto público con **honeypot + rate limiting + CAPTCHA local**.
- Pruebas funcionales con PHPUnit para validar rechazos sin CAPTCHA.

## Requisitos

- PHP 8.3 o superior.
- Composer 2.7 o superior.
- Node.js 20 o superior con npm.
- PostgreSQL 15 o superior.
- Extensiones PHP: `gd`, `mbstring`, `pdo_pgsql`, `openssl`, `curl`, `fileinfo`.

## Instalación rápida

```bash
cd INF781-LaravelCaptcha
copy .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

La aplicación quedará disponible en:

```text
http://localhost:8000
```

## Base de datos PostgreSQL

Crear la base de datos antes de ejecutar migraciones:

```bash
psql -U postgres -c "CREATE DATABASE inf781_captcha;"
```

Configuración esperada en `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inf781_captcha
DB_USERNAME=postgres
DB_PASSWORD=admin
SESSION_DRIVER=database
```

## Configuración de Google reCAPTCHA v2

1. Entrar a la consola de administración de Google reCAPTCHA.
2. Crear un sitio con etiqueta `INF781-LaravelCaptcha`.
3. Elegir **reCAPTCHA v2 -> No soy un robot**.
4. Agregar los dominios `localhost` y `127.0.0.1`.
5. Copiar la Site Key y la Secret Key en `.env`.

```env
RECAPTCHA_SITE_KEY=tu_site_key
RECAPTCHA_SECRET_KEY=tu_secret_key
```

## Rutas principales

| Ruta | Protección implementada |
|---|---|
| `/register` | Google reCAPTCHA v2 checkbox + verificación server-side en `App\Rules\Recaptcha` |
| `/login` | Imagen local generada por `mews/captcha` + regla `captcha` |
| `/contact` | Honeypot oculto + `throttle:5,1` + CAPTCHA local |
| `/dashboard` | Ruta autenticada |

## Pruebas

Ejecutar la suite solicitada en la guía:

```bash
php artisan test --filter=CaptchaProtectionTest
```

Pruebas cubiertas:

1. Registro falla si no se envía `g-recaptcha-response`.
2. Login falla si no se envía `captcha`.
3. Contacto con honeypot lleno responde éxito falso y no guarda datos.

## Capturas requeridas para el informe

Guardar las capturas en `public/screenshots/` o incluirlas directamente en el README antes de entregar.

1. `/register`: widget **No soy un robot** visible.
2. `/register`: error al registrar sin marcar reCAPTCHA.
3. `/login`: CAPTCHA local visible con botón **Recargar**.
4. `/login`: error con CAPTCHA vacío o incorrecto.
5. `/contact`: formulario con CAPTCHA local.
6. Terminal con `php artisan test --filter=CaptchaProtectionTest` en verde.
7. `php artisan route:list` mostrando `/register`, `/login`, `/contact` y `/captcha/default`.

## Estructura técnica

```text
app/Rules/Recaptcha.php
app/Http/Requests/Auth/LoginRequest.php
app/Http/Controllers/ContactController.php
resources/views/auth/register.blade.php
resources/views/auth/login.blade.php
resources/views/contact/show.blade.php
routes/web.php
tests/Feature/CaptchaProtectionTest.php
config/services.php
config/captcha.php
```

## Análisis crítico

### 1. Amenazas mitigadas por cada formulario y amenaza residual

En el formulario de registro, el reCAPTCHA v2 mitiga principalmente el registro masivo de cuentas falsas, también conocido como ataques Sybil, además de reducir automatizaciones dirigidas a crear usuarios desechables para spam, scraping autenticado o abuso de recursos internos. Al exigir un token emitido por Google y validado en el servidor mediante `siteverify`, el atacante no puede simplemente omitir el JavaScript o fabricar un campo HTML válido sin superar la verificación externa. Esto no elimina por completo el riesgo, pero eleva el costo por intento y reduce la viabilidad de ataques a gran escala.

En el formulario de login, el CAPTCHA local mitiga fuerza bruta y credential stuffing. Estos ataques prueban muchas combinaciones de credenciales filtradas o generadas automáticamente. El CAPTCHA obliga a resolver un desafío visual antes de autenticar, por lo que cada intento automatizado se vuelve más caro. Además, el mecanismo está combinado con la lógica de rate limiting propia del flujo de autenticación de Laravel, reduciendo todavía más la velocidad de prueba.

En el formulario de contacto, el honeypot filtra bots simples que rellenan todos los campos detectados en el HTML; el `throttle:5,1` reduce envíos masivos por IP; y el CAPTCHA local bloquea scripts básicos de spam. La respuesta aparentemente exitosa cuando se llena el honeypot evita dar retroalimentación útil al atacante.

La amenaza residual es que CAPTCHA no prueba humanidad de forma absoluta. Puede ser resuelto por granjas humanas, servicios de resolución pagados, modelos OCR, IA visual o bots que controlan navegadores reales. Tampoco corrige contraseñas débiles, filtraciones previas, errores de autorización, vulnerabilidades de lógica de negocio ni abuso desde usuarios humanos legítimos. Por eso CAPTCHA debe entenderse como defensa en profundidad, no como control único.

### 2. Comparación entre reCAPTCHA v2 y mews/captcha

En seguridad, reCAPTCHA v2 suele ofrecer una protección más fuerte que un CAPTCHA local clásico porque no solo evalúa la respuesta al desafío, sino también señales del navegador, reputación de IP y comportamiento previo del usuario. Esto dificulta la automatización a escala. Sin embargo, no es infalible: puede ser resuelto por granjas humanas, navegadores automatizados avanzados o servicios de resolución externos. `mews/captcha`, en cambio, genera una imagen local con texto distorsionado y valida la respuesta usando sesión. Su defensa es más limitada porque depende de la dificultad visual del texto, una barrera que puede ser superada por OCR moderno.

En accesibilidad, ambos tienen problemas. reCAPTCHA ofrece alternativas más elaboradas, pero puede bloquear a usuarios con navegadores restringidos, VPNs o privacidad endurecida. El CAPTCHA local suele ser peor para usuarios con baja visión si no existe alternativa de audio. En privacidad, `mews/captcha` es superior porque no envía señales del usuario a terceros. reCAPTCHA introduce dependencia de Google y puede implicar tratamiento de datos técnicos como cookies, IP, huellas de navegador o reputación.

En dependencia externa, `mews/captcha` funciona sin internet y es útil para intranets, entornos académicos, sistemas locales o proyectos con restricciones de soberanía de datos. reCAPTCHA depende de disponibilidad externa, claves válidas, dominios autorizados y conexión con Google. En experiencia de usuario, reCAPTCHA puede ser más cómodo cuando solo pide marcar una casilla, pero también puede presentar desafíos largos. El CAPTCHA local es simple y rápido, aunque más molesto visualmente.

Preferiría reCAPTCHA para registro público expuesto a internet y alto abuso. Preferiría `mews/captcha` para laboratorios, sistemas internos, baja criticidad o escenarios donde privacidad y autonomía pesen más que resistencia frente a bots avanzados.

### 3. Formas de eludir CAPTCHA de imágenes y defensas adicionales

Una primera forma de eludir CAPTCHA de imágenes es usar servicios de resolución humana. El atacante automatiza el envío del desafío a una plataforma donde personas reales resuelven CAPTCHAs por bajo costo. El bot recibe la respuesta y continúa el flujo como si fuera un usuario legítimo. Este método evita la barrera técnica porque transfiere el problema a humanos. Una segunda forma consiste en usar modelos de visión por computadora u OCR. Los CAPTCHA de texto distorsionado son especialmente vulnerables si el ruido visual es simple, si el conjunto de caracteres es pequeño o si el patrón de generación se repite.

También existen bots con navegador real controlado por herramientas como Playwright o Selenium. Estos bots pueden ejecutar JavaScript, conservar cookies, imitar tiempos de interacción y enviar formularios completos. En algunos casos, además, aprovechan sesiones robadas o tokens CAPTCHA resueltos previamente.

Para contrarrestar estas técnicas se deben añadir controles complementarios. El rate limiting limita intentos por IP, usuario, correo o fingerprint, reduciendo la rentabilidad del ataque. MFA es crítico en login porque aunque el atacante supere CAPTCHA y conozca la contraseña, aún necesitará un segundo factor. El análisis de comportamiento puede detectar patrones de escritura, velocidad de envío, navegación anómala o intentos repetidos desde infraestructura sospechosa. También conviene usar listas de bloqueo temporales, detección de credenciales filtradas, bloqueo progresivo, verificación de correo, colas para acciones sensibles y monitoreo de eventos.

La idea central es no confiar en CAPTCHA como defensa total. CAPTCHA debe combinarse con límites de tasa, validación server-side, monitoreo, MFA, protección CSRF, registros de auditoría y alertas. Así, aunque el desafío visual sea resuelto, el atacante todavía enfrenta otras capas independientes.

### 4. Problemas de privacidad introducidos por reCAPTCHA

reCAPTCHA introduce problemas de privacidad porque el formulario deja de depender solo del servidor de la aplicación y pasa a cargar código de Google en el navegador del usuario. Para decidir si una interacción parece humana, el servicio puede considerar señales técnicas como dirección IP, cookies, datos del navegador, reputación del dispositivo, historial de interacción o patrones de comportamiento. Aunque esta información permite mejorar la detección de bots, también implica que un tercero participa en el flujo de autenticación o registro.

Desde una perspectiva de protección de datos, el problema principal es la proporcionalidad. El usuario que solo desea registrarse o enviar un formulario puede terminar comunicándose con infraestructura externa que no controla el responsable del sitio. Esto puede generar cuestionamientos sobre consentimiento, transparencia, transferencia internacional de datos, base legal del tratamiento y minimización. En la Unión Europea, bajo el marco del GDPR, las críticas suelen concentrarse en si el uso de servicios externos de rastreo es realmente necesario para todos los usuarios o si existen alternativas menos invasivas.

Otro problema práctico es que usuarios con bloqueadores de rastreo, navegadores endurecidos, VPNs o redes institucionales pueden sufrir más desafíos o fallos de carga. Esto convierte una decisión de privacidad en una posible penalización de usabilidad. Además, si Google no está disponible o el dominio no está correctamente autorizado, el formulario sensible queda afectado.

Por estas razones, reCAPTCHA debe documentarse claramente en políticas de privacidad y debe usarse solo cuando el riesgo lo justifique. En sistemas de baja criticidad o internos, una alternativa local como `mews/captcha`, un honeypot o un control tipo proof-of-work puede ser más adecuada. La decisión correcta depende del equilibrio entre seguridad, fricción, accesibilidad, dependencia externa y exposición de datos.

## Referencias sugeridas

- von Ahn, L., Blum, M., Hopper, N., Langford, J. (2003). CAPTCHA: Using Hard AI Problems for Security. EUROCRYPT 2003.
- Google Developers. Documentación oficial de reCAPTCHA.
- Mews / mewebstudio. Repositorio `mews/captcha`.
- OWASP. Automated Threats to Web Applications Project.
- Cloudflare. Turnstile and private CAPTCHA alternatives.

## Autor

Carlos Manuel Mamani Uño — INF781 Seguridad de Software.

## Licencia

MIT.
