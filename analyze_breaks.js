const fs = require('fs');
const p = 'dashboard_admin.php';
const txt = fs.readFileSync(p,'utf8');
const scriptMatch = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
const script = scriptMatch ? scriptMatch[1] : '';
if (!script) { console.error('No inline script found'); process.exit(2); }
const broken = [];
// print char codes around 'document.addEventListener' occurrence
const needle = "document.addEventListener('DOMContentLoaded'";
const pos = script.indexOf(needle);
if (pos === -1) { console.log('needle not found'); process.exit(0); }
const idx = pos + needle.length;
const windowStart = Math.max(0, idx-40);
const windowEnd = Math.min(script.length, idx+80);
const window = script.slice(windowStart, windowEnd);
console.log('Context around needle:');
console.log(window.replace(/\n/g,'\\n'));
console.log('Char codes:');
for (let i = 0; i < window.length; i++) {
  const ch = window[i];
  const code = ch.charCodeAt(0);
  if (code === 10 || code ===13) {
    console.log(i, '\\n or \\r', code);
  } else if (code < 32 || code > 126) {
    console.log(i, ch, code);
  } else {
    process.stdout.write(ch);
  }
}
console.log('\n--- end ---');

// print first 200 characters of the script with char codes
console.log('\nFirst 200 chars with codes:');
const start = script.slice(0,200);
console.log(start.replace(/\n/g,'\\n'));
for (let i = 0; i < start.length; i++) {
  const ch = start[i];
  const code = ch.charCodeAt(0);
  if (code === 10 || code ===13) {
    console.log(i, '\\n or \\r', code);
  } else if (code < 32 || code > 126) {
    console.log(i, ch, code);
  } else {
    process.stdout.write(ch);
  }
}
console.log('\n--- end of head ---');
