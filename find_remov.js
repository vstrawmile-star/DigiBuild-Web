const fs = require('fs');
const s = fs.readFileSync('dashboard_admin.php','utf8');
const rx = /remov\r?\n\s*e/g;
let m;let found=false;
while((m=rx.exec(s))){
  found=true;
  console.log('match at',m.index);
  const ctx = s.slice(Math.max(0,m.index-40), m.index+40);
  console.log(ctx.replace(/\r/g,'\\r').replace(/\n/g,'\\n'));
}
if(!found) console.log('no matches');
