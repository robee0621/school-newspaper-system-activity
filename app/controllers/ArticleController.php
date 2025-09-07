<?php
require_once dirname(__DIR__) . '/models/Article.php';
require_once dirname(__DIR__) . '/models/Notification.php';
require_once dirname(__DIR__) . '/models/EditRequest.php';

class ArticleController {
  private $articleModel;
  private $notifModel;
  private $editModel;
  private $config;
  public function __construct($config) {
    $this->articleModel = new Article();
    $this->notifModel = new Notification();
    $this->editModel = new EditRequest();
    $this->config = $config;
  }

  public function list() {
    return $this->articleModel->all();
  }

  public function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      session_start();
      $title = $_POST['title'] ?? '';
      $body = $_POST['body'] ?? '';
      $author_id = $_SESSION['user']['id'];

      $imagePath = null;
      if (!empty($_FILES['image']['name'])) {
        $uploadDir = dirname(__DIR__,2) . '/public/' . $this->config['uploads_dir'] . '/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $fname = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/','_',basename($_FILES['image']['name']));
        $target = $uploadDir . $fname;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
          $imagePath = $this->config['uploads_dir'] . '/' . $fname;
        }
      }

      $this->articleModel->create($title, $body, $imagePath, $author_id);
      header('Location: index.php');
      exit;
    }
    include dirname(__DIR__,2) . '/public/views/article_form.php';
  }

  public function view($id) {
    return $this->articleModel->findById($id);
  }

  public function delete($id) {
    $article = $this->articleModel->findById($id);
    if (!$article) return false;
    $this->articleModel->delete($id);
    $this->notifModel->create($article['author_id'], "Your article '".$article['title']."' was deleted by admin.");
    return true;
  }

  public function requestEdit($article_id) {
    session_start();
    $requester_id = $_SESSION['user']['id'];
    $this->editModel->create($article_id, $requester_id);
    $article = $this->articleModel->findById($article_id);
    $this->notifModel->create($article['author_id'], "Edit request received for '".$article['title']."'.");
  }

  public function handleEditRequest($request_id, $status) {
    $req = $this->editModel->find($request_id);
    if (!$req) return false;
    $this->editModel->updateStatus($request_id, $status);
    $this->notifModel->create($req['requester_id'], ($status === 'accepted') ? "Your edit request was accepted." : "Your edit request was rejected.");
    if ($status === 'accepted') {
      $this->articleModel->grantShared($req['article_id'], $req['requester_id']);
    }
    return true;
  }

  public function sharedForUser($user_id) {
    return $this->articleModel->getSharedForUser($user_id);
  }
}
