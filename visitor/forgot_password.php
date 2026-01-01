<?php
session_start();
require_once "../config/db.php";

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email = trim($_POST["email"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if (empty($errors)) {

        // check user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime("+15 minutes"));

            // delete old tokens
            $conn->query("DELETE FROM password_resets WHERE email='$email'");

            // insert new reset token
            $insert = $conn->prepare("
                INSERT INTO password_resets (email, token, expires_at)
                VALUES (?, ?, ?)
            ");
            $insert->bind_param("sss", $email, $token, $expires);
            $insert->execute();

            $reset_link = "http://localhost/hb_website/visitor/reset_password.php?token=$token";

            // ---- EMAIL (optional later) ----
            // abhi display karwa dete hain (testing mode)
            $success = "Password reset link: <br> <a class='text-blue-600' href='$reset_link'>$reset_link</a>";

        } else {
            $errors[] = "Email not found in our system.";
        }
        $stmt->close();
    }
}
?>

<?php include("header.php"); ?>

<div class="min-h-screen flex justify-center py-10">
  <form method="post" class="bg-white p-8 rounded shadow w-full max-w-md">

    <h2 class="text-2xl font-bold mb-5 text-center">
        Forgot Password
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

    <label>Email</label>
    <input type="email" name="email"
           class="w-full border p-2 mb-4 rounded"
           required>

    <button class="w-full bg-blue-600 text-white py-2 rounded">
        Send Reset Link
    </button>

  </form>
</div>

<?php include("footer.php"); ?>
