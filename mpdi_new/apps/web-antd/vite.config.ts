import { defineConfig } from '@vben/vite-config';

export default defineConfig(async () => {
  return {
    application: {},

    vite: {
      server: {
        host: true,
        port: 5666,

        proxy: {
          /**
           * Laravel API (local)
           */
          '/api': {
            target: 'http://127.0.0.1:8000',
            changeOrigin: true,
            ws: true,
            rewrite: (path) => path.replace(/^\/api/, ''),
          },

          /**
           * MPDI API (REMOTE SERVER)
           */
          '/mpdi-api': {
            target: 'http://192.168.4.216',
            changeOrigin: true,
            secure: false,

            rewrite: (path) => path.replace(/^\/mpdi-api/, ''),

            configure: (proxy) => {
              proxy.on('proxyReq', (proxyReq, req) => {
                // forward cookie session dari browser
                if (req.headers.cookie) {
                  proxyReq.setHeader('cookie', req.headers.cookie);
                }

                // mimic request browser lama
                proxyReq.setHeader('X-Requested-With', 'XMLHttpRequest');
              });

              proxy.on('proxyRes', (proxyRes) => {
                // debug kalau perlu
                // console.log('MPDI RESPONSE STATUS:', proxyRes.statusCode);
              });
            },
          },
        },
      },
    },
  };
});
