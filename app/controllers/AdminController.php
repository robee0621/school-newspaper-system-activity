<?php
require_once dirname(__DIR__) . '/models/Article.php';
require_once dirname(__DIR__) . '/models/Notification.php';

class AdminController {
  private $articleModel;
  private $notifModel;
  public function __construct() {
    $this->articleModel = new Article();
    $this->notifModel = new Notification();
  }

  public function deleteArticle($id) {
    $article = $this->articleModel->findById($id);
    if (!$article) return false;
    $this->articleModel->delete($id);
    $this->notifModel->create($article['author_id'], "Your article '".$article['title']."' was deleted by admin.");
    return true;
  }
}
