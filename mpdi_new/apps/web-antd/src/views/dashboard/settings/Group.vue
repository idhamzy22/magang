<script setup lang="ts">
import {
  ref,
  computed,
  watch,
  onMounted,
  onUnmounted,
} from 'vue'

import {
  getGroups,
  updateGroup,
  getGroupChannels,
} from '../../../api/group'

defineOptions({
  name: 'SettingGroup',
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const groups = ref<any[]>([])

const loadingGroups = ref(false)

const selectedGroupId =
  ref<number | null>(null)

const channels = ref<any[]>([])

const loadingChannels = ref(false)

const showModal = ref(false)

const selectedGroup =
  ref<any>(null)

const showEditModal =
  ref(false)

const editForm = ref({
  group_id: 0,
  group_name: '',
  low_limit: 0,
  high_limit: 0,
})

const search = ref('')

/*
|--------------------------------------------------------------------------
| LOCK SCROLL WHEN MODAL OPEN
|--------------------------------------------------------------------------
*/

watch(
  [showModal, showEditModal],
  ([ch, ed]) => {
    if (ch || ed) {
      document.body.style.overflow = 'hidden'
    } else {
      document.body.style.overflow = ''
    }
  }
)

/*
|--------------------------------------------------------------------------
| LOAD GROUPS
|--------------------------------------------------------------------------
*/

async function loadGroups() {

  try {

    loadingGroups.value = true

    groups.value =
      await getGroups()

  } catch (error) {

    console.error(
      'Failed load groups:',
      error
    )

  } finally {

    loadingGroups.value = false
  }
}

/*
|--------------------------------------------------------------------------
| FILTER CHANNEL
|--------------------------------------------------------------------------
*/

const filteredChannels =
  computed(() => {

    if (!search.value) {

      return channels.value
    }

    return channels.value.filter(
      c =>
        c.name
          .toLowerCase()
          .includes(
            search.value
              .toLowerCase()
          )
    )
  })

/*
|--------------------------------------------------------------------------
| OPEN CHANNEL MODAL
|--------------------------------------------------------------------------
*/

async function openChannel(
  group: any
) {

  selectedGroup.value = group

  showModal.value = true

  loadingChannels.value = true

  channels.value = []

  search.value = ''

  try {

    channels.value =
      await getGroupChannels(
        group.group_id
      )

  } catch (error) {

    console.error(error)

  } finally {

    loadingChannels.value = false
  }
}

/*
|--------------------------------------------------------------------------
| OPEN EDIT
|--------------------------------------------------------------------------
*/

function openEdit(group: any) {

  editForm.value = {
    group_id: group.group_id,
    group_name: group.group_name,
    low_limit: group.low_limit,
    high_limit: group.high_limit,
  }

  showEditModal.value = true
}

/*
|--------------------------------------------------------------------------
| HANDLE EDIT BUTTON
|--------------------------------------------------------------------------
*/

function handleEditGroup() {

  if (!selectedGroupId.value) {

    alert('Please select a group first')

    return
  }

  const group =
    groups.value.find(
      g =>
        g.group_id ===
        selectedGroupId.value
    )

  if (group) {

    openEdit(group)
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
| SAVE GROUP
|--------------------------------------------------------------------------
*/

async function saveGroup() {

  try {

    await updateGroup({
      group_id:
        editForm.value.group_id,
      low_limit:
        editForm.value.low_limit,
      high_limit:
        editForm.value.high_limit,
    })

    await loadGroups()

    showEditModal.value = false

    alert('Group updated successfully')

  } catch (error) {

    console.error(error)

    alert('Failed to update group')
  }
}

/*
|--------------------------------------------------------------------------
| ESC KEY
|--------------------------------------------------------------------------
*/

function handleKey(
  e: KeyboardEvent
) {

  if (
    e.key === 'Escape' &&
    showModal.value
  ) {

    closeModal()
  }

  if (
    e.key === 'Escape' &&
    showEditModal.value
  ) {

    showEditModal.value = false
  }
}

/*
|--------------------------------------------------------------------------
| MOUNT / UNMOUNT
|--------------------------------------------------------------------------
*/

onMounted(() => {

  loadGroups()

  window.addEventListener(
    'keydown',
    handleKey
  )
})

onUnmounted(() => {

  window.removeEventListener(
    'keydown',
    handleKey
  )
})
</script>

<template>
  
  <div class="page-root-wrapper">

<div class="grp-page-content">

    <!-- HEADER -->
    <div
      class="grp-header"
    >

      <div>

        <h1
          class="text-2xl
                 font-bold
                 text-gray-900
                 dark:text-white
                 tracking-tight"
        >
          Group Setting
        </h1>

        <p
          class="text-sm
                 text-gray-500
                 dark:text-gray-400
                 mt-1"
        >
          Manage group limits
          and channel configuration
        </p>

      </div>

      <button
        v-if="groups.length"
        @click="handleEditGroup"
        class="flex
               items-center
               gap-2
               bg-blue-600
               hover:bg-blue-500
               active:bg-blue-700
               text-white
               text-sm
               font-medium
               px-4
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
            d="M11 5H6a2 2 0 00-2
               2v11a2 2 0 002 2h11a2
               2 0 002-2v-5m-1.414-9.414a2
               2 0 112.828 2.828L11.828
               15H9v-2.828l8.586-8.586z"
          />
        </svg>

        Edit Group

      </button>

    </div>

    <!-- DIVIDER -->
    <hr
      class="border-gray-100
             dark:border-gray-800"
    />

    <!-- TABLE CARD -->
    <div class="grp-table-scroll">
    <div
      class="bg-white
             dark:bg-gray-900
             border
             border-gray-200
             dark:border-gray-700
             rounded-2xl
             shadow-sm
             overflow-hidden
             grp-table-card"
    >

      <!-- LOADING STATE -->
      <div v-if="loadingGroups" class="grp-loading-container">
        <div class="grp-spinner-wrapper">
          <div class="grp-spinner"></div>
          <p class="grp-loading-text">Loading groups...</p>
        </div>
        <div class="grp-skeleton-table">
          <div class="grp-skeleton-header">
            <div class="grp-skeleton-cell" style="width: 8%"></div>
            <div class="grp-skeleton-cell" style="width: 30%"></div>
            <div class="grp-skeleton-cell" style="width: 20%"></div>
            <div class="grp-skeleton-cell" style="width: 20%"></div>
            <div class="grp-skeleton-cell" style="width: 22%"></div>
          </div>
          <div v-for="n in 5" :key="n" class="grp-skeleton-row">
            <div class="grp-skeleton-cell" style="width: 8%"></div>
            <div class="grp-skeleton-cell" style="width: 30%"></div>
            <div class="grp-skeleton-cell" style="width: 20%"></div>
            <div class="grp-skeleton-cell" style="width: 20%"></div>
            <div class="grp-skeleton-cell" style="width: 22%"></div>
          </div>
        </div>
      </div>

      <table
        v-else
        class="w-full text-sm"
      >

        <!-- THEAD -->
        <thead
          class="bg-gray-50
                 dark:bg-gray-800/60"
        >

          <tr>

            <th
              class="px-4
                     py-3
                     text-left
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider
                     w-10"
            >
              #
            </th>

            <th
              class="px-4
                     py-3
                     text-left
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider"
            >
              Group Name
            </th>

            <th
              class="px-4
                     py-3
                     text-left
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider"
            >
              Low Limit
            </th>

            <th
              class="px-4
                     py-3
                     text-left
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider"
            >
              Hi Limit
            </th>

            <th
              class="px-4
                     py-3
                     text-right
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider"
            >
              Action
            </th>

          </tr>

        </thead>

        <!-- TBODY -->
        <tbody
          class="divide-y
                 divide-gray-100
                 dark:divide-gray-800"
        >

          <tr
            v-for="g in groups"
            :key="g.group_id"

            class="hover:bg-gray-50
                   dark:hover:bg-gray-800/40
                   transition-colors"

            :class="
              selectedGroupId ===
              g.group_id
                ? 'bg-blue-50/50 dark:bg-blue-900/10'
                : ''
            "
          >

            <!-- CHECKBOX -->
            <td class="px-4 py-3.5">

              <input
                type="checkbox"
                :checked="
                  selectedGroupId ===
                  g.group_id
                "
                @change="
                  selectedGroupId ===
                  g.group_id
                    ? selectedGroupId = null
                    : selectedGroupId = g.group_id
                "
                class="w-4
                       h-4
                       rounded
                       accent-blue-600
                       cursor-pointer"
              />

            </td>

            <!-- NAME -->
            <td
              class="px-4
                     py-3.5
                     font-semibold
                     text-gray-900
                     dark:text-white"
            >
              {{ g.group_name }}
            </td>

            <!-- LOW LIMIT -->
            <td class="px-4 py-3.5">

              <span
                class="font-mono
                       text-xs
                       bg-amber-50
                       dark:bg-amber-900/20
                       text-amber-700
                       dark:text-amber-400
                       border
                       border-amber-100
                       dark:border-amber-800
                       px-2.5
                       py-1
                       rounded-lg"
              >
                {{ g.low_limit }}
              </span>

            </td>

            <!-- HIGH LIMIT -->
            <td class="px-4 py-3.5">

              <span
                class="font-mono
                       text-xs
                       bg-green-50
                       dark:bg-green-900/20
                       text-green-700
                       dark:text-green-400
                       border
                       border-green-100
                       dark:border-green-800
                       px-2.5
                       py-1
                       rounded-lg"
              >
                {{ g.high_limit }}
              </span>

            </td>

            <!-- ACTION -->
            <td
              class="px-4
                     py-3.5
                     text-right"
            >

              <button
                @click="openChannel(g)"
                class="text-xs
                       font-medium
                       text-blue-600
                       dark:text-blue-400
                       hover:text-blue-500
                       bg-blue-50
                       dark:bg-blue-900/20
                       border
                       border-blue-100
                       dark:border-blue-800
                       px-3
                       py-1.5
                       rounded-lg
                       transition-colors"
              >
                Channel
              </button>

            </td>

          </tr>

        </tbody>

      </table>

    </div>
    </div>

    <!-- CHANNEL MODAL -->
    <transition name="fade">

      <div
        v-if="showModal"
        class="grp-modal-overlay"
        @click.self="closeModal"
        @scroll.prevent
        @wheel.stop
      >

        <div
          class="grp-modal-center"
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

            <!-- HEADER -->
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
                    {{ selectedGroup?.group_name }}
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

            <!-- SEARCH -->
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

            <!-- BODY -->
            <div
              class="flex-1
                     overflow-y-auto
                     min-h-0"
            >

              <!-- LOADING -->
              <div
                v-if="loadingChannels"
                class="flex
                       items-center
                       justify-center
                       py-16
                       text-gray-400"
              >

                <svg
                  class="w-5 h-5
                         animate-spin
                         mr-2"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <circle
                    class="opacity-25"
                    cx="12" cy="12" r="10"
                    stroke="currentColor"
                    stroke-width="4"
                  />
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0
                       018-8V0C5.373 0 0
                       5.373 0 12h4z"
                  />
                </svg>

                <span class="text-sm">
                  Loading channels...
                </span>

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
                      Channel Number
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

                    <!-- NAME -->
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
                        {{ c.name }}
                      </div>
                    </td>

                    <!-- NUMBER -->
                    <td class="px-6 py-3.5">
                      <span
                        class="text-xs
                               text-gray-500
                               dark:text-gray-400"
                      >
                        {{ c.number }}
                      </span>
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

            <!-- FOOTER -->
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

  <!-- EDIT MODAL -->
  <transition name="fade">

    <div
      v-if="showEditModal"
      class="grp-modal-overlay"
      @click.self="
        showEditModal = false
      "
      @scroll.prevent
      @wheel.stop
    >

    <div
      class="grp-modal-center"
      @click.self="
        showEditModal = false
      "
    >

      <div
        class="bg-white
               dark:bg-gray-900
               w-full
               max-w-md
               rounded-2xl
               shadow-2xl
               overflow-hidden"
        @click.stop
      >

        <!-- EDIT HEADER -->
        <div
          class="flex
                 items-center
                 justify-between
                 px-6
                 py-4
                 border-b
                 border-gray-100
                 dark:border-gray-800"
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
                  d="M11 5H6a2 2 0 00-2
                     2v11a2 2 0 002 2h11a2
                     2 0 002-2v-5m-1.414-9.414a2
                     2 0 112.828 2.828L11.828
                     15H9v-2.828l8.586-8.586z"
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
                Edit Group
              </h2>

              <p
                class="text-xs
                       text-gray-400
                       dark:text-gray-500"
              >
                {{ editForm.group_name }}
              </p>

            </div>

          </div>

          <button
            @click="
              showEditModal = false
            "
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

        <!-- EDIT FORM -->
        <div class="px-6 py-5 space-y-4">

          <!-- GROUP NAME (disabled) -->
          <div>

            <label
              class="block
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider
                     mb-1.5"
            >
              Group Name
            </label>

            <input
              v-model="editForm.group_name"
              disabled
              class="w-full
                     border
                     border-gray-200
                     dark:border-gray-700
                     rounded-xl
                     px-3
                     py-2.5
                     text-sm
                     bg-gray-50
                     dark:bg-gray-800
                     text-gray-400
                     dark:text-gray-500
                     cursor-not-allowed"
            />

          </div>

          <!-- LOW LIMIT -->
          <div>

            <label
              class="block
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider
                     mb-1.5"
            >
              Low Limit
            </label>

            <input
              v-model="editForm.low_limit"
              type="number"
              class="w-full
                     border
                     border-gray-200
                     dark:border-gray-700
                     rounded-xl
                     px-3
                     py-2.5
                     text-sm
                     bg-white
                     dark:bg-gray-800
                     text-gray-900
                     dark:text-white
                     outline-none
                     focus:ring-2
                     focus:ring-blue-500
                     focus:border-transparent
                     transition"
            />

          </div>

          <!-- HIGH LIMIT -->
          <div>

            <label
              class="block
                     text-xs
                     font-semibold
                     text-gray-500
                     dark:text-gray-400
                     uppercase
                     tracking-wider
                     mb-1.5"
            >
              High Limit
            </label>

            <input
              v-model="editForm.high_limit"
              type="number"
              class="w-full
                     border
                     border-gray-200
                     dark:border-gray-700
                     rounded-xl
                     px-3
                     py-2.5
                     text-sm
                     bg-white
                     dark:bg-gray-800
                     text-gray-900
                     dark:text-white
                     outline-none
                     focus:ring-2
                     focus:ring-blue-500
                     focus:border-transparent
                     transition"
            />

          </div>

        </div>

        <!-- EDIT FOOTER -->
        <div
          class="flex
                 justify-end
                 gap-2
                 px-6
                 py-4
                 border-t
                 border-gray-100
                 dark:border-gray-800"
        >

          <button
            @click="
              showEditModal = false
            "
            class="px-4
                   py-2
                   text-sm
                   font-medium
                   text-gray-600
                   dark:text-gray-300
                   bg-gray-100
                   dark:bg-gray-800
                   hover:bg-gray-200
                   dark:hover:bg-gray-700
                   rounded-xl
                   transition-colors"
          >
            Cancel
          </button>

          <button
            @click="saveGroup"
            class="px-4
                   py-2
                   text-sm
                   font-medium
                   bg-blue-600
                   hover:bg-blue-500
                   active:bg-blue-700
                   text-white
                   rounded-xl
                   transition-colors"
          >
            Save Changes
          </button>

        </div>

      </div>

    </div>

    </div>

  </transition>

  </div>


</template>

<style scoped>

/* ── Page Content ── */
.grp-page-content {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* ── Header ── */
.grp-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

/* ── Table ── */
.grp-table-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.grp-table-card {
  min-width: 560px;
}

/* ── Modal Overlay ── */
.grp-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 50;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
  overflow: hidden;
}

/* ── Modal Center ── */
.grp-modal-center {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  padding: 24px 16px;
  box-sizing: border-box;
}

/* ── Transitions ── */
.fade-enter-active,
.fade-leave-active {
  transition: all 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: scale(0.97);
}

/* ── Responsive ── */
@media (max-width: 640px) {

  .grp-page-content {
    padding: 16px;
    gap: 16px;
  }

  .grp-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .grp-header button {
    width: 100%;
    justify-content: center;
  }

  .grp-modal-center {
    padding: 16px 12px;
  }
}

@media (max-width: 400px) {

  .grp-page-content {
    padding: 12px;
    gap: 12px;
  }

  .grp-modal-center {
    padding: 8px;
  }
}

</style>

<style scoped>

/* ── Loading Animation ── */
.grp-loading-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
  padding: 32px 16px;
}

.grp-spinner-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.grp-spinner {
  width: 40px;
  height: 40px;
  border: 3px solid #e5e7eb;
  border-top-color: #3b82f6;
  border-radius: 50%;
  animation: grp-spin 0.8s linear infinite;
}

.dark .grp-spinner {
  border-color: #374151;
  border-top-color: #60a5fa;
}

@keyframes grp-spin {
  to { transform: rotate(360deg); }
}

.grp-loading-text {
  font-size: 14px;
  color: #6b7280;
  animation: grp-pulse 1.5s ease-in-out infinite;
}

.dark .grp-loading-text {
  color: #9ca3af;
}

@keyframes grp-pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}

.grp-skeleton-table {
  width: 100%;
}

.grp-skeleton-header {
  display: flex;
  gap: 16px;
  padding: 12px 16px;
  border-bottom: 1px solid #e5e7eb;
}

.dark .grp-skeleton-header {
  border-bottom-color: #374151;
}

.grp-skeleton-row {
  display: flex;
  gap: 16px;
  padding: 16px;
  border-bottom: 1px solid #f3f4f6;
}

.dark .grp-skeleton-row {
  border-bottom-color: #1f2937;
}

.grp-skeleton-cell {
  height: 16px;
  border-radius: 6px;
  background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
  background-size: 200% 100%;
  animation: grp-shimmer 1.5s ease-in-out infinite;
}

.dark .grp-skeleton-cell {
  background: linear-gradient(90deg, #1f2937 25%, #374151 50%, #1f2937 75%);
  background-size: 200% 100%;
}

@keyframes grp-shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

</style>
