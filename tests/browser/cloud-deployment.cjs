'use strict';
const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const {randomUUID,createHash}=require('node:crypto');
(async()=>{
  const base=process.env.CLOUD_SMOKE_ORIGIN;
  assert(base,'Explicit approved target required');
  const url=new URL(base),local=process.env.CLOUD_SMOKE_LOCAL_DISPOSABLE==='1';
  assert(!url.username&&!url.password&&!url.search&&!url.hash,'Plain target URL required');
  assert(local ? url.protocol==='http:'&&url.hostname==='127.0.0.1' : url.protocol==='https:'&&url.hostname.endsWith('.vercel.app')&&base===url.origin,'Authorized Vercel HTTPS preview required');
  const auth=process.env.CLOUD_SMOKE_AUTH==='1',writes=process.env.CLOUD_SMOKE_WRITE_APPROVED===base;
  if(auth){assert.equal(process.env.CLOUD_DEMO_CONFIRMED,base,'Login writes require explicit demo target confirmation');for(const role of ['ADMIN','STAFF','VIEWER']){assert(process.env[`CLOUD_${role}_USERNAME`]&&process.env[`CLOUD_${role}_PASSWORD`],`Missing ${role} demo credentials`);}}
  assert(!writes||auth,'Mutation acceptance requires authenticated demo mode');
  const browser=await chromium.launch({channel:'chrome'});
  const contextOptions=process.env.VERCEL_AUTOMATION_BYPASS_SECRET?{extraHTTPHeaders:{'x-vercel-protection-bypass':process.env.VERCEL_AUTOMATION_BYPASS_SECRET}}:{};
  const contexts=[];let checks=0;const timing={};
  const equal=(actual,expected,label)=>{assert.equal(actual,expected,label);checks++;};
  try{
    const context=await browser.newContext(contextOptions);contexts.push(context);const page=await context.newPage();
    const started=Date.now();await page.goto(base+'/login');await page.getByLabel(/^Username/).waitFor();timing.firstLoginPageMs=Date.now()-started;
    for(const path of ['/.env','/.git/config','/composer.json','/config/bootstrap.php','/var/uploads/','/var/development-credentials.json','/var/dev-admin-reset-20261114-050137.txt','/.tools/mariadb/admin.ini','/var/backups/','/var/logs/app.log','/bin/recover-admin.php'])equal((await page.request.get(base+path)).status(),404,path);
    equal((await page.request.get(base+'/api/v1/products')).status(),401,'anonymous inventory denied');
    if(!auth){console.log(`PASS: ${checks} anonymous checks; all authenticated/deployment persistence gates remain pending`);return;}
    const actors={};
    for(const role of ['ADMIN','STAFF','VIEWER']){
      const c=await browser.newContext(contextOptions);contexts.push(c);const p=await c.newPage();await p.goto(base+'/login');
      assert.equal(new URL(p.url()).origin,url.origin,'Authorize platform protection before supplying app credentials');
      await p.getByLabel(/^Username/).fill(process.env[`CLOUD_${role}_USERNAME`]);await p.getByLabel(/^Password/).fill(process.env[`CLOUD_${role}_PASSWORD`]);
      const loginAt=Date.now();await p.getByRole('button',{name:'Sign in',exact:true}).click();await p.waitForURL(base+'/dashboard');timing[role.toLowerCase()+'LoginMs']=Date.now()-loginAt;
      const me=await p.request.get(base+'/api/v1/auth/me');equal(me.status(),200,role+' authentication');equal((await me.json()).data.role,role[0]+role.slice(1).toLowerCase(),role+' role');
      const cookie=(await c.cookies()).find(x=>x.name==='bizstock_session');assert(cookie&&cookie.httpOnly&&cookie.sameSite==='Lax');if(!local)equal(cookie.secure,true,'HTTPS secure cookie');
      actors[role]={page:p,context:c,cookie};
      for(const path of role==='VIEWER'?['/dashboard','/products','/account']:['/dashboard','/products','/movements','/history','/reports/inventory','/reports/transactions','/account']){
        const at=Date.now();const r=await p.goto(base+path);equal(r.status(),200,role+' '+path);timing[role.toLowerCase()+path.replaceAll('/','_')+'Ms']=Date.now()-at;
      }
    }
    const admin=actors.ADMIN.page,staff=actors.STAFF.page,viewer=actors.VIEWER.page;
    const api=async(p,path,method='GET',body,key,status=200)=>{
      const headers={};if(method!=='GET'){const r=await p.request.get(base+'/api/v1/auth/csrf');equal(r.status(),200,'CSRF fetch');headers['X-CSRF-Token']=(await r.json()).data.csrf_token;}
      if(key)headers['Idempotency-Key']=key;
      const r=await p.request.fetch(base+'/api/v1'+path,{method,headers,...(body===undefined?{}:{data:body})});equal(r.status(),status,method+' '+path);return r;
    };
    equal((await viewer.request.get(base+'/api/v1/users')).status(),403,'Viewer users denied');
    equal((await staff.request.get(base+'/api/v1/audit-events')).status(),403,'Staff audit denied');
    equal((await admin.request.post(base+'/api/v1/products',{data:{},headers:{'X-CSRF-Token':'invalid'}})).status(),403,'invalid CSRF denied');
    const transfer=await browser.newContext(contextOptions);contexts.push(transfer);await transfer.addCookies([actors.ADMIN.cookie]);equal((await transfer.request.get(base+'/api/v1/auth/me')).status(),200,'session persists across browser contexts');
    if(writes){
      const categories=(await(await api(admin,'/categories')).json()).data,suppliers=(await(await api(admin,'/suppliers')).json()).data;assert(categories.length&&suppliers.length,'Representative demo lookups required');
      const key=randomUUID(),body={sku:'CLOUD-'+randomUUID().slice(0,12),product_name:'Preview acceptance sample',category_id:categories[0].category_id,supplier_id:suppliers[0].supplier_id,price:'1.25',minimum_threshold:2,opening_quantity:2};
      const created=(await(await api(admin,'/products','POST',body,key,201)).json()).data;
      assert.deepEqual((await(await api(admin,'/products','POST',body,key,201)).json()).data,created);checks++;
      const id=created.product_id;equal(created.quantity,2,'opening stock');
      equal((await api(staff,'/products','POST',body,randomUUID(),403)).status(),403,'Staff create denied');
      let current=(await(await api(admin,'/products/'+id)).json()).data;
      await api(admin,'/products/'+id,'PATCH',{product_name:'Preview acceptance edited',expected_version:current.version});
      const movementKey=randomUUID(),movement={product_id:id,type:'IN',quantity:1};
      const saved=(await(await api(staff,'/transactions','POST',movement,movementKey,201)).json()).data;
      assert.deepEqual((await(await api(staff,'/transactions','POST',movement,movementKey,201)).json()).data,saved);checks++;
      current=(await(await api(admin,'/products/'+id)).json()).data;equal(current.quantity,3,'idempotent IN stock');
      const projection=(await(await api(viewer,'/products/'+id)).json()).data;equal('price' in projection,false,'Viewer price projection denied');
      const token=(await(await admin.request.get(base+'/api/v1/auth/csrf')).json()).data.csrf_token;
      const image=Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAAC0lEQVQImWNgQAYAAA4AAbGa6gYAAAAASUVORK5CYII=','base64');
      equal((await admin.request.post(base+'/api/v1/products/'+id+'/image',{headers:{'X-CSRF-Token':token},multipart:{image:{name:'sample.png',mimeType:'image/png',buffer:image}}})).status(),200,'image upload');
      const picture=await admin.request.get(base+'/api/v1/products/'+id+'/image');equal(picture.status(),200,'private image read');assert((await picture.body()).subarray(0,4).equals(Buffer.from('RIFF')));checks++;
      equal((await page.request.get(base+'/api/v1/products/'+id+'/image')).status(),401,'anonymous image denied');
      await api(staff,'/transactions','POST',{product_id:id,type:'OUT',quantity:3},randomUUID(),201);
      current=(await(await api(admin,'/products/'+id)).json()).data;equal(current.quantity,0,'OUT stock');await api(admin,'/products/'+id,'DELETE',{expected_version:current.version});
      console.log('Demo sample archived; movements and audit history retained');
    }
    for(const report of ['inventory','transactions']){const r=await admin.request.get(base+'/api/v1/reports/'+report+'?format=csv');equal(r.status(),200,report+' CSV');assert((await r.body()).length>0);checks++;}
    const exportPath=process.env.CLOUD_LARGE_EXPORT_PATH;
    const separateEvidence=process.env.CLOUD_LARGE_EXPORT_EVIDENCE?JSON.parse(require('node:fs').readFileSync(process.env.CLOUD_LARGE_EXPORT_EVIDENCE,'utf8')):null;
    const verifiedExport=!!(separateEvidence&&separateEvidence.origin===base&&separateEvidence.status===200&&separateEvidence.bytes===16777216&&separateEvidence.exact_boundary===true&&/^[a-f0-9]{64}$/.test(separateEvidence.sha256));
    let largeExport='NOT RUN: prepared 16 MiB report fixture required';
    if(exportPath){
      const target=new URL(base+exportPath);assert(target.origin===url.origin&&/^\/api\/v1\/reports\/(inventory|transactions)$/.test(target.pathname)&&['csv','detailed_json'].includes(target.searchParams.get('format')),'Only existing report endpoints allowed');
      const r=await admin.request.get(target.href);equal(r.status(),200,'large report');const bytes=await r.body();equal(bytes.length,16777216,'full 16 MiB report delivery');
      if(process.env.CLOUD_EXPORT_SHA256)equal(createHash('sha256').update(bytes).digest('hex'),process.env.CLOUD_EXPORT_SHA256,'export byte checksum');largeExport='PASS: complete 16 MiB existing report';
    }
    await api(admin,'/auth/logout','POST',{});equal((await transfer.request.get(base+'/api/v1/auth/me')).status(),401,'logout invalidates stored session');
    if(verifiedExport){checks++;largeExport='PASS: separately captured exact 16 MiB report on this deployment';}
    console.log(JSON.stringify({scope:local?'LOCAL RUNNER VALIDATION':'AUTHORIZED PREVIEW',checks,timing,largeExport,redeploymentPersistence:'NOT RUN: separate approved redeployment required',concurrencyAndExpiry:'NOT RUN: controlled deployment acceptance required'}));
    if(!local&&!exportPath&&!verifiedExport){process.exitCode=2;console.error('Release gate remains BLOCKED: 16 MiB deployed export not tested');}
  }finally{await browser.close();}
})().catch(error=>{let message=error.message;for(const [key,value] of Object.entries(process.env))if(key.startsWith('CLOUD_')&&key.endsWith('_PASSWORD')&&value)message=message.split(value).join('[redacted]');console.error('FAIL: '+message);process.exitCode=1;});
