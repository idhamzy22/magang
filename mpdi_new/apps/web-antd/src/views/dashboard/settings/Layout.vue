<script setup lang="ts">
import {
  ref,
  computed,
  watch,
  nextTick,
  onMounted,
  onUnmounted,
} from 'vue'

import {
  getLayouts,
  getLayoutChannels,
} from '../../../api/layout'

defineOptions({
  name: 'SettingLayout',
})

/*
|--------------------------------------------------------------------------
| DATA
|--------------------------------------------------------------------------
*/

const layouts = ref<any[]>([])

const channels = ref<any[]>([])

const loading = ref(false)

const layoutsLoading = ref(false)

/*
|--------------------------------------------------------------------------
| MODAL
|--------------------------------------------------------------------------
*/

const showModal = ref(false)

const selectedLayout = ref<any>(null)

/*
|--------------------------------------------------------------------------
| LOCK SCROLL WHEN MODAL OPEN
|--------------------------------------------------------------------------
*/

watch(showModal, (open) => {
  if (open) {
    document.body.style.overflow = 'hidden'
  } else {
    document.body.style.overflow = ''
  }
})

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

const search = ref('')

/*
|--------------------------------------------------------------------------
| FILTER CHANNEL
|--------------------------------------------------------------------------
*/

const filteredChannels = computed(() => {

  if (!search.value) {

    return channels.value
  }

  return channels.value.filter((c) =>

    (
      c.full_name ||
      `${c.group_name} ${c.name}`
    )
      .toLowerCase()
      .includes(
        search.value.toLowerCase()
      )
  )
})

/*
|--------------------------------------------------------------------------
| LOAD LAYOUTS
|--------------------------------------------------------------------------
*/

async function loadLayouts() {

  layoutsLoading.value = true

  try {

    const data =
      await getLayouts()

    layouts.value = data

  } catch (error) {

    console.error(error)

  } finally {

    layoutsLoading.value = false
  }
}

/*
|--------------------------------------------------------------------------
| OPEN CHANNEL
|--------------------------------------------------------------------------
*/

async function handleChannel(
  layout: any
) {

  selectedLayout.value = layout

  showModal.value = true

  loading.value = true

  channels.value = []

  try {

    const data =
      await getLayoutChannels(
        layout.layout_id
      )

    channels.value = data

  } catch (error) {

    console.error(error)

  } finally {

    loading.value = false
  }
}

/*
|--------------------------------------------------------------------------
| CLOSE MODAL
|--------------------------------------------------------------------------
*/

function closeModal() {

  showModal.value = false

  channels.value = []

  search.value = ''
}

/*
|--------------------------------------------------------------------------
| ESC CLOSE
|--------------------------------------------------------------------------
*/

function handleKeydown(
  e: KeyboardEvent
) {

  if (
    e.key === 'Escape' &&
    showModal.value
  ) {

    closeModal()
  }
}

/*
|--------------------------------------------------------------------------
| MOUNT
|--------------------------------------------------------------------------
*/

onMounted(() => {

  loadLayouts()

  window.addEventListener(
    'keydown',
    handleKeydown
  )
})

/*
|--------------------------------------------------------------------------
| UNMOUNT
|--------------------------------------------------------------------------
*/

onUnmounted(() => {

  window.removeEventListener(
    'keydown',
    handleKeydown
  )
})
</script>

<template>
  
  <div class="page-root-wrapper">

    <div class="p-6 space-y-6">

      <!-- HEADER -->
      <div
        class="flex
               items-center
               justify-between"
      >

        <div>

          <h1
            class="text-2xl
                   font-bold
                   text-gray-900
                   dark:text-white
                   tracking-tight"
          >
            Layout Setting
          </h1>

          <p
            class="text-sm
                   text-gray-500
                   dark:text-gray-400
                   mt-1"
          >
            Manage and configure
            channels for each layout
          </p>

        </div>

        <!-- BADGE: skeleton or real -->
        <span
          v-if="!layoutsLoading"
          class="text-sm
                 font-medium
                 text-blue-600
                 dark:text-blue-400
                 bg-blue-50
                 dark:bg-blue-900/20
                 border
                 border-blue-100
                 dark:border-blue-800
                 px-4
                 py-2
                 rounded-xl"
        >
          {{ layouts.length }} Layouts
        </span>

        <span
          v-else
          class="skeleton-badge"
        />

      </div>

      <!-- DIVIDER -->
      <hr
        class="border-gray-100
               dark:border-gray-800"
      />

      <!-- SKELETON GRID (loading) -->
      <div
        v-if="layoutsLoading"
        class="grid gap-4
               sm:grid-cols-2
               lg:grid-cols-3"
      >

        <div
          v-for="n in 6"
          :key="n"
          class="skeleton-card"
          :style="{ animationDelay: `${(n - 1) * 80}ms` }"
        >

          <!-- TOP ROW -->
          <div
            class="flex
                   items-start
                   justify-between
                   mb-4"
          >

            <div class="skeleton-icon" />

            <div class="skeleton-id-badge" />

          </div>

          <!-- NAME -->
          <div class="skeleton-title mb-1" />

          <div class="skeleton-subtitle mb-5" />

          <!-- BUTTON -->
          <div class="skeleton-button" />

        </div>

      </div>

      <!-- REAL GRID -->
      <div
        v-else
        class="grid gap-4
               sm:grid-cols-2
               lg:grid-cols-3"
      >

        <div
          v-for="layout in layouts"
          :key="layout.layout_id"

          class="bg-white
                 dark:bg-gray-900
                 border
                 border-gray-200
                 dark:border-gray-700
                 rounded-2xl
                 p-5
                 shadow-sm
                 hover:shadow-md
                 hover:border-blue-200
                 dark:hover:border-blue-700
                 transition-all
                 duration-200
                 card-appear"
        >

          <!-- CARD TOP -->
          <div
            class="flex
                   items-start
                   justify-between
                   mb-4"
          >

            <div
              class="w-10
                     h-10
                     rounded-xl
                     bg-blue-50
                     dark:bg-blue-900/30
                     flex
                     items-center
                     justify-center"
            >

              <svg
                class="w-5 h-5
                       text-blue-600
                       dark:text-blue-400"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
              >
                <rect
                  x="3" y="3"
                  width="7" height="7"
                  rx="1.5"
                />
                <rect
                  x="14" y="3"
                  width="7" height="7"
                  rx="1.5"
                />
                <rect
                  x="3" y="14"
                  width="7" height="7"
                  rx="1.5"
                />
                <rect
                  x="14" y="14"
                  width="7" height="7"
                  rx="1.5"
                />
              </svg>

            </div>

            <span
              class="text-xs
                     text-gray-400
                     dark:text-gray-500
                     bg-gray-50
                     dark:bg-gray-800
                     border
                     border-gray-100
                     dark:border-gray-700
                     px-2
                     py-1
                     rounded-lg"
            >
              ID: {{ layout.layout_id }}
            </span>

          </div>

          <!-- NAME -->
          <h2
            class="text-base
                   font-semibold
                   text-gray-900
                   dark:text-white
                   mb-1"
          >
            {{ layout.layout_name }}
          </h2>

          <p
            class="text-xs
                   text-gray-400
                   dark:text-gray-500
                   mb-5"
          >
            Layout configuration
          </p>

          <!-- BUTTON -->
          <button
            @click="handleChannel(layout)"

            class="w-full
                   flex
                   items-center
                   justify-center
                   gap-2
                   bg-blue-600
                   hover:bg-blue-500
                   active:bg-blue-700
                   text-white
                   text-sm
                   font-medium
                   py-2.5
                   rounded-xl
                   transition-colors
                   duration-150"
          >

            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M10.325 4.317c.426-1.756
                   2.924-1.756 3.35 0a1.724
                   1.724 0 002.573 1.066c1.543-.94
                   3.31.826 2.37 2.37a1.724
                   1.724 0 001.065 2.572c1.756.426
                   1.756 2.924 0 3.35a1.724
                   1.724 0 00-1.066 2.573c.94
                   1.543-.826 3.31-2.37
                   2.37a1.724 1.724 0
                   00-2.572 1.065c-.426
                   1.756-2.924 1.756-3.35
                   0a1.724 1.724 0
                   00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724
                   1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924
                   0-3.35a1.724 1.724 0
                   001.066-2.573c-.94-1.543.826-3.31
                   2.37-2.37.996.608
                   2.296.07 2.572-1.065z"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 12a3 3 0 11-6 0
                   3 3 0 016 0z"
              />
            </svg>

            Configure Channel

          </button>

        </div>

      </div>

      <!-- MODAL OVERLAY -->
      <transition name="fade">

        <div
          v-if="showModal"

          class="channel-modal-overlay"

          @click.self="closeModal"
          @scroll.prevent
          @wheel.stop
        >

          <!-- MODAL WRAPPER -->
          <div
            class="channel-modal-center"
            @click.self="closeModal"
          >

            <div
              class="bg-white
                     dark:bg-gray-900
                     w-full
                     max-w-2xl
                     max-h-[70vh]
                     rounded-2xl
                     shadow-2xl
                     flex
                     flex-col
                     overflow-hidden"

              @click.stop
            >

              <!-- MODAL HEADER -->
              <div
                class="flex
                       justify-between
                       items-center
                       px-6
                       py-4
                       border-b
                       border-gray-100
                       dark:border-gray-800
                       flex-shrink-0"
              >

                <div
                  class="flex
                         items-center
                         gap-3"
                >

                  <div
                    class="w-8
                           h-8
                           rounded-lg
                           bg-blue-50
                           dark:bg-blue-900/30
                           flex
                           items-center
                           justify-center"
                  >

                    <svg
                      class="w-4 h-4
                             text-blue-600
                             dark:text-blue-400"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8.111 16.404a5.5 5.5 0
                           017.778 0M12 20h.01
                           m-7.08-7.071c3.904-3.905
                           10.236-3.905 14.141 0
                           M1.394 9.393c5.857-5.857
                           15.355-5.857 21.213 0"
                      />
                    </svg>

                  </div>

                  <div>

                    <h2
                      class="text-base
                             font-semibold
                             text-gray-900
                             dark:text-white
                             leading-tight"
                    >
                      {{ selectedLayout?.layout_name }}
                    </h2>

                    <p
                      class="text-xs
                             text-gray-400
                             dark:text-gray-500"
                    >
                      Channel configuration
                    </p>

                  </div>

                </div>

                <button
                  @click="closeModal"

                  class="w-8
                         h-8
                         rounded-lg
                         flex
                         items-center
                         justify-center
                         text-gray-400
                         hover:text-red-500
                         hover:bg-red-50
                         dark:hover:bg-red-900/20
                         transition-colors"
                >
                  ✕
                </button>

              </div>

              <!-- MODAL SEARCH -->
              <div
                class="px-6
                       py-3
                       border-b
                       border-gray-100
                       dark:border-gray-800
                       flex-shrink-0"
              >

                <div class="relative">

                  <svg
                    class="absolute
                           left-3
                           top-1/2
                           -translate-y-1/2
                           w-4
                           h-4
                           text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                  >
                    <circle cx="11" cy="11" r="8" />
                    <path
                      stroke-linecap="round"
                      d="M21 21l-4.35-4.35"
                    />
                  </svg>

                  <input
                    v-model="search"

                    placeholder="Search channel..."

                    class="w-full
                           pl-9
                           pr-4
                           py-2
                           text-sm
                           border
                           border-gray-200
                           dark:border-gray-700
                           bg-gray-50
                           dark:bg-gray-800
                           dark:text-white
                           rounded-xl
                           outline-none
                           focus:ring-2
                           focus:ring-blue-500
                           focus:border-transparent
                           transition"
                  />

                </div>

              </div>

              <!-- MODAL BODY -->
              <div
                class="flex-1
                       overflow-y-auto
                       min-h-0"
              >

                <!-- LOADING: skeleton rows -->
                <div
                  v-if="loading"
                  class="px-6 py-4 space-y-3"
                >

                  <!-- Skeleton header -->
                  <div
                    class="flex gap-4 pb-2
                           border-b
                           border-gray-100
                           dark:border-gray-800"
                  >
                    <div class="skeleton-th w-2/5" />
                    <div class="skeleton-th w-1/4" />
                    <div class="skeleton-th w-1/6" />
                  </div>

                  <!-- Skeleton rows -->
                  <div
                    v-for="n in 5"
                    :key="n"
                    class="flex items-center gap-4 py-1"
                    :style="{ animationDelay: `${(n - 1) * 60}ms` }"
                  >

                    <div class="flex items-center gap-2 w-2/5">
                      <div class="skeleton-dot" />
                      <div class="skeleton-cell-long" />
                    </div>

                    <div class="w-1/4">
                      <div class="skeleton-tag" />
                    </div>

                    <div class="w-1/6">
                      <div class="skeleton-tag-blue" />
                    </div>

                  </div>

                </div>

                <!-- EMPTY -->
                <div
                  v-else-if="
                    filteredChannels.length === 0
                  "

                  class="flex
                         flex-col
                         items-center
                         justify-center
                         py-16
                         text-gray-400"
                >

                  <svg
                    class="w-10 h-10
                           mb-3
                           opacity-40"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      d="M9.172 16.172a4 4 0
                         015.656 0M9 10h.01M15
                         10h.01M21 12a9 9 0
                         11-18 0 9 9 0 0118 0z"
                    />
                  </svg>

                  <p class="text-sm">
                    No channels found
                  </p>

                </div>

                <!-- TABLE -->
                <table
                  v-else
                  class="w-full text-sm"
                >

                  <thead
                    class="bg-gray-50
                           dark:bg-gray-800/60
                           sticky
                           top-0
                           z-10"
                  >

                    <tr>

                      <th
                        class="px-6
                               py-3
                               text-left
                               text-xs
                               font-semibold
                               text-gray-500
                               dark:text-gray-400
                               uppercase
                               tracking-wider"
                      >
                        Channel Name
                      </th>

                      <th
                        class="px-6
                               py-3
                               text-left
                               text-xs
                               font-semibold
                               text-gray-500
                               dark:text-gray-400
                               uppercase
                               tracking-wider"
                      >
                        Host
                      </th>

                      <th
                        class="px-6
                               py-3
                               text-left
                               text-xs
                               font-semibold
                               text-gray-500
                               dark:text-gray-400
                               uppercase
                               tracking-wider"
                      >
                        Port
                      </th>

                    </tr>

                  </thead>

                  <tbody
                    class="divide-y
                           divide-gray-100
                           dark:divide-gray-800"
                  >

                    <tr
                      v-for="(c, index)
                        in filteredChannels"

                      :key="index"

                      class="hover:bg-blue-50/50
                             dark:hover:bg-blue-900/10
                             transition-colors"
                    >

                      <!-- CHANNEL NAME -->
                      <td
                        class="px-6
                               py-3.5
                               font-medium
                               text-gray-900
                               dark:text-white"
                      >

                        <div
                          class="flex
                                 items-center
                                 gap-2.5"
                        >

                          <span
                            class="w-2
                                   h-2
                                   rounded-full
                                   bg-blue-500
                                   flex-shrink-0"
                          />

                          {{ c.full_name }}

                        </div>

                      </td>

                      <!-- HOST -->
                      <td class="px-6 py-3.5">

                        <span
                          class="font-mono
                                 text-xs
                                 bg-gray-100
                                 dark:bg-gray-800
                                 text-gray-700
                                 dark:text-gray-300
                                 px-2.5
                                 py-1
                                 rounded-lg"
                        >
                          {{ c.host }}
                        </span>

                      </td>

                      <!-- PORT -->
                      <td class="px-6 py-3.5">

                        <span
                          class="font-mono
                                 text-xs
                                 bg-blue-50
                                 dark:bg-blue-900/20
                                 text-blue-700
                                 dark:text-blue-400
                                 border
                                 border-blue-100
                                 dark:border-blue-800
                                 px-2.5
                                 py-1
                                 rounded-lg"
                        >
                          :{{ c.port }}
                        </span>

                      </td>

                    </tr>

                  </tbody>

                </table>

              </div>

              <!-- MODAL FOOTER -->
              <div
                class="px-6
                       py-3
                       border-t
                       border-gray-100
                       dark:border-gray-800
                       flex
                       items-center
                       justify-between
                       flex-shrink-0"
              >

                <span
                  class="text-xs
                         text-gray-400
                         dark:text-gray-500"
                >
                  {{ filteredChannels.length }}
                  channel(s) found
                </span>

                <button
                  @click="closeModal"

                  class="text-sm
                         text-gray-500
                         dark:text-gray-400
                         hover:text-gray-700
                         dark:hover:text-gray-200
                         px-4
                         py-1.5
                         rounded-lg
                         hover:bg-gray-100
                         dark:hover:bg-gray-800
                         transition-colors"
                >
                  Close
                </button>

              </div>

            </div>

          </div>

        </div>

      </transition>

    </div>

  </div>

</template>

<style scoped>

/* ── Modal Overlay: fixed, no scroll ── */
.channel-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 50;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
  overflow: hidden;
}

/* ── Center the modal box ── */
.channel-modal-center {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  padding: 24px 16px;
  box-sizing: border-box;
}

.fade-enter-active,
.fade-leave-active {
  transition: all 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: scale(0.97);
}

/* ── Card appear animation ── */
.card-appear {
  animation: cardFadeIn 0.35s ease both;
}

@keyframes cardFadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* ── Shimmer keyframe ── */
@keyframes shimmer {
  0% {
    background-position: -400px 0;
  }
  100% {
    background-position: 400px 0;
  }
}

/* ── Base shimmer mixin ── */
.skeleton-badge,
.skeleton-icon,
.skeleton-id-badge,
.skeleton-title,
.skeleton-subtitle,
.skeleton-button,
.skeleton-th,
.skeleton-dot,
.skeleton-cell-long,
.skeleton-tag,
.skeleton-tag-blue {
  background: linear-gradient(
    90deg,
    #e5e7eb 25%,
    #f3f4f6 50%,
    #e5e7eb 75%
  );
  background-size: 800px 100%;
  animation: shimmer 1.4s infinite linear;
  border-radius: 8px;
  @apply dark:!bg-none dark:!bg-gray-700;
}

/* ── Skeleton card wrapper ── */
.skeleton-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 1rem;
  padding: 1.25rem;
  box-shadow: 0 1px 3px rgba(0,0,0,.06);
  animation: cardFadeIn 0.3s ease both;
  @apply dark:!bg-gray-800 dark:!border-gray-700;
}

/* ── Specific skeleton sizes ── */
.skeleton-badge {
  display: inline-block;
  width: 90px;
  height: 36px;
  border-radius: 12px;
}

.skeleton-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  flex-shrink: 0;
}

.skeleton-id-badge {
  width: 64px;
  height: 24px;
  border-radius: 8px;
}

.skeleton-title {
  width: 60%;
  height: 18px;
  border-radius: 6px;
}

.skeleton-subtitle {
  width: 40%;
  height: 13px;
  border-radius: 6px;
}

.skeleton-button {
  width: 100%;
  height: 40px;
  border-radius: 12px;
}

/* Modal skeleton */
.skeleton-th {
  height: 12px;
  border-radius: 4px;
}

.skeleton-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  flex-shrink: 0;
}

.skeleton-cell-long {
  height: 14px;
  width: 100%;
  border-radius: 5px;
}

.skeleton-tag {
  height: 24px;
  width: 100px;
  border-radius: 8px;
}

.skeleton-tag-blue {
  height: 24px;
  width: 60px;
  border-radius: 8px;
}
</style>
