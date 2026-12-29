const fs = require('fs');
const p = 'dashboard_admin.php';
let s = fs.readFileSync(p, 'utf8');
const m = Array.from(s.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m => /DOMContentLoaded/.test(m[1]));
if (!m) { console.error('no script'); process.exit(1); }
let script = m[1];
let count = 0;
// find single- or double-quoted strings that contain a newline and join their internal newlines
const re = /(['"])(?:[^\\]|\\[\s\S])*?\1/g; // matches quoted strings including escapes
let changed = false;
script = script.replace(re, (match) => {
  if (!/\r|\n/.test(match)) return match;
  // Remove internal newlines and leading/trailing spaces on the continued lines
  const quote = match[0];
  let inner = match.slice(1, -1);
  // remove CR/LF and leading indentation
  inner = inner.replace(/\r?\n\s*/g, '');
  count++;
  changed = true;
  return quote + inner + quote;
});
if (!changed) { console.log('No split strings found'); process.exit(0); }
fs.copyFileSync(p, p + '.bak4');
const out = s.slice(0, m.index) + m[0].replace(m[1], script) + s.slice(m.index + m[0].length);
fs.writeFileSync(p, out, 'utf8');
console.log('Joined split strings:', count, 'Backup:', p + '.bak4');
