<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">

    <!-- Vienkāršs sveiciens -->
    <div class="bg-white p-8 rounded-lg shadow-md text-center">

        <h1 class="text-4xl font-bold mb-4">
            Sveiks, {{ auth()->user()->name }}!
        </h1>

        <p class="text-lg text-gray-600">
            Laipni lūdzam Jobs4Student sistēmā.
        </p>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mt-6">
                {{ session('success') }}
            </div>
        @endif

    </div>
</div>

</body>
</html>