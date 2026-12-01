/* Shared layout, product cards, wishlist, enquiry cart and search */
(function () {
  var S = window.SITE, CATS = window.CATEGORIES, P = window.PRODUCTS || [];

  var ICON = {
    search: '<path d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm9 16-4-4"/>',
    heart: '<path d="M12 20s-8-4.6-8-10.5A4.5 4.5 0 0 1 12 6.6a4.5 4.5 0 0 1 8 2.9C20 15.4 12 20 12 20Z"/>',
    bag: '<path d="M5 8h14l-1 12H6L5 8Zm4 0V6a3 3 0 0 1 6 0v2"/>',
    menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
    close: '<path d="M6 6l12 12M18 6 6 18"/>',
    mail: '<path d="M4 6h16v12H4V6Zm0 1 8 6 8-6"/>',
    phone: '<path d="M6 4h4l2 5-2.5 1.5a11 11 0 0 0 4 4L15 12l5 2v4a2 2 0 0 1-2 2A14 14 0 0 1 4 6a2 2 0 0 1 2-2Z"/>',
    pin: '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>',
    eye: '<path d="M2 12s3.500-6 10-6 10 6 10 6-3.500 6-10 6S2 12 2 12Zm10 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>',
    chat: '<path d="M4 20l1.500-4.500A8 8 0 1 1 8.500 18.500L4 20Z"/>',
    prev: '<path d="M15 5l-7 7 7 7"/>', next: '<path d="m9 5 7 7-7 7"/>'
  };
  function icon(n) { return '<svg viewBox="0 0 24 24" aria-hidden="true">' + ICON[n] + '</svg>'; }
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }

  function read(k) { try { var v = JSON.parse(localStorage.getItem(k)); return Array.isArray(v) ? v : []; } catch (e) { return []; } }
  function write(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* storage blocked */ } counts(); }

  function byId(id) { return P.filter(function (p) { return p.id === id; })[0]; }
  function catOf(id) { return CATS.filter(function (c) { return c.id === id; })[0]; }
  function subName(id) {
    var n = '';
    CATS.forEach(function (c) { c.subs.forEach(function (s) { if (s[0] === id) n = s[1]; }); if (c.id === id) n = c.name; });
    return n;
  }
  function sizeText(s) { return s ? s.mm + ' mm' : ''; }
  function sizeSummary(p) {
    if (!p.sizes.length) return subName(p.sub);
    return sizeText(p.sizes[0]) + (p.sizes.length > 1 ? ' + ' + (p.sizes.length - 1) + ' more' : '');
  }
  function url(p) { return 'product.php?id=' + encodeURIComponent(p.id); }

  /* View Details + WhatsApp + Call. Until numbers are set in config.js the round buttons open the contact page. */
  var WA = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.500 20.500l1.300-4.300a8.500 8.500 0 1 1 3.100 3.100l-4.400 1.200Z"/><path class="fill" d="M9 7.800c.4-.2.8-.1 1 .3l.8 1.800c.1.300 0 .5-.4 1-.3.300-.3.500-.1.800a7 7 0 0 0 2.900 2.600c.3.100.5.100.7-.1l.8-1c.2-.300.5-.300.8-.200l1.700.8c.4.200.5.400.4.800-.2 1.200-1.300 2-2.400 2-1.500 0-3.600-.8-5.200-2.5C8.600 12.6 7.900 11.100 8 9.9c.1-1 .5-1.700 1-2.100Z"/></svg>';
  function contactButtons(p) {
    var text = p ? 'Hello, please share the price and details for ' + p.name + '.' : 'Hello, I would like to know more about your products.';
    var wa = S.whatsapp ? 'href="https://wa.me/' + S.whatsapp + '?text=' + encodeURIComponent(text) + '" target="_blank" rel="noopener"' : 'href="contact.php"';
    var call = S.phone ? 'href="tel:' + S.phone.replace(/[^+\d]/g, '') + '"' : 'href="contact.php"';
    var about = p ? ' about ' + esc(p.name) : '';
    return '<span class="reach"><a class="round wa" ' + wa + ' aria-label="WhatsApp us' + about + '" title="WhatsApp">' + WA + '</a>' +
      '<a class="round call" ' + call + ' aria-label="Call us' + about + '" title="Call">' + icon('phone') + '</a></span>';
  }

  function money(n) { return n > 0 ? '₹' + Number(n).toLocaleString('en-IN') : 'Price on Request'; }
  function area(s) { var m = s && s.mm.match(/\d+/g); return m && m.length > 1 ? m[0] * m[1] : 0; }
  /* price of one unit for the chosen options: sel = { color, size, series, pack }. Without sel it is the listed price. */
  function price(p, sel) {
    var base = (window.PRICES || {})[p.id] || 0, R = window.PRICE_RULES;
    if (!base || !sel || !R) return base;
    var f = 1 + (R.color[sel.color] || 0) / 100;
    var size = p.sizes && p.sizes[sel.size];
    if (size && area(size) && area(p.sizes[0])) f *= 1 + (area(size) / area(p.sizes[0]) - 1) * R.sizeWeight;
    if (sel.series) {
      f *= (100 + (R.series[sel.series] || 0)) / (100 + (R.series[p.series[0]] || 0));
      f *= 1 + (R.pack[sel.pack] || 0) / 100;
    }
    return f === 1 ? base : Math.round(base * f / 500) * 500;
  }
  /* total of cart or order lines; 0 when any line has no price */
  function total(lines) {
    var sum = 0;
    for (var i = 0; i < lines.length; i++) { var each = lines[i].price != null ? lines[i].price : price(byId(lines[i].id) || {}, lines[i].sel); if (!each) return 0; sum += each * lines[i].qty; }
    return sum;
  }

  function card(p) {
    var liked = read('wishlist').indexOf(p.id) > -1;
    var second = p.images.length - p.drawingCount > 1 ? '<img class="alt" src="' + p.images[1] + '" alt="" loading="lazy">' : '';
    return '<article class="card">' +
      '<div class="card-media"><a href="' + url(p) + '"><img src="' + p.images[0] + '" alt="' + esc(p.name) + '" loading="lazy">' + second + '</a>' +
      '<div class="card-tools">' +
      '<button data-wish="' + p.id + '" class="' + (liked ? 'on' : '') + '" title="Wishlist" aria-label="Add to wishlist">' + icon('heart') + '</button>' +
      '<button data-quick="' + p.id + '" title="Quick view" aria-label="Quick view">' + icon('eye') + '</button></div>' +
      (p.images.length > 1 ? '<span class="count">' + p.images.length + ' photos</span>' : '') + '</div>' +
      '<div class="card-body"><small>' + esc(subName(p.sub)) + '</small><h3><a href="' + url(p) + '">' + esc(p.name) + '</a></h3>' +
      '<p>' + esc(p.sizes.length ? sizeSummary(p) : 'Apple Bathing Systems') + '</p><strong>' + money(price(p)) + '</strong>' +
      '<div class="card-actions"><a class="btn view" href="' + url(p) + '">View Details</a>' + contactButtons(p) + '</div></div></article>';
  }

  function addToCart(id, options, qty, sel) {
    var cart = read('enquiry'), opt = options || '';
    var found = cart.filter(function (i) { return i.id === id && i.options === opt; })[0];
    if (found) found.qty += qty || 1; else cart.push({ id: id, options: opt, qty: qty || 1, sel: sel });
    write('enquiry', cart);
    toast((byId(id) || {}).name + ' added to your cart', 'cart.php', 'View cart');
  }
  function toggleWish(id) {
    var w = read('wishlist'), i = w.indexOf(id);
    if (i > -1) w.splice(i, 1); else w.push(id);
    write('wishlist', w);
    document.querySelectorAll('[data-wish="' + id + '"]').forEach(function (b) { b.classList.toggle('on', i === -1); });
    toast(i === -1 ? 'Saved to wishlist' : 'Removed from wishlist');
    document.dispatchEvent(new Event('wishlist'));
  }
  var timer;
  function toast(msg, link, label) {
    var t = document.getElementById('toast');
    t.innerHTML = esc(msg) + (link ? ' <a href="' + link + '">' + esc(label) + '</a>' : '');
    t.classList.add('show'); clearTimeout(timer);
    timer = setTimeout(function () { t.classList.remove('show'); }, 3200);
  }
  function counts() {
    var c = read('enquiry').reduce(function (a, i) { return a + i.qty; }, 0), w = read('wishlist').length;
    var a = document.getElementById('cartCount'), b = document.getElementById('wishCount');
    if (a) a.textContent = c; if (b) b.textContent = w;
  }

  /* Open WhatsApp when a number is configured, otherwise the visitor's email app */
  function send(subject, body) {
    if (S.whatsapp) window.open('https://wa.me/' + S.whatsapp + '?text=' + encodeURIComponent(subject + '\n\n' + body), '_blank', 'noopener');
    else location.href = 'mailto:' + S.email + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
  }
  /* Save the enquiry to the website (it appears in the admin panel). If that fails, fall back to WhatsApp or email. */
  function bindForm(form, subject, extra) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var lines = [], fields = {};
      new FormData(form).forEach(function (v, k) { v = String(v).trim(); if (v) { lines.push(k + ': ' + v); fields[k] = fields[k] ? fields[k] + ', ' + v : v; } });
      var more = extra ? extra() : '';
      if (more) fields.Details = more;
      fields.Subject = subject;
      var type = /^Enquiry:/.test(subject) ? 'product' : /custom/i.test(subject) ? 'customize' : 'contact';
      var note = form.querySelector('.form-note'), button = form.querySelector('[type=submit]');
      var token = document.querySelector('meta[name="csrf-token"]');
      if (button) button.disabled = true;
      fetch(window.ROUTES.enquiries, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
        body: JSON.stringify({ type: type, fields: fields })
      }).then(function (r) {
        if (!r.ok) throw new Error('not saved');
        form.reset();
        if (note) note.textContent = 'Thank you! We have received your enquiry and will contact you shortly.';
      }).catch(function () {
        send(subject, lines.join('\n') + (more ? '\n\n' + more : ''));
        if (note) note.textContent = (S.whatsapp ? 'WhatsApp' : 'Your email app') + ' has been opened with your message. Press send there to complete the enquiry. If nothing opened, write to ' + S.email + '.';
      }).then(function () { if (button) button.disabled = false; });
    });
  }

  /* ---------- layout ---------- */
  /* header and footer markup is in includes/; this attaches the menu and search behaviour */
  function layout() {
    document.getElementById('burger').onclick = function () { document.getElementById('nav').classList.toggle('open'); };
    document.getElementById('searchBtn').onclick = function () { document.getElementById('search').classList.toggle('open'); document.getElementById('q').focus(); };
    document.getElementById('q').oninput = function () {
      var q = this.value.trim().toLowerCase(), box = document.getElementById('results');
      if (!q) { box.innerHTML = ''; return; }
      var hit = P.filter(function (p) { return matches(p, q); });
      box.innerHTML = hit.length ? hit.slice(0, 8).map(function (p) {
        return '<a href="' + url(p) + '"><img src="' + p.images[0] + '" alt=""><span><b>' + esc(p.name) + '</b><small>' + esc(subName(p.sub)) + '</small></span></a>';
      }).join('') + (hit.length > 8 ? '<a class="all" href="products.php?q=' + encodeURIComponent(q) + '">See all ' + hit.length + ' results</a>' : '') : '<p>No products found.</p>';
    };
    document.getElementById('q').onkeydown = function (e) { if (e.key === 'Enter' && this.value.trim()) location.href = 'products.php?q=' + encodeURIComponent(this.value.trim()); };
    counts();
  }

  function matches(p, q) {
    return (p.name + ' ' + subName(p.sub) + ' ' + subName(p.category) + ' ' + p.series.map(subName).join(' ') + ' ' + p.tags.join(' ')).toLowerCase().indexOf(q) > -1;
  }

  function quickView(id) {
    var p = byId(id); if (!p) return;
    document.getElementById('modalBody').innerHTML = '<div class="quick"><div><img id="qvMain" src="' + p.images[0] + '" alt="' + esc(p.name) + '"><div class="thumbs">' +
      p.images.slice(0, 6).map(function (i) { return '<button data-qv="' + i + '"><img src="' + i + '" alt=""></button>'; }).join('') + '</div></div>' +
      '<div><small>' + esc(subName(p.sub)) + '</small><h2>' + esc(p.name) + '</h2><strong class="price">' + money(price(p)) + '</strong>' +
      (p.sizes.length ? '<ul>' + p.sizes.map(function (s) { return '<li>' + esc((s.label ? s.label + ': ' : '') + sizeText(s) + (s.ft ? ' (' + s.ft + ')' : '')) + '</li>'; }).join('') + '</ul>' : '<p>' + esc(p.desc) + '</p>') +
      '<div class="card-actions"><a class="btn view" href="' + url(p) + '">View Details</a>' + contactButtons(p) + '</div></div></div>';
    document.getElementById('modal').classList.add('open');
  }

  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-add],[data-wish],[data-quick],[data-close],[data-qv]');
    var m = document.getElementById('modal');
    if (e.target === m) m.classList.remove('open');
    if (!t) return;
    if (t.dataset.add) addToCart(t.dataset.add);
    if (t.dataset.wish) toggleWish(t.dataset.wish);
    if (t.dataset.quick) quickView(t.dataset.quick);
    if (t.dataset.qv) document.getElementById('qvMain').src = t.dataset.qv;
    if (t.hasAttribute('data-close')) m.classList.remove('open');
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.open').forEach(function (n) { n.classList.remove('open'); });
  });

  layout();
  window.addEventListener('pageshow', counts);
  window.addEventListener('storage', counts);
  window.APP = { money: money, price: price, total: total, contactButtons: contactButtons, esc: esc, icon: icon, card: card, byId: byId, catOf: catOf, subName: subName, sizeText: sizeText, read: read, write: write, addToCart: addToCart, matches: matches, bindForm: bindForm, url: url };
})();
