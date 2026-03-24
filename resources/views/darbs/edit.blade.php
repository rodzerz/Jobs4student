<!DOCTYPE html>
<html lang="lv">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pievienot vakanci</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form div { margin-bottom: 10px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea { width: 300px; padding: 5px; }
        button { padding: 8px 15px; }
        .error { color: red; }
    </style>
</head>
<body>
<x-navigation></x-navigation>
<h1>Rediģēt vakanci</h1>

<!-- Parādīt validācijas kļūdas -->
@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('vakances.update', $vakance->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="nosaukums">Nosaukums:</label>
        <input type="text" id="nosaukums" name="nosaukums" value="{{ old('nosaukums', $vakance->nosaukums) }}" required>
    </div>

    <div>
        <label for="apraksts">Apraksts:</label>
        <textarea id="apraksts" name="apraksts" required>{{ old('apraksts', $vakance->apraksts) }}</textarea>
    </div>

    <div>
        <label for="nozare">Nozare:</label>
        <input type="text" id="nozare" name="nozare" value="{{ old('nozare', $vakance->nozare) }}" required>
    </div>

    <div>
        <label for="alga">Alga:</label>
        <input type="number" id="alga" name="alga" step="0.01" value="{{ old('alga', $vakance->alga) }}" required>
    </div>

    <div>
        <label for="pieteiksanas_termiņš">Pieteikšanās termiņš:</label>
        <input type="date" id="pieteiksanas_termiņš" name="pieteiksanas_termiņš" value="{{ old('pieteiksanas_termiņš', $vakance->pieteiksanas_termiņš) }}" required>
    </div>

    <button type="submit">Atjaunināt vakanci</button>
</form>

</body>
</html>