@extends('site.layout')

@push('head')
@verbatim
<style>
/* "من نحن" built from the design "صفحة من نحن – Senior Academy": same sections, copy and colours,
   inside the site's shared header and footer. Colours are fixed (not tied to the light/dark switch) so it reads like the design. */
.sa{font-family:Cairo,'Segoe UI',Tahoma,sans-serif;color:#1e1e1e;background:#fff;overflow:hidden}
.sa a{text-decoration:none}
.sa p,.sa h1,.sa h2,.sa h3{margin:0}
.sa-w{max-width:1200px;margin:0 auto;padding:clamp(64px,8vw,110px) 24px;position:relative}
.sa-dark{background:#121212;color:#fff}
.sa-soft{background:#fafaf8}
.sa-eb{color:#a50000;font-weight:800;font-size:15px}
.sa-dark .sa-eb{color:#ff8a8a}
.sa-h2{font-size:clamp(32px,4.2vw,54px);font-weight:900;line-height:1.25}
.sa-head{display:flex;flex-direction:column;gap:14px;margin-bottom:clamp(36px,5vw,52px);max-width:760px}
.sa-btn{display:inline-flex;align-items:center;justify-content:center;padding:15px 30px;border-radius:12px;font-weight:800;font-size:17px;white-space:nowrap;transition:transform .15s,background .15s}
.sa-btn:hover{transform:translateY(-2px)}
.sa-red{background:#a50000;color:#fff}.sa-red:hover{background:#8a0000;color:#fff}
.sa-line{color:#fff;border:1.5px solid #4a4a4a;font-weight:700}.sa-line:hover{border-color:#fff;color:#fff}
.sa-wht{background:#fff;color:#a50000}.sa-wht:hover{color:#a50000}
.sa-dia{display:inline-block;transform:rotate(45deg);background:#a50000}
.sa-deco{position:absolute;transform:rotate(45deg);pointer-events:none}
@media(max-width:760px){.sa-deco.hide-sm{display:none}}

/* HERO */
.sa-hero .sa-w{padding-top:clamp(72px,9vw,110px);padding-bottom:80px;display:flex;flex-direction:column;gap:28px}
.sa-hero .kick{display:inline-flex;align-self:flex-start;gap:10px;align-items:center;font-size:15px;font-weight:700;color:#ff8a8a}
.sa-hero h1{font-size:clamp(40px,6.2vw,84px);font-weight:900;line-height:1.2;max-width:860px;text-wrap:balance}
.sa-hero h1 em{font-style:normal;color:#ff4d4d}
.sa-hero .sa-sub{font-size:clamp(17px,1.6vw,21px);line-height:1.9;color:#c9c9c9;max-width:640px;text-wrap:pretty}
.sa-hero .sa-ctas{display:flex;gap:14px;flex-wrap:wrap}
.sa-hstats{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(200px,100%),1fr));margin-top:40px;border-top:1px solid #2e2e2e}
.sa-hstats div{padding:28px 0 0 24px}
.sa-hstats b{display:block;font-size:52px;font-weight:900;line-height:1}
.sa-hstats span{display:block;margin-top:8px;color:#9a9a9a;font-size:16px;font-weight:600}

/* STORY */
.sa-step{display:flex;flex-wrap:wrap;gap:16px 48px;padding:40px 0;border-top:1px solid #e2dfd8}
.sa-when{flex:0 0 190px}
.sa-when small{display:block;font-size:14px;font-weight:800;color:#a50000}
.sa-when b{display:block;margin-top:4px;font-size:46px;font-weight:900;line-height:1}
.sa-when span{display:block;margin-top:10px;font-size:18px;font-weight:800;color:#5c5c5c}
.sa-body{flex:1 1 420px;min-width:0;max-width:760px;display:flex;flex-direction:column;gap:22px}
.sa-body h3{margin:0 0 12px;font-size:28px;font-weight:800}
.sa-body p{font-size:18px;line-height:2;color:#3e3e3e}
.sa-body p+p{margin-top:14px}
.sa-note{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid #e2dfd8;border-radius:14px;padding:18px 20px}
.sa-note .sa-dia{flex:0 0 auto;width:12px;height:12px;margin-top:10px}
.sa-note p{font-size:16px;line-height:1.9}
.sa-spot{background:#fff;border:1px solid #e2dfd8;border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:22px}
.sa-icons{display:flex;flex-wrap:wrap;gap:12px}
.sa-icons div{flex:1 1 96px;display:flex;flex-direction:column;align-items:center;gap:10px;padding:16px 8px;border-radius:12px;background:#faf3f2;font-size:14px;font-weight:800}
.sa-icons svg{width:36px;height:36px}
.sa-nums{display:flex;flex-wrap:wrap;gap:14px 40px;padding-top:20px;border-top:1px solid #eceae6}
.sa-nums b{display:block;font-size:30px;font-weight:900;line-height:1.2}
.sa-nums span{display:block;margin-top:2px;color:#5c5c5c;font-size:15px}
.sa-punch{font-size:clamp(26px,3vw,36px);font-weight:900}
.sa-punch em,.sa-close em{font-style:normal;color:#a50000}
.sa-close{margin:64px auto 0;max-width:820px;text-align:center;font-size:clamp(22px,2.4vw,30px);font-weight:800;line-height:1.7;text-wrap:balance}

/* NUMBERS */
.sa-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr));gap:1px;background:#2a2a2a;border:1px solid #2a2a2a;border-radius:18px;overflow:hidden}
.sa-grid div{background:#121212;padding:30px 28px}
.sa-grid b{display:block;font-size:48px;font-weight:900;line-height:1.1}
.sa-grid b.hot{color:#ff4d4d}
.sa-grid span{display:block;margin-top:10px;color:#b5b5b5;font-size:16px;line-height:1.7}
.sa-back{margin-top:24px;background:#a50000;border-radius:20px;padding:clamp(26px,4vw,40px);display:flex;flex-wrap:wrap;gap:28px 56px;align-items:center;position:relative;overflow:hidden}
.sa-back .big{flex:0 1 300px;position:relative}
.sa-back .big small{display:block;font-size:15px;font-weight:800;color:#ffd2d2}
.sa-back .big b{display:block;margin-top:6px;font-size:clamp(54px,6vw,80px);font-weight:900;line-height:1.05}
.sa-back .big p{margin-top:8px;font-size:19px;font-weight:700;line-height:1.7}
.sa-back .rest{flex:1 1 460px;min-width:0;position:relative;display:flex;flex-direction:column;gap:22px}
.sa-back .row{display:flex;flex-wrap:wrap;gap:14px 40px}
.sa-back .row b{display:block;font-size:34px;font-weight:900}
.sa-back .row span{display:block;margin-top:2px;font-size:15px;color:#ffe3e3}
.sa-back .paths small{display:block;margin-bottom:10px;font-size:14px;font-weight:800;color:#ffd2d2}
.sa-back .paths div{display:flex;flex-wrap:wrap;gap:8px;font-size:14px;font-weight:700}
.sa-back .paths span{padding:7px 14px;border-radius:99px;background:#7a0000}
.sa-two{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(460px,100%),1fr));gap:24px;margin-top:24px}
.sa-col{display:flex;flex-direction:column;gap:24px}
.sa-card{background:#1a1a1a;border:1px solid #2a2a2a;border-radius:18px;padding:32px}
.sa-card h3{font-size:22px;font-weight:800;margin-bottom:18px}
.sa-card .sub{margin:-12px 0 26px;color:#b5b5b5;font-size:15px;line-height:1.8}
.sa-bars{display:flex;flex-direction:column;gap:16px}
.sa-bar{display:flex;align-items:center;gap:14px}
.sa-bar small{flex:0 0 44px;font-weight:700;font-size:16px;color:#d6d6d6}
.sa-bar i{flex:1 1 auto;height:14px;background:#2a2a2a;border-radius:99px;overflow:hidden;display:block}
.sa-bar i s{display:block;height:100%;border-radius:99px;background:#6e6e6e}
.sa-bar i s.hi{background:#d11a1a}
.sa-bar b{flex:0 0 48px;font-weight:800}
.sa-pills{display:flex;flex-wrap:wrap;gap:8px;font-size:14px;font-weight:600}
.sa-pills span{padding:7px 14px;border-radius:99px;border:1px solid #3a3a3a}
.sa-pills span.on{background:#a50000;border-color:#a50000;color:#fff}
.sa-pills span.more{border-color:transparent;color:#b5b5b5}

/* VISION & MISSION */
.sa-vm{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(420px,100%),1fr));gap:24px}
.sa-vm>div{padding:clamp(30px,4vw,44px) clamp(24px,3.6vw,40px);border-radius:20px;display:flex;flex-direction:column;gap:16px}
.sa-vm .v{border:1px solid #e2dfd8}
.sa-vm .m{background:#121212;color:#fff}
.sa-vm .sa-dia{width:22px;height:22px;margin:6px}
.sa-vm .m .sa-dia{background:none;border:3px solid #ff4d4d}
.sa-vm h2{font-size:34px;font-weight:900}
.sa-vm p{font-size:21px;line-height:1.9;font-weight:600;color:#3e3e3e}
.sa-vm .m p{color:#d6d6d6}

/* HEAD OF TRAINING */
.sa-lead{display:flex;flex-wrap:wrap;gap:56px;align-items:center}
.sa-lead .pic{flex:1 1 340px;max-width:440px;position:relative}
.sa-lead .pic .sa-deco{width:120px;height:120px;right:-26px;top:-26px;background:#a50000}
.sa-lead .pic img{position:relative;display:block;width:100%;aspect-ratio:4/5;object-fit:cover;object-position:top;border-radius:20px}
.sa-lead .tx{flex:1 1 460px;min-width:0;display:flex;flex-direction:column;gap:18px}
.sa-lead h2{font-size:clamp(32px,4vw,50px);font-weight:900}
.sa-lead .role{font-size:18px;color:#5c5c5c;font-weight:600}
.sa-lead blockquote{margin:12px 0 0;padding:0;font-size:clamp(22px,2.4vw,30px);line-height:1.7;font-weight:800;color:#1e1e1e}
.sa-lead blockquote span{color:#a50000;font-size:64px;line-height:0;vertical-align:-24px;margin-left:8px}
.sa-lead .tx>p:last-child{font-size:17px;line-height:2;color:#3e3e3e}

/* TRAINERS */
.sa-trs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr));gap:20px}
.sa-tr{border:1px solid #e2dfd8;border-radius:18px;overflow:hidden;background:#fff;transition:transform .25s,box-shadow .25s}
.sa-tr:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(18,18,18,.1)}
.sa-tr .ph{aspect-ratio:1/1;background:#efede8;display:flex;align-items:center;justify-content:center;color:#6b6660;font-weight:700}
.sa-tr .ph img{width:100%;height:100%;object-fit:cover;object-position:top}
.sa-tr .t{padding:18px 20px}
.sa-tr .t b{display:block;font-size:19px;font-weight:800}
.sa-tr .t span{display:block;margin-top:4px;color:#a50000;font-weight:700;font-size:15px}

/* PAST TRAINERS */
.sa-past{padding-top:0}
.sa-past-h{display:flex;flex-wrap:wrap;gap:8px 24px;align-items:baseline;justify-content:space-between;margin-bottom:24px;padding-top:40px;border-top:1px solid #e2dfd8}
.sa-past-h h3{font-size:clamp(22px,2.4vw,28px);font-weight:900}
.sa-past-h p{color:#5c5c5c;font-size:16px;font-weight:600}
.sa-pts{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(170px,100%),1fr));gap:16px}
.sa-pts.folded .sa-pt:nth-child(n+19){display:none}
.sa-pt{position:relative;display:flex;flex-direction:column;align-items:center;text-align:center;gap:4px;border:1px solid #e2dfd8;border-radius:16px;padding:14px 14px 18px;background:#fff;transition:border-color .2s,box-shadow .2s}
.sa-pt:hover{border-color:#d9c9c5;box-shadow:0 12px 30px rgba(18,18,18,.07)}
.sa-pt .pic{width:100%;aspect-ratio:1/1;margin-bottom:10px;border-radius:12px;overflow:hidden;background:#f4ecea;display:grid;place-items:center;color:#a50000;font-size:52px;font-weight:900}
.sa-pt .pic img{width:100%;height:100%;object-fit:cover;display:block}
.sa-pt b{font-size:16px;font-weight:800;line-height:1.5}
.sa-pt .trk{color:#a50000;font-weight:700;font-size:14px;line-height:1.6;unicode-bidi:plaintext}
.sa-pt .li{position:absolute;top:22px;left:22px;width:34px;height:34px;border-radius:9px;background:#fff;color:#0a66c2;display:grid;place-items:center;box-shadow:0 4px 12px rgba(18,18,18,.18);transition:transform .15s}
.sa-pt .li:hover{transform:scale(1.08);color:#0a66c2}
.sa-pt .li svg{width:20px;height:20px}
.sa-more{display:flex;justify-content:center;margin-top:28px}
.sa-more button{font:inherit;cursor:pointer;background:#fff;color:#1e1e1e;border:1.5px solid #1e1e1e;border-radius:12px;padding:13px 28px;font-weight:800;font-size:16px}
.sa-more button:hover{background:#1e1e1e;color:#fff}

/* PARTNERS */
.sa-hti{display:flex;flex-wrap:wrap;gap:32px;align-items:center;background:#fff;border:1px solid #e2dfd8;border-radius:20px;padding:36px}
.sa-hti .mark{flex:0 0 200px;height:120px;border-radius:14px;background:#a50000;color:#fff;display:grid;place-items:center;font-size:40px;font-weight:900;letter-spacing:2px}
.sa-hti .in{flex:1 1 360px;min-width:0}
.sa-hti small{display:block;color:#a50000;font-weight:800;font-size:14px}
.sa-hti h3{margin:6px 0 18px;font-size:26px;font-weight:900}
.sa-hti .row{display:flex;flex-wrap:wrap;gap:12px 36px}
.sa-hti .row b{display:block;font-size:30px;font-weight:900}
.sa-hti .row span{color:#5c5c5c;font-size:15px}
.sa-cta{display:flex;flex-wrap:wrap;gap:20px 40px;align-items:center;justify-content:space-between;margin-top:16px;background:#121212;color:#fff;border-radius:20px;padding:36px}
.sa-cta div{flex:1 1 420px;min-width:0}
.sa-cta h3{margin-bottom:8px;font-size:26px;font-weight:900}
.sa-cta p{font-size:17px;line-height:1.9;color:#d6d6d6}

/* HIRES */
.sa-hh{display:flex;flex-wrap:wrap;gap:16px 48px;align-items:flex-end;justify-content:space-between;margin-bottom:44px}
.sa-hh>div{display:flex;flex-direction:column;gap:14px}
.sa-hh>p{max-width:420px;font-size:17px;line-height:1.9;color:#5c5c5c}
.sa-cos{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(170px,100%),1fr));gap:1px;background:#e2dfd8;border:1px solid #e2dfd8;border-radius:18px;overflow:hidden}
.sa-cos div{height:110px;background:#fff;display:flex;align-items:center;justify-content:center;color:#3e3e3e;font-weight:800;font-size:20px;text-align:center;padding:0 12px}

/* SUCCESS STORIES WITH PROOF */
.sa-sts{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(340px,100%),1fr));gap:18px}
.sa-st{display:flex;flex-direction:column;border:1px solid #e2dfd8;border-radius:18px;background:#fff;overflow:hidden;color:#1e1e1e;transition:transform .2s,box-shadow .2s}
.sa-st:hover{transform:translateY(-3px);box-shadow:0 14px 32px rgba(18,18,18,.1);color:#1e1e1e}
.sa-st .hd{display:flex;gap:14px;align-items:flex-start;padding:18px 20px}
.sa-st .n{flex:0 0 40px;height:40px;border-radius:50%;background:#a50000;color:#fff;display:grid;place-items:center;font-weight:900;font-size:15px}
.sa-st .who{flex:1 1 auto;min-width:0;direction:ltr;text-align:right}
.sa-st .who b{display:block;font-size:18px;font-weight:900;line-height:1.4}
.sa-st .who span{display:block;color:#5c5c5c;font-size:14px;font-weight:600;line-height:1.5}
.sa-st .co{flex:0 0 auto;max-width:45%;padding:6px 12px;border-radius:10px;background:#121212;color:#fff;font-size:13px;font-weight:800;text-align:center;direction:ltr}
.sa-st .shot{margin:0 20px;height:190px;border:1px solid #eceae6;border-radius:12px;overflow:hidden;background:#fafaf8;display:grid;place-items:center}
.sa-st .shot img{max-width:100%;max-height:100%;object-fit:contain;display:block}
.sa-st .ft{display:flex;justify-content:space-between;align-items:center;padding:14px 20px;font-size:13px;color:#5c5c5c}
.sa-st .ft b{color:#a50000;font-weight:800}
.sa-sts-h{margin:clamp(48px,6vw,72px) 0 24px;display:flex;flex-wrap:wrap;gap:12px 32px;align-items:flex-end;justify-content:space-between}
.sa-sts-h h3{font-size:clamp(26px,3vw,36px);font-weight:900;margin-top:10px}
.sa-sts-h p{max-width:520px;font-size:16px;line-height:1.9;color:#5c5c5c}

/* HONOR ROLL */
.sa-roll-w{margin-top:clamp(48px,6vw,72px)}
.sa-roll-h{display:flex;flex-wrap:wrap;gap:12px 32px;align-items:flex-end;justify-content:space-between;margin-bottom:24px}
.sa-roll-h h3{font-size:clamp(26px,3vw,36px);font-weight:900;margin-top:10px}
.sa-roll-h p{max-width:520px;font-size:16px;line-height:1.9;color:#5c5c5c}
.sa-roll{border:1px solid #e2dfd8;border-radius:18px;overflow:hidden;background:#fff}
.sa-roll table{width:100%;border-collapse:collapse;font-size:15px}
.sa-roll th{background:#121212;color:#fff;font-weight:800;text-align:right;padding:14px 18px}
.sa-roll td{padding:14px 18px;border-top:1px solid #eceae6;vertical-align:top}
.sa-roll td:first-child{color:#9a9a9a;font-weight:800;width:48px}
.sa-roll td b{font-weight:800}
.sa-roll tr.top{background:#fbf1f0}
.sa-roll tr.top .co{color:#a50000;font-weight:900}
.sa-roll .co{font-weight:800}
.sa-roll s{display:block;margin-top:4px;color:#9a9a9a;font-size:13px}
.sa-roll .moved{display:inline-block;margin-top:6px;padding:2px 10px;border-radius:99px;background:#121212;color:#fff;font-size:12px;font-weight:700}
.sa-roll-f{display:flex;flex-wrap:wrap;gap:10px 28px;justify-content:space-between;margin-top:14px;font-size:14px;color:#5c5c5c}
.sa-roll-f i{display:inline-block;width:14px;height:14px;border-radius:4px;background:#fbf1f0;border:1px solid #e9cfcc;vertical-align:-2px;margin-left:6px}
@media(max-width:700px){
 .sa-roll thead{display:none}
 .sa-roll tr{display:grid;grid-template-columns:36px 1fr;padding:14px 16px;border-top:1px solid #eceae6}
 .sa-roll td{border:0;padding:2px 0}
 .sa-roll td:first-child{grid-row:span 3}
}

/* VERIFIED FEEDBACK */
.sa-qs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(330px,100%),1fr));gap:20px}
.sa-q{background:#1a1a1a;border:1px solid #2a2a2a;border-radius:18px;padding:28px;display:flex;flex-direction:column;gap:18px}
.sa-q blockquote{margin:0;font-size:18px;line-height:1.9;font-weight:600;color:#ededed;unicode-bidi:plaintext}
.sa-q footer{margin-top:auto;display:flex;flex-wrap:wrap;gap:10px 16px;align-items:center;justify-content:space-between;padding-top:16px;border-top:1px solid #2a2a2a}
.sa-q footer b{display:block;font-weight:800}
.sa-q footer small{display:block;color:#9a9a9a;font-size:13px;margin-top:2px}
.sa-src{display:inline-flex;gap:8px;align-items:center}
.sa-src span{padding:4px 10px;border-radius:99px;background:#2a2a2a;font-size:12px;font-weight:700;color:#d6d6d6}
.sa-proof{color:#ff8a8a;font-weight:800;font-size:14px;white-space:nowrap}
.sa-proof:hover{color:#fff;text-decoration:underline}
.sa-polls{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(330px,100%),1fr));gap:20px}
.sa-poll{background:#1a1a1a;border:1px solid #2a2a2a;border-radius:18px;padding:26px;display:flex;flex-direction:column;gap:14px}
.sa-poll p{color:#b5b5b5;font-size:15px;line-height:1.7}
.sa-poll .v{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.sa-poll .v b{font-size:46px;font-weight:900;line-height:1;color:#ff4d4d}
.sa-poll .v span{font-weight:800}
.sa-poll i{display:block;height:12px;border-radius:99px;background:#2a2a2a;overflow:hidden}
.sa-poll i s{display:block;height:100%;background:#d11a1a;border-radius:99px}
.sa-poll footer{display:flex;justify-content:space-between;gap:12px;font-size:14px;color:#9a9a9a}
.sa-sub-h{margin:clamp(48px,6vw,64px) 0 22px;display:flex;flex-direction:column;gap:8px}
.sa-sub-h h3{font-size:clamp(24px,2.6vw,32px);font-weight:900}
.sa-sub-h p{max-width:720px;color:#b5b5b5;font-size:16px;line-height:1.9}
.sa-how{margin-top:24px;display:flex;gap:18px;align-items:flex-start;background:#a50000;border-radius:18px;padding:28px}
.sa-how .sa-dia{flex:0 0 auto;width:14px;height:14px;margin-top:12px;background:#fff}
.sa-how h3{font-size:22px;font-weight:900;margin-bottom:6px}
.sa-how p{font-size:17px;line-height:1.9;color:#ffe3e3}

/* CERTIFICATES */
.sa-certs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(210px,100%),1fr));gap:18px}
.sa-cert{display:flex;flex-direction:column;border:1px solid #e2dfd8;border-radius:16px;overflow:hidden;background:#fff;color:#1e1e1e;transition:transform .2s,box-shadow .2s}
.sa-cert:hover{transform:translateY(-3px);box-shadow:0 14px 32px rgba(18,18,18,.1);color:#1e1e1e}
.sa-cert img{width:100%;aspect-ratio:4/3;object-fit:cover;object-position:top;background:#f4f2ee;display:block}
.sa-cert div{padding:14px 16px;display:flex;flex-direction:column;gap:4px}
.sa-cert b{font-size:15px;font-weight:800;direction:ltr;text-align:right}
.sa-cert span{color:#5c5c5c;font-size:14px;direction:ltr;text-align:right}

/* GALLERY */
.sa-gal{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),1fr));grid-auto-rows:230px;gap:16px}
.sa-gal figure{margin:0;position:relative;border-radius:18px;overflow:hidden;background:#e9e6e0}
.sa-gal figure:first-child{grid-row:span 2}
.sa-gal img{width:100%;height:100%;object-fit:cover;display:block}
.sa-gal figcaption{position:absolute;inset:auto 0 0 0;padding:40px 20px 18px;background:linear-gradient(transparent,rgba(0,0,0,.7));color:#fff;font-weight:700}

/* CLOSING */
.sa-end{background:#a50000;color:#fff;position:relative;overflow:hidden}
.sa-end .sa-w{padding-top:80px;padding-bottom:80px;display:flex;flex-wrap:wrap;gap:24px;align-items:center;justify-content:space-between}
.sa-end h2{font-size:clamp(30px,3.6vw,46px);font-weight:900}

@media(prefers-reduced-motion:reduce){.sa-tr,.sa-pt,.sa-btn,.sa-cert,.sa-st{transition:none}}
</style>
@endverbatim
@endpush

@section('content')
@php
    $tagIcons = [
        'Cloud' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#a50000" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 18h10a4 4 0 0 0 .6-7.95A6 6 0 0 0 6.1 9.5 4.25 4.25 0 0 0 7 18z"/></svg>',
        'DevOps' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#a50000" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12c-2-2.67-4-4-6-4a4 4 0 1 0 0 8c2 0 4-1.33 6-4zm0 0c2 2.67 4 4 6 4a4 4 0 0 0 0-8c-2 0-4 1.33-6 4z"/></svg>',
        'Docker' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#a50000" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg>',
        'Kubernetes' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#a50000" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="6.5"/><circle cx="12" cy="12" r="2.2"/><path d="M12 2.5v7.3M12 14.2v7.3M2.5 12h7.3M14.2 12h7.3M5.3 5.3l5.1 5.1M13.6 13.6l5.1 5.1M18.7 5.3l-5.1 5.1M10.4 13.6l-5.1 5.1"/></svg>',
        'CI/CD' => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="#a50000" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 0 1 14-5.3"/><path d="M20 12a8 8 0 0 1-14 5.3"/><path d="M18 3v4h-4"/><path d="M6 21v-4h4"/></svg>',
    ];
    $lead = $trainers->firstWhere('is_lead', true);
    // Only trainers with a name and a photo get a card; rows still waiting for their data stay hidden.
    $team = $trainers->where('is_lead', false)->filter(fn ($t) => $t->image && $t->name);
    $hti = $partners->first();
    $hires = setting('about.hires', []);
    $quotes = setting('about.quotes', []);
    $polls = setting('about.polls', []);
    $certs = setting('about.certs', []);
@endphp
<div class="sa" dir="rtl">

<!-- HERO -->
<section class="sa-dark sa-hero" style="position:relative;overflow:hidden">
 <div aria-hidden="true" class="sa-deco hide-sm" style="width:440px;height:440px;left:-200px;top:40px;border:2px solid #3a1414"></div>
 <div aria-hidden="true" class="sa-deco hide-sm" style="width:300px;height:300px;left:-40px;top:170px;background:#a50000;opacity:.9"></div>
 <div aria-hidden="true" class="sa-deco hide-sm" style="width:90px;height:90px;left:360px;top:70px;border:2px solid #a50000"></div>
 <div class="sa-w">
  <p class="kick"><span aria-hidden="true" class="sa-dia" style="width:10px;height:10px"></span>{{ setting('about.kicker') }}</p>
  <h1>{!! $page?->hero_title !!}</h1>
  <p class="sa-sub">{{ $page?->hero_subtitle }}</p>
  <div class="sa-ctas"><a class="sa-btn sa-red" href="/courses">شوف الكورسات</a><a class="sa-btn sa-line" href="#story">اقرا حكايتنا</a></div>
  <div class="sa-hstats">
@foreach (stats('about_hero') as $stat)
   <div><b>{{ $stat->value }}</b><span>{{ $stat->label }}</span></div>
@endforeach
  </div>
 </div>
</section>

<!-- STORY -->
<section id="story" class="sa-soft"><div class="sa-w">
 <div class="sa-head"><p class="sa-eb">{{ setting('about.story_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.story_title') }}</h2></div>
@foreach ($timeline as $event)
@php [$year, $until] = array_pad(explode('|', (string) $event->year_label, 2), 2, null); @endphp

 <article class="sa-step">
  <div class="sa-when"><small>{{ $event->number }}</small><b>{{ $year }}</b>@if ($until)<span>{{ $until }}</span>@endif</div>
  <div class="sa-body">
   <div><h3>{{ $event->title }}</h3>{!! $event->body !!}</div>
@if ($event->note)
   <aside class="sa-note"><span aria-hidden="true" class="sa-dia"></span><p>{{ $event->note }}</p></aside>
@endif
@if ($event->tags)
   <div class="sa-spot">
    <div class="sa-icons">
@foreach ($event->tags as $tag)
     <div>{!! $tagIcons[$tag] ?? '' !!}{{ $tag }}</div>
@endforeach
    </div>
    <div class="sa-nums">
@foreach (stats('about_timeline') as $stat)
     <div><b>{{ $stat->value }}</b><span>{{ $stat->label }}</span></div>
@endforeach
    </div>
   </div>
@endif
@if ($loop->last)
   <p class="sa-punch">{!! setting('about.story_punch') !!}</p>
@endif
  </div>
 </article>
@endforeach

 <p class="sa-close">{!! setting('about.story_close') !!}</p>
</div></section>

<!-- STATS -->
<section class="sa-dark"><div class="sa-w">
 <div class="sa-head"><p class="sa-eb">بالأرقام</p><h2 class="sa-h2">{{ setting('about.stats_title') }}</h2></div>
 <div class="sa-grid">
@foreach (stats('about_numbers') as $stat)
  <div>@if ($stat->note === 'hot')<b class="hot" dir="ltr" style="text-align:right">{{ $stat->value }}</b>@else<b>{{ $stat->value }}</b>@endif<span>{{ $stat->label }}</span></div>
@endforeach
 </div>

 <div class="sa-back">
  <div aria-hidden="true" class="sa-deco" style="width:260px;height:260px;left:-90px;top:-90px;border:2px solid #c93a3a"></div>
  @php $returning = stats('about_returning'); $big = $returning->firstWhere('note', 'big'); @endphp
  <div class="big"><small>{{ setting('about.returning_title') }}</small><b>{{ $big?->value }}</b><p>{{ $big?->label }}</p></div>
  <div class="rest">
   <div class="row">
@foreach ($returning->where('note', '!=', 'big') as $stat)
    <div><b>{{ $stat->value }}</b><span>{{ $stat->label }}</span></div>
@endforeach
   </div>
   <div class="paths"><small>{{ setting('about.popular_paths_title') }}</small>
    <div>@foreach (setting('about.popular_paths', []) as $path)<span dir="ltr">{{ $path }}</span>@endforeach</div>
   </div>
  </div>
 </div>

 <div class="sa-two">
  <div class="sa-card">
   <h3>{{ setting('about.chart_title') }}</h3>
   <p class="sub">{{ setting('about.chart_subtitle') }}</p>
   <div class="sa-bars">
@foreach (stats('employment_chart') as $stat)
    <div class="sa-bar"><small>{{ $stat->label }}</small><i><s @class(['hi' => $stat->note === 'hi']) style="width:{{ (int) $stat->value }}%"></s></i><b>{{ $stat->value }}</b></div>
@endforeach
   </div>
  </div>
  <div class="sa-col">
   <div class="sa-card"><h3>{{ setting('about.universities_title') }}</h3>
    <div class="sa-pills">@foreach (setting('about.universities', []) as $u)<span @class(['on' => $loop->first])>{{ $u }}</span>@endforeach<span class="more">{{ setting('about.universities_more') }}</span></div>
   </div>
   <div class="sa-card"><h3>{{ setting('about.countries_title') }}</h3>
    <div class="sa-pills">@foreach (setting('about.countries', []) as $c)<span>{{ $c }}</span>@endforeach<span class="more">{{ setting('about.countries_more') }}</span></div>
   </div>
  </div>
 </div>
</div></section>

<!-- VISION & MISSION -->
<section><div class="sa-w">
 <div class="sa-vm">
  <div class="v"><span aria-hidden="true" class="sa-dia"></span><h2>رؤيتنا</h2><p>{{ setting('about.vision') }}</p></div>
  <div class="m"><span aria-hidden="true" class="sa-dia"></span><h2>رسالتنا</h2><p>{{ setting('about.mission') }}</p></div>
 </div>
</div></section>

<!-- HEAD OF TRAINING -->
<section id="lead" class="sa-soft"><div class="sa-w sa-lead">
 <div class="pic"><div aria-hidden="true" class="sa-deco"></div><img src="{{ media_url($lead?->image) }}" alt="{{ $lead?->name }}"></div>
 <div class="tx">
  <p class="sa-eb">{{ setting('about.lead_eyebrow') }}</p>
  <h2>{{ $lead?->name }}</h2>
  <p class="role">{{ $lead?->years }} سنة خبرة · <bdi dir="ltr">{{ \Illuminate\Support\Str::before((string) $lead?->title, ' · ') }}</bdi></p>
  <blockquote><span aria-hidden="true">”</span>{{ $lead?->quote }}</blockquote>
  <p>{{ $lead?->bio }}</p>
 </div>
</div></section>

<!-- TRAINERS -->
<section id="trainers">
 <div class="sa-w" style="padding-bottom:40px">
  <div class="sa-head"><p class="sa-eb">{{ setting('about.trainers_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.trainers_title') }}</h2></div>
@if ($team->isNotEmpty())
  <div class="sa-trs">
@foreach ($team as $t)
   <div class="sa-tr"><div class="ph"><img src="{{ media_url($t->image) }}" alt="{{ $t->name }}" loading="lazy"></div><div class="t"><b>{{ $t->name }}</b><span>{{ \Illuminate\Support\Str::before((string) $t->title, ' · ') }}</span></div></div>
@endforeach
  </div>
@endif
 </div>
@if ($pastTrainers->isNotEmpty())
 <div class="sa-w sa-past" id="past-trainers">
  <div class="sa-past-h"><h3>{{ setting('about.past_trainers_title') }}</h3><p>{{ $pastTrainers->count() }} مدرب درّبوا في سينيور على مر السنين</p></div>
  <div @class(['sa-pts', 'folded' => $pastTrainers->count() > 18]) id="pts">
@foreach ($pastTrainers as $p)
   <article class="sa-pt">
    <div class="pic">@if ($p->image)<img src="{{ media_url($p->image) }}" alt="{{ $p->name }}" loading="lazy">@else<span aria-hidden="true">{{ mb_substr(trim(\Illuminate\Support\Str::after($p->name, '.')), 0, 1) }}</span>@endif</div>
    <b>{{ $p->name }}</b>
    @if ($p->track)<span class="trk">{{ $p->track }}</span>@endif
@if ($p->linkedin)
    <a class="li" href="{{ $p->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn: {{ $p->name }}" title="LinkedIn"><svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg></a>
@endif
   </article>
@endforeach
  </div>
@if ($pastTrainers->count() > 18)
  <div class="sa-more"><button type="button" id="pts-more" aria-controls="pts" aria-expanded="false">اعرض كل المدربين ({{ $pastTrainers->count() }})</button></div>
@endif
 </div>
@endif
</section>

<!-- PARTNERS -->
<section class="sa-soft" id="partners"><div class="sa-w">
 <div class="sa-head" style="margin-bottom:44px"><p class="sa-eb">{{ setting('about.partners_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.partners_title') }}</h2></div>
 @if ($hti)
 <div class="sa-hti">
  <div class="mark" aria-hidden="true">{{ $hti->name }}</div>
  <div class="in"><small>{{ $hti->badge }}</small><h3>{{ $hti->full_name }}</h3>
   <div class="row">@foreach ($hti->highlights ?? [] as $h)<div><b>{{ $h['value'] ?? '' }}</b><span>{{ $h['label'] ?? '' }}</span></div>@endforeach</div>
  </div>
 </div>
 <div class="sa-cta">
  <div><h3>{{ $hti->cta_title }}</h3><p>{{ $hti->cta_text }}</p></div>
  <a class="sa-btn sa-red" href="/#contact">كلمنا</a>
 </div>
@endif
</div></section>

<!-- FROM HALL TO COMPANIES -->
<section><div class="sa-w">
 <div class="sa-hh">
  <div><p class="sa-eb">{{ setting('about.alumni_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.alumni_title') }}</h2></div>
  <p>{{ setting('about.alumni_text') }}</p>
 </div>
 <div class="sa-cos">@foreach (setting('about.alumni_companies', []) as $co)<div dir="ltr">{{ $co }}</div>@endforeach</div>

@if ($stories->isNotEmpty())
 <div id="stories">
  <div class="sa-sts-h">
   <div><p class="sa-eb">من LinkedIn مباشرة</p><h3>{{ $stories->count() }} قصة نجاح، وجنب كل واحدة الإثبات</h3></div>
   <p>كل قصة معاها الـ screenshot بتاع LinkedIn اللي فيه الوظيفة والشركة. دوس على أي كارت وهيفتحلك الصورة كاملة.</p>
  </div>
  <div class="sa-sts">
@foreach ($stories as $s)
   <a class="sa-st" href="{{ media_url($s->proof) }}" target="_blank" rel="noopener">
    <div class="hd">
     <span class="n" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
     <div class="who"><b>{{ $s->name ?: 'خريج من سينيور' }}</b><span>{{ $s->title }}</span></div>
     <span class="co">{{ $s->company }}</span>
    </div>
    <div class="shot"><img src="{{ media_url($s->proof) }}" alt="إثبات: {{ $s->name }} · {{ $s->title }} في {{ $s->company }}" loading="lazy"></div>
    <div class="ft"><span>LinkedIn</span><b>شوف الإثبات ↗</b></div>
   </a>
@endforeach
  </div>
 </div>
@endif

@if ($hires)
 <div class="sa-roll-w" id="honor-roll">
  <div class="sa-roll-h">
   <div><p class="sa-eb">{{ setting('about.hires_eyebrow') }}</p><h3>{{ setting('about.hires_title') }}</h3></div>
   <p>{{ setting('about.hires_text') }}</p>
  </div>
  <div class="sa-roll">
   <table>
    <thead><tr><th>#</th><th>الاسم</th><th>الوظيفة</th><th>الشركة</th></tr></thead>
    <tbody>
@foreach ($hires as $h)
     <tr @class(['top' => ! empty($h['top'])])>
      <td>{{ $loop->iteration }}</td>
      <td><b>{{ $h['name'] ?? '' }}</b></td>
      <td dir="ltr" style="text-align:right">{{ $h['role'] ?? '' }}</td>
      <td><span class="co" dir="ltr">{{ $h['company'] ?? '' }}</span>@if (! empty($h['before']))<s dir="ltr" style="text-align:right">{{ $h['before'] }}</s><span class="moved">اتنقل لشغل جديد</span>@endif</td>
     </tr>
@endforeach
    </tbody>
   </table>
  </div>
  <div class="sa-roll-f"><span><i aria-hidden="true"></i>أبرز جهات التوظيف · والمشطوب هو الشغل اللي كان فيه قبل ما يتنقل</span><span>{{ setting('about.hires_updated') }}</span></div>
 </div>
@endif
</div></section>

@if ($quotes || $polls)
<!-- VERIFIED FEEDBACK -->
<section class="sa-dark" id="feedback"><div class="sa-w">
 <div class="sa-head"><p class="sa-eb">{{ setting('about.proof_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.proof_title') }}</h2><p style="color:#b5b5b5;font-size:17px;line-height:1.9">{{ setting('about.proof_text') }}</p></div>
 <div class="sa-qs">
@foreach ($quotes as $q)
  <article class="sa-q">
   <blockquote dir="auto">{{ $q['text'] ?? '' }}</blockquote>
   <footer>
    <div><b dir="ltr">{{ $q['name'] ?? '' }}</b><small>{{ $q['meta'] ?? '' }}</small></div>
    <div class="sa-src"><span>{{ $q['source'] ?? '' }}</span>@if (! empty($q['proof']))<a class="sa-proof" href="{{ media_url($q['proof']) }}" target="_blank" rel="noopener">شوف الأصل ↗</a>@endif</div>
   </footer>
  </article>
@endforeach
 </div>

@if ($polls)
 <div class="sa-sub-h"><h3>{{ setting('about.polls_title') }}</h3><p>{{ setting('about.polls_text') }}</p></div>
 <div class="sa-polls">
@foreach ($polls as $p)
  <div class="sa-poll">
   <p>{{ $p['question'] ?? '' }}</p>
   <div class="v"><span>{{ $p['label'] ?? '' }}</span><b>{{ $p['value'] ?? '' }}%</b></div>
   <i><s style="width:{{ min(100, (int) ($p['value'] ?? 0)) }}%"></s></i>
   <footer><span>{{ $p['votes'] ?? '' }} صوت</span>@if (! empty($p['proof']))<a class="sa-proof" href="{{ media_url($p['proof']) }}" target="_blank" rel="noopener">شوف التصويت ↗</a>@endif</footer>
  </div>
@endforeach
 </div>
@endif

@if (setting('about.how_text'))
 <div class="sa-how"><span aria-hidden="true" class="sa-dia"></span><div><h3>{{ setting('about.how_title') }}</h3><p>{{ setting('about.how_text') }}</p></div></div>
@endif
</div></section>
@endif

@if ($certs)
<!-- CERTIFICATES -->
<section><div class="sa-w">
 <div class="sa-head" style="margin-bottom:36px"><p class="sa-eb">من الكورس للشهادة</p><h2 class="sa-h2">{{ setting('about.certs_title') }}</h2></div>
 <div class="sa-certs">
@foreach ($certs as $c)
  <a class="sa-cert" href="{{ media_url($c['proof'] ?? '') }}" target="_blank" rel="noopener"><img src="{{ media_url($c['proof'] ?? '') }}" alt="{{ $c['cert'] ?? '' }}" loading="lazy"><div><b>{{ $c['cert'] ?? '' }}</b><span>{{ $c['name'] ?? '' }}</span></div></a>
@endforeach
 </div>
</div></section>
@endif

<!-- GALLERY -->
<section class="sa-soft"><div class="sa-w">
 <div class="sa-head" style="margin-bottom:44px"><p class="sa-eb">{{ setting('about.gallery_eyebrow') }}</p><h2 class="sa-h2">{{ setting('about.gallery_title') }}</h2></div>
 <div class="sa-gal">
@foreach ($gallery as $g)
  <figure><img src="{{ media_url($g->image) }}" alt="" loading="lazy"><figcaption>{{ $g->title }}</figcaption></figure>
@endforeach
 </div>
</div></section>

<!-- CLOSING -->
<section class="sa-end">
 <div aria-hidden="true" class="sa-deco" style="width:360px;height:360px;left:-120px;top:-120px;border:2px solid #c93a3a"></div>
 <div class="sa-w"><h2>{{ setting('about.closing_title') }}</h2><a class="sa-btn sa-wht" href="/courses">شوف الكورسات</a></div>
</section>

</div>
@endsection

@push('scripts')
@verbatim
<script>
{
/* past trainers: the first 18 show, the button opens the rest */
const more = document.getElementById('pts-more');
if (more) more.addEventListener('click', () => {
  document.getElementById('pts').classList.remove('folded');
  more.parentElement.remove();
});
}
</script>
@endverbatim
@endpush
