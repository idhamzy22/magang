import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    meta: {
      icon: 'mdi:server',
      title: 'MPDI',
      order: -1,
    },

    children: [

      /* ================= TABLES ================= */

      {
        name: 'Tables',
        path: '/tables',

        meta: {
          title: 'Tables',
          icon: 'mdi:table',
        },

        children: [

          {
            name: 'TableMPDI1',
            path: '/tables/mpdi-1',
            component: () =>
              import('#/views/mpdi/table-mpdi1.vue'),

            meta: {
              title: 'MPDI-1',
            },

            props: {
              device: 1,
            },
          },

          {
            name: 'TableMPDI2',
            path: '/tables/mpdi-2',
            component: () =>
              import('#/views/mpdi/table-mpdi1.vue'),

            meta: {
              title: 'MPDI-2',
            },

            props: {
              device: 2,
            },
          },

          {
            name: 'TableMPDI3',
            path: '/tables/mpdi-3',
            component: () =>
              import('#/views/mpdi/table-mpdi1.vue'),

            meta: {
              title: 'MPDI-3',
            },

            props: {
              device: 3,
            },
          },

          {
            name: 'TableMPDI4',
            path: '/tables/mpdi-4',
            component: () =>
              import('#/views/mpdi/table-mpdi1.vue'),

            meta: {
              title: 'MPDI-4',
            },

            props: {
              device: 4,
            },
          },

        ],
      },

      /* ================= DISPLAY ================= */

      {
        name: 'Display',
        path: '/display',

        meta: {
          title: 'Display',
          icon: 'mdi:eye',
        },

        children: [

          {
            name: 'Overview',
            path: '/analytics',

            component: () =>
              import('#/views/dashboard/analytics/index.vue'),

            meta: {
              title: 'Overview',
            },
          },

          {
            name: 'DisplayMPDI1',
            path: '/display/mpdi-1',

            component: () =>
              import('#/views/dashboard/analytics/index.vue'),

            meta: {
              title: 'MPDI-1',
            },

            props: {
              device: 1,
            },
          },

          {
            name: 'DisplayMPDI2',
            path: '/display/mpdi-2',

            component: () =>
              import('#/views/dashboard/analytics/index.vue'),

            meta: {
              title: 'MPDI-2',
            },

            props: {
              device: 2,
            },
          },

          {
            name: 'DisplayMPDI3',
            path: '/display/mpdi-3',

            component: () =>
              import('#/views/dashboard/analytics/index.vue'),

            meta: {
              title: 'MPDI-3',
            },

            props: {
              device: 3,
            },
          },

          {
            name: 'DisplayMPDI4',
            path: '/display/mpdi-4',

            component: () =>
              import('#/views/dashboard/analytics/index.vue'),

            meta: {
              title: 'MPDI-4',
            },

            props: {
              device: 4,
            },
          },

        ],
      },

      /* ================= LOGS ================= */

      {
        name: 'Logs',
        path: '/logs',

        meta: {
          title: 'Logs',
          icon: 'mdi:history',
        },

        children: [

          {
            name: 'LogsMPDI1',
            path: '/logs/mpdi-1',

            component: () =>
              import('#/views/dashboard/logs/mpdi-1.vue'),

            meta: {
              title: 'MPDI-1',
            },

            props: {
              device: 1,
            },
          },

          {
            name: 'LogsMPDI2',
            path: '/logs/mpdi-2',

            component: () =>
              import('#/views/dashboard/logs/mpdi-2.vue'),

            meta: {
              title: 'MPDI-2',
            },

            props: {
              device: 2,
            },
          },

          {
            name: 'LogsMPDI3',
            path: '/logs/mpdi-3',

            component: () =>
              import('#/views/dashboard/logs/mpdi-3.vue'),

            meta: {
              title: 'MPDI-3',
            },

            props: {
              device: 3,
            },
          },

          {
            name: 'LogsMPDI4',
            path: '/logs/mpdi-4',

            component: () =>
              import('#/views/dashboard/logs/mpdi-4.vue'),

            meta: {
              title: 'MPDI-4',
            },

            props: {
              device: 4,
            },
          },

          {
            name: 'PurgingFile',
            path: '/logs/purging',

            component: () =>
              import('#/views/dashboard/logs/purging.vue'),

            meta: {
              title: 'Purging File',
            },
          },

        ],
      },

      /* ================= EMAIL ================= */

      {
        name: 'Email',
        path: '/email',

        meta: {
          title: 'Email',
          icon: 'mdi:email',
        },

        children: [

          {
            name: 'EmailList',
            path: '/email/list',

            component: () =>
              import('#/views/dashboard/email/list.vue'),

            meta: {
              title: 'Email List',
            },
          },

          {
            name: 'EmailLog',
            path: '/email/log',

            component: () =>
              import('#/views/dashboard/email/log.vue'),

            meta: {
              title: 'Email Log',
            },
          },

        ],
      },

      /* ================= SETTING ================= */

      {
        name: 'Setting',
        path: '/setting',

        meta: {
          title: 'Setting',
          icon: 'mdi:cog',
        },

        children: [

          {
            name: 'SettingMain',
            path: '/setting/main',

            component: () =>
              import('#/views/dashboard/settings/SettingPage.vue'),

            meta: {
              title: 'Setting',
            },
          },

          {
            name: 'Device',
            path: '/setting/device',

            component: () =>
              import('#/views/dashboard/settings/Device.vue'),

            meta: {
              title: 'Device',
            },
          },

          {
            name: 'Layout',
            path: '/setting/layout',

            component: () =>
              import('#/views/dashboard/settings/Layout.vue'),

            meta: {
              title: 'Layout',
            },
          },

          {
            name: 'Group',
            path: '/setting/group',

            component: () =>
              import('#/views/dashboard/settings/Group.vue'),

            meta: {
              title: 'Group',
            },
          },

          {
            name: 'User',
            path: '/setting/user',

            component: () =>
              import('#/views/dashboard/settings/User.vue'),

            meta: {
              title: 'User',
            },
          },

        ],
      },

    ],
  },
];

export default routes;
