<style>
#phoneTabs,#phoneMore:not([open]){display:none}
@media(max-width:760px){
 html{scroll-padding-bottom:90px}
 body{margin:0;min-width:0;overflow-wrap:anywhere}
 body input,body textarea,body select,body .field{font-size:16px!important;max-width:100%}
 body button{touch-action:manipulation}
 body .shell,body .layout,body .page,body .card,body .page>*{min-width:0;max-width:100%}
 body .shell .main,body .layout .content{width:100%!important;margin:0!important;padding:0 14px calc(92px + env(safe-area-inset-bottom))!important}
 body #sidebar.side,body .content>.topbar{display:flex!important;position:relative!important;inset:auto!important;transform:none!important;width:100%!important;max-width:none!important;height:72px!important;min-height:72px!important;align-items:center!important;justify-content:space-between!important;gap:6px!important;margin:0!important;overflow:visible!important}
 body #sidebar.side{padding:4px 14px!important}
 body #sidebar.side #nav,body .topbar .admin-top-nav,body #sidebar.side .sidebottom,body #sidebar.side .navlabel,body .topbar>.menu{display:none!important}
 body #sidebar.side .brand,body .content>.topbar>.logo{display:flex!important;width:136px!important;max-width:42vw!important;padding:0!important;margin:0!important}
 body #sidebar.side .brand img,body .content>.topbar>.logo img{width:100%!important;height:60px!important;max-height:60px!important;object-fit:contain}
 body .account-name,body .admin-account-name{display:none!important}
 body .account-trigger,body .admin-account-trigger{min-height:44px}
 body .account-pop,body .admin-account-pop{max-width:calc(100vw - 28px);max-height:70dvh;overflow:auto;z-index:101}
 #phoneTabs{position:fixed;inset:auto 0 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));padding:7px 8px calc(7px + env(safe-area-inset-bottom));background:#f9fbfffa;box-shadow:0 -5px 24px #24429714;border-top:1px solid #d3e2ff;z-index:60}
 #phoneTabs button,#phoneMore button{display:flex;align-items:center;justify-content:center;border:none;color:#485c94;font-family:inherit;line-height:1.25;font-size:11px;font-weight:600;background:none;min-height:48px;border-radius:15px;gap:4px}
 #phoneTabs button{flex-direction:column;padding:5px 0}
 #phoneTabs button[aria-current],#phoneMore button[aria-current]{background:#e1ebff;color:#154dcd}
 #phoneTabs svg{width:21px;height:21px;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;fill:none}
 #phoneMore{margin:auto 0 0;width:100%;max-width:100%;max-height:80dvh;padding:18px 16px calc(18px + env(safe-area-inset-bottom));background:#f7faff;border:0;border-radius:24px 24px 0 0;color:#142879}
 #phoneMore::backdrop{background:#12275e60}
 #phoneMore header{display:flex;align-items:center;justify-content:space-between;font-size:19px}
 #phoneMore header button{width:44px;font-size:22px}
 #phoneMore nav{display:grid;grid-template-columns:1fr 1fr;gap:8px}
 #phoneMore nav button{justify-content:flex-start;text-align:left;padding:10px;background:white;font-size:13px;color:#183991;gap:8px}
 #phoneMore .ico{font-size:18px}
 #home .student-banner{width:100%!important;max-width:100%;margin:0 0 14px!important;padding:19px 16px 27vw!important;border-radius:22px;background:#dfeaff;overflow:hidden}
 #home .student-banner::before{background-size:100% auto;background-position:center bottom;mask-image:linear-gradient(to top,black 23vw,transparent 33vw)}
 #home .student-banner div{width:100%}
 #home .student-banner h2{font-size:clamp(19px,5.65vw,32px);padding-left:11vw;margin:0 0 14px;letter-spacing:-.7px}
 #home .student-banner h2:before{display:block;font-size:8vw;left:0}
 #home .student-banner h2:after{left:11vw;width:48vw;bottom:-10px;border-top-width:3px}
 #home .student-banner p{font-size:13px;line-height:1.5}
 #home .student-banner p br,#home .choice-copy br{display:none}
 #home .home-choice-grid{display:grid;grid-template-columns:minmax(0,1fr)!important;gap:12px!important;height:auto!important;min-height:0!important;margin:0 0 14px!important}
 #home .home-choice{display:grid!important;grid-template-columns:clamp(54px,17vw,92px) minmax(0,1fr)!important;gap:10px!important;align-items:center;height:auto!important;min-height:0!important;border-radius:22px!important;padding:54px 14px 16px!important}
 #home .home-choice .choice-label{font-size:13px;top:12px;left:13px;padding:7px 11px}
 #home .home-choice .choice-art{width:100%;margin:0}
 #home .choice-copy{min-width:0}
 #home .choice-copy h3{font-size:18px!important;line-height:1.25;margin:0 0 7px}
 #home .choice-copy p{font-size:13px!important;line-height:1.5;margin:0 0 12px}
 #home .home-choice .choice-action{width:100%;min-height:44px;padding:10px 6px!important;font-size:13px!important;white-space:normal}
 #home .choice-hint{font-size:11px;line-height:1.4;margin-top:10px}
 #home .home-shortcuts{display:grid!important;grid-template-columns:1fr 1fr;height:auto;padding:8px;border-radius:20px}
 #home .home-shortcut{min-width:0;padding:10px 5px;gap:6px}
 #home .home-shortcut b{font-size:12px}
 #home .home-shortcut small{display:none}
 #home .shortcut-icon{font-size:22px}
 body .page .grid,body .page .grid2,body #survey .survey-layout:not([hidden]),body .page .twocol,body .page .cards3{grid-template-columns:minmax(0,1fr)!important;gap:12px!important}
 body .page .title,body .page>h1{font-size:24px!important;line-height:1.24}
 body .page .card{padding:15px}
 #survey #surveySteps{display:flex;position:static;gap:5px;overflow:auto;padding:8px}
 #surveySteps button{min-height:44px;flex:0 0 44px;padding:5px;justify-content:center}
 #surveySteps .step-label{display:none}
 #survey .question h4{font-size:15px;line-height:1.5}
 #survey .choices{display:grid;grid-template-columns:1fr;gap:7px}
 #survey .choice{white-space:normal;min-height:44px;font-size:14px}
 .survey-actions,.page .toolbar,#surveyResults .toolbar{display:flex;gap:8px;flex-wrap:wrap}
 .survey-actions button,body .page .btn{min-height:44px;white-space:normal}
 #surveyResults #analysisCopy{font-size:15px!important}
 .page .tablewrap,.page .table-wrap{overflow-x:auto;width:100%;padding:8px}
 .page .table{min-width:590px}
 .page .toolbar input.search{flex:1 0 100%;width:100%}
 #dashboard .admin-banner{padding:16px 13px 26vw;margin:0 0 12px;background:#dfeaff;border-radius:22px;overflow:hidden}
 #dashboard .admin-banner::before{inset:0;background-position:center bottom;background-size:100% auto;mask-image:linear-gradient(to top,black 22vw,transparent 33vw)}
 #dashboard .admin-banner-copy{width:100%}
 #dashboard .admin-banner h1{font-size:21px}
 #dashboard .admin-banner p{font-size:13px}
 #dashboard .stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin-bottom:14px}
 #dashboard .stat.card{padding:12px;gap:8px;align-items:flex-start;flex-direction:column;border-radius:18px}
 #dashboard .stat-ico{width:36px;height:36px;font-size:20px;border-radius:12px}
 #dashboard .stat small{font-size:12px;white-space:normal}
 #dashboard .quick-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 #dashboard .quick{padding:12px 5px}
 #dashboard .quick b{font-size:13px}
 #dashboard .bar-line{grid-template-columns:minmax(105px,1fr) 38% 24px;font-size:12px}
 #chamChat[open]{width:100vw;max-width:100vw;height:100dvh;max-height:100dvh;border-radius:0;margin:0}
 #chamChat form{margin-bottom:calc(10px + env(safe-area-inset-bottom))}
}
</style>
<script>
(()=>{
 const source=document.querySelector('.admin-top-nav,#nav');
 if(!source)return;
 const admin=source.classList.contains('admin-top-nav');
 const menu=document.createElement('dialog');
 menu.id='phoneMore';
 menu.innerHTML='<header><strong>Menu</strong><button aria-label="Đóng">×</button></header><nav></nav>';
 const tabs=document.createElement('nav');
 tabs.id='phoneTabs';tabs.setAttribute('aria-label','Điều hướng nhanh');
 document.body.append(tabs,menu);
 const paths=['M3 10 12 3l9 7v11h-6v-7H9v7H3Z','M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM4 21a8 7 0 0 1 16 0','M9 6h12M9 12h12M9 18h12M3 6h1M3 12h1M3 18h1','M4 6h16M4 12h16M4 18h16'];
 const lang=document.documentElement.lang==='en'||localStorage.getItem('chamLanguage')==='en';
 const keys=admin?['dashboard','students','questions']:['home','profile','history'];
 const labels=admin?(lang?['Home','Students','Questions']:['Tổng quan','Sinh viên','Câu hỏi']):(lang?['Home','Profile','History']:['Tổng quan','Hồ sơ','Lịch sử']);
 const originals=[...source.querySelectorAll('button[data-page]')];
 function jump(button){
   menu.close();button.click();window.scrollTo(0,0);
 }
 const controls=[];
 function mark(btn,active){if(active)btn.setAttribute('aria-current','page');else btn.removeAttribute('aria-current')}
 keys.concat('more').forEach((key,i)=>{
   const button=document.createElement('button');
   button.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'+paths[i]+'"/></svg>'+(labels[i]||(lang?'More':'Thêm'));
   const target=originals.find(b=>b.dataset.page===key);
   button.onclick=()=>{if(target)jump(target);else menu.showModal()};
   tabs.append(button);controls.push({button,target});
 });
 for(const original of originals){
   if(keys.includes(original.dataset.page))continue;
   const item=document.createElement('button');
   item.textContent=original.textContent.trim();
   item.onclick=()=>jump(original);
   menu.querySelector('nav').append(item);controls.push({button:item,target:original});
 }
 menu.querySelector('header button').onclick=()=>menu.close();
 const sync=()=>{
   for(const {button,target} of controls){
     mark(button,target?target.classList.contains('active'):originals.some(b=>!keys.includes(b.dataset.page)&&b.classList.contains('active')));
   }
 };
 new MutationObserver(sync).observe(source,{attributes:true,attributeFilter:['class'],subtree:true});
 matchMedia('(max-width:760px)').addEventListener('change',()=>menu.close());
 sync();
})();
</script>