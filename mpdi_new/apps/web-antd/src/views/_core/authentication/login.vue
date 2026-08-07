<script lang="ts" setup>
import { ref, reactive, onMounted, onUnmounted } from 'vue'
import { useAuthStore } from '#/store'

defineOptions({ name: 'LoginMPDI' })




/**
 * ============================================================================
 * MPDI TELEMETRY SENSOR NETWORK DEFINITIONS
 * ============================================================================
 */

export interface ISensorTelemetryPacket {
  nodeId: string;
  timestamp: number;
  status: 'ONLINE' | 'OFFLINE' | 'MAINTENANCE' | 'CALIBRATING';
  encryption: 'AES-GCM-256' | 'CHACHA20-POLY1305' | 'NONE';
  metrics: {
    temperature: number;
    humidity: number;
    pressure: number;
    vibration: { x: number; y: number; z: number };
    batteryLevel: number;
    signalStrength: number;
  };
  geo: { lat: number; lng: number; elevation: number };
}

export interface ISystemDiagnostics {
  coreTemp: number[];
  memoryUsage: { total: number; used: number; free: number; cached: number };
  networkInterfaces: {
    id: string;
    type: 'ETH' | 'WIFI' | 'CELLULAR' | 'SATELLITE';
    rxBytes: number;
    txBytes: number;
    droppedPackets: number;
  }[];
  activeConnections: number;
  uptimeSeconds: number;
}

export interface IAuditLogEntry {
  eventId: string;
  timestamp: string;
  level: 'DEBUG' | 'INFO' | 'WARN' | 'ERROR' | 'CRITICAL';
  source: string;
  message: string;
  metadata?: Record<string, any>;
}

const authStore = useAuthStore()

/* ==========================================================================
   STATE MANAGEMENT
   ========================================================================== */

const username = ref('')
const password = ref('')
const showPassword = ref(false)
const errorMsg = ref('')
const isLoading = ref(false)
const loginSuccess = ref(false)

const loadingProgress = ref(0)
const currentStatusText = ref('AWAITING AUTHENTICATION...')
const statusHistory = ref<string[]>([])

const sysStats = reactive({
  cpu: 12,
  ram: 45,
  netUp: 120,
  netDown: 450,
  sensorsActive: 1024,
  sensorsWarning: 3,
  systemHealth: 99.9,
  uptime: '45d 12h 30m',
  lastSync: '0 ms ago'
})

const terminalLogs = ref<{ time: string; msg: string; type: 'info' | 'warn' | 'error' | 'success' }[]>([])
const maxLogs = 50

const addLog = (msg: string, type: 'info' | 'warn' | 'error' | 'success' = 'info') => {
  const now = new Date()
  const time = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}:${now.getSeconds().toString().padStart(2, '0')}.${now.getMilliseconds().toString().padStart(3, '0')}`
  terminalLogs.value.push({ time, msg, type })
  if (terminalLogs.value.length > maxLogs) terminalLogs.value.shift()
}

/* ==========================================================================
   CANVAS 1: NETWORK TOPOLOGY (BACKGROUND)
   ========================================================================== */

const bgCanvasRef = ref<HTMLCanvasElement | null>(null)
let bgAnimFrame: number

interface NetworkNode {
  x: number; y: number; vx: number; vy: number
  radius: number; baseRadius: number
  pulseSpeed: number; pulsePhase: number
  connections: NetworkNode[]
}

interface DataPacket {
  source: NetworkNode; target: NetworkNode
  progress: number; speed: number; size: number
}

const nodes: NetworkNode[] = []
const packets: DataPacket[] = []
const MAX_NODES = 80
const CONNECTION_DISTANCE = 180

const initBgCanvas = () => {
  const canvas = bgCanvasRef.value
  if (!canvas) return
  const ctx = canvas.getContext('2d', { alpha: false })
  if (!ctx) return

  let width = canvas.offsetWidth
  let height = canvas.offsetHeight

  const resize = () => {
    width = canvas.offsetWidth
    height = canvas.offsetHeight
    canvas.width = width * window.devicePixelRatio
    canvas.height = height * window.devicePixelRatio
    ctx.scale(window.devicePixelRatio, window.devicePixelRatio)
  }
  window.addEventListener('resize', resize)
  resize()

  for (let i = 0; i < MAX_NODES; i++) {
    nodes.push({
      x: Math.random() * width, y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.3, vy: (Math.random() - 0.5) * 0.3,
      radius: Math.random() * 1.5 + 0.5, baseRadius: Math.random() * 1.5 + 0.5,
      pulseSpeed: Math.random() * 0.05 + 0.01, pulsePhase: Math.random() * Math.PI * 2,
      connections: []
    })
  }

  let mouseX = -1000, mouseY = -1000

  canvas.addEventListener('mousemove', (e) => {
    const rect = canvas.getBoundingClientRect()
    mouseX = e.clientX - rect.left
    mouseY = e.clientY - rect.top
  })
  canvas.addEventListener('mouseleave', () => { mouseX = -1000; mouseY = -1000 })

  const draw = () => {
    ctx.fillStyle = '#030811'
    ctx.fillRect(0, 0, width, height)

    ctx.strokeStyle = 'rgba(0, 162, 255, 0.03)'
    ctx.lineWidth = 1
    const gridSize = 40
    ctx.beginPath()
    for (let x = 0; x < width; x += gridSize) { ctx.moveTo(x, 0); ctx.lineTo(x, height) }
    for (let y = 0; y < height; y += gridSize) { ctx.moveTo(0, y); ctx.lineTo(width, y) }
    ctx.stroke()

    for (let i = 0; i < nodes.length; i++) {
      const node = nodes[i]
      node.x += node.vx
      node.y += node.vy
      if (node.x < 0 || node.x > width) node.vx *= -1
      if (node.y < 0 || node.y > height) node.vy *= -1

      const dx = mouseX - node.x, dy = mouseY - node.y
      const dist = Math.sqrt(dx * dx + dy * dy)
      if (dist < 150) {
        const force = (150 - dist) / 150
        node.x -= (dx / dist) * force * 1.5
        node.y -= (dy / dist) * force * 1.5
      }

      node.connections = []
      for (let j = i + 1; j < nodes.length; j++) {
        const other = nodes[j]
        const cdx = node.x - other.x, cdy = node.y - other.y
        const cDist = Math.sqrt(cdx * cdx + cdy * cdy)
        if (cDist < CONNECTION_DISTANCE) {
          node.connections.push(other)
          const opacity = 1 - (cDist / CONNECTION_DISTANCE)
          ctx.beginPath()
          ctx.moveTo(node.x, node.y)
          ctx.lineTo(other.x, other.y)
          ctx.strokeStyle = `rgba(0, 200, 255, ${opacity * 0.15})`
          ctx.lineWidth = 0.5
          ctx.stroke()
          if (Math.random() < 0.0005) {
            packets.push({ source: node, target: other, progress: 0, speed: Math.random() * 0.01 + 0.005, size: Math.random() * 1.5 + 1 })
          }
        }
      }

      node.pulsePhase += node.pulseSpeed
      const pulse = Math.sin(node.pulsePhase) * 0.5 + 0.5
      node.radius = node.baseRadius + pulse * 1.5
      ctx.beginPath()
      ctx.arc(node.x, node.y, node.radius, 0, Math.PI * 2)
      ctx.fillStyle = `rgba(0, 220, 255, ${0.4 + pulse * 0.4})`
      ctx.fill()
    }

    for (let i = packets.length - 1; i >= 0; i--) {
      const pkt = packets[i]
      pkt.progress += pkt.speed
      if (pkt.progress >= 1) { packets.splice(i, 1); continue }
      const px = pkt.source.x + (pkt.target.x - pkt.source.x) * pkt.progress
      const py = pkt.source.y + (pkt.target.y - pkt.source.y) * pkt.progress
      ctx.beginPath()
      ctx.arc(px, py, pkt.size, 0, Math.PI * 2)
      ctx.fillStyle = '#00ffff'
      ctx.shadowColor = '#00ffff'
      ctx.shadowBlur = 8
      ctx.fill()
      ctx.shadowBlur = 0
    }

    bgAnimFrame = requestAnimationFrame(draw)
  }
  draw()

  return () => { window.removeEventListener('resize', resize); cancelAnimationFrame(bgAnimFrame) }
}

/* ==========================================================================
   CANVAS 2: TELEMETRY CHARTS
   ========================================================================== */

const chartCanvasRef = ref<HTMLCanvasElement | null>(null)
let chartAnimFrame: number

const initChartCanvas = () => {
  const canvas = chartCanvasRef.value
  if (!canvas) return
  const ctx = canvas.getContext('2d')
  if (!ctx) return

  let width = canvas.offsetWidth, height = canvas.offsetHeight

  const resize = () => {
    width = canvas.offsetWidth; height = canvas.offsetHeight
    canvas.width = width * window.devicePixelRatio
    canvas.height = height * window.devicePixelRatio
    ctx.scale(window.devicePixelRatio, window.devicePixelRatio)
  }
  window.addEventListener('resize', resize)
  resize()

  const dataPointsCPU: number[] = new Array(60).fill(sysStats.cpu)
  const dataPointsRAM: number[] = new Array(60).fill(sysStats.ram)
  let lastUpdate = Date.now()

  const draw = () => {
    ctx.clearRect(0, 0, width, height)
    const now = Date.now()
    if (now - lastUpdate > 1000) {
      sysStats.cpu = Math.min(100, Math.max(0, sysStats.cpu + (Math.random() - 0.5) * 10))
      sysStats.ram = Math.min(100, Math.max(0, sysStats.ram + (Math.random() - 0.5) * 5))
      sysStats.netUp = Math.floor(Math.random() * 500)
      sysStats.netDown = Math.floor(Math.random() * 1000)
      dataPointsCPU.push(sysStats.cpu); dataPointsCPU.shift()
      dataPointsRAM.push(sysStats.ram); dataPointsRAM.shift()
      lastUpdate = now
      sysStats.lastSync = 'just now'
    } else {
      sysStats.lastSync = `${Math.floor((now - lastUpdate))} ms ago`
    }

    const drawLineChart = (data: number[], color: string, yOffset: number, chartHeight: number) => {
      ctx.beginPath()
      const stepX = width / (data.length - 1)
      const gradient = ctx.createLinearGradient(0, yOffset, 0, yOffset + chartHeight)
      gradient.addColorStop(0, `${color}40`)
      gradient.addColorStop(1, `${color}00`)
      ctx.moveTo(0, yOffset + chartHeight)
      for (let i = 0; i < data.length; i++) {
        ctx.lineTo(i * stepX, yOffset + chartHeight - (data[i] / 100) * chartHeight)
      }
      ctx.lineTo(width, yOffset + chartHeight)
      ctx.fillStyle = gradient
      ctx.fill()
      ctx.beginPath()
      for (let i = 0; i < data.length; i++) {
        const x = i * stepX, y = yOffset + chartHeight - (data[i] / 100) * chartHeight
        if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y)
      }
      ctx.strokeStyle = color; ctx.lineWidth = 1.5; ctx.stroke()
    }

    drawLineChart(dataPointsCPU, '#00e5ff', 10, 40)
    drawLineChart(dataPointsRAM, '#0077ff', 60, 40)
    chartAnimFrame = requestAnimationFrame(draw)
  }
  draw()

  return () => { window.removeEventListener('resize', resize); cancelAnimationFrame(chartAnimFrame) }
}

/* ==========================================================================
   CANVAS 3: RADAR SCANNER
   ========================================================================== */

const radarCanvasRef = ref<HTMLCanvasElement | null>(null)
let radarAnimFrame: number

const initRadarCanvas = () => {
  const canvas = radarCanvasRef.value
  if (!canvas) return
  const ctx = canvas.getContext('2d')
  if (!ctx) return

  let width = canvas.offsetWidth, height = canvas.offsetHeight

  const resize = () => {
    width = canvas.offsetWidth; height = canvas.offsetHeight
    canvas.width = width * window.devicePixelRatio
    canvas.height = height * window.devicePixelRatio
    ctx.scale(window.devicePixelRatio, window.devicePixelRatio)
  }
  window.addEventListener('resize', resize)
  resize()

  let angle = 0
  const blips: { angle: number; dist: number; life: number; type: number }[] = []

  const draw = () => {
    ctx.clearRect(0, 0, width, height)
    const cx = width / 2, cy = height / 2
    const radius = Math.min(cx, cy) - 5

    ctx.strokeStyle = 'rgba(0, 200, 255, 0.1)'; ctx.lineWidth = 1
    for (let i = 1; i <= 4; i++) {
      ctx.beginPath(); ctx.arc(cx, cy, (radius / 4) * i, 0, Math.PI * 2); ctx.stroke()
    }
    ctx.beginPath()
    ctx.moveTo(cx, cy - radius); ctx.lineTo(cx, cy + radius)
    ctx.moveTo(cx - radius, cy); ctx.lineTo(cx + radius, cy)
    ctx.stroke()

    angle = (angle + 0.03) % (Math.PI * 2)
    ctx.beginPath()
    ctx.moveTo(cx, cy)
    ctx.arc(cx, cy, radius, angle, angle - 0.4, true)
    ctx.closePath()
    const gradient = ctx.createRadialGradient(cx, cy, 0, cx, cy, radius)
    gradient.addColorStop(0, 'rgba(0, 220, 255, 0.4)')
    gradient.addColorStop(1, 'rgba(0, 220, 255, 0.0)')
    ctx.fillStyle = gradient; ctx.fill()

    ctx.beginPath()
    ctx.moveTo(cx, cy)
    ctx.lineTo(cx + Math.cos(angle) * radius, cy + Math.sin(angle) * radius)
    ctx.strokeStyle = 'rgba(0, 255, 255, 0.8)'; ctx.lineWidth = 2; ctx.stroke()

    if (Math.random() < 0.05) {
      blips.push({ angle: angle + Math.random() * 0.2, dist: Math.random() * radius, life: 1.0, type: Math.random() > 0.9 ? 1 : 0 })
    }

    for (let i = blips.length - 1; i >= 0; i--) {
      const blip = blips[i]
      blip.life -= 0.01
      if (blip.life <= 0) { blips.splice(i, 1); continue }
      const bx = cx + Math.cos(blip.angle) * blip.dist
      const by = cy + Math.sin(blip.angle) * blip.dist
      ctx.beginPath(); ctx.arc(bx, by, 3, 0, Math.PI * 2)
      ctx.fillStyle = blip.type === 1 ? `rgba(255, 50, 100, ${blip.life})` : `rgba(0, 255, 200, ${blip.life})`
      ctx.fill()
      ctx.beginPath(); ctx.arc(bx, by, 3 + (1 - blip.life) * 10, 0, Math.PI * 2)
      ctx.strokeStyle = blip.type === 1 ? `rgba(255, 50, 100, ${blip.life * 0.5})` : `rgba(0, 255, 200, ${blip.life * 0.5})`
      ctx.stroke()
    }

    radarAnimFrame = requestAnimationFrame(draw)
  }
  draw()

  return () => { window.removeEventListener('resize', resize); cancelAnimationFrame(radarAnimFrame) }
}

/* ==========================================================================
   LIFECYCLE
   ========================================================================== */

let bgCleanup: () => void
let chartCleanup: () => void
let radarCleanup: () => void
let logInterval: any

onMounted(() => {
  bgCleanup = initBgCanvas() as () => void
  chartCleanup = initChartCanvas() as () => void
  radarCleanup = initRadarCanvas() as () => void

  const bootSequence = [
    { m: 'BOOT SEQUENCE INITIATED...', t: 'info' },
    { m: 'LOADING KERNEL MODULES', t: 'info' },
    { m: 'ESTABLISHING SECURE TUNNEL', t: 'info' },
    { m: 'SENSOR GRID: ONLINE', t: 'success' },
    { m: 'ENCRYPTION: AES-256-GCM', t: 'success' },
    { m: 'MONITORING DAEMON READY', t: 'info' }
  ]

  let delay = 0
  bootSequence.forEach((log) => {
    delay += Math.random() * 400 + 200
    setTimeout(() => { addLog(log.m, log.t as any) }, delay)
  })

  logInterval = setInterval(() => {
    const events = [
      'Heartbeat received from Node-CGK-7A',
      'Telemetry sync completed',
      'Optimizing routing tables',
      'Packet checksum verified',
      'Background indexer running',
      'Node-SUB-2B latency spike detected',
      'Checking SSL certificates validity'
    ]
    const types: ('info' | 'warn')[] = ['info', 'info', 'info', 'success', 'info', 'warn', 'info']
    const idx = Math.floor(Math.random() * events.length)
    addLog(events[idx], types[idx])
  }, 3500)
})

onUnmounted(() => {
  if (bgCleanup) bgCleanup()
  if (chartCleanup) chartCleanup()
  if (radarCleanup) radarCleanup()
  clearInterval(logInterval)
})

/* ==========================================================================
   AUTHENTICATION LOGIC
   ========================================================================== */

const handleLogin = async () => {
  errorMsg.value = ''

  if (!username.value || !password.value) {
    errorMsg.value = 'ACCESS DENIED: Credentials required'
    addLog('Authentication failed: Missing credentials', 'error')
    return
  }

  const steps = [
    { text: 'VERIFYING IDENTITY HASH...', duration: 600, target: 25 },
    { text: 'NEGOTIATING SECURE HANDSHAKE...', duration: 800, target: 55 },
    { text: 'DECRYPTING ACCESS TOKEN...', duration: 700, target: 85 },
    { text: 'ESTABLISHING SESSION...', duration: 500, target: 100 }
  ]

  try {
    // Only call the mock API to check credentials first
    await authStore.authLogin({ username: username.value, password: password.value }, async () => {
      // --- AUTHENTICATION SUCCESS ---
      isLoading.value = true
      loginSuccess.value = false
      loadingProgress.value = 0
      statusHistory.value = []
      addLog(`Auth request initiated for user [${username.value}]`, 'warn')

      for (const step of steps) {
        currentStatusText.value = step.text
        statusHistory.value.push(step.text)

        await new Promise<void>((resolve) => {
          const start = loadingProgress.value
          const diff = step.target - start
          const startTime = performance.now()

          const animate = (time: number) => {
            const elapsed = time - startTime
            const progress = Math.min(elapsed / step.duration, 1)
            loadingProgress.value = start + diff * progress
            if (progress < 1) requestAnimationFrame(animate)
            else resolve()
          }
          requestAnimationFrame(animate)
        })
      }

      currentStatusText.value = 'AUTHENTICATING WITH SERVER...'
      loginSuccess.value = true
      currentStatusText.value = 'ACCESS GRANTED'
      addLog('Authentication successful. Routing to dashboard...', 'success')

      // Hold success state briefly before redirect
      await new Promise(r => setTimeout(r, 1000))

      const { useUserStore } = await import('@vben/stores')
      const userStore = useUserStore()

      // ← FIX: Gunakan hard reload agar BasicLayout & dynamic routes di-init ulang dari awal
      const targetPath = userStore.userInfo?.homePath || '/analytics'
      const isHash = import.meta.env.VITE_ROUTER_HISTORY === 'hash'
      const baseUrl = import.meta.env.BASE_URL
      
      if (isHash) {
        window.location.href = `${baseUrl}#${targetPath}`
      } else {
        const cleanBase = baseUrl.endsWith('/') ? baseUrl.slice(0, -1) : baseUrl
        const cleanPath = targetPath.startsWith('/') ? targetPath : `/${targetPath}`
        window.location.href = `${cleanBase}${cleanPath}`
      }
    })

  } catch (err: any) {
    // --- AUTHENTICATION FAILED ---
    loginSuccess.value = false
    loadingProgress.value = 0
    errorMsg.value = err?.message || 'INVALID CREDENTIALS'
    currentStatusText.value = 'AUTH FAILED'
    addLog(`Authentication rejected: ${errorMsg.value}`, 'error')
    isLoading.value = false
  }
}

const handleKey = (e: KeyboardEvent) => {
  if (e.key === 'Enter' && !isLoading.value) handleLogin()
}
</script>

<template>
  <div class="login-layout">
    <!-- Background Canvas -->
    <canvas ref="bgCanvasRef" class="bg-canvas"></canvas>
    <div class="bg-overlay"></div>

    <div class="content-container">

      <!-- ========================================================= -->
      <!-- LEFT PANEL: VISUAL MONITORING DASHBOARD                   -->
      <!-- ========================================================= -->
      <div class="panel-left">

        <!-- Header -->
        <div class="brand-header">
          <div class="logo-box">
            <svg class="logo-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M50 5 L95 25 L95 75 L50 95 L5 75 L5 25 Z" stroke="var(--accent-primary)" stroke-width="2" fill="rgba(0, 229, 255, 0.05)"/>
              <circle cx="50" cy="50" r="20" stroke="var(--accent-secondary)" stroke-width="2" stroke-dasharray="4 4"/>
              <circle cx="50" cy="50" r="10" fill="var(--accent-primary)"/>
              <path d="M50 25 L50 5" stroke="var(--accent-primary)" stroke-width="2"/>
              <path d="M50 75 L50 95" stroke="var(--accent-primary)" stroke-width="2"/>
              <path d="M28 38 L14 28" stroke="var(--accent-primary)" stroke-width="2"/>
              <path d="M72 62 L86 72" stroke="var(--accent-primary)" stroke-width="2"/>
              <path d="M72 38 L86 28" stroke="var(--accent-primary)" stroke-width="2"/>
              <path d="M28 62 L14 72" stroke="var(--accent-primary)" stroke-width="2"/>
            </svg>
          </div>
          <div class="brand-text">
            <h1 class="brand-title">MPDI SENSOR OPS</h1>
            <p class="brand-subtitle">SECURE TELEMETRY GATEWAY v4.2</p>
          </div>
        </div>

        <!-- Main Visuals Grid -->
        <div class="visuals-grid">

          <!-- Radar Container -->
          <div class="widget radar-widget">
            <div class="widget-header">
              <span class="widget-title">GEO-SPATIAL SCANNER</span>
              <span class="status-dot pulsing-green"></span>
            </div>
            <div class="widget-body radar-body">
              <canvas ref="radarCanvasRef" class="radar-canvas"></canvas>
              <svg class="radar-bg-svg" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                <g stroke="rgba(0, 229, 255, 0.1)" stroke-width="1" fill="none">
                  <line x1="327" y1="57" x2="298" y2="74" stroke="rgba(0, 229, 255, 0.091)" />
                  <circle cx="327" cy="57" r="0.83" fill="rgba(0, 229, 255, 0.183)" />
                  <line x1="377" y1="52" x2="390" y2="69" stroke="rgba(0, 229, 255, 0.184)" />
                  <line x1="44" y1="302" x2="41" y2="274" stroke="rgba(0, 229, 255, 0.054)" />
                  <line x1="111" y1="119" x2="113" y2="127" stroke="rgba(0, 229, 255, 0.054)" />
                  <line x1="101" y1="366" x2="112" y2="380" stroke="rgba(0, 229, 255, 0.132)" />
                  <line x1="112" y1="229" x2="119" y2="216" stroke="rgba(0, 229, 255, 0.171)" />
                  <line x1="3" y1="388" x2="24" y2="368" stroke="rgba(0, 229, 255, 0.155)" />
                  <line x1="174" y1="142" x2="153" y2="125" stroke="rgba(0, 229, 255, 0.194)" />
                  <line x1="172" y1="52" x2="147" y2="46" stroke="rgba(0, 229, 255, 0.065)" />
                </g>
              </svg>
              <div class="radar-overlay">
                <div class="coord-text top-left">LAT: -6.1256</div>
                <div class="coord-text bottom-right">LON: 106.6550</div>
              </div>
            </div>
          </div>

          <!-- Telemetry Charts -->
          <div class="widget charts-widget">
            <div class="widget-header">
              <span class="widget-title">REAL-TIME TELEMETRY</span>
              <span class="widget-meta">SYNC: {{ sysStats.lastSync }}</span>
            </div>
            <div class="widget-body">
              <canvas ref="chartCanvasRef" class="chart-canvas"></canvas>
              <div class="chart-legend">
                <div class="legend-item">
                  <span class="legend-color" style="background: var(--accent-primary)"></span>
                  <span>CPU: {{ Math.round(sysStats.cpu) }}%</span>
                </div>
                <div class="legend-item">
                  <span class="legend-color" style="background: var(--accent-secondary)"></span>
                  <span>RAM: {{ Math.round(sysStats.ram) }}%</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Stats Grid -->
          <div class="stats-grid">
            <div class="stat-box">
              <span class="stat-label">ACTIVE SENSORS</span>
              <span class="stat-value text-primary">{{ sysStats.sensorsActive }}</span>
            </div>
            <div class="stat-box">
              <span class="stat-label">NETWORK UP</span>
              <span class="stat-value">{{ sysStats.netUp }} Mbps</span>
            </div>
            <div class="stat-box">
              <span class="stat-label">NETWORK DOWN</span>
              <span class="stat-value">{{ sysStats.netDown }} Mbps</span>
            </div>
            <div class="stat-box">
              <span class="stat-label">ANOMALIES</span>
              <span class="stat-value" :class="{'text-danger': sysStats.sensorsWarning > 0}">{{ sysStats.sensorsWarning }}</span>
            </div>
          </div>

        </div>

        <!-- Terminal Logs -->
        <div class="widget terminal-widget">
          <div class="widget-header">
            <span class="widget-title">SYSTEM EVENT LOG</span>
            <div class="header-controls">
              <span class="ctrl-btn bg-danger"></span>
              <span class="ctrl-btn bg-warning"></span>
              <span class="ctrl-btn bg-success"></span>
            </div>
          </div>
          <div class="terminal-body">
            <div v-for="(log, idx) in terminalLogs" :key="idx" class="log-line" :class="`log-${log.type}`">
              <span class="log-time">[{{ log.time }}]</span>
              <span class="log-prefix">sys@mpdi:~#</span>
              <span class="log-msg">{{ log.msg }}</span>
            </div>
            <div class="log-line">
              <span class="log-prefix">sys@mpdi:~#</span>
              <span class="cursor-blink">_</span>
            </div>
          </div>
        </div>

      </div>

      <!-- ========================================================= -->
      <!-- RIGHT PANEL: AUTHENTICATION FORM                          -->
      <!-- ========================================================= -->
      <div class="panel-right">

        <div class="auth-card" :class="{'is-loading': isLoading, 'is-success': loginSuccess}">

          <!-- Card Decorative Elements -->
          <div class="corner top-left"></div>
          <div class="corner top-right"></div>
          <div class="corner bottom-left"></div>
          <div class="corner bottom-right"></div>
          <div class="edge-glow"></div>

          <div class="auth-header">
            <h2 class="auth-title">IDENTIFICATION REQUIRED</h2>
            <p class="auth-desc">Please enter your credentials to access the secure network.</p>
          </div>

          <!-- Error Alert -->
          <div class="error-alert" v-if="errorMsg" :class="{'shake-anim': errorMsg}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ errorMsg }}</span>
          </div>

          <!-- Login Form -->
          <div class="auth-form" v-if="!isLoading && !loginSuccess">

            <div class="input-group">
              <label class="input-label">OPERATOR ID</label>
              <div class="input-wrapper">
                <div class="input-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg>
                </div>
                <input
                  type="text"
                  v-model="username"
                  @keydown="handleKey"
                  placeholder="Enter your ID"
                  autocomplete="username"
                  class="cyber-input"
                />
              </div>
            </div>

            <div class="input-group">
              <label class="input-label">SECURITY KEY</label>
              <div class="input-wrapper">
                <div class="input-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                  </svg>
                </div>
                <input
                  :type="showPassword ? 'text' : 'password'"
                  v-model="password"
                  @keydown="handleKey"
                  placeholder="Enter your password"
                  autocomplete="current-password"
                  class="cyber-input"
                />
                <button class="toggle-pwd-btn" @click="showPassword = !showPassword" type="button">
                  <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                  </svg>
                </button>
              </div>
            </div>


            <button class="cyber-btn" @click="handleLogin">
              <span class="btn-text">INITIALIZE CONNECTION</span>
              <span class="btn-glitch"></span>
            </button>

          </div>

          <!-- Loading Sequence UI -->
          <div class="auth-loading" v-else>

            <div class="loader-ring" :class="{'success': loginSuccess}">
              <!-- Ring SVG: di-rotate -90deg agar progress mulai dari atas -->
              <svg class="ring-svg" viewBox="0 0 100 100">
                <circle class="ring-bg" cx="50" cy="50" r="45"></circle>
                <circle class="ring-fg" cx="50" cy="50" r="45" :stroke-dasharray="283" :stroke-dashoffset="283 - (283 * loadingProgress) / 100"></circle>
              </svg>
              <!-- Check mark SVG terpisah: TIDAK kena rotate, posisi absolute di tengah -->
              <svg v-if="loginSuccess" class="check-svg" viewBox="0 0 100 100">
                <path class="check-mark" d="M25 52 L42 68 L75 32" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <div class="loader-percentage" v-if="!loginSuccess">{{ Math.floor(loadingProgress) }}%</div>
            </div>

            <div class="status-display">
              <h3 class="status-title" :class="{'text-success': loginSuccess}">{{ currentStatusText }}</h3>
              <div class="status-history">
                <div class="hist-item" v-for="(txt, idx) in statusHistory" :key="idx">
                  <span class="hist-icon">✓</span> {{ txt }}
                </div>
              </div>
            </div>

          </div>

          <!-- Footer -->
          <div class="auth-footer">
            <div class="footer-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
              <span>Encrypted TLS 1.3</span>
            </div>
            <div class="footer-item">
              <span class="status-dot pulsing-green"></span>
              <span>Node: Jas-CGK</span>
            </div>
          </div>

        </div>

      </div>

    </div>
  </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;700&family=Orbitron:wght@500;700;900&display=swap');

:root {
  --bg-base: #030811;
  --bg-surface: rgba(8, 15, 28, 0.6);
  --bg-surface-solid: #0a1322;
  --bg-surface-light: rgba(15, 30, 55, 0.8);
  --border-color: rgba(0, 200, 255, 0.15);
  --border-highlight: rgba(0, 200, 255, 0.5);
  --text-main: #e2f1ff;
  --text-muted: #7a9cce;
  --accent-primary: #00e5ff;
  --accent-secondary: #0077ff;
  --accent-success: #00ffaa;
  --accent-warning: #ffaa00;
  --accent-danger: #ff3366;
  --font-sans: 'Inter', sans-serif;
  --font-mono: 'JetBrains Mono', monospace;
  --font-display: 'Orbitron', sans-serif;
  --shadow-glow: 0 0 20px rgba(0, 229, 255, 0.15);
  --shadow-glow-strong: 0 0 30px rgba(0, 229, 255, 0.3);
}

* { box-sizing: border-box; }

.login-layout {
  position: relative;
  width: 100vw;
  height: 100vh;
  background-color: var(--bg-base);
  color: var(--text-main);
  font-family: var(--font-sans);
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
}

.bg-canvas {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  z-index: 0;
}

.bg-overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: radial-gradient(circle at 50% 50%, transparent 0%, var(--bg-base) 100%);
  z-index: 1;
  pointer-events: none;
}

.content-container {
  position: relative;
  z-index: 10;
  display: flex;
  width: 100%;
  max-width: 1600px;
  height: 100%;
  padding: 40px;
  gap: 60px;
}


/* LEFT PANEL */
.panel-left {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 24px;
  height: 100%;
  max-width: 65%;
  animation: slideInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.brand-header { display: flex; align-items: center; gap: 20px; margin-bottom: 10px; }

.logo-box { width: 60px; height: 60px; filter: drop-shadow(0 0 10px var(--accent-primary)); }

.logo-svg { width: 100%; height: 100%; animation: spinLogo 20s linear infinite; }

.brand-title {
  font-family: var(--font-display);
  font-size: 28px; font-weight: 900;
  color: #fff; letter-spacing: 2px; margin: 0;
  text-shadow: 0 0 15px var(--accent-primary);
}

.brand-subtitle {
  font-family: var(--font-mono);
  font-size: 12px; color: var(--accent-primary);
  margin: 4px 0 0 0; letter-spacing: 1px;
}

.visuals-grid { display: grid; grid-template-columns: 1fr 1fr; grid-template-rows: auto auto; gap: 20px; }

.widget {
  background: var(--bg-surface);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  display: flex; flex-direction: column;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
}

.widget-header {
  padding: 10px 16px;
  background: rgba(0, 0, 0, 0.3);
  border-bottom: 1px solid var(--border-color);
  display: flex; justify-content: space-between; align-items: center;
}

.widget-title { font-family: var(--font-mono); font-size: 11px; color: var(--text-muted); letter-spacing: 1px; }
.widget-meta { font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); }

.widget-body {
  position: relative; flex: 1;
  min-height: 200px;
  display: flex; justify-content: center; align-items: center;
  padding: 15px;
}

.radar-widget { grid-column: 1 / 2; grid-row: 1 / 2; }
.radar-body { padding: 0; }

.radar-canvas { width: 100%; height: 100%; position: absolute; top: 0; left: 0; }

.radar-bg-svg {
  position: absolute; top: 0; left: 0;
  width: 100%; height: 100%;
  pointer-events: none; opacity: 0.5;
  animation: pulse-svg 10s ease-in-out infinite;
}

@keyframes pulse-svg {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 0.6; }
}

.radar-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; }

.coord-text { position: absolute; font-family: var(--font-mono); font-size: 10px; color: var(--accent-primary); opacity: 0.6; }
.coord-text.top-left { top: 10px; left: 10px; }
.coord-text.bottom-right { bottom: 10px; right: 10px; }

.charts-widget { grid-column: 2 / 3; grid-row: 1 / 2; }
.chart-canvas { width: 100%; height: 100%; position: absolute; top: 0; left: 0; }

.chart-legend { position: absolute; bottom: 10px; left: 10px; display: flex; gap: 15px; }

.legend-item { display: flex; align-items: center; gap: 6px; font-family: var(--font-mono); font-size: 10px; color: var(--text-main); }
.legend-color { width: 8px; height: 8px; border-radius: 50%; }

.stats-grid { grid-column: 1 / 3; grid-row: 2 / 3; display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }

.stat-box {
  background: var(--bg-surface);
  border: 1px solid var(--border-color);
  border-radius: 8px; padding: 16px;
  display: flex; flex-direction: column; gap: 8px;
  backdrop-filter: blur(10px);
  position: relative; overflow: hidden;
}

.stat-box::before { content: ''; position: absolute; top: 0; left: 0; width: 3px; height: 100%; background: var(--accent-secondary); }
.stat-box:last-child::before { background: var(--accent-warning); }

.stat-label { font-family: var(--font-mono); font-size: 10px; color: var(--text-muted); letter-spacing: 0.5px; }
.stat-value { font-family: var(--font-display); font-size: 24px; font-weight: 700; color: var(--text-main); }

.text-primary { color: var(--accent-primary) !important; }
.text-danger { color: var(--accent-danger) !important; text-shadow: 0 0 10px var(--accent-danger); }

.terminal-widget { flex: 1; min-height: 200px; }

.header-controls { display: flex; gap: 6px; }
.ctrl-btn { width: 10px; height: 10px; border-radius: 50%; }
.bg-danger { background-color: var(--accent-danger); }
.bg-warning { background-color: var(--accent-warning); }
.bg-success { background-color: var(--accent-success); }

.terminal-body {
  padding: 15px;
  font-family: var(--font-mono); font-size: 11px; line-height: 1.6;
  overflow-y: auto; height: 100%;
  display: flex; flex-direction: column; justify-content: flex-end;
}

.log-line { display: flex; gap: 10px; word-break: break-all; animation: fadeIn 0.3s ease-in; }
.log-time { color: #5a7b9c; }
.log-prefix { color: var(--accent-secondary); }
.log-msg { color: var(--text-main); }
.log-info .log-msg { color: var(--text-main); }
.log-warn .log-msg { color: var(--accent-warning); }
.log-error .log-msg { color: var(--accent-danger); }
.log-success .log-msg { color: var(--accent-success); }

.cursor-blink { animation: blink 1s step-end infinite; color: var(--accent-primary); }

/* RIGHT PANEL */
.panel-right {
  width: 420px;
  display: flex; align-items: center; justify-content: flex-end;
  animation: slideInRight 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.auth-card {
  width: 100%;
  background: rgba(6, 12, 22, 0.85);
  border: 1px solid var(--border-color);
  border-radius: 12px; padding: 40px;
  position: relative;
  backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), inset 0 0 0 1px rgba(0, 229, 255, 0.05);
  transition: all 0.4s ease;
  overflow: hidden;
}

.auth-card::before {
  content: '';
  position: absolute; top: -50%; left: -50%;
  width: 200%; height: 200%;
  background: conic-gradient(transparent, transparent, transparent, rgba(0, 229, 255, 0.1));
  animation: rotateGlow 15s linear infinite;
  pointer-events: none; z-index: -1;
}

.auth-card.is-loading { border-color: var(--accent-secondary); box-shadow: 0 0 40px rgba(0, 119, 255, 0.2); }
.auth-card.is-success { border-color: var(--accent-success); box-shadow: 0 0 40px rgba(0, 255, 170, 0.2); }

.corner { position: absolute; width: 15px; height: 15px; border-color: var(--accent-primary); border-style: solid; transition: all 0.3s; }
.top-left { top: -1px; left: -1px; border-width: 2px 0 0 2px; border-top-left-radius: 12px; }
.top-right { top: -1px; right: -1px; border-width: 2px 2px 0 0; border-top-right-radius: 12px; }
.bottom-left { bottom: -1px; left: -1px; border-width: 0 0 2px 2px; border-bottom-left-radius: 12px; }
.bottom-right { bottom: -1px; right: -1px; border-width: 0 2px 2px 0; border-bottom-right-radius: 12px; }
.auth-card:hover .corner { width: 25px; height: 25px; }

.edge-glow {
  position: absolute; top: 0; left: -100%;
  width: 50%; height: 2px;
  background: linear-gradient(90deg, transparent, var(--accent-primary), transparent);
  animation: scanline 4s linear infinite;
}

.auth-header { text-align: center; margin-bottom: 35px; }
.auth-title { font-family: var(--font-display); font-size: 20px; color: var(--text-main); margin: 0 0 10px 0; letter-spacing: 1px; }
.auth-desc { font-size: 13px; color: var(--text-muted); margin: 0; line-height: 1.5; }

.error-alert {
  background: rgba(255, 51, 102, 0.1);
  border: 1px solid rgba(255, 51, 102, 0.3);
  border-radius: 6px; padding: 12px 15px; margin-bottom: 25px;
  display: flex; align-items: center; gap: 12px;
  color: var(--accent-danger); font-size: 13px; font-weight: 500;
}
.error-alert svg { width: 18px; height: 18px; flex-shrink: 0; }
.shake-anim { animation: shake 0.4s cubic-bezier(.36,.07,.19,.97) both; }

.input-group { margin-bottom: 25px; }
.input-label { display: block; font-family: var(--font-mono); font-size: 11px; color: var(--text-muted); margin-bottom: 8px; letter-spacing: 1px; }

.input-wrapper {
  position: relative; display: flex; align-items: center;
  background: rgba(10, 20, 35, 0.5);
  border: 1px solid var(--border-color);
  border-radius: 6px; transition: all 0.3s ease; overflow: hidden;
}
.input-wrapper:focus-within { border-color: var(--accent-primary); background: rgba(15, 30, 55, 0.7); box-shadow: 0 0 15px rgba(0, 229, 255, 0.1); }

.input-icon { padding: 0 15px; color: var(--text-muted); display: flex; align-items: center; justify-content: center; transition: color 0.3s; }
.input-icon svg { width: 18px; height: 18px; }
.input-wrapper:focus-within .input-icon { color: var(--accent-primary); }

.cyber-input { flex: 1; background: transparent; border: none; padding: 14px 15px 14px 0; color: var(--text-main); font-family: var(--font-mono); font-size: 14px; outline: none; }
.cyber-input::placeholder { color: rgba(122, 156, 206, 0.4); }

.toggle-pwd-btn { background: none; border: none; padding: 0 15px; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; transition: color 0.2s; }
.toggle-pwd-btn:hover { color: var(--text-main); }
.toggle-pwd-btn svg { width: 18px; height: 18px; }

.auth-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

.cyber-checkbox { display: flex; align-items: center; position: relative; padding-left: 28px; cursor: pointer; font-size: 12px; color: var(--text-muted); user-select: none; }
.cyber-checkbox input { position: absolute; opacity: 0; cursor: pointer; height: 0; width: 0; }
.checkmark { position: absolute; top: 50%; left: 0; transform: translateY(-50%); height: 18px; width: 18px; background-color: rgba(10, 20, 35, 0.5); border: 1px solid var(--border-color); border-radius: 4px; transition: all 0.2s; }
.cyber-checkbox:hover input ~ .checkmark { border-color: var(--accent-primary); }
.cyber-checkbox input:checked ~ .checkmark { background-color: rgba(0, 229, 255, 0.2); border-color: var(--accent-primary); }
.checkmark:after { content: ""; position: absolute; display: none; left: 6px; top: 2px; width: 5px; height: 10px; border: solid var(--accent-primary); border-width: 0 2px 2px 0; transform: rotate(45deg); }
.cyber-checkbox input:checked ~ .checkmark:after { display: block; }

.cyber-btn {
  position: relative; width: 100%; padding: 16px;
  background: rgba(0, 229, 255, 0.1);
  border: 1px solid var(--accent-primary);
  border-radius: 6px; color: var(--accent-primary);
  font-family: var(--font-display); font-size: 14px; font-weight: 700; letter-spacing: 2px;
  cursor: pointer; overflow: hidden; transition: all 0.3s;
  box-shadow: inset 0 0 10px rgba(0, 229, 255, 0.1);
}
.cyber-btn:hover { background: rgba(0, 229, 255, 0.2); box-shadow: 0 0 20px rgba(0, 229, 255, 0.3), inset 0 0 15px rgba(0, 229, 255, 0.2); color: #fff; }
.cyber-btn:active { transform: scale(0.98); }

.btn-glitch { position: absolute; top: 0; left: -100%; width: 50%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent); transform: skewX(-20deg); transition: none; }
.cyber-btn:hover .btn-glitch { left: 200%; transition: left 0.6s ease-in-out; }

.auth-loading { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px 0; min-height: 280px; }

.loader-ring { position: relative; width: 120px; height: 120px; margin-bottom: 30px; }
.ring-svg { width: 100%; height: 100%; transform: rotate(-90deg); }
.check-svg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
.ring-bg { fill: none; stroke: rgba(0, 200, 255, 0.1); stroke-width: 6; }
.ring-fg { fill: none; stroke: var(--accent-secondary); stroke-width: 6; stroke-linecap: round; transition: stroke-dashoffset 0.1s linear, stroke 0.5s ease; }
.loader-ring.success .ring-fg { stroke: var(--accent-success); }
.loader-percentage { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-family: var(--font-display); font-size: 24px; font-weight: 700; color: var(--text-main); text-shadow: 0 0 10px rgba(0, 200, 255, 0.5); }
.check-mark { color: var(--accent-success); stroke-dasharray: 100; stroke-dashoffset: 100; animation: drawCheck 0.5s ease forwards; }

.status-display { width: 100%; }
.status-title { text-align: center; font-family: var(--font-mono); font-size: 14px; color: var(--accent-secondary); margin: 0 0 20px 0; letter-spacing: 1px; }
.status-history { display: flex; flex-direction: column; gap: 10px; }
.hist-item { font-family: var(--font-mono); font-size: 11px; color: var(--text-muted); display: flex; align-items: center; gap: 8px; animation: slideUpFade 0.3s ease forwards; }
.hist-icon { color: var(--accent-success); font-weight: bold; }
.text-success { color: var(--accent-success) !important; }

.auth-footer { margin-top: 40px; display: flex; justify-content: space-between; border-top: 1px solid var(--border-color); padding-top: 20px; }
.footer-item { display: flex; align-items: center; gap: 8px; font-family: var(--font-mono); font-size: 11px; color: var(--text-muted); }
.footer-item svg { width: 14px; height: 14px; color: var(--accent-primary); }

.status-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.pulsing-green { background-color: var(--accent-success); box-shadow: 0 0 10px var(--accent-success); animation: pulse 2s infinite; }

/* HOVER UTILITIES */
.hover-glow:hover { box-shadow: 0 0 15px rgba(0, 229, 255, 0.4); transform: translateY(-1px); }
.focus-ring:focus-visible { outline: 2px solid var(--accent-primary); outline-offset: 2px; }

/* ANIMATIONS */
@keyframes spinLogo { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
@keyframes slideInLeft { 0% { opacity: 0; transform: translateX(-50px); } 100% { opacity: 1; transform: translateX(0); } }
@keyframes slideInRight { 0% { opacity: 0; transform: translateX(50px); } 100% { opacity: 1; transform: translateX(0); } }
@keyframes scanline { 0% { left: -100%; } 100% { left: 200%; } }
@keyframes rotateGlow { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
@keyframes shake {
  10%, 90% { transform: translate3d(-1px, 0, 0); }
  20%, 80% { transform: translate3d(2px, 0, 0); }
  30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
  40%, 60% { transform: translate3d(4px, 0, 0); }
}
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(0, 255, 170, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(0, 255, 170, 0); }
  100% { box-shadow: 0 0 0 0 rgba(0, 255, 170, 0); }
}
@keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
@keyframes fadeIn { 0% { opacity: 0; } 100% { opacity: 1; } }
@keyframes slideUpFade { 0% { opacity: 0; transform: translateY(10px); } 100% { opacity: 1; transform: translateY(0); } }
@keyframes drawCheck {
  0% { stroke-dashoffset: 100; }
  100% { stroke-dashoffset: 0; }
}

/* RESPONSIVE */
@media (max-width: 1400px) {
  .visuals-grid { grid-template-columns: 1fr; grid-template-rows: auto auto auto; }
  .radar-widget, .charts-widget { grid-column: 1 / 2; }
  .stats-grid { grid-column: 1 / 2; }
}

@media (max-width: 1100px) {
  .content-container { flex-direction: column; padding: 20px; align-items: center; justify-content: center; }
  .panel-left { display: none !important; }
  .panel-right { width: 100% !important; justify-content: center; align-items: center; display: flex; }
}

/* SCROLLBAR */
.terminal-body::-webkit-scrollbar { width: 6px; }
.terminal-body::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.2); }
.terminal-body::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }
.terminal-body::-webkit-scrollbar-thumb:hover { background: var(--accent-secondary); }

/* MOBILE RESPONSIVE */
@media (max-width: 576px) {
  .content-container { padding: 15px; align-items: center; justify-content: center; }
  .panel-right { width: 100% !important; max-width: 380px; }
  .auth-card { 
    padding: 30px 20px; 
    border-radius: 16px; 
    background: rgba(6, 12, 22, 0.7); 
    backdrop-filter: blur(25px); 
    -webkit-backdrop-filter: blur(25px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.8), inset 0 0 0 1px rgba(0, 229, 255, 0.1);
  }
  .auth-title { font-size: 18px; letter-spacing: 1px; margin-bottom: 8px; }
  .auth-desc { font-size: 12px; line-height: 1.4; margin-bottom: 25px; }
  .cyber-input { font-size: 13px; height: 45px; padding: 0 12px 0 38px; border-radius: 8px; }
  .input-icon { width: 38px; }
  .cyber-btn { height: 48px; border-radius: 8px; }
  .btn-text { font-size: 14px; letter-spacing: 1.5px; font-weight: 700; }
  .loader-ring { width: 80px; height: 80px; margin-bottom: 20px; }
  .loader-percentage { font-size: 18px; }
  .status-title { font-size: 12px; margin-bottom: 15px; }
  .hist-item { font-size: 10px; }
  .auth-footer { margin-top: 30px; padding-top: 15px; }
  .footer-item { font-size: 10px; }
}
</style>
