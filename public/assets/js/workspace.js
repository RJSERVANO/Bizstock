(() => {
  'use strict';
  const {account, role, screen: initialScreen} = document.querySelector('main[data-screen]').dataset;
  const base = document.querySelector('meta[name="app-base-path"]').content;
  const pages = new Map();
  const paths = new Set(['/dashboard', '/products', '/reports/inventory', '/reports/transactions', '/help'].map(path => base + path));
  // Only keep an empty, inert page outline. No rows, input values or session data.
  const outlines = new Map();
  function remember(path, root) {
    const heading = root.querySelector('h1');
    if (!heading || !paths.has(path)) return;
    const outline = document.createDocumentFragment();
    outline.append(heading.cloneNode(true));
    const form = root.querySelector('form[data-search]');
    if (form) {
      const fields = document.createElement('fieldset');
      fields.className = form.className;
      fields.disabled = true;
      fields.inert = true;
      for (const input of form.querySelectorAll(':scope > .field')) {
        const copy = input.cloneNode(true);
        for (const control of copy.querySelectorAll('input')) control.value = '';
        for (const select of copy.querySelectorAll('select')) select.replaceChildren(new Option('Loading?', ''));
        fields.append(copy);
      }
      outline.append(fields);
    }
    outlines.set(path, outline);
  }
  remember(location.pathname, document.querySelector('main'));
  let lifetime = new AbortController();
  let navigation;
  let writes = 0;
  const workspace = window.BizStockWorkspace = {
    get signal() { return lifetime.signal; },
    register(screen, mount) {
      pages.set(screen, mount);
      if (initialScreen === screen) mount(lifetime.signal);
    }
  };
  for (const [event, delta] of [['bizstock:request-start', 1], ['bizstock:request-end', -1]]) {
    window.addEventListener(event, ({detail}) => {
      if (!['GET', 'HEAD'].includes(detail.method)) {
        writes += delta;
        if (delta > 0) { outlines.clear(); navigation?.abort(); }
      }
    });
  }
  async function visit(url, push) {
    navigation?.abort();
    const request = navigation = new AbortController();
    const main = document.querySelector('main');
    BizStockUI.closeDrawer();
    const pending = document.createElement('main');
    pending.id = 'main-content';
    pending.className = 'content';
    pending.setAttribute('aria-busy', 'true');
    const heading = document.createElement('h1');
    const destination = [...document.querySelectorAll('#sidebar .nav-link')].find(link => new URL(link.href).pathname === url.pathname);
    heading.textContent = destination?.textContent.trim() || 'Workspace';
    const status = document.createElement('p');
    status.dataset.loading = '';
    status.setAttribute('role', 'status');
    status.textContent = 'Loading current page?';
    pending.append(outlines.get(url.pathname)?.cloneNode(true) || heading, status);
    main.replaceWith(pending);
    try {
      const response = await fetch(url, {headers: {Accept: 'text/html'}, cache: 'no-store', signal: request.signal});
      if (!response.ok || response.redirected || !response.headers.get('Content-Type')?.startsWith('text/html')) {
        if (!request.signal.aborted) location.assign(url);
        return;
      }
      const fragment = document.createElement('template');
      fragment.innerHTML = await response.text();
      if (request.signal.aborted) return;
      const next = fragment.content.querySelector('main[data-screen]');
      const mount = pages.get(next?.dataset.screen);
      const name = root => root.querySelector('[data-own-name]')?.textContent;
      const photo = root => root.querySelector('[data-own-avatar]')?.dataset.hasImage;
      if (name(document) !== name(fragment.content) || photo(document) !== photo(fragment.content) ||
          !next || next.dataset.account !== account || next.dataset.role !== role || (!mount && next.dataset.screen !== 'help')) {
        location.assign(url);
        return;
      }
      lifetime.abort();
      lifetime = new AbortController();
      if (push) history.pushState(null, '', url);
      document.title = fragment.content.querySelector('title').textContent;
      const label = next.querySelector('h1').textContent;
      document.querySelector('.workspace-label strong').textContent = label;
      document.querySelectorAll('#sidebar a.nav-link').forEach(link => {
        if (new URL(link.href).pathname === url.pathname) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
      });
      for (const node of document.querySelectorAll('dialog [data-dialog-summary]')) node.replaceChildren();
      BizStockApi.useInitial(fragment.content.querySelector('#initial-page-data'));
      remember(url.pathname, next);
      pending.replaceWith(next);
      BizStockUI.enhanceFilters(next);
      mount?.(lifetime.signal);
      next.focus({preventScroll:true});
      window.scrollTo(0, 0);
    } catch (error) {
      if (!request.signal.aborted) location.assign(url);
    } finally {
      if (navigation === request) {
        navigation = null;
        if (request.signal.aborted && pending.isConnected) pending.replaceWith(main);
        window.dispatchEvent(new Event('bizstock:navigated'));
      }
    }
  }
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || link.target || link.download || event.defaultPrevented || event.button !== 0 ||
        event.ctrlKey || event.altKey || event.metaKey || event.shiftKey || writes || document.querySelector('dialog[open]')) return;
    const url = new URL(link.href);
    if (url.origin !== location.origin || !paths.has(url.pathname) || url.hash || url.href === location.href && !navigation) return;
    event.preventDefault();
    visit(url, true);
  });
  window.addEventListener('popstate', () => {
    if (writes || !paths.has(location.pathname) || document.querySelector('dialog[open]')) location.reload();
    else visit(new URL(location.href), false);
  });
  window.addEventListener('pagehide', () => navigation?.abort());
})();
