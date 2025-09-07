<!doctype html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h3>Register</h3>
  <form method="post" action="index.php?controller=auth&action=register">
    <div class="mb-3"><label>Full name</label><input name="full_name" class="form-control" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select">
        <option value="writer">Writer</option>
        <option value="admin">Admin</option>
      </select>
    </div>
    <button class="btn btn-school">Register</button>
  </form>
</div>
