<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- أضف ملفات CSS و JS هنا -->
</head>
<body>
    <div class="container">
        @yield('content') <!-- محتوى الصفحات الفرعية مثل dashboard -->
    </div>
</body>
</html>
