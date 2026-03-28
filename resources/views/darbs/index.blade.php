<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Vakances</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- TITLE -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Vakances</h1>
    </div>

    <!-- 🔍 SEARCH + SORT -->
    <form method="GET" action="{{ route('vakances.index') }}" class="mb-6 flex flex-wrap gap-4 items-center">

        <!-- SEARCH -->
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}"
            placeholder="Meklēt vakanci..."
            class="border p-2 rounded w-64"
        >

        <!-- SORT -->
        <select name="sort" class="border p-2 rounded">
            <option value="">-- Kārtot --</option>

            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                Jaunākie
            </option>

            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                Vecākie
            </option>

            <option value="salary_high" {{ request('sort') == 'salary_high' ? 'selected' : '' }}>
                Augstākā alga
            </option>

            <option value="salary_low" {{ request('sort') == 'salary_low' ? 'selected' : '' }}>
                Zemākā alga
            </option>
        </select>

        <!-- BUTTON -->
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Meklēt
        </button>

    </form>

    <!-- EMPTY STATE -->
    @if($vakances->isEmpty())
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 px-6 py-5 rounded-lg">
            Nav nevienas vakances
        </div>
    @else

    <!-- GRID -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($vakances as $vakance)
            <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">

                <h3 class="text-xl font-semibold mb-2">
                    {{ $vakance->nosaukums }}
                </h3>

                <p class="text-gray-600 mb-4">
                    {{ $vakance->apraksts }}
                </p>

                <div class="text-sm text-gray-500 mb-4">
                    <strong>Nozare:</strong> {{ $vakance->nozare }}<br>
                    <strong>Alga:</strong> {{ $vakance->alga }} €<br>
                    <strong>Publicēts:</strong> {{ $vakance->created_at->format('Y-m-d') }}
                </div>

                <div class="flex gap-2 flex-wrap">

                    <!-- VIEW -->
                    <a href="{{ route('vakances.show', $vakance->id) }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm">
                        Skatīt
                    </a>

                    @auth

                        <!-- EDIT + DELETE -->
                        @if(auth()->id() === $vakance->user_id)

                            <a href="{{ route('vakances.edit', $vakance->id) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded text-sm">
                                Rediģēt
                            </a>

                            <form action="{{ route('vakances.destroy', $vakance->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Vai tiešām dzēst?')" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded text-sm">
                                    Dzēst
                                </button>
                            </form>

                        @endif

                        <!-- APPLY -->
                        @if(auth()->user()->role === 'user')

                            @php
                                $alreadyApplied = \App\Models\Application::where('user_id', auth()->id())
                                    ->where('vacancy_id', $vakance->id)
                                    ->exists();
                            @endphp

                            @if(!$alreadyApplied)
                                <a href="{{ route('applications.create', $vakance->id) }}" 
                                   class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded text-sm">
                                    Pieteikties
                                </a>
                            @else
                                <span class="text-green-600 font-medium">
                                    Jau pieteicies
                                </span>
                            @endif

                        @endif

                    @endauth

                </div>
            </div>
        @endforeach
    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $vakances->withQueryString()->links() }}
    </div>

    @endif

</div>

</body>
</html>