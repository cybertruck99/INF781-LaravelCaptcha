<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INF781 Laravel CAPTCHA</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-100 text-gray-900">
    <main class="max-w-4xl mx-auto p-8">
        <section class="bg-white rounded-xl shadow p-8">
            <h1 class="text-3xl font-bold">INF781 Laravel CAPTCHA</h1>
            <p class="mt-3 text-gray-700">Laboratorio de Seguridad de Software: reCAPTCHA v2 en registro, CAPTCHA local en login y formulario de contacto con honeypot + rate limiting.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a class="px-4 py-2 rounded bg-gray-900 text-white" href="<?php echo e(route('register')); ?>">Registro con reCAPTCHA v2</a>
                <a class="px-4 py-2 rounded bg-indigo-700 text-white" href="<?php echo e(route('login')); ?>">Login con CAPTCHA local</a>
                <a class="px-4 py-2 rounded bg-white border" href="<?php echo e(route('contact.show')); ?>">Contacto protegido</a>
            </div>
        </section>
    </main>
</body>
</html>
<?php /**PATH C:\Users\manue\INF781\INF781-LaravelCaptcha\resources\views/welcome.blade.php ENDPATH**/ ?>