<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
  <style>
    html,
    body {
      font-family: 'Onest', sans-serif;
      margin: 0;
      padding: 0;
    }

    .bg-dots-darker {
      background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E")
    }

    .dark\:bg-dots-lighter {
      background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")
    }
  </style>
</head>

<body class="antialiased">
  <div class="relative overflow-x-hidden p-6 flex justify-center items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
    <div class="max-w-lg mx-auto w-full">
      <div class="gap-y-6 flex flex-col items-center justify-center scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-red-500">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Sign In to Dashboard</h2>
        @if(session('error'))
        <div class="error bg-red-600/20 text-red-500 text-center font-bold py-2 px-4 rounded-xl w-full dark:bg-gradient-to-bl from-red-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-red-500/20 dark:shadow-none">
          {{ session('error') }}
        </div>
        @endif
        <form method="POST" action="/admin/login" class="w-full space-y-4">
          @csrf
          <div class="flex flex-col">
            <label class="block uppercase tracking-wide text-gray-900 dark:text-gray-400 text-xs font-bold mb-2">
              Email
            </label>
            <input
              class="appearance-none block w-full bg-gray-800 text-gray-100 border border-gray-500 rounded-xl py-3 px-4 mb-3 leading-tight dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-gray-500"
              type="email"
              name="email"
              placeholder="Email"
              required>
          </div>
          <div class="flex flex-col">
            <label class="block uppercase tracking-wide text-gray-900 dark:text-gray-400 text-xs font-bold mb-2">
              Password
            </label>
            <input
              class="appearance-none w-full bg-gray-800 text-gray-100 border border-gray-500 rounded-xl py-3 px-4 mb-3 leading-tight dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-gray-500"
              type="password"
              name="password"
              placeholder="••••••••••"
              required>
          </div>
          <button
            type="submit"
            class="cursor-pointer bg-sky-600/20 hover:bg-sky-800/40 border border-sky-500 text-sky-500 font-bold py-2 px-4 rounded-xl w-full dark:bg-gradient-to-bl from-sky-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-sky-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-sky-500">
            Login
          </button>
        </form>
        <div class="w-full text-gray-900 dark:text-gray-400">
          <p class="text-sm">Data Login:</p>
          <ul class="text-xs list-disc ml-6">
            <li>email: admin@admin.com</li>
            <li>password: admin123</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>

</html>