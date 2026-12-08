<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['mensaje']);
$paginaActual = basename($_SERVER['PHP_SELF']);
$paginas = [
    'index.php' => ['Inicio', 'Panel general'],
    'venta.php' => ['Punto de venta', 'Ventas'],
    'ordenar.php' => ['Productos por ordenar', 'Inventario'],
    'productos.php' => ['Productos', 'Inventario'],
    'proveedores.php' => ['Proveedores', 'Catálogos']
];
$tituloPagina = $paginas[$paginaActual][0] ?? 'Papelería Karol';
$grupoPagina = $paginas[$paginaActual][1] ?? 'Administración';
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($tituloPagina); ?> | Papelería Karol</title>
<link href="bootstrap-5.2.3-dist/css/bootstrap.min.css" rel="stylesheet">
<?php if (file_exists(__DIR__ . '/../vue3.js')): ?><script src="vue3.js"></script><?php endif; ?>
<style>
:root{--pk-blue:#25804f;--pk-blue-dark:#17613a;--pk-blue-soft:#e8f5ed;--pk-bg:#f4f6fa;--pk-text:#263449;--pk-muted:#7b8798;--pk-line:#e7ebf2;--pk-card:#fff;--pk-sidebar:218px}
*{box-sizing:border-box}body{margin:0;background:var(--pk-bg);color:var(--pk-text);font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif;font-size:15px;line-height:1.5}
a{text-decoration:none}.app-sidebar{position:fixed;inset:0 auto 0 0;width:var(--pk-sidebar);background:linear-gradient(180deg,#24784b 0%,#155536 100%);color:#fff;padding:25px 17px;z-index:1040;display:flex;flex-direction:column;box-shadow:5px 0 24px rgba(25,48,80,.08)}
.brand{display:flex;align-items:center;gap:12px;padding:0 10px 28px;border-bottom:1px solid rgba(255,255,255,.13);color:#fff}.brand-mark{width:42px;height:42px;border-radius:13px;background:rgba(255,255,255,.14);display:grid;place-items:center;font-size:23px}.brand-name{font-weight:800;font-size:1.02rem;letter-spacing:.1px}.brand-sub{font-size:.72rem;color:rgba(255,255,255,.62);margin-top:1px}.side-label{padding:25px 12px 9px;color:rgba(255,255,255,.48);font-size:.68rem;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}.side-nav{display:grid;gap:6px}.side-link{display:flex;align-items:center;gap:12px;padding:11px 13px;border-radius:11px;color:rgba(255,255,255,.76);font-weight:600;transition:.18s}.side-link:hover{background:rgba(255,255,255,.09);color:#fff}.side-link.active{background:#fff;color:var(--pk-blue-dark);box-shadow:0 5px 15px rgba(7,20,39,.12)}.side-icon{width:23px;text-align:center;font-size:17px}.sidebar-note{margin-top:auto;padding:14px 13px;border-radius:13px;background:rgba(255,255,255,.09);color:rgba(255,255,255,.76);font-size:.78rem}.sidebar-note strong{display:block;color:#fff;font-size:.85rem;margin-bottom:3px}
.app-main{margin-left:var(--pk-sidebar);min-height:100vh}.topbar{height:76px;background:#fff;border-bottom:1px solid var(--pk-line);display:flex;align-items:center;justify-content:space-between;padding:0 clamp(20px,4vw,42px)}.crumb{font-size:.75rem;color:var(--pk-muted);font-weight:650}.topbar-title{font-size:1rem;font-weight:750;color:#254b37;margin-top:2px}.user-chip{display:flex;align-items:center;gap:10px;color:#526176;font-size:.83rem;font-weight:650}.user-avatar{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:var(--pk-blue-soft);color:var(--pk-blue);font-weight:800}.content-wrap{max-width:1600px;padding:30px clamp(20px,4vw,42px) 48px;margin:auto}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:15px;margin-bottom:24px}.page-heading h1{font-size:clamp(1.55rem,2.5vw,2rem);font-weight:800;letter-spacing:-.6px;color:#254b37;margin:0}.page-heading p{color:var(--pk-muted);margin:6px 0 0}.eyebrow{font-size:.7rem;text-transform:uppercase;letter-spacing:1.15px;color:#8290a3;font-weight:800;margin-bottom:7px}
.card{border:1px solid var(--pk-line)!important;border-radius:16px!important;background:var(--pk-card);box-shadow:0 5px 22px rgba(29,49,77,.045)!important}.card h4,.card h5,.card h6{color:#30435e;font-weight:750}.card-header{background:#fff;border-bottom:1px solid var(--pk-line);padding:17px 20px;border-radius:16px 16px 0 0!important}.form-label{font-weight:650;color:#465770;font-size:.86rem}.form-control,.form-select{min-height:43px;border:1px solid #dce3ed;border-radius:9px;color:#2d3d53;font-size:.91rem}.form-control:focus,.form-select:focus{border-color:#78b18d;box-shadow:0 0 0 .2rem rgba(37,128,79,.12)}.btn{border-radius:9px;font-weight:650;padding:9px 14px;font-size:.88rem}.btn-primary{background:var(--pk-blue);border-color:var(--pk-blue)}.btn-primary:hover{background:var(--pk-blue-dark);border-color:var(--pk-blue-dark)}.btn-success{background:#21845c;border-color:#21845c}.table{--bs-table-bg:transparent;vertical-align:middle;margin:0}.table thead th{background:#eef5f0!important;color:#52647c!important;border-bottom:1px solid #e2e8f0!important;border-top:0!important;font-size:.75rem;text-transform:uppercase;letter-spacing:.45px;font-weight:800;white-space:nowrap;padding:14px 13px}.table tbody td{color:#45566d;border-color:#edf0f5;padding:13px}.table-striped>tbody>tr:nth-of-type(odd)>*{--bs-table-accent-bg:#fafbfd;color:#45566d}.table tbody tr:hover>*{background:#f1f8f3}.table-responsive{border:1px solid var(--pk-line);border-radius:11px}.alert{border:0;border-radius:11px;padding:13px 17px;box-shadow:0 3px 12px rgba(29,49,77,.04)}.badge{border-radius:7px;padding:7px 9px}.nav-tabs{border-bottom:1px solid var(--pk-line)}.nav-tabs .nav-link{font-weight:700;color:#718096}.nav-tabs .nav-link.active{color:var(--pk-blue);border-color:var(--pk-line) var(--pk-line) #fff}.section-title{font-size:1.03rem;font-weight:800;color:#315b42;margin-bottom:15px}.quick-card{height:100%;padding:22px;display:block;color:inherit;transition:transform .18s,box-shadow .18s}.quick-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(29,49,77,.09)!important}.quick-icon{width:46px;height:46px;border-radius:13px;background:var(--pk-blue-soft);display:grid;place-items:center;font-size:22px;margin-bottom:17px}.quick-card h3{font-size:1.03rem;font-weight:800;color:#2d405d}.quick-card p{font-size:.84rem;color:var(--pk-muted);margin:0}.quick-arrow{color:#6a9b7a;font-weight:800;float:right}
#listaSugerencias{position:absolute;z-index:1000;width:93%;max-height:200px;overflow-y:auto;background:#fff;border:1px solid #ced4da;border-radius:0 0 9px 9px;box-shadow:0 4px 12px rgba(0,0,0,.09)}#listaSugerencias .list-group-item{cursor:pointer}#listaSugerencias .list-group-item:hover{background:#eff7f1}
@media(max-width:900px){:root{--pk-sidebar:195px}.app-sidebar{width:195px}.content-wrap{padding:24px 20px 40px}}
@media(max-width:700px){.app-sidebar{position:relative;width:100%;height:auto;padding:13px 15px}.brand{padding:0 4px 12px;border:0}.side-label,.sidebar-note{display:none}.side-nav{display:flex;overflow-x:auto;padding-top:10px}.side-link{white-space:nowrap;padding:9px 11px;font-size:.82rem}.side-icon{width:auto}.app-main{margin-left:0}.topbar{height:60px;padding:0 18px}.content-wrap{padding:22px 15px 35px}.user-chip span{display:none}.page-heading{align-items:flex-start;flex-direction:column}.card{padding:1rem!important}}
</style>
</head>
<body>
<aside class="app-sidebar">
 <a class="brand" href="index.php"><span class="brand-mark">📚</span><span><span class="brand-name d-block">Papelería Karol</span><span class="brand-sub">Sistema de administración</span></span></a>
 <div class="side-label">Menú principal</div>
 <nav class="side-nav">
  <a class="side-link <?php echo $paginaActual==='index.php'?'active':''; ?>" href="index.php"><span class="side-icon">⌂</span> Inicio</a>
  <a class="side-link <?php echo $paginaActual==='venta.php'?'active':''; ?>" href="venta.php"><span class="side-icon">🛒</span> Punto de venta</a>
  <a class="side-link <?php echo $paginaActual==='ordenar.php'?'active':''; ?>" href="ordenar.php"><span class="side-icon">📉</span> Productos por ordenar</a>
  <a class="side-link <?php echo $paginaActual==='productos.php'?'active':''; ?>" href="productos.php"><span class="side-icon">📦</span> Productos</a>
  <a class="side-link <?php echo $paginaActual==='proveedores.php'?'active':''; ?>" href="proveedores.php"><span class="side-icon">🏢</span> Proveedores</a>
 </nav>
 <div class="sidebar-note"><strong>Panel de control</strong>Administra las ventas y el inventario desde un solo lugar.</div>
</aside>
<div class="app-main">
 <header class="topbar"><div><div class="crumb"><?php echo htmlspecialchars($grupoPagina); ?></div><div class="topbar-title"><?php echo htmlspecialchars($tituloPagina); ?></div></div><div class="user-chip"><span><?php echo htmlspecialchars($_SESSION['usuario'] ?? 'Alfredo'); ?></span><span class="user-avatar">A</span><a class="btn btn-outline-success btn-sm ms-2" href="logout.php">Cerrar sesión</a></div></header>
 <main class="content-wrap">
 <?php if (!empty($mensaje)) echo $mensaje; ?>
