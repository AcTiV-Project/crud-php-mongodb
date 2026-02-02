<!DOCTYPE html>
<html lang="en">
<head>
      <!--CSS-->
      <link rel="stylesheet" href="../css/style.css">


      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>CRUD PHP-MVC-MYSQL</title>
</head>
<body>
      <div class="grid">
            <header class="header">
                  <button class="btn create" data-form="create">CREATE</button>
                  <button class="btn search" data-form="search">SEARCH</button>
                  <button class="btn update" data-form="update">UPDATE</button>
                  <button class="btn delete" data-form="delete">DELETE</button>
            </header>

            <section class="section">
                  <table>
                        <tr>
                              <th>ID</th>
                              <th>DNI</th>
                              <th>NOMBRE</th>
                              <th>CARGO</th>
                              <th>TELEFONO</th>
                              <th>SALARIO</th>
                              <th>ELIMINAR</th>
                              <th>EDITAR</th>
                        </tr>

                        <?php foreach ($users as $user): ?>
                        <tr>
                              <td><?= (string) $user['_id'] ?></td>
                              <td><?= $user['dni'] ?></td>
                              <td><?= $user['nombre'] ?></td>
                              <td><?= $user['cargo'] ?></td>
                              <td><?= $user['telefono'] ?></td>
                              <td><?= $user['salario'] ?></td>
                              <td>
                                    <a href="index.php?action=delete&id=<?= (string) $user['_id'] ?>">
                                          Eliminar
                                    </a>
                              </td>
                              <td>
                                    <a href="index.php?action=edit&id=<?= (string)$user['_id'] ?>">
                                          Editar
                                    </a>
                              </td>
                        </tr>
                        <?php endforeach; ?>
                  </table>
            </section>

      </div>

      <form class="hidden myform" action="index.php?action=create" data-form="create" method="post">
            <h1>Create new user</h1>
            <label for="">Dni</label>
            <input type="text" name="dni" placeholder="Enter a number dni">

            <label for="">Name</label>
            <input type="text" name="nombre" placeholder="Enter a name">

            <label for="">Cargo</label>
            <input type="text" name="cargo" placeholder="Enter a position">

            <label for="">Telephone</label>
            <input type="tel" name="telefono" placeholder="Enter a phone number" id="">

            <label for="">Salario</label>
            <input type="text" name="salario" placeholder="Enter salary" id="">

            <input class="submit submit_create" name="register_user" type="submit" value="CREATE">
      </form>



      <form class="hidden myform" action="" data-form="search" method="post">
            <h1>Search a user</h1>

            <label for="">Dni</label>
            <input type="text" name="dni" placeholder="Enter a number dni">

            <input class="submit submit_search" type="submit" value="SEARCH">
      </form>

      <form class="hidden myform" action="" data-form="update" method="post">
            <h1>Update a user</h1>

            <label for="">Dni</label>
            <input type="text" name="dni" placeholder="User ID for update">

            <input class="submit submit_update" name="update_user" type="submit" value="UPDATE">
      </form>


      <form class="hidden myform" action="" data-form="delete" method="post">
            <h1>Delete a user</h1>

            <label for="">Dni</label>
            <input type="text" name="dni" placeholder="Enter a number dni">

            <input class="submit submit_delete" type="submit" value="DELETE">
      </form>

      <script src="../js/script1.js"></script>
</body>
</html>