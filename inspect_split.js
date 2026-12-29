const fs=require('fs');
const s=fs.readFileSync('dashboard_admin.php','utf8');
const idx = s.indexOf("const projectModal = document.getElementBy");
if(idx===-1){ console.log('pattern not found'); process.exit(0); }
const ctx = s.slice(idx, idx+120);
console.log('Context raw:');
console.log(ctx.replace(/\r/g,'\\r').replace(/\n/g,'\\n'));
console.log('Chars and codes:');
for(let i=0;i<ctx.length;i++){
  const ch = ctx[i];
  const code = ch.charCodeAt(0);
  console.log(i, JSON.stringify(ch), code);
}
