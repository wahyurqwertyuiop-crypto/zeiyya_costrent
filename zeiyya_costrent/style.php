<style>
:root {
    --pink: #ff6fb5;
    --pink-soft: #ffe8f4;
    --purple: #8b5cf6;
    --indigo: #6676ff;
    --blue: #dff6ff;
    --dark: #483b72;
    --line: #eadfff;
}
* { transition: all .18s ease; }
body {
    background:
        radial-gradient(circle at top left, rgba(255,255,255,.7), transparent 18%),
        radial-gradient(circle at bottom right, rgba(255,255,255,.6), transparent 14%),
        linear-gradient(140deg, #fff3f9 0%, #efe6ff 46%, #e7f8ff 100%);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    color: var(--dark);
    display: flex;
    flex-direction: column;
}
.glass-nav, .glass-card, .form-card, .stat-card {
    background: rgba(255,255,255,.78);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.8);
    box-shadow: 0 16px 45px rgba(89, 65, 140, .12);
    border-radius: 24px;
}
.glass-nav { margin-top: 16px; }
.hero-card {
    border-radius: 30px;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(255,111,181,.94), rgba(139,92,246,.93));
    color: #fff;
    box-shadow: 0 24px 52px rgba(126,82,195,.24);
}
.text-purple { color: var(--dark) !important; }
.nav-link {
    color: var(--dark) !important;
    border-radius: 999px;
    font-weight: 600;
    padding: .55rem 1rem !important;
}
.nav-link:hover, .nav-link.active { background: linear-gradient(135deg, #ffe0ef, #ebddff); }
.btn-back-cute {
    border: 0;
    border-radius: 999px;
    padding: .58rem 1rem;
    background: linear-gradient(135deg, #ffd6e8, #ede0ff);
    color: var(--dark);
    font-weight: 700;
    box-shadow: 0 8px 20px rgba(139,92,246,.14);
}
.btn-anime {
    background: linear-gradient(135deg, var(--pink), var(--purple));
    color: #fff;
    border: none;
    border-radius: 16px;
    font-weight: 700;
    box-shadow: 0 10px 22px rgba(139,92,246,.16);
}
.btn-anime:hover { color: #fff; transform: translateY(-1px); }
.btn-soft {
    background: linear-gradient(135deg, #fff1f8, #f2ecff);
    border: 1px solid var(--line);
    color: var(--dark);
    border-radius: 16px;
}
.tag-soft {
    display: inline-block;
    padding: .36rem .85rem;
    border-radius: 999px;
    background: var(--pink-soft);
    color: #c73d8a;
    font-size: .84rem;
    font-weight: 700;
}
.form-control, .form-select {
    border-radius: 16px;
    padding: .78rem .95rem;
    border: 1px solid var(--line);
    box-shadow: none !important;
}
.form-control:focus, .form-select:focus {
    border-color: #caa7ff;
    box-shadow: 0 0 0 .2rem rgba(139,92,246,.12) !important;
}
.table thead th { background: #fff2f8; color: var(--dark); border-bottom: 0; white-space: nowrap; }
.badge-soft-success { background: #dbffe8; color: #13864a; }
.badge-soft-warning { background: #fff5d6; color: #ad7300; }
.badge-soft-danger  { background: #ffe1e6; color: #c43a55; }
.badge-soft-info    { background: #ddf4ff; color: #17628e; }
.kostum-thumb { width: 72px; height: 72px; object-fit: cover; border-radius: 18px; border: 3px solid #fff; box-shadow: 0 8px 18px rgba(72,59,114,.12); }
.kostum-thumb-stack { display:flex; gap:.4rem; }
.soft-alert { border: 0; border-radius: 18px; background: linear-gradient(135deg, #fff2f8, #eff5ff); }
.small-note { font-size: .92rem; color: #7c739f; }
.container { flex: 1; }
.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select { border: 1px solid var(--line); border-radius: 12px; padding: .35rem .55rem; margin-left: .5rem; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background: linear-gradient(135deg, #ffd5e8, #ebddff) !important; color: var(--dark) !important; border-radius: 999px !important; }
footer a { transition: .3s; }
footer a:hover { text-decoration: underline; opacity: .85; transform: translateX(3px); }
.chart-card canvas { max-height: 320px; }
</style>
