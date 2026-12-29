const fs = require('fs');
const s = fs.readFileSync('dashboard_admin.php','utf8');
const m = Array.from(s.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m => /DOMContentLoaded/.test(m[1]));
if (!m) { console.error('no script'); process.exit(1); }
const script = m[1];
let found=0;
for (let i = 0; i < script.length; i++) {
  const c = script.charCodeAt(i);
  if (c < 32 && c !== 10 && c !== 13 && c !== 9) {
    console.log('Ctrl char', c, 'at', i, JSON.stringify(script.slice(Math.max(0, i - 20), i + 20)));
    found++;
  }
}
console.log('Done. Found', found, 'control chars');
