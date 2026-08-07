<script lang="ts" setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { getSensorData } from '#/api/mpdi'

const props = defineProps<{
  device: number
}>()

const tableData = ref<any[]>([])
const showAll = ref(true)
const isLoading = ref(false)
const isError = ref(false)
const lastUpdated = ref<Date | null>(null)

// Live clock — update setiap detik
const now = ref(new Date())
let clockInterval: ReturnType<typeof setInterval> | null = null

/* FETCH */
const fetchTable = async () => {
  isLoading.value = true
  isError.value = false

  try {
    const values = await getSensorData(props.device)

    if (!values || values.length === 0) {
      isError.value = true
      return
    }

    tableData.value = values.map((val: any, i: number) => ({
      no: i + 1,
      channel: val.name ?? `Channel ${i + 1}`,
      type: 'Hardware Input',
      unit: '°C',
      format: 'Off-State',
      on: 'ON',
      off: 'OFF',
      hi: 100,
      lo: -100,
      value: val.value ?? val,
    }))

    lastUpdated.value = new Date()

  } catch (err) {
    console.error('fetchTable error:', err)
    isError.value = true
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchTable()

  // Mulai live clock
  clockInterval = setInterval(() => {
    now.value = new Date()
  }, 1000)
})

onUnmounted(() => {
  if (clockInterval) clearInterval(clockInterval)
})

/* FILTER DATA */
const filteredData = computed(() => {
  if (showAll.value) return tableData.value
  return tableData.value.filter(row => Number(row.value) !== 0)
})

/* STATUS HELPER */
const getValueStatus = (value: number | string) => {
  const v = Number(value)
  if (isNaN(v)) return 'inactive'
  if (v < 0) return 'critical'
  if (v > 30) return 'warning'
  if (v === 0) return 'inactive'
  return 'normal'
}

/* FORMATTED TIME — pakai now (live clock), bukan lastUpdated */
const formattedTime = computed(() => {
  return now.value.toLocaleTimeString('id-ID', {
    hour: '2-digit', minute: '2-digit', second: '2-digit',
  })
})

/* STATS */
const stats = computed(() => ({
  total: filteredData.value.length,
  normal: filteredData.value.filter(r => getValueStatus(r.value) === 'normal').length,
  warning: filteredData.value.filter(r => getValueStatus(r.value) === 'warning').length,
  critical: filteredData.value.filter(r => getValueStatus(r.value) === 'critical').length,
  inactive: filteredData.value.filter(r => getValueStatus(r.value) === 'inactive').length,
}))
</script>

<template>
  <div class="mpdi-table-page">

    <!-- HEADER -->
    <div class="mpdi-header">
      <div class="mpdi-header-left">
        <div class="mpdi-icon-badge">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <path d="M3 9h18M3 15h18M9 3v18"/>
          </svg>
        </div>
        <div>
          <h1 class="mpdi-title">Current Measurement : MPDI-{{ props.device }}</h1>
          <p class="mpdi-subtitle">Table of sensor channel readings</p>
        </div>
      </div>

      <div class="mpdi-header-right">
        <div class="mpdi-time-badge">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
          </svg>
          <span>{{ formattedTime }}</span>
        </div>
      </div>
    </div>

    <!-- STATS BAR -->
    <div class="mpdi-stats-bar" v-if="!isLoading && tableData.length > 0">
      <div class="stat-item">
        <span class="stat-dot normal"></span>
        <span>Normal: <strong>{{ stats.normal }}</strong></span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot warning"></span>
        <span>Warning: <strong>{{ stats.warning }}</strong></span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot critical"></span>
        <span>Critical: <strong>{{ stats.critical }}</strong></span>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <span class="stat-dot inactive"></span>
        <span>Inactive: <strong>{{ stats.inactive }}</strong></span>
      </div>
    </div>

    <!-- TOOLBAR -->
    <div class="mpdi-toolbar">
      <div class="toolbar-left">
        <button
          class="toolbar-btn"
          :class="{ active: showAll }"
          @click="showAll = true"
        >
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <span class="btn-label">Show All</span>
        </button>

        <button
          class="toolbar-btn"
          :class="{ active: !showAll }"
          @click="showAll = false"
        >
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
          </svg>
          <span class="btn-label">Active Only</span>
        </button>
      </div>

      <div class="toolbar-right">
        <button
          class="toolbar-btn refresh"
          @click="fetchTable"
          :disabled="isLoading"
        >
          <svg
            width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            :class="{ spinning: isLoading }"
          >
            <polyline points="23 4 23 10 17 10"/>
            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
          </svg>
          <span class="btn-label">{{ isLoading ? 'Loading...' : 'Refresh' }}</span>
        </button>
      </div>
    </div>

    <!-- MTC (MPDI 3 & 4) -->
    <div v-if="props.device >= 3" class="mtc-section">
      <div class="mtc-badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/>
          <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
        MTC — Motor Temperature Controller
      </div>
      <div class="mtc-badge">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/>
          <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
        MTC — Motor Temperature Controller
      </div>
    </div>

    <!-- ERROR STATE -->
    <div v-if="isError" class="state-banner error">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      Gagal mengambil data sensor MPDI-{{ props.device }}. Pastikan koneksi ke server aktif.
    </div>

    <!-- ============================================================
         DESKTOP TABLE (md and above)
         ============================================================ -->
    <div class="mpdi-table-wrapper desktop-table">

      <!-- SKELETON LOADING -->
      <table v-if="isLoading" class="mpdi-table">
        <thead>
          <tr>
            <th v-for="h in ['No','Channel Name','Channel Type','Unit','Format','ON','OFF','HI','LO','Value']" :key="h">{{ h }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="n in 8" :key="'sk-' + n" class="skeleton-row">
            <td v-for="c in 10" :key="c">
              <div class="skeleton-cell"></div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- ACTUAL TABLE -->
      <table v-else class="mpdi-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Channel Name</th>
            <th>Channel Type</th>
            <th>Unit</th>
            <th>Format</th>
            <th>ON</th>
            <th>OFF</th>
            <th>HI</th>
            <th>LO</th>
            <th>Value</th>
          </tr>
        </thead>

        <tbody>
          <tr v-if="filteredData.length === 0">
            <td colspan="10" class="empty-cell">
              <div class="empty-state">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <circle cx="11" cy="11" r="8"/>
                  <path d="M21 21l-4.35-4.35"/>
                </svg>
                <span>Tidak ada data yang ditampilkan</span>
              </div>
            </td>
          </tr>

          <tr
            v-for="row in filteredData"
            :key="row.no"
            class="data-row"
            :class="getValueStatus(row.value)"
          >
            <td class="col-no">{{ row.no }}</td>
            <td class="col-channel">
              <div class="channel-name">{{ row.channel }}</div>
            </td>
            <td class="col-type">
              <span class="type-badge">{{ row.type }}</span>
            </td>
            <td>{{ row.unit }}</td>
            <td>{{ row.format }}</td>
            <td class="col-on">{{ row.on }}</td>
            <td class="col-off">{{ row.off }}</td>
            <td>{{ row.hi }}</td>
            <td>{{ row.lo }}</td>
            <td class="col-value">
              <div class="value-pill" :class="getValueStatus(row.value)">
                {{ row.value }}
              </div>
            </td>
          </tr>
        </tbody>
      </table>

    </div>

    <!-- ============================================================
         MOBILE CARDS (below md)
         ============================================================ -->
    <div class="mobile-cards">

      <!-- SKELETON CARDS -->
      <div v-if="isLoading" class="mobile-card-list">
        <div v-for="n in 6" :key="'msk-' + n" class="mobile-card skeleton-card">
          <div class="skeleton-card-header">
            <div class="skeleton-cell" style="width: 40px; height: 12px;"></div>
            <div class="skeleton-cell" style="width: 80px; height: 20px;"></div>
            <div class="skeleton-cell" style="width: 60px; height: 24px; border-radius: 20px;"></div>
          </div>
          <div class="skeleton-card-body">
            <div v-for="r in 4" :key="r" class="skeleton-meta-row">
              <div class="skeleton-cell" style="width: 60px; height: 11px;"></div>
              <div class="skeleton-cell" style="width: 90px; height: 11px;"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- EMPTY STATE -->
      <div v-else-if="filteredData.length === 0" class="mobile-empty">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="11" cy="11" r="8"/>
          <path d="M21 21l-4.35-4.35"/>
        </svg>
        <span>Tidak ada data yang ditampilkan</span>
      </div>

      <!-- ACTUAL CARDS -->
      <div v-else class="mobile-card-list">
        <div
          v-for="row in filteredData"
          :key="'m-' + row.no"
          class="mobile-card"
          :class="getValueStatus(row.value)"
        >
          <!-- Card Header -->
          <div class="mobile-card-header">
            <div class="mobile-card-no">#{{ row.no }}</div>
            <div class="mobile-card-channel">{{ row.channel }}</div>
            <div class="value-pill" :class="getValueStatus(row.value)">
              {{ row.value }} {{ row.unit }}
            </div>
          </div>

          <!-- Card Body: Meta Grid -->
          <div class="mobile-card-body">
            <div class="meta-row">
              <span class="meta-label">Type</span>
              <span class="type-badge">{{ row.type }}</span>
            </div>
            <div class="meta-row">
              <span class="meta-label">Format</span>
              <span class="meta-value">{{ row.format }}</span>
            </div>
            <div class="meta-row">
              <span class="meta-label">Range</span>
              <span class="meta-value">
                <span class="range-lo">{{ row.lo }}</span>
                <span class="range-sep">–</span>
                <span class="range-hi">{{ row.hi }}</span>
                <span class="range-unit">{{ row.unit }}</span>
              </span>
            </div>
            <div class="meta-row">
              <span class="meta-label">State</span>
              <span class="meta-value state-badges">
                <span class="state-on">{{ row.on }}</span>
                <span class="state-off">{{ row.off }}</span>
              </span>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- FOOTER INFO -->
    <div class="mpdi-footer" v-if="!isLoading && tableData.length > 0">
      <span>Menampilkan {{ filteredData.length }} dari {{ tableData.length }} channel</span>
      <span class="footer-dot"></span>
      <span>MPDI-{{ props.device }}</span>
    </div>

  </div>
</template>

<style scoped>
/* =============================================
   CSS VARIABLES
   ============================================= */

.mpdi-table-page {
  --page-bg: transparent;

  --title-color: #1e293b;
  --subtitle-color: #64748b;

  --toolbar-bg: rgba(255, 255, 255, 0.8);
  --toolbar-border: rgba(180, 195, 255, 0.4);

  --btn-bg: rgba(241, 245, 249, 0.9);
  --btn-border: rgba(180, 195, 255, 0.4);
  --btn-color: #475569;
  --btn-active-bg: #4f6ef7;
  --btn-active-color: #fff;
  --btn-active-border: #4f6ef7;
  --btn-refresh-bg: rgba(16, 185, 129, 0.1);
  --btn-refresh-color: #059669;
  --btn-refresh-border: rgba(16, 185, 129, 0.3);

  --table-header-bg: rgba(241, 245, 249, 0.95);
  --table-header-color: #64748b;
  --table-row-bg: rgba(255, 255, 255, 0.8);
  --table-row-hover: rgba(248, 250, 255, 0.95);
  --table-border: rgba(226, 232, 240, 0.7);
  --table-wrapper-bg: rgba(255, 255, 255, 0.6);
  --table-wrapper-border: rgba(180, 195, 255, 0.3);
  --table-shadow: 0 4px 24px rgba(80, 100, 200, 0.08);

  --row-normal-left: #22c55e;
  --row-warning-left: #f59e0b;
  --row-critical-left: #ef4444;
  --row-inactive-left: #94a3b8;

  --value-normal: #16a34a;
  --value-warning: #d97706;
  --value-critical: #dc2626;
  --value-inactive: #94a3b8;

  --pill-normal-bg: rgba(220, 252, 231, 0.9);
  --pill-normal-border: rgba(34, 197, 94, 0.3);
  --pill-warning-bg: rgba(254, 243, 199, 0.9);
  --pill-warning-border: rgba(245, 158, 11, 0.3);
  --pill-critical-bg: rgba(254, 226, 226, 0.9);
  --pill-critical-border: rgba(239, 68, 68, 0.3);
  --pill-inactive-bg: rgba(241, 245, 249, 0.9);
  --pill-inactive-border: rgba(148, 163, 184, 0.3);

  --type-badge-bg: rgba(241, 245, 249, 0.8);
  --type-badge-color: #64748b;
  --type-badge-border: rgba(200, 210, 230, 0.5);

  --stats-bg: rgba(255, 255, 255, 0.75);
  --stats-border: rgba(180, 195, 255, 0.35);

  --badge-bg: rgba(255,255,255,0.85);
  --badge-border: rgba(180,195,255,0.5);
  --badge-text: #475569;

  --skeleton-base: rgba(226, 232, 240, 0.7);
  --skeleton-shine: rgba(248, 250, 252, 0.9);

  --mtc-bg: rgba(254, 243, 199, 0.6);
  --mtc-border: rgba(245, 158, 11, 0.3);
  --mtc-color: #92400e;

  --error-bg: rgba(254, 226, 226, 0.7);
  --error-border: rgba(239, 68, 68, 0.3);
  --error-color: #b91c1c;

  --footer-color: #94a3b8;

  --card-bg: rgba(255, 255, 255, 0.85);
  --card-border: rgba(226, 232, 240, 0.8);
  --card-shadow: 0 2px 12px rgba(80, 100, 200, 0.07);

  font-family: 'DM Sans', 'Nunito', system-ui, sans-serif;
  display: flex;
  flex-direction: column;
  gap: 14px;
  padding: 20px 20px;
}

/* DARK MODE */
:root.dark .mpdi-table-page,
.dark .mpdi-table-page {
  --title-color: #e2e8f0;
  --subtitle-color: #64748b;

  --toolbar-bg: rgba(22, 30, 50, 0.8);
  --toolbar-border: rgba(60, 80, 160, 0.3);

  --btn-bg: rgba(30, 41, 65, 0.9);
  --btn-border: rgba(60, 80, 160, 0.3);
  --btn-color: #94a3b8;
  --btn-active-bg: #4f6ef7;
  --btn-active-color: #fff;
  --btn-active-border: #4f6ef7;
  --btn-refresh-bg: rgba(16, 185, 129, 0.08);
  --btn-refresh-color: #34d399;
  --btn-refresh-border: rgba(52, 211, 153, 0.2);

  --table-header-bg: rgba(22, 30, 50, 0.95);
  --table-header-color: #64748b;
  --table-row-bg: rgba(15, 22, 40, 0.8);
  --table-row-hover: rgba(25, 35, 60, 0.95);
  --table-border: rgba(40, 55, 90, 0.5);
  --table-wrapper-bg: rgba(15, 22, 40, 0.5);
  --table-wrapper-border: rgba(60, 80, 160, 0.25);
  --table-shadow: 0 4px 24px rgba(0, 0, 0, 0.3);

  --value-normal: #4ade80;
  --value-warning: #fbbf24;
  --value-critical: #f87171;
  --value-inactive: #475569;

  --pill-normal-bg: rgba(16, 30, 20, 0.9);
  --pill-normal-border: rgba(74, 222, 128, 0.25);
  --pill-warning-bg: rgba(30, 22, 8, 0.9);
  --pill-warning-border: rgba(251, 191, 36, 0.25);
  --pill-critical-bg: rgba(30, 10, 10, 0.9);
  --pill-critical-border: rgba(248, 113, 113, 0.25);
  --pill-inactive-bg: rgba(20, 28, 50, 0.9);
  --pill-inactive-border: rgba(71, 85, 105, 0.3);

  --type-badge-bg: rgba(30, 41, 65, 0.8);
  --type-badge-color: #64748b;
  --type-badge-border: rgba(60, 80, 130, 0.3);

  --stats-bg: rgba(22, 30, 50, 0.7);
  --stats-border: rgba(60, 80, 160, 0.3);

  --badge-bg: rgba(22, 30, 50, 0.9);
  --badge-border: rgba(60, 80, 160, 0.4);
  --badge-text: #94a3b8;

  --skeleton-base: rgba(30, 40, 65, 0.9);
  --skeleton-shine: rgba(40, 55, 85, 0.8);

  --mtc-bg: rgba(30, 22, 8, 0.6);
  --mtc-border: rgba(245, 158, 11, 0.2);
  --mtc-color: #fbbf24;

  --error-bg: rgba(30, 10, 10, 0.6);
  --error-border: rgba(248, 113, 113, 0.2);
  --error-color: #f87171;

  --footer-color: #475569;

  --card-bg: rgba(15, 22, 40, 0.85);
  --card-border: rgba(40, 55, 90, 0.6);
  --card-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
}

/* =============================================
   HEADER
   ============================================= */

.mpdi-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 10px;
}

.mpdi-header-left {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

.mpdi-header-right {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-shrink: 0;
}

.mpdi-icon-badge {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: linear-gradient(135deg, #4f6ef7, #7c3aed);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(79, 110, 247, 0.35);
}

.mpdi-title {
  font-size: clamp(14px, 3vw, 18px);
  font-weight: 700;
  color: var(--title-color);
  letter-spacing: -0.3px;
  margin: 0;
  line-height: 1.2;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.mpdi-subtitle {
  font-size: 11px;
  color: var(--subtitle-color);
  margin: 2px 0 0 0;
  font-weight: 400;
}

.mpdi-time-badge {
  display: flex;
  align-items: center;
  gap: 5px;
  background: var(--badge-bg);
  border: 1px solid var(--badge-border);
  color: var(--badge-text);
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
  font-variant-numeric: tabular-nums;
  backdrop-filter: blur(8px);
  white-space: nowrap;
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
  padding: 8px 14px;
  width: fit-content;
  max-width: 100%;
  backdrop-filter: blur(8px);
  font-size: 12px;
  font-weight: 500;
  color: var(--subtitle-color);
  flex-wrap: wrap;
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 5px;
}

.stat-dot {
  width: 7px;
  height: 7px;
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
  background: var(--table-border);
  margin: 0 2px;
}

/* =============================================
   TOOLBAR
   ============================================= */

.mpdi-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  background: var(--toolbar-bg);
  border: 1px solid var(--toolbar-border);
  border-radius: 12px;
  padding: 8px 12px;
  backdrop-filter: blur(8px);
  flex-wrap: wrap;
}

.toolbar-left,
.toolbar-right {
  display: flex;
  gap: 6px;
}

.toolbar-btn {
  display: flex;
  align-items: center;
  gap: 5px;
  padding: 7px 12px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  border: 1px solid var(--btn-border);
  background: var(--btn-bg);
  color: var(--btn-color);
  transition: all 0.2s ease;
  font-family: inherit;
  white-space: nowrap;
}

.toolbar-btn:hover {
  border-color: #4f6ef7;
  color: #4f6ef7;
}

.toolbar-btn.active {
  background: var(--btn-active-bg);
  border-color: var(--btn-active-border);
  color: var(--btn-active-color);
}

.toolbar-btn.refresh {
  background: var(--btn-refresh-bg);
  border-color: var(--btn-refresh-border);
  color: var(--btn-refresh-color);
}

.toolbar-btn.refresh:hover {
  color: var(--btn-refresh-color);
  border-color: var(--btn-refresh-color);
}

.toolbar-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.spinning {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* =============================================
   MTC SECTION
   ============================================= */

.mtc-section {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.mtc-badge {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--mtc-bg);
  border: 1px solid var(--mtc-border);
  color: var(--mtc-color);
  padding: 10px 16px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 0.3px;
  border-left: 3px solid #f59e0b;
}

/* =============================================
   ERROR STATE
   ============================================= */

.state-banner {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 16px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 500;
}

.state-banner.error {
  background: var(--error-bg);
  border: 1px solid var(--error-border);
  color: var(--error-color);
}

/* =============================================
   DESKTOP TABLE
   ============================================= */

.desktop-table {
  display: block;
}

.mpdi-table-wrapper {
  background: var(--table-wrapper-bg);
  border: 1px solid var(--table-wrapper-border);
  border-radius: 14px;
  overflow: hidden;
  box-shadow: var(--table-shadow);
  backdrop-filter: blur(8px);
}

.mpdi-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}

.mpdi-table thead tr {
  background: var(--table-header-bg);
}

.mpdi-table thead th {
  padding: 12px 14px;
  text-align: left;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  color: var(--table-header-color);
  border-bottom: 1px solid var(--table-border);
  white-space: nowrap;
}

.data-row {
  background: var(--table-row-bg);
  border-bottom: 1px solid var(--table-border);
  transition: background 0.15s ease;
  position: relative;
}

.data-row:last-child {
  border-bottom: none;
}

.data-row:hover {
  background: var(--table-row-hover);
}

.data-row.normal   { border-left: 3px solid var(--row-normal-left); }
.data-row.warning  { border-left: 3px solid var(--row-warning-left); }
.data-row.critical { border-left: 3px solid var(--row-critical-left); }
.data-row.inactive { border-left: 3px solid var(--row-inactive-left); }

.mpdi-table td {
  padding: 11px 14px;
  color: var(--title-color);
  vertical-align: middle;
}

.col-no {
  color: var(--subtitle-color);
  font-variant-numeric: tabular-nums;
  font-size: 12px;
  width: 48px;
}

.channel-name {
  font-weight: 600;
  color: var(--title-color);
}

.type-badge {
  display: inline-block;
  padding: 3px 8px;
  border-radius: 5px;
  background: var(--type-badge-bg);
  border: 1px solid var(--type-badge-border);
  color: var(--type-badge-color);
  font-size: 11px;
  font-weight: 500;
  white-space: nowrap;
}

.col-on  { color: #22c55e; font-weight: 700; }
.col-off { color: #ef4444; font-weight: 700; }

.col-value {
  font-variant-numeric: tabular-nums;
}

.value-pill {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  border: 1px solid transparent;
  min-width: 56px;
  text-align: center;
  transition: all 0.3s ease;
}

.value-pill.normal   { background: var(--pill-normal-bg);   border-color: var(--pill-normal-border);   color: var(--value-normal); }
.value-pill.warning  { background: var(--pill-warning-bg);  border-color: var(--pill-warning-border);  color: var(--value-warning); }
.value-pill.critical { background: var(--pill-critical-bg); border-color: var(--pill-critical-border); color: var(--value-critical); animation: criticalBlink 1.2s ease-in-out infinite; }
.value-pill.inactive { background: var(--pill-inactive-bg); border-color: var(--pill-inactive-border); color: var(--value-inactive); }

@keyframes criticalBlink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

/* =============================================
   SKELETON
   ============================================= */

.skeleton-row td {
  padding: 12px 14px;
  border-bottom: 1px solid var(--table-border);
}

.skeleton-cell {
  height: 14px;
  border-radius: 6px;
  background: var(--skeleton-base);
  position: relative;
  overflow: hidden;
}

.skeleton-cell::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, transparent, var(--skeleton-shine), transparent);
  background-size: 200% 100%;
  animation: shimmer 1.5s ease-in-out infinite;
}

@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

/* =============================================
   EMPTY STATE
   ============================================= */

.empty-cell {
  padding: 48px !important;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  color: var(--subtitle-color);
  font-size: 13px;
}

/* =============================================
   MOBILE CARDS
   ============================================= */

.mobile-cards {
  display: none;
}

.mobile-card-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.mobile-card {
  background: var(--card-bg);
  border: 1px solid var(--card-border);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: var(--card-shadow);
  backdrop-filter: blur(8px);
  transition: box-shadow 0.2s;
}

.mobile-card.normal   { border-left: 3px solid var(--row-normal-left); }
.mobile-card.warning  { border-left: 3px solid var(--row-warning-left); }
.mobile-card.critical { border-left: 3px solid var(--row-critical-left); }
.mobile-card.inactive { border-left: 3px solid var(--row-inactive-left); }

.mobile-card-header {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 14px 10px;
  border-bottom: 1px solid var(--table-border);
}

.mobile-card-no {
  font-size: 11px;
  font-weight: 600;
  color: var(--subtitle-color);
  font-variant-numeric: tabular-nums;
  flex-shrink: 0;
  min-width: 24px;
}

.mobile-card-channel {
  font-size: 14px;
  font-weight: 700;
  color: var(--title-color);
  flex: 1;
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.mobile-card-body {
  padding: 10px 14px 12px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px 12px;
}

.meta-row {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.meta-label {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.7px;
  text-transform: uppercase;
  color: var(--subtitle-color);
}

.meta-value {
  font-size: 12px;
  font-weight: 500;
  color: var(--title-color);
}

.range-lo { color: var(--value-critical); font-weight: 600; }
.range-hi { color: var(--value-warning); font-weight: 600; }
.range-sep { color: var(--subtitle-color); margin: 0 2px; }
.range-unit { color: var(--subtitle-color); margin-left: 2px; font-size: 11px; }

.state-badges {
  display: flex;
  gap: 6px;
}

.state-on  { color: #22c55e; font-weight: 700; font-size: 12px; }
.state-off { color: #ef4444; font-weight: 700; font-size: 12px; }

.skeleton-card {
  border: 1px solid var(--card-border) !important;
}

.skeleton-card-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 14px 10px;
  border-bottom: 1px solid var(--table-border);
}

.skeleton-card-body {
  padding: 10px 14px 12px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.skeleton-meta-row {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.mobile-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 48px 20px;
  color: var(--subtitle-color);
  font-size: 13px;
  background: var(--card-bg);
  border: 1px solid var(--card-border);
  border-radius: 12px;
}

/* =============================================
   FOOTER
   ============================================= */

.mpdi-footer {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  color: var(--footer-color);
  padding: 0 4px;
}

.footer-dot {
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: var(--footer-color);
  opacity: 0.5;
}

/* =============================================
   RESPONSIVE BREAKPOINTS
   ============================================= */

@media (max-width: 767px) {
  .mpdi-table-page {
    padding: 14px 14px;
    gap: 12px;
  }

  .desktop-table {
    display: none !important;
  }

  .mobile-cards {
    display: block;
  }

  .mpdi-title {
    font-size: 14px;
  }

  .mpdi-subtitle {
    font-size: 10px;
  }

  .mpdi-icon-badge {
    width: 34px;
    height: 34px;
    border-radius: 9px;
  }

  .mpdi-icon-badge svg {
    width: 15px;
    height: 15px;
  }

  .mpdi-stats-bar {
    gap: 5px;
    padding: 7px 12px;
    font-size: 11px;
  }

  .stat-divider {
    margin: 0 1px;
  }

  .mpdi-toolbar {
    padding: 7px 10px;
    gap: 6px;
  }

  .toolbar-btn {
    padding: 6px 10px;
    font-size: 12px;
    gap: 4px;
  }

  .mtc-badge {
    padding: 8px 12px;
    font-size: 12px;
  }
}

@media (max-width: 400px) {
  .mpdi-table-page {
    padding: 12px 10px;
    gap: 10px;
  }

  .mpdi-stats-bar {
    font-size: 10px;
    padding: 6px 10px;
    gap: 4px;
  }

  .stat-divider {
    display: none;
  }

  .toolbar-btn {
    padding: 5px 8px;
    font-size: 11px;
  }

  .btn-label {
    display: none;
  }

  .toolbar-btn {
    padding: 6px 9px;
  }

  .mobile-card-body {
    grid-template-columns: 1fr;
  }

  .mpdi-title {
    font-size: 13px;
  }

  .mpdi-time-badge {
    font-size: 11px;
    padding: 4px 8px;
  }

  .mpdi-time-badge svg {
    display: none;
  }
}

@media (min-width: 768px) and (max-width: 1023px) {
  .mpdi-table-page {
    padding: 18px 18px;
    gap: 13px;
  }

  .desktop-table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .mobile-cards {
    display: none;
  }

  .mpdi-table {
    min-width: 700px;
    font-size: 12px;
  }

  .mpdi-table thead th {
    padding: 10px 10px;
    font-size: 10px;
  }

  .mpdi-table td {
    padding: 9px 10px;
  }

  .mobile-card-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (min-width: 768px) and (max-width: 820px) {
  .mpdi-table {
    font-size: 11.5px;
  }

  .mpdi-table thead th {
    padding: 9px 8px;
  }

  .mpdi-table td {
    padding: 8px 8px;
  }

  .type-badge {
    font-size: 10px;
    padding: 2px 6px;
  }

  .value-pill {
    font-size: 12px;
    min-width: 46px;
    padding: 3px 8px;
  }
}

@media (min-width: 540px) and (max-width: 767px) {
  .desktop-table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .mobile-cards {
    display: none;
  }

  .mpdi-table {
    min-width: 620px;
    font-size: 12px;
  }

  .mpdi-table thead th {
    padding: 9px 10px;
    font-size: 10px;
  }

  .mpdi-table td {
    padding: 8px 10px;
  }
}

@media (min-width: 1024px) {
  .mpdi-table-page {
    padding: 24px 28px;
    gap: 14px;
  }

  .mpdi-title {
    font-size: 18px;
  }

  .desktop-table {
    display: block;
  }

  .mobile-cards {
    display: none;
  }
}

@media (min-width: 1440px) {
  .mpdi-table-page {
    padding: 28px 32px;
  }

  .mpdi-table {
    font-size: 14px;
  }

  .mpdi-table thead th {
    padding: 14px 16px;
    font-size: 11.5px;
  }

  .mpdi-table td {
    padding: 13px 16px;
  }
}

.mpdi-table-wrapper {
  position: relative;
}

@media (min-width: 540px) and (max-width: 1023px) {
  .mpdi-table-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 32px;
    height: 100%;
    background: linear-gradient(to right, transparent, var(--table-wrapper-bg));
    pointer-events: none;
    border-radius: 0 14px 14px 0;
    opacity: 0.8;
  }
}
</style>
