<?php require_once __DIR__ . '/proteger.php'; include("includes/header.php"); ?>
<div class="page-heading">
 <div><div class="eyebrow">Bienvenida al sistema</div><h1>Panel de administración</h1><p>Organiza las ventas, los productos y los proveedores de tu papelería.</p></div>
</div>
<div class="row g-3 g-xl-4">
 <div class="col-sm-6 col-xl-4"><a class="card quick-card" href="venta.php"><span class="quick-arrow">↗</span><div class="quick-icon">🛒</div><h3>Punto de venta</h3><p>Busca productos, prepara el ticket y registra las ventas.</p></a></div>
 <div class="col-sm-6 col-xl-4"><a class="card quick-card" href="ordenar.php"><span class="quick-arrow">↗</span><div class="quick-icon">📉</div><h3>Productos por ordenar</h3><p>Revisa los artículos con menos de cinco unidades.</p></a></div>
 <div class="col-sm-6 col-xl-4"><a class="card quick-card" href="productos.php"><span class="quick-arrow">↗</span><div class="quick-icon">📦</div><h3>Productos</h3><p>Registra, actualiza, busca y administra el inventario.</p></a></div>
 <div class="col-sm-6 col-xl-4"><a class="card quick-card" href="proveedores.php"><span class="quick-arrow">↗</span><div class="quick-icon">🏢</div><h3>Proveedores</h3><p>Administra los datos y correos de tus proveedores.</p></a></div>
</div>
<div class="card p-4 mt-4"><div class="section-title mb-1">Todo en un mismo lugar</div><p class="text-muted mb-0">Utiliza el menú lateral para entrar a cada apartado. Los cambios que realices seguirán guardándose en la base de datos del sistema.</p></div>
<?php include("includes/footer.php"); ?>
