<?php
abstract class Model {
  protected $db;
  public function __construct() {
    $config = require dirname(__DIR__,2) . '/config.php';
    $this->db = Database::getInstance($config['db'])->pdo();
  }
}
