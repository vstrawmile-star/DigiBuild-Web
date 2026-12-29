const fs=require('fs');
const txt=fs.readFileSync('dashboard_admin.php','utf8');
const m=Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
const script = m?m[1]:'';
let paren=0, brace=0, bracket=0;
let line=1, col=0; let inS=false,inD=false,inT=false,inCommentLine=false,inCommentBlock=false,esc=false;
let maxParen=0, maxParenPos=null;
const lines = script.split('\n');
for (let li = 0; li < lines.length; li++) {
  const l = lines[li];
  for (let i = 0; i < l.length; i++) {
    const ch = l[i];
    if (inCommentLine) continue;
    if (inCommentBlock) {
      if (ch === '*' && l[i+1] === '/') { inCommentBlock = false; i++; }
      continue;
    }
    if (!esc && ch === '/' && l[i+1] === '/') { inCommentLine = true; i++; continue; }
    if (!esc && ch === '/' && l[i+1] === '*') { inCommentBlock = true; i++; continue; }
    if (!esc && ch === "'" && !inD && !inT) { inS = !inS; continue; }
    if (!esc && ch === '"' && !inS && !inT) { inD = !inD; continue; }
    if (!esc && ch === '`' && !inS && !inD) { inT = !inT; continue; }
    if (ch === '\\' && (inS || inD || inT)) { esc = !esc; continue; } else esc = false;
    if (inS || inD || inT) continue;
    if (ch === '(') { paren++; }
    else if (ch === ')') { paren--; }
    else if (ch === '{') { brace++; }
    else if (ch === '}') { brace--; }
    else if (ch === '[') { bracket++; }
    else if (ch === ']') { bracket--; }
  }
  console.log('Line', (li+1), 'net paren=', paren, 'brace=', brace);
  inCommentLine = false; // reset end-of-line comment
}
console.log('Final counts: paren=',paren,'brace=',brace,'bracket=',bracket);
if (paren !== 0) {
  console.log('Paren mismatch; look for lines where paren jumps.');
}

