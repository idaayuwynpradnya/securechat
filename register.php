<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){
$u=$_POST['user'];
$p=password_hash($_POST['pass'], PASSWORD_DEFAULT);
$conn->query("INSERT INTO users(username,password) VALUES('$u','$p')");
header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sign Up — SecureChat</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="center">
  <div style="width:100%;max-width:380px;">
    <div class="login-brand">
      <div class="logo-wrap">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <span class="logo-name">SecureChat</span>
      <span class="logo-tagline">Create your encrypted identity</span>
    </div>

    <div class="card">
      <h2>Create Account</h2>

      <form method="post">
        <div class="form-row">
          <label>Username</label>
          <input name="user" placeholder="choose a username" required autocomplete="off" spellcheck="false">
        </div>
        <div class="form-row">
          <label>Password</label>
          <input type="password" name="pass" placeholder="min. 8 characters" required>
        </div>
        <button type="submit" name="daftar">Create Account</button>
      </form>

      <p style="margin-top:16px;font-size:12px;color:var(--text-3);">
        Already have an account? <a href="login.php">Sign in</a>
      </p>

      <p style="margin-top:14px;font-size:10px;color:var(--text-3);text-align:center;font-family:var(--mono);">
        AES-256 encrypted · E2E secure
      </p>
    </div>
  </div>
</div>
</body>
</html>
