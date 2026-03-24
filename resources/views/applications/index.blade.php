<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <!-- Nodrošina pareizu attēlošanu mobilajās ierīcēs -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manu vakanču pieteikumi</title>

    <!-- Pievienojam Tailwind CSS stilus -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigācijas komponents -->
    <x-navigation></x-navigation>

    <div class="container mx-auto px-4 py-8">
        <!-- Lapas virsraksts -->
        <h1 class="text-3xl font-bold mb-6">Manu vakanču pieteikumi</h1>

        {{-- Veiksmīgas darbības paziņojums --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Kļūdas paziņojums --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{-- Ja nav neviena pieteikuma --}}
        @if($applications->isEmpty())
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <p class="text-gray-600 text-lg">
                    Neviens vēl nav pieteicies tavām vakancēm.
                </p>
            </div>
        @else
            <!-- Pieteikumu saraksts režģī -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                {{-- Cikls cauri visiem pieteikumiem --}}
                @foreach($applications as $application)
                    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        
                        <!-- Lietotāja informācija -->
                        <div class="mb-2">
                            <strong>Lietotājs:</strong><br>

                            <!-- Lietotāja vārds (ja eksistē) -->
                            {{ $application->user?->name ?? 'Nezināms' }}<br>

                            <!-- Lietotāja e-pasts -->
                            <span class="text-sm text-gray-500">
                                {{ $application->user?->email ?? '' }}
                            </span>
                        </div>

                        <!-- Vakances informācija -->
                        <div class="mb-2">
                            <strong>Vakance:</strong><br>

                            <!-- Vakances nosaukums -->
                            {{ $application->vakance?->nosaukums ?? 'Nezināms' }}
                        </div>

                        <!-- Pieteikuma statuss -->
                        <div class="mb-4">
                            <strong>Statuss:</strong>

                            <!-- Statusa krāsa atkarībā no vērtības -->
                            <span class="
                                @if($application->status === 'pieņemts') text-green-600
                                @elseif($application->status === 'noraidīts') text-red-600
                                @else text-yellow-600
                                @endif
                                font-semibold
                            ">
                                <!-- Statusa teksts ar lielo sākumburtu -->
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>

                        <!-- Poga, lai apskatītu pilnu pieteikumu -->
                        <a href="{{ route('applications.show', $application->id) }}"
                           class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                            Skatīt pieteikumu
                        </a>

                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>