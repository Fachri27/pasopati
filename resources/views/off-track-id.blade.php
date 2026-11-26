{{-- Laporan "Off Track" (Earthsight × Auriga) versi Bahasa Indonesia: terjemahan dari
     off-track.blade.php, markup-nya sengaja sama persis. --}}
@verbatim
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Off Track</title>
  <meta name="description" content="Produsen RV Amerika masih mendorong deforestasi di Kalimantan. Investigasi Earthsight dan Auriga Nusantara.">
  <link rel="icon" href="data:,">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&display=swap">
  <link rel="stylesheet" href="/mockups/off-track/css/style.css?v=20261126m">
  <script>
    /* Preloader: ditandai dari sini supaya tampil sebelum halaman tergambar.
       main.js yang menjalankannya; kalau main.js tak pernah jalan, halaman
       tetap dibuka setelah 30 detik. */
    document.documentElement.classList.add('ot-js', 'ot-loading');
    window.__otFailsafe = setTimeout(function () {
      document.documentElement.classList.remove('ot-loading');
      var p = document.getElementById('ot-preloader');
      if (p) p.hidden = true;
    }, 30000);
  </script>
</head>
<body class="has-pp-nav">
  <div class="ot-preloader" id="ot-preloader" role="status" aria-live="polite">
    <img class="ot-preloader__logo" src="/img/logo_pasopati.png" alt="Pasopati Project" width="1735" height="152">
    <div class="ot-preloader__bar" aria-hidden="true"><span data-ot-fill></span></div>
    <p class="ot-preloader__text">Memuat laporan… <span data-ot-pct>0%</span></p>
    <button class="ot-preloader__skip" type="button" data-ot-skip hidden>Lewati</button>
  </div>
  <a class="skip-link" href="#main">Langsung ke konten utama</a>
@endverbatim
@include('front.components.navbar-offtrack')
@verbatim
  <div class="reading-progress" aria-hidden="true"><span></span></div>
  <nav class="site-nav" aria-label="Bab">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-list" aria-label="Buka menu bab">
      <span class="nav-toggle__icon" aria-hidden="true"></span>
    </button>
    <ul class="nav-list" id="nav-list">
        <li><a href="#introduction" data-nav="introduction">Pendahuluan</a></li>
        <li><a href="#chapter-1" data-nav="chapter-1">1. Jejak Kehancuran</a></li>
        <li><a href="#chapter-2" data-nav="chapter-2">2. Dari Hutan ke Pabrik</a></li>
        <li><a href="#chapter-3" data-nav="chapter-3">3. Di Balik Dinding</a></li>
        <li><a href="#chapter-4" data-nav="chapter-4">4. Bungkam di Elkhart</a></li>
        <li><a href="#chapter-5" data-nav="chapter-5">5. Cara Membuat yang Lebih Baik</a></li>
        <li><a href="#recommendations" data-nav="recommendations">Rekomendasi</a></li>
    </ul>
    <div class="nav-lang" role="group" aria-label="Bahasa"><a href="/en/expose/off-track" lang="en" hreflang="en" data-lang-switch>EN</a><span aria-hidden="true">|</span><a href="/id/expose/off-track" lang="id" hreflang="id" data-lang-switch class="is-current" aria-current="true">ID</a></div>
  </nav>
  <main id="main">
<header class="hero" id="top">
  <picture><source media="(max-aspect-ratio: 1/1)" srcset="/mockups/off-track/assets/img/earthsight-offtrack-a4-id.jpg"><img src="/mockups/off-track/assets/img/earthsight-offtrack-16x9-id.jpg" alt="Off Track: industri kendaraan rekreasi Amerika masih memicu deforestasi. Ilustrasi sebuah RV yang terparkir di antara hutan hujan dan lahan gundul, di samping papan bertuliskan ‘Kawasan Dilindungi’." fetchpriority="high"></picture>
</header>
<div class="chapter" id="front">
<section class="s-text">
  <div class="col-8">
<h3 class="ts-xxsmall ta-center c-red"><strong>EMBARGO:</strong>&nbsp;<strong>00.01 EST / 05.01 GMT pada Senin, 30 November 2026</strong></h3>
<h1 class="ts-large ta-center"><span class="c-blue"><strong>OFF TRACK</strong></span></h1>
<p class="ts-xxsmall ta-center"><span class="c-black">Produsen RV Amerika masih mendorong deforestasi di Kalimantan</span></p>
<p class="ts-smallest ta-center"><em>Off Track diterbitkan pada 30 November 2026</em></p>
<div class="btn-row">
<p class="btn-wrap"><a href="https://www.earthsight.org.uk/news/off-track-press" class="btn" target="_blank" rel="noopener">Siaran Pers</a></p>
<p class="btn-wrap"><a href="/mockups/off-track/assets/pdf/off-track-id.pdf" class="btn" target="_blank" rel="noopener">Versi PDF</a></p>
</div>
<hr class="divider">
<p class="ts-small ta-center"><strong>Temuan Kunci</strong></p>
<ul data-text-block-font=""><li>Kayu lapis hasil deforestasi dan pembalakan liar di Kalimantan berakhir di pabrik Thor Industries, Forest River, dan Winnebago, tiga produsen kendaraan rekreasi (RV) terbesar di Amerika Serikat. Tidak satupun dari ketiga perusahaan itu punya kebijakan untuk memastikan kayu yang mereka gunakan lestari dan bertanggung jawab</li><li>Lauan, atau meranti, merupakan kayu keras tropis bahan baku pembuatan mobil rekreasi (RV). Kayu ini hanya tumbuh di hutan alam Asia Tenggara, ruang bagi banyak masyarakat adat serta habitat satwa langka seperti orangutan, beruang madu, dan rangkong. Industri RV adalah konsumen kayu tropis terbesar di Amerika Serikat. Diperkirakan, 500 pohon dibabat setiap hari untuk memasok kebutuhan tersebut, hampir semuanya dari Indonesia.</li><li>Tiga pabrik di Indonesia pembeli kayu hasil pembabatan hutan alam Kalimantan menguasai 38 persen ekspor kayu lapis lauan Indonesia ke Amerika Serikat pada 2025, atau lebih dari 50.000 ton.</li><li>Untuk pertama kalinya, Earthsight berhasil menghubungkan pembalakan liar di salah satu lanskap hutan yang unik di Kalimantan dengan rantai pasok industri RV Amerika Serikat.</li><li>Sebuah perusahaan kayu yang diduga dijalankan oleh sekutu politik Presiden Prabowo Subianto menebang pohon secara ilegal di kawasan hutan yang justru wajib dilindungi sepanjang Oktober 2022 hingga Juli 2024. Perusahaan itu lalu menjual kayunya kepada perusahaan pemasok industri RV AS. Penebangan ini merusak habitat penting orangutan di bentang alam yang kaya sejarah masyarakat adat, tempat lukisan gua berumur sekitar 40.000 tahun.</li><li>Pada 2025, sebuah perusahaan milik pembabat hutan terbesar di industri sawit Indonesia menjual kayu hasil deforestasi kepada pabrik kayu lapis pemasok industri RV Amerika Serikat. Perusahaan sawit ini juga berkonflik dengan masyarakat adat Dayak Basap, yang menjatuhkan denda adat kepada perusahaan itu karena merusak pohon-pohon sakral.</li><li>Perusahaan-perusahaan yang terkait Salim Group–konglomerat di balik mie instan Indomie, salah satu orang terkaya Indonesia–meraup untung di berbagai mata rantai pasok. Dua perusahaan Salim Group membabat hutan alam pada 2025, termasuk habitat orangutan, lalu menjual kayunya ke pihak ketiga, yang mengolahnya menjadi kayu lapis untuk pasar Amerika Serikat.</li><li>Tak satu pun produsen RV besar berkomitmen menggunakan kayu bebas deforestasi, padahal kasus ini sudah menjadi berita halaman depan <em>The New York Times</em>, memicu kekhawatiran investor, dan terus digugat kelompok kampanye Amerika, Mighty Earth. Delapan anggota Kongres, dipimpin Senator Cory Booker dan anggota Kongres Andrea Salinas, telah mendesak industri ini untuk membersihkan rantai pasoknya dari deforestasi.</li><li>Hal ini mengungkap tabir kemunafikan sebuah industri yang membangun citranya di atas kenikmatan menyatu dengan alam bebas, sambil meraup untung dari penghancuran sebagian hutan belantara paling berharga yang masih tersisa di dunia.</li><li>Produsen RV harus berhenti menggunakan kayu hasil deforestasi dan membangun sistem ketertelusuran yang kuat untuk memastikan seluruh kayu berasal dari sumber lestari.</li><li>Kami menghubungi perusahaan di setiap tahapan rantai pasok untuk meminta tanggapan. Kami menerima respons dari produsen kendaraan rekreasi Brinkley RV dan Winnebago Industries, importir kayu asal AS Tumac Lumber, pedagang kayu asal Indonesia Cipayung Jaya Timberindo, serta eksportir kayu lapis asal Indonesia Aksha Karunia Mill dan Segara Timber.</li>
</ul>
<p class="ts-smallest ta-center"><em>Laporan ini merupakan hasil kolaborasi antara </em><a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener"><em>Earthsight</em></a><em> dan organisasi mitra kami di Indonesia, </em><a href="https://auriga.or.id/" target="_blank" rel="noopener"><em>Auriga Nusantara</em></a></p>
  </div>
</section>
<section class="s-toc" aria-labelledby="contents-title">
  <h2 class="toc-title" id="contents-title">Daftar Isi</h2>
  <div class="toc-grid">
    <a class="toc-card" href="#introduction">
      <img src="/mockups/off-track/assets/img/dji-0279.jpg" width="2339" height="1316" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">Pendahuluan</span>
    </a>
    <a class="toc-card" href="#chapter-1">
      <img src="/mockups/off-track/assets/img/pt-thl-deforestation-1.jpg" width="2315" height="1302" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">1. Jejak Kehancuran</span>
    </a>
    <a class="toc-card" href="#chapter-2">
      <img src="/mockups/off-track/assets/img/segara-timber-mill-1.jpg" width="2308" height="1298" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">2. Dari Hutan ke Pabrik</span>
    </a>
    <a class="toc-card" href="#chapter-3">
      <img src="/mockups/off-track/assets/img/rv-utah-4.jpg" width="1600" height="1204" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">3. Di Balik Dinding</span>
    </a>
    <a class="toc-card" href="#chapter-4">
      <img src="/mockups/off-track/assets/img/billboard-1.jpg" width="2152" height="1211" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">4. Bungkam di Elkhart</span>
    </a>
    <a class="toc-card" href="#chapter-5">
      <img src="/mockups/off-track/assets/img/pt-ism-deforestation.jpg" width="2241" height="1261" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">5. Cara Membuat yang Lebih Baik</span>
    </a>
  </div>
  <p class="btn-wrap ta-center"><a href="#recommendations" class="btn">Baca rekomendasi kami</a></p>
</section>
</div>
<div class="chapter" id="introduction" data-chapter>
<section class="s-tom is-long is-dark">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/dji-0279-2.jpg" width="2339" height="1316" alt="" loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0.35"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-large"><strong>Pendahuluan</strong></h2>
<hr class="divider">
<p class="ts-xxsmall ta-left"><strong>Lebih dari Sekadar Hutan</strong></p>
<p class="ta-left">Hutan Kalimantan sedang dibabat dalam skala yang tak hanya mengancam sebagian habitat satwa liar terkaya di dunia, tetapi juga kehidupan dan tradisi masyarakat adat yang turun-temurun bergantung padanya.</p>
<p class="ta-left">Bagi suku Basap, salah satu kelompok masyarakat adat Dayak di Kalimantan bagian timur, yang hilang bukan sekadar hutan. Ketika perusahaan perkebunan merangsek ke tanah ulayat mereka, deforestasi menghancurkan tempat-tempat yang punya makna budaya dan spiritual yang dalam. Setelah sebuah perusahaan menebang pohon-pohon madu keramat di tanah mereka, para tetua adat menggelar ritual pada Mei 2026 untuk memohon ampun kepada leluhur dan meminta petunjuk. “Masyarakat adat tetap teguh dalam perjuangan (mempertahankan hutan ulayat) ini,” kata Sindai, warga Dayak Basap di Kampung Tembudan, Kalimantan Timur, “karena ini amanat leluhur kami.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>1</sup></a></p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-6-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-6.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Jeda video" data-video-toggle></button></div><figcaption><p>Wawancara dengan Sindai, warga masyarakat Dayak Basap, Kampung Tembudan, dekat konsesi perkebunan sawit PT Tridaya Hutan Lestari, Kalimantan Timur, September 2026 © Auriga / Earthsight</p></figcaption></figure>
<p class="ts-xxsmall ta-left"><strong>Dari Kalimantan ke Kegiatan Luar Ruangan Amerika</strong></p>
<p class="ta-left">Mengikuti kayu yang keluar dari hutan yang telah hancur hingga rantai pasok global, dan jejaknya berujung di tempat yang tak terduga: bumi perkemahan Amerika.</p>
<p class="ta-left">Sebuah rantai pasok global mengangkut kayu dari hutan Kalimantan itu menjadi dinding, lantai, dan plafon kendaraan rekreasi (RV) Amerika. Kendaraan-kendaraan ini dijual dengan kampanye kembali ke alam. Padahal kayu yang digunakan berasal dari penghancuran hutan paling berharga di planet ini, nun ribuan kilometer dari Amerika Serikat.</p>
<p class="ta-left">Skalanya sulit diabaikan. Pada 2025, tiga eksportir kayu lapis Indonesia yang terkait pembukaan hutan di Kalimantan mengirim lebih dari 50.000 ton kayu lapis lauan ke Amerika Serikat, setara 38 persen dari total ekspor kayu lapis lauan Indonesia ke negara itu sepanjang tahun itu.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>2</sup></a></p>
<p class="ts-xxsmall ta-left"><strong>Tahun Peringatan</strong></p>
<p class="ta-left">Pada Agustus 2025, Earthsight dan Auriga Nusantara menerbitkan Laporan <a href="https://www.earthsight.org.uk/news/unhappy-campers" target="_blank" rel="noopener"><u><em>Unhappy Campers</em></u></a>.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>3</sup></a> Laporan investigasi itu menyorot satu perusahaan kayu Indonesia, Kayu Lapis Asli Murni (KLAM), dan pemasok kayu utamanya, perusahaan hutan tanaman PT Indosubur Sukses Makmur (ISM), pelaku penebang hutan alam di Kalimantan bagian timur. Kami menunjukkan bagaimana, pada 2024, rantai pasok ini menghubungkan kendaraan yang melaju di jalanan Amerika dengan kehancuran hutan Kalimantan. Temuan itu mengundang perhatian media secara luas, termasuk menjadi berita halaman depan di <a href="https://www.nytimes.com/2025/08/19/world/asia/indonesia-borneo-deforestation-rv.html" target="_blank" rel="noopener"><u><em>The New York Times</em></u></a>.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>4</sup></a></p>
<p class="ta-left">Sejak itu, tekanan terus menguat. Berbagai kelompok lingkungan, termasuk organisasi nirlaba Amerika Mighty Earth, mendesak produsen RV terkemuka membereskan deforestasi dalam rantai pasok mereka. Para pegiat memasang papan reklame raksasa di Elkhart, Indiana, jantung industri RV Amerika, dan menyerahkan petisi berisi hampir 100.000 tanda tangan kepada Thor, Forest River, dan Winnebago, tiga produsen RV terbesar di Amerika Serikat, serta Patrick Industries, produsen besar komponen RV.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>5</sup></a> Jurnalis, investor, dan anggota parlemen Amerika juga menuntut jawaban dari perusahaan-perusahaan RV. Hingga kini, tak satupun memberi jawaban yang jelas.</p>
<p class="ta-left">Para pegiat sebagian besar hanya disambut kebisuan. Tak satu pun perusahaan bersedia menemui mereka, dan di antara produsen RV Amerika, hanya Winnebago yang memberikan tanggapan substantif atas surat-surat para pegiat.</p>
<p class="ts-xxsmall ta-left"><strong>Masalahnya Lebih Dalam</strong></p>
<p class="ta-left">Maka, kami menelusuri kayu itu sekali lagi. Setahun berlalu, rantai pasok yang kami bongkar dalam <em>Unhappy Campers</em> masih berlangsung. ISM masih membabat hutan alam, dan KLAM masih membeli kayunya. Pada 2025, KLAM membeli kayu dari PT ISM nyaris sebanyak tahun sebelumnya, bahkan menambah dua pemasok baru yang juga tengah membuka hutan alam di Kalimantan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>6</sup></a></p>
<p class="ta-left">Pada 2025, investigasi terbaru kami menemukan bahwa tiga eksportir kayu Indonesia pemasok industri RV Amerika membeli kayu dari sedikitnya enam perusahaan yang mengantongi izin membuka hutan alam di konsesinya, yakni areal yang diberikan pemerintah untuk usaha kehutanan atau perkebunan. Salah satunya melakukan pembalakan liar pada 2022 hingga 2024 di hutan yang wajib dicadangkan sebagai kawasan lindung. Satu perusahaan lain dijatuhi denda adat oleh masyarakat adat pada April 2026 karena menghancurkan pohon-pohon keramat.</p>
<p class="ta-left">Para eksportir Indonesia ini menjual kayu lapis ke banyak perusahaan Amerika pemasok industri RV, jauh lebih banyak daripada yang pertama kali kami identifikasi dalam <em>Unhappy Campers</em>. Sebagian importir itu memasok langsung ke produsen RV: salah satunya disebut dalam buku panduan garansi sebuah produsen RV sebagai pembuat lantai geser (slide floor) untuk model-model tertentu. Lantai geser adalah bagian lantai dari ruang tambahan yang dapat digeser keluar untuk memperluas area kabin saat kendaraan diparkir. Konstruksi lantai ini bergerak maju dan mundur di atas rangka utama RV menggunakan rel atau mekanisme motor khusus.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>7</sup></a></p>
<p class="ta-left">Jejaknya juga mengarah kepada sejumlah orang paling berkuasa di Indonesia. Salah satu perusahaan kayu dalam rantai pasok ini diduga dijalankan Edhy Prabowo, mantan Menteri Kelautan dan Perikanan sekaligus sekutu politik dekat Presiden Prabowo Subianto. Perusahaan lain terkait dengan Anthoni Salim, salah satu orang terkaya di negeri ini. Sementara itu, Duta Besar Indonesia di Washington, yang dulu memimpin asosiasi perusahaan pemegang konsesi hutan, memanfaatkan acara-acara kedutaan untuk mempromosikan perdagangan ini kepada pembeli Amerika.</p>
<p class="ta-left">Sejauh ini, respon industri tak berubah. Lebih dari setahun setelah peringatan pertama bahwa rantai pasok mereka tercemar deforestasi, produsen RV terbesar masih belum punya komitmen yang jelas untuk menggunakan kayu bebas deforestasi dalam kendaraan mereka.</p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="720" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-18-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-18.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Jeda video" data-video-toggle></button></div><figcaption><p>Warga masyarakat adat Dayak Basap menggelar ritual adat di lokasi pohon-pohon keramat yang ditebang perusahaan sawit PT Tridaya Hutan Lestari di tanah ulayat mereka, Kalimantan Timur, Mei 2026. Investigasi Earthsight dan Auriga menemukan bahwa PT Tridaya Hutan Lestari menjual 4.084 m<sup>3</sup> kayu hasil deforestasi di konsesinya kepada produsen kayu lapis yang memasok industri RV Amerika © Masyarakat Dayak Basap</p></figcaption></figure>
<hr class="divider">
  </div>
</section>
<div class="s-spacer" aria-hidden="true"></div>
</div>
<div class="chapter" id="chapter-1" data-chapter>
<section class="s-tom is-chapter is-dark">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-7-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-7.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0.2"></div>
  </div>
  <div class="tom-body">
<p class="ts-xlarge"><span class="c-white"><strong>Bab 1.</strong></span></p>
<p class="ts-large"><span class="c-white">Jejak Kehancuran</span></p>
  </div>
</section>
<div class="s-spacer" aria-hidden="true"></div>
<section class="s-sp is-dark" style="--card-bg: rgba(34, 34, 34, 0)" data-scrollpoints>
  <div class="sp-stage">
    <div class="sp-blur" style="background-image:url('/mockups/off-track/assets/img/pt-ism-loading-timber-1.jpg')" aria-hidden="true"></div>
    <div class="sp-tint" style="opacity:0.0" aria-hidden="true"></div>
    <div class="sp-media">
      <img class="sp-img" src="/mockups/off-track/assets/img/pt-ism-loading-timber-1.jpg" width="6144" height="3456" alt="" loading="lazy" decoding="async">
      <div class="sp-hl" aria-hidden="true"></div>
    </div>
  </div>
  <div class="sp-steps">
    <div class="sp-step align-none is-empty" data-frame="{&quot;align&quot;: null, &quot;box&quot;: [0.2, 0, 99.6, 99.4], &quot;hidden&quot;: true, &quot;line&quot;: 4, &quot;darken&quot;: false}"></div>
    <div class="sp-step align-left" data-frame="{&quot;align&quot;: &quot;left&quot;, &quot;box&quot;: [48.4, 23.2, 40.6, 48.6], &quot;line&quot;: 4, &quot;darken&quot;: true}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Apa itu Kayu Deforestasi?</strong></p>
<p>Kami menggunakan istilah <strong>‘kayu deforestasi’</strong> untuk kayu yang dihasilkan ketika hutan alam dibuka untuk peruntukan lain, seperti hutan tanaman monokultur atau perkebunan sawit. Kayu ini juga dikenal sebagai ‘kayu konversi’, karena hutannya ‘dikonversi’ untuk peruntukan lain.</p>
<p>Definisi kayu deforestasi kami juga mencakup kayu yang ditebang secara selektif di hutan yang masih berdiri, jika ada bukti bahwa penebangan itu adalah tahap awal menuju pembukaan total. Kerap kali, ketika perusahaan di Indonesia mengantongi izin membuka hutan dan mengalihfungsikan lahan, mereka lebih dulu menebang pohon-pohon paling bernilai, lalu membabat sisa hutannya belakangan. Catatan resmi menyebut kayu ini berasal dari ‘pembukaan lahan atau penyiapan lahan’. Selama perusahaan memiliki izin kayu deforestasi itu legal.</p>
<p>Kayu deforestasi atau kayu konversi pada dasarnya berbeda dari kayu hasil tebang pilih di konsesi yang hutannya semestinya tetap berdiri. Di sana, hanya sebagian pohon yang ditebang dan hutan dibiarkan pulih. Secara teori, cara ini bisa lestari jika penebangannya cukup ringan dan hutan punya waktu untuk tumbuh kembali. Definisi kayu deforestasi kami juga tidak mencakup kayu dari pohon yang ditanam di hutan tanaman, seperti akasia dan eukaliptus.</p>
<p class="ts-smallest"><span class="c-white">Keterangan gambar: Tempat pemuatan kayu milik konsesi PT Indosubur Sukses Makmur, Kalimantan Timur, September 2026 © Auriga / Earthsight</span></p>
      </div>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p>Kayu berasal dari hutan alam terakhir Kalimantan mengalir ke rantai pasok produsen RV Amerika. Earthsight dan Auriga Nusantara melacak kayu yang dibeli perusahaan kayu lapis Indonesia pemasok industri RV Amerika hingga ke enam konsesi di Provinsi Kalimantan Timur dan Kalimantan Utara. Masing-masing mengantongi izin membuka hutan alam untuk dijadikan perkebunan atau hutan tanaman. Lima di antaranya tumpang tindih dengan habitat orangutan Kalimantan yang berstatus kritis.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>8</sup></a> Kami juga menemukan pembalakan liar di hutan yang semestinya dicadangkan sebagai kawasan lindung, dan berbicara dengan masyarakat adat yang mengatakan perusahaan merampas tanah mereka tanpa ganti rugi dan menghancurkan banyak pohon sakral.</p>
<p class="ts-xxsmall"><strong>Tanah Hilang, Penghidupan Lenyap</strong></p>
<p>Di Kabupaten Berau, Kalimantan Timur, perusahaan sawit PT Tridaya Hutan Lestari (THL) pemilik konsesi seluas 3230 ha, telah membabat hampir seluruh hutan di konsesinya. Antara Januari 2022 dan Juni 2026, perusahaan ini melakukan deforestasi seluas 3.230 hektare atau 96 persen dari total 3.364 hektare area gabungan—mencakup wilayah konsesinya seluas 2.698 hektare dan lahan seluas 666 hektare di sekitarnya yang dikelola untuk petani lokal. Pada 2025, di puncak pembukaan ini, analisis satelit Nusantara Atlas menempatkan THL sebagai pembabat hutan terbesar ketujuh di sektor sawit Indonesia, dan terbesar di Provinsi Kalimantan Timur.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>9</sup></a> Sebelum THL mulai membuka lahan, 97 persen konsesinya terpetakan sebagai habitat orangutan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>10</sup></a> Per Juni 2026, hutan yang tersisa hanya 119 hektare, terjepit di lereng-lereng karst yang curam.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>11</sup></a></p>
<p>Sebagian besar hutan ini semestinya dilindungi. Pada 2011, pemilik konsesi sebelumnya, perusahaan perkebunan Malaysia Kuala Lumpur Kepong Berhad (KLK), mengidentifikasi 326 hektare hutan yang harus dipertahankan utuh karena bernilai konservasi tinggi, termasuk habitat owa kelabu utara yang terancam punah dan trenggiling sunda yang berstatus kritis.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>12</sup></a> THL kemudian membabat sebagian hutan itu, termasuk sebagian besar petak yang dicadangkan justru karena menjadi tempat hidup owa. Pada 2025, kayu dari konsesi THL sampai ke KLAM melalui pedagang kayu bulat, PT Yumna Tiga Bersaudara.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>13</sup></a></p>
<p>THL milik PT Ciliandry Anky Abadi (CAA), grup yang dimiliki anggota keluarga Fangiono, salah satu dinasti sawit paling berkuasa di Indonesia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>14</sup></a> Menurut data satelit <a href="https://nusantara-atlas.org/palm-oil-driven-deforestation-stable-in-indonesia-in-2025-but-doubles-in-papua/" target="_blank" rel="noopener"><u>Nusantara Atlas</u></a>, perusahaan-perusahaan yang terkait keluarga ini adalah pembabat hutan terbesar di industri sawit Indonesia pada 2025, menyumbang 30 persen dari seluruh deforestasi terkait sawit di negeri ini tahun itu. Lima dari tujuh konsesi yang paling luas membuka hutan terhubung dengan keluarga Fangiono, termasuk THL.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>15</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/pt-thl-deforestation-1-2.jpg" width="750" height="422" alt="" loading="lazy" decoding="async"><figcaption><p>Deforestasi di konsesi sawit PT Tridaya Hutan Lestari, Kalimantan Timur, September 2026 © Auriga / Earthsight</p></figcaption></figure>
<p>Deforestasi ini juga menyeret THL ke dalam konflik dengan masyarakat adat Dayak Basap, yang wilayah adatnya, dikenal sebagai Ulayat Jantui, tumpang tindih dengan konsesi tersebut. Masyarakat mengatakan perusahaan menebang 15 pohon keramat di tanah adat mereka, termasuk lima pohon madu. THL menyalahkan kecerobohan kontraktor saat pembukaan lahan, dan menawarkan uang tali asih Rp100 juta (US$5.586), namun ditolak masyarakat. Pada 24 April 2026, dalam sidang adat, Sultan Sambaliung, pemimpin lembaga adat di Berau, memutuskan THL bersalah menurut hukum adat dan menjatuhkan denda Rp7,5 miliar (US$418.924).<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>16</sup></a> “Masyarakat adat menuntut perusahaan bertanggung jawab dan memberikan ganti rugi atas kerugian yang ditimbulkan,” kata Sindai, warga Dayak Basap, kepada Earthsight dan Auriga.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/untitled-design-5.jpg" width="750" height="496" alt="" loading="lazy" decoding="async"><figcaption><p><strong>Kiri:</strong> Pemeriksaan lapangan yang dihadiri masyarakat adat Dayak Basap dan perwakilan PT Tridaya Hutan Lestari di lokasi pohon-pohon keramat yang ditebang perusahaan di tanah ulayat masyarakat, Ulayat Jantui, Kalimantan Timur, Januari 2025. <strong>Kanan:</strong> Warga masyarakat adat Dayak Basap menggelar ritual adat di lokasi pohon-pohon keramat yang ditebang PT Tridaya Hutan Lestari di tanah ulayat mereka, Kalimantan Timur, Mei 2026 © Masyarakat Dayak Basap</p></figcaption></figure>
<p>Perundingan pada Mei hingga Juni 2026, yang melibatkan tokoh adat dan pejabat pemerintah, tak menghasilkan kesepakatan. Menurut Sindai, syarat yang ditawarkan “tidak sejalan dengan hukum adat maupun peraturan kehutanan.” Hingga September 2026, denda itu belum juga dibayar. THL tidak menanggapi permintaan dan menjawab konfirmasi kami.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/thl.gif" width="1920" height="1080" alt="Peta satelit beranimasi konsesi PT Tridaya Hutan Lestari yang menunjukkan hilangnya hutan sejak 2021." loading="lazy" decoding="async"><figcaption><p>Deforestasi di konsesi PT Tridaya Hutan Lestari, 2021–2026 © Auriga / Earthsight. Sumber citra: Sentinel-2 melalui Google Earth Engine</p></figcaption></figure>
<p class="ts-xxsmall"><strong>Membalak Bentang Alam yang Dilindungi</strong></p>
<p>Untuk pertama kalinya, Earthsight dan Auriga menghubungkan pembalakan liar di salah satu bentang alam lindung terpenting di Kalimantan dengan rantai pasok industri RV Amerika.</p>
<p>Karst Sangkulirang-Mangkalihat di Kalimantan Timur adalah bentang alam berupa puncak-puncak batu gamping dan gua. Kawasan ini menjadi tempat berlindung satwa langka seperti lutung Miller, juga orangutan yang menyelamatkan diri dari kebakaran hutan. Masyarakat adat Dayak Basap, yang secara tradisional hidup semi-nomaden, tinggal di bentang alam ini, tempat ditemukannya lukisan gua berumur sekitar 40.000 tahun.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>17</sup></a> Indonesia telah mengusulkan kawasan ini sebagai Situs Warisan Dunia UNESCO, tetapi sebagian besarnya masih belum dilindungi.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>18</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/img-0074.jpg" width="750" height="500" alt="" loading="lazy" decoding="async"><figcaption><p>Lutung merah adalah salah satu dari banyak satwa liar terancam yang hidup di hutan Kalimantan dan tidak ada di tempat lain di dunia © Ben Chapple</p></figcaption></figure>
<p>Blok Suaran, sebagian dari salah satu blok hutan terluas, lokasinya berada di dalam konsesi perusahaan hutan tanaman industri PT Tanjung Redeb Hutani (TRH). Hukum Indonesia mewajibkan perusahaan melindungi kawasan tertentu di dalam konsesinya. Rencana kerja tahunan TRH 2023, yang dilihat oleh Earthsight dan Auriga, menandai hutan ini sebagai kawasan lindung yang tak boleh diganggu.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>19</sup></a></p>
<p>Namun TRH mengabaikan status perlindungan itu. Citra satelit menunjukkan bahwa antara Oktober 2022 dan Juli 2024, perusahaan ini menebang sebagian hutan lindung tersebut, sedikitnya 2.684 hektare secara keseluruhan, meski aturan kehutanan Indonesia melarang penebangan di kawasan lindung.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>20</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/shutterstock-2666021191.jpg" width="750" height="539" alt="" loading="lazy" decoding="async"><figcaption><p>Tebing karst Sangkulirang-Mangkalihat yang dikelilingi hutan hujan tropis di kawasan ekowisata Merabu, Kalimantan Timur, Indonesia © Shutterstock</p></figcaption></figure>
<p>Ketika operasi itu berhenti, TRH telah menjual sedikitnya 151.866 m³ kayu, cukup untuk mengisi lebih dari 2.600 truk kayu besar. Jika dijajarkan ujung ke ujung, batang-batang kayu itu akan membentang sekitar 1.100 kilometer, kira-kira jarak dari Seattle ke San Francisco.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>21</sup></a> Hasil tebangan itu termasuk meranti berdiameter besar, pohon-pohon raksasa incaran pabrik kayu lapis. Saat ini, setelah puluhan tahun penebangan yang tidak berkelanjutan, pohon meranti raksasa itu hanya ditemukan di beberapa area hutan hujan utuh, yang sebagian besarnya berada di dalam kawasan lindung.</p>
<p>Pada 2024 saja, TRH menjual sedikitnya 66.158 m³ kayu bulat dari hutan alam, menjadikannya produsen kayu tropis terbesar ketujuh di Indonesia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>22</sup></a> Hampir semuanya berasal dari penebangan di kawasan lindung. Para pembeli TRH mencatat kayu ini dalam dokumen resmi sebagai hasil ‘pembukaan lahan atau penyiapan lahan’ di konsesi hutan tanaman, alias kayu deforestasi yang legal,<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>23</sup></a> padahal hingga kini perusahaan itu belum melanjutkan pembukaan dan alih fungsi penuh atas kawasan tersebut.</p>
<p>Sebelas perusahaan pengolahan kayu Indonesia membeli kayu bulat dari TRH pada 2024, dan dua di antaranya mengekspor kayu lapis lauan ke Amerika Serikat. Salah satunya, Basirih Industrial, membeli 10.981 m³ kayu TRH dan menjual kayu lapis kepada tiga perusahaan yang melayani industri RV Amerika.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>24</sup></a> Northwest Hardwoods memotong lauan menjadi panel siap pakai untuk perakit RV di fasilitasnya di Elkhart, Indiana.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>25</sup></a> Affiliated Resources memasok panel kayu lapis ke industri RV dengan merek Dyna-Bilt, sementara Canusa Wood Products tercatat sebagai pemasok oleh Asosiasi Industri RV (RVIA).<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>26</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>27</sup></a> Karena hampir seluruh kayu yang dijual TRH pada 2024 berasal dari kawasan lindung, kayu ilegal kemungkinan besar telah masuk ke rantai pasok RV Amerika pada periode ini.</p>
<p>Berdasarkan Lacey Act di Amerika Serikat, mengimpor, membeli, atau menjual produk kayu yang dibuat dari kayu hasil pelanggaran hukum negara asal penebangannya, termasuk hukum perlindungan hutan, adalah tindakan ilegal.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>28</sup></a> Perusahaan yang lalai menerapkan prinsip kehati-hatian (due care) untuk memastikan legalitas kayunya bisa dijatuhi sanksi berat. Pada April 2026, perusahaan produk kayu Boise Cascade didenda US$6,38 juta setelah mengaku bersalah membeli kayu lapis impor ilegal.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>29</sup></a> Dengan membeli kayu lapis dari pabrik yang memakai kayu ilegal TRH, ketiga perusahaan Amerika itu berpotensi melanggar Lacey Act, namun tak satupun menanggapi permintaan konfirmasi kami.</p>
<p>Pada 2025, TRH memasok kayu bulat ke Segara Timber, eksportir kayu lapis Indonesia yang satu-satunya pelanggannya di Amerika memasok Patrick Industries, salah satu produsen komponen terbesar di industri RV.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>30</sup></a> Penjualan ini memang terjadi setelah pembalakan liar di konsesi TRH berhenti, sehingga kami tidak bisa menyatakan Segara memakai kayu ilegal. Namun, fakta ini menunjukkan bahwa eksportir pemasok pasar Amerika masih membeli dari perusahaan yang membalak hutan lindung.</p>
<p>TRH juga punya hubungan erat dengan elite politik Indonesia. Investigasi The Gecko Project dan Pulitzer Center pada Oktober 2024 menemukan bahwa enam sekutu politik dekat Presiden Prabowo Subianto pernah menjadi pemegang saham atau pengurus TRH atau perusahaan dalam rantai kepemilikannya. Direktur utama TRH adalah Edhy Prabowo, kolega lama sang presiden, meski keduanya tidak punya hubungan keluarga.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>31</sup></a> Edhy divonis bersalah dalam kasus korupsi setelah ditangkap pada 2020.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>32</sup></a> Hingga laporan ini terbit TRH tidak menanggapi permintaan konfirmasi kami.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/trh-lindung-22-24.gif" width="1920" height="1080" alt="Peta dan citra satelit beranimasi kawasan lindung di dalam konsesi PT Tanjung Redeb Hutani yang menunjukkan penebangan antara 2022 dan 2024." loading="lazy" decoding="async"><figcaption><p>Pembalakan liar di konsesi PT Tanjung Redeb Hutani, Kalimantan Timur, 2022–2024 © Auriga / Earthsight. Sumber citra: Sentinel-2 melalui Google Earth Engine</p></figcaption></figure>
  </div>
</section>
<section class="s-tom is-long is-dark">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-9-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-9.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
  <div class="tom-body">
<p class="ts-xxsmall"><strong>Di Jantung Rantai Pasok</strong></p>
<p class="ta-left">Satu konsesi, terdeteksi memasok kayu ke ketiga pabrik yang kami selidiki, termasuk pembabat hutan paling rakus di Indonesia dalam beberapa tahun terakhir. PT Indosubur Sukses Makmur (ISM) pemegang izin hutan tanaman seluas 28.215 hektare di Kabupaten Kutai Timur, Kalimantan Timur. Sebanyak 59 persen areal ini adalah habitat orangutan. ISM membabat 1.158 hektare hutan alam antara 2021 dan Juni 2026, termasuk 446 hektare pada 2025. Earthsight dan Auriga telah membongkar deforestasi masif perusahaan ini dalam <em>Unhappy Campers</em>, tetapi pembabatan tak juga berhenti, ISM membuka 45 hektare lagi pada paruh pertama 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>33</sup></a></p>
<p class="ta-left">Sebagian hutan ini berdiri di atas karst Sangkulirang-Mangkalihat, bentang alam rapuh yang sama yang dibalak secara ilegal oleh TRH. Sebagai gantinya, ISM menanam deretan eukaliptus, akasia, dan gamal yang cepat tumbuh. Pada 2025, ISM memasok KLAM sekaligus Segara Timber. Pada 2026, perusahaan ini masih memasok KLAM. Kayunya juga sampai ke perusahaan ketiga, Aksha Karunia, eksportir kayu lapis lauan terbesar Indonesia ke Amerika Serikat, melalui perantara.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>34</sup></a></p>
<p class="ta-left">Bagi warga Dayak di Teluk Sumbang, kampung yang wilayahnya tumpang tindih dengan konsesi itu, pembabatan hutan telah merusak penghidupan mereka. Saat Earthsight dan Auriga berkunjung pada 2025, warga mengatakan ISM mengambil lahan tanpa membayar ganti rugi, dan rotan serta madu hutan, sumber penghasilan utama mereka, kian sulit dicari. “Dulu kami bisa menemukan rotan di dekat kampung, sekarang kami harus pergi jauh sekali,” kata seorang warga kepada kami.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>35</sup></a> ISM tidak menanggapi permintaan konfirmasi kami.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/ism.gif" width="1920" height="1080" alt="Peta satelit beranimasi konsesi PT Indosubur Sukses Makmur yang menunjukkan hilangnya hutan sejak 2021." loading="lazy" decoding="async"><figcaption><p>Deforestasi di konsesi PT Indosubur Sukses Makmur, 2021–2026 © Auriga / Earthsight. Sumber citra: Sentinel-2 melalui Google Earth Engine</p></figcaption></figure>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Jejaring yang Lebih Luas</strong></p>
<p>ISM, THL, dan TRH bukanlah kasus terisolasi. Di seluruh rantai pasokan KLAM, Segara Timber, dan Aksha Karunia, pola yang sama berulang: hutan alam dibabat habis, dengan restu pemerintah, untuk dijadikan perkebunan.</p>
<p>Di Kalimantan Utara, hanya dalam setahun perusahaan sawit PT Mulia Agro Utama membabat 1.536 hektare hutan pada 2025, atau 77 persen dari luas konsesinya. Hampir seluruhnya merupakan habitat bekantan yang terancam punah.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>36</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>37</sup></a> Perusahaan sawit PT Kaltim Bhumi Palma memegang konsesi di dalam kawasan Heart of Borneo, salah satu benteng terakhir hutan alam terakhir di pulau ini, di lahan yang tumpang tindih dengan habitat orangutan dan badak sumatera yang berstatus kritis.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>38</sup></a> Kedua perusahaan memasok Segara Timber pada 2025, yang melaporkan menerima kayu bulat hutan alam dari izin konversi.</p>
<p>Di Kalimantan Timur, perusahaan hutan tanaman industri PT Wana Kaltim Lestari (WKL) membabat 503 hektare pada tahun yang sama, di konsesi yang 96 persennya merupakan habitat orangutan, lalu menjual kayunya ke KLAM.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>39</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>40</sup></a> Tak satu pun dari ketiga perusahaan itu menanggapi permintaan konfirmasi kami.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mau.gif" width="1920" height="1080" alt="Peta satelit beranimasi konsesi PT Mulia Agro Utama yang menunjukkan hilangnya hutan sejak 2021." loading="lazy" decoding="async"><figcaption><p>Deforestasi di konsesi PT Mulia Agro Utama, 2021–2026 © Auriga / Earthsight. Sumber citra: Sentinel-2 melalui Google Earth Engine</p></figcaption></figure>
<hr class="divider">
  </div>
</section>
</div>
<div class="chapter" id="chapter-2" data-chapter>
<section class="s-tom is-chapter is-dark">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-10-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-10.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0.15"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-xlarge"><strong>Bab 2.</strong></h2>
<p class="ts-large">Dari Hutan ke Pabrik</p>
  </div>
</section>
<section class="s-twocol text-first" data-twocol>
  <div class="tc-text">
<p class="ts-xxsmall"><strong>Menyusun Kepingan Rantai Pasok</strong></p>
<p>Tak ada satu pun data yang menunjukkan asal kayu lapis lauan di industri RV Amerika. Untuk melacaknya, kami harus menyusun rantai pasok itu keping demi keping.</p>
<p>Kami memulai penelusuran dari bagian tengah rantai pasok dengan mengidentifikasi perusahaan Indonesia yang paling banyak mengekspor kayu lapis lauan ke Amerika Serikat sepanjang 2025. Pertanyaan berikutnya adalah: dari mana kayu yang digunakan perusahaan tersebut berasal? Untuk menjawabnya, kami menelusuri laporan pemenuhan bahan baku industri dalam dokumen Rencana Pemenuhan Bahan Baku Industri Primer Hasil Hutan Kayu (RPBBI), yang wajib disampaikan perusahaan kepada pemerintah setiap bulan. Laporan ini memuat informasi mengenai konsesi pemasok kayu bulat, jenis kayu, serta volume kayu yang dibeli oleh pabrik. Berbekal informasi tersebut, kami memetakan konsesi para pemasok dan menganalisis citra satelit untuk mengukur luas kehilangan tutupan hutan di wilayah tersebut.</p>
<p>Namun, jejak dalam dokumen itu tidak lengkap. Untuk menambalnya, sekaligus menguji apakah dokumen sesuai kenyataan, kami menganalisa citra satelit dan kemudian melakukan verifikasi lapangan. Verifikasi di lapangan termasuk pengambilan foto udara menggunakan pesawat nirawak (drone), terutama di lokasi-lokasi yang teridentifikasi mengalami deforestasi.</p>
<p class="ts-xxsmall"><strong>Membaca Kayu Bulat</strong></p>
<p>Lokasi sasaran pertama tim lapangan adalah pabrik-pabrik itu sendiri. Kami tahu, jika bisa melihat kayu yang menumpuk di tempat penimbunan kayu industri, kami bisa memastikan asal-usulnya. Berdasarkan aturan legalitas dan ketertelusuran kayu di Indonesia, kayu yang diperdagangkan wajib dipasangi label kuning dengan kode batang (barcode) yang mencatat asal-usulnya, termasuk nama konsesi tempat kayu itu ditebang. Jika tim bisa membaca label itu, kami bisa menghubungkan kayu di pabrik langsung ke hutan asalnya.</p>
<p>Pabrik KLAM berada di tepi Sungai Mahakam di Samarinda, Kalimantan Timur, kayu log dari konsesi lewat melalui jalur sungai. Tim mendekati tempat penimbunan kayu dengan perahu, sehingga bisa melihat dari dekat kayu-kayu yang mengapung beserta labelnya. Kami kembali beberapa kali sepanjang 2026 untuk memetakan kayu apa saja yang diterima pabrik itu.</p>
<p>Pada Juli 2026, tim memotret kayu bulat di kolam kayu KLAM dengan label bertuliskan ISM, bukti baru bahwa konsesi itu masih memasok KLAM hingga 2026, sementara pembabatan hutan terus berlangsung.</p>
<p>Tim juga menelusuri pengiriman kayu ke pabrik menggunakan metode open-source intelligence (OSINT), dengan memanfaatkan data pelacakan kapal dari Global Fishing Watch. Kayu diangkut menggunakan tongkang yang ditarik oleh kapal penarik tongkang. Kapal-kapal ini memancarkan sinyal posisi selama berlayar, sehingga pergerakannya dapat ditelusuri melalui data pelacakan kapal. Kami kemudian mencocokkan data tersebut dengan laporan audit ISM tertanggal April 2026, yakni ringkasan publik hasil pemeriksaan rutin yang wajib dijalani pemegang konsesi dalam kerangka Sistem Verifikasi Legalitas Kayu (SVLK) Indonesia. Laporan itu mencatat penjualan 4.419 m³ kayu kepada KLAM pada 29 Januari 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>41</sup></a> Data pelacakan kapal memungkinkan kami merekonstruksi perjalanan pengiriman tersebut: pada akhir Januari, sebuah kapal penarik tongkang milik ISM berangkat dari dermaga pemuatan kayu perusahaan dan tiba di pabrik KLAM di Samarinda lima hari kemudian.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>42</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/vessel-track-labelled.png" width="642" height="761" alt="Peta pelacakan kapal yang menunjukkan rute sebuah kapal tunda dari tempat pemuatan kayu PT ISM ke pabrik PT KLAM, dengan citra satelit jarak dekat kedua lokasi." loading="lazy" decoding="async"><figcaption><p>Pelacakan jarak jauh pergerakan kapal tunda TB KUS 01 dari konsesi PT Indosubur Sukses Makmur ke pabrik Kayu Lapis Asli Murni antara Januari dan Februari 2026 © Auriga / Earthsight</p></figcaption></figure>
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-2.jpg" width="2380" height="2952" alt="Foto jarak dekat ujung kayu bulat yang ditandai label barcode kuning." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-2.5.jpg" width="1743" height="2162" alt="Ujung kayu bulat yang ditandai label barcode kuning." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-3.jpg" width="882" height="1094" alt="Foto jarak dekat label barcode kuning pada kayu bulat yang mencantumkan nama PT Indosubur Sukses Makmur." loading="lazy" decoding="async"></figure>
    </div>
  </div>
</section>
<section class="s-tom is-band is-light">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond.jpg" width="2256" height="1267" alt="Kayu bulat mengapung di logpond KLAM di Sungai Mahakam." loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
</section>
<section class="s-text two-up">
  <div class="col"><p class="ts-xxsmall"><strong>Membuntuti Truk</strong></p>
<p>Aksha Karunia adalah sasaran yang lebih sulit. Pabriknya di Jombang, Jawa Timur, berada jauh dari pantai dengan tembok tinggi dan penjagaan ketat. Menunggu truk masuk di luar pabrik tak banyak membuahkan hasil, sehingga tim menelusuri rute kayu itu secara mundur.</p>
<p>Kami memusatkan perhatian pada sebuah dermaga jetty di kabupaten Gresik. Kami menduga kayu yang dikapalkan dari Kalimantan dibongkar di sana sebelum diangkut lewat jalan darat ke pabrik-pabrik kayu lapis. Tim berjaga di titik-titik kunci di sepanjang rute truk yang mungkin dilalui, membuntuti kendaraan yang kami yakini menuju Aksha Karunia, dan memotret ciri-ciri pengenalnya sebisa mungkin.</p>
<p>Pada Juni 2026, tim mengikuti sebuah truk yang melaju ke selatan dari Gresik dengan muatan enam batang kayu bulat besar. Label berkode batang pada salah satu kayu membuka peluang temuan. Pemindaian label itu memastikan muatan tersebut menuju Aksha Karunia. Namun, catatan daringnya menyebut perusahaan perantara sebagai penanggung jawab kayu, sehingga asal-usul sebenarnya masih kabur.</p>
<p>Jejaknya tak berhenti di situ. Setiap batang kayu dalam sistem penatausahaan kayu Indonesia punya nomor identitas sendiri. Dokumen angkutan truk itu mencantumkan lima batang kayu, dan nomor kelimanya muncul dalam daftar 1.096 batang (3.773 m³) yang dibeli perantara itu, PT Cipayung Jaya Timberindo, dari ISM, konsesi yang sama yang memasok KLAM, pada 27 April 2026 lalu dikapalkan ke Gresik.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>43</sup></a> Truk yang kami buntuti kemungkinan bukan satu-satunya yang mengangkut kayu ISM. Pada 2 dan 6 Juni 2026, Cipayung mengirimkan 130 muatan berisi tepat 1.096 batang dengan total volume tepat 3.773 m³, jumlah batang dan volume yang persis sama dengan yang dibelinya dari ISM.</p></div>
  <div class="col"><figure class="inline-media is-video size-100"><div class="video-frame"><video width="720" height="1280" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-11-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-11.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Jeda video" data-video-toggle></button></div><figcaption><p>Membuntuti truk pengangkut kayu dari PT Indosubur Sukses Makmur yang menuju pabrik Aksha Karunia, Gresik, Jawa Timur, Juni 2026 © Auriga / Earthsight</p></figcaption></figure></div>
</section>
<section class="s-text">
  <div class="col-8">
<p>Sebelas di antara pengiriman itu, dengan total 361 m³, dikirim ke Aksha Karunia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>44</sup></a> Dalam balasan emailnya, Cipayung menyanggah membeli kayu secara langsung dari ISM, menyatakan transaksi tersebut dilakukan oleh perantara.</p>
<p>Di sisi lain, Aksha Karunia mengatakan kepada Earthsight dan Auriga bahwa mereka tidak punya hubungan bisnis dengan ISM pada 2026, dan kayunya berasal dari konsesi yang legalitasnya terverifikasi. Perusahaan itu menyebut, ketika pasokan seret, mereka juga membeli dari pabrik lain, dan akan mengecek persoalan ini ke Cipayung Jaya Timberindo. Mereka menambahkan akan lebih selektif dan memeriksa lebih teliti asal-usul kayu yang dibeli dari pihak ketiga.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>45</sup></a></p>
<p>Jawaban itu mengisyaratkan bahwa, sampai kami mempersoalkannya, perusahaan tersebut tak pernah memeriksa dari mana kayu ini berasal.</p>
<p>Secara keseluruhan, KLAM, Aksha Karunia, dan Segara Timber menguasai 38 persen ekspor kayu lapis lauan Indonesia ke Amerika Serikat pada 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>46</sup></a> Investigasi kami mengungkap bahwa ketiganya membeli kayu deforestasi pada 2025, 2026, atau keduanya.</p>
  </div>
</section>
<section class="s-gallery" aria-label="Foto-foto dari investigasi lapangan" data-gallery>
  <div class="gal-track" tabindex="0">
      <figure class="gal-cell"><img src="/mockups/off-track/assets/img/img-3280.jpg" width="2276" height="1280" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell"><img src="/mockups/off-track/assets/img/following-truck-to-aksha-karunia.jpg" width="2263" height="1271" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell is-wide"><img src="/mockups/off-track/assets/img/following-trucks-scoping-in-gresik.jpg" width="2431" height="1624" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell"><img src="/mockups/off-track/assets/img/barcode-on-truck-going-to-aksha-karunia.jpg" width="2267" height="1273" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell"><img src="/mockups/off-track/assets/img/img-9348.jpg" width="2600" height="1460" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell is-wide"><img src="/mockups/off-track/assets/img/img-3272.jpg" width="2132" height="1199" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell is-wide"><img src="/mockups/off-track/assets/img/barcode-on-truck-going-to-aksha-karunia-close-up.jpg" width="2298" height="1290" alt="" loading="lazy" decoding="async"></figure>
      <figure class="gal-cell is-wide"><img src="/mockups/off-track/assets/img/following-trucks-scoping-in-gresik-2.jpg" width="2254" height="1506" alt="" loading="lazy" decoding="async"></figure>
  </div>
  <button class="gal-btn gal-prev" type="button" aria-label="Foto sebelumnya" data-gal-prev><svg viewBox="0 0 320 512" aria-hidden="true"><path d="M18.7 256l22.6 22.6 160 160L224 461.3 269.3 416l-22.6-22.6L109.3 256 246.6 118.6 269.3 96 224 50.7 201.4 73.4l-160 160L18.7 256z"/></svg></button>
  <button class="gal-btn gal-next" type="button" aria-label="Foto berikutnya" data-gal-next><svg viewBox="0 0 320 512" aria-hidden="true"><path d="M301.3 256l-22.6 22.6-160 160L96 461.3 50.7 416l22.6-22.6L210.7 256 73.4 118.6 50.7 96 96 50.7l22.6 22.6 160 160L301.3 256z"/></svg></button>
</section>
<section class="s-text">
  <div class="col-10">
<figure class="inline-media size-100"><img src="/mockups/off-track/assets/img/pie-v4-id.jpg" width="1800" height="1280" alt="Diagram donat: tiga pabrik yang terkait dengan pembabatan hutan memasok 38% ekspor kayu lapis lauan Indonesia ke AS pada 2025. Aksha Karunia 27%, Segara Timber 6%, Kayu Lapis Asli Murni 5%, lainnya 62%." loading="lazy" decoding="async"></figure>
  </div>
</section>
<section class="s-twocol media-first" data-twocol>
  <div class="tc-text">
<p class="ts-xxsmall"><strong>Kerajaan Salim Group</strong></p>
<p>Perusahaan-perusahaan yang terhubung Salim Group muncul di sejumlah titik dalam rantai pasok yang kami telusuri. Salim Group adalah salah satu imperium bisnis paling berkuasa di Indonesia, yang perusahaan makanannya, Indofood, memproduksi Indomie, salah satu merek mie instan paling terkenal di dunia.</p>
<p>Perusahaan kayu PT Wana Kaltim Lestari (WKL), yang tercatat membabat 503 hektare habitat orangutan sepanjang 2025, merupakan bagian dari jaringan perusahaan kehutanan yang kepemilikannya terhubung dengan bisnis perkebunan Indofood melalui sejumlah entitas perusahaan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>47</sup></a> Direktur utama WKL, Soenardi Winarto, juga menjabat direktur KLAM, sementara Axton Salim, putra pemimpin grup Anthoni Salim, menjadi dewan komisaris WKL, yang mengawasi jajaran manajemennya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>48</sup></a></p>
<p>Keterkaitan dengan Salim Group juga terlihat melalui Eddy Sanusi, direktur utama ISM yang turut memimpin sejumlah perusahaan terafiliasi dengan grup tersebut. Sepanjang 2025, kedua konsesi itu memasok kayu hasil deforestasi kepada KLAM, pabrik kayu lapis yang terafiliasi dengan Salim Group. Kayu tersebut kemudian diolah di pabrik sebelum produknya diekspor ke Amerika Serikat. Dengan demikian, rantai pasok ini dapat menjadi petunjuk keterhubungan bisnis dalam lingkaran perusahaan terkait Salim Group, mulai dari konsesi hutan hingga pengolahan kayu di pabrik. Menurut Forbes, Anthoni Salim dan keluarganya menempati posisi kelima dalam daftar orang terkaya di Indonesia pada Desember 2025, dengan total kekayaan mencapai US$13,6 miliar.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>49</sup></a></p>
<p>Grup ini juga dekat dengan penguasa. Pada Februari 2026, Anthoni Salim termasuk di antara lima taipan terkemuka yang bertemu Presiden Prabowo Subianto di kediaman pribadinya untuk membahas kerjasama pemerintah dan dunia usaha.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>50</sup></a> Kedekatan semacam ini memunculkan pertanyaan yang lebih luas: sejauh mana korporasi paling berkuasa di Indonesia bisa dimintai pertanggungjawaban.</p>
<hr class="divider">
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/signal-2026-11-10-15-02-25-731-003.jpg" width="1012" height="1591" alt="Bungkus-bungkus mi instan Indomie di rak supermarket." loading="lazy" decoding="async"></figure>
    </div>
  </div>
</section>
</div>
<div class="chapter" id="chapter-3" data-chapter>
<section class="s-tom is-chapter is-dark">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/rv-utah-4-2.jpg" width="1600" height="1204" alt="" loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0.4"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-xlarge"><strong>Bab 3.</strong></h2>
<p class="ts-large">Di Balik Dinding</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>“Peti meranti beroda”</strong></p>
<p>Di balik panel dinding sebagian besar RV Amerika, terselip selembar tipis kayu lapis tropis. Lauan, nama dagang di Amerika untuk kayu lapis berbahan meranti, dipakai untuk dinding, lantai, dan plafon RV karena ringan, lentur, dan tahan air. Seorang ahli yang diwawancarai kelompok kampanye Amerika Mighty Earth menggambarkan RV sebagai “peti meranti beroda.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>51</sup></a> Satu RV bisa mengandung hingga 700 kaki persegi (sekitar 65 meter persegi) lauan. Asosiasi Industri RV menyatakan hampir semua RV menggunakan lauan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>52</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>53</sup></a></p>
<p>Produsen RV terbesar membenarkan hal ini. Jayco, milik Thor Industries, menyatakan bahwa RV-nya, termasuk model terlaris Jay Flight, dibuat dengan lauan. Brosur model Forester, Sunseeker, dan Viking dari Forest River mencantumkan lauan sebagai salah satu elemen atapnya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>54</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>55</sup></a></p>
<p>Sebagian produsen RV bahkan menyebut nama pemasoknya. Buku panduan garansi Brinkley RV mencantumkan MJB Wood, salah satu importir yang diulas dalam laporan ini, sebagai pembuat lantai slide-out untuk sedikitnya tiga modelnya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>56</sup></a> Panduan itu tidak menyebut bahan lantainya, tetapi MJB adalah salah satu importir lauan Indonesia terbesar di Amerika Serikat.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>57</sup></a> Brinkley RV menolak berkomentar.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/earthsight-unhappycampers-diagram-16x9-layered.jpg" width="750" height="422" alt="Ilustrasi trailer wisata (travel trailer) yang dipotong untuk memperlihatkan kayu lapis lauan di dinding dan lantainya." loading="lazy" decoding="async"><figcaption><p>Kayu lapis lauan banyak dipakai untuk dinding, plafon, dan lantai RV © Alice McCall</p></figcaption></figure>
<p>Industri RV bukan pemain kecil di pasar kayu tropis. Industri ini telah menyalip sektor perumahan sebagai konsumen kayu tropis terbesar di Amerika Serikat.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>58</sup></a> Seorang sumber industri memperkirakan sedikitnya sepertiga impor kayu lapis tropis Amerika masuk ke RV, dan data kepabeanan mengisyaratkan porsi sebenarnya mendekati separuh.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>59</sup></a></p>
  </div>
</section>
<section class="s-sp is-dark" style="--card-bg: rgba(34, 34, 34, 0.5)" data-scrollpoints>
  <div class="sp-stage">
    <div class="sp-blur" style="background-image:url('/mockups/off-track/assets/img/elkhart-great-lakes-lamination.jpg')" aria-hidden="true"></div>
    <div class="sp-tint" style="opacity:0.0" aria-hidden="true"></div>
    <div class="sp-media">
      <img class="sp-img" src="/mockups/off-track/assets/img/elkhart-great-lakes-lamination.jpg" width="4032" height="3024" alt="" loading="lazy" decoding="async">
      <div class="sp-hl" aria-hidden="true"></div>
    </div>
  </div>
  <div class="sp-steps">
    <div class="sp-step align-left" data-frame="{&quot;align&quot;: &quot;left&quot;}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Menelusuri Kayu Lapis</strong></p>
<p>Di samping jalur kereta api di Bristol, Indiana, Great Lakes Lamination mengolah kayu lapis impor menjadi panel untuk RV. Tepat di sebelahnya berdiri pabrik besar milik Thor Industries, produsen RV terbesar di dunia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>60</sup></a> Jalur kereta itu membentang dari Chicago, salah satu pintu masuk kepabeanan Amerika untuk kayu lapis Indonesia, menuju Elkhart, jantung industri RV Amerika. Pada 2025, sebagian kayu lapis yang tiba di Great Lakes Lamination berasal dari KLAM, pabrik yang membeli sebagian besar kayu bulatnya dari pembukaan hutan di Kalimantan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>61</sup></a> Pada September tahun itu, Thor menyebut Great Lakes Forest Products, sister company Great Lakes Lamination, sebagai salah satu dari 10 pemasok utamanya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>62</sup></a> Tak satu pun dari ketiga perusahaan itu menanggapi permintaan konfirmasi kami.</p>
<p class="ts-smallest">Keterangan gambar: <span class="c-white">Peti-peti kayu lapis di gudang milik Great Lakes Lamination di Bristol, Indiana, Juli 2026 © Mighty Earth</span></p>
      </div>
    </div>
    <div class="sp-step align-none is-empty" data-frame="{&quot;align&quot;: null, &quot;box&quot;: [19.9, 26.3, 70.8, 36.3], &quot;line&quot;: 4, &quot;darken&quot;: false}"></div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p>Ini hanyalah satu dari banyak jalur yang mengalirkan kayu dari hutan Kalimantan ke lini produksi produsen RV. Lebih dari separuh ekspor KLAM pada 2025 dikirim ke Amerika Serikat, kepada lima importir yang melayani industri RV: Tumac Lumber, MJB Wood, Wood Brokerage International, Far East American, dan Great Lakes Lamination.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>63</sup></a></p>
<p>Tumac Lumber, pembeli terbesar KLAM di Amerika pada 2025, mencantumkan produsen RV di antara pelanggan utama kayu lapis merantinya. Kepada Earthsight dan Auriga, perusahaan itu mengatakan berhenti membeli kayu lapis dari Asia Tenggara setelah 2025 dan tutup pada akhir tahun itu.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>64</sup></a> Wood Brokerage International dan Far East American secara terbuka memasarkan kayu lapis Indonesia kepada produsen RV dan produsen panel yang memasok mereka.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>65</sup></a> Keduanya tidak menanggapi permintaan konfirmasi kami.</p>
<p>MJB Wood telah memasok sedikitnya empat produsen RV, langsung maupun melalui produsen komponen. Perusahaan ini merupakan pemasok lauan terbesar Jayco dan memasok produsen komponen RV Patrick Industries serta Genesis Products, keduanya termasuk 10 pemasok terbesar Thor.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>66</sup></a> MJB Wood, Great Lakes Lamination, dan Genesis Products tidak menanggapi permintaan konfirmasi kami.</p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/pt-kayu-lapis-asli-murni-v10-id.jpg" width="2400" height="1525" alt="Diagram rantai pasok: kayu dari PT Indosubur Sukses Makmur, PT Wana Kaltim Lestari, dan PT Tridaya Hutan Lestari mengalir melalui PT Kayu Lapis Asli Murni ke importir AS (Tumac Lumber, MJB Wood, Wood Brokerage International, Far East American, Great Lakes Lamination), produsen suku cadang RV Patrick dan Genesis Products, lalu ke produsen RV Winnebago, Forest River, Thor, dan Brinkley." loading="lazy" decoding="async"><figcaption><p>Menelusuri kayu deforestasi dari Kalimantan ke industri RV Amerika melalui Kayu Lapis Asli Murni © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p>Segara Timber, yang pada 2025 memperoleh 46 persen kayunya dari pembukaan hutan, mengirim 78 persen ekspor kayu lapisnya tahun itu kepada satu pembeli: Argo Fine Imports, importir kayu lapis lauan Indonesia terbesar di Amerika Serikat.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>67</sup></a> Argo memasok Patrick Industries, yang selanjutnya memasok produsen RV Thor, Forest River, dan Winnebago.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>68</sup></a> Thor dan Forest River saja menyumbang 28 persen penjualan Patrick pada 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>69</sup></a> Segara Timber mengatakan kepada Earthsight dan Auriga bahwa dalam operasinya kayu bulat dari berbagai asal tidak dipisahkan, yang berarti produk apa pun yang dihasilkannya kemungkinan besar mengandung kayu deforestasi. Segara juga mengaku “tidak mengetahui ke mana Argo Fine Imports menjual produknya.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>70</sup></a> Argo tidak menanggapi permintaan konfirmasi kami.</p>
<p>Dengan data yang tersedia, kami tidak dapat membuktikan bahwa kendaraan tertentu di Amerika mengandung kayu dari konsesi tertentu di Indonesia. Namun, perusahaan-perusahaan pemasok produsen RV terbesar Amerika membeli kayu lapis dari pabrik yang memakai kayu deforestasi, dan tak satu pun produsen RV itu menunjukkan langkah untuk menjauhkan kayu tersebut dari kendaraan mereka.</p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/pt-segara-timber-v3-id.jpg" width="2400" height="1116" alt="Diagram rantai pasok: kayu dari PT Indosubur Sukses Makmur, PT Tanjung Redeb Hutani, PT Kaltim Bhumi Palma, dan PT Mulia Agro Utama mengalir melalui PT Segara Timber dan Argo Fine Imports ke Patrick Industries, lalu ke Thor, Winnebago, dan Forest River." loading="lazy" decoding="async"><figcaption><p>Menelusuri kayu deforestasi dari Kalimantan ke industri RV Amerika melalui Segara Timber © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Menjual Kegiatan Luar Ruangan</strong></p>
<p>Kampanye terbaru industri RV untuk mempromosikan RV sebagai sarana rekreasi, ‘Just Beyond Your Door’, menjanjikan warga Amerika “pelarian yang tenang di alam”, lengkap dengan gambar bentang alam yang memukau di setiap musim.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>71</sup></a> Menghabiskan waktu di alam dan menikmati alam bebas termasuk alasan utama warga Amerika membeli RV.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>72</sup></a></p>
<p>Namun, hutan dalam iklan-iklan itu bukan satu-satunya hutan yang menopang industri ini. Di balik dinding banyak RV terdapat kayu lapis dari hutan Kalimantan, yang diproduksi oleh industri yang terkait deforestasi skala besar. Laporan industri sendiri bungkam soal ini. Thor menyebut keberlanjutan sebagai fondasi bisnisnya. Namun, laporan keberlanjutan 2025-nya sama sekali tidak menyebut lauan atau kayu tropis.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>73</sup></a></p>
<p>Di tempat yang diwajibkan hukum, Thor memeriksa asal kayunya: di Eropa, anak perusahaannya, Erwin Hymer Group, telah menerapkan pemeriksaan untuk mematuhi undang-undang deforestasi Uni Eropa, termasuk mengumpulkan data lokasi tempat kayunya diproduksi. Laporan keberlanjutan perusahaan tidak menyebut pemeriksaan semacam itu di Amerika Serikat.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>74</sup></a> Laporan Patrick Industries 2025 hanya menyebut bahwa sebagian lokasinya bersertifikat untuk menjual kayu Forest Stewardship Council (FSC), tetapi juga tidak menyinggung lauan atau kayu tropis.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>75</sup></a></p>
<p>Produsen RV berutang pada hutan dan masyarakat Kalimantan, juga pada jutaan pelanggan yang membeli RV demi lebih dekat dengan alam, untuk memastikan kendaraan mereka tidak dibangun dari kehancuran alam. Lantas, mengapa setelah lebih dari setahun diperingatkan, mereka masih memakai kayu yang terkait deforestasi?</p>
<hr class="divider">
  </div>
</section>
</div>
<div class="chapter" id="chapter-4" data-chapter>
<section class="s-tom is-chapter is-dark">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/billboard-1-2.jpg" width="2164" height="1217" alt="" loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0.15"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-xlarge"><strong>Bab 4.</strong></h2>
<p class="ts-large">Bungkam di Elkhart</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Para Pegiat Ditolak</strong></p>
<p>Sejak <em>Unhappy Campers</em> terbit pada Agustus 2025, industri ini menghadapi tekanan dari segala penjuru. Kelompok kampanye Amerika Mighty Earth setahun penuh mengajak produsen RV duduk bersama. Mereka meminta bertemu Thor, Winnebago, Forest River, dan Patrick Industries. Semua perusahaan itu menolak atau tak membalas.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>76</sup></a></p>
<p>Pada Maret 2026, Mighty Earth mencoba membawa pesannya ke jalanan Elkhart, Indiana, kota kecil di kawasan Midwest yang menjadi jantung industri RV Amerika. Papan-papan reklame bermunculan di seantero kota dengan pesan yang lugas: “RV seharusnya tidak membunuh orangutan.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>77</sup></a></p>
<p>Pada Mei 2026, Mighty Earth kembali meningkatkan tekanan. Para pegiat menyerahkan hampir 100.000 tanda tangan petisi ke kantor pusat Thor, Forest River, dan Patrick Industries, serta ke kantor regional Winnebago, mendesak perusahaan-perusahaan itu memperoleh kayu dari sumber lestari. Lagi-lagi, tak satu pun eksekutif senior perusahaan itu bersedia menemui mereka, meski seorang perwakilan Winnebago menerima petisi tersebut. “Mereka cuma ingin cerita ini hilang, tapi justru makin membesar,” kata Mike Oles, direktur Mighty Earth untuk Indiana, kepada Earthsight. “Sekarang kami berbicara dengan anggota Kongres, bahkan Gubernur Indiana.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>78</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mighty-earth-petition-1.jpg" width="750" height="460" alt="Para pengampanye menyerahkan petisi di samping truk bertuliskan “Stop killing Indonesian rainforests for your RVs!”" loading="lazy" decoding="async"><figcaption><p>Para pegiat Mighty Earth menyerahkan petisi berisi hampir 100.000 tanda tangan ke kantor pusat Forest River, Elkhart, Indiana, Mei 2026 © Rachael Mercado Photography untuk Mighty Earth</p></figcaption></figure>
<p class="ts-xxsmall"><strong>Satu Jawaban, Tanpa Perubahan Kebijakan</strong></p>
<p>Winnebago satu-satunya perusahaan yang menanggapi kampanye Mighty Earth secara terbuka. Perusahaan itu mengatakan tengah bekerja sama dengan pemasok untuk menilai apakah bisa beralih ke kayu lapis meranti yang bersertifikat lestari dari skema pihak ketiga, tetapi menyinggung kendala biaya dan operasional.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>79</sup></a> Winnebago lalu menolak bertemu Mighty Earth dan hanya mengirim tanggapan tertulis.</p>
<p>Dalam tanggapan itu, Winnebago memaparkan rencana untuk memakai lebih banyak material komposit dan lebih sedikit lauan serta kayu lapis tropis berisiko tinggi lainnya, dengan pengurangan lanjutan sepanjang 2026. Untuk lauan yang masih dipakai, perusahaan itu mengatakan sedang mempertimbangkan kayu bersertifikat lestari dari Forest Stewardship Council (FSC), dan bahwa pemasoknya bisa menelusuri kayu hingga ke pabrik pembuatnya.</p>
<p>Pada Oktober 2026, Winnebago merespon Earthsight dan Auriga, mengatakan ketergantungannya pada lauan telah “menurun secara berarti” berkat penggantian material. Perusahaan itu tidak menyertakan angka. Winnebago menyatakan masih mengevaluasi kayu bersertifikat FSC “jika layak secara komersial dan memungkinkan secara operasional.” Perkiraan kami menunjukkan tambahan biaya untuk hanya memakai kayu bersertifikat FSC cuma US$20 per RV (lihat <a href="#chapter-5">Bab 5</a>). Winnebago menyatakan penting untuk membedakan antara kekhawatiran soal “praktik pengadaan di hulu” dan apa yang bisa dibuktikan tentang material dalam produknya sendiri.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>80</sup></a></p>
<p>Namun, perusahaan itu tak diketahui mengubah kebijakan pengadaannya. Thor, Forest River, dan Patrick Industries tidak menanggapi permintaan konfirmasi kami.</p>
  </div>
</section>
<section class="s-tom is-band is-dark">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/billboard-2.jpg" width="2145" height="1207" alt="" loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
</section>
<section class="s-twocol text-first" data-twocol>
  <div class="tc-text">
<p class="ts-xxsmall"><strong>Pertanyaan dari Wall Street dan Washington</strong></p>
<p>Pertanyaan tak hanya datang dari para pegiat. Dalam sesi tanya-jawab dengan investor untuk kuartal pertama tahun buku 2026, Thor Industries ditanya soal keberlanjutan pasokan lauannya. Thor tidak berkomitmen menghapus kayu yang terkait deforestasi. Sebaliknya, perusahaan itu menyebut bahwa “perubahan tarif baru-baru ini dengan sendirinya menggeser pasar dari kayu lapis lauan.”</p>
<p>Thor menyinggung sertifikasi dan pemeriksaan tambahan terhadap pemasok asing. Perusahaan itu juga menyebut kepatuhannya pada hukum Amerika seperti Lacey Act, yang tidak mencakup kayu dari hutan yang dibuka secara legal. Thor mengatakan tidak membuka “rincian pengadaan yang terperinci,” sehingga para pemegang sahamnya tak punya cara untuk memeriksa rantai pasok atau menguji klaim lingkungan perusahaan secara mandiri. .<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>81</sup></a></p>
<p>Pada Oktober 2026, persoalan ini sampai ke Washington. Anggota DPR Andrea Salinas dan Senator Cory Booker memimpin delapan anggota Kongres mendesak Thor, Forest River, Winnebago, dan Patrick Industries membersihkan rantai pasok mereka dari kayu yang terkait deforestasi.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>82</sup></a> Mereka meminta perusahaan-perusahaan itu mewajibkan sertifikasi independen untuk seluruh kayunya dan mempercepat peralihan ke kayu keras domestik atau material komposit. Intervensi ini menambah bobot Kongres pada kekhawatiran yang telah disuarakan pegiat, jurnalis, dan investor selama lebih dari setahun.</p>
<p class="ts-xxsmall"><strong>Melobi, bukan Berbenah</strong></p>
<p>Ketika para pegiat mendesak produsen RV membersihkan rantai pasoknya, industri ini justru sibuk bertempur di medan lain: menjaga agar lauan Indonesia tetap murah. Sepanjang tahun lalu, kebijakan perdagangan Amerika membuat harga kayu lapis itu jauh lebih mahal. Pada Oktober 2025, lauan asal Indonesia dikenai tarif baru 19 persen dibawah skema tarif “resiprokal” pemerintahan Trump.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>83</sup></a></p>
<p>Pada saat yang sama, produsen kayu lapis domestik Amerika berhasil membujuk pemerintah untuk menyelidiki apakah kayu lapis dari Indonesia, China, dan Vietnam dijual di Amerika dengan harga terlalu rendah dan disokong subsidi pemerintah yang tidak adil.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>84</sup></a> Pada Juli 2026, Departemen Perdagangan Amerika menetapkan bea antidumping dan bea imbalan, yakni pungutan tambahan untuk mengimbangi harga dan subsidi yang tidak adil, atas kayu lapis Indonesia, termasuk lauan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>85</sup></a></p>
<p>Asosiasi Industri RV (RVIA) melawan di setiap tahap, dengan hasil beragam. Asosiasi itu bekerja sama dengan anggota Kongres dan Departemen Perdagangan agar lauan dikecualikan dari tarif resiprokal, dan perjanjian dagang Amerika-Indonesia yang diteken pada Februari 2026 benar-benar melakukannya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>86</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>87</sup></a></p>
<p>Pada Juli 2026, Amerika memberlakukan tarif baru 10 persen atas impor dari Indonesia dan 59 negara lain karena dinilai gagal mencegah barang hasil kerja paksa masuk ke pasar mereka. RVIA kembali melobi pejabat perdagangan Amerika, dan lauan pun dikecualikan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>88</sup></a></p>
<p>Bea antidumping dan bea imbalan ternyata lebih sulit dihindari. RVIA meminta Departemen Perdagangan mengecualikan lauan, dan dalam sidang Komisi Perdagangan Internasional Amerika (USITC) pada Juli 2026 berargumen bahwa kayu lapis tropis tipis yang dipakai di RV tidak bersaing dengan kayu lapis buatan Amerika.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>89</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>90</sup></a> Keduanya menolak: Departemen Perdagangan tetap memasukkan lauan dalam cakupan bea, dan komisi itu memasukkannya dalam putusan akhir pada Agustus 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>91</sup></a></p>
<p>Sepanjang waktu itu, energi industri dicurahkan untuk menjaga agar kayu keras tropis tetap murah dan tersedia, bukan untuk membereskan kehancuran di baliknya.</p>
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/1.jpg" width="1080" height="1350" alt="Surat dari anggota Kongres, halaman 1." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/2.jpg" width="1080" height="1350" alt="Surat dari anggota Kongres, halaman 2." loading="lazy" decoding="async"></figure>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Duta Besar untuk Perdagangan Kayu</strong></p>
<p>Perdagangan kayu juga berkelindan dengan kekuasaan politik di Indonesia. Pada Mei 2026, Kedutaan Besar Indonesia di Washington menggelar acara bersama Kementerian Kehutanan dan Asosiasi Pengusaha Hutan Indonesia (APHI) untuk memperluas akses pasar Amerika bagi produk hasil hutan Indonesia, termasuk yang dipakai untuk membangun RV.</p>
<p>Saat membuka acara itu, Duta Besar Indonesia untuk Amerika Serikat, Indroyono Soesilo, menekankan pentingnya perdagangan ini dengan mengutip angka yang pertama kali dipublikasikan Earthsight: industri RV Amerika memakai sekitar 500 pohon tropis per hari, sebagian besar dari Indonesia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>92</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>93</sup></a></p>
<p>Soesilo adalah pemimpin APHI, yang mewakili ratusan pemegang konsesi hutan, sejak 2016 dan terpilih kembali pada Desember 2021.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>94</sup></a> Ia mundur pada 2025, ketika ia diangkat menjadi duta besar.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>95</sup></a> Perpindahannya dari memimpin asosiasi industri menjadi diplomat yang mempromosikan ekspor industri tersebut memunculkan pertanyaan tentang potensi benturan antara kepentingan industri dan kepentingan publik atas pengelolaan hutan yang bertanggung jawab.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mof-slides-indonesian-embassy-us-event-rv-industry.png" width="750" height="424" alt="Salindia Kementerian Kehutanan Indonesia yang mempromosikan produk kayu Indonesia kepada industri RV AS." loading="lazy" decoding="async"><figcaption><p>Salindia presentasi Kementerian Kehutanan Indonesia yang menyoroti pemakaian kayu lapis lauan Indonesia dalam pembuatan RV Amerika, pada acara yang digelar Kedutaan Besar Indonesia di Washington, DC © Kementerian Kehutanan Indonesia</p></figcaption></figure>
<hr class="divider">
  </div>
</section>
</div>
<div class="chapter" id="chapter-5" data-chapter>
<section class="s-tom is-chapter is-dark">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-8-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-8.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0.15"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-xlarge"><strong>Bab 5.</strong></h2>
<p class="ts-large">Cara Membuat yang Lebih Baik</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Alternatif itu Ada</strong></p>
<p>Selama bertahun-tahun, industri RV berdalih tak punya pilihan selain memakai lauan. Asosiasi dagangnya, RVIA, menyebut lauan memiliki “sifat unik” yang esensial dalam pembuatan RV dan “tidak ada alternatifnya di dalam negeri.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>96</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>97</sup></a></p>
<p>Bukti justru menunjukkan sebaliknya. Panel komposit sudah menawarkan alternatif. Azdel, yang memproduksi panel komposit untuk RV dengan merek Azdel Onboard, menyatakan panelnya kira-kira setengah bobot lauan pada ketebalan yang sama, meredam bising, dan “tidak memerlukan deforestasi” untuk memproduksinya.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>98</sup></a> Kendaraan yang lebih ringan juga lebih hemat bahan bakar.</p>
<p>Pada Desember 2021, Thor Industries membeli Elkhart Composites melalui anak perusahaannya, Airxcel, dengan dalih panel kompositnya akan mengurangi ketergantungan industri pada dinding samping berbahan lauan. Kepala eksekutif Thor, Bob Martin, menyebut panel itu “solusi yang jauh lebih berkelanjutan dibandingkan dinding samping berbasis lauan tradisional” dan mengakui bahwa “selama puluhan tahun, industri RV memperoleh kayu lauan dari hutan kayu keras tropis yang terus dieksploitasi berlebihan.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>99</sup></a> Thor menjual Elkhart Composites kepada Patrick Industries pada Februari 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>100</sup></a></p>
<p class="ts-xxsmall"><strong>Harga, Satu-satunya Pertimbangan</strong></p>
<p>Jika komposit lebih ringan dan tidak mendorong pembabatan hutan, mengapa industri ini masih begitu bergantung pada lauan?</p>
<p>Tony Barthel, mantan karyawan diler RV yang kini mengulas RV dan produk terkait, menyatakannya terus terang dalam artikel untuk RVTravel pada Mei 2026: “intinya, lauan itu murah.” Industri RV, tulisnya, “lebih didorong oleh angka ketimbang hal lainnya.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>101</sup></a></p>
<p>Para eksekutif Patrick Industries, saat ini memiliki Elkhart Composites, menyampaikan hal serupa. Pada Juli 2026, presiden Patrick, Jeff Rodino, menunjuk bea antidumping dan bea imbalan baru atas kayu lapis lauan dari Indonesia di hadapan investor. Dalam kesempatan yang sama, kepala eksekutif Andy Nemeth mengatakan, jika harga kayu lapis melampaui harga komposit, perusahaan memperkirakan pelanggan akan mulai beralih.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>102</sup></a> Komentar Patrick mengisyaratkan bahwa jika industri ini meninggalkan lauan, alasannya adalah bea dagang yang mendongkrak harga, bukan kerusakan yang ditimbulkannya pada hutan.</p>
<p class="ts-xxsmall"><strong>Harga Murah untuk Pengadaan yang Bertanggung Jawab</strong></p>
<p>Walaupun perusahaan memilih tetap memakai lauan, mereka bisa mengambil langkah sederhana menuju keberlanjutan, mewajibkan lauan itu bersertifikat lestari dari Forest Stewardship Council (FSC), skema sertifikasi kayu terkemuka di dunia.</p>
<p>Peritel besar Amerika sudah menuntut standar semacam ini. Pada Januari 2024, The Home Depot mengumumkan kebijakan pembelian kayu baru yang mewajibkan sertifikasi keberlanjutan pihak ketiga yang independen untuk semua kayu dalam produknya yang ditebang di Kalimantan atau Sumatra.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>103</sup></a> Lowe’s menggolongkan Indonesia sebagai negara berisiko tinggi dan mewajibkan kayu dari wilayah berisiko tinggi bersertifikat FSC.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>104</sup></a> Sebagai konsumen kayu tropis terbesar di Amerika, industri RV semestinya memenuhi standar yang sama.</p>
<p>Sertifikasi saja tidak cukup. Beralih ke kayu bersertifikat FSC bisa jadi hanya memindahkan kerusakan ke tempat lain. Di Papua, rumah bagi sebagian bentang hutan utuh terakhir di Asia, di mana menghampar hutan luas yang tak pernah tersentuh aktivitas industri, citra satelit memperlihatkan penebangan bersertifikat FSC merangsek jauh ke dalam hutan hujan perawan dan menimbulkan kerusakan yang nyata dan besar.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>105</sup></a> Jika produsen RV merespons tekanan dengan membeli lauan bersertifikat dari Papua dan wilayah berisiko tinggi lainnya, mereka hanya menukar satu bentuk penghancuran hutan dengan bentuk lainnya.</p>
<p>Biaya untuk melakukan perubahan ini sebenarnya sangat kecil. Kami memperkirakan bahwa jika produsen RV mewajibkan penggunaan kayu lauan yang memiliki sertifikat FSC (sertifikasi kayu yang berasal dari sumber yang dikelola secara bertanggung jawab), harga rata-rata sebuah RV hanya akan naik paling banyak US$20.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>106</sup></a> Bahkan, produsen sebenarnya bisa menanggung sendiri biaya tambahan tersebut sehingga harga jual RV kepada konsumen tidak perlu naik. Bagi perusahaan Thor, menanggung biaya ini akan memakan dana maksimal sebesar $2,71 juta untuk seluruh kendaraan rekreasi (RV) baru yang terjual di Amerika Serikat dan Kanada pada tahun 2025—atau sekitar 1 persen dari laba perusahaan yang mencapai $258,56 juta.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>107</sup></a></p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/rv-graphic-v2-id.jpg" width="2400" height="1706" alt="Infografik: tiga perusahaan mendominasi pasar kendaraan rekreasi (RV) di AS. Thor Industries (39%), Forest River (36%), dan Winnebago (9%) memproduksi 84% dari seluruh RV baru yang terjual di AS dan Kanada pada 2025." loading="lazy" decoding="async"><figcaption><p>Thor, Forest River, dan Winnebago menguasai 84% pasar RV Amerika Utara © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Legal Saja Tidak Cukup</strong></p>
<p>Selain aktivitas penebangan hutan yang dilakukan oleh TRH, sebagian besar kerusakan hutan yang berkaitan dengan industri RV sebenarnya masih diizinkan oleh hukum di Indonesia. Hal ini karena pemerintah Indonesia memperbolehkan perusahaan membuka hutan alam untuk dijadikan perkebunan kayu maupun perkebunan kelapa sawit. Namun, kegiatan yang legal atau memiliki izin resmi bukan berarti otomatis ramah lingkungan dan berkelanjutan. Meskipun dilakukan sesuai dengan peraturan yang berlaku, pembukaan hutan tersebut tetap dapat menyebabkan kerusakan dan hilangnya hutan alam secara permanen, termasuk hutan-hutan yang memiliki keanekaragaman hayati tinggi dan sangat penting bagi kelestarian lingkungan dunia.</p>
<p>Tanggapan pabrik-pabrik atas temuan investigasi kami menunjukkan mengapa ini penting. Segara Timber dan Aksha Karunia sama-sama mengatakan bahwa pemeriksaan mereka terhadap pemasok berhenti pada legalitas: izin yang sah, dokumen angkutan, dan sertifikat legalitas kayu. Segara menyatakan akan membeli kayu dari pemasok mana pun yang dokumennya lengkap, dan bahwa mereka “tidak tahu bagaimana perusahaan pemegang konsesi hutan mengelola operasinya.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>108</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>109</sup></a> Tak satu pun dari kedua perusahaan menyebut adanya kebijakan untuk menghindari kayu dari pembukaan hutan, dan tak satu pun pernah memublikasikannya. Selama dokumen legalnya beres, kayu dari hutan yang hancur melenggang lolos dari sistem tanpa diperiksa.</p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-13-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-13.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Jeda video" data-video-toggle></button></div><figcaption><p>Aksha Karunia Mill, eksportir kayu lapis lauan terbesar dari Indonesia ke Amerika Serikat, memperoleh kayu deforestasi pada 2026. Jombang, Jawa Timur, Agustus 2026 © Auriga / Earthsight</p></figcaption></figure>
<p>Importir bisa saja meminta pabrik untuk tidak memasukkan kayu dari hutan yang dibabat ke dalam pesanan mereka. Namun, Segara Timber mengaku mencampur semua kayu hutan alam yang dibelinya, dari mana pun asalnya. Kayu dari hutan hujan yang dibabat pun bisa berakhir di lembar kayu lapis mana pun, termasuk yang dikirim ke Amerika.</p>
<p>Karena pabrik mencampur kayu dari berbagai sumber, atau tak mampu membuktikan bahwa mereka memisahkannya, importir hanya punya satu pilihan aman: berhenti sama sekali membeli dari pabrik yang memakai kayu dari hutan yang dibabat. Ini juga mudah diperiksa. Pabrik sudah melaporkan kepada pemerintah Indonesia tentang konsesi mana saja yang memasok kayu bulat mereka, jadi importir hanya perlu meminta untuk melihat catatan tersebut.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>110</sup></a> Membandingkannya dengan citra satelit dan laporan LSM akan menunjukkan konsesi mana yang membuka hutan, begitu pula rincian dalam laporan pemenuhan bahan baku itu sendiri, yang mencatat kayu bulat dari izin konversi secara terpisah dari kayu hasil tebang pilih atau hutan tanaman.</p>
<p>Regulator di sejumlah pasar mulai menutup celah yang meloloskan kayu hasil deforestasi yang merusak meski legal. Mulai 30 Desember 2026, Regulasi Deforestasi Uni Eropa (EUDR) akan mewajibkan perusahaan yang menjual produk kayu di Uni Eropa untuk membuktikan bahwa produk itu diproduksi secara legal sekaligus tidak berasal dari lahan yang dideforestasi atau didegradasi setelah 31 Desember 2020.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>111</sup></a></p>
<p>Aturan yang sama akan berlaku bagi enam komoditas lain, termasuk minyak sawit, kakao, dan kopi. Mematuhi hukum setempat di negara produsen tidak lagi cukup. Produk dari hutan yang dihancurkan setelah 2020 akan dilarang masuk pasar UE, sekalipun pembabatannya legal.</p>
<p>Amerika Serikat belum punya undang-undang serupa. Instrumen utamanya, Lacey Act, melarang impor dan penjualan kayu hasil tebangan ilegal, tetapi tidak menjangkau kayu dari hutan yang dibuka secara legal. Sebuah rancangan undang-undang yang diajukan ke Kongres pada Mei 2026, Trade Responsibly for Environmental Emissions (TREE) Act, akan mengubah hal itu.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>112</sup></a> Mulai 2029, RUU ini akan melarang impor dan penjualan produk yang terkait deforestasi setelah 2020, legal maupun tidak, serta mewajibkan importir memeriksa dan melaporkan asal-usul produk tersebut.</p>
<p>Aturan ini akan memberi Amerika kerangka yang kurang lebih mirip dengan EUDR. Peluang lolosnya RUU ini di Kongres saat ini belum pasti, tetapi RUU tersebut menawarkan model yang jelas untuk menutup celah yang diungkap temuan kami.</p>
<p>Sementara Amerika mempertimbangkan undang-undang yang lebih tegas ala EUDR yang menjangkau deforestasi legal maupun ilegal, negara itu semestinya menegakkan undang-undang yang sudah ada. Departemen Kehakiman harus menyelidiki perusahaan-perusahaan yang kami kaitkan dengan pembalakan TRH, yakni Northwest Hardwoods, Affiliated Resources, dan Canusa Wood Products, atas dugaan pelanggaran Lacey Act. Departemen itu juga harus menyelidiki perusahaan-perusahaan, termasuk produsen RV, yang membeli lauan dari mereka.</p>
<p class="ts-xxsmall"><strong>Industri tak Perlu Menunggu</strong></p>
<p>Dengan minimnya kemauan politik untuk aturan lingkungan baru di Amerika, industri RV tak bisa mengandalkan regulasi untuk memaksakan perubahan, dan memang tidak perlu. Hanya tiga perusahaan, yakni Thor, Forest River, dan Winnebago, menguasai 84 persen penjualan RV baru di Amerika Serikat dan Kanada pada 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>113</sup></a> Keputusan di tiga ruang rapat direksi saja bisa merombak rantai pasok seluruh industri. Alternatif pengganti kayu lapis Indonesia sudah tersedia. Biaya menuju keberlanjutan hanya secuil dari laba mereka. Dan perusahaan pertama yang bergerak akan tampil menonjol di mata banyak pelanggan yang membeli RV demi lebih dekat dengan alam dan peduli pada kelestariannya. Yang belum ada hanyalah keputusan untuk bertindak.</p>
<hr class="divider">
  </div>
</section>
</div>
<div class="chapter" id="recommendations" data-chapter>
<section class="s-sp is-light" style="--card-bg: rgba(255, 255, 255, 0.85)" data-scrollpoints>
  <div class="sp-stage">
    <div class="sp-blur" style="background-image:url('/mockups/off-track/assets/img/screenshot-2026-11-18-111437.png')" aria-hidden="true"></div>
    <div class="sp-tint" style="opacity:0.1" aria-hidden="true"></div>
    <div class="sp-media">
      <img class="sp-img" src="/mockups/off-track/assets/img/screenshot-2026-11-18-111437.png" width="1536" height="900" alt="Kolase foto: sebuah RV, sebuah pabrik kayu, Bursa Efek New York, bendera AS, RV-RV di bumi perkemahan, Gedung Capitol AS, dan bendera Indonesia." loading="lazy" decoding="async">
      <div class="sp-hl" aria-hidden="true"></div>
    </div>
  </div>
  <div class="sp-steps">
    <div class="sp-step align-center" data-frame="{&quot;align&quot;: null}">
      <div class="sp-card">
<p class="ts-normal ta-center"><span class="c-blue"><strong>Rekomendasi</strong></span></p>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [0.2, 0.2, 32.5, 55.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Produsen RV dan para pemasoknya</strong></p>
<ul data-text-block-font=""><li>Thor Industries, Forest River, dan Winnebago, beserta para pemasoknya–termasuk Patrick Industries dan Genesis Products–harus segera menyingkirkan kayu deforestasi dari rantai pasok dan memastikan seluruh kayu yang dipakai legal sekaligus lestari</li><li>Importir kayu lapis lauan Indonesia di Amerika, termasuk Argo Fine Imports, MJB Wood, dan Great Lakes Lamination, harus berhenti membeli dari pabrik yang memakai kayu deforestasi, dan mewajibkan pemasok mereka untuk menelusuri seluruh kayu hingga ke konsesi tempat kayu itu ditebang</li><li>Produsen RV dan importir kayu lapis lauan harus menugaskan penilai ahli independen atas pasokan kayu mereka, menelusurinya hingga ke tempat kayu itu tumbuh, dan memublikasikan hasilnya</li><li>Mereka harus mengadopsi kebijakan pembelian kayu yang terperinci seperti yang sudah diterapkan perusahaan Amerika lain yang menghadapi risiko serupa. Kebijakan ini harus:</li>
</ul>
<p>• Melarang pembelian produk dari pabrik yang memakai kayu deforestasi</p>
<p>• Mewajibkan kayu mendapatkan sertifikat independen yang menyatakan bahwa kayu tersebut legal, lestari, dan bebas deforestasi melalui FSC, berdasarkan standar barunya yang lebih ketat untuk memenuhi ketentuan EUDR</p>
<p>• Menambal kelemahan FSC yang masih ada dengan menuntut ketertelusuran penuh, yang diperiksa lewat audit dan uji ilmiah</p>
<p>• Menolak kayu dari bentang hutan utuh, seperti di Papua, meskipun bersertifikat FSC</p>
<p>• Mewajibkan publikasi tahunan mengenai kemajuan dalam pelaksanaan kebijakan tersebut</p>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [33.6, 0.4, 32.5, 55.5], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Pabrik Kayu Lapis Indonesia</strong></p>
<ul data-text-block-font=""><li>Semua pabrik, termasuk Kayu Lapis Asli Murni, Segara Timber, dan Aksha Karunia, harus berhenti membeli kayu yang terkait pembukaan hutan alam</li><li>Pabrik harus memublikasikan daftar konsesi yang memasok kayu bulat kepada mereka, termasuk laporan tahunan pemenuhan bahan baku</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [67.5, 0.1, 32.3, 55.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Pemegang Saham, Bank, dan Investor</strong></p>
<ul data-text-block-font=""><li>Thor Industries (THO), Winnebago (WGO), dan Forest River (melalui Berkshire Hathaway, BRK) seluruhnya tercatat di Bursa Efek New York, sementara pemasok Patrick Industries (PATK) tercatat di NASDAQ. Para pemegang saham perusahaan-perusahaan ini harus menuntut tindakan terkait masalah yang diungkap laporan ini–masalahyang berpotensi merusak merek, penjualan, dan laba perusahaan, serta bertentangan dengan janji keberlanjutan yang disampaikan kepada investor</li><li>Bank dan investor yang membiayai pabrik kayu lapis dan perusahaan perkebunan di Indonesia harus menjadikan penghentian deforestasi sebagai syarat bagi dukungan finansial mereka</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [0.2, 58.9, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Lembaga Penegak Hukum Amerika</strong></p>
<ul data-text-block-font=""><li>Departemen Kehakiman Amerika harus menyelidiki dugaan pelanggaran Lacey Act oleh perusahaan Amerika yang mengimpor kayu lapis dari pabrik Indonesia yang dipasok PT Tanjung Redeb Hutani antara Oktober 2022 dan Juli 2024, termasuk PT Basirih Industrial. Penyelidikan juga harus mencakup perusahaan-perusahaan, termasuk produsen RV, yang membeli kayu lapis ini dari para importir tersebut</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [25.3, 58.6, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Pembeli, Pemilik, dan Peritel RV</strong></p>
<ul data-text-block-font=""><li>Pembeli, pemilik, dan peritel RV harus menuntut produsen RV mengambil langkah mendesak di atas, dan mengangkat persoalan ini ke diler setempat, yang semestinya ikut menekan produsen untuk bertindak</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [50.5, 58.9, 24.2, 40.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Pembuat Kebijakan Amerika</strong></p>
<ul data-text-block-font=""><li>Para pembuat kebijakan Amerika harus mendukung TREE Act dan mendorong langkah yang tegas dan dapat ditegakkan untuk mencegah produk terkait deforestasi masuk ke pasar Amerika</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [75.7, 58.9, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Pemerintah Indonesia</strong></p>
<ul data-text-block-font=""><li>Pemerintah Indonesia harus menyelidiki pembalakan PT Tanjung Redeb Hutani di kawasan lindung Suaran, dan bagaimana kayu tersebut bisa tercatat sebagai kayu pembukaan lahan yang legal</li><li>Pemerintah juga harus mengakui hak atas tanah adat masyarakat adat dan memastikan perusahaan menyelesaikan sengketa dengan mereka secara adil, termasuk tuntutan masyarakat Dayak Basap terhadap PT Tridaya Hutan Lestari</li><li>Menerbitkan regulasi yang memberi perlindungan hukum bagi seluruh hutan alam yang tersisa di negeri ini, termasuk di dalam konsesi dan di lahan milik pribadi, sehingga deforestasi apa pun di Indonesia dikategorikan sebagai ilegal</li>
</ul>
      </div>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/off-track-responses" class="btn" target="_blank" rel="noopener">Tanggapan perusahaan</a></p>
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/media/download/2722" class="btn" target="_blank" rel="noopener">Referensi</a></p>
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/news/off-track-press" class="btn" target="_blank" rel="noopener">Siaran pers</a></p>
<p class="ts-xxsmall"><strong>Kredit</strong></p>
<p>Riset: <a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener">Earthsight</a> dan <a href="https://auriga.or.id/" target="_blank" rel="noopener">Auriga Nusantara</a><br>Rekaman dan gambar: <a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener">Earthsight</a>, <a href="https://auriga.or.id/" target="_blank" rel="noopener">Auriga Nusantara</a>, dan <a href="https://mightyearth.org/" target="_blank" rel="noopener">Mighty Earth</a><br>Ilustrasi sampul: <a href="https://www.instagram.com/alicekmccall/" target="_blank" rel="noopener">Alice McCall</a></p>
<p class="ts-xxsmall"><strong>Ucapan Terima Kasih</strong></p>
<p>Earthsight dan Auriga Nusantara menyampaikan terima kasih yang tulus kepada Mighty Earth atas kerja kampanyenya yang terus berjalan di lapangan di Amerika Serikat, yang membantu meningkatkan kesadaran akan persoalan yang diangkat dalam laporan ini, serta kepada banyak kelompok masyarakat sipil Indonesia yang bekerja mendokumentasikan, menghentikan, dan memulihkan hilangnya hutan tropis beserta dampaknya.</p>
<p>Kami juga berterima kasih kepada para individu dan organisasi yang dengan murah hati membagikan waktu, pengetahuan, dan wawasan yang tak ternilai untuk mendukung riset ini, serta kepada para donor kami yang mendukung kerja ini.</p>
<p class="ts-smallest"><em>Isi publikasi ini sepenuhnya menjadi tanggung jawab Earthsight dan sama sekali tidak dapat dianggap mencerminkan pendapat para individu atau organisasi yang berkontribusi dalam riset ini, maupun para donor kami.</em></p>
  </div>
</section>
<section class="s-tom is-band is-light">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-15-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-15.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
</section>
</div>
  </main>
  <button class="to-top" type="button" aria-label="Kembali ke atas" data-to-top>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" /></svg>
  </button>
  <script src="/mockups/off-track/js/main.js?v=20261126m" defer></script>
</body>
</html>
@endverbatim
