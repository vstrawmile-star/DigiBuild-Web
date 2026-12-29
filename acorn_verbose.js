const fs = require('fs');
const acorn = require('acorn');
const txt = fs.readFileSync('dashboard_admin.php','utf8');
const m = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
const script = m ? m[1] : '';
try{
  acorn.parse(script, {ecmaVersion:2020});
  console.log('Parsed OK');
} catch (e) {
  console.error('Acorn error:', e.message);
  console.error('Loc:', e.loc, 'pos:', e.pos);
  const start = Math.max(0, e.pos - 40);
  const end = Math.min(script.length, e.pos + 40);
  const snippet = script.slice(start, end);
  console.error('Snippet', JSON.stringify(snippet));
  const codes = Array.from(snippet).map(c => c.charCodeAt(0));
  console.error('Codes', codes);
}
