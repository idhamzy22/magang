<script setup lang="ts">

import {
  ref,
  onMounted,
} from 'vue'

import {
  message,
} from 'ant-design-vue'

import {
  getSetting,
  updateSetting,
} from '#/api/setting'

/*
|--------------------------------------------------------------------------
| STATE
|--------------------------------------------------------------------------
*/

const loading =
  ref(false)

const form =
  ref({

    purging_time:
      '-3 months',

  })

/*
|--------------------------------------------------------------------------
| LOAD SETTING
|--------------------------------------------------------------------------
*/

async function loadSetting() {

  loading.value = true

  try {

    const response =
      await getSetting()

    form.value = {

      purging_time:
        response.purging_time,

    }

  } catch (error) {

    console.log(error)

    message.error(
      'Failed load setting'
    )

  } finally {

    loading.value = false
  }
}

/*
|--------------------------------------------------------------------------
| SAVE
|--------------------------------------------------------------------------
*/

async function handleSave() {

  loading.value = true

  try {

    await updateSetting({

      purging_time:
        form.value.purging_time,

    })

    message.success(
      'Setting saved successfully'
    )

  } catch (error) {

    console.log(error)

    message.error(
      'Failed save setting'
    )

  } finally {

    loading.value = false
  }
}

/*
|--------------------------------------------------------------------------
| MOUNTED
|--------------------------------------------------------------------------
*/

onMounted(() => {

  loadSetting()
})

</script>

<template>

  <div class="p-6 space-y-6">

    <!-- TITLE -->

    <div>

      <h1
        class="
          text-2xl
          font-bold
          text-gray-900
          dark:text-white
        "
      >
        System Settings
      </h1>

      <p
        class="
          text-sm
          text-gray-500
          mt-1
        "
      >
        Configure MPDI system settings
      </p>

    </div>

    <!-- CARD -->

    <div
      class="
        grid
        gap-6
        md:grid-cols-2
      "
    >

      <!-- PURGING -->

      <div class="card">

        <h2 class="card-title">
          Purging Settings
        </h2>

        <div class="space-y-5">

          <!-- SELECT -->

          <div>

            <label class="label">
              Retention Time
            </label>

            <select
              v-model="form.purging_time"
              class="input"
            >

              <option value="-1 month">
                &lt; 1 month
              </option>

              <option value="-2 months">
                &lt; 2 months
              </option>

              <option value="-3 months">
                &lt; 3 months
              </option>

            </select>

          </div>

        </div>

      </div>

      <!-- INFO -->

      <div class="card">

        <h2 class="card-title">
          System Information
        </h2>

        <div class="space-y-4">

          <div class="info-item">

            <span class="info-label">
              Database
            </span>

            <span class="info-value">
              mpdi_new
            </span>

          </div>

          <div class="info-item">

            <span class="info-label">
              API Status
            </span>

            <span
              class="
                info-value
                text-green-500
              "
            >
              Connected
            </span>

          </div>

          <div class="info-item">

            <span class="info-label">
              Mode
            </span>

            <span class="info-value">
              Production
            </span>

          </div>

        </div>

      </div>

    </div>

    <!-- BUTTON -->

    <div class="flex justify-end">

      <button
        @click="handleSave"
        class="btn-primary"
        :disabled="loading"
      >

        <span v-if="loading">
          Saving...
        </span>

        <span v-else>
          Save Changes
        </span>

      </button>

    </div>

  </div>

</template>

<style scoped>

.card {

  padding: 24px;

  border-radius: 16px;

  background: white;

  border: 1px solid #e5e7eb;

  box-shadow:
    0 2px 10px
    rgba(0,0,0,0.04);
}

.dark .card {

  background: #111827;

  border-color: #374151;
}

.card-title {

  font-size: 18px;

  font-weight: 600;

  margin-bottom: 20px;

  color: #111827;
}

.dark .card-title {

  color: white;
}

.label {

  display: block;

  margin-bottom: 8px;

  font-size: 13px;

  font-weight: 500;

  color: #6b7280;
}

.input {

  width: 100%;

  padding: 10px 14px;

  border-radius: 10px;

  border: 1px solid #d1d5db;

  outline: none;

  transition: 0.2s;
}

.input:focus {

  border-color: #3b82f6;

  box-shadow:
    0 0 0 3px
    rgba(59,130,246,0.2);
}

.dark .input {

  background: #1f2937;

  border-color: #374151;

  color: white;
}

.btn-primary {

  background: #2563eb;

  color: white;

  border: none;

  padding: 10px 20px;

  border-radius: 10px;

  font-weight: 600;

  cursor: pointer;

  transition: 0.2s;
}

.btn-primary:hover {

  background: #1d4ed8;
}

.btn-primary:disabled {

  opacity: 0.7;

  cursor: not-allowed;
}

.info-item {

  display: flex;

  justify-content: space-between;

  align-items: center;

  padding: 12px 0;

  border-bottom: 1px solid #e5e7eb;
}

.dark .info-item {

  border-color: #374151;
}

.info-label {

  font-size: 14px;

  color: #6b7280;
}

.info-value {

  font-size: 14px;

  font-weight: 600;

  color: #111827;
}

.dark .info-value {

  color: white;
}

</style>
