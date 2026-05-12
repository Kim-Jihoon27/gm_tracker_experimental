<?php

namespace App\Livewire\Map;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class TrackerDashboard extends Component
{
    public $latitude = 14.5995;
    public $longitude = 120.9842;
    public $city = '';
    public $region = '';
    public $country = '';
    public $zip = '';
    public $street = '';
    public $loading = false;

    public function mount()
    {
        // Just set defaults - the JS will get accurate location
        $this->getIPLocation();
    }

    /**
     * Get location from IP (less accurate, ~1-5km radius)
     */
    public function getIPLocation()
    {
        $ip = request()->ip();
        $ip = request()->header('CF-Connecting-IP') ?? $ip;
        
        if ($ip === '127.0.0.1' || $ip === '::1') {
            $ipResponse = Http::get('https://api.ipify.org?format=json');
            $ip = $ipResponse->successful() ? $ipResponse->json('ip') : $ip;
        }
        
        $response = Http::get("http://ip-api.com/json/{$ip}");
        
        if ($response->successful()) {
            $data = $response->json();
            if ($data['status'] === 'success') {
                $this->latitude = $data['lat'];
                $this->longitude = $data['lon'];
                $this->city = $data['city'] ?? '';
                $this->region = $data['regionName'] ?? '';
                $this->country = $data['country'] ?? '';
                $this->zip = $data['zip'] ?? '';
                $this->street = $data['district'] ?? $data['neighborhood'] ?? '';
            }
        }
    }

    /**
     * Reverse geocode coordinates to get street address
     */
    public function reverseGeocode()
    {
        $response = Http::get('https://nominatim.openstreetmap.org/reverse', [
            'lat' => $this->latitude,
            'lon' => $this->longitude,
            'format' => 'json',
            'addressdetails' => 1,
        ]);
        
        if ($response->successful()) {
            $data = $response->json();
            $address = $data['address'] ?? [];
            
            $this->street = $address['road'] ?? $address['street'] ?? $address['neighbourhood'] ?? '';
            $this->city = $address['city'] ?? $address['town'] ?? $address['village'] ?? '';
            $this->region = $address['state'] ?? $address['region'] ?? '';
            $this->country = $address['country'] ?? '';
            $this->zip = $address['postcode'] ?? '';
        }
    }

    public function showStreetView()
    {
        $this->dispatch('show-street-view',
            lat: $this->latitude,
            lng: $this->longitude,
        );
    }

    public function render()
    {
        return view('livewire.map.tracker-dashboard');
    }
}