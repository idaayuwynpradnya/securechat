<?php
include 'koneksi.php';
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$me = $_SESSION['user'];

if(isset($_POST['save'])){
  $display = $conn->real_escape_string(trim($_POST['display_name']));
  if($display === '') $display = $me;
  $conn->query("UPDATE users SET display_name='$display' WHERE username='$me'");

  $flashError = null;
  $photoUpdated = false;

  if(isset($_FILES['photo']) && $_FILES['photo']['name'] !== ""){
    $err = $_FILES['photo']['error'];

    if($err === UPLOAD_ERR_OK){
      if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0755, true);

      $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
      $allowed = ['jpg','jpeg','png','gif','webp'];

      if(!in_array($ext, $allowed)){
        $flashError = "The .$ext format is not supported. Use JPG, PNG, GIF, or WEBP.";
      } elseif($_FILES['photo']['size'] > 5*1024*1024){
        $flashError = "File is too large (maximum 5MB).";
      } elseif(!is_dir(__DIR__.'/uploads') && !is_writable(__DIR__)){
        $flashError = "The 'uploads' folder could not be created. Check the project folder permissions.";
      } else {
        $safeUser = preg_replace('/[^a-zA-Z0-9_-]/', '', $me);
        $newname  = time()."_".$safeUser.".".$ext;

        if(move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__."/uploads/".$newname)){
          $conn->query("UPDATE users SET photo='$newname' WHERE username='$me'");
          $photoUpdated = true;
        } else {
          $flashError = "Failed to save the photo to the uploads folder. Check that the 'uploads' folder on the server is writable.";
        }
      }
    } else {
      $errMessages = [
        UPLOAD_ERR_INI_SIZE   => "The file exceeds the upload size limit on the server (upload_max_filesize in php.ini).",
        UPLOAD_ERR_FORM_SIZE  => "The file exceeds the upload size limit set by the form.",
        UPLOAD_ERR_PARTIAL    => "The file was only partially uploaded. Please try again.",
        UPLOAD_ERR_NO_TMP_DIR => "The server's temporary folder could not be found.",
        UPLOAD_ERR_CANT_WRITE => "Failed to write the temporary file to the server disk.",
        UPLOAD_ERR_EXTENSION  => "The upload was stopped by a PHP extension on the server.",
      ];
      $flashError = $errMessages[$err] ?? "Photo upload failed (error code: $err).";
    }
  }

  $_SESSION['settings_error']   = $flashError;
  $_SESSION['settings_success'] = $flashError
      ? null
      : ($photoUpdated ? "Profile and photo updated successfully." : "Profile updated successfully.");

  header("Location: settings.php");
  exit;
}

// ambil pesan flash dari redirect sebelumnya
$flashError   = $_SESSION['settings_error']   ?? null;
$flashSuccess = $_SESSION['settings_success'] ?? null;
unset($_SESSION['settings_error'], $_SESSION['settings_success']);

$user = $conn->query("SELECT * FROM users WHERE username='$me'")->fetch_assoc();
$display = !empty($user['display_name']) ? $user['display_name'] : $me;

// Build avatar src (dengan cache-buster biar foto baru langsung kelihatan)
if(!empty($user['photo']) && file_exists(__DIR__."/uploads/".$user['photo'])){
  $avatarSrc = "uploads/".$user['photo']."?v=".time();
} else {
  $avatarSrc = "https://ui-avatars.com/api/?name=".urlencode(substr($display,0,1))."&background=1f6fb2&color=ffffff&length=1&size=128";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Settings — SecureChat</title>
<link rel="stylesheet" href="style.css">
<style>
.avatar-upload-wrap {
  position: relative;
  width: 96px;
  height: 96px;
  margin: 0 auto 6px;
  cursor: pointer;
}
.avatar-upload-wrap img {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--bg-left);
  box-shadow: 0 0 0 3px var(--accent-hot), 0 10px 26px rgba(15,61,99,0.22);
  display: block;
  transition: transform 0.2s;
}
.avatar-upload-wrap:hover img { transform: scale(1.03); }
.avatar-overlay {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: rgba(15,50,82,0.68);
  backdrop-filter: blur(2px);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.2s;
}
.avatar-upload-wrap:hover .avatar-overlay { opacity: 1; }
.avatar-overlay span {
  font-size: 11px;
  color: white;
  font-weight: 600;
  letter-spacing: 0.03em;
}
.flash-msg {
  margin-bottom: 16px;
  padding: 11px 14px;
  border-radius: var(--r-md);
  font-size: 13px;
  line-height: 1.5;
}
.flash-msg.error {
  background: rgba(231,76,60,0.08);
  border: 1px solid rgba(231,76,60,0.3);
  color: #ff9c8f;
}
.flash-msg.success {
  background: var(--enc-dim);
  border: 1px solid var(--enc-mid);
  color: var(--enc);
}
</style>
</head>
<body>
<div class="center">
  <div class="settings-wrap">
    <a href="dashboard.php" class="back-link">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
      Back to chat
    </a>

    <div class="login-brand">
      <div class="logo-wrap">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      </div>
      <span class="logo-name">Profile Settings</span>
      <span class="logo-tagline">Update your identity</span>
    </div>

    <div class="card" style="margin:0 auto;">

      <?php if($flashError): ?>
        <div class="flash-msg error">⚠ <?=htmlspecialchars($flashError)?></div>
      <?php endif; ?>
      <?php if($flashSuccess): ?>
        <div class="flash-msg success">✓ <?=htmlspecialchars($flashSuccess)?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">

        <!-- Avatar — click to change photo -->
        <div class="settings-avatar-ring" style="margin-bottom:4px;">
          <div class="avatar-upload-wrap" onclick="document.getElementById('photoInput').click()">
            <img id="avatarPreview" src="<?=htmlspecialchars($avatarSrc)?>" alt="Avatar">
            <div class="avatar-overlay"><span>Change photo</span></div>
          </div>
        </div>
        <p style="text-align:center;font-size:11px;color:var(--text-3);margin-bottom:20px;font-family:var(--mono);">@<?=htmlspecialchars($me)?></p>

        <input type="file" name="photo" accept="image/*" id="photoInput" hidden>

        <div class="form-row">
          <label>Display name</label>
          <input type="text" name="display_name" value="<?=htmlspecialchars($display)?>" placeholder="The name others will see">
        </div>

        <button name="save" type="submit">Save Changes</button>
      </form>
    </div>
  </div>
</div>
<script>
document.getElementById('photoInput').addEventListener('change', function(e){
  const file = e.target.files[0];
  if(!file) return;
  const reader = new FileReader();
  reader.onload = ev => document.getElementById('avatarPreview').src = ev.target.result;
  reader.readAsDataURL(file);
});
</script>
</body>
</html>
