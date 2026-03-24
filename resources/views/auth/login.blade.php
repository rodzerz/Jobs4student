<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ielogoties - Jobs4Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigācija -->
    <x-navigation></x-navigation>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">

            <!-- Login forma kartītē -->
            <div class="bg-white p-8 rounded-lg shadow-md">

                <h1 class="text-3xl font-bold mb-6 text-center">Ielogoties</h1>

                <!-- Kļūdas paziņojums no session -->
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('do.login') }}">
                    @csrf

                    <div class="space-y-4">

                        <!-- E-pasts -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-pasts</label>
                            <input 
                                type="email"
                                name="email"
                                id="email"
                                placeholder="example@xyz.com"
                                value="{{ old('email') }}"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('email') border-red-500 @enderror"
                            >
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Parole -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Parole</label>
                            <input 
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Parole"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('password') border-red-500 @enderror"
                            >
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ielogošanās poga -->
                        <button 
                            type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition-colors"
                        >
                            Ielogoties
                        </button>

                    </div>
                </form>

                <!-- Saite uz reģistrāciju -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Nav konta? 
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500 font-semibold">
                            Reģistrēties
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</body>
</html>