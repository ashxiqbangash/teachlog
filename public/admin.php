<?php
$teachers = [
  ["name" => "Ms. Sharma", "email" => "sharma@school.edu", "subjects" => "Science"],
  ["name" => "Mr. Khan", "email" => "khan@school.edu", "subjects" => "Mathematics"],
  ["name" => "Ms. Patel", "email" => "patel@school.edu", "subjects" => "English"],
];
$logs = [
  [
    "teacher" => "Ms. Sharma",
    "class" => "Grade 8",
    "subject" => "Science",
    "chapter" => "Chapter 6: Photosynthesis",
    "activity" => "Leaf starch test",
    "remarks" => "Strong engagement",
    "date" => "10 Sep 2024",
  ],
  [
    "teacher" => "Mr. Khan",
    "class" => "Grade 10",
    "subject" => "Mathematics",
    "chapter" => "Chapter 3: Quadratic equations",
    "activity" => "Peer problem-solving",
    "remarks" => "Needs practice",
    "date" => "10 Sep 2024",
  ],
  [
    "teacher" => "Ms. Patel",
    "class" => "Grade 7",
    "subject" => "English",
    "chapter" => "Chapter 2: Story writing",
    "activity" => "Creative writing prompt",
    "remarks" => "Excellent participation",
    "date" => "9 Sep 2024",
  ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TeachLog - Admin Console</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="bg-white shadow-sm">
    <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Admin Console</p>
        <h1 class="text-xl font-bold">Manage teachers & review logs</h1>
      </div>
      <a href="index.php" class="text-sm font-semibold text-indigo-600">← Back to overview</a>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">
    <section class="rounded-3xl bg-white p-6 shadow">
      <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="text-lg font-semibold">Teacher directory</h2>
          <p class="text-sm text-slate-600">Add new teachers and manage assignments.</p>
        </div>
        <button class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Add teacher</button>
      </div>
      <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
          <thead class="bg-slate-50 text-left">
            <tr>
              <th class="px-4 py-3 font-semibold">Teacher</th>
              <th class="px-4 py-3 font-semibold">Email</th>
              <th class="px-4 py-3 font-semibold">Subjects</th>
              <th class="px-4 py-3 font-semibold">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 bg-white">
            <?php foreach ($teachers as $teacher) : ?>
              <tr>
                <td class="px-4 py-3 font-semibold"><?php echo htmlspecialchars($teacher["name"]); ?></td>
                <td class="px-4 py-3 text-slate-600"><?php echo htmlspecialchars($teacher["email"]); ?></td>
                <td class="px-4 py-3 text-slate-600"><?php echo htmlspecialchars($teacher["subjects"]); ?></td>
                <td class="px-4 py-3"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">Active</span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="rounded-3xl bg-white p-6 shadow">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <h2 class="text-lg font-semibold">Teacher logs</h2>
          <p class="text-sm text-slate-600">Search, filter, and sort by class, subject, teacher, or date range.</p>
        </div>
        <div class="flex flex-wrap gap-3">
          <input type="search" placeholder="Search by keyword" class="w-full rounded-full border border-slate-200 px-4 py-2 text-sm md:w-64" />
          <select class="rounded-full border border-slate-200 px-4 py-2 text-sm">
            <option>All classes</option>
            <option>Grade 6</option>
            <option>Grade 7</option>
            <option>Grade 8</option>
            <option>Grade 9</option>
            <option>Grade 10</option>
          </select>
          <select class="rounded-full border border-slate-200 px-4 py-2 text-sm">
            <option>All subjects</option>
            <option>Mathematics</option>
            <option>Science</option>
            <option>English</option>
            <option>History</option>
          </select>
        </div>
      </div>

      <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <?php foreach ($logs as $log) : ?>
          <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between">
              <p class="font-semibold"><?php echo htmlspecialchars($log["class"]); ?> - <?php echo htmlspecialchars($log["subject"]); ?></p>
              <span class="text-xs text-slate-500"><?php echo htmlspecialchars($log["date"]); ?></span>
            </div>
            <p class="mt-2 text-sm text-slate-600"><?php echo htmlspecialchars($log["chapter"]); ?></p>
            <div class="mt-2 text-sm text-slate-600">
              <p><span class="font-semibold text-slate-700">Activity:</span> <?php echo htmlspecialchars($log["activity"]); ?></p>
              <p><span class="font-semibold text-slate-700">Remarks:</span> <?php echo htmlspecialchars($log["remarks"]); ?></p>
            </div>
            <p class="mt-3 text-xs font-semibold text-indigo-600">Teacher: <?php echo htmlspecialchars($log["teacher"]); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>
</body>
</html>
