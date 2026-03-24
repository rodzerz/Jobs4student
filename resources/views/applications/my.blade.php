<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mani pieteikumi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <x-navigation></x-navigation>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Mani pieteikumi</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($applications->isEmpty())
            <p class="text-gray-600">Tev vēl nav pieteikumu.</p>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($applications as $app)
                    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                        <div class="mb-2"><strong>{{ $app->vakance ? $app->vakance->nosaukums : 'Nezināms' }}</strong></div>
                        <div class="mb-4"><strong>Statuss:</strong> {{ $app->status }}</div>
                        <div class="mb-4"><strong>Motivācijas vēstule:</strong></div>
                        <div class="bg-gray-50 p-3 rounded text-sm mb-4">
                            @php
                                $maxLength = 100;
                                $letter = $app->cover_letter;
                                $isTruncated = false;
                                if (strlen($letter) > $maxLength) {
                                    $truncated = substr($letter, 0, $maxLength);
                                    $lastSpace = strrpos($truncated, ' ');
                                    if ($lastSpace !== false) {
                                        $truncated = substr($truncated, 0, $lastSpace);
                                    }
                                    $letter = $truncated . '...';
                                    $isTruncated = true;
                                }
                            @endphp
                            {!! nl2br(e($letter)) !!}
                            @if($isTruncated)
                                <a href="{{ route('applications.show', $app) }}" class="text-blue-500 hover:underline">Skatīt vairāk</a>
                            @endif
                        </div>
                        <a href="{{ route('vakances.show', $app->vakance ? $app->vakance->id : '#') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">Atvērt vakanci</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
