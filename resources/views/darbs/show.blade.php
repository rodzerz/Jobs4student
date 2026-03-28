<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Vakance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">

    <!-- CARD -->
    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto space-y-6">

        <!-- TITLE -->
        <h1 class="text-3xl font-bold">{{ $vakance->nosaukums }}</h1>

        <!-- INFO -->
        <div class="text-gray-600 space-y-2">
            <p><strong>Nozare:</strong> {{ $vakance->nozare }}</p>
            <p><strong>Alga:</strong> {{ $vakance->alga }} €</p>
            <p><strong>Publicēts:</strong> {{ $vakance->created_at->format('Y-m-d') }}</p>
            <p><strong>Publicēja:</strong> {{ $vakance->user->name ?? 'Nezināms' }}</p>
        </div>

        <!-- DESCRIPTION -->
        <div>
            <h2 class="text-xl font-semibold mb-2">Apraksts</h2>
            <p class="text-gray-700">{{ $vakance->apraksts }}</p>
        </div>

        <!-- ACTIONS (POGAS BLĀKUS) -->
        <div class="flex gap-3 flex-wrap">

            <!-- ATGRIEZTIES -->
            <a href="{{ url()->previous() }}" 
   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
    ← Atgriezties
</a>

            @auth
                <!-- STUDENT -->
                @if(auth()->user()->role === 'user')

                    @php
                        $alreadyApplied = \App\Models\Application::where('user_id', auth()->id())
                            ->where('vacancy_id', $vakance->id)
                            ->exists();
                    @endphp

                    @if(!$alreadyApplied)
                        <a href="{{ route('applications.create', $vakance->id) }}" 
                           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                            Pieteikties
                        </a>
                    @else
                        <span class="text-green-600 font-semibold flex items-center">
                            Jau pieteicies uz šo vakanci
                        </span>
                    @endif

                @endif

                <!-- ADMIN -->
                @if(auth()->id() === $vakance->user_id)
                    <a href="{{ route('vakances.edit', $vakance->id) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                        Rediģēt
                    </a>

                    <form action="{{ route('vakances.destroy', $vakance->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Vai tiešām dzēst?')" 
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                            Dzēst
                        </button>
                    </form>
                @endif
            @endauth

        </div>

    </div>

</div>

</body>
</html>