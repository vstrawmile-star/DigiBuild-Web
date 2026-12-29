const fs = require('fs');
const txt = fs.readFileSync('dashboard_admin.php','utf8');
const lines = txt.split(/\r?\n/);
const keys = ['getElement', 'getAttribute', 'getElem', 'getElementsBy', 'fullscreen', 'adminModalDisplayName', 'adminModalAvatarPreview', 'projectModal'];
const results = [];
for(let i=0;i<lines.length-1;i++){
  const a = lines[i];
  const b = lines[i+1];
  if(/[a-zA-Z0-9_]$/.test(a) && /^[ \t]*[a-zA-Z0-9_]/.test(b)){
    const joined = a + '\n' + b;
    if(keys.some(k=>joined.includes(k))) results.push({line:i+1, joined, a, b});
  }
}
console.log('Found', results.length, 'suspects');
results.slice(0,50).forEach(r=>{
  console.log('--- at line', r.line, '---');
  console.log(r.joined);
});
