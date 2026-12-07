<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'ParkTrack'); ?> - ParkTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        // Terapkan tema tersimpan sebelum halaman digambar (hindari kedipan)
        try { document.documentElement.dataset.theme = localStorage.getItem('pt-theme') || 'dark'; } catch (e) {}
    </script>
    <style>
        :root, [data-theme="dark"] {
            --primary: #3b82f6; --primary-dark: #2563eb; --primary-soft: rgba(59,130,246,.16);
            --ink: #f8fafc; --muted: #94a3b8; --line: #263449; --bg: #0e1729;
            --card: #1c2a40; --card-2: #16213a; --input: #0e1729; --input-line: #2f405b;
            --nav: #16213a; --chip: #16213a; --hover: rgba(148,163,184,.12);
            --ok: #4ade80; --bad: #f87171; --warn: #fbbf24;
            --shadow: 0 10px 30px rgba(0,0,0,.35);
        }
        [data-theme="light"] {
            --primary: #2563eb; --primary-dark: #1d4ed8; --primary-soft: #dbeafe;
            --ink: #0f172a; --muted: #64748b; --line: #e2e8f0; --bg: #f1f5f9;
            --card: #ffffff; --card-2: #f8fafc; --input: #ffffff; --input-line: #cbd5e1;
            --nav: #ffffff; --chip: #ffffff; --hover: #eef2f7;
            --ok: #15803d; --bad: #b91c1c; --warn: #b45309;
            --shadow: 0 8px 24px rgba(15,23,42,.08);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; margin: 0; background: var(--bg); color: var(--ink); min-height: 100vh; display: flex; flex-direction: column; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        .ic { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

        /* ===== Navbar (pil di tengah) ===== */
        .navbar { position: relative; z-index: 50; }
        .navbar-inner { max-width: 1200px; margin: 0 auto; padding: 22px 24px; display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 22px; color: var(--primary); }
        .brand img { height: 38px; width: auto; display: block; }
        .brand img.nama { height: 24px; }
        .nav-pill { display: flex; gap: 4px; padding: 5px; background: var(--nav); border: 1px solid var(--line); border-radius: 999px; }
        .nav-pill a { display: flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 999px; font-size: 14px; font-weight: 500; color: var(--muted); transition: .15s; white-space: nowrap; }
        .nav-pill a:hover { color: var(--ink); background: var(--hover); }
        .nav-pill a.active { background: var(--primary); color: #fff; }
        .nav-right { display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
        .nav-right form { margin: 0; }
        .icon-btn { width: 42px; height: 42px; border-radius: 50%; border: 1px solid var(--line); background: var(--nav); color: var(--ink); display: flex; align-items: center; justify-content: center; cursor: pointer; }
        .icon-btn:hover { border-color: var(--primary); }
        .icon-btn .moon { display: none; }
        [data-theme="light"] .icon-btn .sun { display: none; }
        [data-theme="light"] .icon-btn .moon { display: block; }
        .pill-btn { border: 1px solid var(--input-line); background: transparent; color: var(--ink); padding: 10px 24px; border-radius: 999px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; transition: .15s; }
        .pill-btn:hover { border-color: var(--primary); color: var(--primary); }
        .who { font-size: 13px; color: var(--muted); }
        .who:hover { color: var(--ink); }

        /* ===== Hero beranda ===== */
        .hero { max-width: 1200px; margin: 0 auto; width: 100%; padding: 70px 24px 90px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 56px; align-items: center; flex: 1; }
        .hero h1 { font-size: clamp(36px, 5.2vw, 62px); line-height: 1.08; margin: 0 0 22px; font-weight: 800; letter-spacing: -.02em; }
        .hero h1 span { color: var(--primary); }
        .hero p.lead { font-size: 18px; line-height: 1.7; color: var(--muted); margin: 0 0 32px; max-width: 620px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-hero { display: inline-block; padding: 18px 40px; border-radius: 14px; font-weight: 700; font-size: 17px; transition: .15s; }
        .btn-hero.solid { background: var(--primary); color: #fff; box-shadow: 0 8px 22px rgba(59,130,246,.3); }
        .btn-hero.solid:hover { background: var(--primary-dark); }
        .btn-hero.outline { border: 1px solid var(--input-line); color: var(--ink); padding: 18px 32px; }
        .btn-hero.outline:hover { border-color: var(--primary); }
        .stat-hero { background: linear-gradient(135deg, var(--card) 0%, var(--card-2) 100%); border: 1px solid var(--line); border-radius: 26px; padding: 48px 38px; text-align: center; box-shadow: var(--shadow); }
        .stat-hero .p-logo { width: 76px; height: 76px; border-radius: 14px; background: var(--primary); color: #fff; font-size: 50px; font-weight: 800; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; }
        .stat-hero .angka { font-size: 84px; font-weight: 800; line-height: 1.05; margin: 0; }
        .stat-hero h3 { margin: 4px 0 14px; font-size: 24px; letter-spacing: .04em; text-transform: uppercase; color: var(--primary); font-weight: 700; }
        .stat-hero p.desc { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }

        /* ===== Konten ===== */
        .container { max-width: 1200px; width: 100%; margin: 12px auto 40px; padding: 0 24px; flex: 1; }
        .page-title { font-size: 26px; font-weight: 700; margin: 8px 0 22px; }
        .card, .panel { background: linear-gradient(135deg, var(--card) 0%, var(--card-2) 100%); border: 1px solid var(--line); border-radius: 22px; padding: 28px; margin-bottom: 18px; box-shadow: var(--shadow); }
        .card h1, .card h2 { margin: 0 0 16px; font-size: 22px; font-weight: 700; color: var(--ink); }
        .panel-title { margin: 0 0 22px; font-size: 17px; font-weight: 700; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat { background: linear-gradient(135deg, var(--card) 0%, var(--card-2) 100%); border: 1px solid var(--line); border-radius: 18px; padding: 20px; box-shadow: var(--shadow); }
        .stat small { color: var(--muted); font-size: 13px; }
        .stat strong { display: block; font-size: 32px; margin-top: 6px; }

        label { display: block; font-size: 13px; font-weight: 600; margin: 16px 0 7px; color: var(--ink); }
        input[type=text], input[type=email], input[type=password], input[type=number], input[type=datetime-local], input[type=file], select, textarea { width: 100%; padding: 12px 14px; border: 1px solid var(--input-line); border-radius: 12px; font-size: 14px; font-family: inherit; background: var(--input); color: var(--ink); color-scheme: dark; }
        [data-theme="light"] input, [data-theme="light"] select, [data-theme="light"] textarea { color-scheme: light; }
        input::placeholder, textarea::placeholder { color: #64748b; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(59,130,246,.25); }
        input:disabled { opacity: .6; }
        label.check { display: flex; gap: 8px; align-items: center; font-weight: 400; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: var(--primary); color: #fff; padding: 12px 24px; border-radius: 12px; border: 0; font-size: 14px; font-weight: 600; cursor: pointer; font-family: inherit; transition: .15s; }
        .btn:hover { background: var(--primary-dark); }
        .btn-block { width: 100%; margin-top: 18px; }
        .btn-light { background: var(--primary-soft); color: var(--primary); }
        .btn-light:hover { background: rgba(59,130,246,.28); }
        .alert { padding: 13px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 16px; }
        .alert-danger { background: rgba(248,113,113,.12); color: var(--bad); border: 1px solid rgba(248,113,113,.35); }
        .alert-success { background: rgba(74,222,128,.12); color: var(--ok); border: 1px solid rgba(74,222,128,.35); }
        .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }

        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid var(--line); padding: 12px; text-align: left; font-size: 14px; }
        th { color: var(--muted); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
        tr:hover td { background: var(--hover); }
        .tersedia { color: var(--ok); font-weight: 600; }
        .terisi { color: var(--bad); font-weight: 600; }
        .dipesan { color: var(--warn); font-weight: 600; }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 13px 0; border-bottom: 1px solid var(--line); font-size: 14px; }
        .row span { color: var(--muted); }

        .field-error { color: var(--bad); font-size: 12px; margin-top: 5px; }
        .is-invalid { border-color: #ef4444 !important; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
        .toolbar h2 { margin: 0; }
        .table-wrap { overflow-x: auto; }
        .thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 1px solid var(--line); display: block; }
        .thumb-kosong { width: 60px; height: 60px; border-radius: 10px; border: 1px dashed var(--input-line); color: var(--muted); font-size: 10px; display: flex; align-items: center; justify-content: center; text-align: center; }
        .thumb-pdf { background: rgba(248,113,113,.12); color: var(--bad); border: 1px solid rgba(248,113,113,.35); font-weight: 700; font-size: 12px; }
        .bukti-besar { max-width: 100%; max-height: 380px; border-radius: 14px; border: 1px solid var(--line); display: block; }
        .aksi { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .aksi form { margin: 0; }
        .btn-sm { padding: 7px 14px; font-size: 12px; border-radius: 10px; }
        .btn-warning { background: rgba(251,191,36,.15); color: var(--warn); }
        .btn-warning:hover { background: rgba(251,191,36,.28); }
        .btn-danger { background: rgba(248,113,113,.15); color: var(--bad); }
        .btn-danger:hover { background: rgba(248,113,113,.28); }
        .btn-secondary { background: var(--hover); color: var(--ink); border: 1px solid var(--line); }
        .btn-secondary:hover { background: var(--line); }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-aktif { background: var(--primary-soft); color: var(--primary); }
        .badge-selesai { background: rgba(74,222,128,.15); color: var(--ok); }
        .badge-dibatalkan { background: rgba(248,113,113,.15); color: var(--bad); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 28px; }
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 18px; }
        .pagination .page { padding: 8px 14px; border: 1px solid var(--line); border-radius: 10px; font-size: 13px; background: var(--card-2); color: var(--ink); }
        .pagination a.page:hover { border-color: var(--primary); color: var(--primary); }
        .pagination .current { background: var(--primary); color: #fff; border-color: var(--primary); font-weight: 600; }
        .pagination .disabled { color: var(--muted); opacity: .6; }

        /* ===== Halaman Reservasi Slot ===== */
        .rsv-grid { display: grid; grid-template-columns: minmax(0, 1fr) 590px; gap: 24px; align-items: stretch; }
        .panel { margin-bottom: 0; }
        .field-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; }
        .field-head label { margin: 0; display: flex; align-items: center; gap: 8px; }
        .field-head label .ic { color: var(--primary); }
        .tag { font-size: 11.5px; font-weight: 700; color: var(--ink); }
        .dt-row { display: flex; gap: 12px; }
        .dt-row input { flex: 1; }
        .btn-picker { white-space: nowrap; box-shadow: 0 6px 16px rgba(59,130,246,.3); }
        .chip-label { font-size: 11.5px; color: var(--muted); margin: 14px 0 8px; }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; }
        .chip { display: inline-flex; align-items: center; gap: 5px; border: 1px solid var(--input-line); background: var(--chip); color: var(--ink); border-radius: 9px; padding: 7px 14px; font-size: 12px; font-weight: 500; font-family: inherit; cursor: pointer; transition: .15s; }
        .chip:hover { border-color: var(--primary); color: var(--primary); }
        .chip.on { background: var(--primary); border-color: var(--primary); color: #fff; }
        .durasi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .unit-box { position: relative; }
        .unit-box input { padding-right: 70px; }
        .unit-box span { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 600; color: var(--muted); pointer-events: none; }
        .sep { border: 0; border-top: 1px solid var(--line); margin: 26px 0 6px; }
        .sel-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .sel-grid label, .two-col label { font-weight: 600; color: var(--muted); margin-top: 6px; }
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .req { color: var(--bad); }
        .veh-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 18px; border: 1px solid var(--primary); background: var(--primary-soft); color: var(--ink); border-radius: 12px; font-size: 14px; font-weight: 600; font-family: inherit; }
        .summary { display: flex; flex-direction: column; }
        .summary-note { font-size: 13.5px; line-height: 1.75; color: var(--muted); margin: 0 0 22px; }
        .sum-row { display: flex; justify-content: space-between; gap: 10px; padding: 8px 0; font-size: 14px; }
        .sum-row span { color: var(--muted); }
        .sum-row strong { font-weight: 600; text-align: right; }
        .sum-total { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 22px 0 10px; border-top: 1px solid var(--line); margin-top: 14px; }
        .sum-total span { font-weight: 700; font-size: 14px; text-transform: uppercase; }
        .sum-total strong { font-size: 30px; color: var(--primary); }
        .sum-spacer { flex: 1; min-height: 24px; }
        .btn-pay { padding: 16px 22px; font-size: 14px; letter-spacing: .04em; text-transform: uppercase; font-weight: 700; margin-top: 14px; }
        .btn-pay:disabled { background: #475569; cursor: not-allowed; }
        .btn-link { display: block; text-align: center; margin-top: 12px; font-size: 13px; color: var(--muted); }
        .btn-link:hover { color: var(--primary); }

        /* ===== Footer ===== */
        .footer { text-align: center; padding: 26px 16px; font-size: 14px; color: var(--muted); border-top: 1px solid var(--line); }

        @media (max-width: 1000px) {
            .navbar-inner { grid-template-columns: 1fr auto; }
            .nav-pill { grid-column: 1 / -1; order: 3; overflow-x: auto; }
            .hero { grid-template-columns: 1fr; padding-top: 30px; }
            .rsv-grid { grid-template-columns: 1fr; }
            .sel-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 720px) { .form-grid, .two-col, .durasi-grid { grid-template-columns: 1fr; } .dt-row { flex-direction: column; } }
    </style>
</head>
<body>
<header class="navbar">
    <div class="navbar-inner">
        <a href="<?php echo e(route('home')); ?>" class="brand">
            <img src="https://smartpark.sisteminformasikotacerdas.id/img/logo/Logo_new_crop.png" alt="" onerror="this.style.display='none'">
            <img class="nama" src="https://smartpark.sisteminformasikotacerdas.id/img/logo/Nama_new_crop.png" alt="ParkTrack" onerror="this.outerHTML='ParkTrack'">
        </a>

        <nav class="nav-pill">
            <a href="<?php echo e(auth()->check() ? route('dashboard') : route('home')); ?>" class="<?php echo e(request()->routeIs('home', 'dashboard') ? 'active' : ''); ?>">
                <svg class="ic" viewBox="0 0 24 24"><path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>Dashboard
            </a>
            <a href="<?php echo e(route('reservasi.create')); ?>" class="<?php echo e(request()->routeIs('reservasi.create') ? 'active' : ''); ?>">
                <svg class="ic" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>Reservasi Baru
            </a>
            <a href="<?php echo e(route('reservasi.index')); ?>" class="<?php echo e(request()->routeIs('reservasi.index', 'reservasi.show', 'reservasi.edit') ? 'active' : ''); ?>">
                <svg class="ic" viewBox="0 0 24 24"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2M13 17v2M13 11v2"/></svg>Detail Reservasi
            </a>
            <a href="<?php echo e(route('slot-parkir')); ?>" class="<?php echo e(request()->routeIs('slot-parkir') ? 'active' : ''); ?>">
                <svg class="ic" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>Slot Parkir
            </a>
        </nav>

        <div class="nav-right">
            <button type="button" class="icon-btn" id="themeToggle" aria-label="Ganti tema">
                <svg class="ic sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                <svg class="ic moon" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </button>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('profil')); ?>" class="who"><?php echo e(Auth::user()->name); ?></a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="pill-btn">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="pill-btn">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php echo $__env->yieldContent('hero'); ?>

<main class="container <?php echo $__env->yieldContent('container_class'); ?>">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="footer">&copy; <?php echo e(date('Y')); ?> ParkTrack. Solusi Parkir Cerdas.</footer>

<script>
    document.getElementById('themeToggle').addEventListener('click', function () {
        var t = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = t;
        try { localStorage.setItem('pt-theme', t); } catch (e) {}
    });
</script>
</body>
</html>
<?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/layouts/app.blade.php ENDPATH**/ ?>