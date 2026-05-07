<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Borrower') — Playventory</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="bg-gray-50">

    <div class="flex h-screen overflow-hidden">
        
        @include('layouts.borrower.sidebar')

        <main class="flex-1 overflow-y-auto">
            @include('layouts.borrower.header')
            @yield('content')
        </main>
    </div>

</body>
</html>