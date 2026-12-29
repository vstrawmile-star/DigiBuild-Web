const fs = require('fs');
const txt = fs.readFileSync('dashboard_admin.php','utf8');
const m = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
const script = m ? m[1] : '';
if(!script){ console.log('no script'); process.exit(0); }
let bt=0; let positions=[];
for(let i=0;i<script.length;i++){ if(script[i]==='`'){ bt++; positions.push(i); }}
console.log('backtick count:', bt);
if(bt%2!==0){ const i = positions[positions.length-1]; console.log('last uneven at index',i); console.log(script.slice(Math.max(0,i-80),Math.min(script.length,i+80)).replace(/\n/g,'\\n')); } else { console.log('balanced') }
