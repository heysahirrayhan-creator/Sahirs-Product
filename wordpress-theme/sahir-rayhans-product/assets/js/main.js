/* Sahir RayhanS Product - landing page motion */
(function () {
  'use strict';
  var doc = document;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* ---- Split headline into animated words ---- */
  function splitWords(el) {
    var i = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = doc.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(doc.createTextNode(' ')); return; }
            var w = doc.createElement('span'); w.className = 'w';
            var s = doc.createElement('span'); s.style.setProperty('--i', i++); s.textContent = part;
            w.appendChild(s); frag.appendChild(w);
          });
          node.replaceChild(frag, n);
        } else if (n.nodeType === 1) { walk(n); }
      });
    })(el);
  }
  $$('[data-split]').forEach(function (el) {
    if (reduce) return;
    el.setAttribute('aria-label', el.textContent.trim());
    splitWords(el);
  });

  /* ---- Reveal on scroll ---- */
  var revealEls = $$('[data-r]');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var t = e.target; t.classList.add('in'); io.unobserve(t);
          var d = parseFloat(getComputedStyle(t).transitionDelay) || 0;
          setTimeout(function () { t.classList.add('done'); }, 1000 + d * 1000);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---- Bars inside the quality meter ---- */
  var meter = $('[data-meter]');
  if (meter && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (en, ob) {
      if (en[0].isIntersecting) { meter.classList.add('in'); ob.disconnect(); }
    }, { threshold: 0.4 }).observe(meter);
  } else if (meter) { meter.classList.add('in'); }

  /* ---- Counters ---- */
  function runCount(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var dec = el.getAttribute('data-dec') ? 1 : 0;
    var div = dec ? 10 : 1;
    if (reduce) { el.textContent = (target / div).toFixed(dec); return; }
    var dur = 1800, t0 = null;
    function tick(t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 4);
      var v = (target * eased) / div;
      el.textContent = dec ? v.toFixed(1) : Math.round(v).toLocaleString();
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  var counters = $$('[data-count]');
  if ('IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { runCount(e.target); cio.unobserve(e.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (c) { cio.observe(c); });
  } else { counters.forEach(runCount); }

  /* ---- Header state, scroll progress, sticky CTA ---- */
  var header = $('#header'), bar = $('#progress'), sticky = $('#stickyCta');
  var hero = $('#top'), final = $('#order');
  var ticking = false;
  function onScroll() {
    var y = window.pageYOffset || doc.documentElement.scrollTop;
    var h = doc.documentElement.scrollHeight - window.innerHeight;
    if (header) header.classList.toggle('is-scrolled', y > 30);
    if (bar && h > 0) bar.style.transform = 'scaleX(' + Math.min(y / h, 1) + ')';
    if (sticky && hero) {
      var heroEnd = hero.offsetTop + hero.offsetHeight - 200;
      var finalTop = final ? final.getBoundingClientRect().top + y - window.innerHeight * 0.8 : Infinity;
      var show = y > heroEnd && y < finalTop;
      sticky.classList.toggle('show', show);
      sticky.setAttribute('aria-hidden', show ? 'false' : 'true');
      var l = sticky.querySelector('a'); if (l) l.tabIndex = show ? 0 : -1;
    }
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  onScroll();

  /* ---- Mobile nav ---- */
  var burger = $('#burger');
  if (burger) {
    var close = function () { doc.body.classList.remove('nav-open'); burger.setAttribute('aria-expanded', 'false'); };
    burger.addEventListener('click', function () {
      var open = doc.body.classList.toggle('nav-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    $$('#nav a').forEach(function (a) { a.addEventListener('click', close); });
    doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  }

  /* ---- Fine pointer only effects ---- */
  var fine = window.matchMedia && window.matchMedia('(hover:hover) and (pointer:fine)').matches;
  if (fine && !reduce) {

    /* Spotlight + 3D tilt on cards */
    $$('[data-tilt]').forEach(function (card) {
      card.addEventListener('mousemove', function (e) {
        var r = card.getBoundingClientRect();
        var x = e.clientX - r.left, y = e.clientY - r.top;
        card.style.setProperty('--mx', x + 'px');
        card.style.setProperty('--my', y + 'px');
        var rx = ((y / r.height) - 0.5) * -4, ry = ((x / r.width) - 0.5) * 4;
        card.style.transform = 'perspective(900px) rotateX(' + rx + 'deg) rotateY(' + ry + 'deg) translateY(-4px)';
      });
      card.addEventListener('mouseleave', function () { card.style.transform = ''; });
    });

    /* Magnetic CTA buttons */
    $$('[data-magnetic]').forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var r = btn.getBoundingClientRect();
        var x = (e.clientX - (r.left + r.width / 2)) * 0.22;
        var y = (e.clientY - (r.top + r.height / 2)) * 0.32;
        btn.style.transform = 'translate(' + x + 'px,' + y + 'px)';
      });
      btn.addEventListener('mouseleave', function () { btn.style.transform = ''; });
    });

    /* Hero visual parallax */
    var vis = $('#visual'), stage = $('#stage');
    if (vis && stage) {
      vis.addEventListener('mousemove', function (e) {
        var r = vis.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
        stage.style.transform = 'rotateY(' + (x * 14) + 'deg) rotateX(' + (-y * 14) + 'deg)';
      });
      vis.addEventListener('mouseleave', function () { stage.style.transform = ''; });
    }
  }

  /* ---- FAQ: keep one open at a time ---- */
  var faq = $('[data-faq]');
  if (faq) {
    var items = $$('details', faq);
    items.forEach(function (d) {
      d.addEventListener('toggle', function () {
        if (d.open) items.forEach(function (o) { if (o !== d) o.open = false; });
      });
    });
  }
})();
