<?php include __DIR__ . '/layout.php'; ?>
<h3>Shared Articles</h3>
<div class="row">
  <?php if(empty($shared)): ?>
    <p class="text-muted">No articles shared with you yet.</p>
  <?php endif; ?>
  <?php foreach($shared as $a): ?>
    <div class="col-md-4 mb-3">
      <div class="card p-2">
        <?php if(!empty($a['image'])): ?>
          <img src="<?=htmlspecialchars($a['image'])?>" class="kid-hero w-100">
        <?php endif; ?>
        <div class="p-2">
          <h5><?=htmlspecialchars($a['title'])?></h5>
          <p class="text-muted">By <?=htmlspecialchars($a['full_name'])?></p>
          <a href="index.php?controller=article&action=view&id=<?=$a['id']?>" class="btn btn-school btn-sm">Open</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
</div>
</body>
</html>
