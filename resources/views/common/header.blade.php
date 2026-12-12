<style>
body{background:#f5f6fa;}
.topbar{
    margin-left:250px;
    position:sticky;
    top:0;
    z-index:900;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    padding:14px 24px;
    background:#fff;
    border-bottom:1px solid #e5e7eb;
}
.topbar h1{font-size:22px;font-weight:700;margin:0;}
.topbar-user{display:flex;align-items:center;gap:10px;font-weight:500;}
.avatar{
    width:38px;height:38px;border-radius:50%;
    display:grid;place-items:center;
    background:#6c63ff;color:#fff;font-weight:700;
}
.content{padding:24px;}
.panel{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px;}
.form-panel{max-width:900px;}
.form-label{font-weight:600;}
.btn-primary{
    --bs-btn-bg:#6c63ff;--bs-btn-border-color:#6c63ff;
    --bs-btn-hover-bg:#574fe0;--bs-btn-hover-border-color:#574fe0;
    --bs-btn-active-bg:#574fe0;--bs-btn-active-border-color:#574fe0;
}
.actions{display:flex;gap:8px;}
.table td{vertical-align:middle;}
.dataTables_wrapper .dataTables_filter{
    display:flex;justify-content:flex-end;align-items:center;gap:12px;flex-wrap:wrap;
}
.dataTables_wrapper .dataTables_filter label{margin:0;}
@media (max-width:768px){
    .topbar{margin-left:0;}
    .content{padding:16px;}
}
</style>

@php($userName = optional(auth()->user())->name ?? 'Admin')

<header class="topbar">
    <h1>{{ $title ?? 'Dashboard' }}</h1>
    <div class="topbar-user">
        <span class="avatar">{{ strtoupper(mb_substr($userName, 0, 1)) }}</span>
        <span>{{ $userName }}</span>
    </div>
</header>