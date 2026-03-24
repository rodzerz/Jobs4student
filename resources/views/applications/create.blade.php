<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pieteikties vakancei</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigācija -->
    <x-navigation></x-navigation>

    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <!-- Virsraksts ar vakances nosaukumu -->
        <h1 class="text-3xl font-bold mb-6">Pieteikties vakancei: {{ $vakance->nosaukums }}</h1>

        <!-- Vakances apraksts -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <p class="text-gray-700">{{ $vakance->apraksts }}</p>
        </div>

        <!-- Paziņojumi par veiksmīgu vai neveiksmīgu darbību -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Forma pieteikumam -->
        <form action="{{ route('applications.store', $vakance->id) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
            @csrf

            <!-- Motivācijas vēstule -->
            <div class="mb-4">
                <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-2">Motivācijas vēstule</label>
                <textarea id="cover_letter" name="cover_letter" rows="8" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    required>{{ old('cover_letter') }}</textarea>
                @error('cover_letter')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Pogas: sūtīt vai atgriezties -->
            <div class="flex gap-4">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md font-medium">
                    Sūtīt pieteikumu
                </button>
                <a href="{{ route('vakances.show', $vakance->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md font-medium">
                    Atgriezties
                </a>
            </div>
        </form>
    </div>
</body>
</html>