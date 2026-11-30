(() => {
  const isReloadShortcut = (event) => event.key === 'F5' ||
    ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'r');

  // Keep one player in the top document. Child pages can ask it to start on
  // the first user gesture, while internal pages load inside a persistent frame.
  if (window !== window.top) {
    const startHomeMusic = () => {
      try { window.top.startLcSiteMusic?.(); } catch (_) {}
    };
    window.addEventListener('pointerdown', startHomeMusic, { once: true });
    window.addEventListener('keydown', startHomeMusic, { once: true });
    window.addEventListener('keydown', (event) => {
      if (!isReloadShortcut(event)) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      try { window.top.reloadLcSitePage?.(); } catch (_) {}
    }, true);
    return;
  }

  const audio = new Audio('christmas/lnplusmusic-jingle-bells-445113.mp3');
  audio.autoplay = true;
  audio.preload = 'auto';
  audio.volume = 0.03;
  audio.loop = true;

  let playing = false;
  const start = () => {
    audio.play().then(() => { playing = true; }).catch(() => { playing = false; });
  };
  window.startLcSiteMusic = start;

  // Start as soon as the page opens. Chrome may reject audible autoplay until
  // the user has previously interacted with this origin or allowed it.
  start();
  document.addEventListener('pointerdown', () => { if (!playing) start(); }, { once: true, capture: true });
  document.addEventListener('keydown', () => { if (!playing) start(); }, { once: true, capture: true });

  let siteFrame = null;
  let firstFrameLoad = true;
  let restoringHistory = false;
  const pagePath = (url) => url.pathname + url.search + url.hash;
  window.reloadLcSitePage = () => {
    let currentUrl = location.href;
    if (siteFrame) {
      try { currentUrl = siteFrame.contentWindow.location.href; } catch (_) {}
    } else {
      createSiteFrame();
    }
    siteFrame.style.opacity = '0';
    siteFrame.src = currentUrl;
  };

  document.addEventListener('keydown', (event) => {
    if (!isReloadShortcut(event)) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    window.reloadLcSitePage();
  }, true);

  const syncAddressFromFrame = (replace) => {
    if (!siteFrame) return;
    try {
      const childUrl = new URL(siteFrame.contentWindow.location.href);
      if (childUrl.origin !== location.origin) return;
      const next = pagePath(childUrl);
      if (next === pagePath(new URL(location.href))) return;
      history[replace ? 'replaceState' : 'pushState']({ lcMusicShell: true }, '', next);
    } catch (_) {}
  };

  const createSiteFrame = () => {
    // The old page is now only the shell. Its cursor must not remain visible
    // beside the cursor belonging to the page loaded inside the frame.
    document.querySelectorAll('.custom-cursor-dot, .custom-cursor-ring').forEach((el) => el.remove());

    siteFrame = document.createElement('iframe');
    siteFrame.title = 'Life Changers Ind website';
    Object.assign(siteFrame.style, {
      position: 'fixed', inset: '0', width: '100vw', height: '100dvh',
      border: '0', zIndex: '99997', background: '#fff', opacity: '0',
      transition: 'opacity .15s ease'
    });
    siteFrame.addEventListener('load', () => {
      syncAddressFromFrame(firstFrameLoad || restoringHistory);
      firstFrameLoad = false;
      restoringHistory = false;
      siteFrame.style.opacity = '1';
      try {
        const childWindow = siteFrame.contentWindow;
        childWindow.addEventListener('hashchange', () => syncAddressFromFrame(false));
        childWindow.addEventListener('popstate', () => syncAddressFromFrame(false));
      } catch (_) {}
    });
    document.body.appendChild(siteFrame);
  };

  document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const anchor = event.target.closest?.('a[href]');
    if (!anchor || anchor.hasAttribute('download') || (anchor.target && anchor.target !== '_self')) return;

    let destination;
    try { destination = new URL(anchor.href, location.href); } catch (_) { return; }
    if (destination.origin !== location.origin) return;
    const path = destination.pathname;
    const isPage = /\.(html?|php)$/i.test(path) || !/\/[^/]+\.[^/]+$/.test(path);
    if (!isPage) return;
    if (destination.pathname === location.pathname && destination.search === location.search && destination.hash) return;
    if (pagePath(destination) === pagePath(new URL(location.href))) return;

    event.preventDefault();
    if (!siteFrame) createSiteFrame();
    history.pushState({ lcMusicShell: true }, '', pagePath(destination));
    siteFrame.style.opacity = '0';
    siteFrame.src = destination.href;
  }, true);

  window.addEventListener('popstate', () => {
    if (!siteFrame) return;
    restoringHistory = true;
    siteFrame.style.opacity = '0';
    siteFrame.src = location.href;
  });
})();
