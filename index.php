<?php
      require_once 'controllers/UserController.php';

      $controller = new UserController();

      // acción por defecto
      $action = $_GET['action'] ?? 'panel';

      switch ($action) {
            case 'panel':
                  $controller->panel();
                  break;

            case 'create':
                  $controller->create();
                  break;

            case 'delete':
                  $controller->delete();
                  break;

            case 'edit':
                  $controller->edit();
                  break;

            case 'update':
                  $controller->update();
                  break;

            default:
                  $controller->panel();
                  break;

      }
?>