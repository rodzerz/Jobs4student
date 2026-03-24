<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Responsīvais dizains mobilajām ierīcēm -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vakance->nosaukums }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">

        <!-- Veiksmīgas darbības paziņojums -->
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

        <!-- Vakances kartīte -->
        <div class="bg-white p-8 rounded-lg shadow-md">

            <!-- Nosaukums -->
            <h1 class="text-3xl font-bold mb-6">{{ $vakance->nosaukums }}</h1>

            <!-- Informācijas režģis: 2 kolonnas -->
            <div class="grid gap-6 md:grid-cols-2">

                <!-- Kreisā kolonna: pamata informācija -->
                <div>
                    <h2 class="text-xl font-semibold mb-4">Vakances informācija</h2>
                    <div class="space-y-3">

                        <!-- Nozare -->
                        <div>
                            <strong class="text-gray-700">Nozare:</strong>
                            <span class="ml-2">{{ $vakance->nozare }}</span>
                        </div>

                        <!-- Alga -->
                        <div>
                            <strong class="text-gray-700">Alga:</strong>
                            <span class="ml-2">{{ $vakance->alga ?? 'nav norādīta' }}</span>
                        </div>

                        <!-- Publicētāja vārds -->
                        <div>
                            <strong class="text-gray-700">Publicējis:</strong>
                            <span class="ml-2">{{ $vakance->user->name }}</span>
                        </div>

                    </div>
                </div>

                <!-- Labā kolonna: apraksts -->
                <div>
                    <h2 class="text-xl font-semibold mb-4">Apraksts</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $vakance->apraksts }}</p>
                </div>

            </div>

            <!-- Lietotāja darbība: pieteikšanās uz vakanci -->
            @auth
                @if(strtolower(auth()->user()->role) === 'user')
                    @php
                        // Pārbauda, vai lietotājs jau pieteicies uz šo vakanci
                        $alreadyApplied = \App\Models\Application::where('user_id', auth()->id())
                            ->where('vacancy_id', $vakance->id)
                            ->exists();
                    @endphp

                    <div class="mt-8 pt-6 border-t border-gray-200">
                        @if(!$alreadyApplied)
                            <!-- Poga pieteikties -->
                            <a href="{{ route('applications.create', $vakance->id) }}" 
                               class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold inline-block">
                                Pieteikties uz vakanci
                            </a>
                        @else
                            <!-- Ja jau pieteicies -->
                            <p class="text-green-600 font-semibold">
                                Tu jau esi pieteicies šai vakancei
                            </p>
                        @endif
                    </div>
                @endif
            @endauth

        </div>
    </div>
</div>

</body>
</html>