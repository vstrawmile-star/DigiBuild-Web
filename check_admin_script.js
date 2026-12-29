const fs = require('fs');
const path = require('path');
const file = path.join(__dirname, 'dashboard_admin.php');
const txt = fs.readFileSync(file, 'utf8');
// Find the inline script block that contains 'DOMContentLoaded' (skips empty/module scripts)
const all = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).map(m=>m[1]);
const script = all.find(s => /DOMContentLoaded/.test(s) || /toggleFullscreen/.test(s) || /renderAdminComments/.test(s)) || '';
if (!script) {
  console.error('No matching inline <script> block found (looking for DOMContentLoaded)');
  process.exit(2);
}
console.log('Extracted script length:', script.length);
// lightweight scanner for unbalanced tokens (ignores strings/comments)
let paren = 0, brace = 0, bracket = 0;
let line = 1, col = 0;
let inS = false, inD = false, inT = false, inCommentLine = false, inCommentBlock = false, esc = false;
let firstError = null;
for (let i = 0; i < script.length; i++) {
  const ch = script[i];
  col++;
  if (ch === '\n') { line++; col = 0; inCommentLine = false; }
  if (inCommentLine) continue;
  if (inCommentBlock) {
    if (ch === '*' && script[i+1] === '/') { inCommentBlock = false; i++; col++; }
    continue;
  }
  if (!esc && ch === '/' && script[i+1] === '/') { inCommentLine = true; i++; col++; continue; }
  if (!esc && ch === '/' && script[i+1] === '*') { inCommentBlock = true; i++; col++; continue; }
  if (!esc && ch === "'" && !inD && !inT) { inS = !inS; continue; }
  if (!esc && ch === '"' && !inS && !inT) { inD = !inD; continue; }
  if (!esc && ch === '`' && !inS && !inD) { inT = !inT; continue; }
  if (ch === '\\' && (inS || inD || inT)) { esc = !esc; continue; } else { esc = false; }
  if (inS || inD || inT) continue;
  if (ch === '(') { paren++; }
  else if (ch === ')') { paren--; if (paren < 0 && !firstError) firstError = {type:'paren',line,col,i}; }
  else if (ch === '{') { brace++; }
  else if (ch === '}') { brace--; if (brace < 0 && !firstError) firstError = {type:'brace',line,col,i}; }
  else if (ch === '[') { bracket++; }
  else if (ch === ']') { bracket--; if (bracket < 0 && !firstError) firstError = {type:'bracket',line,col,i}; }
}
if (firstError) {
  console.error('First imbalance detected:', firstError);
  const ctx = script.slice(Math.max(0, firstError.i-80), Math.min(script.length, firstError.i+80));
  console.error('Context around error:\n', ctx);
} else if (paren !== 0 || brace !== 0 || bracket !== 0) {
  console.error('Final token counts: paren=', paren, 'brace=', brace, 'bracket=', bracket);
  // try to locate approximate area by scanning for likely unmatched tokens
  const lines = script.split('\n');
  for (let li = 0; li < lines.length; li++) {
    const l = lines[li];
    // heuristic: look for lines with many parentheses and not ending with semicolon
    const open = (l.match(/\(/g)||[]).length;
    const close = (l.match(/\)/g)||[]).length;
    if (open !== close) console.error('Line', li+1, 'parens net=', open-close, '->', l.trim());
  }
} else {
  console.log('Parenthesis/braces/brackets appear balanced (heuristic).');
}

// Binary search to find the first offending line
const lines = script.split('\n');
let lo = 1, hi = lines.length, failAt = null;
while (lo <= hi) {
  const mid = Math.floor((lo+hi)/2);
  const snippet = lines.slice(0, mid).join('\n');
  try {
    new Function(snippet);
    // parses OK up to mid lines
    lo = mid + 1;
  } catch (e) {
    failAt = mid;
    hi = mid - 1;
  }
}
if (failAt) {
  console.error('First failing line estimated at or before:', failAt);
  const start = Math.max(0, failAt-8);
  const end = Math.min(lines.length, failAt+4);
  console.error('Context (lines around failure):\n' + lines.slice(start, end).map((l,i)=>`${start+i+1}: ${l}`).join('\n'));
} else {
  console.log('All prefixes parsed OK; syntax error may be due to later constructs like template expressions or parsing nuance.');
}
try { new Function(script); console.log('Full script parsed OK (unexpected).'); } catch (err) { console.error('Full-parse error (confirm):', err && err.stack ? err.stack : err); process.exit(1); }
