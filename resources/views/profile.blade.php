<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Responsīvais dizains mobilajām ierīcēm -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mans profils</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto">

        <!-- Virsraksts -->
        <h1 class="text-3xl font-bold mb-6 text-center">Mans profils</h1>

        <!-- Veiksmīgas darbības paziņojums -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Profila kartīte -->
        <div class="bg-white p-6 rounded-lg shadow-md">

            <!-- Kartītes virsraksts -->
            <h2 class="text-xl font-semibold mb-4 text-center">Tavi dati</h2>

            <!-- Lietotāja dati: flex izkārtojums -->
            <div class="space-y-3">

                <!-- Vārds -->
                <div class="flex justify-between">
                    <strong class="text-gray-700">Vārds:</strong>
                    <span>{{ $user->name }}</span>
                </div>

                <!-- E-pasts -->
                <div class="flex justify-between">
                    <strong class="text-gray-700">E-pasts:</strong>
                    <span>{{ $user->email }}</span>
                </div>

                <!-- Tālrunis -->
                <div class="flex justify-between">
                    <strong class="text-gray-700">Tālrunis:</strong>
                    <span>{{ $user->numurs ?? 'Nav ievadīts' }}</span>
                </div>

                <!-- Loma -->
                <div class="flex justify-between">
                    <strong class="text-gray-700">Loma:</strong>
                    <span>{{ ucfirst($user->role) }}</span>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>