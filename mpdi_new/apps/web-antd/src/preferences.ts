import {
  defineOverridesPreferences,
  definePreferencesExtension,
} from '@vben/preferences';

/**
 * ========================================
 * TYPES
 * ========================================
 */
interface WebAntdPreferencesExtension {
  defaultTableSize: number;
  enableFormFullscreen: boolean;
  reportTitle: string;
  tenantMode: 'multi' | 'single';
}

/**
 * ========================================
 * OVERRIDES (WAJIB)
 * ========================================
 */
export const overridesPreferences = defineOverridesPreferences({
  app: {
    name: 'MPDI System',

    // pakai 1 bahasa default (biar konsisten)
    locale: 'en-US',

    // halaman awal setelah login
    defaultHomePath: '/analytics',
  },
});

/**
 * ========================================
 * EXTENSION (OPSIONAL)
 * ========================================
 */
export const preferencesExtension =
  definePreferencesExtension<WebAntdPreferencesExtension>({
    tabLabel: 'Pengaturan',
    title: 'Pengaturan Aplikasi',

    fields: [
      {
        key: 'enableFormFullscreen',
        label: 'Mode Fullscreen Form',
        component: 'switch',
        defaultValue: true,
        tip: 'Aktifkan tampilan form layar penuh',
      },
      {
        key: 'tenantMode',
        label: 'Mode Sistem',
        component: 'select',
        defaultValue: 'single',
        options: [
          { label: 'Single System', value: 'single' },
          { label: 'Multi System', value: 'multi' },
        ],
      },
      {
        key: 'defaultTableSize',
        label: 'Jumlah Data Tabel',
        component: 'number',
        defaultValue: 20,
        componentProps: {
          min: 10,
          max: 200,
          step: 10,
        },
      },
      {
        key: 'reportTitle',
        label: 'Judul Laporan',
        component: 'input',
        defaultValue: '',
        placeholder: 'Masukkan judul laporan',
      },
    ],
  });
