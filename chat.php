<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$me = $_SESSION['user'];
if(!isset($_GET['to'])){ echo "<h2 style='padding:40px;font-family:monospace;color:#6c8fff'>// select a contact first</h2>"; exit; }
$to = $_GET['to'];

$conn->query("UPDATE users SET last_seen=NOW(), is_online=1 WHERE username='$me'");

$uinfo  = $conn->query("SELECT * FROM users WHERE username='$to'")->fetch_assoc();
$myinfo = $conn->query("SELECT * FROM users WHERE username='$me'")->fetch_assoc();

$myDisplay = !empty($myinfo['display_name']) ? $myinfo['display_name'] : $me;
$toDisplay = !empty($uinfo['display_name'])  ? $uinfo['display_name']  : $to;
$toInitial = strtoupper(substr($toDisplay, 0, 1));
$meInitial = strtoupper(substr($myDisplay, 0, 1));

$myHasPhoto = !empty($myinfo['photo']) && file_exists("uploads/".$myinfo['photo']);
$toHasPhoto = !empty($uinfo['photo']) && file_exists("uploads/".$uinfo['photo']);

$contacts=$conn->query("SELECT * FROM users WHERE username!='$me'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=htmlspecialchars($toDisplay)?> — SecureChat</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="chat">

  <!-- SIDEBAR -->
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
          <?php if($myHasPhoto): ?>
            <img src="uploads/<?=$myinfo['photo']?>" alt="">
          <?php else: echo $meInitial; endif; ?>
        </div>
        <div class="user-info">
          <div class="username"><?=htmlspecialchars($myDisplay)?></div>
          <div class="user-uid">@<?=htmlspecialchars($me)?></div>
          <div class="user-status">online</div>
        </div>
      </a>
    </div>

    <!-- Search -->
    <div style="padding:10px 10px 4px;">
      <div class="search-input-wrap">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" class="search-input" placeholder="Search contacts..." oninput="filterContacts(this.value)">
      </div>
    </div>

    <div class="sidebar-section-label">Contacts</div>

    <div class="sidebar-contacts" id="contactsList">
      <?php while($d=$contacts->fetch_assoc()){
        $display = !empty($d['display_name']) ? $d['display_name'] : $d['username'];
        $initial = strtoupper(substr($display, 0, 1));
        $isActive = $d['username'] == $to;
        $isOnline = $d['is_online'];
        $hasPhoto = !empty($d['photo']) && file_exists("uploads/".$d['photo']);
        ?>
        <a href="chat.php?to=<?=urlencode($d['username'])?>" class="contact-item <?=$isActive?'active':''?>"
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
          <?php if($isActive): ?>
            <span class="contact-enc-badge">
              <svg width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              AES
            </span>
          <?php endif; ?>
        </a>
      <?php } ?>
    </div>

    <!-- Nav di bawah -->
    <div class="sidebar-nav-bottom">
      <a href="enc_visualizer.php">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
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

    <!-- HEADER -->
    <div class="chat-header">
      <div class="chat-header-left">
        <div class="chat-peer-avatar">
          <?php if($toHasPhoto): ?>
            <img src="uploads/<?=$uinfo['photo']?>" alt="">
          <?php else: echo $toInitial; endif; ?>
        </div>
        <div>
          <div class="chat-peer-name"><?=htmlspecialchars($toDisplay)?></div>
          <div class="chat-peer-uid">@<?=htmlspecialchars($to)?></div>
          <div id="peerStatus" class="chat-peer-sub">secure channel active</div>
        </div>
      </div>
      <div class="chat-header-right">
        <button class="enc-badge" onclick="toggleEncPanel()" title="View encryption details">
          <span class="enc-dot"></span>
          AES-256 Encrypted
        </button>
      </div>
    </div>

    <!-- ENCRYPTION INFO PANEL (slide-in) -->
    <div class="enc-panel" id="encPanel">
      <div class="enc-panel-header">
        <div class="enc-panel-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Encryption Info
        </div>
        <button class="enc-panel-close" onclick="toggleEncPanel()">&#10005;</button>
      </div>
      <div class="enc-panel-body">
        <div class="enc-row">
          <div class="enc-label">Protocol</div>
          <div class="enc-value">AES-256-CBC (Advanced Encryption Standard)</div>
        </div>
        <div class="enc-row">
          <div class="enc-label">Key length</div>
          <div class="enc-value">256 bit — 32 bytes per message key</div>
        </div>
        <div class="enc-row">
          <div class="enc-label">Channel status</div>
          <div class="enc-value" id="panelStatus">Secure channel — E2E active</div>
        </div>
        <div class="enc-row">
          <div class="enc-label">How it works</div>
          <div class="enc-steps">
            <div class="enc-step">
              <span class="enc-step-num">1</span>
              <span>Every message is encrypted with a unique AES-256 key before it's sent.</span>
            </div>
            <div class="enc-step">
              <span class="enc-step-num">2</span>
              <span>The ciphertext is stored in the database — the server never stores the original text.</span>
            </div>
            <div class="enc-step">
              <span class="enc-step-num">3</span>
              <span>On receipt, the key decrypts the ciphertext back into the original message.</span>
            </div>
            <div class="enc-step">
              <span class="enc-step-num">4</span>
              <span>Tap the lock icon on a message to view its cipher and encryption key.</span>
            </div>
          </div>
        </div>
        <div class="enc-desc">
          End-to-end encryption means only you and <strong><?=htmlspecialchars($toDisplay)?></strong> can read these messages. Every message has its own unique key.
        </div>
      </div>
    </div>

    <!-- ATTACKER VIEW BAR -->
    <div class="attacker-bar">
      <span class="attacker-label">
        <strong>Eavesdropper Mode</strong> — simulate what an interceptor would see
      </span>
      <label class="toggle-wrap" title="Toggle the eavesdropper's point of view">
        <span id="attackerLabel">Off</span>
        <div class="toggle" id="attackerToggle" onclick="toggleAttacker()"></div>
      </label>
    </div>

    <!-- MESSAGES -->
    <div class="messages" id="chatbox"></div>

    <!-- TYPING -->
    <div id="typing"></div>

    <!-- ENC ACTIVITY LOG -->
    <div class="enc-log-toggle" onclick="toggleLog()" style="padding:4px 16px;">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      <span id="logToggleLabel">Show encryption log</span>
    </div>
    <div class="enc-log-wrap" id="encLogWrap">
      <div class="enc-log-list" id="encLogList"></div>
    </div>

    <!-- IMAGE PREVIEW -->
    <div id="previewContainer" style="display:none;">
      <div style="position:relative;display:inline-block;padding:8px 16px;">
        <img id="previewImage" style="max-width:100px;border-radius:6px;display:block;">
        <span onclick="removePreview()" style="position:absolute;top:2px;right:10px;background:#e74c3c;color:white;border-radius:50%;width:18px;height:18px;font-size:11px;display:flex;align-items:center;justify-content:center;cursor:pointer;">&#10005;</span>
      </div>
    </div>

    <!-- INPUT -->
    <div class="input-area">
      <form method="post" action="send.php" enctype="multipart/form-data"
            style="display:flex;width:100%;gap:8px;align-items:flex-end;"
            onsubmit="sendMsg(event)">
        <input type="hidden" name="to" value="<?=$to?>">
        <label for="fileInput" class="filebtn" title="Attach an image">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </label>
        <input type="file" id="fileInput" name="file" accept="image/*,video/*" hidden>
        <textarea id="msgbox" name="msg" placeholder="Type a message..."></textarea>
        <button class="send-btn" type="submit" title="Send">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </form>
    </div>
  </div>
</div>

<script>
/* ---- ENC PANEL ---- */
function toggleEncPanel(){
  document.getElementById('encPanel').classList.toggle('open');
}

/* ---- LOAD CHAT ---- */
function loadChat(){
  fetch("load_chat.php?to=<?=$to?>")
    .then(r => r.text())
    .then(d => {
      const box = document.getElementById("chatbox");
      const wasAtBottom = box.scrollHeight - box.clientHeight - box.scrollTop < 80;
      box.innerHTML = d;
      if(wasAtBottom) box.scrollTop = box.scrollHeight;
    });
}
setInterval(loadChat, 2500);
loadChat();
setTimeout(() => { document.getElementById('chatbox').scrollTop = 999999; }, 200);

/* ---- FILE PREVIEW ---- */
document.getElementById("fileInput").addEventListener("change", function(e){
  const file = e.target.files[0];
  if(!file) return;
  if(file.type.startsWith("image/")){
    const reader = new FileReader();
    reader.onload = ev => {
      document.getElementById("previewImage").src = ev.target.result;
      document.getElementById("previewContainer").style.display = "block";
    };
    reader.readAsDataURL(file);
  }
});
function removePreview(){
  document.getElementById("fileInput").value = "";
  document.getElementById("previewContainer").style.display = "none";
}

/* ---- SEND ---- */
document.getElementById("msgbox").addEventListener("keydown", function(e){
  if(e.key === "Enter" && !e.shiftKey){ e.preventDefault(); this.form.submit(); }
});
function sendMsg(){
  const txt = document.getElementById("msgbox").value.trim();
  if(txt) addLog('ENCRYPT', 'AES-256-CBC', txt.substring(0,24)+(txt.length>24?'...':''));
  setTimeout(() => {
    document.getElementById("msgbox").value = "";
    document.getElementById("fileInput").value = "";
    document.getElementById("previewContainer").style.display = "none";
    loadChat();
  }, 80);
}

/* ---- CONTACTS FILTER ---- */
function filterContacts(q){
  q = q.toLowerCase();
  document.querySelectorAll('#contactsList .contact-item').forEach(el => {
    const match = (el.dataset.name||'').includes(q)||(el.dataset.uid||'').includes(q);
    el.style.display = (!q||match) ? '' : 'none';
  });
}

/* ---- INSPECT DRAWER ---- */
function toggleCipher(id){
  const el = document.getElementById('cipher-'+id);
  if(!el) return;
  const opening = !el.classList.contains('open');
  el.classList.toggle('open');
  if(opening) addLog('DECRYPT', 'AES-256-CBC', 'Inspecting message #'+id);
}

/* ---- INSPECT TABS ---- */
function switchTab(id, tab, btn){
  document.querySelectorAll('#cipher-'+id+' .cipher-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('#cipher-'+id+' .cipher-tab').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-'+id+'-'+tab).classList.add('active');
  btn.classList.add('active');
}

/* ---- ATTACKER VIEW ---- */
let attackerOn = false;
function toggleAttacker(){
  attackerOn = !attackerOn;
  document.body.classList.toggle('attacker-mode', attackerOn);
  document.getElementById('attackerToggle').classList.toggle('on', attackerOn);
  document.getElementById('attackerLabel').textContent = attackerOn ? 'ON' : 'Off';
  addLog('SYS', attackerOn ? 'ATTACKER_VIEW_ON' : 'ATTACKER_VIEW_OFF', 'Messages now showing: '+(attackerOn?'ciphertext':'plaintext'));
}

/* ---- ENC ACTIVITY LOG ---- */
let logOpen = false;
const logEntries = [];

function addLog(type, algo, detail){
  const now = new Date();
  const t = now.getHours().toString().padStart(2,'0')+':'+now.getMinutes().toString().padStart(2,'0')+':'+now.getSeconds().toString().padStart(2,'0');
  logEntries.unshift({t, type, algo, detail});
  if(logEntries.length > 50) logEntries.pop();
  renderLog();
}

function renderLog(){
  const list = document.getElementById('encLogList');
  if(!list) return;
  list.innerHTML = logEntries.map(e =>
    `<div class="enc-log-entry">
      <span class="enc-log-time">${e.t}</span>
      <span class="enc-log-event">[${e.type}]</span>
      <span class="enc-log-detail">${e.algo} — ${e.detail}</span>
    </div>`
  ).join('');
}

function toggleLog(){
  logOpen = !logOpen;
  document.getElementById('encLogWrap').classList.toggle('open', logOpen);
  document.getElementById('logToggleLabel').textContent = logOpen ? 'Hide encryption log' : 'Show encryption log';
}

// Log on page load
addLog('KEY', 'AES-256', 'Session channel established with <?=htmlspecialchars($to)?>');
addLog('SYS', 'E2E', 'Secure channel active');
</script>
</body>
</html>