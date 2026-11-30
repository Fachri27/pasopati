{{-- Meta tag halaman Off Track (judul, deskripsi, pratinjau tautan).
     Halaman ini tidak memakai layouts.app, jadi meta-nya ditulis di sini.
     Gambar pratinjau = hero versi Indonesia untuk kedua bahasa, dikecilkan
     ke 1200x675 supaya diterima WhatsApp dkk. --}}
@php
    $otLocale = app()->getLocale();
    $otTitle = $otLocale === 'id'
        ? 'OFF TRACK: Industri kendaraan rekreasi Amerika masih memicu deforestasi'
        : 'OFF TRACK: American RV makers still driving deforestation in Borneo';
    $otDescription = $otLocale === 'id'
        ? 'Kayu lapis meranti yang diekspor ke Amerika Serikat sejumlah besar bersumber dari atau terhubung pada area-area pembabatan hutan alam di Kalimantan. SVLK tak semestinya diberikan pada produk kayu yang bersumber dari atau terkait dengan deforestasi.'
        : 'New investigation reveals depth of recreational vehicle industry’s ties to deforestation in Borneo, as well as links to illegal logging. Pressure mounts on industry as eight members of Congress call on RV makers to cut deforestation-linked wood from their supply chains.';
    $otUrl = route('off-track', ['locale' => $otLocale]);
    $otImage = asset('mockups/off-track/assets/img/earthsight-offtrack-og-id.jpg');
    $otImageAlt = 'Ilustrasi sampul Off Track: sebuah RV di antara hutan hujan dan lahan gundul.';
@endphp
<title>{{ $otTitle }}</title>
  <meta name="title" content="{{ $otTitle }}">
  <meta name="description" content="{{ $otDescription }}">
  <link rel="canonical" href="{{ $otUrl }}">
  <link rel="alternate" hreflang="id" href="{{ route('off-track', ['locale' => 'id']) }}">
  <link rel="alternate" hreflang="en" href="{{ route('off-track', ['locale' => 'en']) }}">

  <meta itemprop="name" content="{{ $otTitle }}">
  <meta itemprop="description" content="{{ $otDescription }}">
  <meta itemprop="image" content="{{ $otImage }}">

  <meta property="og:type" content="article">
  <meta property="og:site_name" content="Pasopati Project">
  <meta property="og:locale" content="{{ $otLocale === 'id' ? 'id_ID' : 'en_US' }}">
  <meta property="og:url" content="{{ $otUrl }}">
  <meta property="og:title" content="{{ $otTitle }}">
  <meta property="og:description" content="{{ $otDescription }}">
  <meta property="og:image" content="{{ $otImage }}">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="675">
  <meta property="og:image:alt" content="{{ $otImageAlt }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $otTitle }}">
  <meta name="twitter:description" content="{{ $otDescription }}">
  <meta name="twitter:image" content="{{ $otImage }}">
  <meta name="twitter:image:alt" content="{{ $otImageAlt }}">
