<!DOCTYPE html>
<html lang="en">
<head>
      <!--CSS-->
      <link rel="stylesheet" href="../css/style.css">

      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Editar Usuario</title>
</head>
<body>
      <h2>Editar Usuario</h2>

      <form class="" method="POST" action="index.php?action=update">
            <input type="hidden" name="id" value="<?= (string)$user['_id'] ?>">

            <input type="text" name="dni" value="<?= $user['dni'] ?>" required>
            <input type="text" name="nombre" value="<?= $user['nombre'] ?>" required>
            <input type="text" name="cargo" value="<?= $user['cargo'] ?>" required>
            <input type="number" name="telefono" value="<?= $user['telefono'] ?>" required>
            <input type="number" name="salario" value="<?= $user['salario'] ?>" required>

            <button>Actualizar</button>
      </form>
</body>
</html>