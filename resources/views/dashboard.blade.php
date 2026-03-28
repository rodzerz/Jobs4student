<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darbības panelis</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8 space-y-8">

    <!-- Sveiciens -->
    <div class="bg-white p-8 rounded-lg shadow-md text-center">
        <h1 class="text-4xl font-bold mb-4">
            Laipni lūdzam Jobs4Student, {{ auth()->user()->name }}!
        </h1>
       

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mt-6">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Saīsņu pogas / kartītes centrētas -->
    <div class="flex flex-wrap justify-center gap-6">

        <!-- Vakances -->
        <a href="{{ route('vakances.index') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white rounded-lg p-6 text-center shadow-md transition w-64">
            <div class="text-2xl font-bold mb-2">Vakances</div>
            <p class="text-gray-200">Apskatīt visas vakances</p>
        </a>

        <!-- Savas pieteikumi (studentam) -->
        @if(auth()->user()->role === 'user')
        <a href="{{ route('applications.my') }}" 
           class="bg-green-500 hover:bg-green-600 text-white rounded-lg p-6 text-center shadow-md transition w-64">
            <div class="text-2xl font-bold mb-2">Mani pieteikumi</div>
            <p class="text-gray-200">Skatīt savus pieteikumus uz vakancēm</p>
        </a>
        @endif

        <!-- Izveidot vakanci (adminam) -->
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('vakances.create') }}" 
           class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg p-6 text-center shadow-md transition w-64">
            <div class="text-2xl font-bold mb-2">Izveidot vakanci</div>
            <p class="text-gray-200">Pievienot jaunu vakanci sistēmā</p>
        </a>
        @endif

    </div>

</div>

</body>
</html>