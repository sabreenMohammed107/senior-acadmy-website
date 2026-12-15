@extends('site.layout')

@push('head')
@verbatim
<style>
/* ===== course detail view ===== */
.facts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1px;background:var(--dl);border:1px solid var(--dl);border-radius:14px;overflow:hidden;margin-top:30px;max-width:860px}
.facts div{background:rgba(14,14,16,.9);padding:14px 18px}
.facts small{display:block;color:#9a9696;font-size:13px}
.facts b{font-size:18px}
@media(max-width:620px){.facts{grid-template-columns:repeat(2,minmax(0,1fr))}}
.mods{display:grid;gap:10px}
.mods details{border:1px solid var(--line);border-radius:12px;background:#fff}
.mods summary{display:flex;gap:14px;align-items:center;padding:16px 18px;cursor:pointer;font-weight:700;font-size:17px;list-style:none}
.mods summary::-webkit-details-marker{display:none}
.mods summary .n{width:34px;height:34px;border-radius:50%;background:var(--soft);color:var(--red);display:grid;place-items:center;font-weight:800;flex:none}
.mods summary .en{direction:ltr;min-width:0}
.mods summary .wk{white-space:normal;text-align:end;max-width:45%}
.mods details[open] summary .n{background:var(--red);color:#fff}
.mods details p{padding:0 66px 18px 18px;color:var(--gray)}
/* the curriculum, tools, jobs and English lists are written in English, so they read left to right; the Arabic FAQ (.cfaq) stays right to left */
.mods:not(.cfaq) details,.phase{direction:ltr}
.mods:not(.cfaq) details p{padding:0 18px 18px 66px}
.mods .sblk p,.phase b,.phase small{text-align:left}
.mods .sblk p{padding:0}
.mods .lab{padding:0 18px 18px 66px}
.tools{display:flex;flex-wrap:wrap;gap:8px;direction:ltr}
.tools span{direction:ltr;padding:6px 14px;border-radius:8px;background:var(--black);color:#fff;font:600 14px var(--mono)}
.blockt{font-size:24px;font-weight:800;margin:40px 0 16px}
.proj{display:flex;gap:16px;padding:22px;border-radius:14px;background:var(--black);color:#fff;align-items:flex-start}
.proj .ic{width:34px;height:34px;color:#ff6b70}
.cohorts{width:100%;border-collapse:collapse;font-size:15px}
.cohorts th,.cohorts td{text-align:right;padding:10px 8px;border-bottom:1px solid var(--line)}
.cohorts th{font-size:13px;color:var(--mut);font-weight:700}
.price{font-size:15px;color:var(--gray);display:grid;gap:8px;margin:6px 0 4px}
.price span{display:flex;gap:8px;align-items:center}
.price .ic{width:18px;height:18px;color:var(--red)}
.ccerts-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px}
.ccerts-g .cert b{font-size:15px}
.dco-l{display:grid;gap:10px}
.dco{display:grid;grid-template-columns:70px minmax(0,1fr);gap:14px;align-items:center;padding:12px;border-radius:14px;background:var(--soft);border:1px solid var(--line)}
.dco .d{display:grid;place-items:center;text-align:center;background:#fff;border:1px solid var(--line);border-radius:12px;padding:6px 0;line-height:1.15}
.dco .d b{font-size:26px;font-weight:900;color:var(--red)}
.dco .d small{font-size:11.5px;font-weight:700;color:var(--mut)}
.dco .t{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.dco .cy{font:700 12px var(--mono);padding:2px 8px;border-radius:6px;background:#1e1e1e;color:#fff}
.dco .st{font-size:12.5px;font-weight:800;color:#0a7a3d;display:inline-flex;align-items:center;gap:5px}
.dco .st::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
.dco .st.go{color:#b45309}
.dco p{font-size:14.5px;color:var(--gray);margin-top:2px}
.price s{color:var(--mut)}

/* ===== course page sections ===== */
.chero{display:flex;flex-wrap:wrap;gap:14px 28px;align-items:center;margin-top:22px;max-width:980px}
.chero small{display:block;color:#9a9696;font-size:13px}
.chero-p b{font-size:30px;font-weight:900;line-height:1.1}
.chero-p s{color:#9a9696;margin-inline-start:8px}
.chero-p span{display:block;font-size:13.5px;color:#c9c5c5}
.chero-n{padding-inline-start:24px;border-inline-start:1px solid var(--dl)}
.chero-n b{display:block;font-size:17px}.chero-n span{font-size:13.5px;color:#ff8c8f;font-weight:700}
.chero-a{display:flex;flex-wrap:wrap;gap:10px;margin-inline-start:auto}
html[data-mode=light] .chero-p span{color:var(--gray)}html[data-mode=light] .chero-n span{color:var(--red)}
.csec,.cmain>.blockt,#enroll{scroll-margin-top:140px}
.csec+.csec{margin-top:8px}
.cmain>.csec:first-child>.blockt:first-child{margin-top:0}
.blocks{color:var(--gray);margin:-8px 0 16px}
.blockh{font-size:19px;font-weight:800;margin:28px 0 12px}
#cdSub button{flex:none;display:inline-flex;align-items:center;white-space:nowrap;padding:7px 14px;border-radius:99px;font:700 14.5px Cairo,sans-serif;color:#cfcaca;background:none;border:0;cursor:pointer}
#cdSub button:hover{color:#fff}#cdSub button.on{background:#fff;color:var(--ink)}
html[data-mode=light] #cdSub button{color:var(--gray)}html[data-mode=light] #cdSub button.on{background:var(--ink);color:#fff}
.outc{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.outc li{display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:#fff;font-weight:600}
.outc .ic{width:20px;height:20px;color:#0a7a3d;flex:none;margin-top:3px}
.cjobs{margin-top:22px;padding:18px 20px;border-radius:14px;background:var(--soft);border:1px solid var(--line)}
.cjobs h4{display:flex;gap:8px;align-items:center;font-size:17px;margin-bottom:12px}.cjobs h4 .ic{width:20px;height:20px;color:var(--red)}
.csal{display:flex;gap:8px;align-items:center;margin-top:12px}.csal .ic{width:18px;height:18px;color:var(--red)}
.clink{display:inline-flex;gap:6px;align-items:center;margin-top:14px;font-weight:800;color:var(--red)}.clink .ic{width:16px;height:16px}
.cvids{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px}
.cvid{display:flex;flex-direction:column;gap:6px;text-align:right;background:none;border:0;padding:0;cursor:pointer;font:inherit;color:inherit}
.cvid-i{position:relative;display:block;aspect-ratio:16/10;border-radius:12px;overflow:hidden;background:var(--black)}
.cvid-i img{width:100%;height:100%;object-fit:cover;opacity:.75;transition:transform .3s,opacity .3s}
.cvid:hover .cvid-i img{transform:scale(1.04);opacity:.9}
.cvid-p{position:absolute;inset:0;margin:auto;width:52px;height:52px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center}
.cvid-p .ic{width:24px;height:24px}
.cvid-i em{position:absolute;top:8px;inset-inline-start:8px;font:800 11.5px Cairo;font-style:normal;padding:2px 10px;border-radius:99px;background:rgba(0,0,0,.65);color:#fff}
.cvid b{font-size:16px}.cvid small{color:var(--gray);font-size:13.5px}
.cment{position:relative;margin-top:36px;padding:22px;border:1.5px solid var(--line);border-top:4px solid var(--red);border-radius:18px;background:#fff;box-shadow:0 10px 28px -18px rgba(20,20,30,.25)}
.cment-h{display:flex;gap:12px;align-items:center;margin-bottom:16px;padding-bottom:14px;border-bottom:1px dashed var(--line)}
.cment-h>span{display:inline-grid;place-items:center;flex:none;width:42px;height:42px;border-radius:12px;background:#f8e7e6;color:var(--red)}.cment-h>span .ic{width:22px;height:22px}
.cment-h h2{font-size:22px;font-weight:800;line-height:1.3;scroll-margin-top:140px}.cment-h p{color:var(--gray);font-size:14px;margin-top:2px}
.cment .proj{margin:0}.cmain>.csec:first-child>.cment{margin-top:0}
@media(max-width:700px){.cment{padding:16px}}
.ctr{display:flex;gap:18px;align-items:center;padding:20px;border-radius:16px;background:var(--black);color:#fff}
.ctr img{width:96px;height:96px;border-radius:50%;object-fit:cover;border:3px solid var(--red)}
.ctr b{font-size:21px}.ctr p{color:#c9c5c5;font-size:14.5px}.ctr span{display:block;color:#ff8c8f;font-weight:700;font-size:14px;margin-top:4px}
.ccred{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:12px}
.ccred div{padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:#fff}
.ccred .ic{width:20px;height:20px;color:var(--red)}.ccred b{display:block;margin-top:4px}.ccred small{color:var(--gray);font-size:13px}
.cdual{margin-top:16px;padding:18px 20px;border-radius:14px;background:var(--soft);border:1px solid var(--line)}
.cdual h4{display:flex;gap:8px;align-items:center;font-size:17px;margin-bottom:12px}.cdual h4 .ic{width:20px;height:20px;color:var(--red)}
.cdual>div{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.cdual>div>div{background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px 14px}
.cdual>div>div>span{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#f8e7e6;color:var(--red)}.cdual>div>div>span .ic{width:18px;height:18px}
.cdual b{display:block;margin-top:6px}.cdual p{color:var(--gray);font-size:14px}
.csum{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.csum span{display:inline-flex;align-items:baseline;gap:6px;padding:6px 14px;border-radius:99px;background:var(--soft);border:1px solid var(--line);font-weight:700;color:var(--gray)}
.csum b{font-size:20px;font-weight:900;color:var(--red)}
.cweek{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.cweek>div{position:relative;padding:14px;border:1px solid var(--line);border-radius:12px;background:#fff}
.cweek .ic{width:22px;height:22px;color:var(--red)}.cweek b{display:block;margin-top:6px}.cweek p{font-size:13.5px;color:var(--gray)}
.cw-n{position:absolute;top:10px;inset-inline-end:12px;font:800 13px var(--mono);color:#d4c9c6}
.cmods-h{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:28px 0 12px}
.cmods-a{display:flex;flex-wrap:wrap;gap:8px}.cmods-a .btn .ic,.cpdf .btn .ic{width:17px;height:17px}
/* a stage of typed projects (DevOps Workshop): one box per project, its kind, title and description */
.sblk .wsp h5{margin-top:0}
.sblk .wsp b{display:block;direction:ltr;text-align:right;font-size:15px;font-weight:800}
.sblk .wsp p{direction:rtl;font-weight:500;font-size:14px;color:var(--gray);margin-top:4px}
.mods summary .tg.l,.mods summary .tg.s,.mods summary .tg.c{flex:none;margin-inline-start:auto;white-space:nowrap}
.mods summary .tg.c{background:#0d8a5f}
.cpdf{display:flex;flex-wrap:wrap;align-items:center;gap:14px 18px;margin:20px 0 10px;padding:18px 20px;border:1px solid var(--line);border-radius:16px;background:var(--soft)}
.cpdf-i{display:grid;place-items:center;width:52px;height:52px;border-radius:14px;background:#f8e7e6;color:var(--red);flex:0 0 auto}.cpdf-i .ic{width:26px;height:26px}
.cpdf-t{flex:1 1 260px;min-width:0}.cpdf-t b{display:block;font-size:18px;line-height:1.4}.cpdf-t p{color:var(--gray);font-size:14.5px;margin:2px 0 8px}
.cpdf-m{display:flex;flex-wrap:wrap;gap:6px}.cpdf-m span{font-size:12.5px;font-weight:700;padding:2px 10px;border-radius:999px;background:#fff;border:1px solid var(--line);color:var(--gray)}
.cpdf-a{display:flex;gap:8px;flex-wrap:wrap}
.projs.c2{grid-template-columns:repeat(2,minmax(0,1fr))}
@media(max-width:620px){.projs.c2{grid-template-columns:minmax(0,1fr)}}
.pjx{position:relative;overflow:hidden;border:1px solid var(--line);border-radius:18px;background:#fff;color:var(--ink);padding:26px 28px;display:flex;flex-direction:column;gap:16px}
.pjx::before{content:"";position:absolute;inset:0 0 auto;height:3px;background:var(--red)}
.pjx-h{display:flex;align-items:center;gap:14px}.pjx-h .pji{flex:none;background:var(--red)}
.pjx-h h4{font-size:21px;font-weight:900;line-height:1.35;text-align:right}
.pjx>p{color:var(--gray);font-size:15.5px;line-height:1.95}
@media(max-width:620px){.pjx{padding:20px}.pjx-h h4{font-size:18px}}
.cgp{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px}
.cgp a{display:flex;flex-direction:column;gap:4px;padding:12px;border:1px solid var(--line);border-radius:12px;background:#fff}
.cgp img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:8px}.cgp small{display:flex;gap:4px;align-items:center;color:var(--mut)}.cgp .ic{width:14px;height:14px}
.crev{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px}
.crev .tcard{width:auto}
.crev-s{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:10px}
.chire{margin-top:16px}.chire small{display:block;font-weight:800;color:var(--mut);margin-bottom:8px}
.chire div{display:flex;flex-wrap:wrap;gap:8px}.chire span{padding:5px 12px;border-radius:8px;border:1px solid var(--line);background:#fff;font-weight:700;font-size:14px}
.crun{padding:16px 18px;border-radius:14px;background:var(--black);color:#fff}
.crun h4{display:flex;gap:8px;align-items:center;font-size:16px}
.crun h4 i{width:9px;height:9px;border-radius:50%;background:#2ecc71;box-shadow:0 0 0 4px rgba(46,204,113,.2)}
.crun>div{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.crun span{font:700 13px var(--mono);padding:4px 10px;border-radius:8px;background:rgba(255,255,255,.08);border:1px solid var(--dl)}
.crun p{margin-top:10px;font-size:14px;color:#c9c5c5}
.dco{grid-template-columns:70px minmax(0,1fr) auto}
.cdays{font-size:12px;font-weight:800;color:var(--red)}
@media(max-width:620px){.dco{grid-template-columns:70px minmax(0,1fr)}.dco .btn{grid-column:1/-1;justify-content:center}}
.popt{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.po{position:relative;display:flex;flex-direction:column;gap:6px;text-align:right;padding:20px 18px 16px;border:2px solid var(--line);border-radius:16px;background:#fff;cursor:pointer;font:inherit;color:inherit;transition:border-color .15s,box-shadow .15s}
.po:hover{border-color:#d9a5a5}
.po.on{border-color:var(--red);box-shadow:0 18px 40px -28px rgba(165,0,0,.6)}
.po.on::after{content:"✓";position:absolute;top:14px;inset-inline-end:14px;width:24px;height:24px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:13px;font-weight:900}
.po-b{align-self:flex-start;font-size:12px;font-weight:800;padding:2px 10px;border-radius:99px;background:#fbe9e9;color:var(--red)}
.po-b.g{background:#e7f7ee;color:#0a7a3d}
.po>b{display:flex;gap:8px;align-items:center;font-size:18px}.po>b .ic{width:20px;height:20px;color:var(--red)}
.po small{color:var(--mut);font-size:13.5px}
.po ul{list-style:none;padding:0;margin:4px 0;display:grid;gap:4px;font-size:14px;color:var(--gray)}
.po li{display:flex;gap:6px;align-items:flex-start}.po li .ic{width:16px;height:16px;color:#0a7a3d;flex:none;margin-top:4px}
.po strong{font-size:24px;font-weight:900;margin-top:auto}.po strong s{font-size:15px;color:var(--mut);font-weight:600}
.po em{font-style:normal;font-size:13.5px;color:var(--gray)}
.pret{display:flex;gap:12px;align-items:flex-start;margin-top:12px;padding:14px 16px;border:1px dashed #d9a5a5;border-radius:14px;background:#fffafa;cursor:pointer}
.pret input{width:20px;height:20px;margin-top:4px;accent-color:var(--red);flex:none}
.pret b{display:block}.pret small{color:var(--gray);font-size:13.5px}
.ptot{margin-top:12px;padding:18px 20px;border-radius:16px;background:var(--black);color:#fff}
.ptot-r{display:flex;justify-content:space-between;align-items:baseline;gap:10px}
.ptot-r b{font-size:30px;font-weight:900}.ptot-r s{color:#9a9696;margin-inline-end:8px}
.ptot>p{font-size:14.5px;color:#c9c5c5;margin-top:4px;display:flex;gap:8px;align-items:flex-start}
.ptot .ic{width:18px;height:18px;color:#ff8c8f;flex:none;margin-top:3px}
.pgift,.pup{color:#fff!important}
.ptot-a{display:flex;flex-wrap:wrap;gap:10px;margin-top:14px}
.pco{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:12px;padding:12px 16px;border:1px solid var(--line);border-radius:12px;background:var(--soft);font-weight:600}
.pco .ic{width:20px;height:20px;color:var(--red);flex:none}.pco b{margin-inline-start:auto;display:inline-flex;gap:4px;align-items:center;color:var(--red)}
.ccert{margin-bottom:6px;grid-template-columns:minmax(0,1fr)}
@media(min-width:1280px){.ccert{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}}
.cver-in{display:flex;gap:8px}.cver-in input{flex:1;min-width:0;height:44px;border:1.5px solid #d9d3d1;border-radius:10px;padding:0 12px;font:700 14px var(--mono)}
.cver-try{align-self:flex-start;background:none;border:0;padding:0;color:var(--red);font:700 13.5px Cairo;cursor:pointer;text-decoration:underline}
.cver-no{color:#b45309;font-size:14px;font-weight:700}
.cafter{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.cafter>div{padding:14px 16px;border:1px solid var(--line);border-radius:12px;background:#fff}
.cafter span{display:inline-grid;place-items:center;width:36px;height:36px;border-radius:10px;background:#f8e7e6;color:var(--red)}.cafter span .ic{width:18px;height:18px}
.cafter b{display:block;margin-top:6px}.cafter p{color:var(--gray);font-size:14px}
.cnext{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.cnext a{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:2px 10px;align-items:center;padding:14px 16px;border:1px solid var(--line);border-top:3px solid var(--red);border-radius:12px;background:#fff;transition:transform .2s}
.cnext a:hover{transform:translateY(-3px)}.cnext b{text-align:right}.cnext small{grid-row:2;color:var(--gray)}.cnext .ic{grid-row:1/3;grid-column:2;width:20px;height:20px;color:var(--red)}
.cfaq summary{font-size:16px}
.cfaq details p{padding:0 18px 16px}
.clead{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.clead-f{padding:18px;border:1px solid var(--line);border-radius:16px;background:var(--soft)}
.clead-f h4{display:flex;gap:8px;align-items:center;font-size:17px}.clead-f h4 .ic{width:20px;height:20px;color:var(--red)}
.clead-f>p{color:var(--gray);font-size:14px}
/* booking panel: fits the screen, scrolls inside if needed */
.cpanel{top:140px;max-height:calc(100vh - 152px);overflow:auto;overscroll-behavior:contain;padding:20px 22px}
#detailView [hidden]{display:none!important}
.cpanel .form{gap:9px}.cpanel .form h3{font-size:20px}.cpanel .field{gap:3px}.cpanel .field label{font-size:14px}
.cpanel .field input,.cpanel .field select{padding:7px 12px;font-size:15px}.cpanel .btn{min-height:44px}
.cp-wa{display:flex;gap:6px;align-items:center;justify-content:center;font-weight:800;font-size:14.5px;color:#128c4a}.cp-wa .ic{width:18px;height:18px}
.cp-pr{display:flex;flex-wrap:wrap;align-items:baseline;gap:4px 10px}
.cp-pr b{font-size:28px;font-weight:900}.cp-pr s{color:var(--mut)}.cp-pr small{width:100%;color:var(--gray);font-size:13.5px}
.cp-st{display:flex;gap:8px;align-items:center;font-size:14px;color:var(--gray);margin:0}.cp-st .ic{width:17px;height:17px;color:var(--red);flex:none}
.cp-ret{display:flex;gap:8px;align-items:center;font-weight:700;font-size:14.5px;cursor:pointer}.cp-ret input{width:18px;height:18px;accent-color:var(--red)}
.cp-old{border:1px dashed #d9a5a5;border-radius:12px;padding:10px 12px 12px;display:grid;gap:10px;margin:0}
.cp-old legend{font-size:13px;font-weight:800;color:var(--red);padding:0 6px}
.cend{padding-block:clamp(40px,5vw,64px)}
.cend .wrap{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:24px;align-items:center}
.cend h2{font-size:clamp(24px,3vw,36px);font-weight:800;margin:10px 0 8px}
.cend p{display:flex;gap:8px;align-items:center;color:#b7b3b3;font-size:14.5px}.cend p .ic{width:17px;height:17px;color:#ff8c8f;flex:none}
.cend-a{display:flex;flex-wrap:wrap;gap:10px}
.cbar{display:none}
@media(max-width:1100px){.cweek{grid-template-columns:repeat(2,minmax(0,1fr))}.ccred{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:900px){
 .cpanel{max-height:none;overflow:visible;position:static}
 body.cbar-on{padding-bottom:76px}
 body.cbar-on .wa-float{display:none}
 body.cbar-on .to-top{bottom:calc(86px + env(safe-area-inset-bottom,0px))}
 .cbar{display:flex;gap:10px;align-items:center;position:fixed;inset:auto 0 0;z-index:44;padding:10px max(16px,env(safe-area-inset-left,0px)) calc(10px + env(safe-area-inset-bottom,0px));background:rgba(255,255,255,.97);backdrop-filter:blur(8px);border-top:1px solid var(--line);box-shadow:0 -10px 30px -18px rgba(0,0,0,.35)}
 .cbar>div{flex:1;min-width:0}.cbar small{display:block;font-size:12px;color:var(--mut);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.cbar b{font-size:19px;font-weight:900}
 .cbar .btn{min-height:44px;padding:0 16px}.cbar .wa-btn{width:48px;padding:0}
 .cend .wrap{grid-template-columns:minmax(0,1fr)}
 .chero-n{padding-inline-start:0;border:0}.chero-a{margin-inline-start:0}
}
@media(max-width:700px){.outc,.popt,.cafter,.cnext,.clead,.cvids,.cdual>div{grid-template-columns:minmax(0,1fr)}.cweek,.ccred{grid-template-columns:minmax(0,1fr)}}

/* ===== courses list: 6 program cards, course finder game, learning path, comparison ===== */
.cx-hero h1{max-width:22ch}
.cx-hero h1 em{font-style:normal;color:#ff6b70}
.cx-meta{display:flex;flex-wrap:wrap;gap:12px 16px;align-items:center;margin-top:22px}
.cx-upd{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:700;color:#c9c5c5;padding:7px 14px;border-radius:99px;border:1px solid rgba(255,255,255,.14)}
.cx-upd .ic{width:16px;height:16px;color:#ff6b70}
.cx-upd{text-decoration:none;transition:border-color .2s,color .2s,background .2s}
.cx-upd .go{opacity:.7;transition:transform .2s}
.cx-upd:hover{color:#fff;border-color:#ff6b70;background:rgba(255,107,112,.08)}
.cx-upd:hover .go{transform:translateX(-3px);opacity:1}
.cx-meta .btn .ic{width:20px;height:20px}
html[data-mode=light] .cx-hero h1 em{color:var(--red)}
html[data-mode=light] .cx-upd{color:var(--gray);border-color:var(--line)}
html[data-mode=light] .cx-upd:hover{color:var(--ink);border-color:var(--red);background:rgba(225,29,42,.05)}
html[data-mode=light] .cx-upd .ic{color:var(--red)}

/* program cards */
.cx-pick{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:34px}
.cx-pk{--pc:#e3262d;--pt:#ff6b70;position:relative;overflow:hidden;display:flex;flex-direction:column;gap:6px;padding:22px 20px 18px;border-radius:18px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);color:#fff;transition:transform .2s,border-color .2s,background .2s}
.cx-pk::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:var(--pc)}
.cx-pk:hover{transform:translateY(-4px);border-color:var(--pc);background:rgba(255,255,255,.07)}
.cx-pk.aw{--pc:#ff9900;--pt:#ffb547}.cx-pk.ws{--pc:#c6ff3d;--pt:#c6ff3d}
.cx-pk.k8{--pc:#326ce5;--pt:#86aaff}.cx-pk.os{--pc:#b04bff;--pt:#d3a2ff}.cx-pk.lx{--pc:#f5c518;--pt:#ffd84d}
.cx-pk .n{font:700 12.5px var(--mono);color:var(--pt);letter-spacing:.02em;text-align:right;padding-left:96px}
.cx-pk .bd{position:absolute;top:18px;left:18px;font-size:11.5px;font-weight:800;padding:3px 10px;border-radius:99px;background:rgba(46,204,113,.14);color:#5ee39a}
.cx-pk .bd.go{background:rgba(245,158,11,.14);color:#fbbf5a}
.cx-pk .bd.soon{background:rgba(255,255,255,.08);color:#cfcaca}
.cx-pk>b{font-size:21px;font-weight:800;line-height:1.25;direction:ltr;text-align:right}
.phero .cx-pk p{font-size:15px;color:#c9c5c5;margin:0}
.cx-pk .for{display:flex;gap:6px;align-items:flex-start;font-size:13.5px;font-weight:700;color:var(--pt);margin-top:4px}
.cx-pk .for .ic{width:16px;height:16px;margin-top:3px;flex:none}
.cx-pk .k{display:flex;gap:18px;margin-top:auto;padding-top:14px;border-top:1px solid rgba(255,255,255,.1);font-size:12.5px;color:#a9a4a4}
.cx-pk .k strong{display:block;font-size:22px;color:#fff;font-weight:900;line-height:1.1;direction:ltr;text-align:right}
.cx-pk .nx{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:13px;color:#a9a4a4;padding-top:10px}
.cx-pk .nx b{color:#fff}
.cx-pk .nx .ic{width:18px;height:18px;color:var(--pt);flex:none;transition:transform .2s}
.cx-pk:hover .nx .ic{transform:translateX(-4px)}
html[data-mode=light] .cx-pk{--pt:#A50000;background:#fff;border-color:var(--line);color:var(--ink);box-shadow:0 18px 40px -30px rgba(80,0,0,.35)}
html[data-mode=light] .cx-pk.aw{--pt:#b45f00}
html[data-mode=light] .cx-pk.ws{--pc:#111114;--pt:#3f5a00}
html[data-mode=light] .cx-pk.k8{--pt:#1d4fb8}
html[data-mode=light] .cx-pk.os{--pt:#7a24c9}
html[data-mode=light] .cx-pk.lx{--pc:#e5b400;--pt:#8a6400}
html[data-mode=light] .phero .cx-pk p{color:var(--gray)}
html[data-mode=light] .cx-pk .k,html[data-mode=light] .cx-pk .nx{color:var(--mut);border-color:var(--line)}
html[data-mode=light] .cx-pk .k strong,html[data-mode=light] .cx-pk .nx b{color:var(--ink)}
html[data-mode=light] .cx-pk .bd{background:#e7f7ee;color:#0a7a3d}
html[data-mode=light] .cx-pk .bd.go{background:#fff4e0;color:#a15c00}
html[data-mode=light] .cx-pk .bd.soon{background:var(--soft);color:var(--gray)}

/* sticky in-page nav */
.cx-sub{position:sticky;top:calc(70px + env(safe-area-inset-top,0px));z-index:30;background:rgba(14,14,16,.94);backdrop-filter:blur(10px);border-bottom:1px solid var(--dl);padding-left:max(5vw,16px);padding-right:max(5vw,16px)}
.cx-sub .wrap{display:flex;gap:6px;align-items:center;height:56px;overflow-x:auto;scrollbar-width:none}
.cx-sub .wrap::-webkit-scrollbar{display:none}
.cx-sub a{flex:none;display:inline-flex;align-items:center;gap:8px;white-space:nowrap;padding:7px 14px;border-radius:99px;font-weight:700;font-size:14.5px;color:#cfcaca;transition:background .15s,color .15s}
.cx-sub a .ic{width:17px;height:17px}
.cx-sub a:hover{color:#fff}
.cx-sub a.on{background:#fff;color:var(--ink)}
html[data-mode=light] .cx-sub{background:rgba(255,255,255,.94);border-bottom-color:var(--line)}
html[data-mode=light] .cx-sub a{color:var(--gray)}
html[data-mode=light] .cx-sub a.on{background:var(--ink);color:#fff}

.cx-path-s,#cxCmp,#schedule,#skdRecA{scroll-margin-top:130px}
/* learning path */
.pth-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;position:relative}
.pth-row::before{content:"";position:absolute;top:27px;right:12%;left:12%;height:3px;background:repeating-linear-gradient(to left,#d9d3d1 0 12px,transparent 12px 20px)}
.pcol{position:relative;display:flex;flex-direction:column;gap:10px}
.pcol .no{position:relative;z-index:1;width:56px;height:56px;border-radius:50%;background:#fff;border:3px solid var(--line);display:grid;place-items:center;font:800 18px var(--mono);color:var(--mut);margin-bottom:4px;transition:background .25s,border-color .25s,color .25s}
.pcol .lbl{font-size:13px;font-weight:800;color:var(--mut)}
.pcol .or{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:800;color:var(--mut)}
.pcol .or::before,.pcol .or::after{content:"";flex:1;height:1px;background:var(--line)}
.pn{--pc:#e3262d;position:relative;display:block;background:#fff;border:1px solid var(--line);border-top:4px solid var(--pc);border-radius:16px;padding:14px 14px 12px;color:var(--ink);transition:transform .2s,box-shadow .25s,opacity .25s,filter .25s}
.pn:hover{transform:translateY(-3px);box-shadow:0 18px 34px -26px rgba(0,0,0,.45)}
.pn b{display:block;font-size:17px;font-weight:800;direction:ltr;text-align:right;line-height:1.3}
.pn span{display:block;font-size:13.5px;color:var(--gray);font-weight:600}
.pn small{display:flex;align-items:center;gap:6px;margin-top:8px;padding-top:8px;border-top:1px solid var(--line);font-size:12.5px;color:var(--mut);font-weight:700}
.pn small .ic{width:14px;height:14px;color:var(--pc)}
.pn.side{border-style:dashed;border-top-style:solid;background:var(--soft);padding:10px 12px}
.pn.side b{font-size:15px}
.pn .tg{position:absolute;top:-13px;left:12px;font-size:11.5px;font-weight:800;padding:2px 10px;border-radius:99px;background:var(--ink);color:#fff;white-space:nowrap}
.pth.has .pn.off,.pth.has .pn.opt{opacity:.45;filter:grayscale(.7)}
.pth.has .pn.have{opacity:.6}
.pth.has .pn.have .tg{background:#0a7a3d}
.pth.has .pn.opt .tg{background:#8a8686}
.pth.has .pn.start{box-shadow:0 0 0 3px var(--pc),0 24px 40px -24px rgba(0,0,0,.5);transform:translateY(-4px)}
.pth.has .pn.start .tg{background:var(--red);animation:qzPulse 1.6s ease-in-out infinite}
@keyframes qzPulse{50%{box-shadow:0 0 0 6px rgba(227,38,45,.2)}}
@media(prefers-reduced-motion:reduce){.pth.has .pn.start .tg{animation:none}}
.pcol.done .no{background:#0a7a3d;border-color:#0a7a3d;color:#fff}
.pcol.here .no{background:var(--red);border-color:var(--red);color:#fff}
.pth-note{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-top:22px;padding:14px 18px;border-radius:14px;background:var(--soft);font-weight:700;color:var(--gray)}
.pth-note .btn{min-height:42px;font-size:15px}

/* compare */
.cx-cmp-w{overflow-x:auto;border-radius:18px;border:1px solid var(--line);background:#fff;color:var(--ink)}
.cx-cmp{width:100%;border-collapse:collapse;min-width:780px}
.cx-cmp th,.cx-cmp td{padding:14px 16px;text-align:right;border-bottom:1px solid var(--line);vertical-align:top;font-size:15px}
.cx-cmp tr:last-child>*{border-bottom:0}
.cx-cmp thead th{position:relative;padding-top:22px;font-weight:800}
.cx-cmp thead th::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:var(--pc)}
.cx-cmp thead th small{display:block;font:700 12px var(--mono);color:var(--mut)}
.cx-cmp thead th b{display:block;font-size:18px;direction:ltr;text-align:right}
.cx-cmp thead th:first-child::before{display:none}
.cx-cmp tbody th{font-size:13.5px;color:var(--mut);font-weight:800;white-space:nowrap;background:var(--soft);width:150px}
.cx-cmp td b{font-weight:800}
.cx-cmp td .btn{min-height:40px;font-size:14.5px;padding:0 14px}
.cx-cmp .pk-dv{--pc:#e3262d}.cx-cmp .pk-aw{--pc:#ff9900}.cx-cmp .pk-ws{--pc:#111114}

/* end cta */
.cx-end{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:24px;align-items:center}
.cx-end h2{font-size:clamp(26px,3.2vw,40px);font-weight:800}
.cx-end p{color:#b7b3b3;margin-top:8px;max-width:58ch}
.cx-end-a{display:flex;flex-wrap:wrap;gap:10px}
html[data-mode=light] .cx-end p{color:var(--gray)}

@media(max-width:1080px){
 .cx-pick{grid-template-columns:repeat(2,minmax(0,1fr))}
 .pth-row{grid-template-columns:repeat(2,minmax(0,1fr));row-gap:28px}
 .pth-row::before{display:none}
}
@media(max-width:700px){
 .cx-pick{grid-template-columns:minmax(0,1fr)}
 .cx-pk .k{gap:22px}
 .pth-row{grid-template-columns:minmax(0,1fr)}
 .pcol{padding-right:58px;min-height:46px}
 .pcol .no{position:absolute;top:0;right:0;width:46px;height:46px;font-size:16px;margin:0}
 .pcol .lbl{line-height:46px;margin-bottom:-6px}
 .cx-end{grid-template-columns:minmax(0,1fr)}
}
</style>
@endverbatim
@endpush

@section('content')
<div id="listView"@isset($course) hidden @endisset>
 <section class="phero band cx-hero" id="cxTop"><div class="wrap">
  <div class="crumbs"><a href="/">الرئيسية</a>/<span>الكورسات</span></div>
  <h1>{!! $page?->hero_title !!}</h1>
  <p>{{ $page?->hero_subtitle }}</p>
  <div class="cx-meta"><a class="btn btn-red" href="#cxPath" id="cxPathBtn"></a><a class="cx-upd" id="cxUpd" href="#schedule"></a></div>
  <div class="cx-pick" id="cxPick">
   @foreach ($programs ?? [] as $pr)
   @php $next = $pr['text']->upcoming()[0] ?? null; $cost = $pr['text']->price(); @endphp
   <a class="cx-pk" href="/courses/{{ $pr['c']['id'] }}"><b>{{ $pr['c']['title'] }}</b><p>{{ \App\Support\Seo::clip($pr['c']['desc'], 220) }}</p>@if ($cost)<p>السعر: {{ \App\Support\CourseText::egp($cost) }}</p>@endif @if ($next)<p>أقرب دفعة: {{ \App\Support\CourseText::date($next['d']) }}</p>@endif</a>
   @endforeach
  </div>
 </div></section>

 <nav class="cx-sub" id="cxSub" aria-label="أقسام الصفحة"><div class="wrap" id="cxSubIn"></div></nav>

 <section class="band soft cx-path-s" id="cxPath"><div class="wrap">
  <div class="sec-head"><div><span class="chip">مسار Senior الكامل</span><h2 style="margin-top:12px;max-width:none">الترتيب اللي بننصح بيه</h2><p id="pthLead">Linux، بعده DevOps، بعده تتخصص OpenShift أو AWS Cloud، وفي الآخر 25 مشروع enterprise في الوورك شوب.</p></div></div>
  <div class="pth" id="pth"></div>
  <div class="pth-note" id="pthNote"></div>
 </div></section>

 <section class="band" id="cxCmp"><div class="wrap">
  <div class="sec-head"><div><span class="chip">مقارنة سريعة</span><h2 style="margin-top:12px;max-width:none">البرامج الأساسية جنب بعض</h2><p>كل برنامج بيبدأ من مستوى مختلف وبيوصلك لمكان مختلف. قارن في ثانية.</p></div></div>
  <div class="cx-cmp-w"><table class="cx-cmp" id="cmpT"></table></div>
 </div></section>

 @include('site.partials.schedule')
</div>

@isset($course)
{{-- A course's own address: its content is in the page itself for crawlers; the script below draws the full page over it. --}}
<div id="detailView" data-course="{{ $course->slug }}">
 <section class="phero band"><div class="wrap">
  <div class="crumbs"><a href="/">الرئيسية</a>/<a href="/courses">الكورسات</a>/<span>{{ $course->title_en ?: $course->title }}</span></div>
  <h1 style="margin-top:12px">{{ $course->title }}</h1>
  <p>{!! nl2br(e(trim($course->description))) !!}</p>
 </div></section>
 @include('site.partials.course-text', $courseText)
</div>
@else
<div id="detailView" hidden></div>
@endisset
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, fmtDate, sendForm, toast } = UI;
const D = SD;
const C = D.contact;
const $ = s => document.querySelector(s);
const nextDate = c => c.starts[0];
/* ===== shared: cohort schedule (mirrors the Facebook schedule post) ===== */
const S = D.schedule, MO = UI.MONTHS, egp = UI.egp;
/* discounts from the admin settings: recorded courses and returning students */
const DR = SITE.discount.recorded, DS = SITE.discount.returning;
const byId = id => D.courses.find(c => c.id === id);
const longD = d => fmtDate(d, { weekday: 'long', day: 'numeric', month: 'long' });
/* cohorts of a course: upcoming first, then the ones that already started */
const cohorts = id => S.cohorts.filter(c => c.id === id).map(c => Object.assign({}, c, { live: UI.cohortLive(c) }))
  .sort((a, b) => (a.live - b.live) || (a.d < b.d ? -1 : 1));
const nextCo = id => cohorts(id).find(c => !c.live);
const soonOf = id => S.soon.find(x => x.id === id);

/* ===== list view ===== */
{
/* the 6 programs of the schedule post */
const P = PAGE.programs;
const KEYS = Object.keys(P);
/* status of a program from the schedule */
function stat(k) {
  const id = P[k].id, nc = nextCo(id), L = cohorts(id), so = soonOf(id);
  if (nc) return { b: 'متاح للحجز', line: `أقرب دفعة: <b>${longD(nc.d)}</b>`, short: longD(nc.d), price: nc.price, pay: nc.pay };
  if (L.length) { const c = L[L.length - 1]; return { b: 'بدأت · الاشتراك متاح', cls: 'go', line: `<b>Cycle ${esc(c.cyc)} بدأت ${fmtDate(c.d, { day: 'numeric', month: 'long' })} · الاشتراك متاح</b>`, short: `Cycle ${esc(c.cyc)} بدأت · الاشتراك متاح`, price: c.price, pay: c.pay }; }
  if (so) return { b: 'قريبًا', cls: 'soon', line: `<b>جاري تجهيز مواعيد Cycle ${esc(so.cyc)}</b>`, short: `جاري تجهيز Cycle ${esc(so.cyc)}`, price: so.price, pay: so.pay };
  return { line: '<b>اسأل عن أقرب دفعة</b>', short: 'اسأل عن أقرب دفعة' };
}

/* hero: 6 program cards */
$('#cxPathBtn').innerHTML = ic('map') + 'شوف المسار من Linux لحد الوورك شوب';
$('#cxUpd').innerHTML = `${ic('calendar')}الجدول محدث: ${esc(S.updated)} · ${esc(S.season)}<span class="go">←</span>`;
$('#cxUpd').title = 'شوف مواعيد الدفعات واحجز';
$('#cxPick').innerHTML = KEYS.map(k => { const p = P[k], st = stat(k);
  return `<a class="cx-pk ${k}" href="/courses/${p.id}"><span class="n" dir="ltr">${p.n}</span><span class="n">${p.tag}</span>${st.b ? `<span class="bd${st.cls ? ' ' + st.cls : ''}">${st.b}</span>` : ''}<b dir="ltr">${p.t}</b><p>${p.d}</p><span class="for">${ic('check')}${p.f}</span>
   <div class="k">${p.k.map(([n, t]) => `<span><strong>${n}</strong>${t}</span>`).join('')}</div>
   <div class="nx"><span>${st.line}</span>${ic('arrow')}</div></a>`; }).join('');

/* sticky section nav */
$('#cxSubIn').innerHTML = [['cxTop', 'layers', 'البرامج الـ 6'], ['cxPath', 'map', 'المسار الكامل'], ['cxCmp', 'chart', 'مقارنة البرامج'], ['schedule', 'calendar', 'المواعيد والحجز']]
  .map(([h, i, t]) => `<a href="#${h}">${ic(i)}${t}</a>`).join('');

/* ---------- learning path: Linux → DevOps → OpenShift | AWS → Workshop (+ CKA on the side) ---------- */
const COLS = [['lx'], ['dv', 'k8'], ['os', 'aw'], ['ws']];
const LV = { lx: 0, dv: 1, k8: 1.5, os: 2, aw: 2, ws: 3 };
const COL_T = ['الأساس', 'الديف أوبس', 'التخصص', 'الاحتراف'];
/* state of every station for a result: have | opt | start | alt | next | off */
function states(r) {
  const o = {}, s = r ? LV[r.k] : null;
  KEYS.forEach(k => {
    if (!r) o[k] = '';
    else if (k === r.k) o[k] = 'start';
    else if (r.have.includes(k)) o[k] = 'have';
    else if (k === 'k8') o[k] = 'off';
    else if (LV[k] < s) o[k] = 'opt';
    else if (LV[k] === s) o[k] = 'alt';
    else o[k] = 'next';
  });
  return o;
}
const TG = { have: 'عندك ✓', opt: 'اختياري', start: 'ابدأ هنا', alt: 'أو', next: 'بعدها', off: 'تخصص إضافي' };
function drawPath(r) {
  const st = states(r);
  $('#pth').className = 'pth' + (r ? ' has' : '');
  $('#pth').innerHTML = `<div class="pth-row">${COLS.map((ks, i) => {
    const here = ks.some(k => st[k] === 'start' && k !== 'k8') || (ks.includes('k8') && st.k8 === 'start'), done = !here && ks.some(k => st[k] === 'have');
    const node = k => { const p = P[k], s = stat(k);
      return `<a class="pn ${k === 'k8' ? 'side ' : ''}${st[k]}" href="/courses/${p.id}" style="--pc:${p.pc}">${r && st[k] && TG[st[k]] ? `<span class="tg">${TG[st[k]]}</span>` : ''}<b>${p.s}</b><span>${p.step}</span><small>${ic('calendar')}${s.short}</small></a>`; };
    const inner = ks.length === 2 && ks[1] !== 'k8' ? node(ks[0]) + '<span class="or">أو</span>' + node(ks[1]) : ks.map(node).join('');
    return `<div class="pcol${here ? ' here' : done && r ? ' done' : ''}"><span class="no">${r && done ? '✓' : i + 1}</span><span class="lbl">${COL_T[i]}</span>${inner}</div>`; }).join('')}</div>`;
  $('#pthNote').innerHTML = r
    ? `<span>ده مسارك حسب إجاباتك: ابدأ بـ <b dir="ltr">${P[r.k].s}</b>.</span><button class="btn btn-ghost" type="button" id="pthReset">${ic('refresh')}اعرض المسار الكامل</button>`
    : `<span>مش عارف تبدأ منين؟ ابعتلنا خلفيتك على واتساب ونرشّحلك الكورس المناسب.</span><a class="btn btn-red" href="${UI.wa('السلام عليكم، عايز ترشيح لأنسب كورس ليا')}" target="_blank" rel="noopener">${ic('wa')}اسألنا على واتساب</a>`;
  const rb = $('#pthReset'); if (rb) rb.onclick = () => drawPath(null);
}

drawPath(null);

/* comparison of the 3 main programs */
{
  const P3 = ['dv', 'aw', 'ws'];
  const nd = k => `<b>${stat(k).short}</b>`;
  const pr = k => { const s = stat(k); return s.price ? `<b>${egp(s.price)}</b><br><small>${esc(s.pay || '')}</small>` : '—'; };
  const rows = [
    ['مناسب لـ', 'المبتدئ اللي جاي من IT أو برمجة أو شبكات', 'اللي عايز يتخصص Cloud على AWS', 'اللي درس أدوات DevOps وعايز خبرة enterprise'],
    ['المستوى', 'من الصفر للاحتراف', 'من Associate لـ Professional', 'متقدم: مفيش أساسيات'],
    ['المحتوى', '19 مرحلة · 20 محاضرة · 20 Mentor Lab', '10 مراحل · 20 محاضرة · 20 Lab', '25 مشروع: 9 Live · 8 مسجل · 8 Case Study'],
    ['المشاريع', '6 مشاريع فاينال', 'Capstone: Global Enterprise Transformation', '25 مشروع Portfolio'],
    ['الشهادة', 'شهادة Senior بـ Verification ID', 'تجهيز لـ CLF-C02 · SAA-C03 · SAP-C02', 'Portfolio جاهز للإنترفيو'],
    ['المتطلبات', 'أساسيات برمجة وشبكات', 'خلفية IT أو برمجة أو شبكات', 'أدوات DevOps + أساسيات AWS'],
    ['السعر', ...P3.map(pr)],
    ['أقرب دفعة', ...P3.map(nd)]
  ];
  $('#cmpT').innerHTML = `<thead><tr><th></th>${P3.map(k => `<th class="pk-${k}"><small dir="ltr">${P[k].n}</small><b>${P[k].t}</b></th>`).join('')}</tr></thead>
   <tbody>${rows.map(([h, ...v]) => `<tr><th>${h}</th>${v.map(x => `<td>${x}</td>`).join('')}</tr>`).join('')}
   <tr><th></th>${P3.map(k => `<td><a class="btn btn-ghost" href="/courses/${P[k].id}">تفاصيل البرنامج</a></td>`).join('')}</tr></tbody>`;
}

/* booking section: same as the home page #schedule (shared renderer in app.js) */
UI.schedule();

/* highlight the section in view on the sticky nav */
{
  const links = [...document.querySelectorAll('#cxSubIn a')];
  const io = new IntersectionObserver(es => es.forEach(e => { if (!e.isIntersecting) return; const bar = $('#cxSubIn');
    links.forEach(a => { const on = a.getAttribute('href') === '#' + e.target.id; a.classList.toggle('on', on);
      if (on && bar.scrollWidth > bar.clientWidth) { const r = a.getBoundingClientRect(), br = bar.getBoundingClientRect(); bar.scrollBy({ left: (r.left + r.width / 2) - (br.left + br.width / 2), behavior: 'smooth' }); } }); }), { rootMargin: '-40% 0px -55% 0px' });
  ['cxTop', 'cxPath', 'cxCmp', 'schedule'].forEach(id => io.observe(document.getElementById(id)));
}
}

/* ===== course detail view ===== */
const li = a => `<ul>${a.map(x => `<li>${ic('check')}<span>${esc(x)}</span></li>`).join('')}</ul>`;
function extras(c) {
  let h = '';
  if (c.included) h += `<div class="incl sm4">${c.included.map(([n, a, e]) => `<div><b>${n}</b><span>${esc(a)}</span><small dir="ltr">${esc(e)}</small></div>`).join('')}</div>`;
  if (c.roadmap) h += `<h2 class="blockt" style="margin-top:0">الـ 10 مراحل: من Associate لـ Professional</h2><div class="rmap">${c.roadmap.map(r => `<span>${esc(r)}</span>`).join('')}</div>`;
  if (c.levels) h += `<h2 class="blockt" style="margin-top:0">3 مستويات Red Hat OpenShift</h2><div class="lvls">${c.levels.map(l => `<div><code>${esc(l.code)}</code><b>${esc(l.t)}</b><p>${esc(l.d)}</p></div>`).join('')}</div>`;
  const boxes = [[c.prereq, 'المتطلبات المسبقة · Prerequisite'], [c.audience, 'مين يحضر · Target Audience'], [c.positions, 'الوظائف المستهدفة · Target Positions'], [c.outcomes, 'هتطلع قادر على · Course Outcomes']].filter(x => x[0]);
  /* a box whose points are all English lists them left to right; its title stays right to left */
  const en = a => !a.some(x => /[؀-ۿ]/.test(x));
  if (boxes.length) h += `<div class="two" style="margin-top:${c.included || c.roadmap || c.levels ? '22px' : '0'}">${boxes.map(([a, t]) => `<div><h4>${t}</h4>${en(a) ? li(a).replace('<ul>', '<ul dir="ltr">') : li(a)}</div>`).join('')}</div>`;
  if (c.note) h += `<p class="note">${esc(c.note)}</p>`;
  return h;
}
const KINDS = { lecture: ['Live', 'l'], recorded: ['Recorded', 's'], case_study: ['Case Study', 'c'] };
/* the projects of a stage of typed projects (DevOps Workshop): its Live project(s), recorded project and case study */
const stageProjects = st => [...(st.lec || []).map(t => ['lecture', t]), ...(st.lab ? [['recorded', st.lab]] : []), ...(st.cs ? [['case_study', st.cs]] : [])];
const PK = { lecture: ['Live Lecture Project', 'var(--red)'], recorded: ['Recorded Project', '#5b6bd6'], case_study: ['Case Study Project', '#0d8a5f'] };
function curriculum(c) {
  /* each project shows its description, taken from the module (المنهج) with the same title */
  if (c.stages && c.kinds) { const about = {}; c.modules.forEach(m => { about[m[0]] = m[1]; });
    return `<div class="mods">${c.stages.map((st, i) => { const L = stageProjects(st);
      return `<details${i === 0 ? ' open' : ''}><summary><span class="n">${i + 1}</span><span class="en">${esc(st.t)}</span><span class="wk">${st.w ? esc(st.w) + ' · ' : ''}${L.length} Projects</span></summary>
       <div class="sblk">${L.map(([k, t]) => `<div class="wsp"><h5><i style="background:${PK[k][1]}"></i>${PK[k][0]}</h5><b>${esc(t)}</b>${about[t] ? `<p>${bidi(about[t])}</p>` : ''}</div>`).join('')}</div></details>`; }).join('')}</div>`; }
  if (c.stages) return `<div class="mods">${c.stages.map((st, i) => `<details${i === 0 ? ' open' : ''}><summary><span class="n">${i + 1}</span><span class="en">${esc(st.t)}</span>${st.exam ? '<span class="tg">Exam</span>' : ''}${st.self ? '<span class="tg s">Recorded</span>' : ''}<span class="wk">${esc(st.w)}</span></summary>
   <div class="sblk"><div><h5><i class="k-lec" style="background:var(--ink)"></i>${st.exam ? 'التقييم' : 'Lecture Agenda'}</h5><ul>${st.lec.map(x => `<li>${esc(x)}</li>`).join('')}</ul></div>
   ${st.hands ? `<div><h5><i class="k-lec" style="background:var(--red)"></i>Hands-on Practice</h5><ul>${st.hands.map(x => `<li>${esc(x)}</li>`).join('')}</ul></div>` : ''}
   ${st.lab ? `<div><h5><i class="k-lab"></i>Mentor Lab (Offline / Online)</h5><p>${esc(st.lab)}</p></div>` : ''}
   ${st.cs ? `<div><h5><i class="k-cs"></i>Case Study Adv. Lab (Online)</h5><p>${esc(st.cs)}</p></div>` : ''}</div></details>`).join('')}</div>`;
  const kind = i => c.kinds && KINDS[c.kinds[i]];
  const row = (m, i) => `<details${i === 0 ? ' open' : ''}><summary><span class="n">${i + 1}</span><span class="en">${esc(m[0])}</span>${kind(i) ? `<span class="tg ${kind(i)[1]}">${kind(i)[0]}</span>` : ''}</summary><p>${esc(m[1])}</p>${m[2] ? `<span class="lab"><b>Lab:</b> ${esc(m[2])}</span>` : ''}</details>`;
  if (c.phases) return c.phases.map((ph, k) => { const end = c.phases[k + 1] ? c.phases[k + 1].from : c.modules.length;
    return `<div class="phase"><b>${esc(ph.t)}</b><small>${esc(ph.sub)} · Objective: ${esc(ph.goal)}</small></div><div class="mods">${c.modules.slice(ph.from, end).map((m, i) => row(m, ph.from + i)).join('')}</div>`; }).join('');
  return `<div class="mods">${c.modules.map(row).join('')}</div>`;
}
/* certification tracks per course */
const CERTS = {
  'devops-diploma': [['verified', 'Senior Verified Certificate', 'شهادة موثقة بـ Verification ID موقعة من م. جمال محمد', 'Senior Academy']],
  'aws-pro': [['cloud', 'AWS Certified Cloud Practitioner · CLF-C02', 'Foundational', 'Amazon Web Services'], ['cloud', 'AWS Solutions Architect – Associate · SAA-C03', 'Associate', 'Amazon Web Services'], ['cloud', 'AWS Solutions Architect – Professional · SAP-C02', 'Professional', 'Amazon Web Services']],
  'rhcsa': [['shield', 'Red Hat RHCSA · EX200', 'Linux system administration', 'Red Hat']],
  'linux': [['shield', 'Red Hat RHCSA · EX200', 'Linux system administration', 'Red Hat']],
  'rhce': [['infinity', 'Red Hat RHCE · EX294', 'Ansible Automation', 'Red Hat']],
  'openshift': [['wheel', 'Red Hat OpenShift Administration · EX280', 'OpenShift Administration', 'Red Hat'], ['wheel', 'Red Hat OpenShift Automation & Integration · EX380', 'OpenShift Automation', 'Red Hat']],
  'docker': [['container', 'Docker Certified Associate · DCA', 'Containers', 'Mirantis']],
  'kubernetes': [['wheel', 'Certified Kubernetes Administrator · CKA', 'Kubernetes', 'The Linux Foundation · CNCF']],
  'terraform': [['layers', 'HashiCorp Terraform Associate', 'Infrastructure as Code', 'HashiCorp']],
  'aws': [['cloud', 'AWS Solutions Architect – Associate · SAA-C03', 'Associate', 'Amazon Web Services']],
  'azure': [['cloud', 'Azure Administrator · AZ-104', 'Administration', 'Microsoft'], ['cloud', 'Azure DevOps Engineer Expert · AZ-400', 'DevOps', 'Microsoft']],
  'cicd': [['pipeline', 'GitHub Actions Certification', 'CI/CD', 'GitHub']],
  'observability': [['chart', 'Prometheus Certified Associate · PCA', 'Monitoring', 'The Linux Foundation · CNCF']],
  'devsecops': [['lock', 'Certified Kubernetes Security Specialist · CKS', 'Kubernetes Security', 'The Linux Foundation · CNCF']]
};
const certBlock = c => { const L = CERTS[c.id]; if (!L) return '';
  return `<h2 class="blockt">مسارات الشهادات اللي بنجهزك ليها</h2><div class="ccerts-g">${L.map(([i, t, d, o]) => `<div class="cert"><span>${ic(i)}</span><div><b>${esc(t)}</b><small>${esc(d)} · ${esc(o)}</small></div></div>`).join('')}</div>`; };
/* dates, price and booking info of a course, from the schedule post */
function sched(c) {
  const L = cohorts(c.id), so = soonOf(c.id), rec = S.recorded.find(x => x.id === c.id), f = L[0] || so || {};
  return { L, so, rec, price: f.price || (rec && rec.price), pay: f.pay, off: L.some(x => x.off) || (so && so.off), seats: f.seats, by: f.by, mode: f.mode };
}
function schedBlock(c, s) {
  if (s.L.length) return `<div class="dco-l">${s.L.map(co => { const [y, m, d] = co.d.split('-');
    return `<div class="dco"><div class="d"><b>${+d}</b><small>${MO[m - 1]} ${y}</small></div><div><div class="t"><span class="cy" dir="ltr">Cycle ${esc(co.cyc)}</span><span class="st${co.live ? ' go' : ''}">${co.live ? 'بدأت · الاشتراك متاح' : 'متاح للحجز'}</span></div><p><b>${esc(co.day)} · ${esc(co.time)}</b></p><p>${esc(co.mode)} · ${esc(co.by)}${co.seats ? ' · ' + esc(co.seats) : ''}</p></div></div>`; }).join('')}</div>`;
  const msg = s.so ? [`جاري تجهيز مواعيد Cycle ${esc(s.so.cyc)}`, 'أو اشتري تسجيلات جروب سابق بخصم ' + DR + '%. ابعتلنا ونبلغك أول ما الحجز يفتح.'] : !c.starts.length ? ['مواعيد الدفعة الجاية بتتعلن على صفحتنا', 'ابعتلنا على واتساب ونبلغك أول ما الحجز يفتح.'] : null;
  if (msg) return `<div class="proj" style="background:var(--soft);color:var(--ink);align-items:center">${ic('calendar')}<div><b style="font-size:17px">${msg[0]}</b><p style="color:var(--mut)">${msg[1]}</p></div><a class="btn wa-btn sm" href="${C.wa}" target="_blank" rel="noopener" style="margin-inline-start:auto">${ic('wa')}واتساب</a></div>`;
  return `<div class="scroll"><table class="cohorts"><thead><tr><th>البداية</th><th>الأيام</th><th>الوقت</th><th>النظام</th></tr></thead>
     <tbody>${c.starts.map(d => `<tr><td><b>${fmtDate(d, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}</b></td><td>${esc(c.days)}</td><td dir="ltr" style="text-align:right">${esc(c.time)}</td><td dir="ltr" style="text-align:right">${esc(c.mode)}</td></tr>`).join('')}</tbody></table></div>`;
}
/* ===== course page helpers ===== */
const weeksT = n => `${n} ${n >= 3 && n <= 10 ? 'أسابيع' : 'أسبوع'}`;
/* keeps English runs inside Arabic text in the right order (each run is isolated) */
const bidi = s => String(s).split(/((?:--)?[A-Za-z][A-Za-z0-9.\/+#&:_'-]*(?:\s+[A-Za-z0-9(][A-Za-z0-9.\/+#&:_'()-]*)*)/).map((p, i) => i % 2 ? `<bdi>${esc(p)}</bdi>` : esc(p)).join('');
const daysTo = d => Math.ceil((Date.parse(d) - Date.parse(UI.today())) / 864e5);
/* testimonials / stories / running groups that belong to a course */
const RV = { 'devops-diploma': ['DevOps Diploma', 'DevOps Engineer Diploma'], 'aws-pro': ['AWS SAA'], 'kubernetes': ['Kubernetes CKA'], 'rhcsa': ['Linux & Bash'], 'linux': ['Linux & Bash'], 'observability': ['Observability'], 'azure': ['Azure'] };
const RUN = { 'devops-diploma': 'DevOps Engineer ·', 'devops-workshop': 'DevOps Workshop', 'aws-pro': 'AWS Cloud', 'rhcsa': 'Linux System Admin' };
const go = id => { const el = document.getElementById(id); if (!el) return; el.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }); };
/* intro = the course's id when v is its watched intro video: how long it plays is measured (UI.watchIntro) */
function playVideo(v, intro) {
  if (!v.url) { toast('الفيديو ده هينزل قريب'); return; }
  const m = UI.modal(`<h3 style="font-size:20px;font-weight:800;padding-inline-end:40px">${bidi(v.t)}</h3>${UI.videoPlayer(v.url, v.t, v.img, true, !!intro)}`);
  m.querySelector('.modal-box').classList.add('wide');
  if (intro) UI.watchIntro(m, intro, v.url);
  UI.track('video_play', { label: v.t });
}
/* the course's intro video, offered in a popup when its page opens: it waits for the viewer to press play
   (no autoplay) and plays with sound; X, a click outside or Esc closes it, and leaving the course page does too */
function introPopup(c, url, signal) {
  const t = 'الفيديو التعريفي: ' + c.title;
  const m = UI.modal(`<h3 style="font-size:22px;font-weight:900;padding-inline-end:44px">الفيديو التعريفي للكورس</h3><p style="color:var(--gray);margin-top:2px;padding-inline-end:44px">${bidi(c.title)}</p>${UI.videoPlayer(url, t, '', false, !!c.page.watch)}`);
  m.querySelector('.modal-box').classList.add('wide');
  if (c.page.watch) UI.watchIntro(m, c.id, url);
  const vid = m.querySelector('video');
  if (vid) vid.addEventListener('play', () => UI.track('video_play', { label: t + ' · popup' }), { once: true });
  signal.addEventListener('abort', () => m.remove());
  UI.track('intro_popup', { label: c.id });
}

let detailAC, detailIO;
function detail(c) {
  /* a new course page: drop the listeners and observer of the previous one */
  if (detailAC) detailAC.abort(); detailAC = new AbortController(); if (detailIO) detailIO.disconnect();
  const sig = { signal: detailAC.signal };
  const P = c.page || {}, lead = D.trainers[0], s = sched(c);
  /* Meta: who looked at which course (retargeting audiences per course) */
  UI.meta('ViewContent', { content_ids: [c.id], content_type: 'product', content_name: c.en, value: s.price || undefined, currency: s.price ? 'EGP' : undefined });
  const pdfA = (cls, label, dl) => P.pdf ? `<a class="${cls}" href="${esc(P.pdf)}" target="_blank" rel="noopener"${dl ? ' download' : ''} data-track="${dl ? 'syllabus_pdf_download' : 'syllabus_pdf'}" data-label="${esc(label)}">${ic(dl ? 'download' : 'file')}<span>${label}</span></a>` : '';
  const other = s.by && !s.by.includes('جمال');
  const up = s.L.filter(x => !x.live), started = s.L.filter(x => x.live), nx = up[0];
  const recP = s.rec ? s.rec.price : 0;
  const st = { mode: 'live', ret: false, cyc: '' };
  const cost = () => { const base = st.mode === 'rec' ? recP : s.price; return { base, now: base && (st.mode === 'rec' || st.ret) ? base * (100 - (st.mode === 'rec' ? DR : DS)) / 100 : base }; };
  const payLine = n => { const m = (s.pay || '').match(/(\d+)%[^+]*\+\s*(\d+)%(.*)$/); return m ? `${egp(n * m[1] / 100)} دلوقتي + ${egp(n * m[2] / 100)}${m[3].split('·')[0]}` : (s.pay || ''); };
  const msg = () => `السلام عليكم، عايز أحجز ${c.title}${st.mode === 'rec' ? ' · التسجيلات (خصم ' + DR + '%)' : st.cyc ? ' · ' + st.cyc : ''}${st.ret ? ' · ده تاني كورس ليا في Senior' : ''}`;
  const head = (id, t, sub) => `<h2 class="blockt" id="${id}">${t}</h2>${sub ? `<p class="blocks">${sub}</p>` : ''}`;
  const nav = [];
  const sec = (id, label, html) => { if (!html) return ''; if (label) nav.push([id, label]); return `<section class="csec" id="${id}">${html}</section>`; };

  /* --- hero --- */
  const len = c.weeks ? weeksT(c.weeks) : c.lectures ? c.lectures + ' محاضرة' : c.hours ? c.hours + ' ساعة' : '—';
  const nextLine = nx ? `<small>أقرب دفعة</small><b>Cycle ${esc(nx.cyc)} · ${longD(nx.d)}</b><span>${daysTo(nx.d) > 0 ? `باقي ${daysTo(nx.d)} يوم على البداية` : 'بتبدأ النهارده'}${nx.seats ? ' · ' + esc(nx.seats) : ''}</span>`
    : started.length ? `<small>الدفعة الحالية</small><b>Cycle ${esc(started[0].cyc)} بدأت · الاشتراك متاح</b><span>${esc(started[0].day)} · ${esc(started[0].time)}</span>`
    : s.so ? `<small>الدفعة الجاية</small><b>جاري تجهيز Cycle ${esc(s.so.cyc)}</b><span>والتسجيلات متاحة دلوقتي</span>` : `<small>الدفعة الجاية</small><b>اسأل عن أقرب ميعاد</b><span>ابعتلنا ونبلغك أول ما الحجز يفتح</span>`;
  const hero = `<section class="phero band"><div class="wrap">
   <div class="crumbs"><a href="/">الرئيسية</a>/<a href="/courses">الكورسات</a>/<span>${esc(c.en)}</span></div>
   <span class="chip">${esc(D.cats[c.cat])}</span>
   <h1 style="margin-top:12px">${esc(c.title)}</h1>
   <p>${bidi(c.desc)}</p>
   <div class="facts"><div><small>المدة</small><b>${len}</b></div><div><small>${c.lectures ? 'المحاضرات' : 'الساعات'}</small><b>${c.lectures ? c.lectures + ' محاضرة' : c.hours ? c.hours + ' ساعة' : esc(c.cert.split('·')[0])}</b></div><div><small>المستوى</small><b>${esc(c.level)}</b></div><div><small>النظام</small><b${s.mode ? '' : ' dir="ltr"'}>${esc(s.mode || c.mode)}</b></div></div>
   <div class="chero">
    ${s.price ? `<div class="chero-p"><small>السعر</small><b class="js-price"></b><s class="js-old"></s><span class="js-pay"></span></div>` : ''}
    <div class="chero-n">${nextLine}</div>
    <div class="chero-a"><button class="btn btn-red" type="button" data-go="book" data-track="book_click" data-label="hero">${ic('calendar')}احجز مكانك</button>${P.intro ? `<button class="btn btn-ghost" type="button" data-intro>${ic('play')}الفيديو التعريفي</button>` : ''}${pdfA('btn btn-ghost', 'المنهج PDF')}</div>
   </div>
  </div></section>`;

  /* --- overview: outcomes, what's included, prerequisites, jobs --- */
  const over = (P.outcomes ? `${head('h-out', 'هتطلع قادر تعمل على إيه؟')}<ul class="outc">${P.outcomes.map(o => `<li>${ic('check')}<span>${bidi(o)}</span></li>`).join('')}</ul>` : '')
    + (c.included || c.roadmap || c.levels || c.prereq || c.audience || c.positions || c.outcomes ? `<div style="margin-top:${P.outcomes ? '28px' : '0'}">${extras(c)}</div>` : '')
    + (P.positions ? `<div class="cjobs"><h4>${ic('briefcase')}الوظايف اللي الدبلومة بتأهلك ليها</h4><div class="tools">${P.positions.map(p => `<span>${esc(p)}</span>`).join('')}</div>${P.salary ? `<p class="csal">${ic('card')}<span><b>رينج المرتبات:</b> ${bidi(P.salary)}</span></p>` : ''}<a class="clink" href="/jobs">شوف الوظايف المتاحة دلوقتي ${ic('arrow')}</a></div>` : '');

  /* --- videos --- */
  const vids = P.videos ? `${head('h-vid', 'شوف بنفسك', 'فيديوهات قصيرة عن الدبلومة ونظام المتابعة والإنترفيو.')}<div class="cvids">${P.videos.map((v, i) => `<button type="button" class="cvid" data-video="${i}"><span class="cvid-i"><img src="${esc(v.img)}" alt="" loading="lazy"><span class="cvid-p">${ic('play')}</span>${v.url ? '' : '<em>قريبًا</em>'}</span><b>${bidi(v.t)}</b><small>${bidi(v.d)}</small></button>`).join('')}</div>` : '';

  /* --- instructor + Dual Mentorship --- */
  const G = D.gamal || {};
  const mentorHead = `<div class="cment-h"><span>${ic('award')}</span><div><h2 id="h-mentor">المحاضر</h2><p>مين هيشرحلك ${c.weeks ? 'الدبلومة' : 'الكورس'} ويتابعك من أول محاضرة لآخرها</p></div></div>`;
  const mentor = `<div class="cment">${mentorHead}` + (other ? `<div class="proj" style="background:var(--soft);color:var(--ink);align-items:center"><span class="av">${esc(s.by.replace('م. ', '').charAt(0))}</span><div><b style="font-size:18px">${esc(s.by)}</b><p style="color:var(--mut)">محاضر ${esc(c.title)}</p></div></div>`
    : `<div class="ctr"><img src="${lead.img}" alt="${esc(lead.name)}" loading="lazy"><div><b>${esc(lead.name)}</b><p dir="ltr">${esc(G.title || lead.role)}</p><span>${esc(G.years || '+14')} سنة خبرة · أول مصري يحقق 100% في RHCSA</span></div></div>
      ${G.creds ? `<div class="ccred">${G.creds.map(([i, t, d]) => `<div>${ic(i)}<b>${esc(t)}</b><small>${esc(d)}</small></div>`).join('')}</div>` : ''}`) + `</div>`
    + (P.mentorship ? `<div class="cdual"><h4>${ic('group')}<span>نظام الـ <bdi>Dual Mentorship</bdi>: مش لوحدك في أي خطوة</span></h4><div>${P.mentorship.map(([i, t, d]) => `<div><span>${ic(i)}</span><b>${esc(t)}</b><p>${bidi(d)}</p></div>`).join('')}</div></div>` : '');

  /* --- curriculum: summary, timeline, a typical week, stages --- */
  const exams = c.stages ? c.stages.filter(x => x.exam).length : 0, self = c.stages ? c.stages.filter(x => x.self || /Self-Paced/.test(x.w)).length : 0;
  /* stages of typed projects (DevOps Workshop): count the projects of the stages by kind */
  const staged = !!(c.stages && c.kinds), sp = staged ? c.stages.flatMap(stageProjects) : [], nKind = k => sp.filter(x => x[0] === k).length;
  const sum = staged ? [[c.stages.length, 'مراحل'], [sp.length, 'مشروع'], [nKind('lecture'), 'مشروع Live'], [nKind('recorded'), 'مشروع مسجل'], [nKind('case_study'), 'Case Study']].filter(x => x[0])
    : c.stages ? [[c.stages.length, 'مرحلة'], [c.weeks, 'أسبوع'], [c.lectures, 'محاضرة'], [exams, 'امتحان'], [self, 'موضوع مسجل']].filter(x => x[0]) : null;
  const week = P.week ? `<h3 class="blockh">شكل أسبوعك في الدبلومة</h3><div class="cweek">${P.week.map(([i, t, d], k) => `<div><span class="cw-n">${k + 1}</span>${ic(i)}<b>${esc(t)}</b><p>${bidi(d)}</p></div>`).join('')}</div>` : '';
  const nProj = c.projects ? c.projects.length : 0;
  const pdfDesc = `كل ${c.weeks ? 'أسبوع' : 'محاضرة'} بالتفصيل: المحاضرة واللاب${c.stages && c.stages.some(x => x.cs) ? ' والـ <bdi>Case Study</bdi>' : ''}${nProj ? `، وتفاصيل ${nProj === 1 ? 'المشروع النهائي' : `الـ ${nProj} مشاريع النهائية`}` : ''}.`;
  const pdfBox = P.pdf ?`<div class="cpdf"><span class="cpdf-i">${ic('file')}</span><div class="cpdf-t"><b>المنهج كامل <bdi>PDF</bdi></b><p>${pdfDesc}</p>${P.pdfSize ? `<div class="cpdf-m">${P.pdfSize.split('·').map(x => `<span>${bidi(x.trim())}</span>`).join('')}</div>` : ''}</div><div class="cpdf-a">${pdfA('btn btn-red sm', 'افتح المنهج')}${pdfA('btn btn-ghost sm', 'حمّله', true)}</div></div>` : '';
  const stagesW = n => n >= 3 && n <= 10 ? 'مراحل' : 'مرحلة';
  const currT = staged ? `الـ ${sp.length} مشروع على ${c.stages.length} ${stagesW(c.stages.length)}` : c.stages ? `الـ ${c.stages.length} ${stagesW(c.stages.length)} بالتفصيل` : c.id === 'devops-workshop' ? 'الـ 25 مشروع بالتفصيل' : 'المنهج';
  const currH = staged ? `المنهج: ${sp.length} مشروع في ${c.stages.length} ${stagesW(c.stages.length)}` : !c.stages ? currT : c.weeks ? `المنهج: ${weeksT(c.weeks)} من الصفر للإنترفيو` : `المنهج: ${c.stages.length} ${c.stages.length >= 3 && c.stages.length <= 10 ? 'مراحل' : 'مرحلة'}${c.lectures ? ` و ${c.lectures} محاضرة` : ''}`;
  const curr = `${head('h-curr', currH)}
    ${sum ? `<div class="csum">${sum.map(([n, t]) => `<span><b>${n}</b>${t}</span>`).join('')}</div>` : ''}
    ${pdfBox}${week}
    ${c.stages ? `<div class="cmods-h"><h3 class="blockh" style="margin:0">${currT}</h3><div class="cmods-a">${pdfA('btn btn-ghost sm', 'المنهج PDF')}<button type="button" class="btn btn-ghost sm" id="modsAll">${ic('layers')}افتح كل المراحل</button></div></div>` : ''}
    ${curriculum(c)}
    ${P.verifyId ? '' : certBlock(c)}
    <h3 class="blockh">الأدوات اللي هتشتغل عليها</h3><div class="tools">${c.tools.map(t => `<span>${esc(t)}</span>`).join('')}</div>`;

  /* --- projects --- */
  /* one project (e.g. the AWS capstone): a full-width feature card that also carries the capstone write-up;
     several projects (DevOps) keep the grid + the summary box below it */
  const solo = nProj === 1 ? c.projects[0] : null;
  /* the heading and its line can be set per course in the dashboard; {n} is the number of projects */
  const projHead = head('h-proj',
    c.projectsTitle ? bidi(c.projectsTitle.replace(/\{n\}/g, nProj)) : (solo ? 'المشروع النهائي' : `الـ ${nProj} مشاريع الكبرى`),
    c.projectsSub ? bidi(c.projectsSub) : (solo ? 'بتسلّمه على GitHub، وبيبقى جزء من الـ Portfolio بتاعك.' : 'كل مشروع بتسلّمه على GitHub، وبيبقى جزء من الـ Portfolio بتاعك.'));
  const proj = solo ? `${projHead}<article class="pjx">
      <div class="pjx-h"><span class="pji">${ic(solo.ic || 'rocket')}</span><h4 dir="ltr">${esc(solo.t)}</h4></div>
      <p>${bidi(c.project || solo.d)}</p>
      <div class="pjt">${solo.tools.map(t => `<span>${esc(t)}</span>`).join('')}</div>
    </article>`
    + (P.gradProjects && P.gradProjects.length ? `<h3 class="blockh">مشاريع من خريجينا</h3><div class="cgp">${P.gradProjects.map(g => `<a href="${esc(g.url)}" target="_blank" rel="noopener">${g.img ? `<img src="${esc(g.img)}" alt="" loading="lazy">` : ''}<b dir="ltr">${esc(g.t)}</b><small>${esc(g.name)} · GitHub ${ic('arrow')}</small></a>`).join('')}</div>` : '')
  /* a course with no projects or graduates' projects has no projects section
     (the dark graduation-project card under them was taken off every course page) */
  : !(c.projects || (P.gradProjects && P.gradProjects.length)) ? ''
  : (c.projects ? `${projHead}<div class="projs in c2">${c.projects.map((p, i) => `<article class="pj${i === c.projects.length - 1 ? ' special' : ''}"><span class="pjn">${String(i + 1).padStart(2, '0')}</span><span class="pji">${ic(p.ic)}</span><small>${esc(p.type)}</small><h4 dir="ltr">${esc(p.t)}</h4><p>${bidi(p.d)}</p><div class="pjt">${p.tools.map(t => `<span>${esc(t)}</span>`).join('')}</div></article>`).join('')}</div>` : head('h-proj', 'مشروع التخرج'))
    + (P.gradProjects && P.gradProjects.length ? `<h3 class="blockh">مشاريع من خريجينا</h3><div class="cgp">${P.gradProjects.map(g => `<a href="${esc(g.url)}" target="_blank" rel="noopener">${g.img ? `<img src="${esc(g.img)}" alt="" loading="lazy">` : ''}<b dir="ltr">${esc(g.t)}</b><small>${esc(g.name)} · GitHub ${ic('arrow')}</small></a>`).join('')}</div>` : '');

  /* --- reviews, success stories, companies --- */
  const tr = RV[c.id] || [], mine = x => x.course ? x.course === c.id : tr.includes(x.track);
  const T = D.testimonials.filter(mine), SS = D.stories.filter(mine);
  const rev = T.length || SS.length ? `${head('h-rev', 'خريجين الدبلومة بيقولوا إيه', 'آراء من طلاب خلصوا البرنامج، وأماكن شغلهم دلوقتي.')}
    ${T.length ? `<div class="crev">${T.map(UI.tCard).join('')}</div>` : ''}
    <a class="clink" href="/testimonials">كل آراء الطلاب ${ic('arrow')}</a>
    ${SS.length ? `<h3 class="blockh">خريجينا اشتغلوا فين</h3><div class="sgrid crev-s">${SS.map(UI.storyCard).join('')}</div>` : ''}
    ${c.id === 'devops-diploma' && D.hireCos ? `<div class="chire"><small>شركات اشتغل فيها خريجينا</small><div>${D.hireCos.map(n => `<span dir="ltr">${esc(n)}</span>`).join('')}</div></div>` : ''}` : '';

  /* --- groups: running now + upcoming open for booking --- */
  const runN = [...new Set([...(RUN[c.id] ? S.running.filter(r => r.startsWith(RUN[c.id])).map(r => r.replace(/^.*·\s*/, '')) : []),
    ...(S.run || []).filter(r => r.id === c.id).map(r => `Cycle ${r.cyc}`)])];
  const gCard = co => { const [y, m, d] = co.d.split('-'); return `<div class="dco"><div class="d"><b>${+d}</b><small>${MO[m - 1]} ${y}</small></div><div><div class="t"><span class="cy" dir="ltr">Cycle ${esc(co.cyc)}</span><span class="st${co.live ? ' go' : ''}">${co.live ? 'بدأت · الاشتراك متاح' : 'متاح للحجز'}</span>${!co.live && daysTo(co.d) > 0 ? `<span class="cdays">باقي ${daysTo(co.d)} يوم</span>` : ''}</div><p><b>${esc(co.day)} · ${esc(co.time)}</b></p><p>${esc(co.mode)} · ${esc(co.by)}${co.seats ? ' · ' + esc(co.seats) : ''}</p></div><button type="button" class="btn btn-red sm" data-cyc="${esc(co.cyc)}" data-track="book_click" data-label="Cycle ${esc(co.cyc)}">احجز في الدفعة دي</button></div>`; };
  const groups = `${head('h-groups', 'الجروبات اللى شغالة دلوقتي واللى جاية', 'اختار الدفعة اللي مواعيدها تناسبك، أو ابدأ فورًا بالتسجيلات.')}
    ${runN.length || started.length ? `<div class="crun"><h4><i></i>شغالة دلوقتي</h4><div>${runN.map(r => `<span dir="ltr">${esc(r.replace(/^.*·\s*/, ''))}</span>`).join('')}</div>${started.length ? `<p>الاشتراك لسه متاح في ${started.map(x => `<bdi>Cycle ${esc(x.cyc)}</bdi>`).join(' و ')}، والمحاضرات اللي فاتت متسجلة.</p>` : ''}</div>` : ''}
    <h3 class="blockh">الجروبات اللى جاية · متاحة للحجز</h3>
    ${up.length || started.length ? `<div class="dco-l">${up.concat(started).map(gCard).join('')}</div>` : schedBlock(c, s)}`;

  /* --- pricing: live or recorded, returning-student discount --- */
  const co0 = nx || started[0] || {};
  const liveInc = ['محاضرات لايف + Hands-on', 'Mentor Labs مباشرة'].concat(co0.perks || [], P.recorded && P.recorded.inc ? ['الإنترفيو النهائي', 'الشهادة الموثقة'] : []);
  const price = s.price ? `${head('h-price', 'اختار طريقة اشتراكك', 'السعر شامل كل حاجة في البرنامج، ومفيش أي مصاريف مخفية.')}
    <div class="popt">
     <button type="button" class="po on" data-opt="live"><span class="po-b">الأكتر حجزًا</span><b>${ic('users')}لايف مع الدفعة</b><small>${nx ? `Cycle ${esc(nx.cyc)} · ${longD(nx.d)}` : started.length ? `Cycle ${esc(started[0].cyc)} · الاشتراك متاح` : 'مع أقرب دفعة'}</small><ul>${liveInc.map(x => `<li>${ic('check')}<span>${bidi(x)}</span></li>`).join('')}</ul><strong>${egp(s.price)}</strong><em>${esc(payLine(s.price))}</em></button>
     ${recP ? `<button type="button" class="po" data-opt="rec"><span class="po-b g">خصم ${DR}%</span><b>${ic('play')}تسجيلات دفعة سابقة</b><small>ابدأ النهارده وذاكر على راحتك</small><ul>${(P.recorded && P.recorded.inc || ['تسجيلات المحاضرات واللابات كاملة']).map(x => `<li>${ic('check')}<span>${bidi(x)}</span></li>`).join('')}</ul><strong><s>${egp(recP)}</s> ${egp(recP * .8)}</strong><em>وصول فوري للمحتوى كله</em></button>` : ''}
    </div>
    <label class="pret"><input type="checkbox" class="js-ret"><span><b>ده تاني كورس ليا في Senior · خصم ${DS}%</b><small>هنطلب منك في فورم الحجز الاسم ورقم الموبايل اللي سجلت بيهم قبل كده، وفريق القبول بيتأكد. الخصم ده مش بيتجمع مع خصم التسجيلات.</small></span></label>
    <div class="ptot">
     <div class="ptot-r"><span>السعر النهائي</span><span><s class="js-old"></s><b class="js-price"></b></span></div>
     <p class="js-pay"></p>
     ${P.gift ? `<p class="pgift">${ic('award')}<span>${bidi(P.gift)}</span></p>` : ''}
     ${P.recorded && P.recorded.upgrade ? `<p class="pup js-up" hidden>${ic('refresh')}<span>${bidi(P.recorded.upgrade)}</span></p>` : ''}
     <div class="ptot-a"><button type="button" class="btn btn-red" data-go="book" data-track="book_click" data-label="pricing">احجز مكانك</button><a class="btn wa-btn js-wa" target="_blank" rel="noopener">${ic('wa')}احجز على واتساب برسالة جاهزة</a></div>
    </div>
    ${P.company ? `<a class="pco" target="_blank" rel="noopener" href="${UI.wa('السلام عليكم، عايز عرض سعر لـ ' + c.title + ' لشركتي')}" data-track="company_quote">${ic('building')}<span>${bidi(P.company)}</span><b>اطلب عرض سعر ${ic('arrow')}</b></a>` : ''}` : '';

  /* --- certificate + verification demo, bonuses --- */
  let qr = '', x = 20261;
  for (let r = 0; r < 49; r++) { x = x * 16807 % 2147483647; const row = r / 7 | 0, col = r % 7, eye = (row < 2 && col < 2) || (row < 2 && col > 4) || (row > 4 && col < 2); qr += `<i${eye || x % 3 ? ' class="on"' : ''}></i>`; }
  const cert = (P.verifyId ? `${head('h-cert', 'الشهادة الموثقة (Verification ID)', 'شهادة موقعة من م. جمال محمد برقم تحقق فريد. جرّب بنفسك إزاي الشركة بتتحقق منها.')}
    <div class="vfx-grid ccert">
     <div class="vfx-cert" aria-hidden="true"><div class="vfx-paper"><img class="vfx-logo" src="/assets/senior-logo-transparent.png" alt=""><small class="vfx-k" dir="ltr">CERTIFICATE OF COMPLETION</small><span class="vfx-to" dir="ltr">This is to certify that</span><b class="vfx-name">اسم المتدرب</b><span class="vfx-to" dir="ltr">has successfully completed</span><b class="vfx-prog" dir="ltr">${esc(c.en)}</b><div class="vfx-foot" dir="ltr"><div class="vfx-sig"><em>Gamal Mohammad</em><span>Eng. Gamal Mohammad · Lead Instructor</span></div><span class="vfx-seal">${ic('verified')}</span><div class="vfx-qr">${qr}</div></div><code class="vfx-id" dir="ltr">Verification ID · <b>${esc(P.verifyId)}</b></code></div></div>
     <form class="vfx-portal cver" id="cver"><div class="vfx-bar" dir="ltr"><span class="awx-dots"><i></i><i></i><i></i></span><code>senior.academy/verify</code><span class="vfx-lock">${ic('lock')}</span></div>
      <div class="vfx-body"><label class="vfx-lbl" for="verId">اكتب رقم التحقق من الشهادة</label>
       <div class="cver-in"><input id="verId" dir="ltr" placeholder="${esc(P.verifyId)}" autocomplete="off"><button class="btn btn-red sm" type="submit">تحقق</button></div>
       <button type="button" class="cver-try" id="verTry">جرّب بالرقم اللي على الشهادة</button>
       <div id="verOut" aria-live="polite"></div>
       <p class="vfx-note">تجربة توضيحية: بوابة التحقق الحقيقية لسه بتتجهز.</p></div></form>
    </div>
    <ol class="vlist in">${D.verify.map(([i, t, d]) => `<li><span>${ic(i)}</span><div><b>${esc(t)}</b><p>${bidi(d)}</p></div></li>`).join('')}</ol>` : '')
    + (c.bonuses ? `<div class="bonus"><h4>${ic('award')}${c.id === 'devops-diploma' ? 'مع الدبلومة كمان' : 'مميزات إضافية'}</h4><ul>${c.bonuses.map(b => `<li>${ic('check')}<span>${bidi(b)}</span></li>`).join('')}</ul></div>` : '');

  /* --- after graduation + next step --- */
  const after = (P.after ? `${head('h-after', 'بعد ما تخلص: إحنا لسه معاك', 'الدبلومة مش بتخلص عند الشهادة.')}<div class="cafter">${P.after.map(([i, t, d]) => `<div><span>${ic(i)}</span><b>${bidi(t)}</b><p>${bidi(d)}</p></div>`).join('')}</div>` : '')
    + (P.next ? `<h3 class="blockh">الخطوة الجاية بعد الدبلومة</h3><div class="cnext">${P.next.map(([id, d]) => { const n = byId(id); return n ? `<a href="/courses/${id}"><b dir="ltr">${esc(n.en.split(' · ')[0])}</b><small>${esc(d)}</small>${ic('arrow')}</a>` : ''; }).join('')}</div>` : '');

  /* --- FAQ, leads (the laptop specs are answered in the FAQ, not in a section of their own) --- */
  const faq = P.faq ? `${head('h-faq', 'أسئلة بتتسأل كتير')}<div class="mods cfaq">${P.faq.map(([q, a]) => `<details><summary>${bidi(q)}</summary><p>${bidi(a)}</p></details>`).join('')}</div>` : '';
  const leads = `${head('h-lead', 'مش جاهز تحجز النهارده؟')}<div class="clead">
    <form class="form clead-f" id="leadPdf"><h4>${ic('book')}<span>ابعتلي المنهج <bdi>PDF</bdi></span></h4><p>هنبعتلك المنهج كامل على واتساب تذاكره على راحتك.${P.pdf ? ` أو <a class="cp-wa" href="${esc(P.pdf)}" target="_blank" rel="noopener" data-track="syllabus_pdf" data-label="lead">افتحه دلوقتي</a>` : ''}</p><div class="field"><label for="lp-n">الاسم <i>*</i></label><input id="lp-n" name="name" required autocomplete="name"></div><div class="field"><label for="lp-p">رقم الموبايل / واتساب <i>*</i></label><input id="lp-p" name="phone" type="tel" required dir="ltr" placeholder="01x xxxx xxxx"></div><div class="field"><label for="lp-ed">الدراسة <i>*</i></label><input id="lp-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div><div class="field"><label for="lp-jb">الوظيفة الحالية <i>*</i></label><input id="lp-jb" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div><button class="btn btn-red" type="submit">ابعتلي المنهج</button></form>
    <form class="form clead-f" id="leadCall"><h4>${ic('phone')}مكالمة 15 دقيقة مع فريق القبول</h4><p>محتار تبدأ منين؟ هنكلمك ونرشّحلك المسار المناسب لخلفيتك.</p><div class="field"><label for="lc-n">الاسم <i>*</i></label><input id="lc-n" name="name" required autocomplete="name"></div><div class="field"><label for="lc-p">رقم الموبايل <i>*</i></label><input id="lc-p" name="phone" type="tel" required dir="ltr" placeholder="01x xxxx xxxx"></div><div class="field"><label for="lc-ed">الدراسة <i>*</i></label><input id="lc-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div><div class="field"><label for="lc-jb">الوظيفة الحالية <i>*</i></label><input id="lc-jb" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div><div class="field"><label for="lc-t">أنسب وقت</label><select id="lc-t" name="time"><option>الصبح</option><option>بعد الضهر</option><option>بالليل</option></select></div><button class="btn btn-ghost" type="submit">احجز المكالمة</button></form>
   </div><p class="formnote">بياناتك بتوصل لفريق القبول في Senior بس.</p>`;

  /* --- booking form (sticky panel) --- */
  const opts = up.map(co => `<option value="Cycle ${esc(co.cyc)}">Cycle ${esc(co.cyc)} · ${longD(co.d)}</option>`).concat(started.map(co => `<option value="Cycle ${esc(co.cyc)}">Cycle ${esc(co.cyc)} · ${longD(co.d)} (بدأت)</option>`));
  if (!opts.length) opts.push(...(c.starts.length && !s.so ? c.starts.map(d => `<option>${fmtDate(d, { weekday: 'long', day: 'numeric', month: 'long' })}</option>`) : ['<option>أقرب دفعة متاحة</option>']));
  const panel = `<aside class="panel sticky cpanel"><form class="form" id="enroll">
     <h3>احجز مكانك</h3>
     ${s.price ? `<div class="cp-pr"><b class="js-price"></b><s class="js-old"></s><small class="js-pay"></small></div>` : ''}
     <p class="cp-st">${ic('calendar')}<span>${nx ? `Cycle ${esc(nx.cyc)} بتبدأ ${fmtDate(nx.d, { day: 'numeric', month: 'long' })} · <b>باقي ${daysTo(nx.d)} يوم</b>` : started.length ? `Cycle ${esc(started[0].cyc)} بدأت · الاشتراك متاح` : 'ابعتلنا ونبلغك بأقرب دفعة'} · ${s.seats ? `العدد محدود: ${esc(s.seats)}` : 'الأماكن محدودة'}</span></p>
     <div class="field"><label for="e-name">الاسم <i>*</i></label><input id="e-name" name="name" required autocomplete="name"></div>
     <div class="field"><label for="e-phone">رقم الموبايل / واتساب <i>*</i></label><input id="e-phone" name="phone" type="tel" required dir="ltr" placeholder="01x xxxx xxxx"></div>
     <div class="field"><label for="e-ed">الدراسة <i>*</i></label><input id="e-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div>
     <div class="field"><label for="e-jb">الوظيفة الحالية <i>*</i></label><input id="e-jb" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div>
     ${recP && s.price ? `<div class="field"><label for="e-mode">طريقة الاشتراك</label><select id="e-mode" name="mode"><option value="live">لايف مع الدفعة</option><option value="rec">التسجيلات (خصم ${DR}%)</option></select></div>` : ''}
     <div class="field js-cyc"><label for="e-cohort">الدفعة</label><select id="e-cohort" name="cohort">${opts.join('')}</select></div>
     ${s.price ? `<label class="cp-ret"><input type="checkbox" class="js-ret" name="returning"><span>ده تاني كورس ليا في Senior (خصم ${DS}%)</span></label>
     <fieldset class="cp-old" hidden><legend>بياناتك في الكورس اللي فات</legend>
      <div class="field"><label for="e-oname">الاسم اللي سجلت بيه <i>*</i></label><input id="e-oname" name="old_name"></div>
      <div class="field"><label for="e-ophone">رقم الموبايل اللي سجلت بيه <i>*</i></label><input id="e-ophone" name="old_phone" type="tel" dir="ltr" placeholder="01x xxxx xxxx"></div></fieldset>` : ''}
     <button class="btn btn-red" type="submit" style="justify-content:center">احجز مكاني</button>
     <a class="cp-wa js-wa" target="_blank" rel="noopener">${ic('wa')}أو احجز على واتساب برسالة جاهزة</a>
     <p class="formnote">فريق القبول هيكلمك خلال يوم عمل.</p>
    </form></aside>`;

  /* --- final CTA + mobile bar --- */
  const end = `<section class="band dark cend"><div class="wrap">
    <div><span class="chip">${esc(c.en)}</span><h2>جاهز تبدأ؟ ${nx ? `أقرب دفعة ${longD(nx.d)}` : 'الحجز مفتوح'}</h2><p>${ic('phone')}<a href="tel:${C.mobileIntl}" dir="ltr">${C.mobile}</a> · <a href="tel:${C.officeIntl}" dir="ltr">${C.office}</a></p><p>${ic('pin')}${esc(C.branch)}: ${esc(C.address)}</p></div>
    <div class="cend-a"><button class="btn btn-red" type="button" data-go="book" data-track="book_click" data-label="final">احجز مكانك</button><a class="btn wa-btn js-wa" target="_blank" rel="noopener">${ic('wa')}كلمنا على واتساب</a></div>
   </div></section>`;
  const bar = `<div class="cbar">${s.price ? `<div><small>السعر</small><b class="js-price"></b></div>` : `<div><small>${esc(c.title)}</small></div>`}<a class="btn wa-btn js-wa" target="_blank" rel="noopener" aria-label="احجز على واتساب">${ic('wa')}</a><button class="btn btn-red" type="button" data-go="book" data-track="book_click" data-label="mobile bar">احجز مكانك</button></div>`;

  const main = sec('c-over', 'نظرة عامة', over) + sec('c-vid', 'فيديوهات', vids) + sec('c-mentor', 'المدرب', mentor) + sec('c-curr', 'المنهج', curr) + sec('c-proj', 'المشاريع', proj)
    + sec('c-rev', 'الآراء', rev) + sec('c-groups', 'الجروبات', groups) + sec('c-price', 'الأسعار', price) + sec('c-cert', P.verifyId ? 'الشهادة' : '', cert)
    + sec('c-after', P.after ? 'بعد التخرج' : '', after) + sec('c-faq', 'الأسئلة', faq) + sec('c-lead', '', leads)
    + (c.req ? `<div class="reqbox" style="border-color:var(--line);background:#fff"><span>${ic('check')}</span><div><b>متطلبات الالتحاق</b><p style="color:var(--gray)">${bidi(c.req)}</p></div></div>` : '');
  $('#detailView').innerHTML = hero
    + `<nav class="cx-sub" id="cdSub" aria-label="أقسام الكورس"><div class="wrap">${nav.map(([id, t]) => `<button type="button" data-sec="${id}">${t}</button>`).join('')}</div></nav>`
    + `<section class="band"><div class="wrap split"><div class="cmain">${main}</div>${panel}</div></section>` + end + bar;

  /* ===== wiring ===== */
  const V = $('#detailView'), all = sel => [...V.querySelectorAll(sel)];
  const render = () => {
    const { base, now } = cost(), disc = now < base;
    all('.js-price').forEach(e => e.textContent = egp(now));
    all('.js-old').forEach(e => e.textContent = disc ? egp(base) : '');
    all('.js-pay').forEach(e => e.textContent = st.mode === 'rec' ? 'وصول فوري للتسجيلات كاملة' + (disc && st.ret ? '' : '') : payLine(now));
    all('.po').forEach(b => b.classList.toggle('on', b.dataset.opt === st.mode));
    all('.js-ret').forEach(b => b.checked = st.ret);
    all('.js-up').forEach(e => e.hidden = st.mode !== 'rec');
    all('.js-wa').forEach(a => a.href = UI.wa(msg()));
    const fl = document.querySelector('.wa-float'); if (fl) fl.href = UI.wa('السلام عليكم، عايز أستفسر عن ' + c.title);
    const m = $('#e-mode'); if (m) m.value = st.mode;
    const cy = V.querySelector('.js-cyc'); if (cy) cy.hidden = st.mode === 'rec';
    const old = V.querySelector('.cp-old'); if (old) { old.hidden = !st.ret; old.querySelectorAll('input').forEach(i => i.required = st.ret); }
    const note = V.querySelector('.pret small'); if (note) note.classList.toggle('on', st.ret);
  };
  const book = () => { const f = $('#enroll'); go(innerWidth <= 900 ? 'enroll' : 'c-price'); if (innerWidth > 900) { f.querySelector('#e-name').focus({ preventScroll: true }); } else setTimeout(() => f.querySelector('#e-name').focus({ preventScroll: true }), 600); };
  V.addEventListener('click', e => {
    const b = e.target.closest('[data-go],[data-video],[data-intro],[data-opt],[data-cyc],[data-sec],#modsAll,#verTry');
    if (!b) return;
    if (b.dataset.go === 'book') book();
    else if (b.dataset.video != null) { const v = P.videos[+b.dataset.video]; playVideo(v, P.watch && UI.ytId(v.url) && UI.ytId(v.url) === UI.ytId(P.intro) ? c.id : ''); }
    else if (b.dataset.intro != null) playVideo({ url: P.intro, t: 'الفيديو التعريفي: ' + c.title }, P.watch ? c.id : '');
    else if (b.dataset.opt) { st.mode = b.dataset.opt; UI.track('price_option', { label: st.mode }); render(); }
    else if (b.dataset.cyc) { st.mode = 'live'; const sel = $('#e-cohort'); sel.value = 'Cycle ' + b.dataset.cyc; st.cyc = sel.value; render(); book(); }
    else if (b.dataset.sec) go(b.dataset.sec);
    else if (b.id === 'modsAll') { const d = all('.mods:not(.cfaq) details'), open = d.some(x => !x.open); d.forEach(x => x.open = open); b.innerHTML = ic('layers') + (open ? 'اقفل كل المراحل' : 'افتح كل المراحل'); }
    else if (b.id === 'verTry') { $('#verId').value = P.verifyId; $('#cver').requestSubmit(); }
  }, sig);
  V.addEventListener('change', e => {
    if (e.target.classList.contains('js-ret')) { st.ret = e.target.checked; UI.track('returning_student', { label: String(st.ret) }); }
    else if (e.target.id === 'e-mode') st.mode = e.target.value;
    else if (e.target.id === 'e-cohort') st.cyc = e.target.value;
    else return;
    render();
  }, sig);
  const cs = $('#e-cohort'); if (cs && (up.length || started.length)) st.cyc = cs.value;
  render();

  /* intro video popup: only on a course that has an intro video link */
  if (P.intro) { const t = setTimeout(() => introPopup(c, P.intro, sig.signal), 700);
    sig.signal.addEventListener('abort', () => clearTimeout(t)); }

  /* verification demo */
  const vf = $('#cver');
  if (vf) vf.addEventListener('submit', e => { e.preventDefault(); const v = $('#verId').value.trim().toUpperCase(), out = $('#verOut');
    out.innerHTML = v === P.verifyId ? `<div class="vfx-ok" style="opacity:1;transform:none">${ic('check')}<div><b>شهادة صحيحة وموثقة</b><small dir="ltr">${esc(c.en)} · Senior Academy</small></div></div>`
      : `<p class="cver-no">${v ? 'الرقم ده مش موجود في التجربة. جرّب الرقم اللي على الشهادة.' : 'اكتب رقم التحقق الأول.'}</p>`;
    UI.track('verify_demo', { label: v === P.verifyId ? 'ok' : 'miss' }); });

  /* forms: saved by FormController, listed in the admin inbox */
  sendForm($('#enroll'), 'enrollment', d => {
    const line = st.mode === 'rec' ? 'التسجيلات (خصم ' + DR + '%)' : esc(d.cohort || 'أقرب دفعة');
    UI.track('booking_submit', { label: c.id + ' · ' + st.mode + (st.ret ? ' · returning' : '') });
    $('#enroll').innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>تم تسجيل طلبك يا ${esc(d.name.split(' ')[0])}</h3><p>هنكلمك على <b dir="ltr">${esc(d.phone)}</b> لتأكيد الحجز في ${esc(c.title)} · ${line}.</p>${st.ret ? '<p>وهنتأكد من بياناتك في الكورس اللي فات عشان خصم الـ ' + DS + '%.</p>' : ''}<a class="btn wa-btn" href="${UI.wa(msg() + ' · الاسم: ' + d.name + ' · الدراسة: ' + d.study + ' · الوظيفة الحالية: ' + d.current_job)}" target="_blank" rel="noopener">${ic('wa')}ابعت تأكيد على واتساب</a></div>`;
  }, () => ({ course: c.id, mode: st.mode, returning: st.ret ? 1 : 0 }));
  ['leadPdf', 'leadCall'].forEach(id => { const f = $('#' + id); if (f) sendForm(f, id === 'leadPdf' ? 'syllabus' : 'call', d => { UI.track(id === 'leadPdf' ? 'lead_syllabus' : 'lead_call', { label: c.id });
    f.innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>تمام يا ${esc(d.name.split(' ')[0])}</h3><p>${id === 'leadPdf' ? 'هنبعتلك المنهج على واتساب' : 'هنكلمك ' + esc(d.time)} على <b dir="ltr">${esc(d.phone)}</b>.</p></div>`; }, { course: c.id }); });

  /* section nav: highlight the section in view */
  const links = all('#cdSub button');
  const io = detailIO = new IntersectionObserver(es => es.forEach(e => { if (!e.isIntersecting) return; const bar = V.querySelector('#cdSub .wrap');
    links.forEach(a => { const on = a.dataset.sec === e.target.id; a.classList.toggle('on', on);
      if (on && bar.scrollWidth > bar.clientWidth) { const r = a.getBoundingClientRect(), br = bar.getBoundingClientRect(); bar.scrollBy({ left: (r.left + r.width / 2) - (br.left + br.width / 2), behavior: 'smooth' }); } }); }), { rootMargin: '-35% 0px -60% 0px' });
  nav.forEach(([id]) => io.observe(document.getElementById(id)));

  /* SEO: on the course's own address the server wrote its title, description and Course data (App\Support\Seo);
     here they follow the course shown */
  const own = SSR === c.id;
  const setMeta = (k, v, attr = 'name') => { let m = document.head.querySelector(`meta[${attr}="${k}"]`); if (!m) { m = document.createElement('meta'); m.setAttribute(attr, k); document.head.appendChild(m); } m.content = v; };
  if (!own) {
    document.title = c.title + ' — Senior Academy';
    setMeta('description', `${c.title}: ${c.desc}`.replace(/\s+/g, ' ').slice(0, 300));
    setMeta('og:title', c.title + ' — Senior Academy', 'property'); setMeta('og:description', c.desc.slice(0, 200), 'property');
  }
  let ld = document.getElementById('courseLd'); if (!ld) { ld = document.createElement('script'); ld.type = 'application/ld+json'; ld.id = 'courseLd'; document.head.appendChild(ld); }
  if (!own) ld.textContent = JSON.stringify(Object.assign({ '@context': 'https://schema.org', '@type': 'Course', name: c.en, description: c.desc, inLanguage: 'ar', url: location.origin + '/courses/' + c.id, provider: { '@type': 'Organization', name: 'Senior Academy', sameAs: C.web } }, {
    offers: s.price ? { '@type': 'Offer', price: s.price, priceCurrency: 'EGP', category: 'Paid' } : undefined,
    hasCourseInstance: up.length ? up.map(co => ({ '@type': 'CourseInstance', courseMode: 'Blended', startDate: co.d, instructor: co.by ? { '@type': 'Person', name: co.by } : undefined })) : undefined }));
}
/* a course has its own address, /courses/<slug>; old links (/courses#<slug>) open it there too */
const SSR = $('#detailView').dataset.course || '';
const LIST_TITLE = document.title;
function route() {
  const m = location.pathname.match(/^\/courses\/([^/]+)\/?$/);
  const c = D.courses.find(x => x.id === (m ? decodeURIComponent(m[1]) : location.hash.slice(1)));
  if (c && !m) history.replaceState(null, '', '/courses/' + c.id);
  $('#listView').hidden = !!c; $('#detailView').hidden = !c;
  document.body.classList.toggle('cbar-on', !!c);
  if (c) { detail(c); scrollTo(0, 0); }
  else if (!SSR) { document.title = LIST_TITLE; const ld = $('#courseLd'); if (ld) ld.remove(); }
}
/* on a course's address a hash is a section of the page, unless it names another course */
addEventListener('hashchange', () => { const id = location.hash.slice(1);
  if (!/^\/courses\/./.test(location.pathname)) route(); else if (id && D.courses.some(x => x.id === id)) location.assign('/courses/' + id); });
route();
}
</script>
@endverbatim
@endpush
