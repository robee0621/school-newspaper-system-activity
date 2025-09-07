<?php
require_once __DIR__ . '/../core/Model.php';
class EditRequest extends Model {
  public function create($article_id, $requester_id) {
    $stmt = $this->db->prepare('INSERT INTO edit_requests (article_id, requester_id, status) VALUES (?,?, "pending")');
    return $stmt->execute([$article_id, $requester_id]);
  }
  public function find($id) {
    $stmt = $this->db->prepare('SELECT * FROM edit_requests WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
  public function updateStatus($id, $status) {
    $stmt = $this->db->prepare('UPDATE edit_requests SET status = ? WHERE id = ?');
    return $stmt->execute([$status, $id]);
  }
  public function allPendingForAuthor($author_id) {
    $stmt = $this->db->prepare('SELECT er.*, a.title, u.full_name as requester_name FROM edit_requests er JOIN articles a ON er.article_id = a.id JOIN users u ON er.requester_id = u.id WHERE a.author_id = ? AND er.status = "pending"');
    $stmt->execute([$author_id]);
    return $stmt->fetchAll();
  }
}
