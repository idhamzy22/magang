<script setup lang="ts">
import { onMounted, ref } from 'vue'
import EmailFormModal from './components/EmailFormModal.vue'
import { getEmailList } from '#/api/mpdi-email'

defineOptions({
  name: 'EmailListPage',
})

/* ================= STATE ================= */

const showModal = ref(false)

const mode =
  ref<'add' | 'edit'>('add')

const selectedData =
  ref<any>(null)

const selected =
  ref<number[]>([])

const emails =
  ref<any[]>([])

const loading =
  ref(false)

/* ================= LOAD API ================= */

async function loadEmails(
  showLoading = false,
) {

  try {

    if (showLoading) {

      loading.value = true
    }

    const data =
      await getEmailList()

    emails.value =
      Array.isArray(data)
        ? data
        : []

  } catch (err) {

    console.error(
      'Failed load email list:',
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

  loadEmails(true)

  /*
  |--------------------------------------------------------------------------
  | AUTO REFRESH
  |--------------------------------------------------------------------------
  */

  setInterval(() => {

    loadEmails()

  }, 10000)
})

/* ================= ACTION ================= */

function toggleSelect(id: number) {

  if (selected.value.includes(id)) {

    selected.value =
      selected.value.filter(
        i => i !== id,
      )

  } else {

    selected.value.push(id)
  }
}

/* ================= ADD ================= */

function handleAdd() {

  mode.value = 'add'

  selectedData.value = null

  showModal.value = true
}

/* ================= EDIT ================= */

function handleEdit() {

  if (selected.value.length !== 1) {

    alert(
      'Please select exactly one row to edit',
    )

    return
  }

  const data =
    emails.value.find(
      e => Number(e.id) === selected.value[0],
    )

  selectedData.value = data

  mode.value = 'edit'

  showModal.value = true
}

/* ================= DELETE ================= */

async function handleDelete() {

  if (selected.value.length === 0) {

    alert(
      'Please select at least one row to delete',
    )

    return
  }

  const confirmDelete = confirm(
    `Are you sure you want to delete ${selected.value.length} email(s)?`,
  )

  if (!confirmDelete) return

  try {

    const res = await fetch(
      'http://localhost/mpdi_new/api/email_delete.php',
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'x-api-key': 'your-api-key-here',
        },
        body: JSON.stringify({
          ids: selected.value,
        }),
      },
    )

    const result = await res.json()

    if (result.status === 'success') {

      alert('Email(s) deleted successfully')

      selected.value = []

      await loadEmails(true)

    } else {

      alert(
        'Delete failed: ' + (result.message ?? 'Unknown error'),
      )
    }

  } catch (err) {

    console.error('Delete error:', err)

    alert('Delete failed: network error')
  }
}

/* ================= SAVE ================= */

async function handleSave(data: any) {

  try {

    const isEdit =
      mode.value === 'edit'

    const url = isEdit
      ? 'http://localhost/mpdi_new/api/email_update.php'
      : 'http://localhost/mpdi_new/api/email_add.php'

    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'x-api-key': 'your-api-key-here',
      },
      body: JSON.stringify(data),
    })

    const result = await res.json()

    if (result.status === 'success') {

      alert(
        isEdit
          ? 'Email updated successfully'
          : 'Email added successfully',
      )

      selected.value = []

      showModal.value = false

      await loadEmails(true)

    } else {

      alert(
        'Save failed: ' + (result.message ?? 'Unknown error'),
      )
    }

  } catch (err) {

    console.error('Save error:', err)

    alert('Save failed: network error')
  }
}
</script>

<template>
  <div class="email-page-content">

    <!-- TITLE -->
    <h1
      class="
        text-2xl
        font-bold
        text-gray-800
        dark:text-white
      "
    >
      Email List
    </h1>

    <!-- BUTTON -->
    <div class="email-btn-group">

      <!-- ADD -->
      <button
        @click="handleAdd"
        class="
          bg-blue-600
          text-white
          px-4
          py-2
          rounded-lg
          hover:bg-blue-500
          transition
        "
      >
        Add Email
      </button>

      <!-- EDIT -->
      <button
        @click="handleEdit"
        class="
          bg-gray-200
          dark:bg-gray-700
          text-gray-800
          dark:text-white
          px-4
          py-2
          rounded-lg
          hover:bg-gray-300
          dark:hover:bg-gray-600
          transition
        "
      >
        Edit Email
      </button>

      <!-- DELETE -->
      <button
        @click="handleDelete"
        class="
          bg-red-600
          text-white
          px-4
          py-2
          rounded-lg
          hover:bg-red-500
          transition
        "
      >
        Delete Email
      </button>

    </div>

    <!-- TABLE -->
    <div class="email-table-scroll">
      <div
        class="
          rounded-xl
          shadow
          border
          border-gray-200
          dark:border-gray-700
          overflow-hidden
          email-table-card
        "
      >

        <table
          class="
            w-full
            text-sm
            border-collapse
          "
        >

          <!-- HEADER -->
          <thead
            class="
              bg-gray-100
              dark:bg-gray-700
              text-gray-700
              dark:text-gray-200
            "
          >
            <tr
              class="
                border-b
                border-gray-300
                dark:border-gray-600
              "
            >
              <th class="p-4 text-left w-16">
                #
              </th>

              <th class="p-4 text-left">
                Email Name
              </th>

              <th class="p-4 text-left">
                Email Address
              </th>

              <th class="p-4 text-left">
                Device / Group
              </th>
            </tr>
          </thead>

          <!-- BODY -->
          <tbody>

            <!-- LOADING -->
            <tr v-if="loading">
              <td
                colspan="4"
                class="
                  text-center
                  p-6
                  text-gray-400
                "
              >
                Loading email data...
              </td>
            </tr>

            <!-- DATA -->
            <tr
              v-for="(item, index) in emails"
              :key="item.id"
              class="
                border-b
                border-gray-200
                dark:border-gray-700

                bg-white
                dark:bg-gray-800

                text-gray-800
                dark:text-gray-200

                hover:bg-gray-50
                dark:hover:bg-gray-700

                transition
              "
            >

              <!-- CHECKBOX -->
              <td class="p-4">

                <div
                  class="
                    flex
                    items-center
                    gap-3
                  "
                >

                  <input
                    type="checkbox"
                    class="
                      w-4
                      h-4
                      accent-blue-600
                      cursor-pointer
                    "
                    :checked="
                      selected.includes(
                        Number(item.id),
                      )
                    "
                    @change="
                      toggleSelect(
                        Number(item.id),
                      )
                    "
                  />

                  <span>
                    {{ index + 1 }}
                  </span>

                </div>

              </td>

              <!-- NAME -->
              <td class="p-4 font-medium">
                {{ item.name }}
              </td>

              <!-- EMAIL -->
              <td
                class="
                  p-4
                  text-gray-600
                  dark:text-gray-300
                "
              >
                {{ item.email }}
              </td>

              <!-- DEVICE -->
              <td class="p-4">

                <span class="device-badge">
                  {{ item.device_name }}
                </span>

              </td>

            </tr>

            <!-- EMPTY -->
            <tr
              v-if="
                !loading &&
                emails.length === 0
              "
            >
              <td
                colspan="4"
                class="
                  text-center
                  p-6
                  text-gray-400
                "
              >
                No email data available
              </td>
            </tr>

          </tbody>

        </table>

      </div>
    </div>

    <!-- MODAL -->
    <EmailFormModal
      :open="showModal"
      :mode="mode"
      :data="selectedData"
      @close="showModal = false"
      @save="handleSave"
    />

  </div>
</template>

<style scoped>

/* ── Page Content ── */
.email-page-content {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* ── Button Group ── */
.email-btn-group {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

/* ── Device Badge ── */
.device-badge {
  display: inline-block;
  padding: 2px 10px;
  border-radius: 6px;
  background-color: #dbeafe;
  color: #1d4ed8;
  font-size: 12px;

  /* FIX: jangan wrap teks */
  white-space: nowrap;
  word-break: keep-all;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 160px;
}

/* dark mode */
@media (prefers-color-scheme: dark) {
  .device-badge {
    background-color: #1e3a5f;
    color: #93c5fd;
  }
}

/* ── Table ── */
.email-table-scroll {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.email-table-card {
  min-width: 520px;
}

/* ── Responsive ── */
@media (max-width: 640px) {

  .email-page-content {
    padding: 16px;
    gap: 14px;
  }

  .email-btn-group {
    gap: 6px;
  }

  .email-btn-group button {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 8px;
  }
}

@media (max-width: 400px) {

  .email-page-content {
    padding: 12px;
    gap: 12px;
  }

  .email-btn-group button {
    padding: 5px 10px;
    font-size: 11px;
  }
}

</style>
