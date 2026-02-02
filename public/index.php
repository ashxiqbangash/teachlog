<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TeachLog - Teacher Daily Logs</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="bg-white shadow-sm">
    <div class="mx-auto max-w-6xl px-4 py-5 flex items-center justify-between">
      <div>
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-600">TeachLog</p>
        <h1 class="text-2xl font-bold">Daily Teaching Logbook</h1>
      </div>
      <div class="flex gap-2">
        <a href="teacher_log.php" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Teacher Log</a>
        <a href="admin.php" class="rounded-full border border-indigo-600 px-4 py-2 text-sm font-semibold text-indigo-600">Admin Console</a>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-10">
    <section class="grid gap-6 lg:grid-cols-2">
      <div class="rounded-3xl bg-white p-6 shadow">
        <h2 class="text-xl font-semibold">Built for schools and academies</h2>
        <p class="mt-3 text-slate-600">Teachers can capture what they taught, to which class, subject, and chapter, plus activities and remarks. Admins manage staff and review submissions with search, sort, and filters.</p>
        <div class="mt-6 space-y-3">
          <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">📘</div>
            <div>
              <p class="font-semibold">Teacher-first logging</p>
              <p class="text-sm text-slate-600">Capture each session with subject, chapter, activity, and reflection.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">🔍</div>
            <div>
              <p class="font-semibold">Admin oversight</p>
              <p class="text-sm text-slate-600">Filter by teacher, class, and date range with quick search.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-amber-600">📱</div>
            <div>
              <p class="font-semibold">Mobile-first experience</p>
              <p class="text-sm text-slate-600">Clean, responsive UI that works on any device.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="rounded-3xl bg-white p-6 shadow">
        <h2 class="text-xl font-semibold">Today at a glance</h2>
        <p class="mt-2 text-sm text-slate-600">Latest entries submitted by teachers.</p>
        <div class="mt-6 space-y-4">
          <div class="rounded-2xl border border-slate-200 p-4">
            <div class="flex items-center justify-between">
              <p class="font-semibold">Grade 8 - Science</p>
              <span class="text-xs text-slate-500">10 Sep 2024</span>
            </div>
            <p class="text-sm text-slate-600">Chapter 6: Photosynthesis. Activity: Leaf starch test. Remarks: Strong engagement.</p>
            <p class="mt-2 text-xs font-semibold text-indigo-600">By: Ms. Sharma</p>
          </div>
          <div class="rounded-2xl border border-slate-200 p-4">
            <div class="flex items-center justify-between">
              <p class="font-semibold">Grade 10 - Mathematics</p>
              <span class="text-xs text-slate-500">10 Sep 2024</span>
            </div>
            <p class="text-sm text-slate-600">Chapter 3: Quadratic equations. Activity: Peer problem-solving. Remarks: Needs practice.</p>
            <p class="mt-2 text-xs font-semibold text-indigo-600">By: Mr. Khan</p>
          </div>
        </div>
      </div>
    </section>

    <section class="mt-10 grid gap-6 lg:grid-cols-3">
      <div class="rounded-3xl bg-white p-6 shadow">
        <h3 class="text-lg font-semibold">Teacher daily log</h3>
        <p class="mt-2 text-sm text-slate-600">Fast entry form with presets for class, subject, and chapter.</p>
        <a href="teacher_log.php" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600">Create a log →</a>
      </div>
      <div class="rounded-3xl bg-white p-6 shadow">
        <h3 class="text-lg font-semibold">Admin controls</h3>
        <p class="mt-2 text-sm text-slate-600">Manage teachers and review logs with filters.</p>
        <a href="admin.php" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600">Open admin view →</a>
      </div>
      <div class="rounded-3xl bg-white p-6 shadow">
        <h3 class="text-lg font-semibold">Reliable database design</h3>
        <p class="mt-2 text-sm text-slate-600">Normalized tables with indexed search for fast reporting.</p>
        <a href="../schema.sql" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600">View SQL schema →</a>
      </div>
    </section>
  </main>
</body>
</html>
