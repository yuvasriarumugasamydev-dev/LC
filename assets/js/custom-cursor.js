/**
 * CustomCursor - Interactive ⊙ Cursor with Smooth Inertia and Target Morphing
 * Pure Vanilla JavaScript & CSS (Inspired by React Bits Custom Cursor)
 */
(function(window) {
  class CustomCursor {
    constructor(options = {}) {
      // Disable on touch devices
      if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) {
        return;
      }

      this.options = Object.assign({
        dotSize: 7,
        ringSize: 38,
        ringExpandSize: 58,
        lerpFactor: 0.18,
        mixBlend: true,
        hoverTargets: 'a, button, input, textarea, select, [role="button"], .btn, .nav-link, .service-media-card, .client-logo-card, .spiral-card, .flip-outer, [data-cursor-hover]'
      }, options);

      this.pos = { x: -100, y: -100 };
      this.ringPos = { x: -100, y: -100 };
      this.isHovered = false;
      this.isClicked = false;
      this.isVisible = false;
      this.animId = null;

      this.init();
    }

    init() {
      this.createElements();
      this.setupEvents();
      this.render();
    }

    createElements() {
      // Inner solid dot
      this.dot = document.createElement('div');
      this.dot.className = 'custom-cursor-dot';
      this.dot.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: ${this.options.dotSize}px;
        height: ${this.options.dotSize}px;
        background: #FFFFFF;
        border-radius: 50%;
        pointer-events: none;
        z-index: 10000001;
        opacity: 0;
        box-shadow: 0 0 5px rgba(0, 196, 255, 0.6);
        transform: translate(-50%, -50%);
        transition: opacity 0.25s ease, transform 0.18s ease;
        ${this.options.mixBlend ? 'mix-blend-mode: difference;' : ''}
      `;

      // Outer ring
      this.ring = document.createElement('div');
      this.ring.className = 'custom-cursor-ring';
      this.ring.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: ${this.options.ringSize}px;
        height: ${this.options.ringSize}px;
        border: 2px solid #FFFFFF;
        border-radius: 50%;
        pointer-events: none;
        z-index: 10000000;
        opacity: 0;
        background: transparent;
        box-shadow: 0 0 10px rgba(0, 196, 255, 0.35);
        transform: translate(-50%, -50%);
        transition: opacity 0.25s ease, width 0.25s cubic-bezier(0.2, 0.8, 0.2, 1), height 0.25s cubic-bezier(0.2, 0.8, 0.2, 1), background-color 0.25s ease, border-color 0.25s ease;
        ${this.options.mixBlend ? 'mix-blend-mode: difference;' : ''}
      `;

      document.body.appendChild(this.dot);
      document.body.appendChild(this.ring);
      // Native cursor icon preserved
    }

    setupEvents() {
      // Mouse move tracking
      window.addEventListener('mousemove', (e) => {
        if (!this.isVisible) {
          this.isVisible = true;
          this.dot.style.opacity = '1';
          this.ring.style.opacity = '1';
          this.ringPos.x = e.clientX;
          this.ringPos.y = e.clientY;
        }
        this.pos.x = e.clientX;
        this.pos.y = e.clientY;
      });

      // Mouse enter / leave viewport
      document.addEventListener('mouseleave', () => {
        this.isVisible = false;
        this.dot.style.opacity = '0';
        this.ring.style.opacity = '0';
      });

      document.addEventListener('mouseenter', () => {
        this.isVisible = true;
        this.dot.style.opacity = '1';
        this.ring.style.opacity = '1';
      });

      // Click press state
      window.addEventListener('mousedown', () => {
        this.isClicked = true;
        this.updateStates();
      });

      window.addEventListener('mouseup', () => {
        this.isClicked = false;
        this.updateStates();
      });

      // Interactive target hover morphing (event delegation for performance)
      document.addEventListener('mouseover', (e) => {
        if (e.target.closest(this.options.hoverTargets)) {
          this.isHovered = true;
          this.updateStates();
        }
      });

      document.addEventListener('mouseout', (e) => {
        if (e.target.closest(this.options.hoverTargets)) {
          this.isHovered = false;
          this.updateStates();
        }
      });
    }

    updateStates() {
      if (!this.ring || !this.dot) return;

      if (this.isClicked) {
        // Contract ring on click
        const clickSize = Math.round(this.options.ringSize * 0.78);
        this.ring.style.width = `${clickSize}px`;
        this.ring.style.height = `${clickSize}px`;
        this.ring.style.borderColor = 'rgba(255, 80, 98, 1)';
        this.ring.style.backgroundColor = 'rgba(255, 80, 98, 0.25)';
        this.dot.style.transform = 'translate(-50%, -50%) scale(1.3)';
      } else if (this.isHovered) {
        // Expand and morph ring over clickable elements
        const expSize = this.options.ringExpandSize;
        this.ring.style.width = `${expSize}px`;
        this.ring.style.height = `${expSize}px`;
        this.ring.style.borderColor = 'rgba(255, 255, 255, 1)';
        this.ring.style.backgroundColor = 'rgba(255, 255, 255, 0.15)';
        this.dot.style.transform = 'translate(-50%, -50%) scale(0.6)';
      } else {
        // Default rest state
        this.ring.style.width = `${this.options.ringSize}px`;
        this.ring.style.height = `${this.options.ringSize}px`;
        this.ring.style.borderColor = 'rgba(255, 255, 255, 0.95)';
        this.ring.style.backgroundColor = 'transparent';
        this.dot.style.transform = 'translate(-50%, -50%) scale(1)';
      }
    }

    render() {
      // Smooth lerp for the outer ring
      const lerp = this.options.lerpFactor;
      this.ringPos.x += (this.pos.x - this.ringPos.x) * lerp;
      this.ringPos.y += (this.pos.y - this.ringPos.y) * lerp;

      // Inner dot follows mouse immediately
      this.dot.style.transform = `translate3d(${this.pos.x}px, ${this.pos.y}px, 0) translate(-50%, -50%) ${this.isClicked ? 'scale(1.3)' : (this.isHovered ? 'scale(0.6)' : 'scale(1)')}`;

      // Outer ring follows with smooth inertia
      this.ring.style.transform = `translate3d(${this.ringPos.x}px, ${this.ringPos.y}px, 0) translate(-50%, -50%)`;

      this.animId = requestAnimationFrame(() => this.render());
    }

    destroy() {
      if (this.animId) cancelAnimationFrame(this.animId);
      if (this.dot && this.dot.parentNode) this.dot.parentNode.removeChild(this.dot);
      if (this.ring && this.ring.parentNode) this.ring.parentNode.removeChild(this.ring);
      const style = document.getElementById('custom-cursor-styles');
      if (style && style.parentNode) style.parentNode.removeChild(style);
    }
  }

  window.CustomCursor = CustomCursor;
})(window);
