<script setup lang="ts">
import {
  computed,
  onMounted,
  ref,
} from 'vue'

import {
  getEmailLog,
} from '#/api/mpdi-email'

defineOptions({
  name: 'EmailLogPage',
})

/* ================= STATE ================= */

const loading =
  ref(true)

const logs =
  ref<any[]>([])

/* ================= LOAD LOGS ================= */

async function loadLogs(
  showLoading = false,
) {

  try {

    if (showLoading) {

      loading.value = true
    }

    const data =
      await getEmailLog()

    logs.value =
      Array.isArray(data)
        ? data
        : []

  } catch (err) {

    console.error(
      'Failed load email logs:',
      err,
    )

  } finally {

    if (showLoading) {

      loading.value = false
    }
  }
}

/* ================= MOUNT ================= */

onMounted(() => {

  loadLogs(true)

  /*
  |--------------------------------------------------------------------------
  | AUTO REFRESH
  |--------------------------------------------------------------------------
  */

  setInterval(() => {

    loadLogs()

  }, 10000)
})

/* ================= ACTION ================= */

async function handleSendEmail() {

  alert(
    'Manual trigger belum dibuat di backend PHP',
  )
}

/* ================= STATUS COLOR ================= */

function getStatusColor(
  subject: string,
) {

  if (
    subject
      ?.toLowerCase()
      .includes('report')
  ) {

    return 'text-green-400'
  }

  return 'text-red-400'
}

/* ================= SUMMARY ================= */

const totalLogs =
  computed(() => logs.value.length)

const totalSent =
  computed(() =>
    logs.value.filter(
      l =>
        l.subject
          ?.toLowerCase()
          .includes('report'),
    ).length,
  )

const totalFailed =
  computed(() =>
    logs.value.filter(
      l =>
        !l.subject
          ?.toLowerCase()
          .includes('report'),
    ).length,
  )
</script>

<template>
  <div class="log-page-content">

    <!-- HEADER -->
    <div>

      <h1
        class="
          text-2xl
          font-bold
          text-gray-800
          dark:text-white
        "
      >
        Email Alert System
      </h1>

      <p
        class="
          text-sm
          text-gray-500
          dark:text-gray-400
        "
      >
        Trigger and monitor email alerts for MPDI devices
      </p>

    </div>

    <!-- ACTION CARD -->
    <div
      class="
        bg-white
        dark:bg-gray-800

        p-6
        rounded-xl
        shadow

        log-action-card
      "
    >

      <div>

        <h2
          class="
            font-semibold
            text-gray-700
            dark:text-white
          "
        >
          Send Manual Alert
        </h2>

        <p
          class="
            text-sm
            text-gray-500
          "
        >
          Click the button to send an email alert to all devices
        </p>

      </div>

      <button
        @click="handleSendEmail"
        :disabled="loading"
        class="
          bg-blue-600
          text-white

          px-5
          py-2

          rounded-lg

          hover:bg-blue-500

          transition

          flex
          items-center
          gap-2

          disabled:opacity-50
        "
      >

        <span v-if="loading">
          Loading...
        </span>

        <span v-else>
          Send Email Alert
        </span>

      </button>

    </div>

    <!-- STATUS -->
    <div
      class="
        grid
        grid-cols-2
        md:grid-cols-4
        gap-4
      "
    >

      <!-- TOTAL SENT -->
      <div
        class="
          bg-white
          dark:bg-gray-800

          p-4
          rounded-lg
          shadow
        "
      >

        <p class="text-sm text-gray-500">
          Total Sent
        </p>

        <p
          class="
            text-xl
            font-bold
            text-green-400
          "
        >
          {{ totalSent }}
        </p>

      </div>

      <!-- FAILED -->
      <div
        class="
          bg-white
          dark:bg-gray-800

          p-4
          rounded-lg
          shadow
        "
      >

        <p class="text-sm text-gray-500">
          Failed
        </p>

        <p
          class="
            text-xl
            font-bold
            text-red-400
          "
        >
          {{ totalFailed }}
        </p>

      </div>

      <!-- TOTAL LOG -->
      <div
        class="
          bg-white
          dark:bg-gray-800

          p-4
          rounded-lg
          shadow
        "
      >

        <p class="text-sm text-gray-500">
          Total Logs
        </p>

        <!-- FIX: was text-white (invisible on light mode) -->
        <p
          class="
            text-xl
            font-bold
            text-gray-800
            dark:text-white
          "
        >
          {{ totalLogs }}
        </p>

      </div>

      <!-- STATUS -->
      <div
        class="
          bg-white
          dark:bg-gray-800

          p-4
          rounded-lg
          shadow
        "
      >

        <p class="text-sm text-gray-500">
          System Status
        </p>

        <p
          class="
            text-xl
            font-bold
            text-blue-400
          "
        >
          Online
        </p>

      </div>

    </div>

    <!-- TABLE -->
    <div class="log-table-scroll">
    <div
      class="
        bg-white
        dark:bg-gray-800

        rounded-xl
        shadow

        overflow-hidden
        log-table-card
      "
    >

      <!-- HEADER -->
      <div
        class="
          p-4

          border-b
          border-gray-200
          dark:border-gray-700
        "
      >

        <h2
          class="
            font-semibold
            text-gray-700
            dark:text-white
          "
        >
          Email Activity Log
        </h2>

      </div>

      <!-- TABLE -->
      <table class="w-full text-sm">

        <!-- HEAD -->
        <thead
          class="
            bg-gray-100
            dark:bg-gray-700

            text-left
          "
        >

          <tr>

            <th class="p-3">
              #
            </th>

            <th class="p-3">
              Status
            </th>

            <th class="p-3">
              Subject
            </th>

            <th class="p-3">
              Email
            </th>

            <th class="p-3">
              Message
            </th>

            <th class="p-3">
              Time
            </th>

          </tr>

        </thead>

        <!-- BODY -->
        <tbody>

          <!-- LOADING -->
          <tr v-if="loading">

            <td
              colspan="6"
              class="
                text-center
                p-6
                text-gray-400
              "
            >
              Loading email logs...
            </td>

          </tr>

          <!-- DATA -->
          <tr
            v-for="(item, index) in logs"
            :key="item.id"
            class="
              border-t
              dark:border-gray-700

              hover:bg-gray-50
              dark:hover:bg-gray-700

              transition
            "
          >

            <!-- NUMBER -->
            <td class="p-3">
              {{ index + 1 }}
            </td>

            <!-- STATUS -->
            <td
              class="
                p-3
                font-semibold
              "
            >

              <span
                :class="
                  getStatusColor(
                    item.subject,
                  )
                "
              >
                SUCCESS
              </span>

            </td>

            <!-- SUBJECT -->
            <td class="p-3">
              {{ item.subject }}
            </td>

            <!-- EMAIL -->
            <td class="p-3">
              {{ item.email }}
            </td>

            <!-- MESSAGE -->
            <td
              class="
                p-3

                whitespace-pre-line
              "
            >
              {{ item.message }}
            </td>

            <!-- TIME -->
            <td
              class="
                p-3
                text-gray-500
              "
            >
              {{ item.date }}
            </td>

          </tr>

          <!-- EMPTY -->
          <tr
            v-if="
              !loading &&
              logs.length === 0
            "
          >

            <td
              colspan="6"
              class="
                text-center
                p-6
                text-gray-400
              "
            >
              No logs available
            </td>

          </tr>

        </tbody>

      </table>

    </div>
    </div>

  </div>
</template>

<style scoped>

/* ── Page Content ── */
.log-page-content {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* ── Action Card ── */
.log-action-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

/* ── Table ── */
.log-table-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.log-table-card {
  min-width: 700px;
}

/* ── Responsive ── */
@media (max-width: 640px) {

  .log-page-content {
    padding: 16px;
    gap: 16px;
  }

  .log-action-card {
    flex-direction: column;
    align-items: flex-start;
  }

  .log-action-card button {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 400px) {

  .log-page-content {
    padding: 12px;
    gap: 12px;
  }

  .log-action-card {
    padding: 16px;
  }
}

</style>
