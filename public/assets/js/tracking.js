/* Google Analytics events and UTM capture. Event names match shapirolaw.com so both sites report the same way.
   Nothing the visitor types (name, phone, message, case type) is ever sent to Google. */
(function () {
    // No-op where the Google tag is not loaded (any host but the live site).
    var track = function (name, params) {
        if (typeof window.gtag === 'function') window.gtag('event', name, params || {});
    };

    var EVENTS = { 'tel:': 'phone_call_click', 'mailto:': 'email_click' };

    document.addEventListener('click', function (event) {
        var link = event.target.closest && event.target.closest('a[href^="tel:"], a[href^="mailto:"]');
        if (!link) return;
        var area = link.closest('#mobile-nav-drawer') ? 'mobile_menu'
            : link.closest('header') ? 'header'
            : link.closest('footer') ? 'footer'
            : link.closest('main') ? 'body'
            : 'other';
        track(EVENTS[link.protocol], { location: area });
    });

    // The server prints this marker only after a lead is saved, so rejected forms never count.
    if (document.querySelector('[data-lead-saved]')) track('contact_form_submit');

    // UTM capture: a new campaign link replaces the stored one; it is kept for 30 days and sent with the form.
    var KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];
    var query = new URLSearchParams(window.location.search);
    var utm = {};
    KEYS.forEach(function (key) {
        if (query.get(key)) utm[key] = query.get(key).slice(0, 255);
    });

    if (Object.keys(utm).length) {
        document.cookie = 'utm_params=' + encodeURIComponent(JSON.stringify(utm)) + '; path=/; max-age=2592000; SameSite=Lax';
    } else {
        var saved = document.cookie.match(/(?:^|; )utm_params=([^;]*)/);
        try { utm = saved ? JSON.parse(decodeURIComponent(saved[1])) : {}; } catch (e) { utm = {}; }
    }

    KEYS.forEach(function (key) {
        if (!utm[key]) return;
        document.querySelectorAll('input[type="hidden"][name="' + key + '"]').forEach(function (input) { input.value = utm[key]; });
    });
})();
