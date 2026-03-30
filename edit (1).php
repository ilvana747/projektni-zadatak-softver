:root {
    --bg: #0d1117;
    --bg2: #161b22;
    --bg3: #21262d;
    --border: #30363d;
    --primary: #2f81f7;
    --primary-hover: #1f6feb;
    --text: #e6edf3;
    --text-muted: #7d8590;
    --success: #3fb950;
    --warning: #d29922;
    --danger: #f85149;
    --info: #39c5cf;
    --radius: 10px;
    --shadow: 0 4px 20px rgba(0,0,0,0.4);
}

* { box-sizing: border-box; }

body {
    font-family: 'Sora', sans-serif;
    background-color: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.font-mono { font-family: 'JetBrains Mono', monospace; }

/* NAVBAR */
.navbar {
    background: var(--bg2) !important;
    border-bottom: 1px solid var(--border);
    padding: 0.75rem 1.5rem;
}
.brand-icon {
    width: 34px; height: 34px;
    background: linear-gradient(135deg, var(--primary), #a371f7);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
}
.brand-text {
    font-size: 1.1rem; font-weight: 600; letter-spacing: -0.3px;
    color: var(--text);
}
.brand-text strong { color: var(--primary); }
.nav-link { color: var(--text-muted) !important; font-size: 0.9rem; padding: 0.4rem 0.9rem !important; border-radius: 6px; transition: all .2s; }
.nav-link:hover, .nav-link.active { color: var(--text) !important; background: var(--bg3); }

/* CARDS */
.card-custom {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}
.card-custom-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    font-weight: 600;
}

/* STAT CARDS */
.stat-card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem;
    display: flex; align-items: center; gap: 1rem;
    box-shadow: var(--shadow);
    transition: transform .2s;
}
.stat-card:hover { transform: translateY(-2px); }
.stat-icon {
    width: 52px; height: 52px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
}
.stat-blue .stat-icon  { background: rgba(47,129,247,0.15); color: var(--primary); }
.stat-green .stat-icon { background: rgba(63,185,80,0.15);  color: var(--success); }
.stat-orange .stat-icon{ background: rgba(210,153,34,0.15); color: var(--warning); }
.stat-purple .stat-icon{ background: rgba(163,113,247,0.15);color: #a371f7; }
.stat-number { font-size: 1.8rem; font-weight: 700; line-height: 1; }
.stat-label  { font-size: 0.8rem; color: var(--text-muted); margin-top: 2px; }

/* PAGE HEADER */
.page-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 0.2rem; }
.page-subtitle { color: var(--text-muted); font-size: 0.875rem; margin: 0; }
.breadcrumb { font-size: 0.8rem; margin: 0.25rem 0 0; }
.breadcrumb-item a { color: var(--primary); text-decoration: none; }
.breadcrumb-item.active { color: var(--text-muted); }
.breadcrumb-item + .breadcrumb-item::before { color: var(--text-muted); }

/* TABLE */
.table-custom { color: var(--text); font-size: 0.875rem; }
.table-custom thead th {
    background: var(--bg3);
    color: var(--text-muted);
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-color: var(--border);
    padding: 0.75rem 1rem;
}
.table-custom td { border-color: var(--border); padding: 0.75rem 1rem; vertical-align: middle; }
.table-custom tbody tr:hover { background: var(--bg3); }

/* AVATARS */
.avatar-sm {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), #a371f7);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.7rem; font-weight: 700; flex-shrink: 0;
}
.avatar-lg {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), #a371f7);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; font-weight: 700;
}

/* BADGES */
.badge-razred {
    background: rgba(47,129,247,0.15);
    color: var(--primary);
    border: 1px solid rgba(47,129,247,0.3);
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* FORMS */
.form-control-custom, .form-select.form-control-custom {
    background: var(--bg3) !important;
    border: 1px solid var(--border) !important;
    color: var(--text) !important;
    border-radius: 8px;
}
.form-control-custom:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(47,129,247,0.2) !important;
    outline: none;
}
.form-control-custom::placeholder { color: var(--text-muted); }
.form-label { font-size: 0.875rem; font-weight: 500; color: var(--text); margin-bottom: 0.4rem; }
select option { background: var(--bg3); }

/* BUTTONS */
.btn-primary-custom {
    background: var(--primary); border: none; color: #fff;
    border-radius: 8px; font-weight: 600; padding: 0.45rem 1.1rem;
    transition: background .2s;
}
.btn-primary-custom:hover { background: var(--primary-hover); color: #fff; }

.btn-warning-custom {
    background: var(--warning); border: none; color: #000;
    border-radius: 8px; font-weight: 600; padding: 0.45rem 1.1rem;
}
.btn-danger-custom {
    background: var(--danger); border: none; color: #fff;
    border-radius: 8px; font-weight: 600; padding: 0.45rem 1.1rem;
}

/* Bootstrap outline btn overrides for dark */
.btn-outline-warning { color: var(--warning); border-color: var(--warning); }
.btn-outline-warning:hover { background: var(--warning); color: #000; }
.btn-outline-danger  { color: var(--danger);  border-color: var(--danger); }
.btn-outline-danger:hover  { background: var(--danger);  color: #fff; }
.btn-outline-info    { color: var(--info);    border-color: var(--info); }
.btn-outline-info:hover    { background: var(--info);    color: #000; }
.btn-outline-secondary { color: var(--text-muted); border-color: var(--border); }
.btn-outline-secondary:hover { background: var(--bg3); color: var(--text); border-color: var(--border); }

/* ALERTS */
.alert-success-custom {
    background: rgba(63,185,80,0.1);
    border: 1px solid rgba(63,185,80,0.3);
    color: #3fb950;
    border-radius: var(--radius);
}
.alert-danger-custom {
    background: rgba(248,81,73,0.1);
    border: 1px solid rgba(248,81,73,0.3);
    color: #f85149;
    border-radius: var(--radius);
    padding: 1rem;
}
.btn-close { filter: invert(1); }

/* DETAIL ITEM */
.detail-item { display: flex; flex-direction: column; gap: 3px; }
.detail-label { font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.4px; }
.detail-value { font-size: 0.925rem; color: var(--text); }
.detail-value a { color: var(--primary); text-decoration: none; }

/* QUICK LINKS */
.quick-link {
    display: flex; align-items: center; gap: 0.6rem;
    padding: 0.6rem 0.9rem;
    border-radius: 8px;
    background: var(--bg3);
    color: var(--text);
    text-decoration: none;
    font-size: 0.875rem;
    border: 1px solid var(--border);
    transition: all .2s;
}
.quick-link:hover { background: rgba(47,129,247,0.12); border-color: var(--primary); color: var(--primary); }

/* MODAL (confirm delete) */
.modal-custom .modal-content {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
}
.modal-custom .modal-header, .modal-custom .modal-footer {
    border-color: var(--border);
}

/* FOOTER */
.footer {
    background: var(--bg2);
    border-top: 1px solid var(--border);
    margin-top: auto;
}
.footer-text { font-size: 0.8rem; color: var(--text-muted); }

/* link color override */
a { color: var(--primary); }
.link-primary { color: var(--primary) !important; }
