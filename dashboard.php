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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SecureChat</title>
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

      <!-- Current user -->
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

    <!-- Contact list -->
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

    <!-- Nav di bawah -->
    <div class="sidebar-nav-bottom">
      <a href="enc_visualizer.php">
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

  <!-- Main: E2E education panel -->
  <div class="main">
    <div class="empty-state">
      <div class="enc-edu-panel">

        <div class="enc-edu-header">
          <svg class="enc-header-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <div>
            <h2 class="enc-title">End-to-End Encryption</h2>
            <p class="enc-subtitle">How SecureChat protects your messages</p>
          </div>
        </div>

        <div class="enc-flow">
          <div class="enc-flow-step">
            <div class="enc-step-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="enc-step-body">
              <div class="enc-step-label">You write a message</div>
              <div class="enc-step-desc">The original text can only be read on your device it is never sent as is</div>
            </div>
          </div>
          <div class="enc-flow-arrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
          </div>
          <div class="enc-flow-step">
            <div class="enc-step-icon enc-step-icon--key">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
            </div>
            <div class="enc-step-body">
              <div class="enc-step-label">Encrypted with the recipient's public key</div>
              <div class="enc-step-desc">Only the recipient's private key, stored on their own device, can decrypt it</div>
            </div>
          </div>
          <div class="enc-flow-arrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
          </div>
          <div class="enc-flow-step">
            <div class="enc-step-icon enc-step-icon--server">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
            </div>
            <div class="enc-step-body">
              <div class="enc-step-label">The server only sees ciphertext</div>
              <div class="enc-step-desc">The server only relays encrypted data and cannot read your message content</div>
            </div>
          </div>
          <div class="enc-flow-arrow">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
          </div>
          <div class="enc-flow-step">
            <div class="enc-step-icon enc-step-icon--recv">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="enc-step-body">
              <div class="enc-step-label">The recipient decrypts with their private key</div>
              <div class="enc-step-desc">Decryption happens locally on their device the message can only be read there</div>
            </div>
          </div>
        </div>

        <div class="enc-badges">
          <div class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Hybrid RSA / AES cipher
          </div>
          <div class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            No plaintext ever stored on the server
          </div>
          <div class="enc-badge">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Keys never leave your device
          </div>
        </div>

        <p class="enc-cta">Select a contact on the left to open a secure channel.</p>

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