<?php
require_once __DIR__ . '/includes/data_loader.php';

$siteData   = loadSiteData();
$settings   = $siteData['settings'];
$categories = $siteData['categories'];
$itemsByCat = $siteData['items_by_category'];
$management = $siteData['management'];

$mapQuery = urlencode(trim($settings['hotel_name_en'] . ' ' . $settings['map_embed_query']));
$mapIframeSrc = 'https://maps.google.com/maps?q=' . $mapQuery . '&t=&z=14&ie=UTF8&iwloc=&output=embed';
?>
<!DOCTYPE html>
<html lang="gu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($settings['hotel_name_gu']); ?> | <?php echo e($settings['hotel_name_en']); ?></title>
  <meta name="description" content="<?php echo e($settings['about_en']); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Noto+Sans+Gujarati:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ========================================================================
     Sticky Header / Bilingual Navbar
     ======================================================================== -->
<header class="site-header" id="top">
  <div class="container navbar">
    <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Open navigation menu" aria-expanded="false">
      &#9776;
    </button>

    <a href="#home" class="brand">
      <div class="brand-crest" aria-hidden="true">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="12" cy="12" r="9"/>
          <path d="M8 12a4 4 0 0 0 8 0"/>
          <path d="M12 3v3M12 18v3M3 12h3M18 12h3"/>
        </svg>
      </div>
      <div class="brand-text">
        <span class="brand-gu t-gu"><?php echo e($settings['hotel_name_gu']); ?></span>
        <span class="brand-en t-en"><?php echo e($settings['hotel_name_en']); ?></span>
      </div>
    </a>

    <nav aria-label="Main navigation">
      <ul class="nav-links">
        <li>
          <a href="#home">
            <span class="nav-gu t-gu">મુખ્ય પૃષ્ઠ</span>
            <span class="nav-en t-en">Home</span>
          </a>
        </li>
        <li>
          <a href="#menu">
            <span class="nav-gu t-gu">મેનુ</span>
            <span class="nav-en t-en">Menu</span>
          </a>
        </li>
        <li>
          <a href="#booking">
            <span class="nav-gu t-gu">બુકિંગ</span>
            <span class="nav-en t-en">Booking</span>
          </a>
        </li>
        <li>
          <a href="#about">
            <span class="nav-gu t-gu">અમારા વિશે</span>
            <span class="nav-en t-en">About Us</span>
          </a>
        </li>
        <li>
          <a href="#contact">
            <span class="nav-gu t-gu">સંપર્ક</span>
            <span class="nav-en t-en">Contact Us</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>

  <!-- Mobile Dropdown Drawer -->
  <div class="mobile-drawer" id="mobileDrawer">
    <a href="#home"><span class="t-gu">મુખ્ય પૃષ્ઠ</span><span class="t-en">Home</span></a>
    <a href="#about"><span class="t-gu">અમારી વિશેષતા</span><span class="t-en">Our Specialty</span></a>
    <a href="#hospitality"><span class="t-gu">લાઇવ સર્વિંગ</span><span class="t-en">Hospitality</span></a>
    <a href="#menu"><span class="t-gu">મેનુ</span><span class="t-en">Menu</span></a>
    <a href="#booking"><span class="t-gu">ટેબલ બુકિંગ</span><span class="t-en">Book a Table</span></a>
    <a href="#management"><span class="t-gu">મેનેજમેન્ટ</span><span class="t-en">Management</span></a>
    <a href="#contact"><span class="t-gu">સ્થાન અને સંપર્ક</span><span class="t-en">Contact Us</span></a>
  </div>
</header>

<!-- ========================================================================
     Section 1: Hero Banner Carousel
     ======================================================================== -->
<section class="hero-section" id="home">
  <div class="hero-slides">
    <div class="hero-slide active" style="background-image: url('assets/images/hero-restaurant.jpg');"></div>
    <div class="hero-slide" style="background-image: url('assets/images/live-serving.jpg');"></div>
    <div class="hero-slide" style="background-image: url('assets/images/booking-bg.jpg');"></div>
  </div>
  <div class="hero-overlay"></div>

  <button type="button" class="hero-arrow prev" id="heroPrev" aria-label="Previous slide">&#10094;</button>
  <button type="button" class="hero-arrow next" id="heroNext" aria-label="Next slide">&#10095;</button>

  <div class="hero-content">
    <span class="hero-kicker">
      <span class="t-gu">શુદ્ધ ગુજરાતી સ્વાદ</span>
      <span class="bilingual-slash">•</span>
      <span class="t-en">Traditional Family Dining</span>
    </span>
    <h1 class="hero-title-gu t-gu"><?php echo e($settings['hotel_name_gu']); ?></h1>
    <h2 class="hero-title-en t-en"><?php echo e($settings['hotel_name_en']); ?></h2>
    <p class="hero-subtitle">
      <span class="t-gu"><?php echo e($settings['tagline_gu']); ?></span>
      <span class="bilingual-slash">|</span>
      <span class="t-en"><?php echo e($settings['tagline_en']); ?></span>
    </p>
    <a href="#booking" class="btn-gold-pill">
      <span class="cta-gu t-gu">ટેબલ બુક કરો</span>
      <span class="cta-en t-en">Book a Table</span>
    </a>
  </div>
</section>

<!-- ========================================================================
     Section 2: Our Specialty - Gujarati Thali
     ======================================================================== -->
<section class="section-pad specialty-section" id="about">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title-gu t-gu">અમારી વિશેષતા - ગુજરાતી થાળી</h2>
      <p class="section-title-en t-en">Our Specialty - Authentic Gujarati Thali</p>
      <div class="ornament-divider"><span></span><i>&#10022;</i><span></span></div>
    </div>

    <div class="specialty-grid">
      <div class="specialty-col">
        <article class="feature-card">
          <div class="feature-head">
            <div class="feature-icon">&#127858;</div>
            <h3>
              <span class="t-gu">અસલ ગુજરાતી સ્વાદ</span>
              <span class="bilingual-slash">/</span>
              <span class="t-en">Authentic Flavors</span>
            </h3>
          </div>
          <p>
            <span class="t-gu">પરંપરાગત મસાલા અને શુદ્ધ દેશી ઘીમાંથી બનેલી સ્વાદિષ્ટ વાનગીઓ.</span>
            <span class="bilingual-slash"> </span>
            <span class="t-en">Prepared with pure ghee and time-honored Kathiyawadi &amp; Gujarati spices.</span>
          </p>
        </article>

        <article class="feature-card">
          <div class="feature-head">
            <div class="feature-icon">&#127807;</div>
            <h3>
              <span class="t-gu">પરંપરાગત મહેમાનગતિ</span>
              <span class="bilingual-slash">/</span>
              <span class="t-en">Traditional Recipes</span>
            </h3>
          </div>
          <p>
            <span class="t-gu">દાદીમાની પરંપરાગત રેસીપી અને પ્રેમથી પીરસાતું ઘર જેવું ભોજન.</span>
            <span class="bilingual-slash"> </span>
            <span class="t-en">Home-style recipes cooked fresh daily with heartfelt Gujarati hospitality.</span>
          </p>
        </article>
      </div>

      <div class="thali-showcase" id="thaliShowcase">
        <div class="thali-ring" id="thaliRing" title="Click to replay 4-second Thali preparation">
          <img class="thali-fallback-img" src="assets/images/gujarati-thali.jpg" alt="Royal Gujarati Thali at Hotel Shree Ram Village">
          <canvas id="thaliBuilderCanvas" class="thali-builder-canvas" width="760" height="760" aria-label="Animated Gujarati Thali preparation"></canvas>
        </div>
        <div class="thali-prep-status" id="thaliPrepStatus">
          <span class="thali-status-dot"></span>
          <span id="thaliStepLabel">&#127855; ૧. ગુલાબજાંબુ • Serving Gulab Jamun...</span>
        </div>
      </div>

      <div class="specialty-col">
        <article class="feature-card">
          <div class="feature-head">
            <div class="feature-icon">&#129367;</div>
            <h3>
              <span class="t-gu">તાજી અને સ્વાદિષ્ટ સામગ્રી</span>
              <span class="bilingual-slash">/</span>
              <span class="t-en">Fresh Ingredients</span>
            </h3>
          </div>
          <p>
            <span class="t-gu">દરરોજ તાજા શાકભાજી, ગુણવત્તાયુક્ત અનાજ અને સ્વચ્છ રસોડામાં તૈયાર ભોજન.</span>
            <span class="bilingual-slash"> </span>
            <span class="t-en">Farm-fresh vegetables and hand-picked spices prepared in a spotless kitchen.</span>
          </p>
        </article>

        <article class="feature-card">
          <div class="feature-head">
            <div class="feature-icon">&#127854;</div>
            <h3>
              <span class="t-gu">કેસર શ્રીખંડ અને મીઠાઈ</span>
              <span class="bilingual-slash">/</span>
              <span class="t-en">Saffron Shrikhand &amp; Sweets</span>
            </h3>
          </div>
          <p>
            <span class="t-gu">ગરમાગરમ ગુલાબજાંબુ, કેસર-પિસ્તા શ્રીખંડ અને ઠંડી મસાલા છાશ સાથે.</span>
            <span class="bilingual-slash"> </span>
            <span class="t-en">Served with rich saffron shrikhand, warm gulab jamun, and chilled chaas.</span>
          </p>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================================
     Section 3: Live Serving & Experience Our Hospitality
     ======================================================================== -->
<section class="section-pad hospitality-section" id="hospitality">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title-gu t-gu">લાઇવ સર્વિંગ અને મહેમાનગતિ</h2>
      <p class="section-title-en t-en">Live Serving &amp; Experience Our Hospitality</p>
      <div class="ornament-divider"><span></span><i>&#10022;</i><span></span></div>
    </div>

    <div class="hospitality-layout">
      <div class="ornate-frame serving-video-frame" id="hospitalityFrame">
        <!-- Fallback poster while canvas initializes -->
        <img class="serving-poster-img" src="assets/images/live-serving.jpg" alt="Warm Gujarati Thali Live Serving">
        <canvas id="liveServingCanvas" class="serving-video-canvas" width="800" height="520" aria-label="Live Serving Food Animation Video"></canvas>

        <!-- Live Serving Video Player Overlay -->
        <div class="serving-video-ui">
          <div class="serving-live-pill">
            <span class="live-dot"></span>
            <span id="servingSceneLabel">લાઇવ સર્વિંગ • Pouring Hot Dal</span>
          </div>
        </div>

        <div class="hospitality-caption serving-video-caption">
          <div>
            <h3>
              <span class="t-gu">ગરમાગરમ લાઇવ સર્વિંગ</span>
              <span class="bilingual-slash">/</span>
              <span class="t-en">Warm Table-Side Serving</span>
            </h3>
            <p>
              <span class="t-gu">અમારા મહેમાનોને પ્રેમ અને સન્માન સાથે ગરમાગરમ થાળી પીરસવામાં આવે છે.</span>
              <span class="bilingual-slash"> </span>
              <span class="t-en">Attentive traditional service bringing steaming dishes straight to your table.</span>
            </p>
          </div>
        </div>

        <!-- Video Player Control Bar (like Desktop View Video) -->
        <div class="serving-controls-bar" id="servingControlsBar">
          <button type="button" class="sv-play-btn" id="servingPlayBtn" aria-label="Play or pause serving video">&#10074;&#10074;</button>
          <div class="sv-progress-track" id="servingProgressTrack" role="slider" aria-label="Video progress" tabindex="0">
            <div class="sv-progress-fill" id="servingProgressFill"></div>
          </div>
          <span class="sv-time" id="servingTimeLabel">00:00 / 00:16</span>
        </div>
      </div>

      <div class="hospitality-right">
        <div class="info-highlight-box">
          <h3>
            <span class="t-gu">તાજગી, સ્વાદ અને ફોટો ઝોન</span>
            <span class="bilingual-slash">•</span>
            <span class="t-en">Freshness &amp; Photo Prop Zone</span>
          </h3>
          <p>
            <span class="t-gu">પરિવાર, કપલ અને બાળકો માટે ખાસ સેલ્ફી સ્પોટ અને ફોટો સેશન પ્રોપ્સ ઉપલબ્ધ છે.</span>
            <span class="bilingual-slash"> </span>
            <span class="t-en">Dedicated selfie booth &amp; fun photo session props available for families, couples, and kids!</span>
          </p>
        </div>

        <div class="selfie-spot-card" id="selfieSpotCard" data-scene="0" title="Scroll or click to see Family, Couple & Kids Photo Props">
          <div class="selfie-stage">
            <img class="selfie-img-main" src="assets/images/family-selfie.jpg" alt="Family, Couple and Kids Selfie Spot at Hotel Shree Ram Village">
            <img class="selfie-img-booth" src="assets/images/hero-restaurant.jpg" alt="Hotel Courtyard Photo Prop Booth">

            <!-- Festive Hotel Photo-Session Prop Frame -->
            <div class="prop-booth-frame" aria-hidden="true">
              <span class="prop-sticker prop-top-left">&#127880;</span>
              <span class="prop-sticker prop-mid-right">&#128081;</span>
              <div class="polaroid-strip">
                <span class="mini-polaroid">&#128106; Family</span>
                <span class="mini-polaroid">&#128145; Couple</span>
                <span class="mini-polaroid">&#129490; Kids</span>
              </div>
            </div>
          </div>

          <!-- Camera Viewfinder & Selfie Flash Animation -->
          <div class="selfie-camera-overlay" aria-hidden="true">
            <span class="vf-corner vf-tl"></span>
            <span class="vf-corner vf-tr"></span>
            <span class="vf-corner vf-bl"></span>
            <span class="vf-corner vf-br"></span>
            <div class="vf-focus-ring"></div>
            <div class="selfie-flash"></div>
            <div class="selfie-snap-pill" id="selfieSnapPill">&#128248; Click! Happy Family</div>
            <span class="selfie-heart h1">&#10084;</span>
            <span class="selfie-heart h2">&#10024;</span>
            <span class="selfie-heart h3">&#10084;</span>
          </div>

          <div class="selfie-badge" id="selfiePropBadge">I <span>&#10084;</span> FAMILY</div>

          <div class="selfie-footer-label">
            <div class="selfie-caption-text" id="selfieCaptionText">
              <span class="t-gu">આનંદની પળો • પરિવાર સાથે સેલ્ફી</span>
              <span class="bilingual-slash">•</span>
              <span class="t-en">Family Selfie Spot</span>
            </div>
            <div class="selfie-scene-dots" id="selfieSceneDots" aria-label="Photo session scenes">
              <button type="button" class="sc-dot active" data-scene-idx="0" title="Family Selfie">Family</button>
              <button type="button" class="sc-dot" data-scene-idx="1" title="Couple Selfie">Couple</button>
              <button type="button" class="sc-dot" data-scene-idx="2" title="Child Photo">Kids</button>
              <button type="button" class="sc-dot" data-scene-idx="3" title="Photo Prop Booth">Props</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================================
     Section 4: Dynamic Menu Board (MySQL / phpMyAdmin Driven)
     ======================================================================== -->
<section class="section-pad menu-section" id="menu" data-thought-dishes="<?php echo e(json_encode($siteData['thought_dishes'], JSON_UNESCAPED_UNICODE)); ?>">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title-gu t-gu">અમારું મેનુ</h2>
      <p class="section-title-en t-en">Our Menu</p>
      <div class="ornament-divider"><span></span><i>&#10022;</i><span></span></div>
    </div>

    <div class="menu-filter-bar" role="tablist" aria-label="Menu category filter">
      <button type="button" class="menu-tab-btn active" data-category="all">
        <span class="t-gu">બધું મેનુ</span><span class="bilingual-slash">/</span><span class="t-en">All Menu</span>
      </button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" class="menu-tab-btn" data-category="<?php echo e($cat['slug']); ?>">
          <span class="t-gu"><?php echo e($cat['name_gu']); ?></span>
          <span class="bilingual-slash">/</span>
          <span class="t-en"><?php echo e($cat['name_en']); ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="menu-board">
      <aside class="menu-photo-rail" aria-label="Featured dishes">
        <div class="menu-photo-card">
          <img src="assets/images/gujarati-thali.jpg" alt="Gujarati Thali">
          <div class="photo-label">
            <span class="t-gu">સ્પેશિયલ ગુજરાતી થાળી</span>
            <span class="bilingual-slash">•</span>
            <span class="t-en">Gujarati Thali</span>
          </div>
        </div>
        <div class="menu-photo-card">
          <img src="assets/images/menu-pulao.jpg" alt="Rice and Pulao">
          <div class="photo-label">
            <span class="t-gu">રાઇસ અને પુલાવ</span>
            <span class="bilingual-slash">•</span>
            <span class="t-en">Rice &amp; Pulao</span>
          </div>
        </div>
        <div class="menu-photo-card">
          <img src="assets/images/menu-chai.jpg" alt="Masala Chai">
          <div class="photo-label">
            <span class="t-gu">મસાલા ચા અને કોફી</span>
            <span class="bilingual-slash">•</span>
            <span class="t-en">Tea &amp; Coffee</span>
          </div>
        </div>
      </aside>

      <div class="menu-categories-grid">
        <?php foreach ($categories as $cat): ?>
          <?php $catItems = $itemsByCat[(int)$cat['id']] ?? []; ?>
          <div class="menu-category-card" data-category="<?php echo e($cat['slug']); ?>">
            <div class="menu-category-head">
              <h3 class="menu-cat-title">
                <span class="t-gu"><?php echo e($cat['name_gu']); ?></span>
                <span class="bilingual-slash">/</span>
                <span class="t-en"><?php echo e($cat['name_en']); ?></span>
              </h3>
              <img class="menu-cat-thumb" src="<?php echo e($cat['image_path']); ?>" alt="<?php echo e($cat['name_en']); ?>">
            </div>

            <?php if (empty($catItems)): ?>
              <p style="color:#6c5a49;font-size:0.88rem;">No items added in this category yet.</p>
            <?php else: ?>
              <?php foreach ($catItems as $item): ?>
                <div class="menu-item-row">
                  <div class="menu-item-info">
                    <div class="menu-item-name">
                      <span class="t-gu"><?php echo e($item['name_gu']); ?></span>
                      <span class="bilingual-slash">/</span>
                      <span class="t-en"><?php echo e($item['name_en']); ?></span>
                      <?php if (!empty($item['is_special'])): ?>
                        <span class="special-badge">Special</span>
                      <?php endif; ?>
                    </div>
                    <?php if (!empty($item['description_gu']) || !empty($item['description_en'])): ?>
                      <div class="menu-item-desc">
                        <span class="t-gu"><?php echo e($item['description_gu']); ?></span>
                        <span class="bilingual-slash">•</span>
                        <span class="t-en"><?php echo e($item['description_en']); ?></span>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="menu-item-actions">
                    <span class="menu-price">&#8377;<?php echo number_format((float)$item['price'], 0); ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================================
     Section 5: Online Table Booking (Saved to MySQL table_bookings)
     ======================================================================== -->
<section class="booking-section" id="booking" style="background-image: url('assets/images/booking-bg.jpg');">
  <div class="booking-overlay"></div>
  <div class="container booking-grid">
    <div class="booking-intro">
      <h2>
        <span class="t-gu">ટેબલ બુકિંગ</span>
        <span class="bilingual-slash">/</span>
        <span class="t-en">Online Table Booking</span>
      </h2>
      <p>
        <span class="t-gu">પરિવાર સાથે રાત્રિભોજન, જન્મદિવસ કે ખાસ પ્રસંગ માટે તમારું ટેબલ અગાઉથી બુક કરો.</span>
        <span class="bilingual-slash"> </span>
        <span class="t-en">Reserve your table in advance for family dinners, weekend thali feasts, and group celebrations with zero wait time.</span>
      </p>
      <ul class="booking-perks">
        <li><span class="dot">&#10003;</span><span class="t-gu">તાત્કાલિક બુકિંગ કન્ફર્મેશન</span><span class="bilingual-slash">/</span><span class="t-en">Instant booking reference saved in system</span></li>
        <li><span class="dot">&#10003;</span><span class="t-gu">એસી હોલ અને ગાર્ડન સીટિંગ ઉપલબ્ધ</span><span class="bilingual-slash">/</span><span class="t-en">AC Family Hall &amp; Open Courtyard options</span></li>
        <li><span class="dot">&#10003;</span><span class="t-gu"><?php echo e($settings['opening_hours_gu']); ?></span><span class="bilingual-slash">/</span><span class="t-en"><?php echo e($settings['opening_hours_en']); ?></span></li>
      </ul>
    </div>

    <div class="booking-card">
      <h3 class="booking-card-title">
        <span class="t-gu">ટેબલ રિઝર્વ કરો</span>
        <span class="bilingual-slash">/</span>
        <span class="t-en">Reserve Your Table</span>
      </h3>

      <form id="tableBookingForm" method="POST" action="api/book_table.php">
        <div class="form-grid">
          <div class="form-group">
            <label for="customerName">
              <span class="t-gu">નામ</span><span class="bilingual-slash"> / </span><span class="t-en">Name</span> <span class="req">*</span>
            </label>
            <input type="text" id="customerName" name="customer_name" class="form-control" placeholder="Enter your full name" required>
          </div>

          <div class="form-group">
            <label for="customerPhone">
              <span class="t-gu">ફોન નંબર</span><span class="bilingual-slash"> / </span><span class="t-en">Phone Number</span> <span class="req">*</span>
            </label>
            <input type="tel" id="customerPhone" name="phone" class="form-control" placeholder="+91 98765 43210" required>
          </div>

          <div class="form-group">
            <label for="bookingDate">
              <span class="t-gu">તારીખ</span><span class="bilingual-slash"> / </span><span class="t-en">Date</span> <span class="req">*</span>
            </label>
            <input type="date" id="bookingDate" name="booking_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label for="bookingTime">
              <span class="t-gu">સમય</span><span class="bilingual-slash"> / </span><span class="t-en">Time</span> <span class="req">*</span>
            </label>
            <select id="bookingTime" name="booking_time" class="form-control" required>
              <option value="12:00 PM">12:00 PM (Lunch)</option>
              <option value="01:00 PM">01:00 PM (Lunch)</option>
              <option value="02:00 PM">02:00 PM (Lunch)</option>
              <option value="07:30 PM" selected>07:30 PM (Dinner)</option>
              <option value="08:30 PM">08:30 PM (Dinner)</option>
              <option value="09:30 PM">09:30 PM (Dinner)</option>
              <option value="10:15 PM">10:15 PM (Dinner)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="bookingType">
              <span class="t-gu">સીટિંગનો પ્રકાર</span><span class="bilingual-slash"> / </span><span class="t-en">Booking Type</span>
            </label>
            <select id="bookingType" name="booking_type" class="form-control">
              <option value="Regular Family Dining">Regular Family Dining</option>
              <option value="AC Family Hall">AC Family Hall</option>
              <option value="Open Garden Courtyard">Open Garden Courtyard</option>
              <option value="Group / Birthday Celebration">Group / Celebration</option>
            </select>
          </div>

          <div class="form-group">
            <label for="guestCount">
              <span class="t-gu">મહેમાનોની સંખ્યા</span><span class="bilingual-slash"> / </span><span class="t-en">No. of Guests</span> <span class="req">*</span>
            </label>
            <input type="number" id="guestCount" name="guests" class="form-control" min="1" max="200" value="4" required>
          </div>

          <div class="form-group full">
            <label for="specialRequest">
              <span class="t-gu">ખાસ નોંધ</span><span class="bilingual-slash"> / </span><span class="t-en">Special Request (Optional)</span>
            </label>
            <input type="text" id="specialRequest" name="special_request" class="form-control" placeholder="Jain thali, high chair, anniversary table, etc.">
          </div>
        </div>

        <button type="submit" class="booking-submit-btn">
          <span class="t-gu">બુક નાઉ</span>
          <span class="bilingual-slash">/</span>
          <span class="t-en">Book Now</span>
        </button>

        <div id="bookingFeedback" class="form-feedback" role="status"></div>
      </form>
    </div>
  </div>
</section>

<!-- ========================================================================
     Section 6: Meet Our Management (Owners & Partners)
     ======================================================================== -->
<section class="section-pad management-section" id="management">
  <div class="container">
    <div class="section-header dark-mode">
      <h2 class="section-title-gu t-gu">ઓનર્સ અને પાર્ટનર્સ સેક્શન</h2>
      <p class="section-title-en t-en">Meet Our Management</p>
      <div class="ornament-divider"><span></span><i>&#10022;</i><span></span></div>
    </div>

    <div class="management-grid">
      <?php foreach ($management as $member): ?>
        <article class="partner-card">
          <div class="partner-avatar">
            <img src="<?php echo e($member['photo_path']); ?>" alt="<?php echo e($member['name_en']); ?>">
          </div>
          <h3 class="partner-name">
            <span class="t-gu"><?php echo e($member['name_gu']); ?></span>
            <span class="bilingual-slash">/</span>
            <span class="t-en"><?php echo e($member['name_en']); ?></span>
          </h3>
          <p class="partner-role">
            <span class="t-gu"><?php echo e($member['role_gu']); ?></span>
            <span class="bilingual-slash">•</span>
            <span class="t-en"><?php echo e($member['role_en']); ?></span>
          </p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ========================================================================
     Section 7: Location & Contact Us
     ======================================================================== -->
<section class="section-pad contact-section" id="contact" data-hotel-name="<?php echo e($settings['hotel_name_gu']); ?>">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title-gu t-gu">સ્થાન અને સંપર્ક</h2>
      <p class="section-title-en t-en">Location &amp; Contact Us</p>
      <div class="ornament-divider"><span></span><i>&#10022;</i><span></span></div>
    </div>

    <div class="contact-entrance-stage" id="contactEntranceStage">
      <!-- Hotel Grand Entrance Doors Reveal -->
      <div class="entrance-doors" aria-hidden="true">
        <div class="door-toran">&#127804; પધારો • Welcome Inside <?php echo e($settings['hotel_name_en']); ?> &#127804;</div>
        <div class="door-panel door-left">
          <div class="door-frame-inner">
            <span class="door-handle"></span>
          </div>
        </div>
        <div class="door-panel door-right">
          <div class="door-frame-inner">
            <span class="door-handle"></span>
          </div>
        </div>
      </div>

      <div class="contact-grid">
      <div class="map-card">
        <iframe
          title="Hotel Shree Ram Village Location Map"
          src="<?php echo e($mapIframeSrc); ?>"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
        <div class="map-caption">
          &#128205; <?php echo e($settings['hotel_name_en']); ?> — <?php echo e($settings['address_en']); ?>
        </div>
      </div>

      <div class="contact-details-card">
        <div class="contact-info-list">
          <div class="contact-info-item">
            <div class="contact-icon">&#128205;</div>
            <div>
              <strong><span class="t-gu">સરનામું</span><span class="bilingual-slash"> / </span><span class="t-en">Address</span></strong>
              <span class="t-gu"><?php echo e($settings['address_gu']); ?></span>
              <span class="bilingual-slash"><br></span>
              <span class="t-en"><?php echo e($settings['address_en']); ?></span>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon">&#128222;</div>
            <div>
              <strong><span class="t-gu">ફોન</span><span class="bilingual-slash"> / </span><span class="t-en">Phone</span></strong>
              <a href="tel:<?php echo e(preg_replace('/\s+/', '', $settings['phone_primary'])); ?>"><?php echo e($settings['phone_primary']); ?></a>
              <?php if (!empty($settings['phone_secondary'])): ?>
                &nbsp;|&nbsp;
                <a href="tel:<?php echo e(preg_replace('/\s+/', '', $settings['phone_secondary'])); ?>"><?php echo e($settings['phone_secondary']); ?></a>
              <?php endif; ?>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-icon">&#128338;</div>
            <div>
              <strong><span class="t-gu">સમય</span><span class="bilingual-slash"> / </span><span class="t-en">Opening Hours</span></strong>
              <span class="t-gu"><?php echo e($settings['opening_hours_gu']); ?></span>
              <span class="bilingual-slash"> • </span>
              <span class="t-en"><?php echo e($settings['opening_hours_en']); ?></span>
            </div>
          </div>
        </div>

        <form id="contactMessageForm" class="message-form" method="POST" action="api/send_message.php">
          <h3>
            <span class="t-gu">મેસેજ મોકલો</span>
            <span class="bilingual-slash">/</span>
            <span class="t-en">Send a Message</span>
          </h3>
          <div class="msg-row">
            <input type="text" name="name" class="form-control" placeholder="Your Name / તમારું નામ" required>
            <input type="tel" name="phone" class="form-control" placeholder="Phone / ફોન નંબર" required>
          </div>
          <textarea name="message" rows="3" class="form-control" placeholder="Write your message or party inquiry... / તમારો મેસેજ લખો..." required></textarea>
          <button type="submit" class="btn-send-msg">
            <span class="t-gu">મેસેજ મોકલો</span><span class="bilingual-slash"> / </span><span class="t-en">Send Message</span>
          </button>
          <div id="contactFeedback" class="form-feedback" role="status"></div>
        </form>
      </div>
    </div>
    </div>
  </div>

  <!-- Interactive Server-with-Menu Thinking Prop Cursor -->
  <div class="hotel-cursor-prop" id="hotelCursorProp" aria-hidden="true">
    <div class="prop-thought-bubble" id="propThoughtBubble">
      <span class="thought-dot d1"></span>
      <span class="thought-dot d2"></span>
      <span class="thought-text" id="propThoughtText">&#127858; ગુજરાતી થાળી?</span>
    </div>
    <svg class="prop-man-svg" viewBox="0 0 90 96" width="66" height="70">
      <!-- Friendly Server / Guest with Menu Card -->
      <ellipse cx="45" cy="90" rx="22" ry="4" fill="rgba(20,17,14,0.22)"/>
      <!-- Body / Traditional Kurta & Vest -->
      <path d="M27 86 L31 54 C31 48 59 48 59 54 L63 86 Z" fill="#6b4725"/>
      <path d="M39 51 L45 64 L51 51 Z" fill="#fffaf0"/>
      <!-- Head -->
      <circle cx="45" cy="34" r="13" fill="#e5b28a"/>
      <!-- Traditional Turban / Pagdi -->
      <path d="M31 29 C31 18 59 18 59 29 C54 25 36 25 31 29 Z" fill="#d4a24c" stroke="#8a5b1e" stroke-width="1.5"/>
      <circle cx="45" cy="21" r="3" fill="#b71c1c"/>
      <!-- Eyes & Smile -->
      <circle cx="40.5" cy="34" r="1.5" fill="#2a1d12"/>
      <circle cx="49.5" cy="34" r="1.5" fill="#2a1d12"/>
      <path d="M41 39 Q45 43 49 39" stroke="#2a1d12" stroke-width="1.6" fill="none" stroke-linecap="round"/>
      <!-- Arm + Thinking Hand -->
      <path d="M31 58 Q22 48 33 41" stroke="#e5b28a" stroke-width="5" stroke-linecap="round" fill="none"/>
      <!-- Serving Menu Card held in right hand -->
      <g class="prop-menu-card">
        <rect x="54" y="46" width="24" height="30" rx="3" fill="#fffaf0" stroke="#d4a24c" stroke-width="2"/>
        <line x1="59" y1="53" x2="73" y2="53" stroke="#8a5b1e" stroke-width="2"/>
        <line x1="59" y1="59" x2="71" y2="59" stroke="#b5802d" stroke-width="1.5"/>
        <line x1="59" y1="64" x2="73" y2="64" stroke="#b5802d" stroke-width="1.5"/>
        <line x1="59" y1="69" x2="69" y2="69" stroke="#b5802d" stroke-width="1.5"/>
      </g>
    </svg>
  </div>
</section>

<!-- ========================================================================
     Footer
     ======================================================================== -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="brand" style="margin-bottom:10px;">
          <div class="brand-crest" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <circle cx="12" cy="12" r="9"/>
              <path d="M8 12a4 4 0 0 0 8 0"/>
            </svg>
          </div>
          <div class="brand-text">
            <span class="brand-gu t-gu"><?php echo e($settings['hotel_name_gu']); ?></span>
            <span class="brand-en t-en"><?php echo e($settings['hotel_name_en']); ?></span>
          </div>
        </div>
        <p class="t-gu"><?php echo e($settings['about_gu']); ?></p>
        <p class="t-en" style="margin-top:6px;"><?php echo e($settings['about_en']); ?></p>
      </div>

      <div class="footer-col">
        <h4><span class="t-gu">અમારા વિશે</span><span class="bilingual-slash"> / </span><span class="t-en">About Us</span></h4>
        <ul class="footer-links">
          <li>&#128222; <?php echo e($settings['phone_primary']); ?></li>
          <li>&#128231; <?php echo e($settings['email']); ?></li>
          <li>&#128338; <?php echo e($settings['opening_hours_en']); ?></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="#home">Home / મુખ્ય પૃષ્ઠ</a></li>
          <li><a href="#menu">Our Menu / મેનુ</a></li>
          <li><a href="#booking">Table Booking / બુકિંગ</a></li>
          <li><a href="#contact">Contact / સંપર્ક</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4><span class="t-gu">સોશિયલ મીડિયા</span><span class="bilingual-slash"> / </span><span class="t-en">Follow Us</span></h4>
        <div class="social-row">
          <a href="#contact" class="social-pill" aria-label="Facebook">f</a>
          <a href="#contact" class="social-pill" aria-label="Instagram">IG</a>
          <a href="#contact" class="social-pill" aria-label="YouTube">YT</a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; 2026 <?php echo e($settings['hotel_name_gu']); ?> (<?php echo e($settings['hotel_name_en']); ?>). All Rights Reserved.</span>
      <a href="#top" style="font-weight:600;color:#6b4725;">&#8593; <span class="t-gu">ટોપ પર જાઓ</span><span class="bilingual-slash"> / </span><span class="t-en">Back to Top</span></a>
    </div>
  </div>
</footer>

<!-- Floating Back to Top -->
<button type="button" class="back-to-top" id="backToTopBtn" aria-label="Back to top">&#8593;</button>

<script src="assets/js/main.js"></script>
</body>
</html>
