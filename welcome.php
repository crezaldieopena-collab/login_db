
<?php
require_once __DIR__ . '/session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="A responsive Amazon-inspired storefront demo." />
  <title>Amazon-style storefront</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="page-shell">
    <header class="site-header">
      <div class="topbar">
        <div class="topbar__inner container">
          <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Open navigation" aria-controls="primaryNav" aria-expanded="false">
            <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span>
          </button>

          <a class="brand" href="#top" aria-label="Amazon home">
            <span class="brand__word">amazon</span>
            <span class="brand__smile" aria-hidden="true"></span>
          </a>

          <button class="delivery-location" type="button" data-toast="Choose a delivery location">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.1 7-12A7 7 0 0 0 5 9c0 5.9 7 12 7 12Z"></path><circle cx="12" cy="9" r="2.4"></circle></svg>
            <span><small>Deliver to</small><strong>Republic of Korea</strong></span>
          </button>

          <form class="search-bar" id="searchForm" role="search">
            <label class="sr-only" for="searchCategory">Search category</label>
            <select id="searchCategory" aria-label="Search category">
              <option value="All">All</option>
              <option value="Electronics">Electronics</option>
              <option value="Home">Home</option>
              <option value="Books">Books</option>
              <option value="Toys">Toys</option>
              <option value="Fashion">Fashion</option>
            </select>
            <label class="sr-only" for="searchInput">Search Amazon</label>
            <input id="searchInput" type="search" placeholder="Search Amazon" autocomplete="off" />
            <button class="search-bar__submit" type="submit" aria-label="Submit search">
              <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.6"></circle><path d="m16 16 5 5"></path></svg>
            </button>
          </form>

          <div class="account-actions">
            <button class="language-selector" type="button" data-toast="Language preferences are ready to customize">
              <span class="flag" aria-hidden="true">🇺🇸</span><strong>EN</strong><span class="tiny-caret" aria-hidden="true"></span>
            </button>

            <div class="account-menu-wrap">
              <button class="account-link" id="accountButton" type="button" aria-expanded="false" aria-controls="accountPopover">
                <span><small>Hello, <?= $username ?></small><strong>Account &amp; Lists</strong></span><span class="tiny-caret" aria-hidden="true"></span>
              </button>
              <div class="account-popover" id="accountPopover" role="dialog" aria-label="Account menu">
               <button class="primary-button" type="button" onclick="location.href='welcome.php'">My Account</button>
                <p>New customer? <a href="#" data-toast="Welcome to Amazon">Start here.</a></p>
             <a class="account-logout" href="logout.php" aria-label="Log out">
    <span aria-hidden="true">↪</span>
    <strong>Log out</strong>
</a>
    <span aria-hidden="true">↪</span><strong>Log out</strong>
</a>
              </div>
            </div>

            <button class="orders-link" type="button" data-toast="Your returns and orders would open here">
              <span><small>Returns</small><strong>&amp; Orders</strong></span>
            </button>

            <button class="cart-button" id="cartButton" type="button" aria-label="Cart, 0 items">
              <span class="cart-icon" aria-hidden="true">
                <svg viewBox="0 0 28 24"><path d="M2 3h3l2.3 11.2a2 2 0 0 0 2 1.6h9.9a2 2 0 0 0 1.9-1.4L24 7H7"></path><circle cx="10" cy="21" r="1.5"></circle><circle cx="20" cy="21" r="1.5"></circle></svg>
                <span class="cart-count" id="cartCount">0</span>
              </span>
              <strong>Cart</strong>
            </button>
            <a class="header-logout" href="logout.php" aria-label="Log out">
  <span aria-hidden="true">↪</span><strong>Log out</strong>
</a>
          </div>
        </div>
      </div>

      <nav class="nav-bar" id="primaryNav" aria-label="Primary navigation">
        <div class="nav-bar__inner container">
          <button class="nav-all" type="button" data-toast="All departments menu selected">
            <span class="hamburger-icon" aria-hidden="true"><span></span><span></span><span></span></span> All
          </button>
          <a href="#deals">Today's Deals</a>
          <a href="#categories">Registry</a>
          <a href="#categories">Customer Service</a>
          <a href="#categories">Gift Cards</a>
          <a href="#deals">Sell</a>
          <span class="nav-spacer"></span>
          <a class="nav-highlight" href="#deals">Prime Day starts soon <span aria-hidden="true">›</span></a>
        </div>
      </nav>
    </header>

    <main id="top">
      <section class="hero" id="heroSlider" aria-label="Featured promotions">
        <div class="hero__track">
          <article class="hero-slide hero-slide--books is-active">
            <div class="hero-slide__copy">
              <p class="eyebrow">Amazon Books</p>
              <h1>Shop books</h1>
              <p>Explore titles for every kind of reader.</p>
              <a class="hero-link" href="#categories">Browse the collection <span aria-hidden="true">→</span></a>
            </div>
          </article>
          <article class="hero-slide hero-slide--tech">
            <div class="hero-slide__copy">
              <p class="eyebrow">Upgrade your setup</p>
              <h1>Level up your workspace</h1>
              <p>Find smart tech and everyday essentials.</p>
              <a class="hero-link" href="#deals">Shop electronics <span aria-hidden="true">→</span></a>
            </div>
          </article>
          <article class="hero-slide hero-slide--home">
            <div class="hero-slide__copy">
              <p class="eyebrow">Make room for more</p>
              <h1>Refresh your space</h1>
              <p>Small upgrades that make a big difference.</p>
              <a class="hero-link" href="#categories">Shop home <span aria-hidden="true">→</span></a>
            </div>
          </article>
        </div>
        <button class="hero-control hero-control--prev" id="prevSlide" type="button" aria-label="Previous promotion">‹</button>
        <button class="hero-control hero-control--next" id="nextSlide" type="button" aria-label="Next promotion">›</button>
        <div class="hero-dots" aria-label="Promotion slides">
          <button class="hero-dot is-active" type="button" aria-label="Show promotion 1" data-slide="0"></button>
          <button class="hero-dot" type="button" aria-label="Show promotion 2" data-slide="1"></button>
          <button class="hero-dot" type="button" aria-label="Show promotion 3" data-slide="2"></button>
        </div>
      </section>

      <section class="content-section container" id="categories" aria-label="Shop categories">
        <div class="category-grid">
          <article class="category-card category-card--quad">
            <h2>Gaming accessories</h2>
            <div class="mini-grid">
              <a class="mini-product" href="#deals" data-toast="Headsets selected">
                <span class="product-image product-image--headset"></span><span>Headsets</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Keyboards selected">
                <span class="product-image product-image--keyboard"></span><span>Keyboards</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Computer mice selected">
                <span class="product-image product-image--mouse"></span><span>Computer mice</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Chairs selected">
                <span class="product-image product-image--chair"></span><span>Chairs</span>
              </a>
            </div>
            <a class="card-link" href="#deals">See more</a>
          </article>

          <article class="category-card category-card--feature">
            <h2>Deals in PCs</h2>
            <a class="feature-product" href="#deals" data-toast="PC deals selected">
              <span class="product-image product-image--pc"></span>
              <span class="feature-product__caption">Powerful setups for less</span>
            </a>
            <a class="card-link" href="#deals">Shop now</a>
          </article>

          <article class="category-card category-card--feature">
            <h2>Toys under $25</h2>
            <a class="feature-product" href="#deals" data-toast="Toys under $25 selected">
              <span class="product-image product-image--toys"></span>
              <span class="feature-product__caption">Playtime favorites</span>
            </a>
            <a class="card-link" href="#deals">Shop now</a>
          </article>

          <article class="category-card category-card--quad">
            <h2>Refresh your space</h2>
            <div class="mini-grid">
              <a class="mini-product" href="#deals" data-toast="Dining selected">
                <span class="product-image product-image--dining"></span><span>Dining</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Home selected">
                <span class="product-image product-image--home"></span><span>Home</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Kitchen selected">
                <span class="product-image product-image--kitchen"></span><span>Kitchen</span>
              </a>
              <a class="mini-product" href="#deals" data-toast="Health and beauty selected">
                <span class="product-image product-image--beauty"></span><span>Health and Beauty</span>
              </a>
            </div>
            <a class="card-link" href="#deals">See more</a>
          </article>
        </div>
      </section>

      <section class="deals-section container" id="deals" aria-labelledby="dealsTitle">
        <div class="section-heading">
          <div>
            <p class="eyebrow">Limited-time offers</p>
            <h2 id="dealsTitle">Today's deals</h2>
          </div>
          <a class="card-link" href="#deals">See all deals <span aria-hidden="true">→</span></a>
        </div>
        <div class="deal-grid">
          <article class="deal-card">
            <a class="deal-card__image" href="#deals" aria-label="Noise-cancelling headphones">
              <span class="product-image product-image--headphones"></span>
            </a>
            <div class="deal-card__body">
              <span class="deal-badge">Deal</span>
              <h3>Soundcore noise-cancelling headphones</h3>
              <p><strong>$49.99</strong> <del>$89.99</del></p>
              <button class="add-button" type="button" data-product="Noise-cancelling headphones">Add to cart</button>
            </div>
          </article>
          <article class="deal-card">
            <a class="deal-card__image" href="#deals" aria-label="Smart watch">
              <span class="product-image product-image--watch"></span>
            </a>
            <div class="deal-card__body">
              <span class="deal-badge">20% off</span>
              <h3>Smart watch with health tracking</h3>
              <p><strong>$79.00</strong> <del>$99.00</del></p>
              <button class="add-button" type="button" data-product="Smart watch">Add to cart</button>
            </div>
          </article>
          <article class="deal-card">
            <a class="deal-card__image" href="#deals" aria-label="Ceramic coffee set">
              <span class="product-image product-image--coffee"></span>
            </a>
            <div class="deal-card__body">
              <span class="deal-badge">Deal</span>
              <h3>Minimal ceramic coffee set</h3>
              <p><strong>$24.50</strong> <del>$36.00</del></p>
              <button class="add-button" type="button" data-product="Ceramic coffee set">Add to cart</button>
            </div>
          </article>
          <article class="deal-card">
            <a class="deal-card__image" href="#deals" aria-label="Desk lamp">
              <span class="product-image product-image--lamp"></span>
            </a>
            <div class="deal-card__body">
              <span class="deal-badge">35% off</span>
              <h3>Adjustable LED desk lamp</h3>
              <p><strong>$18.99</strong> <del>$29.99</del></p>
              <button class="add-button" type="button" data-product="Adjustable LED desk lamp">Add to cart</button>
            </div>
          </article>
        </div>
      </section>

      <section class="inspiration-section container" aria-labelledby="inspirationTitle">
        <div class="inspiration-copy">
          <p class="eyebrow">Your next favorite find</p>
          <h2 id="inspirationTitle">Inspired by your browsing</h2>
          <p>Discover thoughtful picks for work, play, and every moment in between.</p>
          <a class="card-link" href="#categories">Explore recommendations <span aria-hidden="true">→</span></a>
        </div>
        <div class="inspiration-art" aria-hidden="true">
          <span class="art-card art-card--one"></span>
          <span class="art-card art-card--two"></span>
          <span class="art-card art-card--three"></span>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <button class="back-to-top" id="backToTop" type="button">Back to top</button>
      <div class="footer-main">
        <div class="footer-grid container">
          <div>
            <h2>Get to Know Us</h2>
            <a href="#top">Careers</a><a href="#top">About Amazon</a><a href="#top">Investor Relations</a><a href="#top">Amazon Devices</a>
          </div>
          <div>
            <h2>Make Money with Us</h2>
            <a href="#top">Sell products on Amazon</a><a href="#top">Sell apps on Amazon</a><a href="#top">Become an Affiliate</a><a href="#top">Advertise Your Products</a>
          </div>
          <div>
            <h2>Amazon Payment Products</h2>
            <a href="#top">Amazon Visa</a><a href="#top">Amazon Store Card</a><a href="#top">Credit Card Marketplace</a><a href="#top">Reload Your Balance</a>
          </div>
          <div>
            <h2>Let Us Help You</h2>
            <a href="#top">Your Account</a><a href="#top">Your Orders</a><a href="#top">Shipping Rates &amp; Policies</a><a href="#top">Help</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <a class="brand brand--footer" href="#top" aria-label="Amazon home"><span class="brand__word">amazon</span><span class="brand__smile" aria-hidden="true"></span></a>
        <span>© 2026 Amazon-style demo · Built for responsive UI practice</span>
      </div>
    </footer>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="script.js"></script>
</body>
</html>
