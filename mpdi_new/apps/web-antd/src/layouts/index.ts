/**
 * ========================================
 * LAZY LOAD LAYOUTS
 * ========================================
 */

// 🔥 Layout utama (dashboard)
const BasicLayout = () => import('./basic.vue')

// 🔥 Layout auth (login page)
const AuthPageLayout = () => import('./auth.vue')

// 🔥 Layout iframe (default Vben)
const IFrameView = () =>
  import('@vben/layouts').then((m) => m.IFrameView)

/**
 * ========================================
 * EXPORTS
 * ========================================
 */
export {
  BasicLayout,
  AuthPageLayout,
  IFrameView,
}
