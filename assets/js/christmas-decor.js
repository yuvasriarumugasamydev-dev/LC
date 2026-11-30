(function () {
  'use strict';

  const stickers = [
    'festive-01.png', 'festive-02.png', 'festive-03.png', 'festive-04.png',
    'festive-05.png', 'festive-06.png', 'festive-07.png', 'festive-08.png',
    'festive-09.png', 'festive-10.png', 'festive-11.png', 'festive-12.png',
    'festive-13.png', 'festive-14.png', 'festive-15.png', 'festive-16.png',
    'festive-17.png', 'festive-18.png', 'glossy-01.png', 'glossy-02.png',
    'glossy-03.png', 'glossy-04.png', 'glossy-05.png', 'glossy-06.png',
    'glossy-07.png', 'glossy-08.png', 'glossy-09.png', 'glossy-10.png',
    'glossy-11.png', 'glossy-12.png', 'glossy-13.png', 'glossy-14.png',
    'glossy-15.png', 'glossy-16.png'
  ];
  const ornamentStickers = [
    'festive-06.png', 'festive-07.png', 'festive-13.png', 'festive-14.png',
    'festive-16.png', 'festive-17.png', 'glossy-05.png', 'glossy-08.png',
    'glossy-15.png', 'glossy-16.png'
  ];

  const pages = [
    'about.html', 'ai-solutions.html', 'app-development.html', 'appoinment.html',
    'appointment.html', 'careers.html', 'contact.html', 'digital-marketing.html',
    'gradient-examples.html', 'graphics-design.html', 'image-overlay-demo.html',
    'index.html', 'internship.html', 'job-apply.html',
    'portfolio-backup.html', 'portfolio-full.html', 'portfolio-new.html',
    'portfolio-v2.html', 'portfolio.html', 'products.html', 'services.html',
    'showcase-v2.html', 'showcase.html', 'software-development.html', 'team.html',
    'web-development.html'
  ];

  const pageName = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
  const pageIndex = Math.max(0, pages.indexOf(pageName));

  // Keep Santa and his gift trail fixed at the bottom of every public page.
  const deliveryWalk = document.createElement('div');
  deliveryWalk.className = 'christmas-delivery-walk';
  deliveryWalk.setAttribute('aria-hidden', 'true');
  deliveryWalk.innerHTML = `
    <span class="christmas-delivery-gift gift-one"><img src="christmas/stickers/festive-04.png" alt=""></span>
    <span class="christmas-delivery-gift gift-two"><img src="christmas/stickers/glossy-04.png" alt=""></span>
    <span class="christmas-delivery-gift gift-three"><img src="christmas/stickers/festive-04.png" alt=""></span>
    <span class="christmas-walking-santa"><img src="christmas/Animated%20Santa%20Walking%20Cycle.gif" alt=""></span>`;

  // Match Santa's horizontal progress to the GIF's 9 frames at 180 ms each.
  const walkStops = [
    [0, 0], [0.03, 0], [0.19, 19], [0.23, 19], [0.47, 47],
    [0.51, 47], [0.75, 75], [0.79, 75], [0.96, 84], [1, 84]
  ];
  const walkFrames = 132;
  const walkKeyframes = [];
  for (let frame = 0; frame <= walkFrames; frame++) {
    const progress = frame / walkFrames;
    let offset = walkStops[walkStops.length - 1][1];
    for (let stop = 1; stop < walkStops.length; stop++) {
      const [endTime, endOffset] = walkStops[stop];
      if (progress <= endTime) {
        const [startTime, startOffset] = walkStops[stop - 1];
        const ratio = endTime === startTime ? 1 : (progress - startTime) / (endTime - startTime);
        offset = startOffset + (endOffset - startOffset) * ratio;
        break;
      }
    }
    const time = (progress * 100).toFixed(4);
    const opacity = progress >= 0.03 && progress < 0.97 ? 1 : 0;
    const left = frame === 0 ? 'var(--santa-start)' : `calc(${offset.toFixed(3)}% - var(--santa-width))`;
    walkKeyframes.push(`${time}% { left: ${left}; opacity: ${opacity}; animation-timing-function: steps(1, end); }`);
  }
  const walkStyle = document.createElement('style');
  walkStyle.textContent = `@keyframes christmas-santa-walk-stepwise { ${walkKeyframes.join(' ')} }`;
  document.head.appendChild(walkStyle);
  document.body.appendChild(deliveryWalk);

  const targets = Array.from(document.querySelectorAll('section, .modern-services-section')).filter(function (target) {
    if (target.closest('.lc-guided-chat, #mainNav, .modal, .admin-layout')) return false;
    if (target.parentElement && target.parentElement.closest('section')) return false;
    if (target.clientHeight < 240) return false;
    return Boolean(target.querySelector('.container, .container-fluid'));
  });

  targets.forEach(function (target, targetIndex) {
    target.classList.add('christmas-decor-target');
    const targetHeading = Array.from(target.querySelectorAll('h1, h2'))
      .map(function (heading) { return heading.textContent.toLowerCase().replace(/\s+/g, ' ').trim(); })
      .join(' ');
    const needsSnowflakeCorners = [
      'transforming businesses through technology',
      'why work with us',
      'leadership team',
      'meet our leadership',
      'choose your internship track',
      'reliable & high-quality service we provide',
      'key products'
    ].some(function (heading) { return targetHeading.includes(heading); });

    if (needsSnowflakeCorners) {
      const snowflakes = document.createElement('div');
      snowflakes.className = 'christmas-snowflake-corners';
      snowflakes.setAttribute('aria-hidden', 'true');
      snowflakes.innerHTML = '<span class="top-left"></span><span class="left-mid"></span><span class="right-mid"></span><span class="bottom-right"></span>';
      target.appendChild(snowflakes);
    }

    const isHero = target.matches('.hero-section, .page-hero, .gd-hero, .wd-hero, .ai-hero, .app-hero, .dm-hero, .sd-hero, .internship-page-hero, .careers-page-hero, .contact-page-hero, .products-page-hero, .portfolio-page-hero, .team-page-hero');
    [0, 1, 2, 3].forEach(function (slot) {
      const heroPositions = [['left', 'middle'], ['right', 'middle'], ['left', 'bottom'], ['right', 'bottom']];
      const sectionPositions = targetIndex % 2 === 0
        ? [['left', 'top'], ['right', 'middle'], ['left', 'bottom'], ['right', 'bottom']]
        : [['right', 'top'], ['left', 'middle'], ['right', 'bottom'], ['left', 'bottom']];
      const position = (isHero ? heroPositions : sectionPositions)[slot];
      const side = position[0];
      const vertical = position[1];
      const isOrnament = slot > 0;
      const anchor = document.createElement('span');
      anchor.className = 'christmas-site-sticker-anchor christmas-site-sticker-anchor--' + side + ' christmas-site-sticker-anchor--' + vertical + (isOrnament ? ' christmas-site-sticker-anchor--ornament' : '');

      const image = document.createElement('img');
      image.className = 'christmas-site-sticker';
      const stickerSet = isOrnament ? ornamentStickers : stickers;
      const stickerIndex = isOrnament
        ? (pageIndex * 3 + targetIndex * 2 + slot) % stickerSet.length
        : (pageIndex * 13 + targetIndex) % stickerSet.length;
      image.src = slot === 3
        ? 'christmas/LC_5_year_anniversary.png'
        : (isHero && slot === 0
          ? 'christmas/snowman.png'
          : 'christmas/stickers/' + stickerSet[stickerIndex]);
      image.alt = '';
      image.setAttribute('aria-hidden', 'true');
      image.decoding = 'async';
      image.style.setProperty('--sticker-delay', (-((pageIndex + targetIndex * 2 + slot) % 7) * 0.7) + 's');
      anchor.appendChild(image);
      target.appendChild(anchor);
    });
  });

  // Add a few extra festive accents to each product card on the products page.
  if (pageName === 'products.html') {
    document.querySelectorAll('.showcase-card').forEach(function (card, cardIndex) {
      card.classList.add('christmas-product-card');
      const sticker = document.createElement('img');
      sticker.className = 'christmas-product-sticker';
      const productStickers = ['festive-14.png', 'festive-06.png', 'festive-07.png', 'glossy-15.png', 'festive-02.png'];
      sticker.src = 'christmas/stickers/' + productStickers[cardIndex % productStickers.length];
      sticker.alt = '';
      sticker.setAttribute('aria-hidden', 'true');
      sticker.decoding = 'async';
      card.appendChild(sticker);
    });
  }

})();
