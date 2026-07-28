
</head>
<body>
    <div class="form-group">
        <label>📍 Select Your Location on Map</label>
        <small>Drag the map to position the red marker on your exact location, then click "Confirm Location"</small>
        
        <div class="instructions">
            <div class="instructions-title">How to use:</div>
            <ul class="instructions-list">
                <li>Drag the map to move the red marker to your desired location</li>
                <li>Use the search box to find specific places or addresses</li>
                <li>Click the "🎯" button to center on your current location</li>
                <li>Once the marker is in the right place, click "Confirm Location"</li>
            </ul>
        </div>
        
        <div class="map-container">
            <div id="map-loading" class="map-loading">
                <div>
                    <div style="font-size: 48px; margin-bottom: 10px;">🗺️</div>
                    <div>Loading map...</div>
                </div>
            </div>
            
            <div id="map-error" class="map-error" style="display: none;">
                <div>
                    <div style="font-size: 48px; margin-bottom: 10px;">⚠️</div>
                    <div id="error-message">Map failed to load</div>
                    <button type="button" onclick="PropertyMap.retryLoad()" style="margin-top: 10px; padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Retry
                    </button>
                </div>
            </div>
            
            <div id="property-map" style="display: none;"></div>
            
            <div class="center-marker" id="centerMarker">📍</div>
            
            <div class="search-box">
                <input 
                    type="text" 
                    id="propertySearchInput" 
                    class="search-input" 
                    placeholder="🔍 Search location... (Colombo, Galle, Kandy, etc.)"
                    autocomplete="off"
                >
            </div>
            
            <button type="button" class="my-location-btn" id="propertyLocationBtn" title="My Location">🎯</button>
            
            <div class="location-info-card">
                <div class="location-label">📌 Current Location on Map</div>
                <div class="location-address" id="propertyAddressDisplay">
                    <span class="loading">Initializing map...</span>
                </div>
                <div class="location-coords" id="propertyCoordinatesDisplay"></div>
                <button type="button" class="confirm-btn" id="propertyConfirmBtn" disabled>
                    ✅ Confirm This Location
                </button>
            </div>

            <div class="popup-overlay" id="propertyPopupOverlay"></div>
            
            <div class="selected-location-display" id="propertySelectedLocationDisplay">
                <div class="selected-location-title">Location Confirmed Successfully!</div>
                <div class="selected-address-text" id="propertySelectedAddressText"></div>
                
                <div class="address-detail" id="propertyAddressDetails">
                    <div class="address-detail-item" id="propertyStreetDetail" style="display: none;">
                        <span class="address-label">Street:</span>
                        <span class="address-value" id="propertyStreetValue"></span>
                    </div>
                    <div class="address-detail-item" id="propertyCityDetail" style="display: none;">
                        <span class="address-label">City:</span>
                        <span class="address-value" id="propertyCityValue"></span>
                    </div>
                    <div class="address-detail-item" id="propertyDistrictDetail" style="display: none;">
                        <span class="address-label">District:</span>
                        <span class="address-value" id="propertyDistrictValue"></span>
                    </div>
                    <div class="address-detail-item" id="propertyCountryDetail" style="display: none;">
                        <span class="address-label">Country:</span>
                        <span class="address-value" id="propertyCountryValue"></span>
                    </div>
                </div>
                
                <div class="selected-coords-text" id="propertySelectedCoordsText"></div>
                <button type="button" class="close-popup-btn" id="propertyClosePopupBtn">
                    OK, Got It!
                </button>
            </div>
        </div>

        <!-- Confirmed location display -->
        <div class="confirmed-location-container" id="confirmedLocationContainer">
            <div class="confirmed-location-title">Confirmed Location</div>
            <div class="confirmed-location-details">
                <div class="confirmed-location-map" id="confirmedLocationMap"></div>
                <div class="confirmed-location-info">
                    <div class="confirmed-location-name" id="confirmedLocationName"></div>
                    <div class="confirmed-location-address" id="confirmedLocationAddress"></div>
                    <div class="confirmed-location-coords" id="confirmedLocationCoords"></div>
                    <button type="button" class="change-location-btn" id="changeLocationBtn">
                        🔄 Change Location
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden inputs for form submission -->
        <input type="hidden" id="property-map-lat" name="google_map_lat" value="<?= htmlspecialchars($service['data']['google_map_lat'] ?? ''); ?>">
        <input type="hidden" id="property-map-lng" name="google_map_lng" value="<?= htmlspecialchars($service['data']['google_map_lng'] ?? ''); ?>">
        <input type="hidden" id="property-map-address" name="google_map_address" value="<?= htmlspecialchars($service['data']['google_map_address'] ?? ''); ?>">
        <input type="hidden" id="property-map-place-name" name="google_map_place_name" value="<?= htmlspecialchars($service['data']['google_map_place_name'] ?? ''); ?>">

    </div>
   
    <script>
    (function() {
        'use strict';
        
        if (window.PropertyMapInitialized) {
            console.log('PropertyMap already initialized, skipping...');
            return;
        }
        window.PropertyMapInitialized = true;

        window.PropertyMap = {
            map: null,
            marker: null,
            geocoder: null,
            autocomplete: null,
            tempLocation: null,
            selectedLocation: null,
            retryCount: 0,
            maxRetries: 3,
            updateTimeout: null,
            isDragging: false,
            lastGeocodedPosition: null,
            initialized: false,
            centerMarker: null,
            isViewerMode: false,
            infoWindow: null,
            confirmedLocationContainer: null,
            confirmedMap: null,
            confirmedMarker: null,
            existingData: null,

            init: function() {
                if (this.initialized) {
                    console.log('PropertyMap already initialized');
                    return;
                }
                
                console.log('PropertyMap initialization started');
                
                this.isViewerMode = document.body.classList.contains('viewer-mode') || 
                                   window.location.href.includes('view') || 
                                   document.querySelector('[data-viewer-mode]');
                
                this.confirmedLocationContainer = document.getElementById('confirmedLocationContainer');
                
                // Load existing data from hidden inputs
                this.loadExistingData();
                
                this.showLoading();
                this.loadGoogleMaps();
            },

            loadExistingData: function() {
                const lat = document.getElementById('property-map-lat').value;
                const lng = document.getElementById('property-map-lng').value;
                const address = document.getElementById('property-map-address').value;
                const placeName = document.getElementById('property-map-place-name').value;
                
                // Changed condition: Only require lat and lng, address is optional
                if (lat && lng) {
                    this.existingData = {
                        lat: parseFloat(lat),
                        lng: parseFloat(lng),
                        address: address || `Location: ${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`,
                        placeName: placeName || '',
                        street: '',
                        city: '',
                        district: '',
                        country: ''
                    };
                    console.log('Existing location data loaded:', this.existingData);
                }
            },

            showLoading: function() {
                const loading = document.getElementById('map-loading');
                const error = document.getElementById('map-error');
                const map = document.getElementById('property-map');
                
                if (loading) loading.style.display = 'flex';
                if (error) error.style.display = 'none';
                if (map) map.style.display = 'none';
            },

            showMap: function() {
                const loading = document.getElementById('map-loading');
                const error = document.getElementById('map-error');
                const map = document.getElementById('property-map');
                
                if (loading) loading.style.display = 'none';
                if (error) error.style.display = 'none';
                if (map) map.style.display = 'block';
            },

            showError: function(message) {
                const loading = document.getElementById('map-loading');
                const error = document.getElementById('map-error');
                const map = document.getElementById('property-map');
                const errorMsg = document.getElementById('error-message');
                
                if (loading) loading.style.display = 'none';
                if (error) error.style.display = 'flex';
                if (map) map.style.display = 'none';
                if (errorMsg) errorMsg.textContent = message || 'Failed to load Google Maps';
            },

            loadGoogleMaps: function() {
                const mapElement = document.getElementById('property-map');
                if (!mapElement) {
                    console.error('Property map element not found');
                    this.showError('Map container not found');
                    return;
                }

                if (typeof google !== 'undefined' && google.maps) {
                    console.log('Google Maps already loaded, initializing...');
                    setTimeout(() => this.initMapComponent(), 100);
                    return;
                }
                
                if (window.propertyMapsLoading) {
                    console.log('Property Maps already loading...');
                    return;
                }
                
                window.propertyMapsLoading = true;
                console.log('Loading Google Maps script...');
                
                const callbackName = 'initPropertyMap_' + Date.now();
                window[callbackName] = () => {
                    console.log('Google Maps loaded via callback');
                    window.propertyMapsLoading = false;
                    delete window[callbackName];
                    this.initMapComponent();
                };
                
                const script = document.createElement('script');
                script.src = `https://maps.googleapis.com/maps/api/js?key=AIzaSyCS8_ZJcNo09oE1SVWBgnq_q6dHhMFf-Tg&libraries=places&callback=${callbackName}`;
                script.async = true;
                script.defer = true;
                script.onerror = () => {
                    console.error('Failed to load Google Maps script');
                    window.propertyMapsLoading = false;
                    delete window[callbackName];
                    this.retryCount++;
                    
                    if (this.retryCount <= this.maxRetries) {
                        console.log(`Retrying Google Maps load (${this.retryCount}/${this.maxRetries})...`);
                        setTimeout(() => this.loadGoogleMaps(), 2000);
                    } else {
                        this.showError('Failed to load Google Maps after multiple attempts. Please check your internet connection.');
                    }
                };
                
                document.head.appendChild(script);
            },

            initMapComponent: function() {
                if (this.initialized) {
                    console.log('Map already initialized');
                    return;
                }
                
                console.log('Initializing property map component...');
                
                try {
                    const mapElement = document.getElementById('property-map');
                    if (!mapElement) {
                        throw new Error('Map element not found');
                    }

                    // Use existing location or default to Colombo
                    const defaultLocation = this.existingData 
                        ? { lat: this.existingData.lat, lng: this.existingData.lng }
                        : { lat: 6.9271, lng: 79.8612 };
                    
                    this.map = new google.maps.Map(mapElement, {
                        center: defaultLocation,
                        zoom: 16,
                        zoomControl: true,
                        mapTypeControl: false,
                        scaleControl: true,
                        streetViewControl: false,
                        rotateControl: false,
                        fullscreenControl: true,
                        gestureHandling: 'greedy',
                        clickableIcons: false,
                        styles: [
                            {
                                "featureType": "poi",
                                "elementType": "labels",
                                "stylers": [{ "visibility": "on" }]
                            },
                            {
                                "featureType": "poi.business",
                                "stylers": [{ "visibility": "off" }]
                            }
                        ]
                    });

                    this.centerMarker = document.getElementById('centerMarker');
                    this.infoWindow = new google.maps.InfoWindow();
                    this.geocoder = new google.maps.Geocoder();

                    this.initSearch();
                    this.initButtons();
                    this.initMapEvents();
                    this.showMap();
                    
                    this.initialized = true;
                    
                    // Load existing location if available
                    if (this.existingData) {
                        console.log('Loading existing location...');
                        this.selectedLocation = { ...this.existingData };
                        this.tempLocation = { ...this.existingData };
                        
                        // Show confirmed location display
                        setTimeout(() => {
                            this.showConfirmedLocation(true);
                            this.createConfirmedMap();
                            
                            // Update address display
                            const addressDisplay = document.getElementById('propertyAddressDisplay');
                            if (addressDisplay) {
                                let html = '';
                                if (this.existingData.placeName) {
                                    html += `<div class="place-name-highlight">${this.existingData.placeName}</div>`;
                                }
                                html += this.existingData.address;
                                addressDisplay.innerHTML = html;
                            }
                            
                            const coordsDisplay = document.getElementById('propertyCoordinatesDisplay');
                            if (coordsDisplay) {
                                coordsDisplay.textContent = `Coordinates: ${this.existingData.lat.toFixed(6)}, ${this.existingData.lng.toFixed(6)}`;
                            }
                        }, 1000);
                    } else if (!this.isViewerMode) {
                        this.getCurrentLocation();
                    } else {
                        setTimeout(() => {
                            this.updateLocationMap(this.map.getCenter());
                        }, 1000);
                    }

                    console.log('Property map initialized successfully');

                } catch (error) {
                    console.error('Error initializing property map:', error);
                    this.showError('Error initializing map: ' + error.message);
                }
            },

            initSearch: function() {
                const searchInput = document.getElementById('propertySearchInput');
                if (searchInput && google.maps && google.maps.places) {
                    this.autocomplete = new google.maps.places.Autocomplete(searchInput, {
                        componentRestrictions: { country: 'lk' },
                        fields: ['geometry', 'name', 'formatted_address', 'address_components', 'types'],
                        types: ['establishment', 'geocode']
                    });
                    
                    this.autocomplete.bindTo('bounds', this.map);

                    this.autocomplete.addListener('place_changed', () => {
                        const place = this.autocomplete.getPlace();
                        if (place.geometry) {
                            this.infoWindow.close();
                            
                            this.map.panTo(place.geometry.location);
                            this.map.setZoom(18);
                            
                            setTimeout(() => {
                                this.updateLocationMap(place.geometry.location, place);
                                this.showCustomInfoWindow(place);
                            }, 300);
                        }
                    });
                }
            },

            showCustomInfoWindow: function(place) {
                const contentString = `
                    <div style="padding: 10px; max-width: 250px;">
                        <div style="font-weight: bold; color: #1976d2; margin-bottom: 5px;">
                            ${place.name || 'Selected Location'}
                        </div>
                        <div style="font-size: 12px; color: #666;">
                            ${place.formatted_address || 'Address not available'}
                        </div>
                        <div style="margin-top: 8px; font-size: 11px; color: #888;">
                            📍 Use the red marker above to confirm this location
                        </div>
                    </div>
                `;
                
                this.infoWindow.setContent(contentString);
                this.infoWindow.setPosition(this.map.getCenter());
                this.infoWindow.open(this.map);
            },

            initButtons: function() {
                const locationBtn = document.getElementById('propertyLocationBtn');
                if (locationBtn) {
                    locationBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.infoWindow.close();
                        this.getCurrentLocation();
                    });
                }

                const confirmBtn = document.getElementById('propertyConfirmBtn');
                if (confirmBtn) {
                    if (this.isViewerMode) {
                        confirmBtn.style.display = 'none';
                    } else {
                        confirmBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.infoWindow.close();
                            this.confirmLocationMap();
                        });
                    }
                }

                const closeBtn = document.getElementById('propertyClosePopupBtn');
                if (closeBtn) {
                    closeBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.closePopupMap();
                    });
                }
                
                const overlay = document.getElementById('propertyPopupOverlay');
                if (overlay) {
                    overlay.addEventListener('click', () => {
                        this.closePopupMap();
                    });
                }
                
                const changeBtn = document.getElementById('changeLocationBtn');
                if (changeBtn) {
                    changeBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        
                        // Clear the confirmed location
                        this.selectedLocation = null;
                        
                        // Hide the confirmed location display
                        this.showConfirmedLocation(false);
                        
                        // Clear the hidden inputs
                        document.getElementById('property-map-lat').value = '';
                        document.getElementById('property-map-lng').value = '';
                        document.getElementById('property-map-address').value = '';
                        document.getElementById('property-map-place-name').value = '';
                        
                        // Optionally, center map on current temp location
                        if (this.tempLocation) {
                            this.map.panTo({ lat: this.tempLocation.lat, lng: this.tempLocation.lng });
                        }
                        
                        console.log('Location cleared - ready for new selection');
                    });
                }
            },

            initMapEvents: function() {
                this.map.addListener('dragstart', () => {
                    this.isDragging = true;
                    this.infoWindow.close();
                    
                    if (this.updateTimeout) {
                        clearTimeout(this.updateTimeout);
                        this.updateTimeout = null;
                    }
                });

                this.map.addListener('dragend', () => {
                    this.isDragging = false;
                    
                    if (this.updateTimeout) {
                        clearTimeout(this.updateTimeout);
                    }
                    
                    this.updateTimeout = setTimeout(() => {
                        this.updateLocationMap(this.map.getCenter());
                    }, 500);
                });

                this.map.addListener('zoom_changed', () => {
                    if (this.updateTimeout) {
                        clearTimeout(this.updateTimeout);
                    }
                    
                    if (!this.isDragging) {
                        this.updateTimeout = setTimeout(() => {
                            this.updateLocationMap(this.map.getCenter());
                        }, 500);
                    }
                });

                this.map.addListener('center_changed', () => {
                    if (this.centerMarker && !this.isDragging) {
                        this.centerMarker.style.animation = 'none';
                        setTimeout(() => {
                            this.centerMarker.style.animation = 'markerBounce 0.3s ease';
                        }, 10);
                    }
                });

                this.map.addListener('click', (event) => {
                    this.infoWindow.close();
                    this.updateLocationMap(event.latLng);
                });
            },

            getCurrentLocation: function() {
                if (navigator.geolocation) {
                    const addressDisplay = document.getElementById('propertyAddressDisplay');
                    if (addressDisplay) {
                        addressDisplay.innerHTML = '<span class="loading">Getting your location...</span>';
                    }
                    
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const pos = {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude
                            };
                            this.map.panTo(pos);
                            this.map.setZoom(18);
                            setTimeout(() => {
                                this.updateLocationMap(new google.maps.LatLng(pos.lat, pos.lng));
                            }, 500);
                        },
                        (error) => {
                            console.log('Geolocation failed:', error);
                            const addressDisplay = document.getElementById('propertyAddressDisplay');
                            if (addressDisplay) {
                                addressDisplay.textContent = 'Using default location (Colombo)';
                            }
                            this.updateLocationMap(this.map.getCenter());
                        },
                        { 
                            timeout: 10000,
                            enableHighAccuracy: true,
                            maximumAge: 0
                        }
                    );
                } else {
                    this.updateLocationMap(this.map.getCenter());
                }
            },

            updateLocationMap: function(location, place = null) {
                if (!location || !this.geocoder) return;
                
                const lat = location.lat();
                const lng = location.lng();

                if (this.lastGeocodedPosition) {
                    const latDiff = Math.abs(this.lastGeocodedPosition.lat - lat);
                    const lngDiff = Math.abs(this.lastGeocodedPosition.lng - lng);
                    if (latDiff < 0.000001 && lngDiff < 0.000001) {
                        return;
                    }
                }

                this.lastGeocodedPosition = { lat, lng };

                this.tempLocation = { 
                    lat, 
                    lng, 
                    address: '',
                    street: '',
                    city: '',
                    district: '',
                    country: '',
                    placeName: ''
                };

                const coordsDisplay = document.getElementById('propertyCoordinatesDisplay');
                if (coordsDisplay) {
                    coordsDisplay.textContent = `Coordinates: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }

                const addressDisplay = document.getElementById('propertyAddressDisplay');
                if (addressDisplay) {
                    addressDisplay.innerHTML = '<span class="loading">Loading address...</span>';
                }

                if (place && place.name) {
                    this.processPlaceData(place, addressDisplay);
                    return;
                }

                this.geocoder.geocode({ 
                    location,
                    language: 'en'
                }, (results, status) => {
                    const confirmBtn = document.getElementById('propertyConfirmBtn');
                    
                    if (status === 'OK' && results && results.length > 0) {
                        this.processGeocodeResults(results[0], addressDisplay);
                        if (confirmBtn && !this.isViewerMode) confirmBtn.disabled = false;
                    } else {
                        console.log('Geocoding failed:', status);
                        if (addressDisplay) {
                            addressDisplay.textContent = 'Address not found - drag map to adjust location';
                            addressDisplay.classList.remove('loading');
                        }
                        this.tempLocation.address = 'Location selected (address not available)';
                        if (confirmBtn && !this.isViewerMode) confirmBtn.disabled = false;
                    }
                });
            },

            processPlaceData: function(place, addressDisplay) {
                this.tempLocation.address = place.formatted_address;
                this.tempLocation.placeName = place.name;
                
                const components = place.address_components;
                components.forEach(component => {
                    const types = component.types;
                    if (types.includes('route') || types.includes('street_address')) {
                        this.tempLocation.street = component.long_name;
                    }
                    if (types.includes('sublocality') || types.includes('locality')) {
                        this.tempLocation.city = component.long_name;
                    }
                    if (types.includes('administrative_area_level_2')) {
                        this.tempLocation.district = component.long_name;
                    }
                    if (types.includes('country')) {
                        this.tempLocation.country = component.long_name;
                    }
                });

                if (addressDisplay) {
                    let displayHTML = '';
                    if (this.tempLocation.placeName) {
                        displayHTML += `<div class="place-name-highlight">${this.tempLocation.placeName}</div>`;
                    }
                    displayHTML += this.tempLocation.address;
                    addressDisplay.innerHTML = displayHTML;
                    addressDisplay.classList.remove('loading');
                }
            },

            processGeocodeResults: function(result, addressDisplay) {
                this.tempLocation.address = result.formatted_address;
                
                const components = result.address_components;
                let placeName = '';
                
                components.forEach(component => {
                    const types = component.types;
                    if (types.includes('establishment') || types.includes('point_of_interest')) {
                        placeName = component.long_name;
                    }
                    if (types.includes('route') || types.includes('street_address')) {
                        this.tempLocation.street = component.long_name;
                    }
                    if (types.includes('sublocality') || types.includes('locality')) {
                        this.tempLocation.city = component.long_name;
                    }
                    if (types.includes('administrative_area_level_2')) {
                        this.tempLocation.district = component.long_name;
                    }
                    if (types.includes('country')) {
                        this.tempLocation.country = component.long_name;
                    }
                });

                if (placeName) {
                    this.tempLocation.placeName = placeName;
                }

                if (addressDisplay) {
                    let displayHTML = '';
                    if (placeName) {
                        displayHTML += `<div class="place-name-highlight">${placeName}</div>`;
                    }
                    displayHTML += this.tempLocation.address;
                    addressDisplay.innerHTML = displayHTML;
                    addressDisplay.classList.remove('loading');
                }
            },

            confirmLocationMap: function() {
                if (!this.tempLocation) {
                    alert('Please wait for the location to load.');
                    return;
                }

                this.selectedLocation = { ...this.tempLocation };
                this.infoWindow.close();

                const lat = this.selectedLocation.lat;
                const lng = this.selectedLocation.lng;
                
                // Store in hidden inputs for form submission
                document.getElementById('property-map-lat').value = lat;
                document.getElementById('property-map-lng').value = lng;
                document.getElementById('property-map-address').value = this.selectedLocation.address;
                document.getElementById('property-map-place-name').value = this.selectedLocation.placeName || '';
                
                console.log('Location data saved to hidden inputs:', {
                    lat: lat,
                    lng: lng,
                    address: this.selectedLocation.address,
                    placeName: this.selectedLocation.placeName
                });

                this.updatePopupDisplay();
                this.showPopup();
                this.showConfirmedLocation(true);
                this.createConfirmedMap();
            },

            createConfirmedMap: function() {
                if (!this.selectedLocation) return;
                
                const confirmedMapElement = document.getElementById('confirmedLocationMap');
                if (!confirmedMapElement) return;
                
                confirmedMapElement.innerHTML = '';
                
                const confirmedMap = new google.maps.Map(confirmedMapElement, {
                    center: { lat: this.selectedLocation.lat, lng: this.selectedLocation.lng },
                    zoom: 16,
                    zoomControl: true,
                    mapTypeControl: false,
                    scaleControl: false,
                    streetViewControl: false,
                    rotateControl: false,
                    fullscreenControl: false,
                    gestureHandling: 'cooperative',
                    clickableIcons: false,
                    styles: [
                        {
                            "featureType": "poi",
                            "elementType": "labels",
                            "stylers": [{ "visibility": "on" }]
                        },
                        {
                            "featureType": "poi.business",
                            "stylers": [{ "visibility": "off" }]
                        }
                    ]
                });
                
                const confirmedMarker = new google.maps.Marker({
                    position: { lat: this.selectedLocation.lat, lng: this.selectedLocation.lng },
                    map: confirmedMap,
                    title: this.selectedLocation.placeName || 'Selected Location',
                    animation: google.maps.Animation.DROP,
                    icon: {
                        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                            <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 0C12.27 0 6 6.27 6 14c0 10.5 14 26 14 26s14-15.5 14-26C34 6.27 27.73 0 20 0z" fill="#ea4335"/>
                                <circle cx="20" cy="14" r="6" fill="white"/>
                            </svg>
                        `),
                        scaledSize: new google.maps.Size(40, 40),
                        anchor: new google.maps.Point(20, 40)
                    }
                });
                
                const infoWindow = new google.maps.InfoWindow({
                    content: `
                        <div style="padding: 10px; max-width: 200px;">
                            <div style="font-weight: bold; color: #1976d2; margin-bottom: 5px;">
                                ${this.selectedLocation.placeName || 'Selected Location'}
                            </div>
                            <div style="font-size: 12px; color: #666;">
                                ${this.selectedLocation.address}
                            </div>
                        </div>
                    `
                });
                
                confirmedMarker.addListener('click', () => {
                    infoWindow.open(confirmedMap, confirmedMarker);
                });
                
                this.confirmedMap = confirmedMap;
                this.confirmedMarker = confirmedMarker;
            },

            updatePopupDisplay: function() {
                const selectedAddressText = document.getElementById('propertySelectedAddressText');
                const selectedCoordsText = document.getElementById('propertySelectedCoordsText');
                
                if (selectedAddressText) {
                    let addressHTML = '';
                    if (this.selectedLocation.placeName) {
                        addressHTML += `<div class="place-name-highlight" style="margin-bottom: 10px;">${this.selectedLocation.placeName}</div>`;
                    }
                    addressHTML += `
                        <div style="margin-bottom: 10px;">
                            <strong>📍 Selected Address:</strong><br>
                            ${this.selectedLocation.address}
                        </div>
                        <div style="background: #f0f8ff; padding: 10px; border-radius: 6px; border-left: 4px solid #2196f3; font-size: 14px;">
                            <strong>✅ Location Confirmed</strong><br>
                            Map coordinates saved successfully.
                        </div>
                    `;
                    selectedAddressText.innerHTML = addressHTML;
                }
                
                if (selectedCoordsText) {
                    selectedCoordsText.textContent = `Coordinates: ${this.selectedLocation.lat.toFixed(6)}, ${this.selectedLocation.lng.toFixed(6)}`;
                }

                this.updateAddressDetail('propertyStreetDetail', 'propertyStreetValue', this.selectedLocation.street);
                this.updateAddressDetail('propertyCityDetail', 'propertyCityValue', this.selectedLocation.city);
                this.updateAddressDetail('propertyDistrictDetail', 'propertyDistrictValue', this.selectedLocation.district);
                this.updateAddressDetail('propertyCountryDetail', 'propertyCountryValue', this.selectedLocation.country);
            },

            updateAddressDetail: function(detailId, valueId, value) {
                const detailElement = document.getElementById(detailId);
                const valueElement = document.getElementById(valueId);
                if (detailElement && valueElement) {
                    detailElement.style.display = value ? 'flex' : 'none';
                    valueElement.textContent = value || '';
                }
            },

            showPopup: function() {
                const popupOverlay = document.getElementById('propertyPopupOverlay');
                const selectedLocationDisplay = document.getElementById('propertySelectedLocationDisplay');
                
                if (popupOverlay) popupOverlay.classList.add('show');
                if (selectedLocationDisplay) selectedLocationDisplay.classList.add('show');
            },

            closePopupMap: function() {
                const popupOverlay = document.getElementById('propertyPopupOverlay');
                const selectedLocationDisplay = document.getElementById('propertySelectedLocationDisplay');
                
                if (popupOverlay) popupOverlay.classList.remove('show');
                if (selectedLocationDisplay) selectedLocationDisplay.classList.remove('show');
            },

            showConfirmedLocation: function(show) {
                if (!this.confirmedLocationContainer) return;
                
                if (show && this.selectedLocation) {
                    const confirmedLocationName = document.getElementById('confirmedLocationName');
                    const confirmedLocationAddress = document.getElementById('confirmedLocationAddress');
                    const confirmedLocationCoords = document.getElementById('confirmedLocationCoords');
                    
                    if (confirmedLocationName) {
                        confirmedLocationName.textContent = this.selectedLocation.placeName || 'Selected Location';
                    }
                    
                    if (confirmedLocationAddress) {
                        confirmedLocationAddress.textContent = this.selectedLocation.address;
                    }
                    
                    if (confirmedLocationCoords) {
                        confirmedLocationCoords.textContent = `${this.selectedLocation.lat.toFixed(6)}, ${this.selectedLocation.lng.toFixed(6)}`;
                    }
                    
                    this.confirmedLocationContainer.classList.add('show');
                } else {
                    this.confirmedLocationContainer.classList.remove('show');
                }
            },

            retryLoad: function() {
                this.retryCount = 0;
                this.initialized = false;
                this.init();
            },

            setViewerLocation: function(lat, lng, address) {
                if (!this.initialized) {
                    console.error('Map not initialized yet');
                    return;
                }
                
                const location = new google.maps.LatLng(lat, lng);
                this.map.panTo(location);
                this.map.setZoom(18);
                
                if (address) {
                    const addressDisplay = document.getElementById('propertyAddressDisplay');
                    if (addressDisplay) {
                        addressDisplay.textContent = address;
                    }
                }
                
                setTimeout(() => {
                    this.updateLocationMap(location);
                }, 500);
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => PropertyMap.init(), 500);
            });
        } else {
            setTimeout(() => PropertyMap.init(), 500);
        }
    })();
    </script>