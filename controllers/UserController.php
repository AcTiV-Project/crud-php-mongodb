<?php
      require_once 'models/UserModel.php';

      class UserController{
            private $model;

            public function __construct(){
                  $this->model = new UserModel();
            }

            public function panel(){
                  $users = $this->model->getAll();
                  require "view/panel.php";
            }

            public function create(){
                  $dni = $_POST['dni'];
                  $nombre = $_POST['nombre'];
                  $cargo = $_POST['cargo'];
                  $telefono = $_POST['telefono'];
                  $salario = $_POST['salario'];

                  $this->model->insert([
                        'dni' => $dni,
                        'nombre' => $nombre,
                        'cargo' => $cargo,
                        'telefono' => $telefono,
                        'salario' => $salario
                  ]);

                  header("Location: index.php?action=panel");
            }

            public function delete(){
                  $this->model->delete_user($_GET['id']);
                  header("Location: index.php");

                  exit;
            }

            public function edit(){
                  $user = $this->model->getById($_GET['id']);
                  require "view/edit.php";
            }

            public function update(){
                  $this->model->update_user($_POST['id'], $_POST);
                  header("Location: index.php?action=panel");
                  exit;
            }


      }
?>