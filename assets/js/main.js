// Life Changers Ind — Shared JS
(function() {
  'use strict';

  // ── Clean URL in browser address bar (remove .html and .php extensions) ──
  try {
    var loc = window.location;
    var pathname = loc.pathname;
    if (/\.(html|php)$/i.test(pathname)) {
      var cleanPath = pathname.replace(/\.(html|php)$/i, '');
      if (cleanPath.endsWith('/index')) {
        cleanPath = cleanPath.slice(0, -6) || '/';
      }
      var cleanUrl = cleanPath + loc.search + loc.hash;
      window.history.replaceState(null, '', cleanUrl);
    }
  } catch (err) {}

  var pageLoader = document.createElement('div');
  pageLoader.className = 'page-loader';
  pageLoader.setAttribute('role', 'status');
  pageLoader.setAttribute('aria-label', 'Loading page');
  pageLoader.innerHTML = '<div class="page-loader-mark"><span class="page-loader-ring" aria-hidden="true"></span><img class="page-loader-logo" src="assets/logo/image-mark-transparent.png" alt="Life Changers Ind"></div>';
  document.body.insertBefore(pageLoader, document.body.firstChild);

  var pageLoaderHidden = false;
  function hidePageLoader() {
    if (pageLoaderHidden) return;
    pageLoaderHidden = true;
    pageLoader.classList.add('is-hidden');
    window.setTimeout(function() { pageLoader.remove(); }, 400);
  }
  // Do not keep the page covered while a slow or unavailable third-party
  // image, font, or script is still delaying the browser's window.load event.
  window.setTimeout(hidePageLoader, 1500);
  if (document.readyState === 'complete') {
    window.setTimeout(hidePageLoader, 180);
  } else {
    window.addEventListener('load', function() {
      window.setTimeout(hidePageLoader, 180);
    }, { once: true });
  }

  if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
  }
  window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

  // ── Scroll Progress Bar ──────────────────────────────────────────────────
  var progressBar = document.getElementById('scrollProgressBar');
  function updateProgress() {
    if (!progressBar) return;
    var scrollTop = window.scrollY || document.documentElement.scrollTop;
    var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    progressBar.style.width = pct + '%';
  }
  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();

  // ── Navbar scroll effect ─────────────────────────────────────────────────
  var nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 50) { nav.classList.add('scrolled'); }
      else { nav.classList.remove('scrolled'); }
    }, { passive: true });
  }

  // ── Back to top ──────────────────────────────────────────────────────────
  var btt = document.getElementById('backToTop');
  if (btt && !document.querySelector('link[href*="guided-chatbot.css"]')) {
    btt.innerHTML = '<i class="fas fa-robot" aria-hidden="true"></i>';
    btt.title = 'Chat with LC AI Assistant';
    btt.setAttribute('aria-label', 'Open LC AI Assistant');
    btt.setAttribute('aria-expanded', 'false');
    var chatPanel = document.createElement('section');
    chatPanel.className = 'lc-ai-chat-panel';
    chatPanel.setAttribute('aria-label', 'LC AI Assistant');
    chatPanel.innerHTML = '<div class="lc-ai-chat-head"><div><strong>LC AI Assistant</strong><small>Online · Ready to help</small></div><button type="button" class="lc-ai-chat-close" aria-label="Close chat"><i class="fas fa-xmark"></i></button></div><div class="lc-ai-chat-messages"><div class="lc-ai-chat-message">Hi! I’m the Life Changers Ind assistant. Ask me about our services, projects, or how to get started.</div></div><form class="lc-ai-chat-form"><input type="text" placeholder="Type your message..." autocomplete="off" aria-label="Chat message"><button type="submit" aria-label="Send message"><i class="fas fa-paper-plane"></i></button></form>';
    document.body.appendChild(chatPanel);
    var chatMessages = chatPanel.querySelector('.lc-ai-chat-messages');
    var chatInput = chatPanel.querySelector('input');
    function setChatOpen(open) { chatPanel.classList.toggle('open', open); btt.setAttribute('aria-expanded', open); if (open) chatInput.focus(); }
    function addChatMessage(text, user) {
      var message = document.createElement('div');
      message.className = 'lc-ai-chat-message' + (user ? ' user' : '');
      if (user) {
        message.textContent = text;
      } else {
        message.innerHTML = text;
      }
      chatMessages.appendChild(message);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    function getChatReply(text) {
      var val = text.toLowerCase().trim();

      // 1. Website / Web Development
      if (val.includes('website') || val.includes('web dev') || val.includes('web development') || val.includes('web design') || (val.includes('web') && !val.includes('web app'))) {
        return '<strong>🌐 Website Types We Build (21+ Categories):</strong><br><br>' +
          '<strong>• Business & Corporate:</strong> Blogs, Corporate Websites, Portfolio Websites, Personal Websites<br>' +
          '<strong>• Commerce & Portals:</strong> E-Commerce Stores, Custom Multi-Login Portals, Directory & Contact Portals<br>' +
          '<strong>• Media & Content:</strong> News & Magazine, Entertainment, Travel & Tourism<br>' +
          '<strong>• Community & Learning:</strong> Educational Websites, Community Forums, Non-Profit / NGO Websites<br>' +
          '<strong>• Management & Systems:</strong> SaaS Websites, Real Estate, Financial Websites, Health & Wellness, Landing Pages, Multilingual Websites<br><br>' +
          '<a href="web-development.html">Explore all 21+ Website Types →</a>';
      }

      // 2. Mobile App / App Development
      if (val.includes('mobile app') || val.includes('app dev') || val.includes('application') || val.includes('android') || val.includes('ios') || val.includes('flutter') || val.includes('app') || val.includes('mobile')) {
        return '<strong>📱 Application Architectures We Engineer (10 Types):</strong><br><br>' +
          '<strong>• Mobile & Web:</strong> Native & Cross-Platform Mobile Apps (Android/iOS), Browser Cloud Web Apps<br>' +
          '<strong>• Business & Management:</strong> Enterprise Apps (Workflow Automation), Management Apps (Task Tracking & Reports)<br>' +
          '<strong>• Consumer & Tech:</strong> E-Commerce Store Apps, Real-Time GPS Tracking Apps, Music Streaming Apps, Gaming Apps, Social Media Apps, Utility & Tool Apps<br><br>' +
          '<a href="app-development.html">Explore 10+ App Architectures →</a>';
      }

      // 3. Software Development / Billing / ERP
      if (val.includes('software') || val.includes('billing') || val.includes('pos') || val.includes('erp') || val.includes('system') || val.includes('invoice') || val.includes('inventory')) {
        return '<strong>💻 Software & ERP Solutions We Engineer:</strong><br><br>' +
          '<strong>• Business Solutions:</strong> Custom Applications, Enterprise Solutions, Automation Tools, Scalable Architecture<br>' +
          '<strong>• Smart Billing Types:</strong> General Accounting & Invoicing, Retail Point-of-Sale (POS), Legal Billing & Trust Accounting<br>' +
          '<strong>• Complete ERP Ecosystem:</strong> Cloud ERP, On-Premises ERP, Hybrid ERP, Industry-Specific ERP (Hospitals, Manufacturing, Food chains)<br><br>' +
          '<a href="software-development.html">Explore Software & ERP Solutions →</a>';
      }

      // 4. Digital Marketing / SEO
      if (val.includes('marketing') || val.includes('seo') || val.includes('social media') || val.includes('ads') || val.includes('campaign') || val.includes('growth') || val.includes('facebook') || val.includes('instagram')) {
        return '<strong>📈 Digital Marketing Core Pillars:</strong><br><br>' +
          '<strong>1. Social Media Management:</strong> Content strategy & accounts across Facebook, Instagram, Snapchat, TikTok & YouTube<br>' +
          '<strong>2. Paid Campaigns & Promotions:</strong> High-ROI targeted Google Ads (PPC), Meta Ads (FB/IG), LinkedIn Ads & Retargeting<br>' +
          '<strong>3. Content Strategy & Creation:</strong> High-converting visuals, reels & copy<br>' +
          '<strong>4. SEO & Organic Growth:</strong> Technical SEO & search ranking growth<br><br>' +
          '<a href="digital-marketing.html">Explore Digital Marketing Services →</a>';
      }

      // 5. Graphics Design
      if (val.includes('graphic') || val.includes('design') || val.includes('logo') || val.includes('banner') || val.includes('poster') || val.includes('brochure') || val.includes('video') || val.includes('creative')) {
        return '<strong>🎨 Creative Graphics Design Services:</strong><br><br>' +
          '<strong>• Logos:</strong> Brand Trademarks with Vector Source Files<br>' +
          '<strong>• Posters & Banners:</strong> Event Posters, Display Banners & Social Creatives<br>' +
          '<strong>• Print & Corporate:</strong> Brochures, Catalogs & Business Stationery<br>' +
          '<strong>• Video & AI Media:</strong> 4K Video Editing, Reels, Motion Graphics & AI Photos<br>' +
          '<strong>• Unique Requests:</strong> Bespoke custom creative design work<br><br>' +
          '<a href="graphics-design.html">Explore Graphics Design Services →</a>';
      }

      // 6. AI Solutions
      if (val.includes('ai') || val.includes('artificial intelligence') || val.includes('bot') || val.includes('chatbot') || val.includes('telecalling') || val.includes('automation')) {
        return '<strong>🤖 Autonomous AI Solutions:</strong><br><br>' +
          '<strong>1. AI Chatbots:</strong> 24/7 intelligent customer support, multi-platform integration, personalized responses & automated lead capture<br>' +
          '<strong>2. AI Messaging & Telecalling:</strong> Scalable automated voice calling, multi-channel SMS/WhatsApp outreach & real-time analytics<br><br>' +
          '<a href="ai-solutions.html">Explore AI Solutions →</a>';
      }

      // 7. Products & Platforms
      if (val.includes('product') || val.includes('platform') || val.includes('portfolio') || val.includes('project') || val.includes('academy') || val.includes('resume') || val.includes('asvpay') || val.includes('juicy')) {
        return '<strong>🚀 Our Featured Digital Platforms:</strong><br><br>' +
          '<strong>• LC Academy:</strong> Interactive learning platform with AI assistance<br>' +
          '<strong>• Create Free Resume:</strong> AI-powered ATS resume builder<br>' +
          '<strong>• Smart Billing Software (ASV Pay):</strong> Invoices, GST & transactions<br>' +
          '<strong>• WhatsApp Bulk Sender:</strong> Scalable messaging engine<br>' +
          '<strong>• Juicy Messaging:</strong> Instant chat, voice & video calling<br><br>' +
          '<a href="products.html">Explore Products →</a> | <a href="portfolio.html">Explore Portfolio →</a>';
      }

      // 8. Careers & Internship
      if (val.includes('career') || val.includes('job') || val.includes('hiring') || val.includes('intern') || val.includes('student') || val.includes('training')) {
        return '<strong>🎓 Careers & Internship at Life Changers Ind:</strong><br><br>' +
          '<strong>• Career Opportunities:</strong> Full-stack development, design & marketing roles<br>' +
          '<strong>• Student Internship:</strong> Real-time project training, live code mentorship & recognized certifications<br><br>' +
          '<a href="careers.html">View Careers →</a> | <a href="internship.html">Apply for Internship →</a>';
      }

      // 9. Contact / Pricing / Quote
      if (val.includes('contact') || val.includes('price') || val.includes('cost') || val.includes('quote') || val.includes('phone') || val.includes('number') || val.includes('call') || val.includes('whatsapp') || val.includes('address') || val.includes('location')) {
        return '<strong>📞 Connect With Life Changers Ind:</strong><br><br>' +
          '<strong>• Phone:</strong> <a href="tel:+919486042369">+91 94860 42369</a> / <a href="tel:+919943042369">+91 99430 42369</a><br>' +
          '<strong>• WhatsApp:</strong> <a href="https://wa.me/919486042369" target="_blank">Chat with us on WhatsApp</a><br>' +
          '<strong>• Email:</strong> <a href="mailto:info@lifechangersind.com">info@lifechangersind.com</a><br>' +
          '<strong>• Address:</strong> 5/106A, JJ Nagar, Reddiarpatti, Tirunelveli, TN 627007<br><br>' +
          '<a href="contact.html">Open Contact Page for Quote →</a>';
      }

      // 10. Greetings
      if (val === 'hi' || val === 'hello' || val === 'hey' || val === 'vanakkam' || val.startsWith('hi ') || val.startsWith('hello ')) {
        return '👋 <strong>Hello! Welcome to Life Changers Ind!</strong><br><br>' +
          'Ask me about any service to see all its types & headings:<br>' +
          '• <strong>"website"</strong> (21+ website types)<br>' +
          '• <strong>"mobile app"</strong> (10+ app architectures)<br>' +
          '• <strong>"software"</strong> (smart billing & ERP)<br>' +
          '• <strong>"digital marketing"</strong> (SEO, ads, social media)<br>' +
          '• <strong>"graphics design"</strong> (logos, video, branding)<br>' +
          '• <strong>"ai solutions"</strong> (chatbots & telecalling)';
      }

      // 11. General Services Overview
      if (val.includes('service') || val.includes('offer') || val.includes('help') || val.includes('what do you do')) {
        return '<strong>✨ Life Changers Ind Core Services:</strong><br><br>' +
          '• <strong>🌐 Web Development</strong> (21+ Website Types)<br>' +
          '• <strong>📱 App Development</strong> (10+ App Architectures)<br>' +
          '• <strong>💻 Software Development</strong> (Billing, ERP & Systems)<br>' +
          '• <strong>📈 Digital Marketing</strong> (SEO, Paid Ads & Social)<br>' +
          '• <strong>🎨 Graphics Design</strong> (Logos, Posters & Video)<br>' +
          '• <strong>🤖 AI Solutions</strong> (Chatbots & Telecalling)<br><br>' +
          '<em>Type any service name (e.g. <strong>"website"</strong> or <strong>"mobile app"</strong>) for full details and headings!</em>';
      }

      // Default Fallback
      return 'Thanks for reaching out! You can ask me about:<br>' +
        '• <strong>"website"</strong> — See 21+ website types we build<br>' +
        '• <strong>"mobile app"</strong> — See 10+ app types & architectures<br>' +
        '• <strong>"software"</strong> — Smart Billing, POS & ERP solutions<br>' +
        '• <strong>"marketing"</strong> — SEO, social media & PPC campaigns<br>' +
        '• <strong>"graphics"</strong> — Logos, posters & video editing<br>' +
        '• <strong>"ai solutions"</strong> — Autonomous bots & telecalling<br>' +
        '• <strong>"contact"</strong> — Get a quote or call our team';
    }
    window.getLCChatReply = getChatReply;
    btt.classList.add('visible');
    btt.addEventListener('click', function(event) {
      event.preventDefault();
      event.stopImmediatePropagation();
      setChatOpen(!chatPanel.classList.contains('open'));
    });
    chatPanel.querySelector('.lc-ai-chat-close').addEventListener('click', function() { setChatOpen(false); });
    chatPanel.querySelector('form').addEventListener('submit', function(event) { event.preventDefault(); var text = chatInput.value.trim(); if (!text) return; addChatMessage(text, true); chatInput.value = ''; window.setTimeout(function() { addChatMessage(getChatReply(text), false); }, 350); });
  }

  // ── Animate on scroll (IntersectionObserver) ─────────────────────────────
  var animEls = document.querySelectorAll('.animate-on-scroll');
  if (animEls.length && 'IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('animated');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    animEls.forEach(function(el) { observer.observe(el); });
  } else {
    animEls.forEach(function(el) { el.classList.add('animated'); });
  }

  // ── Full-page section and card reveal ────────────────────────────────────
  var revealSelector = 'section, .page-hero, .hero-section, main > div, .row > [class*="col-"]';
  var revealEls = Array.prototype.filter.call(document.querySelectorAll(revealSelector), function(el) {
    return !el.closest('nav, .modal, .carousel, .header-carousel, .flip-inner, .footer');
  });
  var footer = document.querySelector('.footer');
  if (footer) revealEls.push(footer);
  revealEls.forEach(function(el) {
    el.classList.add('scroll-reveal');
  });

  if (revealEls.length && 'IntersectionObserver' in window) {
    var revealObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(function(el, index) {
      el.style.setProperty('--reveal-delay', (index % 6) * 55 + 'ms');
      revealObserver.observe(el);
    });
  } else {
    revealEls.forEach(function(el) { el.classList.add('is-visible'); });
  }

  // ── Active nav link ──────────────────────────────────────────────────────
  var navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  var rawPage = window.location.pathname.split('/').pop() || 'index.html';
  var pageBase = rawPage.replace(/\.(html|php)$/i, '');
  if (!pageBase) pageBase = 'index';
  navLinks.forEach(function(link) {
    link.classList.remove('active');
    var href = (link.getAttribute('href') || '').split('/').pop() || '';
    var hrefBase = href.replace(/\.(html|php)$/i, '');
    if (hrefBase === pageBase || (pageBase === 'index' && (hrefBase === 'index' || hrefBase === ''))) {
      link.classList.add('active');
    }
  });

  // ── Auto close mobile menu on nav click ──────────────────────────────────
  var navCollapse = document.getElementById('navMain');
  navLinks.forEach(function(link) {
    link.addEventListener('click', function() {
      if (window.innerWidth < 992 && navCollapse && navCollapse.classList.contains('show')) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
          var inst = bootstrap.Collapse.getInstance(navCollapse) || new bootstrap.Collapse(navCollapse);
          inst.hide();
        }
      }
    });
  });

  // ── 3D Flip Cards Mobile Tap Toggle ──────────────────────────────────────
  var flipCards = document.querySelectorAll('.flip-outer');
  flipCards.forEach(function(card) {
    card.addEventListener('click', function(e) {
      if (!e.target.closest('.flip-btn')) {
        card.classList.toggle('flipped');
      }
    });
  });

  // ── Global Animated Counter for All Website Statistics ─────────────────
  function initCounters() {
    var selector = '[data-counter], .hero-stat-num, .range-stat-value, .counter-num, .about-exp-badge .num, .about-stat-card .num';
    var elements = document.querySelectorAll(selector);
    if (!elements.length) return;

    var validCounters = [];

    elements.forEach(function(el) {
      if (el.hasAttribute('data-counter')) {
        validCounters.push(el);
        return;
      }

      var rawText = el.textContent.trim();
      var match = rawText.match(/^(\d+)(.*)$/);
      if (match) {
        var num = parseInt(match[1], 10);
        var sfx = match[2] || '';
        el.setAttribute('data-counter', num);
        el.setAttribute('data-suffix', sfx);
        el.textContent = '0' + sfx;
        validCounters.push(el);
      }
    });

    if (!validCounters.length) return;

    function animateCount(el) {
      if (el.getAttribute('data-counted') === 'true') return;
      el.setAttribute('data-counted', 'true');

      var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
      var suffix = el.getAttribute('data-suffix') || '';
      var duration = 1800; // 1.8s
      var startTime = null;

      function step(now) {
        if (!startTime) startTime = now;
        var elapsed = now - startTime;
        var progress = Math.min(elapsed / duration, 1);
        // easeOutCubic
        var ease = 1 - Math.pow(1 - progress, 3);
        var current = Math.floor(ease * target);
        el.textContent = current + suffix;

        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          el.textContent = target + suffix;
        }
      }

      window.requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
      var counterObserver = new IntersectionObserver(function(entries, observer) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });

      validCounters.forEach(function(c) {
        counterObserver.observe(c);
      });
    } else {
      validCounters.forEach(function(c) {
        animateCount(c);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCounters);
  } else {
    initCounters();
  }

  // ── ClickSpark Micro-Interaction (ReactBits) ──────────────────────────────
  function initClickSpark() {
    var canvas = document.createElement('canvas');
    canvas.className = 'click-spark-canvas';
    canvas.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:999999;';
    document.body.appendChild(canvas);
    var ctx = canvas.getContext('2d');

    function resize() {
      var dpr = window.devicePixelRatio || 1;
      canvas.width = window.innerWidth * dpr;
      canvas.height = window.innerHeight * dpr;
      ctx.scale(dpr, dpr);
    }
    resize();
    window.addEventListener('resize', resize);

    var sparks = [];
    var animId = null;
    var sparkCount = 8;
    var sparkColor = '#ffffff';
    var sparkSize = 10;
    var sparkRadius = 15;
    var duration = 400;

    window.addEventListener('pointerdown', function(e) {
      var now = performance.now();
      var angleStep = (2 * Math.PI) / sparkCount;
      for (var i = 0; i < sparkCount; i++) {
        sparks.push({
          x: e.clientX,
          y: e.clientY,
          angle: i * angleStep,
          startTime: now
        });
      }
      if (!animId) {
        animId = requestAnimationFrame(drawSparks);
      }
    });

    function drawSparks(timestamp) {
      var dpr = window.devicePixelRatio || 1;
      ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);

      sparks = sparks.filter(function(spark) {
        var elapsed = timestamp - spark.startTime;
        if (elapsed >= duration) return false;

        var progress = elapsed / duration;
        var ease = 1 - Math.pow(1 - progress, 3);
        var currentDist = ease * sparkRadius;
        var currentLen = sparkSize * (1 - progress);
        var opacity = 1 - progress;

        var x1 = spark.x + Math.cos(spark.angle) * currentDist;
        var y1 = spark.y + Math.sin(spark.angle) * currentDist;
        var x2 = spark.x + Math.cos(spark.angle) * (currentDist + currentLen);
        var y2 = spark.y + Math.sin(spark.angle) * (currentDist + currentLen);

        ctx.save();
        ctx.globalAlpha = opacity;
        ctx.strokeStyle = sparkColor;
        ctx.lineWidth = 2.4;
        ctx.lineCap = 'round';
        // Soft vibrant halo so white sparks shine brilliantly on all backgrounds
        ctx.shadowColor = 'rgba(255, 80, 98, 0.75)';
        ctx.shadowBlur = 5;

        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.stroke();
        ctx.restore();

        return true;
      });

      if (sparks.length > 0) {
        animId = requestAnimationFrame(drawSparks);
      } else {
        animId = null;
      }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initClickSpark);
  } else {
    initClickSpark();
  }

  // ── Custom Cursor (ReactBits ⊙ Dot + Outer Ring with Native Cursor Preserved) ──
  function initCustomCursor() {
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) return;
    if (window.__lcCustomCursorInitialized) return;
    window.__lcCustomCursorInitialized = true;
    document.querySelectorAll('.custom-cursor-dot, .custom-cursor-ring').forEach(function(el) {
      el.remove();
    });

    // Inner solid dot
    var dot = document.createElement('div');
    dot.className = 'custom-cursor-dot';
    dot.style.cssText = 'position:fixed;top:0;left:0;width:6px;height:6px;background:#FF5062;border-radius:50%;pointer-events:none;z-index:10000001;opacity:0;box-shadow:0 0 5px rgba(255,80,98,0.6);transform:translate(-50%,-50%);transition:opacity 0.25s ease;';
    dot.style.display = 'none';

    // Outer circle ring (styled as in user image)
    var ring = document.createElement('div');
    ring.className = 'custom-cursor-ring';
    ring.style.cssText = 'position:fixed;top:0;left:0;width:40px;height:40px;border:0;border-radius:0;display:flex;align-items:center;justify-content:center;color:#0C102A;font:800 11px/1 Arial,sans-serif;letter-spacing:-0.4px;pointer-events:none;z-index:10000000;opacity:0;background-color:rgba(255,255,255,0.9);background-image:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 48 48\'%3E%3Cpolygon points=\'24,2 45,13 45,35 24,46 3,35 3,13\' fill=\'none\' stroke=\'%23ff5062\' stroke-width=\'2\'/%3E%3C/svg%3E");background-size:100% 100%;background-repeat:no-repeat;clip-path:polygon(50% 0,94% 25%,94% 75%,50% 100%,6% 75%,6% 25%);box-shadow:0 0 10px rgba(255,80,98,0.35);transform:translate(-50%,-50%);transition:opacity 0.25s ease,width 0.25s cubic-bezier(0.2,0.8,0.2,1),height 0.25s cubic-bezier(0.2,0.8,0.2,1),background-color 0.25s ease,border-color 0.25s ease;';
    ring.innerHTML = '<span style="display:flex;align-items:center;font:900 14px/1 \'Plus Jakarta Sans\',Arial,sans-serif;letter-spacing:-1.5px;text-shadow:0 1px 2px rgba(12,16,42,0.12)"><span style="color:#0C102A">L</span><span style="color:#FF5062">C</span></span><span style="position:absolute;bottom:8px;width:13px;height:2px;border-radius:2px;background:linear-gradient(90deg,#0C102A,#FF5062)"></span>';

    document.body.appendChild(dot);
    document.body.appendChild(ring);

    // Native cursor icon is preserved (NO cursor: none) so the user's cursor icon remains clearly visible!

    var posX = -100, posY = -100;
    var ringX = -100, ringY = -100;
    var isVisible = false;
    var isHovered = false;
    var isClicked = false;
    var hoverTargets = 'a, button, input, textarea, select, [role="button"], .btn, .nav-link, .service-media-card, .client-logo-card, .spiral-card, .flip-outer, [data-cursor-hover]';

    window.addEventListener('mousemove', function(e) {
      if (!isVisible) {
        isVisible = true;
        dot.style.opacity = '1';
        ring.style.opacity = '1';
        ringX = e.clientX;
        ringY = e.clientY;
      }
      posX = e.clientX;
      posY = e.clientY;
    });

    document.addEventListener('mouseleave', function() {
      isVisible = false;
      dot.style.opacity = '0';
      ring.style.opacity = '0';
    });

    document.addEventListener('mouseenter', function() {
      isVisible = true;
      dot.style.opacity = '1';
      ring.style.opacity = '1';
    });

    window.addEventListener('mousedown', function() {
      isClicked = true;
      updateCursor();
    });

    window.addEventListener('mouseup', function() {
      isClicked = false;
      updateCursor();
    });

    document.addEventListener('mouseover', function(e) {
      if (e.target.closest(hoverTargets)) {
        isHovered = true;
        updateCursor();
      }
    });

    document.addEventListener('mouseout', function(e) {
      if (e.target.closest(hoverTargets)) {
        isHovered = false;
        updateCursor();
      }
    });

    function updateCursor() {
      ring.classList.toggle('is-hovered', isHovered);
      if (isClicked) {
        ring.style.width = '34px';
        ring.style.height = '34px';
        ring.style.backgroundColor = 'rgba(255, 80, 98, 0.3)';
        ring.style.boxShadow = '0 0 15px rgba(255, 80, 98, 0.6)';
      } else if (isHovered) {
        ring.style.width = '52px';
        ring.style.height = '52px';
        ring.style.backgroundColor = 'rgba(255, 255, 255, 0.15)';
        ring.style.boxShadow = '0 0 15px rgba(0, 196, 255, 0.5)';
      } else {
        ring.style.width = '40px';
        ring.style.height = '40px';
        ring.style.backgroundColor = 'rgba(255,255,255,0.9)';
        ring.style.boxShadow = '0 0 10px rgba(0, 196, 255, 0.35)';
      }
    }

    function render() {
      ringX += (posX - ringX) * 0.18;
      ringY += (posY - ringY) * 0.18;

      dot.style.transform = 'translate3d(' + posX + 'px, ' + posY + 'px, 0) translate(-50%, -50%) ' + (isClicked ? 'scale(1.3)' : (isHovered ? 'scale(0.5)' : 'scale(1)'));
      ring.style.transform = 'translate3d(' + ringX + 'px, ' + ringY + 'px, 0) translate(-50%, -50%)';

      requestAnimationFrame(render);
    }
    requestAnimationFrame(render);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCustomCursor);
  } else {
    initCustomCursor();
  }
})();
