<script setup lang="ts">
import type { BuiltinThemePreset } from '@vben/preferences';
import type { BuiltinThemeType } from '@vben/types';

import { computed, ref, watch } from 'vue';

import { UserRoundPen } from '@vben/icons';
import { BUILT_IN_THEME_PRESETS } from '@vben/preferences';
import { convertToHsl, TinyColor } from '@vben/utils';

import { useThrottleFn } from '@vueuse/core';

defineOptions({
  name: 'PreferenceBuiltinTheme',
});

// +++ PERUBAHAN: tambah dua props baru isColorBlindMode dan isGrayMode
const props = defineProps<{
  isDark: boolean;
  isColorBlindMode?: boolean;
  isGrayMode?: boolean;
}>();

const colorInput = ref();
const modelValue = defineModel<BuiltinThemeType>({ default: 'default' });
const themeColorPrimary = defineModel<string>('themeColorPrimary');

const updateThemeColorPrimary = useThrottleFn(
  (value: string) => {
    themeColorPrimary.value = value;
  },
  300,
  true,
  true,
);

const inputValue = computed(() => {
  return new TinyColor(themeColorPrimary.value || '').toHexString();
});

const builtinThemePresets = computed(() => {
  return [...BUILT_IN_THEME_PRESETS];
});

// +++ PERUBAHAN: typeView sekarang terima index sebagai parameter kedua.
// Saat color blind mode atau gray mode aktif, CSS filter mengubah tampilan
// warna secara visual sehingga nama seperti "Pink", "Green" tidak akurat.
// Solusinya: ganti label menjadi "Theme 1", "Theme 2", dst.
function typeView(name: BuiltinThemeType, index: number): string {
  if (props.isColorBlindMode || props.isGrayMode) {
    if (name === 'custom') return 'Custom';
    return `Theme ${index + 1}`;
  }

  switch (name) {
    case 'custom': return 'Custom';
    case 'deep-blue': return 'Deep Blue';
    case 'deep-green': return 'Deep Green';
    case 'default': return 'Default';
    case 'gray': return 'Gray';
    case 'green': return 'Green';
    case 'neutral': return 'Neutral';
    case 'orange': return 'Orange';
    case 'pink': return 'Pink';
    case 'rose': return 'Rose';
    case 'sky-blue': return 'Sky Blue';
    case 'slate': return 'Slate';
    case 'violet': return 'Violet';
    case 'yellow': return 'Yellow';
    case 'zinc': return 'Zinc';
    default: return name;
  }
}

function handleSelect(theme: BuiltinThemePreset) {
  modelValue.value = theme.type;
}

function handleInputChange(e: Event) {
  const target = e.target as HTMLInputElement;
  updateThemeColorPrimary(convertToHsl(target.value));
}

function selectColor() {
  colorInput.value?.[0]?.click?.();
}

watch(
  () => [modelValue.value, props.isDark] as [BuiltinThemeType, boolean],
  ([themeType, isDark], [_, isDarkPrev]) => {
    const theme = builtinThemePresets.value.find(
      (item) => item.type === themeType,
    );
    if (theme) {
      const primaryColor = isDark
        ? theme.darkPrimaryColor || theme.primaryColor
        : theme.primaryColor;

      if (!(theme.type === 'custom' && isDark !== isDarkPrev)) {
        themeColorPrimary.value = primaryColor || theme.color;
      }
    }
  },
);
</script>

<template>
  <div class="flex w-full flex-wrap justify-between">
    <!-- +++ PERUBAHAN: tambah index di v-for untuk diteruskan ke typeView() -->
    <template v-for="(theme, index) in builtinThemePresets" :key="theme.type">
      <div class="flex cursor-pointer flex-col" @click="handleSelect(theme)">
        <div
          :class="{
            'outline-box-active': theme.type === modelValue,
          }"
          class="group outline-box flex-center cursor-pointer"
        >
          <template v-if="theme.type !== 'custom'">
            <div
              :style="{ backgroundColor: theme.color }"
              class="mx-9 my-2 size-5 rounded-md"
            ></div>
          </template>
          <template v-else>
            <div class="size-full px-9 py-2" @click.stop="selectColor">
              <div class="relative flex-center size-5 rounded-sm">
                <UserRoundPen
                  class="absolute z-1 size-5 opacity-60 group-hover:opacity-100"
                />
                <input
                  ref="colorInput"
                  :value="inputValue"
                  class="absolute inset-0 opacity-0"
                  type="color"
                  @input="handleInputChange"
                />
              </div>
            </div>
          </template>
        </div>
        <!-- +++ PERUBAHAN: teruskan index ke typeView -->
        <div class="my-2 text-center text-xs text-muted-foreground">
          {{ typeView(theme.type, index) }}
        </div>
      </div>
    </template>
  </div>
</template>
