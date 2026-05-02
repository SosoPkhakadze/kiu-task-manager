<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') — KIU TaskFlow</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

    <style>
        :root {
            --indigo:    #6366F1;
            --indigo-d:  #4F46E5;
            --purple:    #8B5CF6;
            --pink:      #EC4899;
            --surface:   #FFFFFF;
            --surface-2: #F8FAFC;
            --border:    #E2E8F0;
            --t1: #0F172A;
            --t2: #475569;
            --t3: #94A3B8;
            --red:    #EF4444;
            --red-bg: #FEF2F2;
            --green:    #10B981;
            --green-bg: #ECFDF5;
        }

        [data-theme="dark"] {
            --surface:   #111118;
            --surface-2: #18181F;
            --border:    rgba(255,255,255,.09);
            --t1: #F1F5F9;
            --t2: #94A3B8;
            --t3: #475569;
            --red-bg:   rgba(239,68,68,.15);
            --green-bg: rgba(16,185,129,.15);
        }

        .theme-switching, .theme-switching * {
            transition: background-color .28s ease, border-color .28s ease, color .18s ease !important;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--surface-2);
            color: var(--t1);
            font-size: 14px;
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Split layout ── */
        .auth-left {
            width: 420px;
            flex-shrink: 0;
            background: linear-gradient(160deg, #09090B 0%, #18181B 40%, #1e1b4b 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px 40px 36px;
        }

        /* Decorative blobs */
        .auth-left::before {
            content: '';
            position: absolute;
            top: -80px; left: -80px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99,102,241,.35) 0%, transparent 70%);
            pointer-events: none;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            bottom: -60px; right: -60px;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139,92,246,.3) 0%, transparent 70%);
            pointer-events: none;
        }

        .al-logo {
            display: flex; align-items: center; gap: 12px;
            position: relative; z-index: 1;
        }

        .al-logo-icon {
            width: 44px; height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, #6366F1, #8B5CF6, #EC4899);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff;
            box-shadow: 0 4px 16px rgba(99,102,241,.5);
        }

        .al-logo-name  { font-size: 18px; font-weight: 800; color: #FAFAFA; letter-spacing: -.4px; }
        .al-logo-tag   { font-size: 11px; color: #71717A; margin-top: 1px; }

        .al-body { position: relative; z-index: 1; }

        .al-headline {
            font-size: 28px; font-weight: 900;
            color: #FAFAFA; letter-spacing: -.6px;
            line-height: 1.25; margin-bottom: 14px;
        }

        .al-headline span {
            background: linear-gradient(90deg, #818CF8, #C084FC, #F472B6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .al-sub { font-size: 14px; color: #71717A; line-height: 1.65; margin-bottom: 28px; }

        .al-features { display: flex; flex-direction: column; gap: 12px; }

        .al-feat {
            display: flex; align-items: center; gap: 12px;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .al-feat-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }

        .al-feat-title { font-size: 13px; font-weight: 700; color: #E4E4E7; line-height: 1.2; }
        .al-feat-desc  { font-size: 11.5px; color: #71717A; margin-top: 1px; }

        .al-footer { position: relative; z-index: 1; font-size: 12px; color: #3F3F46; }

        /* ── Right panel ── */
        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            position: relative;
        }

        .theme-toggle-auth {
            position: absolute;
            top: 20px; right: 20px;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--t2);
            transition: all .15s;
        }
        .theme-toggle-auth:hover { background: var(--surface-2); color: var(--t1); }

        [data-theme="dark"] .icon-moon { display: none; }
        [data-theme="light"] .icon-sun  { display: none; }

        .auth-box {
            width: 100%;
            max-width: 400px;
        }

        .auth-box-header { margin-bottom: 28px; }

        .auth-box-title {
            font-size: 24px; font-weight: 800;
            color: var(--t1); letter-spacing: -.5px;
            line-height: 1.2; margin-bottom: 6px;
        }

        .auth-box-sub { font-size: 14px; color: var(--t3); }

        /* Form elements */
        .fg { margin-bottom: 18px; }

        .flbl {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 700;
            color: var(--t2); margin-bottom: 7px;
        }

        .finput {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: inherit; font-size: 14px;
            color: var(--t1); background: var(--surface);
            outline: none; transition: border-color .15s, box-shadow .15s;
            -webkit-appearance: none;
        }
        .finput::placeholder { color: var(--t3); }
        .finput:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }
        .finput.err { border-color: var(--red); }
        .finput.err:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.12); }

        .ferr {
            display: flex; align-items: center; gap: 5px;
            font-size: 12px; color: var(--red); margin-top: 5px;
        }

        /* Password toggle */
        .pw-wrap { position: relative; }
        .pw-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--t3); font-size: 16px; padding: 4px;
            transition: color .15s;
        }
        .pw-toggle:hover { color: var(--t1); }

        .btn-submit {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: #fff; border: none;
            border-radius: 10px;
            font-family: inherit; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: all .15s;
            box-shadow: 0 2px 10px rgba(99,102,241,.35);
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 4px;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,.45);
        }
        .btn-submit:active { transform: translateY(0); }

        .auth-divider {
            display: flex; align-items: center; gap: 12px;
            color: var(--t3); font-size: 12px; margin: 20px 0;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: ''; flex: 1; height: 1px;
            background: var(--border);
        }

        .auth-switch {
            text-align: center; font-size: 13.5px; color: var(--t2); margin-top: 20px;
        }

        .auth-switch a {
            color: var(--indigo); font-weight: 700; text-decoration: none;
        }
        .auth-switch a:hover { text-decoration: underline; }

        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 14px; border-radius: 9px;
            font-size: 13px; font-weight: 500;
            border: 1.5px solid; margin-bottom: 20px;
        }
        .flash-ok  { background: var(--green-bg); border-color: rgba(16,185,129,.3); color: #065F46; }
        .flash-err { background: var(--red-bg);   border-color: rgba(239,68,68,.3);  color: #991B1B; }
        [data-theme="dark"] .flash-ok  { color: #6EE7B7; }
        [data-theme="dark"] .flash-err { color: #FCA5A5; }

        .flash-x { margin-left:auto; background:none; border:none; cursor:pointer; color:inherit; opacity:.5; font-size:14px; padding:0; }
        .flash-x:hover { opacity: 1; }

        /* Remember me checkbox */
        .check-wrap {
            display: flex; align-items: center; gap: 8px;
            font-size: 13.5px; color: var(--t2); cursor: pointer;
        }
        .check-wrap input[type="checkbox"] {
            width: 16px; height: 16px; accent-color: var(--indigo); cursor: pointer;
        }

        /* Password strength indicator */
        .pw-strength { margin-top: 6px; }
        .pw-strength-bar {
            height: 3px; border-radius: 2px;
            background: var(--border); overflow: hidden; margin-bottom: 4px;
        }
        .pw-strength-fill { height: 100%; border-radius: 2px; transition: width .3s, background .3s; width: 0; }
        .pw-strength-text { font-size: 11px; color: var(--t3); }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .auth-left { display: none; }
            .auth-right { padding: 30px 20px; min-height: 100vh; }
        }
    </style>
</head>
<body>
    {{-- Left decorative panel --}}
    <div class="auth-left">
        <div class="al-logo">
            <div class="al-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <div>
                <div class="al-logo-name">KIU TaskFlow</div>
                <div class="al-logo-tag">Personal Goal Tracker</div>
            </div>
        </div>

        <div class="al-body">
            <h1 class="al-headline">
                Track your goals,<br>
                <span>build your future.</span>
            </h1>
            <p class="al-sub">
                KIU TaskFlow helps you set ambitious life goals, stay on track with deadlines,
                and celebrate every achievement — one task at a time.
            </p>

            <div class="al-features">
                <div class="al-feat">
                    <div class="al-feat-icon" style="background:rgba(99,102,241,.2);color:#818CF8;"><i class="bi bi-trophy-fill"></i></div>
                    <div>
                        <div class="al-feat-title">Goal Tracking</div>
                        <div class="al-feat-desc">Manage life goals from startup ideas to certifications</div>
                    </div>
                </div>
                <div class="al-feat">
                    <div class="al-feat-icon" style="background:rgba(16,185,129,.2);color:#34D399;"><i class="bi bi-calendar-check-fill"></i></div>
                    <div>
                        <div class="al-feat-title">Smart Deadlines</div>
                        <div class="al-feat-desc">Never miss a target with overdue alerts and countdowns</div>
                    </div>
                </div>
                <div class="al-feat">
                    <div class="al-feat-icon" style="background:rgba(245,158,11,.2);color:#FCD34D;"><i class="bi bi-moon-stars-fill"></i></div>
                    <div>
                        <div class="al-feat-title">Dark & Light Mode</div>
                        <div class="al-feat-desc">A beautiful interface that works day and night</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="al-footer">
            &copy; {{ date('Y') }} KIU TaskFlow &nbsp;·&nbsp; Soso Pkhakadze &nbsp;·&nbsp; Kutaisi International University
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="auth-right">
        <button class="theme-toggle-auth" onclick="toggleTheme()" type="button" title="Toggle theme">
            <i class="bi bi-moon-fill icon-moon"></i>
            <i class="bi bi-sun-fill icon-sun"></i>
        </button>

        <div class="auth-box">
            @if(session('success'))
                <div class="flash flash-ok">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                    <button class="flash-x" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash flash-err">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    {{ session('error') }}
                    <button class="flash-x" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const html = document.documentElement;
        html.setAttribute('data-theme', localStorage.getItem('kiu-theme') || 'light');

        function toggleTheme() {
            const next = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            html.classList.add('theme-switching');
            html.setAttribute('data-theme', next);
            localStorage.setItem('kiu-theme', next);
            setTimeout(() => html.classList.remove('theme-switching'), 350);
        }

        // Password visibility toggle
        function togglePw(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon  = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Password strength
        function checkStrength(val) {
            const fill = document.getElementById('pw-fill');
            const text = document.getElementById('pw-text');
            if (!fill) return;
            let score = 0;
            if (val.length >= 8)  score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const map = [
                { w: '0%',   c: '#EF4444', t: '' },
                { w: '25%',  c: '#EF4444', t: 'Weak' },
                { w: '50%',  c: '#F59E0B', t: 'Fair' },
                { w: '75%',  c: '#3B82F6', t: 'Good' },
                { w: '100%', c: '#10B981', t: 'Strong' },
            ];
            fill.style.width      = map[score].w;
            fill.style.background = map[score].c;
            text.textContent      = map[score].t;
            text.style.color      = map[score].c;
        }
    </script>
    @stack('scripts')
</body>
</html>
