<?php
session_start();

include_once("../db.php");

// form variables
$email = "";
$remember = false;
$errors = [];

// remember me cookie check
if (isset($_COOKIE['remember_email'])) {
    $email = $_COOKIE['remember_email'];
    $remember = true;
}

// form submit
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    if (empty($errors)) {

        $stmt = $conn->prepare(
            "SELECT id, name, password FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {

                // session set
                session_regenerate_id(true);
                $_SESSION['user_id']   = $id;
                $_SESSION['user_name'] = $name;


                // remember me cookie
                if ($remember) {
                    setcookie(
                        "remember_email",
                        $email,
                        time() + (30 * 24 * 60 * 60),
                        "/",
                        "",
                        true,   // secure (HTTPS only)
                        true    // HttpOnly
                    );
                    
                } else {
                    setcookie("remember_email", "", time() - 3600, "/");
                }

                header("Location: ../user/dashboard.php");
                exit;
            } else {
                $errors[] = "Invalid email or password";
            }
        } else {
            $errors[] = "Invalid email or password";

        }

        $stmt->close();
    }
}
?>

<?php include("header.php"); ?>

<!-- LOGIN FORM -->
<div class="min-h-screen flex items-center justify-center py-10">
    <form method="post" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100">

        <h2 class="text-3xl font-bold mb-6 text-center">
            Login
        </h2>

        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Email -->
        <div class="mb-4 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100">
            <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium">Email</label>
            <input type="email" name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required
                class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100"
            >
        </div>

        <!-- Password -->
        <div class="relative mb-4">
            <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium">Password</label>
            <input type="password" name="password" id="password" required
                class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100"
            >
            <button type="button" onclick="togglePassword()" 
              class="text-center absolute top-7 text-gray-500 hover:bg-gray-400 rounded-full py-1 px-2 inset-y-0 right-3 text-lg"> 👁️
            </button>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center mb-4">
            <input type="checkbox" name="remember" id="remember"
                <?php if ($remember) echo "checked"; ?>
                class="mr-2"
            >
            <label for="remember" class="text-gray-500">Remember Me</label>
        </div>

        <!-- Forgot -->
        <div class="text-right mb-6">
            <a href="forgot_password.php" class="text-blue-500 text-sm hover:underline">
                Forgot Password?
            </a>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 transition font-semibold">
            Login
        </button>

        <p class="mt-4 text-center text-gray-500">
            Don't have an account?
            <a href="register.php" class="text-blue-500 hover:underline">
                Register
            </a>
        </p>

    </form>
</div>

<?php include("footer.php"); ?>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    const type = pass.type === "password" ? "text" : "password";
    pass.type = type;
}
</script>
