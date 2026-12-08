const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
const doc=fs.readFileSync('docs/BIZSTOCK.md','utf8');
for(const title of ['Application Overview','Technical Architecture','Project Structure','Local Development','Database Management','Deployment','Security','Current Performance','Latest Verified Release','Recovery','Maintenance'])assert(doc.includes('## '+title),'Missing maintained section '+title);
const evidence=JSON.parse(fs.readFileSync('docs/evidence/latest-verification.json','utf8'));assert(evidence.historical_status.includes('not rerun'));assert(evidence.current_cleanup);assert(evidence.historical);
let links=0;for(const file of ['README.md','docs/BIZSTOCK.md'])for(const m of fs.readFileSync(file,'utf8').matchAll(/\]\(([^\s)]+)\)/g)){const target=m[1].split('#')[0];if(!target||/^(https?:|mailto:)/.test(target))continue;assert(fs.existsSync(path.resolve(path.dirname(file),target)),file+': missing '+target);links++;}
const workflow=fs.readFileSync('.github/workflows/verify.yml','utf8');assert(workflow.includes('workflow_dispatch'));assert(workflow.includes('self-hosted'));
const ignore=fs.readFileSync('.gitignore','utf8');for(const item of ['.env','var/','.tools/'])assert(ignore.includes(item));
console.log('PASS consolidated documentation: required operational sections, evidence provenance, '+links+' live links, private-file ignore protections and manual isolated CI.');
