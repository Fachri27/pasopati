{{-- Laporan "Off Track" (Earthsight × Auriga), naskah statis. Asetnya di public/mockups/off-track. --}}
@verbatim
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Off Track</title>
  <meta name="description" content="American RV makers still driving deforestation in Borneo. An investigation by Earthsight and Auriga Nusantara.">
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
    <p class="ot-preloader__text">Loading the report… <span data-ot-pct>0%</span></p>
    <button class="ot-preloader__skip" type="button" data-ot-skip hidden>Skip</button>
  </div>
  <a class="skip-link" href="#main">Skip to main content</a>
@endverbatim
@include('front.components.navbar-offtrack')
@verbatim
  <div class="reading-progress" aria-hidden="true"><span></span></div>
  <nav class="site-nav" aria-label="Chapters">
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-list" aria-label="Open chapter menu">
      <span class="nav-toggle__icon" aria-hidden="true"></span>
    </button>
    <ul class="nav-list" id="nav-list">
        <li><a href="#introduction" data-nav="introduction">Introduction</a></li>
        <li><a href="#chapter-1" data-nav="chapter-1">1. Tracks of destruction</a></li>
        <li><a href="#chapter-2" data-nav="chapter-2">2. From forest to factory</a></li>
        <li><a href="#chapter-3" data-nav="chapter-3">3. Inside the walls</a></li>
        <li><a href="#chapter-4" data-nav="chapter-4">4. Silence in Elkhart</a></li>
        <li><a href="#chapter-5" data-nav="chapter-5">5. A better way to build</a></li>
        <li><a href="#recommendations" data-nav="recommendations">Recommendations</a></li>
    </ul>
    <div class="nav-lang" role="group" aria-label="Language"><a href="/en/expose/off-track" lang="en" hreflang="en" data-lang-switch class="is-current" aria-current="true">EN</a><span aria-hidden="true">|</span><a href="/id/expose/off-track" lang="id" hreflang="id" data-lang-switch>ID</a></div>
  </nav>
  <main id="main">
<header class="hero" id="top">
  <picture><source media="(max-aspect-ratio: 1/1)" srcset="/mockups/off-track/assets/img/earthsight-offtrack-a4-eng.jpg"><img src="/mockups/off-track/assets/img/earthsight-offtrack-16x9-eng.jpg" alt="Off Track: American RV makers still driving deforestation in Borneo. Illustration of an RV parked between rainforest and cleared land beside a ‘Protected area’ sign." fetchpriority="high"></picture>
</header>
<div class="chapter" id="front">
<section class="s-text">
  <div class="col-8">
<h3 class="ts-xxsmall ta-center c-red"><strong>EMBARGOED:</strong>&nbsp;<strong>00:01 EST / 05:01 GMT on Monday 30 November 2026</strong></h3>
<h1 class="ts-large ta-center"><span class="c-blue"><strong>OFF TRACK</strong></span></h1>
<p class="ts-xxsmall ta-center"><span class="c-black">American RV makers still driving deforestation in Borneo</span></p>
<p class="ts-smallest ta-center"><em>Off Track was published on 30</em><sup><em>th</em></sup><em> November 2026</em></p>
<div class="btn-row">
<p class="btn-wrap"><a href="https://www.earthsight.org.uk/news/off-track-press" class="btn" target="_blank" rel="noopener">Read the press release</a></p>
<p class="btn-wrap"><a href="https://www.earthsight.org.uk/media/download/2723" class="btn" target="_blank" rel="noopener">PDF version</a></p>
</div>
<hr class="divider">
<p class="ts-small ta-center"><strong>Key Findings</strong></p>
<ul data-text-block-font=""><li>Plywood from companies linked to deforestation and illegal logging in Indonesian Borneo is making its way into the supply chains of Thor Industries, Forest River and Winnebago – the three biggest makers of recreational vehicles (RVs) in the United States. None of these companies have policies to ensure the wood they use is sustainable</li><li>Lauan, also known as meranti, is a tropical hardwood widely used in RV construction. It grows only in the rainforests of Southeast Asia, home to many Indigenous communities alongside orangutans, sun bears and hornbills. The RV industry is the largest consumer of tropical wood in the United States – an estimated 500 tropical trees are cut down every day to supply it, mostly in Indonesia</li><li>Three Indonesian mills that bought wood produced through the clearance of Borneo’s rainforests accounted for 38 per cent of all Indonesia’s lauan plywood exports to the US in 2025 – more than 50,000 tonnes</li><li>For the first time, Earthsight has linked illegal logging in a unique forest landscape in Borneo to supply chains serving the US RV industry</li><li>A timber company run by a close political ally of Indonesian President Prabowo Subianto illegally felled trees within forest it was required to protect between October 2022 and July 2024, and sold the timber to companies supplying the US RV industry. This logging took place in critical orangutan habitat, in a landscape with a rich Indigenous history, where cave art dates back around 40,000 years</li><li>In 2025, a company owned by the biggest deforester in Indonesia’s palm oil industry sold timber from deforestation to a plywood mill which supplies the US RV industry. The palm oil company is also in conflict with the Indigenous Dayak Basap community, which fined it for destroying sacred trees</li><li>Companies linked to the Salim Group – the conglomerate behind Indomie instant noodles, headed by one of Indonesia's richest men – profit at multiple stages in the supply chain. Two companies connected to the Salim Group cleared natural forest in 2025, including orangutan habitat, and sold the timber to a third, a mill that turned it into plywood for the US market</li><li>None of the major RV makers have committed to using only deforestation-free wood, despite front-page coverage in <em>The New York Times</em>, investor concerns and sustained campaigning by US group Mighty Earth. Eight members of Congress, led by Senator Cory Booker and Representative Andrea Salinas, have called on the industry to remove deforestation from its supply chains</li><li>This exposes the stark hypocrisy of an industry that has built its identity around enjoyment of nature and the outdoors, while profiting from the destruction of some of the world’s most precious remaining wilderness</li><li>RV makers must stop using timber from deforestation and put in place robust traceability systems to ensure all wood is sustainably sourced</li><li>We approached companies at every stage of the supply chain for comment. We received responses from RV makers Brinkley RV and Winnebago Industries, US timber importer Tumac Lumber, Indonesian timber dealer Cipayung Jaya Timberindo, and Indonesian plywood exporters Aksha Karunia Mill and Segara Timber</li>
</ul>
<p class="ts-smallest ta-center"><em>This report is a collaboration between </em><a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener"><em>Earthsight</em></a><em> and our Indonesian partner organisation, </em><a href="https://auriga.or.id/" target="_blank" rel="noopener"><em>Auriga Nusantara</em></a></p>
  </div>
</section>
<section class="s-toc" aria-labelledby="contents-title">
  <h2 class="toc-title" id="contents-title">Contents</h2>
  <div class="toc-grid">
    <a class="toc-card" href="#introduction">
      <img src="/mockups/off-track/assets/img/dji-0279.jpg" width="2339" height="1316" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">Introduction</span>
    </a>
    <a class="toc-card" href="#chapter-1">
      <img src="/mockups/off-track/assets/img/pt-thl-deforestation-1.jpg" width="2315" height="1302" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">1. Tracks of destruction</span>
    </a>
    <a class="toc-card" href="#chapter-2">
      <img src="/mockups/off-track/assets/img/segara-timber-mill-1.jpg" width="2308" height="1298" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">2. From forest to factory</span>
    </a>
    <a class="toc-card" href="#chapter-3">
      <img src="/mockups/off-track/assets/img/rv-utah-4.jpg" width="1600" height="1204" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">3. Inside the walls</span>
    </a>
    <a class="toc-card" href="#chapter-4">
      <img src="/mockups/off-track/assets/img/billboard-1.jpg" width="2152" height="1211" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">4. Silence in Elkhart</span>
    </a>
    <a class="toc-card" href="#chapter-5">
      <img src="/mockups/off-track/assets/img/pt-ism-deforestation.jpg" width="2241" height="1261" alt="" loading="lazy" decoding="async">
      <span class="toc-card__title">5. A better way to build</span>
    </a>
  </div>
  <p class="btn-wrap ta-center"><a href="#recommendations" class="btn">Read our recommendations</a></p>
</section>
</div>
<div class="chapter" id="introduction" data-chapter>
<section class="s-tom is-long is-dark">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/dji-0279-2.jpg" width="2339" height="1316" alt="" loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0.35"></div>
  </div>
  <div class="tom-body">
<h2 class="ts-large"><strong>Introduction</strong></h2>
<hr class="divider">
<p class="ts-xxsmall ta-left"><strong>More than a forest</strong></p>
<p class="ta-left">Borneo’s forests are being cleared at a scale that threatens not only some of the world’s richest wildlife habitats, but also the lives and traditions of Indigenous communities who have depended on them for generations.</p>
<p class="ta-left">For the Basap people, an Indigenous Dayak group in eastern Borneo, the loss goes beyond that of the forest itself. As plantation companies move into their customary lands, deforestation is destroying places of deep cultural and spiritual importance. After a company felled sacred honey trees on their land, community leaders held a ritual in May 2026 to seek forgiveness from their ancestors and ask for guidance. “The Indigenous community remains committed to this struggle,” says Sindai, a member of the Dayak Basap community in Tembudan village, East Kalimantan, “as it is a mandate from our ancestors.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>1</sup></a></p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-6-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-6.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Pause video" data-video-toggle></button></div><figcaption><p>Interview with Sindai, member of the Dayak Basap community, Tembudan village, near the palm oil plantation concession of PT Tridaya Hutan Lestari, East Kalimantan, speaking in September 2026 © Auriga / Earthsight</p></figcaption></figure>
<p class="ts-xxsmall ta-left"><strong>From Borneo to the American outdoors</strong></p>
<p class="ta-left">Follow the timber out of these destroyed forests as it enters global supply chains, and the trail leads somewhere unexpected: the American campsite.</p>
<p class="ta-left">A global supply chain transports wood from Borneo’s forests into the walls, floors and ceilings of American recreational vehicles (RVs). These vehicles are sold on the promise of escape into nature. Yet the wood inside them is helping to destroy some of the planet’s most precious forests, thousands of miles away.</p>
<p class="ta-left">The scale is hard to ignore. In 2025, three Indonesian plywood exporters linked to forest clearance in Borneo shipped more than 50,000 tonnes of lauan plywood to the US – representing 38 per cent of Indonesia’s total lauan plywood exports to the US that year.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>2</sup></a></p>
<p class="ts-xxsmall ta-left"><strong>A year of warnings</strong></p>
<p class="ta-left">In August 2025, Earthsight and Auriga Nusantara published <a href="https://www.earthsight.org.uk/news/unhappy-campers" target="_blank" rel="noopener"><u><em>Unhappy Campers</em></u></a>.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>3</sup></a> The investigation focused on one Indonesian timber company, Kayu Lapis Asli Murni (KLAM), and its main source of wood, the timber plantation company PT Indosubur Sukses Makmur (ISM), which was clear-cutting natural forest in eastern Borneo. We showed how, in 2024, this supply chain linked the vehicles on American roads to the destruction of Borneo’s forests. The findings attracted widespread media attention, including front-page coverage in <a href="https://www.nytimes.com/2025/08/19/world/asia/indonesia-borneo-deforestation-rv.html" target="_blank" rel="noopener"><u><em>The New York Times</em></u></a>.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>4</sup></a></p>
<p class="ta-left">Since then, the pressure has kept building. Environmental groups, including the US non-profit Mighty Earth, have called on leading RV manufacturers to address the deforestation in their supply chains. Campaigners put up billboards in Elkhart, Indiana – the heart of the US RV industry – and delivered a petition with nearly 100,000 signatures to Thor, Forest River and Winnebago, the three biggest RV makers in the United States, along with Patrick Industries, a major manufacturer of RV components.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>5</sup></a> Journalists, investors and US lawmakers have all sought answers from RV companies. So far, none have given a clear response.</p>
<p class="ta-left">Campaigners have been met largely with silence. No company has agreed to meet them, and of the US RV makers, only Winnebago has provided a substantive response to campaigners’ letters.</p>
<p class="ts-xxsmall ta-left"><strong>The problem runs deeper</strong></p>
<p class="ta-left">So, we followed the timber again. A year on, the supply chain we exposed in <em>Unhappy Campers </em>is still intact. ISM is still clearing rainforest, and KLAM is still buying its timber. In 2025, KLAM bought almost as much wood from ISM as it had the year before, and welcomed as suppliers two more companies which are clearing natural forest in Borneo.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>6</sup></a></p>
<p class="ta-left">Our new investigation found that three Indonesian wood exporters that supply the US RV industry had in 2025 bought timber from at least six companies which hold permits to clear natural forest in their concessions – areas of land the government licenses for forestry or agricultural development. One of these companies logged illegally between 2022 and 2024 in forest it was required to set aside for protection. Another was fined by an Indigenous community in April 2026, under customary law, for destroying sacred trees.</p>
<p class="ta-left">These Indonesian exporters sold plywood to multiple US companies that supply the RV industry – many more than we first identified in <em>Unhappy Campers</em>. Some of these importers supply RV makers directly: one is named in an RV maker’s warranty guides as the maker of slide floors for specific models.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>7</sup></a></p>
<p class="ta-left">The trail also leads to some of the most powerful people in Indonesia. One timber company in these supply chains is run by Edhy Prabowo, a former fisheries minister and close political ally of President Prabowo Subianto. Others are linked to Anthoni Salim, one of the country’s richest men.</p>
<p class="ta-left">So far, the industry’s response has been consistent. More than a year after the first warnings that their supply chains are tainted by deforestation, the biggest RV makers still have no clear commitment to keep deforestation wood out of their vehicles.</p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="720" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-18-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-18.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Pause video" data-video-toggle></button></div><figcaption><p>Dayak Basap Indigenous community members hold a traditional ritual at the site of sacred trees felled by oil palm company PT Tridaya Hutan Lestari on their customary land, East Kalimantan, May 2026. Earthsight and Auriga's investigation found that PT Tridaya Hutan Lestari sold 4,084m<sup>3</sup> of timber from deforestation on its concession to a plwood producer that supplies the US RV industry © Dayak Basap community</p></figcaption></figure>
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
<p class="ts-xlarge"><span class="c-white"><strong>Chapter 1.</strong></span></p>
<p class="ts-large"><span class="c-white">Tracks of destruction</span></p>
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
<p class="ts-xxsmall"><strong>What is deforestation wood?</strong></p>
<p>We use the term <strong>‘deforestation wood’</strong> for timber produced when natural forest is cleared for other uses, such as monoculture timber or oil palm plantations. It is also known as ‘conversion wood’ or ‘conversion timber’, because the forest is being ‘converted’ to another use.</p>
<p>Our definition of deforestation wood includes timber selectively felled within standing forest, if evidence suggests that logging is a first stage towards full clearing. Often when an Indonesian company has a permit to clear forest and convert the land to other uses, it will first log the most valuable trees and clear the rest of the forest later. Official records describe this timber as coming from ‘land clearing or land preparation’. When the companies hold the necessary permits, deforestation wood is legal in Indonesia. </p>
<p>Deforestation wood or conversion wood is fundamentally different from timber produced by selective logging in concessions where the forest is meant to remain standing. There, only some trees are felled and the forest is left to recover. In theory, this can be sustainable if logging is light enough and the forest has time to regrow. Our definition of deforestation wood also excludes timber from trees grown in plantations, such as acacia and eucalyptus.</p>
<p class="ts-smallest"><span class="c-white">Image caption: Timber loading point belonging to the concession PT Indosubur Sukses Makmur, East Kalimantan, September 2026 © Auriga / Earthsight</span></p>
      </div>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p>Timber from some of Borneo’s last remaining rainforest is entering the supply chains of American RV makers. Earthsight and Auriga Nusantara traced timber bought by Indonesian plywood companies that supply the US RV industry to six concessions in the provinces of East and North Kalimantan, in Indonesian Borneo. Each holds a permit to clear natural forest to make way for plantations. Five overlap with habitat of the critically endangered Bornean orangutan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>8</sup></a> We also identified illegal logging in forest supposedly set aside for protection, and spoke with Indigenous communities who say companies took their land without compensation and destroyed sacred trees.</p>
<p class="ts-xxsmall"><strong>Lost land, lost livelihoods</strong></p>
<p>In Berau district, East Kalimantan, the oil palm company PT Tridaya Hutan Lestari (THL) has cleared almost all the forest in its concession. Between January 2022 and June 2026, it deforested 3230 hectares (ha) across its 2698ha concession and a neighbouring 666ha area it manages for local smallholders – 96 per cent of the combined area. In 2025, at the peak of this clearance, satellite analysis by Nusantara Atlas ranked THL as the seventh-largest deforester in Indonesia’s palm oil sector, and the largest in East Kalimantan province.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>9</sup></a> Before THL began clearing, 97 per cent of its concession was mapped as orangutan habitat.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>10</sup></a> By June 2026, just 119ha of forest survived, confined to steep karst slopes.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>11</sup></a></p>
<p>Much of this forest was meant to be protected. In 2011, the concession’s previous owner, Malaysian plantation company Kuala Lumpur Kepong Berhad (KLK), identified 326ha of forest that should be kept intact because of its high conservation value. This included habitat of the endangered northern grey gibbon and the critically endangered Sunda pangolin.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>12</sup></a> THL has since cleared parts of this forest, including most of a patch that was set aside because gibbons lived there. In 2025, timber from THL’s concession reached KLAM through a log trader, PT Yumna Tiga Bersaudara.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>13</sup></a></p>
<p>THL belongs to PT Ciliandry Anky Abadi (CAA), a group owned by members of the Fangiono family, one of Indonesia’s most powerful palm oil dynasties.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>14</sup></a> According to satellite data from <a href="https://nusantara-atlas.org/palm-oil-driven-deforestation-stable-in-indonesia-in-2025-but-doubles-in-papua/" target="_blank" rel="noopener"><u>Nusantara Atlas</u></a>, companies linked to the family were the biggest deforesters in Indonesia’s palm oil industry in 2025, accounting for 30 per cent of all oil palm-linked deforestation in the country that year. Five of the seven concessions that cleared the most forest were connected to the Fangiono family, including THL.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>15</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/pt-thl-deforestation-1-2.jpg" width="750" height="422" alt="" loading="lazy" decoding="async"><figcaption><p>Deforestation in the oil palm concession of PT Tridaya Hutan Lestari, East Kalimantan, September 2026 © Auriga / Earthsight</p></figcaption></figure>
<p>This deforestation has also brought THL into conflict with the Indigenous Dayak Basap community, whose customary territory, known as Ulayat Jantui, overlaps with the concession. The community says the company cut down 15 sacred trees on its customary land, including five honey trees. THL blamed a contractor’s mistake during land clearing, and offered a goodwill payment of 100 million rupiah ($5586), which the community rejected. On 24 April 2026, at a customary hearing, the Sultan of Sambaliung, head of a traditional authority in Berau, ruled THL liable under customary law and fined it 7.5 billion rupiah ($418,924).<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>16</sup></a><sup> </sup><br><br>“The Indigenous community has demanded that the company take responsibility and provide compensation for the losses,” Sindai, a member of the Dayak Basap community, told Earthsight and Auriga.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/untitled-design-5.jpg" width="750" height="496" alt="" loading="lazy" decoding="async"><figcaption><p><strong>Left:</strong> Field inspection attended by the Dayak Basap Indigenous community and representatives from PT Tridaya Hutan Lestari at the site of the sacred trees felled by the company on the community's customary land, Ulayat Jantui, East Kalimantan, January 2025. <strong>Right:</strong> Dayak Basap Indigenous community members hold traditional ritual at the site of sacred trees felled by PT Tridaya Hutan Lestari on their customary land, East Kalimantan, May 2026 © Dayak Basap community</p></figcaption></figure>
<p>Talks in May–June 2026, in which traditional leaders and government officials participated, did not reach agreement. According to Sindai, the terms on offer “did not align with either customary law or forestry regulations.” By September 2026, the fine had still not been paid. THL did not respond to our request for comment.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/thl.gif" width="1920" height="1080" alt="Animated satellite map of the PT Tridaya Hutan Lestari concession showing forest loss since 2021." loading="lazy" decoding="async"><figcaption><p>Deforestation in the concession of PT Tridaya Hutan Lestari, 2021–2026 © Auriga / Earthsight. Image source: Sentinel-2 via Google Earth Engine</p></figcaption></figure>
<p class="ts-xxsmall"><strong>Logging a protected area</strong></p>
<p>For the first time, Earthsight has linked illegal logging in a unique forest landscape in Borneo to supply chains serving the US RV industry.</p>
<p>The Sangkulirang-Mangkalihat karst in East Kalimantan is a landscape of limestone peaks and caves. It shelters rare wildlife, such as Miller’s langur, and orangutans fleeing wildfires. The traditionally semi-nomadic Indigenous Dayak Basap people live in the landscape, where cave paintings have been found dating back around 40,000 years.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>17</sup></a> Indonesia has sought UNESCO World Heritage status for the landscape, but much of it remains unprotected.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>18</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/img-0074.jpg" width="750" height="500" alt="" loading="lazy" decoding="async"><figcaption><p>The maroon langur is one of many threatened wildlife species that live in Borneo's forests and nowhere else on the planet © Ben Chapple</p></figcaption></figure>
<p>Part of one of the area’s largest forest blocks, Suaran, lies inside a concession held by the industrial timber company PT Tanjung Redeb Hutani (TRH). Indonesian law requires companies to protect certain areas within their concessions. TRH’s 2023 annual work plan, seen by Earthsight and Auriga, marks this forest as a protected area (‘kawasan lindung’) that must be left untouched<em>.</em><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>19</sup></a></p>
<p>TRH ignored that protection status. Satellite imagery shows that between October 2022 and July 2024, the company logged parts of the protected forest – at least 2684ha in total – despite Indonesian forestry rules prohibiting logging in protected areas.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>20</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/shutterstock-2666021191.jpg" width="750" height="539" alt="" loading="lazy" decoding="async"><figcaption><p>Sangkulirang Mangkalihat karst cliffs surrounded by tropical rainforest in the Merabu ecotourism area in East Kalimantan, Indonesia © Shutterstock</p></figcaption></figure>
<p>By the time the operation stopped, TRH had sold at least 151,866m³ of the timber, enough to fill more than 2600 large log trucks. Laid end to end, the logs would stretch around 700 miles, roughly the distance from Seattle to San Francisco.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>21</sup></a> The haul included large-diameter meranti, giant trees prized by plywood makers which, after decades of unsustainable logging, can now only be found in a few remaining areas of intact rainforest in Indonesia, most of which are protected.</p>
<p>In 2024 alone, TRH sold at least 66,158m³ of natural forest logs, making it Indonesia’s seventh-largest producer of tropical timber.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>22</sup></a> Nearly all of this came from logging in the protected area. TRH’s customers recorded this timber in official documents as coming from ‘land clearing or land preparation’ in a timber plantation concession – in effect, as legal deforestation timber,<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>23</sup></a> although to date the company has not continued with full clearance and conversion of the area.</p>
<p>Eleven Indonesian timber processing companies bought logs from TRH in 2024, and two of these exported lauan plywood to the US. One, Basirih Industrial, bought 10,981m³ of TRH’s timber and sold plywood to three companies that serve the US RV industry.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>24</sup></a> Northwest Hardwoods cuts lauan into ready-made panels for RV builders at its facility in Elkhart, Indiana.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>25</sup></a><sup> </sup>Affiliated Resources supplies plywood panels to the RV industry under its Dyna-Bilt brand, and Canusa Wood Products is listed as a supplier by the RV Industry Association (RVIA).<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>26</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>27</sup></a> Given almost all the timber TRH sold in 2024 came from the protected area, so illegal timber is likely to have entered US RV supply chains in this period.</p>
<p>Under the US Lacey Act, it is illegal to import, buy or sell wood products made from timber harvested in breach of the laws of the country where it was cut, including laws that protect forests.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>28</sup></a> Companies that fail to take ‘due care’ to check that their wood is legal can face heavy penalties. In April 2026, wood products company Boise Cascade was fined $6.38 million after pleading guilty to buying illegally imported plywood.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>29</sup></a><sup> </sup>By buying plywood from a mill that was using TRH’s illegal timber, the three companies importing into the US may be exposed to possible Lacey Act breaches. None of them responded to our requests for comment.</p>
<p>In 2025, TRH supplied logs to Segara Timber, an Indonesian plywood exporter whose only US customer supplies Patrick Industries, one of the RV industry’s biggest parts makers.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>30</sup></a> While these sales came after the illegal logging ended in the TRH concession, and so we cannot say that Segara was using illegally sourced timber, they nonetheless show that exporters supplying the US are still buying from a company that logged a protected forest.</p>
<p>TRH also has close links to Indonesia’s political elite. An October 2024 investigation by The Gecko Project and the Pulitzer Center found that six of President Prabowo Subianto’s close political allies had served as shareholders or board members of TRH or companies in its ownership chain. TRH’s president director is Edhy Prabowo, a long-standing associate of the president, although the two men are not related.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>31</sup></a> Edhy was convicted of corruption after his arrest in 2020.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>32</sup></a> TRH did not respond to our request for comment.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/trh-lindung-22-24.gif" width="1920" height="1080" alt="Animated map and satellite imagery of the protected area inside the PT Tanjung Redeb Hutani concession, showing logging between 2022 and 2024." loading="lazy" decoding="async"><figcaption><p>Illegal logging in the concession of PT Tanjung Redeb Hutani, East Kalimantan, 2022-24 © Auriga / Earthsight. Image source: Sentinel-2 via Google Earth Engine</p></figcaption></figure>
  </div>
</section>
<section class="s-tom is-long is-dark">
  <div class="tom-bg" aria-hidden="true">
    <video class="tom-media" width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-9-frame-0ms.jpg" data-autoplay aria-hidden="true"><source data-src="/mockups/off-track/assets/video/video-project-9.mp4" type="video/mp4"></video>
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
  <div class="tom-body">
<p class="ts-xxsmall"><strong>At the heart of the supply chain</strong></p>
<p class="ta-left">One concession, which supplied timber to all three mills we investigated, is among Indonesia’s most persistent deforesters of recent years. PT Indosubur Sukses Makmur (ISM) holds a 28,215ha timber plantation permit in East Kutai district, East Kalimantan. Fifty-nine per cent of this area is orangutan habitat. ISM cleared 1158ha of natural forest between 2021 and June 2026, including 446ha in 2025. Earthsight and Auriga exposed the company’s rampant deforestation in <em>Unhappy Campers</em>, but the clearing has not stopped: ISM cleared another 45ha in the first half of 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>33</sup></a></p>
<p class="ta-left">Some of this forest stood on the Sangkulirang-Mangkalihat karst, the same fragile landscape logged illegally by TRH. In its place, ISM is planting rows of fast-growing eucalyptus, acacia and gamal trees. In 2025, ISM supplied both KLAM and Segara Timber. In 2026, it was still supplying KLAM. Its timber also reached a third company, Aksha Karunia, the largest Indonesian exporter of lauan plywood to the US, through a middleman.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>34</sup></a></p>
<p class="ta-left">For the Indigenous Dayak residents of Teluk Sumbang, a village whose boundaries overlap the concession, the clearing has damaged their livelihoods. When Earthsight and Auriga visited in 2025, residents said ISM had taken land without paying compensation, and that rattan and forest honey, their main sources of income, were becoming harder to find. “In the past, we could find rattan nearby, but now we have to go much farther,” one resident told us.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>35</sup></a> ISM did not respond to our requests for comment.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/ism.gif" width="1920" height="1080" alt="Animated satellite map of the PT Indosubur Sukses Makmur concession showing forest loss since 2021." loading="lazy" decoding="async"><figcaption><p>Deforestation in the concession of PT Indosubur Sukses Makmur, 2021–2026 © Auriga / Earthsight. Image source: Sentinel-2 via Google Earth Engine</p></figcaption></figure>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>A wider web</strong></p>
<p>ISM, THL and TRH are not isolated cases. Across the supply chains of KLAM, Segara Timber and Aksha Karunia, the same pattern repeats: natural forest is being cleared, with government permits, to make way for plantations.</p>
<p>In North Kalimantan, oil palm company PT Mulia Agro Utama cleared 1536ha of forest in 2025 – 77 per cent of its concession area in a single year. Almost all of this was habitat of the endangered proboscis monkey.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>36</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>37</sup></a> Oil palm company PT Kaltim Bhumi Palma holds a concession inside the Heart of Borneo, one of the island’s last great strongholds of intact rainforest, on land that overlaps the habitat of orangutans and the critically endangered Sumatran rhino.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>38</sup></a> Both companies supplied Segara Timber in 2025, which reported receiving natural forest logs produced under a conversion permit.</p>
<p>In East Kalimantan, industrial timber company PT Wana Kaltim Lestari (WKL) cleared 503ha the same year, in a concession that is 96 per cent orangutan habitat, and sold timber to KLAM.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>39</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>40</sup></a> None of the three companies responded to our requests for comment.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mau.gif" width="1920" height="1080" alt="Animated satellite map of the PT Mulia Agro Utama concession showing forest loss since 2021." loading="lazy" decoding="async"><figcaption><p>Deforestation in the concession of PT Mulia Agro Utama, 2021–2026 © Auriga / Earthsight. Image source: Sentinel-2 via Google Earth Engine</p></figcaption></figure>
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
<h2 class="ts-xlarge"><strong>Chapter 2.</strong></h2>
<p class="ts-large">From forest to factory</p>
  </div>
</section>
<section class="s-twocol text-first" data-twocol>
  <div class="tc-text">
<p class="ts-xxsmall"><strong>Piecing together the supply chain</strong></p>
<p>No single dataset shows where the lauan plywood in American RVs comes from. To trace it, we had to build the supply chain piece by piece.</p>
<p>We started in the middle of the chain, identifying the Indonesian companies that exported the most lauan plywood to the US in 2025. The next question was where their timber came from. Part of the answer lay in the mills’ timber sourcing reports, which they submit monthly to the Indonesian government and which name the concessions that supply them with logs, and the types and quantities of timber purchased. Satellite imagery then showed us what was happening inside those concessions: how much forest had been lost and how.</p>
<p>But the paper trail had gaps. To fill them, and to test whether the documents matched reality, we headed to the field.</p>
<p class="ts-xxsmall"><strong>Reading the logs</strong></p>
<p>The field team’s first stops were the mills themselves. We knew that if we could see the timber waiting in their log yards and log ponds, we could establish where it came from. Under Indonesian timber legality and traceability rules, traded timber must carry a yellow tag with a barcode that records its origin, including the name of the concession where it was cut. If our team could read those tags, we could link logs at the mills directly to the forests they had come from.</p>
<p>KLAM’s mill sits on the Mahakam River in Samarinda, East Kalimantan, where timber arrives from the concessions by water. The team approached the log pond by boat, which gave us a close view of the floating logs and their tags. We returned several times in 2026 to build a picture of what the mill was receiving.</p>
<p>In July 2026, the team photographed logs in KLAM’s log pond with tags naming ISM – new evidence that the concession was still supplying KLAM well into 2026, as it continued to clear forest.</p>
<p>The team also took to the water another way: online. Timber reaches the mills on barges pulled by tugboats, and many of these boats broadcast their position as they travel. We traced them using ship-tracking data. ISM’s April 2026 audit report, a publicly available summary of the regular checks that concession holders must undergo under SVLK, Indonesia’s timber legality system, recorded the sale of 4419m³ of timber to KLAM on 29 January 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>41</sup></a> The ship-tracking data allowed us to confirm the journey: at the end of January, ISM’s tugboat left the company’s timber loading bay, arriving at KLAM’s mill in Samarinda five days later.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>42</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/vessel-track-labelled.png" width="642" height="761" alt="Ship-tracking map showing a tugboat’s route from PT ISM’s timber loading point to PT KLAM’s mill, with satellite close-ups of both sites." loading="lazy" decoding="async"><figcaption><p>Remotely tracking the movement of tugboat TB KUS 01 from PT Indosubur Sukses Makmur’s concession to Kayu Lapis Asli Murni’s timber mill between January and February 2026 © Auriga / Earthsight</p></figcaption></figure>
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-2.jpg" width="2380" height="2952" alt="Close-up of a log end marked with a yellow barcode tag." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-2.5.jpg" width="1743" height="2162" alt="A log end marked with a yellow barcode tag." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond-3.jpg" width="882" height="1094" alt="Close-up of the yellow barcode tag on a log, naming PT Indosubur Sukses Makmur." loading="lazy" decoding="async"></figure>
    </div>
  </div>
</section>
<section class="s-tom is-band is-light">
  <div class="tom-bg" aria-hidden="true">
    <img class="tom-media" src="/mockups/off-track/assets/img/kayu-lapis-asli-murni-log-pond.jpg" width="2256" height="1267" alt="Logs floating in KLAM’s log pond on the Mahakam River." loading="lazy" decoding="async">
    <div class="tom-overlay" style="opacity:0"></div>
  </div>
</section>
<section class="s-text two-up">
  <div class="col"><p class="ts-xxsmall"><strong>Following trucks</strong></p>
<p>Aksha Karunia was a harder target. The mill, in Jombang, East Java, lies inland behind high walls and tight security. Waiting outside for incoming trucks achieved little, so the team worked backwards along the timber’s route.</p>
<p>We focused on a jetty in Gresik, around 43 miles away. We suspected that timber shipped from Borneo was being unloaded there before travelling on by road to plywood mills. The team stationed themselves at key points along the likely truck routes, following vehicles we believed were heading to Aksha Karunia and photographing identifying details where we could.</p>
<p>On one occasion in June 2026, the team followed a truck heading south from Gresik carrying six large tropical logs. A barcode tag on one of the logs offered a potential breakthrough. Scanning it confirmed the load was bound for Aksha Karunia. But the online record named a middleman as the handler of the timber, leaving its true origin unclear.</p>
<p>The trail did not end there. Every log in Indonesia’s timber tracking system carries its own ID number. The truck’s transport document listed five logs, and the numbers of all five appeared on a list of 1096 logs (3773m³) that the middleman, PT Cipayung Jaya Timberindo, had recieved on 27 April 2026 and shipped to Gresik.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>43</sup></a> The truck we followed was probably not the only one carrying ISM’s timber. Between 2 and 6 June 2026, Cipayung sent out 130 shipments containing exactly 1096 logs with a combined volume of exactly 3773m³ – the same number of logs and the same volume it had received from ISM. Eleven of these shipments, totalling 361m³, went to Aksha Karunia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>44</sup></a> In an email response, Cipayung denied buying logs directly from ISM, saying the transaction was handled by an intermediary.</p></div>
  <div class="col"><figure class="inline-media is-video size-100"><div class="video-frame"><video width="720" height="1280" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-11-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-11.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Pause video" data-video-toggle></button></div><figcaption><p>Following a truck carrying timber from PT Indosubur Sukses Makmur heading towards Aksha Kaurnia’s mill, Gresik, East Java, June 2026 © Auriga / Earthsight</p></figcaption></figure></div>
</section>
<section class="s-text">
  <div class="col-8">
<p>Eleven of these shipments, totalling 361m³, went to Aksha Karunia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>44</sup></a> PT Cipayung Jaya Timberindo did not respond to our request for comment.</p>
<p>Aksha Karunia told Earthsight and Auriga that it had no business dealings with ISM in 2026, and that its timber comes from legally verified concessions. It said that when supplies run short, it also buys from other mills, and that it would check the matter with Cipayung Jaya Timberindo. It added that it would be more selective and carry out more thorough checks on the origins of timber bought from third parties.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>45</sup></a></p>
<p>Its response suggests that, until we raised it, the company had not checked where this timber had been sourced from.</p>
<p>Together, KLAM, Aksha Karunia and Segara Timber made up 38 per cent of Indonesia’s lauan plywood exports to the US in 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>46</sup></a> Our investigation reveals that all three bought deforestation wood in either 2025 or 2026, or both.</p>
  </div>
</section>
<section class="s-gallery" aria-label="Photos from the field investigation" data-gallery>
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
  <button class="gal-btn gal-prev" type="button" aria-label="Previous photos" data-gal-prev><svg viewBox="0 0 320 512" aria-hidden="true"><path d="M18.7 256l22.6 22.6 160 160L224 461.3 269.3 416l-22.6-22.6L109.3 256 246.6 118.6 269.3 96 224 50.7 201.4 73.4l-160 160L18.7 256z"/></svg></button>
  <button class="gal-btn gal-next" type="button" aria-label="Next photos" data-gal-next><svg viewBox="0 0 320 512" aria-hidden="true"><path d="M301.3 256l-22.6 22.6-160 160L96 461.3 50.7 416l22.6-22.6L210.7 256 73.4 118.6 50.7 96 96 50.7l22.6 22.6 160 160L301.3 256z"/></svg></button>
</section>
<section class="s-text">
  <div class="col-10">
<figure class="inline-media size-100"><img src="/mockups/off-track/assets/img/pie-v4.jpg" width="750" height="533" alt="Donut chart: three mills linked to forest clearance supplied 38% of Indonesia’s lauan plywood exports to the US in 2025. Aksha Karunia 27%, Segara Timber 6%, Kayu Lapis Asli Murni 5%, other 62%." loading="lazy" decoding="async"></figure>
  </div>
</section>
<section class="s-twocol media-first" data-twocol>
  <div class="tc-text">
<p class="ts-xxsmall"><strong>The Salim empire</strong></p>
<p>Companies linked to the Salim Group appear at several points in the supply chains we traced. The Salim Group is one of Indonesia’s most powerful business empires, whose food company Indofood makes Indomie, among the world’s best-known instant noodle brands.</p>
<p>The timber company PT Wana Kaltim Lestari (WKL), which cleared 503ha of orangutan habitat in 2025, is owned through a chain of companies by Indofood’s plantation businesses.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>47</sup></a> WKL’s president director, Soenardi Winarto, is also a director of KLAM, and Axton Salim, son of the group’s head, Anthoni Salim, sits on WKL’s board of commissioners, which oversees its management.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>48</sup></a></p>
<p>ISM is linked to the group through its president director, Eddy Sanusi, who also heads companies affiliated with the Salim Group. In 2025, both concessions sold deforestation wood to KLAM, a Salim-linked plywood mill that processed the timber and exported the resulting lauan to the US. In this supply chain, the wood stayed within Salim-linked companies from forest to factory. Anthoni Salim and his family ranked as Indonesia’s fifth-richest in December 2025, with a fortune of $13.6 billion, according to Forbes.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>49</sup></a></p>
<p>The group is also close to political power. In February 2026, Anthoni Salim was among five leading tycoons who met President Prabowo Subianto at his private residence to discuss cooperation between government and business.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>50</sup></a> Such ties raise wider questions about how far Indonesia’s most powerful businesses can be held to account.</p>
<hr class="divider">
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/signal-2026-11-10-15-02-25-731-003.jpg" width="1012" height="1591" alt="Packets of Indomie instant noodles on a supermarket shelf." loading="lazy" decoding="async"></figure>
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
<h2 class="ts-xlarge"><strong>Chapter 3. </strong></h2>
<p class="ts-large">Inside the walls</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>'Meranti boxes on wheels'</strong></p>
<p>Behind the panelling of most American RVs lies a thin sheet of tropical plywood. Lauan, a US trade name for plywood made from meranti, is used in RV walls, floors and ceilings because it is light, flexible and water-resistant. One expert, interviewed by US campaign group Mighty Earth, described an RV as a “meranti box on wheels.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>51</sup></a> A typical RV may contain up to 700 square feet of it. The RV Industry Association has said that almost every RV uses lauan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>52</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>53</sup></a></p>
<p>The biggest manufacturers confirm this. Jayco, owned by Thor Industries, has said that its RVs, including its best-selling Jay Flight model, are built with lauan. Brochures for Forest River’s Forester, Sunseeker and Viking models list it as an element in their roofs.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>54</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>55</sup></a></p>
<p>Some RV makers even name their suppliers. Brinkley RV’s warranty guides name MJB Wood, one of the importers featured in this report, as the maker of slide-out floors in at least three of its models.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>56</sup></a> The guides do not say what the floors are made from, but MJB is one of the largest US importers of Indonesian lauan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>57</sup></a> Brinkley RV declined to comment.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/earthsight-unhappycampers-diagram-16x9-layered.jpg" width="750" height="422" alt="Illustration of a travel trailer cut away to show lauan plywood in its walls and floor." loading="lazy" decoding="async"><figcaption><p>Lauan plywood is widely used in the walls, ceilings and floors of RVs © Alice McCall</p></figcaption></figure>
<p>The RV industry is not a niche sector that represents a small portion of the overall tropical wood market. In fact, the industry has overtaken housebuilders as the largest consumer of tropical wood in the US.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>58</sup></a> An industry source has estimated that at least a third of US tropical plywood imports go into RVs, and customs data suggests the true share is closer to half.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>59</sup></a></p>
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
<p class="ts-xxsmall"><strong>Following the plywood</strong></p>
<p>Beside a railway line in Bristol, Indiana, Great Lakes Lamination turns imported plywood into panels for RVs. Next door is a major factory belonging to Thor Industries, the world’s biggest RV maker.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>60</sup></a> The railway runs from Chicago, one of several US customs entry points for Indonesian plywood, to Elkhart, the heart of America’s RV industry. In 2025, some of the plywood arriving at Great Lakes Lamination came from KLAM, a mill which buys much of its log supply from the clearance of forests in Borneo.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>61</sup></a> That September, Thor named Great Lakes Forest Products, Great Lakes Lamination’s sister company, as one of its top 10 suppliers.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>62</sup></a> None of the three companies responded to our requests for comment.</p>
<p class="ts-smallest">Image caption: <span class="c-white">Crates of plywood in a warehouse belonging to Great Lakes Lamination in Bristol, Indiana, July 2026 © Mighty Earth</span></p>
      </div>
    </div>
    <div class="sp-step align-none is-empty" data-frame="{&quot;align&quot;: null, &quot;box&quot;: [19.9, 26.3, 70.8, 36.3], &quot;line&quot;: 4, &quot;darken&quot;: false}"></div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p>This is one of many routes through which timber flows from the forests of Borneo to the production lines of RV makers. More than half of KLAM’s exports in 2025 went to the US, to five importers serving the RV industry: Tumac Lumber, MJB Wood, Wood Brokerage International, Far East American and Great Lakes Lamination<strong>.</strong><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>63</sup></a></p>
<p>Tumac Lumber, KLAM’s biggest US buyer in 2025, listed RV makers among its main customers for meranti (lauan) plywood. It told Earthsight and Auriga that it stopped buying plywood from Southeast Asia after 2025 and closed at the end of that year.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>64</sup></a> Wood Brokerage International and Far East American openly market Indonesian plywood to RV makers and the panel makers that supply them.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>65</sup></a> They did not respond to our requests for comment.</p>
<p>MJB Wood has supplied at least four RV makers, directly or through parts makers. It has been Jayco’s largest supplier of lauan and has supplied RV parts makers Patrick Industries and Genesis Products, both among Thor’s 10 largest suppliers.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>66</sup></a> MJB Wood, Great Lakes Lamination and Genesis Products did not respond to our requests for comment.</p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/pt-kayu-lapis-asli-murni-v9.jpg" width="1600" height="1016" alt="Supply chain diagram: timber from PT Indosubur Sukses Makmur, PT Wana Kaltim Lestari and PT Tridaya Hutan Lestari flows through PT Kayu Lapis Asli Murni to US importers, RV parts makers and the RV makers Thor, Forest River and Winnebago." loading="lazy" decoding="async"><figcaption><p>Tracing deforestation wood from Borneo to the US RV industry via Kayu Lapis Asli Murni © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p>Segara Timber, which in 2025 sourced 46 per cent of its wood from forest clearance, sent 78 per cent of its plywood exports that year to a single buyer: Argo Fine Imports, the largest US importer of Indonesian lauan plywood.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>67</sup></a> Argo supplies Patrick Industries, which in turn supplies RV makers Thor, Forest River and Winnebago.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>68</sup></a> Thor and Forest River alone accounted for 28 per cent of Patrick’s sales in 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>69</sup></a> Segara Timber told Earthsight and Auriga that it does not segregate in its operations logs from different origins, meaning that any products its produced likely contain wood from deforestation. Segara also said it has no knowledge of where Argo Fine Imports sells its products.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>70</sup></a> Argo did not respond to our request for comment.</p>
<p>With the data available, we cannot prove that a particular vehicle in the US contains wood from a particular concession in Indonesia. But the companies supplying America’s biggest RV makers are buying plywood from mills that use deforestation timber, and none of those RV makers have shown that they take steps to keep that wood out of their vehicles.</p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/pt-segara-timber-v3.jpg" width="2183" height="932" alt="Supply chain diagram: timber from PT Tanjung Redeb Hutani, PT Kaltim Bhumi Palma and PT Mulia Agro Utama flows through PT Segara Timber and Argo Fine Imports to Patrick Industries, then to Thor, Winnebago and Forest River." loading="lazy" decoding="async"><figcaption><p>Tracing deforestation wood from Borneo to the US RV industry via Segara Timber © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Selling the outdoors</strong></p>
<p>The RV industry’s latest campaign to promote RVing as recreation, ‘Just Beyond Your Door’, promises Americans “a quiet escape in nature,” with images of sweeping landscapes in every season.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>71</sup></a> Spending time in nature and enjoying the great outdoors are among the top reasons Americans give for buying an RV.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>72</sup></a></p>
<p>But the forests in those adverts are not the only ones the industry depends on. Inside the walls of many RVs is plywood from the forests of Borneo, produced by an industry linked to large-scale deforestation. The industry’s own reporting is silent on this. Thor describes sustainability as fundamental to its business. Yet its 2025 sustainability report does not mention lauan or tropical wood.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>73</sup></a></p>
<p>Where the law requires it, Thor checks where its wood comes from: in Europe, its subsidiary Erwin Hymer Group has introduced checks to comply with the EU’s deforestation law, including collecting the locations where its wood was produced.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>74</sup></a> The company’s sustainability report describes no such checks in the US. Patrick Industries’ 2025 report says only that some of its sites are certified to sell Forest Stewardship Council (FSC) wood, but does not mention lauan or tropical wood either.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>75</sup></a></p>
<p>RV makers owe it to Borneo’s forests and communities, and to the millions of customers who bought an RV to get closer to nature, to make sure their vehicles are not built from nature’s destruction. So why, after more than a year of warnings, are they still using wood linked to deforestation?</p>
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
<h2 class="ts-xlarge"><strong>Chapter 4. </strong></h2>
<p class="ts-large">Silence in Elkhart</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Campaigners turned away</strong></p>
<p>Since the publication of <em>Unhappy Campers</em> in August 2025, the industry has faced pressure from every direction. US campaign group Mighty Earth has spent much of the past year trying to get RV makers to the table. It asked to meet with Thor, Winnebago, Forest River and Patrick Industries. Each company either declined or did not reply.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>76</sup></a></p>
<p>So in March 2026, Mighty Earth took its message to the streets of Elkhart, Indiana – the small Midwestern city at the heart of the US RV industry. Billboards appeared across town with a blunt message: “RVs shouldn’t kill orangutans.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>77</sup></a></p>
<p>In May 2026, Mighty Earth raised the pressure again. Campaigners delivered nearly 100,000 petition signatures to the headquarters of Thor, Forest River and Patrick Industries, and to a regional Winnebago office, calling on the companies to source their wood sustainably. Once more, none of the companies’ senior executives agreed to meet them, although a Winnebago representative accepted the petition. “They just want this story to go away, but it’s only getting bigger,” Mike Oles, Indiana director at Mighty Earth, told Earthsight. “Now we are talking to members of Congress and even the Governor of Indiana.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>78</sup></a></p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mighty-earth-petition-1.jpg" width="750" height="460" alt="Campaigners deliver a petition beside a truck reading “Stop killing Indonesian rainforests for your RVs!”" loading="lazy" decoding="async"><figcaption><p>Campaigners from Mighty Earth delivering a petition with nearly 100,000 signatures to Forest River’s HQ, Elkhart, Indiana, May 2026 © Rachael Mercado Photography for Mighty Earth</p></figcaption></figure>
<p class="ts-xxsmall"><strong>One reply, no policy change</strong></p>
<p>Winnebago is also the only company to have responded publicly to Mighty Earth’s campaign. In a response quoted in an RVtravel.com article, it said it was working with suppliers to assess whether it could switch to lauan plywood certified as sustainable by third-party schemes, but pointed to cost and operational concerns.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>79</sup></a></p>
<p>In a March 2026 email exchange with Mighty Earth and Earthsight, Winnebago declined a meeting, but mentioned plans to use more composite materials and less lauan and other higher-risk tropical plywood, with further cuts planned for the remainder of 2026. Where it still used lauan, it said it was evaluating the feasibility of using wood certified as sustainable by the Forest Stewardship Council (FSC). </p>
<p>In October 2026, responding to Earthsight and Auriga, Winnebago said its reliance on lauan had “declined meaningfully” as a result of material substitutions. It gave no figures. It said it was still evaluating FSC-certified wood “where commercially viable and operationally feasible.” Our estimates suggest the extra cost of using only FSC-certified wood would be just $20 per RV (see <a href="#chapter-5">Chapter 5</a>). Winnebago said it was important to distinguish between concerns about “upstream sourcing practices” and what can be shown about the materials in its own products.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>80</sup></a></p>
<p>Yet the company has made no known changes to its sourcing policies. Thor, Forest River and Patrick Industries did not respond to our requests for comment.</p>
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
<p class="ts-xxsmall"><strong>Questions from Wall Street and Washington</strong></p>
<p>The questions have not come only from campaigners. In its Q&amp;A with investors covering the first quarter of its 2026 financial year, Thor Industries was asked about the sustainability of its lauan sourcing. Thor did not commit to phasing out wood linked to deforestation. Instead, it suggested that “recent tariff changes are naturally shifting the market away from lauan plywood.”</p>
<p>It pointed to certifications and extra checks on foreign suppliers. It also described compliance with US laws such as the Lacey Act, which does not cover wood from forests cleared legally. Thor said it does not disclose “granular sourcing details,” leaving its shareholders without the means to examine its supply chains or test its environmental claims for themselves.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>81</sup></a></p>
<p>In October 2026, the issue reached Washington. Representative Andrea Salinas and Senator Cory Booker led eight members of Congress in calling on Thor, Forest River, Winnebago and Patrick Industries to remove deforestation-linked timber from their supply chains.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>82</sup></a> They asked the companies to require independent certification of all their wood and to speed up the switch to domestic hardwoods or composites. Their intervention adds the weight of Congress to concerns that campaigners, journalists and investors have been raising for more than a year.</p>
<p class="ts-xxsmall"><strong>Lobbying instead of reform</strong></p>
<p>While campaigners pressed RV makers to clean up their supply chains, the industry was fighting a different battle: to keep Indonesian lauan cheap. Over the past year, US trade policy has made the plywood far more expensive. In October 2025, lauan from Indonesia became subject to a new 19 per cent tariff under the Trump administration’s 'reciprocal' tariffs.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>83</sup></a></p>
<p>At the same time, domestic US plywood makers persuaded the government to investigate whether plywood from Indonesia, China and Vietnam was being sold in the US at unfairly low prices and with unfair government subsidies.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>84</sup></a> In July 2026, the US Department of Commerce confirmed anti-dumping and countervailing duties – extra charges designed to offset unfair pricing and subsidies – on Indonesian plywood, including lauan.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>85</sup></a></p>
<p>The RV Industry Association (RVIA), the trade group representing the US RV industry whose members include Thor, Forest River, Winnebago and Patrick Industries, pushed back at every stage, with mixed success. It worked with members of Congress and the Commerce Department to get lauan exempted from the reciprocal tariff, and a US-Indonesia trade agreement signed in February 2026 did exactly that.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>86</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>87</sup></a></p>
<p>In July 2026, the US placed a new 10 per cent tariff on imports from Indonesia and 59 other countries for failing to stop goods made with forced labour from entering their markets. The RVIA lobbied US trade officials again, and lauan was exempted.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>88</sup></a></p>
<p>The anti-dumping and countervailing duties proved harder to escape. The RVIA asked the Commerce Department to exclude lauan, and at a US International Trade Commission hearing in July 2026 argued that the thin tropical plywood used in RVs does not compete with US-made plywood.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>89</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>90</sup></a> Neither agreed: the Commerce Department kept lauan within the scope of the duties, and the commission included it in its final ruling in August 2026.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>91</sup></a></p>
<p>Throughout, the industry’s efforts have gone into keeping a tropical hardwood cheap and available, not into addressing the destruction behind it.</p>
  </div>
  <div class="tc-media">
    <div class="tc-sticky">
      <figure class="tc-item is-active"><img src="/mockups/off-track/assets/img/1.jpg" width="1080" height="1350" alt="Letter from members of Congress, page 1." loading="lazy" decoding="async"></figure>
      <figure class="tc-item"><img src="/mockups/off-track/assets/img/2.jpg" width="1080" height="1350" alt="Letter from members of Congress, page 2." loading="lazy" decoding="async"></figure>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>An ambassador for the timber trade</strong></p>
<p>The timber trade also sits close to political power in Indonesia. In May 2026, the Indonesian embassy in Washington hosted an event with the Indonesian forestry ministry and the Association of Indonesian Forest Concessionaires (APHI), aimed at expanding US market access for Indonesian forest products, including those used to build RVs.</p>
<p>Opening the event, Indonesia’s ambassador to the US, Indroyono Soesilo, stressed the importance of the trade by citing a figure first published by Earthsight: that the US RV industry uses about 500 tropical trees a day, most of them from Indonesia.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>92</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>93</sup></a></p>
<p>Soesilo chaired APHI, which represents hundreds of forest concessionaires, from 2016 and was re-elected in December 2021.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>94</sup></a> He stood down in 2025, the year he became ambassador.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>95</sup></a> His move from leading an industry association to promoting its exports as a diplomat raises questions about potential conflicts between industry interests and the public interest in responsible forest management.</p>
<figure class="inline-media size-110"><img src="/mockups/off-track/assets/img/mof-slides-indonesian-embassy-us-event-rv-industry.png" width="750" height="424" alt="Indonesian Ministry of Forestry slide promoting Indonesian wood products to the US RV industry." loading="lazy" decoding="async"><figcaption><p>Slide from an Indonesian Ministry of Forestry presentation highlighting the use of Indonesian lauan plywood in US RV manufacturing, at an event hosted by the Indonesian Embassy in Washington, DC © Indonesia’s Ministry of Forestry</p></figcaption></figure>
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
<h2 class="ts-xlarge"><strong>Chapter 5.</strong></h2>
<p class="ts-large">A better way to build</p>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Alternatives exist</strong></p>
<p>For years, the RV industry has argued that it has no choice but to use lauan. Its trade body, the RVIA, says lauan has “unique properties” that make it essential to RV construction, and that “there are no domestic alternatives.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>96</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>97</sup></a></p>
<p>The evidence points the other way. Composite panels already offer an alternative. Azdel, which makes composite panels for RVs under its Azdel Onboard brand, says they are about half the weight of lauan at the same thickness; they reduce noise; and they require “no deforestation” to produce.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>98</sup></a> Lighter vehicles also use less fuel.</p>
<p>In December 2021, Thor Industries bought Elkhart Composites through its subsidiary Airxcel, saying its composite panels would reduce the industry’s dependence on lauan sidewalls. Thor’s chief executive, Bob Martin, called the panels “a far more sustainable solution than traditional lauan-based sidewalls” and admitted that “for decades, the RV industry has sourced lauan wood from tropical hardwood forests which continue to be over-harvested.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>99</sup></a> Thor sold Elkhart Composites to Patrick Industries in February 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>100</sup></a></p>
<p class="ts-xxsmall"><strong>Price comes first</strong></p>
<p>If composites are lighter and do not require forests to be cleared, why is the industry still so reliant on lauan?</p>
<p>Tony Barthel, a former RV dealership employee who now reviews RVs and related products, put it plainly in a May 2026 article for RVTravel: “the bottom line is that lauan is cheap.” The RV industry, he wrote, is “motivated by numbers more than almost anything.”<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>101</sup></a></p>
<p>Executives at Patrick Industries, which now owns Elkhart Composites, have made a similar point. In July 2026, Patrick’s president, Jeff Rodino, pointed investors to the new anti-dumping and countervailing duties on lauan plywood from Indonesia. In the same exchange, chief executive Andy Nemeth said that if plywood prices rose above those of composites, the company would expect customers to start switching.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>102</sup></a> Patrick’s comments suggest that if the industry does move away from lauan, it will be because trade duties have raised its price, not because of the damage it does to forests.</p>
<p class="ts-xxsmall"><strong>A small price for responsible sourcing</strong></p>
<p>Even where companies choose to keep using lauan, they could take a simple step towards sustainability: require it to be certified as sustainable by the Forest Stewardship Council (FSC), the leading global timber certification scheme.</p>
<p>Major US retailers already demand this kind of standard. In January 2024, The Home Depot announced a new wood purchasing policy requiring independent third-party sustainability certification for all wood in its products harvested in Borneo or Sumatra.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>103</sup></a> Lowe’s lists Indonesia as a high-risk country and requires wood from high-risk areas to be FSC-certified.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>104</sup></a> As the largest consumer of tropical wood in the US, the RV industry should meet the same standard.</p>
<p>But certification alone is not enough, given major issues in some FSC-certified forests. In Indonesian Papua, home to some of Asia’s last intact forest landscapes – vast areas of forest never touched by industrial activity – satellite images show FSC-certified logging cutting deep into pristine rainforest, wreaking clear and substantial damage.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>105</sup></a> If RV makers respond to pressure by buying certified lauan from Papua, they risk swapping one form of forest destruction for another. Beyond simply buying FSC-certified wood, they must also find out exactly where that wood comes from and conduct independent checks to ensure the logging is genuinely sustainable.</p>
<p>The cost of acting would be small. We estimate that if RV makers required all their lauan to be FSC-certified, the average price of an RV would rise by at most $20.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>106</sup></a><sup> </sup>Manufacturers could easily absorb the cost themselves, leaving prices unchanged. For Thor, covering this would have cost at most $2.71 million across all the new RVs it sold in the US and Canada in 2025 – about 1 per cent of its $258.56 million profit.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>107</sup></a></p>
  </div>
</section>
<section class="s-media">
  <figure><img src="/mockups/off-track/assets/img/rv-graphic-v2.jpg" width="1600" height="1137" alt="Infographic: three companies dominate the US RV market. Thor Industries, Forest River and Winnebago made 84% of all new RVs sold in the US and Canada in 2025." loading="lazy" decoding="async"><figcaption><p>Thor, Forest River and Winnebago make up 84% of the North American RV market © Auriga / Earthsight</p></figcaption></figure>
</section>
<section class="s-text">
  <div class="col-8">
<p class="ts-xxsmall"><strong>Legal is not enough</strong></p>
<p>Apart from TRH’s logging, much of the forest destruction we have linked to the RV industry was legal under Indonesian law. Indonesia allows companies to clear natural forest to make way for timber and palm oil plantations. But legal does not mean sustainable. This legal clearance still means the total, permanent destruction of some of the world’s most diverse and important forests.</p>
<p>The mills’ responses to our investigation findings show why this matters. Segara Timber and Aksha Karunia both told us that their checks on suppliers stop at legality: valid permits, transport documents and timber legality certificates. Segara said it will buy timber from any supplier whose documents are in order, and that it has no insight into how the forest concession companies manage their operations.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>108</sup></a><sup>, </sup><a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>109</sup></a> Neither company mentioned any policy to avoid buying timber from forest clearance, and neither has published one. As long as the legal paperwork is in order, wood from destroyed forest passes through the system unchecked.</p>
<figure class="inline-media is-video size-110"><div class="video-frame"><video width="1280" height="720" muted loop playsinline preload="none" poster="/mockups/off-track/assets/img/video-project-13-frame-0ms.jpg" data-autoplay><source data-src="/mockups/off-track/assets/video/video-project-13.mp4" type="video/mp4"></video><button class="video-toggle" type="button" aria-label="Pause video" data-video-toggle></button></div><figcaption><p>Aksha Karunia Mill, the largest Indonesian exporter of lauan plywood to the US, sourced deforestation timber in 2026. Jombang, East Java, August 2026 © Auriga / Earthsight</p></figcaption></figure>
<p>Importers might ask mills to keep timber from cleared forest out of their orders. But Segara Timber told us it mixes all the natural forest timber it buys, wherever it comes from. Wood from cleared rainforest can therefore end up in any sheet of its plywood, including those bound for the US.</p>
<p>Since mills either mix together timber from different sources, or cannot prove they keep it apart, importers have only one safe option: stop buying from mills that use timber from cleared forest altogether. This is also simple to check. Mills already report to the Indonesian government which concessions supply the logs they use, so importers only have to ask to see these records.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>110</sup></a> Comparing against satellite imagery and NGO reports would indicate which concessions have been clearing forest, as would details in the sourcing reports themselves, which list logs produced under conversion permits separately from those from selective logging or plantations.</p>
<p>Regulators in some markets are starting to close loopholes that let through wood sourced through damaging, albeit legal, deforestation. From 30 December 2026, the EU Deforestation Regulation (EUDR) will require companies selling wood products in the EU to show that these goods were both produced legally and did not come from land deforested or degraded after 31 December 2020.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>111</sup></a></p>
<p>The same rules will apply to six other commodities, including palm oil, cocoa and coffee. Complying with local laws in producer countries will no longer be enough. Products from forests destroyed after 2020 will be banned from the EU market, even if the clearing was legal.</p>
<p>The US has no equivalent law. Its main tool, the Lacey Act, bans the import and sale of illegally harvested wood, but it does not cover wood from forests that were cleared legally. A bill introduced in Congress in May 2026, the Trade Responsibly for Environmental Emissions (TREE) Act, would change this.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>112</sup></a> From 2029, it would ban the import and sale of products linked to deforestation after 2020, whether legal or not, and require importers to check and report on where these products come from.</p>
<p>This would give the US a framework broadly similar to the EUDR. The bill’s prospects in Congress are uncertain, but it offers a clear model for closing the gap our findings expose.</p>
<p>While the US considers stronger, EUDR-style laws that would cover legal as well as illegal deforestation, it should enforce the one it already has. The Department of Justice should investigate the companies we have linked to TRH’s logging – Northwest Hardwoods, Affiliated Resources and Canusa Wood Products – for possible breaches of the Lacey Act. It should also investigate the companies, including RV makers, that bought lauan from them.</p>
<p class="ts-xxsmall"><strong>The industry does not need to wait</strong></p>
<p>With limited political will for new environmental rules in the US, the RV industry cannot rely on regulation to force change – and it does not need to. Just three companies – Thor, Forest River and Winnebago – sold 84 per cent of new RVs in the US and Canada in 2025.<a href="https://www.earthsight.org.uk/media/download/2722" target="_blank" rel="noopener"><sup>113</sup></a> Decisions in just three boardrooms could reshape the supply chains of an entire industry. Alternatives to Indonesian plywood exist. The cost of moving towards sustainability would be a fraction of their profits. And the first to move would stand apart from its competitors in the eyes of the many customers who buy an RV to get closer to nature and care about its protection. All that is missing is the decision to act.</p>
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
      <img class="sp-img" src="/mockups/off-track/assets/img/screenshot-2026-11-18-111437.png" width="1536" height="900" alt="Collage of photos: an RV, a timber mill, the New York Stock Exchange, a US flag, RVs in a campground, the US Capitol and an Indonesian flag." loading="lazy" decoding="async">
      <div class="sp-hl" aria-hidden="true"></div>
    </div>
  </div>
  <div class="sp-steps">
    <div class="sp-step align-center" data-frame="{&quot;align&quot;: null}">
      <div class="sp-card">
<p class="ts-normal ta-center"><span class="c-blue"><strong>Recommendations</strong></span></p>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [0.2, 0.2, 32.5, 55.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>RV makers and their suppliers</strong></p>
<ul data-text-block-font=""><li>Thor Industries, Forest River and Winnebago, and their suppliers, including Patrick Industries and Genesis Products, should take urgent action to remove deforestation wood from their supply chains and ensure all wood used is both legal and sustainable</li><li>US importers of Indonesian lauan plywood, including Argo Fine Imports, MJB Wood and Great Lakes Lamination, should stop buying from mills that use deforestation wood, and require their suppliers to trace all timber to the concession where it was cut</li><li>RV makers and lauan plywood importers should commission an independent expert assessment of their wood supplies, tracing them back to where the wood was grown, and publish the results</li><li>They should adopt detailed wood buying policies of the kind already used by other US companies facing similar risks. These policies should:</li>
</ul>
<p>• Prohibit the purchase of products made by mills that use deforestation wood</p>
<p>• Require wood to be independently certified as legal, sustainable and deforestation-free by FSC, under its new, stricter standard for compliance with the EUDR</p>
<p>• Address continued weaknesses in FSC by also demanding full traceability, checked by audits and scientific testing</p>
<p>• Exclude timber from intact forest landscapes, such as those in Indonesian Papua, even when it is FSC-certified</p>
<p>• Require annual publication of progress against the policy</p>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [33.6, 0.4, 32.5, 55.5], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Indonesian plywood mills</strong></p>
<ul data-text-block-font=""><li>Mills including Kayu Lapis Asli Murni, Segara Timber and Aksha Karunia should stop buying timber linked to the clearance of natural forest</li><li>Mills should publish lists of the concessions that supply them with logs, including their annual raw material sourcing reports</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [67.5, 0.1, 32.3, 55.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>Shareholders, banks and investors</strong></p>
<ul data-text-block-font=""><li>Thor Industries (THO), Winnebago (WGO) and Forest River (through Berkshire Hathaway, BRK) are all listed on the New York Stock Exchange, while supplier Patrick Industries (PATK) is listed on NASDAQ. Shareholders of these businesses should demand action on the issues raised in this report, which threaten to damage their brands, sales and profits, and are contrary to the sustainability promises made to investors</li><li>Banks and investors financing Indonesian plywood mills and plantation companies should make an end to deforestation a condition of their financial support</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [0.2, 58.9, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>US enforcement agencies </strong></p>
<ul data-text-block-font=""><li>The US Department of Justice should investigate possible breaches of the Lacey Act by companies that imported plywood into the US from Indonesian mills supplied by PT Tanjung Redeb Hutani between October 2022 and July 2024, including PT Basirih Industrial. The investigation should also cover the companies, including RV makers, that bought this plywood from these importers</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [25.3, 58.6, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>RV buyers, owners and retailers</strong></p>
<ul data-text-block-font=""><li>RV buyers, owners and retailers should demand that RV manufacturers take the urgent actions listed above, and raise the issue with their local dealers, who should add their weight to calls for action by the manufacturers</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [50.5, 58.9, 24.2, 40.7], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>US policymakers</strong></p>
<ul data-text-block-font=""><li>US policymakers should support the TREE Act and work towards strong, enforceable measures to prevent deforestation-linked products from entering the US market</li>
</ul>
      </div>
    </div>
    <div class="sp-step align-right" data-frame="{&quot;align&quot;: &quot;right&quot;, &quot;box&quot;: [75.7, 58.9, 24.1, 40.8], &quot;line&quot;: 10, &quot;darken&quot;: false}">
      <div class="sp-card">
<p class="ts-xxsmall"><strong>The Indonesian government</strong></p>
<ul data-text-block-font=""><li>The Indonesian government should investigate PT Tanjung Redeb Hutani’s logging in the Suaran protected area, and how this timber came to be recorded as legal clearance timber</li><li>It should recognise the customary land rights of Indigenous communities, and make sure companies resolve disputes with them fairly, including the Dayak Basap community’s claims against PT Tridaya Hutan Lestari</li><li>It should issue a regulation that provides legal protection for all remaining natural forest in the country, including in concessions and on private land, which would mean any deforestation in Indonesia would be categorised as illegal</li>
</ul>
      </div>
    </div>
  </div>
</section>
<section class="s-text">
  <div class="col-8">
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/off-track-responses" class="btn" target="_blank" rel="noopener">Company responses</a></p>
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/media/download/2722" class="btn" target="_blank" rel="noopener">References</a></p>
<p class="btn-wrap ta-center"><a href="https://www.earthsight.org.uk/news/off-track-press" class="btn" target="_blank" rel="noopener">Press release</a></p>
<p class="ts-xxsmall"><strong>Credits </strong></p>
<p>Research: <a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener">Earthsight</a> and <a href="https://auriga.or.id/" target="_blank" rel="noopener">Auriga Nusantara</a> <br>Footage and imagery:<a href="https://www.earthsight.org.uk/" target="_blank" rel="noopener"> Earthsight</a>, <a href="https://auriga.or.id/" target="_blank" rel="noopener">Auriga Nusantara</a> and <a href="https://mightyearth.org/" target="_blank" rel="noopener">Mighty Earth </a><br>Cover illustration: <a href="https://www.instagram.com/alicekmccall/" target="_blank" rel="noopener">Alice McCall</a> <br></p>
<p class="ts-xxsmall"><strong>Acknowledgements<br></strong></p>
<p>Earthsight and Auriga Nusantara would like to extend their sincere thanks to Mighty Earth for its ongoing campaign work on the ground in the US, helping to raise awareness of the issues highlighted in this report, and to the many Indonesian civil society groups working to document, halt and reverse tropical forest loss and its impacts.</p>
<p>We are also grateful to the individuals and organisations who generously shared their time, knowledge and invaluable insights in support of this research, and to our donors which supported this work.</p>
<p class="ts-smallest"><em>The content of this publication is the sole responsibility of Earthsight and cannot in any way be taken to reflect the opinions of the individuals or organisations who contributed to this research, or our donors.</em></p>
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
  <button class="to-top" type="button" aria-label="Back to top" data-to-top>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" /></svg>
  </button>
  <script src="/mockups/off-track/js/main.js?v=20261126m" defer></script>
</body>
</html>
@endverbatim
