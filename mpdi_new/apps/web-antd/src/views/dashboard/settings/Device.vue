<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { getDevices } from '../../../api/device'

defineOptions({ name: 'SettingDevice' })

/* ================= DATA ================= */

const devices = ref<any[]>([])
const loading = ref(false)

async function loadDevices() {

  try {

    loading.value = true

    devices.value =
      await getDevices()

  } catch (err) {

    console.error(err)

  } finally {

    loading.value = false
  }
}

/* ================= MODAL ================= */

const showModal = ref(false)
const showDelete = ref(false)
const editDevice = ref<any>(null)
const deleteId = ref<number | null>(null)

/* ================= TOAST ================= */

const toast = ref('')
const showToast = ref(false)

function triggerToast(msg: string) {
  toast.value = msg
  showToast.value = true
  setTimeout(() => (showToast.value = false), 2500)
}

/* ================= VALIDATION ================= */

function isValidIP(ip: string) {
  const regex =
    /^(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)(\.(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)){3}$/
  return regex.test(ip)
}

/* ================= ACTION ================= */

function handleEdit(device: any) {
  editDevice.value = { ...device }
  showModal.value = true
}

function handleAdd() {
  editDevice.value = { id: Date.now(), name: '', host: '', port: 80 }
  showModal.value = true
}

function handleDeleteConfirm(id: number) {
  deleteId.value = id
  showDelete.value = true
}

function handleDelete() {
  devices.value = devices.value.filter(d => d.id !== deleteId.value)
  showDelete.value = false
  triggerToast('Device deleted')
}

function handleSaveEdit() {
  if (!editDevice.value.name || !editDevice.value.host) {
    alert('Isi semua field')
    return
  }

  if (!isValidIP(editDevice.value.host)) {
    alert('IP tidak valid')
    return
  }

  const index = devices.value.findIndex(d => d.id === editDevice.value.id)

  if (index !== -1) {
    devices.value[index] = { ...editDevice.value }
  } else {
    devices.value.push({ ...editDevice.value })
  }

  showModal.value = false
  triggerToast('Device saved')
}

function handleSaveAll() {
  triggerToast('All data saved')
}

/* ================= ESC ================= */

function handleKeydown(e: KeyboardEvent) {
  if (e.key === 'Escape') {
    showModal.value = false
    showDelete.value = false
  }
}

onMounted(() => {

  loadDevices()

  window.addEventListener(
    'keydown',
    handleKeydown
  )
})
onUnmounted(() => window.removeEventListener('keydown', handleKeydown))
</script>

<template>
  
  <div class="page-root-wrapper">

<div class="p-4 sm:p-6 space-y-4 sm:space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
      <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
        Device Setting
      </h1>

      <div class="flex gap-2 w-full sm:w-auto">
        <button
          @click="handleAdd"
          class="flex-1 sm:flex-none bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-500 text-sm sm:text-base"
        >
          + Add Device
        </button>

        <button
          @click="handleSaveAll"
          class="flex-1 sm:flex-none bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-500 text-sm sm:text-base"
        >
          Save
        </button>
      </div>
    </div>

    <!-- TABLE (hidden on mobile) -->
    <div class="hidden md:block bg-white dark:bg-gray-800 rounded-xl shadow border p-5">

      <!-- Loading State -->
      <div v-if="loading" class="loading-container">
        <div class="spinner-wrapper">
          <div class="spinner"></div>
          <p class="loading-text">Loading devices...</p>
        </div>
        <div class="skeleton-table">
          <div class="skeleton-header">
            <div class="skeleton-cell" style="width: 25%"></div>
            <div class="skeleton-cell" style="width: 25%"></div>
            <div class="skeleton-cell" style="width: 20%"></div>
            <div class="skeleton-cell" style="width: 30%"></div>
          </div>
          <div v-for="n in 4" :key="n" class="skeleton-row">
            <div class="skeleton-cell" style="width: 25%"></div>
            <div class="skeleton-cell" style="width: 25%"></div>
            <div class="skeleton-cell" style="width: 20%"></div>
            <div class="skeleton-cell" style="width: 30%"></div>
          </div>
        </div>
      </div>

      <!-- Actual Table -->
      <table v-else class="w-full text-sm">
        <thead>
          <tr class="text-left border-b">
            <th class="p-3">Device</th>
            <th class="p-3">Host</th>
            <th class="p-3">Port</th>
            <th class="p-3 text-right">Action</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="d in devices" :key="d.id" class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">
            <td class="p-3">{{ d.name }}</td>
            <td class="p-3">{{ d.host }}</td>
            <td class="p-3">{{ d.port }}</td>

            <td class="p-3 text-right space-x-2">
              <button @click="handleEdit(d)" class="btn-yellow">Edit</button>
              <button @click="handleDeleteConfirm(d.id)" class="btn-red">Delete</button>
            </td>
          </tr>

          <!-- Empty state -->
          <tr v-if="!devices.length">
            <td colspan="4" class="p-8 text-center text-gray-400">
              No devices found
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- CARD LIST (shown on mobile only) -->
    <div class="md:hidden space-y-3">

      <!-- Mobile Loading State -->
      <div v-if="loading" class="loading-container-mobile">
        <div class="spinner-wrapper">
          <div class="spinner"></div>
          <p class="loading-text">Loading devices...</p>
        </div>
        <div v-for="n in 3" :key="n" class="skeleton-card">
          <div class="skeleton-cell" style="width: 60%; height: 20px"></div>
          <div class="skeleton-cell" style="width: 100%; height: 14px"></div>
          <div class="skeleton-cell" style="width: 80%; height: 14px"></div>
          <div class="skeleton-actions">
            <div class="skeleton-cell" style="width: 48%; height: 32px"></div>
            <div class="skeleton-cell" style="width: 48%; height: 32px"></div>
          </div>
        </div>
      </div>

      <!-- Actual cards -->
      <template v-else>
        <div
          v-for="d in devices"
          :key="'card-' + d.id"
          class="bg-white dark:bg-gray-800 rounded-xl shadow border p-4 space-y-2"
        >
          <div class="flex justify-between items-start">
            <h3 class="font-semibold text-gray-900 dark:text-white text-base">
              {{ d.name }}
            </h3>
          </div>

          <div class="grid grid-cols-2 gap-1 text-sm">
            <span class="text-gray-500 dark:text-gray-400">Host</span>
            <span class="text-gray-900 dark:text-white font-mono">{{ d.host }}</span>
            <span class="text-gray-500 dark:text-gray-400">Port</span>
            <span class="text-gray-900 dark:text-white font-mono">{{ d.port }}</span>
          </div>

          <div class="flex gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
            <button @click="handleEdit(d)" class="btn-yellow flex-1 text-center py-2">Edit</button>
            <button @click="handleDeleteConfirm(d.id)" class="btn-red flex-1 text-center py-2">Delete</button>
          </div>
        </div>

        <!-- Empty state for mobile -->
        <div
          v-if="devices.length === 0"
          class="bg-white dark:bg-gray-800 rounded-xl shadow border p-8 text-center text-gray-400"
        >
          No devices found
        </div>
      </template>
    </div>

    <!-- ================= EDIT MODAL ================= -->
    <transition name="fade">
      <div v-if="showModal" class="overlay" @click.self="showModal = false">
        <div class="modal">

          <h2 class="title">Device Form</h2>

          <input v-model="editDevice.name" placeholder="Device Name" class="input" />
          <input v-model="editDevice.host" placeholder="IP Address" class="input" />
          <input v-model="editDevice.port" type="number" class="input" />

          <div class="actions">
            <button @click="showModal = false" class="btn-gray">Cancel</button>
            <button @click="handleSaveEdit" class="btn-blue">Save</button>
          </div>

        </div>
      </div>
    </transition>

    <!-- ================= DELETE MODAL ================= -->
    <transition name="fade">
      <div v-if="showDelete" class="overlay" @click.self="showDelete = false">
        <div class="modal">

          <h2 class="title text-red-500">Delete Device?</h2>
          <p class="text-sm text-gray-500 mb-4">Data cannot be returned</p>

          <div class="actions">
            <button @click="showDelete = false" class="btn-gray">Cancel</button>
            <button @click="handleDelete" class="btn-red">Delete</button>
          </div>

        </div>
      </div>
    </transition>

    <!-- ================= TOAST ================= -->
    <transition name="fade">
      <div
        v-if="showToast"
        class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 bg-black text-white px-4 py-2 rounded shadow-lg text-center sm:text-left"
      >
        {{ toast }}
      </div>
    </transition>

  </div>

  </div>

</template>

<style>
.overlay {
  @apply fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4;
}

.modal {
  @apply bg-white dark:bg-gray-800 p-5 sm:p-6 rounded-xl w-full max-w-[400px] shadow-lg space-y-3;
}

.title {
  @apply text-lg font-semibold text-gray-900 dark:text-white;
}

.input {
  @apply w-full border p-2 rounded dark:bg-gray-700 dark:text-white text-sm sm:text-base;
}

.actions {
  @apply flex justify-end gap-2 mt-3;
}

/* BUTTONS */
.btn-blue {
  @apply bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-500 text-sm sm:text-base;
}
.btn-red {
  @apply bg-red-600 text-white px-3 py-1 rounded hover:bg-red-500 text-sm sm:text-base;
}
.btn-yellow {
  @apply bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-400 text-sm sm:text-base;
}
.btn-gray {
  @apply bg-gray-300 px-3 py-1 rounded dark:bg-gray-600 text-sm sm:text-base;
}

/* ANIMATION */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* ── Loading State ── */
.loading-container,
.loading-container-mobile {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
  padding: 20px 0;
}

.spinner-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid #e5e7eb;
  border-top-color: #3b82f6;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

.dark .spinner {
  border-color: #374151;
  border-top-color: #60a5fa;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.loading-text {
  font-size: 14px;
  color: #6b7280;
  animation: pulse-text 1.5s ease-in-out infinite;
}

.dark .loading-text {
  color: #9ca3af;
}

@keyframes pulse-text {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}

/* ── Skeleton ── */
.skeleton-table {
  width: 100%;
}

.skeleton-header {
  display: flex;
  gap: 16px;
  padding: 12px 16px;
  border-bottom: 1px solid #e5e7eb;
}

.dark .skeleton-header {
  border-bottom-color: #374151;
}

.skeleton-row {
  display: flex;
  gap: 16px;
  padding: 16px;
  border-bottom: 1px solid #f3f4f6;
}

.dark .skeleton-row {
  border-bottom-color: #1f2937;
}

.skeleton-cell {
  height: 16px;
  border-radius: 6px;
  background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s ease-in-out infinite;
}

.dark .skeleton-cell {
  background: linear-gradient(90deg, #1f2937 25%, #374151 50%, #1f2937 75%);
  background-size: 200% 100%;
}

@keyframes shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

.skeleton-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.dark .skeleton-card {
  background: #1f2937;
  border-color: #374151;
}

.skeleton-actions {
  display: flex;
  gap: 8px;
  padding-top: 8px;
  border-top: 1px solid #f3f4f6;
}

.dark .skeleton-actions {
  border-top-color: #374151;
}
</style>
