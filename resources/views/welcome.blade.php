<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Responsīvais dizains mobilajām ierīcēm -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs4Student - Darba iespējas studentiem</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navigācija -->
<x-navigation></x-navigation>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">

        <!-- Galvenais info bloks -->
        <div class="bg-white p-8 rounded-lg shadow-md text-center">

            <!-- Virsraksts -->
            <h1 class="text-4xl font-bold mb-6 text-blue-600">Laipni lūdzam Jobs4Student!</h1>

            <!-- Ievads par platformu -->
            <div class="mb-8">
                <p class="text-lg text-gray-700 leading-relaxed mb-4">
                    Vai meklē vietu, kur satikt savu nākamo darba iespēju kā students? Jobs4Student ir radīts tieši Tev!
                </p>
                <p class="text-lg text-gray-700 leading-relaxed mb-4">
                    Mūsu mērķis ir palīdzēt studentiem ātri, ērti un pārskatāmi atrast piemērotas vakances, kas atbilst gan izglītībai, gan interesēm.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed mb-4">
                    Mēs sadarbojamies ar dažādiem uzņēmumiem, lai nodrošinātu plašu darba piedāvājumu klāstu, sākot no prakses vietām līdz pilna laika pozīcijām.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed">
                    Ar mūsu platformu Tu vari viegli pārlūkot vakances, pieteikties uz tām un saņemt atbildes tieši no darba devējiem.
                </p>
            </div>

            <!-- CTA bloks -->
            <div class="bg-blue-50 p-6 rounded-lg mb-8">
                <h2 class="text-2xl font-semibold mb-4 text-blue-800">Sāc savu karjeru jau šodien!</h2>
                <p class="text-blue-700">Pievienojies tūkstošiem studentu, kuri jau ir atraduši savas ideālās darba iespējas.</p>
            </div>

            <!-- Pieteikšanās un reģistrēšanās pogas -->
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="/registration" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold text-lg transition-colors">
                    Registrēties
                </a>
                <a href="/login" class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg font-semibold text-lg transition-colors">
                    Pieslēgties
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>