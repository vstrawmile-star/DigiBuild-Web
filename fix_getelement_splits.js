const fs = require('fs');
const p = 'dashboard_admin.php';
const txt = fs.readFileSync(p, 'utf8');
const m = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
if(!m){ console.error('No inline script with DOMContentLoaded found'); process.exit(1); }
const script = m[1];
let fixed = script;
// Broadly find document.*Id( occurrences that include newlines, and normalize them
fixed = fixed.replace(/document\.[\s\S]{0,60}?Id\s*\(/g, (match) => {
    if (!/[\r\n]/.test(match)) return match; // only change when there's a newline inside
    // Remove newlines and extra whitespace between words
    const cleaned = match.replace(/[\r\n]/g, '').replace(/\s+/g, '');
    // Ensure it's the standard call
    return cleaned.replace(/document\.get.*Id\(/, 'document.getElementById(');
});
// Also handle getAttribute split variants commonly seen
fixed = fixed.replace(/\.getAttribute\s*[\r\n]+\s*\(/g, '.getAttribute(');
// If anything changed, write backup and replace file content
if(fixed === script){ console.log('No changes needed'); process.exit(0); }
const start = m.index;
const end = m.index + m[0].length;
const out = txt.slice(0, start) + m[0].replace(m[1], fixed) + txt.slice(end);
fs.copyFileSync(p, p + '.bak');
fs.writeFileSync(p, out, 'utf8');
console.log('Patched inline script, backup written to', p + '.bak');
process.exit(0);