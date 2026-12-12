{{--
    Consent Mode defaults + CTA event delegation.

    IMPORTANT: this partial deliberately loads NO tags. The site already has a
    consent-gated loader at the bottom of this layout which injects GA4, GTM,
    Clarity, Meta Pixel, Google Ads, TikTok and Pinterest from settings once the
    visitor accepts. Adding a second gtag.js here would have double-counted every
    pageview and conversion — exactly the duplicate installation the audit warns
    about. What was genuinely missing is the two things below.

    1. Google Consent Mode v2 defaults. These must run BEFORE any tag loads,
       which is why this sits in <head>. Without it, Google Ads cannot model
       conversions for visitors who decline, and EEA traffic is non-compliant.

    2. A delegated click listener. Any element carrying data-zw-track pushes an
       event, so WhatsApp buttons, call links and enquiry CTAs are measurable
       without wiring each one individually.

    The lead conversion itself fires on /danke, not on click, so it counts
    completed enquiries rather than intent.
--}}
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }

    gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
        functionality_storage: 'granted',
        security_storage: 'granted',
        wait_for_update: 500
    });

    // Mirror an existing consent choice so returning visitors are not re-gated.
    try {
        var stored = JSON.parse(localStorage.getItem('harry-zanzibar-cookie-consent') || 'null');
        if (stored && (stored.analytics || stored.marketing)) {
            gtag('consent', 'update', {
                analytics_storage:   stored.analytics ? 'granted' : 'denied',
                ad_storage:          stored.marketing ? 'granted' : 'denied',
                ad_user_data:        stored.marketing ? 'granted' : 'denied',
                ad_personalization:  stored.marketing ? 'granted' : 'denied'
            });
        }
    } catch (e) { /* storage unavailable — stay denied */ }

    document.addEventListener('click', function (e) {
        var el = e.target.closest ? e.target.closest('[data-zw-track]') : null;
        if (!el) return;
        var name = el.getAttribute('data-zw-track');
        var payload = {
            event: name,
            cta_label: el.getAttribute('data-zw-label') || '',
            page_location: window.location.href
        };
        window.dataLayer.push(payload);
        if (typeof gtag === 'function') { gtag('event', name, payload); }
    }, true);
</script>
