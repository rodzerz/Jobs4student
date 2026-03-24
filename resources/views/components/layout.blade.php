<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!-- Nodrošina responsīvu dizainu mobilajās ierīcēs -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jobs4Student</title>
   

    <!-- Pievieno CSS failu no public mapes -->
    <link rel="stylesheet" href="{{ asset("style.css") }}">
</head>
<body>

    <!-- Navigācijas komponents (kopīgs visām lapām) -->
    <x-navigation></x-navigation>

    <!-- Šeit tiks ielādēts katras konkrētās lapas saturs -->
    {{ $slot }}

</body>
</html>