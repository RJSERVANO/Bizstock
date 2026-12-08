const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const crypto = require('node:crypto');
const progress = fs.readFileSync('docs/progress.md', 'utf8');
for (let stage = 1; stage <= 16; stage++) {
  assert.match(progress, new RegExp(`^- \\[${stage <= 15 ? 'x' : ' '}\\] ${stage}\\.`, 'm'));
}
const gaps = fs.readFileSync('docs/gaps.md', 'utf8').split('\n').filter(line => /^\| GAP-\d+ \|/.test(line));
assert.equal(gaps.length, 17);
for (const row of gaps) assert.equal(row.split('|').length, 9);
const evidence = fs.readFileSync('docs/testing/test-plan.md', 'utf8');
for (let id = 1; id <= 33; id++) assert.match(evidence, new RegExp(`REQ-${String(id).padStart(2, '0')}\\b`));
assert.match(fs.readFileSync('docs/testing/user-testing.md', 'utf8'), /pending/i);
// Cleanup changes only documentation paths in the authorized blueprint; keep its new exact digest pinned.
const blueprint = fs.readFileSync('docs/BizStock-Codex-Build-Blueprint.md');
assert.match(blueprint.toString(),/Authorized scope amendment/);
assert.equal(crypto.createHash('sha256').update(blueprint).digest('hex'), '28ff1929ef7215dff13b90e1d35ba9addcb19872d75571a735f11d02376b0d43');
let links = 0;
function documents(directory) { return fs.readdirSync(directory, {withFileTypes:true}).flatMap(entry => entry.isDirectory() ? documents(path.join(directory,entry.name)) : entry.name.endsWith('.md') ? [path.join(directory,entry.name)] : []); }
for (const file of ['README.md', ...documents('docs')]) {
  const content = fs.readFileSync(file, 'utf8');
  for (const match of content.matchAll(/\]\(([^\s)]+)\)/g)) {
    const target = match[1].split('#')[0];
    if (!target || /^(https?:|app:|mailto:)/.test(target) || path.isAbsolute(target)) continue;
    assert.ok(fs.existsSync(path.resolve(path.dirname(file), target)), `${file}: missing ${target}`);
    links++;
  }
}
const workflow = fs.readFileSync('.github/workflows/verify.yml', 'utf8');
assert.match(workflow, /workflow_dispatch/);
assert.match(workflow, /self-hosted/);
console.log(`PASS release documentation: 16 stage flags, 17 gap rows, 33 requirement mappings, ${links} local links, pinned authorized blueprint amendment and manual CI definition. Pending targets are not execution passes.`);

