/* Progressive enhancement of the original server-rendered navigation.
   Existing routes and authorization are unchanged. */
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.querySelector('.sidebar');
    if (!sidebar || sidebar.dataset.waterMenuReady === '1') return;
    var links = Array.prototype.slice.call(sidebar.querySelectorAll(':scope > a.nav-link'));
    if (!links.length) return;

    var groups = [
      { name: 'Tổng quan & báo cáo', paths: ['/', '/stock', '/inventory-report', '/reports', '/movements'] },
      { name: 'Vận hành kho', paths: ['/imports', '/exports', '/inventory-counts', '/inventory-discrepancies', '/dispatch'] },
      { name: 'Kế hoạch & đơn hàng', paths: ['/plans', '/orders', '/approvals'] },
      { name: 'Chất lượng & sản phẩm', paths: ['/defects', '/inspection', '/materials', '/finished-goods'] },
      { name: 'Quản trị', paths: ['/accounts', '/warehouses'] }
    ];
    var iconPaths = {
      '/movements': '<path d="M3 3v18h18M7 15v4m5-9v9m5-14v14"/>',
      '/dispatch': '<path d="M3 7h16m-5-4 5 4-5 4M21 17H5m5-4-5 4 5 4"/>',
      '/warehouses': '<rect x="3" y="7" width="18" height="14" rx="1.8"/><path d="M5 7V4h14v3M3 12h18M8 21v-6h8v6"/>',
            '/': '<path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-7h6v7"/>',
      '/stock': '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10M15 10v10"/>',
      '/inventory-report': '<path d="M4 20h16M6 16V9m6 7V4m6 12v-5"/>',
      '/reports': '<path d="M5 3h10l4 4v14H5zM15 3v4h4M8 12h8M8 16h8"/>',
      '/imports': '<path d="M4 18V7l8-4 8 4v11l-8 4zM4 7l8 4 8-4M12 11v11"/><path d="M12 3v7"/>',
      '/exports': '<path d="M4 18V7l8-4 8 4v11l-8 4zM4 7l8 4 8-4M12 11v11"/><path d="m10 15 2 2 3-4"/>',
      '/inventory-counts': '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h5"/>',
      '/inventory-discrepancies': '<path d="M12 3 2 21h20zM12 9v5m0 4h.01"/>',
      '/plans': '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 18h7"/>',
      '/orders': '<path d="M5 4h14v17H5zM8 8h8M8 12h8M8 16h5"/>',
      '/approvals': '<path d="M12 3 4 7v6c0 5 3 7 8 9 5-2 8-4 8-9V7z"/><path d="m8 13 3 3 5-6"/>',
      '/defects': '<path d="M12 3 2 21h20zM12 9v5m0 4h.01"/>',
      '/inspection': '<path d="M3 3h18v18H3zM8 11l3 3 5-5"/>',
      '/materials': '<path d="M3 7 12 2l9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10"/>',
      '/finished-goods': '<path d="M12 3 4 7v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10"/>',
      '/accounts': '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 16-5 16 0"/>'
    };
    function routeOf(link) {
      try {
        var path = new URL(link.href, location.href).pathname;
        var idx = path.indexOf('/public');
        var route = idx >= 0 ? path.slice(idx + '/public'.length) : path;
        route = route.replace(/\/+$/, '') || '/';
        return route;
      } catch (e) { return ''; }
    }
    function iconSVG(svgChildren) {
      return '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7">' + svgChildren + '</svg>';
    }
    var navBottom = sidebar.querySelector('.sidebar-bottom');
    var current = routeOf({href:location.href});
    var used = [];
    groups.forEach(function (g, index) {
      var entries = links.filter(function (link) {
        var route = routeOf(link);
        var key = route.split('/').slice(0, 2).join('/') || '/';
        if (route === '/') key = '/';
        return g.paths.indexOf(key) !== -1 && used.indexOf(link) === -1 && link.getAttribute('data-denied') !== 'true';
      });
      if (!entries.length) return;
      var detail = document.createElement('details');
      detail.className = 'nav-cluster';
      var summary = document.createElement('summary');
      summary.textContent = g.name;
      detail.appendChild(summary);
      var items = document.createElement('div');
      items.className = 'nav-items';
      var active = false;
      entries.forEach(function (link) {
        var route = routeOf(link);
        var linkActive = (route === current) || (route !== '/' && current.indexOf(route + '/') === 0);
        if (route === '/inspection') {
          var isEntryLink = link.href.indexOf('mode=entry') !== -1;
          var inEntryMode = location.search.indexOf('mode=entry') !== -1;
          linkActive = current === '/inspection' && isEntryLink === inEntryMode;
        }
        link.classList.toggle('active', linkActive);
        active = active || linkActive;
        var ico = link.querySelector('.ico');
        if (ico && iconPaths[route]) ico.innerHTML = iconSVG(iconPaths[route]);
        items.appendChild(link);used.push(link);
      });
      detail.appendChild(items);
      detail.open = (index === 0 || index === 1 || active);
      sidebar.insertBefore(detail, navBottom || null);
    });
    var extras = links.filter(function (link) { return used.indexOf(link) === -1 && link.getAttribute('data-denied') !== 'true'; });
    if (extras.length) {
      var other = document.createElement('details'); other.className = 'nav-cluster';
      var title = document.createElement('summary'); title.textContent = 'Chức năng khác';
      var sub = document.createElement('div');sub.className = 'nav-items';
      extras.forEach(function (link) {sub.appendChild(link);});
      other.appendChild(title);other.appendChild(sub);sidebar.insertBefore(other,navBottom || null);
    }
    links.filter(function (link) { return link.getAttribute('data-denied') === 'true'; })
      .forEach(function (link) { link.style.display = 'none'; });
    sidebar.dataset.waterMenuReady = '1';
    var topbar = document.querySelector('.topbar');
    if (topbar) {
      var toggle = document.createElement('button');
      toggle.type = 'button';toggle.className = 'mobile-nav-toggle';
      toggle.setAttribute('aria-label', 'Hiện hoặc ẩn danh mục');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.innerHTML = '&#9776; <span>Menu</span>';
      toggle.addEventListener('click', function () {
        var opened = document.body.classList.toggle('menu-open');
        toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
      });
      topbar.insertBefore(toggle, topbar.firstChild);
    }
  });
})();
