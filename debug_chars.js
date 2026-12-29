const fs = require('fs');
const s = fs.readFileSync('dashboard_admin.php', 'utf8');
const m = Array.from(s.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m => /DOMContentLoaded/.test(m[1]));
const script = m[1];
// find suspicious area
const pos = 1768;
const start = Math.max(0, pos-40);
const end = Math.min(script.length, pos+40);
const snippet = script.slice(start, end);
console.log('Snippet (raw):');
console.log(snippet);
console.log('Escaped:', JSON.stringify(snippet));
console.log('Char codes:');
for(let i=0;i<snippet.length;i++){
  const ch = snippet[i];
  const code = ch.charCodeAt(0);
  if(code < 32) console.log('index', start+i, 'code', code, 'char repr', JSON.stringify(ch));
}
