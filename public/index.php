<?php
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../config.php';
$config = require __DIR__ . '/../config.php';

session_start();
$action = $_GET['action'] ?? 'home';
$controller = $_GET['controller'] ?? 'article';

switch($controller) {
  case 'auth':
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $auth = new AuthController();
    if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
      $res = $auth->register($_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'] ?? 'writer');
      if ($res['success']) header('Location: index.php?controller=auth&action=login');
      else echo $res['message'];
    } elseif ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
      $res = $auth->login($_POST['username'], $_POST['password']);
      if ($res['success']) header('Location: index.php');
      else echo $res['message'];
    } elseif ($action === 'logout') {
      $auth->logout();
      header('Location: index.php');
    } else {
      include __DIR__ . '/views/auth_' . ($action ?? 'login') . '.php';
    }
    break;

  case 'article':
  default:
    require_once __DIR__ . '/../app/controllers/ArticleController.php';
    $artCtrl = new ArticleController($config);
    if ($action === 'create') {
      if (!isset($_SESSION['user'])) { header('Location: index.php?controller=auth&action=login'); exit; }
      $artCtrl->create();
    } elseif ($action === 'view' && isset($_GET['id'])) {
      $article = $artCtrl->view((int)$_GET['id']);
      include __DIR__ . '/views/article_view.php';
    } elseif ($action === 'delete' && isset($_GET['id'])) {
      if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { echo 'Unauthorized'; exit; }
      $artCtrl->delete((int)$_GET['id']);
      header('Location: index.php');
    } elseif ($action === 'request_edit' && isset($_GET['id'])) {
      if (!isset($_SESSION['user'])) { header('Location: index.php?controller=auth&action=login'); exit; }
      $artCtrl->requestEdit((int)$_GET['id']);
      header('Location: index.php');
    } elseif ($action === 'handle_request' && isset($_GET['id']) && isset($_GET['status'])) {
      if (!isset($_SESSION['user'])) { header('Location: index.php?controller=auth&action=login'); exit; }
      $artCtrl->handleEditRequest((int)$_GET['id'], $_GET['status']);
      header('Location: index.php');
    } elseif ($action === 'shared') {
      if (!isset($_SESSION['user'])) { header('Location: index.php?controller=auth&action=login'); exit; }
      $shared = $artCtrl->sharedForUser($_SESSION['user']['id']);
      include __DIR__ . '/views/shared_articles.php';
    } else {
      $articles = $artCtrl->list();
      include __DIR__ . '/views/home.php';
    }
    break;
}
