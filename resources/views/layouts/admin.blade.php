<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard') — Admin Dispar Tomohon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,300&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --em:         #16A34A;
            --em-d:       #15803D;
            --em-xd:      #166534;
            --em-light:   #DCFCE7;
            --em-soft:    #F0FDF4;
            --accent:     #4ADE80;
            --sky:        #22D3EE;
            --amber:      #FBBF24;
            --rose:       #FB7185;
            --ink:        #0D1117;
            --ink-soft:   #3A4250;
            --muted:      #8A93A2;
            --border:     #E4EAF2;
            --surface:    #F0FDF4;
            --white:      #FFFFFF;

            --sb-bg:        #0A1A10;
            --sb-bg2:       #0F2418;
            --sb-border:    rgba(74,222,128,.08);
            --sb-text:      #5A7A62;
            --sb-hover-bg:  rgba(74,222,128,.07);
            --sb-active-bg: rgba(22,163,74,.18);
            --sb-active:    var(--accent);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
            font-weight: 300;
            -webkit-font-smoothing: antialiased;
        }

        .font-serif   { font-family: 'Fraunces', serif; font-weight: 700; }
        .font-serif-i { font-family: 'Fraunces', serif; font-style: italic; font-weight: 300; }

        /* ══ SCROLLBAR ══ */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(22,163,74,.3); border-radius: 99px; }

        /* ══════════════ SIDEBAR ══════════════ */
        #admin-sidebar {
            width: 260px;
            background: var(--sb-bg);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; height: 100%;
            z-index: 40;
            border-right: 1px solid var(--sb-border);
        }

        #admin-sidebar::before {
            content: '';
            display: block; height: 3px; flex-shrink: 0;
            background: linear-gradient(90deg, var(--em), var(--accent), var(--sky));
        }

        .sb-logo {
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--sb-border);
            background: linear-gradient(160deg, rgba(22,163,74,.06) 0%, transparent 100%);
        }

        .sb-logo-icon {
            width: 38px; height: 38px; border-radius: 14px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--em) 0%, #0D9044 100%);
            box-shadow: 0 4px 14px rgba(22,163,74,.4);
        }

        .sb-nav-label {
            font-size: 9px; font-weight: 700;
            letter-spacing: 2.8px; text-transform: uppercase;
            color: rgba(74,222,128,.25); padding: 0 16px;
            margin-bottom: 4px; margin-top: 10px;
        }

        .sb-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 12px;
            font-size: 13px; font-weight: 500;
            color: var(--sb-text); text-decoration: none;
            transition: all .18s; position: relative;
            margin: 1px 8px;
        }
        .sb-link:hover {
            color: #C8F5D8;
            background: var(--sb-hover-bg);
        }
        .sb-link.active {
            color: var(--accent);
            background: var(--sb-active-bg);
        }
        .sb-link.active::before {
            content: '';
            position: absolute; left: -8px; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: linear-gradient(180deg, var(--accent), var(--em));
            border-radius: 0 3px 3px 0;
        }

        .sb-icon { width: 16px; height: 16px; flex-shrink: 0; color: #3A6048; transition: color .18s; }
        .sb-link:hover .sb-icon, .sb-link.active .sb-icon { color: var(--accent); }

        .sb-badge {
            margin-left: auto;
            font-size: 10px; font-weight: 600;
            padding: 2px 8px; border-radius: 20px;
            background: rgba(74,222,128,.08);
            color: #3A6048;
        }
        .sb-link.active .sb-badge {
            background: rgba(74,222,128,.15);
            color: var(--accent);
        }

        .sb-divider {
            height: 1px;
            background: var(--sb-border);
            margin: 8px 8px;
        }

        .sb-user {
            padding: 14px 16px;
            border-top: 1px solid var(--sb-border);
            background: linear-gradient(0deg, rgba(22,163,74,.05) 0%, transparent 100%);
        }
        .sb-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; color: #fff;
            background: linear-gradient(135deg, var(--em), #0D9044);
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(22,163,74,.35);
        }

        /* ══════════════ TOPBAR ══════════════ */
        #admin-topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 30;
        }

        .notif-btn {
            position: relative;
            width: 38px; height: 38px; border-radius: 12px;
            border: 1.5px solid var(--border); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all .18s;
            color: var(--muted);
        }
        .notif-btn:hover { border-color: var(--em); color: var(--em); background: var(--em-soft); }
        .notif-dot {
            position: absolute; top: 7px; right: 7px;
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--em); border: 1.5px solid var(--white);
        }

        /* ══════════════ CARDS ══════════════ */
        .admin-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 24px;
        }

        .stat-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 22px 24px;
            transition: border-color .2s, box-shadow .2s, transform .2s;
            position: relative; overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--em), var(--accent));
            opacity: 0; transition: opacity .2s;
        }
        .stat-card:hover {
            border-color: rgba(22,163,74,.25);
            box-shadow: 0 8px 28px rgba(22,163,74,.1);
            transform: translateY(-2px);
        }
        .stat-card:hover::after { opacity: 1; }

        .stat-icon {
            width: 46px; height: 46px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
        .stat-icon-em     { background: var(--em-light); color: var(--em-d); }
        .stat-icon-sky    { background: #CFFAFE; color: #0E7490; }
        .stat-icon-amber  { background: #FEF3C7; color: #92400E; }
        .stat-icon-rose   { background: #FFE4E6; color: #BE123C; }

        .stat-value {
            font-size: 1.9rem; font-weight: 700;
            letter-spacing: -.03em; color: var(--ink);
            line-height: 1;
        }
        .stat-label {
            font-size: 12px; font-weight: 500;
            color: var(--muted); margin-top: 4px;
            letter-spacing: .3px;
        }
        .stat-delta {
            font-size: 11px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 3px;
            padding: 3px 9px; border-radius: 20px; margin-top: 10px;
        }
        .stat-delta.up      { background: var(--em-light); color: var(--em-d); }
        .stat-delta.down    { background: #FEE2E2; color: #DC2626; }
        .stat-delta.neutral { background: #F1F5F9; color: #64748B; }

        /* ══════════════ TABLE ══════════════ */
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th {
            text-align: left; font-size: 10.5px; font-weight: 700;
            letter-spacing: 1.8px; text-transform: uppercase;
            color: var(--muted); padding: 12px 16px;
            border-bottom: 1.5px solid var(--border);
            white-space: nowrap; background: var(--em-soft);
        }
        .admin-table td {
            padding: 14px 16px; font-size: 13.5px;
            border-bottom: 1px solid var(--border);
            color: var(--ink-soft); vertical-align: middle;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tbody tr { transition: background .15s; }
        .admin-table tbody tr:hover td { background: var(--em-soft); }

        /* ══════════════ BADGES ══════════════ */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 10.5px; font-weight: 700; letter-spacing: .8px;
            text-transform: uppercase; padding: 4px 11px; border-radius: 20px;
        }
        .badge::before {
            content: ''; width: 5px; height: 5px;
            border-radius: 50%; background: currentColor;
        }
        .badge-success { background: var(--em-light); color: var(--em-d); }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .badge-danger  { background: #FEE2E2; color: #DC2626; }
        .badge-info    { background: #CFFAFE; color: #0E7490; }
        .badge-neutral { background: #F1F5F9; color: #64748B; }

        /* ══════════════ BUTTONS ══════════════ */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 12px;
            font-size: 13px; font-weight: 600; letter-spacing: .2px;
            cursor: pointer; transition: all .18s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-decoration: none; border: none; white-space: nowrap;
        }
        .btn-primary {
            background: var(--em); color: #fff;
            box-shadow: 0 2px 8px rgba(22,163,74,.3);
        }
        .btn-primary:hover {
            background: var(--em-d); transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(22,163,74,.4);
        }
        .btn-primary:active { transform: translateY(0); }
        .btn-outline {
            background: var(--white); color: var(--ink-soft);
            border: 1.5px solid var(--border);
        }
        .btn-outline:hover { border-color: var(--em); color: var(--em-d); background: var(--em-soft); }
        .btn-soft { background: var(--em-light); color: var(--em-d); border: none; }
        .btn-soft:hover { background: #BBF7D0; }
        .btn-danger { background: #FEE2E2; color: #DC2626; border: 1.5px solid #FECACA; }
        .btn-danger:hover { background: #FECACA; border-color: #FCA5A5; }
        .btn-sm { padding: 6px 14px; font-size: 12px; border-radius: 9px; }
        .btn-xs { padding: 4px 10px; font-size: 11px; border-radius: 7px; }
        .btn-icon { width: 36px; height: 36px; padding: 0; border-radius: 10px; justify-content: center; }

        /* ══════════════ FORM ══════════════ */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 12px; font-weight: 600;
            color: var(--ink-soft); margin-bottom: 7px; letter-spacing: .3px;
        }
        .form-label .req { color: var(--rose); margin-left: 2px; }
        .form-input {
            width: 100%; padding: 10px 14px;
            background: var(--white); border: 1.5px solid var(--border);
            border-radius: 12px; font-size: 13.5px; font-weight: 300;
            color: var(--ink); outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color .18s, box-shadow .18s;
        }
        .form-input:focus {
            border-color: var(--em);
            box-shadow: 0 0 0 3px rgba(22,163,74,.12);
        }
        .form-input:hover:not(:focus) { border-color: #B0C4B8; }
        .form-input::placeholder { color: var(--muted); }
        .form-input.is-error { border-color: #F87171; }
        .form-input.is-error:focus { box-shadow: 0 0 0 3px rgba(248,113,113,.12); }
        select.form-input {
            cursor: pointer; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238A93A2' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center;
            padding-right: 36px;
        }
        textarea.form-input { resize: vertical; min-height: 100px; line-height: 1.6; }
        .form-hint  { font-size: 11.5px; color: var(--muted); margin-top: 5px; font-weight: 300; }
        .form-error { font-size: 11.5px; color: #DC2626; margin-top: 5px; font-weight: 500; display: flex; align-items: center; gap: 4px; }

        /* Toggle */
        .toggle { position: relative; display: inline-block; width: 40px; height: 22px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; inset: 0; border-radius: 22px; background: var(--border); transition: .25s; cursor: pointer; }
        .toggle-slider::before {
            content: ''; position: absolute; width: 16px; height: 16px; border-radius: 50%;
            background: #fff; left: 3px; top: 3px; transition: .25s;
            box-shadow: 0 1px 4px rgba(0,0,0,.15);
        }
        .toggle input:checked + .toggle-slider { background: var(--em); }
        .toggle input:checked + .toggle-slider::before { transform: translateX(18px); }

        /* ══════════════ ALERTS ══════════════ */
        .alert {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 18px; border-radius: 14px;
            font-size: 13.5px; font-weight: 400; margin-bottom: 24px;
            animation: fadeUp .4s ease both;
        }
        .alert-success { background: var(--em-light); border: 1px solid rgba(22,163,74,.2); color: var(--em-d); }
        .alert-error   { background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626; }
        .alert-warning { background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; }
        .alert-info    { background: #ECFEFF; border: 1px solid #A5F3FC; color: #0E7490; }
        .alert-icon    { flex-shrink: 0; width: 18px; height: 18px; margin-top: 1px; }
        .alert-close   {
            margin-left: auto; background: none; border: none;
            cursor: pointer; color: inherit; opacity: .5; padding: 0;
            flex-shrink: 0; transition: opacity .15s;
        }
        .alert-close:hover { opacity: 1; }

        /* ══════════════ SEARCH ══════════════ */
        .search-wrap { position: relative; display: flex; align-items: center; }
        .search-wrap svg { position: absolute; left: 12px; width: 15px; height: 15px; color: var(--muted); pointer-events: none; }
        .search-wrap input { padding-left: 38px !important; }
        .search-wrap .search-shortcut {
            position: absolute; right: 10px;
            font-size: 10px; font-weight: 600; color: var(--muted);
            background: var(--surface); border: 1px solid var(--border);
            padding: 2px 6px; border-radius: 5px; pointer-events: none;
        }

        /* ══════════════ PAGINATION ══════════════ */
        .pagination { display: flex; gap: 4px; align-items: center; }
        .page-btn {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 34px; height: 34px; border-radius: 9px; padding: 0 6px;
            font-size: 13px; font-weight: 500; border: 1.5px solid var(--border);
            background: var(--white); color: var(--ink-soft);
            text-decoration: none; transition: all .15s;
        }
        .page-btn:hover { border-color: var(--em); color: var(--em-d); background: var(--em-soft); }
        .page-btn.active { background: var(--em); color: #fff; border-color: var(--em); font-weight: 700; box-shadow: 0 2px 8px rgba(22,163,74,.3); }
        .page-btn.disabled { opacity: .4; pointer-events: none; }

        /* ══════════════ SECTION HEADER ══════════════ */
        .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
        .section-title { font-size: 14px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 10px; }
        .section-title-bar { width: 3px; height: 16px; border-radius: 2px; background: linear-gradient(180deg, var(--em), var(--accent)); }

        /* ══════════════ BREADCRUMB ══════════════ */
        .admin-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 11.5px; color: var(--muted); }
        .admin-breadcrumb a { color: var(--muted); text-decoration: none; transition: color .15s; }
        .admin-breadcrumb a:hover { color: var(--em-d); }
        .admin-breadcrumb .sep { color: var(--border); }

        /* ══════════════ PROGRESS ══════════════ */
        .progress-track { height: 6px; background: var(--em-light); border-radius: 99px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--em), var(--accent)); transition: width .5s ease; }

        /* ══════════════ EMPTY STATE ══════════════ */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state-icon {
            width: 64px; height: 64px; border-radius: 20px;
            background: var(--em-soft); border: 2px dashed rgba(22,163,74,.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px; color: var(--em);
        }
        .empty-state h3 { font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 6px; }
        .empty-state p { font-size: 13px; color: var(--muted); font-weight: 300; max-width: 300px; margin: 0 auto 20px; line-height: 1.6; }

        /* ══════════════ DIVIDER ══════════════ */
        .divider { height: 1px; background: var(--border); margin: 20px 0; }
        .divider-text { display: flex; align-items: center; gap: 12px; margin: 20px 0; color: var(--muted); font-size: 12px; }
        .divider-text::before, .divider-text::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* ══════════════ MOBILE ══════════════ */
        #sb-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,.6);
            z-index: 39; opacity: 0; pointer-events: none; transition: opacity .25s;
            backdrop-filter: blur(2px);
        }
        #sb-overlay.open { opacity: 1; pointer-events: all; }

        @media (max-width: 1024px) {
            #admin-sidebar { transform: translateX(-100%); transition: transform .3s cubic-bezier(.4,0,.2,1); }
            #admin-sidebar.open { transform: translateX(0); }
            #main-wrap { margin-left: 0 !important; }
        }

        /* ══════════════ ANIMATIONS ══════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50%       { opacity: .4; }
        }

        .fade-up { animation: fadeUp .45s ease both; }
        .fade-in { animation: fadeIn .3s ease both; }
        .delay-1 { animation-delay: .06s; }
        .delay-2 { animation-delay: .12s; }
        .delay-3 { animation-delay: .18s; }
        .delay-4 { animation-delay: .24s; }
        .delay-5 { animation-delay: .30s; }
    </style>
</head>

<body>

{{-- ── MOBILE OVERLAY ────────────────── --}}
<div id="sb-overlay" onclick="closeSidebar()"></div>

{{-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ --}}
<aside id="admin-sidebar">

    {{-- Logo --}}
    <div class="sb-logo">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="sb-logo-icon">
                <svg style="width:18px;height:18px;color:#fff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                </svg>
            </div>
            <div>
                <div class="font-serif" style="font-size:.95rem;color:#fff;line-height:1.1;">Dispar Tomohon</div>
                <div style="font-size:10px;color:#3A6048;margin-top:2px;font-weight:400;letter-spacing:.3px;">Panel Administrasi</div>
            </div>
        </a>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1;padding:12px 0;overflow-y:auto;">

        <p class="sb-nav-label">Menu Utama</p>

        <a href="{{ route('admin.dashboard') }}"
           class="sb-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="sb-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('admin.berita.index') }}"
           class="sb-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <svg class="sb-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
            Berita
            <span class="sb-badge">{{ \App\Models\Post::count() }}</span>
        </a>

        <a href="{{ route('admin.kategori.index') }}"
           class="sb-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <svg class="sb-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori
            <span class="sb-badge">{{ \App\Models\Category::count() }}</span>
        </a>

        <div class="sb-divider"></div>
        <p class="sb-nav-label">Pengaturan</p>


        <div class="sb-divider"></div>

        <a href="{{ route('home') }}" target="_blank" class="sb-link">
            <svg class="sb-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat Website
            <span style="margin-left:auto;font-size:9px;padding:2px 6px;border-radius:5px;
                         background:rgba(34,211,238,.08);color:#22D3EE;font-weight:600;letter-spacing:.5px;">TAB</span>
        </a>

    </nav>

    {{-- User block --}}
    <div class="sb-user">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;
                    padding:10px;background:rgba(255,255,255,.03);border-radius:12px;
                    border:1px solid var(--sb-border);">
            <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div style="min-width:0;flex:1;">
                <div style="font-size:12.5px;font-weight:600;color:#C8F5D8;
                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ auth()->user()->name }}
                </div>
                <div style="font-size:10px;color:#3A6048;margin-top:1px;text-transform:capitalize;letter-spacing:.3px;">
                    {{ str_replace('_', ' ', auth()->user()->role) }}
                </div>
            </div>
            <span style="width:7px;height:7px;border-radius:50%;background:#4ADE80;flex-shrink:0;
                         box-shadow:0 0 6px rgba(74,222,128,.6);animation:pulse-dot 2s infinite;"></span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    style="width:100%;display:flex;align-items:center;justify-content:center;gap:7px;
                           padding:8px 12px;border-radius:10px;font-size:12px;font-weight:500;
                           background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);
                           color:#3A6048;cursor:pointer;transition:all .18s;
                           font-family:'Plus Jakarta Sans',sans-serif;"
                    onmouseover="this.style.background='rgba(251,113,133,.08)';this.style.color='#FB7185';this.style.borderColor='rgba(251,113,133,.15)'"
                    onmouseout="this.style.background='rgba(255,255,255,.03)';this.style.color='#3A6048';this.style.borderColor='rgba(255,255,255,.06)'">
                <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar dari Akun
            </button>
        </form>
    </div>

</aside>


{{-- ══════════════════════════════════════
     MAIN WRAP
══════════════════════════════════════ --}}
<div id="main-wrap" style="margin-left:260px;display:flex;flex-direction:column;min-height:100vh;">

    {{-- ── TOPBAR ─────────────────────── --}}
    <header id="admin-topbar">

        <div style="display:flex;align-items:center;gap:16px;">
            {{-- Mobile hamburger --}}
            <button onclick="openSidebar()"
                    id="sb-toggle"
                    style="display:none;width:38px;height:38px;border-radius:10px;
                           border:1.5px solid var(--border);background:var(--white);
                           align-items:center;justify-content:center;cursor:pointer;color:var(--muted);">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div>
                <div class="admin-breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">
                        <svg style="width:12px;height:12px;display:inline;vertical-align:-.1em;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Home
                    </a>
                    @hasSection('breadcrumb')
                        <span class="sep">/</span>
                        @yield('breadcrumb')
                    @endif
                </div>
                <h1 style="font-family:'Fraunces',serif;font-weight:700;font-size:1.15rem;
                            color:var(--ink);letter-spacing:-.02em;line-height:1;margin-top:3px;">
                    @yield('page_title', 'Dashboard')
                </h1>
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:8px;">
            <div style="font-size:11.5px;color:var(--muted);font-weight:400;
                        padding:5px 12px;border-radius:99px;
                        border:1px solid var(--border);background:var(--em-soft);
                        display:none;" id="topbar-date"></div>

            <button class="notif-btn" title="Notifikasi">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="notif-dot"></span>
            </button>

            @yield('header_action')
        </div>
    </header>

    {{-- ── MAIN CONTENT ───────────────── --}}
    <main style="flex:1;padding:28px 32px 48px;">

        @if(session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:2px;">Berhasil!</div>
                {{ session('success') }}
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:2px;">Terjadi Kesalahan</div>
                {{ session('error') }}
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('warning'))
        <div class="alert alert-warning">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:2px;">Perhatian</div>
                {{ session('warning') }}
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('info'))
        <div class="alert alert-info">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:2px;">Informasi</div>
                {{ session('info') }}
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div style="font-weight:600;margin-bottom:6px;">Mohon perbaiki kesalahan berikut:</div>
                <ul style="list-style:disc;padding-left:16px;">
                    @foreach($errors->all() as $err)
                    <li style="font-size:13px;margin-bottom:2px;">{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        @yield('content')

    </main>

    {{-- ── FOOTER ─────────────────────── --}}
    <footer style="padding:16px 32px;border-top:1px solid var(--border);
                   display:flex;align-items:center;justify-content:space-between;
                   font-size:11.5px;color:var(--muted);background:var(--white);">
        <span>&copy; {{ date('Y') }} Dinas Pariwisata Kota Tomohon &mdash; All rights reserved</span>
        <span style="display:flex;align-items:center;gap:6px;">
            <span style="width:6px;height:6px;border-radius:50%;background:#4ADE80;display:inline-block;
                         animation:pulse-dot 2s infinite;"></span>
            Sistem berjalan normal
        </span>
    </footer>

</div>


<script>
/* ─ Tanggal topbar ─ */
(function(){
    const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const d = new Date(), el = document.getElementById('topbar-date');
    if (el) {
        el.textContent = days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
        el.style.display = 'block';
    }
})();

/* ─ Mobile sidebar ─ */
function openSidebar() {
    document.getElementById('admin-sidebar').classList.add('open');
    document.getElementById('sb-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('admin-sidebar').classList.remove('open');
    document.getElementById('sb-overlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* ─ Show hamburger on mobile ─ */
(function(){
    const toggle = document.getElementById('sb-toggle');
    function check() { toggle.style.display = window.innerWidth < 1024 ? 'flex' : 'none'; }
    check();
    window.addEventListener('resize', check);
})();

/* ─ Auto-dismiss flash after 5s ─ */
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s, transform .4s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-8px)';
        setTimeout(() => el.remove(), 400);
    }, 5000);
});
</script>

@stack('scripts')
</body>
</html>