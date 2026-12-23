<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_name('ourgreathome_portal');
    session_start();
}
$root = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> | Our Great Home Style — Employee Portal</title>

    <!-- Browser Tab Logo (Favicon) -->
    <link rel="icon" type="image/jpeg" href="<?= htmlspecialchars($root) ?>/images/ourgreathome_logo.jpeg">
    <link rel="shortcut icon" type="image/jpeg" href="<?= htmlspecialchars($root) ?>/images/ourgreathome_logo.jpeg">
    <link rel="apple-touch-icon" href="<?= htmlspecialchars($root) ?>/images/ourgreathome_logo.jpeg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Toastify JS (success/error notifications) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <style>
        :root {
            --navy: #101B3B;
            --navy-soft: #18264F;
            --gold: #F5C928;
            --gold-hover: #E0B51A;
            --gold-tint: #FDF6D8;
            --warm-white: #F7F6F2;
            --white: #FFFFFF;
            --charcoal: #343A46;
            --muted: #646A74;
            --border: #E4E2DC;
            --success: #198754;
            --warning: #D99A16;
            --danger: #DC3545;
            --info: #0D6EFD;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 1px 4px rgba(16,27,59,.05);
            --shadow-md: 0 6px 18px rgba(16,27,59,.08);
            --ease: cubic-bezier(.22,1,.36,1);
        }

        * { box-sizing: border-box; }
        html, body { max-width: 100%; overflow-x: hidden; }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            color: var(--charcoal);
            background: var(--warm-white);
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }
        h1,h2,h3,h4,h5 { font-family: 'Manrope', system-ui, sans-serif; color: var(--navy); font-weight: 800; }
        a { color: var(--navy); text-decoration: none; }

        /* ── LAYOUT ── */
        .portal-shell {
            display: grid !important;
            grid-template-columns: 250px minmax(0, 1fr) !important;
            min-height: 100dvh;
            width: 100%;
        }
        .portal-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100dvh;
            width: 100%;
        }
        .portal-content {
            padding: 28px 32px;
            flex: 1;
            min-width: 0;
        }

        /* ── SIDEBAR ── */
        .portal-side {
            background: var(--navy);
            color: #fff;
            position: sticky;
            top: 0;
            height: 100dvh;
            overflow-y: auto;
            padding: 20px 14px;
            display: flex !important;
            flex-direction: column;
            z-index: 100;
            width: 250px;
            flex-shrink: 0;
            transition: width .25s var(--ease);
        }
        .portal-side::-webkit-scrollbar { width: 6px; }
        .portal-side::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

        /* Sidebar brand */
        .side-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 8px 16px;
            margin-bottom: 6px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            color: #fff !important;
        }
        .side-brand-logo {
            width: 68px;
            height: 38px;
            border-radius: 8px;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            padding: 2px;
        }
        .side-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .side-brand-text { line-height: 1.15; min-width: 0; }
        .side-brand-text strong {
            display: block;
            font-family: 'Manrope', sans-serif;
            font-size: .82rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .side-brand-text span {
            display: block;
            font-size: .62rem;
            color: rgba(255,255,255,.6);
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: 3px;
            font-weight: 600;
        }

        .side-section {
            font-size: .64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: rgba(255,255,255,.5);
            padding: 16px 10px 6px;
        }
        .side-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,.82);
            font-size: .86rem;
            font-weight: 500;
            transition: background .18s var(--ease), color .18s var(--ease);
            margin-bottom: 2px;
            text-decoration: none;
        }
        .side-link i { font-size: 1rem; width: 18px; text-align: center; flex-shrink: 0; }
        .side-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .side-link.active { background: var(--gold); color: var(--navy); font-weight: 700; }
        .side-link.active i { color: var(--navy); }

        .side-foot { margin-top: auto; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.08); }
        .side-user { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 8px; background: rgba(255,255,255,.05); }
        .side-user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--gold); color: var(--navy);
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; font-family: 'Manrope', sans-serif;
            font-size: .78rem;
            flex-shrink: 0;
            text-transform: uppercase;
        }
        .side-user-info strong { display: block; font-size: .8rem; color: #fff; line-height: 1.2; }
        .side-user-info span { display: block; font-size: .68rem; color: rgba(255,255,255,.6); }

        /* ── TOPBAR ── */
        .portal-top {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
            width: 100%;
        }
        .portal-top-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .portal-toggle {
            display: inline-flex;
            width: 42px; height: 42px;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 8px;
            align-items: center; justify-content: center;
            font-size: 1.25rem; color: var(--navy);
            cursor: pointer;
            flex-shrink: 0;
            transition: background .18s, border-color .18s;
        }
        .portal-toggle:hover { background: var(--warm-white); border-color: var(--navy); }

        .topbar-date {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: .84rem;
            color: var(--muted);
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }
        .topbar-date .tb-date { color: var(--charcoal); }
        .topbar-date .tb-sep { color: var(--border); }
        .topbar-date .tb-time { color: var(--navy); font-weight: 700; font-family: 'Manrope', sans-serif; }

        .portal-top-right { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

        .top-icon-btn {
            position: relative;
            width: 42px; height: 42px;
            border-radius: 10px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--navy);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            cursor: pointer;
            transition: background .18s var(--ease), border-color .18s var(--ease);
        }
        .top-icon-btn:hover { background: var(--warm-white); border-color: var(--border); }
        .top-badge {
            position: absolute;
            top: 4px; right: 4px;
            min-width: 18px; height: 18px;
            padding: 0 4px;
            border-radius: 9px;
            background: #16a34a;
            color: #fff;
            font-size: .6rem;
            font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
            line-height: 1;
            border: 2px solid #fff;
        }

        .top-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 10px;
            padding: 5px 10px 5px 5px;
            cursor: pointer;
            transition: border-color .18s, background .18s;
            height: 44px;
        }
        .top-user-btn:hover { border-color: var(--navy); background: var(--warm-white); }
        .top-user-avatar {
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--navy); color: var(--gold);
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; font-family: 'Manrope', sans-serif; font-size: .82rem;
            flex-shrink: 0;
            text-transform: uppercase;
        }
        .top-user-name {
            font-size: .88rem;
            font-weight: 600;
            color: var(--navy);
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .top-user-caret { font-size: .62rem; color: var(--muted); }

        .profile-menu { min-width: 250px; }
        .profile-head { padding: 12px 14px 8px; }
        .profile-name { font-family: 'Manrope', sans-serif; font-weight: 800; color: var(--navy); font-size: .95rem; }
        .profile-email { font-size: .78rem; color: var(--muted); margin-top: 2px; }
        .profile-role {
            display: inline-block;
            margin-top: 6px;
            background: var(--navy);
            color: var(--gold);
            font-size: .66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: 3px 8px;
            border-radius: 50px;
        }
        .profile-menu .dropdown-item { padding: 9px 14px; }
        .profile-menu .dropdown-item i { width: 16px; text-align: center; }

        .dropdown-menu { border: 1px solid var(--border); border-radius: 10px; box-shadow: var(--shadow-md); padding: 6px; min-width: 220px; }
        .dropdown-item { border-radius: 6px; font-size: .86rem; padding: 8px 12px; display: flex; align-items: center; gap: 8px; }
        .dropdown-item:hover { background: var(--warm-white); }

        /* ── CARDS & SHARED ── */
        .p-card { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); }
        .p-card-title { font-family: 'Manrope', sans-serif; font-size: .95rem; font-weight: 800; color: var(--navy); margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; }

        .kpi-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: box-shadow .2s var(--ease), transform .2s var(--ease);
            text-decoration: none;
            color: inherit;
            height: 100%;
        }
        .kpi-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }
        .kpi-icon {
            width: 46px; height: 46px; border-radius: 10px;
            background: var(--navy); color: var(--gold);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.15rem; flex-shrink: 0;
        }
        .kpi-label { font-size: .76rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .kpi-value { font-family: 'Manrope', sans-serif; font-size: 1.6rem; font-weight: 800; color: var(--navy); line-height: 1.1; }

        .p-table { width: 100%; margin: 0; font-size: .86rem; }
        .p-table th {
            text-align: left;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
            background: var(--warm-white);
        }
        .p-table td { padding: 12px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        .p-table tbody tr:last-child td { border-bottom: none; }
        .p-table tbody tr:hover { background: var(--warm-white); }

        .badge-status {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 50px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
        .badge-new { background: #E7F0FF; color: var(--info); }
        .badge-pending { background: var(--gold-tint); color: #946200; }
        .badge-active, .badge-approved, .badge-completed { background: #E6F4EA; color: var(--success); }
        .badge-rejected, .badge-inactive { background: #FBE9EB; color: var(--danger); }

        .btn-portal-primary { background: var(--navy); color: #fff; border-radius: 8px; font-weight: 600; font-size: .86rem; padding: 9px 16px; border: none; }
        .btn-portal-primary:hover { background: var(--navy-soft); color: #fff; }
        .btn-portal-gold { background: var(--gold); color: var(--navy); border-radius: 8px; font-weight: 700; font-size: .86rem; padding: 9px 16px; border: none; }
        .btn-portal-gold:hover { background: var(--gold-hover); color: var(--navy); }
        .btn-portal-outline { background: transparent; border: 1px solid var(--border); color: var(--charcoal); border-radius: 8px; font-weight: 600; font-size: .86rem; padding: 8px 14px; }
        .btn-portal-outline:hover { border-color: var(--navy); color: var(--navy); }

        .portal-empty { text-align: center; padding: 32px 16px; color: var(--muted); font-size: .86rem; }

        .portal-footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: .78rem;
            color: var(--muted);
        }

        /* ── OVERLAY ── */
        .portal-overlay {
            position: fixed; inset: 0;
            background: rgba(9,15,34,.55);
            backdrop-filter: blur(2px);
            z-index: 90;
            opacity: 0; visibility: hidden;
            transition: all .25s var(--ease);
        }
        .portal-overlay.open { opacity: 1; visibility: visible; }

        /* ── DESKTOP SIDEBAR COLLAPSE ── */
        .portal-shell.side-collapsed { grid-template-columns: 74px minmax(0, 1fr) !important; }
        .portal-side.collapsed { width: 74px !important; padding: 18px 10px; }
        .portal-side.collapsed .side-brand-text,
        .portal-side.collapsed .side-section,
        .portal-side.collapsed .side-link span,
        .portal-side.collapsed .side-user-info { display: none; }
        .portal-side.collapsed .side-brand { justify-content: center; padding: 6px 0 16px; }
        .portal-side.collapsed .side-brand-logo { width: 46px; height: 32px; }
        .portal-side.collapsed .side-link { justify-content: center; padding: 11px 0; }
        .portal-side.collapsed .side-link i { margin: 0; }
        .portal-side.collapsed .side-foot .side-user { justify-content: center; padding: 6px; background: transparent; }
        .portal-side.collapsed .side-user-avatar { width: 36px; height: 36px; }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .portal-shell { grid-template-columns: 1fr !important; }
            .portal-side {
                position: fixed !important;
                top: 0; left: 0; bottom: 0;
                width: min(84vw, 280px) !important;
                transform: translateX(-100%);
                transition: transform .28s var(--ease);
                box-shadow: 12px 0 40px rgba(0,0,0,.25);
                height: 100dvh !important;
            }
            .portal-side.open { transform: translateX(0); }
            .portal-content { padding: 20px 16px; }
            .portal-top { padding: 0 14px; height: 62px; }
            .topbar-date { display: none; }
            .top-user-name { display: none; }
            .top-user-btn { padding: 4px 6px; gap: 4px; }
            .top-icon-btn { width: 38px; height: 38px; font-size: 1.05rem; }
            .portal-footer { padding: 14px 16px; flex-direction: column; text-align: center; }
        }
        @media (max-width: 560px) {
            .kpi-value { font-size: 1.35rem; }
            .p-card { padding: 16px; }
            .portal-content { padding: 16px 12px; }
        }
        @media (max-width: 480px) {
            .top-user-caret { display: none; }
            .portal-top { gap: 8px; }
            .portal-top-right { gap: 2px; }
        }

        :focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
        @media (min-width: 992px) {
    html, body { overflow-x: clip; }  /* nasisira ang sticky kapag hidden o auto */
    .portal-shell { display: flex; align-items: flex-start; }
    .portal-shell > .portal-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        flex-shrink: 0;
    }
    .portal-shell > .portal-main { flex: 1; min-width: 0; margin-left: 0; }
}
    </style>
</head>
<body>