<?php
include 'koneksi.php';
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
$user=$_SESSION['user'];
$myinfo=$conn->query("SELECT * FROM users WHERE username='$user'")->fetch_assoc();
$myDisplay = !empty($myinfo['display_name']) ? $myinfo['display_name'] : $user;
if(!empty($myinfo['photo']) && file_exists("uploads/".$myinfo['photo'])){
  $myAvatar = "uploads/".$myinfo['photo'];
} else {
  $myAvatar = null;
}

/* ---- Run a live AES-256-CBC demo, using the exact same method send.php uses ---- */
$plaintext = 'Hello, this message is secret!';
$key = null; $iv = "1234567890123456"; $cipher = null; $decrypted = null;

if(isset($_POST['encrypt'])){
  $plaintext = $_POST['plaintext'] !== '' ? $_POST['plaintext'] : $plaintext;
}
$key = bin2hex(random_bytes(16));            // 256-bit key, same as send.php
$cipher = openssl_encrypt($plaintext, "AES-256-CBC", $key, 0, $iv);
$decrypted = openssl_decrypt($cipher, "AES-256-CBC", $key, 0, $iv);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Encryption Visualizer — SecureChat</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="chat">
  <div class="sidebar">

    <!-- Brand -->
    <div class="sidebar-header">
      <div class="sidebar-brand">
        <div class="brand-icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <span class="brand-name">SecureChat</span>
      </div>

      <a href="settings.php" class="sidebar-user" title="Edit profile">
        <div class="user-avatar">
          <?php if($myAvatar): ?>
            <img src="<?=$myAvatar?>" alt="">
          <?php else: echo strtoupper(substr($myDisplay,0,1)); endif; ?>
        </div>
        <div class="user-info">
          <div class="username"><?=htmlspecialchars($myDisplay)?></div>
          <div class="user-uid">@<?=htmlspecialchars($user)?></div>
          <div class="user-status">online</div>
        </div>
      </a>
    </div>

    <!-- Search -->
    <div style="padding:10px 10px 4px;">
      <div class="search-input-wrap">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" class="search-input" placeholder="Search name or @id..." oninput="filterContacts(this.value)">
      </div>
    </div>

    <div class="sidebar-section-label">Contacts</div>

    <div class="sidebar-contacts" id="contactsList">
      <?php
      $q=$conn->query("SELECT * FROM users WHERE username!='$user'");
      while($d=$q->fetch_assoc()){
        $display = !empty($d['display_name']) ? $d['display_name'] : $d['username'];
        $initial = strtoupper(substr($display, 0, 1));
        $isOnline = $d['is_online'];
        $hasPhoto = !empty($d['photo']) && file_exists("uploads/".$d['photo']);
        ?>
        <a href="chat.php?to=<?=urlencode($d['username'])?>" class="contact-item"
           data-name="<?=strtolower(htmlspecialchars($display))?>"
           data-uid="<?=strtolower(htmlspecialchars($d['username']))?>">
          <div class="contact-avatar">
            <?php if($hasPhoto): ?>
              <img src="uploads/<?=$d['photo']?>" alt="">
            <?php else: echo $initial; endif; ?>
            <?php if($isOnline): ?><span class="online-dot"></span><?php endif; ?>
          </div>
          <div class="contact-info">
            <div class="contact-name"><?=htmlspecialchars($display)?></div>
            <div class="contact-uid">@<?=htmlspecialchars($d['username'])?></div>
          </div>
          <?php if($isOnline): ?>
            <span style="font-size:10px;color:var(--green);flex-shrink:0;">online</span>
          <?php endif; ?>
        </a>
      <?php } ?>
    </div>

    <div class="sidebar-nav-bottom">
      <a href="enc_visualizer.php" class="active">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Encryption Visualizer
      </a>
      <a href="key_visualizer.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
        Key Visualizer
      </a>
      <a href="enc_log.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Encryption Log
      </a>
      <a href="dashboard.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Contacts
      </a>
      <a href="settings.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        Settings
      </a>
      <a href="logout.php" class="signout">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Sign Out
      </a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="main">
    <div class="chat-header">
      <div class="chat-header-left">
        <div class="chat-peer-avatar" style="background:var(--accent-grad);">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div>
          <div class="chat-peer-name">Encryption Visualizer</div>
          <div class="chat-peer-sub" style="color:var(--text-2);">Watch a message become ciphertext, live</div>
        </div>
      </div>
    </div>

    <div class="tool-main">
      <div class="tool-wrap">

        <div class="tool-card">
          <h3>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            1. Write a message
          </h3>
          <form method="post">
            <textarea class="tool-textarea" name="plaintext" placeholder="Type something to encrypt..."><?=htmlspecialchars($plaintext)?></textarea>
            <button class="tool-btn" type="submit" name="encrypt">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              Encrypt this message
            </button>
          </form>
        </div>

        <div class="tool-card">
          <h3>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            2. What happened behind the scenes
          </h3>

          <div class="tool-steps">
            <div class="tool-step">
              <div class="tool-step-num">1</div>
              <div class="tool-step-body">
                <div class="tool-step-label">Plaintext composed on your device</div>
                <div class="tool-step-value plain"><?=htmlspecialchars($plaintext)?></div>
              </div>
            </div>

            <div class="tool-step">
              <div class="tool-step-num">2</div>
              <div class="tool-step-body">
                <div class="tool-step-label">A unique AES-256 key is generated for this message</div>
                <div class="tool-step-value accent"><?=$key?></div>
              </div>
            </div>

            <div class="tool-step">
              <div class="tool-step-num">3</div>
              <div class="tool-step-body">
                <div class="tool-step-label">Encrypted with AES-256-CBC before it ever leaves your device</div>
                <div class="tool-step-value danger"><?=htmlspecialchars($cipher)?></div>
              </div>
            </div>

            <div class="tool-step">
              <div class="tool-step-num">4</div>
              <div class="tool-step-body">
                <div class="tool-step-label">The server only ever stores the line above never the plaintext</div>
                <div class="tool-step-value">Database row: ciphertext + key (only sender &amp; recipient can use it)</div>
              </div>
            </div>

            <div class="tool-step">
              <div class="tool-step-num">5</div>
              <div class="tool-step-body">
                <div class="tool-step-label">The recipient decrypts it back to the original message</div>
                <div class="tool-step-value plain"><?=htmlspecialchars($decrypted)?></div>
              </div>
            </div>
          </div>
        </div>

        <div class="tool-note">
          <strong>This is exactly what happens</strong> every time you send a message in a SecureChat conversation — <code>send.php</code> generates a fresh key, encrypts your text with AES-256-CBC, and only the ciphertext is written to the database.
        </div>

      </div>
    </div>
  </div>
</div>

<script>
function filterContacts(q){
  q = q.toLowerCase();
  document.querySelectorAll('#contactsList .contact-item').forEach(el => {
    const name = el.dataset.name || '';
    const uid = el.dataset.uid || '';
    el.style.display = (!q || name.includes(q) || uid.includes(q)) ? '' : 'none';
  });
}
</script>
</body>
</html>
