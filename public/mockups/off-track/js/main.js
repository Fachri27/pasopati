/* Off Track — interactions: nav state, reading progress, scrollpoints,
   two-column media switching, gallery and lazy video playback. */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  var rafPending = false;
  var scrollHandlers = [];

  /* Labels set from script follow the page language (<html lang>). */
  var labels = document.documentElement.lang === 'id'
    ? { navOpen: 'Buka menu bab', navClose: 'Tutup menu bab', play: 'Putar video', pause: 'Jeda video' }
    : { navOpen: 'Open chapter menu', navClose: 'Close chapter menu', play: 'Play video', pause: 'Pause video' };

  function onScroll(fn) { scrollHandlers.push(fn); }
  function runScroll() {
    rafPending = false;
    for (var i = 0; i < scrollHandlers.length; i++) scrollHandlers[i]();
  }
  window.addEventListener('scroll', function () {
    if (!rafPending) { rafPending = true; requestAnimationFrame(runScroll); }
  }, { passive: true });
  window.addEventListener('resize', function () { requestAnimationFrame(runScroll); });

  /* ---------------------------------------------------------- nav */

  var nav = document.querySelector('.site-nav');
  var toggle = document.querySelector('.nav-toggle');
  var links = Array.prototype.slice.call(document.querySelectorAll('[data-nav]'));
  var chapters = Array.prototype.slice.call(document.querySelectorAll('[data-chapter]'));

  function setOpen(open) {
    nav.classList.toggle('is-open', open);
    document.documentElement.classList.toggle('nav-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? labels.navClose : labels.navOpen);
  }
  toggle.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); });
  links.forEach(function (a) { a.addEventListener('click', function () { setOpen(false); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
  });

  function updateActive() {
    var mid = window.innerHeight * 0.4;
    var current = null;
    chapters.forEach(function (c) {
      var r = c.getBoundingClientRect();
      if (r.top <= mid && r.bottom > mid) current = c.id;
    });
    links.forEach(function (a) {
      var on = a.getAttribute('data-nav') === current;
      a.classList.toggle('is-active', on);
      if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
    });
  }
  onScroll(updateActive);

  /* ------------------------------------------------ reading progress */

  var bar = document.querySelector('.reading-progress span');
  onScroll(function () {
    var max = document.documentElement.scrollHeight - window.innerHeight;
    var p = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
    bar.style.transform = 'scaleX(' + p + ')';
  });

  /* --------------------------------------------------- scrollpoints */

  function Scrollpoints(section) {
    this.section = section;
    this.stage = section.querySelector('.sp-stage');
    this.media = section.querySelector('.sp-media');
    this.img = section.querySelector('.sp-img');
    this.hl = section.querySelector('.sp-hl');
    this.steps = Array.prototype.slice.call(section.querySelectorAll('.sp-step'));
    this.frames = this.steps.map(function (s) { return JSON.parse(s.getAttribute('data-frame')); });
    this.index = -1;
    var self = this;
    // Load the stage image eagerly once the section is near, so its size is known.
    this.img.loading = 'eager';
    if (this.img.complete && this.img.naturalWidth) this.layout(true);
    else this.img.addEventListener('load', function () { self.layout(true); });
  }

  Scrollpoints.prototype.activeIndex = function () {
    // A step takes over when its top passes mid-screen, i.e. as its card
    // starts rising from the bottom edge.
    var trigger = window.innerHeight * 0.5;
    var idx = 0;
    for (var i = 0; i < this.steps.length; i++) {
      if (this.steps[i].getBoundingClientRect().top <= trigger) idx = i;
    }
    return idx;
  };

  Scrollpoints.prototype.update = function () {
    var r = this.section.getBoundingClientRect();
    if (r.bottom < -100 || r.top > window.innerHeight + 100) return;
    var idx = this.activeIndex();
    if (idx !== this.index) { this.index = idx; this.layout(false); }
  };

  Scrollpoints.prototype.layout = function (instant) {
    if (!this.img.naturalWidth) return;
    var f = this.frames[Math.max(0, this.index)] || {};
    var W = this.stage.clientWidth;
    var H = this.stage.clientHeight;
    var iw = this.img.naturalWidth;
    var ih = this.img.naturalHeight;
    var wide = W >= 900;

    // Area the image (or its highlight) is fitted into, measured from the
    // original at 1440×900 and 360×660: a plain opening frame fills the
    // screen with a 2.5% margin; otherwise the margin is ~8% / 12%. On wide
    // screens a text card takes its half plus a 30px gap; on phones the
    // cards sit over the image instead.
    var area;
    if (!f.box && !f.align) {
      var m = Math.round(W * 0.025);
      area = { x: m, y: m, w: W - m * 2, h: H - m * 2 };
    } else {
      var padX = Math.round(W * 0.083);
      var padY = Math.round(H * 0.12);
      var gap = 30;
      area = { x: padX, y: padY, w: W - padX * 2, h: H - padY * 2 };
      if (wide && f.align === 'left') { area.x = W / 2 + gap; area.w = W - padX - area.x; }
      if (wide && f.align === 'right') { area.w = W / 2 - gap - padX; }
    }

    var box = f.box ? { x: f.box[0] / 100, y: f.box[1] / 100, w: f.box[2] / 100, h: f.box[3] / 100 }
                    : { x: 0, y: 0, w: 1, h: 1 };
    var s = Math.min(area.w / (box.w * iw), area.h / (box.h * ih));
    var w = iw * s;
    var h = ih * s;
    var x = area.x + area.w / 2 - (box.x + box.w / 2) * w;
    var y = area.y + area.h / 2 - (box.y + box.h / 2) * h;

    var media = this.media;
    if (instant) media.style.transition = 'none';
    media.style.width = w + 'px';
    media.style.height = h + 'px';
    media.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0)';
    if (instant) { void media.offsetWidth; media.style.transition = ''; }

    var hl = this.hl;
    if (f.box && !f.hidden) {
      hl.style.left = f.box[0] + '%';
      hl.style.top = f.box[1] + '%';
      hl.style.width = f.box[2] + '%';
      hl.style.height = f.box[3] + '%';
      hl.style.borderWidth = Math.min(f.line || 4, 10) + 'px';
      hl.classList.add('is-on');
      hl.classList.toggle('is-darken', !!f.darken);
    } else {
      hl.classList.remove('is-on', 'is-darken');
    }
  };

  var scrollpoints = Array.prototype.slice.call(document.querySelectorAll('[data-scrollpoints]'))
    .map(function (el) { return new Scrollpoints(el); });
  onScroll(function () { scrollpoints.forEach(function (sp) { sp.update(); }); });
  window.addEventListener('resize', function () { scrollpoints.forEach(function (sp) { sp.layout(true); }); });

  /* -------------------------------------------- two-column switching */

  var twocols = Array.prototype.slice.call(document.querySelectorAll('[data-twocol]')).map(function (el) {
    return { el: el, items: Array.prototype.slice.call(el.querySelectorAll('.tc-item')), index: 0 };
  });
  onScroll(function () {
    twocols.forEach(function (t) {
      if (t.items.length < 2) return;
      var r = t.el.getBoundingClientRect();
      // 0 when the section's top reaches mid-screen, 1 when its bottom does.
      var p = (window.innerHeight * 0.5 - r.top) / r.height;
      var idx = Math.min(t.items.length - 1, Math.max(0, Math.floor(p * t.items.length)));
      if (idx !== t.index) {
        t.items[t.index].classList.remove('is-active');
        t.items[idx].classList.add('is-active');
        t.index = idx;
      }
    });
  });

  /* ---------------------------------------------------------- gallery */

  Array.prototype.slice.call(document.querySelectorAll('[data-gallery]')).forEach(function (g) {
    var track = g.querySelector('.gal-track');
    var prev = g.querySelector('[data-gal-prev]');
    var next = g.querySelector('[data-gal-next]');
    function step(dir) {
      track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
    }
    function sync() {
      prev.disabled = track.scrollLeft <= 4;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    }
    prev.addEventListener('click', function () { step(-1); });
    next.addEventListener('click', function () { step(1); });
    track.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    window.addEventListener('load', sync);
    sync();
  });

  /* ---------------------------------------------- lazy video playback */

  var videos = Array.prototype.slice.call(document.querySelectorAll('video[data-autoplay]'));

  function loadVideo(v) {
    if (v.dataset.loaded) return;
    Array.prototype.slice.call(v.querySelectorAll('source[data-src]')).forEach(function (s) {
      s.src = s.getAttribute('data-src');
    });
    v.load();
    v.dataset.loaded = '1';
  }

  function play(v) {
    if (reduceMotion.matches || v.dataset.userPaused) return;
    var p = v.play();
    if (p && p.catch) p.catch(function () {});
  }

  if ('IntersectionObserver' in window) {
    var near = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { loadVideo(e.target); near.unobserve(e.target); } });
    }, { rootMargin: '150% 0px' });
    var visible = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) play(e.target); else e.target.pause(); });
    }, { threshold: 0.01 });
    videos.forEach(function (v) {
      // Fixed backgrounds are always "in view"; watch their section instead.
      var watch = v.closest('.s-tom') || v;
      near.observe(v);
      if (watch !== v) {
        new IntersectionObserver(function (entries) {
          entries.forEach(function (e) { if (e.isIntersecting) { loadVideo(v); play(v); } else v.pause(); });
        }, { threshold: 0 }).observe(watch);
      } else {
        visible.observe(v);
      }
    });
  } else {
    videos.forEach(function (v) { loadVideo(v); play(v); });
  }

  Array.prototype.slice.call(document.querySelectorAll('[data-video-toggle]')).forEach(function (btn) {
    var v = btn.parentNode.querySelector('video');
    function sync() {
      var paused = v.paused;
      btn.classList.toggle('is-paused', paused);
      btn.setAttribute('aria-label', paused ? labels.play : labels.pause);
    }
    btn.addEventListener('click', function () {
      loadVideo(v);
      if (v.paused) { delete v.dataset.userPaused; var p = v.play(); if (p && p.catch) p.catch(function () {}); }
      else { v.dataset.userPaused = '1'; v.pause(); }
    });
    v.addEventListener('play', sync);
    v.addEventListener('pause', sync);
    sync();
  });

  runScroll();

  /* ---------------------------------------------------- scroll to top */

  var toTop = document.querySelector('[data-to-top]');
  if (toTop) {
    onScroll(function () { toTop.classList.toggle('is-visible', window.scrollY > 300); });
    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' });
    });
  }

  /* Switching language keeps the reader in the chapter they are reading:
     chapter ids are the same in both languages. */
  Array.prototype.slice.call(document.querySelectorAll('[data-lang-switch]')).forEach(function (a) {
    a.addEventListener('click', function () {
      var current = document.querySelector('[data-nav].is-active');
      a.hash = current ? current.getAttribute('data-nav') : '';
    });
  });

  /* ------------------------------------------- Pasopati site menu */

  var ppMenu = document.querySelector('[data-pp-menu]');
  if (ppMenu) {
    /* The chapter bar's own language switch only shows once the site
       navbar (which carries one too) has scrolled out of view. */
    var ppNav = document.querySelector('.pp-nav');
    if (ppNav && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        document.documentElement.classList.toggle('pp-gone', !entries[0].isIntersecting);
      }).observe(ppNav);
    } else {
      document.documentElement.classList.add('pp-gone');
    }
    var ppOpenBtn = document.querySelector('[data-pp-open]');
    var ppCloseBtn = ppMenu.querySelector('[data-pp-close]');
    var ppOverlay = document.querySelector('[data-pp-overlay]');
    var ppIsOpen = function () { return document.documentElement.classList.contains('pp-open'); };
    var setPp = function (open) {
      document.documentElement.classList.toggle('pp-open', open);
      ppOpenBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      (open ? ppCloseBtn : ppOpenBtn).focus();
    };
    ppOpenBtn.addEventListener('click', function () { setPp(!ppIsOpen()); });
    ppCloseBtn.addEventListener('click', function () { setPp(false); });
    ppOverlay.addEventListener('click', function () { setPp(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && ppIsOpen()) setPp(false);
    });
  }
  /* ------------------------------------------------------ preloader */

  /* Holds the page behind an overlay until every image has been fetched, so
     nothing pops in while reading. Images are lazy in the markup, so they are
     requested here through Image(); the lazy <img> tags then render straight
     from cache. Videos are not preloaded (they stream when scrolled to). */
  (function () {
    var root = document.documentElement;
    var pre = document.getElementById('ot-preloader');
    if (!pre || !root.classList.contains('ot-loading')) return;
    clearTimeout(window.__otFailsafe);

    var fill = pre.querySelector('[data-ot-fill]');
    var pct = pre.querySelector('[data-ot-pct]');
    var skip = pre.querySelector('[data-ot-skip]');
    var finished = false;
    var skipTimer, stallTimer;

    function finish() {
      if (finished) return;
      finished = true;
      clearTimeout(skipTimer);
      clearTimeout(stallTimer);
      root.classList.remove('ot-loading');
      pre.classList.add('is-done');
      /* The scroll lock may have swallowed the jump to a #chapter link. */
      if (location.hash.length > 1) {
        var target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (target) target.scrollIntoView();
      }
      setTimeout(function () { pre.hidden = true; }, 400);
      runScroll();
    }

    /* Respect the reader's data-saver setting: open at once, load lazily. */
    if (navigator.connection && navigator.connection.saveData) { finish(); return; }

    var urls = [];
    var waitFor = [];
    function addUrl(u) { if (u && urls.indexOf(u) < 0) urls.push(u); }
    Array.prototype.slice.call(document.images).forEach(function (img) {
      if (pre.contains(img)) return;
      /* <picture> picks its own source; wait for that element instead. */
      if (img.parentNode && img.parentNode.nodeName === 'PICTURE') waitFor.push(img);
      else addUrl(img.getAttribute('src'));
    });
    Array.prototype.slice.call(document.querySelectorAll('video[poster]')).forEach(function (v) {
      addUrl(v.getAttribute('poster'));
    });

    var total = urls.length + waitFor.length;
    var done = 0;
    function armStall() {
      /* Nothing finished for 20 s: the connection has stalled, stop waiting. */
      clearTimeout(stallTimer);
      stallTimer = setTimeout(finish, 20000);
    }
    function tick() {
      done++;
      var p = total ? Math.round(done / total * 100) : 100;
      if (fill) fill.style.width = p + '%';
      if (pct) pct.textContent = p + '%';
      if (done >= total) {
        /* Everything is in cache: attach it to the lazy <img> tags right away
           instead of leaving that to the scroll position. */
        Array.prototype.slice.call(document.images).forEach(function (img) { img.loading = 'eager'; });
        finish();
      } else {
        armStall();
      }
    }
    if (!total) { finish(); return; }

    if (skip) {
      skip.addEventListener('click', finish);
      skipTimer = setTimeout(function () { if (!finished) skip.hidden = false; }, 6000);
    }
    armStall();

    waitFor.forEach(function (img) {
      if (img.complete) { tick(); return; }
      var once = function () { img.removeEventListener('load', once); img.removeEventListener('error', once); tick(); };
      img.addEventListener('load', once);
      img.addEventListener('error', once);
    });
    urls.forEach(function (u) {
      var im = new Image();
      im.onload = im.onerror = tick;
      im.src = u;
    });
  })();
})();
