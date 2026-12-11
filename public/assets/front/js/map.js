'use strict';

function mapInitialize(properties) {
    const panel = document.getElementById('listing-map-panel');
    if (!panel) return;
    const points = (Array.isArray(properties) ? properties : []).flatMap(property => {
        if (String(property.latitude ?? '').trim() === '' || String(property.longitude ?? '').trim() === '') return [];
        const lat = Number(property.latitude);
        const lng = Number(property.longitude);
        if (!Number.isFinite(lat) || !Number.isFinite(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180 || (lat === 0 && lng === 0)) return [];
        return [{ property, lat, lng }];
    });

    const message = panel.querySelector('.rafa-map-message');
    const canvas = panel.querySelector('#main-map');
    if (window.activeMap) {
        window.activeMap.remove();
        window.activeMap = null;
    }
    panel.hidden = points.length === 0;
    message.hidden = true;
    canvas.hidden = false;
    const render = () => {
        if (!panel.open || panel.hidden || window.activeMap) return;
        if (!window.L) {
            canvas.hidden = true;
            message.hidden = false;
            return;
        }

        const map = L.map(canvas, { scrollWheelZoom: false, maxZoom: 19 });
        window.activeMap = map;
        const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        });
        tiles.on('tileerror', () => { message.hidden = false; });
        tiles.on('tileload', () => { message.hidden = true; });
        tiles.addTo(map);

        const markers = L.markerClusterGroup ? L.markerClusterGroup() : L.layerGroup();
        points.forEach(({ property, lat, lng }) => {
            const popup = document.createElement('div');
            const link = document.createElement('a');
            link.href = baseURL + '/property/' + encodeURIComponent(property.slug);
            link.textContent = property.title;
            popup.append(link);
            if (property.address) {
                const address = document.createElement('p');
                address.textContent = property.address;
                popup.append(address);
            }
            const marker = L.marker([lat, lng], {
                icon: L.divIcon({ className: 'rafa-map-pin', iconSize: [22, 22], iconAnchor: [11, 11] }),
                title: property.title,
            }).bindPopup(popup);
            markers.addLayer(marker);
        });

        markers.addTo(map);
        map.fitBounds(points.map(({ lat, lng }) => [lat, lng]), { padding: [26, 26], maxZoom: 15 });
    };

    panel.ontoggle = () => {
        if (panel.open) {
            render();
            window.activeMap?.invalidateSize({ pan: false });
        }
    };
    render();
}

document.addEventListener('DOMContentLoaded', () => mapInitialize(properties));
