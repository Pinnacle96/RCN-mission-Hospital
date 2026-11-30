<?php
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/csrf.php';
require_once __DIR__ . '/../includes/constants.php';

if (current_user()) {
  header('Location: ' . url('admin/dashboard.php'));
  exit;
}

$notice = '';
$error = '';
$resetComplete = false;
$email = (string)($_SESSION['password_reset_email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf_token'] ?? '')) {
    $error = 'Invalid request. Refresh the page and try again.';
  } elseif (($_POST['action'] ?? '') === 'request') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Enter a valid email address.';
    } else {
      $_SESSION['password_reset_email'] = $email;
      try {
        $pdo = db();
        $emailHash = hash('sha256', $email);
        $ipHash = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $pdo->beginTransaction();

        $limit = $pdo->prepare('SELECT COUNT(*) FROM password_reset_otps WHERE ip_hash = ? AND created_at >= (NOW() - INTERVAL 15 MINUTE)');
        $limit->execute([$ipHash]);
        $ipRequests = (int)$limit->fetchColumn();
        $limit = $pdo->prepare('SELECT COUNT(*) FROM password_reset_otps WHERE email_hash = ? AND created_at >= (NOW() - INTERVAL 15 MINUTE)');
        $limit->execute([$emailHash]);
        $emailRequests = (int)$limit->fetchColumn();

        if ($ipRequests < 10 && $emailRequests < 3) {
          $userStmt = $pdo->prepare("SELECT id, email FROM users WHERE email = ? AND status = 'active' LIMIT 1");
          $userStmt->execute([$email]);
          $user = $userStmt->fetch();
          $otp = $user ? str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT) : null;

          if ($user) {
            $invalidate = $pdo->prepare('UPDATE password_reset_otps SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
            $invalidate->execute([(int)$user['id']]);
          }

          $insert = $pdo->prepare('INSERT INTO password_reset_otps (user_id, email_hash, ip_hash, otp_hash, expires_at) VALUES (?, ?, ?, ?, ?)');
          $insert->execute([
            $user ? (int)$user['id'] : null,
            $emailHash,
            $ipHash,
            $otp ? password_hash($otp, PASSWORD_DEFAULT) : null,
            $otp ? date('Y-m-d H:i:s', time() + 600) : null,
          ]);

          if ($user && $otp) {
            $subject = APP_NAME . ' password reset code';
            $body = '<p>Use this one-time code to reset your admin password:</p>'
              . '<p style="font-size:28px;font-weight:bold;letter-spacing:6px">' . esc_html($otp) . '</p>'
              . '<p>This code expires in 10 minutes and can only be used once. If you did not request a reset, you can ignore this email.</p>';
            $queue = $pdo->prepare('INSERT INTO email_queue (type, recipient, subject, body, meta) VALUES (?, ?, ?, ?, ?)');
            $queue->execute(['password_reset', $user['email'], $subject, $body, json_encode(['purpose' => 'password_reset'])]);
          }
        }

        $pdo->commit();
        $notice = 'If an active account uses that email, a reset code will arrive shortly. Check your inbox and spam folder.';
      } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        error_log('Password reset request failed: ' . $e->getMessage());
        $notice = 'If an active account uses that email, a reset code will arrive shortly. Check your inbox and spam folder.';
      }
    }
  } elseif (($_POST['action'] ?? '') === 'reset') {
    $email = strtolower(trim((string)($_SESSION['password_reset_email'] ?? '')));
    $otp = trim((string)($_POST['otp'] ?? ''));
    $password = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Start by requesting a reset code.';
    } elseif (!preg_match('/^\d{6}$/D', $otp)) {
      $error = 'The code is invalid or expired. Request a new code and try again.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
      $error = 'Choose a password between 8 and 72 characters.';
    } elseif (!hash_equals($password, $confirm)) {
      $error = 'The passwords do not match.';
    } else {
      try {
        $pdo = db();
        $pdo->beginTransaction();
        $emailHash = hash('sha256', $email);
        $stmt = $pdo->prepare("SELECT r.id, r.user_id, r.otp_hash, r.attempts, r.expires_at FROM password_reset_otps r JOIN users u ON u.id = r.user_id WHERE r.email_hash = ? AND r.used_at IS NULL AND u.status = 'active' ORDER BY r.id DESC LIMIT 1 FOR UPDATE");
        $stmt->execute([$emailHash]);
        $challenge = $stmt->fetch();

        $valid = $challenge
          && $challenge['otp_hash']
          && (int)$challenge['attempts'] < 5
          && strtotime((string)$challenge['expires_at']) >= time()
          && password_verify($otp, $challenge['otp_hash']);

        if (!$valid) {
          if ($challenge && (int)$challenge['attempts'] < 5) {
            $failed = $pdo->prepare('UPDATE password_reset_otps SET attempts = attempts + 1 WHERE id = ?');
            $failed->execute([(int)$challenge['id']]);
          }
          $pdo->commit();
          $error = 'The code is invalid or expired. Request a new code and try again.';
        } else {
          $passwordHash = password_hash_secure($password);
          $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
          $update->execute([$passwordHash, (int)$challenge['user_id']]);
          $used = $pdo->prepare('UPDATE password_reset_otps SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL');
          $used->execute([(int)$challenge['user_id']]);
          $pdo->commit();
          unset($_SESSION['password_reset_email']);
          $email = '';
          $resetComplete = true;
        }
      } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        error_log('Password reset verification failed: ' . $e->getMessage());
        $error = 'Unable to reset the password right now. Please try again.';
      }
    }
  } else {
    $error = 'Invalid request.';
  }
}

$hero_enable = false;
include __DIR__ . '/../includes/header.php';
?>

<main class="min-h-[70vh] bg-gradient-to-br from-slate-50 via-white to-blue-50 px-4 py-16">
  <section class="mx-auto max-w-lg rounded-2xl border border-slate-200 bg-white p-8 shadow-xl">
    <h1 class="text-3xl font-bold text-slate-900">Reset your password</h1>
    <p class="mt-2 text-slate-600">We’ll email a one-time code to verify the account before you can choose a new password.</p>

    <?php if ($notice): ?>
      <div class="mt-6 rounded-lg bg-blue-50 p-4 text-sm text-blue-900" role="status"><?php echo esc_html($notice); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="mt-6 rounded-lg bg-red-50 p-4 text-sm text-red-800" role="alert"><?php echo esc_html($error); ?></div>
    <?php endif; ?>
    <?php if ($resetComplete): ?>
      <div class="mt-6 rounded-lg bg-green-50 p-4 text-sm text-green-900" role="status">Your password has been reset.</div>
      <a href="<?php echo url('admin/login.php'); ?>" class="mt-6 inline-flex rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Return to sign in</a>
    <?php else: ?>
      <form method="post" class="mt-6 space-y-4">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="action" value="request">
        <div>
          <label for="resetEmail" class="mb-1 block text-sm font-medium text-slate-700">Account email</label>
          <input id="resetEmail" name="email" type="email" required autocomplete="email" value="<?php echo esc_attr($email); ?>" class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        </div>
        <button type="submit" class="w-full rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Email me a reset code</button>
      </form>

      <?php if ($email !== ''): ?>
        <div class="my-6 border-t border-slate-200"></div>
        <form method="post" class="space-y-4">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="action" value="reset">
          <div>
            <label for="resetOtp" class="mb-1 block text-sm font-medium text-slate-700">Six-digit email code</label>
            <input id="resetOtp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required class="w-full rounded-lg border border-slate-300 px-4 py-3 tracking-[0.3em] focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
          </div>
          <div>
            <label for="newPassword" class="mb-1 block text-sm font-medium text-slate-700">New password</label>
            <input id="newPassword" name="new_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
          </div>
          <div>
            <label for="confirmPassword" class="mb-1 block text-sm font-medium text-slate-700">Confirm new password</label>
            <input id="confirmPassword" name="confirm_password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
          </div>
          <button type="submit" class="w-full rounded-lg bg-emerald-700 px-5 py-3 font-semibold text-white hover:bg-emerald-800">Verify code and reset password</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>

    <p class="mt-6 text-center text-sm"><a href="<?php echo url('admin/login.php'); ?>" class="text-blue-700 hover:underline">Back to sign in</a></p>
  </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
