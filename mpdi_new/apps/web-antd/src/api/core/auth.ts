import { baseRequestClient, requestClient } from '#/api/request';

export namespace AuthApi {
  /** Parameter login */
  export interface LoginParams {
    username?: string;
    password?: string;
  }

  /** Hasil login */
  export interface LoginResult {
    accessToken: string;
  }

  export interface RefreshTokenResult {
    data: string;
    status: number;
  }
}

/**
 * Menggunakan sessionStorage agar sesi otomatis hilang ketika browser / tab ditutup atau laptop dimatikan.
 * Token di localStorage (Vben) akan tetap ada, tapi refreshTokenApi() akan menolaknya sehingga user diarahkan kembali ke halaman login.
 */
export async function loginApi(data: AuthApi.LoginParams) {
  if (data.username === 'admin' && data.password === 'jas2013') {
    // Tandai sesi aktif — hilang otomatis saat browser ditutup
    sessionStorage.setItem('mpdi_session', 'active');

    return Promise.resolve({
      accessToken: 'mpdi-token',
    });
  }

  return Promise.reject(new Error('Invalid username or password'));
}

/**
 * Refresh token
 * Dipanggil oleh Vben setiap kali token perlu divalidasi ulang (misalnya saat halaman di-refresh atau navigasi antar route).
 * Jika sessionStorage sudah kosong (browser/laptop ditutup), tolak promise → Vben akan redirect ke login secara otomatis.
 */
export async function refreshTokenApi() {
  const sessionActive = sessionStorage.getItem('mpdi_session');

  if (!sessionActive) {
    // Session sudah expired → paksa login ulang
    return Promise.reject(new Error('Session expired, silakan login kembali'));
  }

  return Promise.resolve({
    status: 200,
    data: 'mpdi-token',
  });
}

/**
 * Logout
 * Hapus flag session sehingga refreshTokenApi() tidak bisa lagi menghasilkan token baru.
 */
export async function logoutApi() {
  sessionStorage.removeItem('mpdi_session');

  return Promise.resolve({
    code: 0,
    message: 'Logout berhasil',
  });
}

/**
 * Hak akses user
 */
export async function getAccessCodesApi() {
  return Promise.resolve(['super']);
}

/**
 * Data user
 * homePath wajib ada agar setelah login user diarahkan ke /analytics dan sidebar bisa navigate dengan benar.
 */
export async function getUserInfoApi() {
  return Promise.resolve({
    userId: '1',
    username: 'admin',
    realName: 'Admin MPDI',
    roles: ['super'],
    homePath: '/analytics',
  });
}
