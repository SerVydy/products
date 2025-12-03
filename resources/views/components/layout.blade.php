<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col h-screen">
    <header class="grid justify-center px-6 py-2 border-b border-b-gray-200">
        <nav class="flex gap-x-4 w-1/6">
            <x-a route="categories">Category</x-a>
            <x-a route="products">Product</x-a>
        </nav>
    </header>
    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer>
        footer
    </footer>

</body>
</html>
