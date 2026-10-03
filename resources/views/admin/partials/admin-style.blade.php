<style>
body{background:linear-gradient(135deg,#0f172a,#111827,#020617);min-height:100vh;color:#fff;font-family:'Segoe UI',sans-serif;}
.main-box{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:28px;padding:30px;backdrop-filter:blur(15px);box-shadow:0 15px 40px rgba(0,0,0,.25);}
.page-title{font-size:30px;font-weight:800;color:#fff;margin:0;}
.page-title i{color:#14b8a6;margin-right:10px;}
.alert{border:none;border-radius:14px;font-weight:600;}
.table-box{background:#0f172a;border-radius:24px;overflow:hidden;border:1px solid rgba(255,255,255,.08);box-shadow:0 10px 30px rgba(0,0,0,.25);}
.table{width:100%;margin:0!important;color:#fff!important;background:#1e293b!important;}
.table thead{background:linear-gradient(135deg,#14b8a6,#0f766e)!important;}
.table thead th{color:#fff!important;border:none!important;padding:16px 18px!important;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;}
.table tbody tr{background:#1e293b!important;transition:.2s;}
.table tbody tr:nth-child(even){background:#273449!important;}
.table tbody tr:hover td{background:#334155!important;}
.table tbody td{color:#f8fafc!important;padding:15px 18px!important;border-color:rgba(255,255,255,.05)!important;background:transparent!important;font-size:14px;vertical-align:middle;}
.table tbody td:first-child{color:#38bdf8!important;font-weight:700;}
.btn{border:none;border-radius:12px;transition:.25s;font-weight:600;}
.btn:hover{transform:translateY(-2px);}
.table .btn{width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;padding:0;margin-right:4px;}
.btn-success{background:linear-gradient(135deg,#10b981,#059669);color:#fff!important;}
.btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff!important;}
.btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff!important;}
.btn-secondary{background:linear-gradient(135deg,#64748b,#475569);color:#fff!important;}
.btn-teal{background:linear-gradient(135deg,#14b8a6,#0f766e);color:#fff!important;}
.form-control,.form-select{height:52px;border:1.5px solid rgba(255,255,255,.12);border-radius:13px;background:rgba(255,255,255,.08);color:#fff;padding-left:14px;transition:.2s;width:100%;}
.form-control:focus,.form-select:focus{background:rgba(255,255,255,.13);border-color:#14b8a6;box-shadow:0 0 0 3px rgba(20,184,166,.2);outline:none;color:#fff;}
.form-control::placeholder{color:#94a3b8;}
.form-control.is-invalid{border-color:#f87171!important;}
.invalid-feedback{color:#f87171;font-size:12px;margin-top:4px;display:none;}
.form-control.is-invalid~.invalid-feedback{display:block;}
label{color:#e2e8f0;font-weight:600;margin-bottom:8px;display:block;}
textarea.form-control{height:auto;padding-top:12px;}
.details-table{width:100%;}
.details-table tr{border-bottom:1px solid rgba(255,255,255,.08);}
.details-table th{width:200px;padding:16px 18px;color:#14b8a6;background:#172554;}
.details-table td{padding:16px 18px;color:#fff;background:#1e293b;}
.pagination-wrap{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:20px;}
.pagination-info{font-size:13px;color:#94a3b8;}
.pagination-nav{display:flex;gap:6px;}
.page-btn{width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;text-decoration:none;background:rgba(255,255,255,.08);color:#e2e8f0;border:1px solid rgba(255,255,255,.1);transition:.2s;}
.page-btn:hover:not(.disabled):not(.page-active){border-color:#14b8a6;color:#14b8a6;}
.page-active{background:linear-gradient(135deg,#14b8a6,#0f766e);color:#fff!important;border-color:transparent;box-shadow:0 4px 12px rgba(20,184,166,.35);}
.page-btn.disabled{opacity:.35;cursor:not-allowed;}
.del-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);backdrop-filter:blur(4px);z-index:99999;align-items:center;justify-content:center;}
.del-overlay.active{display:flex;}
.del-modal{background:#1e293b;border:1px solid rgba(255,255,255,.1);border-radius:24px;padding:36px 40px;text-align:center;max-width:380px;width:90%;box-shadow:0 25px 60px rgba(0,0,0,.5);animation:popIn .3s cubic-bezier(.34,1.56,.64,1);}
.del-icon{width:64px;height:64px;border-radius:50%;background:rgba(239,68,68,.15);color:#ef4444;display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 16px;}
.del-name{color:#38bdf8;font-weight:700;}
.btn-del-confirm{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;border:none;border-radius:50px;padding:11px 28px;font-weight:700;cursor:pointer;transition:.2s;}
.btn-del-confirm:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(239,68,68,.35);}
.btn-del-cancel{background:rgba(255,255,255,.08);color:#e2e8f0;border:1px solid rgba(255,255,255,.1);border-radius:50px;padding:11px 28px;font-weight:600;cursor:pointer;transition:.2s;}
.btn-del-cancel:hover{background:rgba(255,255,255,.14);}
@keyframes popIn{from{opacity:0;transform:scale(.85)}to{opacity:1;transform:scale(1)}}
@media(max-width:768px){
  .page-title{font-size:22px;}.main-box{padding:18px;}
  .table thead{display:none;}
  .table,.table tbody,.table tr,.table td{display:block;width:100%;}
  .table tr{margin-bottom:14px;border-radius:16px;overflow:hidden;background:#1e293b!important;}
  .table td{display:flex;justify-content:space-between;align-items:center;padding:14px 16px!important;border-bottom:1px solid rgba(255,255,255,.05);}
  .table td::before{font-weight:700;color:#14b8a6;}
}
</style>

<script>
function closeDelModal() {
  document.getElementById('delOverlay').classList.remove('active');
}
document.addEventListener('DOMContentLoaded', function() {
  const overlay = document.getElementById('delOverlay');
  if (overlay) overlay.addEventListener('click', function(e) { if(e.target===this) closeDelModal(); });
  setTimeout(()=>document.querySelectorAll('.auto-hide').forEach(e=>e.style.display='none'), 3500);
});
</script>
