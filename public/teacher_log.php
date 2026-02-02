<?php
$classes = [
  "Grade 6", "Grade 7", "Grade 8", "Grade 9", "Grade 10"
];
$subjects = [
  "Mathematics", "Science", "English", "History"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TeachLog - Teacher Log</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="bg-white shadow-sm">
    <div class="mx-auto max-w-5xl px-4 py-4 flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Teacher Log</p>
        <h1 class="text-xl font-bold">Record today’s lesson</h1>
      </div>
      <a href="index.php" class="text-sm font-semibold text-indigo-600">← Back to overview</a>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 py-8">
    <form class="space-y-6 rounded-3xl bg-white p-6 shadow">
      <div class="grid gap-4 md:grid-cols-2">
        <label class="space-y-2 text-sm font-semibold">
          Class
          <select class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
            <?php foreach ($classes as $class) : ?>
              <option><?php echo htmlspecialchars($class); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="space-y-2 text-sm font-semibold">
          Subject
          <select class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
            <?php foreach ($subjects as $subject) : ?>
              <option><?php echo htmlspecialchars($subject); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="space-y-2 text-sm font-semibold">
          Chapter/Topic
          <input type="text" placeholder="e.g. Chapter 5: Fractions" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
        </label>
        <label class="space-y-2 text-sm font-semibold">
          Date
          <input type="date" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
        </label>
      </div>

      <label class="space-y-2 text-sm font-semibold">
        Activity
        <textarea rows="3" placeholder="Describe any activity done in class" class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm"></textarea>
      </label>

      <label class="space-y-2 text-sm font-semibold">
        Remarks / Reflection
        <textarea rows="3" placeholder="Observations, homework, follow-up" class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-sm"></textarea>
      </label>

      <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <p class="text-xs text-slate-500">Logs are visible to admins instantly after saving.</p>
        <button type="button" class="rounded-full bg-indigo-600 px-5 py-2 text-sm font-semibold text-white">Save log</button>
      </div>
    </form>

    <section class="mt-8">
      <h2 class="text-lg font-semibold">Your recent logs</h2>
      <div class="mt-4 space-y-4">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <div class="flex items-center justify-between">
            <p class="font-semibold">Grade 9 - English</p>
            <span class="text-xs text-slate-500">9 Sep 2024</span>
          </div>
          <p class="text-sm text-slate-600">Chapter 4: Poetry analysis. Activity: Group recitation.</p>
          <p class="mt-2 text-xs font-semibold text-indigo-600">Remarks: Students responded positively.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <div class="flex items-center justify-between">
            <p class="font-semibold">Grade 7 - Mathematics</p>
            <span class="text-xs text-slate-500">8 Sep 2024</span>
          </div>
          <p class="text-sm text-slate-600">Chapter 2: Algebra basics. Activity: Whiteboard drills.</p>
          <p class="mt-2 text-xs font-semibold text-indigo-600">Remarks: Need more practice on simplification.</p>
        </article>
      </div>
    </section>
  </main>
</body>
</html>
