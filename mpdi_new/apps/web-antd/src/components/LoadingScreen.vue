<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

/* =========================
   STATE
========================= */
const visible = ref(true)
const phase = ref<'boot' | 'scan' | 'verify' | 'done'>('boot')
const progress = ref(0)
const currentTask = ref('')
const tasksComplete = ref<string[]>([])
const glitchActive = ref(false)
const canvasRef = ref<HTMLCanvasElement | null>(null)
const hexVisible = ref(false)
const logoVisible = ref(false)
const barVisible = ref(false)
const exitActive = ref(false)

let animFrame: number
let glitchTimer: ReturnType<typeof setInterval>

/* =========================
   BOOT SEQUENCE
========================= */
const bootTasks = [
  { label: 'INITIALIZING KERNEL MODULES', duration: 260 },
  { label: 'MOUNTING SENSOR FILESYSTEM', duration: 220 },
  { label: 'LOADING NETWORK DRIVERS', duration: 200 },
  { label: 'ESTABLISHING NODE JAS-CGK-521', duration: 300 },
  { label: 'VERIFYING AES-256-GCM CERTS', duration: 240 },
  { label: 'SYNCING CARGO SENSOR ARRAY', duration: 280 },
  { label: 'CALIBRATING TERMINAL 521', duration: 220 },
  { label: 'LOADING ANALYTICS ENGINE', duration: 200 },
  { label: 'MPDI SYSTEM READY', duration: 180 },
]

const runBootSequence = async () => {
  progress.value = 100
  currentTask.value = 'BOOT COMPLETE'
  visible.value = false
}

const sleep = (ms: number) => new Promise((r) => setTimeout(r, ms))

/* =========================
   CANVAS — MATRIX RAIN
========================= */
onMounted(async () => {
  // Staggered reveals
  await sleep(100)
  hexVisible.value = true
  await sleep(200)
  logoVisible.value = true
  await sleep(300)
  barVisible.value = true

  // Canvas matrix rain
  const canvas = canvasRef.value
  if (canvas) {
    const ctx = canvas.getContext('2d')
    if (ctx) {
      const resize = () => {
        canvas.width = window.innerWidth
        canvas.height = window.innerHeight
      }
      resize()
      window.addEventListener('resize', resize)

      const chars = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン'.split('')
      const fontSize = 12
      const cols = Math.floor(canvas.width / fontSize)
      const drops: number[] = Array(cols).fill(1)

      const drawMatrix = () => {
        ctx.fillStyle = 'rgba(2, 10, 6, 0.06)'
        ctx.fillRect(0, 0, canvas.width, canvas.height)

        ctx.font = `${fontSize}px Share Tech Mono, monospace`

        drops.forEach((y, i) => {
          const char = chars[Math.floor(Math.random() * chars.length)]
          const x = i * fontSize

          // Bright leading char
          ctx.fillStyle = `rgba(180, 255, 220, 0.9)`
          ctx.fillText(char, x, y * fontSize)

          // Trail
          ctx.fillStyle = `rgba(0, 255, 136, ${0.05 + Math.random() * 0.08})`
          ctx.fillText(chars[Math.floor(Math.random() * chars.length)], x, (y - 1) * fontSize)

          if (y * fontSize > canvas.height && Math.random() > 0.975) {
            drops[i] = 0
          }
          drops[i]++
        })

        animFrame = requestAnimationFrame(drawMatrix)
      }
      drawMatrix()

      onUnmounted(() => {
        cancelAnimationFrame(animFrame)
        window.removeEventListener('resize', resize)
      })
    }
  }

  // Glitch interval
  glitchTimer = setInterval(() => {
    glitchActive.value = true
    setTimeout(() => { glitchActive.value = false }, 100)
  }, 2500 + Math.random() * 2000)

  // Run boot
  await runBootSequence()
  clearInterval(glitchTimer)
})

onUnmounted(() => {
  clearInterval(glitchTimer)
})

/* =========================
   COMPUTED
========================= */
const progressBarWidth = ref(0)
$watch: {
  // intentionally left for computed progress
}

const progressDisplay = () => Math.round(progress.value)
</script>

<template>
  <transition name="exit-transition">
    <div
      v-if="visible"
      class="loading-root"
      :class="{ 'glitch': glitchActive, 'exit': exitActive }"
    >
      <!-- Matrix rain canvas -->
      <canvas ref="canvasRef" class="matrix-canvas" />

      <!-- Static scanlines overlay -->
      <div class="scanlines" />

      <!-- Hex grid background -->
      <div class="hex-grid" :class="{ 'hex-in': hexVisible }">
        <svg class="hex-svg" viewBox="0 0 800 800" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
          <defs>
            <pattern id="lhex" width="80" height="70" patternUnits="userSpaceOnUse">
              <polygon
                points="40,4 76,22 76,58 40,76 4,58 4,22"
                fill="none"
                stroke="rgba(0,255,136,0.055)"
                stroke-width="1"
              />
            </pattern>
            <radialGradient id="hexFade" cx="50%" cy="50%" r="55%">
              <stop offset="0%" stop-color="rgba(0,255,136,0.06)"/>
              <stop offset="100%" stop-color="rgba(0,255,136,0)"/>
            </radialGradient>
          </defs>
          <rect width="100%" height="100%" fill="url(#lhex)"/>
          <rect width="100%" height="100%" fill="url(#hexFade)"/>
        </svg>
      </div>

      <!-- Corner brackets -->
      <div class="corner-bracket cb-tl">
        <svg width="70" height="70" viewBox="0 0 70 70">
          <path d="M2 68 L2 2 L68 2" fill="none" stroke="rgba(0,255,136,0.5)" stroke-width="2"/>
          <circle cx="2" cy="2" r="3" fill="#00ff88"/>
          <line x1="2" y1="20" x2="10" y2="20" stroke="rgba(0,255,136,0.4)" stroke-width="1"/>
          <line x1="20" y1="2" x2="20" y2="10" stroke="rgba(0,255,136,0.4)" stroke-width="1"/>
        </svg>
      </div>
      <div class="corner-bracket cb-tr">
        <svg width="70" height="70" viewBox="0 0 70 70">
          <path d="M2 2 L68 2 L68 68" fill="none" stroke="rgba(0,255,136,0.5)" stroke-width="2"/>
          <circle cx="68" cy="2" r="3" fill="#00ff88"/>
          <line x1="50" y1="2" x2="50" y2="10" stroke="rgba(0,255,136,0.4)" stroke-width="1"/>
          <line x1="60" y1="20" x2="68" y2="20" stroke="rgba(0,255,136,0.4)" stroke-width="1"/>
        </svg>
      </div>
      <div class="corner-bracket cb-bl">
        <svg width="70" height="70" viewBox="0 0 70 70">
          <path d="M2 2 L2 68 L68 68" fill="none" stroke="rgba(0,255,136,0.25)" stroke-width="1.5"/>
          <circle cx="2" cy="68" r="2.5" fill="rgba(0,255,136,0.5)"/>
        </svg>
      </div>
      <div class="corner-bracket cb-br">
        <svg width="70" height="70" viewBox="0 0 70 70">
          <path d="M68 2 L68 68 L2 68" fill="none" stroke="rgba(0,255,136,0.25)" stroke-width="1.5"/>
          <circle cx="68" cy="68" r="2.5" fill="rgba(0,255,136,0.5)"/>
        </svg>
      </div>

      <!-- Top HUD bar -->
      <div class="hud-top">
        <div class="hud-item">
          <span class="hud-dot"/>
          <span>NODE: JAS-CGK-521</span>
        </div>
        <div class="hud-divider"/>
        <div class="hud-item">
          <span>CARGO TERMINAL 521</span>
        </div>
        <div class="hud-divider"/>
        <div class="hud-item hud-right">
          <span>SOEKARNO-HATTA · CGK</span>
          <span class="hud-dot pulse"/>
        </div>
      </div>

      <!-- Main content -->
      <div class="main-content" :class="{ 'content-in': logoVisible }">

        <!-- Sensor SVG animation -->
        <div class="sensor-anim">
          <!-- Outer rings -->
          <div class="anim-ring ar-1"/>
          <div class="anim-ring ar-2"/>
          <div class="anim-ring ar-3"/>

          <!-- Sweep -->
          <div class="anim-sweep">
            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="sweep-svg">
              <defs>
                <radialGradient id="swpGrad" cx="50%" cy="50%" r="50%">
                  <stop offset="0%" stop-color="#00ff88" stop-opacity="0"/>
                  <stop offset="65%" stop-color="#00ff88" stop-opacity="0.04"/>
                  <stop offset="100%" stop-color="#00ff88" stop-opacity="0.2"/>
                </radialGradient>
              </defs>
              <path d="M100 100 L100 4 A96 96 0 0 1 196 100 Z" fill="url(#swpGrad)"/>
              <line x1="100" y1="100" x2="100" y2="4"
                stroke="rgba(0,255,136,0.7)" stroke-width="1.5" stroke-linecap="round"/>
              <line x1="100" y1="100" x2="196" y2="100"
                stroke="rgba(0,255,136,0.15)" stroke-width="1"/>
            </svg>
          </div>

          <!-- Center icon -->
          <div class="anim-center">
            <div class="center-glow"/>
            <svg class="center-icon" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" fill="none">
              <!-- Hexagon body -->
              <polygon
                points="40,5 70,22 70,58 40,75 10,58 10,22"
                fill="rgba(0,12,6,0.9)"
                stroke="#00ff88"
                stroke-width="1.5"
              />
              <!-- Inner hex dashed -->
              <polygon
                points="40,14 62,27 62,53 40,66 18,53 18,27"
                fill="none"
                stroke="rgba(0,255,136,0.2)"
                stroke-width="0.8"
                stroke-dasharray="2 3"
              />
              <!-- Cross guides -->
              <line x1="40" y1="14" x2="40" y2="66" stroke="rgba(0,255,136,0.1)" stroke-width="0.6"/>
              <line x1="18" y1="40" x2="62" y2="40" stroke="rgba(0,255,136,0.1)" stroke-width="0.6"/>
              <!-- Cargo box -->
              <rect x="26" y="28" width="28" height="24" rx="1.5"
                fill="none" stroke="#00ff88" stroke-width="1.5"/>
              <line x1="40" y1="28" x2="40" y2="52" stroke="#00ff88" stroke-width="1"/>
              <line x1="26" y1="40" x2="54" y2="40" stroke="#00ff88" stroke-width="1"/>
              <!-- Corner dots -->
              <rect x="27.5" y="29.5" width="4" height="4" rx="0.5"
                fill="rgba(0,255,136,0.35)" stroke="rgba(0,255,136,0.6)" stroke-width="0.5"/>
              <rect x="48.5" y="29.5" width="4" height="4" rx="0.5"
                fill="rgba(0,255,136,0.35)" stroke="rgba(0,255,136,0.6)" stroke-width="0.5"/>
              <rect x="27.5" y="46.5" width="4" height="4" rx="0.5"
                fill="rgba(0,255,136,0.35)" stroke="rgba(0,255,136,0.6)" stroke-width="0.5"/>
              <rect x="48.5" y="46.5" width="4" height="4" rx="0.5"
                fill="rgba(0,255,136,0.35)" stroke="rgba(0,255,136,0.6)" stroke-width="0.5"/>
              <!-- Center pulse dot -->
              <circle cx="40" cy="40" r="2.5" fill="#00ff88" class="c-pulse"/>
              <circle cx="40" cy="40" r="5" fill="none"
                stroke="rgba(0,255,136,0.4)" stroke-width="1" class="c-ring"/>
              <!-- Signal arcs top -->
              <path d="M40 13 Q47 8 40 5 Q33 8 40 13"
                fill="none" stroke="rgba(0,255,136,0.6)" stroke-width="1" class="sig-arc arc1"/>
              <path d="M40 9 Q50 3 40 0 Q30 3 40 9"
                fill="none" stroke="rgba(0,255,136,0.3)" stroke-width="0.7" class="sig-arc arc2"/>
            </svg>
          </div>

          <!-- Blips -->
          <div class="blip bp1"><span class="bdot"/></div>
          <div class="blip bp2"><span class="bdot"/></div>
          <div class="blip bp3"><span class="bdot"/></div>
          <div class="blip bp4"><span class="bdot"/></div>
        </div>

        <!-- Branding -->
        <div class="brand-block">
          <div class="brand-badge">
            <span class="bb-line"/>
            <span class="bb-text">PT JASA ANGKASA SEMESTA · IT INFRASTRUCTURE</span>
            <span class="bb-line"/>
          </div>
          <h1 class="brand-title" :class="{ 'glitch-text': glitchActive }">
            <span class="title-mpdi">MPDI</span>
            <span class="title-rest">MONITORING SYSTEM</span>
          </h1>
          <p class="brand-sub">CARGO SENSOR NETWORK · SOEKARNO-HATTA INTERNATIONAL AIRPORT</p>
        </div>

        <!-- Boot log terminal -->
        <div class="boot-terminal" :class="{ 'terminal-in': barVisible }">
          <div class="bt-header">
            <div class="bt-dots">
              <span class="btd d1"/>
              <span class="btd d2"/>
              <span class="btd d3"/>
            </div>
            <span class="bt-title">BOOT SEQUENCE LOG</span>
            <span class="bt-pid">PID: 1337</span>
          </div>
          <div class="bt-body">
            <div
              v-for="(task, idx) in tasksComplete"
              :key="idx"
              class="bt-line bt-done"
            >
              <span class="bt-prompt">›</span>
              <span class="bt-task">{{ task }}</span>
              <span class="bt-ok">[ OK ]</span>
            </div>
            <div v-if="tasksComplete.length < bootTasks.length" class="bt-line bt-active">
              <span class="bt-prompt">›</span>
              <span class="bt-task">{{ currentTask }}</span>
              <span class="bt-spinner-text">...</span>
            </div>
          </div>
        </div>

        <!-- Progress bar -->
        <div class="progress-wrap" :class="{ 'bar-in': barVisible }">
          <div class="prog-header">
            <span class="prog-label">SYSTEM INITIALIZATION</span>
            <span class="prog-pct">{{ progressDisplay() }}%</span>
          </div>

          <div class="prog-track">
            <!-- segment ticks -->
            <div class="prog-ticks">
              <span v-for="n in 20" :key="n" class="prog-tick"/>
            </div>
            <!-- fill -->
            <div
              class="prog-fill"
              :style="{ width: progress + '%' }"
            >
              <span class="prog-glow"/>
              <span class="prog-head"/>
            </div>
          </div>

          <div class="prog-footer">
            <div class="prog-items">
              <div class="prog-item" :class="{ active: progress > 0 }">
                <span class="pi-dot"/>
                <span>KERNEL</span>
              </div>
              <div class="prog-item" :class="{ active: progress > 25 }">
                <span class="pi-dot"/>
                <span>NETWORK</span>
              </div>
              <div class="prog-item" :class="{ active: progress > 50 }">
                <span class="pi-dot"/>
                <span>SENSORS</span>
              </div>
              <div class="prog-item" :class="{ active: progress > 75 }">
                <span class="pi-dot"/>
                <span>ANALYTICS</span>
              </div>
              <div class="prog-item" :class="{ active: progress >= 100 }">
                <span class="pi-dot"/>
                <span>READY</span>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /main-content -->

      <!-- Bottom HUD bar -->
      <div class="hud-bottom">
        <div class="hud-item">
          <span class="hud-dot" :class="{ 'dot-green': progress >= 100 }"/>
          <span>{{ progress >= 100 ? 'SYSTEM READY' : 'LOADING...' }}</span>
        </div>
        <div class="hud-divider"/>
        <div class="hud-item">
          <span>MPDI v2.4.1</span>
        </div>
        <div class="hud-divider"/>
        <div class="hud-item">
          <span>AES-256-GCM</span>
          <span class="hud-secure-icon">
            <svg width="8" height="8" viewBox="0 0 10 12" fill="none">
              <path d="M5 1L9 3v4c0 2.5-4 4-4 4S1 9.5 1 7V3L5 1z"
                fill="rgba(0,255,136,0.2)" stroke="rgba(0,255,136,0.6)" stroke-width="0.8"/>
            </svg>
          </span>
        </div>
      </div>

    </div>
  </transition>
</template>

<style scoped>
/* =================== FONTS =================== */
@import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@600;700;900&family=Rajdhani:wght@400;500;600;700&display=swap');

/* =================== VARIABLES =================== */
:root {
  --g: #00ff88;
  --g-dim: rgba(0,255,136,0.5);
  --g-glow: rgba(0,255,136,0.25);
  --g-border: rgba(0,255,136,0.18);
  --g-faint: rgba(0,255,136,0.06);
  --bg: #020a06;
  --text: #d0ffe0;
  --muted: #3a6648;
  --soft: #7ab890;
}

/* =================== ROOT =================== */
.loading-root {
  position: fixed;
  inset: 0;
  background: #020a06;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  overflow: hidden;
  font-family: 'Rajdhani', sans-serif;
}

.loading-root.glitch {
  animation: rootGlitch 0.1s steps(2) both;
}

@keyframes rootGlitch {
  0%   { filter: none; }
  30%  { filter: hue-rotate(60deg) saturate(2); transform: translate(-1px, 0); }
  60%  { filter: hue-rotate(-30deg); transform: translate(1px, 0); }
  100% { filter: none; transform: translate(0); }
}

/* =================== EXIT TRANSITION =================== */
.exit-transition-leave-active {
  transition: all 0.7s cubic-bezier(0.55, 0, 1, 0.45);
}
.exit-transition-leave-to {
  opacity: 0;
  transform: scale(1.04);
  filter: brightness(3) blur(3px);
}

.loading-root.exit {
  animation: exitFlash 0.15s ease 0.1s both;
}

@keyframes exitFlash {
  0%   { filter: none; }
  50%  { filter: brightness(2.5) saturate(3); }
  100% { filter: brightness(1); }
}

/* =================== MATRIX CANVAS =================== */
.matrix-canvas {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  opacity: 0.18;
  pointer-events: none;
}

/* =================== SCANLINES =================== */
.scanlines {
  position: absolute;
  inset: 0;
  background: repeating-linear-gradient(
    0deg,
    transparent,
    transparent 3px,
    rgba(0,0,0,0.08) 3px,
    rgba(0,0,0,0.08) 4px
  );
  pointer-events: none;
  z-index: 1;
}

/* =================== HEX GRID =================== */
.hex-grid {
  position: absolute;
  inset: 0;
  pointer-events: none;
  opacity: 0;
  transition: opacity 1.2s ease;
}
.hex-grid.hex-in { opacity: 1; }
.hex-svg { width: 100%; height: 100%; }

/* =================== CORNERS =================== */
.corner-bracket {
  position: absolute;
  z-index: 10;
  pointer-events: none;
  opacity: 0;
  animation: cornerIn 0.6s 0.3s ease both;
}
.cb-tl { top: 12px; left: 12px; }
.cb-tr { top: 12px; right: 12px; }
.cb-bl { bottom: 12px; left: 12px; }
.cb-br { bottom: 12px; right: 12px; }

@keyframes cornerIn {
  from { opacity: 0; transform: scale(0.6); }
  to   { opacity: 1; transform: scale(1); }
}

/* =================== HUD BARS =================== */
.hud-top,
.hud-bottom {
  position: absolute;
  left: 0;
  right: 0;
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 10px 80px;
  font-family: 'Share Tech Mono', monospace;
  font-size: 9px;
  letter-spacing: 2px;
  color: var(--muted);
  z-index: 10;
  opacity: 0;
  animation: hudSlide 0.7s 0.5s ease both;
}

.hud-top {
  top: 0;
  border-bottom: 1px solid var(--g-border);
  background: rgba(0,255,136,0.02);
  transform-origin: top;
}

.hud-bottom {
  bottom: 0;
  border-top: 1px solid var(--g-border);
  background: rgba(0,255,136,0.02);
  transform-origin: bottom;
}

@keyframes hudSlide {
  from { opacity: 0; }
  to   { opacity: 1; }
}

.hud-item {
  display: flex;
  align-items: center;
  gap: 7px;
}

.hud-right { margin-left: auto; }

.hud-divider {
  width: 1px;
  height: 12px;
  background: var(--g-border);
}

.hud-dot {
  display: block;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: rgba(0,255,136,0.3);
}

.hud-dot.pulse {
  background: var(--g);
  box-shadow: 0 0 6px var(--g);
  animation: blinkDot 1.5s ease-in-out infinite;
}

.hud-dot.dot-green {
  background: var(--g);
  box-shadow: 0 0 8px var(--g);
}

.hud-secure-icon {
  display: flex;
  align-items: center;
}

@keyframes blinkDot {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.2; }
}

/* =================== MAIN CONTENT =================== */
.main-content {
  position: relative;
  z-index: 5;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 28px;
  width: 100%;
  max-width: 640px;
  padding: 0 24px;
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.8s ease, transform 0.8s ease;
}

.main-content.content-in {
  opacity: 1;
  transform: translateY(0);
}

/* =================== SENSOR ANIMATION =================== */
.sensor-anim {
  position: relative;
  width: 220px;
  height: 220px;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Rings */
.anim-ring {
  position: absolute;
  border-radius: 50%;
  border: 1px solid rgba(0,255,136,0.15);
}

.ar-1 {
  width: 220px;
  height: 220px;
  border-color: rgba(0,255,136,0.1);
  border-style: dashed;
  animation: spinRing 20s linear infinite;
}
.ar-2 {
  width: 170px;
  height: 170px;
  animation: pulseAnim 2.5s ease-in-out infinite;
}
.ar-3 {
  width: 120px;
  height: 120px;
  border-color: rgba(0,255,136,0.2);
  animation: spinRing 8s linear infinite reverse;
}

@keyframes spinRing {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

@keyframes pulseAnim {
  0%, 100% {
    border-color: rgba(0,255,136,0.15);
    box-shadow: none;
  }
  50% {
    border-color: rgba(0,255,136,0.4);
    box-shadow: 0 0 20px rgba(0,255,136,0.08);
  }
}

/* Sweep */
.anim-sweep {
  position: absolute;
  width: 200px;
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: sweepRotate 3.5s linear infinite;
}

.sweep-svg {
  width: 100%;
  height: 100%;
}

@keyframes sweepRotate {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

/* Center */
.anim-center {
  position: relative;
  z-index: 10;
  width: 100px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.center-glow {
  position: absolute;
  inset: -20px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,255,136,0.14) 0%, transparent 70%);
  animation: glowPulse 2.2s ease-in-out infinite;
}

@keyframes glowPulse {
  0%, 100% { transform: scale(1); opacity: 0.7; }
  50%       { transform: scale(1.2); opacity: 1; }
}

.center-icon {
  width: 90px;
  height: 90px;
  filter: drop-shadow(0 0 10px rgba(0,255,136,0.4));
  animation: floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon {
  0%, 100% { transform: translateY(0); }
  50%       { transform: translateY(-6px); }
}

.c-pulse {
  animation: cpulse 1.8s ease-in-out infinite;
}
.c-ring {
  animation: cpulse 1.8s ease-in-out 0.4s infinite;
}
@keyframes cpulse {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.3; }
}

.sig-arc { transform-origin: 40px 13px; }
.arc1 { animation: arcPulse 2s ease-in-out infinite; }
.arc2 { animation: arcPulse 2s ease-in-out 0.4s infinite; }
@keyframes arcPulse {
  0%, 100% { opacity: 0.6; }
  50%       { opacity: 1; }
}

/* Blips */
.blip {
  position: absolute;
  width: 8px;
  height: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.bp1 { top: 18%; left: 22%; }
.bp2 { top: 22%; right: 18%; }
.bp3 { bottom: 20%; left: 35%; }
.bp4 { bottom: 25%; right: 24%; }

.bdot {
  display: block;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--g);
  box-shadow: 0 0 6px var(--g), 0 0 14px rgba(0,255,136,0.3);
  animation: blipBlink 2s ease-in-out infinite;
}
.bp1 .bdot { animation-delay: 0s; }
.bp2 .bdot { animation-delay: 0.5s; }
.bp3 .bdot { animation-delay: 1s; }
.bp4 .bdot { animation-delay: 1.5s; }

@keyframes blipBlink {
  0%, 100% { opacity: 1; transform: scale(1); }
  50%       { opacity: 0.2; transform: scale(0.4); }
}

/* =================== BRANDING =================== */
.brand-block {
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
}

.brand-badge {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 4px;
}

.bb-line {
  display: block;
  width: 36px;
  height: 1px;
  background: linear-gradient(to right, transparent, rgba(0,255,136,0.4));
}
.bb-line:last-child {
  background: linear-gradient(to left, transparent, rgba(0,255,136,0.4));
}

.bb-text {
  font-family: 'Share Tech Mono', monospace;
  font-size: 8px;
  letter-spacing: 2.5px;
  color: var(--muted);
  white-space: nowrap;
}

.brand-title {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 2px;
  margin: 0;
}

.brand-title.glitch-text .title-mpdi {
  animation: glitchText 0.1s steps(2) both;
}

@keyframes glitchText {
  0%   { transform: translate(0); }
  25%  { transform: translate(-3px, 1px); filter: hue-rotate(60deg); }
  50%  { transform: translate(3px, -1px); filter: hue-rotate(-30deg); }
  75%  { transform: translate(-1px, 0); }
  100% { transform: translate(0); filter: none; }
}

.title-mpdi {
  font-family: 'Orbitron', sans-serif;
  font-size: 52px;
  font-weight: 900;
  color: var(--g);
  line-height: 1;
  letter-spacing: -1px;
  text-shadow:
    0 0 40px rgba(0,255,136,0.5),
    0 0 80px rgba(0,255,136,0.15);
}

.title-rest {
  font-family: 'Orbitron', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: var(--text);
  letter-spacing: 7px;
  opacity: 0.8;
}

.brand-sub {
  font-family: 'Share Tech Mono', monospace;
  font-size: 9px;
  letter-spacing: 2px;
  color: var(--muted);
  margin-top: 2px;
}

/* =================== BOOT TERMINAL =================== */
.boot-terminal {
  width: 100%;
  background: rgba(0,6,3,0.8);
  border: 1px solid var(--g-border);
  border-radius: 3px;
  overflow: hidden;
  opacity: 0;
  transform: translateY(10px);
  transition: opacity 0.6s 0.4s ease, transform 0.6s 0.4s ease;
  box-shadow: 0 4px 24px rgba(0,0,0,0.5), inset 0 1px 0 rgba(0,255,136,0.05);
  max-height: 148px;
}

.boot-terminal.terminal-in {
  opacity: 1;
  transform: translateY(0);
}

.bt-header {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 7px 12px;
  background: rgba(0,255,136,0.04);
  border-bottom: 1px solid rgba(0,255,136,0.08);
}

.bt-dots { display: flex; gap: 5px; }

.btd {
  display: block;
  width: 7px;
  height: 7px;
  border-radius: 50%;
}
.d1 { background: rgba(255,80,80,0.65); }
.d2 { background: rgba(255,180,0,0.65); }
.d3 { background: rgba(0,255,136,0.65); }

.bt-title {
  font-family: 'Share Tech Mono', monospace;
  font-size: 8px;
  letter-spacing: 2px;
  color: var(--muted);
  flex: 1;
}

.bt-pid {
  font-family: 'Share Tech Mono', monospace;
  font-size: 8px;
  color: rgba(0,255,136,0.2);
}

.bt-body {
  padding: 10px 12px;
  display: flex;
  flex-direction: column;
  gap: 3px;
  max-height: 100px;
  overflow: hidden;
}

.bt-line {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Share Tech Mono', monospace;
  font-size: 9px;
  line-height: 1.5;
}

.bt-done {
  color: var(--muted);
}

.bt-active {
  color: var(--g);
}

.bt-prompt {
  color: var(--g);
  opacity: 0.5;
  flex-shrink: 0;
}

.bt-task {
  flex: 1;
  letter-spacing: 0.5px;
}

.bt-ok {
  color: rgba(0,255,136,0.4);
  letter-spacing: 1px;
  font-size: 8px;
}

.bt-spinner-text {
  color: var(--g);
  opacity: 0.7;
  animation: ellipsis 1.2s ease-in-out infinite;
  letter-spacing: 2px;
}

@keyframes ellipsis {
  0%, 100% { opacity: 0.7; }
  50%       { opacity: 0.2; }
}

/* =================== PROGRESS BAR =================== */
.progress-wrap {
  width: 100%;
  opacity: 0;
  transform: translateY(10px);
  transition: opacity 0.6s 0.6s ease, transform 0.6s 0.6s ease;
}

.progress-wrap.bar-in {
  opacity: 1;
  transform: translateY(0);
}

.prog-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
}

.prog-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: 9px;
  letter-spacing: 2.5px;
  color: var(--muted);
}

.prog-pct {
  font-family: 'Orbitron', sans-serif;
  font-size: 18px;
  font-weight: 700;
  color: var(--g);
  text-shadow: 0 0 16px rgba(0,255,136,0.4);
  min-width: 52px;
  text-align: right;
  transition: color 0.3s;
}

/* Track */
.prog-track {
  position: relative;
  height: 6px;
  background: rgba(0,255,136,0.06);
  border: 1px solid var(--g-border);
  border-radius: 1px;
  overflow: hidden;
  margin-bottom: 14px;
}

/* Tick marks */
.prog-ticks {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: stretch;
  pointer-events: none;
  z-index: 2;
}

.prog-tick {
  flex: 1;
  border-right: 1px solid rgba(0,255,136,0.06);
}
.prog-tick:last-child { border-right: none; }

/* Fill */
.prog-fill {
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  background: linear-gradient(
    to right,
    rgba(0,255,136,0.5) 0%,
    rgba(0,255,136,0.8) 80%,
    #00ff88 100%
  );
  border-radius: 1px;
  transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  z-index: 1;
}

.prog-glow {
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, transparent 60%, rgba(0,255,136,0.5));
  animation: glowSlide 2s ease-in-out infinite;
}

@keyframes glowSlide {
  from { opacity: 0.4; }
  50%  { opacity: 1; }
  to   { opacity: 0.4; }
}

.prog-head {
  position: absolute;
  right: -1px;
  top: -2px;
  bottom: -2px;
  width: 3px;
  background: #00ff88;
  box-shadow: 0 0 8px var(--g), 0 0 16px rgba(0,255,136,0.6);
  border-radius: 1px;
}

/* Phase items */
.prog-footer {}

.prog-items {
  display: flex;
  justify-content: space-between;
}

.prog-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  font-family: 'Share Tech Mono', monospace;
  font-size: 7px;
  letter-spacing: 1px;
  color: rgba(0,255,136,0.2);
  transition: color 0.4s;
}

.prog-item.active {
  color: var(--g);
}

.pi-dot {
  display: block;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: rgba(0,255,136,0.15);
  transition: background 0.4s, box-shadow 0.4s;
}

.prog-item.active .pi-dot {
  background: var(--g);
  box-shadow: 0 0 6px var(--g);
  animation: blinkDot 1.5s ease-in-out infinite;
}
</style>
