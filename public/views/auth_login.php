<!doctype html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h3>Login</h3>
  <form method="post" action="index.php?controller=auth&action=login">
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-school">Login</button>
    <a class="btn btn-link" href="index.php?controller=auth&action=register">Register</a>
  </form>
</div>
