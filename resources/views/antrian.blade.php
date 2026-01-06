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
    <div class="max-w-6xl mx-auto w-full">
      <div class="flex justify-center mt-6">
        <h1 class="text-red-500 font-bold text-4xl">ANTRIAN ONLINE</h1>
      </div>
      <div class="mt-10">
        <div class="flex lg:flex-row flex-col gap-6">
          <div class="flex flex-col gap-4 w-full">
            <div class="flex flex-col items-center justify-center scale-100 w-full p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-red-500">
              <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Antrian Saat Ini</h2>
              <p class="mt-4 text-gray-500 dark:text-gray-400 text-6xl font-extrabold leading-relaxed current" id="current">
                -
              </p>
            </div>
            @if(session('success'))
            <div class="alert bg-green-600/20 text-green-500 text-center font-bold py-2 px-4 rounded-xl w-full dark:bg-gradient-to-bl from-green-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-green-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-green-500">{{ session('success') }}</div>
            @endif
            <form method="POST" action="/antrian/ambil">
              @csrf
              <button class="cursor-pointer bg-sky-600/20 hover:bg-sky-800/40 border border-sky-500 text-sky-500 font-bold py-2 px-4 rounded-xl w-full dark:bg-gradient-to-bl from-sky-600/20 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 shadow-2xl shadow-sky-500/20 dark:shadow-none focus:outline focus:outline-1 focus:outline-sky-500">
                Ambil Nomor Antrian
              </button>
            </form>
          </div>
          <div class="flex flex-col items-center justify-center scale-100 w-full p-6 bg-white dark:bg-gray-800/50 dark:bg-gradient-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-xl shadow-2xl shadow-gray-500/20 dark:shadow-none flex focus:outline focus:outline-2 focus:outline-red-500">
            <h4 class="text-xl font-semibold text-gray-900 dark:text-white">Daftar Antrian</h2>
              <!-- <ul id="list" class="w-full mt-4 text-gray-500 dark:text-gray-400 text-base leading-relaxed"></ul> -->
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

      <div class="flex justify-between mt-16 px-0">
        <div class="text-sm text-gray-500 dark:text-gray-400">
          Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
        </div>
        <div class="text-sm text-gray-500 dark:text-gray-400">
          Muhammad Rahim
        </div>
      </div>
    </div>
  </div>

  <script>
    async function loadAntrian() {
      const res = await fetch('/api/antrian');
      const data = await res.json();

      document.getElementById('current').innerText =
        data.current ? data.current.nomor_antrian : '-';

      const tbody = document.getElementById('list');
      tbody.innerHTML = '';

      data.list.forEach((a, index) => {
        const tr = document.createElement('tr');
        // tr.classList.add('hover:bg-gray-100', 'dark:hover:bg-gray-700');

        // No
        const tdNo = document.createElement('td');
        tdNo.classList.add('px-2', 'py-1');
        tdNo.innerText = index + 1;

        // Nomor Antrian
        const tdNomor = document.createElement('td');
        tdNomor.classList.add('px-2', 'py-1');
        tdNomor.innerText = a.nomor_antrian;

        // Status
        const tdStatus = document.createElement('td');
        tdStatus.classList.add('px-2', 'py-1');
        tdStatus.innerText = a.status;

        if (a.status === 'dipanggil') {
          tdStatus.classList.add('font-bold', 'text-green-600');
          tdNomor.classList.add('font-bold', 'text-green-600');
        }

        if (a.status === 'menunggu') {
          tdStatus.classList.add('text-yellow-600');
          tdNomor.classList.add('text-yellow-600');
        }

        tr.appendChild(tdNo);
        tr.appendChild(tdNomor);
        tr.appendChild(tdStatus);

        tbody.appendChild(tr);
      });
    }

    // realtime polling
    setInterval(loadAntrian, 2000);
    loadAntrian();
  </script>
</body>

</html>