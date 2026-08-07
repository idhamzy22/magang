import type { App } from 'vue';
import type { Locale } from 'ant-design-vue/es/locale';
import type { LocaleSetupOptions, SupportedLanguagesType } from '@vben/locales';

import { ref } from 'vue';
import { $t, setupI18n as coreSetup } from '@vben/locales';
import { preferences } from '@vben/preferences';

import antdEnLocale from 'ant-design-vue/es/locale/en_US';
import antdZhLocale from 'ant-design-vue/es/locale/zh_CN';

import dayjs from 'dayjs';

// 🔥 Import manual JSON
import pageEn from './langs/en-US/page.json';
import demosEn from './langs/en-US/demos.json';

/**
 * ========================================
 * STATE
 * ========================================
 */
const antdLocale = ref<Locale>(antdZhLocale);

/**
 * ========================================
 * MESSAGES (STATIC)
 * ========================================
 */
const messages: Record<string, any> = {
  'en-US': {
    page: pageEn,
    demos: demosEn,
  },
  'zh-CN': {}, // optional
};

/**
 * ========================================
 * LOAD MESSAGES
 * ========================================
 */
async function loadMessages(lang: SupportedLanguagesType) {
  await loadThirdPartyMessage(lang);

  const msg = messages[lang];
  if (!msg) {
    console.warn('[i18n] Locale not found:', lang);
    return {};
  }

  return msg;
}

/**
 * ========================================
 * THIRD PARTY LOADER
 * ========================================
 */
async function loadThirdPartyMessage(lang: SupportedLanguagesType) {
  await Promise.all([
    loadAntdLocale(lang),
    loadDayjsLocale(lang),
  ]);
}

/**
 * Day.js Locale
 */
async function loadDayjsLocale(lang: SupportedLanguagesType) {
  let locale;

  switch (lang) {
    case 'zh-CN':
      locale = await import('dayjs/locale/zh-cn');
      break;

    case 'en-US':
    default:
      locale = await import('dayjs/locale/en');
      break;
  }

  dayjs.locale(locale);
}

/**
 * Ant Design Locale
 */
async function loadAntdLocale(lang: SupportedLanguagesType) {
  switch (lang) {
    case 'en-US':
      antdLocale.value = antdEnLocale;
      break;

    case 'zh-CN':
      antdLocale.value = antdZhLocale;
      break;

    default:
      antdLocale.value = antdEnLocale;
  }
}

/**
 * ========================================
 * SETUP I18N
 * ========================================
 */
async function setupI18n(
  app: App,
  options: LocaleSetupOptions = {},
) {
  await coreSetup(app, {
    defaultLocale: preferences.app.locale || 'en-US',
    loadMessages,
    missingWarn: false,
    ...options,
  });
}

/**
 * ========================================
 * EXPORTS
 * ========================================
 */
export {
  $t,
  antdLocale,
  setupI18n,
};
