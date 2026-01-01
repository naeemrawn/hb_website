<?php
include("header.php");
require_once "../db.php";

$name = $email = $gender = $marital_status = $salary = $about = "";
$errors = [];
$success = "";
$profile_pic = "default.png";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $gender = $_POST['gender'] ?? "";
    $marital_status = $_POST['marital_status'] ?? "";
    $salary = (float) $_POST['salary'];
    $about  = trim($_POST['about']);

    // VALIDATION
    if ($name === "") $errors[] = "Name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

    if (!in_array($gender, ["Male","Female","Other"])) $errors[] = "Select a valid gender";
    if (!in_array($marital_status, ["Single","Divorced","Widower"])) $errors[] = "Select valid marital status";

    if ($salary <= 0) $errors[] = "Enter valid salary";
    if (strlen($about) > 500) $errors[] = "About must be under 500 characters";

    // CHECK UNIQUE EMAIL
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) $errors[] = "Email already registered";
        $check->close();
    }

    // PROFILE IMAGE (optional)
    if (!empty($_FILES['profile_pic']['name'])) {

        $dir = "../uploads/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png","gif"];

        if (!in_array($ext, $allowed)) {
            $errors[] = "Profile picture must be JPG, PNG or GIF";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Profile must be under 2MB";
        } else {
            $profile_pic = time() . ".$ext";
            move_uploaded_file($_FILES['profile_pic']['tmp_name'], $dir.$profile_pic);
        }
    }

    // SAVE USER
    if (empty($errors)) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO users
            (name,email,password,gender,marital_status,salary,about,profile_pic)
            VALUES (?,?,?,?,?,?,?,?)
        ");

        $stmt->bind_param(
            "sssssdss",
            $name, $email, $hashed, $gender,
            $marital_status, $salary, $about, $profile_pic
        );

        if ($stmt->execute()) {

            $success = "🎉 Registration successful! You can login now.";
            // clear fields AFTER success
            $name = $email = $gender = $marital_status = $salary = $about = "";

            // auto redirect after 2 seconds
            echo "<script>
            setTimeout(function(){
            window.location.href = 'login.php';
            }, 2000);
            </script>";

        } else {
            $errors[] = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}

$conn->close();
?>


<?php if(!empty($errors)): ?>
    <div class="bg-red-100 border border-red-300 text-red-700 p-3 mb-4 rounded">
        <?php foreach($errors as $e): ?>
            <p>⚠️ <?php echo $e; ?></p>
        <?php endforeach; ?>
    </div>

<?php elseif(!empty($success)): ?>

    <div class="bg-green-100 border border-green-300 text-green-700 p-3 mb-4 rounded">
        <?php echo $success; ?>
    </div>
<?php endif; ?>





<!-- Registration Form -->
<div class="min-h-screen flex items-center justify-center py-10 transition-theme transition-colors">
  <form method="post" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 p-8 rounded-lg shadow-lg w-full max-w-lg">
    <h2 class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 text-3xl font-bold mb-6 text-center text-gray-800">Signup Form</h2>

    <!-- Name -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium ">Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" maxlength="100" required
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Email -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium ">Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" maxlength="100" required
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Password -->
    <div class="relative mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium ">Password</label>
      <input type="password" name="password" maxlength="255" id="password" required
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
      <button type="button" onclick="togglePassword()" 
        class="text-center absolute top-7 text-gray-500 hover:bg-gray-400 rounded-full py-1 px-2 inset-y-0 right-3 text-lg"> 👁️
      </button>
    </div>

    <!-- Gender -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-2 font-medium ">Gender</label>
      <div class="flex gap-4">
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer hover:bg-blue-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked"; ?> class="mr-2 w-5 h-5 text-blue-500">
          Male
        </label>
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer  hover:bg-pink-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked"; ?> class="mr-2 w-5 h-5 text-pink-500">
          Female
        </label>
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer  hover:bg-yellow-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="gender" value="Other" <?php if($gender=="Other") echo "checked"; ?> class="mr-2 w-5 h-5 text-yellow-500">
          Other
        </label>
      </div>
    </div>

    <!-- Marital Status -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-2 font-medium">Marital Status</label>
      <div class="flex gap-4">
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer  hover:bg-green-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="marital_status" value="Single" <?php if($marital_status=="Single") echo "checked"; ?> class="mr-2 w-5 h-5 text-green-500">
          Single
        </label>
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer hover:bg-orange-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="marital_status" value="Divorced" <?php if($marital_status=="Divorced") echo "checked"; ?> class="mr-2 w-5 h-5 text-orange-500">
          Divorced
        </label>
        <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 flex items-center cursor-pointer hover:bg-purple-100 px-4 py-2 rounded-lg transition">
          <input type="radio" name="marital_status" value="Widower" <?php if($marital_status=="Widower") echo "checked"; ?> class="mr-2 w-5 h-5 text-purple-500">
          Widower
        </label>
      </div>
    </div>

    <!-- Salary -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium">Salary</label>
      <input type="number" name="salary" value="<?php echo htmlspecialchars($salary); ?>" step="0.01" min="0" max="99999999.99" required
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- About -->
    <div class="mb-4">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium">About</label>
      <textarea name="about" maxlength="500"
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($about); ?></textarea>
    </div>

    <!-- Profile Picture -->
    <div class="mb-6">
      <label class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 block mb-1 font-medium">Profile Picture</label>
      <input type="file" name="profile_pic" accept="image/*"
        class="text-gray-800 w-full border border-gray-600 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <button type="submit" class="text-gray-800 w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition font-semibold">Register</button>

    <p class="mt-4 text-center text-gray-500">Already have an account? 
      <a href="login.php" class="text-blue-500 hover:underline">Login here</a>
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

