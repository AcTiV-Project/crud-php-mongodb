<?php
      require_once 'config/database.php';

      use MongoDB\BSON\ObjectId;

      class UserModel{

            public function __construct() {
                  $this->collection = Database::connect();
            }

            public function getAll() {
                  return $this->collection->find();
            }

            public function insert($data) {
                  return $this->collection->insertOne($data);
            }

            public function delete_user($id) {
                  if (!$id) return false;

                  return $this->collection->deleteOne([
                        "_id" => new ObjectId($id)
                  ]);
            }

            public function getById($id) {
                  return $this->collection->findOne([
                        "_id" => new ObjectId($id)
                  ]);
            }

            public function update_user($id, $data) {
                  return $this->collection->updateOne(
                        ["_id" => new ObjectId($id)],
                        [
                              '$set' => [
                                    'dni' => $data['dni'],
                                    'nombre' => $data['nombre'],
                                    'cargo' => $data['cargo'],
                                    'telefono' => $data['telefono'],
                                    'salario' => $data['salario']
                              ]
                        ]
                  );
            }



      }

?>