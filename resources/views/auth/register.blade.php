<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reģistrēties - Jobs4Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigācija -->
    <x-navigation></x-navigation>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto">

            <!-- Reģistrācijas forma kartītē -->
            <div class="bg-white p-8 rounded-lg shadow-md">

                <h1 class="text-3xl font-bold mb-6 text-center">Reģistrēties</h1>

                <!-- Kļūdas paziņojums no session -->
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('do.register') }}">
                    @csrf

                    <div class="space-y-4">

                        <!-- Vārds -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Vārds</label>
                            <input 
                                type="text"
                                name="name"
                                id="name"
                                placeholder="Jūsu vārds"
                                value="{{ old('name') }}"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('name') border-red-500 @enderror"
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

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

                        <!-- Paroles apstiprināšana -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Apstiprināt paroli</label>
                            <input 
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Apstiprināt paroli"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('password_confirmation') border-red-500 @enderror"
                            >
                            @error('password_confirmation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lomas izvēle -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Loma</label>
                            <select 
                                name="role"
                                id="role"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('role') border-red-500 @enderror"
                            >
                                <option value="">Izvēlies lomu</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Students</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrators</option>
                            </select>
                            @error('role')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Telefona numurs (neobligāts) -->
                        <div>
                            <label for="numurs" class="block text-sm font-medium text-gray-700 mb-1">Tālrunis (neobligāts)</label>
                            <input 
                                type="text"
                                name="numurs"
                                id="numurs"
                                placeholder="+371 12345678"
                                value="{{ old('numurs') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                       focus:outline-none focus:ring-2 focus:ring-blue-500
                                       @error('numurs') border-red-500 @enderror"
                            >
                            @error('numurs')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reģistrēties poga -->
                        <button 
                            type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-md transition-colors"
                        >
                            Reģistrēties
                        </button>

                    </div>
                </form>

                <!-- Saite uz login lapu -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Jau ir konts? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 font-semibold">Ielogoties</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</body>
</html>