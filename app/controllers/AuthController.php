<?php
require_once dirname(__DIR__) . '/models/User.php';
class AuthController {
  private $userModel;
  public function __construct() { $this->userModel = new User(); }

  public function register($username, $password, $fullName, $role = 'writer') {
    if ($this->userModel->findByUsername($username)) {
      return ['success'=>false,'message'=>'Username taken'];
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $this->userModel->create($username,$hash,$role,$fullName);
    return ['success'=>true];
  }

  public function login($username,$password) {
    $user = $this->userModel->findByUsername($username);
    if (!$user) return ['success'=>false,'message'=>'User not found'];
    if (!password_verify($password,$user['password'])) return ['success'=>false,'message'=>'Invalid credentials'];
    session_start();
    $_SESSION['user'] = [
      'id' => $user['id'],
      'username' => $user['username'],
      'role' => $user['role'],
      'full_name' => $user['full_name']
    ];
    return ['success'=>true];
  }

  public function logout() { session_start(); session_destroy(); }
}
