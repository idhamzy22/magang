<script lang="ts" setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { useRoute } from 'vue-router'

import {
  getSensorData,
  type SensorItem,
} from '#/api/mpdi'

defineOptions({
  name: 'MPDIAnalytics',
})

// ─────────────────────────────────────────────
// CONSTANTS
// ─────────────────────────────────────────────
const TOP_OFFSET = 50

// ─────────────────────────────────────────────
// SENSOR DATA
// ─────────────────────────────────────────────
const sensors = ref<SensorItem[]>([])
const isLoading = ref(true)
const lastUpdated = ref<Date | null>(null)
const pulseActive = ref(false)
const currentTime = ref(new Date())

const route = useRoute()

// ─────────────────────────────────────────────
// ACTIVE SECTION
// ─────────────────────────────────────────────
const activeSection = computed(() => {
  const path = route.path.toLowerCase()
  if (path.includes('mpdi-1')) return 'mpdi-1'
  if (path.includes('mpdi-2')) return 'mpdi-2'
  if (path.includes('mpdi-3')) return 'mpdi-3'
  if (path.includes('mpdi-4')) return 'mpdi-4'
  return 'overview'
})

const pageTitle = computed(() => {
  switch (activeSection.value) {
    case 'mpdi-1': return 'MPDI-1 Sensor Monitoring'
    case 'mpdi-2': return 'MPDI-2 Sensor Monitoring'
    case 'mpdi-3': return 'MPDI-3 Sensor Monitoring'
    case 'mpdi-4': return 'MPDI-4 Sensor Monitoring'
    default:       return 'MPDI Sensor Monitoring : Overview'
  }
})

// ─────────────────────────────────────────────
// FILTER BY PAGE
// layout_id: 1=overview, 2=MPDI-1, 3=MPDI-2, 4=MPDI-3, 5=MPDI-4
// ─────────────────────────────────────────────
const filteredSensors = computed(() => {
  const path = route.path.toLowerCase()
  if (path.includes('overview')) return sensors.value.filter(s => s.layout_id === 1)
  if (path.includes('mpdi-1'))   return sensors.value.filter(s => s.layout_id === 2)
  if (path.includes('mpdi-2'))   return sensors.value.filter(s => s.layout_id === 3)
  if (path.includes('mpdi-3'))   return sensors.value.filter(s => s.layout_id === 4)
  if (path.includes('mpdi-4'))   return sensors.value.filter(s => s.layout_id === 5)
  return sensors.value.filter(s => s.layout_id === 1)
})

// ─────────────────────────────────────────────
// FETCH DATA
// ─────────────────────────────────────────────
let interval: any = null
let clockInterval: any = null
let isFetching = false

const fetchSensor = async () => {
  if (isFetching) return
  isFetching = true
  try {
    let layoutId = 1
    if (route.path.includes('overview')) layoutId = 1
    if (route.path.includes('mpdi-1'))   layoutId = 2
    if (route.path.includes('mpdi-2'))   layoutId = 3
    if (route.path.includes('mpdi-3'))   layoutId = 4
    if (route.path.includes('mpdi-4'))   layoutId = 5

    const data = await getSensorData(layoutId)
    sensors.value = data
    lastUpdated.value = new Date()
    pulseActive.value = true
    setTimeout(() => { pulseActive.value = false }, 600)
  } catch (err) {
    console.error('❌ FETCH ERROR:', err)
  } finally {
    isFetching = false
    isLoading.value = false
  }
}

onMounted(() => {
  fetchSensor()
  interval = setInterval(() => { fetchSensor() }, 4000)
  clockInterval = setInterval(() => { currentTime.value = new Date() }, 1000)
})

onUnmounted(() => {
  if (interval)      clearInterval(interval)
  if (clockInterval) clearInterval(clockInterval)
})

const formattedTime = computed(() => {
  if (!currentTime.value) return '--:--:--'
  return currentTime.value.toLocaleTimeString('id-ID', {
    hour: '2-digit', minute: '2-digit', second: '2-digit',
    timeZone: 'Asia/Jakarta',
  })
})

// ─────────────────────────────────────────────────────────────────────────────
// AREA NAME — mapping channel_index per layout_id
// ─────────────────────────────────────────────────────────────────────────────
const getAreaName = (layoutId: number, channelIndex: number, dbTop?: number, dbLeft?: number): string => {
  const t = dbTop  ?? 0
  const l = dbLeft ?? 0

  if (layoutId === 1) {
    if (t <= 100 && l < 600) {
      if (channelIndex === 17) return 'IACR2'
      if (channelIndex === 0)  return 'ICOL'
      if (channelIndex === 1)  return 'IACR3'
      if (channelIndex === 2)  return 'IACR3'
      if (channelIndex === 3)  return 'IACR3'
      if (channelIndex === 16) return 'WARNING'
      if (channelIndex === 8)  return 'IWHS'
    }
    if (t <= 100 && l >= 600) return 'IACR4'
    if (t > 100 && t <= 350) {
      if (channelIndex === 0) return 'ICRM-B'
      if (channelIndex === 1) return 'ICRM-B'
      if (channelIndex === 2) return 'ICRM-A'
      if (channelIndex === 3) return 'ICRM-A'
    }
    if (t > 350) {
      if (channelIndex === 0) return 'ECRM'
      if (channelIndex === 1) return 'ECRM'
      if (channelIndex === 8) return 'EWHS'
    }
    return ''
  }

  if (layoutId === 2) {
    if (channelIndex === 17) return 'IACR2'
    if (channelIndex === 0)  return 'ICOL'
    if ([1, 2, 3].includes(channelIndex)) return 'IACR3'
    if (channelIndex === 16) return 'WARNING'
    if (channelIndex === 8)  return 'IWHS'
  }

  if (layoutId === 3) {
    if ([0, 1].includes(channelIndex)) return 'ICRM-B'
    if ([2, 3].includes(channelIndex)) return 'ICRM-A'
  }

  if (layoutId === 4) {
    if ([0, 1].includes(channelIndex)) return 'ECRM'
    if ([2, 8].includes(channelIndex)) return 'EWHS'
  }

  if (layoutId === 5) return 'IACR4'

  return ''
}

const getSensorPosition = (sensor: any): { top: number; left: number } => {
  const channelIndex = sensor.channel_index ?? 0
  const dbTop        = sensor.top  ?? 0
  const dbLeft       = sensor.left ?? 0

  if (sensor.layout_id === 1) {
    if (dbTop <= 100 && dbLeft < 600) {
      if (channelIndex === 17) return { top: 85, left: 38 }
      if (channelIndex === 0)  return { top: 85, left: 198 }
      if (channelIndex === 1)  return { top: 85, left: 352 }
      if (channelIndex === 2)  return { top: 85, left: 472 }
      if (channelIndex === 3)  return { top: 85, left: 590 }
      if (channelIndex === 16) return { top: 210, left: 192 }
      if (channelIndex === 8)  return { top: 210, left: 38 }
    }
    if (dbTop <= 100 && dbLeft >= 600) {
      if (channelIndex === 0) return { top: 85, left: 748 }
      if (channelIndex === 1) return { top: 85, left: 872 }
    }
    if (dbTop > 100 && dbTop <= 350) {
      if (channelIndex === 0) return { top: 407, left: 38 }
      if (channelIndex === 1) return { top: 407, left: 160 }
      if (channelIndex === 2) return { top: 407, left: 293 }
      if (channelIndex === 3) return { top: 407, left: 414 }
    }
    if (dbTop > 350) {
      if (channelIndex === 0) return { top: 617, left: 38 }
      if (channelIndex === 1) return { top: 617, left: 160 }
      if (channelIndex === 8) return { top: 617, left: 322 }
    }
    return { top: dbTop + TOP_OFFSET, left: dbLeft }
  }

  if (sensor.layout_id === 2) {
    if (channelIndex === 17) return { top: 85, left: 39 }
    if (channelIndex === 0)  return { top: 85, left: 190 }
    if (channelIndex === 1)  return { top: 85, left: 345 }
    if (channelIndex === 2)  return { top: 85, left: 470 }
    if (channelIndex === 3)  return { top: 85, left: 595 }
    if (channelIndex === 8)  return { top: 220, left: 200 }
    if (channelIndex === 16) return { top: 234, left: 500 }
    return { top: dbTop + TOP_OFFSET, left: dbLeft }
  }

  if (sensor.layout_id === 3) {
    if (channelIndex === 0) return { top: 89, left: 38 }
    if (channelIndex === 1) return { top: 89, left: 160 }
    if (channelIndex === 2) return { top: 89, left: 350 }
    if (channelIndex === 3) return { top: 89, left: 472 }
    return { top: dbTop + TOP_OFFSET, left: dbLeft }
  }

  if (sensor.layout_id === 4) {
    if (channelIndex === 0) return { top: 89, left: 38 }
    if (channelIndex === 1) return { top: 89, left: 160 }
    if (channelIndex === 8) return { top: 89, left: 350 }
    if (channelIndex === 2) return { top: 89, left: 350 }
    return { top: dbTop + TOP_OFFSET, left: dbLeft }
  }

  if (sensor.layout_id === 5) {
    if (channelIndex === 0) return { top: 89, left: 38 }
    if (channelIndex === 1) return { top: 89, left: 160 }
    return { top: dbTop + TOP_OFFSET, left: dbLeft }
  }

  return { top: dbTop + TOP_OFFSET, left: dbLeft }
}

// ─────────────────────────────────────────────────────────────────────────────
// ENRICHED SENSORS
// ─────────────────────────────────────────────────────────────────────────────
const enrichedSensors = computed(() =>
  filteredSensors.value.map(sensor => {
    const position = getSensorPosition(sensor)
    return {
      ...sensor,
      areaName:   getAreaName(sensor.layout_id, sensor.channel_index ?? 0, sensor.top, sensor.left),
      renderTop:  position.top,
      renderLeft: position.left,
    }
  })
)

// ─────────────────────────────────────────────────────────────────────────────
// GROUP LABELS
// ─────────────────────────────────────────────────────────────────────────────
const groupLabels = computed(() => {
  const s = activeSection.value
  if (s === 'mpdi-1') return [{ id: 'mpdi-1', label: 'MPDI-1', top: 22, left: 24, active: true }]
  if (s === 'mpdi-2') return [{ id: 'mpdi-2', label: 'MPDI-2', top: 22, left: 24, active: true }]
  if (s === 'mpdi-3') return [{ id: 'mpdi-3', label: 'MPDI-3', top: 22, left: 24, active: true }]
  if (s === 'mpdi-4') return [{ id: 'mpdi-4', label: 'MPDI-4', top: 22, left: 24, active: true }]

  return [
    { id: 'mpdi-1', label: 'MPDI-1', top: 22,  left: 24,  active: true },
    { id: 'mpdi-2', label: 'MPDI-2', top: 349, left: 24,  active: true },
    { id: 'mpdi-3', label: 'MPDI-3', top: 559, left: 24,  active: true },
    { id: 'mpdi-4', label: 'MPDI-4', top: 22,  left: 718, active: true },
  ]
})

// ─────────────────────────────────────────────────────────────────────────────
// AREA SUB-LABELS
// ─────────────────────────────────────────────────────────────────────────────
const areaSubLabels = computed(() => {
  const s = activeSection.value
  const isOverview = s === 'overview'

  const all = [
    {
      id: 'iacr2',  label: 'IACR2',
      top: 53, left: isOverview ? 33 : 34,
      color: '#4f6ef7',
      show: isOverview || s === 'mpdi-1',
    },
    {
      id: 'icol',   label: 'ICOL',
      top: 53, left: isOverview ? 191 : 186,
      color: '#4f6ef7',
      show: isOverview || s === 'mpdi-1',
    },
    {
      id: 'iacr3',  label: 'IACR3 / ICRM-C',
      top: 53, left: isOverview ? 353 : 339,
      color: '#4f6ef7',
      show: isOverview || s === 'mpdi-1',
    },
    {
      id: 'iwhs',   label: 'IWHS',
      top: isOverview ? 196 : 204, left: isOverview ? 470 : 497,
      color: '#22d3ee',
      show: isOverview || s === 'mpdi-1',
    },
    {
      id: 'icrm-b', label: 'ICRM-B',
      top: isOverview ? 378 : 53, left: isOverview ? 33 : 33,
      color: '#0ea5e9',
      show: isOverview || s === 'mpdi-2',
    },
    {
      id: 'icrm-a', label: 'ICRM-A',
      top: isOverview ? 378 : 53, left: isOverview ? 287 : 348,
      color: '#0ea5e9',
      show: isOverview || s === 'mpdi-2',
    },
    {
      id: 'ecrm',   label: 'ECRM',
      top: isOverview ? 588 : 53, left: isOverview ? 33 : 33,
      color: '#8b5cf6',
      show: isOverview || s === 'mpdi-3',
    },
    {
      id: 'ewhs-3', label: 'EWHS',
      top: isOverview ? 588 : 53, left: isOverview ? 330 : 348,
      color: '#22d3ee',
      show: isOverview || s === 'mpdi-3',
    },
    {
      id: 'iacr4',  label: 'IACR4',
      top: isOverview ? 53 : 53, left: isOverview ? 738 : 33,
      color: '#f59e0b',
      show: isOverview || s === 'mpdi-4',
    },
  ]

  return all.filter(a => a.show)
})

// ─────────────────────────────────────────────────────────────────────────────
// SVG BOX CONFIG per-MPDI
// ─────────────────────────────────────────────────────────────────────────────
const singleMpdiBox = computed(() => {
  const s = activeSection.value
  if (s === 'mpdi-1') return { x: 10, y: 15, w: 770, h: 310, cls: 'mpdi1-box', corner: 'corner-mpdi1' }
  if (s === 'mpdi-2') return { x: 10, y: 15, w: 650, h: 185, cls: 'mpdi2-box', corner: 'corner-mpdi2' }
  if (s === 'mpdi-3') return { x: 10, y: 15, w: 550, h: 185, cls: 'mpdi3-box', corner: 'corner-mpdi3' }
  if (s === 'mpdi-4') return { x: 10, y: 15, w: 350, h: 185, cls: 'mpdi4-box', corner: 'corner-mpdi4' }
  return null
})

const singleMpdiSubBoxes = computed(() => {
  const s = activeSection.value
  if (s === 'mpdi-1') return [
    { x: 28,  y: 50, w: 130, h: 120, cls: 'area-mpdi1' },
    { x: 180, y: 50, w: 130, h: 120, cls: 'area-mpdi1' },
    { x: 332, y: 50, w: 387, h: 120, cls: 'area-mpdi1' },
  ]
  if (s === 'mpdi-2') return [
    { x: 20,  y: 50, w: 270, h: 120, cls: 'area-mpdi2' },
    { x: 330, y: 50, w: 270, h: 120, cls: 'area-mpdi2' },
  ]
  if (s === 'mpdi-3') return [
    { x: 20,  y: 50, w: 270, h: 120, cls: 'area-mpdi3' },
    { x: 330, y: 50, w: 185, h: 120, cls: 'area-mpdi3' },
  ]
  if (s === 'mpdi-4') return [
    { x: 20, y: 50, w: 300, h: 120, cls: 'area-mpdi4' },
  ]
  return []
})

// Status count
const statusCount = computed(() => ({
  normal:   enrichedSensors.value.filter(s => s.status === 'normal').length,
  warning:  enrichedSensors.value.filter(s => s.status === 'warning').length,
  critical: enrichedSensors.value.filter(s => s.status === 'critical').length,
  inactive: enrichedSensors.value.filter(s => s.status === 'inactive').length,
}))
</script>

<template>
  <div class="mpdi-analytics-page">

    <!-- ═══════════════════════════════════════════════════
         HEADER
    ═══════════════════════════════════════════════════ -->
    <div class="mpdi-header">
      <div class="mpdi-header-left">
        <div class="mpdi-title-group">
          <div class="mpdi-icon-badge">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
            </svg>
          </div>
          <div>
            <h1 class="mpdi-title">{{ pageTitle }}</h1>
            <p class="mpdi-subtitle">Realtime Data Acquisition System</p>
          </div>
        </div>
      </div>

      <div class="mpdi-header-right">
        <div class="mpdi-live-badge" :class="{ pulse: pulseActive }">
          <span class="live-dot"></span>
          <span>LIVE</span>
        </div>
        <div class="mpdi-time-badge">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
          </svg>
          <span>{{ formattedTime }}</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         STATS BAR
    ═══════════════════════════════════════════════════ -->
    <div class="mpdi-stats-bar" v-if="!isLoading">
      <div class="stat-item">
        <span class="stat-dot normal"></span>
        <span class="stat-label">Normal: {{ statusCount.normal }}</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot warning"></span>
        <span class="stat-label">Warning: {{ statusCount.warning }}</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot critical"></span>
        <span class="stat-label">Critical: {{ statusCount.critical }}</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot inactive"></span>
        <span class="stat-label">Inactive: {{ statusCount.inactive }}</span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-label stat-total">Total Sensors: {{ enrichedSensors.length }}</span>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         HINT SCROLL (mobile only)
    ═══════════════════════════════════════════════════ -->
    <div class="mobile-scroll-hint">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M5 12h14M12 5l7 7-7 7"/>
      </svg>
      <span>Swipe right to view all sensor panels</span>
    </div>

    <!-- ═══════════════════════════════════════════════════
         CANVAS WRAPPER — scroll horizontal di mobile
    ═══════════════════════════════════════════════════ -->
    <div class="mpdi-canvas-wrapper">
      <div class="mpdi-canvas" :data-active-section="activeSection">

        <!-- ─── SVG INDUSTRIAL OVERLAY ─── -->
        <svg class="mpdi-overlay" viewBox="0 0 1100 780" preserveAspectRatio="none">
          <defs>
            <filter id="glowBlue">
              <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
              <feMerge>
                <feMergeNode in="coloredBlur"/>
                <feMergeNode in="SourceGraphic"/>
              </feMerge>
            </filter>
            <pattern id="smallGrid" width="20" height="20" patternUnits="userSpaceOnUse">
              <path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(99,122,255,0.04)" stroke-width="0.5"/>
            </pattern>
          </defs>

          <!-- Background grid -->
          <rect width="100%" height="100%" fill="url(#smallGrid)" opacity="0.3"/>

          <!-- ══════════════════════════════════════════════════════
               OVERVIEW: semua 4 MPDI box
          ══════════════════════════════════════════════════════ -->
          <template v-if="activeSection === 'overview'">
            <!-- MPDI-1 box + sub-boxes + corners -->
            <rect x="10" y="15" width="695" height="310" rx="16" class="group-box mpdi1-box active-section"/>
            <rect x="25"  y="50"  width="140" height="120" rx="10" class="area-sub-box area-mpdi1"/>
            <rect x="183" y="50"  width="140" height="120" rx="10" class="area-sub-box area-mpdi1"/>
            <rect x="345" y="50"  width="356" height="120" rx="10" class="area-sub-box area-mpdi1"/>
            <line x1="10"  y1="25"  x2="30"  y2="25"  class="corner-line corner-mpdi1" stroke-width="2"/>
            <line x1="10"  y1="25"  x2="10"  y2="45"  class="corner-line corner-mpdi1" stroke-width="2"/>
            <line x1="680" y1="25"  x2="690" y2="25"  class="corner-line corner-mpdi1" stroke-width="2"/>
            <line x1="690" y1="15"  x2="690" y2="35"  class="corner-line corner-mpdi1" stroke-width="2"/>

            <!-- MPDI-4 box + sub-box + corners -->
            <rect x="710" y="15" width="375" height="215" rx="16" class="group-box mpdi4-box active-section"/>
            <rect x="730" y="50"  width="335" height="145" rx="10" class="area-sub-box area-mpdi4"/>
            <line x1="710"  y1="25" x2="730"  y2="25" class="corner-line corner-mpdi4" stroke-width="2"/>
            <line x1="710"  y1="25" x2="710"  y2="45" class="corner-line corner-mpdi4" stroke-width="2"/>
            <line x1="1075" y1="25" x2="1085" y2="25" class="corner-line corner-mpdi4" stroke-width="2"/>
            <line x1="1085" y1="15" x2="1085" y2="35" class="corner-line corner-mpdi4" stroke-width="2"/>

            <!-- MPDI-2 box + sub-boxes + corners -->
            <rect x="10" y="342" width="530" height="185" rx="16" class="group-box mpdi2-box active-section"/>
            <rect x="25"  y="375" width="250" height="120" rx="10" class="area-sub-box area-mpdi2"/>
            <rect x="280" y="375" width="250" height="120" rx="10" class="area-sub-box area-mpdi2"/>
            <line x1="10"  y1="352" x2="30"  y2="352" class="corner-line corner-mpdi2" stroke-width="2"/>
            <line x1="10"  y1="352" x2="10"  y2="372" class="corner-line corner-mpdi2" stroke-width="2"/>
            <line x1="500" y1="352" x2="510" y2="352" class="corner-line corner-mpdi2" stroke-width="2"/>
            <line x1="510" y1="342" x2="510" y2="362" class="corner-line corner-mpdi2" stroke-width="2"/>

            <!-- MPDI-3 box + sub-box + corners -->
            <rect x="10" y="552" width="530" height="185" rx="16" class="group-box mpdi3-box active-section"/>
            <rect x="25"  y="585" width="250" height="120" rx="10" class="area-sub-box area-mpdi3"/>
            <line x1="10"  y1="562" x2="30"  y2="562" class="corner-line corner-mpdi3" stroke-width="2"/>
            <line x1="10"  y1="562" x2="10"  y2="582" class="corner-line corner-mpdi3" stroke-width="2"/>
            <line x1="500" y1="562" x2="510" y2="562" class="corner-line corner-mpdi3" stroke-width="2"/>
            <line x1="510" y1="552" x2="510" y2="572" class="corner-line corner-mpdi3" stroke-width="2"/>
          </template>

          <!-- ══════════════════════════════════════════════════════
               PER-MPDI: hanya 1 box + sub-boxes
          ══════════════════════════════════════════════════════ -->
          <template v-if="activeSection !== 'overview' && singleMpdiBox">
            <rect
              :x="singleMpdiBox.x"
              :y="singleMpdiBox.y"
              :width="singleMpdiBox.w"
              :height="singleMpdiBox.h"
              rx="16"
              class="group-box active-section"
              :class="singleMpdiBox.cls"
            />
            <line :x1="singleMpdiBox.x"   :y1="singleMpdiBox.y + 10" :x2="singleMpdiBox.x + 20"  :y2="singleMpdiBox.y + 10" :class="['corner-line', singleMpdiBox.corner]" stroke-width="2"/>
            <line :x1="singleMpdiBox.x"   :y1="singleMpdiBox.y + 10" :x2="singleMpdiBox.x"        :y2="singleMpdiBox.y + 30" :class="['corner-line', singleMpdiBox.corner]" stroke-width="2"/>
            <line :x1="singleMpdiBox.x + singleMpdiBox.w"   :y1="singleMpdiBox.y + 10" :x2="singleMpdiBox.x + singleMpdiBox.w + 10" :y2="singleMpdiBox.y + 10" :class="['corner-line', singleMpdiBox.corner]" stroke-width="2"/>
            <line :x1="singleMpdiBox.x + singleMpdiBox.w + 10" :y1="singleMpdiBox.y" :x2="singleMpdiBox.x + singleMpdiBox.w + 10" :y2="singleMpdiBox.y + 20" :class="['corner-line', singleMpdiBox.corner]" stroke-width="2"/>
            <rect
              v-for="(sub, i) in singleMpdiSubBoxes"
              :key="'sub-' + i"
              :x="sub.x"
              :y="sub.y"
              :width="sub.w"
              :height="sub.h"
              rx="10"
              class="area-sub-box"
              :class="sub.cls"
            />
          </template>
        </svg>

        <!-- ─── GROUP LABELS ─── -->
        <template v-if="!isLoading">
          <div
            v-for="grp in groupLabels"
            :key="grp.id"
            class="group-label-overlay"
            :class="[grp.id, 'is-active']"
            :style="{ top: grp.top + 'px', left: grp.left + 'px' }"
          >
            <span class="group-label-dot"></span>
            <span class="group-label-text">{{ grp.label }}</span>
          </div>
        </template>

        <!-- ─── AREA SUB-LABELS ─── -->
        <template v-if="!isLoading">
          <div
            v-for="area in areaSubLabels"
            :key="area.id"
            class="area-sub-label"
            :style="{
              top:   area.top  + 'px',
              left:  area.left + 'px',
              '--area-color': area.color,
            }"
          >
            <svg width="8" height="8" viewBox="0 0 8 8">
              <rect x="0" y="0" width="8" height="8" rx="2" :fill="area.color" opacity="0.85"/>
            </svg>
            <span class="area-sub-label-text">{{ area.label }}</span>
          </div>
        </template>

        <!-- ─── LOADING SKELETON ─── -->
        <template v-if="isLoading">
          <div
            v-for="n in 8"
            :key="'skeleton-' + n"
            class="sensor-skeleton"
            :style="{
              top:    (89 + Math.floor((n - 1) / 4) * 320) + 'px',
              left:   (38 + ((n - 1) % 4) * 160) + 'px',
              width:  '107px',
              height: '80px',
            }"
          >
            <div class="skeleton-line short"></div>
            <div class="skeleton-line long"></div>
          </div>
        </template>

        <!-- ─── SENSOR CARDS ─── -->
        <template v-else>
          <div
            v-for="sensor in enrichedSensors"
            :key="sensor.layout_channel_id"
            class="sensor-card"
            :class="[sensor.status, 'layout-' + sensor.layout_id]"
            :style="{
              top:    sensor.renderTop  + 'px',
              left:   sensor.renderLeft + 'px',
              width:  (sensor.width || 107) + 'px',
              height: (sensor.height || 80) + 'px',
              borderColor: sensor.color,
            }"
          >
            <div class="sensor-status-bar"></div>
            <div class="sensor-area-tag" v-if="sensor.areaName">{{ sensor.areaName }}</div>
            <div class="sensor-name">{{ sensor.name }}</div>
            <div class="sensor-value">{{ sensor.value }}</div>
            <div class="sensor-unit">°C</div>
            <div class="sensor-corner-tl"></div>
            <div class="sensor-corner-br"></div>
          </div>
        </template>

        <!-- Grid decoration -->
        <div class="canvas-grid"></div>
      </div>
    </div>

  </div>
</template>

<style scoped>
/* =============================================
   CSS VARIABLES — LIGHT MODE
   ============================================= */
.mpdi-analytics-page {
  --canvas-bg:          #f0f4ff;
  --canvas-border:      rgba(99, 122, 255, 0.15);
  --canvas-grid:        rgba(99, 122, 255, 0.05);

  --card-bg:            rgba(255, 255, 255, 0.85);
  --card-border:        rgba(180, 195, 255, 0.5);
  --card-shadow:        0 4px 24px rgba(80, 100, 200, 0.10);
  --card-hover-shadow:  0 8px 32px rgba(80, 100, 200, 0.18);

  --name-color:         #4f6ef7;
  --value-normal:       #1a7f5a;
  --value-warning:      #d97706;
  --value-critical:     #dc2626;
  --value-inactive:     #94a3b8;

  --bar-normal:   linear-gradient(90deg, #22c55e, #16a34a);
  --bar-warning:  linear-gradient(90deg, #f59e0b, #d97706);
  --bar-critical: linear-gradient(90deg, #ef4444, #dc2626);
  --bar-inactive: linear-gradient(90deg, #94a3b8, #64748b);

  --bg-normal:   rgba(240, 255, 248, 0.92);
  --bg-warning:  rgba(255, 251, 235, 0.92);
  --bg-critical: rgba(255, 241, 241, 0.92);
  --bg-inactive: rgba(248, 250, 252, 0.92);

  --title-color:    #1e293b;
  --subtitle-color: #64748b;
  --unit-color:     #94a3b8;

  --stats-bg:     rgba(255, 255, 255, 0.75);
  --stats-border: rgba(180, 195, 255, 0.35);

  --badge-bg:     rgba(255, 255, 255, 0.85);
  --badge-border: rgba(180, 195, 255, 0.5);
  --badge-text:   #475569;

  --skeleton-base:  rgba(226, 232, 240, 0.8);
  --skeleton-shine: rgba(248, 250, 252, 0.9);

  --svg-mpdi1-fill:   rgba(79,  110, 247, 0.07);
  --svg-mpdi1-stroke: rgba(79,  110, 247, 0.40);
  --svg-mpdi2-fill:   rgba(14,  165, 233, 0.07);
  --svg-mpdi2-stroke: rgba(14,  165, 233, 0.40);
  --svg-mpdi3-fill:   rgba(139,  92, 246, 0.07);
  --svg-mpdi3-stroke: rgba(139,  92, 246, 0.40);
  --svg-mpdi4-fill:   rgba(245, 158,  11, 0.07);
  --svg-mpdi4-stroke: rgba(245, 158,  11, 0.40);

  --svg-area-sub-fill:   rgba(99, 102, 241, 0.03);
  --svg-area-sub-stroke: rgba(99, 102, 241, 0.18);

  --svg-flow-mpdi1: #4f6ef7;
  --svg-flow-mpdi2: #0ea5e9;
  --svg-flow-mpdi3: #8b5cf6;
  --svg-flow-mpdi4: #f59e0b;

  --label-mpdi1-bg:     rgba(79,  110, 247, 0.12);
  --label-mpdi1-border: rgba(79,  110, 247, 0.40);
  --label-mpdi1-color:  #4f6ef7;
  --label-mpdi2-bg:     rgba(14,  165, 233, 0.12);
  --label-mpdi2-border: rgba(14,  165, 233, 0.40);
  --label-mpdi2-color:  #0ea5e9;
  --label-mpdi3-bg:     rgba(139,  92, 246, 0.12);
  --label-mpdi3-border: rgba(139,  92, 246, 0.40);
  --label-mpdi3-color:  #8b5cf6;
  --label-mpdi4-bg:     rgba(245, 158,  11, 0.12);
  --label-mpdi4-border: rgba(245, 158,  11, 0.45);
  --label-mpdi4-color:  #d97706;
}

/* ─── DARK MODE ─────────────────────────────────────── */
:root.dark .mpdi-analytics-page,
.dark .mpdi-analytics-page {
  --canvas-bg:          #0d1117;
  --canvas-border:      rgba(99, 122, 255, 0.2);
  --canvas-grid:        rgba(99, 122, 255, 0.04);

  --card-bg:            rgba(22, 30, 50, 0.85);
  --card-border:        rgba(60, 80, 160, 0.4);
  --card-shadow:        0 4px 24px rgba(0, 0, 0, 0.4);
  --card-hover-shadow:  0 8px 40px rgba(99, 122, 255, 0.2);

  --name-color:         #7c9bff;
  --value-normal:       #4ade80;
  --value-warning:      #fbbf24;
  --value-critical:     #f87171;
  --value-inactive:     #475569;

  --bar-normal:   linear-gradient(90deg, #22d3ee, #4ade80);
  --bar-warning:  linear-gradient(90deg, #fbbf24, #f59e0b);
  --bar-critical: linear-gradient(90deg, #f87171, #ef4444);
  --bar-inactive: linear-gradient(90deg, #334155, #475569);

  --bg-normal:   rgba(16, 30, 22, 0.88);
  --bg-warning:  rgba(30, 22,  8, 0.88);
  --bg-critical: rgba(30, 10, 10, 0.88);
  --bg-inactive: rgba(15, 20, 35, 0.88);

  --title-color:    #e2e8f0;
  --subtitle-color: #64748b;
  --unit-color:     #475569;

  --stats-bg:     rgba(22, 30, 50, 0.7);
  --stats-border: rgba(60, 80, 160, 0.3);

  --badge-bg:     rgba(22, 30, 50, 0.9);
  --badge-border: rgba(60, 80, 160, 0.4);
  --badge-text:   #94a3b8;

  --skeleton-base:  rgba(30, 40, 65, 0.9);
  --skeleton-shine: rgba(40, 55, 85, 0.8);

  --svg-mpdi1-fill:   rgba(79,  110, 247, 0.12);
  --svg-mpdi1-stroke: rgba(99,  130, 255, 0.55);
  --svg-mpdi2-fill:   rgba(14,  165, 233, 0.12);
  --svg-mpdi2-stroke: rgba(56,  189, 248, 0.55);
  --svg-mpdi3-fill:   rgba(139,  92, 246, 0.12);
  --svg-mpdi3-stroke: rgba(167, 139, 250, 0.55);
  --svg-mpdi4-fill:   rgba(245, 158,  11, 0.12);
  --svg-mpdi4-stroke: rgba(251, 191,  36, 0.55);

  --svg-area-sub-fill:   rgba(96, 165, 250, 0.04);
  --svg-area-sub-stroke: rgba(96, 165, 250, 0.15);

  --svg-flow-mpdi1: #7c9bff;
  --svg-flow-mpdi2: #38bdf8;
  --svg-flow-mpdi3: #a78bfa;
  --svg-flow-mpdi4: #fbbf24;

  --label-mpdi1-bg:     rgba(124, 155, 255, 0.15);
  --label-mpdi1-border: rgba(124, 155, 255, 0.45);
  --label-mpdi1-color:  #7c9bff;
  --label-mpdi2-bg:     rgba(56,  189, 248, 0.15);
  --label-mpdi2-border: rgba(56,  189, 248, 0.45);
  --label-mpdi2-color:  #38bdf8;
  --label-mpdi3-bg:     rgba(167, 139, 250, 0.15);
  --label-mpdi3-border: rgba(167, 139, 250, 0.45);
  --label-mpdi3-color:  #a78bfa;
  --label-mpdi4-bg:     rgba(251, 191,  36, 0.15);
  --label-mpdi4-border: rgba(251, 191,  36, 0.45);
  --label-mpdi4-color:  #fbbf24;
}

/* =============================================
   PAGE LAYOUT
   ============================================= */
.mpdi-analytics-page {
  padding: 24px 28px;
  display: flex;
  flex-direction: column;
  gap: 16px;
  font-family: 'DM Sans', 'Nunito', system-ui, sans-serif;
}

/* =============================================
   HEADER
   ============================================= */
.mpdi-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}
.mpdi-header-left,
.mpdi-header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}
.mpdi-title-group {
  display: flex;
  align-items: center;
  gap: 12px;
}
.mpdi-icon-badge {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: linear-gradient(135deg, #4f6ef7, #7c3aed);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(79, 110, 247, 0.4);
}
.mpdi-title {
  font-size: 20px;
  font-weight: 700;
  color: var(--title-color);
  letter-spacing: -0.3px;
  margin: 0;
  line-height: 1.2;
}
.mpdi-subtitle {
  font-size: 12px;
  color: var(--subtitle-color);
  margin: 2px 0 0;
  font-weight: 400;
  letter-spacing: 0.5px;
}

.mpdi-live-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  background: rgba(34, 197, 94, 0.12);
  border: 1px solid rgba(34, 197, 94, 0.3);
  color: #22c55e;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
  transition: all 0.3s ease;
}
.mpdi-live-badge.pulse {
  background: rgba(34, 197, 94, 0.22);
  border-color: rgba(34, 197, 94, 0.6);
}
.live-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #22c55e;
  animation: livePulse 1.5s ease-in-out infinite;
}
@keyframes livePulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50%       { opacity: 0.5; transform: scale(0.7); }
}
.mpdi-time-badge {
  display: flex;
  align-items: center;
  gap: 5px;
  background: var(--badge-bg);
  border: 1px solid var(--badge-border);
  color: var(--badge-text);
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
  font-variant-numeric: tabular-nums;
  backdrop-filter: blur(8px);
}

/* =============================================
   STATS BAR
   ============================================= */
.mpdi-stats-bar {
  display: flex;
  align-items: center;
  gap: 6px;
  background: var(--stats-bg);
  border: 1px solid var(--stats-border);
  border-radius: 10px;
  padding: 8px 16px;
  width: fit-content;
  backdrop-filter: blur(8px);
  flex-wrap: wrap;
}
.stat-item {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  color: var(--subtitle-color);
}
.stat-total { font-weight: 700; color: var(--name-color); }
.stat-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}
.stat-dot.normal   { background: #22c55e; }
.stat-dot.warning  { background: #f59e0b; }
.stat-dot.critical { background: #ef4444; }
.stat-dot.inactive { background: #94a3b8; }
.stat-divider {
  width: 1px;
  height: 14px;
  background: var(--card-border);
  margin: 0 4px;
}

/* =============================================
   MOBILE SCROLL HINT
   ============================================= */
.mobile-scroll-hint {
  display: none;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  color: var(--subtitle-color);
  opacity: 0.7;
  padding: 4px 0;
}
.mobile-scroll-hint svg {
  flex-shrink: 0;
  animation: hintSlide 1.8s ease-in-out infinite;
}
@keyframes hintSlide {
  0%, 100% { transform: translateX(0); opacity: 0.5; }
  50%       { transform: translateX(4px); opacity: 1; }
}

/* =============================================
   CANVAS WRAPPER — scroll horizontal
   ============================================= */
.mpdi-canvas-wrapper {
  width: 100%;
  overflow-x: auto;
  overflow-y: visible;
  /* smooth scrolling & hide scrollbar tapi tetap scrollable */
  -webkit-overflow-scrolling: touch;
  scrollbar-width: thin;
  scrollbar-color: rgba(99, 122, 255, 0.3) transparent;
  border-radius: 16px;
}
.mpdi-canvas-wrapper::-webkit-scrollbar {
  height: 6px;
}
.mpdi-canvas-wrapper::-webkit-scrollbar-track {
  background: transparent;
}
.mpdi-canvas-wrapper::-webkit-scrollbar-thumb {
  background: rgba(99, 122, 255, 0.3);
  border-radius: 3px;
}
.mpdi-canvas-wrapper::-webkit-scrollbar-thumb:hover {
  background: rgba(99, 122, 255, 0.5);
}

/* =============================================
   CANVAS  1100 × 780
   ============================================= */
.mpdi-canvas {
  position: relative;
  background: var(--canvas-bg);
  border: 1px solid var(--canvas-border);
  border-radius: 16px;
  overflow: hidden;
  /* Lebar canvas tetap 1100px — di mobile user scroll horizontal */
  width: 1100px;
  height: 780px;
  transition: background 0.3s ease, border-color 0.3s ease;
  /* Pastikan canvas tidak mengecil */
  flex-shrink: 0;
}
.canvas-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(var(--canvas-grid) 1px, transparent 1px),
    linear-gradient(90deg, var(--canvas-grid) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
  z-index: 0;
}
.mpdi-canvas::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at top left,    rgba(59,  130, 246, 0.06), transparent 45%),
    radial-gradient(circle at bottom right, rgba(139, 92,  246, 0.05), transparent 45%);
  pointer-events: none;
  z-index: 0;
}
.mpdi-canvas::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.04);
  pointer-events: none;
  z-index: 25;
}

/* =============================================
   SVG OVERLAY
   ============================================= */
.mpdi-overlay {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  pointer-events: none;
}

/* GROUP BOXES */
.group-box {
  fill: rgba(200, 210, 255, 0.05);
  stroke-width: 2;
  stroke-dasharray: 14 8;
  transition: all 0.5s ease;
  animation: groupPulse 6s ease-in-out infinite;
}
.mpdi1-box { fill: var(--svg-mpdi1-fill); stroke: var(--svg-mpdi1-stroke); }
.mpdi2-box { fill: var(--svg-mpdi2-fill); stroke: var(--svg-mpdi2-stroke); }
.mpdi3-box { fill: var(--svg-mpdi3-fill); stroke: var(--svg-mpdi3-stroke); }
.mpdi4-box { fill: var(--svg-mpdi4-fill); stroke: var(--svg-mpdi4-stroke); }
.group-box.active-section { stroke-width: 2.5; stroke-dasharray: 18 6; }
@keyframes groupPulse {
  0%, 100% { opacity: 0.75; }
  50%       { opacity: 1; }
}

/* AREA SUB-BOXES */
.area-sub-box {
  fill: var(--svg-area-sub-fill);
  stroke-width: 1;
  stroke-dasharray: 5 4;
  opacity: 0.8;
}
.area-mpdi1 { stroke: var(--svg-mpdi1-stroke); }
.area-mpdi2 { stroke: var(--svg-mpdi2-stroke); }
.area-mpdi3 { stroke: var(--svg-mpdi3-stroke); }
.area-mpdi4 { stroke: var(--svg-mpdi4-stroke); }

/* FLOW LINES */
.flow-line {
  fill: none;
  stroke-width: 4;
  stroke-linecap: round;
  stroke-dasharray: 14 10;
  animation: flowMove 2.5s linear infinite;
  opacity: 0.9;
}
.flow-mpdi1 { stroke: var(--svg-flow-mpdi1); }
.flow-mpdi2 { stroke: var(--svg-flow-mpdi2); }
.flow-mpdi3 { stroke: var(--svg-flow-mpdi3); }
.flow-mpdi4 { stroke: var(--svg-flow-mpdi4); }
@keyframes flowMove {
  from { stroke-dashoffset: 0; }
  to   { stroke-dashoffset: -48; }
}

.flow-dot  { opacity: 0.9; }
.dot-mpdi1 { fill: var(--svg-flow-mpdi1); }
.dot-mpdi2 { fill: var(--svg-flow-mpdi2); }
.dot-mpdi3 { fill: var(--svg-flow-mpdi3); }
.dot-mpdi4 { fill: var(--svg-flow-mpdi4); }

.flow-arrow  { opacity: 0.85; }
.arrow-mpdi1 { fill: var(--svg-flow-mpdi1); }
.arrow-mpdi2 { fill: var(--svg-flow-mpdi2); }
.arrow-mpdi3 { fill: var(--svg-flow-mpdi3); }
.arrow-mpdi4 { fill: var(--svg-flow-mpdi4); }

.corner-line  { stroke-linecap: round; opacity: 0.5; }
.corner-mpdi1 { stroke: var(--svg-mpdi1-stroke); }
.corner-mpdi2 { stroke: var(--svg-mpdi2-stroke); }
.corner-mpdi3 { stroke: var(--svg-mpdi3-stroke); }
.corner-mpdi4 { stroke: var(--svg-mpdi4-stroke); }

/* =============================================
   GROUP LABEL OVERLAY  z=30
   ============================================= */
.group-label-overlay {
  position: absolute;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 12px 4px 8px;
  border-radius: 6px;
  pointer-events: none;
  z-index: 30;
  backdrop-filter: blur(10px);
  transition: opacity 0.4s ease;
  width: fit-content;
  white-space: nowrap;
}
.group-label-overlay.mpdi-1 {
  background: var(--label-mpdi1-bg);
  border: 1px solid var(--label-mpdi1-border);
}
.group-label-overlay.mpdi-1 .group-label-dot  { background: var(--label-mpdi1-color); box-shadow: 0 0 6px var(--label-mpdi1-color); }
.group-label-overlay.mpdi-1 .group-label-text { color: var(--label-mpdi1-color); }

.group-label-overlay.mpdi-2 {
  background: var(--label-mpdi2-bg);
  border: 1px solid var(--label-mpdi2-border);
}
.group-label-overlay.mpdi-2 .group-label-dot  { background: var(--label-mpdi2-color); box-shadow: 0 0 6px var(--label-mpdi2-color); }
.group-label-overlay.mpdi-2 .group-label-text { color: var(--label-mpdi2-color); }

.group-label-overlay.mpdi-3 {
  background: var(--label-mpdi3-bg);
  border: 1px solid var(--label-mpdi3-border);
}
.group-label-overlay.mpdi-3 .group-label-dot  { background: var(--label-mpdi3-color); box-shadow: 0 0 6px var(--label-mpdi3-color); }
.group-label-overlay.mpdi-3 .group-label-text { color: var(--label-mpdi3-color); }

.group-label-overlay.mpdi-4 {
  background: var(--label-mpdi4-bg);
  border: 1px solid var(--label-mpdi4-border);
}
.group-label-overlay.mpdi-4 .group-label-dot  { background: var(--label-mpdi4-color); box-shadow: 0 0 6px var(--label-mpdi4-color); }
.group-label-overlay.mpdi-4 .group-label-text { color: var(--label-mpdi4-color); }

.group-label-overlay.is-active { opacity: 1; }

.group-label-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  flex-shrink: 0;
  animation: groupDotPulse 2.5s ease-in-out infinite;
}
@keyframes groupDotPulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50%       { opacity: 0.4; transform: scale(0.6); }
}
.group-label-text {
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
}

/* =============================================
   AREA SUB-LABEL  z=28
   ============================================= */
.area-sub-label {
  position: absolute;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 2px 8px 2px 5px;
  border-radius: 4px;
  pointer-events: none;
  z-index: 28;
  background: color-mix(in srgb, var(--area-color, #4f6ef7) 12%, transparent);
  border: 1px solid color-mix(in srgb, var(--area-color, #4f6ef7) 30%, transparent);
  backdrop-filter: blur(6px);
  white-space: nowrap;
  transition: all 0.3s ease;
}
.area-sub-label-text {
  font-size: 9px;
  font-weight: 800;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--area-color, #4f6ef7);
}

/* =============================================
   SENSOR CARD  z=10
   ============================================= */
.sensor-card {
  position: absolute;
  border-radius: 12px;
  border: 1px solid var(--card-border);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 4px;
  padding: 6px;
  overflow: hidden;
  backdrop-filter: blur(12px);
  box-shadow: var(--card-shadow);
  transition:
    background     0.4s ease,
    box-shadow     0.3s ease,
    transform      0.2s ease,
    border-color   0.4s ease;
  cursor: default;
  z-index: 10;
}
.sensor-card:hover {
  transform: translateY(-2px) scale(1.03);
  box-shadow: var(--card-hover-shadow);
  z-index: 20;
}
.sensor-card.normal   { background: var(--bg-normal); }
.sensor-card.warning  { background: var(--bg-warning); }
.sensor-card.critical { background: var(--bg-critical); }
.sensor-card.inactive { background: var(--bg-inactive); }

.sensor-card.layout-1 { border-color: rgba(99,  102, 241, 0.30); }
.sensor-card.layout-2 { border-color: rgba(79,  110, 247, 0.30); }
.sensor-card.layout-3 { border-color: rgba(14,  165, 233, 0.30); }
.sensor-card.layout-4 { border-color: rgba(139,  92, 246, 0.30); }
.sensor-card.layout-5 { border-color: rgba(245, 158,  11, 0.30); }

/* STATUS BAR */
.sensor-status-bar {
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  border-radius: 12px 12px 0 0;
  transition: background 0.4s ease;
}
.sensor-card.normal   .sensor-status-bar { background: var(--bar-normal); }
.sensor-card.warning  .sensor-status-bar { background: var(--bar-warning); }
.sensor-card.critical .sensor-status-bar { background: var(--bar-critical); }
.sensor-card.inactive .sensor-status-bar { background: var(--bar-inactive); }

/* AREA TAG */
.sensor-area-tag {
  font-size: 7.5px;
  font-weight: 700;
  letter-spacing: 1.2px;
  text-transform: uppercase;
  color: var(--subtitle-color);
  opacity: 0.7;
  margin-top: 6px;
  line-height: 1;
}

/* SENSOR NAME */
.sensor-name {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  transition: color 0.3s;
}
.sensor-card.layout-1 .sensor-name { color: #6366f1; }
.sensor-card.layout-2 .sensor-name { color: #4f6ef7; }
.sensor-card.layout-3 .sensor-name { color: #0ea5e9; }
.sensor-card.layout-4 .sensor-name { color: #8b5cf6; }
.sensor-card.layout-5 .sensor-name { color: #d97706; }

/* SENSOR VALUE */
.sensor-value {
  font-size: clamp(14px, 1.8vw, 22px);
  font-weight: 800;
  letter-spacing: -0.5px;
  line-height: 1;
  font-variant-numeric: tabular-nums;
  transition: color 0.4s ease;
}
.sensor-card.normal   .sensor-value { color: var(--value-normal); }
.sensor-card.warning  .sensor-value { color: var(--value-warning); }
.sensor-card.critical .sensor-value { color: var(--value-critical); }
.sensor-card.inactive .sensor-value { color: var(--value-inactive); }

.sensor-card.critical .sensor-value {
  animation: criticalBlink 1.2s ease-in-out infinite;
}
@keyframes criticalBlink {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.45; }
}

/* UNIT */
.sensor-unit {
  font-size: 10px;
  color: var(--unit-color);
  font-weight: 600;
  letter-spacing: 0.3px;
  margin-top: 1px;
}

/* CORNER DECORATIONS */
.sensor-corner-tl,
.sensor-corner-br {
  position: absolute;
  width: 8px;
  height: 8px;
  opacity: 0.25;
}
.sensor-corner-tl {
  top: 6px; left: 6px;
  border-top:  1.5px solid currentColor;
  border-left: 1.5px solid currentColor;
  border-radius: 2px 0 0 0;
}
.sensor-corner-br {
  bottom: 6px; right: 6px;
  border-bottom: 1.5px solid currentColor;
  border-right:  1.5px solid currentColor;
  border-radius: 0 0 2px 0;
}

/* =============================================
   SKELETON LOADING
   ============================================= */
.sensor-skeleton {
  position: absolute;
  border-radius: 12px;
  background: var(--skeleton-base);
  border: 1px solid var(--canvas-border);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 10px;
  overflow: hidden;
  z-index: 10;
}
.sensor-skeleton::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, transparent 0%, var(--skeleton-shine) 50%, transparent 100%);
  background-size: 200% 100%;
  animation: shimmer 1.5s ease-in-out infinite;
}
@keyframes shimmer {
  0%   { background-position: -200% 0; }
  100% { background-position:  200% 0; }
}
.skeleton-line {
  border-radius: 4px;
  background: var(--skeleton-shine);
  animation: skeletonPulse 1.5s ease-in-out infinite;
}
.skeleton-line.short { width: 40%; height: 10px; }
.skeleton-line.long  { width: 65%; height: 22px; }
@keyframes skeletonPulse {
  0%, 100% { opacity: 0.5; }
  50%       { opacity: 1; }
}

/* =============================================
   MOBILE RESPONSIVE  ≤ 768px
   ============================================= */
@media (max-width: 768px) {
  /* Kurangi padding halaman */
  .mpdi-analytics-page {
    padding: 16px 12px;
    gap: 12px;
  }

  /* Header: stack vertikal jika terlalu sempit */
  .mpdi-header {
    gap: 8px;
  }
  .mpdi-title {
    font-size: 16px;
  }
  .mpdi-subtitle {
    font-size: 11px;
  }
  .mpdi-icon-badge {
    width: 34px;
    height: 34px;
  }

  /* Sembunyikan teks time di mobile, tampilkan hanya icon + waktu */
  .mpdi-time-badge {
    font-size: 11px;
    padding: 4px 9px;
  }
  .mpdi-live-badge {
    font-size: 10px;
    padding: 4px 9px;
  }

  /* Stats bar: wrap & kompak */
  .mpdi-stats-bar {
    gap: 4px;
    padding: 6px 12px;
    font-size: 11px;
  }
  .stat-divider {
    display: none;
  }
  .stat-item {
    font-size: 11px;
  }

  /* Tampilkan hint scroll */
  .mobile-scroll-hint {
    display: flex;
  }

  /* Wrapper: beri padding bottom agar scrollbar tidak mepet konten */
  .mpdi-canvas-wrapper {
    padding-bottom: 8px;
  }
}

/* =============================================
   SEMBUNYIKAN TOMBOL PREFERENCES FLOATING
   (icon settings biru di pinggir kanan)
   di halaman analytics ini saja
   ============================================= */
:global(.mpdi-analytics-page ~ .preferences-button),
:global(body:has(.mpdi-analytics-page) [class*="preferences-button"]),
:global(body:has(.mpdi-analytics-page) .vben-preferences-button) {
  display: none !important;
}
</style>
