import 'leaflet/dist/leaflet.css';
import * as L from 'leaflet/dist/leaflet-src.esm.js';

// Fix for default marker icons
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: '/images/marker-icon-2x.png',
    iconUrl: '/images/marker-icon.png',
    shadowUrl: '/images/marker-shadow.png',
});

window.L = L;

(function () {
    var el = document.getElementById('street-view');
    if (!el) {
        window.addEventListener('load', tryInit);
        return;
    }
    tryInit();

    function tryInit() {
        var target = document.getElementById('street-view');
        if (!target || target._leafletInitialized) return;
        target._leafletInitialized = true;

        var lat = parseFloat(target.dataset.lat) || 14.5995;
        var lng = parseFloat(target.dataset.lng) || 120.9842;
        var position = [lat, lng];

        var map = L.map('street-view').setView(position, 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        var marker = L.marker(position).addTo(map);
        var circle = L.circle(position, {
            color: '#3388ff',
            fillColor: '#3388ff',
            fillOpacity: 0.2,
            radius: 100,  // 100 meters for precise location
        }).addTo(map);

        var popupContent = createPopupContent(lat, lng, target.dataset);
        marker.bindPopup(popupContent).openPopup();
        circle.bindPopup(popupContent);

        window._trackerMap = map;
        window._trackerMarker = marker;
        window._trackerCircle = circle;

        // Get precise location button
        document.getElementById('get-precise-location').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        var accuracy = position.coords.accuracy;
                        
                        // Reverse geocode to get street address
                        reverseGeocode(lat, lng);
                        
                        // Update map
                        var newPos = [lat, lng];
                        map.setView(newPos, 16);
                        marker.setLatLng(newPos);
                        circle.setLatLng(newPos);
                        circle.setRadius(Math.min(accuracy, 100));
                        
                        // Update Livewire
                        if (window.Livewire) {
                            window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id')).set('latitude', lat);
                            window.Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id')).set('longitude', lng);
                        }
                    },
                    function(error) {
                        alert('Error getting location: ' + error.message);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                alert('Geolocation is not supported by this browser.');
            }
        });

        // Listen for Livewire updates
        window.addEventListener('show-street-view', function (event) {
            var pos = [event.detail.lat, event.detail.lng];
            map.setView(pos, 14);
            marker.setLatLng(pos);
            circle.setLatLng(pos);
        });
    }
    
    function createPopupContent(lat, lng, data) {
        return `
            <div style="min-width: 220px;">
                <strong>Your Location</strong><br>
                <div style="margin-top: 5px;">
                    <span style="color: #666;">Lat:</span> ${lat.toFixed(6)}<br>
                    <span style="color: #666;">Lng:</span> ${lng.toFixed(6)}<br>
                    ${data.street ? `<span style="color: #666;">Street:</span> ${data.street}<br>` : ''}
                    ${data.zip ? `<span style="color: #666;">ZIP:</span> ${data.zip}<br>` : ''}
                    ${data.city ? `<span style="color: #666;">City:</span> ${data.city}<br>` : ''}
                    ${data.region ? `<span style="color: #666;">Region:</span> ${data.region}<br>` : ''}
                </div>
            </div>
        `;
    }
    
    window.reverseGeocode = function(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                var address = data.address || {};
                var street = address.road || address.street || address.neighbourhood || '';
                var city = address.city || address.town || address.village || '';
                var region = address.state || address.region || '';
                var zip = address.postcode || '';
                
                // Update the map popup
                var popupContent = `
                    <div style="min-width: 220px;">
                        <strong>Your Precise Location</strong><br>
                        <div style="margin-top: 5px;">
                            <span style="color: #666;">Lat:</span> ${lat.toFixed(6)}<br>
                            <span style="color: #666;">Lng:</span> ${lng.toFixed(6)}<br>
                            ${street ? `<span style="color: #666;">Street:</span> ${street}<br>` : ''}
                            ${zip ? `<span style="color: #666;">ZIP:</span> ${zip}<br>` : ''}
                            ${city ? `<span style="color: #666;">City:</span> ${city}<br>` : ''}
                            ${region ? `<span style="color: #666;">Region:</span> ${region}<br>` : ''}
                        </div>
                    </div>
                `;
                
                window._trackerMarker.getPopup().setContent(popupContent);
                window._trackerCircle.getPopup().setContent(popupContent);
            })
            .catch(err => console.error('Reverse geocode error:', err));
    };
})();