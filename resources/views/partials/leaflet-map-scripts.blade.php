<script>
    (function () {
        var leafletCss = @js(asset('vendor/leaflet/leaflet.css'));
        var assetMapCss = @js(asset('vendor/leaflet/asset-maps.css'));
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
                if (!element || element._leaflet_id) return;

                var map = L.map(element, { scrollWheelZoom: true }).setView([-7.388, 109.363], 11);
                addTileLayer(L, map);
                L.control.scale({ imperial: false }).addTo(map);

                var layers = {};
                var group = L.featureGroup();

                function buildPopup(asset) {
                    var popup = document.createElement('div');
                    popup.className = 'asset-map-popup';

                    var title = document.createElement('div');
                    title.className = 'asset-map-popup__title';
                    title.textContent = asset.name;
                    popup.appendChild(title);

                    var code = document.createElement('div');
                    code.className = 'asset-map-popup__code';
                    code.textContent = asset.assets_number;
                    popup.appendChild(code);

                    [
                        ['Kategori', asset.category],
                        ['Kondisi', asset.condition],
                        ['Penanggung jawab', asset.holder],
                        ['Alamat', asset.address],
                        ['Luas area', asset.area ? Math.round(asset.area).toLocaleString('id-ID') + ' m²' : null],
                    ].forEach(function (row) {
                        if (! row[1]) return;

                        var line = document.createElement('div');
                        line.className = 'asset-map-popup__row';
                        line.textContent = row[0] + ': ' + row[1];
                        popup.appendChild(line);
                    });

                    var link = document.createElement('a');
                    link.className = 'asset-map-popup__link';
                    link.href = asset.url;
                    link.textContent = 'Lihat detail aset';
                    popup.appendChild(link);

                    return popup;
                }

                assets.forEach(function (asset) {
                    var popup = buildPopup(asset);
                    var layer = null;

                    if (asset.latitude !== null && asset.longitude !== null) {
                        var marker = L.marker([asset.latitude, asset.longitude]);
                        marker.bindPopup(popup, { maxWidth: 300 });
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

                        if (!layer) {
                            polygon.bindPopup(popup, { maxWidth: 300 });
                            layer = polygon;
                        }

                        polygon.bindTooltip(asset.name, { sticky: true });
                        polygon.addTo(group);
                    }

                    if (layer) {
                        layers[asset.id] = layer;
                    }
                });

                group.addTo(map);

                var bounds = group.getBounds();

                if (bounds.isValid()) {
                    if (assets.length === 1 && layers[assets[0].id] && typeof layers[assets[0].id].getLatLng === 'function') {
                        map.setView(layers[assets[0].id].getLatLng(), 16);
                    } else {
                        map.fitBounds(bounds.pad(0.18));
                    }
                }

                window.focusAssetMarker = function (id) {
                    var layer = layers[id];

                    if (!layer) return;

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
            }).catch(function (error) {
                console.warn(error);
            });
        };
    })();
</script>
