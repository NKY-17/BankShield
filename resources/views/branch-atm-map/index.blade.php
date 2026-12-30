@extends('layouts.staff')

@section('title', 'Branches & ATMs')

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    .branch-page {
        color: #102442;
    }

    .branch-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .branch-header h2 {
        font-family: Georgia, serif;
        font-size: 27px;
        margin: 0 0 7px;
        color: #102442;
    }

    .branch-header p {
        color: #778397;
        margin: 0;
        font-size: 13px;
    }

    .demo-notice {
        background: #fff8e8;
        border: 1px solid #ead9ad;
        color: #80621d;
        border-radius: 9px;
        padding: 12px 15px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .branch-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .branch-stat {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(16, 36, 66, .04);
    }

    .branch-stat span {
        color: #8490a1;
        font-size: 12px;
    }

    .branch-stat strong {
        display: block;
        color: #102442;
        font-size: 25px;
        margin-top: 6px;
    }

    .branch-toolbar {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .branch-search {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .branch-search input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        outline: none;
        font-size: 13px;
        color: #102442;
        background: #fff;
    }

    .branch-search input:focus {
        border-color: #b99548;
        box-shadow: 0 0 0 3px rgba(185,149,72,.12);
    }

    .branch-filters {
        display: flex;
        gap: 7px;
    }

    .branch-filter {
        border: 1px solid #dfe5ed;
        background: #fff;
        color: #59677b;
        padding: 10px 15px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .branch-filter.active {
        background: #102442;
        border-color: #102442;
        color: #fff;
    }

    .branch-content {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
        gap: 18px;
        align-items: stretch;
    }

    .branch-map-panel,
    .branch-list-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(16,36,66,.04);
    }

    .branch-panel-heading {
        padding: 17px 19px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .branch-panel-heading h3 {
        font-size: 14px;
        margin: 0;
        color: #102442;
    }

    .branch-panel-heading span {
        font-size: 11px;
        color: #8792a2;
    }

    #branchMap {
        width: 100%;
        height: 520px;
        z-index: 1;
    }

    .branch-list {
        padding: 10px;
        max-height: 520px;
        overflow-y: auto;
    }

    .location-card {
        border: 1px solid #edf0f4;
        border-radius: 9px;
        padding: 14px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: .2s;
    }

    .location-card:hover,
    .location-card.selected {
        border-color: #b99548;
        background: #fffdf8;
    }

    .location-card h4 {
        font-size: 13px;
        margin: 0 0 7px;
        color: #102442;
    }

    .location-card p {
        font-size: 11px;
        color: #7b8797;
        margin: 5px 0;
        line-height: 1.5;
    }

    .location-type {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .type-branch {
        background: #eaf0fb;
        color: #254d88;
    }

    .type-atm {
        background: #e8f5ee;
        color: #247447;
    }

    .location-actions {
        display: flex;
        gap: 12px;
        margin-top: 10px;
    }

    .location-actions a {
        font-size: 11px;
        font-weight: 600;
        color: #9b7834;
        text-decoration: none;
    }

    .location-actions a:hover {
        text-decoration: underline;
    }

    .map-marker {
        width: 32px;
        height: 32px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        display: flex;
        justify-content: center;
        align-items: center;
        border: 2px solid #fff;
        box-shadow: 0 2px 7px rgba(0,0,0,.3);
        color: white;
        font-size: 14px;
        font-weight: bold;
    }

    .map-marker span {
        transform: rotate(45deg);
    }

    .marker-branch {
        background: #244c85;
    }

    .marker-atm {
        background: #258454;
    }

    .empty-locations {
        text-align: center;
        color: #8a95a4;
        padding: 35px 15px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .branch-content {
            grid-template-columns: 1fr;
        }

        #branchMap {
            height: 400px;
        }

        .branch-list {
            max-height: 400px;
        }
    }

    @media (max-width: 600px) {
        .branch-stats {
            grid-template-columns: 1fr;
        }

        .branch-toolbar {
            align-items: stretch;
        }

        .branch-filters {
            overflow-x: auto;
        }

        .branch-filter {
            white-space: nowrap;
        }

        #branchMap {
            height: 350px;
        }
    }
</style>

<div class="branch-page">

    <div class="branch-header">
        <div>
            <h2>Branches & ATMs</h2>
            <p>Find banking locations and ATM services across Dhaka.</p>
        </div>
    </div>

    <div class="demo-notice">
        <strong>Demo environment:</strong>
        All locations and contact details shown on this page are fictional
        sample data created for the BankShield project demonstration.
    </div>

    <div class="branch-stats">

        <div class="branch-stat">
            <span>Total Locations</span>
            <strong id="totalCount">{{ $branchCount + $atmCount }}</strong>
        </div>

        <div class="branch-stat">
            <span>Bank Branches</span>
            <strong>{{ $branchCount }}</strong>
        </div>

        <div class="branch-stat">
            <span>ATMs</span>
            <strong>{{ $atmCount }}</strong>
        </div>

    </div>

    <div class="branch-toolbar">

        <div class="branch-search">
            <input
                type="text"
                id="locationSearch"
                placeholder="Search by location, branch or address..."
            >
        </div>

        <div class="branch-filters">
            <button class="branch-filter active" data-filter="all">
                All Locations
            </button>

            <button class="branch-filter" data-filter="branch">
                Branches
            </button>

            <button class="branch-filter" data-filter="atm">
                ATMs
            </button>
        </div>

    </div>

    <div class="branch-content">

        <div class="branch-map-panel">

            <div class="branch-panel-heading">
                <h3>Location Map</h3>
                <span>Dhaka, Bangladesh</span>
            </div>

            <div id="branchMap"></div>

        </div>

        <div class="branch-list-panel">

            <div class="branch-panel-heading">
                <h3>Available Locations</h3>
                <span id="resultCount">{{ $locations->count() }} results</span>
            </div>

            <div class="branch-list" id="locationList"></div>

        </div>

    </div>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const locations = @json($locations);

    let activeFilter = 'all';
    let markers = [];
    let selectedCode = null;

    const searchInput = document.getElementById('locationSearch');
    const locationList = document.getElementById('locationList');
    const resultCount = document.getElementById('resultCount');

    const map = L.map('branchMap').setView([23.7806, 90.4070], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    const markerLayer = L.featureGroup().addTo(map);

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function getFilteredLocations() {
        const search = searchInput.value.toLowerCase().trim();

        return locations.filter(function (location) {

            const matchesType =
                activeFilter === 'all' || location.type === activeFilter;

            const searchableText = [
                location.name,
                location.address,
                location.city,
                location.code
            ].join(' ').toLowerCase();

            const matchesSearch = searchableText.includes(search);

            return matchesType && matchesSearch;
        });
    }

    function createMarker(location) {

        const isBranch = location.type === 'branch';

        const icon = L.divIcon({
            className: '',
            html: `
                <div class="map-marker ${isBranch ? 'marker-branch' : 'marker-atm'}">
                    <span>${isBranch ? 'B' : 'A'}</span>
                </div>
            `,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -30]
        });

        const marker = L.marker(
            [Number(location.latitude), Number(location.longitude)],
            { icon: icon }
        );

        const directionsUrl =
            'https://www.google.com/maps/dir/?api=1&destination=' +
            encodeURIComponent(location.latitude + ',' + location.longitude);

        marker.bindPopup(`
            <strong>${escapeHtml(location.name)}</strong><br>
            ${escapeHtml(location.address)}<br>
            <a href="${directionsUrl}" target="_blank" rel="noopener noreferrer">
                Get Directions
            </a>
        `);

        marker.on('click', function () {
            selectLocation(location.code, false);
        });

        return marker;
    }

    function renderMarkers(filteredLocations) {

        markerLayer.clearLayers();
        markers = [];

        filteredLocations.forEach(function (location) {
            const marker = createMarker(location);

            marker.addTo(markerLayer);

            markers.push({
                code: location.code,
                marker: marker
            });
        });

        if (filteredLocations.length > 0) {
            map.fitBounds(markerLayer.getBounds(), {
                padding: [35, 35],
                maxZoom: 14
            });
        } else {
            map.setView([23.7806, 90.4070], 12);
        }
    }

    function renderList(filteredLocations) {

        locationList.innerHTML = '';

        resultCount.textContent =
            filteredLocations.length + ' results';

        if (filteredLocations.length === 0) {
            locationList.innerHTML = `
                <div class="empty-locations">
                    No matching locations found.
                    <br><br>
                    Try another search or filter.
                </div>
            `;
            return;
        }

        filteredLocations.forEach(function (location) {

            const isBranch = location.type === 'branch';

            const card = document.createElement('div');

            card.className =
                'location-card' +
                (selectedCode === location.code ? ' selected' : '');

            const directionsUrl =
                'https://www.google.com/maps/dir/?api=1&destination=' +
                encodeURIComponent(location.latitude + ',' + location.longitude);

            const mapUrl =
                'https://www.openstreetmap.org/?mlat=' +
                encodeURIComponent(location.latitude) +
                '&mlon=' +
                encodeURIComponent(location.longitude) +
                '#map=16/' +
                encodeURIComponent(location.latitude) +
                '/' +
                encodeURIComponent(location.longitude);

            card.innerHTML = `
                <span class="location-type ${isBranch ? 'type-branch' : 'type-atm'}">
                    ${isBranch ? 'Branch' : 'ATM'}
                </span>

                <h4>${escapeHtml(location.name)}</h4>

                <p>⌖ ${escapeHtml(location.address)}</p>

                <p>◷ ${escapeHtml(location.opening_hours || 'Hours not specified')}</p>

                ${location.phone
                    ? `<p>☎ ${escapeHtml(location.phone)}</p>`
                    : ''
                }

                <div class="location-actions">
                    <a href="${directionsUrl}" target="_blank" rel="noopener noreferrer">
                        Get Directions
                    </a>

                    <a href="${mapUrl}" target="_blank" rel="noopener noreferrer">
                        View on OpenStreetMap
                    </a>
                </div>
            `;

            card.addEventListener('click', function (event) {

                if (event.target.closest('a')) {
                    return;
                }

                selectLocation(location.code, true);
            });

            locationList.appendChild(card);
        });
    }

    function selectLocation(code, openPopup) {

        const location = locations.find(function (item) {
            return item.code === code;
        });

        if (!location) {
            return;
        }

        selectedCode = code;

        map.setView([
            Number(location.latitude),
            Number(location.longitude)
        ], 16);

        const markerData = markers.find(function (item) {
            return item.code === code;
        });

        if (markerData && openPopup) {
            markerData.marker.openPopup();
        }

        renderList(getFilteredLocations());
    }

    function refreshLocations() {

        const filteredLocations = getFilteredLocations();

        renderMarkers(filteredLocations);
        renderList(filteredLocations);
    }

    searchInput.addEventListener('input', refreshLocations);

    document.querySelectorAll('.branch-filter').forEach(function (button) {

        button.addEventListener('click', function () {

            document.querySelectorAll('.branch-filter').forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            activeFilter = button.dataset.filter;
            selectedCode = null;

            refreshLocations();
        });
    });

    refreshLocations();

    setTimeout(function () {
        map.invalidateSize();
    }, 300);

});
</script>

@endsection
