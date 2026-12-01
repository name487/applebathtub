/* Helpers shared by the cart, wishlist, checkout and order pages */
window.SHOP = {
  clamp: function (v) { return Math.min(999, Math.max(1, parseInt(v, 10) || 1)); },
  items: function () {
    return APP.read('enquiry').filter(function (i) { return i && APP.byId(i.id); }).map(function (i) { return { id: i.id, options: i.options || '', qty: SHOP.clamp(i.qty), sel: i.sel }; });
  },
  quantity: function (list) { return list.reduce(function (a, i) { return a + i.qty; }, 0); },
  empty: function (message) { return '<div class="empty">' + message + '<br><a class="btn" href="products.php">Return to Shop</a></div>'; },
  load: function (key) { try { return JSON.parse(localStorage.getItem(key)); } catch (e) { return null; } },
  save: function (key, value) { try { localStorage.setItem(key, JSON.stringify(value)); return true; } catch (e) { return false; } },
  reference: function () {
    var d = new Date(), two = function (n) { return ('0' + n).slice(-2); };
    return 'ABT-' + d.getFullYear() + two(d.getMonth() + 1) + two(d.getDate()) + '-' + Math.random().toString(36).slice(2, 6).toUpperCase();
  }
};
