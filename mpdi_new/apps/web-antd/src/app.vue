<script lang="ts" setup>
import { computed, onMounted } from 'vue';

import { useAntdDesignTokens } from '@vben/hooks';
import { preferences, usePreferences } from '@vben/preferences';
import { useAccessStore } from '@vben/stores';

import { App, ConfigProvider, theme } from 'ant-design-vue';

import { antdLocale } from '#/locales';

defineOptions({ name: 'App' });

/* =========================
   STORE
========================= */

const accessStore = useAccessStore();



/* =========================
   THEME
========================= */

const { isDark } = usePreferences();

const { tokens } = useAntdDesignTokens();

const tokenTheme = computed(() => {

  const algorithm = isDark.value
    ? [theme.darkAlgorithm]
    : [theme.defaultAlgorithm];

  // antd compact mode
  if (preferences.app.compact) {

    algorithm.push(
      theme.compactAlgorithm
    );

  }

  return {

    algorithm,

    token: tokens,

  };

});
</script>

<template>
  <ConfigProvider
    :locale="antdLocale"
    :theme="tokenTheme"
  >
    <App>
      <RouterView />
    </App>
  </ConfigProvider>
</template>
