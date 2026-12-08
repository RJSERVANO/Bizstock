const {chromium}=require('playwright'),assert=require('assert/strict');
(async()=>{const browser=await chromium.launch({channel:'chrome'});let checks=0;const check=(ok,label)=>{assert(ok,label);checks++};try{
const page=await browser.newPage({reducedMotion:'no-preference'}),origin=process.env.BUSINESS_ORIGIN;
await page.goto(origin+'/login');await page.locator('[name=username]').fill('test1');await page.locator('[name=password]').fill(process.env.BUSINESS_PASSWORD);await page.locator('[type=submit]').click();await page.waitForURL('**/dashboard');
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
console.log('PASS: '+checks+' Chrome initial data and loading assertions.');
}finally{await browser.close()}})().catch(e=>{console.error(e);process.exitCode=1});
