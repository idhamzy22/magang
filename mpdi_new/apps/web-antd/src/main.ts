import './styles/global.css'
import { initPreferences } from '@vben/preferences'
import { unmountGlobalLoading } from '@vben/utils'

import { overridesPreferences, preferencesExtension } from './preferences'

/**
 * INIT APPLICATION
 */
async function initApplication() {
  const env = import.meta.env.PROD ? 'prod' : 'dev'
  const appVersion = import.meta.env.VITE_APP_VERSION || '1.0.0'
  const namespace = `${import.meta.env.VITE_APP_NAMESPACE}-${appVersion}-${env}`

  /**
   * SAFE LOCALE
   */
  const allowedLocales = ['id-ID', 'en-US'] as const
  const savedLocale = localStorage.getItem('locale')

  const locale = allowedLocales.includes(savedLocale as any)
    ? (savedLocale as 'id-ID' | 'en-US')
    : 'id-ID'

  /**
   * INIT PREFERENCES
   */
  await initPreferences({
    extension: preferencesExtension,
    namespace,
    overrides: {
      ...overridesPreferences,

      app: {
        ...overridesPreferences.app,

        // FORCE LOCALE (ANTI CHINA)
        locale,

        // DEFAULT PAGE
        defaultHomePath: '/analytics',
      },
    },
  })

  /**
   * BOOTSTRAP
   */
  const { bootstrap } = await import('./bootstrap')
  await bootstrap(namespace)

  /**
   * REMOVE LOADING
   */
  unmountGlobalLoading()
}

/**
 * START APP
 */
initApplication()
