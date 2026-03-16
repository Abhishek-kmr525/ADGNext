/**
 * ADGNext Global Components
 */
(function () {
  'use strict';

  var CURRENT_PAGE = window.location.pathname.split('/').pop() || 'index.html';
  var IS_HOME_PAGE = CURRENT_PAGE === 'index.html' || CURRENT_PAGE === '';

  var DEFAULT_HEADER_MENU = [
    { label: 'Products', href: 'product.html' },
    { label: 'Industries', href: 'industries.html' },
    { label: 'Why ADGNext', href: 'why-adgnext.html' },
    { label: 'Pricing', href: 'pricing.html' },
    { label: 'Blog', href: 'blog.html' },
    { label: 'About Us', href: 'about.html' },
    { label: 'Contact', href: 'contact.html' }
  ];

  var DEFAULT_FOOTER_MENU = {
    products: [
      { label: 'Finance & Accounting', href: 'module-finance.html' },
      { label: 'HR & Payroll', href: 'module-hr-payroll.html' },
      { label: 'Supply Chain', href: 'module-supply-chain.html' }
    ],
    company: [
      { label: 'About Us', href: 'about.html' },
      { label: 'Blog', href: 'blog.html' },
      { label: 'Contact', href: 'contact.html' }
    ],
    support: [
      { label: 'Resources', href: 'resources.html' },
      { label: 'Privacy Policy', href: 'privacy-policy.html' },
      { label: 'Terms of Service', href: 'terms-of-service.html' }
    ]
  };

  var DEFAULT_PRODUCTS_MEGA = [
    {
      title: 'ERP',
      items: [
        { label: 'Enterprise Asset Management', href: 'module-assets.html' },
        { label: 'Production', href: 'module-manufacturing.html' },
        { label: 'Finance', href: 'module-finance.html' },
        { label: 'Supply Chain Management', href: 'module-supply-chain.html' },
        { label: 'Project Management', href: 'module-projects.html' },
        { label: 'Facility Management', href: 'modules.html' }
      ]
    },
    {
      title: 'Payce - Global Payroll',
      items: [
        { label: 'Daily HR', href: 'module-hr-payroll.html' },
        { label: 'Payroll Workspace', href: 'module-hr-payroll.html' },
        { label: 'Managed Services', href: 'contact.html' },
        { label: 'BInGO', href: 'module-bi.html' },
        { label: 'Chia AI Assistant', href: 'module-bi.html' }
      ]
    },
    {
      title: 'Logistics Software',
      items: [
        { label: 'Transport Management (TMS)', href: 'module-supply-chain.html' },
        { label: 'Warehouse Management (WMS)', href: 'module-supply-chain.html' },
        { label: 'Fleet Management', href: 'module-assets.html' },
        { label: 'Finance & Accounting', href: 'module-finance.html' },
        { label: 'Hub Management', href: 'modules.html' },
        { label: 'Rating & Billing', href: 'module-finance.html' }
      ]
    }
  ];

  var DEFAULT_INDUSTRY_MENU = [
    { label: 'Manufacturing', href: 'industries.html' },
    { label: 'Retail', href: 'industries.html' },
    { label: 'Healthcare', href: 'industries.html' },
    { label: 'Logistics', href: 'industries.html' }
  ];

  function escapeHtml(input) {
    return String(input)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function normalizeList(items) {
    if (!Array.isArray(items)) return [];
    return items.filter(function (item) {
      return item && item.label && item.href;
    }).map(function (item) {
      return { label: String(item.label).trim(), href: String(item.href).trim() };
    }).filter(function (item) {
      return item.label && item.href;
    });
  }

  function listMarkup(items) {
    return normalizeList(items).map(function (item) {
      return '<li><a href="' + escapeHtml(item.href) + '" class="cs_white_color">' + escapeHtml(item.label) + '</a></li>';
    }).join('');
  }

  function submenuMarkup(items) {
    var list = normalizeList(items);
    if (!list.length) return '';
    return '<ul>' + list.map(function (item) {
      return '<li><a href="' + escapeHtml(item.href) + '" aria-label="Menu link">' + escapeHtml(item.label) + '</a></li>';
    }).join('') + '</ul>';
  }

  function footerNavMarkup(items) {
    return normalizeList(items).map(function (item) {
      return '<li><a href="' + escapeHtml(item.href) + '" aria-label="Footer menu link">' + escapeHtml(item.label) + '</a></li>';
    }).join('');
  }

  function mergeFooterLinks(footer) {
    var keys = ['products', 'company', 'support'];
    var seen = {};
    var merged = [];
    for (var i = 0; i < keys.length; i++) {
      var items = normalizeList(footer[keys[i]]);
      for (var j = 0; j < items.length; j++) {
        var key = items[j].label + '|' + items[j].href;
        if (!seen[key]) {
          seen[key] = true;
          merged.push(items[j]);
        }
      }
    }
    return merged;
  }

  function headerMenuMarkup(items, productsLinks, industriesLinks) {
    var list = normalizeList(items);
    var productItems = normalizeList(productsLinks).length ? normalizeList(productsLinks) : DEFAULT_PRODUCTS_MEGA[0].items;
    var industryItems = normalizeList(industriesLinks).length ? normalizeList(industriesLinks) : DEFAULT_INDUSTRY_MENU;

    return list.map(function (item) {
      var labelLower = item.label.toLowerCase();
      if (labelLower === 'products' || labelLower === 'product') {
        return '<li class="menu-item-has-children">' +
          '<a href="' + escapeHtml(item.href) + '" aria-label="Menu link">' + escapeHtml(item.label) + '</a>' +
          submenuMarkup(productItems) +
        '</li>';
      }
      if (labelLower === 'industries' || labelLower === 'industry') {
        return '<li class="menu-item-has-children">' +
          '<a href="' + escapeHtml(item.href) + '" aria-label="Menu link">' + escapeHtml(item.label) + '</a>' +
          submenuMarkup(industryItems) +
        '</li>';
      }
      return '<li><a href="' + escapeHtml(item.href) + '" aria-label="Menu link">' + escapeHtml(item.label) +
      '</a></li>';
    }).join('');
  }

  var headerHTML = [
    '<header class="cs_site_header cs_style_1 cs_sticky_header position-relative adg-global-header ' + (IS_HOME_PAGE ? 'adg-home-header' : 'adg-inner-header') + '">',
    '  <div class="cs_main_header cs_heading_font">',
    '    <div class="container">',
    '      <div class="cs_main_header_in position-relative">',
    '        <div class="cs_header_shape position-absolute" aria-hidden="true"><span class="adg-header-shape-fallback"></span></div>',
    '        <div class="cs_main_header_left position-relative z-1">',
    '          <a class="cs_site_branding adg-site-branding-text" href="index.html" aria-label="Home page link">ADGNext</a>',
    '        </div>',
    '        <div class="cs_main_header_center">',
    '          <div class="cs_nav"><ul class="cs_nav_list" id="adgnext-main-menu"></ul></div>',
    '        </div>',
    '        <div class="cs_main_header_right">',
    '          <a href="contact.html" aria-label="Get started button" class="cs_btn cs_style_1 cs_bg_1 cs_fs_14 cs_bold cs_white_color text-uppercase">',
    '            <span>Get Started</span>',
    '            <span class="cs_btn_icon"><i class="fa-solid fa-arrow-right"></i></span>',
    '          </a>',
    '        </div>',
    '      </div>',
    '    </div>',
    '  </div>',
    '</header>'
  ].join('');

  var footerHTML = [
    '<footer class="cs_footer cs_style_1 cs_type_2 cs_accent_bg cs_bg_filed" data-src="assets/img/footer-bg-3.svg">',
    '  <div class="cs_height_130 cs_height_lg_80"></div>',
    '  <div class="container">',
    '    <div class="cs_footer_top position-relative">',
    '      <ul class="cs_location_list cs_mp_0">',
    '        <li>',
    '          <span class="cs_location_icon cs_center cs_heading_color cs_radius_100"><i class="fa-solid fa-location-dot"></i></span>',
    '          <div class="cs_location_info cs_fs_18">',
    '            <p class="cs_fs_14 cs_theme_color_4 mb-0">ADDRESS</p>',
    '            <p class="cs_white_color mb-0">Noida, Uttar Pradesh<br>India</p>',
    '          </div>',
    '        </li>',
    '        <li>',
    '          <span class="cs_location_icon cs_center cs_heading_color cs_radius_100"><i class="fa-solid fa-envelope"></i></span>',
    '          <div class="cs_location_info cs_fs_18">',
    '            <p class="cs_fs_14 cs_theme_color_4 mb-0">EMAIL</p>',
    '            <a href="mailto:hello@adgnext.com" aria-label="Send mail link">hello@adgnext.com</a><br>',
    '            <a href="mailto:sales@adgnext.com" aria-label="Send mail link">sales@adgnext.com</a>',
    '          </div>',
    '        </li>',
    '        <li>',
    '          <span class="cs_location_icon cs_center cs_heading_color cs_radius_100"><i class="fa-solid fa-phone"></i></span>',
    '          <div class="cs_location_info cs_fs_18">',
    '            <p class="cs_fs_14 cs_theme_color_4 mb-0">CALL</p>',
    '            <a href="tel:+919999999999" aria-label="Make a call link">+91 99999 99999</a><br>',
    '            <a href="contact.html" aria-label="Contact page link">Book a consultation</a>',
    '          </div>',
    '        </li>',
    '      </ul>',
    '    </div>',
    '    <div class="cs_footer_main cs_radius_30">',
    '      <div class="cs_footer_desc">',
    '        <div class="cs_brand adg-footer-brand">',
    '          <a href="index.html" class="adg-footer-logo-text" aria-label="Home page link">ADGNext</a>',
    '        </div>',
    '        <div class="cs_footer_desc_text">ADGNext helps enterprises unify finance, HR, payroll, supply chain, and industry operations in one intelligent platform built for scale.</div>',
    '      </div>',
    '      <div class="cs_footer_header cs_radius_30">',
    '        <ul class="cs_footer_menu cs_semibold cs_white_color cs_mp_0" id="adgnext-footer-nav"></ul>',
    '        <div class="cs_social_links cs_style_1 cs_heading_color">',
    '          <a href="#" aria-label="Facebook link"><i class="fa-brands fa-facebook-f"></i></a>',
    '          <a href="#" aria-label="X link"><i class="fa-brands fa-x-twitter"></i></a>',
    '          <a href="#" aria-label="Instagram link"><i class="fa-brands fa-instagram"></i></a>',
    '          <a href="#" aria-label="LinkedIn link"><i class="fa-brands fa-linkedin-in"></i></a>',
    '        </div>',
    '      </div>',
    '    </div>',
    '    <div class="cs_footer_bottom position-relative"><div class="cs_footer_text cs_white_color text-center">Copyright &copy; <span class="cs_getting_year"></span> ADGNext Technologies. All rights reserved.</div></div>',
    '  </div>',
    '  <div class="cs_height_30 cs_height_lg_30"></div>',
    '</footer>',
    '<style>' +
    '.adg-global-header .cs_header_shape{display:block}.adg-header-shape-fallback{display:block;width:100%;height:100%;border-radius:0 0 34px 34px}' +
    '.adg-inner-header .adg-header-shape-fallback{background:#fff;box-shadow:0 10px 26px rgba(17,24,39,.08)}' +
    '.adg-home-header .adg-header-shape-fallback{background:transparent;box-shadow:none}' +
    '.adg-site-branding-text{display:inline-block;font-size:26px;font-weight:700;line-height:1;text-decoration:none;letter-spacing:-.6px}' +
    '.adg-inner-header .adg-site-branding-text{color:#1a1a2e!important}.adg-home-header .adg-site-branding-text{color:#fff!important}' +
    '.adg-inner-header .cs_nav_list>li>a,.adg-inner-header .cs_site_branding{color:#1a1a2e!important}' +
    '.adg-inner-header .cs_nav_list>li>a:hover,.adg-inner-header .cs_nav_list a.cs_nav_active,.adg-inner-header .cs_nav_list li.active>a{color:#551dff!important}' +
    '.adg-home-header .cs_nav_list>li>a,.adg-home-header .cs_site_branding{color:#fff!important}' +
    '.adg-home-header .cs_nav_list>li>a:hover,.adg-home-header .cs_nav_list a.cs_nav_active,.adg-home-header .cs_nav_list li.active>a{color:#d4ecb6!important}' +
    '.adg-global-header .cs_main_header_right .cs_btn{border-radius:999px}' +
    '.adg-home-header .cs_main_header_right .cs_btn{background:#d4ecb6;border-color:#d4ecb6;color:#1a1a2e!important}.adg-home-header .cs_main_header_right .cs_btn span,.adg-home-header .cs_main_header_right .cs_btn i{color:#1a1a2e!important}' +
    '.adg-inner-header .cs_main_header_right .cs_btn{background:linear-gradient(245deg,#d324a8 -67.04%,#551dff 129.05%);border-color:transparent}' +
    '.adg-global-header .cs_nav .cs_nav_list>li>ul{min-width:250px}' +
    '.adg-home-header{background:#004137}.adg-home-header.cs_gescout_show{background:#004137;color:#fff;box-shadow:0 1px 2px rgba(2,0,181,.1)}' +
    '.adg-home-header .cs_nav .cs_nav_list>li>ul a{color:#1a1a2e!important}.adg-home-header .cs_nav .cs_nav_list>li>ul a:hover{color:#551dff!important}' +
    '.adg-footer-brand{display:flex;align-items:center}.adg-footer-logo-text{font-size:32px;font-weight:700;line-height:1;color:#fff;text-decoration:none;letter-spacing:-.6px}.adg-footer-logo-text:hover{color:#fff}' +
    '@media (max-width:1199px){.adg-global-header .cs_header_shape{display:none}}' +
    '@media (max-width:767px){.adg-footer-logo-text{font-size:28px}}' +
    '</style>'
  ].join('');

  var navMap = {
    'index.html': '',
    'product.html': 'product.html',
    'modules.html': 'product.html',
    'industries.html': 'industries.html',
    'why-adgnext.html': 'why-adgnext.html',
    'pricing.html': 'pricing.html',
    'blog.html': 'blog.html',
    'blog-single.html': 'blog.html',
    'about.html': 'about.html',
    'contact.html': 'contact.html',
    'module-finance.html': 'product.html',
    'module-hr-payroll.html': 'product.html',
    'module-supply-chain.html': 'product.html',
    'module-manufacturing.html': 'product.html',
    'module-projects.html': 'product.html',
    'module-crm.html': 'product.html',
    'module-bi.html': 'product.html',
    'module-assets.html': 'product.html',
    'resources.html': 'blog.html',
    'privacy-policy.html': '',
    'terms-of-service.html': '',
    'industry-single.html': 'industries.html'
  };

  var headerEl = document.getElementById('adgnext-header');
  if (headerEl) headerEl.outerHTML = headerHTML;

  var footerEl = document.getElementById('adgnext-footer');
  if (footerEl) footerEl.outerHTML = footerHTML;

  function applyActiveNav() {
    var page = CURRENT_PAGE;
    var activeHref = navMap[page];
    var navLinks = document.querySelectorAll('.cs_nav_list a');

    for (var i = 0; i < navLinks.length; i++) {
      navLinks[i].classList.remove('cs_nav_active');
      if (navLinks[i].parentElement) navLinks[i].parentElement.classList.remove('active');
    }

    for (var j = 0; j < navLinks.length; j++) {
      var href = navLinks[j].getAttribute('href') || '';
      var hrefFile = href.split('/').pop();
      if ((!activeHref && hrefFile === page) || (activeHref && href === activeHref)) {
        navLinks[j].classList.add('cs_nav_active');
        if (navLinks[j].parentElement) navLinks[j].parentElement.classList.add('active');
        break;
      }
    }
  }

  function renderMenus(payload) {
    var header = normalizeList(payload.header && payload.header.length ? payload.header : DEFAULT_HEADER_MENU);
    var footer = payload.footer || {};
    var products = normalizeList(footer.products && footer.products.length ? footer.products : DEFAULT_FOOTER_MENU.products);
    var productDropdown = normalizeList(payload.products && payload.products.length ? payload.products : products);
    var company = normalizeList(footer.company && footer.company.length ? footer.company : DEFAULT_FOOTER_MENU.company);
    var support = normalizeList(footer.support && footer.support.length ? footer.support : DEFAULT_FOOTER_MENU.support);
    var industryLinks = DEFAULT_INDUSTRY_MENU;
    var footerNav = mergeFooterLinks({
      products: products,
      company: company,
      support: support
    });

    var mainMenu = document.getElementById('adgnext-main-menu');
    if (mainMenu) mainMenu.innerHTML = headerMenuMarkup(header, productDropdown, industryLinks);

    var footerNavEl = document.getElementById('adgnext-footer-nav');
    if (footerNavEl) footerNavEl.innerHTML = footerNavMarkup(footerNav.length ? footerNav : DEFAULT_FOOTER_MENU.company);

    applyActiveNav();
  }

  renderMenus({ header: DEFAULT_HEADER_MENU, footer: DEFAULT_FOOTER_MENU });

  fetch('menu-api.php', { credentials: 'same-origin' })
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (data && data.ok && data.menus) {
        renderMenus(data.menus);
      }
    })
    .catch(function () {
      // fallback defaults already rendered
    });
})();
