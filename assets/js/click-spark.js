/**
 * ClickSpark - Particle Spark Click Micro-Interaction
 * Pure Vanilla JavaScript Canvas Implementation
 * Inspired by React Bits ClickSpark
 */
(function(window) {
  class ClickSpark {
    constructor(target = document.body, options = {}) {
      this.target = typeof target === 'string' ? document.querySelector(target) : target;
      if (!this.target) {
        this.target = document.body;
      }

      this.options = Object.assign({
        sparkColor: "#ffffff",
        sparkSize: 10,
        sparkRadius: 15,
        sparkCount: 8,
        duration: 400,
        extraGlow: true
      }, options);

      this.sparks = [];
      this.animId = null;
      this.init();
    }

    init() {
      // Create full-screen/container overlay canvas
      this.canvas = document.createElement('canvas');
      this.canvas.className = 'click-spark-canvas';
      this.canvas.style.cssText = `
        position: ${this.target === document.body ? 'fixed' : 'absolute'};
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 99999;
      `;

      if (this.target !== document.body && getComputedStyle(this.target).position === 'static') {
        this.target.style.position = 'relative';
      }

      this.target.appendChild(this.canvas);
      this.ctx = this.canvas.getContext('2d');

      this.resize();
      window.addEventListener('resize', () => this.resize());

      // Listen for click/pointerdown events
      this.target.addEventListener('pointerdown', (e) => {
        this.createSparks(e);
      });
    }

    resize() {
      const rect = this.target === document.body 
        ? { width: window.innerWidth, height: window.innerHeight }
        : this.target.getBoundingClientRect();

      const dpr = window.devicePixelRatio || 1;
      this.canvas.width = rect.width * dpr;
      this.canvas.height = rect.height * dpr;
      this.ctx.scale(dpr, dpr);
    }

    createSparks(e) {
      let x, y;
      if (this.target === document.body) {
        x = e.clientX;
        y = e.clientY;
      } else {
        const rect = this.target.getBoundingClientRect();
        x = e.clientX - rect.left;
        y = e.clientY - rect.top;
      }

      const now = performance.now();
      const count = this.options.sparkCount || 8;
      const angleStep = (2 * Math.PI) / count;

      for (let i = 0; i < count; i++) {
        const angle = i * angleStep;
        this.sparks.push({
          x: x,
          y: y,
          angle: angle,
          startTime: now
        });
      }

      if (!this.animId) {
        this.animId = requestAnimationFrame((timestamp) => this.draw(timestamp));
      }
    }

    draw(timestamp) {
      const ctx = this.ctx;
      const dpr = window.devicePixelRatio || 1;
      const rect = this.target === document.body 
        ? { width: window.innerWidth, height: window.innerHeight }
        : this.target.getBoundingClientRect();

      ctx.clearRect(0, 0, rect.width, rect.height);

      const duration = this.options.duration || 400;
      const sparkRadius = this.options.sparkRadius || 15;
      const sparkSize = this.options.sparkSize || 10;
      const sparkColor = this.options.sparkColor || "#ffffff";

      // Filter active sparks
      this.sparks = this.sparks.filter((spark) => {
        const elapsed = timestamp - spark.startTime;
        if (elapsed >= duration) return false;

        const progress = Math.min(1, elapsed / duration);
        // Ease-out cubic curve
        const ease = 1 - Math.pow(1 - progress, 3);

        const currentDistance = ease * sparkRadius;
        const currentLength = sparkSize * (1 - progress);
        const opacity = 1 - progress;

        const x1 = spark.x + Math.cos(spark.angle) * currentDistance;
        const y1 = spark.y + Math.sin(spark.angle) * currentDistance;
        const x2 = spark.x + Math.cos(spark.angle) * (currentDistance + currentLength);
        const y2 = spark.y + Math.sin(spark.angle) * (currentDistance + currentLength);

        ctx.save();
        ctx.globalAlpha = opacity;
        ctx.strokeStyle = sparkColor;
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';

        // Dual glow for high visibility on both dark and light backgrounds
        if (this.options.extraGlow) {
          ctx.shadowColor = 'rgba(255, 80, 98, 0.7)';
          ctx.shadowBlur = 5;
        }

        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.stroke();
        ctx.restore();

        return true;
      });

      if (this.sparks.length > 0) {
        this.animId = requestAnimationFrame((ts) => this.draw(ts));
      } else {
        this.animId = null;
      }
    }

    destroy() {
      if (this.animId) cancelAnimationFrame(this.animId);
      if (this.canvas && this.canvas.parentNode) {
        this.canvas.parentNode.removeChild(this.canvas);
      }
    }
  }

  window.ClickSpark = ClickSpark;
})(window);
