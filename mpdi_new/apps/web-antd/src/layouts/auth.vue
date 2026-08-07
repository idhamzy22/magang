<script lang="ts" setup>
defineOptions({
  name: 'AuthLayout',
});
</script>

<template>
  <!-- Render halaman auth (login/register/dll) tanpa wrapper -->
  <router-view />
</template>
