<?php
include "auth.php";

// Tip data (you can later move this to DB if you want)
$tips = [
    1 => [
        "title" => "How to Choose the Perfect Hall",
        "intro" => "Selecting the right hall sets the tone for your entire event. Here’s how to choose wisely.",
        "points" => [
            "Estimate the guest count before visiting any hall.",
            "Always check parking, washrooms, AC, and backup power.",
            "Ask about hidden charges (decor, cleaning, taxes, extra hours).",
            "Visit during an event if possible to see the real setup.",
            "Never pay full advance — always keep something pending."
        ],
        "note" => "Pro tip: Take photos during your visit so you can compare halls later."
    ],

    2 => [
        "title" => "Smart Budget Planning for Events",
        "intro" => "A clear budget saves stress and arguments. Follow this simple breakdown to plan like a pro.",
        "points" => [
            "Create a list of MUST-HAVE vs NICE-TO-HAVE items.",
            "Allocate budget percentages (Hall 35%, Food 40%, Decor 15%, Other 10%).",
            "Keep an emergency 10% reserve — something always pops up.",
            "Avoid paying cash without receipts — keep everything recorded.",
            "Compare at least 3 vendors before finalizing."
        ],
        "note" => "Remember: cheapest is NOT always best — choose value, not price."
    ],

    3 => [
        "title" => "Finding the Right Life Partner",
        "intro" => "Compatibility matters more than looks or status. Focus on long-term qualities.",
        "points" => [
            "Discuss goals: career, children, lifestyle, living arrangement.",
            "Observe behavior — how they treat waiters, parents, friends.",
            "Talk about financial responsibility honestly.",
            "Involve trusted elders — but ensure your voice matters.",
            "Never rush — it’s better to wait than regret."
        ],
        "note" => "Trust and respect are the foundation of every successful marriage."
    ]
];

// Get ID from URL
$id = $_GET['id'] ?? null;

// Validate
if (!$id || !isset($tips[$id])) {
    echo '<div class="max-w-4xl mx-auto px-6 py-16 text-center">
            <h2 class="text-2xl font-bold mb-3">Tip Not Found</h2>
            <p class="mb-6">The tip you are looking for does not exist.</p>
            <a href="tips_guides.php" class="text-indigo-600 font-semibold hover:underline">Back to Tips</a>
          </div>';
    include("user_footer.php");
    exit;
}

$tip = $tips[$id];
?>

<section class="max-w-4xl mx-auto px-6 py-12">
    <a href="tips_guides.php" class="inline-block mb-6 text-indigo-600 dark:text-indigo-400 hover:underline">
        ← Back to Tips
    </a>

    <h1 class="text-3xl md:text-4xl font-bold mb-4">
        <?= htmlspecialchars($tip['title']) ?>
    </h1>

    <p class="text-gray-700 dark:text-gray-300 mb-6">
        <?= htmlspecialchars($tip['intro']) ?>
    </p>

    <div class="space-y-4">
        <?php foreach ($tip['points'] as $point): ?>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow flex gap-3">
                <span class="text-green-600 text-xl">✔</span>
                <p class="text-gray-700 dark:text-gray-300">
                    <?= htmlspecialchars($point) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-8 bg-indigo-50 dark:bg-gray-900 p-5 rounded-2xl border">
        <strong class="block mb-2 text-indigo-700 dark:text-indigo-300">Note:</strong>
        <p class="text-gray-700 dark:text-gray-300">
            <?= htmlspecialchars($tip['note']) ?>
        </p>
    </div>
</section>

<?php include("user_footer.php"); ?>
