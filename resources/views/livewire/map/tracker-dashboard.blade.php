<div class="p-6 min-h-screen bg-gray-50">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Tracker Dashboard</h1>

    <!-- Location Accuracy Status -->
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Tip:</strong> Click "Get Precise Location" below for street-level accuracy (requires browser permission).
                </p>
            </div>
        </div>
    </div>

    <!-- Location Info Panel -->
    <div class="mb-6 bg-white p-4 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4 text-gray-700">Location Details</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-500 uppercase block mb-1">Latitude</span>
                <p class="font-mono text-lg font-semibold text-blue-600">{{ number_format($latitude, 6) }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-500 uppercase block mb-1">Longitude</span>
                <p class="font-mono text-lg font-semibold text-blue-600">{{ number_format($longitude, 6) }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-500 uppercase block mb-1">Street</span>
                <p class="text-lg font-medium">{{ $street ?: 'Click "Get Precise Location"' }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-500 uppercase block mb-1">ZIP Code</span>
                <p class="text-lg font-medium">{{ $zip ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-500 uppercase block mb-1">City</span>
                <p class="text-lg font-medium">{{ $city ?: '-' }}</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <span class="text-xs text-gray-505 uppercase block mb-1">Region</span>
                <p class="text-lg font-medium">{{ $region ?: '-' }}</p>
            </div>
        </div>
        
        @if($street)
        <div class="mt-4 p-3 bg-green-50 rounded">
            <span class="text-xs text-gray-500 uppercase block mb-1">Full Address</span>
            <p class="text-gray-800">{{ $street }}, {{ $city }}, {{ $region }} {{ $zip }}, {{ $country }}</p>
        </div>
        @endif
    </div>

    <!-- Map -->
    <div class="bg-white p-4 rounded-lg shadow">
        <div id="street-view"
             class="w-full h-96 rounded-lg border border-gray-300"
             data-lat="{{ $latitude }}"
             data-lng="{{ $longitude }}"
             data-city="{{ e($city) }}"
             data-region="{{ e($region) }}"
             data-zip="{{ e($zip) }}"
             data-street="{{ e($street) }}"></div>

        <div class="mt-4 flex flex-wrap gap-2">
            <button wire:click="showStreetView"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Center Map
            </button>
            <button id="get-precise-location"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                Get Precise Location
            </button>
            <button wire:click="$refresh"
                    class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                Refresh
            </button>
        </div>
    </div>
</div>