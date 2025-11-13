<!-- Sidebar -->
<div class="w-64 bg-white min-h-screen shadow-lg">
    <div class="p-6 border-b border-gray-200">
        <!-- User Profile -->
        <div class="flex items-center space-x-4 mb-6">
            <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center">
                <span class="text-white font-bold text-xl">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </span>
            </div>
            <div>
                <h2 class="font-bold text-gray-900 text-lg">{{ $user->name }}</h2>
                <div class="flex items-center">
                    <span class="text-yellow-400 text-lg">★</span>
                    <span class="text-gray-600 text-sm ml-1">4.8</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="mt-4">
        <a wire:click="showSection('dashboard')"
           class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ $activeSection === 'dashboard' ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
            <span class="text-lg">📊</span>
            <span class="ml-3 font-medium">Dashboard</span>
        </a>
        <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
            <span class="text-lg">📅</span>
            <span class="ml-3 font-medium">Booking</span>
        </a>
        <a wire:click="showRenters"
            class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ $activeSection === 'renters' ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
            <span class="text-lg">👥</span>
            <span class="ml-3 font-medium">Renters</span>
        </a>
        <a wire:click="showSection('my-properties')"
           class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ in_array($activeSection, ['my-properties', 'property-rooms', 'add-property']) ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
            <span class="text-lg">🏠</span>
            <span class="ml-3 font-medium">Properties & Rooms</span>
        </a>
        <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
            <span class="text-lg">📊</span>
            <span class="ml-3 font-medium">Activity Logs</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-8 border-t border-gray-200 pt-4">
            @csrf
            <button type="submit" class="block w-full text-left px-6 py-4 text-gray-700 hover:bg-red-50 hover:text-red-700 cursor-pointer transition duration-200">
                <span class="text-lg">🚪</span>
                <span class="ml-3 font-medium">Logout</span>
            </button>
        </form>
    </nav>
</div>
