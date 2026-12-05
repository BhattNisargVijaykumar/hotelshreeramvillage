/**
 * Hotel Shree Ram Village — Frontend Interactive Logic
 * Handles hero slider, menu filtering, table booking AJAX,
 * contact form AJAX, and scroll utilities.
 */

(function () {
  'use strict';

  // --------------------------------------------------------------------------
  // 1. Mobile Hamburger Drawer
  // --------------------------------------------------------------------------
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileDrawer = document.getElementById('mobileDrawer');

  if (mobileMenuBtn && mobileDrawer) {
    mobileMenuBtn.addEventListener('click', function () {
      const isOpen = mobileDrawer.classList.toggle('open');
      mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    mobileDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileDrawer.classList.remove('open');
        mobileMenuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // --------------------------------------------------------------------------
  // 3. Hero Carousel
  // --------------------------------------------------------------------------
  const slides = document.querySelectorAll('.hero-slide');
  const prevBtn = document.getElementById('heroPrev');
  const nextBtn = document.getElementById('heroNext');
  let currentSlide = 0;

  function showSlide(index) {
    if (!slides.length) return;
    slides[currentSlide].classList.remove('active');
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
  }

  if (slides.length > 1) {
    if (prevBtn) prevBtn.addEventListener('click', function () { showSlide(currentSlide - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { showSlide(currentSlide + 1); });
    setInterval(function () { showSlide(currentSlide + 1); }, 5500);
  }

  // --------------------------------------------------------------------------
  // 4. Menu Category Tabs
  // --------------------------------------------------------------------------
  const tabButtons = document.querySelectorAll('.menu-tab-btn');
  const categoryCards = document.querySelectorAll('.menu-category-card');

  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = btn.getAttribute('data-category');
      tabButtons.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      categoryCards.forEach(function (card) {
        const cardSlug = card.getAttribute('data-category');
        if (target === 'all' || cardSlug === target) {
          card.style.display = '';
          card.classList.toggle('full-span', target !== 'all');
        } else {
          card.style.display = 'none';
          card.classList.remove('full-span');
        }
      });
    });
  });

  // --------------------------------------------------------------------------
  // 4. Online Table Booking Form (AJAX to api/book_table.php)
  // --------------------------------------------------------------------------
  const bookingForm = document.getElementById('tableBookingForm');
  const bookingFeedback = document.getElementById('bookingFeedback');
  const bookingDateInput = document.getElementById('bookingDate');

  if (bookingDateInput) {
    const today = new Date().toISOString().split('T')[0];
    bookingDateInput.setAttribute('min', today);
    if (!bookingDateInput.value) bookingDateInput.value = today;
  }

  if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const fd = new FormData(bookingForm);
      const payload = {
        customer_name: fd.get('customer_name'),
        phone: fd.get('phone'),
        guests: fd.get('guests'),
        booking_date: fd.get('booking_date'),
        booking_time: fd.get('booking_time'),
        booking_type: fd.get('booking_type'),
        special_request: fd.get('special_request')
      };

      const submitBtn = bookingForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      submitJson('api/book_table.php', payload, bookingFeedback, function () {
        bookingForm.reset();
        if (bookingDateInput) bookingDateInput.value = new Date().toISOString().split('T')[0];
      }, function () {
        if (submitBtn) submitBtn.disabled = false;
      });
    });
  }

  // --------------------------------------------------------------------------
  // 7. Contact Message Form (AJAX to api/send_message.php)
  // --------------------------------------------------------------------------
  const contactForm = document.getElementById('contactMessageForm');
  const contactFeedback = document.getElementById('contactFeedback');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const fd = new FormData(contactForm);
      const payload = {
        name: fd.get('name'),
        phone: fd.get('phone'),
        message: fd.get('message')
      };

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      submitJson('api/send_message.php', payload, contactFeedback, function () {
        contactForm.reset();
      }, function () {
        if (submitBtn) submitBtn.disabled = false;
      });
    });
  }

  // --------------------------------------------------------------------------
  // 8. Back to Top Floating & Footer Buttons
  // --------------------------------------------------------------------------
  const backToTopBtn = document.getElementById('backToTopBtn');
  window.addEventListener('scroll', function () {
    if (!backToTopBtn) return;
    backToTopBtn.classList.toggle('visible', window.scrollY > 360);
  });

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // --------------------------------------------------------------------------
  // 6. Scroll-Triggered Storytelling Animations
  //    (Live Serving, Family Selfie Flash, Menu Ingredient Combine, Hotel Doors)
  // --------------------------------------------------------------------------
  document.body.classList.add('anim-ready');

  const revealCards = document.querySelectorAll('.feature-card, .partner-card, .info-highlight-box');
  revealCards.forEach(function (card) {
    card.classList.add('reveal-card');
  });

  const thaliShowcase = document.getElementById('thaliShowcase');
  const hospitalityFrame = document.getElementById('hospitalityFrame');
  const selfieSpotCard = document.getElementById('selfieSpotCard');
  const menuSectionEl = document.getElementById('menu');
  const contactEntranceStage = document.getElementById('contactEntranceStage');
  const menuCardsList = document.querySelectorAll('.menu-category-card');

  const selfieScenes = [
    {
      badge: 'I <span>&#10084;</span> FAMILY',
      snap: '&#128248; Click! Happy Family',
      caption: 'આનંદની પળો • Family Selfie Spot'
    },
    {
      badge: '&#128145; COUPLE SELFIE',
      snap: '&#128248; Click! Couple Prop',
      caption: 'કપલ ફોટો પોઇન્ટ • Couple Selfie Zone'
    },
    {
      badge: '&#11088; KIDS PHOTO ZONE',
      snap: '&#128248; Smile Little Star!',
      caption: 'બાળકો માટે ફોટો ઝોન • Kids Photo Corner'
    },
    {
      badge: '&#10024; PHOTO PROP BOOTH',
      snap: '&#128248; Free Props Available!',
      caption: 'ફોટો સેશન પ્રોપ્સ ઉપલબ્ધ • Snap & Be Happy!'
    }
  ];

  const selfiePropBadge = document.getElementById('selfiePropBadge');
  const selfieSnapPill = document.getElementById('selfieSnapPill');
  const selfieCaptionText = document.getElementById('selfieCaptionText');
  const selfieDots = document.querySelectorAll('.sc-dot');
  let currentSelfieScene = 0;
  let selfieAutoTimer = null;

  function triggerSelfieFlash() {
    if (!selfieSpotCard) return;
    selfieSpotCard.classList.remove('flash-active');
    void selfieSpotCard.offsetWidth; // restart flash animation cleanly
    selfieSpotCard.classList.add('flash-active');
  }

  function setSelfieScene(idx, withFlash) {
    if (!selfieSpotCard) return;
    const nextIdx = ((idx % selfieScenes.length) + selfieScenes.length) % selfieScenes.length;
    if (nextIdx === currentSelfieScene && withFlash !== true) return;
    currentSelfieScene = nextIdx;

    selfieSpotCard.setAttribute('data-scene', String(nextIdx));
    const meta = selfieScenes[nextIdx];
    if (selfiePropBadge) selfiePropBadge.innerHTML = meta.badge;
    if (selfieSnapPill) selfieSnapPill.innerHTML = meta.snap;
    if (selfieCaptionText) selfieCaptionText.textContent = meta.caption;
    selfieDots.forEach(function (dot) {
      dot.classList.toggle('active', parseInt(dot.getAttribute('data-scene-idx'), 10) === nextIdx);
    });
    if (withFlash !== false) triggerSelfieFlash();
  }

  function startSelfieCycle() {
    if (selfieAutoTimer) return;
    selfieAutoTimer = setInterval(function () {
      setSelfieScene(currentSelfieScene + 1, true);
    }, 3400);
  }

  selfieDots.forEach(function (dot) {
    dot.addEventListener('click', function (e) {
      e.stopPropagation();
      const idx = parseInt(dot.getAttribute('data-scene-idx'), 10);
      setSelfieScene(idx, true);
    });
  });

  if (selfieSpotCard) {
    selfieSpotCard.addEventListener('click', function () {
      setSelfieScene(currentSelfieScene + 1, true);
    });

    // Scroll-linked scene progression as user scrolls down past the Photo Zone
    window.addEventListener('scroll', function () {
      const rect = selfieSpotCard.getBoundingClientRect();
      const vh = window.innerHeight || 800;
      if (rect.top < vh * 0.9 && rect.bottom > 0) {
        const progress = Math.max(0, Math.min(0.99, (vh * 0.85 - rect.top) / (vh * 0.72)));
        const scrollScene = Math.min(3, Math.floor(progress * 4));
        if (scrollScene !== currentSelfieScene) {
          setSelfieScene(scrollScene, true);
        }
      }
    }, { passive: true });
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        const el = entry.target;

        if (el.classList.contains('reveal-card')) {
          el.classList.add('in-view');
        }

        if (el === thaliShowcase) {
          if (typeof startThaliAnimation === 'function') startThaliAnimation();
        }

        if (el === hospitalityFrame) {
          el.classList.add('in-view');
          if (typeof startServingVideo === 'function') startServingVideo();
        }

        if (el === selfieSpotCard) {
          setTimeout(function () {
            triggerSelfieFlash();
            startSelfieCycle();
          }, 260);
          observer.unobserve(el);
        }

        if (el === menuSectionEl) {
          menuCardsList.forEach(function (card, idx) {
            setTimeout(function () {
              card.classList.add('menu-revealed');
            }, idx * 120);
          });
          observer.unobserve(el);
        }

        if (el === contactEntranceStage) {
          setTimeout(function () {
            el.classList.add('doors-open');
          }, 180);
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.22 });

    revealCards.forEach(function (c) { observer.observe(c); });
    if (thaliShowcase) observer.observe(thaliShowcase);
    if (hospitalityFrame) observer.observe(hospitalityFrame);
    if (selfieSpotCard) observer.observe(selfieSpotCard);
    if (menuSectionEl) observer.observe(menuSectionEl);
    if (contactEntranceStage) observer.observe(contactEntranceStage);
  } else {
    revealCards.forEach(function (c) { c.classList.add('in-view'); });
    if (hospitalityFrame) hospitalityFrame.classList.add('in-view');
    if (selfieSpotCard) selfieSpotCard.classList.add('flash-active');
    menuCardsList.forEach(function (card) { card.classList.add('menu-revealed'); });
    if (contactEntranceStage) contactEntranceStage.classList.add('doors-open');
  }

  // Ensure clicking any Menu Filter tab always shows matching cards cleanly
  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      menuCardsList.forEach(function (card) {
        card.classList.add('menu-revealed');
      });
    });
  });

  // --------------------------------------------------------------------------
  // 7. Menu & Location Sections: Server-with-Menu Thinking Prop Cursor
  // --------------------------------------------------------------------------
  const menuSection = document.getElementById('menu');
  const contactSection = document.getElementById('contact');
  const cursorProp = document.getElementById('hotelCursorProp');
  const propThoughtText = document.getElementById('propThoughtText');

  if ((menuSection || contactSection) && cursorProp && window.matchMedia('(pointer: fine)').matches) {
    let menuThoughts = ['🤔 શું ઓર્ડર કરવું?'];
    if (menuSection) {
      try {
        const rawDishes = JSON.parse(menuSection.getAttribute('data-thought-dishes') || '[]');
        if (Array.isArray(rawDishes) && rawDishes.length) {
          menuThoughts = ['🤔 શું ઓર્ડર કરવું?'].concat(rawDishes);
        }
      } catch (err) {
        // Ignore malformed JSON
      }
    }

    const hotelTitle = (contactSection && contactSection.getAttribute('data-hotel-name')) || 'હોટલ શ્રી રામ વિલેજ';
    const contactThoughts = [
      '🙏 પધારો! ' + hotelTitle,
      menuThoughts[1] || '🥗 ગુજરાતી થાળી?',
      '📍 અહીં આવીને મળો!'
    ];

    let activeZone = null; // 'menu' | 'contact' | null
    let thoughtIndex = 0;
    let targetX = -200;
    let targetY = -200;
    let currentX = -200;
    let currentY = -200;
    let rafId = null;
    let hoveringDish = false;

    setInterval(function () {
      if (!activeZone || hoveringDish || !propThoughtText) return;
      const list = activeZone === 'menu' ? menuThoughts : contactThoughts;
      thoughtIndex = (thoughtIndex + 1) % list.length;
      propThoughtText.textContent = list[thoughtIndex];
    }, 2100);

    function animateCursorProp() {
      currentX += (targetX - currentX) * 0.18;
      currentY += (targetY - currentY) * 0.18;
      cursorProp.style.transform = 'translate3d(' + (currentX + 22) + 'px, ' + (currentY - 54) + 'px, 0)';
      if (activeZone) {
        rafId = requestAnimationFrame(animateCursorProp);
      } else {
        rafId = null;
      }
    }

    function bindPropZone(sectionEl, zoneName) {
      if (!sectionEl) return;

      sectionEl.addEventListener('mouseenter', function (e) {
        activeZone = zoneName;
        hoveringDish = false;
        targetX = e.clientX;
        targetY = e.clientY;
        currentX = e.clientX;
        currentY = e.clientY;
        if (propThoughtText) {
          propThoughtText.textContent = zoneName === 'menu' ? menuThoughts[0] : contactThoughts[0];
        }
        cursorProp.classList.add('active');
        if (!rafId) rafId = requestAnimationFrame(animateCursorProp);
      });

      sectionEl.addEventListener('mousemove', function (e) {
        activeZone = zoneName;
        targetX = e.clientX;
        targetY = e.clientY;

        if (zoneName === 'menu' && propThoughtText) {
          const dishRow = e.target && e.target.closest ? e.target.closest('.menu-item-row') : null;
          if (dishRow) {
            hoveringDish = true;
            const enEl = dishRow.querySelector('.menu-item-name .t-en');
            const dishName = enEl ? enEl.textContent.trim() : '';
            if (dishName) {
              propThoughtText.textContent = '🤔 Order ' + dishName + '?';
            }
          } else {
            hoveringDish = false;
          }
        }

        const tag = e.target && e.target.tagName ? e.target.tagName.toLowerCase() : '';
        const isInteractiveField = tag === 'input' || tag === 'textarea' || tag === 'button' || tag === 'iframe' || tag === 'a';
        cursorProp.classList.toggle('dimmed', isInteractiveField);
      });

      sectionEl.addEventListener('mouseleave', function () {
        if (activeZone === zoneName) {
          activeZone = null;
          hoveringDish = false;
          cursorProp.classList.remove('active', 'dimmed');
        }
      });
    }

    bindPropZone(menuSection, 'menu');
    bindPropZone(contactSection, 'contact');
  }

  // --------------------------------------------------------------------------
  // 8. Live Serving Animated Video Reel (60fps Canvas Player)
  // --------------------------------------------------------------------------
  const servingCanvas = document.getElementById('liveServingCanvas');
  const servingPlayBtn = document.getElementById('servingPlayBtn');
  const servingProgressFill = document.getElementById('servingProgressFill');
  const servingProgressTrack = document.getElementById('servingProgressTrack');
  const servingTimeLabel = document.getElementById('servingTimeLabel');
  const servingSceneLabel = document.getElementById('servingSceneLabel');

  const servingScenes = [
    {
      src: 'assets/images/live-serving.jpg',
      label: 'લાઇવ સર્વિંગ • Pouring Hot Dal',
      zoomStart: 1.0, zoomEnd: 1.12, panX: -0.02, panY: 0.02
    },
    {
      src: 'assets/images/serving-roti.jpg',
      label: 'ગરમાગરમ રોટલી • Serving Ghee Rotis',
      zoomStart: 1.08, zoomEnd: 1.0, panX: 0.02, panY: -0.02
    },
    {
      src: 'assets/images/gujarati-thali.jpg',
      label: 'રાજસ્થાની-ગુજરાતી થાળી • Royal Gujarati Thali',
      zoomStart: 1.0, zoomEnd: 1.14, panX: 0.0, panY: 0.0
    },
    {
      src: 'assets/images/hero-restaurant.jpg',
      label: 'પરિવાર સાથે ભોજન • Family Hospitality',
      zoomStart: 1.1, zoomEnd: 1.0, panX: -0.03, panY: 0.0
    }
  ];

  const loadedScenes = servingScenes.map(function (sc) {
    const img = new Image();
    img.src = sc.src;
    return { meta: sc, img: img };
  });

  const SCENE_DURATION = 4.0; // seconds per scene
  const FADE_DURATION = 0.85; // smooth crossfade seconds
  const TOTAL_DURATION = servingScenes.length * SCENE_DURATION;
  let svPlaying = false;
  let svElapsed = 0;
  let svLastTs = null;
  let svRafId = null;

  // Gentle steam particles restricted strictly to the lower-center food/thali region
  const steamParticles = Array.from({ length: 14 }, function (_, i) {
    return {
      x: 0.34 + (i % 7) * 0.055,
      y: 0.78 + Math.random() * 0.12,
      vy: 0.08 + Math.random() * 0.06,
      r: 8 + Math.random() * 14,
      phase: Math.random() * Math.PI * 2,
      alpha: 0.14 + Math.random() * 0.14
    };
  });

  function drawCoverImage(ctx, img, cw, ch, zoom, panX, panY, alpha) {
    if (!img.complete || !img.naturalWidth) return;
    ctx.save();
    ctx.globalAlpha = alpha;
    const imgRatio = img.naturalWidth / img.naturalHeight;
    const canvasRatio = cw / ch;
    let drawW, drawH;
    if (imgRatio > canvasRatio) {
      drawH = ch * zoom;
      drawW = drawH * imgRatio;
    } else {
      drawW = cw * zoom;
      drawH = drawW / imgRatio;
    }
    const offsetX = (cw - drawW) / 2 + panX * cw;
    const offsetY = (ch - drawH) / 2 + panY * ch;
    ctx.drawImage(img, offsetX, offsetY, drawW, drawH);
    ctx.restore();
  }

  function formatSec(sec) {
    const s = Math.floor(sec) % 60;
    return '00:' + (s < 10 ? '0' + s : String(s));
  }

  function renderServingFrame(ts) {
    if (!servingCanvas) return;
    const ctx = servingCanvas.getContext('2d');
    if (!ctx) return;

    if (svLastTs !== null && svPlaying) {
      const dt = Math.min(0.1, (ts - svLastTs) / 1000);
      svElapsed = (svElapsed + dt) % TOTAL_DURATION;
    }
    svLastTs = ts;

    const cw = servingCanvas.width;
    const ch = servingCanvas.height;
    ctx.clearRect(0, 0, cw, ch);

    const sceneIdx = Math.floor(svElapsed / SCENE_DURATION) % loadedScenes.length;
    const nextIdx = (sceneIdx + 1) % loadedScenes.length;
    const localTime = svElapsed - sceneIdx * SCENE_DURATION;
    const t = Math.min(1, localTime / SCENE_DURATION);

    const cur = loadedScenes[sceneIdx];
    const nxt = loadedScenes[nextIdx];

    const curZoom = cur.meta.zoomStart + (cur.meta.zoomEnd - cur.meta.zoomStart) * t;
    const curPanX = cur.meta.panX * t;
    const curPanY = cur.meta.panY * t;

    drawCoverImage(ctx, cur.img, cw, ch, curZoom, curPanX, curPanY, 1);

    if (localTime > SCENE_DURATION - FADE_DURATION) {
      const fadeT = (localTime - (SCENE_DURATION - FADE_DURATION)) / FADE_DURATION;
      drawCoverImage(ctx, nxt.img, cw, ch, nxt.meta.zoomStart, 0, 0, fadeT);
    }

    // Subtle rising steam wisps strictly at bottom-center over the hot thali
    if (sceneIdx < 3) {
      steamParticles.forEach(function (p) {
        if (svPlaying) {
          p.y -= p.vy * 0.008;
          p.phase += 0.03;
          if (p.y < 0.56) {
            p.y = 0.84;
          }
        }
        const px = (p.x + Math.sin(p.phase) * 0.014) * cw;
        const py = p.y * ch;
        const fade = Math.max(0, Math.sin(((p.y - 0.56) / 0.28) * Math.PI));
        const grad = ctx.createRadialGradient(px, py, 1, px, py, p.r);
        grad.addColorStop(0, 'rgba(255, 248, 232, ' + (p.alpha * fade).toFixed(3) + ')');
        grad.addColorStop(1, 'rgba(255, 248, 232, 0)');
        ctx.fillStyle = grad;
        ctx.beginPath();
        ctx.arc(px, py, p.r, 0, Math.PI * 2);
        ctx.fill();
      });
    }

    // Update UI controls
    if (servingSceneLabel) {
      servingSceneLabel.textContent = cur.meta.label;
    }
    if (servingProgressFill) {
      servingProgressFill.style.width = ((svElapsed / TOTAL_DURATION) * 100).toFixed(2) + '%';
    }
    if (servingTimeLabel) {
      servingTimeLabel.textContent = formatSec(svElapsed) + ' / ' + formatSec(TOTAL_DURATION);
    }

    if (svPlaying) {
      svRafId = requestAnimationFrame(renderServingFrame);
    } else {
      svRafId = null;
    }
  }

  function startServingVideo() {
    if (!servingCanvas || svPlaying) return;
    svPlaying = true;
    svLastTs = null;
    if (servingPlayBtn) servingPlayBtn.innerHTML = '&#10074;&#10074;';
    svRafId = requestAnimationFrame(renderServingFrame);
  }

  function pauseServingVideo() {
    svPlaying = false;
    if (servingPlayBtn) servingPlayBtn.innerHTML = '&#9654;';
    if (svRafId) {
      cancelAnimationFrame(svRafId);
      svRafId = null;
    }
  }

  if (servingPlayBtn) {
    servingPlayBtn.addEventListener('click', function () {
      if (svPlaying) pauseServingVideo();
      else startServingVideo();
    });
  }

  if (servingProgressTrack) {
    servingProgressTrack.addEventListener('click', function (e) {
      const rect = servingProgressTrack.getBoundingClientRect();
      const ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
      svElapsed = ratio * TOTAL_DURATION;
      if (!svPlaying) renderServingFrame(performance.now());
    });
  }

  // Draw initial frame once first image loads
  loadedScenes[0].img.addEventListener('load', function () {
    if (!svPlaying) renderServingFrame(performance.now());
  });

  // --------------------------------------------------------------------------
  // 9. Specialty Thali: 4-Second Food Drop & Thali Preparation Video
  // --------------------------------------------------------------------------
  const thaliCanvas = document.getElementById('thaliBuilderCanvas');
  const thaliRing = document.getElementById('thaliRing');
  const thaliStepLabel = document.getElementById('thaliStepLabel');

  const thaliImgEmpty = new Image();
  thaliImgEmpty.src = 'assets/images/thali-empty.jpg';
  const thaliImgFull = new Image();
  thaliImgFull.src = 'assets/images/gujarati-thali.jpg';
  const thaliImgRoti = new Image();
  thaliImgRoti.src = 'assets/images/thali-roti.png';
  const thaliImgPapad = new Image();
  thaliImgPapad.src = 'assets/images/thali-papad.png';

  // Exact 1024x1024 coordinates matching gujarati-thali.jpg
  const thaliDrops = [
    // 1. Gulab Jamun first!
    { type: 'circle', cx: 735, cy: 316, r: 86, start: 0.15, dur: 0.48, label: '🍯 ૧. ગુલાબજાંબુ • Serving Gulab Jamun...' },
    // 2. Farsan (Dhokla & Samosa)
    { type: 'circle', cx: 394, cy: 756, r: 88, start: 0.62, dur: 0.46, label: '🥟 ૨. ફરસાણ (ખમણ અને સમોસા) • Adding Farsan...' },
    { type: 'circle', cx: 572, cy: 772, r: 88, start: 0.78, dur: 0.46, label: '🥟 ૨. ફરસાણ (ખમણ અને સમોસા) • Adding Farsan...' },
    // 3. Dal & Kadhi
    { type: 'circle', cx: 274, cy: 316, r: 90, start: 1.15, dur: 0.46, label: '🍲 ૩. દાળ અને કઢી • Adding Dal & Kadhi...' },
    { type: 'circle', cx: 416, cy: 222, r: 90, start: 1.32, dur: 0.46, label: '🍲 ૩. દાળ અને કઢી • Adding Dal & Kadhi...' },
    // 4. Two Gujarati Sabzis
    { type: 'circle', cx: 210, cy: 480, r: 90, start: 1.65, dur: 0.45, label: '🥘 ૪. બે સ્વાદિષ્ટ શાક • Adding Gujarati Sabzis...' },
    { type: 'circle', cx: 404, cy: 426, r: 88, start: 1.82, dur: 0.45, label: '🥘 ૪. બે સ્વાદિષ્ટ શાક • Adding Gujarati Sabzis...' },
    // 5. Jeera Rice & Salad
    { type: 'circle', cx: 468, cy: 594, r: 102, start: 2.15, dur: 0.45, label: '🍚 ૫. જીરા ભાત અને સલાડ • Adding Rice & Salad...' },
    { type: 'circle', cx: 258, cy: 650, r: 90, start: 2.30, dur: 0.45, label: '🍚 ૫. જીરા ભાત અને સલાડ • Adding Rice & Salad...' },
    // 6. Saffron Shrikhand & Chaas
    { type: 'circle', cx: 596, cy: 224, r: 88, start: 2.62, dur: 0.45, label: '🥛 ૬. કેસર શ્રીખંડ અને છાશ • Shrikhand & Chaas...' },
    { type: 'circle', cx: 786, cy: 474, r: 88, start: 2.78, dur: 0.44, label: '🥛 ૬. કેસર શ્રીખંડ અને છાશ • Shrikhand & Chaas...' },
    { type: 'circle', cx: 752, cy: 632, r: 88, start: 2.92, dur: 0.44, label: '🥛 ૬. કેસર શ્રીખંડ અને છાશ • Shrikhand & Chaas...' },
    // 7. Ghee Rotis & Roasted Papad
    { type: 'sprite', img: thaliImgRoti, x: 450, y: 300, w: 275, h: 340, start: 3.15, dur: 0.50, label: '🫓 ૭. ગરમાગરમ રોટલી અને પાપડ • Rotis & Papad...' },
    { type: 'sprite', img: thaliImgPapad, x: 550, y: 600, w: 255, h: 255, start: 3.38, dur: 0.48, label: '🫓 ૭. ગરમાગરમ રોટલી અને પાપડ • Rotis & Papad...' }
  ];

  const THALI_BUILD_END = 4.05;
  const THALI_CYCLE_DUR = 6.5; // ~4s preparation + 2.5s full thali showcase
  let thaliRunning = false;
  let thaliStartTs = null;

  function easeOutBack(t) {
    const c1 = 1.70158;
    const c3 = c1 + 1;
    return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2);
  }

  function renderThaliFrame(ts) {
    if (!thaliCanvas) return;
    const ctx = thaliCanvas.getContext('2d');
    if (!ctx) return;

    if (!thaliStartTs) thaliStartTs = ts;
    const elapsed = ((ts - thaliStartTs) / 1000) % THALI_CYCLE_DUR;
    const cw = thaliCanvas.width;
    const ch = thaliCanvas.height;
    const scale = cw / 1024;

    ctx.clearRect(0, 0, cw, ch);

    // Base empty brass platter
    if (thaliImgEmpty.complete && thaliImgEmpty.naturalWidth) {
      ctx.drawImage(thaliImgEmpty, 0, 0, cw, ch);
    }

    let currentLabel = '🍽️ તૈયાર થઈ રહી છે થાળી... • Preparing Your Thali...';

    // Draw each food item falling down from above into its spot
    if (thaliImgFull.complete && thaliImgFull.naturalWidth) {
      thaliDrops.forEach(function (item) {
        if (elapsed < item.start) return;
        const p = Math.min(1, (elapsed - item.start) / item.dur);
        const eased = p >= 1 ? 1 : easeOutBack(p);
        const dropY = (1 - eased) * -230;
        const itemScale = 1 + (1 - p) * 0.24;
        const alpha = Math.min(1, p * 2.4);

        if (elapsed >= item.start && elapsed < THALI_BUILD_END) {
          currentLabel = item.label;
        }

        ctx.save();
        ctx.globalAlpha = alpha;

        if (item.type === 'circle') {
          const dx = item.cx * scale;
          const dy = item.cy * scale + dropY;
          const dr = item.r * scale * itemScale;

          // Landing shadow on the brass platter while falling
          if (p < 1) {
            ctx.save();
            ctx.globalAlpha = 0.28 * p;
            ctx.fillStyle = '#2a1808';
            ctx.beginPath();
            ctx.arc(item.cx * scale, item.cy * scale + 10, item.r * scale * (0.7 + 0.3 * p), 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
          }

          ctx.beginPath();
          ctx.arc(dx, dy, dr, 0, Math.PI * 2);
          ctx.closePath();
          ctx.clip();

          ctx.drawImage(
            thaliImgFull,
            item.cx - item.r, item.cy - item.r, item.r * 2, item.r * 2,
            dx - dr, dy - dr, dr * 2, dr * 2
          );
        } else if (item.type === 'sprite' && item.img.complete && item.img.naturalWidth) {
          const sw = item.w * scale * itemScale;
          const sh = item.h * scale * itemScale;
          const sx = (item.x + item.w / 2) * scale - sw / 2;
          const sy = (item.y + item.h / 2) * scale - sh / 2 + dropY;
          ctx.drawImage(item.img, sx, sy, sw, sh);
        }

        ctx.restore();
      });
    }

    // Smooth final crossfade into crisp complete Gujarati Thali (~3.85s -> 4.25s)
    if (elapsed >= 3.85 && thaliImgFull.complete && thaliImgFull.naturalWidth) {
      const blend = Math.min(1, (elapsed - 3.85) / 0.4);
      ctx.save();
      ctx.globalAlpha = blend;
      ctx.drawImage(thaliImgFull, 0, 0, cw, ch);
      ctx.restore();
      currentLabel = '✨ સંપૂર્ણ ગુજરાતી થાળી તૈયાર છે! • Click to Replay';
    }

    if (thaliStepLabel && thaliStepLabel.textContent !== currentLabel) {
      thaliStepLabel.textContent = currentLabel;
    }

    if (thaliRunning) {
      requestAnimationFrame(renderThaliFrame);
    }
  }

  function startThaliAnimation() {
    if (!thaliCanvas || thaliRunning) return;
    thaliRunning = true;
    thaliStartTs = null;
    requestAnimationFrame(renderThaliFrame);
  }

  if (thaliRing) {
    thaliRing.addEventListener('click', function () {
      thaliStartTs = performance.now();
      if (!thaliRunning) startThaliAnimation();
    });
  }

  // --------------------------------------------------------------------------
  // Helpers
  // --------------------------------------------------------------------------
  function submitJson(url, payload, feedbackEl, onSuccess, onFinally) {
    if (document.body.getAttribute('data-static-demo') === 'true') {
      const isBooking = url.indexOf('book_table') !== -1;
      const refCode = 'SRV-' + Math.random().toString(36).substring(2, 8).toUpperCase();
      const demoMsg = isBooking
        ? 'Your table booking request has been received! Reference: <strong>' + refCode + '</strong><br>તમારું ટેબલ બુકિંગ સફળતાપૂર્વક નોંધાયું છે!'
        : 'Thank you! Your message has been sent to Hotel Shree Ram Village.<br>આભાર! તમારો મેસેજ અમને મળી ગયો છે.';
      showFeedback(feedbackEl, true, demoMsg);
      if (typeof onSuccess === 'function') onSuccess({ success: true, booking_code: refCode });
      if (typeof onFinally === 'function') onFinally();
      return;
    }

    fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          const msg = data.message_gu ? (data.message + '<br>' + data.message_gu) : data.message;
          showFeedback(feedbackEl, true, msg);
          if (typeof onSuccess === 'function') onSuccess(data);
        } else {
          showFeedback(feedbackEl, false, data.message || 'Something went wrong.');
        }
      })
      .catch(function () {
        showFeedback(feedbackEl, false, 'Unable to reach PHP server. Make sure Apache & MySQL are running in XAMPP.');
      })
      .finally(function () {
        if (typeof onFinally === 'function') onFinally();
      });
  }

  function showFeedback(el, isSuccess, htmlMessage) {
    if (!el) return;
    el.className = 'form-feedback show ' + (isSuccess ? 'success' : 'error');
    el.innerHTML = htmlMessage;
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
})();
