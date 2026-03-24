<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Nodrošina pareizu attēlošanu mobilajās ierīcēs -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pieteikums</title>

    <!-- Tailwind CSS stilu pieslēgšana -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigācijas komponents -->
    <x-navigation></x-navigation>

    <!-- Galvenais konteiners ar maksimālo platumu -->
    <div class="container mx-auto px-4 py-8 max-w-4xl">

        <!-- Lapas virsraksts ar vakances nosaukumu -->
        <h1 class="text-3xl font-bold mb-6">
            Pieteikums: 
            {{ $application->vakance ? $application->vakance->nosaukums : 'Nezināms' }}
        </h1>

        <!-- Pieteikuma informācijas bloks -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">

            <!-- Lietotāja informācija -->
            <div class="mb-4">
                <strong>Lietotājs:</strong>
                {{ $application->user ? $application->user->name : 'Nezināms' }}
                ({{ $application->user ? $application->user->email : 'Nezināms' }})
            </div>

            <!-- Pieteikuma statuss -->
            <div class="mb-4">
                <strong>Statuss:</strong> {{ $application->status }}
            </div>

            <!-- Motivācijas vēstules virsraksts -->
            <div class="mb-4">
                <strong>Motivācijas vēstule:</strong>
            </div>

            <!-- Motivācijas vēstules teksts ar rindkopu saglabāšanu -->
            <div class="bg-gray-50 p-4 rounded">
                {!! nl2br(e($application->cover_letter)) !!}
            </div>
        </div>

        <!-- Ja lietotājs ir administrators, parāda pogas lēmuma pieņemšanai -->
        @if(auth()->user()->role === 'admin')
            <form action="{{ route('applications.decision', $application->id) }}" method="POST" class="flex gap-4">
                @csrf

                <!-- Poga "Pieņemt" -->
                <button name="decision" value="pieņemts" type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-md font-medium">
                    Pieņemt
                </button>

                <!-- Poga "Noraidīt" -->
                <button name="decision" value="noraidīts" type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-md font-medium">
                    Noraidīt
                </button>
            </form>
        @endif

        <!-- Poga atgriezties uz sarakstu -->
        <div class="mt-6">
            <a href="{{ auth()->user()->role === 'admin' ? route('applications.index') : route('applications.my') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md font-medium">
                Atpakaļ uz sarakstu
            </a>
        </div>
    </div>
</body>
</html>