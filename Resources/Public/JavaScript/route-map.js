(() => {
  const defaultRouteColor = '#5c6824';

  const parseJson = (value, fallback) => {
    try {
      return value ? JSON.parse(value) : fallback;
    } catch (error) {
      return fallback;
    }
  };

  const escapeHtml = (value) => String(value || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');

  const normalizeHexColor = (value) => {
    const color = String(value || '').trim();
    return /^#[0-9a-fA-F]{6}$/.test(color) ? color : '';
  };

  const normalizePoint = (point) => {
    if (!Array.isArray(point) || point.length < 2) {
      return null;
    }

    const lat = Number(point[0]);
    const lng = Number(point[1]);
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
      return null;
    }

    if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
      return null;
    }

    return [lat, lng];
  };

  const pointFromDataset = (latValue, lngValue) => {
    const lat = Number(latValue);
    const lng = Number(lngValue);
    if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
      return null;
    }

    if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
      return null;
    }

    return [lat, lng];
  };

  const createStopIcon = (index) => {
    if (!window.L) {
      return undefined;
    }
    return L.divIcon({
      className: 'hiking-routes-route-marker',
      html: `<span>${index}</span>`,
      iconSize: [30, 30],
      iconAnchor: [15, 15]
    });
  };

  const createEndpointIcon = (type, iconUrl) => {
    if (!window.L) {
      return undefined;
    }

    if (iconUrl) {
      return L.icon({
        iconUrl,
        iconSize: [42, 42],
        iconAnchor: [21, 42],
        popupAnchor: [0, -36],
        className: `hiking-routes-route-endpoint-image hiking-routes-route-endpoint-image--${type}`
      });
    }

    const label = type === 'start' ? 'Start' : 'Ziel';
    return L.divIcon({
      className: `hiking-routes-route-endpoint hiking-routes-route-endpoint--${type}`,
      html: `<span>${label}</span>`,
      iconSize: [56, 34],
      iconAnchor: [28, 34],
      popupAnchor: [0, -28]
    });
  };

  const addEndpointMarker = (map, point, label, type, iconUrl, bounds) => {
    if (!point) {
      return;
    }

    const marker = L.marker(point, {
      icon: createEndpointIcon(type, iconUrl),
      keyboard: true,
      title: label
    }).addTo(map);

    marker.bindPopup(`<strong>${escapeHtml(label)}</strong>`);
    bounds.push(point);
  };

  const initMap = (element) => {
    if (!window.L) {
      element.innerHTML = '<p class="hiking-routes-route-map__fallback">Die Kartenbibliothek konnte nicht geladen werden.</p>';
      return;
    }

    const route = parseJson(element.dataset.route, [])
      .map((point) => normalizePoint(point))
      .filter((point) => point !== null);
    const waypoints = parseJson(element.dataset.waypoints, []);
    const zoom = Number.parseInt(element.dataset.zoom || '13', 10);
    const tileUrl = element.dataset.tileUrl || 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
    const attribution = element.dataset.tileAttribution || '© OpenStreetMap contributors';
    const cssRouteColor = getComputedStyle(element).getPropertyValue('--hiking-routes-route-primary').trim();
    const routeColor = normalizeHexColor(element.dataset.routeColor) || normalizeHexColor(cssRouteColor) || defaultRouteColor;
    const explicitStartPoint = pointFromDataset(element.dataset.startLat, element.dataset.startLng);
    const explicitEndPoint = pointFromDataset(element.dataset.endLat, element.dataset.endLng);
    const startPoint = explicitStartPoint || route[0] || null;
    const endPoint = explicitEndPoint || route[route.length - 1] || null;
    const fallbackCenter = startPoint || (waypoints[0] ? [Number(waypoints[0].lat), Number(waypoints[0].lng)] : [53.1977, 9.9750]);

    element.style.setProperty('--hiking-routes-route-primary', routeColor);

    const map = L.map(element, {
      scrollWheelZoom: false
    }).setView(fallbackCenter, zoom);

    L.tileLayer(tileUrl, {
      maxZoom: 19,
      attribution
    }).addTo(map);

    const bounds = [];

    if (route.length > 0) {
      const polyline = L.polyline(route, {
        color: routeColor,
        weight: 5,
        opacity: 0.9
      }).addTo(map);
      route.forEach((point) => bounds.push(point));
      if (route.length > 1) {
        map.fitBounds(polyline.getBounds(), { padding: [24, 24] });
      }
    }

    addEndpointMarker(
      map,
      startPoint,
      element.dataset.startLabel || 'Start',
      'start',
      element.dataset.startIconUrl || '',
      bounds
    );
    addEndpointMarker(
      map,
      endPoint,
      element.dataset.endLabel || 'Ziel',
      'end',
      element.dataset.endIconUrl || '',
      bounds
    );

    waypoints.forEach((waypoint, index) => {
      if (!Number.isFinite(Number(waypoint.lat)) || !Number.isFinite(Number(waypoint.lng))) {
        return;
      }
      const marker = L.marker([Number(waypoint.lat), Number(waypoint.lng)], {
        icon: createStopIcon(index + 1)
      }).addTo(map);
      const popup = `<strong>${escapeHtml(waypoint.title)}</strong>${waypoint.description ? `<br>${escapeHtml(waypoint.description)}` : ''}`;
      marker.bindPopup(popup);
      bounds.push([Number(waypoint.lat), Number(waypoint.lng)]);
    });

    if (bounds.length > 1) {
      map.fitBounds(L.latLngBounds(bounds), { padding: [24, 24] });
    }

    setTimeout(() => map.invalidateSize(), 150);
  };

  const boot = () => {
    document.querySelectorAll('.hiking-routes-route-map:not([data-hiking-routes-initialized])').forEach((element) => {
      element.dataset.hikingRoutesInitialized = '1';
      initMap(element);
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
