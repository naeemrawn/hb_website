<?php
include "auth.php";

$user_id = $_SESSION['user_id'];
$errors = [];
$success = "";

// fetch current profile
$stmt = $conn->prepare("
    SELECT name, email, dob, cnic, phone, city, education, occupation, religion, mother_tongue, profile_pic 
    FROM users WHERE id = ? LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// handle form submit
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $cnic = trim($_POST['cnic']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $education = trim($_POST['education']);
    $occupation = trim($_POST['occupation']);
    $religion = trim($_POST['religion']);
    $mother_tongue = trim($_POST['mother_tongue']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($name === "") $errors[] = "Name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";

    if (!empty($new_password)) {
        if (strlen($new_password) < 6) $errors[] = "Password must be at least 6 characters";
        if ($new_password !== $confirm_password) $errors[] = "Passwords do not match";
    }

    // handle profile picture upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $tmp = $_FILES['profile_pic']['tmp_name'];

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, PNG, GIF files are allowed for profile picture";
        } else {
            $newFileName = "uploads/profile_" . $user_id . "." . $ext;
            if (!move_uploaded_file($tmp, "../" . $newFileName)) {
                $errors[] = "Failed to upload profile picture";
            }
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            UPDATE users SET name=?, email=?, dob=?, cnic=?, phone=?, city=?, education=?, occupation=?, religion=?, mother_tongue=?
            WHERE id=?
        ");
        $stmt->bind_param("ssssssssssi", $name, $email, $dob, $cnic, $phone, $city, $education, $occupation, $religion, $mother_tongue, $user_id);
        $stmt->execute();
        $stmt->close();

        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $hashed, $user_id);
            $stmt->execute();
            $stmt->close();
        }

        if (isset($newFileName)) {
            $stmt = $conn->prepare("UPDATE users SET profile_pic=? WHERE id=?");
            $stmt->bind_param("si", $newFileName, $user_id);
            $stmt->execute();
            $stmt->close();
            $user['profile_pic'] = $newFileName;
        }

        $_SESSION['user_name'] = $name;
        $success = "Profile updated successfully";

        $user['name'] = $name;
        $user['email'] = $email;
        $user['dob'] = $dob;
        $user['cnic'] = $cnic;
        $user['phone'] = $phone;
        $user['city'] = $city;
        $user['education'] = $education;
        $user['occupation'] = $occupation;
        $user['religion'] = $religion;
        $user['mother_tongue'] = $mother_tongue;
    }
}
?>

<div class="min-h-screen flex items-center justify-center py-10">
<form method="post" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 p-8 rounded-lg shadow-lg w-full max-w-lg">
    <h2 class="text-3xl font-bold mb-6 text-center">Edit Profile</h2>

    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <?php foreach ($errors as $e) echo "<p>".htmlspecialchars($e)."</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- Current Profile Picture -->
    <div class="flex justify-center mb-4">
        <img src="<?php echo !empty($user['profile_pic']) ? '../'.$user['profile_pic'] : '../images/default_user.png'; ?>" 
             class="w-24 h-24 rounded-full border-4 border-indigo-600 object-cover">
    </div>

    <!-- Upload New Picture -->
    <div class="mb-4">
        <label class="block mb-1 font-medium">Change Profile Picture</label>
        <input type="file" name="profile_pic" accept="image/*" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Name & Email -->
    <div class="mb-4">
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="dark:bg-gray-700 dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
    </div>
    <div class="mb-4">
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Additional Fields -->
    <div class="grid md:grid-cols-2 gap-4 mb-4">
        <div><label class="block mb-1 font-medium">Date of Birth</label><input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">CNIC</label><input type="text" name="cnic" value="<?php echo htmlspecialchars($user['cnic']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">Phone</label><input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">City</label><input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">Education</label><input type="text" name="education" value="<?php echo htmlspecialchars($user['education']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">Occupation</label><input type="text" name="occupation" value="<?php echo htmlspecialchars($user['occupation']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">Religion</label><input type="text" name="religion" value="<?php echo htmlspecialchars($user['religion']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
        <div><label class="block mb-1 font-medium">Mother Tongue</label><input type="text" name="mother_tongue" value="<?php echo htmlspecialchars($user['mother_tongue']); ?>" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500"></div>
    </div>

    <!-- Password -->
    <div class="relative mb-4">
        <label class="block mb-1 font-medium">New Password</label>
        <input type="password" name="new_password" id="password" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
        <button type="button" onclick="togglePassword()" class="absolute top-7 right-3 text-gray-500 hover:bg-gray-400 rounded-full py-1 px-2 inset-y-0">👁️</button>
    </div>

    <div class="relative mb-6">
        <label class="block mb-1 font-medium">Confirm New Password</label>
        <input type="password" name="confirm_password" id="confirm_password" class="dark:bg-gray-700 w-full border p-2 rounded focus:ring-2 focus:ring-blue-500">
        <button type="button" onclick="togglePassword()" class="absolute top-7 right-3 text-gray-500 hover:bg-gray-400 rounded-full py-1 px-2 inset-y-0">👁️</button>
    </div>

    <div class="flex justify-between">
        <a href="profile.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Changes</button>
    </div>
</form>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    const conf = document.getElementById("confirm_password");
    const type = pass.type === "password" ? "text" : "password";
    pass.type = type;
    conf.type = type;
}
</script>

<?php include("user_footer.php"); ?>
