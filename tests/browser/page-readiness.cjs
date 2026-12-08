const {chromium,request}=require('playwright'),fs=require('fs');
const origin=process.env.CLOUD_SMOKE_ORIGIN,output=process.env.PERF_READINESS_OUTPUT;
if(!origin||!output||process.env.CLOUD_DEMO_CONFIRMED!==origin||process.env.CLOUD_SMOKE_AUTH!=='1')throw Error('Explicit approved demonstration/readiness target required');
(async()=>{const headers=origin.includes('bizstock-liart.')?{}:{'x-vercel-protection-bypass':process.env.VERCEL_AUTOMATION_BYPASS_SECRET};const api=await request.newContext({baseURL:origin,extraHTTPHeaders:headers,timeout:90000});let browser;try{
let response=await api.get('/api/v1/auth/csrf'),token=(await response.json()).data.csrf_token;response=await api.post('/api/v1/auth/login',{headers:{'X-CSRF-Token':token},data:{username:process.env.CLOUD_ADMIN_USERNAME,password:process.env.CLOUD_ADMIN_PASSWORD}});if(response.status()!==200)throw Error('Readiness login failed');
browser=await chromium.launch({channel:'chrome'});const context=await browser.newContext({storageState:await api.storageState(),extraHTTPHeaders:headers});
await context.addInitScript(()=>{
 window.pageReadiness={first_meaningful_ms:null,primary_controls_ms:null};
 const inspect=()=>{const main=document.querySelector('main');if(!main)return;const loading=main.querySelector('[data-loading]'),results=main.querySelector('[data-results]'),empty=main.querySelector('[data-empty]');const visible=e=>!!e&&!e.hidden&&!!e.getClientRects().length;
 const ready=loading?loading.hidden&&(visible(results)||visible(empty)):!!main.querySelector('form');
 if(ready){window.pageReadiness.first_meaningful_ms??=performance.now();if(main.querySelector('input:not(:disabled),button:not(:disabled),select:not(:disabled)'))window.pageReadiness.primary_controls_ms??=performance.now();}
 };
 new MutationObserver(inspect).observe(document,{subtree:true,childList:true,attributes:true,attributeFilter:['hidden','disabled','aria-busy']});addEventListener('pageshow',inspect);
});
const page=await context.newPage(),pages={};for(let round=0;round<3;round++)for(const path of ['/dashboard','/products','/categories','/suppliers','/movements','/history','/stock-counts','/reports/inventory','/reports/transactions','/analytics','/users','/audit-events','/account']){
const start=Date.now();response=await page.goto(origin+path,{waitUntil:'domcontentloaded',timeout:90000});if(response.status()!==200)throw Error(path+' HTTP '+response.status());await page.waitForLoadState('networkidle',{timeout:90000});const complete=Date.now()-start;
const result=await page.evaluate(()=>{const nav=performance.getEntriesByType('navigation')[0],resources=performance.getEntriesByType('resource'),apis=resources.filter(r=>new URL(r.name).pathname.includes('/api/v1/')&&!/\/(image|photo)$/.test(new URL(r.name).pathname));return{...window.pageReadiness,html_response_ms:nav.responseEnd,html_ttfb_ms:nav.responseStart,logical_resource_requests:resources.length+1,transferred_requests:resources.filter(r=>r.transferSize>0).length+(nav.transferSize>0?1:0),authenticated_data_api_requests:apis.length,api_durations_ms:apis.map(r=>({path:new URL(r.name).pathname,ms:r.duration}))}});
(pages[path]??=[]).push({...result,complete_page_ms:complete});console.log(JSON.stringify({path,round:round+1,...result,complete_page_ms:complete}));
}
fs.writeFileSync(output,JSON.stringify({origin,at_utc:new Date().toISOString(),pages,notes:'Chrome n=3; complete includes 500ms network idle; meaningful means primary results/empty state visible, controls means enabled primary-page control after meaningful data. Movements/account use form availability; supplementary content and later user operations are separate. Logical resource requests include cached resources; transferred_requests counts positive Resource Timing transferSize.'},null,2));
}finally{await browser?.close();await api.dispose()}})().catch(e=>{console.error(e.message);process.exitCode=1});
