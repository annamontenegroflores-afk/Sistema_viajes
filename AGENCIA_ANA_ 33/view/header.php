<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrack — Agencia de Envíos</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
</head>

<body>
    <div class="app">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <div class="brand-icon">✈️</div>
                    <div>
                        <div class="brand-name">AGENCIA ENVIOS</div>
                    </div>
                </div>
                <div class="brand-tag">Agencia de envíos</div>
            </div>

            <nav class="nav-group">
                <div class="nav-label">Principal</div>
                <a href="index.php?c=dashboard&a=Index" class="nav-item<?php echo (isset($_REQUEST['c']) && $_REQUEST['c'] == 'dashboard') ? ' active' : ''; ?>">
                    <span class="nav-icon">⊞</span> Dashboard
                </a>
            </nav>

            <nav class="nav-group">
                <div class="nav-label">Operaciones</div>
                
                <a href="index.php?c=sucursal&a=Index" class="nav-item<?php echo (isset($_REQUEST['c']) && $_REQUEST['c'] == 'sucursal') ? ' active' : ''; ?>">
                    <span class="nav-icon">🏢</span> Sucursales
                </a>
            </nav>

            <nav class="nav-group">
                <div class="nav-label">Administración</div>
                <a href="index.php?c=cliente&a=Index" class="nav-item<?php echo (isset($_REQUEST['c']) && $_REQUEST['c'] == 'cliente') ? ' active' : ''; ?>">
                    <span class="nav-icon">👥</span> Clientes
                </a>
                <a href="index.php?c=tipo_servicio&a=Index" class="nav-item<?php echo (isset($_REQUEST['c']) && $_REQUEST['c'] == 'tipo_servicio') ? ' active' : ''; ?>">
                    <span class="nav-icon">📄</span> Tipo Servicio
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="avatar">JM</div>
                <div class="user-info">
                    <div class="user-name">Usuario</div>
                    <div class="user-role">Administrador</div>
                </div>
            </div>
        </aside>

        <!-- MAIN -->
        <div class="main">
            <header class="topbar">
                <div style="font-size:22px;cursor:pointer;display:none;" id="menu-btn" onclick="toggleSidebar()">☰</div>
                <div class="topbar-title">
                    <?php 
                    $titles = [
                        'dashboard' => 'Dashboard',
                        'cliente' => 'Clientes',
                        'guia' => 'Guías de Envío',
                        'sucursal' => 'Sucursales',
                        'tipo_servicio' => 'Tipo de Servicio'
                    ];
                    $current = isset($_REQUEST['c']) ? $_REQUEST['c'] : 'dashboard';
                    echo $titles[$current] ?? 'Dashboard';
                    ?>
                    <span class="topbar-sub">Resumen general</span>
                </div>
                <div class="search-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" class="search-input" placeholder="Buscar guía, cliente…">
                </div>
                <button class="btn btn-secondary" onclick="window.print()">🖨 Imprimir</button>
            </header>

            <main class="content" id="app-content">