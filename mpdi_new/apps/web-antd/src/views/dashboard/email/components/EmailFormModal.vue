<script setup lang="ts">
import { ref, watch, onMounted, onUnmounted, nextTick } from 'vue'

const props = defineProps<{
  open: boolean
  mode: 'add' | 'edit'
  data?: any
}>()

const emit = defineEmits(['close', 'save'])

const form = ref({
  id: null as number | null,
  name: '',
  email: '',
  device: '',
})

const nameInput = ref<HTMLInputElement | null>(null)

/* ================= WATCH ================= */

watch(
  () => props.data,
  (val) => {
    if (val) {
      form.value = {
        id:     val.id     ?? null,
        name:   val.name   ?? '',
        email:  val.email  ?? '',
        // saat edit: pakai device_name karena itu yang tersimpan di list
        device: val.device_name ?? val.device ?? '',
      }
    } else {
      form.value = {
        id:     null,
        name:   '',
        email:  '',
        device: '',
      }
    }
  },
  { immediate: true },
)

/* ================= AUTO FOCUS ================= */

watch(
  () => props.open,
  async (val) => {
    if (val) {
      await nextTick()
      nameInput.value?.focus()
    }
  },
)

/* ================= ACTION ================= */

function handleSave() {
  if (
    !form.value.name ||
    !form.value.email ||
    !form.value.device
  ) {
    alert('All fields are required')
    return
  }

  emit('save', { ...form.value })
}

function handleClose() {
  emit('close')
}

/* ================= KEYBOARD ================= */

function handleKeydown(e: KeyboardEvent) {
  if (!props.open) return
  if (e.key === 'Escape') handleClose()
  if (e.key === 'Enter') handleSave()
}

onMounted(() => {
  window.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown)
})
</script>

<template>
  <Transition name="fade">
    <div
      v-if="open"
      class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
      @click.self="handleClose"
    >

      <!-- MODAL BOX -->
      <Transition name="zoom">
        <div
          v-if="open"
          class="bg-white dark:bg-gray-800 w-full max-w-md p-6 rounded-xl shadow-xl"
        >

          <!-- TITLE -->
          <h2 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">
            {{ mode === 'add' ? 'Add Email' : 'Edit Email' }}
          </h2>

          <!-- FORM -->
          <div class="space-y-4">

            <div>
              <label class="text-sm text-gray-500">Email Name</label>
              <input
                ref="nameInput"
                v-model="form.name"
                class="
                  w-full mt-1 px-3 py-2 rounded border
                  dark:bg-gray-700 dark:border-gray-600
                  focus:outline-none focus:ring-2 focus:ring-blue-500
                "
              />
            </div>

            <div>
              <label class="text-sm text-gray-500">Email Address</label>
              <input
                v-model="form.email"
                type="email"
                class="
                  w-full mt-1 px-3 py-2 rounded border
                  dark:bg-gray-700 dark:border-gray-600
                  focus:outline-none focus:ring-2 focus:ring-blue-500
                "
              />
            </div>

            <div>
              <label class="text-sm text-gray-500">Device</label>
              <select
                v-model="form.device"
                class="
                  w-full mt-1 px-3 py-2 rounded border
                  dark:bg-gray-700 dark:border-gray-600
                  focus:outline-none focus:ring-2 focus:ring-blue-500
                "
              >
                <option value="">Select Device</option>
                <option value="MPDI-1">MPDI-1</option>
                <option value="MPDI-2">MPDI-2</option>
                <option value="MPDI-3">MPDI-3</option>
                <option value="MPDI-4">MPDI-4</option>
              </select>
            </div>

          </div>

          <!-- ACTION -->
          <div class="flex justify-end gap-2 mt-6">

            <button
              @click="handleClose"
              class="
                px-4 py-2
                bg-gray-300 dark:bg-gray-600
                rounded
                hover:opacity-80
                transition
              "
            >
              Cancel
            </button>

            <button
              @click="handleSave"
              class="
                px-4 py-2
                bg-blue-600 text-white
                rounded
                hover:bg-blue-500
                transition
              "
            >
              Save
            </button>

          </div>

        </div>
      </Transition>

    </div>
  </Transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.zoom-enter-active,
.zoom-leave-active {
  transition: all 0.25s ease;
}
.zoom-enter-from {
  opacity: 0;
  transform: scale(0.9);
}
.zoom-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>
