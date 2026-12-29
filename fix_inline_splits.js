const fs = require('fs');
const acorn = require('acorn');
const file = 'dashboard_admin.php';
const txt = fs.readFileSync(file, 'utf8');
const m = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m => /DOMContentLoaded/.test(m[1]));
if (!m) { console.error('No inline admin script found'); process.exit(1); }
let script = m[1];
console.log('Original script length', script.length);
// Replace letter/newline/letter occurrences iteratively
let count = 0;
while (true) {
  const newScript = script.replace(/([A-Za-z0-9_\$])\r?\n([A-Za-z0-9_\$])/g, '$1$2');
  if (newScript === script) break;
  script = newScript;
  count++;
  if (count > 1000) { console.error('Too many iterations'); process.exit(2); }
}
console.log('Fixed splits in', count, 'iterations; new length', script.length);
// Test parse
try { acorn.parse(script,{ecmaVersion:2020}); console.log('Parse OK after fixes'); } catch (e) { console.error('Parse still fails:', e.message, e.loc); const lines = script.split('\n'); const ln=e.loc.line; console.error(lines.slice(Math.max(0,ln-4),ln+2).map((l,i)=>`${Math.max(0,ln-4)+i+1}: ${l}`).join('\n')); process.exit(3); }
// write backup and replace file
fs.renameSync(file, file + '.bak');
const newTxt = txt.replace(m[1], script);
fs.writeFileSync(file, newTxt, 'utf8');
console.log('Patched file and created backup', file + '.bak');
