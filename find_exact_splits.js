const fs = require('fs');
const txt = fs.readFileSync('dashboard_admin.php','utf8');
const regex = /(document\.[^\r\n]{0,60})[\r\n]+(\s*[^\r\n]{0,60}(Id\(|entById|Elem|ElementBy|getAttribute|\.value|\)|;))/g;
let m; let i=0; while(m=regex.exec(txt)){ i++; console.log('---- split',i,'at',m.index); console.log('LEFT:', JSON.stringify(m[1])); console.log('RIGHT:', JSON.stringify(m[2])); console.log('CONTEXT:', JSON.stringify(txt.slice(Math.max(0,m.index-50), m.index+80))); }
console.log('done.');