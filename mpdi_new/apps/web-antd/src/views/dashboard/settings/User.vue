<script setup lang="ts">
import {
  ref,
  onMounted,
  onUnmounted,
} from 'vue'

import { message } from 'ant-design-vue'

import {
  getUsers,
  addUser,
  updateUser,
  deleteUserApi,
} from '#/api/user'

defineOptions({
  name: 'SettingUser',
})

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const users = ref<any[]>([])

const selectedIds =
  ref<number[]>([])

const showModal =
  ref(false)

const isEdit =
  ref(false)

const showPassword =
  ref(false)

const loading =
  ref(false)

/*
|--------------------------------------------------------------------------
| FORM
|--------------------------------------------------------------------------
*/

const form = ref<any>({
  id: null,
  name: '',
  username: '',
  password: '',
  group: 'Client',
})

/*
|--------------------------------------------------------------------------
| LOAD USERS
|--------------------------------------------------------------------------
*/

async function loadUsers() {

  try {

    loading.value = true

    const response =
      await getUsers()

    users.value =
      response

  } catch (error) {

    console.log(error)

    message.error(
      'Failed load users'
    )

  } finally {

    loading.value = false
  }
}

/*
|--------------------------------------------------------------------------
| SELECT
|--------------------------------------------------------------------------
*/

function toggleSelect(
  id: number
) {

  selectedIds.value.includes(id)

    ? selectedIds.value =
        selectedIds.value.filter(
          i => i !== id
        )

    : selectedIds.value.push(id)
}

/*
|--------------------------------------------------------------------------
| OPEN ADD
|--------------------------------------------------------------------------
*/

function openAdd() {

  isEdit.value = false

  form.value = {
    id: null,
    name: '',
    username: '',
    password: '',
    group: 'Client',
  }

  showPassword.value = false

  showModal.value = true
}

/*
|--------------------------------------------------------------------------
| OPEN EDIT
|--------------------------------------------------------------------------
*/

function openEdit() {

  if (selectedIds.value.length !== 1) {

    message.warning('Select 1 user')

    return
  }

  const user =
    users.value.find(
      u => u.id === selectedIds.value[0]
    )

  if (!user) return

  isEdit.value = true

  form.value = {
    ...user,
    password: '',
  }

  showPassword.value = false

  showModal.value = true
}

/*
|--------------------------------------------------------------------------
| SAVE USER
|--------------------------------------------------------------------------
*/

async function saveUser() {

  try {

    if (!form.value.name || !form.value.username) {

      message.error('Name and Username are required')

      return
    }

    if (isEdit.value) {

      await updateUser(form.value)

      message.success('User updated')

    } else {

      if (!form.value.password) {

        message.error('Password wajib diisi')

        return
      }

      await addUser(form.value)

      message.success('User added')
    }

    await loadUsers()

    showModal.value = false

    selectedIds.value = []

  } catch (error) {

    console.log(error)

    message.error('Failed save user')
  }
}

/*
|--------------------------------------------------------------------------
| DELETE USER
|--------------------------------------------------------------------------
*/

async function deleteUser() {

  if (!selectedIds.value.length) {

    message.warning('Select user')

    return
  }

  const confirmed = confirm('Delete selected user?')

  if (!confirmed) return

  try {

    await deleteUserApi(selectedIds.value)

    message.success('User deleted')

    await loadUsers()

    selectedIds.value = []

  } catch (error) {

    console.log(error)

    message.error('Failed delete user')
  }
}

/*
|--------------------------------------------------------------------------
| ESC KEY
|--------------------------------------------------------------------------
*/

function handleKey(e: KeyboardEvent) {

  if (e.key === 'Escape' && showModal.value) {

    showModal.value = false
  }
}

/*
|--------------------------------------------------------------------------
| MOUNT
|--------------------------------------------------------------------------
*/

onMounted(() => {

  loadUsers()

  window.addEventListener('keydown', handleKey)
})

onUnmounted(() => {

  window.removeEventListener('keydown', handleKey)
})
</script>

<template>

  <div class="page-root-wrapper">

    <div class="page-content">

      <!-- TITLE -->
      <div>

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
          User List
        </h1>

        <p class="text-gray-500 dark:text-gray-400">
          Manage MPDI users
        </p>

      </div>

      <!-- BUTTONS -->
      <div class="btn-group">

        <button @click="openAdd" class="btn-primary">
          Add User
        </button>

        <button @click="openEdit" class="btn-secondary">
          Edit User
        </button>

        <button @click="deleteUser" class="btn-danger">
          Delete User
        </button>

      </div>

      <!-- TABLE -->
      <div class="table-scroll-wrapper">

        <div class="table-wrapper">

          <table>

            <colgroup>
              <!-- col #: fixed kecil sama seperti screenshot -->
              <col class="col-check" />
              <!-- col Name: lebar -->
              <col class="col-name" />
              <!-- col Username: lebar -->
              <col class="col-username" />
              <!-- col User Group: secukupnya -->
              <col class="col-group" />
            </colgroup>

            <thead>
              <tr>
                <th class="th-check">#</th>
                <th>Name</th>
                <th>Username</th>
                <th>User Group</th>
              </tr>
            </thead>

            <tbody>

              <!-- ── SKELETON ── -->
              <template v-if="loading">

                <tr
                  v-for="i in 7"
                  :key="`sk-${i}`"
                  class="sk-row"
                  :style="`animation-delay:${(i - 1) * 0.07}s`"
                >

                  <!-- col # -->
                  <td class="td-check">
                    <div class="sk sk-box" />
                  </td>

                  <!-- col Name — variasi panjang -->
                  <td>
                    <div
                      class="sk"
                      :style="`width:${[160, 130, 150, 120, 170, 140, 125][i - 1]}px`"
                    />
                  </td>

                  <!-- col Username — lebih pendek dari Name -->
                  <td>
                    <div
                      class="sk"
                      :style="`width:${[80, 110, 70, 90, 100, 75, 95][i - 1]}px`"
                    />
                  </td>

                  <!-- col User Group — pill badge -->
                  <td>
                    <div class="sk sk-pill" />
                  </td>

                </tr>

              </template>

              <!-- ── DATA ── -->
              <template v-else>

                <tr
                  v-for="u in users"
                  :key="u.id"
                  @click="toggleSelect(u.id)"
                  :class="[
                    'data-row',
                    selectedIds.includes(u.id) ? 'data-row-active' : ''
                  ]"
                >

                  <td class="td-check">
                    <input
                      type="checkbox"
                      :checked="selectedIds.includes(u.id)"
                      @click.stop
                    />
                  </td>

                  <td class="td-name">{{ u.name }}</td>

                  <td>{{ u.username }}</td>

                  <td>
                    <span :class="u.group === 'Admin' ? 'badge-admin' : 'badge-client'">
                      {{ u.group }}
                    </span>
                  </td>

                </tr>

                <!-- EMPTY -->
                <tr v-if="!users.length">
                  <td colspan="4" class="td-empty">No user data</td>
                </tr>

              </template>

            </tbody>

          </table>

        </div>

      </div>

      <!-- MODAL -->
      <transition name="fade">

        <div
          v-if="showModal"
          class="modal-overlay"
          @click.self="showModal = false"
        >

          <div class="modal-box">

            <h2 class="modal-title">
              {{ isEdit ? 'Edit User' : 'Add User' }}
            </h2>

            <div class="space-y-4">

              <div>
                <label class="label">Name</label>
                <input v-model="form.name" class="input-modern" />
              </div>

              <div>
                <label class="label">Username</label>
                <input v-model="form.username" class="input-modern" />
              </div>

              <div>
                <label class="label">Password</label>
                <div class="relative">

                  <input
                    v-model="form.password"
                    :type="showPassword ? 'text' : 'password'"
                    class="input-modern pr-10"
                  />

                  <button
                    type="button"
                    class="eye-btn"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                  >
                    <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                      <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg v-else xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                      <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                      <line x1="1" y1="1" x2="23" y2="23" />
                    </svg>
                  </button>

                </div>
              </div>

              <div>
                <label class="label">Group</label>
                <div class="flex gap-4">
                  <label><input type="radio" value="Admin" v-model="form.group" /> Admin</label>
                  <label><input type="radio" value="Client" v-model="form.group" /> Client</label>
                </div>
              </div>

            </div>

            <div class="flex justify-end gap-2 mt-6">
              <button @click="showModal = false" class="btn-cancel">Cancel</button>
              <button @click="saveUser" class="btn-primary">Save</button>
            </div>

          </div>

        </div>

      </transition>

    </div>

  </div>

</template>

<style scoped>

/* ────────────────────────────────────────
   Page
──────────────────────────────────────── */
.page-content {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* ────────────────────────────────────────
   Buttons
──────────────────────────────────────── */
.btn-group {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.btn-primary {
  background: #2563eb;
  color: #fff;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 14px;
  border: none;
  cursor: pointer;
  transition: background .2s;
}
.btn-primary:hover { background: #1d4ed8; }

.btn-secondary {
  background: #e2e8f0;
  color: #334155;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 14px;
  border: none;
  cursor: pointer;
  transition: background .2s;
}
.dark .btn-secondary { background: #334155; color: #fff; }
.btn-secondary:hover { background: #cbd5e1; }
.dark .btn-secondary:hover { background: #475569; }

.btn-danger {
  background: #dc2626;
  color: #fff;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 14px;
  border: none;
  cursor: pointer;
  transition: background .2s;
}
.btn-danger:hover { background: #b91c1c; }

.btn-cancel {
  background: #e2e8f0;
  color: #334155;
  padding: 10px 18px;
  border-radius: 10px;
  font-size: 14px;
  border: none;
  cursor: pointer;
  transition: background .2s;
}
.dark .btn-cancel { background: #334155; color: #fff; }
.btn-cancel:hover { background: #cbd5e1; }
.dark .btn-cancel:hover { background: #475569; }

/* ────────────────────────────────────────
   Table wrapper
──────────────────────────────────────── */
.table-scroll-wrapper {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.table-wrapper {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  overflow: hidden;
  min-width: 520px;
  box-shadow: 0 2px 10px rgba(0,0,0,.04);
}
.dark .table-wrapper {
  background: #081225;
  border-color: #1e3a5f;
  box-shadow: none;
}

/* ────────────────────────────────────────
   Table base
──────────────────────────────────────── */
table {
  border-collapse: collapse;
  width: 100%;
  table-layout: fixed;   /* ← kunci: lebar kolom dikunci oleh colgroup */
}

/* colgroup widths — disesuaikan dengan screenshot */
.col-check    { width: 56px; }
.col-name     { width: 40%; }
.col-username { width: 30%; }
.col-group    { width: auto; }

thead { background: #f8fafc; }
.dark thead { background: rgba(255,255,255,.03); }

th {
  text-align: left;
  padding: 14px 16px;
  color: #64748b;
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
}
.dark th { color: #94a3b8; }

/* header kolom # — center */
.th-check { text-align: center; padding-left: 0; padding-right: 0; }

td {
  padding: 14px 16px;
  border-top: 1px solid #e5e7eb;
  color: #1e293b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  vertical-align: middle;
}
.dark td { border-top-color: rgba(255,255,255,.05); color: #f1f5f9; }

/* td kolom # — center */
.td-check {
  text-align: center;
  padding-left: 0;
  padding-right: 0;
}

.td-name { font-weight: 600; }

.td-empty {
  text-align: center;
  padding: 40px 16px;
  color: #94a3b8;
}

/* ────────────────────────────────────────
   Data rows
──────────────────────────────────────── */
.data-row {
  cursor: pointer;
  transition: background .15s;
}
.data-row:hover { background: #f1f5f9; }
.dark .data-row:hover { background: rgba(255,255,255,.03); }

.data-row-active { background: rgba(37,99,235,.1); }
.dark .data-row-active { background: rgba(37,99,235,.25); }

/* ────────────────────────────────────────
   Badges
──────────────────────────────────────── */
.badge-admin {
  display: inline-block;
  background: rgba(168,85,247,.15);
  color: #7c3aed;
  padding: 3px 12px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
}
.dark .badge-admin { background: rgba(168,85,247,.25); color: #d8b4fe; }

.badge-client {
  display: inline-block;
  background: rgba(100,116,139,.12);
  color: #475569;
  padding: 3px 12px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 500;
}
.dark .badge-client { background: rgba(255,255,255,.08); color: #cbd5e1; }

/* ────────────────────────────────────────
   Skeleton
──────────────────────────────────────── */
@keyframes shimmer {
  0%   { background-position: -600px 0; }
  100% { background-position:  600px 0; }
}

/* shimmer bar dasar */
.sk {
  display: block;
  height: 14px;
  border-radius: 7px;
  /* light mode */
  background: linear-gradient(90deg, #e2e8f0 25%, #f8fafc 50%, #e2e8f0 75%);
  background-size: 600px 100%;
  animation: shimmer 1.6s infinite linear;
}
.dark .sk {
  background: linear-gradient(90deg, #1e3a5f 25%, #2a4f7c 50%, #1e3a5f 75%);
  background-size: 600px 100%;
}

/* kotak checkbox */
.sk-box {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  margin: 0 auto;
}

/* pill badge */
.sk-pill {
  width: 58px;
  height: 22px;
  border-radius: 999px;
}

/* fade-in per baris dengan delay */
@keyframes skFadeSlide {
  from { opacity: 0; transform: translateY(6px); }
  to   { opacity: 1; transform: translateY(0); }
}

.sk-row {
  animation: skFadeSlide 0.3s ease both;
}

/* ────────────────────────────────────────
   Modal
──────────────────────────────────────── */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,.45);
  backdrop-filter: blur(4px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999;
  padding: 16px;
}
.dark .modal-overlay { background: rgba(0,0,0,.65); }

.modal-box {
  width: 100%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  padding: 24px;
  box-shadow: 0 8px 30px rgba(0,0,0,.12);
}
.dark .modal-box { background: #0f172a; border-color: #1e3a5f; box-shadow: none; }

.modal-title {
  color: #111827;
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 20px;
}
.dark .modal-title { color: #fff; }

.label {
  display: block;
  margin-bottom: 6px;
  color: #6b7280;
  font-size: 13px;
}
.dark .label { color: #cbd5e1; }

.input-modern {
  width: 100%;
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid #d1d5db;
  background: #fff;
  color: #111827;
  font-size: 14px;
  box-sizing: border-box;
  transition: border-color .2s, box-shadow .2s;
}
.dark .input-modern { border-color: #334155; background: #111827; color: #fff; }
.input-modern:focus {
  outline: none;
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37,99,235,.2);
}

.eye-btn {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: #6b7280;
  padding: 4px;
  display: flex;
  align-items: center;
  border-radius: 6px;
  transition: color .2s, background .2s;
}
.dark .eye-btn { color: #94a3b8; }
.eye-btn:hover { color: #111827; background: rgba(0,0,0,.06); }
.dark .eye-btn:hover { color: #e2e8f0; background: rgba(255,255,255,.08); }

/* ────────────────────────────────────────
   Transitions
──────────────────────────────────────── */
.fade-enter-active,
.fade-leave-active { transition: opacity .2s, transform .2s; }
.fade-enter-from,
.fade-leave-to { opacity: 0; transform: scale(.96); }

/* ────────────────────────────────────────
   Responsive
──────────────────────────────────────── */
@media (max-width: 640px) {
  .page-content { padding: 16px; gap: 14px; }
  .btn-group button { padding: 7px 13px; font-size: 13px; }
  .modal-box { padding: 20px 16px; border-radius: 14px; }
  .modal-title { font-size: 18px; }
  th, td { padding: 12px 10px; font-size: 13px; }
}

@media (max-width: 400px) {
  .page-content { padding: 12px; gap: 12px; }
  .btn-group button { padding: 5px 10px; font-size: 11px; }
  .modal-overlay { padding: 8px; }
  .modal-box { padding: 16px 12px; border-radius: 12px; }
}

</style>
