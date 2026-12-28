<script>
    (function () {
        var leafletCss = @js(asset('vendor/leaflet/leaflet.css'));
        var assetMapCss = @js(asset('vendor/leaflet/asset-maps.css').'?v=2');
        var leafletJs = @js(asset('vendor/leaflet/leaflet.js'));

        function loadStylesheet(href, id) {
            if (document.getElementById(id)) return Promise.resolve();

            return new Promise(function (resolve) {
                var link = document.createElement('link');
                link.id = id;
                link.rel = 'stylesheet';
                link.href = href;
                link.onload = resolve;
                link.onerror = resolve;
                document.head.appendChild(link);
            });
        }

        window.ensureLeaflet = function () {
            if (window.L) return Promise.resolve(window.L);
            if (window.__leafletLoader) return window.__leafletLoader;

            window.__leafletLoader = Promise.all([
                loadStylesheet(leafletCss, 'leaflet-css'),
                loadStylesheet(assetMapCss, 'asset-map-css'),
                new Promise(function (resolve, reject) {
                    if (window.L) {
                        resolve(window.L);
                        return;
                    }

                    var script = document.createElement('script');
                    script.src = leafletJs;
                    script.onload = function () { resolve(window.L); };
                    script.onerror = function () {
                        window.__leafletLoader = null;
                        reject(new Error('Leaflet gagal dimuat.'));
                    };
                    document.head.appendChild(script);
                }),
            ]).then(function () {
                return window.L;
            });

            return window.__leafletLoader;
        };

        function addTileLayer(L, map) {
            return L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
            }).addTo(map);
        }

        window.initAssetMapPicker = function (root, latitude, longitude, component) {
            window.ensureLeaflet().then(function (L) {
                var element = root.querySelector('[data-map-picker]');
                if (!element || element._leaflet_id) return;

                var lat = latitude === null || latitude === '' ? null : Number(latitude);
                var lng = longitude === null || longitude === '' ? null : Number(longitude);
                var hasPoint = Number.isFinite(lat) && Number.isFinite(lng);
                var map = L.map(element, { scrollWheelZoom: true }).setView(
                    hasPoint ? [lat, lng] : [-7.388, 109.363],
                    hasPoint ? 16 : 11,
                );

                addTileLayer(L, map);
                root._assetMapPickerMap = map;

                var marker = hasPoint ? L.marker([lat, lng]).addTo(map) : null;
                root._assetMarker = marker;

                map.on('click', function (event) {
                    placeMarker(event.latlng);
                });

                function placeMarker(point) {
                    if (marker) {
                        marker.setLatLng(point);
                    } else {
                        marker = L.marker(point).addTo(map);
                        root._assetMarker = marker;
                    }

                    component.set('form.latitude', point.lat.toFixed(7));
                    component.set('form.longitude', point.lng.toFixed(7));
                }

                var locateControl = L.control({ position: 'topright' });

                locateControl.onAdd = function () {
                    var container = L.DomUtil.create('div', 'leaflet-bar');
                    var button = L.DomUtil.create('button', '', container);

                    button.type = 'button';
                    button.title = 'Gunakan lokasi saat ini';
                    button.setAttribute('aria-label', 'Gunakan lokasi saat ini');
                    button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.5"/><path d="M12 1v4M12 19v4M1 12h4M19 12h4"/></svg>';
                    button.style.cssText = 'display:flex;align-items:center;justify-content:center;width:30px;height:30px;padding:0;border:0;background:#fff;color:#1e293b;cursor:pointer;border-radius:5px;';

                    L.DomEvent.disableClickPropagation(container);
                    L.DomEvent.disableScrollPropagation(container);

                    L.DomEvent.on(button, 'click', function (event) {
                        L.DomEvent.preventDefault(event);

                        if (! navigator.geolocation) {
                            window.alert('Perangkat ini tidak mendukung lokasi GPS.');
                            return;
                        }

                        button.disabled = true;
                        button.style.opacity = '0.55';

                        function resetButton() {
                            button.disabled = false;
                            button.style.opacity = '1';
                        }

                        navigator.geolocation.getCurrentPosition(function (position) {
                            var point = L.latLng(position.coords.latitude, position.coords.longitude);

                            placeMarker(point);
                            map.setView(point, 17);
                            resetButton();
                        }, function () {
                            window.alert('Lokasi saat ini tidak bisa diambil. Pastikan izin lokasi aktif.');
                            resetButton();
                        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
                    });

                    return container;
                };

                locateControl.addTo(map);

                window.setTimeout(function () { map.invalidateSize(); }, 120);
            }).catch(function (error) {
                console.warn(error);
            });
        };

        window.clearAssetMapPicker = function (root, component) {
            if (root._assetMarker) {
                root._assetMapPickerMap?.removeLayer(root._assetMarker);
                root._assetMarker = null;
            }

            component.set('form.latitude', '');
            component.set('form.longitude', '');
        };

        window.initAssetBoundaryEditor = function (root, points, component) {
            window.ensureLeaflet().then(function (L) {
                var element = root.querySelector('[data-boundary-editor]');
                if (!element || element._leaflet_id) return;

                var vertices = (Array.isArray(points) ? points : [])
                    .map(function (point) { return [Number(point.lat), Number(point.lng)]; })
                    .filter(function (point) { return Number.isFinite(point[0]) && Number.isFinite(point[1]); });

                var status = root.querySelector('[data-boundary-status]');
                var map = L.map(element, { scrollWheelZoom: true }).setView([-7.388, 109.363], 12);
                addTileLayer(L, map);

                var markers = L.featureGroup().addTo(map);
                var polygon = null;

                function areaSquareMeters(ring) {
                    if (ring.length < 3) return 0;

                    var meanLat = ring.reduce(function (sum, point) { return sum + point[0]; }, 0) / ring.length * Math.PI / 180;
                    var radius = 6378137;
                    var cos = Math.cos(meanLat);
                    var projected = ring.map(function (point) {
                        return [
                            point[1] * Math.PI / 180 * radius * cos,
                            point[0] * Math.PI / 180 * radius,
                        ];
                    });
                    var total = 0;

                    for (var index = 0; index < projected.length; index++) {
                        var next = (index + 1) % projected.length;
                        total += projected[index][0] * projected[next][1] - projected[next][0] * projected[index][1];
                    }

                    return Math.abs(total) / 2;
                }

                function render(notify) {
                    markers.clearLayers();

                    vertices.forEach(function (point, index) {
                        L.circleMarker(point, {
                            radius: 5,
                            color: '#1d4ed8',
                            fillColor: '#3b82f6',
                            fillOpacity: 1,
                        }).bindTooltip(String(index + 1)).addTo(markers);
                    });

                    if (polygon) {
                        map.removeLayer(polygon);
                        polygon = null;
                    }

                    if (vertices.length >= 3) {
                        polygon = L.polygon(vertices, {
                            color: '#1d4ed8',
                            weight: 2,
                            fillColor: '#3b82f6',
                            fillOpacity: 0.2,
                        }).addTo(map);
                    }

                    if (status) {
                        status.textContent = vertices.length < 3
                            ? vertices.length + ' titik — minimal 3 titik'
                            : vertices.length + ' titik — luas ± ' + Math.round(areaSquareMeters(vertices)).toLocaleString('id-ID') + ' m²';
                    }

                    if (notify) {
                        component.set('boundaryPoints', vertices.map(function (point) {
                            return { lat: Number(point[0].toFixed(7)), lng: Number(point[1].toFixed(7)) };
                        }));
                    }
                }

                map.on('click', function (event) {
                    if (vertices.length >= 500) return;

                    vertices.push([event.latlng.lat, event.latlng.lng]);
                    render(true);
                });

                var undo = root.querySelector('[data-boundary-undo]');
                if (undo) {
                    undo.addEventListener('click', function () {
                        vertices.pop();
                        render(true);
                    });
                }

                var clear = root.querySelector('[data-boundary-clear]');
                if (clear) {
                    clear.addEventListener('click', function () {
                        vertices = [];
                        render(true);
                    });
                }

                if (vertices.length >= 2) {
                    map.fitBounds(L.latLngBounds(vertices).pad(0.25));
                }

                render(false);
                window.setTimeout(function () { map.invalidateSize(); }, 120);
            }).catch(function (error) {
                console.warn(error);
            });
        };

        window.initAssetBoundaryView = function (root, points) {
            window.ensureLeaflet().then(function (L) {
                var element = root.querySelector('[data-boundary-view]');
                if (!element || element._leaflet_id) return;

                var vertices = (Array.isArray(points) ? points : [])
                    .map(function (point) { return [Number(point.lat), Number(point.lng)]; })
                    .filter(function (point) { return Number.isFinite(point[0]) && Number.isFinite(point[1]); });

                if (vertices.length < 3) return;

                var map = L.map(element, { scrollWheelZoom: true });
                addTileLayer(L, map);

                var polygon = L.polygon(vertices, {
                    color: '#1d4ed8',
                    weight: 2,
                    fillColor: '#3b82f6',
                    fillOpacity: 0.2,
                }).addTo(map);

                map.fitBounds(polygon.getBounds().pad(0.2));
                window.setTimeout(function () { map.invalidateSize(); }, 120);
            }).catch(function (error) {
                console.warn(error);
            });
        };

        window.initAssetMap = function (root, assets) {
            window.ensureLeaflet().then(function (L) {
                var element = root.querySelector('[data-asset-map]');
                if (! element || element._leaflet_id) return;

                var map = L.map(element, { scrollWheelZoom: true }).setView([-7.388, 109.363], 11);
                addTileLayer(L, map);
                L.control.scale({ imperial: false }).addTo(map);

                var layers = {};
                var group = L.featureGroup().addTo(map);
                var fitTimer = null;
                var lastVisibleKey = null;

                function make(tag, className, text) {
                    var node = document.createElement(tag);

                    if (className) {
                        node.className = className;
                    }

                    if (typeof text === 'string') {
                        node.textContent = text;
                    }

                    return node;
                }

                function addIcon(node, path) {
                    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    svg.setAttribute('viewBox', '0 0 24 24');
                    svg.setAttribute('fill', 'none');
                    svg.setAttribute('stroke', 'currentColor');
                    svg.setAttribute('stroke-width', '1.8');
                    svg.setAttribute('aria-hidden', 'true');
                    svg.setAttribute('focusable', 'false');
                    svg.classList.add('asset-map-popup__icon');

                    var shape = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    shape.setAttribute('stroke-linecap', 'round');
                    shape.setAttribute('stroke-linejoin', 'round');
                    shape.setAttribute('d', path);
                    svg.appendChild(shape);
                    node.appendChild(svg);
                }

                function addRow(container, label, value) {
                    if (! value) return;

                    var row = make('div', 'asset-map-popup__row');
                    row.appendChild(make('span', 'asset-map-popup__label', label));
                    row.appendChild(make('span', 'asset-map-popup__value', value));
                    container.appendChild(row);
                }

                function popupPhoto(asset) {
                    if (! asset.photo_url) return null;

                    var media = make('div', 'asset-map-popup__media');
                    var image = document.createElement('img');
                    image.src = asset.photo_url;
                    image.alt = asset.name || 'Foto aset';
                    image.loading = 'lazy';
                    image.addEventListener('error', function () { media.remove(); });
                    media.appendChild(image);

                    return media;
                }

                function copyCoordinates(asset, button) {
                    if (asset.center_latitude === null || asset.center_longitude === null) return;

                    var text = Number(asset.center_latitude).toFixed(6) + ', ' + Number(asset.center_longitude).toFixed(6);
                    var original = button.textContent;

                    function markCopied() {
                        button.textContent = 'Tersalin';
                        window.setTimeout(function () { button.textContent = original; }, 1400);
                    }

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(markCopied).catch(function () {});
                        return;
                    }

                    var textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();

                    try {
                        document.execCommand('copy');
                        markCopied();
                    } catch (error) {}

                    textarea.remove();
                }

                function buildPopup(asset) {
                    var popup = make('div', 'asset-map-popup');

                    var photo = popupPhoto(asset);
                    if (photo) popup.appendChild(photo);

                    var body = make('div', 'asset-map-popup__body');
                    popup.appendChild(body);

                    var eyebrow = make('div', 'asset-map-popup__eyebrow');
                    if (asset.category) eyebrow.appendChild(make('span', 'asset-map-popup__category', asset.category));
                    if (asset.status) eyebrow.appendChild(make('span', 'asset-map-popup__status', asset.status));
                    if (asset.condition) eyebrow.appendChild(make('span', 'asset-map-popup__condition', asset.condition));
                    body.appendChild(eyebrow);

                    body.appendChild(make('h3', 'asset-map-popup__title', asset.name || 'Aset'));
                    body.appendChild(make('p', 'asset-map-popup__code', asset.assets_number || ''));

                    var details = make('div', 'asset-map-popup__details');
                    addRow(details, 'Kategori', asset.category);
                    addRow(details, 'Kondisi', asset.condition);
                    addRow(details, 'Status', asset.status);
                    addRow(details, 'Penanggung jawab', asset.holder);
                    addRow(details, 'Alamat', asset.address);
                    if (asset.area) {
                        addRow(details, 'Luas area', '± ' + Math.round(asset.area).toLocaleString('id-ID') + ' m²');
                    }
                    if (asset.latitude !== null && asset.longitude !== null) {
                        addRow(details, 'Koordinat', Number(asset.latitude).toFixed(6) + ', ' + Number(asset.longitude).toFixed(6));
                    }
                    var locationType = [];
                    if (asset.has_point) locationType.push('Titik koordinat');
                    if (asset.has_area) locationType.push('Batas area');
                    if (locationType.length) addRow(details, 'Jenis lokasi', locationType.join(' + '));
                    body.appendChild(details);

                    if (asset.latitude !== null && asset.longitude !== null) {
                        var coordinateRow = make('div', 'asset-map-popup__coordinate');
                        coordinateRow.appendChild(make('span', 'asset-map-popup__coordinate-value', Number(asset.latitude).toFixed(6) + ', ' + Number(asset.longitude).toFixed(6)));
                        var copyButton = make('button', 'asset-map-popup__copy', 'Salin koordinat');
                        copyButton.type = 'button';
                        copyButton.addEventListener('click', function () { copyCoordinates(asset, copyButton); });
                        coordinateRow.appendChild(copyButton);
                        body.appendChild(coordinateRow);
                    }

                    var actions = make('div', 'asset-map-popup__actions');

                    if (asset.url) {
                        var detailLink = make('a', 'asset-map-popup__button asset-map-popup__button--primary', 'Detail Aset');
                        detailLink.href = asset.url;
                        actions.appendChild(detailLink);
                    }

                    if (asset.edit_url) {
                        var editLink = make('a', 'asset-map-popup__button asset-map-popup__button--secondary', 'Edit Aset');
                        editLink.href = asset.edit_url;
                        actions.appendChild(editLink);
                    }

                    if (asset.google_maps_url) {
                        var mapsLink = make('a', 'asset-map-popup__button asset-map-popup__button--maps');
                        mapsLink.href = asset.google_maps_url;
                        mapsLink.target = '_blank';
                        mapsLink.rel = 'noopener noreferrer';
                        addIcon(mapsLink, 'M12 21s7-6.1 7-11a7 7 0 10-14 0c0 4.9 7 11 7 11z');
                        mapsLink.appendChild(document.createTextNode('Google Maps'));
                        actions.appendChild(mapsLink);
                    }

                    if (asset.google_maps_directions_url) {
                        var directionsLink = make('a', 'asset-map-popup__button asset-map-popup__button--ghost');
                        directionsLink.href = asset.google_maps_directions_url;
                        directionsLink.target = '_blank';
                        directionsLink.rel = 'noopener noreferrer';
                        addIcon(directionsLink, 'M3 12h18m0 0l-6-6m6 6l-6 6');
                        directionsLink.appendChild(document.createTextNode('Rute'));
                        actions.appendChild(directionsLink);
                    }

                    body.appendChild(actions);

                    return popup;
                }

                assets.forEach(function (asset) {
                    var popup = buildPopup(asset);
                    var layer = null;

                    if (asset.latitude !== null && asset.longitude !== null) {
                        var marker = L.marker([asset.latitude, asset.longitude]);
                        marker.bindPopup(popup, { maxWidth: 340, minWidth: 280, autoPanPadding: [24, 24] });
                        marker.bindTooltip(asset.name, { direction: 'top', offset: [0, -28] });
                        marker.addTo(group);
                        layer = marker;
                    }

                    if (Array.isArray(asset.boundary) && asset.boundary.length >= 3) {
                        var polygon = L.polygon(asset.boundary.map(function (point) {
                            return [point.lat, point.lng];
                        }), {
                            color: '#1d4ed8',
                            weight: 2,
                            fillColor: '#3b82f6',
                            fillOpacity: 0.18,
                        });

                        if (! layer) {
                            polygon.bindPopup(popup, { maxWidth: 340, minWidth: 280, autoPanPadding: [24, 24] });
                            layer = polygon;
                        }

                        polygon.bindTooltip(asset.name, { sticky: true });
                        polygon.addTo(group);
                    }

                    if (layer) {
                        layers[asset.id] = layer;
                    }
                });

                function fitVisibleLayers(animate) {
                    var visibleLayers = group.getLayers();

                    if (visibleLayers.length === 0) {
                        return;
                    }

                    var bounds = group.getBounds();

                    if (! bounds.isValid()) {
                        return;
                    }

                    if (visibleLayers.length === 1 && typeof visibleLayers[0].getLatLng === 'function') {
                        map.setView(visibleLayers[0].getLatLng(), 16, { animate: Boolean(animate) });
                    } else {
                        map.fitBounds(bounds.pad(0.18), { animate: Boolean(animate) });
                    }
                }

                window.syncAssetMapVisibility = function (ids) {
                    if (! Array.isArray(ids)) return;

                    var visible = {};
                    ids.forEach(function (id) { visible[String(id)] = true; });

                    Object.keys(layers).forEach(function (id) {
                        var layer = layers[id];

                        if (visible[id]) {
                            if (! group.hasLayer(layer)) group.addLayer(layer);
                        } else if (group.hasLayer(layer)) {
                            group.removeLayer(layer);
                        }
                    });

                    var visibleKey = ids.map(String).sort().join('|');

                    if (visibleKey === lastVisibleKey) {
                        return;
                    }

                    lastVisibleKey = visibleKey;
                    window.clearTimeout(fitTimer);
                    fitTimer = window.setTimeout(function () {
                        if (group.getLayers().length > 0) {
                            map.closePopup();
                            fitVisibleLayers(true);
                        }
                    }, 180);
                };

                lastVisibleKey = assets.map(function (asset) { return String(asset.id); }).sort().join('|');
                fitVisibleLayers(false);

                window.focusAssetMarker = function (id) {
                    var layer = layers[id];

                    if (! layer) return;

                    if (typeof layer.getLatLng === 'function') {
                        map.setView(layer.getLatLng(), 16, { animate: true });
                    } else {
                        map.fitBounds(layer.getBounds().pad(0.15), { animate: true });
                    }

                    if (layer.openPopup) {
                        layer.openPopup();
                    }
                };

                window.setTimeout(function () { map.invalidateSize(); }, 120);
                window.dispatchEvent(new CustomEvent('asset-map-ready'));
            }).catch(function (error) {
                console.warn(error);
            });
        };
    })();
</script>
