<script lang="ts" setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import { useContentMaximize, useTabs } from '@vben/hooks'
import { preferences } from '@vben/preferences'
import { useTabbarStore } from '@vben/stores'

import {
  TabsToolMore,
  TabsToolRefresh,
  TabsToolScreen,
  TabsView,
} from '@vben-core/tabs-ui'

import { useTabbar } from './use-tabbar'

defineOptions({
  name: 'LayoutTabbar',
})

defineProps<{ showIcon?: boolean; theme?: string }>()

const route = useRoute()
const router = useRouter()
const tabbarStore = useTabbarStore()

const { contentIsMaximize, toggleMaximize } = useContentMaximize()

// 🔥 ambil semua function tabs
const { closeAllTabs, unpinTab } = useTabs()

const {
  createContextMenus,
  currentActive,
  currentTabs,
  handleClick,
  handleClose,
} = useTabbar()

/* ================= MENU ================= */

const menus = computed(() => {
  const tab = tabbarStore.getTabByKey(currentActive.value)
  const menus = createContextMenus(tab)
  return menus.map((item) => ({
    ...item,
    label: item.text,
    value: item.key,
  }))
})

/* ================= 🔥 RESET FUNCTION ================= */

async function handleReset() {
  try {
    // 1. hapus semua tab
    await closeAllTabs()

    // 2. redirect ke overview (WAJIB SESUAIKAN)
    await router.replace('/analytics')

    // 3. OPTIONAL: full reset biar bersih total
    setTimeout(() => {
      window.location.reload()
    }, 50)

  } catch (e) {
    console.error('Reset tab error:', e)
  }
}

/* ================= INIT ================= */

// kalau tab ga persist → auto close lainnya
if (!preferences.tabbar.persist) {
  tabbarStore.closeOtherTabs(route)
}
</script>

<template>
  <!-- ================= TABS ================= -->
  <TabsView
    :active="currentActive"
    :class="theme"
    :context-menus="createContextMenus"
    :draggable="preferences.tabbar.draggable"
    :show-icon="showIcon"
    :style-type="preferences.tabbar.styleType"
    :tabs="currentTabs"
    :wheelable="preferences.tabbar.wheelable"
    :middle-click-to-close="preferences.tabbar.middleClickToClose"
    @close="handleClose"
    @sort-tabs="tabbarStore.sortTabs"
    @unpin="unpinTab"
    @update:active="handleClick"
  />

  <!-- ================= RIGHT TOOL ================= -->
  <div class="flex-center h-full">
    
    <!-- MORE -->
    <TabsToolMore
      v-if="preferences.tabbar.showMore"
      :menus="menus"
    />

    <!-- 🔥 CUSTOM RESET (GANTI DEFAULT REFRESH) -->
    <TabsToolRefresh
      v-if="preferences.tabbar.showRefresh"
      @refresh="handleReset"
    />

    <!-- FULLSCREEN -->
    <TabsToolScreen
      v-if="preferences.tabbar.showMaximize"
      :screen="contentIsMaximize"
      @change="toggleMaximize"
      @update:screen="toggleMaximize"
    />

  </div>
</template>
