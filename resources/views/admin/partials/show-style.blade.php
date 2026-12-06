<style>
/* ══════════════════════════════════════
   SHOW PAGE — Shared Professional Style
══════════════════════════════════════ */

/* ── Hero header ── */
.show-hero{background:linear-gradient(135deg,rgba(20,184,166,.13),rgba(59,130,246,.08));border:1px solid rgba(20,184,166,.18);border-radius:24px;padding:28px 32px;margin-bottom:28px;position:relative;overflow:hidden;}
.show-hero::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(20,184,166,.09),transparent 70%);top:-70px;right:-50px;pointer-events:none;}
.show-hero::after{content:'';position:absolute;width:160px;height:160px;border-radius:50%;background:radial-gradient(circle,rgba(59,130,246,.07),transparent 70%);bottom:-50px;left:15%;pointer-events:none;}

/* ── Avatar ring ── */
.show-avatar-ring{width:88px;height:88px;border-radius:50%;border:3px solid rgba(20,184,166,.45);padding:3px;background:rgba(255,255,255,.05);flex-shrink:0;}
.show-avatar-ring img{width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;}
.show-avatar-initials{width:100%;height:100%;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#fff;}

/* ── Hero info ── */
.show-name{font-size:26px;font-weight:800;color:var(--text-main);margin:0 0 5px;line-height:1.2;}
.show-sub{font-size:13.5px;color:#94a3b8;margin:0;}
.show-badges{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;}

/* ── Action buttons ── */
.btn-show-edit{display:inline-flex;align-items:center;gap:7px;background:linear-gradient(135deg,#2563eb,#1e40af);color:#fff!important;border:none;border-radius:12px;padding:10px 20px;font-size:13.5px;font-weight:700;text-decoration:none;transition:.2s;box-shadow:0 4px 14px rgba(37,99,235,.3);}
.btn-show-edit:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(37,99,235,.42);color:#fff;}
.btn-show-back{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,.07);color:var(--text-main)!important;border:1px solid var(--border-color);border-radius:12px;padding:10px 20px;font-size:13.5px;font-weight:600;text-decoration:none;transition:.2s;}
.btn-show-back:hover{background:rgba(255,255,255,.12);}

/* ── Section cards ── */
.show-section{background:var(--bg-stats);border:1px solid var(--border-color);border-radius:20px;padding:0;overflow:hidden;margin-bottom:20px;box-shadow:0 3px 14px rgba(0,0,0,.1);}
.show-section-head{display:flex;align-items:center;gap:10px;padding:16px 22px;border-bottom:1px solid var(--border-color);background:rgba(255,255,255,.03);}
.show-section-icon{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;flex-shrink:0;}
.show-section-title{font-size:14px;font-weight:700;color:var(--text-main);}

/* ── Info rows ── */
.show-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.show-info-item{padding:16px 22px;border-bottom:1px solid var(--border-color);border-right:1px solid var(--border-color);}
.show-info-item:nth-child(even){border-right:none;}
.show-info-item:last-child,.show-info-item:nth-last-child(2):nth-child(odd){border-bottom:none;}
.show-info-item.full{grid-column:1/-1;border-right:none;}
.show-info-item.full:last-child{border-bottom:none;}
.info-label{font-size:10.5px;text-transform:uppercase;letter-spacing:.6px;color:#64748b;font-weight:700;margin-bottom:5px;display:flex;align-items:center;gap:5px;}
.info-label i{font-size:10px;color:#14b8a6;}
.info-value{font-size:14px;color:var(--text-main);font-weight:500;line-height:1.5;}
.info-null{color:#475569;font-style:italic;}

/* ── Role / status pills ── */
.pill{display:inline-block;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.pill-admin{background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25);}
.pill-researcher{background:rgba(20,184,166,.15);color:#2dd4bf;border:1px solid rgba(20,184,166,.25);}
.pill-active{background:rgba(16,185,129,.15);color:#10b981;border:1px solid rgba(16,185,129,.25);}
.pill-inactive{background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.25);}

/* ── Related list ── */
.show-related-item{display:flex;align-items:center;gap:12px;padding:12px 22px;border-bottom:1px solid var(--border-color);transition:.15s;}
.show-related-item:last-child{border-bottom:none;}
.show-related-item:hover{background:rgba(255,255,255,.03);}
.rel-avatar{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff;flex-shrink:0;}
.rel-name{font-size:13.5px;font-weight:700;color:var(--text-main);}
.rel-sub{font-size:11.5px;color:#94a3b8;margin-top:1px;}

/* ── Empty state ── */
.show-empty{text-align:center;padding:36px 20px;color:#475569;}
.show-empty i{font-size:30px;display:block;margin-bottom:8px;opacity:.35;}
.show-empty p{font-size:13px;margin:0;}

@media(max-width:640px){
  .show-hero{padding:20px 18px;}
  .show-name{font-size:20px;}
  .show-info-grid{grid-template-columns:1fr;}
  .show-info-item{border-right:none!important;}
  .show-info-item:last-child{border-bottom:none;}
}
</style>
