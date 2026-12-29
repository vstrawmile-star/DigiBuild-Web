const fs = require('fs');
const acorn = require('acorn');
['dashboard_admin.php.bak2','dashboard_admin.php.bak3','dashboard_admin.php.bak4','dashboard_admin.php'].forEach(file=>{
  try{
    const txt = fs.readFileSync(file,'utf8');
    const m = Array.from(txt.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)).find(m=>/DOMContentLoaded/.test(m[1]));
    const script = m?m[1]:'';
    acorn.parse(script,{ecmaVersion:2020});
    console.log(file, '-> parsed OK');
  }catch(e){
    console.log(file, '-> parse error:', e.message, 'at', e.loc);
  }
});
