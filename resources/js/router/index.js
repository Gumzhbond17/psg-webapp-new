import { createWebHistory, createRouter } from "vue-router";
import { useAuthStore } from "../stores/auth.js";

const routes = [
    { path: "/", redirect: "/home" },
    {
        path: "/home",
        name: "homePage",
        component: () => import("../pages/home.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/login",
        name: "loginPage",
        component: () => import("../pages/login.vue"),
    },
    {
        path: "/register",
        name: "registerPage",
        component: () => import("../pages/register.vue"),
    },
    {
        path: "/authorise",
        name: "authorisePage",
        component: () => import("../pages/authorise.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/admin-menu",
        name: "adminPage",
        component: () => import("../pages/admin_menu.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/admin-email-register",
        name: "adminEmailPage",
        component: () => import("../pages/admin_email_register.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/affected_peoples",
        name: "affected_peoples",
        component: () => import("../pages/affected_list.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/affected-name",
        name: "affectedNamePage",
        component: () => import("../pages/affected_name.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/cemetery-sacred",
        name: "cemeterySacredPage",
        component: () => import("../pages/cemetery_sacred.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/forest-reserves",
        name: "forestReservesPage",
        component: () => import("../pages/forest_reserves.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/setting",
        name: "settingPage",
        // component: () => import("../pages/setting.vue"),
        component: () => import("../pages/lookup_code.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/fa-payment",
        name: "paymentPage",
        component: () => import("../pages/fa_payment.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/fa-payment-record",
        name: "paymentRecordPage",
        component: () => import("../pages/fa_payment_record.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/fa-payment-records",
        name: "paymentRecordPages",
        component: () => import("../pages/fa_payment_record2.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/fa-authorise",
        name: "faAuthorisePages",
        component: () => import("../pages/fa_authorise.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/under-dev",
        name: "underDevPage",
        component: () => import("../pages/under_dev.vue"),
        meta: { requiresAuth: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes: routes,
    scrollBehavior() {
        window.scrollTo(0, 0);
    },
});

router.beforeEach((to, from, next) => {
    const token = localStorage.getItem("token");
    const user = localStorage.getItem("user");
    const authStore = useAuthStore();

    if (token) {
        authStore.setToken(token);
        authStore.setUser(JSON.parse(user));

        if (to.path == "/login" || to.path == "/register") {
            return next({
                path: "/",
                replace: true,
            });
        }
    } else {
        authStore.removeToken();
        authStore.removeUser();
    }

    if (to.meta.requiresAuth) {
        if (!token) {
            return next({
                path: "/login",
                replace: true,
            });
        }
    }
    next();
});

export default router;
