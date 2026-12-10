const {chromium} = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const origin = process.env.CLOUD_SMOKE_ORIGIN || process.env.BUSINESS_ORIGIN;
const cloud = !!process.env.CLOUD_SMOKE_ORIGIN;
if (cloud && (!/^https:\/\/bizstock-(liart|[a-z0-9]+-uspf)\.vercel\.app$/.test(origin) ||
    origin !== process.env.CLOUD_DEMO_CONFIRMED || process.env.CLOUD_SMOKE_AUTH !== '1')) throw Error('Confirmed demo required');
if (!cloud && !/^http:\/\/127\.0\.0\.1:\d+\/bizstock$/.test(origin)) throw Error('Disposable fixture required');
const results = [];
(async () => {
  const browser = await chromium.launch({channel:'chrome'});
  try {
    for (let round=0; round<Number(process.env.JOURNEY_ROUNDS || 1); round++) {
      for (const [role, user] of [['Admin','test1'], ['Staff','test2'], ['Viewer','test5']]) {
        if (process.env.JOURNEY_ROLE && role !== process.env.JOURNEY_ROLE) continue;
        const context = await browser.newContext({extraHTTPHeaders:cloud && !origin.includes('liart') ?
          {'x-vercel-protection-bypass':process.env.VERCEL_AUTOMATION_BYPASS_SECRET} : {}});
        try {
          const page = await context.newPage();
          page.setDefaultTimeout(60000);
          const errors=[];
          page.on('pageerror', e => errors.push(e.name));
          const entry = {role,round};
          let start = Date.now();
          await page.goto(origin+'/',{waitUntil:'domcontentloaded'});
          const link=page.locator('.public-header a').filter({hasText:'Sign in'});
          await link.waitFor();
          entry.home_ms=Date.now()-start;
          start=Date.now();
          await link.click({noWaitAfter:true});
          await page.locator('[name=username]').waitFor();
          await page.locator('.auth-countdown').waitFor({state:'attached'});
          entry.sign_in_ms=Date.now()-start;
          await page.locator('[name=username]').fill(cloud?process.env['CLOUD_'+role.toUpperCase()+'_USERNAME']:user);
          await page.locator('[name=password]').fill(cloud?process.env['CLOUD_'+role.toUpperCase()+'_PASSWORD']:process.env.BUSINESS_PASSWORD);
          start=Date.now();
          await page.locator('[type=submit]').click({noWaitAfter:true});
          await Promise.race([page.waitForURL('**/dashboard'), page.locator('[data-form-errors]:visible').waitFor().then(()=>{throw Error(role+' sign-in rejected')}), page.waitForURL('**/account').then(()=>{throw Error(role+' requires account review')})]);
          await page.locator('main[data-screen=dashboard] [data-results]').waitFor();
          entry.login_dashboard_ms=Date.now()-start;
          if(role!=='Viewer') await page.waitForFunction(()=>{
            const activity=document.querySelector('[data-operational-activity]');
            return activity && activity.querySelector('p') && !activity.textContent.includes('could not be loaded');
          });
          entry.login_with_activity_ms=Date.now()-start;
          await page.evaluate(()=>window.originalSidebar=document.querySelector('#sidebar'));
          const visit=async(path,screen,key)=>{
            const anchor=page.locator('#sidebar nav a[href$="'+path+'"]');
            await page.evaluate(()=>{
              window.pendingPaint=null;
              document.addEventListener('click',()=>{
                const click=performance.now();
                requestAnimationFrame(()=>requestAnimationFrame(()=>{
                  if(document.querySelector('main[aria-busy="true"]'))window.pendingPaint=Math.round(performance.now()-click);
                }));
              },{once:true,capture:true});
            });
            const started=Date.now();
            await anchor.click({noWaitAfter:true});
            await page.locator('main[data-screen="'+screen+'"] [data-results]:visible, main[data-screen="'+screen+'"] [data-empty]:visible').first().waitFor();
            entry[key]=Date.now()-started;
            entry[key.replace('_ms','_pending_paint_ms')]=await page.evaluate(()=>window.pendingPaint??null);
          };
          await visit('/products','products','products_ms');
          await page.getByRole('button',{name:'Card view',exact:true}).click();
          await page.getByRole('button',{name:'Table view',exact:true}).click();
          if (role!=='Viewer') await visit('/reports/inventory','reports','report_ms');
          await visit('/dashboard','dashboard','dashboard_ms');
          await visit('/products','products','repeat_products_ms');
          entry.persistent=await page.evaluate(()=>window.originalSidebar===document.querySelector('#sidebar'));
          if(process.env.JOURNEY_BASELINE!=='1') {
            assert.equal(entry.persistent,true);
            await page.evaluate(()=>{ document.querySelector('#sidebar nav a[href$="/dashboard"]').click(); document.querySelector('#sidebar nav a[href$="/help"]').click(); });
            await page.locator('main[data-screen=help]').waitFor();
            await page.goBack();
            await page.locator('main[data-screen=products] [data-results]:visible, main[data-screen=products] [data-empty]:visible').first().waitFor();
            await page.goForward();
            await page.locator('main[data-screen=help]').waitFor();
            await page.reload();
            await page.locator('main[data-screen=help]').waitFor();
          }
          start=Date.now();
          const search=await context.request.get(origin+'/api/v1/products?q=inventory&per_page=25');
          assert.equal(search.status(),200);
          assert.ok(Array.isArray((await search.json()).data));
          entry.search_ms=Date.now()-start;
          if(cloud && role==='Admin' && round===0) {
            const products=await context.request.get(origin+'/api/v1/products?per_page=100');
            const image=(await products.json()).data.find(row=>row.has_image);
            if(image){
              const imagePath=origin+'/api/v1/products/'+image.product_id+'/image';
              const picture=await context.request.get(imagePath);
              assert.equal(picture.status(),200);
              assert.equal((await picture.body()).toString('ascii',0,4),'RIFF');
              const anonymous=await browser.newContext({extraHTTPHeaders:origin.includes('liart')?{}:{'x-vercel-protection-bypass':process.env.VERCEL_AUTOMATION_BYPASS_SECRET}});
              try { assert.equal((await anonymous.request.get(imagePath)).status(),401); } finally { await anonymous.close(); }
              entry.private_image=true;
            }
          }
          if(role==='Viewer')assert.equal((await context.request.get(origin+'/api/v1/reports/inventory')).status(),403);
          await page.locator('.account-menu summary').click();
          await page.locator('[data-shell-logout]').click();
          await page.waitForURL('**/login').catch(()=>{throw Error(role+' logout did not return to sign-in')});
          assert.equal((await context.request.get(origin+'/api/v1/auth/me')).status(),401);
          assert.deepEqual(errors,[]);
          results.push(entry);
          if(process.env.JOURNEY_OUTPUT) fs.writeFileSync(process.env.JOURNEY_OUTPUT,JSON.stringify(results));
          console.log(JSON.stringify(entry));
        } finally {await context.close();}
      }
    }
    if(process.env.JOURNEY_OUTPUT) fs.writeFileSync(process.env.JOURNEY_OUTPUT,JSON.stringify(results));
  } finally {await browser.close();}
})().catch(error=>{console.error('Journey failed: '+String(error.message).split('\n')[0]);process.exitCode=1;});
