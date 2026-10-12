// Navegación sin recarga completa para que el audio de fondo no se corte.
(function () {
    async function load(url, options, push) {
        let res;
        try {
            res = await fetch(url, options);
        } catch (e) {
            location.href = url;
            return;
        }
        if (!(res.headers.get('content-type') || '').includes('text/html')) {
            location.href = url;
            return;
        }

        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        const next = doc.querySelector('.site-container');
        const current = document.querySelector('.site-container');
        if (!next || !current) {
            location.href = url;
            return;
        }

        document.title = doc.title;
        document.body.dataset.page = doc.body.dataset.page || '';

        const newLinks = doc.querySelectorAll('.nav-links a');
        document.querySelectorAll('.nav-links a').forEach((a, i) => {
            a.className = newLinks[i] ? newLinks[i].className : '';
        });

        const imported = document.importNode(next, true);
        current.replaceWith(imported);
        // Los scripts insertados por parser no se ejecutan; se recrean
        imported.querySelectorAll('script').forEach(old => {
            const s = document.createElement('script');
            s.textContent = old.textContent;
            old.replaceWith(s);
        });

        if (push) history.pushState({}, '', res.url);
        const hash = new URL(res.url).hash;
        if (hash && document.querySelector(hash)) {
            document.querySelector(hash).scrollIntoView();
        } else {
            window.scrollTo(0, 0);
        }

        if (window.initPage) window.initPage();
        if (window.updateSpotifyWidget) window.updateSpotifyWidget();
    }

    document.addEventListener('click', e => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest('a[href]');
        if (!a || (a.target && a.target !== '_self') || a.hasAttribute('download')) return;

        const u = new URL(a.href, location.href);
        if (u.origin !== location.origin || !u.pathname.endsWith('.php') || u.searchParams.has('lang')) return;
        if (u.pathname === location.pathname && u.search === location.search && u.hash) return;

        e.preventDefault();
        load(u.href, undefined, true);
    });

    document.addEventListener('submit', e => {
        const form = e.target;
        if (e.defaultPrevented || !form.closest('.site-container')) return;
        const action = new URL(form.getAttribute('action') || location.href, location.href);
        if (action.origin !== location.origin || (form.method || 'get').toLowerCase() !== 'post') return;

        e.preventDefault();
        load(action.href, { method: 'POST', body: new FormData(form) }, true);
    });

    window.addEventListener('popstate', () => load(location.href, undefined, false));
})();
