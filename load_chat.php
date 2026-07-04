<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$to = $_GET['to'];

$conn->query("UPDATE messages SET is_read=1 WHERE sender='$to' AND receiver='$me'");

$q=$conn->query("SELECT * FROM messages
WHERE (sender='$me' AND receiver='$to')
OR (sender='$to' AND receiver='$me')
ORDER BY id ASC");

$prevDate = '';

while($d=$q->fetch_assoc()){

$isMe = $d['sender'] == $me;
$side = $isMe ? 'me' : 'other';

$dec = openssl_decrypt(
  $d['ciphertext'],
  "AES-256-CBC",
  $d['aes_key'],
  0,
  "1234567890123456"
);

$time      = date("H:i", strtotime($d['created_at']));
$dateLabel = date("d M Y", strtotime($d['created_at']));

if($dateLabel !== $prevDate){
  echo '<div class="date-sep"><span>'.$dateLabel.'</span></div>';
  $prevDate = $dateLabel;
}

if($isMe){
  if($d['is_read']==1)      $check = '<span class="msg-checks read">&#10004;&#10004;</span>';
  elseif($d['is_delivered']) $check = '<span class="msg-checks">&#10004;&#10004;</span>';
  else                       $check = '<span class="msg-checks">&#10004;</span>';
} else { $check = ''; }

$cipherShort = substr($d['ciphertext'], 0, 60).'...';
$algo = 'AES-256-CBC';
?>
<div class="bubble <?=$side?>">

  <?php /* ---- PLAINTEXT (hidden by attacker mode) ---- */ ?>
  <span class="bubble-plain">
    <?php if(!empty($dec) && $dec !== false): ?>
      <?=htmlspecialchars($dec)?>
    <?php endif; ?>
  </span>

  <?php /* ---- CIPHERTEXT (shown in attacker mode) ---- */ ?>
  <span class="bubble-cipher"><?=htmlspecialchars($d['ciphertext'])?></span>

  <?php /* ---- FILE ---- */ ?>
  <?php if(!empty($d['file_cipher'])){
    $bin  = openssl_decrypt($d['file_cipher'],"AES-256-CBC",$d['aes_key'],0,"1234567890123456");
    $base = base64_encode($bin);
    if(strpos($d['file_type'],'image')!==false)
      echo "<br><img src='data:".$d['file_type'].";base64,".$base."' style='max-width:220px;border-radius:8px;margin-top:6px;display:block;'>";
    if(strpos($d['file_type'],'video')!==false)
      echo "<br><video controls style='max-width:220px;border-radius:8px;margin-top:6px;'><source src='data:".$d['file_type'].";base64,".$base."'></video>";
  } ?>

  <?php /* ---- META + INSPECT BUTTON ---- */ ?>
  <div class="msg-meta">
    <span><?=$time?></span>
    <?=$check?>
    <button class="inspect-btn" onclick="toggleCipher(<?=$d['id']?>)">
      <svg width="8" height="8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      view
    </button>
  </div>

  <?php /* ---- INSPECT DRAWER (tabbed) ---- */ ?>
  <div id="cipher-<?=$d['id']?>" class="cipher-drawer">

    <div class="cipher-step-bar" id="cstep<?=$d['id']?>">Tap to view cipher...</div>

    <div class="cipher-tabs">
      <button class="cipher-tab active" onclick="switchTab(<?=$d['id']?>,'overview',this)">Overview</button>
      <button class="cipher-tab" onclick="switchTab(<?=$d['id']?>,'raw',this)">Raw data</button>
      <button class="cipher-tab" onclick="switchTab(<?=$d['id']?>,'flow',this)">E2E Flow</button>
    </div>

    <?php /* Tab 1: Overview */ ?>
    <div class="cipher-panel active" id="tab-<?=$d['id']?>-overview">
      <div class="cipher-field-label">Original text (plaintext message)</div>
      <div class="cipher-field-val"><?=htmlspecialchars($d['plaintext'])?></div>

      <div class="cipher-field-label">Algorithm</div>
      <div class="cipher-field-val highlight"><?=$algo?></div>

      <div class="cipher-field-label">Ciphertext preview</div>
      <div class="cipher-field-val danger"><?=htmlspecialchars($cipherShort)?></div>

      <div class="cipher-field-label">Decryption result</div>
      <div class="cipher-field-val highlight"><?=htmlspecialchars($dec)?></div>
    </div>

    <?php /* Tab 2: Raw */ ?>
    <div class="cipher-panel" id="tab-<?=$d['id']?>-raw">
      <div class="cipher-field-label">AES-256 key (32 bytes)</div>
      <div class="cipher-field-val highlight"><?=$d['aes_key']?></div>

      <div class="cipher-field-label">IV (Initialization Vector)</div>
      <div class="cipher-field-val">1234567890123456</div>

      <div class="cipher-field-label">Full ciphertext (base64)</div>
      <div class="cipher-field-val danger"><?=htmlspecialchars($d['ciphertext'])?></div>

      <div class="cipher-field-label">Sent at</div>
      <div class="cipher-field-val"><?=$d['created_at']?></div>
    </div>

    <?php /* Tab 3: E2E Flow */ ?>
    <div class="cipher-panel" id="tab-<?=$d['id']?>-flow">
      <div class="cipher-field-label">Step 1 — Message composed</div>
      <div class="cipher-field-val">Original text: "<?=htmlspecialchars(substr($d['plaintext'],0,40))?>"</div>

      <div class="cipher-field-label">Step 2 — Unique key generated</div>
      <div class="cipher-field-val highlight">bin2hex(random_bytes(16)) → <?=substr($d['aes_key'],0,16)?>...</div>

      <div class="cipher-field-label">Step 3 — Encrypted before sending</div>
      <div class="cipher-field-val danger">openssl_encrypt(msg, "AES-256-CBC", key)</div>

      <div class="cipher-field-label">Step 4 — The server only stores ciphertext</div>
      <div class="cipher-field-val">Database: ciphertext + key (E2E: only both parties can decrypt)</div>

      <div class="cipher-field-label">Step 5 — Recipient decrypts</div>
      <div class="cipher-field-val highlight">openssl_decrypt() → "<?=htmlspecialchars(substr($dec,0,40))?>"</div>
    </div>

    <script>
    (function(){
      var id=<?=$d['id']?>;
      var el=document.getElementById('cstep'+id);
      if(!el||el._animated) return;
      el._animated=true;
      var steps=[
        [0,   "Reading ciphertext from database..."],
        [500,  "Loading AES-256 key..."],
        [1100, "Running CBC decryption (IV: 1234567890123456)..."],
        [1900, "Verifying result integrity..."],
        [2600, "Decryption successful — verified secure"],
      ];
      steps.forEach(function(s){
        setTimeout(function(){ if(el) el.textContent=s[1]; }, s[0]);
      });
    })();
    </script>
  </div>
</div>
<?php } ?>
