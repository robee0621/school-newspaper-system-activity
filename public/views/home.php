<?php include __DIR__ . '/layout.php'; ?>
<div class="row">
  <div class="col-md-8">
    <div class="row">
      <?php foreach($articles as $a): ?>
        <div class="col-md-6 mb-4">
          <div class="card p-2">
            <?php if(!empty($a['image'])): ?>
              <img src="<?=htmlspecialchars($a['image'])?>" class="kid-hero w-100" alt="article">
            <?php endif; ?>
            <div class="p-3">
              <h5><?=htmlspecialchars($a['title'])?></h5>
              <p class="text-muted">By <?=htmlspecialchars($a['full_name'])?> • <?=htmlspecialchars($a['created_at'])?></p>
              <p><?=htmlspecialchars(substr(strip_tags($a['body']),0,120))?>...</p>
              <a href="index.php?controller=article&action=view&id=<?=$a['id']?>" class="btn btn-school btn-sm">Read</a>
              <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?controller=article&action=delete&id=<?=$a['id']?>" class="btn btn-danger btn-sm">Delete</a>
              <?php endif; ?>
              <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] === 'writer' && $_SESSION['user']['id'] != $a['author_id']): ?>
                <a href="index.php?controller=article&action=request_edit&id=<?=$a['id']?>" class="btn btn-outline-primary btn-sm">Request Edit</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card small-card mb-3">
      <h6>Notifications</h6>
      <?php
      if (isset($_SESSION['user'])) {
        require_once dirname(__DIR__,2) . '/app/models/Notification.php';
        $n = new Notification();
        $notes = $n->getForUser($_SESSION['user']['id']);
        if (empty($notes)) echo '<p class="text-muted">No notifications</p>';
        foreach($notes as $note) {
          echo '<div class="mb-2"><small>'.htmlspecialchars($note['created_at']).'</small><div>'.htmlspecialchars($note['message']).'</div></div>';
        }
      } else {
        echo '<p class="text-muted">Login to see notifications</p>';
      }
      ?>
    </div>
    <div class="card small-card">
      <h6>About</h6>
      <p class="text-muted">A kid-friendly school newspaper with image support and collaborative editing.</p>
    </div>
  </div>
</div>
</div>
</body>
</html>
