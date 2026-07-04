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

$logs = $conn->query("SELECT * FROM messages WHERE sender='$user' OR receiver='$user' ORDER BY created_at DESC LIMIT 60");
$displayNames = [];
$dq = $conn->query("SELECT username, display_name FROM users");
while($d = $dq->fetch_assoc()){ $displayNames[$d['username']] = !empty($d['display_name']) ? $d['display_name'] : $d['username']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Encryption Log — SecureChat</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="chat">
  <div class="sidebar">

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
      <a href="enc_visualizer.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Encryption Visualizer
      </a>
      <a href="key_visualizer.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
        Key Visualizer
      </a>
      <a href="enc_log.php" class="active">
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
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div>
          <div class="chat-peer-name">Encryption Log</div>
          <div class="chat-peer-sub" style="color:var(--text-2);">Every encrypt/decrypt event across your conversations</div>
        </div>
      </div>
    </div>

    <div class="tool-main">
      <div class="tool-wrap">

        <div class="tool-card">
          <h3>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Recent activity
          </h3>

          <?php if($logs->num_rows === 0): ?>
            <div class="tool-empty">No encrypted messages yet — start a conversation to see log entries here.</div>
          <?php else: ?>
            <div class="log-table">
              <?php while($m = $logs->fetch_assoc()):
                $outgoing = $m['sender'] === $user;
                $peerUser = $outgoing ? $m['receiver'] : $m['sender'];
                $peerName = $displayNames[$peerUser] ?? $peerUser;
                $time = date("d M, H:i", strtotime($m['created_at']));
                $cipherPreview = substr($m['ciphertext'], 0, 42).'...';
              ?>
              <div class="log-row">
                <span class="log-time"><?=$time?></span>
                <span class="log-dir <?=$outgoing?'out':'in'?>"><?=$outgoing?'SENT':'RECEIVED'?></span>
                <span class="log-cipher" title="<?=htmlspecialchars($m['ciphertext'])?>">AES-256-CBC — <?=htmlspecialchars($cipherPreview)?></span>
                <span class="log-peer"><?=htmlspecialchars($outgoing ? '→ '.$peerName : '← '.$peerName)?></span>
              </div>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="tool-note">
          Every row here is a message that was encrypted with a unique AES-256 key before it was ever written to the database. Open a conversation and tap <strong>view</strong> on any message bubble to inspect its individual cipher, key, and decryption steps.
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
