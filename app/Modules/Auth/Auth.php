  <?php use App\Core\Auth; ?>
<ul>
  <?php if (Auth::can('products.view')): ?>
    <li><a href="<?= BASE_URL ?>/products">Productos</a></li>
  <?php endif; ?>

  <?php if (Auth::can('inventory.view')): ?>
    <li><a href="<?= BASE_URL ?>/inventory">Inventario</a></li>
  <?php endif; ?>

  <?php if (Auth::can('sales.view')): ?>
    <li><a href="<?= BASE_URL ?>/sales">Ventas</a></li>
  <?php endif; ?>

  <?php if (Auth::can('reports.view')): ?>
    <li><a href="<?= BASE_URL ?>/reports">Reportes</a></li>
  <?php endif; ?>
</ul>
