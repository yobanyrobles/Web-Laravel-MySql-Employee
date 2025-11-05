<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite('resources/css/app.css')

</head>
<body>

    <div id="app" class="p-12">

        <div class="flex flex-row">
            <div class="basis-1/2">
                <p class="text-xl font-bold">Control de Empleados</p>
            </div>
            <div class="basis-1/2">

            </div>
        </div>

        <div id="app" class="pt-12">
            @yield('content')
        </div>
       
    </div>

</body>
</html>