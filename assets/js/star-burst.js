/**
 * StarBurst – Purple streaks bursting from the bottom-centre with parallax
 * Pure Vanilla JavaScript & Canvas Implementation
 * Converted from ReactBits StarBurst
 */
(function(window) {
  class StarBurst {
    constructor(parent, options = {}) {
      this.parent = typeof parent === 'string' ? document.querySelector(parent) : parent;
      if (!this.parent) return;

      this.options = Object.assign({
        count: 650,
        hueMin: 268,
        hueMax: 300,
        speed: 0.55,
        accel: 1.6,
        tail: 0.32,
        lineWidth: 1.1,
        glow: 0.34,
        bg: "#0a0709",
        parallax: 0.03
      }, options);

      this.canvas = null;
      this.ctx = null;
      this.raf = 0;
      this.stars = [];
      this.W = 0;
      this.H = 0;
      this.dpr = 1;
      this.maxDist = 1;
      this.originX = 0;
      this.targetOX = 0;

      this.init();
    }

    rand(a, b) {
      return a + Math.random() * (b - a);
    }

    init() {
      // Ensure parent has relative positioning and overflow hidden
      if (getComputedStyle(this.parent).position === 'static') {
        this.parent.style.position = 'relative';
      }
      this.parent.style.overflow = 'hidden';

      // Create canvas
      this.canvas = document.createElement('canvas');
      this.canvas.className = 'star-burst-canvas';
      this.canvas.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
        display: block;
      `;
      this.parent.prepend(this.canvas);
      this.ctx = this.canvas.getContext('2d');

      // Adjust particle count for mobile performance
      const isMobile = window.innerWidth < 768;
      const count = isMobile ? Math.round(this.options.count * 0.55) : this.options.count;

      this.resize();

      for (let i = 0; i < count; i++) {
        this.stars.push(this.spawn({}, true));
      }

      this.setupEvents();
      this.start();
    }

    resize() {
      this.dpr = Math.min(window.devicePixelRatio || 1, 2);
      const r = this.parent.getBoundingClientRect();
      this.W = r.width || window.innerWidth;
      this.H = r.height || 600;
      this.canvas.width = Math.round(this.W * this.dpr);
      this.canvas.height = Math.round(this.H * this.dpr);
      this.ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
      this.maxDist = Math.hypot(this.W / 2, this.H) * 1.02;
    }

    spawn(s, warm) {
      s.a = -Math.PI * (0.02 + 0.96 * Math.random());
      s.v = this.rand(0.35, 1.25);
      s.d = warm ? Math.random() * this.maxDist : Math.random() * 6;
      s.hue = this.rand(this.options.hueMin, this.options.hueMax);
      s.sat = this.rand(45, 75);
      s.light = this.rand(62, 84);
      s.alpha = this.rand(0.25, 1);
      s.w = this.rand(0.5, 1) * this.options.lineWidth;
      return s;
    }

    setupEvents() {
      this.onMove = (e) => {
        if (!this.options.parallax) return;
        const r = this.canvas.getBoundingClientRect();
        this.targetOX = (e.clientX - r.left - r.width / 2) * this.options.parallax * 4;
      };

      this.onLeave = () => {
        this.targetOX = 0;
      };

      this.parent.addEventListener('pointermove', this.onMove);
      this.parent.addEventListener('pointerleave', this.onLeave);

      if (window.ResizeObserver) {
        this.ro = new ResizeObserver(() => this.resize());
        this.ro.observe(this.parent);
      } else {
        window.addEventListener('resize', () => this.resize());
      }
    }

    start() {
      let last = performance.now();

      const frame = (now) => {
        const dt = Math.min((now - last) / 16.667, 3);
        last = now;

        const ctx = this.ctx;
        const W = this.W;
        const H = this.H;

        this.originX += (this.targetOX - this.originX) * 0.05;
        const ox = W / 2 + this.originX;
        const oy = H;

        ctx.globalCompositeOperation = "source-over";
        ctx.fillStyle = this.options.bg;
        ctx.fillRect(0, 0, W, H);

        // Bottom purple glow
        const pulse = 1 + Math.sin(now / 1800) * 0.06;
        ctx.save();
        ctx.translate(ox, oy);
        ctx.scale(1, 0.55);
        const g = ctx.createRadialGradient(0, 0, 0, 0, 0, W * 0.55 * pulse);
        const glow = this.options.glow;
        g.addColorStop(0, `rgba(170, 100, 200, ${glow})`);
        g.addColorStop(0.35, `rgba(120, 60, 150, ${glow * 0.5})`);
        g.addColorStop(1, "rgba(60, 20, 80, 0)");
        ctx.fillStyle = g;
        ctx.fillRect(-W, -W, W * 2, W * 2);
        ctx.restore();

        // Streaks
        ctx.globalCompositeOperation = "lighter";
        ctx.lineCap = "round";

        const speed = this.options.speed;
        const accel = this.options.accel;
        const tail = this.options.tail;
        const maxDist = this.maxDist;

        for (let i = 0; i < this.stars.length; i++) {
          const s = this.stars[i];
          s.d += s.v * speed * (1 + (s.d / 260) * accel) * dt;
          if (s.d > maxDist) {
            this.spawn(s, false);
            continue;
          }

          const len = 4 + s.d * tail * s.v;
          const cos = Math.cos(s.a);
          const sin = Math.sin(s.a);
          const hx = ox + cos * s.d;
          const hy = oy + sin * s.d;
          const tx = ox + cos * Math.max(s.d - len, 0);
          const ty = oy + sin * Math.max(s.d - len, 0);

          const a = s.alpha * Math.min(1, s.d / 50) * Math.pow(1 - s.d / maxDist, 1.3);
          if (a < 0.01) continue;

          const color = `hsla(${s.hue}, ${s.sat}%, ${s.light}%,`;
          const grad = ctx.createLinearGradient(tx, ty, hx, hy);
          grad.addColorStop(0, color + "0)");
          grad.addColorStop(1, color + a + ")");
          ctx.strokeStyle = grad;
          ctx.lineWidth = s.w;
          ctx.beginPath();
          ctx.moveTo(tx, ty);
          ctx.lineTo(hx, hy);
          ctx.stroke();
        }

        this.raf = requestAnimationFrame(frame);
      };

      this.raf = requestAnimationFrame(frame);
    }

    destroy() {
      if (this.raf) cancelAnimationFrame(this.raf);
      if (this.ro) this.ro.disconnect();
      if (this.parent) {
        this.parent.removeEventListener('pointermove', this.onMove);
        this.parent.removeEventListener('pointerleave', this.onLeave);
      }
      if (this.canvas && this.canvas.parentNode) {
        this.canvas.parentNode.removeChild(this.canvas);
      }
    }
  }

  // Auto-mount on all 6 service heroes
  function autoInit() {
    const heroSelectors = [
      '.gd-hero',              // Graphics Design
      '.dm-hero',              // Digital Marketing
      '.wd-hero',              // Web Development
      '.sd-hero',              // Software Development
      '.app-hero',             // App Development
      '.ai-hero',              // AI Solutions
      '.products-page-hero',   // Products Page Hero
      '.portfolio-page-hero',  // Portfolio Page Hero
      '[data-star-burst]'
    ];

    heroSelectors.forEach(selector => {
      document.querySelectorAll(selector).forEach(hero => {
        if (!hero.dataset.starBurstMounted) {
          hero.dataset.starBurstMounted = 'true';
          new StarBurst(hero, {
            count: 650,
            hueMin: 268,
            hueMax: 300,
            speed: 0.55,
            accel: 1.6,
            tail: 0.32,
            lineWidth: 1.1,
            glow: 0.34,
            bg: "#0a0709",
            parallax: 0.03
          });
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoInit);
  } else {
    autoInit();
  }

  window.StarBurst = StarBurst;
})(window);
