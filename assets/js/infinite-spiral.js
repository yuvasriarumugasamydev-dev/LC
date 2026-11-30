/**
 * InfiniteSpiral - High Performance 3D Helix Carousel
 * Pure Vanilla JavaScript & CSS 3D Transforms
 * Inspired by React Bits InfiniteSpiral
 */
(function(window) {
  class InfiniteSpiral {
    constructor(containerSelector, options = {}) {
      this.container = typeof containerSelector === 'string' 
        ? document.querySelector(containerSelector) 
        : containerSelector;

      if (!this.container) {
        console.warn('InfiniteSpiral: Container not found:', containerSelector);
        return;
      }

      this.options = Object.assign({
        items: [],
        animationMode: "auto",
        speed: 0.55,
        radius: 170,
        cardWidth: 100,
        cardHeight: 100,
        verticalSpacing: 60,
        perspective: 1000,
        cardRadius: 10,
        centerScale: 1.2,
        edgeBlur: 6,
        cardsPerTurn: 7,
        pauseOnHover: true,
        direction: "up",
        rotation: 0,
        cardTilt: 0,
        edgeFade: 0.3,
        imageFit: "contain",
        grayscale: 1
      }, options);

      this.offsetY = 0;
      this.isPaused = false;
      this.isDragging = false;
      this.startY = 0;
      this.startOffsetY = 0;
      this.velocity = 0;
      this.lastY = 0;
      this.lastTime = 0;
      this.animId = null;
      this.cards = [];

      this.init();
    }

    init() {
      if (!this.options.items || this.options.items.length === 0) return;

      // Duplicate items if needed to make a multiple of cardsPerTurn for a seamless infinite helix
      let items = [...this.options.items];
      const cpt = this.options.cardsPerTurn || 7;
      const minCount = cpt * 4; // at least 4 full turns
      while (items.length < minCount) {
        items = items.concat(this.options.items);
      }
      const totalCount = Math.floor(items.length / cpt) * cpt;
      this.items = items.slice(0, totalCount);
      this.totalHeight = this.items.length * this.options.verticalSpacing;

      this.setupDOM();
      this.setupEvents();
      this.startAnimation();
    }

    setupDOM() {
      this.container.classList.add('infinite-spiral-viewport');
      this.container.style.height = '600px';
      this.container.style.position = 'relative';
      this.container.style.overflow = 'hidden';
      this.container.style.perspective = `${this.options.perspective}px`;
      this.container.style.perspectiveOrigin = '50% 50%';
      this.container.style.userSelect = 'none';
      this.container.style.cursor = 'grab';

      // Inner 3D stage
      this.stage = document.createElement('div');
      this.stage.className = 'infinite-spiral-stage';
      this.stage.style.position = 'absolute';
      this.stage.style.left = '50%';
      this.stage.style.top = '50%';
      this.stage.style.width = '0';
      this.stage.style.height = '0';
      this.stage.style.transformStyle = 'preserve-3d';

      // Top & bottom fade overlays disabled to keep background transparent
      this.topFade = document.createElement('div');
      this.topFade.className = 'spiral-fade-top';
      this.topFade.style.cssText = 'display:none;';

      this.bottomFade = document.createElement('div');
      this.bottomFade.className = 'spiral-fade-bottom';
      this.bottomFade.style.cssText = 'display:none;';

      // Create card elements
      this.cards = this.items.map((item, index) => {
        const card = document.createElement('div');
        card.className = 'spiral-card';
        card.dataset.index = index;
        card.style.cssText = `
          position: absolute;
          width: ${this.options.cardWidth}px;
          height: ${this.options.cardHeight}px;
          margin-left: -${this.options.cardWidth / 2}px;
          margin-top: -${this.options.cardHeight / 2}px;
          border-radius: ${this.options.cardRadius}px;
          background: #FFFFFF;
          border: 1.5px solid rgba(84, 103, 181, 0.16);
          box-shadow: 0 10px 24px rgba(15, 22, 56, 0.1);
          display: flex;
          align-items: center;
          justify-content: center;
          padding: 8px;
          box-sizing: border-box;
          transform-style: preserve-3d;
          backface-visibility: visible;
          will-change: transform, opacity, filter;
          transition: border-color 0.25s ease, box-shadow 0.25s ease;
        `;

        const img = document.createElement('img');
        img.src = item.src;
        img.alt = item.alt || 'Client Logo';
        img.loading = 'lazy';
        img.draggable = false;
        img.style.cssText = `
          width: 100%;
          height: 100%;
          object-fit: ${this.options.imageFit};
          pointer-events: none;
          display: block;
        `;

        card.appendChild(img);
        this.stage.appendChild(card);
        return { el: card, img: img, index: index };
      });

      this.container.innerHTML = '';
      this.container.appendChild(this.topFade);
      this.container.appendChild(this.stage);
      this.container.appendChild(this.bottomFade);
    }

    setupEvents() {
      // Pause on hover
      if (this.options.pauseOnHover) {
        this.container.addEventListener('mouseenter', () => {
          this.isPaused = true;
        });
        this.container.addEventListener('mouseleave', () => {
          if (!this.isDragging) {
            this.isPaused = false;
          }
        });
      }

      // Mouse Drag & Touch controls
      const onStart = (clientY) => {
        this.isDragging = true;
        this.startY = clientY;
        this.lastY = clientY;
        this.startOffsetY = this.offsetY;
        this.velocity = 0;
        this.lastTime = performance.now();
        this.container.style.cursor = 'grabbing';
      };

      const onMove = (clientY) => {
        if (!this.isDragging) return;
        const now = performance.now();
        const dt = Math.max(1, now - this.lastTime);
        const dy = clientY - this.lastY;
        this.velocity = dy / dt;
        this.lastY = clientY;
        this.lastTime = now;

        // Invert delta depending on direction feel
        this.offsetY += (this.options.direction === 'up' ? dy : -dy) * 1.2;
      };

      const onEnd = () => {
        if (!this.isDragging) return;
        this.isDragging = false;
        this.container.style.cursor = 'grab';
      };

      this.container.addEventListener('mousedown', (e) => onStart(e.clientY));
      window.addEventListener('mousemove', (e) => onMove(e.clientY));
      window.addEventListener('mouseup', onEnd);

      this.container.addEventListener('touchstart', (e) => {
        if (e.touches.length > 0) onStart(e.touches[0].clientY);
      }, { passive: true });

      window.addEventListener('touchmove', (e) => {
        if (e.touches.length > 0) onMove(e.touches[0].clientY);
      }, { passive: true });

      window.addEventListener('touchend', onEnd);

      // Mouse Wheel Support
      this.container.addEventListener('wheel', (e) => {
        e.preventDefault();
        const delta = e.deltaY;
        this.offsetY += (this.options.direction === 'up' ? -delta : delta) * 0.7;
      }, { passive: false });

      // Window resize adaptation
      window.addEventListener('resize', () => {
        this.adaptToScreen();
      });
      this.adaptToScreen();
    }

    adaptToScreen() {
      const w = this.container.clientWidth || window.innerWidth;
      if (w < 480) {
        this.currentRadius = Math.min(this.options.radius, 140);
        this.currentScale = 0.85;
      } else if (w < 768) {
        this.currentRadius = Math.min(this.options.radius, 160);
        this.currentScale = 0.95;
      } else {
        this.currentRadius = this.options.radius;
        this.currentScale = 1;
      }
    }

    startAnimation() {
      let lastTimestamp = performance.now();

      const animate = (timestamp) => {
        const dt = Math.min(32, timestamp - lastTimestamp);
        lastTimestamp = timestamp;

        // Auto move if not paused and not dragging
        if (!this.isPaused && !this.isDragging) {
          const moveStep = this.options.speed * (this.options.direction === 'up' ? 1 : -1) * (dt / 16);
          this.offsetY += moveStep * 1.5;
        }

        // Apply velocity inertia when dragging stops
        if (!this.isDragging && Math.abs(this.velocity) > 0.01) {
          this.offsetY += this.velocity * dt * (this.options.direction === 'up' ? 1 : -1);
          this.velocity *= 0.92; // friction
        }

        this.updateCards();
        this.animId = requestAnimationFrame(animate);
      };

      this.animId = requestAnimationFrame(animate);
    }

    updateCards() {
      const cpt = this.options.cardsPerTurn;
      const angleStep = (2 * Math.PI) / cpt;
      const H = this.totalHeight;
      const halfH = H / 2;
      const viewH = 600;
      const halfViewH = viewH / 2;
      const radius = this.currentRadius || this.options.radius;
      const centerScale = this.options.centerScale;
      const edgeBlur = this.options.edgeBlur;
      const edgeFade = this.options.edgeFade;
      const grayscaleMode = this.options.grayscale;
      const baseRotation = (this.options.rotation * Math.PI) / 180;

      for (let i = 0; i < this.cards.length; i++) {
        const item = this.cards[i];
        const cardEl = item.el;

        // Normalized Y along the infinite loop
        let rawY = (i * this.options.verticalSpacing - this.offsetY) % H;
        if (rawY < -halfH) rawY += H;
        if (rawY > halfH) rawY -= H;

        const y = rawY;

        // Hide cards that are far outside the viewport to save GPU
        if (Math.abs(y) > halfViewH + 120) {
          cardEl.style.display = 'none';
          continue;
        } else {
          cardEl.style.display = 'flex';
        }

        // Angle around cylinder
        const angle = (y / this.options.verticalSpacing) * angleStep + baseRotation;
        const angleDeg = (angle * 180) / Math.PI;

        // 3D coordinates
        const x = radius * Math.sin(angle);
        const z = radius * Math.cos(angle);

        // Facing rotation: card faces radially outward
        const rotY = -angleDeg;

        // Depth factors
        const normY = Math.min(1, Math.abs(y) / (halfViewH));
        const normZ = (z + radius) / (2 * radius); // 0 at back, 1 at front

        // Center scale calculation: highest at front center
        const centerFactor = Math.max(0, 1 - normY * 1.3) * Math.pow(normZ, 1.4);
        const scale = (1 + (centerScale - 1) * centerFactor) * (this.currentScale || 1);

        // Edge blur & depth blur
        let blurVal = Math.max(0, (normY - 0.45) * edgeBlur * 2.2);
        if (normZ < 0.35) {
          blurVal += (0.35 - normZ) * 4; // depth of field blur for far cards
        }
        blurVal = Math.min(edgeBlur, blurVal);

        // Fade towards top and bottom edges
        const verticalFade = 1 - Math.pow(normY, 2.2);
        const depthFade = 0.35 + 0.65 * normZ;
        const opacity = Math.max(edgeFade, verticalFade * depthFade);

        // Grayscale filter: front focus cards get full color, edges/back are grayscale
        let grayPercent = grayscaleMode === 1 ? Math.min(1, Math.max(0, (1 - centerFactor * 1.4))) : 0;
        
        // Z-Index ordering
        const zIndex = Math.round((z + radius) * 10);

        // Apply 3D transform
        cardEl.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, ${z.toFixed(1)}px) rotateY(${rotY.toFixed(1)}deg) rotateX(${this.options.cardTilt}deg) scale(${scale.toFixed(3)})`;
        cardEl.style.zIndex = zIndex;
        cardEl.style.opacity = opacity.toFixed(2);
        cardEl.style.filter = `grayscale(${grayPercent.toFixed(2)}) ${blurVal > 0.4 ? `blur(${blurVal.toFixed(1)}px)` : ''}`;

        // Glow and border highlight for front center card
        if (normZ > 0.85 && normY < 0.25) {
          cardEl.style.borderColor = 'rgba(255, 80, 98, 0.45)';
          cardEl.style.boxShadow = '0 16px 36px rgba(255, 80, 98, 0.2)';
        } else {
          cardEl.style.borderColor = 'rgba(84, 103, 181, 0.16)';
          cardEl.style.boxShadow = '0 10px 24px rgba(15, 22, 56, 0.1)';
        }
      }
    }

    destroy() {
      if (this.animId) cancelAnimationFrame(this.animId);
      this.container.innerHTML = '';
    }
  }

  window.InfiniteSpiral = InfiniteSpiral;
})(window);
