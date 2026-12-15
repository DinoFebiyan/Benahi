<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name', 'Benahi') }} - Solusi Servis Terpercaya</title>
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Instrument Sans', 'system-ui'],
          },
        },
      },
    }
  </script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen flex flex-col">

  <!-- Header -->
  <header class="container mx-auto max-w-screen-lg px-6 py-6">
    <div class="flex items-center justify-between">
      <!-- Logo -->
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo_nama.png') }}" alt="Logo Benahi" class="h-10 object-contain" />
      </div>

      <!-- Login / Register / Dashboard -->
      @if (Route::has('login'))
        <nav class="flex items-center gap-4">
          @auth
            <a href="{{ url('/dashboard') }}" 
              class="px-5 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
              Dashboard
            </a>
          @else
            <a href="{{ route('login') }}" class="px-5 py-2 border border-blue-600 text-blue-600 rounded-md text-sm font-medium hover:bg-blue-50">
                Masuk
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" 
                class="px-5 py-2 bg-orange-500 text-white rounded-md text-sm font-medium hover:bg-orange-600">
                Buat Akun
              </a>
            @endif
          @endauth
        </nav>
      @endif
    </div>
  </header>

  <!-- Hero -->
  <section class="container mx-auto max-w-screen-lg px-6 py-10 flex flex-col lg:flex-row items-center gap-10">
    <div class="flex-1 space-y-4">
      <h1 class="text-4xl lg:text-5xl font-bold tracking-tight text-blue-900 leading-tight">Servis Laptop, Motor, dan Elektronik Lebih Mudah</h1>
      <p class="text-base text-gray-600">Pesan teknisi terpercaya kapan saja, langsung dari rumah Anda dengan garansi kualitas dan transparansi biaya.</p>
      <div class="flex gap-4 pt-2">
        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 shadow">Pesan Sekarang</a>
        <a href="#tentang" class="border border-gray-300 px-6 py-3 rounded-md font-medium hover:bg-gray-100">Pelajari Lebih Lanjut</a>
      </div>
    </div>
    <div class="flex-1 flex justify-center">
      <img src="{{ asset('images/hero.jpg') }}" alt="Foto hero" class="w-[360px] h-[240px] rounded-lg object-cover shadow-md border-2 border-orange-200" />
    </div>
  </section>

  <!-- Highlight layanan -->
  <section id="layanan" class="bg-gradient-to-r from-blue-50 to-orange-50 py-10">
    <div class="container mx-auto max-w-screen-lg px-6">
      <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-orange-500 flex flex-col lg:flex-row items-center justify-between gap-6">
        <div>
          <h2 class="text-2xl font-bold text-blue-900">Semua Servis dalam Satu Platform</h2>
          <p class="text-sm text-gray-600 mt-1">Laptop, Motor, AC, Mesin Cuci – Kami Benahi Semua dengan Profesional</p>
        </div>
        <div class="flex gap-4">
          <a href="#teknisi" class="px-5 py-3 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700">Kenali Teknisi</a>
          <a href="#Langkah-langkah" class="px-5 py-3 border border-orange-500 text-orange-600 rounded-md font-medium hover:bg-orange-50">Langkah-langkah</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Langkah-langkah -->
  <section id="Langkah-langkah" class="container mx-auto max-w-screen-lg px-6 py-12">
    <h2 class="text-3xl font-bold mb-10 text-center text-blue-900">
      Cara Menggunakan Aplikasi Benahi
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
      <!-- Card 1 -->
      <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center text-center border-t-4 border-blue-600">
        <div class="w-16 h-16 flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-xl rounded-full mb-4">
          1
        </div>
        <h3 class="font-semibold mb-2 text-blue-900">Daftar Akun</h3>
        <p class="text-sm text-gray-600">
          Buat akun Benahi dengan mudah menggunakan email Anda.
        </p>
      </div>

      <!-- Card 2 -->
      <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center text-center border-t-4 border-orange-500">
        <div class="w-16 h-16 flex items-center justify-center bg-orange-100 text-orange-600 font-bold text-xl rounded-full mb-4">
          2
        </div>
        <h3 class="font-semibold mb-2 text-blue-900">Pilih Layanan</h3>
        <p class="text-sm text-gray-600">
          Tentukan jenis teknisi yang Anda butuhkan, mulai dari Elektronik hingga Mesin.
        </p>
      </div>

      <!-- Card 3 -->
      <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center text-center border-t-4 border-blue-600">
        <div class="w-16 h-16 flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-xl rounded-full mb-4">
          3
        </div>
        <h3 class="font-semibold mb-2 text-blue-900">Pesan Teknisi</h3>
        <p class="text-sm text-gray-600">
          Pesan teknisi terpercaya sesuai jadwal servis yang Anda inginkan.
        </p>
      </div>

      <!-- Card 4 -->
      <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center text-center border-t-4 border-orange-500">
        <div class="w-16 h-16 flex items-center justify-center bg-orange-100 text-orange-600 font-bold text-xl rounded-full mb-4">
          4
        </div>
        <h3 class="font-semibold mb-2 text-blue-900">Pantau & Beri Rating</h3>
        <p class="text-sm text-gray-600">
          Lihat status layanan, bayar dengan aman, dan berikan ulasan terbaik Anda.
        </p>
      </div>
    </div>
  </section>

  <!-- Teknisi -->
  <section id="teknisi" class="container mx-auto max-w-screen-lg px-6 py-12 bg-gray-100 rounded-2xl my-6">
    <div class="flex justify-between items-center mb-8">
      <h3 class="text-3xl font-bold text-blue-900">Teknisi Profesional Kami</h3>
    </div>
    
    @php
      $listTeknisi = \App\Models\Teknisi::take(6)->get();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      @foreach ($listTeknisi as $t)
      <article class="bg-white rounded-xl shadow p-6 text-center space-y-3 border border-gray-200 hover:shadow-lg transition">
        <img src="{{ $t->foto ?: asset('images/profil.png') }}" alt="Foto {{ $t->nama }}" class="w-24 h-24 rounded-full object-cover mx-auto border-2 border-orange-400" />
        <h4 class="font-bold text-lg text-blue-900">{{ $t->nama }}</h4>
        <p class="text-xs font-semibold text-orange-600">{{ $t->pt ?: 'PT Benahi Mitra Utama' }}</p>
        <p class="text-sm text-gray-600 font-medium">{{ $t->kategori }} - <span class="text-gray-500 text-xs">{{ Str::limit($t->keahlian, 30) }}</span></p>
        <div class="text-yellow-500 text-sm font-semibold">⭐ {{ $t->rating }} <span class="text-gray-400 font-normal">({{ $t->jumlah_rating }})</span></div>
        <div class="pt-2">
          @auth
            <a href="{{ route('user.teknisiDetail', $t->id) }}" class="text-sm px-4 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 inline-block">Lihat Profil</a>
          @else
            <a href="{{ route('login') }}" class="text-sm px-4 py-2 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 inline-block">Lihat Profil</a>
          @endauth
        </div>
      </article>
      @endforeach
    </div>
  </section>

  <!-- CTA -->
  <section class="container mx-auto max-w-screen-lg px-6 py-10">
    <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-white rounded-2xl p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xl">
      <div class="space-y-2">
        <h4 class="text-2xl font-bold">Butuh teknisi sekarang?</h4>
        <p class="text-sm text-blue-100">Pesan teknisi terpercaya, cepat, bergaransi, dan aman.</p>
      </div>
      <a href="{{ route('login') }}" class="px-6 py-3 bg-orange-500 text-white rounded-md font-bold hover:bg-orange-600 shadow">Pesan Sekarang</a>
    </div>
  </section>

  <!-- Tentang Aplikasi -->
  <section id="tentang" class="container mx-auto max-w-screen-lg px-6 py-12">
    <div class="bg-white rounded-xl shadow p-8 space-y-4 border border-gray-200">
      <h2 class="text-2xl font-bold text-blue-900">Tentang Aplikasi Benahi</h2>
      <p class="text-base text-gray-600 leading-relaxed">
        <strong>Benahi</strong> adalah platform layanan digital terdepan yang dirancang untuk mempermudah masyarakat dalam mengakses jasa perbaikan dan pemeliharaan berbagai kebutuhan teknis secara praktis. Dengan antarmuka yang ramah pengguna, Benahi menghadirkan pengalaman pemesanan layanan yang cepat, aman, dan efisien langsung dari rumah Anda.
      </p>
      <p class="text-base text-gray-600 leading-relaxed">
        Aplikasi ini dikembangkan untuk menjembatani kebutuhan servis harian dengan teknologi terintegrasi. Benahi berfokus pada kenyamanan pengguna, transparansi biaya, dan kemudahan dalam mengatur jadwal serta lokasi servis tanpa harus keluar rumah.
      </p>
      <div class="pt-4">
        <a href="{{ route('register') }}" class="inline-block px-6 py-3 bg-orange-500 text-white rounded-md font-medium hover:bg-orange-600">Mulai Gunakan Benahi</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="container mx-auto max-w-screen-lg px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-6">
      <div class="flex items-center gap-4">
        <img src="{{ asset('images/logo_nama.png') }}" alt="Logo Benahi" class="h-10 object-contain" />
        <div>
          <div class="text-sm text-gray-500">Solusi servis terpercaya & bergaransi</div>
        </div>
      </div>
      <a href="{{ route('login') }}" class="px-5 py-3 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700">Pesan Sekarang</a>
    </div>
    <div class="text-center text-sm text-gray-500 py-4 bg-gray-50 border-t">
      © {{ date('Y') }} Benahi.com - Hak Cipta Dilindungi Undang-Undang
    </div>
  </footer>

</body>
</html>
