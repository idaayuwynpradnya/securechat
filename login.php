<?php
include 'koneksi.php';

if(isset($_POST['login'])){
$u=$_POST['user'];
$p=$_POST['pass'];

$q=$conn->query("SELECT * FROM users WHERE username='$u'");
$d=$q->fetch_assoc();

if($d && password_verify($p,$d['password'])){
$_SESSION['user']=$u;
$conn->query("UPDATE users SET is_online=1, last_seen=NOW(), typing_to='' WHERE username='$u'");
header("Location: dashboard.php");
exit;
}else{
echo "<script>alert('Incorrect username or password');</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SecureChat</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="center">
  <div class="login-layout">

    <div class="login-side">
    <div class="login-side-title">Key Features</div>

    <div class="login-side-step">
        <div class="login-side-step-num">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 1v22M1 12h22"/>
            </svg>
        </div>
        <div class="login-side-step-text">
            <strong>Chat End-to-End Encryption</strong>
            <span>Every message is secured using a combination of RSA and AES, so only the sender and receiver can read it.</span>
        </div>
    </div>

    <div class="login-side-step">
        <div class="login-side-step-num">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4l2 2"/>
            </svg>
        </div>
        <div class="login-side-step-text">
            <strong>Encryption Visualizer</strong>
            <span>Watch the encryption and decryption process in real time, from plaintext to ciphertext.</span>
        </div>
    </div>

    <div class="login-side-step">
        <div class="login-side-step-num">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M7 11V7a5 5 0 0110 0v4"/>
                <rect x="3" y="11" width="18" height="10" rx="2"/>
            </svg>
        </div>
        <div class="login-side-step-text">
            <strong>Key Visualizer</strong>
            <span>See how the Public Key and Private Key are used throughout the secure communication process.</span>
        </div>
    </div>

    <div class="login-side-note">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 8v4"/>
            <circle cx="12" cy="16" r="1"/>
        </svg>

        <span>
            Built as a learning tool for cybersecurity and modern cryptography implementation.
        </span>
    </div>

</div>

    <div class="login-center-col">
      <div class="login-brand">
        <div class="logo-wrap">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <span class="logo-name">SecureChat</span>
        <span class="logo-tagline">End-to-end encrypted messaging</span>
      </div>

      <div class="card login-intro-card">

<h3 style="margin-bottom:10px;color:var(--primary);">
Secure Chat App Simulation
</h3>

<p>
<strong>SecureChat</strong> is a demo application that implements
<strong>End-to-End Encryption (E2EE)</strong> using a combination of
<strong>RSA</strong> and <strong>AES-256</strong>.
</p>

<p style="margin-top:12px;">
Besides encrypted chat, this app also includes an
<strong>Encryption Visualizer</strong>,
<strong>Key Visualizer</strong>, and
<strong>Encryption Log</strong> so the cryptographic process can be observed
firsthand as a learning tool.
</p>

</div>

      <div class="card">
        <h2>Sign in to your account</h2>

        <form method="post">
          <div class="form-row">
            <label>Username</label>
            <input name="user" placeholder="your username" required autocomplete="off" spellcheck="false">
          </div>
          <div class="form-row">
            <label>Password</label>
            <input type="password" name="pass" placeholder="your password" required>
          </div>
          <button type="submit" name="login">Sign In</button>
        </form>

        <p style="margin-top:16px;font-size:13px;color:var(--text-2);">
          Don't have an account? <a href="register.php">Sign up here</a>
        </p>

        <div class="login-trust-row">
          <span class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            AES-256
          </span>
          <span class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            RSA hybrid
          </span>
          <span class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            E2E secure
          </span>
        </div>
      </div>
    </div>

    <div class="login-side">
      <div class="login-side-title">Project Goals</div>
      <div class="login-side-card">

<div class="login-side-card-row">
<span class="dot"></span>
Understand the concept of End-to-End Encryption
</div>

<div class="login-side-card-row">
<span class="dot"></span>
Learn how RSA and AES are implemented
</div>

<div class="login-side-card-row">
<span class="dot"></span>
Interactive visualization of the encryption process
</div>

<div class="login-side-card-row">
<span class="dot"></span>
Simulate secure communication
</div>

<div class="login-side-card-row">
<span class="dot"></span>
A learning tool for modern cryptography
</div>

<div class="login-side-card-row">
<span class="dot"></span>
Demonstrate data security in a chat application
</div>

</div>

      <div class="login-side-note" style="margin-top:16px;">

<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-4z"/>
</svg>

<span>
This project is designed to demonstrate secure communication using Hybrid Encryption in a simple yet interactive way.
</span>

</div>
    </div>

  </div>
</div>
</body>
</html>
