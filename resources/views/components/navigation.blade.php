<header class="bg-blue-600 text-white shadow-md">
    <nav class="container mx-auto px-4 py-3">

        <!-- Flex konteiners: logo pa kreisi, izvēlne pa labi -->
        <div class="flex items-center justify-between">

            <!-- Logo / nosaukums -->
            <div class="flex items-center space-x-4">
                <a class="text-xl font-bold text-white hover:text-blue-200">
                    Jobs4Student
                </a>
            </div>

            <!-- Ja lietotājs ir autorizējies (ielogojies) -->
            @auth
                <div class="flex items-center space-x-4">

                    <!-- Profila lapa -->
                    <a href="{{ route('profile') }}" 
                       class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Mans profils
                    </a>

                    <!-- Vakances saraksts -->
                    <a href="/darbs" 
                       class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Vakances
                    </a>

                    <!-- Dashboard -->
                    <a href="/dashboard" 
                       class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                        Darbības panelis
                    </a>

                    <!-- Ja lietotājs ir ADMIN -->
                    @if(auth()->user()->role === 'admin')

                        <!-- Admina paša sludinājumi -->
                        <a href="{{ route('vakances.mine') }}" 
                           class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                            Mani sludinājumi
                        </a>

                        <!-- Poga pievienot jaunu vakanci -->
                        <a href="/vakances/create" 
                           class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium">
                            Pievienot vakanci
                        </a>

                        <!-- Visi pieteikumi (admin skatam) -->
                        <a href="{{ route('applications.index') }}" 
                           class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                            Pieteikumi
                        </a>

                    @else
                        <!-- Parastam lietotājam: viņa pieteikumi -->
                        <a href="{{ route('applications.my') }}" 
                           class="text-white hover:text-blue-200 px-3 py-2 rounded-md text-sm font-medium">
                            Mani pieteikumi
                        </a>
                    @endif

                    <!-- Izlogošanās forma -->
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf

                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium">
                            Izlogoties
                        </button>
                    </form>

                </div>
            @endauth

            <!-- Ja lietotājs NAV ielogojies -->
            <!-- (šeit vari pievienot Login / Register pogas) -->

        </div>
    </nav>
</header>