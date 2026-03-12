<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    @vite('resources/css/app.css')
</head>
<body>
   <h1 class="text-3xl font-bold bg-blue-500">¡Hola Tailwind en Laravel 12!</h1>
    <div class="max-w-4xl px-auto">
        <x-alert>
            <p>This is an alert message.</p>
        </x-alert>

        <x-alert type="warning" title="Advertencia">
            Ten cuidado con esta acción
        </x-alert>

    </div>
</body>
</html>
