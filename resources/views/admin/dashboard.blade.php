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
  <div class="relative overflow-x-hidden p-6 flex sm:justify-center sm:items-center justify-start items-start min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
    <div class="max-w-6xl mx-auto w-full">
      <header class="flex justify-between items-center bg-red-600/20 text-red-500 rounded-full px-6 py-4 border border-red-500 dark:bg-gradient-to-bl from-red-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-red-500/20">
        <h3 class="text-lg font-semibold">Admin Dashboard</h3>
        <a href="/admin/logout" class="cursor-pointer bg-white/20 hover:bg-white/30 text-white font-semibold py-2 px-4 rounded-full w-fit dark:bg-gradient-to-bl from-white/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-white/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-white">
          Logout
        </a>
      </header>
      <div class="mt-12">
        <div class="flex md:flex-row flex-col gap-6">
          <div class="flex flex-col gap-y-4">
            <div class="flex flex-col items-center justify-center scale-100 w-full p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-red-500">
              <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Antrian Saat Ini</h2>
              <p class="mt-4 text-gray-500 dark:text-gray-400 text-6xl leading-relaxed current font-extrabold" id="current">
                -
              </p>
            </div>
            @if(session('success'))
            <div class="flex items-center justify-between">
              <div class="alert bg-green-600/20 text-green-500 text-center font-bold py-2 px-4 rounded-xl w-full dark:bg-gradient-to-bl from-green-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-green-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-green-500">{{ session('success') }}</div>
            </div>
            @endif
            <div class="flex items-center justify-between">
              <form method="POST" action="/admin/clear"
                onsubmit="return confirm('Yakin ingin mengosongkan semua antrian?')">
                @csrf
                <button class="cursor-pointer bg-red-600/20 hover:bg-red-800/40 border border-red-500/50 text-red-500 font-bold py-1 px-2 rounded-xl w-full dark:bg-gradient-to-bl from-red-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-red-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-red-500">
                  Kosongkan Antrian
                </button>
              </form>
              <div class="controls flex items-center gap-2">
                <form method="POST" action="/admin/prev">
                  @csrf
                  <button
                    class="prev flex gap-2 cursor-pointer bg-sky-600/20 hover:bg-sky-800/40 border border-sky-500/50 text-sky-500 font-bold py-1 px-2 rounded-xl w-full dark:bg-gradient-to-bl from-sky-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-sky-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-sky-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left-icon lucide-chevron-left -ml-1">
                      <path d="m15 18-6-6 6-6" />
                    </svg>
                    Prev
                  </button>
                </form>
                <form method="POST" action="/admin/next">
                  @csrf
                  <button
                    class="next flex gap-2 cursor-pointer bg-sky-600/20 hover:bg-sky-800/40 border border-sky-500/50 text-sky-500 font-bold py-1 px-2 rounded-xl w-full dark:bg-gradient-to-bl from-sky-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-sky-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-sky-500">
                    Next
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right-icon lucide-chevron-right -mr-1">
                      <path d="m9 18 6-6-6-6" />
                    </svg>
                  </button>
                </form>
              </div>
            </div>
          </div>
          <div class="flex flex-col items-center justify-center scale-100 p-6 bg-white w-full dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-red-500">
            <h4 class="text-xl font-semibold text-gray-900 dark:text-white">Daftar Antrian</h2>
              <div class="overflow-x-auto w-full mt-4">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                  <thead class="">
                    <tr>
                      <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                      <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nomor Antrian</th>
                      <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    </tr>
                  </thead>
                  <tbody id="list" class="text-sm text-gray-500 capitalize"></tbody>
                </table>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    function loadAntrian() {
      fetch('/api/antrian')
        .then(res => res.json())
        .then(data => {
          // Nomor saat ini
          document.getElementById('current').innerText =
            data.current ? data.current.nomor_antrian : '-';

          let html = '';

          data.list.forEach((a, i) => {
            // tentukan warna berdasarkan status
            let colorClass = '';
            let fontClass = '';

            if (a.status === 'dipanggil') {
              colorClass = 'text-green-600';
              fontClass = 'font-bold';
            } else if (a.status === 'menunggu') {
              colorClass = 'text-yellow-600';
            }

            html += `
            <tr>
              <td class="px-2 py-1">${i + 1}</td>
              <td class="px-2 py-1 ${colorClass} ${fontClass}">
                ${a.nomor_antrian}
              </td>
              <td class="px-2 py-1 ${colorClass} ${fontClass}">
                ${a.status}
              </td>
            </tr>
          `;
          });

          document.getElementById('list').innerHTML = html;
        });
    }

    // realtime polling
    setInterval(loadAntrian, 2000);
    loadAntrian();
  </script>
</body>

</html>