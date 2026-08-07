import type { Router } from 'vue-router';

import { LOGIN_PATH } from '@vben/constants';
import { preferences } from '@vben/preferences';
import { useAccessStore, useUserStore } from '@vben/stores';
import { startProgress, stopProgress } from '@vben/utils';

import { accessRoutes, coreRouteNames } from '#/router/routes';
import { useAuthStore } from '#/store';

import { generateAccess } from './access';

/**
 * Konfigurasi guard umum
 */
function setupCommonGuard(router: Router) {
  const loadedPaths = new Set<string>();

  router.beforeEach((to) => {
    to.meta.loaded = loadedPaths.has(to.path);
    if (!to.meta.loaded && preferences.transition.progress) {
      startProgress();
    }
    return true;
  });

  router.afterEach((to) => {
    loadedPaths.add(to.path);
    if (preferences.transition.progress) {
      stopProgress();
    }
  });
}

/**
 * Konfigurasi guard akses dan autentikasi
 */
function setupAccessGuard(router: Router) {
  router.beforeEach(async (to, from) => {
    const accessStore = useAccessStore();
    const userStore = useUserStore();
    const authStore = useAuthStore();

    // Cek session marker di sessionStorage
    // sessionStorage otomatis kosong saat:
    // - Browser ditutup sepenuhnya / laptop dimatikan / restart
    // - Tab baru dibuka manual
    // Jika token ada tapi session tidak ada → paksa clear token
    const sessionActive = sessionStorage.getItem('mpdi-session-active');
    if (!sessionActive && accessStore.accessToken) {
      accessStore.setAccessToken(null);
      accessStore.setIsAccessChecked(false);
    }

    // Rute inti (login, register, dll) tidak perlu auth check
    if (coreRouteNames.includes(to.name as string)) {
      // Sudah login dan mau ke halaman login → redirect ke home
      if (to.path === LOGIN_PATH && accessStore.accessToken) {
        return decodeURIComponent(
          (to.query?.redirect as string) ||
            userStore.userInfo?.homePath ||
            preferences.app.defaultHomePath,
        );
      }
      return true;
    }

    // Tidak ada token → paksa ke halaman login
    if (!accessStore.accessToken) {
      // Reset isAccessChecked supaya saat login berikutnya
      // dynamic routes selalu di-generate ulang dari awal
      if (accessStore.isAccessChecked) {
        accessStore.setIsAccessChecked(false);
      }

      if (to.meta.ignoreAccess) {
        return true;
      }
      if (to.fullPath !== LOGIN_PATH) {
        return {
          path: LOGIN_PATH,
          query:
            to.fullPath === preferences.app.defaultHomePath
              ? {}
              : { redirect: encodeURIComponent(to.fullPath) },
          replace: true,
        };
      }
      return to;
    }

    // Rute dinamis sudah di-generate sebelumnya → langsung lanjut
    if (accessStore.isAccessChecked) {
      return true;
    }

    // Generate rute dinamis berdasarkan role user
    const userInfo = userStore.userInfo || (await authStore.fetchUserInfo());
    const userRoles = userInfo.roles ?? [];

    const { accessibleMenus, accessibleRoutes } = await generateAccess({
      roles: userRoles,
      router,
      routes: accessRoutes,
    });

    accessStore.setAccessMenus(accessibleMenus);
    accessStore.setAccessRoutes(accessibleRoutes);
    accessStore.setIsAccessChecked(true);

    const redirectPath = (from.query.redirect ??
      (to.path === preferences.app.defaultHomePath
        ? userInfo.homePath || preferences.app.defaultHomePath
        : to.fullPath)) as string;

    return {
      path: decodeURIComponent(redirectPath),
      replace: true,
    };
  });
}

/**
 * Konfigurasi guard untuk keseluruhan project
 */
function createRouterGuard(router: Router) {
  setupCommonGuard(router);
  setupAccessGuard(router);
}

export { createRouterGuard };
