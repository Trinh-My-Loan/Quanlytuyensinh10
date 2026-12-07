const fs=require('fs'),vm=require('vm'),assert=require('assert');
const code=fs.readFileSync(require('path').join(__dirname,'../JS/secure-url-fragments.js'),'utf8');
function scenario(hash,anchors){
 let scrolled=0,replaced=null,listener;
 const location={hash,pathname:'/HTML/trangchuthuky.php',search:'?tab=1'};
 const elements=anchors.map(a=>({id:a.id,dataset:{secureAnchor:a.token},scrollIntoView(){scrolled++;}}));
 const context={location,history:{state:{test:1},replaceState(state,title,url){replaced=url;}},document:{getElementById(id){return elements.find(e=>e.id===id);},querySelectorAll(){return elements;}},window:{location,addEventListener(event,fn){listener=fn;}}};
 vm.runInNewContext(code,context);return {get replaced(){return replaced;},get scrolled(){return scrolled;},location,listener};
}
const anchor={id:'location-9109',token:'ref_id_example'};
let result=scenario('#location-9109',[anchor]);assert.equal(result.replaced,'/HTML/trangchuthuky.php?tab=1#ref_id_example');assert.equal(result.scrolled,1);
result=scenario('#ref_id_example',[anchor]);assert.equal(result.scrolled,1);assert.equal(result.replaced,null);
result=scenario('#location-9109',[]);assert.equal(result.replaced,'/HTML/trangchuthuky.php?tab=1');
result=scenario('#bags',[]);assert.equal(result.replaced,null);
result=scenario('#%broken',[]);assert.equal(result.replaced,null);
result=scenario('',[anchor]);result.location.hash='#location-9109';result.listener();assert.equal(result.scrolled,1);
console.log('Fragment navigation checks passed.');
