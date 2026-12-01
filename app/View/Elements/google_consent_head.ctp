<?php
/**
 * Inicialización de Google Consent Mode v2 antes de cualquier script de medición
 */
?>
<script>
    // Inicializar dataLayer y función gtag
    window.dataLayer = window.dataLayer || [];
    function gtag(){ window.dataLayer.push(arguments); }
    window.gtag = window.gtag || gtag;

    // Verificar si ya existe consentimiento guardado
    (function() {
        var COOKIE_NAME = 'denso_cookie_consent_v1';
        var consent = null;
        try {
            var val = localStorage.getItem(COOKIE_NAME);
            if (val) consent = JSON.parse(val);
        } catch(e) {}

        if (!consent) {
            var match = document.cookie.match(new RegExp('(^|;\\s*)' + COOKIE_NAME + '=([^;]+)'));
            if (match) {
                try { consent = JSON.parse(decodeURIComponent(match[2])); } catch(e) {}
            }
        }

        var analyticsState = (consent && consent.analytics) ? 'granted' : 'denied';
        var adsState = (consent && consent.advertising) ? 'granted' : 'denied';
        var personalizationState = (consent && consent.personalization) ? 'granted' : 'denied';

        gtag('consent', 'default', {
            'analytics_storage': analyticsState,
            'ad_storage': adsState,
            'ad_user_data': adsState,
            'ad_personalization': adsState,
            'personalization_storage': personalizationState
        });
    })();
</script>
