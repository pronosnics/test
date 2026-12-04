const fs=require('fs'), path=require('path'), crypto=require('crypto'), assert=require('node:assert/strict');
const { chromium }=require('playwright');
const root=process.cwd(), here=path.join(root,'progetto-hub/b03-browser-fixture');
const files=JSON.parse(fs.readFileSync(path.join(here,'assets.json'),'utf8'));
for(const a of files)assert.equal(crypto.createHash('sha256').update(fs.readFileSync(path.join(here,a.path))).digest('hex'),a.sha256);
const css=['style.css','assets/editorial-shell.css','assets/hub-editorial.css'].map(p=>fs.readFileSync(path.join(here,p),'utf8')).join('\n');
const js=fs.readFileSync(path.join(here,'assets/hub-tables.js'),'utf8');
const manifest=JSON.parse(fs.readFileSync('grilli-caiola-bibbia/FASE_B_B03_L05_MANIFEST_2026-12-04.json','utf8'));
const escape=s=>s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
(async()=>{
 const browser=await chromium.launch({headless:true});
 let passed=0, failed=[];
 try{
 for(const p of manifest.pages.filter(x=>x.hub)){
  const original=JSON.parse(fs.readFileSync(p.baseline,'utf8'));
  const candidate=fs.readFileSync(p.candidate,'utf8');
  for(const enabled of [true,false]){
   const context=await browser.newContext({javaScriptEnabled:enabled});
   await context.route('**/*',route=>route.abort()); // isolated, no network requests or production writes
   const page=await context.newPage();
   for(const width of [320,390,720,1024,1440]){
    const label=p.id+' '+width+'px JS='+enabled;
    try{
     await page.setViewportSize({width,height:900});
     await page.setContent('<!doctype html><html lang="it"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><style>body{margin:0;font:16px/1.6 Georgia,serif}*,*::before,*::after{box-sizing:border-box}'+css+'</style><body><main><article class="pdbhub"><header class="pdbhub-head"><div class="pdbhub-wrap"><div class="pdbhub-head-text"><h1>'+escape(original.title)+'</h1><p class="pdbhub-deck">'+escape(original.excerpt)+'</p></div></div></header><div class="pdbhub-wrap pdbhub-body"><div class="pdbhub-content entry-content">'+candidate+'</div></div></article></main>'+(enabled?'<script>'+js+'</script>':'')+'</body></html>',{waitUntil:'domcontentloaded'});
     const state=await page.evaluate(()=>{
      const tables=[...document.querySelectorAll('.pdb-table-scroll')];
      const details=document.querySelector('.pdbhub-toc details');
      return {pageWidth:document.documentElement.scrollWidth, viewport:innerWidth,toc:document.querySelectorAll('.pdbhub-toc').length,summary:!!details?.querySelector('summary'),tables:tables.map(w=>{const t=w.querySelector('table');return {enhanced:t.classList.contains('pdbhub-table-cards'),display:getComputedStyle(t).display,scroll:w.scrollWidth>w.clientWidth+1,overflow:getComputedStyle(w).overflowX,roles:t.getAttribute('role'),cells:t.querySelectorAll('tbody td').length,labels:t.querySelectorAll('.pdbhub-field-label').length,scopes:[...t.querySelectorAll('thead th')].every(x=>x.scope==='col')}})};
     });
     assert(state.pageWidth<=state.viewport+1,'page overflow');
     assert(state.toc===1&&state.summary,'TOC absent');
     assert(state.tables.length>0,'missing tables');
     for(const t of state.tables){
      assert(t.scopes,'scope');
      if(enabled){assert(t.enhanced&&t.roles==='table'&&t.labels===t.cells,'enhancement/labels');if(width<=720){assert(t.display==='block'&&!t.scroll,'mobile row overflow');}else assert(t.display==='table','desktop layout');}
      else {assert(!t.enhanced&&t.labels===0,'no-JS fallback');if(t.scroll)assert(['auto','scroll'].includes(t.overflow),'uncontained fallback');}
     }
     const summary=page.locator('.pdbhub-toc summary');
     await summary.focus();await page.keyboard.press('Enter');
     assert(await page.locator('.pdbhub-toc details').getAttribute('open')!==null,'keyboard toggle');
     const anchor=page.locator('.pdbhub-toc a').first();
     const target=await anchor.getAttribute('href');
     await anchor.focus();await page.keyboard.press('Enter');
     assert(await page.locator('[id="'+target.slice(1)+'"]').count()===1,'anchor missing');
     passed++;console.log('PASS',label,state.tables.length,'tables');
    }catch(e){failed.push(label);console.log('FAIL',label,String(e.message));}
   }
   await context.close();
  }
 }
 }finally{await browser.close();}
 console.log('BROWSER RESULT',passed,'passed',failed.length,'failed');
 process.exitCode=failed.length?1:0;
})().catch(e=>{console.error(e);process.exitCode=1;});
