/**
 * DEBUG UI MAP - Sistema de mapeo visual UI -> Base de datos
 * 
 * Activa/desactiva con: Ctrl+Shift+D
 * 
 * Muestra para cada elemento interactivo (inputs, checkboxes, buttons, selects):
 *   - Tabla de BD afectada
 *   - Campo de BD afectado
 *   - Endpoint PHP que procesa la acción
 *   - Tipo de acción (UPDATE, INSERT, DELETE, etc.)
 *   - Página fuente donde está definido el elemento
 * 
 * Los elementos deben tener atributos data-* para funcionar:
 *   data-db-table, data-db-field, data-db-action, data-db-endpoint, data-db-notes
 */
(function () {
    'use strict';

    var DEBUG_ACTIVE = false;
    var OVERLAY_ELEMENTS = [];
    var SECTION_ELEMENTS = [];
    var TOOLTIP_EL = null;
    var TOOLTIP_HIDE_TIMER = null;
    var TOOLTIP_PINNED = false;
    var TOOLTIP_LOCKED_ELEMENT = null;
    var TOOLTIP_ACTIVE_PRESS = false;
    var COMPONENT_BADGES = [];
    var BADGE_CLASS = 'dbg-ui-badge';
    var PANEL_EL = null;
    var DEBUG_DEFINITIONS = [
        {
            term: 'strtotime',
            description: 'Convierte una fecha o texto de fecha en un timestamp Unix en PHP.',
            example: "$fecha = date('Y-m-d', strtotime('+1 day'));"
        },
        {
            term: 'append',
            description: 'Anade contenido al final de un elemento. En este proyecto suele usarse con jQuery.',
            example: "$('#lista').append('<li>Nuevo item</li>');"
        },
        {
            term: 'md5',
            description: 'Genera un hash MD5 de un texto. Util para identificadores simples, no para guardar passwords nuevos.',
            example: "$hash = md5('texto');"
        }
    ];

    // ===================== ESTILOS =====================
    function injectStyles() {
        var css = document.createElement('style');
        css.id = 'debug-ui-map-styles';
        css.textContent = '' +
            /* Borde resaltado en elementos mapeados */
            '.dbg-ui-highlight {' +
            '  outline: 2px dashed #e74c3c !important;' +
            '  outline-offset: 2px;' +
            '  position: relative;' +
            '  cursor: help !important;' +
            '}' +
            '.dbg-ui-highlight-nodata {' +
            '  outline: 2px dashed #95a5a6 !important;' +
            '  outline-offset: 2px;' +
            '  position: relative;' +
            '}' +
            /* Badge numerado sobre cada elemento */
            '.' + BADGE_CLASS + ' {' +
            '  position: absolute;' +
            '  top: -10px;' +
            '  left: -10px;' +
            '  background: #e74c3c;' +
            '  color: #fff;' +
            '  border-radius: 50%;' +
            '  width: 20px;' +
            '  height: 20px;' +
            '  font-size: 10px;' +
            '  font-weight: bold;' +
            '  text-align: center;' +
            '  line-height: 20px;' +
            '  z-index: 100000;' +
            '  pointer-events: none;' +
            '  font-family: Arial, sans-serif;' +
            '}' +
            /* Tooltip flotante */
            '#dbg-ui-tooltip {' +
            '  position: fixed;' +
            '  z-index: 100001;' +
            '  background: #1a1a2e;' +
            '  color: #eee;' +
            '  border: 2px solid #e74c3c;' +
            '  border-radius: 8px;' +
            '  padding: 12px 16px;' +
            '  font-family: "Consolas", "Monaco", monospace;' +
            '  font-size: 12px;' +
            '  max-width: 420px;' +
            '  min-width: 260px;' +
            '  box-shadow: 0 4px 20px rgba(0,0,0,0.5);' +
            '  display: none;' +
            '  pointer-events: auto;' +
            '  line-height: 1.6;' +
            '  white-space: normal;' +
            '}' +
            '#dbg-ui-tooltip .dbg-title {' +
            '  color: #e74c3c;' +
            '  font-weight: bold;' +
            '  font-size: 13px;' +
            '  margin-bottom: 6px;' +
            '  border-bottom: 1px solid #333;' +
            '  padding-bottom: 4px;' +
            '}' +
            '#dbg-ui-tooltip .dbg-row {' +
            '  margin: 3px 0;' +
            '}' +
            '#dbg-ui-tooltip .dbg-label {' +
            '  color: #f39c12;' +
            '  font-weight: bold;' +
            '}' +
            '#dbg-ui-tooltip .dbg-value {' +
            '  color: #2ecc71;' +
            '  word-break: break-word;' +
            '}' +
            '#dbg-ui-tooltip .dbg-hint {' +
            '  color: #95a5a6;' +
            '  font-size: 10px;' +
            '  margin-top: 8px;' +
            '  border-top: 1px solid #333;' +
            '  padding-top: 5px;' +
            '}' +
            '.dbg-component-badge {' +
            '  position: fixed;' +
            '  z-index: 100003;' +
            '  background: #111827;' +
            '  color: #fff;' +
            '  border: 2px solid #38bdf8;' +
            '  border-radius: 4px;' +
            '  padding: 4px 8px;' +
            '  font-family: Arial, sans-serif;' +
            '  font-size: 11px;' +
            '  font-weight: bold;' +
            '  line-height: 1;' +
            '  box-shadow: 0 2px 8px rgba(0,0,0,0.35);' +
            '  pointer-events: none;' +
            '  white-space: nowrap;' +
            '}' +
            '.dbg-ui-section-highlight {' +
            '  outline: 2px dotted #3498db !important;' +
            '  outline-offset: 4px;' +
            '  cursor: help !important;' +
            '}' +
            /* Panel lateral de resumen */
            '#dbg-ui-panel {' +
            '  position: fixed;' +
            '  top: 0;' +
            '  right: 0;' +
            '  width: 380px;' +
            '  height: 100vh;' +
            '  background: #0f0f23;' +
            '  color: #eee;' +
            '  z-index: 99999;' +
            '  overflow-y: auto;' +
            '  font-family: "Consolas", "Monaco", monospace;' +
            '  font-size: 11px;' +
            '  box-shadow: -4px 0 20px rgba(0,0,0,0.5);' +
            '  display: none;' +
            '  border-left: 3px solid #e74c3c;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-header {' +
            '  background: #1a1a2e;' +
            '  padding: 12px 16px;' +
            '  font-size: 14px;' +
            '  font-weight: bold;' +
            '  color: #e74c3c;' +
            '  border-bottom: 2px solid #e74c3c;' +
            '  position: sticky;' +
            '  top: 0;' +
            '  z-index: 1;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-header span {' +
            '  color: #95a5a6;' +
            '  font-size: 11px;' +
            '  font-weight: normal;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-search {' +
            '  width: calc(100% - 32px);' +
            '  margin: 8px 16px;' +
            '  padding: 6px 10px;' +
            '  background: #1a1a2e;' +
            '  border: 1px solid #333;' +
            '  color: #eee;' +
            '  border-radius: 4px;' +
            '  font-family: inherit;' +
            '  font-size: 11px;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item {' +
            '  padding: 10px 16px;' +
            '  border-bottom: 1px solid #1a1a2e;' +
            '  cursor: pointer;' +
            '  transition: background 0.15s;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item:hover {' +
            '  background: #1a1a2e;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-id {' +
            '  color: #3498db;' +
            '  font-weight: bold;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-table {' +
            '  color: #2ecc71;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-field {' +
            '  color: #f39c12;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-endpoint {' +
            '  color: #9b59b6;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-tag {' +
            '  display: inline-block;' +
            '  background: #e74c3c;' +
            '  color: #fff;' +
            '  padding: 1px 6px;' +
            '  border-radius: 3px;' +
            '  font-size: 9px;' +
            '  margin-right: 4px;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-tag-select {' +
            '  background: #2980b9;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-tag-input {' +
            '  background: #27ae60;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-tag-button {' +
            '  background: #8e44ad;' +
            '}' +
            '#dbg-ui-panel .dbg-panel-item .dbg-item-tag-radio {' +
            '  background: #d35400;' +
            '}' +
            /* div.boton sin data */
            '.dbg-ui-highlight-nodata-div {' +
            '  outline: 3px dashed #e67e22 !important;' +
            '  outline-offset: 2px;' +
            '  position: relative;' +
            '  cursor: help !important;' +
            '}' +
            /* Toggle indicator - always visible */
            '#dbg-ui-indicator {' +
            '  position: fixed;' +
            '  bottom: 15px;' +
            '  right: 15px;' +
            '  background: #555;' +
            '  color: #fff;' +
            '  padding: 8px 16px;' +
            '  border-radius: 20px;' +
            '  font-family: Arial, sans-serif;' +
            '  font-size: 12px;' +
            '  font-weight: bold;' +
            '  z-index: 100002;' +
            '  cursor: pointer;' +
            '  box-shadow: 0 2px 10px rgba(0,0,0,0.3);' +
            '  display: block;' +
            '  user-select: none;' +
            '  opacity: 0.6;' +
            '  transition: opacity 0.2s, background 0.2s;' +
            '}' +
            '#dbg-ui-indicator:hover {' +
            '  opacity: 1;' +
            '}' +
            '#dbg-ui-indicator.dbg-active {' +
            '  background: #e74c3c;' +
            '  opacity: 1;' +
            '}' +
            /* Panel toggle button */
            '#dbg-ui-panel-toggle {' +
            '  position: fixed;' +
            '  bottom: 15px;' +
            '  right: 150px;' +
            '  background: #3498db;' +
            '  color: #fff;' +
            '  padding: 8px 16px;' +
            '  border-radius: 20px;' +
            '  font-family: Arial, sans-serif;' +
            '  font-size: 12px;' +
            '  font-weight: bold;' +
            '  z-index: 100002;' +
            '  cursor: pointer;' +
            '  box-shadow: 0 2px 10px rgba(0,0,0,0.3);' +
            '  display: none;' +
            '  user-select: none;' +
            '}' +
            '';
        document.head.appendChild(css);
    }

    // ===================== TOOLTIP =====================
    function createTooltip() {
        TOOLTIP_EL = document.createElement('div');
        TOOLTIP_EL.id = 'dbg-ui-tooltip';
        document.body.appendChild(TOOLTIP_EL);
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getCurrentPhpPage() {
        var path = window.location.pathname || '';
        var page = path.substring(path.lastIndexOf('/') + 1);
        return page || 'index.php';
    }

    var PAGE_NAMES = {
        'index.php': 'Login',
        'perfil.php': 'Perfil',
        'perfilNew.php': 'Perfil',
        'envios.php': 'Envios',
        'envios_dogfy.php': 'Envios Dogfy',
        'recogidas.php': 'Recogidas',
        'llegadas.php': 'Llegadas',
        'devoluciones.php': 'Devoluciones',
        'ecommerce.php': 'Ecommerce',
        'directos.php': 'Mensajeria directa',
        'followup.php': 'Follow-up',
        'nuevo_followup.php': 'Nuevo follow-up',
        'followup_estadisticas.php': 'Estadisticas follow-up',
        'pedidos.php': 'Packaging',
        'control_stock.php': 'Control de stock',
        'control_stock_usuario.php': 'Control de stock',
        'pedidos_logistica.php': 'Pedidos logistica',
        'entradas.php': 'Entradas',
        'salidas.php': 'Salidas',
        'planes.php': 'Plan',
        'tarifas.php': 'Tarifas de servicio',
        'facturacion.php': 'Facturacion',
        'contactos.php': 'Contactos',
        'perfil_actividad.php': 'Informes',
        'administracion.php': 'Administracion',
        'grupos_permisosNew.php': 'Grupos y permisos'
    };

    function normalizePageSource(source) {
        if (!source || source === '-' || source === '—' || source === 'â€”') {
            return getCurrentPhpPage();
        }
        return String(source).split('?')[0];
    }

    function prettifyPageName(source) {
        var page = normalizePageSource(source);
        if (PAGE_NAMES[page]) return PAGE_NAMES[page];

        var name = page.replace(/\.php$/i, '').replace(/[_-]+/g, ' ');
        return name.replace(/\b\w/g, function (letter) {
            return letter.toUpperCase();
        });
    }

    function formatPageSource(source) {
        var page = normalizePageSource(source);
        return prettifyPageName(page) + ' (' + page + ')';
    }

    function getElementPageSource(el) {
        var component = el.closest ? el.closest('[data-debug-source]') : null;
        if (component) {
            return normalizePageSource(component.getAttribute('data-debug-source'));
        }
        return normalizePageSource(el.getAttribute('data-db-source'));
    }

    function clearTooltipHideTimer() {
        if (TOOLTIP_HIDE_TIMER) {
            clearTimeout(TOOLTIP_HIDE_TIMER);
            TOOLTIP_HIDE_TIMER = null;
        }
    }

    function scheduleTooltipHide() {
        clearTooltipHideTimer();
        TOOLTIP_HIDE_TIMER = setTimeout(function () {
            hideTooltip();
        }, 10000);
    }

    function showTooltip(el, e) {
        var table = el.getAttribute('data-db-table') || '—';
        var field = el.getAttribute('data-db-field') || '—';
        var action = el.getAttribute('data-db-action') || '—';
        var endpoint = el.getAttribute('data-db-endpoint') || '—';
        var notes = el.getAttribute('data-db-notes') || '';
        var source = el.getAttribute('data-db-source') || '—';
        var elType = el.tagName.toLowerCase();
        var elId = el.id || '(sin id)';
        var elName = el.name || '';
        var inputType = el.type || '';

        var html = '';
        html += '<div class="dbg-title">DEBUG: ' + elType;
        if (inputType) html += '[' + inputType + ']';
        html += ' #' + elId + '</div>';
        if (elName) html += '<div class="dbg-row"><span class="dbg-label">Name: </span><span class="dbg-value">' + elName + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Tabla: </span><span class="dbg-value">' + table + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Campo: </span><span class="dbg-value">' + field + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Accion: </span><span class="dbg-value">' + action + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Endpoint: </span><span class="dbg-value">' + endpoint + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Pagina: </span><span class="dbg-value">' + escapeHtml(formatPageSource(source)) + '</span></div>';
        if (notes) html += '<div class="dbg-row"><span class="dbg-label">Notas: </span><span class="dbg-value">' + notes + '</span></div>';

        TOOLTIP_EL.innerHTML = html;
        TOOLTIP_EL.style.display = 'block';
        positionTooltip(e);
    }

    function showMappedTooltip(el, e) {
        clearTooltipHideTimer();
        TOOLTIP_PINNED = false;

        var table = el.getAttribute('data-db-table') || '-';
        var field = el.getAttribute('data-db-field') || '-';
        var action = el.getAttribute('data-db-action') || '-';
        var endpoint = el.getAttribute('data-db-endpoint') || '-';
        var notes = el.getAttribute('data-db-notes') || '';
        var source = getElementPageSource(el);
        var pageLabel = prettifyPageName(source);
        var elType = el.tagName.toLowerCase();
        var elId = el.id || '(sin id)';
        var elName = el.name || '';
        var inputType = el.type || '';

        var html = '';
        html += '<div class="dbg-title">DEBUG [' + escapeHtml(pageLabel) + ']: ' + escapeHtml(elType);
        if (inputType) html += '[' + escapeHtml(inputType) + ']';
        html += ' #' + escapeHtml(elId) + '</div>';
        if (elName) html += '<div class="dbg-row"><span class="dbg-label">Name: </span><span class="dbg-value">' + escapeHtml(elName) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Tabla: </span><span class="dbg-value">' + escapeHtml(table) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Campo: </span><span class="dbg-value">' + escapeHtml(field) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Accion: </span><span class="dbg-value">' + escapeHtml(action) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Endpoint: </span><span class="dbg-value">' + escapeHtml(endpoint) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Pagina: </span><span class="dbg-value">' + escapeHtml(formatPageSource(source)) + '</span></div>';
        if (notes) html += '<div class="dbg-row"><span class="dbg-label">Notas: </span><span class="dbg-value">' + escapeHtml(notes) + '</span></div>';
        html += '<div class="dbg-hint">Manten pulsado para ver este tooltip. Al soltar se mantiene 10 segundos.</div>';

        TOOLTIP_EL.innerHTML = html;
        TOOLTIP_EL.style.display = 'block';
        positionTooltip(e);
    }

    function showSectionTooltip(el, e) {
        clearTooltipHideTimer();
        TOOLTIP_PINNED = false;

        var source = getElementPageSource(el);
        var pageLabel = prettifyPageName(source);
        var elType = el.tagName.toLowerCase();
        var elId = el.id || '(sin id)';
        var elClass = el.className || '';
        var title = el.getAttribute('data-section-title') || el.getAttribute('aria-label') || el.getAttribute('title') || '';

        var html = '';
        html += '<div class="dbg-title" style="color:#3498db">SECCION [' + escapeHtml(pageLabel) + ']: ' + escapeHtml(elType) + ' #' + escapeHtml(elId) + '</div>';
        html += '<div class="dbg-row"><span class="dbg-label">Pagina: </span><span class="dbg-value">' + escapeHtml(formatPageSource(source)) + '</span></div>';
        if (title) html += '<div class="dbg-row"><span class="dbg-label">Titulo: </span><span class="dbg-value">' + escapeHtml(title) + '</span></div>';
        if (elClass) html += '<div class="dbg-row"><span class="dbg-label">Clase: </span><span class="dbg-value">' + escapeHtml(String(elClass)) + '</span></div>';
        html += '<div class="dbg-hint">Manten pulsado para ver este tooltip. Al soltar se mantiene 10 segundos.</div>';

        TOOLTIP_EL.innerHTML = html;
        TOOLTIP_EL.style.display = 'block';
        positionTooltip(e);
    }

    function positionTooltip(e) {
        var x = e.clientX + 15;
        var y = e.clientY + 15;
        var tw = TOOLTIP_EL.offsetWidth;
        var th = TOOLTIP_EL.offsetHeight;
        if (x + tw > window.innerWidth - 10) x = e.clientX - tw - 15;
        if (y + th > window.innerHeight - 10) y = e.clientY - th - 15;
        TOOLTIP_EL.style.left = x + 'px';
        TOOLTIP_EL.style.top = y + 'px';
    }

    function hideTooltip() {
        clearTooltipHideTimer();
        TOOLTIP_PINNED = false;
        TOOLTIP_LOCKED_ELEMENT = null;
        TOOLTIP_ACTIVE_PRESS = false;
        if (TOOLTIP_EL) TOOLTIP_EL.style.display = 'none';
    }

    // ===================== INDICATOR =====================
    function createIndicator() {
        var ind = document.createElement('div');
        ind.id = 'dbg-ui-indicator';
        ind.textContent = '\uD83D\uDEE0 DEBUG';
        ind.title = 'Click para activar/desactivar debug. Con DEBUG activo, manten pulsado un elemento para verlo.';
        ind.addEventListener('click', toggleDebug);
        document.body.appendChild(ind);

        var panelBtn = document.createElement('div');
        panelBtn.id = 'dbg-ui-panel-toggle';
        panelBtn.textContent = 'Panel Mapa';
        panelBtn.title = 'Mostrar/ocultar panel de resumen';
        panelBtn.addEventListener('click', togglePanel);
        document.body.appendChild(panelBtn);
    }

    // ===================== PANEL =====================
    function createPanel() {
        PANEL_EL = document.createElement('div');
        PANEL_EL.id = 'dbg-ui-panel';
        document.body.appendChild(PANEL_EL);
    }

    function renderPanel() {
        var elements = collectElements();
        var configItems = collectConfigPanelItems(elements);
        var componentItems = document.querySelectorAll('[data-debug-source]');
        var totalItems = elements.length + configItems.length + componentItems.length + DEBUG_DEFINITIONS.length;
        var currentPageLabel = formatPageSource(getCurrentPhpPage());
        var html = '';
        html += '<div class="dbg-panel-header">';
        html += 'MAPA UI &rarr; BD <span>(' + totalItems + ' elementos) - ' + escapeHtml(currentPageLabel) + '</span>';
        html += '</div>';
        html += '<input type="text" class="dbg-panel-search" placeholder="Buscar por id, tabla, campo o definicion..." id="dbg-panel-search-input" />';

        html += '<div class="dbg-panel-item" data-el-id="" data-search="definiciones glosario strtotime append md5 php jquery hash fecha">';
        html += '<span class="dbg-item-tag dbg-item-tag-select">defs</span> ';
        html += '<span class="dbg-item-id">Definiciones</span>';
        html += '</div>';

        for (var d = 0; d < DEBUG_DEFINITIONS.length; d++) {
            var def = DEBUG_DEFINITIONS[d];
            var defSearch = ('definicion glosario ' + def.term + ' ' + def.description + ' ' + def.example).toLowerCase();

            html += '<div class="dbg-panel-item" data-el-id="" data-search="' + escapeHtml(defSearch) + '">';
            html += '<span class="dbg-item-tag dbg-item-tag-button">def</span> ';
            html += '<span class="dbg-item-id">' + escapeHtml(def.term) + '</span><br>';
            html += '<span style="color:#bdc3c7">' + escapeHtml(def.description) + '</span>';
            html += '<br><code style="display:block;margin-top:6px;color:#2ecc71;white-space:normal;word-break:break-word">' + escapeHtml(def.example) + '</code>';
            html += '</div>';
        }

        for (var b = 0; b < componentItems.length; b++) {
            var component = componentItems[b];
            var componentSource = normalizePageSource(component.getAttribute('data-debug-source'));
            var componentId = component.id || '(sin id)';
            var componentTag = component.tagName.toLowerCase();
            var componentSearch = (componentSource + ' ' + componentId + ' componente include').toLowerCase();

            html += '<div class="dbg-panel-item" data-el-id="' + escapeHtml(componentId) + '" data-search="' + escapeHtml(componentSearch) + '">';
            html += '<span class="dbg-item-tag dbg-item-tag-select">include</span> ';
            html += '<span class="dbg-item-id">' + escapeHtml(componentSource) + '</span><br>';
            html += '<span style="color:#95a5a6">Componente: ' + escapeHtml(componentTag) + ' #' + escapeHtml(componentId) + '</span>';
            html += '<br><span style="color:#38bdf8">Origen real: ' + escapeHtml(componentSource) + '</span>';
            html += '</div>';
        }

        for (var i = 0; i < elements.length; i++) {
            var el = elements[i];
            var table = el.getAttribute('data-db-table') || '';
            var field = el.getAttribute('data-db-field') || '';
            var endpoint = el.getAttribute('data-db-endpoint') || '';
            var action = el.getAttribute('data-db-action') || '';
            var notes = el.getAttribute('data-db-notes') || '';
            var source = getElementPageSource(el);
            var sourceLabel = formatPageSource(source);
            var elId = el.id || '(sin id)';
            var elType = el.tagName.toLowerCase();
            var inputType = el.type || '';

            var tagClass = 'dbg-item-tag';
            if (inputType === 'checkbox' || inputType === 'radio') tagClass += '';
            else if (elType === 'select') tagClass += ' dbg-item-tag-select';
            else if (elType === 'input') tagClass += ' dbg-item-tag-input';
            else if (elType === 'button' || elType === 'div') tagClass += ' dbg-item-tag-button';

            var displayType = elType;
            if (inputType) displayType += '[' + inputType + ']';

            html += '<div class="dbg-panel-item" data-el-id="' + escapeHtml(elId) + '" data-search="' + escapeHtml((elId + ' ' + table + ' ' + field + ' ' + endpoint + ' ' + action + ' ' + source + ' ' + sourceLabel + ' ' + notes).toLowerCase()) + '">';
            html += '<span class="' + escapeHtml(tagClass) + '">' + escapeHtml(displayType) + '</span> ';
            html += '<span class="dbg-item-id">#' + escapeHtml(elId) + '</span><br>';
            html += '<span style="color:#95a5a6">Pagina: ' + escapeHtml(sourceLabel) + '</span>';
            if (table) html += '<br><span class="dbg-item-table">Tabla: ' + escapeHtml(table) + '</span>';
            if (field) html += ' <span class="dbg-item-field">Campo: ' + escapeHtml(field) + '</span>';
            if (endpoint) html += '<br><span class="dbg-item-endpoint">Endpoint: ' + escapeHtml(endpoint) + '</span>';
            if (action) html += ' <span style="color:#e74c3c">[' + escapeHtml(action) + ']</span>';
            if (notes) html += '<br><span style="color:#bdc3c7">' + escapeHtml(notes) + '</span>';
            html += '</div>';
        }

        for (var c = 0; c < configItems.length; c++) {
            var item = configItems[c];
            var itemSourceLabel = formatPageSource(item.source);
            var searchText = (item.selector + ' ' + item.table + ' ' + item.field + ' ' + item.endpoint + ' ' + item.action + ' ' + itemSourceLabel + ' ' + item.notes).toLowerCase();

            html += '<div class="dbg-panel-item" data-el-id="" data-search="' + escapeHtml(searchText) + '">';
            html += '<span class="dbg-item-tag">config</span> ';
            html += '<span class="dbg-item-id">' + escapeHtml(item.selector) + '</span><br>';
            html += '<span style="color:#95a5a6">Pagina: ' + escapeHtml(itemSourceLabel) + '</span>';
            html += '<br><span class="dbg-item-table">Tabla: ' + escapeHtml(item.table) + '</span>';
            html += ' <span class="dbg-item-field">Campo: ' + escapeHtml(item.field) + '</span>';
            html += '<br><span class="dbg-item-endpoint">Endpoint: ' + escapeHtml(item.endpoint) + '</span>';
            html += ' <span style="color:#e74c3c">[' + escapeHtml(item.action) + ']</span>';
            if (item.notes) html += '<br><span style="color:#bdc3c7">' + escapeHtml(item.notes) + '</span>';
            html += '<br><span style="color:#e67e22">No encontrado en pantalla ahora mismo</span>';
            html += '</div>';
        }

        if (totalItems === 0) {
            html += '<div class="dbg-panel-item">';
            html += '<span style="color:#e67e22">No hay mapeos para esta pagina.</span><br>';
            html += '<span style="color:#bdc3c7">Comprueba que debug_ui_map_config.js se esta cargando y que tiene entradas con source: ' + escapeHtml(getCurrentPhpPage()) + '</span>';
            html += '</div>';
        }

        PANEL_EL.innerHTML = html;

        // Search functionality
        var searchInput = document.getElementById('dbg-panel-search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                var query = this.value.toLowerCase();
                var items = PANEL_EL.querySelectorAll('.dbg-panel-item');
                for (var j = 0; j < items.length; j++) {
                    var searchData = items[j].getAttribute('data-search');
                    items[j].style.display = searchData.indexOf(query) !== -1 ? '' : 'none';
                }
            });
        }

        // Click to scroll to element
        var panelItems = PANEL_EL.querySelectorAll('.dbg-panel-item');
        for (var k = 0; k < panelItems.length; k++) {
            panelItems[k].addEventListener('click', function () {
                var targetId = this.getAttribute('data-el-id');
                if (targetId && targetId !== '(sin id)') {
                    var targetEl = document.getElementById(targetId);
                    if (targetEl) {
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        targetEl.style.outline = '4px solid #e74c3c';
                        setTimeout(function () {
                            targetEl.style.outline = '';
                            if (DEBUG_ACTIVE) targetEl.classList.add('dbg-ui-highlight');
                        }, 1500);
                    }
                }
            });
        }
    }

    function togglePanel() {
        if (!PANEL_EL) return;
        if (PANEL_EL.style.display === 'none' || PANEL_EL.style.display === '') {
            renderPanel();
            PANEL_EL.style.display = 'block';
        } else {
            PANEL_EL.style.display = 'none';
        }
    }

    // ===================== COLLECT & HIGHLIGHT =====================
    function collectElements() {
        var selectors = [
            'input[data-db-table]',
            'select[data-db-table]',
            'button[data-db-table]',
            'div[data-db-table]',
            'textarea[data-db-table]',
            '[data-db-table]'
        ];
        var all = document.querySelectorAll(selectors.join(','));
        // Deduplicate
        var seen = [];
        var result = [];
        for (var i = 0; i < all.length; i++) {
            if (seen.indexOf(all[i]) === -1) {
                seen.push(all[i]);
                result.push(all[i]);
            }
        }
        return result;
    }

    function collectConfigPanelItems(mappedElements) {
        if (typeof DBG_UI_MAP_CONFIG === 'undefined') return [];

        var currentPage = getCurrentPhpPage();
        var existingKeys = {};
        var items = [];

        for (var i = 0; i < mappedElements.length; i++) {
            if (mappedElements[i].id) {
                existingKeys['#' + mappedElements[i].id] = true;
            }
        }

        var selectors = Object.keys(DBG_UI_MAP_CONFIG);
        for (var j = 0; j < selectors.length; j++) {
            var selector = selectors[j];
            var mapping = DBG_UI_MAP_CONFIG[selector] || {};
            var source = normalizePageSource(mapping.source || currentPage);

            if (source !== currentPage || existingKeys[selector]) continue;

            items.push({
                selector: selector,
                table: mapping.table || '-',
                field: mapping.field || '-',
                action: mapping.action || '-',
                endpoint: mapping.endpoint || '-',
                source: source,
                notes: mapping.notes || ''
            });
        }

        return items;
    }

    function renderComponentBadges() {
        removeComponentBadges();

        var components = document.querySelectorAll('[data-debug-source]');
        for (var i = 0; i < components.length; i++) {
            var component = components[i];
            var source = normalizePageSource(component.getAttribute('data-debug-source'));
            var rect = component.getBoundingClientRect();

            if (rect.width === 0 && rect.height === 0) continue;

            var badge = document.createElement('div');
            badge.className = 'dbg-component-badge';
            badge.textContent = source;
            document.body.appendChild(badge);

            var left = Math.max(6, Math.min(rect.left + 6, window.innerWidth - 180));
            var top = Math.max(6, rect.top + 6);
            badge.style.left = left + 'px';
            badge.style.top = top + 'px';

            COMPONENT_BADGES.push(badge);
        }
    }

    function removeComponentBadges() {
        for (var i = 0; i < COMPONENT_BADGES.length; i++) {
            if (COMPONENT_BADGES[i].parentNode) {
                COMPONENT_BADGES[i].parentNode.removeChild(COMPONENT_BADGES[i]);
            }
        }
        COMPONENT_BADGES = [];
    }

    function highlightAll() {
        var elements = collectElements();
        for (var i = 0; i < elements.length; i++) {
            var el = elements[i];
            el.classList.add('dbg-ui-highlight');

            el.addEventListener('mousedown', onTooltipPressStart, true);
            el.addEventListener('click', onDebugClickSuppress, true);

            OVERLAY_ELEMENTS.push(el);
        }

        var sectionSelectors = [
            'section',
            'main',
            'form',
            'fieldset',
            '[data-db-source]:not([data-db-table])'
        ];
        var sections = document.querySelectorAll(sectionSelectors.join(','));
        for (var s = 0; s < sections.length; s++) {
            var sectionEl = sections[s];
            if (sectionEl.hasAttribute('data-debug-source')) continue;
            if (sectionEl.offsetParent !== null || sectionEl.style.display !== 'none') {
                sectionEl.classList.add('dbg-ui-section-highlight');
                sectionEl.addEventListener('mousedown', onTooltipPressStart, true);
                sectionEl.addEventListener('click', onDebugClickSuppress, true);
                SECTION_ELEMENTS.push(sectionEl);
            }
        }

        // Also highlight interactive elements WITHOUT data attributes (gray)
        var allInteractive = document.querySelectorAll('input, select, button, textarea, a[href], div.boton, div.boton_rojo, [onclick]');
        for (var j = 0; j < allInteractive.length; j++) {
            var el2 = allInteractive[j];
            if (el2.tagName === 'A' && el2.closest('[onclick]')) continue;

            if (!el2.hasAttribute('data-db-table') && el2.type !== 'hidden') {
                // Only if visible
                if (el2.offsetParent !== null || el2.style.display !== 'none') {
                    var isDivBoton = el2.tagName === 'DIV' && (el2.classList.contains('boton') || el2.classList.contains('boton_rojo') || el2.hasAttribute('onclick'));
                    if (isDivBoton) {
                        el2.classList.add('dbg-ui-highlight-nodata-div');
                    } else {
                        el2.classList.add('dbg-ui-highlight-nodata');
                    }
                    el2.addEventListener('mousedown', onTooltipPressStart, true);
                    el2.addEventListener('click', onDebugClickSuppress, true);
                }
            }
        }
    }

    function removeHighlights() {
        for (var i = 0; i < OVERLAY_ELEMENTS.length; i++) {
            OVERLAY_ELEMENTS[i].classList.remove('dbg-ui-highlight');
            OVERLAY_ELEMENTS[i].removeEventListener('mousedown', onTooltipPressStart, true);
            OVERLAY_ELEMENTS[i].removeEventListener('click', onDebugClickSuppress, true);
        }
        OVERLAY_ELEMENTS = [];

        for (var s = 0; s < SECTION_ELEMENTS.length; s++) {
            SECTION_ELEMENTS[s].classList.remove('dbg-ui-section-highlight');
            SECTION_ELEMENTS[s].removeEventListener('mousedown', onTooltipPressStart, true);
            SECTION_ELEMENTS[s].removeEventListener('click', onDebugClickSuppress, true);
        }
        SECTION_ELEMENTS = [];

        var grayElements = document.querySelectorAll('.dbg-ui-highlight-nodata, .dbg-ui-highlight-nodata-div');
        for (var j = 0; j < grayElements.length; j++) {
            grayElements[j].classList.remove('dbg-ui-highlight-nodata');
            grayElements[j].classList.remove('dbg-ui-highlight-nodata-div');
            grayElements[j].removeEventListener('mousedown', onTooltipPressStart, true);
            grayElements[j].removeEventListener('click', onDebugClickSuppress, true);
        }

        hideTooltip();
        removeComponentBadges();
    }

    function stopDebugEvent(e) {
        if (!DEBUG_ACTIVE) return;
        e.preventDefault();
        e.stopPropagation();
        if (e.stopImmediatePropagation) e.stopImmediatePropagation();
        return false;
    }

    function isInteractiveElement(el) {
        if (!el || !el.tagName) return false;
        var tag = el.tagName.toLowerCase();
        return tag === 'input' || tag === 'select' || tag === 'button' || tag === 'textarea' || tag === 'a' || el.hasAttribute('onclick') || el.classList.contains('boton') || el.classList.contains('boton_rojo');
    }

    function isDebugUiNode(node) {
        if (!node || node.nodeType !== 1) return false;
        if (node.id === 'dbg-ui-tooltip' || node.id === 'dbg-ui-indicator' || node.id === 'dbg-ui-panel' || node.id === 'dbg-ui-panel-toggle') return true;
        if (node.classList && (node.classList.contains('dbg-component-badge') || node.classList.contains(BADGE_CLASS))) return true;
        return !!(node.closest && node.closest('#dbg-ui-tooltip, #dbg-ui-indicator, #dbg-ui-panel, #dbg-ui-panel-toggle, .dbg-component-badge, .' + BADGE_CLASS));
    }

    function findInspectableElement(startEl, fallbackEl) {
        var current = startEl;
        while (current && current !== document.body) {
            if (current.hasAttribute && current.hasAttribute('data-db-table')) return current;
            if (current.classList && (current.classList.contains('dbg-ui-highlight-nodata') || current.classList.contains('dbg-ui-highlight-nodata-div'))) return current;
            if (current !== fallbackEl && isInteractiveElement(current)) return current;
            if (current === fallbackEl) break;
            current = current.parentNode;
        }
        return fallbackEl;
    }

    function onTooltipPressStart(e) {
        if (!DEBUG_ACTIVE) return;
        stopDebugEvent(e);

        var targetEl = findInspectableElement(e.target, this);

        TOOLTIP_ACTIVE_PRESS = true;
        TOOLTIP_PINNED = false;
        TOOLTIP_LOCKED_ELEMENT = targetEl;

        if (targetEl.hasAttribute('data-db-table')) {
            showMappedTooltip(targetEl, e);
        } else if (targetEl.classList.contains('dbg-ui-section-highlight')) {
            showSectionTooltip(targetEl, e);
        } else {
            showNoDataTooltip(targetEl, e);
        }

        document.addEventListener('mouseup', onTooltipPressEnd, true);
        document.addEventListener('touchend', onTooltipPressEnd, true);
        document.addEventListener('pointercancel', onTooltipPressEnd, true);
        return false;
    }

    function onTooltipPressEnd(e) {
        if (TOOLTIP_ACTIVE_PRESS) {
            stopDebugEvent(e);
            TOOLTIP_ACTIVE_PRESS = false;
            scheduleTooltipHide();
        }
        document.removeEventListener('mouseup', onTooltipPressEnd, true);
        document.removeEventListener('touchend', onTooltipPressEnd, true);
        document.removeEventListener('pointercancel', onTooltipPressEnd, true);
        return false;
    }

    function onDebugClickSuppress(e) {
        if (!DEBUG_ACTIVE) return;
        return stopDebugEvent(e);
    }

    function showNoDataTooltip(el, e) {
        clearTooltipHideTimer();
        TOOLTIP_PINNED = false;
        var elType = el.tagName.toLowerCase();
        var elId = el.id || '(sin id)';
        var elClass = el.className || '';
        var onclickAttr = el.getAttribute('onclick') || '—';
        var text = (el.textContent || '').trim().substring(0, 60);
        var source = getElementPageSource(el);
        var pageLabel = prettifyPageName(source);

        var html = '';
        html += '<div class="dbg-title" style="color:#e67e22">SIN MAPEAR [' + escapeHtml(pageLabel) + ']: ' + escapeHtml(elType) + ' #' + escapeHtml(elId) + '</div>';
        html += '<div class="dbg-row"><span class="dbg-label">Pagina: </span><span class="dbg-value">' + escapeHtml(formatPageSource(source)) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Clase: </span><span class="dbg-value">' + escapeHtml(String(elClass)) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">Texto: </span><span class="dbg-value">' + escapeHtml(text) + '</span></div>';
        html += '<div class="dbg-row"><span class="dbg-label">onclick: </span><span class="dbg-value" style="color:#e74c3c;word-break:break-all">' + escapeHtml(onclickAttr) + '</span></div>';
        html += '<div class="dbg-row" style="color:#e67e22;margin-top:6px">Este elemento necesita data-db-* attributes</div>';
        html += '<div class="dbg-hint">Manten pulsado para ver este tooltip. Al soltar se mantiene 10 segundos.</div>';

        TOOLTIP_EL.innerHTML = html;
        TOOLTIP_EL.style.display = 'block';
        positionTooltip(e);
    }

    // ===================== TOGGLE =====================
    function toggleDebug() {
        DEBUG_ACTIVE = !DEBUG_ACTIVE;
        var indicator = document.getElementById('dbg-ui-indicator');
        var panelToggle = document.getElementById('dbg-ui-panel-toggle');

        if (DEBUG_ACTIVE) {
            highlightAll();
            renderComponentBadges();
            indicator.textContent = '\uD83D\uDEE0 DEBUG: ON - MANTEN PULSADO';
            indicator.classList.add('dbg-active');
            panelToggle.style.display = 'block';
        } else {
            removeHighlights();
            indicator.textContent = '\uD83D\uDEE0 DEBUG';
            indicator.classList.remove('dbg-active');
            panelToggle.style.display = 'none';
            if (PANEL_EL) PANEL_EL.style.display = 'none';
        }
    }

    // ===================== KEYBOARD SHORTCUT =====================
    document.addEventListener('keydown', function (e) {
        if (e.ctrlKey && e.shiftKey && (e.key === 'D' || e.key === 'd')) {
            e.preventDefault();
            toggleDebug();
        }
        if (e.key === 'Escape') {
            hideTooltip();
        }
    });

    window.addEventListener('resize', function () {
        if (DEBUG_ACTIVE) renderComponentBadges();
    });

    window.addEventListener('scroll', function () {
        if (DEBUG_ACTIVE) renderComponentBadges();
    }, true);

    // ===================== MUTATION OBSERVER =====================
    // Re-scan when AJAX content is loaded (e.g. cargar_permisos_por_usuarios.php)
    var _mutationTimer = null;
    var observer = new MutationObserver(function (mutations) {
        // Check if new interactive elements were added
        var hasNewNodes = false;
        for (var i = 0; i < mutations.length; i++) {
            if (mutations[i].addedNodes.length > 0) {
                for (var j = 0; j < mutations[i].addedNodes.length; j++) {
                    if (mutations[i].addedNodes[j].nodeType === 1 && !isDebugUiNode(mutations[i].addedNodes[j])) {
                        hasNewNodes = true;
                        break;
                    }
                }
            }
            if (hasNewNodes) break;
        }
        if (hasNewNodes) {
            // Debounce: auto-apply config and refresh if debug is active
            clearTimeout(_mutationTimer);
            _mutationTimer = setTimeout(function () {
                autoApplyConfig();
                if (DEBUG_ACTIVE) {
                    removeHighlights();
                    highlightAll();
                }
            }, 300);
        }
    });

    // ===================== AUTO-APPLY CONFIG =====================
    function autoApplyConfig() {
        if (typeof DBG_UI_MAP_CONFIG === 'undefined') return 0;
        var count = 0;
        var keys = Object.keys(DBG_UI_MAP_CONFIG);
        for (var i = 0; i < keys.length; i++) {
            var selector = keys[i];
            var mapping = DBG_UI_MAP_CONFIG[selector];
            var els = [];

            if (selector.charAt(0) === '#') {
                var el = document.getElementById(selector.substring(1));
                if (el) els.push(el);
            } else if (selector.charAt(0) === '.') {
                els = Array.prototype.slice.call(document.querySelectorAll(selector));
            } else if (selector.indexOf('name=') === 0) {
                var name = selector.substring(5);
                els = Array.prototype.slice.call(document.querySelectorAll('[name="' + name + '"]'));
            } else {
                try {
                    els = Array.prototype.slice.call(document.querySelectorAll(selector));
                } catch (e) { /* invalid selector */ }
            }

            for (var j = 0; j < els.length; j++) {
                if (!els[j].hasAttribute('data-db-table')) {
                    els[j].setAttribute('data-db-table', mapping.table || '-');
                    els[j].setAttribute('data-db-field', mapping.field || '-');
                    els[j].setAttribute('data-db-action', mapping.action || '-');
                    els[j].setAttribute('data-db-endpoint', mapping.endpoint || '-');
                    els[j].setAttribute('data-db-source', mapping.source || '-');
                    els[j].setAttribute('data-db-notes', mapping.notes || '');
                    count++;
                } else if (!els[j].hasAttribute('data-db-source') || els[j].getAttribute('data-db-source') === '-') {
                    els[j].setAttribute('data-db-source', mapping.source || getCurrentPhpPage());
                }
            }
        }
        return count;
    }

    // ===================== INIT =====================
    function init() {
        injectStyles();
        createTooltip();
        createIndicator();
        createPanel();

        // Auto-apply config mappings
        var applied = autoApplyConfig();

        observer.observe(document.body, { childList: true, subtree: true });

        console.log('%c[DEBUG UI MAP] Cargado. ' + applied + ' elementos auto-mapeados. Pulsa Ctrl+Shift+D o click en boton DEBUG para activar/desactivar.', 'color: #e74c3c; font-weight: bold; font-size: 14px;');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
