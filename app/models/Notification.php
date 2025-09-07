<?php
require_once __DIR__ . '/../core/Model.php';
class Notification extends Model {
  public function create($user_id, $message) {
    $stmt = $this->db->prepare('INSERT INTO notifications (user_id, message) VALUES (?,?)');
    return $stmt->execute([$user_id, $message]);
  }
  public function getForUser($user_id) {
    $stmt = $this->db->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
  }
}
