<!doctype html>   
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#14532d"><title>Hypervic Trucking Services</title>
<style>
*{box-sizing:border-box}
:root{color-scheme:light;--green:#166534;--dark-green:#14532d;--accent-green:#22c55e;--light-green:#f0fdf4;--text:#1f2937}
body{margin:0;font-family:Inter,"Segoe UI",Arial,sans-serif;background:#f3f5f7;color:var(--text)}
.hidden{display:none!important}
label{display:block;font-weight:600;margin-top:10px}
input,select{width:100%;padding:11px;margin:6px 0 10px;border:1px solid #ccd1d1;border-radius:7px;font:inherit}
input:focus,select:focus{outline:2px solid #86efac;outline-offset:1px;border-color:var(--green)}
button{border:0;border-radius:7px;padding:10px 14px;cursor:pointer;font:inherit}
.primary{background:var(--green);color:#fff}.primary:hover{background:var(--dark-green)}
.success{background:#239b56;color:#fff}.danger{background:#c0392b;color:#fff}
.linkbtn{background:none;color:var(--green);padding:8px 0}.error{color:#c0392b}.ok{color:#239b56}
.message-actions{gap:9px}.message-actions button[hidden]{display:none}.message-actions .message-secondary{background:#f1f5f9!important;color:#334155!important}.message-box.is-confirm .message-icon{background:#fee2e2;color:#b91c1c}.message-box.is-confirm #messageConfirm{background:#b91c1c}
.message-layer{position:fixed;z-index:20;inset:0;display:grid;place-items:center;padding:20px;background:#0f172a80;backdrop-filter:blur(3px)}.message-box{width:min(100%,440px);padding:24px;border:1px solid #e2e8f0;border-radius:18px;background:#fff;box-shadow:0 24px 70px #0f172a38;animation:message-in .18s ease-out}.message-head{display:flex;align-items:center;gap:13px;margin-bottom:14px}.message-icon{display:grid;width:42px;height:42px;flex:none;place-items:center;border-radius:50%;background:#dcfce7;color:#166534;font-weight:800}.message-box.is-error .message-icon{background:#fee2e2;color:#b91c1c}.message-box.is-info .message-icon{background:#dbeafe;color:#1d4ed8}.message-title{margin:0;color:#111827;font-size:1.12rem}.message-text{margin:0 0 20px;color:#475569;line-height:1.55;white-space:pre-wrap;overflow-wrap:anywhere;max-height:min(45vh,360px);overflow:auto}.message-actions{display:flex;justify-content:flex-end}.message-actions button{min-width:96px;background:#166534;color:#fff;font-weight:700}.message-box.is-error .message-actions button{background:#b91c1c}.message-box.is-info .message-actions button{background:#1d4ed8}@keyframes message-in{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.login-page{height:100vh;min-height:620px;display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);background:var(--light-green);overflow:hidden}
.brand-panel{position:relative;isolation:isolate;display:flex;flex-direction:column;align-items:flex-start;min-height:0;overflow:hidden;padding:clamp(48px,8vh,92px) clamp(36px,6vw,88px) clamp(44px,7vh,76px);color:#fff;background:#14532d url("assets/hypervic-login-background.png") center/cover no-repeat}
.brand-panel:before{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(90deg,#052e16d9,#052e1699 72%,#052e167a),linear-gradient(0deg,#052e1640,transparent 55%)}
.brand-header{margin:0 0 clamp(20px,3vh,30px)}
.brand-logo{display:block;width:min(176px,70%);height:auto;filter:drop-shadow(0 3px 14px #052e1640)}
.brand-intro .eyebrow{font-size:.76rem;font-weight:700;letter-spacing:.16em;color:#bbf7d0}
.brand-intro h2{max-width:650px;margin:10px 0;font-size:clamp(2rem,3.45vw,3.1rem);line-height:1.08;letter-spacing:-.04em}
.brand-intro p{margin:0;color:#e5f7eb;font-size:clamp(1rem,1.4vw,1.15rem)}
.service-highlights{display:flex;flex-wrap:wrap;gap:14px 24px;margin:auto 0 0;padding-top:clamp(34px,7vh,76px);list-style:none}
.service-highlights li{display:flex;align-items:center;gap:9px;color:#f0fdf4;font-size:.88rem;font-weight:600}
.service-highlights svg{width:21px;height:21px;flex:none;color:#86efac}
.login-side{display:flex;flex-direction:column;align-items:center;justify-content:center;min-width:0;padding:28px clamp(18px,3vw,42px);background:#fff}
.auth-card{width:min(100%,390px);padding:28px 30px 24px;border:1px solid #e5eee7;border-radius:20px;background:#fff;box-shadow:0 18px 48px #14532d16}
.auth-logo{display:block;width:min(166px,72%);height:auto;margin:0 auto 15px}
.auth-card h1,.auth-card h2{margin:0 0 6px;text-align:center;color:#111827;font-size:1.55rem;letter-spacing:-.03em}
.auth-subtitle{margin:0 0 20px;text-align:center;color:#6b7280;font-size:.94rem}
.auth-card label{margin:0 0 7px;font-size:.9rem;color:#374151}
.input-wrap{position:relative;margin-bottom:13px}
.input-wrap>svg{position:absolute;top:50%;left:14px;width:19px;height:19px;transform:translateY(-50%);color:var(--green);pointer-events:none}
.input-wrap input{height:48px;margin:0;padding:0 46px;border:1px solid #d1d5db;border-radius:11px;background:#fff;transition:border-color .18s,box-shadow .18s}
.input-wrap input:focus{outline:0;border-color:var(--green);box-shadow:0 0 0 4px #22c55e20}
.password-toggle{position:absolute;top:50%;right:10px;display:grid;width:34px;height:34px;place-items:center;transform:translateY(-50%);padding:0;border-radius:8px;background:transparent;color:#6b7280}
.password-toggle:hover{background:var(--light-green);color:var(--green)}
.password-toggle svg{width:19px;height:19px}
.auth-submit{width:100%;min-height:48px;margin-top:2px;border-radius:11px;background:var(--dark-green);color:#fff;font-weight:700;box-shadow:0 7px 16px #14532d20;transition:background .18s,transform .18s,box-shadow .18s}
.auth-submit:hover{transform:translateY(-1px);background:#166534;box-shadow:0 10px 20px #14532d30}
.auth-submit:focus-visible,.auth-link:focus-visible,.password-toggle:focus-visible{outline:3px solid #86efac;outline-offset:3px}
.auth-switch{margin:17px 0 0;text-align:center;color:#6b7280;font-size:.88rem}
.auth-link{border:0;background:none;color:var(--green);font:inherit;font-weight:700;text-decoration:none}
.auth-link:hover{text-decoration:underline}
.auth-message{min-height:0;margin:0;text-align:center;font-size:.9rem}
.auth-message:not(:empty){min-height:1.35em;margin:10px 0 0}
.copyright{margin:14px 0 0;text-align:center;color:#9ca3af;font-size:.76rem}
.app-shell{min-height:100vh;background:#f3f6f4}.top{position:sticky;top:0;z-index:5;min-height:76px;background:#fff;color:var(--text);padding:12px clamp(18px,3vw,38px);display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0;box-shadow:0 2px 10px #0f172a08}
.top-brand{display:flex;align-items:center;gap:14px}.top-logo{display:block;width:170px;height:52px;object-fit:contain;object-position:left center}.top-divider{height:34px;width:1px;background:#e2e8f0}.top-caption{color:#64748b;font-size:.88rem}
.top-user{display:flex;align-items:center;gap:14px}.user-meta{text-align:right}.user-name{display:block;font-weight:700;font-size:.92rem}.role-label{display:block;color:#64748b;font-size:.76rem;text-transform:capitalize}.top-logout{background:#f0fdf4;color:#14532d;font-weight:700}.top-logout:hover{background:#dcfce7}
.wrap{display:flex;min-height:calc(100vh - 76px)}aside{position:sticky;top:76px;align-self:flex-start;width:246px;height:calc(100vh - 76px);flex:none;background:#14532d;padding:22px 14px}
.nav-brand{display:flex;align-items:center;padding:0 12px 22px;margin-bottom:12px;border-bottom:1px solid #ffffff20}.nav-brand img{width:100%;max-width:180px;height:54px;object-fit:contain;object-position:left center;filter:brightness(0) invert(1)}
#nav{display:flex;flex-direction:column;gap:6px}
aside button{display:flex;align-items:center;gap:12px;width:100%;min-height:46px;margin:0;padding:0 13px;border-radius:10px;background:transparent;color:#d1fae5;text-align:left;font-weight:600;transition:background .18s,color .18s}
aside button svg{width:19px;height:19px;flex:none}aside button:hover{background:#ffffff14;color:#fff}aside button.active{background:#ffffff20;color:#fff;box-shadow:inset 3px 0 #22c55e}
main{flex:1;min-width:0;padding:clamp(20px,3vw,36px)}.page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:24px}.page-heading h1{margin:0;color:#1f2937;font-size:clamp(1.45rem,2.4vw,2rem);letter-spacing:-.03em}.page-heading p{margin:7px 0 0;color:#64748b}
.cards,.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-bottom:22px}.customer-stat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.report-stat-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.stat-card{position:relative;overflow:hidden;min-height:130px;padding:18px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 2px 10px #0f172a06}.stat-card:after{content:"";position:absolute;right:-20px;bottom:-35px;width:100px;height:100px;border-radius:50%;background:var(--stat-tint,#f0fdf4)}.stat-top{display:flex;align-items:center;justify-content:space-between;color:#64748b;font-size:.82rem;font-weight:600}.stat-icon{display:grid;width:36px;height:36px;place-items:center;border-radius:11px;background:var(--stat-tint,#f0fdf4);color:var(--stat-color,#166534)}.stat-icon svg{width:19px;height:19px}.stat-card strong{position:relative;z-index:1;display:block;margin-top:12px;color:#1f2937;font-size:1.9rem;line-height:1}
.card,.panel,.truck{background:#fff;padding:20px;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 2px 10px #0f172a06}.panel{margin-bottom:20px}.panel h2,.panel h3{margin:0 0 14px;color:#1f2937}.section-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:22px 0 12px}.section-heading h2{margin:0;font-size:1.1rem}.section-heading a{color:#166534;font-size:.88rem;font-weight:700;text-decoration:none}
.data-table-wrap{width:100%;overflow-x:auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff}.data-table-wrap table{min-width:680px}.data-table-wrap th{background:#f8fafc;color:#64748b;font-size:.76rem;text-transform:uppercase;letter-spacing:.04em}.data-table-wrap td{color:#334155;font-size:.88rem}.data-table-wrap tr:last-child td{border-bottom:0}
.badge{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:999px;background:#f1f5f9;color:#475569;font-size:.75rem;font-weight:700;white-space:nowrap}.Available,.Approved{background:#dcfce7;color:#166534}.Pending{background:#fef3c7;color:#92400e}.Rejected,.Maintenance{background:#fee2e2;color:#b91c1c}.Reserved{background:#ffedd5;color:#c2410c}.Completed{background:#dbeafe;color:#1d4ed8}.Cancelled{background:#f1f5f9;color:#475569}.InUse{background:#dbeafe;color:#1d4ed8}
.empty-state{padding:24px;text-align:center;color:#64748b}.dashboard-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(280px,.85fr);gap:18px}.summary-list{display:grid;gap:12px}.summary-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding-bottom:11px;border-bottom:1px solid #f1f5f9}.summary-row:last-child{padding-bottom:0;border-bottom:0}.summary-row span{color:#475569}.summary-row strong{color:#1f2937}
.report-bars{display:grid;gap:14px}.report-bar-row{display:grid;grid-template-columns:minmax(110px,150px) 1fr 42px;align-items:center;gap:12px;color:#475569;font-size:.86rem}.report-bar-track{height:10px;overflow:hidden;border-radius:20px;background:#f1f5f9}.report-bar-fill{height:100%;border-radius:inherit;background:#22c55e}
.cards .card strong{font-size:30px}.formgrid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
table{width:100%;border-collapse:collapse}th,td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left}
main .primary{border-radius:9px;background:#166534;color:#fff}main .primary:hover{background:#14532d}main .success{border-radius:9px;background:#16a34a;color:#fff}main .danger{border-radius:9px;background:#dc2626;color:#fff}
main input,main select{border-color:#e2e8f0;border-radius:9px;background:#fff}main input:focus,main select:focus{border-color:#166534;outline:3px solid #22c55e25}
@media(max-width:1050px){.login-page{grid-template-columns:minmax(0,1.05fr) minmax(360px,.95fr)}.brand-panel{padding-right:34px;padding-left:34px}.brand-intro h2{font-size:clamp(1.9rem,3.2vw,2.7rem)}.service-highlights{gap:12px 16px}.service-highlights li{font-size:.8rem}}
@media(max-width:800px) and (min-width:701px){.login-page{grid-template-columns:minmax(0,.82fr) minmax(0,1.18fr)}.brand-panel{padding:52px 25px 42px}.brand-logo{width:148px}.brand-intro h2{font-size:1.9rem}.service-highlights{gap:10px;padding-top:34px}.service-highlights li{font-size:.74rem}.login-side{padding:22px 18px}.auth-card{padding:25px 24px 22px}}
@media(max-width:700px){.login-page{height:auto;min-height:100vh;display:flex;flex-direction:column;overflow:visible}.brand-panel{flex:none;min-height:0;padding:15px 22px 13px;background-position:center 48%}.brand-panel:before{background:linear-gradient(90deg,#052e16c9,#052e1699 72%,#052e167a),linear-gradient(0deg,#052e1650,transparent 65%)}.brand-header{margin:0 0 7px}.brand-logo{width:112px}.brand-intro .eyebrow{font-size:.58rem}.brand-intro h2{margin:4px 0;font-size:1.25rem}.brand-intro p{font-size:.78rem}.service-highlights{gap:7px 13px;margin:0;padding-top:10px}.service-highlights li{gap:5px;font-size:.66rem}.service-highlights svg{width:16px;height:16px}.login-side{flex:1;justify-content:flex-start;padding:14px 18px 12px;background:var(--light-green)}.auth-card{width:min(100%,390px);padding:20px 22px 18px;border-radius:18px}.auth-logo{width:142px;margin-bottom:11px}.auth-card h1,.auth-card h2{font-size:1.42rem}.auth-subtitle{margin-bottom:14px;font-size:.88rem}.auth-card label{font-size:.84rem}.input-wrap{margin-bottom:10px}.input-wrap input{height:44px}.auth-submit{min-height:45px}.auth-switch{margin-top:13px;font-size:.83rem}.copyright{margin-top:9px;font-size:.7rem}}
@media(max-width:380px){.brand-panel{padding:12px 18px 10px}.brand-logo{width:100px}.brand-intro h2{font-size:1.15rem}.service-highlights{gap:6px 9px}.service-highlights li{font-size:.61rem}.service-highlights svg{width:14px;height:14px}.login-side{padding:14px 14px 10px}.auth-card{padding:18px 17px 16px}}
@media(max-height:700px) and (min-width:701px){.login-page{min-height:600px}.brand-panel{padding-top:32px;padding-bottom:30px}.brand-header{margin-bottom:15px}.brand-logo{width:150px}.brand-intro h2{font-size:2rem}.service-highlights{padding-top:25px}.auth-card{padding-top:20px;padding-bottom:18px}.auth-logo{width:145px;margin-bottom:10px}.auth-subtitle{margin-bottom:14px}.auth-card label{margin-bottom:5px}.input-wrap{margin-bottom:10px}.input-wrap input{height:44px}.auth-submit{min-height:44px}.copyright{margin-top:8px}}
@media(max-width:1100px){.stat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:800px){.dashboard-grid{grid-template-columns:1fr}.stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.cards,.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.top{min-height:64px;padding:9px 14px}.top-logo{width:130px;height:42px}.top-divider,.top-caption{display:none}.top-user{gap:8px}.user-name{font-size:.82rem}.role-label{font-size:.7rem}.top-logout{padding:8px 10px;font-size:.82rem}.wrap{display:flex;flex-direction:column;min-height:calc(100vh - 64px)}aside{position:sticky;top:64px;z-index:4;width:100%;height:auto;padding:8px 10px;overflow-x:auto}.nav-brand{display:none}#nav{flex-direction:row;width:max-content;min-width:100%;gap:4px}aside button{width:auto;min-width:max-content;min-height:42px;padding:0 12px;font-size:.82rem}aside button.active{box-shadow:inset 0 -3px #22c55e}main{padding:18px 14px 28px}.page-heading{margin-bottom:18px}.stat-grid{gap:10px}.stat-card{min-height:116px;padding:14px}.stat-card strong{font-size:1.65rem}.stat-top{font-size:.76rem}.stat-icon{width:32px;height:32px}.cards,.grid{grid-template-columns:1fr}.panel{padding:15px}.formgrid{grid-template-columns:1fr}.report-bar-row{grid-template-columns:100px 1fr 32px;gap:8px}}
@media(max-width:380px){.top-logo{width:112px}.user-name{max-width:105px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.stat-card{padding:12px}.stat-top{font-size:.7rem}.stat-icon{width:29px;height:29px}}
/* Floating login composition */
html,body{min-height:100%;background:#052e16}
.login-page{position:relative;isolation:isolate;display:block;width:100%;height:100vh;height:100svh;min-height:560px;overflow:hidden;background:#052e16 url("assets/hypervic-login-background.png") center/cover no-repeat}
.brand-panel{position:absolute;z-index:0;inset:0;min-height:0;padding:0;background:transparent}
.brand-panel:before{content:"";position:absolute;inset:0;z-index:0;background:linear-gradient(90deg,#052e1640 0%,#052e1614 44%,#052e1666 100%),linear-gradient(0deg,#052e1652 0%,transparent 45%,#052e1626 100%)}
.brand-panel:after{content:"";position:absolute;z-index:1;inset:0;pointer-events:none;background:linear-gradient(135deg,#14532dcc 0 8%,transparent 8.1% 100%),linear-gradient(150deg,transparent 0 78%,#14532dcc 78.1% 83%,#166534df 83.1% 88%,#22c55eaa 88.1% 91%,transparent 91.1%);}
.brand-header,.brand-intro,.service-highlights{display:none}
.login-side{position:absolute;z-index:2;inset:0;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;min-width:0;padding:clamp(22px,5vh,56px) clamp(24px,8vw,120px);background:transparent}
.login-side:before{content:"";position:absolute;z-index:-1;inset:0;pointer-events:none;background:radial-gradient(ellipse at 96% 52%,#22c55e22,transparent 36%),linear-gradient(90deg,transparent 60%,#052e161f 100%)}
.auth-card{position:relative;width:min(100%,460px);padding:36px 38px 30px;border:1px solid #ffffffc9;border-radius:24px;background:rgba(255,255,255,.91);box-shadow:0 28px 80px #052e1652,0 5px 18px #052e1624;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)}
.auth-logo{width:min(178px,72%);margin:0 auto 19px}
.auth-card h1,.auth-card h2{font-size:1.72rem;color:#1f2937}
.auth-subtitle{margin-bottom:23px;color:#64748b}
.input-wrap input{border-color:#bbd5c4;background:rgba(255,255,255,.88)}
.input-wrap input:focus{border-color:#166534;box-shadow:0 0 0 4px #22c55e28}
.auth-submit{min-height:50px;background:#14532d}
.auth-switch{color:#64748b}
.auth-link{color:#166534}
.copyright{display:none}
@media(max-width:900px) and (min-width:701px){.login-side{padding-right:clamp(22px,4vw,54px)}.auth-card{width:min(100%,420px);padding:32px 30px 26px}}
@media(max-width:700px){
 .login-page{height:100vh;height:100svh;min-height:560px;display:block;overflow:auto;background-position:center}
 .brand-panel{position:absolute;inset:0;min-height:0;padding:0;background:transparent}
 .brand-panel:before{background:linear-gradient(180deg,#052e162e,#052e1645)}
 .brand-panel:after{background:linear-gradient(135deg,#14532dba 0 7%,transparent 7.1% 100%),linear-gradient(155deg,transparent 0 82%,#14532dcc 82.1% 87%,#166534df 87.1% 91%,#22c55eaa 91.1% 94%,transparent 94.1%)}
 .login-side{position:relative;inset:auto;min-height:100%;align-items:center;justify-content:center;padding:24px 16px}
 .login-side:before{background:radial-gradient(ellipse at 50% 50%,#052e164d,transparent 75%)}
 .auth-card{width:min(100%,440px);padding:27px 25px 23px;border-radius:22px}
 .auth-logo{width:155px;margin-bottom:15px}
 .auth-card h1,.auth-card h2{font-size:1.55rem}
 .auth-subtitle{margin-bottom:18px}
 .input-wrap{margin-bottom:12px}
 .input-wrap input{height:46px}
 .auth-submit{min-height:47px}
 .auth-switch{margin-top:15px}
}
@media(max-width:380px){.auth-card{padding:23px 19px 20px}.auth-logo{width:140px;margin-bottom:12px}.auth-subtitle{margin-bottom:15px}}
@media(max-height:700px) and (min-width:701px){.auth-card{padding-top:25px;padding-bottom:22px}.auth-logo{width:150px;margin-bottom:12px}.auth-subtitle{margin-bottom:15px}.input-wrap{margin-bottom:10px}.input-wrap input{height:44px}.auth-submit{min-height:45px}}
/* Responsive application layout */
@media(max-width:900px){
 .app-shell,.wrap,main{min-width:0}
 .wrap{display:block;min-height:calc(100vh - 76px)}
 aside{position:sticky;top:76px;z-index:4;width:100%;height:auto;padding:8px 12px;overflow-x:auto;overscroll-behavior-x:contain}
 .nav-brand{display:none}
 #nav{display:flex;flex-direction:row;width:max-content;min-width:100%;gap:5px}
 aside button{width:auto;min-width:max-content;min-height:42px;padding:0 12px;font-size:.84rem}
 aside button.active{box-shadow:inset 0 -3px #22c55e}
 main{width:100%;padding:22px clamp(14px,3vw,28px) 32px}
 .dashboard-grid{grid-template-columns:minmax(0,1fr)}
 .page-heading{gap:12px;flex-wrap:wrap}
 .page-heading>div:last-child{display:flex;flex-wrap:wrap;gap:8px}
 .section-heading{flex-wrap:wrap}
 .data-table-wrap{max-width:100%;overscroll-behavior-x:contain}
 .summary-row{min-width:0;overflow-wrap:anywhere}
}
@media(max-width:700px){
 .top{min-height:62px;padding:8px 12px;gap:10px}
 .top-brand{min-width:0}.top-logo{width:clamp(96px,30vw,132px);height:40px}
 .top-user{min-width:0;gap:7px}.user-meta{min-width:0}.user-name{max-width:34vw;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
 .wrap{min-height:calc(100vh - 62px)}
 aside{top:62px;padding:7px 9px}
 #nav{min-width:max-content}
 aside button{min-height:40px;padding:0 10px;font-size:.8rem}
 main{padding:16px 12px 26px}
 .page-heading h1{font-size:1.55rem}.page-heading p{font-size:.9rem}
 .stat-grid,.customer-stat-grid,.report-stat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .cards,.grid{grid-template-columns:minmax(0,1fr)}
 .formgrid{grid-template-columns:minmax(0,1fr)}
 .panel{min-width:0;padding:14px}
 .summary-row{align-items:flex-start;flex-direction:column;gap:8px}
 .summary-row>div{max-width:100%;overflow-wrap:anywhere}
 .report-bar-row{grid-template-columns:minmax(78px,100px) minmax(0,1fr) 28px;font-size:.77rem}
 .message-layer{padding:12px}.message-box{padding:20px 17px;border-radius:16px}
 .message-actions{flex-wrap:wrap}.message-actions button{flex:1;min-width:84px}
}
@media(max-width:380px){
 .top{padding-right:8px;padding-left:8px}.top-logo{width:92px;height:36px}.user-name{max-width:27vw}.top-logout{padding:7px 8px;font-size:.78rem}
 aside{padding-right:6px;padding-left:6px}aside button{padding:0 8px;font-size:.75rem}
 main{padding-right:9px;padding-left:9px}.stat-grid,.customer-stat-grid,.report-stat-grid{gap:8px}.stat-card{padding:10px}.stat-top{font-size:.67rem}
 .auth-card{padding-right:17px;padding-left:17px}
}
@media(max-width:900px) and (min-width:701px){.top{gap:14px}.top-logo{width:145px}.top-user{gap:10px}}

.nav-toggle{display:none;flex:none;width:42px;height:42px;padding:9px;background:#f0fdf4;color:#14532d;border:1px solid #dcfce7;border-radius:10px}
.nav-toggle svg{display:block;width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}
@media(max-width:900px){.nav-toggle{display:grid;place-items:center}.top{justify-content:flex-start}.top-user{margin-left:auto}aside#mobileNavigation{display:none}#app.nav-open aside#mobileNavigation{display:block;position:fixed;top:62px;left:0;right:0;z-index:9;width:100%;height:auto;max-height:calc(100dvh - 62px);padding:12px;overflow-y:auto;overflow-x:hidden;border-top:1px solid #ffffff26;box-shadow:0 16px 30px #052e1640}#app.nav-open #nav{display:flex;width:100%;min-width:0;flex-direction:column;gap:5px}#app.nav-open aside button{width:100%;min-width:0;justify-content:flex-start;min-height:46px;padding:0 14px}#app.nav-open aside button.active{box-shadow:inset 3px 0 #22c55e}}
@media(max-width:700px){#app.nav-open aside#mobileNavigation{top:62px}}

@media(max-width:900px){
 #app #nav{display:flex;width:100%;min-width:0;flex-direction:column;gap:5px}
 #app aside#mobileNavigation button{width:100%;min-width:0;justify-content:flex-start;min-height:46px;padding:0 14px}
 aside#mobileNavigation{display:block;position:fixed;top:62px;left:0;right:0;z-index:9;width:100%;height:auto;max-height:calc(100dvh - 62px);padding:12px;overflow-y:auto;overflow-x:hidden;opacity:0;visibility:hidden;transform:translateY(-9px);pointer-events:none;transition:opacity .34s ease,transform .4s ease,visibility 0s linear .4s}
 #app.nav-open aside#mobileNavigation{opacity:1;visibility:visible;transform:translateY(0);pointer-events:auto;transition:opacity .34s ease,transform .4s ease,visibility 0s}
 .nav-toggle{transition:background-color .18s ease,box-shadow .18s ease,transform .18s ease}
 .nav-toggle:hover{transform:translateY(-1px);box-shadow:0 3px 8px #14532d22}
 #app.nav-open .nav-toggle{background:#dcfce7;box-shadow:inset 0 0 0 1px #bbf7d0}
}
@media(prefers-reduced-motion:reduce){aside#mobileNavigation,.nav-toggle{transition:none!important}}

@media(max-width:700px){
 .reservation-table-wrap{overflow-x:hidden;border:0;background:transparent}
 .reservation-table{display:block;min-width:0!important;width:100%}
 .reservation-table thead{display:none}
 .reservation-table tbody{display:grid;gap:10px}
 .reservation-table tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));overflow:hidden;border:1px solid #dbe5df;border-radius:12px;background:#fff;box-shadow:0 2px 8px #0f172a08}
 .reservation-table tbody td{display:flex;min-width:0;flex-direction:column;justify-content:center;gap:3px;padding:9px 10px;border-bottom:1px solid #f1f5f9;overflow-wrap:anywhere;font-size:.82rem}
 .reservation-table tbody td:before{content:attr(data-label);color:#64748b;font-size:.66rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
 .reservation-table tbody td.reservation-actions{grid-column:1/-1;display:flex;flex-direction:row;flex-wrap:wrap;gap:6px;border-bottom:0}
 .reservation-table tbody td.reservation-actions:before{width:100%;margin-bottom:2px}
 .reservation-actions button{padding:8px 9px;font-size:.76rem}
}
@media(max-width:380px){.reservation-table tbody td{padding:8px;font-size:.78rem}.reservation-actions button{padding:7px;font-size:.72rem}}

@media(max-width:700px){
 .reservation-table tbody tr{grid-template-columns:repeat(2,minmax(0,1fr))}
 .reservation-table tbody td:nth-child(4),.reservation-table tbody td:nth-child(5),.reservation-table tbody td:nth-child(6){display:none}
 .reservation-table tbody td{padding:7px 9px;font-size:.8rem}
 .reservation-table tbody td:before{font-size:.62rem}
 .reservation-table tbody td.reservation-actions{padding-top:7px}
 .reservation-view-button{order:1;margin-left:auto}
}

.reservation-detail-layer{position:fixed;z-index:30;inset:0;display:grid;place-items:center;padding:18px;background:#0f172a80;backdrop-filter:blur(3px)}
.reservation-detail-card{width:min(100%,560px);max-height:min(86vh,720px);overflow:auto;padding:22px;border:1px solid #e2e8f0;border-radius:18px;background:#fff;box-shadow:0 24px 70px #0f172a38;animation:message-in .22s ease-out}
.reservation-detail-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid #e2e8f0}
.reservation-detail-head span{color:#64748b;font-size:.7rem;font-weight:800;letter-spacing:.08em}
.reservation-detail-head h2{margin:4px 0 0;color:#1f2937;font-size:1.35rem}
.reservation-detail-head button{width:36px;height:36px;padding:0;background:#f1f5f9;color:#475569;font-size:1.4rem}
.reservation-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.reservation-detail-field{min-width:0;padding:11px 12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;overflow-wrap:anywhere}
.reservation-detail-field span{display:block;margin-bottom:4px;color:#64748b;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em}
.reservation-detail-field strong{color:#1f2937;font-size:.88rem;font-weight:600;white-space:pre-wrap}
.reservation-detail-field.wide{grid-column:1/-1}
.reservation-detail-card footer{display:flex;align-items:center;justify-content:flex-start;flex-wrap:wrap;gap:10px;margin-top:16px}.reservation-detail-actions{display:flex;flex-wrap:wrap;gap:7px}.reservation-detail-actions button{font-size:.82rem}.reservation-no-actions{color:#64748b;font-size:.82rem}
@media(max-width:480px){.reservation-detail-layer{padding:10px}.reservation-detail-card{padding:17px;border-radius:15px}.reservation-detail-grid{grid-template-columns:1fr;gap:8px}.reservation-detail-field.wide{grid-column:auto}}
@media(prefers-reduced-motion:reduce){.reservation-detail-card{animation:none}}

@media(max-width:900px){
 .top{justify-content:flex-start}
 .top-brand{order:1}
 .top-user{order:2;margin-left:auto}
 .nav-toggle{order:3}
 .top-divider,.top-caption{display:none}
 .top-logout{display:none}
}

.theme-toggle{display:grid;flex:none;width:40px;height:40px;place-items:center;padding:8px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;color:#334155;transition:background-color .18s,border-color .18s,color .18s}
.theme-toggle:hover{background:#f0fdf4;color:#14532d}.theme-toggle svg{width:21px;height:21px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
html[data-theme="dark"]{color-scheme:dark;--text:#edf4ee;--light-green:#14251a}
html[data-theme="dark"] body,html[data-theme="dark"] .app-shell{background:#0d1711;color:#edf4ee}
html[data-theme="dark"] .top,html[data-theme="dark"] .panel,html[data-theme="dark"] .card,html[data-theme="dark"] .truck,html[data-theme="dark"] .data-table-wrap,html[data-theme="dark"] .stat-card,html[data-theme="dark"] .message-box,html[data-theme="dark"] .reservation-detail-card{background:#14221a;color:#edf4ee;border-color:#2b4334}
html[data-theme="dark"] .top{border-bottom-color:#2b4334;box-shadow:0 2px 10px #0005}
html[data-theme="dark"] .top-caption,html[data-theme="dark"] .role-label,html[data-theme="dark"] .page-heading p,html[data-theme="dark"] .summary-row span,html[data-theme="dark"] .report-bar-row,html[data-theme="dark"] .auth-subtitle{color:#afbeaf}
html[data-theme="dark"] .stat-top{color:#e3ece4}
html[data-theme="dark"] .top-divider{background:#294434}
html[data-theme="dark"] .user-name,html[data-theme="dark"] .page-heading h1,html[data-theme="dark"] .panel h2,html[data-theme="dark"] .panel h3,html[data-theme="dark"] .summary-row strong,html[data-theme="dark"] .stat-card strong,html[data-theme="dark"] .reservation-detail-head h2,html[data-theme="dark"] .reservation-detail-field strong,html[data-theme="dark"] .message-title{color:#f3f8f3}
html[data-theme="dark"] .data-table-wrap table,html[data-theme="dark"] table{color:#edf4ee}
html[data-theme="dark"] th{background:#1c3023;color:#d8e5da;border-color:#2b4334}
html[data-theme="dark"] td{color:#d7e2d8;border-color:#2b4334}
html[data-theme="dark"] .data-table-wrap tr:last-child td{border-color:transparent}
html[data-theme="dark"] input,html[data-theme="dark"] select,html[data-theme="dark"] main input,html[data-theme="dark"] main select{background:#0d1912;color:#edf4ee;border-color:#385440}
html[data-theme="dark"] input::placeholder{color:#afbeaf}
html[data-theme="dark"] .theme-toggle{background:#1b3022;color:#c9e9b4;border-color:#385440}
html[data-theme="dark"] .theme-toggle:hover{background:#294434}
html[data-theme="dark"] .top-logout{background:#1d3a29;color:#c9efd2}
html[data-theme="dark"] .badge{background:#24372a;color:#d6e3d7}
html[data-theme="dark"] .Available,html[data-theme="dark"] .Approved{background:#1c4530;color:#b7f0c7}
html[data-theme="dark"] .Pending{background:#493918;color:#f7d98d}
html[data-theme="dark"] .Rejected,html[data-theme="dark"] .Maintenance{background:#482729;color:#f5b7b7}
html[data-theme="dark"] .Reserved{background:#50331e;color:#f4c59a}
html[data-theme="dark"] .Completed,html[data-theme="dark"] .InUse{background:#233b34;color:#b5e6d1}
html[data-theme="dark"] .Cancelled{background:#294434;color:#cbd5e1}
html[data-theme="dark"] .reservation-detail-field{background:#0d1912;border-color:#2b4334}
html[data-theme="dark"] .reservation-detail-field span,html[data-theme="dark"] .reservation-detail-head span,html[data-theme="dark"] .reservation-no-actions{color:#afbeaf}
html[data-theme="dark"] .reservation-detail-head{border-color:#2b4334}
html[data-theme="dark"] .reservation-detail-head button{background:#24372a;color:#e2eee4}
html[data-theme="dark"] .message-text{color:#cbd5e1}
html[data-theme="dark"] .message-actions .message-secondary{background:#24372a!important;color:#d6e3d7!important}
html[data-theme="dark"] .auth-card{background:rgba(20,34,26,.97);border-color:#385440}
html[data-theme="dark"] .auth-card h1,html[data-theme="dark"] .auth-card h2{color:#f3f8f3}
html[data-theme="dark"] .input-wrap input{background:#0d1912;color:#edf4ee;border-color:#385440}
html[data-theme="dark"] .auth-card label{color:#cbd5e1}
html[data-theme="dark"] .login-side{background:transparent}
html[data-theme="dark"] .reservation-table tbody tr{background:#14221a;border-color:#2b4334}
html[data-theme="dark"] .reservation-table tbody td{border-color:#2b4334;color:#d7e2d8}
html[data-theme="dark"] .top-logo,html[data-theme="dark"] .auth-logo{filter:brightness(0) invert(1)}
@media(max-width:900px){.theme-toggle{order:2;width:38px;height:38px;padding:7px}.top-user{order:3}.nav-toggle{order:4}}
#themeToggle{display:none}
@media(max-width:380px){.theme-toggle{width:34px;height:34px;padding:6px}.theme-toggle svg{width:19px;height:19px}}

html[data-theme="dark"] .stat-icon{background:#1c3023;color:#a7e3b7}
html[data-theme="dark"] .stat-card:after{background:#1c3023}
html[data-theme="dark"] .report-bar-track{background:#26382b}
html[data-theme="dark"] .summary-row{border-color:#2b4334}
html[data-theme="dark"] .empty-state,html[data-theme="dark"] .linkbtn{color:#afbeaf}
.login-theme-toggle{position:absolute;z-index:5;top:18px;right:18px}
@media(max-width:700px){.login-theme-toggle{top:12px;right:12px}}

@media(max-width:700px){
 .abuse-table-wrap{overflow-x:hidden;border:0;background:transparent}
 .abuse-table{display:block;min-width:0!important;width:100%}
 .abuse-table thead{display:none}
 .abuse-table tbody{display:grid;gap:8px}
 .abuse-table tbody tr.abuse-event-row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));overflow:hidden;border:1px solid #dbe5df;border-radius:11px;background:#fff}
 .abuse-table tbody td{display:flex;min-width:0;flex-direction:column;justify-content:center;gap:3px;padding:7px 9px;border-bottom:1px solid #f1f5f9;overflow-wrap:anywhere;font-size:.78rem}
 .abuse-table tbody td:before{content:attr(data-label);color:#64748b;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
 .abuse-table tbody td[data-label="User"],.abuse-table tbody td[data-label="Reason"],.abuse-table tbody td.abuse-event-actions{grid-column:1/-1}
 .abuse-table tbody td.abuse-event-actions{display:flex;flex-direction:row;flex-wrap:wrap;gap:5px;border-bottom:0}
 .abuse-table tbody td.abuse-event-actions:before{width:100%}
 .abuse-event-actions button{padding:7px 8px;font-size:.72rem}
}
html[data-theme="dark"] .abuse-table tbody tr.abuse-event-row{background:#14221a;border-color:#2b4334}
html[data-theme="dark"] .abuse-table tbody td{border-color:#2b4334;color:#d7e2d8}

@media(max-width:700px){
 .abuse-table tbody td:nth-child(4),.abuse-table tbody td:nth-child(5),.abuse-table tbody td:nth-child(6){display:none}
 .abuse-event-actions{justify-content:flex-end}
 .abuse-event-actions .primary{margin-left:auto}
}

#menuThemeToggle{margin-top:5px;border-top:1px solid #ffffff24;border-radius:8px;background:#ffffff0b;color:#ecfdf5}
#menuThemeToggle:hover{background:#ffffff18;color:#fff}
#menuThemeToggle svg{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
html[data-theme="dark"] #menuThemeToggle{background:#ffffff0b;color:#ecfdf5}
html[data-theme="dark"] #menuThemeToggle:hover{background:#ffffff18}
aside .nav-brand{display:none}
</style></head><body>
<div id="login" class="login-page">
 <button id="loginThemeToggle" class="theme-toggle login-theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode" onclick="toggleTheme()"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 15.2A8.5 8.5 0 0 1 8.8 3.5 8.7 8.7 0 1 0 20.5 15.2Z"/></svg></button>
 <section class="brand-panel" aria-label="Hypervic Trucking Services">
  <div class="brand-header"><img class="brand-logo" src="assets/hypervic-logo-white.png?v=transparent-20261202-4" alt="Hypervic Trucking Services"></div>
  <div class="brand-intro"><span class="eyebrow">HYPERVIC TRUCKING SERVICES</span><h2>Moving your business forward.</h2><p>Your Trusted Partner in Truck Rental Services.</p></div>
  <ul class="service-highlights">
   <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 19 6v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>Safe and Reliable Transport</li>
   <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 12H3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h2v-7Zm16 0h1a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-2v-7Zm0 7a5 5 0 0 1-5 3h-2"/></svg>24/7 Customer Support</li>
   <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/><path d="m6 11 2 2 4-4"/></svg>On-Time Delivery</li>
  </ul>
 </section>
 <section class="login-side">
  <div class="auth-card">
   <img class="auth-logo" src="assets/hypervic-logo.png?v=transparent-20261202-4" alt="Hypervic Trucking Services">
   <div id="loginBox">
    <h1>Welcome Back!</h1><p class="auth-subtitle">Log in to manage your reservations.</p>
    <form novalidate onsubmit="login();return false">
     <label for="email">Email</label>
     <div class="input-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><input id="email" type="email" placeholder="you@example.com" autocomplete="username"></div>
     <label for="password">Password</label>
     <div class="input-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg><input id="password" type="password" placeholder="Enter your password" autocomplete="current-password"><button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" onclick="togglePassword()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
     <button class="auth-submit" type="submit">Login</button>
    </form>
    <p class="auth-switch">Don't have an account? <button class="auth-link" type="button" onclick="showRegister()">Create Account</button></p>
    <p id="loginMsg" class="auth-message" aria-live="polite"></p>
   </div>
   <div id="registerBox" class="hidden">
    <h2>Create Account</h2><p class="auth-subtitle">Register here to reserve a truck online.</p>
    <label for="regName">Full name</label><div class="input-wrap"><input id="regName" placeholder="Your full name" autocomplete="name"></div>
    <label for="regEmail">Email</label><div class="input-wrap"><input id="regEmail" type="email" placeholder="you@example.com" autocomplete="email"></div>
    <label for="regPassword">Password</label><div class="input-wrap"><input id="regPassword" type="password" placeholder="At least 6 characters" autocomplete="new-password"></div>
    <label for="regConfirm">Confirm Password</label><div class="input-wrap"><input id="regConfirm" type="password" placeholder="Repeat password" autocomplete="new-password"></div>
    <button class="auth-submit" type="button" onclick="register()">Create Account</button>
    <p class="auth-switch"><button class="auth-link" type="button" onclick="showLogin()">Back to Login</button></p>
    <p id="regMsg" class="auth-message" aria-live="polite"></p>
   </div>
  </div>
  <p class="copyright">(c) <span id="copyrightYear"></span> Hypervic Trucking Services. All rights reserved.</p>
 </section>
</div>
<div id="app" class="app-shell hidden"><header class="top"><button class="nav-toggle" id="navToggle" type="button" aria-label="Open navigation" aria-controls="mobileNavigation" aria-expanded="false" onclick="toggleNavigation()"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><div class="top-brand"><img class="top-logo" src="assets/hypervic-logo.png?v=transparent-20261202-4" alt="Hypervic Trucking Services"><span class="top-divider"></span><span class="top-caption">Equipment Rental &amp; Inventory</span></div><button id="themeToggle" class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode" onclick="toggleTheme()"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 15.2A8.5 8.5 0 0 1 8.8 3.5 8.7 8.7 0 1 0 20.5 15.2Z"/></svg></button><div class="top-user"><div class="user-meta"><span id="userName" class="user-name"></span><span id="userRole" class="role-label"></span></div><button class="top-logout" onclick="logout()">Logout</button></div><div id="messageLayer" class="message-layer hidden" onclick="if(event.target===this)closeMessageBox()"><section id="messageBox" class="message-box" role="alertdialog" aria-modal="true" aria-labelledby="messageTitle" aria-describedby="messageText"><div class="message-head"><span id="messageIcon" class="message-icon">OK</span><h2 id="messageTitle" class="message-title">Message</h2></div><p id="messageText" class="message-text"></p><div class="message-actions"><button id="messageCancel" class="message-secondary" type="button" hidden onclick="resolveMessageBox(false)">Cancel</button><button id="messageClose" type="button" onclick="closeMessageBox()">Close</button><button id="messageConfirm" type="button" hidden onclick="resolveMessageBox(true)">Confirm</button></div></section></div></header><div class="wrap"><aside id="mobileNavigation"><div class="nav-brand"><img src="assets/hypervic-logo-white.png?v=transparent-20261202-4" alt="Hypervic Trucking Services"></div><nav id="nav" aria-label="Main navigation"></nav></aside><main id="content"></main></div></div>
<div id="reservationDetailLayer" class="reservation-detail-layer hidden" onclick="if(event.target===this)closeReservationDetails()"><section class="reservation-detail-card" role="dialog" aria-modal="true" aria-labelledby="reservationDetailTitle"><header class="reservation-detail-head"><div><span id="reservationDetailEyebrow">RESERVATION DETAILS</span><h2 id="reservationDetailTitle"></h2></div><button id="reservationDetailClose" type="button" aria-label="Close reservation details" onclick="closeReservationDetails()">&times;</button></header><div id="reservationDetailContent" class="reservation-detail-grid"></div><footer><div id="reservationDetailActions" class="reservation-detail-actions"></div></footer></section></div>
<script>
let me=null,currentView="home",quietRefresh=false,pollTimer=null,liveTruckStart="",liveTruckEnd="",liveTruckStartTime="",liveTruckEndTime="",csrfToken='',reservationRequestKey='',truckRefreshBusy=false,reservationRowsCache=[],abuseEventsCache=[];
function themeIcon(theme){return theme==='dark'?'<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>':'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 15.2A8.5 8.5 0 0 1 8.8 3.5 8.7 8.7 0 1 0 20.5 15.2Z"/></svg>'}
function applyTheme(theme){const dark=theme==='dark';document.documentElement.dataset.theme=dark?'dark':'light';const label=dark?'Switch to light mode':'Switch to dark mode';for(const b of [document.getElementById('themeToggle'),document.getElementById('loginThemeToggle')])if(b){b.setAttribute('aria-label',label);b.title=label;b.innerHTML=themeIcon(dark?'dark':'light')}const menuButton=document.getElementById('menuThemeToggle');if(menuButton){menuButton.setAttribute('aria-label',label);menuButton.title=label;menuButton.innerHTML=themeIcon(dark?'dark':'light')+`<span>${dark?'Light mode':'Dark mode'}</span>`}}
function toggleTheme(){const theme=document.documentElement.dataset.theme==='dark'?'light':'dark';applyTheme(theme);try{localStorage.setItem('hypervic-theme',theme)}catch(e){}}
let savedTheme=null;try{savedTheme=localStorage.getItem('hypervic-theme')}catch(e){}applyTheme(savedTheme||(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'));

function togglePassword(){
 const field=document.getElementById('password'),button=document.querySelector('.password-toggle');if(!field||!button)return;
 const show=field.type==='password';field.type=show?'text':'password';button.setAttribute('aria-pressed',String(show));button.setAttribute('aria-label',show?'Hide password':'Show password');
 button.innerHTML=show?'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.2 3.3-.6"/></svg>':'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
}
document.getElementById('copyrightYear').textContent=new Date().getFullYear();
async function api(url,opt={}){
 try{
  if(opt.method&&opt.method.toUpperCase()==='POST'&&csrfToken){opt.headers={...(opt.headers||{}),'X-CSRF-Token':csrfToken}}
  let r=await fetch(url,opt);
  let text=await r.text();
  let data; try{data=JSON.parse(text)}catch(e){throw new Error('Server returned an invalid response: '+text.substring(0,200))}
  if(!r.ok && data && data.message) throw new Error(data.message);
  return data;
 }catch(e){throw e}
}
function showRegister(){loginBox.classList.add('hidden');registerBox.classList.remove('hidden');loginMsg.textContent=''}
function showLogin(){registerBox.classList.add('hidden');loginBox.classList.remove('hidden');regMsg.textContent=''}
async function register(){
 let n=regName.value.trim(),e=regEmail.value.trim(),p=regPassword.value,c=regConfirm.value;
 if(!n||!e||!p){regMsg.className='error';regMsg.textContent='Please complete all fields.';return}
 if(p.length<6){regMsg.className='error';regMsg.textContent='Password must be at least 6 characters.';return}
 if(p!==c){regMsg.className='error';regMsg.textContent='Passwords do not match.';return}
 let f=new FormData();f.append('action','register');f.append('name',n);f.append('email',e);f.append('password',p);
 let x=await api('api/auth.php',{method:'POST',body:f});
 if(!x.success){regMsg.className='error';regMsg.textContent=x.message;return}
 regMsg.className='ok';regMsg.textContent='Account created! You can now log in.';
 email.value=e;password.value='';setTimeout(showLogin,900)
}
async function login(){
 loginMsg.className='auth-message';loginMsg.textContent='';
 try{
  let f=new FormData();f.append('action','login');f.append('email',email.value.trim());f.append('password',password.value);
  let x=await api('api/auth.php',{method:'POST',body:f});
  if(!x.success){loginMsg.className='error';loginMsg.textContent=x.message||'Unable to log in.';return}
  csrfToken=x.csrf_token||'';
  startApp(x.user,pageFromUrl());
 }catch(e){loginMsg.className='error';loginMsg.textContent=e.message||'Unable to log in. Please try again.'}
}
function pageFromUrl(){return new URLSearchParams(window.location.search).get('page')||'home'}
function setPageUrl(page,replace=false){
 const url=new URL(window.location.href);
 if(page==='home')url.searchParams.delete('page');else url.searchParams.set('page',page);
 history[replace?'replaceState':'pushState']({page},'',url);
}
function startApp(user,requestedPage){
 me=user;document.getElementById('login').classList.add('hidden');document.getElementById('app').classList.remove('hidden');
 document.getElementById('userName').textContent=me.name;document.getElementById('userRole').textContent=me.role==='admin'?'Administrator':'Customer';
 const navElement=document.getElementById('nav');navElement.innerHTML='';
 let items=me.role==='admin'?[['home','Dashboard','dashboard'],['trucks','Truck Inventory','truck'],['reservations','Reservations','calendar'],['abuse','Booking Safety','clock'],['reports','Reports','chart'],['notifications','Notifications','clock'],['logout','Logout','logout']]:[['home','Dashboard','dashboard'],['trucks','Available Trucks','truck'],['reservePage','Reserve a Truck','plus'],['mine','My Reservations','calendar'],['account','Account Information','user'],['notifications','Notifications','clock'],['logout','Logout','logout']];
 items.forEach(i=>{let b=document.createElement('button');b.dataset.page=i[0];b.innerHTML=icon(i[2])+`<span>${i[1]}</span>`+(i[0]==='notifications'?'<span id="notificationCount" class="badge">0</span>':'');b.onclick=()=>{if(i[0]==='logout'){closeNavigation();logout()}else{navigateTo(i[0]);closeNavigation()}};navElement.appendChild(b)});const themeButton=document.createElement('button');themeButton.id='menuThemeToggle';themeButton.type='button';themeButton.className='menu-theme-toggle';themeButton.innerHTML=themeIcon(document.documentElement.dataset.theme)+`<span>${document.documentElement.dataset.theme==='dark'?'Light mode':'Dark mode'}</span>`;themeButton.onclick=()=>toggleTheme();const logoutButton=navElement.querySelector('[data-page="logout"]');navElement.insertBefore(themeButton,logoutButton||null);
 navigateTo(requestedPage,true);clearInterval(pollTimer);pollTimer=setInterval(async()=>{if(!me||document.hidden)return;try{const n=await api('api/notifications.php?action=count'),b=document.getElementById('notificationCount');if(b)b.textContent=n.unread||0;if(currentView==='trucks'){if(me.role==='customer')await refreshAvailableTruckCards();else{quietRefresh=true;await trucks(liveTruckStart,liveTruckEnd);quietRefresh=false}}else if(['home','reservations','mine'].includes(currentView)){quietRefresh=true;await window[currentView]();quietRefresh=false}}catch(e){quietRefresh=false}},2500)
}
function toggleNavigation(){const app=document.getElementById('app'),button=document.getElementById('navToggle');if(!app||!button)return;const open=app.classList.toggle('nav-open');button.setAttribute('aria-expanded',String(open));button.setAttribute('aria-label',open?'Close navigation':'Open navigation')}
function closeNavigation(){const app=document.getElementById('app'),button=document.getElementById('navToggle');if(app)app.classList.remove('nav-open');if(button){button.setAttribute('aria-expanded','false');button.setAttribute('aria-label','Open navigation')}}
function navigateTo(page,replaceUrl=false){
 const navElement=document.getElementById('nav'),buttons=Array.from(navElement.querySelectorAll('button'));
 if(!buttons.some(item=>item.dataset.page===page)||typeof window[page]!=='function'){
  page='home';
  replaceUrl=true;
 }
 if(!buttons.some(item=>item.dataset.page===page))page='home';
 if(replaceUrl||page!==pageFromUrl())setPageUrl(page,replaceUrl);
 navElement.querySelectorAll('button').forEach(item=>item.classList.toggle('active',item.dataset.page===page));
 currentView=page;
 window[page]();
}
async function restoreSession(){
 try{
  const result=await api('api/auth.php?action=session');
  if(result.success){csrfToken=result.csrf_token||'';startApp(result.user,pageFromUrl())}
 }catch(e){
  if(e.message!=='Please log in.'){
   loginMsg.className='error';
   loginMsg.textContent=e.message;
  }
 }
}
window.addEventListener('popstate',()=>{if(me)navigateTo(pageFromUrl(),true)});
restoreSession();
async function logout(){let f=new FormData();f.append('action','logout');await api('api/auth.php',{method:'POST',body:f});const url=new URL(window.location.href);url.searchParams.delete('page');window.location.replace(url.href)}
function icon(name){const paths={dashboard:'<rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/>',truck:'<path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',calendar:'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',chart:'<path d="M4 19V5m0 14h17"/><path d="m7 15 4-4 3 2 6-7"/>',plus:'<circle cx="12" cy="12" r="9"/><path d="M12 8v8m-4-4h8"/>',user:'<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',clock:'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',wrench:'<path d="M14 6a5 5 0 0 0 6 6L11 21a2 2 0 0 1-3-3l9-9a5 5 0 0 0-6-6l3 3-3 3-3-3a5 5 0 0 0 6 0Z"/>',logout:'<path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>'};return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name]||paths.dashboard}</svg>`}
function esc(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function set(x){document.getElementById('content').innerHTML=x;if(!quietRefresh){window.scrollTo(0,0);document.documentElement.scrollTop=0;document.body.scrollTop=0}}
let messageReturnFocus=null,messageResolver=null;
function showMessageBox(message,type='success',title=''){
 const layer=document.getElementById('messageLayer'),box=document.getElementById('messageBox');if(!layer||!box)return;
 messageResolver=null;document.getElementById('messageCancel').hidden=true;document.getElementById('messageConfirm').hidden=true;document.getElementById('messageClose').hidden=false;
 messageReturnFocus=document.activeElement;box.className='message-box'+(type==='error'?' is-error':type==='info'?' is-info':'');
 document.getElementById('messageIcon').textContent=type==='error'?'!':type==='info'?'i':'OK';
 document.getElementById('messageTitle').textContent=title||(type==='error'?'Unable to complete':type==='info'?'Information':'Completed');
 document.getElementById('messageText').textContent=String(message??'');layer.classList.remove('hidden');document.getElementById('messageClose').focus();
}
function confirmMessageBox(message,title='Please confirm',confirmLabel='Confirm'){
 const layer=document.getElementById('messageLayer'),box=document.getElementById('messageBox');if(!layer||!box)return Promise.resolve(false);
 messageReturnFocus=document.activeElement;box.className='message-box is-confirm';document.getElementById('messageIcon').textContent='!';document.getElementById('messageTitle').textContent=title;document.getElementById('messageText').textContent=message;
 document.getElementById('messageClose').hidden=true;document.getElementById('messageCancel').hidden=false;document.getElementById('messageConfirm').hidden=false;document.getElementById('messageConfirm').textContent=confirmLabel;
 layer.classList.remove('hidden');document.getElementById('messageCancel').focus();return new Promise(resolve=>{messageResolver=resolve});
}
function resolveMessageBox(confirmed){const layer=document.getElementById('messageLayer');if(layer)layer.classList.add('hidden');const resolver=messageResolver;messageResolver=null;if(messageReturnFocus&&messageReturnFocus.isConnected)messageReturnFocus.focus();messageReturnFocus=null;if(resolver)resolver(confirmed)}
function closeMessageBox(){if(messageResolver){resolveMessageBox(false);return}const layer=document.getElementById('messageLayer');if(!layer)return;layer.classList.add('hidden');if(messageReturnFocus&&messageReturnFocus.isConnected)messageReturnFocus.focus();messageReturnFocus=null}
document.addEventListener('keydown',event=>{if(event.key==='Escape'){const details=document.getElementById('reservationDetailLayer');if(details&&!details.classList.contains('hidden'))closeReservationDetails();else if(!document.getElementById('messageLayer').classList.contains('hidden'))closeMessageBox()}});
function pageHeading(title,subtitle,action=''){return `<div class="page-heading"><div><h1>${title}</h1><p>${subtitle}</p></div>${action}</div>`}
function statusBadge(status){let cls=status==='In Use'?'InUse':status;return `<span class="badge ${esc(cls)}">${esc(status)}</span>`}
function localDate(){const d=new Date();return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`}
function localTime(){const d=new Date();return `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`}
function reservationStartsInFuture(date,time){const selected=new Date(`${date}T${time}:00`);return Number.isFinite(selected.getTime())&&selected.getTime()>Date.now()}
function updateReservationStartLimits(){const d=document.getElementById('start'),t=document.getElementById('startTime');if(!d||!t)return;d.min=localDate();t.min=d.value===localDate()?localTime():''}
function reservationRows(rows,admin=false,limit=0){let data=limit?rows.slice(0,limit):rows;if(!data.length)return '<tr><td class="empty-state" colspan="7">No reservations to show yet.</td></tr>';return data.map(r=>`<tr><td>#${esc(r.id)}</td>${admin?`<td>${esc(r.customer)}</td>`:''}<td>${esc(r.truck_code)}</td><td>${esc(r.start_date)}<br><small>${esc((r.start_time||'00:00').slice(0,5))}</small></td><td>${esc(r.end_date)}<br><small>${esc((r.end_time||'23:59').slice(0,5))}</small></td><td>${esc(r.purpose||'-')}</td><td>${statusBadge(r.status)}</td></tr>`).join('')}
async function home(){
 if(me.role==='admin'){
  const [d,r,t]=await Promise.all([api('api/dashboard.php'),api('api/reservations.php?action=all'),api('api/trucks.php?action=list')]);
  const stats=d.stats,reservations=r.reservations,trucks=t.trucks,upcoming=reservations.filter(x=>x.status==='Approved'&&x.start_date>=localDate()).sort((a,b)=>a.start_date.localeCompare(b.start_date)),maintenance=trucks.filter(x=>x.status==='Maintenance');
  const cards=[['Total Trucks',stats['Total Trucks'],'truck','#f0fdf4','#166534'],['Available Today',stats.Available,'truck','#dcfce7','#15803d'],['Reserved Today',stats.Reserved,'calendar','#ffedd5','#c2410c'],['Maintenance Trucks',stats.Maintenance,'wrench','#fee2e2','#b91c1c'],['Pending Requests',stats['Pending Requests'],'clock','#fef3c7','#92400e'],['Active Rentals',stats['Active Rentals'],'truck','#dbeafe','#1d4ed8'],['Overdue Rentals',stats.Overdue,'calendar','#fee2e2','#b91c1c'],['Total Reservations',stats.Reservations,'chart','#dbeafe','#1d4ed8']];
  set(pageHeading('Admin Dashboard','Here is an overview of your fleet and reservations.')+`<div class="stat-grid">${cards.map(c=>`<article class="stat-card" style="--stat-tint:${c[3]};--stat-color:${c[4]}"><div class="stat-top"><span>${c[0]}</span><span class="stat-icon">${icon(c[2])}</span></div><strong>${c[1]??0}</strong></article>`).join('')}</div>
   <div class="dashboard-grid"><section><div class="section-heading"><h2>Recent Reservations</h2><a href="#" onclick="navigateTo('reservations');return false">View all</a></div><div class="data-table-wrap"><table><thead><tr><th>ID</th><th>Customer</th><th>Truck</th><th>Start</th><th>End</th><th>Purpose</th><th>Status</th></tr></thead><tbody>${reservationRows(reservations,true,6)}</tbody></table></div></section>
   <section><div class="panel"><h3>Reservation Status</h3><div class="summary-list">${['Pending','Approved','Rented','Returned','Overdue','Rejected','Cancelled','Completed'].map(s=>`<div class="summary-row"><span>${statusBadge(s)}</span><strong>${reservations.filter(r=>r.status===s).length}</strong></div>`).join('')}</div></div><div class="panel"><h3>Truck Maintenance</h3>${maintenance.length?`<div class="summary-list">${maintenance.slice(0,5).map(t=>`<div class="summary-row"><span><strong>${esc(t.truck_code)}</strong>  -  ${esc(t.plate_number)}</span>${statusBadge(t.status)}</div>`).join('')}</div>`:'<p class="empty-state">No trucks currently under maintenance.</p>'}</div></section></div>
   <div class="section-heading"><h2>Upcoming Approved Reservations</h2></div><div class="data-table-wrap"><table><thead><tr><th>ID</th><th>Customer</th><th>Truck</th><th>Start</th><th>End</th><th>Purpose</th><th>Status</th></tr></thead><tbody>${reservationRows(upcoming,true,5)}</tbody></table></div>`);
 }else{
  const [t,r]=await Promise.all([api('api/trucks.php?action=list'),api('api/reservations.php?action=mine')]);const owned=r.reservations,available=t.trucks.filter(x=>x.current_availability==='Available'&&x.status==='Available').length;
  const cards=[['Available Trucks',available,'truck','#dcfce7','#15803d'],['Pending Reservations',owned.filter(x=>x.status==='Pending').length,'clock','#fef3c7','#92400e'],['Approved Reservations',owned.filter(x=>x.status==='Approved').length,'calendar','#dbeafe','#1d4ed8']];
  set(pageHeading(`Welcome, ${esc(me.name)}`,'Your reservations and available fleet at a glance.')+`<div class="stat-grid customer-stat-grid">${cards.map(c=>`<article class="stat-card" style="--stat-tint:${c[3]};--stat-color:${c[4]}"><div class="stat-top"><span>${c[0]}</span><span class="stat-icon">${icon(c[2])}</span></div><strong>${c[1]}</strong></article>`).join('')}</div><div class="dashboard-grid"><section><div class="section-heading"><h2>Recent Reservation Activity</h2><a href="#" onclick="navigateTo('mine');return false">View all</a></div><div class="data-table-wrap"><table><thead><tr><th>ID</th><th>Truck</th><th>Start</th><th>End</th><th>Purpose</th><th>Status</th></tr></thead><tbody>${reservationRows(owned,false,6)}</tbody></table></div></section><section class="panel"><h3>How to reserve</h3><div class="summary-list"><div class="summary-row"><span>Choose an available truck</span><strong>01</strong></div><div class="summary-row"><span>Select your rental dates</span><strong>02</strong></div><div class="summary-row"><span>Submit your reservation details</span><strong>03</strong></div><div class="summary-row"><span>Track approval in My Reservations</span><strong>04</strong></div></div><button class="primary" style="margin-top:18px" onclick="reservePage()">Reserve a Truck</button></section></div>`);
 }
}
async function trucks(startDate='',endDate='',startTime='',endTime=''){
  liveTruckStart=startDate;liveTruckEnd=endDate;liveTruckStartTime=startTime;liveTruckEndTime=endTime;
  let url='api/trucks.php?action=list';
  if(startDate&&endDate) url+=`&start_date=${encodeURIComponent(startDate)}&start_time=${encodeURIComponent(startTime||'00:00')}&end_date=${encodeURIComponent(endDate)}&end_time=${encodeURIComponent(endTime||'23:59:59')}`;
  let x=await api(url);
  if(me.role==='customer'){
    set(`${pageHeading('Available Trucks','Browse the fleet and check availability for your rental dates.')}
      <div class="panel"><h3>Check truck availability by date and time</h3>
      <p>A truck is available when it is not under maintenance and has no active reservation overlapping your selected date and time range.</p>
      <div class="formgrid"><div><label>Start Date</label><input id="browseStart" type="date" value="${startDate}"></div><div><label>Start Time</label><input id="browseStartTime" type="time" value="${startTime}"></div><div><label>End Date</label><input id="browseEnd" type="date" value="${endDate}"></div><div><label>End Time</label><input id="browseEndTime" type="time" value="${endTime}"></div></div>
      <button class="primary" onclick="filterTrucks()">Check Availability</button>
      <button onclick="trucks()">Show All</button></div>
      <div id="truckGrid" class="grid" style="margin-top:15px">${truckCards(x.trucks,startDate,endDate,startTime,endTime)}</div>`);
  }else{
    set(pageHeading('Truck Inventory','Manage fleet records and operational status.',`<button class="primary" onclick="addTruck()">+ Add Truck</button>`)+`<div class="panel"><p style="color:#64748b">All trucks remain visible here. Reservation date ranges determine rental availability; approved reservations do not permanently change a truck inventory status.</p><div class="data-table-wrap"><table><thead><tr><th>Truck Code</th><th>Plate Number</th><th>Truck Type</th><th>Capacity</th><th>Status</th><th>Edit Status</th></tr></thead><tbody>${x.trucks.length?x.trucks.map(t=>`<tr><td><strong>${esc(t.truck_code)}</strong></td><td>${esc(t.plate_number)}</td><td>${esc(t.truck_type)}</td><td>${esc(t.capacity_tons)} tons</td><td>${statusBadge(t.status)}</td><td><select aria-label="Change status for ${esc(t.truck_code)}" onchange="changeTruckStatus(${Number(t.id)},this.value)"><option value="Available" ${t.status==='Available'?'selected':''}>Available</option><option value="Maintenance" ${t.status==='Maintenance'?'selected':''}>Maintenance</option></select></td></tr>`).join(''):'<tr><td class="empty-state" colspan="6">No trucks in inventory.</td></tr>'}</tbody></table></div></div>`);
  }
}
async function refreshAvailableTruckCards(){
 const grid=document.getElementById('truckGrid');if(!grid||truckRefreshBusy)return;
 const active=document.activeElement,content=document.getElementById('content');
 if(active&&content.contains(active)&&['INPUT','SELECT','BUTTON','TEXTAREA'].includes(active.tagName))return;
 const start=liveTruckStart,end=liveTruckEnd,startTime=liveTruckStartTime,endTime=liveTruckEndTime;let url='api/trucks.php?action=list';
 if(start&&end)url+=`&start_date=${encodeURIComponent(start)}&start_time=${encodeURIComponent(startTime||'00:00')}&end_date=${encodeURIComponent(end)}&end_time=${encodeURIComponent(endTime||'23:59:59')}`;
 truckRefreshBusy=true;
 try{const x=await api(url);if(currentView==='trucks'&&document.getElementById('truckGrid')===grid&&liveTruckStart===start&&liveTruckEnd===end&&liveTruckStartTime===startTime&&liveTruckEndTime===endTime)grid.innerHTML=truckCards(x.trucks||[],start,end,startTime,endTime)}
 finally{truckRefreshBusy=false}
}
function truckCards(trucks,startDate,endDate,startTime='',endTime=''){
  if(!trucks.length) return '<div class="panel"><h3>No trucks available</h3><p>No truck is available for the selected date and time range. Try another schedule.</p></div>';
  return trucks.map(t=>`<div class="truck"><div class="section-heading"><h2>${icon('truck')} ${esc(t.truck_code)}</h2>${statusBadge(t.current_availability||t.status)}</div><p>${esc(t.truck_type)}</p><p>Plate: ${esc(t.plate_number)}</p><p>Capacity: ${esc(t.capacity_tons)} tons</p><button class="primary" onclick="reservePage(${Number(t.id)},'${esc(startDate)}','${esc(endDate)}','${esc(startTime)}','${esc(endTime)}')">Reserve</button></div>`).join('');
}
async function filterTrucks(){
  let a=document.getElementById('browseStart').value,b=document.getElementById('browseEnd').value,st=document.getElementById('browseStartTime').value,et=document.getElementById('browseEndTime').value;
  if(!a||!b||!st||!et){showMessageBox('Select both dates and times.','error','Schedule required');return;}
  if(a>b||(a===b&&st>=et)){showMessageBox('End date and time must be after start date and time.','error','Check the schedule');return;}
  trucks(a,b,st,et);
}
async function reservePage(id='',selectedStart='',selectedEnd='',selectedStartTime='',selectedEndTime=''){
  reservationRequestKey=crypto.randomUUID();
  let x=await api('api/trucks.php?action=list');
  set(`${pageHeading('Reserve a Truck','Choose a truck and set your rental start and end times.')}<div class="panel"><div class="formgrid">
  <div><label>Truck</label><select id="truck">${x.trucks.filter(t=>t.status!=='Maintenance').map(t=>`<option value="${t.id}" ${String(t.id)===String(id)?'selected':''}>${t.truck_code} - ${t.plate_number}</option>`).join('')}</select></div>
  <div><label>Start Date</label><input id="start" type="date" min="${localDate()}" value="${selectedStart}" onchange="updateReservationStartLimits()" required></div>
  <div><label>Start Time</label><input id="startTime" type="time" value="${selectedStartTime}" required></div>
  <div><label>End Date</label><input id="end" type="date" value="${selectedEnd}" required></div>
  <div><label>End Time</label><input id="endTime" type="time" value="${selectedEndTime}" required></div>
  <div><label>Purpose</label><input id="purpose" placeholder="Delivery / construction"></div>
  <div><label>Pickup Location</label><input id="pickup_location" placeholder="Pickup location"></div>
  <div><label>Destination</label><input id="destination" placeholder="Destination"></div>
  <div><label>Contact Number</label><input id="contact_number" placeholder="09123456789"></div>
  <div><label>Additional Notes</label><input id="notes" placeholder="Optional"></div></div>
  <p id="msg" aria-live="polite"></p><button class="primary" onclick="check()">Check Availability</button> <button id="submitReservation" class="success" onclick="submitRes()">Submit Reservation</button></div>`);
  updateReservationStartLimits();
}
async function check(){
  if(!truck.value||!start.value||!end.value||!startTime.value||!endTime.value){msg.className='error';msg.textContent='Please select a truck, start and end dates, and times.';return;}
  if(!reservationStartsInFuture(start.value,startTime.value)){msg.className='error';msg.textContent='Choose a reservation start date and time in the future.';return;}
  if(start.value>end.value||(start.value===end.value&&startTime.value>=endTime.value)){msg.className='error';msg.textContent='End date and time must be after start date and time.';return;}
  let x=await api(`api/reservations.php?action=check&truck_id=${encodeURIComponent(truck.value)}&start_date=${encodeURIComponent(start.value)}&start_time=${encodeURIComponent(startTime.value)}&end_date=${encodeURIComponent(end.value)}&end_time=${encodeURIComponent(endTime.value)}`);
  msg.className=x.available?'ok':'error';msg.textContent=x.available?'Truck is available for the selected dates and times.':'This truck is already reserved for that date and time range. Choose another schedule or truck.';
}
async function submitRes(){
 try{
  const get=id=>document.getElementById(id);
  const data={truck_id:get('truck').value,start_date:get('start').value,start_time:get('startTime').value,end_date:get('end').value,end_time:get('endTime').value,purpose:get('purpose').value.trim(),pickup_location:get('pickup_location').value.trim(),destination:get('destination').value.trim(),contact_number:get('contact_number').value.trim(),notes:get('notes').value.trim()};
  const m=get('msg'); const missing=[];
  for(const [k,label] of [['truck_id','Truck'],['start_date','Start Date'],['start_time','Start Time'],['end_date','End Date'],['end_time','End Time'],['purpose','Purpose'],['pickup_location','Pickup Location'],['destination','Destination'],['contact_number','Contact Number']]) if(!data[k]) missing.push(label);
  if(missing.length){m.className='error';m.textContent='Please complete: '+missing.join(', ')+'.';return}
  if(!reservationStartsInFuture(data.start_date,data.start_time)){m.className='error';m.textContent='Choose a reservation start date and time in the future.';return}
  if(data.start_date>data.end_date||(data.start_date===data.end_date&&data.start_time>=data.end_time)){m.className='error';m.textContent='End date and time must be after start date and time.';return}
  const phone=data.contact_number.replace(/[\s-]/g,'');if(!/^(09\d{9}|\+639\d{9}|639\d{9})$/.test(phone)){m.className='error';m.textContent='Please enter a valid Philippine mobile number.';return}
  const button=get('submitReservation');if(button.disabled)return;button.disabled=true;
  m.className='';m.textContent='Submitting reservation...';
  const f=new FormData();Object.entries(data).forEach(([k,v])=>f.append(k,v));f.append('action','create');f.append('idempotency_key',reservationRequestKey);
  const x=await api('api/reservations.php',{method:'POST',body:f});
  if(!x.success){m.className='error';m.textContent=x.message||'Reservation could not be submitted.';reservationRequestKey=crypto.randomUUID();button.disabled=false;return}
  m.className='ok';m.textContent='Reservation submitted successfully. Status: Pending.';
  setTimeout(mine,1200);
 }catch(e){const m=document.getElementById('msg'),button=document.getElementById('submitReservation');if(m){m.className='error';m.textContent=e.message||'The reservation could not be submitted. Please try again.'}if(button)button.disabled=false}
}
async function mine(){let x=await api('api/reservations.php?action=mine');const rows=x.reservations||[];set(pageHeading('My Reservations','Review the status and dates of your bookings.')+`<div class="data-table-wrap"><table><thead><tr><th>ID</th><th>Truck</th><th>Start Date</th><th>End Date</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead><tbody>${rows.length?rows.map(r=>`<tr><td>#${esc(r.id)}</td><td>${esc(r.truck_code)}</td><td>${esc(r.start_date)}<br><small>${esc((r.start_time||'00:00').slice(0,5))}</small></td><td>${esc(r.end_date)}<br><small>${esc((r.end_time||'23:59').slice(0,5))}</small></td><td>${esc(r.purpose)}</td><td>${statusBadge(r.status)}</td><td>${['Pending','Approved'].includes(r.status)?`<button class="danger" onclick="cancelMine(${Number(r.id)})">Cancel</button>`:'—'}</td></tr>`).join(''):'<tr><td class="empty-state" colspan="7">No reservations to show yet.</td></tr>'}</tbody></table></div>`)}
async function cancelMine(id){if(!await confirmMessageBox('Cancel this reservation?','Cancel reservation','Cancel reservation'))return;const f=new FormData();f.append('action','cancel_mine');f.append('id',id);const x=await api('api/reservations.php',{method:'POST',body:f});showMessageBox(x.message||'Unable to cancel.',x.success?'success':'error',x.success?'Reservation cancelled':'Unable to cancel');if(x.success)mine()}
async function abuse(){const x=await api('api/reservations.php?action=abuse_events');const s=x.stats||{},events=x.events||[],repeat=x.repeated_cancellations||[],restrictions=x.restrictions||[];abuseEventsCache=events;set(pageHeading('Booking Safety','Review suspicious booking activity and temporary restrictions.')+`<div class="stat-grid">${Object.entries(s).map(([k,v])=>`<article class="stat-card"><div class="stat-top"><span>${esc(k)}</span></div><strong>${Number(v)}</strong></article>`).join('')}</div><div class="panel"><h3>Accounts with repeated cancellations (30 days)</h3>${repeat.length?repeat.map(u=>`<div class="summary-row"><span><strong>${esc(u.name)}</strong> · ${esc(u.email)} · ${u.cancellation_count} cancellations</span><button onclick="viewUserHistory(${Number(u.id)})">Booking history</button> <button class="primary" onclick="restrictAccount(${Number(u.id)})">Restrict 15 min</button></div>`).join(''):'<p>No repeated cancellation patterns found.</p>'}</div><div class="panel"><h3>Current temporary restrictions</h3>${restrictions.length?restrictions.map(u=>`<div class="summary-row"><span><strong>${esc(u.name)}</strong> · until ${esc(u.restricted_until)} · ${esc(u.reason)}</span><button onclick="restoreAccount(${Number(u.user_id)})">Restore</button></div>`).join(''):'<p>No accounts are currently restricted.</p>'}</div><div class="data-table-wrap abuse-table-wrap"><table class="abuse-table"><thead><tr><th>Time</th><th>User</th><th>Event</th><th>Reason</th><th>Reservation</th><th>Review</th><th>Action</th></tr></thead><tbody>${events.length?events.map(a=>`<tr class="abuse-event-row"><td data-label="Time">${esc(a.created_at)}</td><td data-label="User">${esc(a.name)}<br>${esc(a.email)}</td><td data-label="Event">${esc(a.event_type)}</td><td data-label="Reason">${esc(a.reason||'—')}</td><td data-label="Reservation">${a.reservation_id?'#'+esc(a.reservation_id):'—'}</td><td data-label="Review">${a.reviewed_at?'Reviewed':'Open'}</td><td data-label="Actions" class="abuse-event-actions"><button class="primary" onclick="viewAbuseEvent(${Number(a.id)})">View</button></td></tr>`).join(''):'<tr><td colspan="7" class="empty-state">No activity to review.</td></tr>'}</tbody></table></div>`)}
function viewAbuseEvent(id){const a=abuseEventsCache.find(row=>Number(row.id)===Number(id));if(!a){showMessageBox('Activity details are no longer available. Refresh the page and try again.','error');return}const value=(label,text,wide=false)=>`<div class="reservation-detail-field${wide?' wide':''}"><span>${label}</span><strong>${esc(text||'Not provided')}</strong></div>`;document.getElementById('reservationDetailEyebrow').textContent='ACTIVITY DETAILS';document.getElementById('reservationDetailTitle').textContent=`#${a.id}`;document.getElementById('reservationDetailContent').innerHTML=value('Date and time',a.created_at)+value('Event',a.event_type)+value('User',`${a.name} (${a.email})`,true)+value('Reason',a.reason,true)+value('Reservation',a.reservation_id?`#${a.reservation_id}${a.reservation_status?' - '+a.reservation_status:''}`:'None')+value('Review status',a.reviewed_at?`Reviewed ${a.reviewed_at}`:'Open');const actions=[`<button onclick="closeReservationDetails();viewUserHistory(${Number(a.user_id)})">Booking history</button>`];if(!a.reviewed_at)actions.push(`<button onclick="closeReservationDetails();reviewAttempt(${Number(a.id)})">Mark reviewed</button>`,`<button class="primary" onclick="closeReservationDetails();restrictAccount(${Number(a.user_id)})">Restrict booking</button>`);if(a.event_type==='created'&&['Pending','Approved'].includes(a.reservation_status))actions.push(`<button class="danger" onclick="closeReservationDetails();decision(${Number(a.reservation_id)},'cancel')">Cancel reservation</button>`);document.getElementById('reservationDetailActions').innerHTML=actions.join('');reservationDetailReturnFocus=document.activeElement;const layer=document.getElementById('reservationDetailLayer');layer.classList.remove('hidden');document.getElementById('reservationDetailClose').focus()}
async function viewUserHistory(id){const x=await api(`api/reservations.php?action=user_history&user_id=${encodeURIComponent(id)}`);const rows=x.reservations||[];showMessageBox(rows.length?rows.map(r=>`#${r.id} · ${r.truck_code} · ${r.start_date} ${String(r.start_time||'00:00').slice(0,5)} to ${r.end_date} ${String(r.end_time||'23:59').slice(0,5)} · ${r.status} · ${r.purpose}`).join('\n'):'No reservation history found.','info','Customer booking history')}
async function reviewAttempt(id){const f=new FormData();f.append('action','review_attempt');f.append('id',id);const x=await api('api/reservations.php',{method:'POST',body:f});if(!x.success)showMessageBox(x.message,'error');else showMessageBox(x.message,'success');abuse()}
async function restrictAccount(id){if(!await confirmMessageBox('Temporarily restrict this customer from booking for 15 minutes?','Restrict booking access','Restrict account'))return;const f=new FormData();f.append('action','restrict_user');f.append('user_id',id);f.append('minutes','15');f.append('reason','Administrator review');const x=await api('api/reservations.php',{method:'POST',body:f});showMessageBox(x.message,x.success?'success':'error');abuse()}
async function restoreAccount(id){if(!await confirmMessageBox('Restore booking privileges for this customer?','Restore booking access','Restore access'))return;const f=new FormData();f.append('action','restore_user');f.append('user_id',id);const x=await api('api/reservations.php',{method:'POST',body:f});showMessageBox(x.message,x.success?'success':'error');abuse()}
async function reservations(){let x=await api('api/reservations.php?action=all');reservationRowsCache=x.reservations||[];set(pageHeading('Reservations','Review requests and manage reservation status.')+`<div class="data-table-wrap reservation-table-wrap"><table class="reservation-table"><thead><tr><th>ID</th><th>Customer</th><th>Truck</th><th>Start Date</th><th>End Date</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead><tbody>${x.reservations.length?x.reservations.map(r=>`<tr><td data-label="ID">#${esc(r.id)}</td><td data-label="Customer">${esc(r.customer)}</td><td data-label="Truck">${esc(r.truck_code)}</td><td data-label="Start">${esc(r.start_date)}<br><small>${esc((r.start_time||'00:00').slice(0,5))}</small></td><td data-label="End">${esc(r.end_date)}<br><small>${esc((r.end_time||'23:59').slice(0,5))}</small></td><td data-label="Purpose">${esc(r.purpose)}</td><td data-label="Status">${statusBadge(r.status)}</td><td data-label="Actions" class="reservation-actions"><button class="primary reservation-view-button" onclick="viewReservation(${Number(r.id)})">View</button></td></tr>`).join(''):'<tr><td class="empty-state" colspan="8">No reservations have been submitted.</td></tr>'}</tbody></table></div>`)}
let reservationDetailReturnFocus=null;
function viewReservation(id){const r=reservationRowsCache.find(row=>Number(row.id)===Number(id));if(!r){showMessageBox('Reservation details are no longer available. Refresh the page and try again.','error');return}const value=(label,text,wide=false)=>`<div class="reservation-detail-field${wide?' wide':''}"><span>${label}</span><strong>${esc(text||'Not provided')}</strong></div>`;document.getElementById('reservationDetailEyebrow').textContent='RESERVATION DETAILS';document.getElementById('reservationDetailTitle').textContent=`#${r.id}`;document.getElementById('reservationDetailContent').innerHTML=value('Customer',r.customer)+value('Truck',`${r.truck_code} - ${r.plate_number||'No plate listed'}`)+value('Start',`${r.start_date} ${(r.start_time||'00:00').slice(0,5)}`)+value('End',`${r.end_date} ${(r.end_time||'23:59').slice(0,5)}`)+value('Status',r.status)+value('Purpose',r.purpose,true)+value('Pickup location',r.pickup_location,true)+value('Destination',r.destination,true)+value('Contact number',r.contact_number)+value('Additional notes',r.notes,true);const actions=[];if(r.status==='Pending'){actions.push(`<button class="success" onclick="closeReservationDetails();decision(${Number(r.id)},'approve')">Approve</button>`,`<button class="danger" onclick="closeReservationDetails();decision(${Number(r.id)},'reject')">Reject</button>`,`<button class="danger" onclick="closeReservationDetails();decision(${Number(r.id)},'cancel')">Cancel</button>`)}else if(r.status==='Approved'){actions.push(`<button class="success" onclick="closeReservationDetails();decision(${Number(r.id)},'rent')">Release as Rented</button>`,`<button class="danger" onclick="closeReservationDetails();decision(${Number(r.id)},'cancel')">Cancel</button>`)}else if(['Rented','Overdue'].includes(r.status)){actions.push(`<button class="success" onclick="closeReservationDetails();recordReturn(${Number(r.id)})">Record Return</button>`)}document.getElementById('reservationDetailActions').innerHTML=actions.join('')||'<span class="reservation-no-actions">No actions available for this status.</span>';reservationDetailReturnFocus=document.activeElement;const layer=document.getElementById('reservationDetailLayer');layer.classList.remove('hidden');document.getElementById('reservationDetailClose').focus()}
function closeReservationDetails(){const layer=document.getElementById('reservationDetailLayer');if(layer)layer.classList.add('hidden');if(reservationDetailReturnFocus&&reservationDetailReturnFocus.isConnected)reservationDetailReturnFocus.focus();reservationDetailReturnFocus=null}
async function recordReturn(id){const condition=prompt('Return condition: Good, Damaged, or Needs maintenance','Good');if(!condition)return;let f=new FormData();f.append('action','return');f.append('id',id);f.append('condition',condition);let x=await api('api/reservations.php',{method:'POST',body:f});if(!x.success){showMessageBox(x.message||'Unable to record the return.','error');return}showMessageBox(x.message||'Return recorded successfully.');reservations()}async function decision(id,a){const prompts={approve:'Approve this reservation?',reject:'Reject this reservation?',cancel:'Cancel this reservation? It will remain in reservation history.'};if(!await confirmMessageBox(prompts[a],'Confirm reservation action',a==='cancel'?'Cancel reservation':a[0].toUpperCase()+a.slice(1)))return;let f=new FormData();f.append('action',a);f.append('id',id);let x=await api('api/reservations.php?action='+encodeURIComponent(a),{method:'POST',body:f});if(!x.success){showMessageBox(x.message||'Unable to update this reservation.','error');return}showMessageBox(x.message||'Reservation updated successfully.');reservations()}
async function reports(){const [d,r,t]=await Promise.all([api('api/dashboard.php'),api('api/reservations.php?action=all'),api('api/trucks.php?action=list')]);const rows=r.reservations,stats=d.stats,counts=['Approved','Pending','Rented','Overdue','Returned','Cancelled','Rejected'].map(s=>[s,rows.filter(x=>x.status===s).length]),max=Math.max(1,...counts.map(c=>c[1])),today=localDate(),reservedFleet=new Set(rows.filter(x=>x.status==='Approved'&&x.end_date>=today).map(x=>String(x.truck_id))),utilization=stats['Total Trucks']?Math.round((reservedFleet.size/stats['Total Trucks'])*100):0;set(pageHeading('Reports','Fleet utilization and reservation performance.','<button class="primary" onclick="downloadReport()">Export CSV</button> <button class="primary" onclick="print()">Print Report</button>')+`<div class="stat-grid report-stat-grid">${[['Total Reservations',stats.Reservations,'chart'],['Approved Reservations',counts[0][1],'calendar'],['Pending Reservations',counts[1][1],'clock'],['Cancelled Reservations',counts[2][1],'calendar']].map(c=>`<article class="stat-card"><div class="stat-top"><span>${c[0]}</span><span class="stat-icon">${icon(c[2])}</span></div><strong>${c[1]}</strong></article>`).join('')}</div><div class="dashboard-grid"><section class="panel"><h3>Reservation Status Summary</h3><div class="report-bars">${counts.map(([name,count])=>`<div class="report-bar-row"><span>${name}</span><div class="report-bar-track"><div class="report-bar-fill" style="width:${Math.round(count/max*100)}%"></div></div><strong>${count}</strong></div>`).join('')}</div></section><section class="panel"><h3>Fleet Utilization</h3><div class="stat-card" style="border:0;padding:4px 0;box-shadow:none"><div class="stat-top"><span>Fleet with current or upcoming approved bookings</span><span class="stat-icon">${icon('truck')}</span></div><strong>${utilization}%</strong></div><p style="color:#64748b">Based on ${stats['Total Trucks']} trucks and ${reservedFleet.size} distinct trucks with an approved reservation still in progress or upcoming.</p><h3>Maintenance Trucks - ${stats.Maintenance}</h3>${t.trucks.filter(x=>x.status==='Maintenance').map(x=>`<div class="summary-row"><span>${esc(x.truck_code)} - ${esc(x.plate_number)}</span>${statusBadge('Maintenance')}</div>`).join('')||'<p class="empty-state">No trucks currently under maintenance.</p>'}</section></div>`)}
async function downloadReport(){const x=await api('api/reservations.php?action=all');const cols=['id','customer','truck_code','start_date','start_time','end_date','end_time','purpose','status'];const csv=[cols.join(','),...(x.reservations||[]).map(r=>cols.map(k=>'"'+String(r[k]??'').replace(/"/g,'""')+'"').join(','))].join('\r\n');const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));a.download='hypervic-reservations.csv';a.click();URL.revokeObjectURL(a.href)}async function notifications(){const x=await api('api/notifications.php');const rows=x.notifications||[];let f=new FormData();f.append('action','read');await api('api/notifications.php?action=read',{method:'POST',body:f});set(pageHeading('Notifications','Reservation updates and rental reminders.')+`<div class="panel">${rows.length?rows.map(n=>`<article class="summary-row"><div><strong>${esc(n.title)}</strong><p>${esc(n.message)}</p><small>${esc(n.created_at)}</small></div><div>${n.read_at?'':'<span class="badge Available">New</span>'}${me.role==='admin'&&n.event_type==='reservation_pending'&&n.reservation_id?` <button class="primary" onclick="navigateTo('reservations')">View Reservation</button>`:''}</div></article>`).join(''):'<p class="empty-state">You have no notifications.</p>'}</div>`)}async function account(){set(pageHeading('Account Information','Your profile details for the signed-in account.')+`<section class="panel" style="max-width:680px"><div class="summary-list"><div class="summary-row"><span>Full name</span><strong>${esc(me.name)}</strong></div><div class="summary-row"><span>Email</span><strong>${esc(me.email)}</strong></div><div class="summary-row"><span>Account role</span><strong>${esc(me.role==='admin'?'Administrator':'Customer')}</strong></div></div></section>`)}
async function changeTruckStatus(id,status){
 let f=new FormData();f.append('action','status');f.append('id',id);f.append('status',status);
 let x=await api('api/trucks.php',{method:'POST',body:f});
 if(!x.success){showMessageBox(x.message||'Unable to update truck status.','error');trucks();return;}
 showMessageBox('Truck status updated to '+status+'.');
 trucks();
}

async function addTruck(){let code=prompt('Truck code, e.g. TRK-007');if(!code)return;let plate=prompt('Plate number');let type=prompt('Truck type','6-Wheeled Cargo Truck');let cap=prompt('Capacity in tons','10');let f=new FormData();f.append('action','add');f.append('truck_code',code);f.append('plate_number',plate);f.append('truck_type',type);f.append('capacity_tons',cap);let x=await api('api/trucks.php',{method:'POST',body:f});if(!x.success)showMessageBox(x.message,'error');else showMessageBox('Truck added to inventory.');trucks()}
</script></body></html>
