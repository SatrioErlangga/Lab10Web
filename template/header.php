<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { margin: 0; background: #f4f6f9; color: #333; }
        header { background: #1e293b; color: #fff; padding: 16px 24px; }
        header h1 { margin: 0; font-size: 20px; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        aside { width: 220px; background: #fff; border-right: 1px solid #e2e8f0; padding: 20px; }
        aside nav a { display: block; padding: 10px 12px; margin-bottom: 6px; text-decoration: none; color: #334155; border-radius: 6px; font-weight: 500; }
        aside nav a:hover { background: #e2e8f0; color: #0f172a; }
        main { flex: 1; padding: 24px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.data-table th, table.data-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        table.data-table th { background: #f8fafc; }
        .form-oop table { width: 100%; max-width: 650px; }
        .form-oop td { padding: 8px 4px; vertical-align: top; }
        .form-oop .label-col { width: 140px; font-weight: 600; padding-top: 12px; }
        .form-oop input[type="text"], .form-oop input[type="date"], .form-oop select, .form-oop textarea {
            width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 5px;
        }
        .btn-primary { background: #2563eb; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-warn { background: #f59e0b; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-danger { background: #ef4444; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        footer { text-align: center; padding: 14px; background: #fff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <header><h1>Aplikasi Modular PHP OOP — Praktikum 10</h1></header>
    <div class="layout">
        <aside>
            <?php include __DIR__ . "/sidebar.php"; ?>
        </aside>
        <main>
            <div class="card">