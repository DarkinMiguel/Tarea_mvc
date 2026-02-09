<?php require __DIR__ . "/../layout/header.php"; ?>

<h2>Productos</h2>

<p>
  <a class="btn btn-primary" href="index.php?controller=producto&action=create">+ Crear producto</a>
</p>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Creado</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($productos as $p): ?>
      <tr>
        <td><?= (int)$p["id"] ?></td>
        <td><?= htmlspecialchars($p["nombre"]) ?></td>
        <td>$<?= number_format((float)$p["precio"], 2) ?></td>
        <td><?= (int)$p["stock"] ?></td>
        <td><?= htmlspecialchars($p["created_at"]) ?></td>
        <td>
          <a class="btn" href="index.php?controller=producto&action=edit&id=<?= (int)$p["id"] ?>">Editar</a>
          <a class="btn btn-danger" href="index.php?controller=producto&action=delete&id=<?= (int)$p["id"] ?>">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . "/../layout/footer.php"; ?>
