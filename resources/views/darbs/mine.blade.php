<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Responsīvais dizains mobilajām ierīcēm -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mani sludinājumi</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācijas josla -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">

    <!-- Lapas virsraksts -->
    <h1 class="text-3xl font-bold mb-6">Mani sludinājumi</h1>

    <!-- Ja lietotājam nav nevienas vakances -->
    @if($vakances->isEmpty())
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-6 py-5 rounded-lg">

            <p class="mb-3">
                Tev vēl nav nevienas vakances. Sāc ar jaunas vakances pievienošanu!
            </p>

            <!-- Poga uz vakances pievienošanu -->
            <a href="{{ route('vakances.create') }}" 
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                Pievienot vakanci
            </a>

        </div>
    @else

        <!-- Vakances režģis -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            <!-- Cikls cauri lietotāja vakancēm -->
            @foreach ($vakances as $vakance)
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">

                    <!-- Vakances nosaukums -->
                    <h2 class="text-xl font-semibold mb-2">
                        {{ $vakance->nosaukums }}
                    </h2>

                    <!-- Saīsināts apraksts (max ~120 simboli) -->
                    <p class="text-gray-600 mb-4">
                        {{ Str::limit($vakance->apraksts, 120) }}
                    </p>

                    <!-- Darbību pogas -->
                    <div class="flex flex-wrap gap-2">

                        <!-- Skatīt vakanci -->
                        <a href="{{ route('vakances.show', $vakance) }}" 
                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                            Skatīt
                        </a>

                        <!-- Rediģēt vakanci -->
                        <a href="{{ route('vakances.edit', $vakance) }}" 
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded text-sm">
                            Rediģēt
                        </a>

                        <!-- Dzēst vakanci -->
                        <form action="{{ route('vakances.destroy', $vakance->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <button 
                                type="submit"
                                onclick="return confirm('Vai tiešām dzēst šo vakanci?')"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                                Dzēst
                            </button>
                        </form>

                    </div>
                </div>
            @endforeach

        </div>
    @endif
</div>

</body>
</html>