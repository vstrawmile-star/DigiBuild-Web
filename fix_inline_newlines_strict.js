const fs = require('fs');
const p = 'dashboard_admin.php';
let s = fs.readFileSync(p,'utf8');
const m = Array.from(s.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
if(!m){ console.error('No inline script found'); process.exit(1); }
let script = m[1];
let before = script;
let count = 0;
// remove newlines that split identifiers or string content (aggressive but limited to letter-digit-underscore boundaries; also handle indented continuation)
while(true){
    // case: letter then newline then immediate letter
    let res = script.replace(/([A-Za-z0-9_\-])\r?\n([A-Za-z0-9_\-])/g, '$1$2');
    // case: letter then newline then spaces/tabs then letter (common when indentation exists on next line)
    res = res.replace(/([A-Za-z0-9_\-])\r?\n\s+([A-Za-z0-9_\-])/g, '$1$2');
    if(res === script) break;
    const num1 = (script.match(/([A-Za-z0-9_\-])\r?\n([A-Za-z0-9_\-])/g) || []).length;
    const num2 = (script.match(/([A-Za-z0-9_\-])\r?\n\s+([A-Za-z0-9_\-])/g) || []).length;
    count += (num1 + num2);
    script = res;
}
if(script === before){
    console.log('No inline newline-split patterns found');
    process.exit(0);
}
fs.copyFileSync(p, p + '.bak2');
const out = s.slice(0, m.index) + m[0].replace(m[1], script) + s.slice(m.index + m[0].length);
fs.writeFileSync(p, out, 'utf8');
console.log('Joined split newlines in inline script. Replacements:', count, 'Backup:', p + '.bak2');
process.exit(0);