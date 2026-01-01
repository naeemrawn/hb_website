<?php
// Include auth.php to start session, check login, and connect DB
include "auth.php";

// Get user ID from session
$user_id = $_SESSION['user_id'] ?? 0;

if ($user_id <= 0) {
    die("Invalid user session. Please login again.");
}

// Prepare SQL safely
$sql = "
    SELECT 
        name, email, dob, cnic, phone, city, education, occupation, 
        religion, mother_tongue, created_at, profile_pic
    FROM users
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query failed: " . $conn->error);
}

// Bind parameter and execute
$stmt->bind_param("i", $user_id);
$stmt->execute();

// Get result
$result = $stmt->get_result();

// Check if user exists
if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Optional: Fill missing columns if table doesn't have them
    $default_keys = ['religion'=>'', 'mother_tongue'=>'', 'profile_pic'=>'', 'created_at'=>''];
    foreach ($default_keys as $key => $val) {
        if (!isset($user[$key])) {
            $user[$key] = $val;
        }
    }
} else {
    // Default values if user not found
    $user = [
        "name" => "Unknown",
        "email" => "Unknown",
        "dob" => "",
        "cnic" => "",
        "phone" => "",
        "city" => "",
        "education" => "",
        "occupation" => "",
        "religion" => "",
        "mother_tongue" => "",
        "created_at" => "",
        "profile_pic" => ""
    ];
}

$stmt->close();
?>

<section class="min-h-screen bg-gray-100 dark:bg-gray-900 flex items-center justify-center py-12 px-4">
    <div class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 rounded-2xl shadow-2xl w-full max-w-2xl p-8 md:p-12 transition-colors duration-300">

        <!-- Profile Header -->
        <div class="flex flex-col md:flex-row items-center md:items-start mb-8">
            <div class="flex-shrink-0 mb-6 md:mb-0 md:mr-8">
                <img src="<?php echo !empty($user['profile_pic']) ? '../uploads/'.$user['profile_pic'] : '../images/default_user.png'; ?>" 
                    alt="Profile Picture" 
                    class="w-32 h-32 md:w-36 md:h-36 rounded-full border-4 border-indigo-500 object-cover shadow-lg transition-transform transform hover:scale-105"
                >

            </div>
            <div class="text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-2"><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="text-gray-500 dark:text-gray-300 text-sm md:text-base">Member since: <?php echo !empty($user['created_at']) ? date("F j, Y", strtotime($user['created_at'])) : "N/A"; ?></p>
            </div>
        </div>

        <!-- Profile Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm md:text-base">
            <div><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
            <div><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></div>
            <div><strong>Date of Birth:</strong> <?php echo !empty($user['dob']) ? date("F j, Y", strtotime($user['dob'])) : "N/A"; ?></div>
            <div><strong>CNIC:</strong> <?php echo htmlspecialchars($user['cnic']); ?></div>
            <div><strong>City:</strong> <?php echo htmlspecialchars($user['city']); ?></div>
            <div><strong>Education:</strong> <?php echo htmlspecialchars($user['education']); ?></div>
            <div><strong>Occupation:</strong> <?php echo htmlspecialchars($user['occupation']); ?></div>
            <div><strong>Religion:</strong> <?php echo htmlspecialchars($user['religion']); ?></div>
            <div><strong>Mother Tongue:</strong> <?php echo htmlspecialchars($user['mother_tongue']); ?></div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row justify-between gap-4">
            <a href="../user/dashboard.php" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg text-center transition-all">Back</a>
            <a href="edit_profile.php" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-center transition-all">Edit Profile</a>
            <a href="../visitor/logout.php" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-3 rounded-lg text-center transition-all">Logout</a>
        </div>

    </div>
</section>

<?php include("user_footer.php"); ?>

<!-- Optional Tailwind Animations -->
<style>
img:hover {
    transition: transform 0.3s ease-in-out;
}
</style>
