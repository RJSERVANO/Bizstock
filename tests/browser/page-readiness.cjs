const { chromium, request } = require('playwright');
const fs = require('node:fs');

const origin = process.env.CLOUD_SMOKE_ORIGIN;
const output = process.env.PERF_READINESS_OUTPUT;
if (!output || !/^https:\/\/bizstock-(?:liart|[a-z0-9]+-uspf)\.vercel\.app$/.test(origin) ||
    process.env.CLOUD_DEMO_CONFIRMED !== origin || process.env.CLOUD_SMOKE_AUTH !== '1') {
  throw Error('An explicitly confirmed BizStock demonstration deployment is required.');
}
const headers = origin === 'https://bizstock-liart.vercel.app' ? {} :
  {'x-vercel-protection-bypass': process.env.VERCEL_AUTOMATION_BYPASS_SECRET};
const standard = ['/dashboard','/products','/categories','/suppliers','/movements','/history','/stock-counts',
  '/reports/inventory','/reports/transactions','/analytics','/users','/audit-events','/account'];

function observeReadiness() {
  const timing = window.pageReadiness = {first_meaningful_ms:null, primary_controls_ms:null};
  const visible = el => el && !el.hidden && el.getClientRects().length > 0;
  const inspect = () => {
    const main = document.querySelector('main');
    if (!main) return;
    const form = main.querySelector('[data-product-form]');
    const loading = main.querySelector('[data-loading]');
    const ready = form ? visible(form) : loading ? loading.hidden && [main.querySelector('[data-results]'),main.querySelector('[data-empty]')].some(visible) :
      main.dataset.screen === 'help' || document.body.classList.contains('public-site') || !!main.querySelector('form');
    if (!ready) return;
    timing.first_meaningful_ms ??= performance.now();
    if (main.querySelector('input:not(:disabled),button:not(:disabled),select:not(:disabled),a[href],summary')) timing.primary_controls_ms ??= performance.now();
  };
  new MutationObserver(inspect).observe(document,{subtree:true,childList:true,attributes:true,attributeFilter:['hidden','disabled','aria-busy']});
  addEventListener('pageshow',inspect);
}

async function sample(page, path) {
  const start = Date.now();
  const response = await page.goto(origin + path,{waitUntil:'domcontentloaded',timeout:90000});
  if (response.status() !== 200 || new URL(page.url()).pathname !== path) throw Error('Unexpected page response for '+path);
  await page.waitForLoadState('networkidle',{timeout:90000});
  const metrics = await page.evaluate(() => {
    const nav = performance.getEntriesByType('navigation')[0], resources = performance.getEntriesByType('resource');
    const apis = resources.filter(r => new URL(r.name).pathname.includes('/api/v1/') && !/\/(image|photo)$/.test(new URL(r.name).pathname));
    return {...window.pageReadiness,html_response_ms:nav.responseEnd,html_ttfb_ms:nav.responseStart,
      logical_resource_requests:resources.length+1,transferred_requests:resources.filter(r=>r.transferSize>0).length+Number(nav.transferSize>0),
      transferred_bytes:nav.transferSize+resources.reduce((sum,r)=>sum+r.transferSize,0),
      authenticated_data_api_requests:apis.length,api_durations_ms:apis.map(r=>({path:new URL(r.name).pathname,ms:r.duration}))};
  });
  if (metrics.first_meaningful_ms === null || metrics.primary_controls_ms === null) throw Error('Readiness marker missing for '+path);
  return {...metrics,complete_page_ms:Date.now()-start};
}

(async()=>{
  const api = await request.newContext({baseURL:origin,extraHTTPHeaders:headers,timeout:90000});
  const browser = await chromium.launch({channel:'chrome'});
  try {
    const anonymous = await browser.newContext({extraHTTPHeaders:headers});
    await anonymous.addInitScript(observeReadiness);
    const publicPage = await anonymous.newPage();
    const pages = {}, operations = {};
    async function record(page,path,key=path) { (pages[key]??=[]).push(await sample(page,path)); }
    for(let round=0;round<3;round++) for(const path of ['/','/login']) await record(publicPage,path);
    await anonymous.close();
    const token = (await (await api.get('/api/v1/auth/csrf')).json()).data.csrf_token;
    let start = Date.now();
    const login = await api.post('/api/v1/auth/login',{headers:{'X-CSRF-Token':token},data:{
      username:process.env.CLOUD_ADMIN_USERNAME,password:process.env.CLOUD_ADMIN_PASSWORD}});
    if(login.status()!==200) throw Error('Readiness login HTTP '+login.status());
    operations.login_post_ms=Date.now()-start;
    const context=await browser.newContext({storageState:await api.storageState(),extraHTTPHeaders:headers});
    await context.addInitScript(observeReadiness);
    const page=await context.newPage();
    const productList=await api.get('/api/v1/products?per_page=1');
    if(productList.status()!==200) throw Error('Catalogue read failed');
    const product=(await productList.json()).data[0];
    const paths=process.env.PERF_EXTRA_ONLY==='1'?[]:[...standard];
    paths.push('/help','/products/new');
    if(product) paths.push('/products/'+product.product_id+'/edit');
    for(let round=0;round<3;round++) {
      for(const path of paths) await record(page,path,path.endsWith('/edit')?'/products/:id/edit':path);
      for(const [key,query] of [['filter','stock_status=low_stock'],['search','q='+encodeURIComponent(product?.sku||'inventory')]]) {
        start=Date.now();
        const response=await api.get('/api/v1/products?'+query);
        if(response.status()!==200) throw Error('Catalogue '+key+' failed');
        await response.body();
        (operations[key+'_api_ms']??=[]).push(Date.now()-start);
      }
    }
    fs.writeFileSync(output,JSON.stringify({origin,at_utc:new Date().toISOString(),pages,operations,notes:
      'Chrome, three sequential visits per page. Complete includes 500 ms network idle. Readiness records visible results or a usable form, subject to the specified DOM marker. Public pages use an anonymous browser. First visit uses a fresh browser cache. Container restart is not inferred.'},null,2));
    console.log('Readiness recorded for '+Object.keys(pages).length+' routes.');
  } finally { await browser.close(); await api.dispose(); }
})().catch(error=>{console.error(error.message);process.exitCode=1;});
