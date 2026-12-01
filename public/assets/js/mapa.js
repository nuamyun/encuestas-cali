/**
 * Mapas de Cali con Leaflet y OpenStreetMap.
 *
 * R5 - Puntos de atención fijos: todos los mapas muestran los 8 puntos de
 * atención (window.PUNTOS_ATENCION, que imprime el layout con los datos de
 * la tabla puntos_atencion). La oficina principal lleva un ícono distinto.
 *
 * Selector de ubicación (HU-04):
 * - Clic en el mapa o arrastrar el marcador fija la latitud y longitud.
 * - "Ubicar en el mapa" busca la dirección con Nominatim (OpenStreetMap);
 *   si no la encuentra, intenta con el barrio y deja el marcador para ajustarlo.
 * - Rechaza puntos fuera de los límites de Cali (los mismos del servidor).
 */
window.MapaCali = (function () {
    'use strict';

    /** Crea el mapa base de Cali con la capa de OpenStreetMap y los puntos de atención. */
    function crear(contenedor, cfg, zoom) {
        const limites = L.latLngBounds([cfg.latMin, cfg.lonMin], [cfg.latMax, cfg.lonMax]);
        const mapa = L.map(contenedor, { maxBounds: limites.pad(0.15), minZoom: 11, scrollWheelZoom: false })
            .setView([cfg.centroLat, cfg.centroLon], zoom || 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(mapa);

        agregarPuntos(mapa);
        setTimeout(function () { mapa.invalidateSize(); }, 200);

        return mapa;
    }

    /** Ventana emergente con un título en negrita y un detalle (sin HTML, contra XSS). */
    function popup(titulo, detalle) {
        const caja = document.createElement('div');
        const fuerte = document.createElement('strong');
        fuerte.textContent = titulo;
        caja.append(fuerte);
        if (detalle) {
            caja.append(document.createElement('br'), detalle);
        }
        return caja;
    }

    /**
     * R5: dibuja los puntos de atención fijos. Devuelve sus coordenadas.
     * @returns {L.LatLng[]}
     */
    function agregarPuntos(mapa) {
        const puntos = window.PUNTOS_ATENCION || [];
        return puntos.filter(function (p) { return p.latitud !== null; }).map(function (p) {
            const principal = Number(p.es_oficina_principal) === 1;
            const icono = L.divIcon({
                className: 'app-pin-punto' + (principal ? ' app-pin-principal' : ''),
                html: principal ? '★' : 'P',
                iconSize: principal ? [30, 30] : [26, 26],
                iconAnchor: principal ? [15, 15] : [13, 13],
                popupAnchor: [0, -14]
            });
            const latlng = L.latLng(Number(p.latitud), Number(p.longitud));
            L.marker(latlng, { icon: icono, zIndexOffset: 1000, keyboard: true, title: p.nombre })
                .addTo(mapa)
                .bindPopup(popup(p.nombre, principal ? 'Oficina principal · punto de atención' : 'Punto de atención'));
            return latlng;
        });
    }

    /**
     * Mapa de solo consulta: puntos de atención y, si se pasan, marcadores de
     * solicitudes. Con "numerados" cada marcador muestra su orden de visita.
     * @param {{contenedor: string, config: object, marcadores?: {lat: number, lon: number, titulo: string, detalle: string, orden?: number, riesgo?: boolean}[], numerados?: boolean}} opts
     */
    function vista(opts) {
        const mapa = crear(opts.contenedor, opts.config, 12);
        const coords = (opts.marcadores || []).map(function (m) {
            const opciones = {};
            if (opts.numerados && m.orden) {
                opciones.icon = L.divIcon({
                    className: 'app-pin-orden' + (m.riesgo ? ' app-pin-riesgo' : ''),
                    html: String(m.orden),
                    iconSize: [24, 24],
                    iconAnchor: [12, 12],
                    popupAnchor: [0, -12]
                });
            }
            L.marker([m.lat, m.lon], opciones).addTo(mapa).bindPopup(popup(m.titulo, m.detalle));
            return [m.lat, m.lon];
        });

        if (opts.numerados && coords.length > 1) {
            L.polyline(coords, { color: '#0f5f8c', weight: 2, opacity: 0.6, dashArray: '6 6' }).addTo(mapa);
        }

        const encuadre = coords.length ? coords : agregarCoordsPuntos();
        if (encuadre.length) {
            mapa.fitBounds(encuadre, { padding: [30, 30], maxZoom: 15 });
        }
        return mapa;
    }

    function agregarCoordsPuntos() {
        return (window.PUNTOS_ATENCION || [])
            .filter(function (p) { return p.latitud !== null; })
            .map(function (p) { return [Number(p.latitud), Number(p.longitud)]; });
    }

    function selector(opts) {
        const cfg = opts.config;
        const limites = L.latLngBounds([cfg.latMin, cfg.lonMin], [cfg.latMax, cfg.lonMax]);
        const latInput = document.getElementById(opts.latInput);
        const lonInput = document.getElementById(opts.lonInput);
        const estado = document.getElementById(opts.estado);

        const mapa = crear(opts.contenedor, cfg, 13);

        let marcador = null;
        let ultimaValida = null;

        function mostrar(texto, tipo) {
            estado.textContent = texto;
            estado.className = 'small mt-2 text-' + (tipo || 'secondary');
        }

        function actualizarCampos(punto) {
            latInput.value = punto.lat.toFixed(6);
            lonInput.value = punto.lng.toFixed(6);
            ultimaValida = punto;
            mostrar('Ubicación: ' + latInput.value + ', ' + lonInput.value, 'success');
        }

        function poner(punto, centrar) {
            const latlng = L.latLng(punto);
            if (!limites.contains(latlng)) {
                mostrar('Ese punto está fuera de Cali. Marca una ubicación dentro del municipio.', 'danger');
                return false;
            }
            if (!marcador) {
                marcador = L.marker(latlng, { draggable: true }).addTo(mapa);
                marcador.on('dragend', function () {
                    const p = marcador.getLatLng();
                    if (limites.contains(p)) {
                        actualizarCampos(p);
                    } else {
                        marcador.setLatLng(ultimaValida);
                        mostrar('Ese punto está fuera de Cali. El marcador volvió a la última ubicación válida.', 'danger');
                    }
                });
            } else {
                marcador.setLatLng(latlng);
            }
            actualizarCampos(latlng);
            if (centrar) {
                mapa.setView(latlng, 17);
            }
            return true;
        }

        function quitar() {
            if (marcador) {
                mapa.removeLayer(marcador);
                marcador = null;
            }
            latInput.value = '';
            lonInput.value = '';
            ultimaValida = null;
            mostrar('Sin georreferenciar. Haz clic en el mapa para marcar la ubicación.');
        }

        async function geocodificar(consulta) {
            const params = new URLSearchParams({
                format: 'jsonv2',
                q: consulta,
                countrycodes: 'co',
                viewbox: [cfg.lonMin, cfg.latMax, cfg.lonMax, cfg.latMin].join(','),
                bounded: '1',
                limit: '1'
            });
            const respuesta = await fetch('https://nominatim.openstreetmap.org/search?' + params, {
                headers: { 'Accept-Language': 'es' }
            });
            if (!respuesta.ok) {
                throw new Error('HTTP ' + respuesta.status);
            }
            const datos = await respuesta.json();
            return datos.length ? { lat: parseFloat(datos[0].lat), lng: parseFloat(datos[0].lon) } : null;
        }

        /**
         * @param {{texto: string, consulta: string}[]} intentos  de más preciso a menos preciso
         */
        async function buscar(intentos) {
            mostrar('Buscando en el mapa…');
            try {
                for (const intento of intentos) {
                    const punto = await geocodificar(intento.consulta);
                    if (punto && poner(punto, true)) {
                        mostrar(intento.texto + ' Revisa el marcador y arrástralo al sitio exacto si hace falta.', 'success');
                        return;
                    }
                }
                mostrar('No se encontró la dirección. Haz clic en el mapa para marcarla manualmente.', 'warning');
            } catch (e) {
                mostrar('No fue posible consultar el buscador de direcciones. Marca la ubicación manualmente.', 'warning');
            }
        }

        mapa.on('click', function (e) { poner(e.latlng, false); });

        if (latInput.value && lonInput.value) {
            poner([parseFloat(latInput.value), parseFloat(lonInput.value)], true);
        } else {
            mostrar('Sin georreferenciar. Haz clic en el mapa para marcar la ubicación.');
        }

        return { buscar: buscar, quitar: quitar };
    }

    /**
     * Convierte una dirección colombiana ("Calle 5 # 38-25") en un texto que
     * Nominatim entiende mejor ("Calle 5 38-25").
     */
    function limpiarDireccion(direccion) {
        return direccion.replace(/#|n[°º.]?\s*(?=\d)/gi, ' ').replace(/\s+/g, ' ').trim();
    }

    return { selector: selector, vista: vista, agregarPuntos: agregarPuntos, limpiarDireccion: limpiarDireccion };
})();
