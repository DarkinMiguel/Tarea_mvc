<?php require __DIR__ . "/../layout/header.php"; ?>

<h2>Editar producto #<?= (int)$old["id"] ?></h2>

<form method="POST" action="index.php?controller=producto&action=update&id=<?= (int)$old["id"] ?>">
  <div class="field">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($old["nombre"] ?? "") ?>">
    <?php if (!empty($errors["nombre"])): ?><div class="error"><?= $errors["nombre"] ?></div><?php endif; ?>
  </div>

  <div class="field">
    <label>Descripción</label>
    <textarea name="descripcion" rows="4"><?= htmlspecialchars($old["descripcion"] ?? "") ?></textarea>
  </div>

  <div class="row">
    <div class="col field">
      <label>Precio</label>
      <input type="text" name="precio" value="<?= htmlspecialchars($old["precio"] ?? "") ?>">
      <?php if (!empty($errors["precio"])): ?><div class="error"><?= $errors["precio"] ?></div><?php endif; ?>
    </div>

    <div class="col field">
      <label>Stock</label>
      <input type="number" name="stock" value="<?= htmlspecialchars($old["stock"] ?? "0") ?>" min="0">
      <?php if (!empty($errors["stock"])): ?><div class="error"><?= $errors["stock"] ?></div><?php endif; ?>
    </div>
  </div>

  <button class="btn btn-primary" type="submit">Actualizar</button>
  <a class="btn" href="index.php?controller=producto&action=index">Volver</a>
</form>

<?php require __DIR__ . "/../layout/footer.php"; ?>
