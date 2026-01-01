<?php
include "auth.php";


$flash = "";

// ---------- FORM SUBMIT ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $hall_name   = trim($_POST["hall_name"]);
    $city        = trim($_POST["city"]);
    $capacity    = intval($_POST["capacity"]);
    $price       = intval($_POST["price"]);
    $contact     = trim($_POST["contact"]);
    $description = trim($_POST["description"]);

    if ($hall_name && $city && $capacity > 0) {

        $stmt = $conn->prepare("
            INSERT INTO halls (hall_name, city, capacity, price, contact, description)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        // ssiiss = string, string, integer, integer, string, string
        $stmt->bind_param(
            "ssiiss",
            $hall_name,
            $city,
            $capacity,
            $price,
            $contact,
            $description
        );

        if ($stmt->execute()) {
            $flash = "Your hall has been added successfully and will be visible after review.";
        } else {
            $flash = "Something went wrong — please try again.";
        }

        $stmt->close();
    } else {
        $flash = "Please fill all required fields.";
    }
}
?>

<!-- HERO -->
<!-- HERO -->
<section class="bg-gradient-to-br from-gray-50 to-gray-200 border-b dark:from-gray-800 dark:to-gray-900">
  <div class="max-w-6xl mx-auto px-6 py-12">
    <p class="text-sm uppercase tracking-wide text-indigo-600 font-semibold dark:text-indigo-400">Add Hall</p>

    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 dark:text-gray-100">
      Add Your Marriage Hall to Our Platform
    </h1>

    <p class="text-gray-600 mt-3 max-w-2xl dark:text-gray-300">
      Showcase your venue to thousands of visitors. Complete the form below — our team will review and publish your listing to help more people discover your hall.
    </p>

    <div class="mt-6 flex gap-3 text-sm text-gray-600 dark:text-gray-300">
      <span class="px-3 py-1 bg-white rounded-full shadow-sm dark:bg-gray-700 dark:text-gray-200">Easy setup</span>
      <span class="px-3 py-1 bg-white rounded-full shadow-sm dark:bg-gray-700 dark:text-gray-200">Free listing</span>
      <span class="px-3 py-1 bg-white rounded-full shadow-sm dark:bg-gray-700 dark:text-gray-200">More visibility</span>
    </div>
  </div>
</section>

<!-- MAIN -->
<section class="max-w-5xl mx-auto px-6 py-10">

  <?php if ($flash) : ?>
    <div class="mb-6 rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-800 px-5 py-4 font-medium dark:border-indigo-700 dark:bg-indigo-900 dark:text-indigo-200">
      <?= htmlspecialchars($flash) ?>
    </div>
  <?php endif; ?>

  <div class="grid md:grid-cols-3 gap-8">
    
    <div class="md:col-span-2">
      <div class="bg-white rounded-2xl shadow-sm border p-6 dark:bg-gray-800 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 dark:text-gray-100">Hall Information</h2>

        <form method="POST" class="space-y-5">
          <div>
            <label class="font-medium text-gray-700 dark:text-gray-200">Hall Name *</label>
            <input type="text" name="hall_name"
              class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
              placeholder="e.g., Royal Palace Banquet" required>
          </div>

          <div>
            <label class="font-medium text-gray-700 dark:text-gray-200">City *</label>
            <input type="text" name="city"
              class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
              placeholder="e.g., Lahore" required>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="font-medium text-gray-700 dark:text-gray-200">Capacity *</label>
              <input type="number" name="capacity"
                class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
                placeholder="e.g., 500" required>
            </div>

            <div>
              <label class="font-medium text-gray-700 dark:text-gray-200">Price (Approx)</label>
              <input type="number" name="price"
                class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
                placeholder="e.g., 120000">
            </div>
          </div>

          <div>
            <label class="font-medium text-gray-700 dark:text-gray-200">Contact Number</label>
            <input type="text" name="contact"
              class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
              placeholder="03xxxxxxxxx">
          </div>

          <div>
            <label class="font-medium text-gray-700 dark:text-gray-200">Short Description</label>
            <textarea name="description" rows="4"
              class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
              placeholder="Write a short description about your hall…"></textarea>
          </div>

          <button
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-7 py-2.5 rounded-lg font-semibold shadow dark:bg-indigo-500 dark:hover:bg-indigo-600">
            Submit Hall
          </button>

        </form>
      </div>
    </div>

    <div>
      <div class="bg-gray-50 border rounded-2xl p-6 dark:bg-gray-800 dark:border-gray-700">
        <h3 class="font-semibold text-gray-800 mb-2 dark:text-gray-100">Why list your hall?</h3>
        <ul class="space-y-2 text-gray-600 text-sm dark:text-gray-300">
          <li>• Get more bookings</li>
          <li>• Reach verified users</li>
          <li>• Free and easy management</li>
        </ul>

        <div class="mt-6 text-sm text-gray-500 dark:text-gray-400">
          Your listing will be reviewed to ensure quality and authenticity.
        </div>
      </div>
    </div>

  </div>
</section>


<?php include "user_footer.php"; ?>
