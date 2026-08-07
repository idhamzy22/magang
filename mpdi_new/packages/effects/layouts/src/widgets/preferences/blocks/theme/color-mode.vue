<script setup lang="ts">
import SwitchItem from '../switch-item.vue';

defineOptions({
  name: 'PreferenceColorMode',
});

const appColorWeakMode = defineModel<boolean>('appColorWeakMode', {
  default: false,
});

const appColorGrayMode = defineModel<boolean>('appColorGrayMode', {
  default: false,
});
</script>

<template>
  <SwitchItem v-model="appColorWeakMode">
    Color Blind Mode
  </SwitchItem>
  <SwitchItem v-model="appColorGrayMode">
    Grayscale Mode
  </SwitchItem>
</template>
