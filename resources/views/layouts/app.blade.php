<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Tasks') — KIU TaskFlow</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

    <style>
        /* ════════════════════════════════════════
           DESIGN TOKENS — LIGHT MODE (default)
        ════════════════════════════════════════ */
        :root {
            --sidebar-w: 258px;

            /* Sidebar (stays dark in both modes) */
            --sb-bg:           #09090B;
            --sb-surface:      #18181B;
            --sb-border:       rgba(255,255,255,.07);
            --sb-text:         #71717A;
            --sb-text-hover:   #E4E4E7;
            --sb-active-bg:    rgba(99,102,241,.18);
            --sb-active-text:  #818CF8;
            --sb-active-bar:   #6366F1;

            /* Main surface */
            --bg:          #F4F6FB;
            --surface:     #FFFFFF;
            --surface-2:   #F8FAFC;
            --surface-3:   #F1F5F9;
            --border:      #E2E8F0;
            --border-2:    #CBD5E1;

            /* Text */
            --t1: #0F172A;
            --t2: #475569;
            --t3: #94A3B8;
            --t4: #CBD5E1;

            /* Brand colors */
            --indigo:      #6366F1;
            --indigo-d:    #4F46E5;
            --indigo-bg:   #EEF2FF;

            --blue:        #3B82F6;
            --blue-d:      #2563EB;
            --blue-bg:     #EFF6FF;

            --green:       #10B981;
            --green-d:     #059669;
            --green-bg:    #ECFDF5;

            --amber:       #F59E0B;
            --amber-d:     #D97706;
            --amber-bg:    #FFFBEB;

            --red:         #EF4444;
            --red-d:       #DC2626;
            --red-bg:      #FEF2F2;

            --purple:      #8B5CF6;
            --purple-bg:   #F5F3FF;

            --cyan:        #06B6D4;
            --cyan-bg:     #ECFEFF;

            /* Shadows */
            --sh-xs: 0 1px 2px rgba(0,0,0,.06);
            --sh-sm: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.05);
            --sh-md: 0 4px 16px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.05);
            --sh-lg: 0 10px 30px rgba(0,0,0,.1),  0 4px 10px rgba(0,0,0,.06);
            --sh-xl: 0 20px 40px rgba(0,0,0,.12), 0 8px 16px rgba(0,0,0,.07);

            /* Misc */
            --radius:    12px;
            --radius-sm: 8px;
            --radius-lg: 18px;
        }

        /* ════════════════════════════════════════
           DARK MODE
        ════════════════════════════════════════ */
        [data-theme="dark"] {
            --bg:         #0A0A0F;
            --surface:    #111118;
            --surface-2:  #18181F;
            --surface-3:  #1E1E28;
            --border:     rgba(255,255,255,.08);
            --border-2:   rgba(255,255,255,.14);

            --t1: #F1F5F9;
            --t2: #94A3B8;
            --t3: #475569;
            --t4: #334155;

            --indigo-bg:  rgba(99,102,241,.18);
            --blue-bg:    rgba(59,130,246,.15);
            --green-bg:   rgba(16,185,129,.15);
            --amber-bg:   rgba(245,158,11,.15);
            --red-bg:     rgba(239,68,68,.15);
            --purple-bg:  rgba(139,92,246,.15);
            --cyan-bg:    rgba(6,182,212,.15);

            --sh-sm: 0 1px 3px rgba(0,0,0,.4);
            --sh-md: 0 4px 16px rgba(0,0,0,.35);
            --sh-lg: 0 10px 30px rgba(0,0,0,.4);
            --sh-xl: 0 20px 40px rgba(0,0,0,.5);
        }

        /* ════════════════════════════════════════
           THEME TRANSITION (only while switching)
        ════════════════════════════════════════ */
        .theme-switching,
        .theme-switching * {
            transition:
                background-color .28s ease,
                border-color .28s ease,
                color .18s ease,
                box-shadow .28s ease !important;
        }

        /* ════════════════════════════════════════
           BASE
        ════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--t1);
            font-size: 14px;
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 3px; }

        /* ════════════════════════════════════════
           SIDEBAR
        ════════════════════════════════════════ */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--sb-bg);
            border-right: 1px solid var(--sb-border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sb-brand {
            padding: 20px 18px 17px;
            border-bottom: 1px solid var(--sb-border);
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .sb-logo-mark {
            width: 38px; height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 60%, #EC4899 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(99,102,241,.5);
        }

        .sb-brand-name  { font-size: 15px; font-weight: 800; color: #FAFAFA; letter-spacing: -.4px; line-height: 1.2; }
        .sb-brand-tag   { font-size: 10.5px; color: var(--sb-text); font-weight: 400; margin-top: 1px; }

        .sb-nav         { flex: 1; padding: 16px 10px; }

        .sb-group       { margin-bottom: 20px; }

        .sb-group-label {
            font-size: 9.5px; font-weight: 700; letter-spacing: 1.4px;
            text-transform: uppercase; color: #3F3F46;
            padding: 0 10px; margin-bottom: 5px;
        }

        .sb-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px;
            border-radius: var(--radius-sm);
            color: var(--sb-text);
            font-size: 13.5px; font-weight: 500;
            transition: background .15s, color .15s;
            border-left: 2px solid transparent;
            margin-bottom: 1px;
            cursor: pointer;
        }

        .sb-item i { font-size: 15px; flex-shrink: 0; }
        .sb-item:hover { background: rgba(255,255,255,.05); color: var(--sb-text-hover); }

        .sb-item.active {
            background: var(--sb-active-bg);
            color: var(--sb-active-text);
            border-left-color: var(--sb-active-bar);
            font-weight: 600;
        }

        .sb-count {
            margin-left: auto;
            font-size: 10.5px; font-weight: 700;
            background: rgba(255,255,255,.07);
            color: #52525B;
            padding: 1px 7px; border-radius: 20px;
        }

        .sb-item.active .sb-count {
            background: rgba(99,102,241,.25);
            color: var(--sb-active-text);
        }

        .sb-sep { height: 1px; background: var(--sb-border); margin: 6px 0 16px; }

        /* Sidebar footer */
        .sb-footer {
            padding: 12px 14px;
            border-top: 1px solid var(--sb-border);
        }

        .sb-user-card {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 10px;
            padding: 10px 12px;
        }

        .sb-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: #fff; flex-shrink: 0;
        }

        .sb-uname { font-size: 13px; font-weight: 700; color: #E4E4E7; line-height: 1.2; }
        .sb-urole { font-size: 10.5px; color: var(--sb-text); margin-top: 1px; }

        /* ════════════════════════════════════════
           MAIN
        ════════════════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── Topbar ── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            height: 58px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            gap: 14px;
        }

        .tb-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--surface-2);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 7px 13px;
            width: 280px;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        .tb-search:focus-within {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
            background: var(--surface);
        }
        .tb-search input {
            border: none; background: none; outline: none;
            font-family: inherit; font-size: 13.5px;
            color: var(--t1); width: 100%;
        }
        .tb-search input::placeholder { color: var(--t3); }
        .tb-search i { color: var(--t3); font-size: 13px; flex-shrink: 0; }

        .tb-right { display: flex; align-items: center; gap: 8px; }

        /* Dark mode toggle */
        .theme-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--surface-2);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--t2);
            transition: all .15s;
        }
        .theme-btn:hover { background: var(--surface-3); border-color: var(--border-2); color: var(--t1); }

        [data-theme="dark"] .icon-moon { display: none; }
        [data-theme="light"] .icon-sun  { display: none; }

        .tb-date {
            font-size: 12px; color: var(--t3); font-weight: 500;
            white-space: nowrap; padding: 0 4px;
        }

        .sb-toggle-btn {
            display: none; width: 36px; height: 36px;
            border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            background: var(--surface-2); align-items: center; justify-content: center;
            cursor: pointer; font-size: 17px; color: var(--t2);
        }

        /* New Task button */
        .btn-new {
            display: inline-flex; align-items: center; gap: 6px;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; border: none;
            padding: 8px 18px; border-radius: 10px;
            font-family: inherit; font-size: 13.5px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.35);
            transition: all .15s;
        }
        .btn-new:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,.45);
            color: #fff;
        }

        /* ── Flash ── */
        .flash-zone { padding: 14px 24px 0; }

        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 16px; border-radius: var(--radius-sm);
            font-size: 13.5px; font-weight: 500;
            border: 1.5px solid; margin-bottom: 4px;
        }
        .flash-ok  { background: var(--green-bg); border-color: rgba(16,185,129,.3); color: #065F46; }
        .flash-err { background: var(--red-bg);   border-color: rgba(239,68,68,.3);  color: #991B1B; }

        [data-theme="dark"] .flash-ok  { color: #6EE7B7; }
        [data-theme="dark"] .flash-err { color: #FCA5A5; }

        .flash-x {
            margin-left: auto; background: none; border: none;
            cursor: pointer; color: inherit; opacity: .5;
            font-size: 14px; padding: 0; line-height: 1;
        }
        .flash-x:hover { opacity: 1; }

        /* ── Content ── */
        .main-content { padding: 28px; flex: 1; }

        /* ════════════════════════════════════════
           TYPOGRAPHY
        ════════════════════════════════════════ */
        .page-hdr {
            display: flex; align-items: flex-start;
            justify-content: space-between;
            gap: 16px; margin-bottom: 26px; flex-wrap: wrap;
        }
        .page-title { font-size: 22px; font-weight: 800; letter-spacing: -.5px; line-height: 1.2; color: var(--t1); }
        .page-sub   { font-size: 13px; color: var(--t3); margin-top: 3px; }

        /* Breadcrumb */
        .bc { display: flex; align-items: center; gap: 5px; font-size: 13px; color: var(--t3); margin-bottom: 16px; }
        .bc a { color: var(--t3); transition: color .15s; }
        .bc a:hover { color: var(--indigo); }
        .bc .sep { color: var(--t4); font-size: 9px; }
        .bc .cur { color: var(--t1); font-weight: 500; }

        /* ════════════════════════════════════════
           BUTTONS
        ════════════════════════════════════════ */
        .btn-prim {
            display: inline-flex; align-items: center; gap: 6px;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; border: none;
            padding: 9px 20px; border-radius: 10px;
            font-family: inherit; font-size: 13.5px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            box-shadow: 0 2px 8px rgba(99,102,241,.3);
            transition: all .15s;
        }
        .btn-prim:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,.4); color: #fff; }

        .btn-sec {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--surface); color: var(--t2);
            border: 1.5px solid var(--border);
            padding: 9px 18px; border-radius: 10px;
            font-family: inherit; font-size: 13.5px; font-weight: 500;
            cursor: pointer; text-decoration: none; transition: all .15s;
        }
        .btn-sec:hover { background: var(--surface-2); border-color: var(--border-2); color: var(--t1); }

        .btn-danger {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--red-bg); color: var(--red);
            border: 1.5px solid rgba(239,68,68,.25);
            padding: 9px 18px; border-radius: 10px;
            font-family: inherit; font-size: 13.5px; font-weight: 500;
            cursor: pointer; text-decoration: none; transition: all .15s;
        }
        .btn-danger:hover { background: #FEE2E2; border-color: rgba(239,68,68,.4); }

        /* ════════════════════════════════════════
           STAT CARDS
        ════════════════════════════════════════ */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px; margin-bottom: 22px;
        }

        .stat-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative; overflow: hidden;
            transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover { box-shadow: var(--sh-md); transform: translateY(-2px); }

        /* Decorative glow circle in top-right of stat card */
        .stat-card::before {
            content: '';
            position: absolute; right: -20px; top: -20px;
            width: 80px; height: 80px; border-radius: 50%;
            opacity: .07;
            background: var(--sc-color, var(--indigo));
        }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 21px; margin-bottom: 16px;
        }

        .stat-num { font-size: 32px; font-weight: 800; line-height: 1; margin-bottom: 4px; color: var(--t1); }
        .stat-lbl { font-size: 12.5px; font-weight: 500; color: var(--t3); }

        .stat-bar { margin-top: 16px; height: 3px; background: var(--border); border-radius: 2px; overflow: hidden; }
        .stat-bar-fill { height: 100%; border-radius: 2px; transition: width .6s cubic-bezier(.4,0,.2,1); }

        /* ════════════════════════════════════════
           TOOLBAR
        ════════════════════════════════════════ */
        .toolbar {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 16px;
            display: flex; align-items: center;
            justify-content: space-between;
            gap: 12px; margin-bottom: 20px; flex-wrap: wrap;
        }

        .filter-pills {
            display: flex;
            background: var(--surface-2);
            border: 1.5px solid var(--border);
            border-radius: 10px; padding: 4px; gap: 2px;
        }

        .fpill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; border-radius: 7px;
            font-size: 13px; font-weight: 500; color: var(--t2);
            text-decoration: none; transition: all .15s;
            border: none; background: none; cursor: pointer;
        }
        .fpill:hover { color: var(--t1); background: rgba(0,0,0,.04); }
        [data-theme="dark"] .fpill:hover { background: rgba(255,255,255,.05); }
        .fpill.active {
            background: var(--surface); color: var(--indigo);
            font-weight: 700; box-shadow: var(--sh-sm);
        }
        .fpill-n {
            font-size: 10.5px; padding: 1px 6px; border-radius: 20px;
            background: var(--border); color: var(--t3);
        }
        .fpill.active .fpill-n { background: var(--indigo-bg); color: var(--indigo); }

        .tb-search-wrap { display: flex; align-items: center; gap: 8px; }

        .tb-input {
            display: flex; align-items: center; gap: 8px;
            background: var(--surface-2); border: 1.5px solid var(--border);
            border-radius: 10px; padding: 7px 12px; min-width: 200px;
            transition: all .15s;
        }
        .tb-input:focus-within {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99,102,241,.1);
            background: var(--surface);
        }
        .tb-input input {
            border: none; background: none; outline: none;
            font-family: inherit; font-size: 13px; color: var(--t1); width: 100%;
        }
        .tb-input input::placeholder { color: var(--t3); }
        .tb-input i { color: var(--t3); font-size: 13px; flex-shrink: 0; }

        .btn-search {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 8px 14px; border-radius: 9px;
            background: var(--indigo-bg); color: var(--indigo);
            border: 1.5px solid rgba(99,102,241,.2);
            font-family: inherit; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all .15s;
        }
        .btn-search:hover { background: var(--indigo); color: #fff; }

        .btn-clear-x {
            display: inline-flex; align-items: center; padding: 8px 10px;
            border-radius: 9px; font-size: 12px; color: var(--t3);
            border: 1.5px solid var(--border); background: var(--surface);
            cursor: pointer; text-decoration: none; transition: all .15s;
        }
        .btn-clear-x:hover { color: var(--red); border-color: rgba(239,68,68,.3); background: var(--red-bg); }

        /* ════════════════════════════════════════
           TASK CARDS — premium redesign
        ════════════════════════════════════════ */
        .tasks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(318px, 1fr));
            gap: 16px;
        }

        .task-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            position: relative;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--sh-lg);
            border-color: transparent;
        }

        /* Gradient top strip driven by CSS variable */
        .tc-strip {
            height: 4px;
            background: linear-gradient(90deg, var(--tc, #6366F1) 0%, var(--tc2, #8B5CF6) 100%);
        }

        /* Subtle tinted glow in card top when hovered */
        .task-card::after {
            content: '';
            position: absolute; inset: 0;
            border-radius: inherit;
            background: linear-gradient(160deg, rgba(var(--tc-rgb, 99,102,241),.04) 0%, transparent 120px);
            pointer-events: none;
        }

        .task-card.s-done::after  { background: linear-gradient(160deg, rgba(16,185,129,.04) 0%, transparent 120px); }
        .task-card.s-overdue::after { background: linear-gradient(160deg, rgba(239,68,68,.05) 0%, transparent 120px); }

        [data-theme="dark"] .task-card::after { opacity: 1.8; }

        .tc-body { padding: 18px 18px 14px; }

        /* Icon + title row */
        .tc-top { display: flex; align-items: flex-start; gap: 13px; margin-bottom: 10px; }

        .tc-icon {
            width: 44px; height: 44px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
            transition: transform .2s;
        }
        .task-card:hover .tc-icon { transform: scale(1.08) rotate(-3deg); }

        .tc-title-wrap { flex: 1; min-width: 0; }

        .tc-title {
            font-size: 14.5px; font-weight: 700; color: var(--t1);
            line-height: 1.35; margin-bottom: 5px;
        }
        .tc-title.done { text-decoration: line-through; color: var(--t3); }

        /* Status pill */
        .spill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 9px; border-radius: 20px;
            font-size: 11px; font-weight: 700; letter-spacing: .2px;
        }
        .spill .dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .sp-pending { background: var(--blue-bg);   color: var(--blue); }
        .sp-done    { background: var(--green-bg);  color: var(--green); }
        .sp-overdue { background: var(--red-bg);    color: var(--red); }

        /* Description */
        .tc-desc {
            font-size: 13px; color: var(--t2); line-height: 1.6;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Meta row */
        .tc-meta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

        .tc-chip {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 11.5px; font-weight: 500; color: var(--t3);
            background: var(--surface-2);
            border: 1px solid var(--border);
            padding: 3px 9px; border-radius: 20px;
        }
        .tc-chip.overdue { color: var(--red); background: var(--red-bg); border-color: rgba(239,68,68,.2); font-weight: 700; }
        .tc-chip.soon    { color: var(--amber); background: var(--amber-bg); border-color: rgba(245,158,11,.2); }

        .tc-days {
            font-size: 11px; font-weight: 700; padding: 2px 8px;
            border-radius: 20px; margin-left: 2px;
        }
        .tc-days.overdue { background: var(--red-bg);   color: var(--red); }
        .tc-days.ok      { background: var(--green-bg); color: var(--green); }
        .tc-days.soon    { background: var(--amber-bg); color: var(--amber); }

        /* Footer */
        .tc-foot {
            padding: 11px 18px 13px;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; gap: 6px;
            background: var(--surface-2);
        }

        /* Card action buttons */
        .ca {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 5px 11px; border-radius: 8px;
            font-family: inherit; font-size: 12px; font-weight: 600;
            cursor: pointer; transition: all .15s; border: 1.5px solid;
            text-decoration: none;
        }
        .ca-green  { color: var(--green);  border-color: rgba(16,185,129,.25); background: var(--green-bg); }
        .ca-green:hover  { background: #D1FAE5; }
        .ca-gray   { color: var(--t2);     border-color: var(--border);         background: var(--surface); }
        .ca-gray:hover   { background: var(--surface-3); color: var(--t1); }
        .ca-amber  { color: var(--amber);  border-color: rgba(245,158,11,.25); background: var(--amber-bg); }
        .ca-amber:hover  { background: #FEF3C7; }
        .ca-red    { color: var(--red);    border-color: rgba(239,68,68,.25);  background: var(--red-bg); }
        .ca-red:hover    { background: #FEE2E2; }

        .ca-view {
            display: inline-flex; align-items: center; justify-content: center;
            width: 30px; height: 30px; border-radius: 8px;
            border: 1.5px solid var(--border); background: var(--surface);
            color: var(--t3); font-size: 13px; margin-left: auto;
            text-decoration: none; transition: all .15s;
        }
        .ca-view:hover {
            border-color: var(--indigo);
            color: var(--indigo);
            background: var(--indigo-bg);
        }

        /* ════════════════════════════════════════
           EMPTY STATE
        ════════════════════════════════════════ */
        .empty-box {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            text-align: center; padding: 64px 24px;
        }
        .empty-ico {
            width: 72px; height: 72px;
            background: var(--surface-2); border: 1.5px solid var(--border);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: var(--t3); margin: 0 auto 20px;
        }
        .empty-box h5 { font-size: 17px; font-weight: 700; color: var(--t2); margin-bottom: 7px; }
        .empty-box p  { font-size: 13.5px; color: var(--t3); margin: 0; }

        /* ════════════════════════════════════════
           CARD (generic)
        ════════════════════════════════════════ */
        .g-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .g-card-header {
            padding: 18px 22px;
            border-bottom: 1.5px solid var(--border);
            display: flex; align-items: center; gap: 12px;
        }

        .g-card-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }

        .g-card-title { font-size: 15px; font-weight: 700; color: var(--t1); }
        .g-card-sub   { font-size: 12px; color: var(--t3); margin-top: 2px; }

        .g-card-body  { padding: 22px; }

        /* ════════════════════════════════════════
           FORM ELEMENTS
        ════════════════════════════════════════ */
        .fg { margin-bottom: 20px; }

        .flbl {
            display: block; font-size: 13px; font-weight: 700;
            color: var(--t2); margin-bottom: 7px;
            display: flex; align-items: center; gap: 5px;
        }
        .flbl .req { color: var(--red); font-size: 15px; line-height: 1; }
        .flbl .badge-opt {
            font-size: 10px; font-weight: 600; padding: 1px 7px;
            border-radius: 20px; background: var(--surface-3);
            color: var(--t3); border: 1px solid var(--border);
        }

        .finput {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--border); border-radius: 10px;
            font-family: inherit; font-size: 14px; color: var(--t1);
            background: var(--surface); outline: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
            -webkit-appearance: none;
        }
        .finput::placeholder { color: var(--t3); }
        .finput:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
            background: var(--surface);
        }
        .finput.err { border-color: var(--red); }
        .finput.err:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.12); }

        .ferr { display: flex; align-items: center; gap: 5px; font-size: 12px; color: var(--red); margin-top: 5px; }
        .fhint { font-size: 12px; color: var(--t3); margin-top: 5px; line-height: 1.5; }

        /* Char counter */
        .char-counter { font-size: 11px; color: var(--t3); text-align: right; margin-top: 4px; }
        .char-counter.warn { color: var(--amber); }
        .char-counter.over { color: var(--red); }

        /* ════════════════════════════════════════
           META (show page)
        ════════════════════════════════════════ */
        .meta-list { }
        .meta-row  { padding: 13px 0; border-bottom: 1px solid var(--border); }
        .meta-row:last-child { border-bottom: none; }
        .meta-lbl  { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .7px; color: var(--t3); margin-bottom: 5px; }
        .meta-val  { font-size: 14px; font-weight: 500; color: var(--t1); }

        /* ════════════════════════════════════════
           PAGINATION
        ════════════════════════════════════════ */
        .pagination .page-link {
            border-radius: 9px !important;
            border: 1.5px solid var(--border);
            color: var(--t2); font-size: 13px;
            padding: 7px 13px; margin: 0 2px;
            font-family: inherit; background: var(--surface);
        }
        .pagination .page-item.active .page-link {
            background: var(--indigo); border-color: var(--indigo); color: #fff;
        }
        .pagination .page-link:hover { background: var(--surface-2); border-color: var(--border-2); color: var(--t1); }

        /* ════════════════════════════════════════
           RESPONSIVE
        ════════════════════════════════════════ */
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            .sidebar.open { transform: translateX(0); }
            .sb-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 999; }
            .sb-overlay.show { display: block; }
            .main-wrap { margin-left: 0; }
            .sb-toggle-btn { display: flex !important; }
            .tb-search { display: none !important; }
            .tasks-grid { grid-template-columns: 1fr; }
            .main-content { padding: 16px; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<div class="sb-overlay" id="sbOverlay" onclick="sbClose()"></div>

{{-- ═══ SIDEBAR ═══ --}}
<aside class="sidebar" id="sidebar">
    @php
        $sbt   = \App\Models\Task::count();
        $sbp   = \App\Models\Task::where('status','pending')->count();
        $sbd   = \App\Models\Task::where('status','done')->count();
        $qf    = request()->query('filter','all');
        $isIdx = request()->routeIs('tasks.index');
    @endphp

    <a href="{{ route('tasks.index') }}" class="sb-brand" style="text-decoration:none;">
        <div class="sb-logo-mark"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="sb-brand-name">KIU TaskFlow</div>
            <div class="sb-brand-tag">Personal Goal Tracker</div>
        </div>
    </a>

    <nav class="sb-nav">
        <div class="sb-group">
            <div class="sb-group-label">Workspace</div>

            <a href="{{ route('tasks.index') }}"
               class="sb-item {{ ($isIdx && (!request()->query('filter') || $qf === 'all')) ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>All Tasks</span>
                @if($sbt)<span class="sb-count">{{ $sbt }}</span>@endif
            </a>

            <a href="{{ route('tasks.index', ['filter' => 'pending']) }}"
               class="sb-item {{ ($isIdx && $qf === 'pending') ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i>
                <span>Pending</span>
                @if($sbp)<span class="sb-count">{{ $sbp }}</span>@endif
            </a>

            <a href="{{ route('tasks.index', ['filter' => 'done']) }}"
               class="sb-item {{ ($isIdx && $qf === 'done') ? 'active' : '' }}">
                <i class="bi bi-check-circle-fill"></i>
                <span>Completed</span>
                @if($sbd)<span class="sb-count">{{ $sbd }}</span>@endif
            </a>
        </div>

        <div class="sb-sep"></div>

        <div class="sb-group">
            <div class="sb-group-label">Quick Add</div>
            <a href="{{ route('tasks.create') }}"
               class="sb-item {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square-fill"></i>
                <span>New Task</span>
            </a>
        </div>

        {{-- Progress block --}}
        @php $pct = $sbt > 0 ? round(($sbd / $sbt) * 100) : 0; @endphp
        <div style="margin-top:auto;padding:12px 4px 0;">
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:14px 14px 12px;">
                <div style="font-size:11px;font-weight:600;color:#52525B;text-transform:uppercase;letter-spacing:.8px;margin-bottom:10px;">Overall Progress</div>
                <div style="font-size:26px;font-weight:800;color:#E4E4E7;line-height:1;">{{ $pct }}<span style="font-size:14px;font-weight:500;color:#71717A;">%</span></div>
                <div style="font-size:11px;color:#52525B;margin-top:2px;">{{ $sbd }} of {{ $sbt }} goals done</div>
                <div style="height:4px;background:rgba(255,255,255,.07);border-radius:2px;margin-top:10px;overflow:hidden;">
                    <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#6366F1,#8B5CF6);border-radius:2px;transition:width .6s ease;"></div>
                </div>
            </div>
        </div>
    </nav>

    <div class="sb-footer">
        <div class="sb-user-card">
            <div class="sb-avatar"><i class="bi bi-person-fill"></i></div>
            <div style="flex:1;min-width:0;">
                <div class="sb-uname">{{ Auth::user()->name }}</div>
                <div class="sb-urole">{{ Auth::user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
            @csrf
            <button type="submit"
                    style="width:100%;background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#F87171;border-radius:8px;padding:7px 12px;font-family:inherit;font-size:12.5px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .15s;"
                    onmouseover="this.style.background='rgba(239,68,68,.2)'"
                    onmouseout="this.style.background='rgba(239,68,68,.1)'">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </button>
        </form>
    </div>
</aside>

{{-- ═══ MAIN ═══ --}}
<div class="main-wrap">

    <header class="topbar">
        <div style="display:flex;align-items:center;gap:10px;">
            <button class="sb-toggle-btn" id="sbToggle" onclick="sbToggle()" style="display:none;">
                <i class="bi bi-list"></i>
            </button>
            <form method="GET" action="{{ route('tasks.index') }}" class="tb-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" placeholder="Search goals…"
                       value="{{ request()->query('search','') }}" />
            </form>
        </div>
        <div class="tb-right">
            <span class="tb-date d-none d-md-block">{{ now()->format('D, M j Y') }}</span>

            {{-- Dark/light toggle --}}
            <button class="theme-btn" id="themeBtn" onclick="toggleTheme()" title="Toggle theme" type="button">
                <i class="bi bi-moon-fill icon-moon"></i>
                <i class="bi bi-sun-fill icon-sun"></i>
            </button>

            <a href="{{ route('tasks.create') }}" class="btn-new">
                <i class="bi bi-plus-lg"></i>
                <span class="d-none d-sm-inline">New Task</span>
            </a>
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="flash-zone">
            @if(session('success'))
                <div class="flash flash-ok">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                    <button class="flash-x" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash flash-err">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ session('error') }}
                    <button class="flash-x" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif
        </div>
    @endif

    <main class="main-content">
        @yield('content')
    </main>

    <footer style="text-align:center;padding:16px 24px;font-size:12px;color:var(--t3);border-top:1.5px solid var(--border);background:var(--surface);">
        &copy; {{ date('Y') }} <strong style="color:var(--t2);">KIU TaskFlow</strong> &nbsp;·&nbsp;
        {{ Auth::user()->name }} &nbsp;·&nbsp; Kutaisi International University &nbsp;·&nbsp;
        Computer Science
    </footer>
</div>

{{-- ── Toast container ── --}}
<div id="toast-container"
     style="position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<style>
    /* ── Toast ── */
    .kiu-toast {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 18px; border-radius: 12px;
        font-family: 'Inter', sans-serif; font-size: 13.5px; font-weight: 600;
        box-shadow: 0 8px 24px rgba(0,0,0,.18);
        pointer-events: all;
        animation: toastIn .3s cubic-bezier(.34,1.56,.64,1);
        max-width: 320px;
    }
    .kiu-toast.hiding { animation: toastOut .25s ease forwards; }
    .toast-ok  { background: #10B981; color: #fff; }
    .toast-err { background: #EF4444; color: #fff; }
    .toast-inf { background: var(--indigo,#6366F1); color: #fff; }
    @keyframes toastIn  { from { transform:translateY(16px); opacity:0; } to { transform:translateY(0); opacity:1; } }
    @keyframes toastOut { from { transform:translateY(0); opacity:1; } to { transform:translateY(16px); opacity:0; } }

    /* ── Spin animation for loading icon ── */
    @keyframes spin { to { transform: rotate(360deg); } }
    .spin { display:inline-block; animation: spin .6s linear infinite; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ── Toast ──────────────────────────────────────────────
    function showToast(msg, type = 'ok', duration = 3000) {
        const container = document.getElementById('toast-container');
        const el = document.createElement('div');
        el.className = `kiu-toast toast-${type}`;
        el.innerHTML = `<i class="bi ${type === 'ok' ? 'bi-check-circle-fill' : type === 'err' ? 'bi-x-circle-fill' : 'bi-info-circle-fill'}"></i> ${msg}`;
        container.appendChild(el);
        setTimeout(() => {
            el.classList.add('hiding');
            setTimeout(() => el.remove(), 280);
        }, duration);
    }

    // ── AJAX Toggle ────────────────────────────────────────
    async function toggleTaskAjax(taskId, btn) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const origHtml  = btn.innerHTML;
        btn.disabled    = true;
        btn.innerHTML   = '<i class="bi bi-arrow-repeat spin"></i>';

        try {
            const res = await fetch(`/tasks/${taskId}/toggle`, {
                method:  'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept':       'application/json',
                    'Content-Type': 'application/json',
                },
            });

            if (!res.ok) throw new Error('Server error');

            const { status } = await res.json();
            const card = btn.closest('.task-card');
            const isDone = status === 'done';

            // ── Update card state class ──
            card.classList.remove('s-pending', 's-done', 's-overdue');
            card.classList.add(isDone ? 's-done' : 's-pending');

            // ── Update gradient strip ──
            if (isDone) {
                card.style.setProperty('--tc',  '#10B981');
                card.style.setProperty('--tc2', '#34D399');
            } else {
                const origColor = card.dataset.color || '#6366F1';
                card.style.setProperty('--tc',  origColor);
                card.style.setProperty('--tc2', origColor + 'BB');
            }

            // ── Update status pill ──
            const pill = card.querySelector('.spill');
            if (pill) {
                pill.className = `spill ${isDone ? 'sp-done' : 'sp-pending'}`;
                pill.innerHTML = `<span class="dot"></span>${isDone ? 'Achieved' : 'In Progress'}`;
            }

            // ── Update title strikethrough ──
            const title = card.querySelector('.tc-title');
            if (title) title.classList.toggle('done', isDone);

            // ── Update days chip ──
            const daysChip = card.querySelector('.tc-days.overdue, .tc-days.soon, .tc-days.ok');
            if (isDone && daysChip) { daysChip.remove(); }
            const existingDone = card.querySelector('.tc-days.ok[data-done]');
            if (isDone && !existingDone) {
                const meta = card.querySelector('.tc-meta');
                if (meta) {
                    const chip = document.createElement('span');
                    chip.className = 'tc-days ok';
                    chip.dataset.done = '1';
                    chip.innerHTML = '<i class="bi bi-check2"></i> Done';
                    meta.appendChild(chip);
                }
            }

            // ── Card opacity ──
            card.style.opacity = isDone ? '.72' : '1';

            // ── Update toggle button ──
            btn.disabled  = false;
            btn.className = `ca ${isDone ? 'ca-gray' : 'ca-green'}`;
            btn.innerHTML = `<i class="bi ${isDone ? 'bi-arrow-counterclockwise' : 'bi-check2'}"></i> ${isDone ? 'Undo' : 'Achieve'}`;

            // ── Update sidebar counts ──
            updateSidebarBadges(isDone ? 1 : -1);

            showToast(isDone ? '🎉 Goal marked as achieved!' : '⏳ Goal reopened', 'ok');

        } catch (err) {
            btn.disabled  = false;
            btn.innerHTML = origHtml;
            showToast('Something went wrong — please try again.', 'err');
        }
    }

    // Live-update the sidebar count badges without a page reload
    function updateSidebarBadges(doneDelta) {
        const badges = document.querySelectorAll('.sb-count');
        // badges[0] = All (unchanged), badges[1] = Pending, badges[2] = Done
        if (badges.length >= 3) {
            const pending = parseInt(badges[1].textContent) - doneDelta;
            const done    = parseInt(badges[2].textContent) + doneDelta;
            badges[1].textContent = Math.max(0, pending);
            badges[2].textContent = Math.max(0, done);
        }
        // Update sidebar progress bar
        const allBadge = badges[0];
        const total = allBadge ? parseInt(allBadge.textContent) : 0;
        const done  = badges[2] ? parseInt(badges[2].textContent) : 0;
        const pct   = total > 0 ? Math.round((done / total) * 100) : 0;
        const fill  = document.querySelector('.sb-nav .stat-fill, .sb-nav [style*="width:"][style*="linear-gradient"]');
        if (fill) fill.style.width = pct + '%';
        // Update percentage text
        const pctEl = document.querySelector('.sb-nav [style*="font-size:26px"]');
        if (pctEl) pctEl.childNodes[0].textContent = pct;
    }

    // ── Sidebar mobile ──
    function sbToggle() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sbOverlay').classList.toggle('show');
    }
    function sbClose() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sbOverlay').classList.remove('show');
    }
    if (window.innerWidth <= 768) document.getElementById('sbToggle').style.display = 'flex';
    window.addEventListener('resize', () => {
        const btn = document.getElementById('sbToggle');
        if (window.innerWidth <= 768) btn.style.display = 'flex';
        else { btn.style.display = 'none'; sbClose(); }
    });

    // ── Dark / Light mode ──
    const html = document.documentElement;
    const saved = localStorage.getItem('kiu-theme') || 'light';
    html.setAttribute('data-theme', saved);

    function toggleTheme() {
        const current = html.getAttribute('data-theme');
        const next = current === 'light' ? 'dark' : 'light';
        html.classList.add('theme-switching');
        html.setAttribute('data-theme', next);
        localStorage.setItem('kiu-theme', next);
        setTimeout(() => html.classList.remove('theme-switching'), 350);
    }

    // Apply saved theme immediately (avoid flash)
    html.setAttribute('data-theme', saved);
</script>
@stack('scripts')
</body>
</html>
