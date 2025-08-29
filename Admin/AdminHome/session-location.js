// Add styles dynamically
document.head.insertAdjacentHTML('beforeend', `
  <style>
    #map-container {
      border-radius: 8px;
      overflow: hidden;
      margin-bottom: 15px;
    }
    #session-info {
      background-color: #f8f9fa;
      padding: 12px;
      border-radius: 8px;
      font-size: 14px;
    }
    .loading-spinner {
      display: inline-block;
      width: 16px;
      height: 16px;
      border: 2px solid rgba(0,0,0,.1);
      border-radius: 50%;
      border-top-color: #0d6efd;
      animation: spin 1s ease-in-out infinite;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>
`);

// Initialize map (using Leaflet with OpenStreetMap)
const map = L.map('session-map').setView([0, 0], 2);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

let marker;

// Get location data
function getSessionLocation() {
  // First try browser geolocation
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        updateSessionUI(position.coords, 'browser');
      },
      () => {
        // If denied, fall back to IP-based
        fetchIPLocation();
      },
      { timeout: 5000 }
    );
  } else {
    fetchIPLocation();
  }
}

// Fallback to IP-based location
function fetchIPLocation() {
  // Using ip-api.com (no API key needed)
  fetch('http://ip-api.com/json/')
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        const coords = {
          latitude: data.lat,
          longitude: data.lon,
          accuracy: null
        };
        updateSessionUI(coords, 'ip', `${data.city}, ${data.regionName}, ${data.country}`);
      } else {
        throw new Error('IP location failed');
      }
    })
    .catch(() => {
      document.getElementById('session-location').textContent = 'Location unavailable';
      document.getElementById('session-coords').textContent = 'Unknown';
    });
}

// Update UI with location data
function updateSessionUI(coords, source, locationName) {
  const { latitude, longitude } = coords;
  
  // Update info display
  document.getElementById('session-coords').textContent = `${latitude.toFixed(4)}, ${longitude.toFixed(4)}`;
  
  if (source === 'browser') {
    document.getElementById('session-location').textContent = 'Precise location (from browser)';
    // Reverse geocode to get location name (using Nominatim - free)
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`)
      .then(response => response.json())
      .then(data => {
        const location = data.address || {};
        const locationStr = [
          location.city || location.town,
          location.state,
          location.country
        ].filter(Boolean).join(', ');
        document.getElementById('session-location').textContent = locationStr || 'Unknown location';
      });
  } else {
    document.getElementById('session-location').textContent = locationName || 'Approximate location (from IP)';
  }
  
  // Update map
  map.setView([latitude, longitude], 13);
  if (marker) marker.remove();
  marker = L.marker([latitude, longitude]).addTo(map)
    .bindPopup(`<b>Session Location</b><br>${document.getElementById('session-location').textContent}`);
}

// Get IP address separately (using ipify)
fetch('https://api.ipify.org?format=json')
  .then(response => response.json())
  .then(data => {
    document.getElementById('session-ip').textContent = data.ip;
  })
  .catch(() => {
    document.getElementById('session-ip').textContent = 'Unknown';
  });

// Initialize
getSessionLocation();