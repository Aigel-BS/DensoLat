<?php
/**
 * Elemento de Consentimiento de Cookies y Privacidad
 * Cumple con regulaciones de privacidad (EUA / México / LATAM)
 * Integra Google Consent Mode v2 para Google Analytics y Google Ads
 */

$ga_tags = array(
    'latam' => 'G-KBDWJPVRL2',
    'co'    => 'G-N2M7591Q9G',
    'ar'    => 'G-8VL65FZ869',
    'cl'    => 'G-5S1EFM9BT5',
    'ec'    => 'G-P6YLVE1MB1',
    'mx'    => 'G-BTWZWJKJFG',
    'pe'    => 'G-F3NSNLTRC1',
    've'    => 'G-78045YBSF2',
    'car'   => 'G-6GBWW3VB20',
    'cam'   => 'G-GC7XC9MMB1',
    'pr'    => 'G-FE4ZP742K6',
    'sv'    => 'G-R94R596CC8'
);

$current_ga_id = isset($region) && isset($ga_tags[$region]) ? $ga_tags[$region] : 'G-BTWZWJKJFG';
$current_ads_id = 'AW-16557590999';

// URL de la política de privacidad interna
$privacy_url = $this->Html->url(array(
    'controller' => 'pages',
    'action'     => 'privacidad',
    isset($region) ? $region : 'mx'
));
?>

<!-- Contenedor del Banner de Cookies -->
<div id="denso-cookie-banner" class="denso-cookie-banner" style="display: none;" role="region" aria-label="Aviso de Cookies">
    <div class="denso-cookie-banner-content">
        <p class="denso-cookie-banner-text">
            Este sitio web utiliza tecnologías como cookies para habilitar la funcionalidad esencial del sitio, así como para análisis, personalización y publicidad dirigida. 
            <a href="<?= $privacy_url ?>" class="denso-cookie-link" target="_blank" rel="noopener">Política de privacidad</a>
        </p>
        <div class="denso-cookie-banner-actions">
            <button type="button" id="denso-cookie-btn-accept" class="denso-cookie-btn denso-cookie-btn-primary">Aceptar</button>
            <button type="button" id="denso-cookie-btn-deny" class="denso-cookie-btn denso-cookie-btn-primary">Rechazar no esenciales</button>
            <button type="button" id="denso-cookie-btn-manage" class="denso-cookie-btn denso-cookie-btn-primary">Administrar preferencias</button>
        </div>
    </div>
</div>

<!-- Modal / Panel Lateral de Preferencias de Almacenamiento -->
<div id="denso-cookie-modal" class="denso-cookie-modal" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="denso-cookie-modal-title">
    <div class="denso-cookie-modal-backdrop" id="denso-cookie-modal-backdrop"></div>
    <div class="denso-cookie-modal-panel">
        <div class="denso-cookie-modal-header">
            <h2 id="denso-cookie-modal-title" class="denso-cookie-modal-title">Preferencias de almacenamiento</h2>
            <button type="button" id="denso-cookie-modal-close" class="denso-cookie-modal-close" aria-label="Cerrar">&times;</button>
        </div>
        
        <div class="denso-cookie-modal-body">
            <p class="denso-cookie-modal-desc">
                Cuando visita sitios web, estos pueden almacenar o recuperar datos sobre usted utilizando cookies y tecnologías similares ("cookies"). Las cookies pueden ser necesarias para la funcionalidad básica del sitio web, así como para otros fines. Tiene la opción de deshabilitar ciertos tipos de cookies, aunque hacerlo puede afectar su experiencia en el sitio web.
            </p>
            <p style="margin-bottom: 20px;">
                <a href="<?= $privacy_url ?>" class="denso-cookie-link" target="_blank" rel="noopener">Política de privacidad</a>
            </p>

            <!-- Categoría: Esenciales -->
            <div class="denso-cookie-category">
                <div class="denso-cookie-cat-header">
                    <div class="denso-cookie-cat-info">
                        <h3>Esenciales</h3>
                        <span class="denso-cookie-badge-required">Siempre activas</span>
                    </div>
                    <label class="denso-switch">
                        <input type="checkbox" id="cookie-pref-essential" checked disabled>
                        <span class="denso-slider denso-slider-disabled"></span>
                    </label>
                </div>
                <p class="denso-cookie-cat-desc">
                    Requeridas para habilitar la funcionalidad básica del sitio web. No puede desactivar las cookies esenciales.
                </p>
                <div class="denso-cookie-disclosure-trigger" onclick="densoToggleDisclosure('disc-essential')">
                    <span>Ver detalles</span>
                    <span id="disc-arrow-essential" class="disclosure-arrow">&#9662;</span>
                </div>
                <div id="disc-essential" class="denso-cookie-disclosure-content" style="display: none;">
                    <p>Incluye cookies técnicas, de sesión, navegación segura y almacenamiento de consentimiento.</p>
                </div>
            </div>

            <!-- Categoría: Publicidad dirigida -->
            <div class="denso-cookie-category">
                <div class="denso-cookie-cat-header">
                    <div class="denso-cookie-cat-info">
                        <h3>Publicidad dirigida</h3>
                    </div>
                    <label class="denso-switch">
                        <input type="checkbox" id="cookie-pref-advertising">
                        <span class="denso-slider"></span>
                    </label>
                </div>
                <p class="denso-cookie-cat-desc">
                    Se utilizan para mostrar publicidad que sea más relevante para usted y sus intereses. También pueden utilizarse para limitar la cantidad de veces que ve un anuncio y medir la efectividad de las campañas publicitarias. Las redes publicitarias suelen ubicarlas con el permiso del operador del sitio web.
                </p>
                <div class="denso-cookie-disclosure-trigger" onclick="densoToggleDisclosure('disc-ads')">
                    <span>Ver detalles</span>
                    <span id="disc-arrow-ads" class="disclosure-arrow">&#9662;</span>
                </div>
                <div id="disc-ads" class="denso-cookie-disclosure-content" style="display: none;">
                    <p>Gestionadas por servicios publicitarios como Google Ads para personalizar y medir anuncios.</p>
                </div>
            </div>

            <!-- Categoría: Personalización -->
            <div class="denso-cookie-category">
                <div class="denso-cookie-cat-header">
                    <div class="denso-cookie-cat-info">
                        <h3>Personalización</h3>
                    </div>
                    <label class="denso-switch">
                        <input type="checkbox" id="cookie-pref-personalization">
                        <span class="denso-slider"></span>
                    </label>
                </div>
                <p class="denso-cookie-cat-desc">
                    Permiten al sitio web recordar las elecciones que realiza (como su nombre de usuario, idioma o la región en la que se encuentra) y proporcionar funciones mejoradas y más personales. Por ejemplo, un sitio web puede proporcionarle informes meteorológicos locales o noticias de tráfico almacenando datos sobre su ubicación general.
                </p>
                <div class="denso-cookie-disclosure-trigger" onclick="densoToggleDisclosure('disc-personalization')">
                    <span>Ver detalles</span>
                    <span id="disc-arrow-personalization" class="disclosure-arrow">&#9662;</span>
                </div>
                <div id="disc-personalization" class="denso-cookie-disclosure-content" style="display: none;">
                    <p>Permite conservar selección de país/región, configuraciones de visualización y contenidos a medida.</p>
                </div>
            </div>

            <!-- Categoría: Análisis -->
            <div class="denso-cookie-category">
                <div class="denso-cookie-cat-header">
                    <div class="denso-cookie-cat-info">
                        <h3>Análisis</h3>
                    </div>
                    <label class="denso-switch">
                        <input type="checkbox" id="cookie-pref-analytics">
                        <span class="denso-slider"></span>
                    </label>
                </div>
                <p class="denso-cookie-cat-desc">
                    Ayudan al operador del sitio web a comprender cómo funciona su sitio web, cómo los visitantes interactúan con el sitio y si puede haber problemas técnicos.
                </p>
                <div class="denso-cookie-disclosure-trigger" onclick="densoToggleDisclosure('disc-analytics')">
                    <span>Ver detalles</span>
                    <span id="disc-arrow-analytics" class="disclosure-arrow">&#9662;</span>
                </div>
                <div id="disc-analytics" class="denso-cookie-disclosure-content" style="display: none;">
                    <p>Utilizado por Google Analytics para métricas agregadas de tráfico, páginas visitadas y rendimiento.</p>
                </div>
            </div>

            <!-- Categoría: No vender ni compartir mi información personal -->
            <div class="denso-cookie-category">
                <div class="denso-cookie-cat-header">
                    <div class="denso-cookie-cat-info">
                        <h3>No vender ni compartir mi información personal</h3>
                    </div>
                    <label class="denso-switch">
                        <input type="checkbox" id="cookie-pref-donotsell" checked>
                        <span class="denso-slider denso-slider-purple"></span>
                    </label>
                </div>
                <p class="denso-cookie-cat-desc">
                    Al activar esta opción, indica expresamente que no consiente la venta ni el intercambio de sus datos personales con terceros para publicidad de comportamiento entre contextos.
                </p>
            </div>
        </div>

        <div class="denso-cookie-modal-footer">
            <button type="button" id="denso-cookie-btn-reject-all" class="denso-cookie-btn denso-cookie-btn-secondary">Rechazar no esenciales</button>
            <button type="button" id="denso-cookie-btn-save-prefs" class="denso-cookie-btn denso-cookie-btn-primary">Guardar preferencias</button>
        </div>
    </div>
</div>

<style>
/* Estilos del Banner de Cookies DENSO */
.denso-cookie-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    width: 100%;
    background-color: #1b2631;
    color: #e4e7eb;
    z-index: 999999;
    padding: 20px 24px;
    box-shadow: 0 -4px 18px rgba(0, 0, 0, 0.45);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    box-sizing: border-box;
}

.denso-cookie-banner-content {
    max-width: 1240px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 28px;
    flex-wrap: wrap;
}

.denso-cookie-banner-text {
    flex: 1 1 500px;
    font-size: 13.5px;
    line-height: 1.5;
    margin: 0;
    color: #cbd5e1;
}

.denso-cookie-link {
    color: #ffffff;
    text-decoration: underline;
    font-weight: 500;
}
.denso-cookie-link:hover {
    color: #ff4d6d;
}

.denso-cookie-banner-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 220px;
}

@media (min-width: 768px) {
    .denso-cookie-banner-actions {
        min-width: 240px;
    }
}

.denso-cookie-btn {
    border: none;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    padding: 10px 18px;
    cursor: pointer;
    text-align: center;
    transition: background-color 0.2s ease, opacity 0.2s ease;
    width: 100%;
    box-sizing: border-box;
    display: inline-block;
}

.denso-cookie-btn-primary {
    background: linear-gradient(180deg, #dc0a34 0%, #b8082b 100%);
    color: #ffffff !important;
    border: 1px solid #9e0624;
}
.denso-cookie-btn-primary:hover {
    background: linear-gradient(180deg, #ea1842 0%, #c90930 100%);
}

.denso-cookie-btn-secondary {
    background: #334155;
    color: #f1f5f9 !important;
    border: 1px solid #475569;
}
.denso-cookie-btn-secondary:hover {
    background: #475569;
}

/* Modal Lateral de Preferencias (Storage Preferences) */
.denso-cookie-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 100%;
    z-index: 1000000;
    display: flex;
    justify-content: flex-end;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    box-sizing: border-box;
}

.denso-cookie-modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.65);
}

.denso-cookie-modal-panel {
    position: relative;
    width: 100%;
    max-width: 480px;
    height: 100%;
    background-color: #1a2530;
    color: #f1f5f9;
    display: flex;
    flex-direction: column;
    box-shadow: -5px 0 25px rgba(0, 0, 0, 0.6);
    overflow: hidden;
    z-index: 2;
}

.denso-cookie-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid #2d3748;
}

.denso-cookie-modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #ffffff;
    margin: 0;
}

.denso-cookie-modal-close {
    background: transparent;
    border: none;
    color: #cbd5e1;
    font-size: 28px;
    line-height: 1;
    cursor: pointer;
    padding: 0 4px;
}
.denso-cookie-modal-close:hover {
    color: #ffffff;
}

.denso-cookie-modal-body {
    padding: 20px 24px;
    overflow-y: auto;
    flex: 1;
}

.denso-cookie-modal-desc {
    font-size: 13px;
    line-height: 1.55;
    color: #cbd5e1;
    margin-bottom: 14px;
}

.denso-cookie-category {
    padding: 16px 0;
    border-top: 1px solid #2d3748;
}

.denso-cookie-cat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}

.denso-cookie-cat-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.denso-cookie-cat-info h3 {
    font-size: 15px;
    font-weight: 600;
    color: #ffffff;
    margin: 0;
}

.denso-cookie-badge-required {
    font-size: 11px;
    color: #ffccd5;
    background: rgba(220, 10, 52, 0.25);
    padding: 2px 6px;
    border-radius: 3px;
    font-weight: 500;
}

.denso-cookie-cat-desc {
    font-size: 12.5px;
    line-height: 1.5;
    color: #94a3b8;
    margin: 0 0 8px 0;
}

.denso-cookie-disclosure-trigger {
    font-size: 12px;
    color: #e2e8f0;
    cursor: pointer;
    user-select: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-weight: 600;
    margin-top: 4px;
}
.denso-cookie-disclosure-trigger:hover {
    color: #ff4d6d;
}

.denso-cookie-disclosure-content {
    font-size: 12px;
    color: #cbd5e1;
    background: #0f172a;
    padding: 10px 12px;
    border-radius: 4px;
    margin-top: 8px;
    border-left: 3px solid #dc0a34;
}

.denso-cookie-modal-footer {
    display: flex;
    gap: 12px;
    padding: 16px 24px;
    border-top: 1px solid #2d3748;
    background: #151e27;
}

/* Switches / Toggles */
.denso-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}

.denso-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.denso-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #475569;
    transition: 0.3s;
    border-radius: 24px;
}

.denso-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

.denso-switch input:checked + .denso-slider {
    background-color: #10b981;
}

.denso-switch input:checked + .denso-slider-purple {
    background-color: #8b5cf6;
}

.denso-switch input:checked + .denso-slider:before {
    transform: translateX(20px);
}

.denso-slider-disabled {
    cursor: not-allowed;
    background-color: #10b981 !important;
    opacity: 0.65;
}
</style>

<script>
/**
 * Lógica de Consentimiento de Cookies DENSO
 * Sincronizado con Google Consent Mode v2
 */
(function() {
    var COOKIE_NAME = 'denso_cookie_consent_v1';
    var GA_ID = '<?= $current_ga_id ?>';
    var ADS_ID = '<?= $current_ads_id ?>';

    // 1. Inicializar gtag y Consent Mode v2 por defecto si no existen
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    window.gtag = window.gtag || gtag;

    // Función para leer cookie de consentimiento
    function getConsent() {
        try {
            var value = localStorage.getItem(COOKIE_NAME);
            if (value) return JSON.parse(value);
        } catch (e) {}

        var match = document.cookie.match(new RegExp('(^|;\\s*)' + COOKIE_NAME + '=([^;]+)'));
        if (match) {
            try {
                return JSON.parse(decodeURIComponent(match[2]));
            } catch (e) {}
        }
        return null;
    }

    // Función para guardar cookie de consentimiento
    function saveConsent(consent) {
        consent.timestamp = new Date().toISOString();
        var serialized = JSON.stringify(consent);
        try {
            localStorage.setItem(COOKIE_NAME, serialized);
        } catch (e) {}

        var d = new Date();
        d.setTime(d.getTime() + (365 * 24 * 60 * 60 * 1000));
        document.cookie = COOKIE_NAME + '=' + encodeURIComponent(serialized) + '; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';

        applyConsent(consent);
        hideBanner();
        hideModal();
    }

    // Función para aplicar consentimientos en Google Tag Manager / Gtag
    function applyConsent(consent) {
        var analyticsGranted = (consent && consent.analytics) ? 'granted' : 'denied';
        var adsGranted = (consent && consent.advertising) ? 'granted' : 'denied';
        var personalizationGranted = (consent && consent.personalization) ? 'granted' : 'denied';

        gtag('consent', 'update', {
            'analytics_storage': analyticsGranted,
            'ad_storage': adsGranted,
            'ad_user_data': adsGranted,
            'ad_personalization': adsGranted,
            'personalization_storage': personalizationGranted
        });

        // Cargar dinámicamente scripts de Analytics y Ads si se conceden permisos
        if (analyticsGranted === 'granted') {
            loadGtagScript(GA_ID);
        }
        if (adsGranted === 'granted') {
            loadGtagScript(ADS_ID);
        }

        // Disparar evento personalizado
        window.dispatchEvent(new CustomEvent('densoCookieConsentChanged', { detail: consent }));
    }

    // Helper para cargar script de gtag solo una vez
    var loadedScripts = {};
    function loadGtagScript(tagId) {
        if (!tagId || loadedScripts[tagId]) return;
        loadedScripts[tagId] = true;

        var script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(tagId);
        document.head.appendChild(script);

        gtag('js', new Date());
        gtag('config', tagId);
    }

    // Mostrar y ocultar elementos
    function showBanner() {
        var el = document.getElementById('denso-cookie-banner');
        if (el) el.style.display = 'block';
    }
    function hideBanner() {
        var el = document.getElementById('denso-cookie-banner');
        if (el) el.style.display = 'none';
    }

    function showModal() {
        var modal = document.getElementById('denso-cookie-modal');
        if (!modal) return;

        // Cargar estado actual en los switches
        var current = getConsent() || {
            essential: true,
            advertising: false,
            personalization: false,
            analytics: false,
            doNotSell: true
        };

        var chkAds = document.getElementById('cookie-pref-advertising');
        var chkPers = document.getElementById('cookie-pref-personalization');
        var chkAnalytics = document.getElementById('cookie-pref-analytics');
        var chkDoNotSell = document.getElementById('cookie-pref-donotsell');

        if (chkAds) chkAds.checked = !!current.advertising;
        if (chkPers) chkPers.checked = !!current.personalization;
        if (chkAnalytics) chkAnalytics.checked = !!current.analytics;
        if (chkDoNotSell) chkDoNotSell.checked = current.doNotSell !== false;

        modal.style.display = 'flex';
    }

    function hideModal() {
        var modal = document.getElementById('denso-cookie-modal');
        if (modal) modal.style.display = 'none';
    }

    // Exponer función global para abrir modal desde cualquier enlace del footer
    window.densoOpenCookiePreferences = function(e) {
        if (e && e.preventDefault) e.preventDefault();
        showModal();
    };

    window.densoToggleDisclosure = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        var isVisible = el.style.display !== 'none';
        el.style.display = isVisible ? 'none' : 'block';
    };

    // Al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        var existingConsent = getConsent();

        if (existingConsent) {
            applyConsent(existingConsent);
        } else {
            // Establecer estado por defecto de Consent Mode (denied)
            gtag('consent', 'default', {
                'analytics_storage': 'denied',
                'ad_storage': 'denied',
                'ad_user_data': 'denied',
                'ad_personalization': 'denied',
                'personalization_storage': 'denied'
            });
            showBanner();
        }

        // Listeners de los botones del banner
        var btnAccept = document.getElementById('denso-cookie-btn-accept');
        var btnDeny = document.getElementById('denso-cookie-btn-deny');
        var btnManage = document.getElementById('denso-cookie-btn-manage');

        if (btnAccept) {
            btnAccept.addEventListener('click', function() {
                saveConsent({
                    essential: true,
                    advertising: true,
                    personalization: true,
                    analytics: true,
                    doNotSell: false
                });
            });
        }

        if (btnDeny) {
            btnDeny.addEventListener('click', function() {
                saveConsent({
                    essential: true,
                    advertising: false,
                    personalization: false,
                    analytics: false,
                    doNotSell: true
                });
            });
        }

        if (btnManage) {
            btnManage.addEventListener('click', function() {
                showModal();
            });
        }

        // Listeners del modal
        var modalClose = document.getElementById('denso-cookie-modal-close');
        var modalBackdrop = document.getElementById('denso-cookie-modal-backdrop');
        var btnSavePrefs = document.getElementById('denso-cookie-btn-save-prefs');
        var btnRejectAll = document.getElementById('denso-cookie-btn-reject-all');

        if (modalClose) modalClose.addEventListener('click', hideModal);
        if (modalBackdrop) modalBackdrop.addEventListener('click', hideModal);

        if (btnSavePrefs) {
            btnSavePrefs.addEventListener('click', function() {
                var chkAds = document.getElementById('cookie-pref-advertising');
                var chkPers = document.getElementById('cookie-pref-personalization');
                var chkAnalytics = document.getElementById('cookie-pref-analytics');
                var chkDoNotSell = document.getElementById('cookie-pref-donotsell');

                saveConsent({
                    essential: true,
                    advertising: chkAds ? chkAds.checked : false,
                    personalization: chkPers ? chkPers.checked : false,
                    analytics: chkAnalytics ? chkAnalytics.checked : false,
                    doNotSell: chkDoNotSell ? chkDoNotSell.checked : true
                });
            });
        }

        if (btnRejectAll) {
            btnRejectAll.addEventListener('click', function() {
                saveConsent({
                    essential: true,
                    advertising: false,
                    personalization: false,
                    analytics: false,
                    doNotSell: true
                });
            });
        }
    });
})();
</script>
