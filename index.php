<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EMAX DEV - Gaming Optimization & PC Tools</title>
<meta name="description" content="Premium gaming optimization, Free Fire emulator configs, sensitivity settings, mouse optimization and PC performance tools.">
<meta name="theme-color" content="#000000">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="180x180" href="assets/samurai-icon.png">
<link rel="apple-touch-icon" sizes="180x180" href="assets/samurai-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  document.documentElement.classList.add('js');
  window.addEventListener('load', function () {
    window.setTimeout(function () {
      if (!window.__emaxReady) {
        document.documentElement.classList.remove('js');
        }
    }, 2500);
  });
</script>
<style>
/* ==========================================================================
   EMAX DEV - Visual system
   Dark near-black foundation with dark-red and red accents.
   ========================================================================== */
:root {
  --white: #130d10;
  --paper: #0c080a;
  --paper-2: #171013;
  --ink: #0b0b0c;
  --ink-2: #141416;
  --ink-3: #1d1d20;
  --bg: #070507;
  --bg-2: #0d080a;
  --bg-red: #1a0b10;
  --text: #f6f1f3;
  --gray: #bdb5bb;
  --gray-2: #978e94;
  --gray-3: #d6ced3;
  --line: rgba(255, 255, 255, 0.09);
  --line-2: rgba(255, 255, 255, 0.16);
  --red: #ff4655;
  --red-bright: #ff7b85;
  --red-soft: rgba(255, 70, 85, 0.12);
  --red-line: rgba(255, 70, 85, 0.30);
  --red-glow: rgba(255, 70, 85, 0.25);
  --radius-sm: 12px;
  --radius: 18px;
  --radius-lg: 26px;
  --radius-xl: 34px;
  --shadow-sm: 0 18px 46px rgba(0, 0, 0, 0.42), 0 0 26px rgba(255, 70, 85, 0.06);
  --shadow-md: 0 24px 58px rgba(0, 0, 0, 0.5), 0 0 34px rgba(255, 70, 85, 0.12);
  --shadow-lg: 0 34px 84px rgba(0, 0, 0, 0.58), 0 0 40px rgba(255, 70, 85, 0.22);
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-2: cubic-bezier(0.22, 0.61, 0.36, 1);
  --nav-h: 76px;
  --container: 1280px;
}

*,
*::before,
*::after { box-sizing: border-box; margin: 0; padding: 0; }

html {
  scroll-behavior: smooth;
  color-scheme: dark;
  background: var(--bg);
  -webkit-text-size-adjust: 100%;
}

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  color: var(--text);
  background: transparent;
  line-height: 1.65;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

::selection { background: var(--red); color: #fff; }

a { color: inherit; }
button, input, textarea, select { font: inherit; }
button { color: inherit; }
img, svg { display: block; }
ul, ol { list-style: none; }
.icon { width: 24px; height: 24px; flex: none; }
.icon-fill { fill: currentColor; stroke: none; }

:focus-visible {
  outline: 2px solid var(--red);
  outline-offset: 3px;
  border-radius: 4px;
}

.skip-link {
  position: fixed;
  top: 12px;
  left: 12px;
  z-index: 10050;
  padding: 12px 18px;
  background: var(--ink);
  color: #fff;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  transform: translateY(-160%);
  transition: transform 0.3s var(--ease);
}
.skip-link:focus { transform: translateY(0); }

.container {
  width: 100%;
  max-width: var(--container);
  margin: 0 auto;
  padding: 0 clamp(20px, 4vw, 40px);
}

/* ---------- Scroll progress ---------- */
.scroll-progress {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  z-index: 1002;
  background: linear-gradient(90deg, var(--red), var(--red-bright));
  transform: scaleX(0);
  transform-origin: left center;
  pointer-events: none;
}

/* ---------- Interactive fixed background ---------- */
.bg-layer {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  overflow: hidden;
}

.bg-canvas {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  opacity: 0.85;
}

.bg-grid {
  position: absolute;
  inset: -12%;
  background-image:
    linear-gradient(to right, rgba(255, 110, 120, 0.05) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
  background-size: 76px 76px;
  -webkit-mask-image: radial-gradient(ellipse at 50% 28%, #000 0%, transparent 72%);
  mask-image: radial-gradient(ellipse at 50% 28%, #000 0%, transparent 72%);
  animation: gridDrift 30s linear infinite;
}

@keyframes gridDrift {
  from { background-position: 0 0, 0 0; }
  to { background-position: 76px 76px, 76px 76px; }
}

.bg-glow {
  position: absolute;
  top: 0;
  left: 0;
  width: 660px;
  height: 660px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 70, 85, 0.17) 0%, transparent 66%);
  transform: translate3d(-50%, -50%, 0);
  will-change: transform;
}

.bg-orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(60px);
  will-change: transform;
}
.bg-orb--red { background: radial-gradient(circle, rgba(255, 70, 85, 0.26), transparent 66%); }
.bg-orb--dark { background: radial-gradient(circle, rgba(130, 18, 36, 0.34), transparent 66%); }
.bg-orb--soft { background: radial-gradient(circle, rgba(255, 123, 133, 0.18), transparent 66%); }

/* ---------- Navbar ---------- */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  height: var(--nav-h);
  background: rgba(255, 255, 255, 0.76);
  -webkit-backdrop-filter: blur(20px) saturate(170%);
  backdrop-filter: blur(20px) saturate(170%);
  border-bottom: 1px solid transparent;
  transition: height 0.4s var(--ease), background 0.4s, border-color 0.4s, box-shadow 0.4s;
}
.navbar.scrolled {
  height: 66px;
  background: rgba(255, 255, 255, 0.93);
  border-bottom-color: var(--line);
  box-shadow: 0 12px 34px rgba(11, 11, 12, 0.055);
}
.nav-container {
  width: 100%;
  max-width: var(--container);
  height: 100%;
  margin: 0 auto;
  padding: 0 clamp(20px, 4vw, 40px);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
}
.logo {
  display: inline-flex;
  align-items: center;
  gap: 11px;
  font-family: 'Orbitron', sans-serif;
  font-size: 1.32rem;
  font-weight: 900;
  letter-spacing: 0.08em;
  color: var(--ink);
  text-decoration: none;
  white-space: nowrap;
}
.logo-mark {
  width: 21px;
  height: 21px;
  border: 1.5px solid var(--ink);
  border-radius: 6px;
  transform: rotate(45deg);
  position: relative;
  transition: transform 0.5s var(--ease), border-color 0.3s;
}
.logo-mark::after {
  content: '';
  position: absolute;
  inset: 5px;
  border-radius: 2px;
  background: var(--red);
}
.logo:hover .logo-mark { transform: rotate(135deg); border-color: var(--red); }
.logo span { color: var(--red); }

.nav-links {
  display: flex;
  align-items: center;
  gap: 32px;
}
.nav-link {
  position: relative;
  padding: 8px 0;
  font-size: 0.9rem;
  font-weight: 500;
  color: var(--gray);
  text-decoration: none;
  transition: color 0.3s;
}
.nav-link::after {
  content: '';
  position: absolute;
  left: 50%;
  bottom: 0;
  width: 0;
  height: 2px;
  border-radius: 2px;
  background: var(--red);
  transform: translateX(-50%);
  transition: width 0.35s var(--ease);
}
.nav-link:hover,
.nav-link.active { color: var(--ink); }
.nav-link:hover::after,
.nav-link.active::after { width: 18px; }

.mobile-menu-btn {
  display: none;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border: 1px solid var(--line-2);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.8);
  font-size: 1.15rem;
  line-height: 1;
  cursor: pointer;
  transition: border-color 0.3s, color 0.3s, background 0.3s;
}
.mobile-menu-btn:hover { border-color: var(--red); color: var(--red); }

/* ---------- Buttons ---------- */
.btn {
  --mag-x: 0px;
  --mag-y: 0px;
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-height: 52px;
  padding: 0 26px;
  border: 1px solid transparent;
  border-radius: 10px;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.76rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  text-decoration: none;
  cursor: pointer;
  overflow: hidden;
  transform: translate3d(var(--mag-x), var(--mag-y), 0);
  transition: transform 0.35s var(--ease), background 0.35s, color 0.35s,
              border-color 0.35s, box-shadow 0.35s;
}
.btn .icon { width: 16px; height: 16px; transition: transform 0.35s var(--ease), color 0.35s; }
.btn:hover .icon { transform: translateX(3px); }
.btn:active { transform: translate3d(var(--mag-x), var(--mag-y), 0) scale(0.98); }
.btn-primary {
  background: var(--ink);
  color: #fff;
  border-color: var(--ink);
  box-shadow: 0 10px 26px rgba(11, 11, 12, 0.14);
}
.btn-primary:hover {
  background: var(--ink-2);
  box-shadow: 0 16px 38px rgba(11, 11, 12, 0.20);
}
.btn-secondary {
  background: var(--white);
  color: var(--ink);
  border-color: var(--line-2);
}
.btn-secondary:hover {
  background: var(--red-soft);
  border-color: var(--red);
  color: var(--red);
}
.btn-light {
  background: #fff;
  color: var(--ink);
  border-color: #fff;
}
.btn-light:hover {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
}
.btn-outline-light {
  background: transparent;
  color: #fff;
  border-color: rgba(255, 255, 255, 0.26);
}
.btn-outline-light:hover {
  background: #fff;
  color: var(--ink);
  border-color: #fff;
}
.btn-block { width: 100%; }

/* ---------- Hero ---------- */
.hero {
  position: relative;
  z-index: 1;
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  padding: calc(var(--nav-h) + 64px) 0 90px;
  text-align: center;
  background:
    radial-gradient(ellipse at 50% 16%, rgba(255, 255, 255, 0.88) 0%, rgba(251, 251, 250, 0.76) 52%, rgba(244, 244, 241, 0.70) 100%);
}
.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(to right, rgba(11, 11, 12, 0.05) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(11, 11, 12, 0.05) 1px, transparent 1px);
  background-size: 76px 76px;
  -webkit-mask-image: radial-gradient(ellipse at 50% 42%, #000 0%, transparent 68%);
  mask-image: radial-gradient(ellipse at 50% 42%, #000 0%, transparent 68%);
  pointer-events: none;
}
.hero::after {
  content: '';
  position: absolute;
  top: -22%;
  left: 50%;
  width: 64vw;
  height: 64vw;
  max-width: 920px;
  max-height: 920px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(224, 75, 75, 0.09) 0%, transparent 66%);
  transform: translateX(-50%);
  pointer-events: none;
}
.hero-content {
  position: relative;
  z-index: 3;
  width: 100%;
  max-width: 1040px;
  padding: 0 clamp(20px, 4vw, 40px);
}
.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 24px;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.72rem;
  font-weight: 600;
  letter-spacing: 0.46em;
  text-transform: uppercase;
  color: var(--gray);
  opacity: 0;
  animation: heroFade 0.9s var(--ease) 0.10s forwards;
}
.hero-eyebrow::before,
.hero-eyebrow::after {
  content: '';
  width: 34px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--red-line));
}
.hero-eyebrow::after { background: linear-gradient(90deg, var(--red-line), transparent); }
.hero-eyebrow .dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--red);
  box-shadow: 0 0 0 4px rgba(224, 75, 75, 0.10);
}
.hero-title {
  display: flex;
  align-items: baseline;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0 0.14em;
  margin-bottom: 30px;
  font-family: 'Inter', sans-serif;
  font-size: clamp(4rem, 12.4vw, 10rem);
  font-weight: 900;
  letter-spacing: -0.065em;
  line-height: 0.86;
  text-transform: uppercase;
  color: #fff;
  perspective: 900px;
}
.hero-word {
  display: inline-flex;
  padding: 0 0.02em 0.12em;
}
.hero-letter {
  display: inline-block;
  opacity: 0;
  translate: 0 0.85em;
  transform-origin: 50% 100%;
  transition: scale 0.45s var(--ease), color 0.35s ease;
  animation: heroLetterIn 1s var(--ease) forwards, heroLetterFloat 5.2s ease-in-out infinite;
  animation-delay: calc(0.12s + var(--i, 0) * 0.055s), calc(1.35s + var(--i, 0) * 0.11s);
  will-change: transform, translate, opacity;
}
.hero-word--solid .hero-letter {
  color: #ffffff;
  text-shadow: 0 0 42px rgba(255, 255, 255, 0.12);
}
.hero-word--outline { animation: heroOutlineGlow 4.4s ease-in-out infinite; }
.hero-word--outline .hero-letter {
  color: rgba(255, 70, 85, 0.07);
  -webkit-text-stroke: clamp(1px, 0.15vw, 2.4px) var(--red-bright);
  text-shadow: 0 0 26px rgba(255, 70, 85, 0.35);
}
@supports not (-webkit-text-stroke: 1px #000) {
  .hero-word--outline .hero-letter { color: var(--red-bright); }
}
.hero-title:hover .hero-letter { scale: 1.07; }
.hero-title:hover .hero-word--solid .hero-letter { text-shadow: 0 0 46px rgba(255, 255, 255, 0.28); }
.hero-title:hover .hero-word--outline .hero-letter { color: rgba(255, 70, 85, 0.28); }
@keyframes heroLetterIn {
  from { opacity: 0; translate: 0 0.85em; }
  to { opacity: 1; translate: 0 0; }
}
@keyframes heroLetterFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}
@keyframes heroOutlineGlow {
  0%, 100% { filter: drop-shadow(0 0 0 rgba(255, 70, 85, 0)); }
  50% { filter: drop-shadow(0 0 26px rgba(255, 70, 85, 0.5)); }
}
.hero-description {
  max-width: 720px;
  margin: 0 auto 36px;
  font-size: clamp(0.98rem, 1.4vw, 1.1rem);
  line-height: 1.8;
  color: var(--gray);
  opacity: 0;
  animation: heroFade 0.9s var(--ease) 0.52s forwards;
}
.hero-actions {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 14px;
  opacity: 0;
  animation: heroFade 0.9s var(--ease) 0.68s forwards;
}
.hero-scroll {
  position: absolute;
  left: 50%;
  bottom: 26px;
  z-index: 3;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  transform: translateX(-50%);
  color: var(--gray-2);
  opacity: 0;
  animation: heroFade 0.9s var(--ease) 0.92s forwards;
}
.hero-scroll-line {
  position: relative;
  width: 1px;
  height: 46px;
  overflow: hidden;
  background: rgba(11, 11, 12, 0.12);
}
.hero-scroll-line::after {
  content: '';
  position: absolute;
  top: -45%;
  left: 0;
  width: 1px;
  height: 45%;
  background: var(--red);
  animation: scrollDot 2.2s var(--ease-2) infinite;
}
.hero-scroll .icon { width: 14px; height: 14px; }
.hero-visual {
  position: absolute;
  inset: 0;
  z-index: 1;
  display: grid;
  place-items: center;
  pointer-events: none;
}
.hero-ring {
  position: absolute;
  border: 1px solid rgba(11, 11, 12, 0.055);
  border-radius: 50%;
  aspect-ratio: 1;
  animation: slowSpin 46s linear infinite;
}
.hero-ring--1 { width: min(46vw, 460px); }
.hero-ring--2 { width: min(66vw, 680px); border-color: rgba(224, 75, 75, 0.09); animation-duration: 64s; animation-direction: reverse; }
.hero-ring--3 { width: min(86vw, 900px); border-style: dashed; border-color: rgba(11, 11, 12, 0.045); animation-duration: 90s; }
.hero-ring-dot {
  position: absolute;
  top: 50%;
  left: 50%;
  width: min(46vw, 460px);
  aspect-ratio: 1;
  border-radius: 50%;
  animation: slowSpin 46s linear infinite;
}
.hero-ring-dot::before {
  content: '';
  position: absolute;
  top: -4px;
  left: 50%;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--red);
  box-shadow: 0 0 0 6px rgba(224, 75, 75, 0.08);
  transform: translateX(-50%);
}
.hero-cross {
  position: absolute;
  width: min(66vw, 680px);
  aspect-ratio: 1;
  opacity: 0.5;
}
.hero-cross::before,
.hero-cross::after {
  content: '';
  position: absolute;
  background: rgba(11, 11, 12, 0.045);
}
.hero-cross::before { top: 50%; left: 0; right: 0; height: 1px; }
.hero-cross::after { left: 50%; top: 0; bottom: 0; width: 1px; }

@keyframes heroAura {
  from { opacity: 0.75; transform: translateX(-50%) scale(0.94); }
  to { opacity: 1; transform: translateX(-50%) scale(1.06); }
}
@keyframes heroFade {
  from { opacity: 0; transform: translateY(18px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes scrollDot {
  0% { top: -45%; }
  55%, 100% { top: 105%; }
}
@keyframes slowSpin {
  to { transform: rotate(360deg); }
}

/* ---------- Sections ---------- */
.section {
  position: relative;
  z-index: 1;
  padding: clamp(80px, 9vw, 126px) 0;
  scroll-margin-top: var(--nav-h);
}
.section-header {
  position: relative;
  max-width: 780px;
  margin: 0 auto clamp(40px, 6vw, 64px);
  text-align: center;
}
.section-header::before {
  content: '';
  display: block;
  width: 42px;
  height: 2px;
  margin: 0 auto 24px;
  border-radius: 2px;
  background: var(--red);
  transform: scaleX(0);
  transform-origin: center;
  transition: transform 0.8s var(--ease) 0.12s;
}
.section-header.is-visible::before { transform: scaleX(1); }
.section-title {
  margin-bottom: 16px;
  font-family: 'Inter', sans-serif;
  font-size: clamp(2rem, 4.4vw, 3.45rem);
  font-weight: 800;
  letter-spacing: -0.035em;
  line-height: 1.08;
  color: var(--ink);
}
.section-title span {
  position: relative;
  color: var(--red);
}
@media (min-width: 700px) {
  .section-title span { white-space: nowrap; }
}
.section-title span::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: -4px;
  height: 1px;
  background: var(--red-line);
  transform: scaleX(0);
  transform-origin: left center;
  transition: transform 0.9s var(--ease) 0.35s;
}
.section-header.is-visible .section-title span::after { transform: scaleX(1); }
.section-subtitle {
  max-width: 650px;
  margin: 0 auto;
  font-size: clamp(0.98rem, 1.4vw, 1.08rem);
  line-height: 1.75;
  color: var(--gray);
}

/* ---------- Scroll reveal ---------- */
.js [data-reveal] {
  opacity: 0;
  translate: 0 28px;
  transition: opacity 0.8s var(--ease), translate 0.8s var(--ease);
  transition-delay: var(--reveal-delay, 0ms);
  will-change: opacity, translate;
}
.js [data-reveal="left"] { translate: -32px 0; }
.js [data-reveal="right"] { translate: 32px 0; }
.js [data-reveal="scale"] { translate: 0 16px; scale: 0.965; transition: opacity 0.9s var(--ease), translate 0.9s var(--ease), scale 0.9s var(--ease); }
.js [data-reveal].is-visible {
  opacity: 1;
  translate: 0 0;
  scale: 1;
}

/* ---------- Card grids ---------- */
.cards-grid { display: grid; gap: 24px; }
.cards-grid--free { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.cards-grid--paid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
.cards-grid--paid .card { grid-column: span 2; }
.cards-grid--paid .card:nth-child(4),
.cards-grid--paid .card:nth-child(5) { grid-column: span 3; }

/* ---------- Cards ---------- */
.card {
  --mx: 50%;
  --my: 50%;
  --rx: 0deg;
  --ry: 0deg;
  --hover-ty: 0px;
  --scale: 1;
  position: relative;
  isolation: isolate;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  padding: 28px;
  border: 1px solid var(--line);
  border-radius: var(--radius);
  background: var(--white);
  box-shadow: var(--shadow-sm);
  transform: translate3d(0, var(--hover-ty), 0) scale(var(--scale)) rotateX(var(--rx)) rotateY(var(--ry));
  transform-style: preserve-3d;
  transition: transform 0.55s var(--ease), border-color 0.4s,
              box-shadow 0.55s var(--ease), background 0.4s;
}
.card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: -1;
  background: radial-gradient(420px circle at var(--mx) var(--my), rgba(224, 75, 75, 0.10), transparent 62%);
  opacity: 0;
  transition: opacity 0.45s;
  pointer-events: none;
}
.card::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  transform: scaleX(0);
  transform-origin: left center;
  transition: transform 0.65s var(--ease);
  pointer-events: none;
}
.card:hover {
  --hover-ty: -8px;
  --scale: 1.012;
  border-color: var(--red-line);
  box-shadow: var(--shadow-lg);
}
.card:hover::before { opacity: 1; }
.card:hover::after { transform: scaleX(1); }

.card-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 24px;
}
.card-meta {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
}
.card-icon {
  width: 54px;
  height: 54px;
  display: grid;
  place-items: center;
  flex: none;
  border: 1px solid var(--red-line);
  border-radius: 14px;
  background: var(--red-soft);
  color: var(--red);
  transition: transform 0.45s var(--ease), background 0.35s,
              color 0.35s, border-color 0.35s, box-shadow 0.45s;
}
.card-icon .icon { width: 25px; height: 25px; }
.card:hover .card-icon {
  transform: rotate(-5deg) scale(1.06);
  background: var(--ink);
  border-color: var(--ink);
  color: #fff;
  box-shadow: 0 14px 30px var(--red-glow);
}
.card-category {
  font-family: 'Orbitron', sans-serif;
  font-size: 0.60rem;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--red);
  text-align: right;
}
.premium-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 10px;
  border-radius: 999px;
  background: var(--red);
  color: #fff;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.55rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  box-shadow: 0 6px 16px var(--red-glow);
  white-space: nowrap;
}
.premium-badge .icon { width: 10px; height: 10px; }
.card-title {
  margin-bottom: 12px;
  font-family: 'Inter', sans-serif;
  font-size: 1.24rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  line-height: 1.28;
  color: var(--ink);
  transition: color 0.3s;
}
.card-description {
  flex: 1;
  margin-bottom: 22px;
  font-size: 0.93rem;
  line-height: 1.72;
  color: var(--gray);
}
.card-file {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
  padding: 10px 12px;
  border: 1px solid var(--line);
  border-radius: 9px;
  background: rgba(11, 11, 12, 0.025);
  font-family: 'Courier New', monospace;
  font-size: 0.76rem;
  color: var(--gray);
  transition: border-color 0.35s, background 0.35s;
}
.file-name {
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.file-badge {
  flex: none;
  padding: 3px 7px;
  border-radius: 4px;
  background: var(--ink);
  color: #fff;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.52rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  transition: background 0.3s, color 0.3s;
}
.card:hover .card-file { border-color: var(--red-line); background: var(--red-soft); }
.card:hover .file-badge { background: var(--red); }
.btn-card {
  width: 100%;
  min-height: 48px;
  padding: 0 16px;
  font-size: 0.68rem;
}

/* Dark cards used in the premium section */
.card--dark {
  background: #131315;
  border-color: rgba(255, 255, 255, 0.09);
  box-shadow: none;
}
.card--dark::before {
  background: radial-gradient(420px circle at var(--mx) var(--my), rgba(224, 75, 75, 0.14), transparent 62%);
}
.card--dark .card-title { color: #fff; }
.card--dark .card-description { color: var(--gray-3); }
.card--dark .card-icon {
  background: rgba(224, 75, 75, 0.12);
  border-color: rgba(224, 75, 75, 0.24);
  color: var(--red-bright);
}
.card--dark:hover .card-icon {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
}
.card--dark .card-file {
  background: rgba(255, 255, 255, 0.04);
  border-color: rgba(255, 255, 255, 0.08);
  color: var(--gray-3);
}
.card--dark .file-badge { background: #fff; color: var(--ink); }
.card--dark:hover {
  border-color: rgba(224, 75, 75, 0.48);
  box-shadow: 0 28px 70px rgba(0, 0, 0, 0.38), 0 0 0 1px rgba(224, 75, 75, 0.16);
}
.card--dark:hover .card-file { background: rgba(224, 75, 75, 0.10); border-color: rgba(224, 75, 75, 0.24); }
.card--dark:hover .file-badge { background: var(--red); color: #fff; }

/* ---------- Free section ---------- */
.section-free {
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.80) 0%, rgba(246, 246, 243, 0.82) 100%);
  border-top: 1px solid var(--line);
}

/* ---------- Premium section ---------- */
.section-paid {
  overflow: hidden;
  background: var(--ink);
  color: #fff;
}
.section-paid::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
  background-size: 76px 76px;
  -webkit-mask-image: radial-gradient(ellipse at 70% 10%, #000 0%, transparent 65%);
  mask-image: radial-gradient(ellipse at 70% 10%, #000 0%, transparent 65%);
  pointer-events: none;
}
.section-paid::after {
  content: '';
  position: absolute;
  top: -220px;
  right: -140px;
  width: 620px;
  height: 620px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(224, 75, 75, 0.16), transparent 66%);
  pointer-events: none;
}
.section-paid .container { position: relative; z-index: 1; }
.section-paid .section-header::before { background: var(--red-bright); }
.section-paid .section-title { color: #fff; }
.section-paid .section-title span { color: var(--red-bright); }
.section-paid .section-subtitle { color: var(--gray-3); }

/* ---------- Packages ---------- */
.section-packages {
  overflow: hidden;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.84) 0%, rgba(246, 246, 243, 0.88) 100%);
}
.section-packages::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: min(90vw, 980px);
  aspect-ratio: 1;
  border: 1px solid rgba(224, 75, 75, 0.07);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  pointer-events: none;
}
.pricing-grid {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 28px;
  max-width: 1040px;
  margin: 0 auto;
  align-items: stretch;
}
.pricing-card {
  --mx: 50%;
  --my: 50%;
  --rx: 0deg;
  --ry: 0deg;
  --hover-ty: 0px;
  --scale: 1;
  position: relative;
  display: flex;
  flex-direction: column;
  overflow: visible;
  padding: clamp(28px, 4vw, 44px);
  border: 1px solid var(--line);
  border-radius: var(--radius-lg);
  background: var(--white);
  box-shadow: var(--shadow-sm);
  transform: translate3d(0, var(--hover-ty), 0) scale(var(--scale)) rotateX(var(--rx)) rotateY(var(--ry));
  transition: transform 0.55s var(--ease), border-color 0.4s, box-shadow 0.55s var(--ease);
}
.pricing-card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 0;
  border-radius: inherit;
  background: radial-gradient(460px circle at var(--mx) var(--my), rgba(224, 75, 75, 0.10), transparent 64%);
  opacity: 0;
  transition: opacity 0.45s;
  pointer-events: none;
}
.pricing-card::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  transform: scaleX(0);
  transition: transform 0.65s var(--ease);
  pointer-events: none;
}
.pricing-card > * { position: relative; z-index: 1; }
.pricing-card:hover {
  --hover-ty: -8px;
  border-color: var(--red-line);
  box-shadow: var(--shadow-lg);
}
.pricing-card:hover::before { opacity: 1; }
.pricing-card:hover::after { transform: scaleX(1); }
.pricing-card.featured {
  --scale: 1.025;
  background: var(--ink);
  border-color: rgba(224, 75, 75, 0.34);
  color: #fff;
  box-shadow: 0 32px 84px rgba(11, 11, 12, 0.24), 0 0 0 1px rgba(224, 75, 75, 0.16);
}
.pricing-card.featured::before {
  background: radial-gradient(460px circle at var(--mx) var(--my), rgba(224, 75, 75, 0.16), transparent 64%);
}
.pricing-card.featured:hover { --scale: 1.04; border-color: rgba(224, 75, 75, 0.55); }
.featured-badge {
  position: absolute;
  top: 0;
  left: 50%;
  z-index: 3;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border-radius: 999px;
  background: var(--red);
  color: #fff;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.58rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  white-space: nowrap;
  box-shadow: 0 10px 26px var(--red-glow);
  transform: translate(-50%, -50%);
}
.featured-badge .icon { width: 10px; height: 10px; }
.pricing-title {
  margin-bottom: 18px;
  font-family: 'Inter', sans-serif;
  font-size: 1.22rem;
  font-weight: 800;
  letter-spacing: 0.01em;
  text-align: center;
  color: var(--ink);
}
.pricing-card.featured .pricing-title { color: #fff; }
.pricing-price {
  display: flex;
  align-items: flex-start;
  justify-content: center;
  margin-bottom: 16px;
  line-height: 1;
}
.price-amount {
  font-family: 'Orbitron', sans-serif;
  font-size: clamp(3.2rem, 6vw, 4.2rem);
  font-weight: 900;
  letter-spacing: -0.03em;
  color: var(--ink);
  transition: transform 0.4s var(--ease);
}
.pricing-card:hover .price-amount { transform: scale(1.045); }
.pricing-card.featured .price-amount { color: #fff; }
.price-currency {
  margin-top: 8px;
  font-family: 'Orbitron', sans-serif;
  font-size: 1.05rem;
  font-weight: 600;
  color: var(--gray-2);
}
.pricing-description {
  margin-bottom: 24px;
  text-align: center;
  font-size: 0.93rem;
  line-height: 1.7;
  color: var(--gray);
}
.pricing-card.featured .pricing-description { color: var(--gray-3); }
.pricing-features { margin-bottom: 26px; }
.pricing-features li {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px 0;
  border-bottom: 1px solid var(--line);
  font-size: 0.9rem;
  color: var(--gray);
  opacity: 0;
  transform: translateX(-8px);
  transition: opacity 0.55s var(--ease), transform 0.55s var(--ease), color 0.3s;
  transition-delay: calc(var(--i, 0) * 34ms + 220ms);
}
.pricing-features li:last-child { border-bottom: none; }
.pricing-card.is-visible .pricing-features li { opacity: 1; transform: translateX(0); }
.pricing-features li::before {
  content: '✓';
  display: grid;
  place-items: center;
  width: 20px;
  height: 20px;
  flex: none;
  border: 1px solid var(--red-line);
  border-radius: 50%;
  background: var(--red-soft);
  color: var(--red);
  font-size: 0.66rem;
  font-weight: 800;
}
.pricing-card.featured .pricing-features li { color: #d2d2d7; border-bottom-color: rgba(255, 255, 255, 0.09); }
.pricing-card.featured .pricing-features li::before {
  background: rgba(224, 75, 75, 0.13);
  border-color: rgba(224, 75, 75, 0.25);
  color: var(--red-bright);
}
.highlight-box {
  margin-bottom: 24px;
  padding: 16px;
  border: 1px solid var(--red-line);
  border-radius: 10px;
  background: var(--red-soft);
  text-align: center;
}
.highlight-box strong {
  font-family: 'Orbitron', sans-serif;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  color: var(--red);
}
.highlight-note {
  margin-top: 7px;
  font-size: 0.83rem;
  line-height: 1.55;
  color: var(--gray);
}
.pricing-card.featured .highlight-box {
  background: rgba(224, 75, 75, 0.10);
  border-color: rgba(224, 75, 75, 0.24);
}
.pricing-card.featured .highlight-box strong { color: var(--red-bright); }
.pricing-card.featured .highlight-note { color: var(--gray-3); }
.pricing-card .btn { margin-top: auto; }
.pricing-note {
  margin-top: 14px;
  text-align: center;
  font-size: 0.76rem;
  line-height: 1.6;
  color: var(--gray-2);
}
.pricing-card.featured .pricing-note { color: #7f7f87; }

/* ---------- Contact ---------- */
.section-contact {
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(246, 246, 243, 0.84) 100%);
}
.contact-panel {
  position: relative;
  display: grid;
  grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
  gap: clamp(24px, 4vw, 48px);
  overflow: hidden;
  padding: clamp(24px, 4.4vw, 54px);
  border-radius: var(--radius-xl);
  background: var(--ink);
  color: #fff;
  box-shadow: 0 40px 100px rgba(11, 11, 12, 0.20);
}
.contact-panel::before {
  content: '';
  position: absolute;
  top: -210px;
  left: -160px;
  width: 620px;
  height: 620px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(224, 75, 75, 0.16), transparent 66%);
  pointer-events: none;
}
.contact-panel::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
  background-size: 68px 68px;
  -webkit-mask-image: linear-gradient(135deg, #000, transparent 62%);
  mask-image: linear-gradient(135deg, #000, transparent 62%);
  pointer-events: none;
}
.contact-info { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 16px; }
.contact-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
.contact-card {
  --mx: 50%;
  --my: 50%;
  --rx: 0deg;
  --ry: 0deg;
  --hover-ty: 0px;
  position: relative;
  display: flex;
  gap: 18px;
  overflow: hidden;
  padding: 22px;
  border: 1px solid rgba(255, 255, 255, 0.10);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.045);
  transform: translate3d(0, var(--hover-ty), 0) rotateX(var(--rx)) rotateY(var(--ry));
  transition: transform 0.5s var(--ease), background 0.35s, border-color 0.35s, box-shadow 0.5s;
}
.contact-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(300px circle at var(--mx) var(--my), rgba(224, 75, 75, 0.16), transparent 64%);
  opacity: 0;
  transition: opacity 0.4s;
  pointer-events: none;
}
.contact-card:hover {
  --hover-ty: -4px;
  background: rgba(255, 255, 255, 0.075);
  border-color: rgba(224, 75, 75, 0.44);
  box-shadow: 0 22px 50px rgba(0, 0, 0, 0.24);
}
.contact-card:hover::before { opacity: 1; }
.contact-icon {
  display: grid;
  place-items: center;
  flex: 0 0 48px;
  width: 48px;
  height: 48px;
  border: 1px solid rgba(224, 75, 75, 0.24);
  border-radius: 14px;
  background: rgba(224, 75, 75, 0.12);
  color: var(--red-bright);
  transition: transform 0.4s var(--ease), background 0.3s, color 0.3s;
}
.contact-icon .icon { width: 23px; height: 23px; }
.contact-card:hover .contact-icon { transform: rotate(-5deg) scale(1.05); background: var(--red); color: #fff; }
.contact-body { flex: 1; min-width: 0; }
.contact-title {
  margin-bottom: 8px;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: 0.16em;
  color: #fff;
}
.contact-description {
  margin-bottom: 14px;
  font-size: 0.87rem;
  line-height: 1.65;
  color: var(--gray-3);
}
.contact-value {
  display: inline-block;
  margin-bottom: 14px;
  padding: 7px 10px;
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 7px;
  background: rgba(255, 255, 255, 0.055);
  font-family: 'Courier New', monospace;
  font-size: 0.92rem;
  font-weight: 700;
  color: #fff;
  text-decoration: none;
  word-break: break-all;
  transition: color 0.3s, border-color 0.3s, background 0.3s;
}
.contact-value:hover {
  border-color: var(--red-line);
  background: rgba(224, 75, 75, 0.11);
  color: var(--red-bright);
}
.contact-card .btn {
  min-height: 42px;
  padding: 0 15px;
  font-size: 0.60rem;
}

/* ---------- Footer ---------- */
.footer {
  position: relative;
  z-index: 1;
  overflow: hidden;
  padding: clamp(60px, 8vw, 90px) 0 26px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  background: var(--ink);
  color: #d2d2d7;
}
.footer::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  opacity: 0.6;
}
.footer-glow {
  position: absolute;
  top: -220px;
  right: -120px;
  width: 680px;
  height: 460px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 70, 85, 0.10), transparent 66%);
  pointer-events: none;
}
.footer .container { position: relative; z-index: 1; }
.footer-grid {
  display: grid;
  grid-template-columns: 1.4fr 1fr 1fr;
  gap: 40px;
  margin-bottom: 54px;
}
.footer-brand {
  margin-bottom: 14px;
  font-family: 'Orbitron', sans-serif;
  font-size: 1.55rem;
  font-weight: 900;
  letter-spacing: 0.08em;
  color: #fff;
}
.footer-brand span { color: var(--red-bright); }
.footer-description { max-width: 360px; font-size: 0.91rem; line-height: 1.7; color: var(--gray-2); }
.footer-title {
  margin-bottom: 18px;
  font-family: 'Orbitron', sans-serif;
  font-size: 0.66rem;
  font-weight: 600;
  letter-spacing: 0.18em;
  color: #fff;
}
.footer-links { display: flex; flex-direction: column; gap: 10px; }
.footer-links a {
  position: relative;
  display: inline-block;
  font-size: 0.89rem;
  color: var(--gray-2);
  text-decoration: none;
  transition: color 0.3s, padding-left 0.3s var(--ease);
}
.footer-links a::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 0;
  width: 0;
  height: 1px;
  background: var(--red);
  transition: width 0.3s var(--ease);
}
.footer-links a:hover { color: #fff; padding-left: 10px; }
.footer-links a:hover::before { width: 6px; }
.footer-bottom {
  position: relative;
  z-index: 1;
  padding-top: 22px;
  border-top: 1px solid rgba(255, 255, 255, 0.10);
  text-align: center;
  font-size: 0.79rem;
  color: var(--gray-2);
}
.footer-watermark {
  position: absolute;
  left: 50%;
  bottom: -34px;
  z-index: 0;
  transform: translateX(-50%);
  font-family: 'Orbitron', sans-serif;
  font-size: clamp(4rem, 14vw, 13rem);
  font-weight: 900;
  letter-spacing: 0.04em;
  line-height: 1;
  color: transparent;
  -webkit-text-stroke: 1px rgba(255, 255, 255, 0.045);
  white-space: nowrap;
  pointer-events: none;
  user-select: none;
}

/* ---------- Responsive ---------- */
@media (max-width: 1120px) {
  .cards-grid--free { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .cards-grid--paid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .cards-grid--paid .card,
  .cards-grid--paid .card:nth-child(4),
  .cards-grid--paid .card:nth-child(5) { grid-column: auto; }
  .contact-panel { grid-template-columns: 1fr; }
  .contact-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .footer-grid { grid-template-columns: 1.3fr 1fr 1fr; }
}

@media (max-width: 900px) {
  .navbar,
  .navbar.scrolled { height: var(--nav-h); }
  .nav-links {
    position: fixed;
    top: var(--nav-h);
    left: 0;
    right: 0;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 0;
    padding: 14px 24px 22px;
    border-bottom: 1px solid var(--line);
    background: rgba(255, 255, 255, 0.98);
    -webkit-backdrop-filter: blur(20px);
    backdrop-filter: blur(20px);
    box-shadow: 0 22px 44px rgba(11, 11, 12, 0.08);
    transform: translateY(-12px);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: transform 0.35s var(--ease), opacity 0.35s, visibility 0.35s;
  }
  .js .nav-links.active {
    transform: translateY(0);
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }
  .nav-link {
    padding: 14px 0;
    border-bottom: 1px solid var(--line);
    font-size: 0.98rem;
  }
  .nav-link:last-child { border-bottom: none; }
  .nav-link::after { display: none; }
  .nav-link.active { color: var(--red); }
  .mobile-menu-btn { display: inline-flex; }
  body.menu-open { overflow: hidden; }
  .hero-title { font-size: clamp(3.4rem, 13vw, 7rem); }
  .hero-ring--3 { display: none; }
  .pricing-grid { grid-template-columns: 1fr; max-width: 560px; }
  .pricing-card.featured { --scale: 1; }
  .pricing-card.featured:hover { --scale: 1.015; }
  .footer-grid { grid-template-columns: 1fr 1fr; }
  .footer-col--brand { grid-column: 1 / -1; }
}

@media (max-width: 700px) {
  .section { padding: 72px 0; }
  .section-header { margin-bottom: 36px; }
  .cards-grid--free,
  .cards-grid--paid { grid-template-columns: 1fr; }
  .hero { padding-top: calc(var(--nav-h) + 38px); }
  .hero-title { font-size: clamp(3rem, 15.5vw, 5.4rem); }
  .hero-description { font-size: 0.97rem; }
  .hero-actions { flex-direction: column; align-items: stretch; max-width: 340px; margin: 0 auto; }
  .hero-actions .btn { width: 100%; }
  .hero-cross { display: none; }
  .contact-panel { padding: 22px; border-radius: 24px; }
  .footer-grid { grid-template-columns: 1fr; gap: 30px; }
  .footer-col--brand { grid-column: auto; }
  .footer-bottom { text-align: center; }
}

@media (max-width: 480px) {
  .container { padding: 0 18px; }
  .nav-container { padding: 0 18px; }
  .logo { font-size: 1.12rem; gap: 9px; }
  .logo-mark { width: 18px; height: 18px; }
  .logo-mark::after { inset: 4px; }
  .card { padding: 22px; }
  .pricing-card { padding: 26px 20px; }
  .hero-title { font-size: clamp(2.75rem, 16vw, 4.5rem); }
  .hero-eyebrow { font-size: 0.64rem; letter-spacing: 0.32em; gap: 10px; }
  .hero-eyebrow::before,
  .hero-eyebrow::after { width: 20px; }
  .contact-card { flex-direction: column; }
  .contact-icon { flex-basis: 42px; width: 42px; height: 42px; }
  .featured-badge { font-size: 0.52rem; padding: 7px 13px; }
}

/* ==========================================================================
   DARK RED THEME
   ========================================================================== */
@property --card-glow-angle {
  syntax: '<angle>';
  inherits: false;
  initial-value: 0deg;
}

.skip-link { background: var(--red); color: #fff; box-shadow: 0 10px 30px var(--red-glow); }

/* Navbar */
.navbar {
  background: rgba(7, 5, 7, 0.72);
  border-bottom-color: transparent;
}
.navbar.scrolled {
  background: rgba(7, 5, 7, 0.93);
  border-bottom-color: var(--line);
  box-shadow: 0 14px 40px rgba(0, 0, 0, 0.55);
}
.logo { color: #fff; }
.logo-mark { border-color: rgba(255, 255, 255, 0.9); }
.nav-link { color: var(--gray); }
.nav-link:hover,
.nav-link.active { color: #fff; }
.mobile-menu-btn {
  background: rgba(255, 255, 255, 0.05);
  border-color: var(--line-2);
  color: #fff;
}
.mobile-menu-btn:hover { color: var(--red-bright); }
@media (max-width: 900px) {
  .nav-links {
    background: rgba(8, 5, 7, 0.98);
    border-bottom-color: var(--line);
    box-shadow: 0 24px 54px rgba(0, 0, 0, 0.65);
  }
  .nav-link { border-bottom-color: var(--line); }
  .nav-link.active { color: var(--red-bright); }
}

/* Buttons */
.btn-primary {
  background: linear-gradient(135deg, #ff5a68 0%, #d42338 55%, #b8172b 100%);
  color: #fff;
  border-color: rgba(255, 130, 140, 0.45);
  box-shadow: 0 12px 30px rgba(255, 70, 85, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.18);
}
.btn-primary:hover {
  background: linear-gradient(135deg, #ff7480 0%, #e82a40 55%, #c81a30 100%);
  box-shadow: 0 18px 44px rgba(255, 70, 85, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.22);
}
.btn-secondary {
  background: rgba(255, 255, 255, 0.045);
  color: #fff;
  border-color: var(--line-2);
}
.btn-secondary:hover {
  background: rgba(255, 70, 85, 0.14);
  border-color: var(--red);
  color: #fff;
}
.btn-light {
  background: #fff;
  color: #0b0b0c;
  border-color: #fff;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
}
.btn-light:hover {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
  box-shadow: 0 16px 38px rgba(255, 70, 85, 0.42);
}
.btn-outline-light {
  background: transparent;
  color: #fff;
  border-color: rgba(255, 255, 255, 0.26);
}
.btn-outline-light:hover {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
}

/* Hero */
.hero {
  background:
    radial-gradient(ellipse at 50% 12%, rgba(255, 70, 85, 0.20) 0%, transparent 46%),
    radial-gradient(ellipse at 14% 88%, rgba(118, 18, 34, 0.28) 0%, transparent 56%),
    radial-gradient(ellipse at 88% 70%, rgba(255, 70, 85, 0.09) 0%, transparent 45%),
    linear-gradient(180deg, #0a0608 0%, #0f080b 55%, #080507 100%);
}
.hero::before {
  background-image:
    linear-gradient(to right, rgba(255, 110, 120, 0.055) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
}
.hero::after {
  background: radial-gradient(circle, rgba(255, 70, 85, 0.22) 0%, rgba(140, 20, 36, 0.10) 40%, transparent 68%);
  animation: heroAura 9s ease-in-out infinite alternate;
  will-change: transform, opacity;
}
.hero-eyebrow { color: var(--gray-2); }
.hero-description { color: var(--gray); }
.hero-scroll { color: var(--gray-2); }
.hero-scroll-line { background: rgba(255, 255, 255, 0.14); }
.hero-ring { border-color: rgba(255, 255, 255, 0.075); }
.hero-ring--2 { border-color: rgba(255, 70, 85, 0.18); }
.hero-ring--3 { border-color: rgba(255, 255, 255, 0.06); }
.hero-ring-dot::before {
  box-shadow: 0 0 0 6px rgba(255, 70, 85, 0.12), 0 0 22px rgba(255, 70, 85, 0.8);
}
.hero-cross::before,
.hero-cross::after { background: rgba(255, 255, 255, 0.06); }

/* Sections */
.section-free {
  background:
    radial-gradient(ellipse at 12% 0%, rgba(255, 70, 85, 0.10) 0%, transparent 48%),
    linear-gradient(180deg, #0a0608 0%, #100a0d 100%);
  border-top-color: var(--line);
}
.section-paid {
  background:
    radial-gradient(ellipse at 82% -10%, rgba(255, 70, 85, 0.17) 0%, transparent 52%),
    linear-gradient(180deg, #0a0608 0%, #120a0d 62%, #0b0608 100%);
}
.section-packages {
  background:
    radial-gradient(ellipse at 50% 0%, rgba(255, 70, 85, 0.12) 0%, transparent 54%),
    linear-gradient(180deg, #0c0709 0%, #170b0f 100%);
}
.section-packages::before { border-color: rgba(255, 70, 85, 0.10); }
.section-contact {
  background:
    radial-gradient(ellipse at 84% 14%, rgba(255, 70, 85, 0.16) 0%, transparent 46%),
    radial-gradient(ellipse at 8% 90%, rgba(120, 18, 34, 0.20) 0%, transparent 50%),
    linear-gradient(180deg, #12090c 0%, #0a0608 100%);
}
.section-title { color: #fff; }
.section-subtitle { color: var(--gray); }

/* Cards */
.card,
.pricing-card {
  border-color: var(--line);
  background:
    radial-gradient(ellipse at 100% 0%, rgba(255, 70, 85, 0.10) 0%, transparent 46%),
    linear-gradient(155deg, #171114 0%, #0f0a0c 55%, #130b0e 100%);
  box-shadow: var(--shadow-sm);
}
.card { overflow: hidden; }
.card:hover {
  border-color: var(--red-line);
  box-shadow: var(--shadow-lg);
}
.card-title { color: #fff; }
.card-description { color: var(--gray); }
.card-icon {
  background: rgba(255, 70, 85, 0.13);
  border-color: var(--red-line);
  color: var(--red-bright);
}
.card:hover .card-icon {
  background: var(--red);
  border-color: var(--red);
  color: #fff;
  box-shadow: 0 0 34px rgba(255, 70, 85, 0.45);
}
.card-file {
  background: rgba(255, 255, 255, 0.035);
  border-color: var(--line);
  color: var(--gray);
}
.card:hover .card-file {
  background: rgba(255, 70, 85, 0.10);
  border-color: var(--red-line);
}
.file-badge {
  background: rgba(255, 70, 85, 0.18);
  color: var(--red-bright);
}
.card-category { color: var(--red-bright); }
.card--dark {
  background:
    radial-gradient(ellipse at 100% 0%, rgba(255, 70, 85, 0.16) 0%, transparent 48%),
    linear-gradient(160deg, #160b0f 0%, #0b0709 62%, #120a0d 100%);
  border-color: rgba(255, 70, 85, 0.18);
}
.card--dark .card-description { color: var(--gray); }
.card--dark .card-file { background: rgba(255, 255, 255, 0.035); border-color: var(--line); }
.card--dark .file-badge { background: rgba(255, 255, 255, 0.12); color: #fff; }
.card--dark:hover {
  border-color: rgba(255, 70, 85, 0.55);
  box-shadow: 0 28px 74px rgba(0, 0, 0, 0.55), 0 0 38px rgba(255, 70, 85, 0.20);
}
.card--dark:hover .file-badge { background: var(--red); color: #fff; }

/* Pricing */
.pricing-title,
.price-amount { color: #fff; }
.price-currency,
.pricing-description,
.pricing-features li,
.pricing-note,
.highlight-note { color: var(--gray); }
.pricing-card.featured {
  background:
    radial-gradient(ellipse at 100% 0%, rgba(255, 70, 85, 0.22) 0%, transparent 50%),
    linear-gradient(160deg, #220d14 0%, #12090c 58%, #1b0a10 100%);
  border-color: rgba(255, 70, 85, 0.44);
  box-shadow: 0 34px 88px rgba(0, 0, 0, 0.5), 0 0 44px rgba(255, 70, 85, 0.16);
}
.pricing-card.featured .pricing-description { color: var(--gray); }
.pricing-card.featured .pricing-features li { color: var(--gray-3); border-bottom-color: var(--line); }
.pricing-features li::before {
  background: rgba(255, 70, 85, 0.14);
  border-color: var(--red-line);
  color: var(--red-bright);
}
.pricing-card.featured .pricing-features li::before {
  background: rgba(255, 70, 85, 0.16);
  border-color: rgba(255, 70, 85, 0.3);
  color: var(--red-bright);
}
.highlight-box {
  background: rgba(255, 70, 85, 0.10);
  border-color: rgba(255, 70, 85, 0.26);
}
.highlight-box strong { color: var(--red-bright); }
.pricing-card.featured .highlight-box {
  background: rgba(255, 70, 85, 0.13);
  border-color: rgba(255, 70, 85, 0.3);
}
.pricing-card.featured .pricing-note { color: var(--gray-2); }

/* Contact */
.contact-panel {
  grid-template-columns: 1fr;
  gap: 0;
  border: 1px solid rgba(255, 70, 85, 0.18);
  background:
    radial-gradient(ellipse at 0% 0%, rgba(255, 70, 85, 0.22) 0%, transparent 52%),
    linear-gradient(135deg, #1d0c11 0%, #10080b 58%, #1a0a0f 100%);
  box-shadow: 0 42px 100px rgba(0, 0, 0, 0.55), 0 0 60px rgba(255, 70, 85, 0.08);
}
.contact-panel::before {
  background: radial-gradient(circle, rgba(255, 70, 85, 0.24) 0%, transparent 66%);
}
.contact-cards {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 20px;
}
.contact-card {
  padding: 28px;
  border-color: rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.04);
}
.contact-card:hover {
  background: rgba(255, 70, 85, 0.08);
  border-color: rgba(255, 70, 85, 0.5);
  box-shadow: 0 24px 54px rgba(0, 0, 0, 0.42), 0 0 36px rgba(255, 70, 85, 0.16);
}
.contact-icon {
  flex: 0 0 56px;
  width: 56px;
  height: 56px;
  border-color: rgba(255, 70, 85, 0.3);
  background: rgba(255, 70, 85, 0.15);
  color: var(--red-bright);
}
.contact-title { font-size: 0.9rem; color: #fff; }
.contact-description { color: var(--gray); }
.contact-body {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  flex: 1;
}
.contact-body .btn { margin-top: auto; }
.contact-value {
  background: rgba(255, 255, 255, 0.05);
  border-color: rgba(255, 255, 255, 0.12);
  color: #fff;
}
.contact-value:hover {
  background: rgba(255, 70, 85, 0.13);
  border-color: var(--red-line);
  color: var(--red-bright);
}
@media (max-width: 820px) {
  .contact-cards { grid-template-columns: 1fr; }
}

/* Animated red glow border on every card */
.card::after,
.pricing-card::after,
.contact-card::after {
  content: '';
  position: absolute;
  inset: 0;
  left: 0;
  right: 0;
  top: 0;
  width: auto;
  height: auto;
  z-index: 3;
  border-radius: inherit;
  padding: 1px;
  background: conic-gradient(from var(--card-glow-angle),
    transparent 0deg,
    transparent 246deg,
    rgba(255, 70, 85, 0.00) 262deg,
    rgba(255, 70, 85, 0.90) 310deg,
    rgba(255, 150, 158, 0.55) 333deg,
    transparent 360deg);
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  animation: cardGlowSpin 6s linear infinite;
  opacity: 0.55;
  transform: none;
  transition: opacity 0.4s ease;
  pointer-events: none;
}
.card:hover::after,
.pricing-card:hover::after,
.contact-card:hover::after {
  opacity: 1;
  transform: none;
  animation-duration: 2.8s;
}
@keyframes cardGlowSpin {
  to { --card-glow-angle: 360deg; }
}

/* Footer */
.footer {
  background:
    radial-gradient(ellipse at 86% 0%, rgba(255, 70, 85, 0.12) 0%, transparent 48%),
    #060406;
}

/* ---------- Reduced motion ---------- */
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
  .js [data-reveal] {
    opacity: 1 !important;
    translate: none !important;
    scale: 1 !important;
  }
  .pricing-features li { opacity: 1 !important; transform: none !important; }
  .bg-canvas,
  .bg-glow { display: none !important; }
  .bg-grid,
  .bg-orb { animation: none !important; }
  .hero-eyebrow,
  .hero-letter,
  .hero-word--outline,
  .hero-description,
  .hero-actions,
  .hero-scroll {
    opacity: 1 !important;
    translate: none !important;
    transform: none !important;
    scale: 1 !important;
    animation: none !important;
  }
  .hero-word--outline { filter: none !important; }
  .hero-title:hover .hero-letter { scale: 1 !important; }
  .card:hover,
  .pricing-card:hover,
  .contact-card:hover { --hover-ty: 0px; --rx: 0deg; --ry: 0deg; --scale: 1; }
}


/* ==========================================================================
   EMAX DEV — 2026 VISUAL REFINEMENT
   Black / near-black foundation, light-blue accent, minimal soft red.
   This block intentionally overrides the previous theme without changing
   the project structure or any working behaviour.
   ========================================================================== */
:root {
  --white: #0d121a;
  --paper: #070a0f;
  --paper-2: #0d121a;
  --ink: #05070b;
  --ink-2: #0a0e14;
  --ink-3: #111821;
  --bg: #04060a;
  --bg-2: #080c12;
  --bg-red: #0c090d;
  --text: #f2f6fb;
  --gray: #9aa6b5;
  --gray-2: #6f7b8a;
  --gray-3: #c2ccd8;
  --line: rgba(255, 255, 255, 0.075);
  --line-2: rgba(255, 255, 255, 0.14);
  --blue: #8fc9ff;
  --blue-bright: #d7ecff;
  --blue-soft: rgba(143, 201, 255, 0.09);
  --blue-line: rgba(143, 201, 255, 0.25);
  --blue-glow: rgba(143, 201, 255, 0.18);
  --red: #ff5b6b;
  --red-bright: #ff9aa4;
  --red-soft: rgba(255, 91, 107, 0.08);
  --red-line: rgba(255, 91, 107, 0.24);
  --red-glow: rgba(255, 91, 107, 0.16);
  --radius-sm: 12px;
  --radius: 20px;
  --radius-lg: 28px;
  --radius-xl: 34px;
  --shadow-sm: 0 22px 54px rgba(0, 0, 0, 0.42);
  --shadow-md: 0 28px 68px rgba(0, 0, 0, 0.5);
  --shadow-lg: 0 38px 90px rgba(0, 0, 0, 0.58), 0 0 36px rgba(143, 201, 255, 0.08);
  --ease: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-2: cubic-bezier(0.22, 0.61, 0.36, 1);
  --nav-h: 76px;
  --container: 1280px;
}

html { background: #04060a; }
body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  color: var(--text);
  background: transparent;
  font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
  text-rendering: optimizeLegibility;
}
h1, h2, h3, h4, h5, h6 { font-family: 'Sora', 'Inter', sans-serif; }
::selection { background: rgba(143, 201, 255, 0.88); color: #04060a; }
:focus-visible { outline-color: var(--blue); }

::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #04060a; }
::-webkit-scrollbar-thumb { background: #1b2734; border-radius: 999px; border: 2px solid #04060a; }
::-webkit-scrollbar-thumb:hover { background: #2a3b4e; }

.icon { width: 24px; height: 24px; }

/* ---------- Page chrome ---------- */
.scroll-progress {
  height: 2px;
  background: linear-gradient(90deg, transparent 0%, var(--blue) 38%, var(--blue-bright) 82%, var(--red) 100%);
  box-shadow: 0 0 18px rgba(143, 201, 255, 0.35);
}
.skip-link { background: var(--blue); color: #04060a; box-shadow: 0 12px 32px rgba(143, 201, 255, 0.22); }

/* ---------- Navbar ---------- */
.navbar { background: rgba(5, 7, 11, 0.62); }
.navbar.scrolled {
  background: rgba(5, 7, 11, 0.92);
  border-bottom-color: var(--line);
  box-shadow: 0 18px 46px rgba(0, 0, 0, 0.52);
}
.logo {
  font-family: 'Sora', sans-serif;
  font-weight: 600;
  letter-spacing: 0.055em;
  color: #fff;
}
.logo-mark { border-color: rgba(255, 255, 255, 0.82); }
.logo-mark::after { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); }
.logo span { color: var(--blue); }
.nav-link {
  font-family: 'Sora', sans-serif;
  font-size: 0.78rem;
  font-weight: 500;
  letter-spacing: 0.045em;
  color: #8e9bab;
}
.nav-link:hover, .nav-link.active { color: #fff; }
.nav-link::after { height: 1px; background: var(--blue); }
.mobile-menu-btn {
  background: rgba(255, 255, 255, 0.045);
  border-color: var(--line-2);
  color: #fff;
}
.mobile-menu-btn:hover { color: var(--blue); border-color: var(--blue-line); }
@media (max-width: 900px) {
  .nav-links { background: #05070b; border-bottom-color: var(--line); box-shadow: 0 24px 54px rgba(0, 0, 0, 0.65); }
  .nav-link { border-bottom-color: var(--line); }
  .nav-link.active { color: var(--blue); }
}

/* ---------- Buttons ---------- */
.btn {
  min-height: 50px;
  padding: 0 24px;
  border-radius: 12px;
  font-family: 'Sora', sans-serif;
  font-size: 0.68rem;
  font-weight: 600;
  letter-spacing: 0.09em;
}
.btn-primary {
  background: #f3f9ff;
  color: #05070b;
  border-color: #f3f9ff;
  box-shadow: 0 14px 34px rgba(143, 201, 255, 0.14), inset 0 1px 0 #ffffff;
}
.btn-primary:hover {
  background: var(--blue-bright);
  border-color: var(--blue-bright);
  color: #05070b;
  box-shadow: 0 20px 46px rgba(143, 201, 255, 0.28), inset 0 1px 0 #ffffff;
}
.btn-secondary {
  background: rgba(255, 255, 255, 0.035);
  color: #fff;
  border-color: rgba(255, 255, 255, 0.18);
}
.btn-secondary:hover {
  background: rgba(143, 201, 255, 0.09);
  border-color: var(--blue-line);
  color: #fff;
  box-shadow: 0 12px 30px rgba(143, 201, 255, 0.08);
}
.btn-light {
  background: #f7fbff;
  color: #05070b;
  border-color: #f7fbff;
  box-shadow: 0 14px 34px rgba(0, 0, 0, 0.3);
}
.btn-light:hover {
  background: var(--blue-bright);
  border-color: var(--blue-bright);
  color: #05070b;
  box-shadow: 0 18px 40px rgba(143, 201, 255, 0.24);
}
.btn-outline-light {
  background: transparent;
  color: #eef6ff;
  border-color: rgba(255, 255, 255, 0.22);
}
.btn-outline-light:hover {
  background: rgba(143, 201, 255, 0.1);
  border-color: var(--blue-line);
  color: #fff;
}
.btn-premium {
  background: linear-gradient(135deg, #ffffff 0%, #e8f5ff 52%, #cfe9ff 100%);
  color: #05070b;
  border-color: rgba(255, 255, 255, 0.9);
  box-shadow: 0 14px 34px rgba(143, 201, 255, 0.16);
}
.btn-premium:hover {
  background: #ffffff;
  color: #05070b;
  border-color: #ffffff;
  box-shadow: 0 20px 48px rgba(143, 201, 255, 0.3);
}

/* ---------- Animated background ---------- */
.bg-layer { z-index: 0; }
.bg-grid {
  z-index: 0;
  opacity: 0.62;
  background-image:
    linear-gradient(to right, rgba(143, 201, 255, 0.045) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.028) 1px, transparent 1px);
  background-size: 84px 84px;
  animation-duration: 42s;
}
.bg-canvas { z-index: 1; opacity: 0.96; }
.bg-glow {
  z-index: 2;
  width: 780px;
  height: 780px;
  background: radial-gradient(circle, rgba(143, 201, 255, 0.15) 0%, rgba(143, 201, 255, 0.05) 38%, transparent 68%);
  filter: blur(8px);
  mix-blend-mode: screen;
}
.bg-orb { z-index: 0; opacity: 0.5; filter: blur(72px); }
.bg-orb--red { background: radial-gradient(circle, rgba(255, 91, 107, 0.15), transparent 68%); }
.bg-orb--dark { background: radial-gradient(circle, rgba(24, 60, 98, 0.34), transparent 68%); }
.bg-orb--soft { background: radial-gradient(circle, rgba(143, 201, 255, 0.16), transparent 68%); }
.bg-orb--blue { background: radial-gradient(circle, rgba(74, 154, 232, 0.22), transparent 68%); }
.bg-orb--steel { background: radial-gradient(circle, rgba(202, 226, 255, 0.11), transparent 68%); }

/* ---------- Hero ---------- */
.hero {
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  align-items: center;
  padding: calc(var(--nav-h) + 54px) 0 74px;
  text-align: left;
  background:
    radial-gradient(ellipse at 74% 24%, rgba(143, 201, 255, 0.11) 0%, transparent 48%),
    radial-gradient(ellipse at 10% 86%, rgba(255, 91, 107, 0.055) 0%, transparent 46%),
    linear-gradient(180deg, rgba(4, 6, 10, 0.58) 0%, rgba(4, 6, 10, 0.78) 58%, rgba(4, 6, 10, 0.94) 100%);
}
.hero::before {
  background-image:
    linear-gradient(to right, rgba(143, 201, 255, 0.04) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.028) 1px, transparent 1px);
  background-size: 84px 84px;
  opacity: 0.65;
}
.hero::after {
  top: -18%;
  width: min(72vw, 980px);
  height: min(72vw, 980px);
  background: radial-gradient(circle, rgba(143, 201, 255, 0.15) 0%, rgba(255, 91, 107, 0.05) 44%, transparent 70%);
  opacity: 0.85;
  animation: heroAura 12s ease-in-out infinite alternate;
}
.hero-shell {
  position: relative;
  z-index: 3;
  display: grid;
  grid-template-columns: minmax(0, 1.02fr) minmax(420px, 0.88fr);
  gap: clamp(36px, 6vw, 84px);
  align-items: center;
}
.hero-copy { max-width: 690px; }
.hero-kicker {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 26px;
  font-family: 'Sora', sans-serif;
  font-size: 0.63rem;
  font-weight: 500;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #b9c5d4;
  opacity: 0;
  animation: heroRise 0.8s var(--ease) 0.08s forwards;
}
.hero-kicker-dot {
  width: 6px;
  height: 6px;
  flex: none;
  border-radius: 50%;
  background: var(--blue);
  box-shadow: 0 0 0 5px rgba(143, 201, 255, 0.08), 0 0 16px rgba(143, 201, 255, 0.65);
}
.hero-kicker-sep { width: 20px; height: 1px; background: linear-gradient(90deg, rgba(143, 201, 255, 0.55), transparent); }
.hero-heading {
  margin: 0 0 28px;
  font-family: 'Sora', sans-serif;
  font-weight: 600;
  line-height: 0.94;
  letter-spacing: -0.06em;
  color: #fff;
  opacity: 0;
  animation: heroRise 1s var(--ease) 0.16s forwards;
}
.hero-heading-top {
  display: block;
  margin-bottom: 0.42em;
  font-size: clamp(1.05rem, 1.8vw, 1.45rem);
  font-weight: 400;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #9aa6b5;
}
.hero-heading-brand {
  display: block;
  font-size: clamp(3.4rem, 7.4vw, 6.5rem);
  font-weight: 600;
  line-height: 0.92;
  letter-spacing: -0.07em;
  background: linear-gradient(112deg, #ffffff 0%, #f5faff 38%, #d1e9ff 64%, #8fc9ff 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  -webkit-text-fill-color: transparent;
  filter: drop-shadow(0 16px 44px rgba(143, 201, 255, 0.12));
}
.hero-heading-rule {
  display: block;
  width: 92px;
  height: 2px;
  margin-top: 22px;
  border-radius: 2px;
  background: linear-gradient(90deg, var(--blue), rgba(255, 91, 107, 0.6), transparent);
}
.hero-lead {
  max-width: 570px;
  margin: 0 0 30px;
  font-size: clamp(0.96rem, 1.2vw, 1.06rem);
  line-height: 1.78;
  color: #a7b3c1;
  opacity: 0;
  animation: heroRise 0.9s var(--ease) 0.3s forwards;
}
.hero-lead strong { color: #e8f3ff; font-weight: 600; }
.hero-actions {
  display: flex;
  justify-content: flex-start;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 34px;
  opacity: 0;
  animation: heroRise 0.9s var(--ease) 0.4s forwards;
}
.hero-actions .btn { min-width: 184px; }
.hero-signature {
  display: flex;
  align-items: center;
  gap: 14px;
  font-family: 'Sora', sans-serif;
  font-size: 0.66rem;
  letter-spacing: 0.055em;
  line-height: 1.5;
  color: #748191;
  opacity: 0;
  animation: heroRise 0.9s var(--ease) 0.5s forwards;
}
.hero-signature-line { width: 36px; height: 1px; flex: none; background: linear-gradient(90deg, var(--blue), transparent); }
.hero-signature strong { color: #d8e8f8; font-weight: 600; letter-spacing: 0.08em; }
.hero-signature em { font-style: normal; color: var(--blue); }

.hero-panel {
  position: relative;
  overflow: hidden;
  padding: clamp(20px, 2.4vw, 30px);
  border: 1px solid rgba(255, 255, 255, 0.11);
  border-radius: 28px;
  background:
    radial-gradient(ellipse at 100% 0%, rgba(143, 201, 255, 0.08) 0%, transparent 46%),
    linear-gradient(158deg, rgba(16, 22, 32, 0.92) 0%, rgba(7, 10, 15, 0.94) 62%, rgba(12, 8, 13, 0.92) 100%);
  box-shadow: 0 40px 100px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.06);
  -webkit-backdrop-filter: blur(18px);
  backdrop-filter: blur(18px);
  opacity: 0;
  animation: heroPanelIn 1.1s var(--ease) 0.32s forwards;
}
.hero-panel::before {
  content: '';
  position: absolute;
  top: -130px;
  right: -100px;
  width: 330px;
  height: 330px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(143, 201, 255, 0.17), transparent 68%);
  pointer-events: none;
}
.hero-panel::after {
  content: '';
  position: absolute;
  bottom: -130px;
  left: -90px;
  width: 300px;
  height: 300px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 91, 107, 0.08), transparent 68%);
  pointer-events: none;
}
.hero-panel-top {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.hero-panel-kicker {
  display: block;
  margin-bottom: 8px;
  font-family: 'Sora', sans-serif;
  font-size: 0.58rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--blue);
}
.hero-panel-title {
  font-family: 'Sora', sans-serif;
  font-size: 1.18rem;
  font-weight: 500;
  line-height: 1.35;
  letter-spacing: -0.02em;
  color: #fff;
}
.hero-panel-count {
  font-family: 'Sora', sans-serif;
  font-size: 2.4rem;
  font-weight: 300;
  line-height: 1;
  letter-spacing: -0.06em;
  color: rgba(255, 255, 255, 0.22);
}
.hero-services {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 5px;
}
.hero-service {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 11px 10px;
  border: 1px solid transparent;
  border-radius: 13px;
  transition: background 0.35s, border-color 0.35s, transform 0.35s var(--ease);
}
.hero-service:hover {
  background: rgba(143, 201, 255, 0.06);
  border-color: rgba(143, 201, 255, 0.16);
  transform: translateY(-2px);
}
.hero-service-icon {
  display: grid;
  place-items: center;
  flex: 0 0 36px;
  width: 36px;
  height: 36px;
  border: 1px solid rgba(143, 201, 255, 0.22);
  border-radius: 10px;
  background: rgba(143, 201, 255, 0.08);
  color: var(--blue);
  transition: background 0.35s, color 0.35s, border-color 0.35s;
}
.hero-service:hover .hero-service-icon {
  background: rgba(143, 201, 255, 0.16);
  border-color: rgba(143, 201, 255, 0.4);
  color: var(--blue-bright);
}
.hero-service-icon .icon { width: 18px; height: 18px; }
.hero-service-text { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.hero-service-text strong {
  font-family: 'Sora', sans-serif;
  font-size: 0.78rem;
  font-weight: 500;
  line-height: 1.3;
  letter-spacing: -0.01em;
  color: #eff6ff;
}
.hero-service-text small { font-size: 0.66rem; line-height: 1.35; color: #778493; }
.hero-panel-foot {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 9px;
  margin-top: 20px;
  padding-top: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  font-size: 0.68rem;
  line-height: 1.45;
  color: #8c98a7;
}
.hero-status-dot {
  width: 6px;
  height: 6px;
  flex: none;
  border-radius: 50%;
  background: var(--blue);
  box-shadow: 0 0 12px rgba(143, 201, 255, 0.85);
  animation: statusPulse 2.8s ease-in-out infinite;
}

.hero-visual { z-index: 1; opacity: 0.9; }
.hero-aura {
  position: absolute;
  top: 50%;
  right: 6%;
  width: min(44vw, 520px);
  aspect-ratio: 1;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(143, 201, 255, 0.13), rgba(255, 91, 107, 0.035) 45%, transparent 70%);
  filter: blur(20px);
  transform: translateY(-50%);
  animation: auraFloat 10s ease-in-out infinite alternate;
  pointer-events: none;
}
.hero-ring { border-color: rgba(255, 255, 255, 0.055); }
.hero-ring--2 { border-color: rgba(143, 201, 255, 0.16); }
.hero-ring--3 { border-color: rgba(255, 255, 255, 0.05); }
.hero-ring-dot::before {
  background: var(--blue);
  box-shadow: 0 0 0 6px rgba(143, 201, 255, 0.08), 0 0 26px rgba(143, 201, 255, 0.8);
}
.hero-cross::before, .hero-cross::after { background: rgba(255, 255, 255, 0.045); }
.hero-scroll {
  left: 50%;
  bottom: 22px;
  z-index: 3;
  gap: 9px;
  transform: translateX(-50%);
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: #667383;
  text-decoration: none;
  opacity: 0;
  animation: heroRise 0.8s var(--ease) 0.66s forwards;
  transition: color 0.3s;
}
.hero-scroll:hover { color: var(--blue); }
.hero-scroll-line { width: 1px; height: 40px; background: rgba(255, 255, 255, 0.12); }
.hero-scroll-line::after { width: 1px; background: linear-gradient(180deg, transparent, var(--blue)); }
.hero-scroll .icon { width: 13px; height: 13px; color: var(--blue); }

@keyframes heroRise {
  from { opacity: 0; transform: translateY(22px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes heroPanelIn {
  from { opacity: 0; transform: translateY(30px) scale(0.97); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes auraFloat {
  from { opacity: 0.7; transform: translateY(-50%) scale(0.96); }
  to { opacity: 1; transform: translateY(-53%) scale(1.06); }
}
@keyframes statusPulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.42; }
}

/* ---------- Section language ---------- */
.section { padding: clamp(84px, 9vw, 128px) 0; }
.section-header { margin-bottom: clamp(38px, 5vw, 60px); }
.section-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  margin-bottom: 16px;
  font-family: 'Sora', sans-serif;
  font-size: 0.58rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--blue);
}
.section-eyebrow::before {
  content: '';
  width: 18px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--blue));
}
.section-header::before { width: 44px; height: 2px; background: linear-gradient(90deg, var(--blue), rgba(255, 91, 107, 0.55)); }
.section-title {
  margin-bottom: 16px;
  font-family: 'Sora', sans-serif;
  font-size: clamp(2rem, 4.2vw, 3.25rem);
  font-weight: 600;
  letter-spacing: -0.045em;
  line-height: 1.05;
  color: #fff;
}
.section-title span { color: var(--blue); }
.section-title span::after { background: linear-gradient(90deg, rgba(143, 201, 255, 0.42), transparent); }
.section-subtitle { color: #9aa6b5; font-size: clamp(0.95rem, 1.2vw, 1.04rem); line-height: 1.75; }

.section-free {
  background:
    radial-gradient(ellipse at 12% 0%, rgba(143, 201, 255, 0.055) 0%, transparent 44%),
    linear-gradient(180deg, rgba(6, 9, 14, 0.82) 0%, rgba(5, 7, 11, 0.92) 100%);
  border-top: 1px solid var(--line);
}
.section-paid {
  background:
    radial-gradient(ellipse at 16% 0%, rgba(143, 201, 255, 0.08) 0%, transparent 50%),
    radial-gradient(ellipse at 92% 82%, rgba(255, 91, 107, 0.07) 0%, transparent 55%),
    linear-gradient(180deg, rgba(4, 6, 10, 0.88) 0%, rgba(3, 5, 8, 0.94) 100%);
}
.section-paid::before {
  background-image:
    linear-gradient(to right, rgba(143, 201, 255, 0.045) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
  background-size: 84px 84px;
}
.section-paid::after {
  top: -180px;
  right: -120px;
  width: 520px;
  height: 520px;
  background: radial-gradient(circle, rgba(255, 91, 107, 0.11), transparent 66%);
}
.section-paid .section-title span { color: var(--blue); }
.section-paid .section-header::before { background: linear-gradient(90deg, var(--blue), rgba(255, 91, 107, 0.55)); }
.section-paid .section-subtitle { color: #9aa6b5; }
.section-packages {
  background:
    radial-gradient(ellipse at 50% 0%, rgba(143, 201, 255, 0.08) 0%, transparent 52%),
    linear-gradient(180deg, rgba(5, 7, 11, 0.86) 0%, rgba(4, 6, 9, 0.94) 100%);
}
.section-packages::before { border-color: rgba(143, 201, 255, 0.08); }
.section-contact {
  background:
    radial-gradient(ellipse at 85% 12%, rgba(143, 201, 255, 0.07) 0%, transparent 48%),
    radial-gradient(ellipse at 8% 88%, rgba(255, 91, 107, 0.05) 0%, transparent 48%),
    linear-gradient(180deg, rgba(6, 9, 14, 0.84) 0%, rgba(4, 6, 9, 0.94) 100%);
}

/* ---------- Free tools cards ---------- */
.cards-grid--free { gap: 22px; }
.card--free {
  padding: 0;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 22px;
  background: linear-gradient(160deg, #0c1118 0%, #070a0f 60%, #0b0d13 100%);
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
}
.card--free::before {
  background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 50%), rgba(143, 201, 255, 0.1), transparent 60%);
}
.card--free:hover {
  border-color: rgba(143, 201, 255, 0.32);
  box-shadow: 0 34px 80px rgba(0, 0, 0, 0.55), 0 0 30px rgba(143, 201, 255, 0.08);
}
.card-media {
  position: relative;
  margin: 0;
  aspect-ratio: 16 / 10;
  overflow: hidden;
  background: #05070b;
}
.card-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: grayscale(0.38) saturate(0.72) brightness(0.78) contrast(1.06);
  transform: scale(1.01);
  transition: transform 0.9s var(--ease), filter 0.6s ease;
}
.card-media-shade {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(5, 7, 11, 0.04) 0%, rgba(5, 7, 11, 0.18) 44%, rgba(5, 7, 11, 0.92) 100%),
    linear-gradient(135deg, rgba(35, 116, 184, 0.24) 0%, rgba(255, 91, 107, 0.045) 100%);
  pointer-events: none;
}
.card-media::after {
  content: '';
  position: absolute;
  inset: 0;
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04), inset 0 -42px 60px rgba(5, 7, 11, 0.55);
  pointer-events: none;
}
.card--free:hover .card-media img {
  transform: scale(1.055);
  filter: grayscale(0.28) saturate(0.88) brightness(0.9) contrast(1.06);
}
.card-media .card-category {
  position: absolute;
  top: 14px;
  left: 14px;
  z-index: 3;
  display: inline-flex;
  align-items: center;
  padding: 6px 10px;
  border: 1px solid rgba(143, 201, 255, 0.2);
  border-radius: 999px;
  background: rgba(5, 8, 12, 0.62);
  -webkit-backdrop-filter: blur(12px);
  backdrop-filter: blur(12px);
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--blue-bright);
  text-align: left;
}
.card-media-index {
  position: absolute;
  top: 15px;
  right: 14px;
  z-index: 3;
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 500;
  letter-spacing: 0.14em;
  color: rgba(255, 255, 255, 0.48);
}
.card-media-reticle {
  position: absolute;
  right: 14px;
  bottom: 14px;
  z-index: 3;
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border: 1px solid rgba(143, 201, 255, 0.3);
  border-radius: 50%;
  background: rgba(5, 8, 12, 0.55);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
  color: var(--blue);
}
.card-media-reticle .icon { width: 17px; height: 17px; }
.card-body { display: flex; flex-direction: column; flex: 1; padding: 22px 24px 24px; }
.card--free .card-title {
  margin-bottom: 9px;
  font-family: 'Sora', sans-serif;
  font-size: 1.14rem;
  font-weight: 600;
  line-height: 1.3;
  letter-spacing: -0.02em;
  color: #fff;
}
.card--free .card-description {
  flex: 1;
  margin-bottom: 18px;
  font-size: 0.89rem;
  line-height: 1.68;
  color: #a4afbd;
}
.card--free .card-file {
  margin-bottom: 13px;
  padding: 9px 11px;
  border: 1px solid rgba(255, 255, 255, 0.075);
  border-radius: 9px;
  background: rgba(255, 255, 255, 0.028);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.71rem;
  color: #8e9baa;
}
.card--free:hover .card-file {
  background: rgba(143, 201, 255, 0.055);
  border-color: rgba(143, 201, 255, 0.16);
}
.card--free .file-badge {
  background: rgba(143, 201, 255, 0.11);
  color: var(--blue-bright);
  font-family: 'Sora', sans-serif;
}
.card--free .btn-card { min-height: 46px; font-size: 0.63rem; }
.card--free::after,
.pricing-card::after,
.contact-card::after,
.premium-card::after {
  background: conic-gradient(from var(--card-glow-angle),
    transparent 0deg,
    transparent 250deg,
    rgba(143, 201, 255, 0.0) 266deg,
    rgba(143, 201, 255, 0.72) 310deg,
    rgba(255, 91, 107, 0.34) 338deg,
    transparent 360deg);
  opacity: 0.42;
}
.card--free:hover::after,
.pricing-card:hover::after,
.contact-card:hover::after,
.premium-card:hover::after { opacity: 0.9; }
.premium-card::after {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 4;
  border-radius: inherit;
  padding: 1px;
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  animation: cardGlowSpin 7s linear infinite;
  pointer-events: none;
}
.premium-card:hover::after { animation-duration: 3.2s; }

/* ---------- Premium section ---------- */
.section-paid .section-header { margin-bottom: clamp(28px, 4vw, 44px); }
.premium-meta {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px 22px;
  margin: -18px 0 34px;
  font-family: 'Sora', sans-serif;
  font-size: 0.57rem;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #758291;
}
.premium-meta span { display: inline-flex; align-items: center; gap: 8px; }
.premium-meta span::before {
  content: '';
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: var(--blue);
  box-shadow: 0 0 8px rgba(143, 201, 255, 0.7);
}
.premium-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 22px;
  align-items: stretch;
}
.premium-card {
  --mx: 50%;
  --my: 50%;
  --rx: 0deg;
  --ry: 0deg;
  --hover-ty: 0px;
  --scale: 1;
  position: relative;
  isolation: isolate;
  grid-column: span 2;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 24px;
  background:
    radial-gradient(ellipse at 100% 0%, rgba(255, 91, 107, 0.055) 0%, transparent 46%),
    linear-gradient(158deg, #0c1119 0%, #070a0f 55%, #0d0910 100%);
  box-shadow: 0 26px 64px rgba(0, 0, 0, 0.48);
  transform: translate3d(0, var(--hover-ty), 0) scale(var(--scale)) rotateX(var(--rx)) rotateY(var(--ry));
  transform-style: preserve-3d;
  transition: transform 0.55s var(--ease), border-color 0.4s, box-shadow 0.55s var(--ease);
}
.premium-card--feature {
  grid-column: span 4;
  display: grid;
  grid-template-columns: 1.04fr 0.96fr;
  min-height: 396px;
}
.premium-card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 1;
  background: radial-gradient(430px circle at var(--mx) var(--my), rgba(143, 201, 255, 0.11), transparent 60%);
  opacity: 0;
  transition: opacity 0.45s;
  pointer-events: none;
}
.premium-card:hover {
  --hover-ty: -9px;
  border-color: rgba(143, 201, 255, 0.34);
  box-shadow: 0 38px 86px rgba(0, 0, 0, 0.62), 0 0 46px rgba(143, 201, 255, 0.09), 0 0 0 1px rgba(255, 91, 107, 0.06);
}
.premium-card:hover::before { opacity: 1; }
.premium-media {
  position: relative;
  z-index: 2;
  min-height: 190px;
  overflow: hidden;
  background: #05070b;
  border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}
.premium-card--feature .premium-media { min-height: 100%; border-bottom: 0; border-right: 1px solid rgba(255, 255, 255, 0.07); }
.premium-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: grayscale(0.28) saturate(0.78) brightness(0.7) contrast(1.08);
  transform: scale(1.01);
  transition: transform 0.9s var(--ease), filter 0.6s ease;
}
.premium-media::after {
  content: '';
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(4, 6, 10, 0.02) 0%, rgba(4, 6, 10, 0.22) 48%, rgba(4, 6, 10, 0.85) 100%),
    linear-gradient(135deg, rgba(43, 128, 196, 0.2) 0%, rgba(255, 91, 107, 0.06) 100%);
  pointer-events: none;
}
.premium-card:hover .premium-media img {
  transform: scale(1.06);
  filter: grayscale(0.16) saturate(0.92) brightness(0.82) contrast(1.08);
}
.premium-flag {
  position: absolute;
  top: 15px;
  left: 15px;
  z-index: 3;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 10px;
  border: 1px solid rgba(255, 91, 107, 0.28);
  border-radius: 999px;
  background: rgba(5, 8, 12, 0.62);
  -webkit-backdrop-filter: blur(12px);
  backdrop-filter: blur(12px);
  font-family: 'Sora', sans-serif;
  font-size: 0.53rem;
  font-weight: 500;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: #ffb7bf;
}
.premium-flag .icon { width: 9px; height: 9px; }
.premium-body {
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 22px 24px 24px;
}
.premium-card--feature .premium-body { padding: 28px 30px 30px; }
.premium-topline {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 15px;
}
.premium-index {
  font-family: 'Sora', sans-serif;
  font-size: 0.58rem;
  font-weight: 500;
  letter-spacing: 0.16em;
  color: rgba(255, 255, 255, 0.34);
}
.premium-badge {
  gap: 5px;
  padding: 5px 9px;
  border: 1px solid rgba(255, 91, 107, 0.26);
  background: linear-gradient(135deg, rgba(255, 91, 107, 0.14), rgba(143, 201, 255, 0.06));
  color: #ffb7bf;
  box-shadow: none;
  font-family: 'Sora', sans-serif;
  font-size: 0.51rem;
  font-weight: 500;
  letter-spacing: 0.12em;
}
.premium-badge .icon { width: 9px; height: 9px; }
.premium-title {
  margin-bottom: 10px;
  font-family: 'Sora', sans-serif;
  font-size: 1.17rem;
  font-weight: 600;
  line-height: 1.3;
  letter-spacing: -0.02em;
  color: #fff;
}
.premium-card--feature .premium-title { font-size: clamp(1.5rem, 2.2vw, 1.9rem); letter-spacing: -0.035em; }
.premium-title--long { font-size: 1rem; line-height: 1.4; }
.premium-description {
  flex: 1;
  margin-bottom: 20px;
  font-size: 0.87rem;
  line-height: 1.67;
  color: #a5b0be;
}
.premium-card--feature .premium-description { font-size: 0.93rem; }
.premium-footer { display: flex; flex-direction: column; gap: 11px; margin-top: auto; }
.premium-file {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 0;
  padding: 9px 11px;
  border: 1px solid rgba(255, 255, 255, 0.075);
  border-radius: 9px;
  background: rgba(255, 255, 255, 0.028);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.67rem;
  color: #8894a3;
}
.premium-file .icon { width: 12px; height: 12px; flex: none; color: var(--blue); }
.premium-file span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.premium-footer .btn { width: 100%; min-height: 45px; font-size: 0.62rem; }

/* ---------- Pricing ---------- */
.pricing-grid { gap: 24px; max-width: 1040px; }
.pricing-card {
  padding: clamp(28px, 3.6vw, 42px);
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 28px;
  background:
    radial-gradient(ellipse at 100% 0%, rgba(143, 201, 255, 0.055) 0%, transparent 46%),
    linear-gradient(158deg, #0c1119 0%, #070a0f 58%, #0c0910 100%);
  box-shadow: 0 26px 64px rgba(0, 0, 0, 0.42);
}
.pricing-card::before { background: radial-gradient(460px circle at var(--mx) var(--my), rgba(143, 201, 255, 0.1), transparent 64%); }
.pricing-card:hover {
  border-color: rgba(143, 201, 255, 0.3);
  box-shadow: 0 36px 86px rgba(0, 0, 0, 0.55), 0 0 34px rgba(143, 201, 255, 0.08);
}
.pricing-card.featured {
  border-color: rgba(143, 201, 255, 0.28);
  background:
    radial-gradient(ellipse at 100% 0%, rgba(143, 201, 255, 0.13) 0%, transparent 50%),
    radial-gradient(ellipse at 0% 100%, rgba(255, 91, 107, 0.07) 0%, transparent 46%),
    linear-gradient(158deg, #0e1621 0%, #070a0f 56%, #100a10 100%);
  box-shadow: 0 34px 88px rgba(0, 0, 0, 0.52), 0 0 46px rgba(143, 201, 255, 0.08);
}
.pricing-card.featured:hover { border-color: rgba(143, 201, 255, 0.46); }
.featured-badge {
  padding: 8px 16px;
  background: linear-gradient(135deg, #f5fbff, #cfe9ff);
  color: #05070b;
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 600;
  letter-spacing: 0.14em;
  box-shadow: 0 12px 28px rgba(143, 201, 255, 0.2);
}
.pricing-title {
  font-family: 'Sora', sans-serif;
  font-size: 1.08rem;
  font-weight: 600;
  letter-spacing: 0.005em;
  color: #fff;
}
.price-amount { font-family: 'Sora', sans-serif; font-weight: 600; letter-spacing: -0.05em; color: #fff; }
.price-currency { font-family: 'Sora', sans-serif; color: var(--blue); }
.pricing-description { color: #9aa6b5; }
.pricing-card.featured .pricing-description { color: #a9b4c2; }
.pricing-features li {
  padding: 12px 0;
  border-bottom-color: rgba(255, 255, 255, 0.07);
  font-size: 0.89rem;
  color: #a9b4c2;
}
.pricing-card.featured .pricing-features li { color: #c2ccd8; border-bottom-color: rgba(255, 255, 255, 0.075); }
.pricing-features li::before {
  background: rgba(143, 201, 255, 0.1);
  border-color: rgba(143, 201, 255, 0.24);
  color: var(--blue);
}
.pricing-card.featured .pricing-features li::before {
  background: rgba(143, 201, 255, 0.12);
  border-color: rgba(143, 201, 255, 0.3);
  color: var(--blue-bright);
}
.highlight-box {
  border-color: rgba(143, 201, 255, 0.2);
  background: rgba(143, 201, 255, 0.055);
}
.highlight-box strong { font-family: 'Sora', sans-serif; color: var(--blue-bright); letter-spacing: 0.07em; }
.highlight-note { color: #9aa6b5; }
.pricing-card.featured .highlight-box { background: rgba(143, 201, 255, 0.065); border-color: rgba(143, 201, 255, 0.22); }
.pricing-card.featured .highlight-box strong { color: var(--blue-bright); }
.pricing-card.featured .highlight-note { color: #a9b4c2; }
.pricing-note { color: #7e8a99; }
.pricing-card.featured .pricing-note { color: #7e8a99; }
.pricing-emblem {
  position: relative;
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 164px;
  margin: 14px 0 20px;
  color: rgba(143, 201, 255, 0.2);
  pointer-events: none;
  user-select: none;
}
.pricing-emblem .icon {
  position: relative;
  z-index: 1;
  width: clamp(76px, 8vw, 96px);
  height: clamp(76px, 8vw, 96px);
  filter: drop-shadow(0 0 34px rgba(143, 201, 255, 0.16));
}
.pricing-emblem::before,
.pricing-emblem::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  border: 1px solid rgba(143, 201, 255, 0.09);
  border-radius: 50%;
  transform: translate(-50%, -50%);
}
.pricing-emblem::before { width: 174px; height: 174px; }
.pricing-emblem::after {
  width: 246px;
  height: 246px;
  border-color: rgba(255, 255, 255, 0.045);
}
@media (max-width: 900px) {
  .pricing-emblem { display: none; }
}

/* ---------- Contact ---------- */
.contact-panel {
  --spot-x: 20%;
  --spot-y: 10%;
  position: relative;
  display: grid;
  grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
  gap: clamp(26px, 4vw, 46px);
  overflow: hidden;
  padding: clamp(24px, 4vw, 48px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: var(--radius-xl);
  background:
    radial-gradient(620px circle at var(--spot-x) var(--spot-y), rgba(143, 201, 255, 0.1), transparent 60%),
    radial-gradient(ellipse at 0% 0%, rgba(32, 100, 162, 0.2) 0%, transparent 54%),
    radial-gradient(ellipse at 100% 100%, rgba(255, 91, 107, 0.09) 0%, transparent 52%),
    linear-gradient(140deg, #0d131d 0%, #070a0f 55%, #0e0910 100%);
  box-shadow: 0 42px 100px rgba(0, 0, 0, 0.52), 0 0 70px rgba(143, 201, 255, 0.04);
}
.contact-panel::before {
  background: radial-gradient(circle, rgba(143, 201, 255, 0.16) 0%, transparent 66%);
}
.contact-panel::after {
  background-image:
    linear-gradient(to right, rgba(143, 201, 255, 0.04) 1px, transparent 1px),
    linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
  background-size: 68px 68px;
}
.contact-info { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 22px; }
.contact-intro-block { max-width: 440px; }
.contact-kicker {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
  font-family: 'Sora', sans-serif;
  font-size: 0.56rem;
  font-weight: 500;
  letter-spacing: 0.2em;
  text-transform: uppercase;
  color: var(--blue);
}
.contact-kicker::before { content: ''; width: 16px; height: 1px; background: var(--blue); opacity: 0.65; }
.contact-heading {
  margin-bottom: 12px;
  font-family: 'Sora', sans-serif;
  font-size: clamp(1.55rem, 2.6vw, 2.1rem);
  font-weight: 600;
  line-height: 1.16;
  letter-spacing: -0.04em;
  color: #fff;
}
.contact-lead { font-size: 0.92rem; line-height: 1.72; color: #9aa6b5; }
.contact-cards { display: flex; flex-direction: column; gap: 13px; }
.contact-card {
  display: flex;
  gap: 15px;
  overflow: hidden;
  padding: 19px;
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.032);
  transform: translate3d(0, var(--hover-ty), 0) rotateX(var(--rx)) rotateY(var(--ry));
  transition: transform 0.5s var(--ease), background 0.35s, border-color 0.35s, box-shadow 0.5s;
}
.contact-card::before {
  background: radial-gradient(300px circle at var(--mx) var(--my), rgba(143, 201, 255, 0.12), transparent 64%);
}
.contact-card:hover {
  --hover-ty: -3px;
  background: rgba(143, 201, 255, 0.045);
  border-color: rgba(143, 201, 255, 0.28);
  box-shadow: 0 22px 50px rgba(0, 0, 0, 0.34), 0 0 30px rgba(143, 201, 255, 0.06);
}
.contact-icon {
  display: grid;
  place-items: center;
  flex: 0 0 48px;
  width: 48px;
  height: 48px;
  border: 1px solid rgba(143, 201, 255, 0.24);
  border-radius: 14px;
  background: rgba(143, 201, 255, 0.09);
  color: var(--blue);
  transition: transform 0.4s var(--ease), background 0.3s, color 0.3s, border-color 0.3s;
}
.contact-icon .icon { width: 22px; height: 22px; }
.contact-card:hover .contact-icon {
  transform: rotate(-4deg) scale(1.04);
  background: rgba(143, 201, 255, 0.16);
  border-color: rgba(143, 201, 255, 0.4);
  color: var(--blue-bright);
}
.contact-body { flex: 1; min-width: 0; }
.contact-title {
  margin-bottom: 6px;
  font-family: 'Sora', sans-serif;
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #fff;
}
.contact-description { margin-bottom: 11px; font-size: 0.83rem; line-height: 1.62; color: #9aa6b5; }
.contact-value {
  display: inline-block;
  margin-bottom: 11px;
  padding: 6px 9px;
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 7px;
  background: rgba(255, 255, 255, 0.04);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.83rem;
  font-weight: 500;
  color: #eaf4ff;
  text-decoration: none;
  word-break: break-all;
  transition: color 0.3s, border-color 0.3s, background 0.3s;
}
.contact-value:hover {
  border-color: rgba(143, 201, 255, 0.26);
  background: rgba(143, 201, 255, 0.08);
  color: var(--blue-bright);
}
.contact-card .btn {
  min-height: 41px;
  padding: 0 15px;
  font-size: 0.58rem;
}
.contact-trust {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px 18px;
  padding-top: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.075);
  font-family: 'Sora', sans-serif;
  font-size: 0.58rem;
  letter-spacing: 0.04em;
  color: #748191;
}
.contact-trust span { display: inline-flex; align-items: center; gap: 7px; }
.contact-trust .icon { width: 13px; height: 13px; color: var(--blue); }

.contact-form-wrap {
  position: relative;
  z-index: 1;
  padding: clamp(20px, 3vw, 30px);
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 22px;
  background: rgba(4, 7, 11, 0.5);
  -webkit-backdrop-filter: blur(16px);
  backdrop-filter: blur(16px);
  scroll-margin-top: calc(var(--nav-h) + 24px);
  transition: border-color 0.4s, box-shadow 0.4s;
}
.contact-form-wrap.is-highlighted {
  border-color: rgba(143, 201, 255, 0.45);
  box-shadow: 0 0 0 1px rgba(143, 201, 255, 0.16), 0 0 46px rgba(143, 201, 255, 0.12);
  animation: formPulse 1.6s var(--ease) 1;
}
.contact-form-head { margin-bottom: 18px; }
.contact-form-head h3 {
  margin-bottom: 7px;
  font-family: 'Sora', sans-serif;
  font-size: 1.35rem;
  font-weight: 600;
  letter-spacing: -0.03em;
  color: #fff;
}
.contact-form-head p { font-size: 0.84rem; line-height: 1.6; color: #8f9ba9; }
.contact-form { display: flex; flex-direction: column; gap: 13px; }
.form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
.form-field { display: flex; flex-direction: column; gap: 6px; }
.form-field > label {
  display: block;
  font-family: 'Sora', sans-serif;
  font-size: 0.56rem;
  font-weight: 500;
  letter-spacing: 0.13em;
  text-transform: uppercase;
  color: #8793a2;
}
.form-field input,
.form-field textarea {
  width: 100%;
  padding: 12px 13px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 11px;
  background: rgba(255, 255, 255, 0.038);
  font-family: 'Inter', sans-serif;
  font-size: 0.88rem;
  line-height: 1.5;
  color: #f2f6fb;
  outline: none;
  transition: border-color 0.3s, background 0.3s, box-shadow 0.3s;
}
.form-field input::placeholder,
.form-field textarea::placeholder { color: #5f6a78; }
.form-field input:focus,
.form-field textarea:focus {
  border-color: rgba(143, 201, 255, 0.42);
  background: rgba(143, 201, 255, 0.045);
  box-shadow: 0 0 0 3px rgba(143, 201, 255, 0.07);
}
.form-field textarea { min-height: 118px; resize: vertical; }
.form-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 13px; margin-top: 2px; }
.form-actions .btn { min-height: 46px; padding: 0 20px; font-size: 0.62rem; }
.form-note { flex: 1; min-width: 180px; font-size: 0.69rem; line-height: 1.55; color: #758191; }
.form-note a { color: var(--blue); text-decoration: none; border-bottom: 1px solid rgba(143, 201, 255, 0.25); }
.form-note a:hover { color: var(--blue-bright); border-bottom-color: var(--blue); }
.form-status { min-height: 1.1em; margin-top: 2px; font-size: 0.75rem; line-height: 1.5; color: var(--blue); }
.form-status.is-success { color: var(--blue-bright); }
.form-status.is-error { color: #ff9aa4; }
.js .contact-panel .form-field,
.js .contact-panel .form-actions {
  opacity: 0;
  transform: translateY(12px);
  transition: opacity 0.6s var(--ease), transform 0.6s var(--ease);
}
.js .contact-panel.is-visible .form-field,
.js .contact-panel.is-visible .form-actions { opacity: 1; transform: none; }
.js .contact-panel.is-visible .form-field:nth-child(1) { transition-delay: 0.08s; }
.js .contact-panel.is-visible .form-field:nth-child(2) { transition-delay: 0.13s; }
.js .contact-panel.is-visible .form-field:nth-child(3) { transition-delay: 0.18s; }
.js .contact-panel.is-visible .form-field:nth-child(4) { transition-delay: 0.23s; }
.js .contact-panel.is-visible .form-actions { transition-delay: 0.3s; }

@keyframes formPulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(143, 201, 255, 0); }
  35% { box-shadow: 0 0 0 5px rgba(143, 201, 255, 0.1), 0 0 54px rgba(143, 201, 255, 0.16); }
}

/* ---------- Footer ---------- */
.footer {
  background:
    radial-gradient(ellipse at 86% 0%, rgba(143, 201, 255, 0.07) 0%, transparent 48%),
    linear-gradient(180deg, rgba(4, 6, 10, 0.94), #030508 100%);
  border-top-color: rgba(255, 255, 255, 0.07);
}
.footer::before { background: linear-gradient(90deg, transparent, rgba(143, 201, 255, 0.7), rgba(255, 91, 107, 0.45), transparent); opacity: 0.5; }
.footer-glow { background: radial-gradient(circle, rgba(143, 201, 255, 0.08), transparent 66%); }
.footer-brand { font-family: 'Sora', sans-serif; font-weight: 600; letter-spacing: 0.04em; color: #fff; }
.footer-brand span { color: var(--blue); }
.footer-title { font-family: 'Sora', sans-serif; font-weight: 500; letter-spacing: 0.16em; color: #dbe7f3; }
.footer-description { color: #8d99a8; }
.footer-links a { color: #8d99a8; }
.footer-links a::before { background: var(--blue); }
.footer-links a:hover { color: #fff; }
.footer-bottom { border-top-color: rgba(255, 255, 255, 0.075); color: #748191; }
.footer-watermark { -webkit-text-stroke-color: rgba(255, 255, 255, 0.038); }

/* ---------- Responsive ---------- */
@media (max-width: 1180px) {
  .hero-shell { grid-template-columns: minmax(0, 1fr) minmax(390px, 0.9fr); gap: 42px; }
  .premium-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .premium-card,
  .premium-card--feature { grid-column: auto; }
  .premium-card--feature { grid-template-columns: 1fr; min-height: 0; }
  .premium-card--feature .premium-media { min-height: 240px; border-right: 0; border-bottom: 1px solid rgba(255, 255, 255, 0.07); }
}
@media (max-width: 1020px) {
  .contact-panel { grid-template-columns: 1fr; }
  .contact-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .contact-trust { grid-column: 1 / -1; }
}
@media (max-width: 960px) {
  .hero { padding-top: calc(var(--nav-h) + 46px); }
  .hero-shell { grid-template-columns: 1fr; gap: 38px; max-width: 760px; }
  .hero-copy { max-width: 100%; }
  .hero-panel { max-width: 690px; }
  .hero-visual { opacity: 0.55; }
  .hero-scroll { display: none; }
}
@media (max-width: 820px) {
  .contact-cards { grid-template-columns: 1fr; }
}
@media (max-width: 700px) {
  .section { padding: 72px 0; }
  .hero-heading-brand { font-size: clamp(3rem, 13vw, 5rem); }
  .hero-heading-top { letter-spacing: 0.14em; }
  .hero-actions { flex-direction: column; align-items: stretch; max-width: 360px; }
  .hero-actions .btn { width: 100%; }
  .hero-panel { border-radius: 22px; }
  .hero-services { grid-template-columns: 1fr; }
  .premium-grid { grid-template-columns: 1fr; }
  .premium-meta { margin-top: -10px; }
  .contact-form-wrap { border-radius: 18px; }
  .form-row { grid-template-columns: 1fr; }
}
@media (max-width: 520px) {
  .hero-heading-brand { font-size: clamp(2.65rem, 14.5vw, 4rem); }
  .hero-heading-top { font-size: 0.95rem; }
  .hero-lead { font-size: 0.94rem; }
  .hero-signature { font-size: 0.55rem; align-items: flex-start; }
  .hero-panel { padding: 17px; }
  .hero-panel-title { font-size: 1.05rem; }
  .hero-panel-count { font-size: 2rem; }
  .hero-service { padding: 9px 7px; }
  .hero-service-text small { display: none; }
  .hero-service-icon { flex-basis: 32px; width: 32px; height: 32px; }
  .hero-service-icon .icon { width: 16px; height: 16px; }
  .contact-panel { padding: 18px; border-radius: 24px; }
  .contact-card { flex-direction: row; padding: 16px; }
  .contact-icon { flex: 0 0 42px; width: 42px; height: 42px; }
  .form-actions { flex-direction: column; align-items: stretch; }
  .form-actions .btn { width: 100%; }
  .premium-card--feature .premium-body { padding: 22px 20px 22px; }
  .premium-body { padding: 20px 20px 22px; }
}

/* ---------- Reduced motion additions ---------- */
@media (prefers-reduced-motion: reduce) {
  .hero-kicker,
  .hero-heading,
  .hero-lead,
  .hero-actions,
  .hero-signature,
  .hero-panel,
  .hero-scroll {
    opacity: 1 !important;
    transform: none !important;
    animation: none !important;
  }
  .hero-heading-rule { opacity: 1 !important; }
  .contact-panel .form-field,
  .contact-panel .form-actions { opacity: 1 !important; transform: none !important; }
  .hero-aura,
  .hero-status-dot { animation: none !important; }
}

@supports not (-webkit-background-clip: text) {
  .hero-heading-brand { color: #fff; }
}


/* ==========================================================================
   EMAX DEV — SPARKLES THEME
   Black / silver identity, full-page Aceternity sparkles background.
   ========================================================================== */
:root {
  --silver: #c9cdd5;
  --silver-bright: #f4f5f7;
  --silver-dim: #8c919b;
  --discord: #5865f2;
}

html {
  background: #000;
  color-scheme: dark;
}
body {
  background: #000;
  color: #e8e9ec;
  overflow-x: hidden;
}
::selection { background: #d9dbe0; color: #050505; }
:focus-visible { outline-color: var(--silver); }

::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #000; }
::-webkit-scrollbar-thumb { background: #26282d; border-radius: 999px; border: 2px solid #000; }
::-webkit-scrollbar-thumb:hover { background: #363940; }

/* ---------- Full-page sparkles background ---------- */
.sparkles-layer {
  position: fixed;
  inset: 0;
  z-index: 0;
  overflow: hidden;
  pointer-events: none;
  background: #000;
}
.sparkles-canvas {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
}
.sparkles-canvas canvas {
  pointer-events: none !important;
}
.sparkles-fade {
  position: absolute;
  inset: 0;
  pointer-events: none;
  background: #000;
  -webkit-mask-image: radial-gradient(ellipse 78% 72% at 50% 28%, transparent 0%, rgba(0, 0, 0, 0.08) 44%, rgba(0, 0, 0, 0.58) 76%, #000 100%);
  mask-image: radial-gradient(ellipse 78% 72% at 50% 28%, transparent 0%, rgba(0, 0, 0, 0.08) 44%, rgba(0, 0, 0, 0.58) 76%, #000 100%);
}

/* Tailwind utility helpers used by the preserved Sparkles component */
.opacity-0 { opacity: 0; }
.h-full { height: 100%; }
.w-full { width: 100%; }

main,
.footer {
  position: relative;
  z-index: 1;
}

/* ---------- Navbar ---------- */
.navbar {
  background: linear-gradient(180deg, rgba(0, 0, 0, 0.66) 0%, rgba(0, 0, 0, 0.22) 72%, transparent 100%);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid transparent;
}
.navbar.scrolled {
  height: 68px;
  background: rgba(0, 0, 0, 0.74);
  border-bottom-color: rgba(255, 255, 255, 0.08);
  box-shadow: 0 18px 46px rgba(0, 0, 0, 0.46);
  -webkit-backdrop-filter: blur(18px) saturate(130%);
  backdrop-filter: blur(18px) saturate(130%);
}
.logo {
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: clamp(1.35rem, 2vw, 1.6rem);
  font-weight: 600;
  letter-spacing: -0.03em;
  color: #d9dce2;
  background: linear-gradient(180deg, #ffffff 0%, #dfe2e8 48%, #a7acb6 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  transition: filter 0.3s ease, opacity 0.3s ease;
}
.logo:hover { filter: brightness(1.2); }
.logo-mark { display: none !important; }

.nav-links { gap: 34px; }
.nav-link {
  padding: 10px 0;
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: 0.95rem;
  font-weight: 400;
  letter-spacing: 0.01em;
  color: #b9bec7;
  transition: color 0.3s ease;
}
.nav-link:hover,
.nav-link.active { color: #ffffff; }
.nav-link::after {
  bottom: 2px;
  height: 1px;
  background: linear-gradient(90deg, transparent, #e6e8ec, transparent);
}
.nav-link:hover::after,
.nav-link.active::after { width: 18px; }

.mobile-menu-btn {
  background: rgba(255, 255, 255, 0.05);
  border-color: rgba(255, 255, 255, 0.14);
  color: #e5e7eb;
}
.mobile-menu-btn:hover {
  color: #ffffff;
  border-color: rgba(255, 255, 255, 0.34);
}

/* ---------- Page chrome ---------- */
.scroll-progress {
  background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.45) 34%, #f1f2f5 62%, transparent 100%);
  box-shadow: 0 0 18px rgba(255, 255, 255, 0.2);
}
.skip-link {
  background: #eceef2;
  color: #050506;
  box-shadow: 0 12px 32px rgba(255, 255, 255, 0.14);
}

/* ---------- Hero ---------- */
.hero {
  position: relative;
  z-index: 1;
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  padding: calc(var(--nav-h) + 44px) 0 68px;
  text-align: center;
  background: transparent;
}
.hero::before,
.hero::after {
  content: none;
  display: none;
}
.hero-sparkles {
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
  max-width: 980px;
  margin: 0 auto;
  padding: 0 clamp(20px, 4vw, 40px);
}
.hero-sparkles-title {
  margin: 0;
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: clamp(3.2rem, 13vw, 9.5rem);
  font-weight: 600;
  line-height: 0.94;
  letter-spacing: -0.065em;
  color: transparent;
  background: linear-gradient(180deg, #ffffff 0%, #f3f4f6 30%, #c7cbd2 64%, #eef0f3 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  filter: drop-shadow(0 0 18px rgba(255, 255, 255, 0.12));
  animation: emaxSilverGlow 7s ease-in-out infinite, heroFloatIn 1.2s cubic-bezier(0.22, 1, 0.36, 1) backwards;
  will-change: filter;
}

/* Original SparklesPreview horizontal light beams */
.hero-beams {
  position: relative;
  width: min(40rem, 86vw);
  height: 6px;
  margin: 30px auto 28px;
  pointer-events: none;
}
.hero-beams .beam {
  position: absolute;
  top: 0;
  height: 1px;
  border-radius: 999px;
}
.hero-beams .beam-indigo-glow {
  left: 12.5%;
  width: 75%;
  height: 2px;
  background: linear-gradient(90deg, transparent, #6366f1, transparent);
  filter: blur(4px);
  opacity: 0.75;
}
.hero-beams .beam-indigo-line {
  left: 12.5%;
  width: 75%;
  background: linear-gradient(90deg, transparent, #6366f1, transparent);
}
.hero-beams .beam-sky-glow {
  left: 37.5%;
  width: 25%;
  height: 5px;
  background: linear-gradient(90deg, transparent, #0ea5e9, transparent);
  filter: blur(5px);
  opacity: 0.7;
}
.hero-beams .beam-sky-line {
  left: 37.5%;
  width: 25%;
  background: linear-gradient(90deg, transparent, #0ea5e9, transparent);
}

.hero-sparkles-lead {
  max-width: 640px;
  margin: 0 auto;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  font-size: clamp(1.05rem, 1.5vw, 1.2rem);
  font-weight: 400;
  line-height: 1.75;
  color: #b7bcc5;
  text-wrap: balance;
}

.hero-sparkles-actions {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 14px;
  margin-top: 38px;
}
.hero-sparkles-actions .btn {
  min-height: 54px;
  padding: 0 26px;
  border-radius: 999px;
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 0.01em;
  text-transform: none;
}
.hero-sparkles-actions .btn .icon {
  width: 17px;
  height: 17px;
}

/* Hero entrance — smooth floating fade-in on load (staggered) */
@keyframes heroFloatIn {
  from { opacity: 0; transform: translateY(-48px); }
  to { opacity: 1; transform: translateY(0); }
}
.hero-sparkles-lead {
  animation: heroFloatIn 1.1s cubic-bezier(0.22, 1, 0.36, 1) 0.45s backwards;
}
.hero-sparkles-actions .btn {
  animation: heroFloatIn 1s cubic-bezier(0.22, 1, 0.36, 1) backwards;
}
.hero-sparkles-actions .btn:nth-child(1) { animation-delay: 0.75s; }
.hero-sparkles-actions .btn:nth-child(2) { animation-delay: 0.9s; }
.hero-sparkles-actions .btn:nth-child(3) { animation-delay: 1.05s; }
.btn-hero-primary {
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.05) 100%);
  color: #f6f7f9;
  border-color: rgba(255, 255, 255, 0.38);
  box-shadow: 0 14px 38px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.18);
}
.btn-hero-primary:hover {
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.1) 100%);
  border-color: rgba(255, 255, 255, 0.68);
  color: #ffffff;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), 0 0 26px rgba(255, 255, 255, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.24);
}
.btn-hero-discord {
  background: rgba(88, 101, 242, 0.12);
  color: #eef0ff;
  border-color: rgba(88, 101, 242, 0.45);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06), 0 12px 30px rgba(88, 101, 242, 0.1);
}
.btn-hero-discord .icon { color: #aab2ff; }
.btn-hero-discord:hover {
  background: var(--discord);
  border-color: var(--discord);
  color: #ffffff;
  box-shadow: 0 18px 44px rgba(88, 101, 242, 0.35);
}
.btn-hero-discord:hover .icon { color: #ffffff; }
.btn-hero-secondary {
  background: rgba(255, 255, 255, 0.045);
  color: #e7e9ee;
  border-color: rgba(255, 255, 255, 0.18);
  -webkit-backdrop-filter: blur(10px);
  backdrop-filter: blur(10px);
}
.btn-hero-secondary:hover {
  background: rgba(255, 255, 255, 0.1);
  border-color: rgba(255, 255, 255, 0.4);
  color: #ffffff;
  box-shadow: 0 16px 38px rgba(0, 0, 0, 0.35);
}

@keyframes emaxSilverGlow {
  0%, 100% {
    filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.05)) drop-shadow(0 0 26px rgba(190, 196, 206, 0.025));
  }
  50% {
    filter: drop-shadow(0 0 20px rgba(255, 255, 255, 0.22)) drop-shadow(0 0 56px rgba(190, 196, 206, 0.12));
  }
}

/* ---------- Keep the dark sparkles identity behind every section ---------- */
.section {
  background: transparent;
}
.section-free,
.section-paid,
.section-packages,
.section-contact {
  background: linear-gradient(180deg, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.62) 100%);
  border-top: 1px solid rgba(255, 255, 255, 0.06);
}
.section-paid::before,
.section-paid::after,
.section-packages::before,
.section-contact::before {
  content: none;
  display: none;
}
.footer {
  background: rgba(0, 0, 0, 0.76);
  border-top-color: rgba(255, 255, 255, 0.08);
}
.footer::before {
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
  opacity: 0.35;
}
.footer-glow { display: none; }
.footer-brand { color: var(--silver-bright); }
.footer-brand span { color: var(--silver); }

/* ---------- Responsive ---------- */
@media (max-width: 900px) {
  .navbar,
  .navbar.scrolled { height: var(--nav-h); }
  .nav-links {
    background: #000;
    border-bottom-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 24px 54px rgba(0, 0, 0, 0.7);
  }
  .nav-link {
    padding: 14px 0;
    font-size: 1rem;
    color: #c5c9d0;
    border-bottom-color: rgba(255, 255, 255, 0.07);
  }
  .nav-link.active { color: #ffffff; }
}

@media (max-width: 700px) {
  .hero {
    padding: calc(var(--nav-h) + 30px) 0 54px;
  }
  .hero-sparkles-title {
    letter-spacing: -0.05em;
  }
  .hero-beams {
    margin: 24px auto 24px;
  }
  .hero-sparkles-lead {
    font-size: 1rem;
    line-height: 1.7;
  }
  .hero-sparkles-actions {
    flex-direction: column;
    width: 100%;
    max-width: 340px;
    gap: 12px;
    margin-top: 30px;
  }
  .hero-sparkles-actions .btn {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .hero-sparkles { padding: 0 18px; }
  .hero-sparkles-title { font-size: clamp(2.8rem, 14vw, 4rem); }
}

@media (prefers-reduced-motion: reduce) {
  .hero-sparkles-title {
    animation: none;
    filter: drop-shadow(0 0 18px rgba(255, 255, 255, 0.12));
  }
  .hero-sparkles-lead,
  .hero-sparkles-actions .btn {
    animation: none;
  }
}

@supports not ((-webkit-background-clip: text) or (background-clip: text)) {
  .logo,
  .hero-sparkles-title {
    background: none;
    color: #e9ebef;
    -webkit-text-fill-color: currentColor;
  }
}

/* ==========================================================================
   FINAL REDESIGN PASS — navbar alignment, silver section headings,
   unified cards, 5-up premium grid, pricing cards, compact RGB contact bar.
   ========================================================================== */

/* ---------- 1. Navbar: brand far left, links far right ---------- */
.navbar .nav-container {
  max-width: none;
  margin: 0;
  padding: 0 clamp(18px, 3vw, 44px);
  justify-content: space-between;
  gap: 24px;
}
.navbar .logo {
  margin-right: auto;
  flex: none;
}
.navbar .nav-links {
  margin-left: auto;
  justify-content: flex-end;
}
.navbar .logo-samurai {
  flex: none;
  width: 36px;
  height: 36px;
  margin-right: 2px;
  background: url("assets/samurai-logo.png") center / contain no-repeat;
  filter: drop-shadow(0 1px 6px rgba(255, 255, 255, 0.1));
  transition: transform 0.35s var(--ease), filter 0.35s var(--ease);
}
.navbar .logo:hover .logo-samurai {
  transform: translateY(-1px);
  filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
}
@media (max-width: 480px) {
  .navbar .logo-samurai { width: 29px; height: 29px; }
}

/* ---------- 2. Section heading typography (white / silver, matching hero) ---------- */
.section .section-header { max-width: 840px; }
.section .section-header::before {
  width: 64px;
  height: 1px;
  margin-bottom: 22px;
  border-radius: 999px;
  background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(236, 238, 242, 0.85) 50%, rgba(255, 255, 255, 0) 100%);
}
.section .section-eyebrow {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  margin-bottom: 18px;
  padding-left: 0.28em;
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: 0.62rem;
  font-weight: 500;
  letter-spacing: 0.28em;
  text-transform: uppercase;
  color: rgba(226, 230, 237, 0.76);
}
.section .section-eyebrow::before,
.section .section-eyebrow::after {
  content: '';
  display: block;
  width: 34px;
  height: 1px;
  background: none;
}
.section .section-eyebrow::before { background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(222, 226, 233, 0.7)); }
.section .section-eyebrow::after { background: linear-gradient(270deg, rgba(255, 255, 255, 0), rgba(222, 226, 233, 0.7)); }
.section .section-title {
  margin-bottom: 18px;
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: clamp(2.05rem, 4.1vw, 3.3rem);
  font-weight: 600;
  line-height: 1.08;
  letter-spacing: -0.045em;
  color: transparent;
  background: linear-gradient(180deg, #ffffff 0%, #f4f5f7 34%, #c2c7d0 68%, #e8eaee 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  text-wrap: balance;
}
.section .section-title span { color: inherit; }
.section .section-title .section-title-accent,
.section .section-title .section-title-amp {
  position: static;
  color: transparent;
  background: linear-gradient(180deg, #ffffff 0%, #f4f5f7 34%, #c2c7d0 68%, #e8eaee 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}
.section .section-title span::after { content: none; display: none; }
.section .section-subtitle {
  max-width: 640px;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  font-size: clamp(0.96rem, 1.15vw, 1.06rem);
  line-height: 1.75;
  color: #a4aab4;
}
.section-paid .premium-meta {
  margin: -12px 0 36px;
  color: #8b919c;
  letter-spacing: 0.18em;
}
.section-paid .premium-meta span::before {
  background: #a9c9e8;
  box-shadow: 0 0 8px rgba(169, 201, 232, 0.55);
}

/* ---------- 3. Unified card system (9 free + 5 premium) ---------- */
.card-media-reticle { display: none !important; }

.card--free,
.premium-card {
  --hover-ty: 0px;
  --scale: 1;
  position: relative;
  isolation: isolate;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.085);
  border-radius: 20px;
  background:
    radial-gradient(ellipse 92% 56% at 50% 0%, rgba(255, 255, 255, 0.055) 0%, transparent 70%),
    linear-gradient(180deg, #0c0d10 0%, #07080a 58%, #090a0c 100%);
  box-shadow: 0 18px 46px rgba(0, 0, 0, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.05);
}
.card--free:hover,
.premium-card:hover {
  --hover-ty: -6px;
  --scale: 1;
  border-color: rgba(255, 255, 255, 0.17);
  box-shadow: 0 26px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
.card--free > *,
.premium-card > * {
  position: relative;
  z-index: 2;
}
.card--free::before,
.premium-card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 1;
  background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.075), transparent 62%);
  opacity: 0;
  transition: opacity 0.45s ease;
  pointer-events: none;
}
.card--free:hover::before,
.premium-card:hover::before { opacity: 1; }
.card--free::after,
.premium-card::after {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 3;
  width: auto;
  height: auto;
  padding: 1px;
  border-radius: inherit;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.36) 0%, rgba(255, 255, 255, 0.06) 26%, rgba(255, 255, 255, 0) 56%, rgba(255, 255, 255, 0.04) 100%);
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  transform: none;
  opacity: 0.75;
  animation: none;
  transition: opacity 0.4s ease, background 0.4s ease;
  pointer-events: none;
}
.card--free:hover::after,
.premium-card:hover::after {
  transform: none;
  animation: none;
  opacity: 1;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.58) 0%, rgba(255, 255, 255, 0.1) 30%, rgba(255, 255, 255, 0) 60%, rgba(255, 255, 255, 0.08) 100%);
}

/* Free cards */
.cards-grid--free {
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 22px;
  align-items: stretch;
}
.card--free { padding: 0; }
.card--free .card-media {
  flex: none;
  aspect-ratio: 16 / 10;
  margin: 0;
  overflow: hidden;
  background: #060709;
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.card--free .card-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: grayscale(0.42) saturate(0.72) brightness(0.82) contrast(1.06);
  transform: scale(1.01);
  transition: transform 0.9s var(--ease), filter 0.6s ease;
}
.card--free:hover .card-media img {
  transform: scale(1.05);
  filter: grayscale(0.24) saturate(0.9) brightness(0.94) contrast(1.06);
}
.card--free .card-media-shade {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(5, 6, 8, 0.02) 0%, rgba(5, 6, 8, 0.12) 46%, rgba(5, 6, 8, 0.86) 100%),
    linear-gradient(180deg, rgba(255, 255, 255, 0.05) 0%, transparent 30%);
  pointer-events: none;
}
.card--free .card-media::after {
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05), inset 0 -40px 54px rgba(5, 6, 8, 0.5);
}
.card--free .card-media .card-category {
  top: 14px;
  left: 14px;
  padding: 6px 11px;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 999px;
  background: rgba(8, 9, 11, 0.62);
  -webkit-backdrop-filter: blur(12px);
  backdrop-filter: blur(12px);
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #e3e6eb;
  transition: border-color 0.3s ease, color 0.3s ease;
}
.card--free:hover .card-media .card-category { border-color: rgba(255, 255, 255, 0.28); color: #ffffff; }
.card--free .card-media-index {
  top: 17px;
  right: 16px;
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 500;
  letter-spacing: 0.16em;
  color: rgba(255, 255, 255, 0.52);
}
.card--free .card-body { padding: 22px; }
.card--free .card-title {
  margin-bottom: 9px;
  font-family: 'Sora', sans-serif;
  font-size: 1.08rem;
  font-weight: 600;
  line-height: 1.34;
  letter-spacing: 0.005em;
  color: #f3f4f6;
}
.card--free .card-description {
  flex: 1;
  margin-bottom: 18px;
  font-size: 0.88rem;
  line-height: 1.68;
  color: #9ba1ab;
}
.card--free .card-file {
  justify-content: space-between;
  margin-bottom: 14px;
  padding: 10px 12px;
  border: 1px solid rgba(255, 255, 255, 0.075);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.03);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.71rem;
  color: #8f96a1;
  transition: background 0.3s ease, border-color 0.3s ease, color 0.3s ease;
}
.card--free:hover .card-file {
  background: rgba(255, 255, 255, 0.05);
  border-color: rgba(255, 255, 255, 0.13);
  color: #b9bfc8;
}
.card--free .file-badge {
  padding: 4px 8px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.08);
  color: #dfe2e8;
  font-family: 'Sora', sans-serif;
  font-size: 0.52rem;
  font-weight: 600;
  letter-spacing: 0.1em;
}
.card--free:hover .file-badge { background: rgba(255, 255, 255, 0.14); color: #ffffff; }

.btn.btn-card {
  width: 100%;
  min-height: 46px;
  padding: 0 18px;
  gap: 9px;
  border-radius: 12px;
  font-family: 'Sora', sans-serif;
  font-size: 0.67rem;
  font-weight: 600;
  letter-spacing: 0.1em;
}
.card--free .btn.btn-card.btn-primary {
  background: linear-gradient(180deg, #ffffff 0%, #e8eaee 100%);
  color: #08090b;
  border-color: rgba(255, 255, 255, 0.9);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.34);
}
.card--free .btn.btn-card.btn-primary:hover {
  background: #ffffff;
  color: #050607;
  border-color: #ffffff;
  box-shadow: 0 14px 30px rgba(0, 0, 0, 0.44), 0 0 22px rgba(255, 255, 255, 0.16);
}
.card--free .btn.btn-card:hover .icon { transform: translateY(2px); }

/* Premium cards — 5 equal columns on wide desktop */
.premium-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 20px;
  align-items: stretch;
}
.premium-card {
  grid-column: auto;
  min-height: 0;
}
.premium-card:hover {
  border-color: rgba(186, 212, 240, 0.24);
  box-shadow: 0 26px 60px rgba(0, 0, 0, 0.5), 0 0 30px rgba(164, 200, 238, 0.07), inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
.premium-media {
  flex: none;
  min-height: 0;
  aspect-ratio: 16 / 10;
  margin: 0;
  overflow: hidden;
  background: #060709;
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}
.premium-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: grayscale(0.42) saturate(0.72) brightness(0.82) contrast(1.06);
  transform: scale(1.01);
  transition: transform 0.9s var(--ease), filter 0.6s ease;
}
.premium-media::after {
  content: '';
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(5, 6, 8, 0.02) 0%, rgba(5, 6, 8, 0.12) 46%, rgba(5, 6, 8, 0.86) 100%),
    linear-gradient(180deg, rgba(255, 255, 255, 0.05) 0%, transparent 30%);
  pointer-events: none;
}
.premium-card:hover .premium-media img {
  transform: scale(1.05);
  filter: grayscale(0.24) saturate(0.9) brightness(0.94) contrast(1.06);
}
.premium-body { padding: 18px 16px 18px; }
.premium-topline { margin-bottom: 12px; gap: 8px; }
.premium-index {
  font-family: 'Sora', sans-serif;
  font-size: 0.54rem;
  font-weight: 500;
  letter-spacing: 0.16em;
  color: rgba(255, 255, 255, 0.38);
}
.premium-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 8px;
  border: 1px solid rgba(178, 206, 236, 0.2);
  border-radius: 999px;
  background: rgba(178, 206, 236, 0.07);
  color: #d9e6f5;
  font-family: 'Sora', sans-serif;
  font-size: 0.48rem;
  font-weight: 500;
  letter-spacing: 0.12em;
  box-shadow: none;
  white-space: nowrap;
}
.premium-badge .icon { width: 8px; height: 8px; color: #ff8791; }
.premium-card .premium-title {
  margin-bottom: 8px;
  min-height: calc(1.32em * 3);
  font-family: 'Sora', sans-serif;
  font-size: 0.97rem;
  font-weight: 600;
  line-height: 1.32;
  letter-spacing: -0.01em;
  color: #f2f4f6;
  text-wrap: pretty;
}
.premium-card .premium-description {
  flex: 1;
  margin-bottom: 16px;
  font-size: 0.8rem;
  line-height: 1.62;
  color: #9aa1ac;
}
.premium-footer { display: flex; flex-direction: column; gap: 10px; margin-top: auto; }
.premium-file {
  gap: 7px;
  padding: 8px 10px;
  border: 1px solid rgba(255, 255, 255, 0.07);
  border-radius: 9px;
  background: rgba(255, 255, 255, 0.028);
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 0.63rem;
  color: #8d939e;
}
.premium-file .icon { width: 11px; height: 11px; color: #b9cde2; }
.premium-footer .btn.btn-premium {
  width: 100%;
  min-height: 42px;
  padding: 0 12px;
  gap: 7px;
  border-radius: 11px;
  font-family: 'Sora', sans-serif;
  font-size: 0.61rem;
  font-weight: 600;
  letter-spacing: 0.09em;
  background: linear-gradient(180deg, #ffffff 0%, #e7e9ee 100%);
  color: #07080a;
  border-color: rgba(255, 255, 255, 0.9);
  box-shadow: 0 10px 22px rgba(0, 0, 0, 0.32);
}
.premium-footer .btn.btn-premium:hover {
  background: #ffffff;
  color: #050607;
  border-color: #ffffff;
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.42), 0 0 20px rgba(190, 214, 240, 0.18);
}
.premium-footer .btn.btn-premium .icon { width: 13px; height: 13px; }

/* ---------- 4. Packages / pricing redesign ---------- */
.pricing-grid {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 26px;
  max-width: 1020px;
  margin: 0 auto;
  align-items: stretch;
}
.pricing-card {
  --scale: 1;
  --hover-ty: 0px;
  position: relative;
  display: flex;
  flex-direction: column;
  overflow: visible;
  padding: clamp(30px, 3.4vw, 42px);
  border: 1px solid rgba(255, 255, 255, 0.09);
  border-radius: 26px;
  background:
    radial-gradient(120% 70% at 50% 0%, rgba(255, 255, 255, 0.055) 0%, transparent 62%),
    linear-gradient(180deg, #0b0c0f 0%, #07080a 60%, #08090b 100%);
  box-shadow: 0 22px 56px rgba(0, 0, 0, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.05);
  color: #e9ebef;
  transition: transform 0.55s var(--ease), border-color 0.4s ease, box-shadow 0.55s var(--ease);
}
.pricing-card::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 0;
  border-radius: inherit;
  background: radial-gradient(440px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.07), transparent 62%);
  opacity: 0;
  transition: opacity 0.45s ease;
  pointer-events: none;
}
.pricing-card::after {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 3;
  width: auto;
  height: auto;
  padding: 1px;
  border-radius: inherit;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.34) 0%, rgba(255, 255, 255, 0.05) 26%, rgba(255, 255, 255, 0) 56%, rgba(255, 255, 255, 0.04) 100%);
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  mask-composite: exclude;
  transform: none;
  opacity: 0.8;
  transition: opacity 0.4s ease, background 0.4s ease;
  pointer-events: none;
}
.pricing-card > * { position: relative; z-index: 1; }
.pricing-card:hover {
  --hover-ty: -6px;
  --scale: 1;
  border-color: rgba(255, 255, 255, 0.18);
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.09);
}
.pricing-card:hover::before { opacity: 1; }
.pricing-card:hover::after {
  transform: none;
  opacity: 1;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.55) 0%, rgba(255, 255, 255, 0.1) 30%, rgba(178, 206, 236, 0.12) 70%, rgba(255, 255, 255, 0.12) 100%);
}
.pricing-card.featured {
  --scale: 1;
  border-color: rgba(255, 255, 255, 0.14);
  background:
    radial-gradient(90% 60% at 50% 0%, rgba(164, 200, 238, 0.10) 0%, transparent 64%),
    radial-gradient(70% 46% at 100% 100%, rgba(255, 95, 108, 0.06) 0%, transparent 62%),
    linear-gradient(180deg, #0c0e12 0%, #07080a 58%, #090a0d 100%);
  box-shadow: 0 26px 64px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
.pricing-card.featured::before {
  background: radial-gradient(440px circle at var(--mx, 50%) var(--my, 50%), rgba(178, 206, 236, 0.10), transparent 62%);
}
.pricing-card.featured:hover {
  --hover-ty: -6px;
  --scale: 1;
  border-color: rgba(178, 206, 236, 0.38);
  box-shadow: 0 34px 78px rgba(0, 0, 0, 0.58), 0 0 46px rgba(164, 200, 238, 0.10), inset 0 1px 0 rgba(255, 255, 255, 0.1);
}
.pricing-card.featured:hover::after {
  background: linear-gradient(180deg, rgba(190, 218, 246, 0.62) 0%, rgba(255, 255, 255, 0.1) 32%, rgba(178, 206, 236, 0.14) 72%, rgba(255, 255, 255, 0.12) 100%);
}
.pricing-card .featured-badge {
  position: absolute;
  top: 0;
  left: 50%;
  z-index: 4;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  border: 1px solid rgba(255, 255, 255, 0.72);
  border-radius: 999px;
  background: linear-gradient(180deg, #ffffff 0%, #d9e7f6 100%);
  color: #07080a;
  font-family: 'Sora', sans-serif;
  font-size: 0.55rem;
  font-weight: 600;
  letter-spacing: 0.16em;
  white-space: nowrap;
  box-shadow: 0 12px 26px rgba(0, 0, 0, 0.5), 0 0 0 5px rgba(8, 9, 11, 0.94);
  transform: translate(-50%, -50%);
}
.pricing-card .featured-badge .icon { width: 10px; height: 10px; color: #e2464f; }
.pricing-card .pricing-title {
  margin-bottom: 20px;
  font-family: 'Sora', sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  letter-spacing: 0.13em;
  text-align: center;
  color: #e4e7ec;
}
.pricing-card .pricing-price {
  display: flex;
  align-items: flex-start;
  justify-content: center;
  margin-bottom: 18px;
  line-height: 1;
}
.pricing-card .price-amount {
  font-family: 'Sora', sans-serif;
  font-size: clamp(3.4rem, 6vw, 4.4rem);
  font-weight: 600;
  line-height: 0.95;
  letter-spacing: -0.055em;
  color: transparent;
  background: linear-gradient(180deg, #ffffff 0%, #eef0f3 36%, #b6bbc5 72%, #e2e5ea 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}
.pricing-card:hover .price-amount { transform: none; }
.pricing-card .price-currency {
  margin-top: 9px;
  font-family: 'Sora', sans-serif;
  font-size: 0.95rem;
  font-weight: 500;
  letter-spacing: 0.06em;
  color: #a6b1bf;
}
.pricing-card.featured .price-currency { color: #b8cee4; }
.pricing-card .pricing-description {
  margin-bottom: 22px;
  text-align: center;
  font-size: 0.9rem;
  line-height: 1.72;
  color: #9aa1ab;
}
.pricing-card.featured .pricing-description { color: #a4abb6; }
.pricing-card .highlight-box {
  margin-bottom: 20px;
  padding: 15px 16px;
  border: 1px solid rgba(170, 203, 236, 0.22);
  border-radius: 14px;
  background: linear-gradient(180deg, rgba(170, 203, 236, 0.095) 0%, rgba(170, 203, 236, 0.04) 100%);
  text-align: center;
}
.pricing-card.featured .highlight-box {
  border-color: rgba(170, 203, 236, 0.22);
  background: linear-gradient(180deg, rgba(170, 203, 236, 0.095) 0%, rgba(170, 203, 236, 0.04) 100%);
}
.pricing-card .highlight-box strong {
  display: block;
  font-family: 'Sora', sans-serif;
  font-size: 0.68rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  color: #dbe9f8;
}
.pricing-card.featured .highlight-box strong { color: #dbe9f8; }
.pricing-card .highlight-note {
  margin-top: 7px;
  font-size: 0.8rem;
  line-height: 1.6;
  color: #98a3b0;
}
.pricing-card.featured .highlight-note { color: #98a3b0; }
.pricing-card .pricing-features { margin-bottom: 26px; }
.pricing-card .pricing-features li {
  gap: 12px;
  padding: 11px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.065);
  font-size: 0.88rem;
  line-height: 1.5;
  color: #b3b9c3;
}
.pricing-card.featured .pricing-features li {
  color: #b9c0ca;
  border-bottom-color: rgba(255, 255, 255, 0.07);
}
.pricing-card .pricing-features li:last-child { border-bottom: none; }
.pricing-card .pricing-features li::before {
  content: '✓';
  display: grid;
  place-items: center;
  width: 20px;
  height: 20px;
  flex: none;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.06);
  color: #e8ebf0;
  font-size: 0.64rem;
  font-weight: 700;
  line-height: 1;
}
.pricing-card.featured .pricing-features li::before {
  border-color: rgba(176, 206, 238, 0.32);
  background: rgba(176, 206, 238, 0.10);
  color: #cfe2f5;
}
.pricing-card .pricing-emblem {
  position: relative;
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 150px;
  margin: 4px 0 22px;
  color: rgba(226, 232, 240, 0.3);
}
.pricing-card .pricing-emblem .icon {
  position: relative;
  z-index: 1;
  width: clamp(70px, 7vw, 88px);
  height: clamp(70px, 7vw, 88px);
  color: rgba(226, 232, 240, 0.36);
  filter: drop-shadow(0 0 30px rgba(255, 255, 255, 0.1));
}
.pricing-card .pricing-emblem::before,
.pricing-card .pricing-emblem::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  border-radius: 50%;
  transform: translate(-50%, -50%);
}
.pricing-card .pricing-emblem::before { width: 150px; height: 150px; border: 1px solid rgba(255, 255, 255, 0.07); }
.pricing-card .pricing-emblem::after { width: 214px; height: 214px; border: 1px solid rgba(255, 255, 255, 0.04); }
.pricing-card .pricing-note,
.pricing-card.featured .pricing-note {
  margin: 0 0 20px;
  text-align: center;
  font-size: 0.74rem;
  line-height: 1.6;
  color: #7f8794;
}
.pricing-card .btn.btn-block {
  width: 100%;
  min-height: 52px;
  padding: 0 20px;
  gap: 9px;
  border-radius: 14px;
  font-family: 'Sora', sans-serif;
  font-size: 0.69rem;
  font-weight: 600;
  letter-spacing: 0.1em;
}
.pricing-card .btn.btn-secondary {
  background: rgba(255, 255, 255, 0.055);
  color: #f1f3f6;
  border-color: rgba(255, 255, 255, 0.2);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
}
.pricing-card .btn.btn-secondary:hover {
  background: rgba(255, 255, 255, 0.11);
  border-color: rgba(255, 255, 255, 0.42);
  color: #ffffff;
  box-shadow: 0 14px 30px rgba(0, 0, 0, 0.4), 0 0 26px rgba(178, 206, 236, 0.1);
}
.pricing-card .btn.btn-light {
  background: linear-gradient(180deg, #ffffff 0%, #dfe7f1 100%);
  color: #07080a;
  border-color: rgba(255, 255, 255, 0.85);
  box-shadow: 0 14px 32px rgba(0, 0, 0, 0.42), inset 0 1px 0 #ffffff;
}
.pricing-card .btn.btn-light:hover {
  background: #ffffff;
  color: #050607;
  border-color: #ffffff;
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5), 0 0 30px rgba(178, 206, 236, 0.22);
}
.js .pricing-card[data-reveal] {
  opacity: 0;
  translate: 0 26px;
  scale: 0.97;
  transition:
    opacity 0.8s var(--ease) var(--reveal-delay, 0ms),
    translate 0.9s var(--ease) var(--reveal-delay, 0ms),
    scale 0.9s var(--ease) var(--reveal-delay, 0ms),
    transform 0.55s var(--ease),
    border-color 0.4s ease,
    box-shadow 0.55s var(--ease);
}
.js .pricing-card[data-reveal].is-visible {
  opacity: 1;
  translate: 0 0;
  scale: 1;
}

/* ---------- 5. Compact dark-glass contact bar + red-glow profile ring ---------- */
.section.section-contact.section-contact--compact {
  background: transparent;
  border-top: 0;
  padding: clamp(26px, 4.5vh, 46px) 0 clamp(38px, 6vh, 64px);
}
.contact-bar {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
  width: 100%;
  max-width: 1020px;
  margin: 0 auto;
  min-height: 104px;
  padding: 12px 24px 12px 18px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 999px;
  background:
    linear-gradient(180deg, rgba(255, 255, 255, 0.075) 0%, rgba(255, 255, 255, 0.025) 100%),
    rgba(9, 10, 13, 0.62);
  -webkit-backdrop-filter: blur(18px) saturate(130%);
  backdrop-filter: blur(18px) saturate(130%);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  overflow: visible;
}
.contact-bar::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: 0;
  border-radius: inherit;
  background: radial-gradient(58% 130% at 10% 50%, rgba(255, 255, 255, 0.06), transparent 62%);
  pointer-events: none;
}
.contact-bar > * { position: relative; z-index: 1; }

.profile-identity {
  display: flex;
  align-items: center;
  gap: 18px;
  min-width: 0;
}
.profile-name {
  font-family: 'Sora', 'Inter', sans-serif;
  font-size: 1.3rem;
  font-weight: 600;
  letter-spacing: 0.01em;
  color: #eef0f3;
  white-space: nowrap;
}

.profile-ring {
  position: relative;
  flex: none;
  width: 84px;
  height: 84px;
  border-radius: 50%;
  isolation: isolate;
  box-shadow: 0 0 28px rgba(255, 30, 40, 0.5), 0 0 64px rgba(255, 30, 40, 0.25);
}
.profile-ring::before {
  content: '';
  position: absolute;
  inset: -2px;
  z-index: 0;
  border-radius: 50%;
  background: conic-gradient(from 0deg, rgba(255, 255, 255, 0.18) 0deg, rgba(255, 255, 255, 0.07) 90deg, rgba(255, 255, 255, 0.18) 180deg, rgba(255, 255, 255, 0.07) 270deg, rgba(255, 255, 255, 0.18) 360deg);
  opacity: 0.9;
}
.profile-ring-light {
  display: block;
  position: absolute;
  inset: -3px;
  z-index: 1;
  border-radius: 50%;
  background: conic-gradient(from 0deg,
    rgba(255, 25, 38, 0) 0deg,
    rgba(255, 25, 38, 0) 115deg,
    rgba(255, 25, 38, 0.28) 175deg,
    rgba(255, 35, 48, 0.75) 220deg,
    #ff1220 250deg,
    #ff5a66 268deg,
    rgba(255, 35, 48, 0.7) 288deg,
    rgba(255, 25, 38, 0.2) 325deg,
    rgba(255, 25, 38, 0) 360deg);
  -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 5.6px), #000 calc(100% - 3.6px));
  mask: radial-gradient(farthest-side, transparent calc(100% - 5.6px), #000 calc(100% - 3.6px));
  filter: drop-shadow(0 0 6px rgba(255, 45, 58, 1)) drop-shadow(0 0 18px rgba(255, 30, 42, 0.85)) drop-shadow(0 0 38px rgba(255, 25, 38, 0.55)) drop-shadow(0 0 64px rgba(255, 25, 38, 0.3));
  animation: profileRedSpin 3.6s linear infinite;
  will-change: transform;
  pointer-events: none;
}
@keyframes profileRedSpin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
.profile-photo {
  position: absolute;
  inset: 2px;
  z-index: 2;
  border-radius: 50%;
  overflow: hidden;
  background:
    radial-gradient(circle at 50% 34%, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.02) 46%, transparent 70%),
    linear-gradient(180deg, #15171c 0%, #0a0b0e 100%);
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08), inset 0 -8px 16px rgba(0, 0, 0, 0.5);
}
.profile-photo img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 58% 50%;
  border-radius: 50%;
  filter: grayscale(1) contrast(1.04);
}

.contact-socials {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  flex: none;
  margin-left: auto;
}
.social-btn {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border: 1px solid rgba(255, 255, 255, 0.13);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.045);
  color: #d5d8de;
  text-decoration: none;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07);
  transition: transform 0.35s var(--ease), background 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.35s ease;
}
.social-btn .icon { width: 19px; height: 19px; transition: transform 0.35s var(--ease); }
.social-btn:hover,
.social-btn:focus-visible {
  transform: translateY(-3px);
  color: #ffffff;
  border-color: rgba(255, 255, 255, 0.3);
}
.social-btn:hover .icon,
.social-btn:focus-visible .icon { transform: scale(1.08); }
.social-btn--discord:hover,
.social-btn--discord:focus-visible {
  background: #5865f2;
  border-color: #5865f2;
  color: #ffffff;
  box-shadow: 0 12px 26px rgba(88, 101, 242, 0.42), 0 0 0 1px rgba(88, 101, 242, 0.35);
}
.social-btn--whatsapp:hover,
.social-btn--whatsapp:focus-visible {
  background: #25d366;
  border-color: #25d366;
  color: #ffffff;
  box-shadow: 0 12px 26px rgba(37, 211, 102, 0.36), 0 0 0 1px rgba(37, 211, 102, 0.3);
}
.social-btn--youtube:hover,
.social-btn--youtube:focus-visible {
  background: #ff0000;
  border-color: #ff0000;
  color: #ffffff;
  box-shadow: 0 12px 26px rgba(255, 0, 0, 0.32), 0 0 0 1px rgba(255, 0, 0, 0.28);
}

/* ---------- 6. Responsive refinements ---------- */
@media (max-width: 1240px) {
  .premium-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
  .premium-body { padding: 20px 18px 20px; }
  .premium-card .premium-title { min-height: calc(1.32em * 2); }
  .premium-card .premium-description { font-size: 0.84rem; }
  .premium-footer .btn.btn-premium { min-height: 44px; font-size: 0.64rem; }
}
@media (max-width: 1100px) {
  .cards-grid--free { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 900px) {
  .navbar .nav-container { gap: 14px; }
  .navbar .nav-links { margin-left: 0; justify-content: flex-start; }
}
@media (max-width: 880px) {
  .pricing-grid {
    grid-template-columns: 1fr;
    max-width: 560px;
    gap: 36px;
    padding-top: 8px;
  }
}
@media (max-width: 860px) {
  .premium-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .premium-body { padding: 22px 20px 22px; }
}
@media (max-width: 700px) {
  .cards-grid--free { grid-template-columns: 1fr; }
  .section-paid .premium-meta { margin: -8px 0 28px; }
}
@media (max-width: 560px) {
  .premium-grid { grid-template-columns: 1fr; }
  .premium-card .premium-title { min-height: 0; }
  .premium-card .premium-description { font-size: 0.86rem; }
}
@media (max-width: 480px) {
  .section .section-title { font-size: clamp(1.85rem, 8.8vw, 2.2rem); }
  .section .section-eyebrow { font-size: 0.56rem; letter-spacing: 0.22em; gap: 10px; padding-left: 0.22em; }
  .section .section-eyebrow::before,
  .section .section-eyebrow::after { width: 22px; }
  .card--free .card-body { padding: 20px 18px 20px; }
  .pricing-card { padding: 28px 20px; }
  .pricing-card .pricing-title { font-size: 0.82rem; letter-spacing: 0.1em; }
  .pricing-card .pricing-emblem { min-height: 132px; margin: 2px 0 20px; }
  .pricing-card .pricing-emblem::before { width: 126px; height: 126px; }
  .pricing-card .pricing-emblem::after { width: 178px; height: 178px; }
  .contact-bar { min-height: 88px; padding: 10px 16px; gap: 12px; }
  .profile-identity { gap: 12px; }
  .profile-ring { width: 64px; height: 64px; }
  .profile-name { font-size: 1.02rem; }
  .contact-socials { gap: 8px; }
  .social-btn { width: 40px; height: 40px; }
  .social-btn .icon { width: 17px; height: 17px; }
}

@media (prefers-reduced-motion: reduce) {
  .profile-ring-light { animation: profileRedSpin 3.6s linear infinite !important; }
}

@supports not ((-webkit-background-clip: text) or (background-clip: text)) {
  .section .section-title,
  .section .section-title .section-title-accent,
  .section .section-title .section-title-amp,
  .pricing-card .price-amount {
    background: none;
    color: #eef0f3;
    -webkit-text-fill-color: currentColor;
  }
}

</style>
</head>
<body>
<!-- SVG icon sprite -->
<svg aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden">
  <symbol id="i-target" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
  </symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M13 2 4.5 13.5H11l-1 8.5L19.5 10H13V2Z"/>
  </symbol>
  <symbol id="i-gamepad" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M7 8h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.5L15 17H9l-1.7 1.6a3 3 0 0 1-5.2-2.5l1-5A4 4 0 0 1 7 8Z"/>
    <path d="M8 11v4M6 13h4M15.5 12.5h.01M17.5 14.5h.01"/>
  </symbol>
  <symbol id="i-monitor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>
  </symbol>
  <symbol id="i-sparkles" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="m12 3 1.6 4.4L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.6L12 3Z"/>
    <path d="m19 15 .8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z"/>
    <path d="m5 15 .6 1.6L7 17l-1.4.6L5 19l-.6-1.4L3 17l1.4-.4L5 15Z"/>
  </symbol>
  <symbol id="i-book" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
  </symbol>
  <symbol id="i-wrench" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.4 2.4-2.9-2.9 2.3-2.5Z"/>
  </symbol>
  <symbol id="i-chip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/>
    <path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>
  </symbol>
  <symbol id="i-mouse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="6" y="2" width="12" height="20" rx="6"/><path d="M12 2v6M9 6h6"/>
  </symbol>
  <symbol id="i-emulator" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="2.5" y="4" width="14" height="10" rx="2"/><path d="M7 20h5M9.5 14v6"/><rect x="16.5" y="8" width="5" height="11" rx="1.6"/><path d="M18.2 16.2h1.6"/>
  </symbol>
  <symbol id="i-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 2.5 20 6v5.3c0 4.8-3.2 8.3-8 10.2-4.8-1.9-8-5.4-8-10.2V6l8-3.5Z"/><path d="m8.6 11.8 2.2 2.2 4.6-4.6"/>
  </symbol>
  <symbol id="i-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>
  </symbol>
  <symbol id="i-send" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 3 10.5 13.5M21 3l-6.5 18-4-7.5L3 9.5 21 3Z"/>
  </symbol>
  <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
    <path d="m4.5 12.5 4.6 4.6L19.5 6.7"/>
  </symbol>
  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>
  </symbol>
  <symbol id="i-rocket" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 2c3 3 4 6 4 9l-4 4-4-4c0-3 1-6 4-9Z"/><path d="M8 15l-3 3 2 2 3-3M16 15l3 3-2 2-3-3"/>
    <circle cx="12" cy="9" r="1.5"/>
  </symbol>
  <symbol id="i-fire" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 2c1 4 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-6 1-9Z"/>
  </symbol>
  <symbol id="i-grid" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
    <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
  </symbol>
  <symbol id="i-sliders" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M4 6h16M4 12h16M4 18h16"/><circle cx="9" cy="6" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="8" cy="18" r="2"/>
  </symbol>
  <symbol id="i-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
  </symbol>
  <symbol id="i-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>
  </symbol>
  <symbol id="i-arrow-right" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    <path d="M5 12h14M13 6l6 6-6 6"/>
  </symbol>
  <symbol id="i-arrow-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 4v16M6 14l6 6 6-6"/>
  </symbol>
  <symbol id="i-download" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 3v12M7 10l5 5 5-5M5 21h14"/>
  </symbol>
  <symbol id="i-star" viewBox="0 0 24 24" fill="currentColor" stroke="none">
    <path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5-5.9-3.2-5.9 3.2 1.2-6.5L2.5 9.4l6.6-.9 2.9-6Z"/>
  </symbol>
  <symbol id="i-discord" viewBox="0 0 24 24" fill="currentColor" stroke="none">
    <path d="M20.317 4.3698a19.7913 19.7913 0 0 0-4.8851-1.5152.0741.0741 0 0 0-.0785.0371c-.211.3753-.4447.8648-.6083 1.2495-1.8447-.2762-3.68-.2762-5.4868 0-.1636-.3933-.4058-.8742-.6177-1.2495a.077.077 0 0 0-.0785-.037 19.7363 19.7363 0 0 0-4.8852 1.515.0699.0699 0 0 0-.0321.0277C.5334 9.0458-.319 13.5799.0992 18.0578a.0824.0824 0 0 0 .0312.0561c2.0528 1.5076 4.0413 2.4228 5.9929 3.0294a.0777.0777 0 0 0 .0842-.0276c.4616-.6304.8731-1.2952 1.226-1.9942a.076.076 0 0 0-.0416-.1057c-.6528-.2476-1.2743-.5495-1.8722-.8923a.077.077 0 0 1-.0076-.1277c.1258-.0943.2517-.1923.3718-.2914a.0743.0743 0 0 1 .0776-.0105c3.9278 1.7933 8.18 1.7933 12.0614 0a.0739.0739 0 0 1 .0785.0095c.1202.099.246.1981.3728.2924a.077.077 0 0 1-.0066.1276 12.2986 12.2986 0 0 1-1.873.8914.0766.0766 0 0 0-.0407.1067c.3604.698.7719 1.3628 1.225 1.9932a.076.076 0 0 0 .0842.0286c1.961-.6067 3.9495-1.5219 6.0023-3.0294a.077.077 0 0 0 .0313-.0552c.5004-5.177-.8382-9.6739-3.5485-13.6604a.061.061 0 0 0-.0312-.0286ZM8.02 15.3312c-1.1825 0-2.1569-1.0857-2.1569-2.419 0-1.3332.9555-2.4189 2.157-2.4189 1.2108 0 2.1757 1.0952 2.1568 2.419 0 1.3332-.9555 2.4189-2.1569 2.4189Zm7.9748 0c-1.1825 0-2.1569-1.0857-2.1569-2.419 0-1.3332.9554-2.4189 2.1569-2.4189 1.2108 0 2.1757 1.0952 2.1568 2.419 0 1.3332-.946 2.4189-2.1568 2.4189Z"/>
  </symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24" fill="currentColor" stroke="none">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
  </symbol>
  <symbol id="i-youtube" viewBox="0 0 24 24" fill="currentColor" stroke="none">
    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
  </symbol>
</svg>

<a class="skip-link" href="#main">Skip to content</a>

<!-- Full-page Sparkles background -->
<div class="sparkles-layer" aria-hidden="true">
  <div class="sparkles-canvas" id="sparkles-bg"></div>
  <div class="sparkles-fade"></div>
</div>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="nav-container">
    <a href="#home" class="logo" aria-label="Emax Dev home"><span class="logo-samurai" aria-hidden="true"></span>Emax Dev</a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#home" class="nav-link active">Home</a></li>
      <li><a href="#free" class="nav-link">Free</a></li>
      <li><a href="#paid" class="nav-link">Paid</a></li>
      <li><a href="#packages" class="nav-link">Packages</a></li>
      <li><a href="#contact" class="nav-link">Contact</a></li>
    </ul>
    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">☰</button>
  </div>
</nav>

<main id="main">
  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="hero-sparkles">
      <h1 class="hero-sparkles-title">Emax Dev</h1>
      <div class="hero-beams" aria-hidden="true">
        <span class="beam beam-indigo-glow"></span>
        <span class="beam beam-indigo-line"></span>
        <span class="beam beam-sky-glow"></span>
        <span class="beam beam-sky-line"></span>
      </div>
      <p class="hero-sparkles-lead">Premium gaming optimization, emulator configurations, sensitivity settings, and PC performance tools — built to keep every session smoother, faster, and more consistent.</p>
      <div class="hero-sparkles-actions">
        <a href="#free" class="btn btn-hero-primary">
          <span>Explore Free Tools</span>
          <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </a>
        <a href="https://discord.gg/tHwEgr7Fv" class="btn btn-hero-discord" data-discord-link target="_blank" rel="noopener">
          <svg class="icon icon-fill" aria-hidden="true"><use href="#i-discord"></use></svg>
          <span>Join our Discord</span>
        </a>
        <a href="#packages" class="btn btn-hero-secondary">
          <span>View Premium Package</span>
          <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Free Section -->
  <section id="free" class="section section-free">
    <div class="container">
      <div class="section-header" data-reveal>
        <span class="section-eyebrow">FREE LIBRARY</span>
        <h2 class="section-title">Free Gaming Tools <span class="section-title-amp">&amp;</span> <span class="section-title-accent">Optimization</span></h2>
        <p class="section-subtitle">Explore free gaming resources, emulator configurations, sensitivity files, and PC optimization tools.</p>
      </div>

      <div class="cards-grid cards-grid--free" data-stagger>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/headshotsensi.avif" alt="Competitive player aiming at a first-person shooter on a dark multi-monitor setup" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">Free Sensi</span>
            <span class="card-media-index" aria-hidden="true">01</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">HEADSHOT SENSI</h3>
            <p class="card-description">Optimized headshot sensitivity configuration for Free Fire emulator. Carefully tuned settings to improve aim precision and headshot consistency.</p>
            <div class="card-file"><span class="file-name">headshot config.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=headshot-sensi" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/freeoptimizer.avif" alt="Dark gaming PC tower with blue-lit cooling fans" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">Free Optimizer</span>
            <span class="card-media-index" aria-hidden="true">02</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">FREE OPTIMIZER</h3>
            <p class="card-description">Lightweight PC optimizer tool to improve system performance, reduce lag, and enhance gaming smoothness on lower-end systems.</p>
            <div class="card-file"><span class="file-name">Free optimizer.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=free-optimizer" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/emu2.png" alt="Large gaming monitor running a competitive shooter in a dark room" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">Free Emulator</span>
            <span class="card-media-index" aria-hidden="true">03</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">EVGA 6 EMULATOR</h3>
            <p class="card-description">EVGA 6 emulator with optimized settings for Free Fire. Pre-configured for better FPS and smoother gameplay experience on various PC configurations.</p>
            <div class="card-file"><span class="file-name">EVGA 6.exe</span><span class="file-badge">EXE</span></div>
            <a href="https://drive.google.com/file/d/1YpdvRRCMstVjTrFckK_G2hNV7VkqC_iP/view?usp=sharing" class="btn btn-primary btn-card download-btn" target="_blank" rel="noopener">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/Emax%20Emulator.avif" alt="Multi-monitor gaming setup with green and red ambient lighting" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">Free Emulator</span>
            <span class="card-media-index" aria-hidden="true">04</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">EMAX EMULATOR</h3>
            <p class="card-description">EMAX custom emulator configuration with optimized performance settings, graphics tuning, and gaming enhancements for competitive play.</p>
            <div class="card-file"><span class="file-name">Exe Emax Emulator.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=emax-emulator" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/MemReduct.avif" alt="Close-up of a dark motherboard with illuminated components" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">PC Utilities</span>
            <span class="card-media-index" aria-hidden="true">05</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">MEMORY CLEAN</h3>
            <p class="card-description">Memory cleaning utility to free up RAM, reduce background processes, and improve overall system responsiveness during gaming sessions.</p>
            <div class="card-file"><span class="file-name">mem reduct.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=memory-clean" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/AtlasOS.avif" alt="Desktop monitor displaying an organized collection of gaming resources" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">PC Utilities</span>
            <span class="card-media-index" aria-hidden="true">06</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">ATLAS PLAYBOOK</h3>
            <p class="card-description">Comprehensive Atlas playbook with optimization guides, settings recommendations, and performance tuning tips for emulator gaming.</p>
            <div class="card-file"><span class="file-name">Atlas playbook.rar</span><span class="file-badge">RAR</span></div>
            <a href="https://drive.google.com/file/d/14Iis4TBC9_n-riuI6bSShDcDSRzjvL_v/view?usp=sharing" class="btn btn-primary btn-card download-btn" target="_blank" rel="noopener">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/DisableD.I.S.avif" alt="Laptop illuminated with blue and violet light on a dark desk" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">PC Utilities</span>
            <span class="card-media-index" aria-hidden="true">07</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">DISABLE AUTOMATIC DRIVER INSTALLATION</h3>
            <p class="card-description">Registry file to disable automatic driver installation and Windows updates that may interfere with gaming performance and stability.</p>
            <div class="card-file"><span class="file-name">Disable Automatic Driver Installation.reg</span><span class="file-badge">REG</span></div>
            <a href="download.php?file=disable-auto-driver" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/Rammaper.avif" alt="Close-up of a processor and memory hardware on a dark motherboard" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">PC Utilities</span>
            <span class="card-media-index" aria-hidden="true">08</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">RAM MAPPER</h3>
            <p class="card-description">RAM mapper utility to optimize memory allocation, reduce stutters, and improve emulator performance by managing system resources efficiently.</p>
            <div class="card-file"><span class="file-name">Ram maper.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=ram-mapper" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

        <article class="card card--free" data-reveal data-tilt>
          <figure class="card-media">
            <img src="assets/mousereg..avif" alt="Black gaming mouse on a dark surface" loading="lazy" decoding="async" width="1200" height="750">
            <span class="card-media-shade" aria-hidden="true"></span>
            <span class="card-category">Mouse Reg.</span>
            <span class="card-media-index" aria-hidden="true">09</span>
          </figure>
          <div class="card-body">
            <h3 class="card-title">MOUSE REG.</h3>
            <p class="card-description">Registry settings tuned for headshot aim. Faster response, steadier control, and pinpoint precision in every match.</p>
            <div class="card-file"><span class="file-name">Mouse Reg.rar</span><span class="file-badge">RAR</span></div>
            <a href="download.php?file=mouse-reg" class="btn btn-primary btn-card download-btn">
              <svg class="icon" aria-hidden="true"><use href="#i-download"></use></svg><span class="btn-label">DOWNLOAD</span>
            </a>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- Paid Section -->
  <section id="paid" class="section section-paid">
    <div class="container">
      <div class="section-header" data-reveal>
        <span class="section-eyebrow">EMAX SELECT</span>
        <h2 class="section-title">Premium Gaming <span class="section-title-accent">Tools</span></h2>
        <p class="section-subtitle">Unlock premium gaming resources, advanced emulator configurations, and PC optimization tools.</p>
      </div>

      <div class="premium-meta" data-reveal>
        <span>Curated releases</span>
        <span>Priority access</span>
        <span>Delivered via WhatsApp</span>
      </div>

      <div class="premium-grid" data-stagger>

        <article class="premium-card" data-reveal data-tilt>
          <figure class="premium-media">
            <img src="assets/amberfps.avif" alt="High-end graphics card with blue-lit cooling and a subtle red accent" loading="lazy" decoding="async" width="1200" height="750">
          </figure>
          <div class="premium-body">
            <div class="premium-topline">
              <span class="premium-index">01 / 05</span>
              <span class="premium-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>PREMIUM</span>
            </div>
            <h3 class="premium-title">EMBAR FPS</h3>
            <p class="premium-description">Advanced FPS boost configuration with optimized emulator settings, graphics tweaks, and performance enhancements for maximum smoothness.</p>
            <div class="premium-footer">
              <div class="premium-file"><svg class="icon" aria-hidden="true"><use href="#i-lock"></use></svg><span>Embar FPS.rar</span></div>
              <a href="#packages" class="btn btn-premium btn-block">
                <span>GET ACCESS</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
              </a>
            </div>
          </div>
        </article>

        <article class="premium-card" data-reveal data-tilt>
          <figure class="premium-media">
            <img src="assets/Paidemu.avif" alt="Gaming console and monitor with a controller in a dark room" loading="lazy" decoding="async" width="1200" height="750">
          </figure>
          <div class="premium-body">
            <div class="premium-topline">
              <span class="premium-index">02 / 05</span>
              <span class="premium-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>PREMIUM</span>
            </div>
            <h3 class="premium-title">PAID EMULATOR</h3>
            <p class="premium-description">Premium emulator package with exclusive configurations, optimized settings profiles, and advanced gaming enhancements not available in free versions.</p>
            <div class="premium-footer">
              <a href="https://drive.google.com/file/d/1caqXPEv5yjv1gpj4C_0s8G5vqZYrcQtS/view?usp=sharing" class="premium-file" target="_blank" rel="noopener" style="text-decoration:none;"><svg class="icon" aria-hidden="true"><use href="#i-lock"></use></svg><span>Paid EMU.rar</span></a>
              <a href="#packages" class="btn btn-premium btn-block">
                <span>GET ACCESS</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
              </a>
            </div>
          </div>
        </article>

        <article class="premium-card" data-reveal data-tilt>
          <figure class="premium-media">
            <img src="assets/Paid%20reg..avif" alt="Arcade gaming room illuminated with red and blue neon lighting" loading="lazy" decoding="async" width="1200" height="750">
          </figure>
          <div class="premium-body">
            <div class="premium-topline">
              <span class="premium-index">03 / 05</span>
              <span class="premium-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>PREMIUM</span>
            </div>
            <h3 class="premium-title">PAID REG.</h3>
            <p class="premium-description">Premium registry tuning with aggressive sensitivity and refined controls. Faster response and pinpoint precision, built for skilled players.</p>
            <div class="premium-footer">
              <div class="premium-file"><svg class="icon" aria-hidden="true"><use href="#i-lock"></use></svg><span>Paid Reg.rar</span></div>
              <a href="#packages" class="btn btn-premium btn-block">
                <span>GET ACCESS</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
              </a>
            </div>
          </div>
        </article>

        <article class="premium-card" data-reveal data-tilt>
          <figure class="premium-media">
            <img src="assets/pc%20wallpaper%20background.jpg" alt="Macro view of a circuit board with glowing electrical traces" loading="lazy" decoding="async" width="1200" height="750">
          </figure>
          <div class="premium-body">
            <div class="premium-topline">
              <span class="premium-index">04 / 05</span>
              <span class="premium-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>PREMIUM</span>
            </div>
            <h3 class="premium-title">WINDOWS 11 DEBLOAT MASTER</h3>
            <p class="premium-description">Complete Windows 11 debloat package removing unnecessary bloatware, disabling telemetry, and optimizing system for gaming performance.</p>
            <div class="premium-footer">
              <div class="premium-file"><svg class="icon" aria-hidden="true"><use href="#i-lock"></use></svg><span>Win11Debloat-master.rar</span></div>
              <a href="#packages" class="btn btn-premium btn-block">
                <span>GET ACCESS</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
              </a>
            </div>
          </div>
        </article>

        <article class="premium-card" data-reveal data-tilt>
          <figure class="premium-media">
            <img src="assets/low%20prececes.avif" alt="Custom PC interior with liquid cooling and red lighting" loading="lazy" decoding="async" width="1200" height="750">
          </figure>
          <div class="premium-body">
            <div class="premium-topline">
              <span class="premium-index">05 / 05</span>
              <span class="premium-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>PREMIUM</span>
            </div>
            <h3 class="premium-title">WINDOWS LOWER PROCESS BY EMAX</h3>
            <p class="premium-description">Clean Windows process config by EMAX. Fewer background tasks, lower system load, and more resources for higher FPS and smoother gameplay.</p>
            <div class="premium-footer">
              <div class="premium-file"><svg class="icon" aria-hidden="true"><use href="#i-lock"></use></svg><span>Lower processes BY EMAX.rar</span></div>
              <a href="#packages" class="btn btn-premium btn-block">
                <span>GET ACCESS</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
              </a>
            </div>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- Packages Section -->
  <section id="packages" class="section section-packages">
    <div class="container">
      <div class="section-header" data-reveal>
        <span class="section-eyebrow">PACKAGES</span>
        <h2 class="section-title">Choose Your <span class="section-title-accent">Optimization Package</span></h2>
        <p class="section-subtitle">Select the perfect package for your gaming needs — from premium tools to full personalized PC optimization.</p>
      </div>

      <div class="pricing-grid" data-stagger>

        <div class="pricing-card" data-reveal data-tilt>
          <h3 class="pricing-title">GAMING TOOLS PACKAGE</h3>
          <div class="pricing-price">
            <span class="price-currency">$</span>
            <span class="price-amount">5</span>
            <span class="price-currency"> USD</span>
          </div>
          <p class="pricing-description">Unlock paid premium emulators, premium gaming tools from the Premium Gaming Tools section, and selected premium resources.</p>
          <ul class="pricing-features" data-features>
            <li>Premium Paid Emulator Access</li>
            <li>Access to Premium Gaming Tools from the Premium Gaming Tools section</li>
            <li>Access to Selected Premium Resources</li>
          </ul>
          <div class="pricing-emblem" aria-hidden="true">
            <svg class="icon" focusable="false"><use href="#i-shield"></use></svg>
          </div>
          <a href="https://api.whatsapp.com/send/?phone=8801799562530&amp;text&amp;type=phone_number&amp;app_absent=0" target="_blank" rel="noopener" class="btn btn-secondary btn-block">
            <span>CONTACT TO PURCHASE</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
          </a>
        </div>

        <div class="pricing-card featured" data-reveal data-tilt>
          <div class="featured-badge"><svg class="icon icon-fill" aria-hidden="true"><use href="#i-star"></use></svg>MOST POPULAR</div>
          <h3 class="pricing-title">FULL PC OPTIMIZATION</h3>
          <div class="pricing-price">
            <span class="price-currency">$</span>
            <span class="price-amount">15</span>
            <span class="price-currency"> USD</span>
          </div>
          <p class="pricing-description">Get a personalized PC optimization service performed by EMAX DEV through a supervised remote-support session.</p>
          <div class="highlight-box">
            <strong>PERSONALLY OPTIMIZED BY EMAX DEV</strong>
            <p class="highlight-note">Optimization performed personally through an agreed screen-sharing session (e.g., AnyDesk).</p>
          </div>
          <ul class="pricing-features" data-features>
            <li>Personalized PC Optimization</li>
            <li>Windows Performance Review</li>
            <li>Startup and Background Process Review</li>
            <li>Emulator Optimization</li>
            <li>Gaming Configuration</li>
            <li>System Resource Optimization</li>
            <li>Better Gameplay Smoothness</li>
            <li>Personalized Support</li>
          </ul>
          <p class="pricing-note">
            Performance depends on hardware, drivers, Windows configuration, and game settings.
            Remote changes are explained and approved by you. You remain present during the session.
            No passwords or unattended access required.
          </p>
          <a href="https://api.whatsapp.com/send/?phone=8801799562530&amp;text&amp;type=phone_number&amp;app_absent=0" target="_blank" rel="noopener" class="btn btn-light btn-block">
            <span>GET FULL OPTIMIZATION</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"></use></svg>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Contact Section (compact) -->
  <section id="contact" class="section section-contact section-contact--compact">
    <div class="container">
      <div class="contact-bar" data-reveal>
        <div class="profile-identity">
          <div class="profile-ring">
            <span class="profile-ring-light" aria-hidden="true"></span>
            <div class="profile-photo" id="profilePhoto">
              <img src="assets/1005428685587724976.jpg" alt="Emax Dev" width="720" height="532" loading="lazy" decoding="async">
            </div>
          </div>
          <span class="profile-name">Exe EMAX</span>
        </div>
        <div class="contact-socials" role="group" aria-label="Social media links">
          <a class="social-btn social-btn--discord" href="https://discord.gg/tHwEgr7Fv" target="_blank" rel="noopener" aria-label="Join the Emax Dev Discord community" title="Discord">
            <svg class="icon icon-fill" aria-hidden="true"><use href="#i-discord"></use></svg>
          </a>
          <a class="social-btn social-btn--whatsapp" href="https://api.whatsapp.com/send/?phone=8801799562530&amp;text&amp;type=phone_number&amp;app_absent=0" target="_blank" rel="noopener" aria-label="Contact Emax Dev on WhatsApp" title="WhatsApp">
            <svg class="icon icon-fill" aria-hidden="true"><use href="#i-whatsapp"></use></svg>
          </a>
          <a class="social-btn social-btn--youtube" href="https://www.youtube.com/@exeemax" target="_blank" rel="noopener" aria-label="Emax Dev on YouTube" title="YouTube">
            <svg class="icon icon-fill" aria-hidden="true"><use href="#i-youtube"></use></svg>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
(function () {
  'use strict';

  var docEl = document.documentElement;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------- Scroll reveal ---------- */
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));

  document.querySelectorAll('[data-stagger]').forEach(function (group) {
    Array.prototype.forEach.call(group.children, function (child, index) {
      child.style.setProperty('--reveal-delay', Math.min(index, 8) * 70 + 'ms');
    });
  });

  document.querySelectorAll('[data-features]').forEach(function (list) {
    Array.prototype.forEach.call(list.children, function (item, index) {
      item.style.setProperty('--i', index);
    });
  });

  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  } else {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -8% 0px' });

    revealEls.forEach(function (el) { revealObserver.observe(el); });
  }

  /* ---------- Navbar, progress, active link ---------- */
  var navbar = document.getElementById('navbar');
  var progress = document.getElementById('scrollProgress');
  var navLinks = Array.prototype.slice.call(document.querySelectorAll('.nav-link'));
  var sections = Array.prototype.slice.call(document.querySelectorAll('section[id]'));
  var scrollQueued = false;

  function updateActiveLink(y) {
    var current = sections.length ? sections[0].id : '';
    sections.forEach(function (section) {
      if (y >= section.offsetTop - 150) current = section.id;
    });
    navLinks.forEach(function (link) {
      var active = link.getAttribute('href') === '#' + current;
      link.classList.toggle('active', active);
      if (active) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  }

  function onScroll() {
    var y = window.scrollY || window.pageYOffset || 0;
    if (navbar) navbar.classList.toggle('scrolled', y > 12);
    if (progress) {
      var max = docEl.scrollHeight - window.innerHeight;
      progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')';
    }
    updateActiveLink(y);
    scrollQueued = false;
  }

  window.addEventListener('scroll', function () {
    if (!scrollQueued) {
      scrollQueued = true;
      window.requestAnimationFrame(onScroll);
    }
  }, { passive: true });

  /* ---------- Mobile menu ---------- */
  var menuBtn = document.getElementById('mobileMenuBtn');
  var navMenu = document.getElementById('navLinks');

  function closeMenu() {
    if (!menuBtn || !navMenu) return;
    navMenu.classList.remove('active');
    menuBtn.setAttribute('aria-expanded', 'false');
    menuBtn.textContent = '☰';
    document.body.classList.remove('menu-open');
  }

  if (menuBtn && navMenu) {
    menuBtn.addEventListener('click', function () {
      var open = navMenu.classList.toggle('active');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      menuBtn.textContent = open ? '✕' : '☰';
      document.body.classList.toggle('menu-open', open);
    });

    navMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 900) closeMenu();
    });
  }

  /* ---------- Smooth anchor scrolling ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (event) {
      var href = this.getAttribute('href');
      if (!href || href === '#') return;
      var target = document.querySelector(href);
      if (!target) return;
      event.preventDefault();
      var offset = navbar ? navbar.offsetHeight : 0;
      var top = target.getBoundingClientRect().top + (window.scrollY || window.pageYOffset) - offset - 12;
      window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  });

  /* ---------- Send Email → message form ---------- */
  document.querySelectorAll('[data-focus-target]').forEach(function (link) {
    link.addEventListener('click', function () {
      var selector = link.getAttribute('data-focus-target');
      var field = selector ? document.querySelector(selector) : null;
      if (!field) return;
      var wrap = field.closest ? field.closest('.contact-form-wrap') : null;
      var delay = reduceMotion ? 100 : 650;

      window.setTimeout(function () {
        try {
          field.focus({ preventScroll: true });
        } catch (err) {
          field.focus();
        }
        if (wrap) {
          wrap.classList.add('is-highlighted');
          window.setTimeout(function () { wrap.classList.remove('is-highlighted'); }, 1900);
        }
      }, delay);
    });
  });

  /* ---------- Contact form ---------- */
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    var formStatus = document.getElementById('contactFormStatus');

    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();

      if (!contactForm.checkValidity()) {
        if (formStatus) {
          formStatus.textContent = 'Please complete all fields before sending.';
          formStatus.className = 'form-status is-error';
        }
        contactForm.reportValidity();
        return;
      }

      var nameField = contactForm.querySelector('#contactName');
      var emailField = contactForm.querySelector('#contactEmail');
      var subjectField = contactForm.querySelector('#contactSubject');
      var messageField = contactForm.querySelector('#contactMessage');
      var body = 'Name: ' + nameField.value.trim() + '\nEmail: ' + emailField.value.trim() + '\n\n' + messageField.value.trim();
      var mailto = 'mailto:emaxgaming4@gmail.com?subject=' + encodeURIComponent(subjectField.value.trim() || 'Emax Dev inquiry') + '&body=' + encodeURIComponent(body);

      if (formStatus) {
        formStatus.textContent = 'Opening your email app with the message ready to send...';
        formStatus.className = 'form-status is-success';
      }
      window.location.href = mailto;
    });
  }

  /* ---------- Contact spotlight ---------- */
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('[data-spotlight]').forEach(function (panel) {
      panel.addEventListener('pointermove', function (event) {
        var rect = panel.getBoundingClientRect();
        var x = ((event.clientX - rect.left) / rect.width) * 100;
        var y = ((event.clientY - rect.top) / rect.height) * 100;
        panel.style.setProperty('--spot-x', x.toFixed(1) + '%');
        panel.style.setProperty('--spot-y', y.toFixed(1) + '%');
      });
      panel.addEventListener('pointerleave', function () {
        panel.style.setProperty('--spot-x', '20%');
        panel.style.setProperty('--spot-y', '10%');
      });
    });
  }

  /* ---------- Card tilt and spotlight ---------- */
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('[data-tilt]').forEach(function (card) {
      var rect = null;

      card.addEventListener('mouseenter', function () {
        rect = card.getBoundingClientRect();
      });

      card.addEventListener('mousemove', function (event) {
        if (!rect) rect = card.getBoundingClientRect();
        var px = Math.min(Math.max((event.clientX - rect.left) / rect.width, 0), 1);
        var py = Math.min(Math.max((event.clientY - rect.top) / rect.height, 0), 1);
        card.style.setProperty('--mx', (px * 100) + '%');
        card.style.setProperty('--my', (py * 100) + '%');
        card.style.setProperty('--rx', ((0.5 - py) * 3.6).toFixed(2) + 'deg');
        card.style.setProperty('--ry', ((px - 0.5) * 3.6).toFixed(2) + 'deg');
      });

      card.addEventListener('mouseleave', function () {
        rect = null;
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
        card.style.setProperty('--mx', '50%');
        card.style.setProperty('--my', '50%');
      });
    });
  }

  /* ---------- Magnetic buttons ---------- */
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('.btn').forEach(function (button) {
      button.addEventListener('mousemove', function (event) {
        var rect = button.getBoundingClientRect();
        var x = (event.clientX - rect.left - rect.width / 2) / rect.width;
        var y = (event.clientY - rect.top - rect.height / 2) / rect.height;
        button.style.setProperty('--mag-x', (x * 5).toFixed(2) + 'px');
        button.style.setProperty('--mag-y', (y * 4).toFixed(2) + 'px');
      });

      button.addEventListener('mouseleave', function () {
        button.style.setProperty('--mag-x', '0px');
        button.style.setProperty('--mag-y', '0px');
      });
    });
  }

  /* ---------- Download button feedback ---------- */
  document.querySelectorAll('.download-btn[href^="download.php"]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (this.getAttribute('data-busy') === '1') return;
      this.setAttribute('data-busy', '1');
      this.classList.add('is-loading');
      this.style.pointerEvents = 'none';

      var label = this.querySelector('.btn-label');
      var original = label ? label.textContent : this.textContent;
      if (label) label.textContent = 'DOWNLOADING...';
      else this.textContent = 'DOWNLOADING...';

      var self = this;
      window.setTimeout(function () {
        if (label) label.textContent = original;
        else self.textContent = original;
        self.style.pointerEvents = '';
        self.classList.remove('is-loading');
        self.removeAttribute('data-busy');
      }, 2000);
    });
  });

  /* ---------- Initial state ---------- */
  onScroll();
  window.addEventListener('load', onScroll);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(onScroll);
  }

  window.__emaxReady = true;
})();
</script>
<script src="assets/sparkles/sparkles.js" defer></script>
</body>
</html>
