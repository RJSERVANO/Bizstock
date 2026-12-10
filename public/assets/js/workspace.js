(() => {
  'use strict';
  const {account, role, screen: initialScreen} = document.querySelector('main[data-screen]').dataset;
  const base = document.querySelector('meta[name="app-base-path"]').content;
  const pages = new Map();
  const paths = new Set(['/dashboard', '/products', '/reports/inventory', '/reports/transactions','/categories','/suppliers','/history','/movements','/stock-counts','/users','/audit-events','/analytics','/products/new','/account','/help'].map(path => base + path));
  const scope = document.querySelector('main').dataset.cacheScope;
  const snapshots = new Map();
  let mountedUrl = new URL(location.href);
  let preview;
  function clearPreview() {
    if (!preview) return;
    preview.remove();
    preview=null;
    document.querySelector('main').hidden=false;
  }
  function invalidate() { snapshots.clear(); clearPreview(); }
  window.addEventListener('bizstock:session-expired',invalidate);
  window.addEventListener('pagehide',invalidate);
  const channel = typeof BroadcastChannel === 'function' ? new BroadcastChannel('bizstock-invalidation') : null;
  channel?.addEventListener('message',invalidate);
  function remember(main) {
    if (!scope || preview || main.hidden || mountedUrl.pathname!==location.pathname) return;
    const screen=main.dataset.screen;
    if (!['dashboard','products'].includes(screen) || main.querySelector('[data-loading]:not([hidden]),[data-error]:not([hidden]),[data-stale]')) return;
    const result=main.querySelector('[data-results]:not([hidden])');
    const content=result?.querySelector(screen==='products'?'table':'.dashboard-metrics');
    if (!content || (main.querySelector('[data-activity-period]')?.value || '7')!=='7') return;
    const form=main.querySelector('[data-search]');
    let key=location.href;
    if (screen==='products' && !mountedUrl.search && form &&
        [...form.elements].every(el=>!el.name || (el.tagName==='SELECT'?el.value===(el.querySelector('option[selected]')||el.options[0])?.value:!el.value)) &&
        (new URLSearchParams(location.search).get('page')||'1')==='1') key=mountedUrl.href;
    const copy=content.cloneNode(true);
    for(const el of copy.querySelectorAll('img,button,input,select,script')) el.remove();
    for(const link of copy.querySelectorAll('a'))link.replaceWith(link.textContent);
    for(const el of copy.querySelectorAll('[id]'))el.removeAttribute('id');
    snapshots.delete(key);
    snapshots.set(key,{title:main.querySelector('h1').textContent,copy,time:Date.now()});
    if(snapshots.size>2)snapshots.delete(snapshots.keys().next().value);
  }
  let lifetime = new AbortController();
  let navigation;
  let writes = 0;
  const eligible = url => paths.has(url.pathname) || (role==='Admin' && url.pathname.startsWith(base+'/products/') && /^\d+\/edit$/.test(url.pathname.slice((base+'/products/').length)));
  const loads=new Map();
  function moduleFor(name,fragment) {
    if(pages.has(name))return Promise.resolve(pages.get(name));
    if(!loads.has(name)) {
      const src=[...fragment.querySelectorAll('script[src]')].map(s=>new URL(s.getAttribute('src'),location.href)).find(u=>u.origin===location.origin && u.pathname===base+'/assets/js/pages/'+name+'.js');
      if(!src)throw Error('Missing page initializer');
      const promise=new Promise((resolve,reject)=>{const script=document.createElement('script');script.src=src.href;script.onload=()=>pages.has(name)?resolve(pages.get(name)):reject(Error('Missing page initializer'));script.onerror=reject;document.head.append(script);});
      loads.set(name,promise.catch(error=>{loads.delete(name);throw error;}));
    }
    return loads.get(name);
  }
  const workspace = window.BizStockWorkspace = {
    get signal() { return lifetime.signal; },
    register(screen, mount) {
      pages.set(screen, mount);
      if (document.querySelector('main')?.dataset.screen===initialScreen && !navigation && (initialScreen===screen || (initialScreen==='account' && screen==='auth'))) mount(lifetime.signal);
    }
  };
  for (const [event, delta] of [['bizstock:request-start', 1], ['bizstock:request-end', -1]]) {
    window.addEventListener(event, ({detail}) => {
      if (!['GET', 'HEAD'].includes(detail.method)) {
        writes += delta;
        if (delta > 0) { invalidate(); channel?.postMessage('invalidate'); navigation?.abort(); }
      }
    });
  }
  async function visit(url, push) {
    navigation?.abort();
    const request = navigation = new AbortController();
    const main = document.querySelector('main');
    if (!main.hasAttribute('aria-busy')) remember(main);
    clearPreview();
    BizStockUI.closeDrawer();
    const breadcrumb = document.querySelector('.workspace-label strong');
    const destination = [...document.querySelectorAll('#sidebar .nav-link')].find(link => new URL(link.href).pathname === url.pathname);
    const label = destination?.textContent.trim() || 'workspace';
    breadcrumb.textContent = 'Opening ' + label;
    BizStockUI.announce('Opening ' + label);
    main.setAttribute('aria-busy', 'true');
    try {
      const response = await fetch(url, {headers: {Accept: 'text/html'}, cache: 'no-store', signal: request.signal});
      if (!response.ok || response.redirected || !response.headers.get('Content-Type')?.startsWith('text/html')) {
        if (!request.signal.aborted) {
          if (response.redirected || [401,403].includes(response.status)) main.hidden = true;
          location.assign(url);
        }
        return;
      }
      if (request.signal.aborted) return;
      const cached=snapshots.get(url.href);
      if (scope && response.headers.get('X-BizStock-Scope')===scope && cached && Date.now()-cached.time<30000) {
        preview=document.createElement('section');
        preview.className='content';
        const title=document.createElement('h1'),note=document.createElement('p');
        title.textContent=cached.title; note.textContent='Last viewed results. Refreshing current data…';
        note.setAttribute('role','status');
        preview.append(title,note,cached.copy.cloneNode(true));
        main.before(preview);main.hidden=true;
      }
      const fragment = document.createElement('template');
      fragment.innerHTML = await response.text();
      if (request.signal.aborted) return;
      const next = fragment.content.querySelector('main[data-screen]');
      const screen=next?.dataset.screen;
      const names=screen==='help'?[]:screen==='account'?['auth','account']:[screen];
      const name = root => root.querySelector('[data-own-name]')?.textContent;
      const photo = root => root.querySelector('[data-own-avatar]')?.dataset.hasImage;
      if (name(document) !== name(fragment.content) || photo(document) !== photo(fragment.content) ||
          !next || next.dataset.account !== account || next.dataset.role !== role) {
        main.hidden = true;
        location.assign(url);
        return;
      }
      const mounts=await Promise.all(names.map(name=>moduleFor(name,fragment.content)));
      if(request.signal.aborted || BizStockUI.dirty())return;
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
      clearPreview();
      mountedUrl=url;
      main.replaceWith(next);
      BizStockUI.mountPage(next,fragment.content);
      mounts.forEach(mount=>mount(lifetime.signal));
      window.BizStockImages?.mount(lifetime.signal);
      next.focus({preventScroll:true});
      window.scrollTo(0, 0);
    } catch (error) {
      if (!request.signal.aborted) location.assign(url);
    } finally {
      if (navigation === request) {
        navigation = null;
        clearPreview();
        if (main.isConnected) {
          main.removeAttribute('aria-busy');
          breadcrumb.textContent = main.querySelector('h1').textContent;
        }
        window.dispatchEvent(new Event('bizstock:navigated'));
      }
    }
  }
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || link.target || link.download || event.defaultPrevented || event.button !== 0 ||
        event.ctrlKey || event.altKey || event.metaKey || event.shiftKey || BizStockUI.dirty() || document.querySelector('dialog[open]')) return;
    const url = new URL(link.href);
    if (url.origin !== location.origin || !eligible(url) || url.hash || url.href === location.href && !navigation) return;
    event.preventDefault();
    if(writes){BizStockUI.announce('Wait for the current operation to finish.');return;}
    visit(url, true);
  });
  window.addEventListener('popstate', () => {
    if (writes || BizStockUI.dirty() || !eligible(new URL(location.href)) || document.querySelector('dialog[open]')) location.reload();
    else visit(new URL(location.href), false);
  });
  window.addEventListener('pagehide', () => navigation?.abort());
})();
