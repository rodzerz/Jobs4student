<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Nodrošina responsīvu dizainu -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Dinamisks title: atkarībā vai pievieno vai rediģē -->
    <title>{{ isset($vakance) ? 'Rediģēt vakanci' : 'Pievienot vakanci' }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigācija -->
    <x-navigation></x-navigation>

    <!-- Galvenais konteiners -->
    <div class="container mx-auto px-4 py-8 max-w-2xl">

        <!-- Virsraksts -->
        <h1 class="text-3xl font-bold mb-6">
            {{ isset($vakance) ? 'Rediģēt vakanci' : 'Pievienot jaunu vakanci' }}
        </h1>

        <!-- Veiksmīgs paziņojums -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kļūdas paziņojums -->
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Forma: izvēlas route atkarībā no tā vai edit vai create -->
        <form 
            action="{{ isset($vakance) ? route('vakances.update', $vakance->id) : route('vakances.store') }}" 
            method="POST" 
            class="bg-white p-6 rounded-lg shadow-md"
        >
            @csrf <!-- CSRF aizsardzība -->

            <!-- Ja rediģē, izmanto PUT metodi -->
            @if(isset($vakance))
                @method('PUT')
            @endif

            <!-- Nosaukums -->
            <div class="mb-4">
                <label for="nosaukums" class="block text-sm font-medium text-gray-700 mb-2">
                    Nosaukums
                </label>

                <input 
                    type="text"
                    id="nosaukums"
                    name="nosaukums"
                    value="{{ old('nosaukums', $vakance->nosaukums ?? '') }}"
                    placeholder="Nosaukums"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                <!-- Validācijas kļūda -->
                @error('nosaukums')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Apraksts -->
            <div class="mb-4">
                <label for="apraksts" class="block text-sm font-medium text-gray-700 mb-2">
                    Apraksts
                </label>

                <textarea 
                    id="apraksts"
                    name="apraksts"
                    rows="4"
                    required
                    placeholder="Apraksts"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                >{{ old('apraksts', $vakance->apraksts ?? '') }}</textarea>

                @error('apraksts')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nozare -->
            <div class="mb-4">
                <label for="nozare" class="block text-sm font-medium text-gray-700 mb-2">
                    Nozare
                </label>

                <input 
                    type="text"
                    id="nozare"
                    name="nozare"
                    value="{{ old('nozare', $vakance->nozare ?? '') }}"
                    placeholder="Nozare"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                @error('nozare')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Alga -->
            <div class="mb-6">
                <label for="alga" class="block text-sm font-medium text-gray-700 mb-2">
                    Alga
                </label>

                <input 
                    type="number"
                    id="alga"
                    name="alga"
                    step="0.01"
                    value="{{ old('alga', $vakance->alga ?? '') }}"
                    placeholder="Alga"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"
                >

                @error('alga')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">

                <!-- Submit poga -->
                <button 
                    type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-md font-medium">
                    {{ isset($vakance) ? 'Atjaunināt vakanci' : 'Pievienot vakanci' }}
                </button>

                <!-- Atgriešanās -->
                <a href="{{ route('vakances.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md font-medium">
                    Atpakaļ
                </a>

            </div>
        </form>
    </div>
</body>
</html>