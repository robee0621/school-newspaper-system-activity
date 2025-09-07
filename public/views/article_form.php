<?php include __DIR__ . '/layout.php'; ?>
<div class="card p-4 mb-4 shadow">
  <h4 class="mb-3">📝 Create Article</h4>
  <form method="post" enctype="multipart/form-data" action="index.php?controller=article&action=create">
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Body</label>
      <textarea name="body" rows="6" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Image (optional)</label>
      <input type="file" name="image" accept="image/*" class="form-control">
    </div>
    <button class="btn btn-school">Publish</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</div>
</body>
</html>
