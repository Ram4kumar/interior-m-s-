:root{
  --bg:#0b0f1e; --bg2:#111733; --card:#151b35; --card2:#1a2142;
  --text:#e6eaf5; --muted:#8a93b3; --border:#262d52;
  --primary:#6366f1; --primary2:#8b5cf6; --accent:#06b6d4;
  --green:#10b981; --red:#ef4444; --amber:#f59e0b; --pink:#ec4899;
  --radius:14px;
}
*{box-sizing:border-box}
html,body{margin:0;padding:0;font-family:-apple-system,Segoe UI,Roboto,Inter,sans-serif;background:var(--bg);color:var(--text)}
a{color:inherit;text-decoration:none}
.muted{color:var(--muted)} .small{font-size:12px} .r{float:right}

/* ---------- LOGIN ---------- */
.login-body{min-height:100vh;display:flex;align-items:center;justify-content:center;
  background:radial-gradient(800px 600px at 20% 30%,#1e1448 0%,transparent 60%),
             radial-gradient(800px 600px at 80% 70%,#0a3a5a 0%,transparent 60%),var(--bg)}
.login-wrap{width:100%;max-width:420px;padding:24px}
.login-card,.demo-card{background:rgba(21,27,53,.7);backdrop-filter:blur(10px);border:1px solid var(--border);
  border-radius:20px;padding:32px;text-align:center;margin-bottom:16px}
.login-logo{width:72px;height:72px;margin:0 auto 18px;border-radius:18px;
  background:linear-gradient(135deg,var(--primary),var(--primary2));
  display:flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;letter-spacing:1px;color:#fff;
  box-shadow:0 12px 32px rgba(99,102,241,.4)}
.login-card h1{margin:0 0 6px;font-size:28px}
.demo-card{padding:16px 20px;text-align:center}
.demo-grid{display:flex;justify-content:space-around;gap:12px;margin-top:6px}

/* ---------- LAYOUT ---------- */
.app{display:flex;min-height:100vh}
.sidebar{width:240px;background:#0d1228;border-right:1px solid var(--border);display:flex;flex-direction:column;padding:18px 14px}
.brand{display:flex;align-items:center;gap:10px;margin-bottom:18px}
.brand-logo{width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,var(--primary),var(--primary2));
  display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
.brand-title{font-weight:700;font-size:14px}
.brand-sub{font-size:11px;color:var(--muted)}
.nav-label{color:var(--muted);font-size:10px;letter-spacing:1.5px;padding:8px 8px;margin-top:4px}
.nav{display:flex;flex-direction:column;gap:2px;flex:1}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;color:#cdd3eb;font-size:14px}
.nav-item:hover{background:#161d3a}
.nav-item.active{background:linear-gradient(90deg,rgba(99,102,241,.18),transparent);color:#fff;
  box-shadow:inset 3px 0 0 var(--primary)}
.nav-icon{width:22px;text-align:center}
.user-box{display:flex;align-items:center;gap:10px;padding:10px;border-top:1px solid var(--border);margin-top:8px}
.avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary2));
  display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700}
.avatar.small{width:30px;height:30px;font-size:11px}
.user-info{flex:1}
.user-name{font-weight:600;font-size:13px}
.user-role{font-size:11px;color:var(--muted)}
.logout{color:var(--muted);font-size:18px;padding:6px}

.main{flex:1;display:flex;flex-direction:column;background:var(--bg)}
.topbar{display:flex;justify-content:space-between;align-items:center;padding:18px 28px;border-bottom:1px solid var(--border)}
.topbar h2{margin:0;font-size:18px;display:flex;align-items:center;gap:8px}
.topbar h2 .dot{width:8px;height:8px;border-radius:50%;background:var(--primary)}
.topbar-right{display:flex;align-items:center;gap:10px;font-size:14px}
.content{padding:24px 28px;flex:1}

/* ---------- ALERTS ---------- */
.alert{margin:16px 28px;padding:12px 16px;border-radius:10px;font-size:14px}
.alert.success{background:rgba(16,185,129,.15);color:#6ee7b7;border:1px solid rgba(16,185,129,.3)}
.alert.error{background:rgba(239,68,68,.15);color:#fca5a5;border:1px solid rgba(239,68,68,.3)}

/* ---------- STAT CARDS ---------- */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:24px}
.stat-card{padding:20px;border-radius:var(--radius);color:#fff;position:relative;overflow:hidden;
  box-shadow:0 8px 24px rgba(0,0,0,.25)}
.stat-label{font-size:11px;letter-spacing:1px;opacity:.9;font-weight:600}
.stat-value{font-size:28px;font-weight:700;margin:6px 0}
.stat-sub{font-size:12px;opacity:.85}
.card-purple{background:linear-gradient(135deg,#6366f1,#8b5cf6)}
.card-blue{background:linear-gradient(135deg,#0ea5e9,#06b6d4)}
.card-orange{background:linear-gradient(135deg,#f97316,#fb923c)}
.card-green{background:linear-gradient(135deg,#10b981,#34d399)}
.card-emerald{background:linear-gradient(135deg,#059669,#10b981)}
.card-red{background:linear-gradient(135deg,#ef4444,#f87171)}
.card-pink{background:linear-gradient(135deg,#ec4899,#f472b6)}
.card-amber{background:linear-gradient(135deg,#f59e0b,#fbbf24)}

/* ---------- CARDS / SECTIONS ---------- */
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:20px}
.card h3{margin:0 0 14px;font-size:16px}
.card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px}
.card-head h3{margin:0}
.row.two-col{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
@media (max-width:900px){.row.two-col{grid-template-columns:1fr}}

.status-list{list-style:none;padding:0;margin:0}
.status-list li{padding:10px 0;border-bottom:1px dashed var(--border);font-size:14px}
.status-list li:last-child{border-bottom:0}
.dot-status{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:8px;vertical-align:middle}

.activity-list{list-style:none;padding:0;margin:0}
.activity-list li{padding:10px 0;border-bottom:1px dashed var(--border);font-size:14px}
.activity-list li:last-child{border-bottom:0}

/* ---------- TABLES ---------- */
.table{width:100%;border-collapse:collapse;font-size:14px}
.table th,.table td{padding:11px 12px;text-align:left;border-bottom:1px solid var(--border)}
.table th{color:var(--muted);font-size:11px;letter-spacing:1px;text-transform:uppercase;font-weight:600}
.table tr:hover td{background:rgba(99,102,241,.05)}
.row-warning td{background:rgba(245,158,11,.06)}

/* ---------- FORMS ---------- */
.form label{display:block;font-size:11px;letter-spacing:1px;color:var(--muted);font-weight:600;margin-bottom:6px;margin-top:10px}
.form input,.form select,.form textarea{
  width:100%;background:#0f1430;border:1px solid var(--border);color:var(--text);
  padding:10px 12px;border-radius:10px;font-size:14px;outline:none}
.form input:focus,.form select:focus,.form textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(99,102,241,.2)}
.form textarea{min-height:80px;resize:vertical}
.form.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:10px 16px}
.form.grid-2 .col-2{grid-column:span 2}
.form .actions{margin-top:16px;display:flex;gap:10px}

/* ---------- BUTTONS ---------- */
.btn{display:inline-block;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:600;
  border:1px solid var(--border);background:#1a2142;color:var(--text);cursor:pointer;transition:.15s}
.btn:hover{background:#222a55}
.btn-primary{background:linear-gradient(135deg,var(--primary),var(--primary2));border-color:transparent;color:#fff}
.btn-primary:hover{filter:brightness(1.1)}
.btn-block{width:100%;padding:12px;font-size:15px;margin-top:8px}
.btn-sm{padding:5px 10px;font-size:12px}
.btn-danger{background:rgba(239,68,68,.15);color:#fca5a5;border-color:rgba(239,68,68,.3)}
.btn-danger:hover{background:rgba(239,68,68,.25)}
.btn-ghost{background:transparent}

/* ---------- BADGES / PILLS ---------- */
.badge{display:inline-block;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600;letter-spacing:.5px}
.badge-purple{background:rgba(139,92,246,.2);color:#c4b5fd}
.badge-cyan{background:rgba(6,182,212,.2);color:#67e8f9}
.badge-red{background:rgba(239,68,68,.2);color:#fca5a5}
.pill{display:inline-block;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:600;text-transform:capitalize}
.pill-pending{background:rgba(99,102,241,.2);color:#a5b4fc}
.pill-ongoing{background:rgba(16,185,129,.2);color:#6ee7b7}
.pill-completed{background:rgba(245,158,11,.2);color:#fcd34d}
.pill-cancelled{background:rgba(239,68,68,.2);color:#fca5a5}
.pill-paid{background:rgba(16,185,129,.2);color:#6ee7b7}
.pill-overdue{background:rgba(239,68,68,.2);color:#fca5a5}
