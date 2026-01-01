<?php
session_start();
require_once "../config/db.php";

$errors = [];
$success = "";
$token = $_GET['token'] ?? "";

// Token must exist
if (!$token) {
    $errors[] = "Invalid password reset link.";
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {

        // get reset data
        $stmt = $conn->prepare("
            SELECT email, expires_at 
            FROM password_resets 
            WHERE token=? LIMIT 1
        ");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $stmt->bind_result($email, $expires_at);
            $stmt->fetch();

            // token expired?
            if (strtotime($expires_at) < time()) {
                $errors[] = "Reset link expired. Request again.";
            } else {

                // update password
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $update = $conn->prepare("
                    UPDATE users SET password=? WHERE email=?
                ");
                $update->bind_param("ss", $hashed, $email);
                $update->execute();

                // delete token
                $conn->query("DELETE FROM password_resets WHERE email='$email'");

                $success = "Password reset successfully. Redirecting to login...";

                echo "<script>
                        setTimeout(function(){
                            window.location.href = 'login.php';
                        }, 2000);
                      </script>";
            }

        } else {
            $errors[] = "Invalid reset token.";
        }

        $stmt->close();
    }
}
?>

<?php include("header.php"); ?>

<div class="min-h-screen flex justify-center py-10">
  <form method="post" class="bg-white p-8 rounded shadow w-full max-w-md">

    <h2 class="text-2xl font-bold mb-5 text-center">
        Reset Password
    </h2>

    <?php if(!empty($errors)): ?>
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php elseif(!empty($success)): ?>
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

    <label>New Password</label>
    <input type="password" name="password"
           class="w-full border p-2 mb-3 rounded" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm"
           class="w-full border p-2 mb-4 rounded" required>

    <button class="bg-blue-600 text-white w-full py-2 rounded">
        Update Password
    </button>

  </form>
</div>

<?php include("footer.php"); ?>
