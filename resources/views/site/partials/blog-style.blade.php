{{-- Styles the blog list (blog.blade.php) and an article's page (article.blade.php) share. --}}
@push('head')
@verbatim
<style>
/* LAYOUT articles in the main column, Senior courses video in the left column (same box as the jobs page);
   the tech video library runs full width under them; stacks under 960px */
.tlay{display:grid;grid-template-columns:minmax(0,8fr) minmax(0,4fr);gap:28px;align-items:start}
@media(max-width:960px){.tlay{grid-template-columns:minmax(0,1fr)}}
.feat{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:20px;margin-bottom:20px}
.acard{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;transition:border-color .15s,transform .15s}
.acard:hover{border-color:var(--red);transform:translateY(-3px)}
.acard[hidden]{display:none}
.acard .art{aspect-ratio:1200/630;position:relative;overflow:hidden;background:repeating-linear-gradient(135deg,rgba(255,255,255,.035) 0 10px,transparent 10px 20px),linear-gradient(150deg,#26262c,#0e0e10 60%,#5a0000);display:grid;place-items:center;color:rgba(255,255,255,.85)}
.acard .art img{width:100%;height:100%;object-fit:cover;display:block}
.acard .tx{padding:18px 20px;display:flex;flex-direction:column;gap:8px;flex:1}
.acard h3{font-size:19px;font-weight:800;line-height:1.45}
.acard p{color:var(--gray);font-size:15px;flex:1}
.acard small{color:var(--mut)}
.acard .tg{display:flex;gap:8px;flex-wrap:wrap}
.feat .acard:first-child h3{font-size:24px}
.agrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.more3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media(max-width:1100px){.feat{grid-template-columns:minmax(0,1fr)}}
@media(max-width:900px){.more3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.agrid,.more3{grid-template-columns:minmax(0,1fr)}}
.post{max-width:760px}
.post p,.post li{font-size:18px;line-height:1.95}
.post p{margin-bottom:20px}
.post .lead{font-size:20px;font-weight:700}
.post h2{font-size:clamp(24px,2.8vw,30px);font-weight:900;margin:44px 0 16px;scroll-margin-top:96px;line-height:1.4}
.post h3{font-size:21px;font-weight:800;margin:30px 0 12px;line-height:1.5}
.post ul,.post ol{margin:0 0 22px;padding-inline-start:26px}
.post li{margin-bottom:8px}
.post li::marker{color:var(--red);font-weight:700}
.post article a,.post .md a{color:var(--red);font-weight:700;text-decoration:underline;text-underline-offset:4px}
.post .md img{display:block;width:100%;height:auto;border:1px solid var(--line);border-radius:14px;margin:8px 0 26px}
.post code{direction:ltr;unicode-bidi:isolate;font:500 .86em var(--mono);background:#f4efee;color:#7d0a0a;border-radius:6px;padding:2px 6px;overflow-wrap:anywhere}
.post pre{direction:ltr;text-align:left;background:#0e0e10;color:#e6e6e6;padding:20px;border-radius:12px;font:14px/1.75 var(--mono);margin:6px 0 26px;overflow-x:auto;position:relative}
.post code,.post pre{font-variant-ligatures:none}
.post pre code{font:inherit;background:none;color:inherit;padding:0;border-radius:0;overflow-wrap:normal}
.post .cp{position:absolute;top:10px;right:10px;font:700 12px Cairo,sans-serif;background:#2a2a31;color:#fff;border:0;border-radius:8px;padding:6px 12px;cursor:pointer}
.post blockquote{margin:0 0 24px;padding:16px 20px;border-radius:12px;background:#fbf1f0;border:1px solid #f0dcda}
.post blockquote p:last-child{margin:0}
.post .tscroll{overflow-x:auto;margin:0 0 26px;border:1px solid var(--line);border-radius:12px}
.post table{border-collapse:collapse;width:100%;font-size:16px;line-height:1.7}
.post th,.post td{padding:11px 14px;text-align:start;border-bottom:1px solid var(--line);vertical-align:top;min-width:120px}
.post tr:last-child td{border-bottom:0}
.post th{background:var(--soft);font-weight:800}
.post .cover{width:100%;height:auto;display:block;border-radius:16px;border:1px solid var(--line);margin-bottom:28px}
.post .meta{color:#b9b5b5}
.toc{border:1px solid var(--line);border-radius:18px;background:#fff;padding:16px 18px;margin-bottom:18px}
.toc b{font-size:17px;font-weight:900}
.toc ol{margin:8px 0 0;padding-inline-start:22px;max-height:46vh;overflow-y:auto}
.toc li{font-size:15px;line-height:1.6;margin:6px 0}
.toc a:hover{color:var(--red)}
.toc summary{cursor:pointer;font-size:17px;font-weight:900}
.toc-m{display:none;background:var(--soft);margin-bottom:26px}
@media(max-width:960px){.toc-m{display:block}.toc-s{display:none}.toc ol{max-height:none}}
.hjump{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}

/* left panel: courses video box (shared look with /jobs) */
.cbox{border:1px solid var(--line);border-radius:18px;background:#fff;padding:14px;display:grid;gap:12px}
.cbox .cb-h{display:flex;align-items:center;gap:10px;padding:2px 4px 0}
.cbox .cb-h img{width:30px;height:30px;flex:none}
.cbox .cb-h b{display:block;font-size:17px;font-weight:900;line-height:1.3}
.cbox .cb-h small{display:block;color:var(--gray);font-size:13px}
.cbox .btn{justify-content:center}
.cbox .cb-lib{display:flex;align-items:center;justify-content:center;gap:6px;color:var(--red);font-weight:800;font-size:14px}
.cbox .cb-lib .ic{width:18px;height:18px}

</style>
@endverbatim
@endpush
