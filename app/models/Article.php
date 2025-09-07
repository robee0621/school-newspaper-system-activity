<?php
require_once __DIR__ . '/../core/Model.php';
class Article extends Model {
  public function create($title, $body, $imagePath, $author_id) {
    $stmt = $this->db->prepare('INSERT INTO articles (title,body,image,author_id) VALUES (?,?,?,?)');
    return $stmt->execute([$title,$body,$imagePath,$author_id]);
  }
  public function all() {
    $stmt = $this->db->query('SELECT a.*, u.full_name FROM articles a JOIN users u ON a.author_id = u.id ORDER BY a.created_at DESC');
    return $stmt->fetchAll();
  }
  public function findById($id) {
    $stmt = $this->db->prepare('SELECT a.*, u.full_name FROM articles a JOIN users u ON a.author_id = u.id WHERE a.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
  public function delete($id) {
    $stmt = $this->db->prepare('DELETE FROM articles WHERE id = ?');
    return $stmt->execute([$id]);
  }
  public function grantShared($article_id, $user_id) {
    $stmt = $this->db->prepare('INSERT IGNORE INTO shared_articles (article_id, user_id) VALUES (?,?)');
    return $stmt->execute([$article_id,$user_id]);
  }
  public function getSharedForUser($user_id) {
    $stmt = $this->db->prepare('SELECT a.*, u.full_name FROM shared_articles s JOIN articles a ON s.article_id = a.id JOIN users u ON a.author_id = u.id WHERE s.user_id = ? ORDER BY a.created_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
  }
}
