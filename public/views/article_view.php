<?php include __DIR__ . '/layout.php'; ?>
<div class="card p-3">
  <?php if(!empty($article['image'])): ?>
    <img src="<?=htmlspecialchars($article['image'])?>" class="kid-hero w-100 mb-3" alt="article">
  <?php endif; ?>
  <h2><?=htmlspecialchars($article['title'])?></h2>
  <p class="text-muted">By <?=htmlspecialchars($article['full_name'])?> • <?=htmlspecialchars($article['created_at'])?></p>
  <div><?=nl2br(htmlspecialchars($article['body']))?></div>
</div>
</div>
</body>
</html>
