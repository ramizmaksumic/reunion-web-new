const cookieName = 'reunion_consent';
const version = 1;
const lifetime = 180 * 24 * 60 * 60;
const signalKey = 'reunion:consent-changed';
const optionalCategories = ['analytics', 'external'];

function readChoice() {
    const entry = document.cookie.split('; ').find(cookie => cookie.startsWith(cookieName + '='));
    if (!entry) return null;

    try {
        const choice = JSON.parse(decodeURIComponent(entry.slice(cookieName.length + 1)));
        const age = Date.now() - choice.chosenAt;
        if (choice.version === version &&
            Number.isSafeInteger(choice.chosenAt) && age >= 0 && age < lifetime * 1000 &&
            optionalCategories.every(category => typeof choice[category] === 'boolean')) {
            return choice;
        }
    } catch {
        // Invalid or unreadable values require a fresh choice.
    }

    return null;
}

export function initializeConsent() {
    const root = document.querySelector('[data-cookie-consent]');
    if (!root || window.ReunionConsent) return;

    const banner = root.querySelector('[data-consent-banner]');
    const dialog = root.querySelector('dialog');
    const fields = optionalCategories.map(category => dialog.querySelector('[name="' + category + '"]'));
    const notice = root.querySelector('[data-consent-notice]');
    let persistedChoice = readChoice();
    let choice = persistedChoice;
    let returnFocus;

    const settings = () => Object.freeze({
        necessary: true,
        ...Object.fromEntries(optionalCategories.map(category => [category, choice?.[category] === true])),
        hasChoice: choice !== null,
    });

    function render() {
        banner.hidden = choice !== null;
        fields.forEach(field => { field.checked = choice?.[field.name] === true; });
    }

    function notify() {
        render();
        window.dispatchEvent(new CustomEvent('reunion:consent-change', { detail: settings() }));
    }

    function sync() {
        const next = readChoice();
        if (JSON.stringify(next) === JSON.stringify(persistedChoice)) {
            if (choice && Date.now() - choice.chosenAt >= lifetime * 1000) {
                choice = null;
                notify();
            }
            return;
        }
        persistedChoice = next;
        choice = next;
        notice.textContent = '';
        notify();
    }

    function save(values) {
        choice = {
            version,
            ...Object.fromEntries(optionalCategories.map(category => [category, values[category] === true])),
            chosenAt: Date.now(),
        };
        const encoded = encodeURIComponent(JSON.stringify(choice));
        const secure = location.protocol === 'https:' ? '; Secure' : '';
        try {
            document.cookie = cookieName + '=' + encoded + '; Max-Age=' + lifetime + '; Path=/; SameSite=Lax' + secure;
        } catch {
            // The choice can still apply to the current document.
        }
        persistedChoice = readChoice();
        const saved = JSON.stringify(persistedChoice) === JSON.stringify(choice);
        if (saved) {
            try {
                localStorage.setItem(signalKey, String(choice.chosenAt));
            } catch {
                // Other tabs also re-read the cookie periodically and on focus.
            }
        }
        if (dialog.open) dialog.close();
        notify();
        notice.textContent = saved
            ? 'Postavke kolačića su sačuvane.'
            : 'Postavke vrijede za ovu stranicu. Preglednik nije sačuvao izbor.';
    }

    function openSettings() {
        sync();
        if (dialog.open) return;
        returnFocus = document.activeElement;
        render();
        dialog.showModal();
    }

    dialog.addEventListener('close', () => {
        const target = returnFocus?.isConnected && !returnFocus.closest('[hidden]')
            ? returnFocus
            : document.querySelector('footer [data-consent-open]');
        target?.focus();
    });

    document.querySelectorAll('[data-consent-open]').forEach(button => {
        button.addEventListener('click', openSettings);
    });
    root.querySelectorAll('[data-consent-choice]').forEach(button => {
        button.addEventListener('click', () => {
            const enabled = button.dataset.consentChoice === 'all';
            save(Object.fromEntries(optionalCategories.map(category => [category, enabled])));
            if (!button.closest('dialog')) document.querySelector('footer [data-consent-open]')?.focus({ preventScroll: true });
        });
    });
    dialog.querySelector('[data-consent-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-consent-save]').addEventListener('click', () => {
        save(Object.fromEntries(fields.map(field => [field.name, field.checked])));
    });

    window.ReunionConsent = Object.freeze({
        has: category => category === 'necessary' || (optionalCategories.includes(category) && choice?.[category] === true),
        getSettings: settings,
        openSettings,
        subscribe(listener) {
            const handler = event => listener(event.detail);
            window.addEventListener('reunion:consent-change', handler);
            return () => window.removeEventListener('reunion:consent-change', handler);
        },
    });

    window.addEventListener('storage', event => {
        if (event.key === signalKey || event.key === null) sync();
    });
    window.addEventListener('pageshow', sync);
    window.addEventListener('focus', sync);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) sync();
    });
    window.setInterval(() => { if (!document.hidden) sync(); }, 2000);

    const map = document.querySelector('[data-consent-map]');
    if (map) {
        const placeholder = map.querySelector('[data-map-placeholder]');
        const mount = map.querySelector('[data-map-mount]');
        const loadButton = map.querySelector('[data-map-allow]');
        function updateMap({ external }) {
            const iframe = mount.querySelector('iframe');
            if (external && !iframe) {
                const frame = map.querySelector('template').content.querySelector('iframe').cloneNode(true);
                frame.src = frame.dataset.src;
                mount.append(frame);
            } else if (!external && iframe) {
                iframe.remove();
            }
            mount.hidden = !external;
            placeholder.hidden = external;
        }
        loadButton.addEventListener('click', () => {
            sync();
            save({ ...settings(), external: true });
            mount.focus();
        });
        window.ReunionConsent.subscribe(updateMap);
        updateMap(settings());
    }

    render();
}
