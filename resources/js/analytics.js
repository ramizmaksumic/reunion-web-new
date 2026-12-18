const types = ['home', 'service_listing', 'service_detail', 'portfolio_listing', 'project_detail',
    'blog_listing', 'blog_article', 'about', 'contact', 'inquiry', 'legal'];
const campaigns = {
    utm_source: ['google', 'bing', 'facebook', 'instagram', 'linkedin', 'newsletter'],
    utm_medium: ['organic', 'social', 'email', 'referral', 'cpc'],
    utm_campaign: ['branding', 'web-design', 'digitalni-marketing', 'portfolio'],
};
const referrers = ['google.com', 'google.ba', 'bing.com', 'facebook.com', 'instagram.com', 'linkedin.com'];
const locations = ['header', 'mobile_menu', 'content'];
const services = ['izrada-web-stranica', 'izrada-web-shopa', 'seo-optimizacija', 'odrzavanje-web-stranica', 'vodjenje-drustvenih-mreza', 'izrada-web-aplikacija', 'digitalni-marketing',
    'google-ads', 'pr-komunikacija', 'foto-video', 'branding', 'team-building', 'b4b'];

// Pure schema check, with no access to the tag or browser state.
export function validEvent(name, params, type, slug) {
    const exact = (...keys) => keys.length === Object.keys(params).length
        && keys.every(key => Object.hasOwn(params, key));
    switch (name) {
        case 'page_view': return exact();
        case 'view_service': return type === 'service_detail' && exact('service_slug') && params.service_slug === slug;
        case 'view_project': return type === 'project_detail' && exact('project_slug') && params.project_slug === slug;
        case 'quote_cta_click':
            return locations.includes(params.cta_location) && params.source_page_type === type
                && (type === 'service_detail'
                    ? exact('cta_location', 'source_page_type', 'service_slug') && params.service_slug === slug
                    : exact('cta_location', 'source_page_type'));
        case 'phone_click':
        case 'email_click':
            return exact('link_location') && ['header', 'footer', 'content'].includes(params.link_location);
        case 'inquiry_start':
        case 'generate_lead':
            return type === 'inquiry' && exact();
        case 'inquiry_step':
            return type === 'inquiry' && exact('from_step', 'to_step', 'direction')
                && [1, 2].includes(params.from_step) && params.to_step === params.from_step + 1
                && params.direction === 'forward';
        default: return false;
    }
}

function context(page) {
    const url = new URL(page.location);
    if (!types.includes(page.type) || !/^G-[A-Z0-9]{10}$/.test(page.id)
        || url.origin !== 'https://reunionagencija.com' || url.origin + url.pathname !== page.location
        || !/^\/[a-z0-9/-]*$/.test(url.pathname)) return;

    const slug = url.pathname.split('/').pop();
    if (page.type === 'service_detail' && !services.includes(slug)) return;
    if (page.type === 'project_detail' && !/^(?!.*\d{6})(?=.*[a-z])[a-z0-9-]{1,80}$/.test(slug)) return;

    const query = new URLSearchParams(window.location.search);
    for (const [key, allowed] of Object.entries(campaigns)) {
        const values = query.getAll(key);
        if (values.length === 1 && values[0].length <= 24 && allowed.includes(values[0])) {
            url.searchParams.set(key, values[0]);
        }
    }
    let referrer = '';
    if (document.referrer) {
        const host = new URL(document.referrer).hostname.replace(/^www\./, '');
        if (referrers.includes(host)) referrer = 'https://' + host + '/';
    }
    return {
        slug,
        fields: { page_title: page.type, page_location: url.href, page_referrer: referrer },
    };
}

const storage = granted => ({
    analytics_storage: granted ? 'granted' : 'denied',
    ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
});

function clearCookies(id) {
    // Dedicated prefix, root path, host-only scope. Also expire explicit domain variants.
    const domains = ['', '; Domain=' + window.location.hostname];
    if (window.location.hostname.endsWith('.reunionagencija.com')) domains.push('; Domain=reunionagencija.com');
    const present = document.cookie.split('; ').map(entry => entry.split('=', 1)[0]);
    for (const base of ['reunion_ga', 'reunion__ga']) {
        for (const name of [base, base + '_' + id.slice(2)]) {
            if (!present.includes(name)) continue;
            for (const domain of domains) document.cookie = name + '=; Max-Age=0; Path=/' + domain;
        }
    }
}

function safe(fn) {
    return (...args) => {
        try { fn(...args); } catch { /* Measurement must never interrupt the site. */ }
    };
}

const initialized = new WeakSet();

export const initializeAnalytics = safe(() => {
    const consent = window.ReunionConsent;
    const meta = document.querySelector('meta[name="reunion-analytics"]');
    if (!meta || !consent || initialized.has(document)) return;
    const page = JSON.parse(meta.content);
    const data = context(page);
    if (!data) return;
    initialized.add(document);

    const { id, type } = page;
    const { slug, fields } = data;
    const disable = 'ga-disable-' + id;
    const permitted = () => consent.has('analytics') === true;
    let active = false;
    let loading = false;
    let ready = false;
    let configured = false;
    let viewed = false;
    let pending = [];

    function tag() {
        window.dataLayer.push(arguments);
    }

    // Only local builders can supply parameters. Never spread event details into a tag.
    function send(name, params = {}) {
        if (!active || !permitted() || !validEvent(name, params, type, slug)) return;
        if (!configured) {
            if (loading && pending.length < 32) pending.push([name, params]);
            return;
        }
        tag('event', name, { ...fields, ...params, send_to: id });
    }

    function start() {
        if (!active || !permitted()) return;
        tag('consent', 'update', storage(true));
        if (!configured) {
            tag('js', new Date());
            tag('set', { ...fields });
            tag('config', id, {
                ...fields, send_page_view: false, allow_google_signals: false,
                allow_ad_personalization_signals: false, cookie_prefix: 'reunion',
                cookie_domain: 'none', cookie_path: '/', cookie_expires: 15552000,
                cookie_update: false, ...(page.debug === true ? { debug_mode: true } : {}),
            });
            configured = true;
        }
        if (!viewed) {
            viewed = true;
            send('page_view');
            if (type === 'service_detail') send('view_service', { service_slug: slug });
            if (type === 'project_detail') send('view_project', { project_slug: slug });
        }
        for (const args of pending.splice(0)) send(...args);
    }

    function sync() {
        if (!permitted()) {
            pending = [];
            window[disable] = true;
            const wasActive = active;
            active = false;
            if (wasActive) tag('consent', 'update', storage(false));
            clearCookies(id);
            return;
        }
        if (active) return;
        active = true;
        window[disable] = false;
        if (ready) return start();
        if (loading) return;

        loading = true;
        window.dataLayer ??= [];
        tag('consent', 'default', storage(false));
        const script = document.createElement('script');
        script.async = true;
        script.referrerPolicy = 'no-referrer';
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
        script.onload = safe(() => {
            loading = false;
            ready = true;
            start();
        });
        script.onerror = () => {
            loading = false;
            pending = [];
        };
        document.head.append(script);
    }

    document.addEventListener('click', safe(event => {
        if (!event.isTrusted) return;
        const link = event.target.closest('a[href]');
        if (!link) return;
        const location = link.closest('footer') ? 'footer' : link.closest('header') ? 'header' : 'content';
        if (link.protocol === 'tel:') send('phone_click', { link_location: location });
        else if (link.protocol === 'mailto:') send('email_click', { link_location: location });
        else if (locations.includes(link.dataset.quote)) {
            send('quote_cta_click', {
                cta_location: link.dataset.quote, source_page_type: type,
                ...(type === 'service_detail' ? { service_slug: slug } : {}),
            });
        }
    }));

    if (type === 'inquiry') listenForInquiry(send);
    consent.subscribe(safe(sync));
    sync();
});

function listenForInquiry(send) {
    let started = false;
    let completed = false;
    const steps = new Set();
    function begin() {
        if (started || completed) return;
        started = true;
        send('inquiry_start');
    }
    document.addEventListener('input', safe(event => {
        if (event.isTrusted && event.target.closest('[data-inquiry] form')
            && event.target.matches('input:not([type="hidden"], [tabindex="-1"]), textarea, select')) begin();
    }));

    const confirmed = event => event.__livewire?.name === event.type && event.target.matches('[data-inquiry]');
    window.addEventListener('inquiry-step', safe(event => {
        if (!confirmed(event) || completed) return;
        const { from_step: from, to_step: to } = event.detail;
        if (![1, 2].includes(from) || to !== from + 1 || steps.has(from)) return;
        steps.add(from);
        begin();
        send('inquiry_step', { from_step: from, to_step: to, direction: 'forward' });
    }));
    window.addEventListener('inquiry-sent', safe(event => {
        if (!confirmed(event) || completed) return;
        completed = true;
        send('generate_lead');
    }));
}
