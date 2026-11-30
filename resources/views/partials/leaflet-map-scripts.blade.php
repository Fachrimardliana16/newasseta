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
                    var point = event.latlng;

                    if (marker) {
                        marker.setLatLng(point);
                    } else {
                        marker = L.marker(point).addTo(map);
                        root._assetMarker = marker;
                    }

                    component.set('form.latitude', point.lat.toFixed(7));
                    component.set('form.longitude', point.lng.toFixed(7));
                });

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

        window.initAssetMap = function (root, assets) {
            window.ensureLeaflet().then(function (L) {
                var element = root.querySelector('[data-asset-map]');
                if (!element || element._leaflet_id) return;

                var map = L.map(element, { scrollWheelZoom: true }).setView([-7.388, 109.363], 11);
                addTileLayer(L, map);
                L.control.scale({ imperial: false }).addTo(map);

                var markers = {};
                var group = L.featureGroup();

                assets.forEach(function (asset) {
                    var marker = L.marker([asset.latitude, asset.longitude]);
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

                    marker.bindPopup(popup, { maxWidth: 300 });
                    marker.bindTooltip(asset.name, { direction: 'top', offset: [0, -28] });
                    marker.addTo(group);

                    markers[asset.id] = marker;
                });

                group.addTo(map);

                if (assets.length === 1) {
                    map.setView([assets[0].latitude, assets[0].longitude], 16);
                } else if (assets.length > 1) {
                    map.fitBounds(group.getBounds().pad(0.18));
                }

                window.focusAssetMarker = function (id) {
                    var marker = markers[id];

                    if (!marker) return;

                    map.setView(marker.getLatLng(), 16, { animate: true });
                    marker.openPopup();
                };

                window.setTimeout(function () { map.invalidateSize(); }, 120);
            }).catch(function (error) {
                console.warn(error);
            });
        };
    })();
</script>
