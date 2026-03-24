<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vakances</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">

    <!-- Veiksmīgs paziņojums -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Lapas virsraksts -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Vakances</h1>
    </div>

    @php
        // Nodrošina, ka $vakances nav null
        $vakances = $vakances ?? collect();
    @endphp

    <!-- Ja nav nevienas vakances -->
    @if($vakances->isEmpty())
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-6 py-5 rounded-lg">
            <p class="mb-3">
                Šobrīd nav nevienas vakances. Lūdzu pievienojiet jaunu vai pārbaudiet vēlāk.
            </p>

            @auth
                <a href="{{ route('vakances.create') }}" 
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                    Pievienot vakanci
                </a>
            @endauth
        </div>
    @else
        <!-- Vakances režģis -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($vakances as $vakance)
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <h3 class="text-xl font-semibold mb-2">{{ $vakance->nosaukums }}</h3>
                    <p class="text-gray-600 mb-4">{{ $vakance->apraksts }}</p>

                    <div class="text-sm text-gray-500 mb-4">
                        <strong>Nozare:</strong> {{ $vakance->nozare }}<br>
                        <strong>Alga:</strong> {{ $vakance->alga ?? 'nav norādīta' }}
                    </div>

                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('vakances.show', $vakance->id) }}" 
                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                            Skatīt vairāk
                        </a>

                        @auth
                            @if(auth()->id() === $vakance->user_id)
                                <a href="{{ route('vakances.edit', $vakance->id) }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-sm">
                                    Rediģēt
                                </a>

                                <form action="{{ route('vakances.destroy', $vakance->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Vai tiešām dzēst?')" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                                        Dzēst
                                    </button>
                                </form>
                            @endif

                            @if(strtolower(auth()->user()->role) === 'user')
                                @php
                                    $alreadyApplied = \App\Models\Application::where('user_id', auth()->id())
                                        ->where('vacancy_id', $vakance->id)
                                        ->exists();
                                @endphp

                                @if(!$alreadyApplied)
                                    <a href="{{ route('applications.create', $vakance->id) }}" 
                                       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                                        Pieteikties
                                    </a>
                                @else
                                    <span class="text-green-600 font-medium">Jau pieteicies</span>
                                @endif
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>