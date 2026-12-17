<!--font-awesome-shared--><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root{--navy:#172B4D;--navy-light:#243D63;--gold:#D9A928;--cream:#F7F5EF;--text:#27364B;--muted:#8993A3;--border:#E8E9EC;--green:#218653;--red:#D94B45;--shadow:0 5px 20px rgba(23,43,77,.055)}
.sidebar{position:fixed;left:0;top:0;width:245px;height:100vh;height:100dvh;background:radial-gradient(circle at top right,rgba(217,169,40,.13),transparent 35%),linear-gradient(160deg,#1C3459 0%,#172B4D 55%,#10213D 100%);padding:28px 18px;display:flex;flex-direction:column;z-index:100;overflow-y:auto;transition:width .25s ease;box-shadow:5px 0 25px rgba(23,43,77,.08);font-family:'Inter',Arial,sans-serif}
.sidebar .brand{display:flex;align-items:center;gap:12px;padding:0 10px 35px;color:#fff;flex-shrink:0}
.sidebar .brand img{width:43px;height:43px;object-fit:contain;background:#fff;border-radius:12px;padding:4px;flex-shrink:0;box-shadow:0 4px 12px rgba(0,0,0,.12)}
.sidebar .brand-name{font-size:18px;font-weight:900;letter-spacing:-.5px;white-space:nowrap}
.sidebar .brand-name span{color:var(--gold)}
.sidebar .nav-label{color:#91A0B7;font-size:10px;font-weight:800;letter-spacing:1.5px;padding:0 12px;margin-bottom:13px}
.sidebar .nav-links{display:flex;flex-direction:column;gap:7px}
.sidebar .nav-links a{text-decoration:none;color:#D6DDE8;display:flex;align-items:center;gap:13px;padding:13px 14px;border-radius:11px;font-size:13px;font-weight:600;transition:.2s;white-space:nowrap;border:1px solid transparent}
.sidebar .nav-links a:hover,.sidebar .nav-links a.active{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.08)}
.sidebar .nav-links a.active{border-left:3px solid var(--gold);background:linear-gradient(90deg,rgba(217,169,40,.19),rgba(255,255,255,.08))}
.sidebar .nav-icon{width:22px;min-width:22px;text-align:center;font-size:17px}
.sidebar .sidebar-bottom{margin-top:auto;border-top:1px solid rgba(255,255,255,.13);padding-top:18px}
.sidebar .user-info{display:flex;align-items:center;gap:10px;padding:10px;margin-bottom:10px;min-width:0;background:rgba(255,255,255,.06);border-radius:12px}
.sidebar .avatar{width:37px;height:37px;border-radius:12px;background:var(--gold);color:var(--navy);display:grid;place-items:center;font-weight:900;flex-shrink:0}
.sidebar .user-name{color:#fff;font-size:12px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sidebar .user-role{color:#AAB6C8;font-size:10px;margin-top:3px}
.sidebar .logout{width:100%;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.08);color:#fff;padding:12px;border-radius:10px;font-weight:700;cursor:pointer;font-size:12px;transition:.2s;font-family:inherit}
.sidebar .logout:hover{background:rgba(217,169,40,.18);border-color:rgba(217,169,40,.35);color:#FFE6A0}
.app-content{margin-left:245px;padding:32px 38px;width:calc(100% - 245px);max-width:1600px;transition:margin .25s ease,width .25s ease}
@media (min-width:1101px) and (max-width:1366px){.sidebar{width:215px}.app-content{margin-left:215px;width:calc(100% - 215px);padding:28px}}
@media (min-width:761px) and (max-width:1100px){
.sidebar{width:82px;padding:20px 10px}
.sidebar .brand{justify-content:center;padding:0 0 26px}
.sidebar .brand-name,.sidebar .nav-label,.sidebar .user-info{display:none}
.sidebar .nav-links{gap:9px}
.sidebar .nav-links a{flex-direction:column;justify-content:center;gap:6px;min-height:63px;padding:8px 2px;font-size:10px;border-left:0}
.sidebar .nav-links a.active{border-left:0;border-bottom:2px solid var(--gold)}
.sidebar .nav-icon{font-size:21px}
.sidebar .sidebar-bottom{padding-top:12px}
.sidebar .logout{min-height:47px;padding:7px 2px;font-size:10px}
.app-content{margin-left:82px;width:calc(100% - 82px);padding:25px 23px}}
@media (max-width:760px){
.sidebar{position:sticky;top:0;width:100%;height:auto;max-height:none;padding:12px 14px 10px;overflow:visible;box-shadow:0 5px 18px rgba(23,43,77,.13)}
.sidebar .brand{padding:0 3px 12px;gap:9px}
.sidebar .brand img{width:36px;height:36px;border-radius:10px}
.sidebar .brand-name{font-size:16px}
.sidebar .nav-label,.sidebar .sidebar-bottom{display:none}
.sidebar .nav-links{flex-direction:row;align-items:stretch;gap:7px;overflow-x:auto;overflow-y:hidden;padding:0 0 5px;scrollbar-width:none}
.sidebar .nav-links::-webkit-scrollbar{display:none}
.sidebar .nav-links a{flex:0 0 auto;flex-direction:column;justify-content:center;gap:5px;min-width:67px;min-height:57px;padding:7px 9px;font-size:10px;border-left:0;border-radius:10px}
.sidebar .nav-links a.active{border-left:0;border-bottom:2px solid var(--gold)}
.sidebar .nav-icon{font-size:19px}
.app-content{width:100%;margin-left:0;padding:22px 17px}}

/* ---- show/hide button ---- */
:root{--sb-btn-left:225px}
.sidebar{transition:transform .25s ease,width .25s ease}
.sidebar-toggle{position:fixed;top:14px;left:var(--sb-btn-left);width:42px;height:42px;border-radius:12px;border:2px solid #fff;background:#3B5B92;color:#fff;font-size:16px;display:grid;place-items:center;cursor:pointer;z-index:120;box-shadow:0 4px 14px rgba(23,43,77,.25);transition:left .25s ease,background .2s}
.sidebar-toggle:hover{background:#2F4C7D}
body.sb-collapsed .sidebar{transform:translateX(-100%);box-shadow:none}
body.sb-collapsed .sidebar-toggle{left:12px}
body.sb-collapsed .sidebar ~ main,
body.sb-collapsed .sidebar ~ .main,
body.sb-collapsed .sidebar ~ .main-content,
body.sb-collapsed .sidebar ~ .content,
body.sb-collapsed .sidebar ~ .app-content{margin-left:0!important;width:100%!important;padding-left:68px!important}
@media (min-width:1101px) and (max-width:1366px){:root{--sb-btn-left:195px}}
@media (min-width:761px) and (max-width:1100px){:root{--sb-btn-left:62px}}
@media (max-width:760px){
.sidebar-toggle{left:auto;right:12px;top:10px;width:38px;height:38px}
body.sb-collapsed .sidebar-toggle{left:auto;right:12px}
body.sb-collapsed .sidebar{display:none}
body.sb-collapsed .sidebar ~ main,
body.sb-collapsed .sidebar ~ .main,
body.sb-collapsed .sidebar ~ .main-content,
body.sb-collapsed .sidebar ~ .content,
body.sb-collapsed .sidebar ~ .app-content{padding-left:17px!important;padding-top:58px!important}}
@media print{.sidebar,.sidebar-toggle{display:none!important}}</style>
