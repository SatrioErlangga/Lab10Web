<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Modular PHP OOP — Praktikum 10-12</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f4f6f9; color: #333; }
        header {
            background: #1e293b; color: #fff; padding: 16px 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { margin: 0; font-size: 20px; }
        .user-badge { font-size: 13px; background: #334155; padding: 6px 12px; border-radius: 20px; }
        .role-tag {
            background: #2563eb; color: #fff; font-size: 11px; padding: 2px 8px;
            border-radius: 10px; margin-left: 6px; text-transform: uppercase;
        }
        .role-tag.admin { background: #dc2626; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        aside { width: 235px; background: #fff; border-right: 1px solid #e2e8f0; padding: 20px; }
        aside nav a {
            display: block; padding: 10px 12px; margin-bottom: 6px; text-decoration: none;
            color: #334155; border-radius: 6px; font-weight: 500; font-size: 14px;
        }
        aside nav a:hover { background: #e2e8f0; color: #0f172a; }
        aside nav a.logout-link { color: #dc2626; }
        aside nav a.logout-link:hover { background: #fee2e2; }
        aside nav .nav-divider { border: 0; border-top: 1px solid #e2e8f0; margin: 10px 0; }
        main { flex: 1; padding: 24px; }
        .card { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card h2 { margin-top: 0; color: #0f172a; }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        table.data-table th, table.data-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; font-size: 14px; }
        table.data-table th { background: #f8fafc; }
        .form-oop table { width: 100%; max-width: 650px; }
        .form-oop td { padding: 8px 4px; vertical-align: top; }
        .form-oop .label-col { width: 150px; font-weight: 600; padding-top: 12px; }
        .form-oop input[type="text"], .form-oop input[type="email"], .form-oop input[type="password"],
        .form-oop input[type="date"], .form-oop select, .form-oop textarea,
        .auth-form input[type="text"], .auth-form input[type="email"], .auth-form input[type="password"] {
            width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 14px;
        }
        .auth-form { max-width: 440px; }
        .auth-form .form-group { margin-bottom: 14px; }
        .auth-form label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
        .btn-primary {
            background: #2563eb; color: #fff; border: none; padding: 9px 16px; border-radius: 5px;
            cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; font-weight: 500;
        }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-warn { background: #f59e0b; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-danger { background: #ef4444; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12.5px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin: 18px 0; }
        .stat-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; }
        .stat-box .stat-label { font-size: 13px; color: #64748b; }
        .stat-box .stat-value { font-size: 26px; font-weight: 700; color: #1e293b; margin-top: 4px; }
        .info-list { list-style: none; padding: 0; margin: 14px 0; }
        .info-list li { padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 15px; }
        /* Styling Praktikum 12 API Demo */
        .api-panel { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; }
        .api-panel h3 { margin-top: 0; }
        .api-status { margin-top: 12px; font-size: 14px; font-weight: 500; min-height: 20px; }
        .api-status.success { color: #166534; background: #dcfce7; padding: 8px 12px; border-radius: 5px; }
        .api-status.error { color: #991b1b; background: #fee2e2; padding: 8px 12px; border-radius: 5px; }
        .api-status.info { color: #1e40af; background: #dbeafe; padding: 8px 12px; border-radius: 5px; }
        .api-article-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 12px; background: #fff; }
        .api-article-header { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; flex-wrap: wrap; }
        .api-article-header h3 { margin: 0 0 6px 0; font-size: 17px; color: #0f172a; }
        .api-meta { font-size: 12.5px; color: #64748b; }
        .api-article-card p { margin: 6px 0 12px 0; color: #334155; line-height: 1.5; }
        .api-actions { display: flex; gap: 8px; }
        .empty-state { color: #64748b; font-style: italic; }
        footer { text-align: center; padding: 14px; background: #fff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <header>
        <h1>Aplikasi Modular PHP OOP — Praktikum 10–12</h1>
        <div class="user-badge">
            <?php if (Auth::check()): $u = Auth::user(); ?>
                Login sebagai: <strong><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></strong>
                <span class="role-tag <?= $u["role"] === "admin" ? "admin" : "" ?>"><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></span>
            <?php else: ?>
                Status: <strong>Tamu (Belum Login)</strong>
            <?php endif; ?>
        </div>
    </header>
    <div class="layout">
        <aside>
            <?php include __DIR__ . "/sidebar.php"; ?>
        </aside>
        <main>
            <div class="card">
