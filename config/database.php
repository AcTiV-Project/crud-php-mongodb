<?php
      require 'vendor/autoload.php';

      use MongoDB\Client;

      class Database {
            public static function connect() {
                  $client = new Client("mongodb://localhost:27017");
                  return $client->crud_mvc->users;
            }
      }
?>