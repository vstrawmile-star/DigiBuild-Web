const fs = require('fs');
const p = 'dashboard_admin.php';
const s = fs.readFileSync(p, 'utf8');
const m = Array.from(s.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m => /DOMContentLoaded/.test(m[1]));
if (!m) { console.error('no script'); process.exit(1); }
let script = m[1];
let before = script;
let total = 0;
const patterns = [
  {re: /([A-Za-z0-9_])\r?\n\s*\./g, rep: '$1.'},
  {re: /\.\r?\n\s*([A-Za-z0-9_])/g, rep: '.$1'},
  {re: /([A-Za-z0-9_])\r?\n\s*\(/g, rep: '$1('},
  {re: /\)\r?\n\s*([A-Za-z0-9_])/g, rep: ')$1'},
];
for (const {re, rep} of patterns) {
  while (true) {
    const newScript = script.replace(re, rep);
    if (newScript === script) break;
    const matches = (script.match(re) || []).length;
    total += matches;
    script = newScript;
  }
}
if (script === before) { console.log('No focused joins needed'); process.exit(0); }
fs.copyFileSync(p, p + '.bak3');
const out = s.slice(0, m.index) + m[0].replace(m[1], script) + s.slice(m.index + m[0].length);
fs.writeFileSync(p, out, 'utf8');
console.log('Applied focused joins, replacements:', total, 'Backup:', p + '.bak3');
