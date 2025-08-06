import { h, resolveComponent } from "vue";
import { createRouter, createWebHashHistory } from "vue-router";
import axios from "axios"; // Import axios untuk cek token ke API

import DefaultLayout from "@/layouts/DefaultLayout";

const routes = [
  {
    path: "/pages",
    redirect: "/pages/login",
    name: "Pages",
    component: {
      render() {
        return h(resolveComponent("router-view"));
      },
    },
    children: [
      {
        path: "404",
        name: "Page404",
        component: () => import("@/views/pages/Page404"),
      },
      {
        path: "500",
        name: "Page500",
        component: () => import("@/views/pages/Page500"),
      },
      {
        path: "login",
        name: "Login",
        component: () => import("@/views/pages/Login"),
      },
      {
        path: "register",
        name: "Register",
        component: () => import("@/views/pages/Register"),
      },
    ],
  },
  {
    path: "/",
    name: "Home",
    redirect: "/penelitian",
  },
  {
    path: "/dashboard",
    component: DefaultLayout,
    children: [
      {
        path: "/penelitian",
        name: "Penelitian",
        component: () => import("@/views/base/Tables.vue"),
        meta: { requiresAuth: true }, // Tambah meta agar bisa dicek di middleware
      },
      {
        path: "/user",
        name: "User",
        component: () => import("@/views/base/Tables1.vue"),
        meta: { requiresAuth: true },
      },
    ],
  },
];

const router = createRouter({
  history: createWebHashHistory(import.meta.env.BASE_URL),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

// 🔹 Middleware untuk validasi token di API sebelum masuk halaman tertentu
router.beforeEach(async (to, from, next) => {
  const token = localStorage.getItem("token");

  if (to.matched.some((record) => record.meta.requiresAuth)) {
    if (!token) {
      console.warn("Token tidak ada, redirect ke login");
      return next("/pages/login");
    }

    try {
      // Cek token ke API /api/profile
      const response = await axios.get("http://localhost:8000/api/profile", {
        headers: { Authorization: `Bearer ${token}` },
      });

      if (response.status === 200) {
        console.log("Token valid, lanjut ke halaman:", to.path);
        return next();
      } else {
        console.warn("Token tidak valid, redirect ke login");
        return next("/pages/login");
      }
    } catch (error) {
      console.error(
        "Gagal validasi token:",
        error.response?.status || error.message
      );
      return next("/pages/login");
    }
  } else {
    return next();
  }
});

export default router;
