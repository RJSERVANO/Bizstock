const {chromium}=require('playwright'),assert=require('assert/strict');
(async()=>{const browserName=process.env.BUSINESS_BROWSER||'chrome',launch=browserName==='brave'?{executablePath:'C:/Program Files/BraveSoftware/Brave-Browser/Application/brave.exe'}:{channel:browserName};const browser=await chromium.launch(launch);let checks=0;const check=(ok,label)=>{assert(ok,label);checks++};try{
const origin=process.env.BUSINESS_ORIGIN||process.env.CLOUD_SMOKE_ORIGIN,page=await browser.newPage({reducedMotion:'no-preference',extraHTTPHeaders:origin.includes('bizstock-liart.')||!process.env.VERCEL_AUTOMATION_BYPASS_SECRET?{}:{'x-vercel-protection-bypass':process.env.VERCEL_AUTOMATION_BYPASS_SECRET}});
await page.goto(origin+'/login');await page.locator('[name=username]').fill(process.env.CLOUD_ADMIN_USERNAME||'test1');await page.locator('[name=password]').fill(process.env.CLOUD_ADMIN_PASSWORD||process.env.BUSINESS_PASSWORD);await page.locator('[type=submit]').click();await page.waitForURL('**/dashboard');await page.waitForLoadState('networkidle');
for(const path of ['/dashboard','/products','/categories','/suppliers','/history','/reports/inventory','/reports/transactions','/analytics','/users','/audit-events','/stock-counts']){
 const apis=[];const record=r=>{if(r.url().includes('/api/v1/')&&!r.url().includes('/image')&&!r.url().includes('/photo'))apis.push(r.url())};page.on('request',record);
 await page.goto(origin+path);await page.waitForLoadState('networkidle');page.off('request',record);
 check(apis.length===0,path+' consumes embedded initial data: '+apis.join(','));
 check(await page.locator('[data-loading]').isHidden(),path+' loading cleared');
}
await page.goto(origin+'/products');await page.waitForLoadState('networkidle');
let release;await page.route('**/api/v1/products?**',async route=>{await new Promise(resolve=>release=resolve);await route.continue()});
await page.locator('[data-refresh]').click();await page.locator('.request-status').waitFor();
const sample=()=>page.locator('.request-status .loading-indicator').evaluate(e=>({transform:getComputedStyle(e).transform,animation:getComputedStyle(e).animationName,play:getComputedStyle(e).animationPlayState}));
const a=await sample();await page.waitForTimeout(170);const b=await sample();check(a.transform!==b.transform&&a.animation==='spin'&&b.play==='running','Chrome actual spinner rotation while request pending');
check(await page.locator('[data-search] input[name=q]').isEnabled(),'unrelated search remains usable');
release();await page.locator('.request-status').waitFor({state:'hidden'});await page.unroute('**/api/v1/products?**');check(await page.locator('[data-loading]').isHidden(),'success clears loading');
await page.emulateMedia({reducedMotion:'reduce'});await page.route('**/api/v1/products?**',async route=>{await new Promise(resolve=>release=resolve);await route.fulfill({status:503,contentType:'application/json',body:JSON.stringify({error:{code:'UNAVAILABLE',message:'Controlled failure'}})})});
await page.locator('[data-refresh]').click();await page.locator('.request-status').waitFor();const reduced=await sample();check(reduced.animation==='none','reduced motion is static');check((await page.locator('.request-status').innerText()).includes('Loading inventory'),'reduced motion readable status');release();await page.locator('.request-status').waitFor({state:'hidden'});check(await page.locator('[data-error]').isVisible(),'failure recovers with error/retry');
await page.unroute('**/api/v1/products?**');await page.emulateMedia({reducedMotion:'no-preference'});
await page.route('**/api/v1/products?motion=cancel',async route=>{await new Promise(resolve=>release=resolve);await route.abort()});
await page.evaluate(()=>{window.motionAbort=new AbortController();window.motionResult=new BizStockApi.ApiClient().request('/products?motion=cancel',{signal:motionAbort.signal}).catch(e=>e.code)});await page.locator('.request-status').waitFor();await page.evaluate(()=>motionAbort.abort());release();check(await page.evaluate(()=>motionResult)==='ABORTED','cancelled read returns cancellation');await page.locator('.request-status').waitFor({state:'hidden'});
let navigationStarted;const navigationPending=new Promise(resolve=>navigationStarted=resolve);
await page.route('**/categories',async route=>{const pending=new Promise(resolve=>release=resolve);navigationStarted();await pending;await route.continue()});
const navigation=await page.evaluate(()=>{const start=performance.now();document.querySelector('#sidebar a[href$="/categories"]').click();return{feedback:performance.now()-start,status:!document.querySelector('.request-status').hidden,shell:!!document.querySelector('#sidebar').getClientRects().length}});
await navigationPending;const feedback=navigation.feedback;check(navigation.status&&navigation.shell,'immediate feedback with shell visible during document transition');check(feedback<100,'navigation status within 100ms');
release();await page.waitForURL('**/categories');await page.waitForLoadState('networkidle');await page.goBack();await page.waitForLoadState('networkidle');check(new URL(page.url()).pathname.endsWith('/products'),'browser Back restores direct page');
console.log('PASS: '+checks+' '+browserName+' initial data/loading assertions; observed status inspection '+Math.round(feedback)+' ms after scripted click (automation overhead included).');
}finally{await browser.close()}})().catch(e=>{console.error(e);process.exitCode=1});
