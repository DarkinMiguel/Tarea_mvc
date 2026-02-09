<?php require __DIR__ . "/../layout/header.php"; ?>

<h2>Confirmar eliminación</h2>

<p>
  ¿Seguro que deseas eliminar el producto:
  <strong><?= htmlspecialchars($producto["nombre"]) ?></strong>
  (ID <?= (int)$producto["id"] ?>)?
</p>

<form method="POST" action="index.php?controller=producto&action=delete&id=<?= (int)$producto["id"] ?>">
  <button class="btn btn-danger" type="submit">Sí, eliminar</button>
  <a class="btn" href="index.php?controller=producto&action=index">Cancelar</a>
</form>

<?php require __DIR__ . "/../layout/footer.php"; ?>
