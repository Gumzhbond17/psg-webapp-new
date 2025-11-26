<template>
    <div>
        <div id="layout-wrapper" v-if="authStore.getToken">
            <header id="page-topbar">
                <div class="layout-width">
                    <div class="navbar-header">
                        <div class="d-flex">
                            <!-- LOGO -->
                            <div class="navbar-brand-box horizontal-logo">
                                <a href="index.html" class="logo logo-dark">
                                    <span class="logo-sm">
                                        <img src="/public/assets/images/logo-dark-sm.png" alt="" height="22" />
                                    </span>
                                    <span class="logo-lg">
                                        <img src="/public/assets/images/logo-dark.png" alt="" height="45" />
                                    </span>
                                </a>

                                <a href="index.html" class="logo logo-light">
                                    <span class="logo-sm">
                                        <img src="/public/assets/images/logo-light-sm.png" alt="" height="22" />
                                    </span>
                                    <span class="logo-lg">
                                        <img src="/public/assets/images/logo-light.png" alt="" height="45" />
                                    </span>
                                </a>
                            </div>

                            <!-- Sidebar collapse -->
                            <div v-if="sidebar_size == 'lg'" class="d-flex align-items-center cursor-pointer"
                                @click="sidebarCollapse">
                                <button type="button"
                                    class="btn btn-sm fs-16 px-0 header-item vertical-menu-btn topnav-hamburger material-shadow-none">
                                    <span class="bx bx-chevrons-left fs-24" style="color: #8e97b6">
                                    </span>
                                </button>
                                <span class="fs-12" style="color: #8e97b6">
                                    {{ $t("collapse-menu") }}
                                </span>
                            </div>

                            <!-- Sidebar expand -->
                            <div v-if="sidebar_size == 'sm'" class="d-flex align-items-center cursor-pointer"
                                @click="sidebarExpand">
                                <button type="button"
                                    class="btn btn-sm fs-16 px-0 header-item vertical-menu-btn topnav-hamburger material-shadow-none">
                                    <span class="bx bx-chevrons-right fs-24" style="color: #8e97b6">
                                    </span>
                                </button>
                                <span class="fs-12" style="color: #8e97b6">
                                    {{ $t("expand-menu") }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <!-- Language -->
                             <button
                                type="button"
                                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                title="Click to change language"
                                @click="
                                    language(store.lang == 'en' ? 'la' : 'en')
                                "
                            >
                                <img
                                    id="header-lang-img"
                                    :src="
                                        '/assets/images/flags/' +
                                        store.lang +
                                        '.svg'
                                    "
                                    alt="no"
                                    height="20"
                                    class="rounded"
                                />
                            </button>
                            
                            <div class="dropdown ms-1 topbar-head-dropdown header-item d-none">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img id="header-lang-img" :src="'/assets/images/flags/' +
                                        this.store.lang +
                                        '.svg'
                                        " alt="no" height="20" class="rounded" />
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" style="">
                                    <a href="javascript:void(0);" class="dropdown-item notify-item language py2"
                                        data-lang="sp" title="Lao" @click="language('la')">
                                        <img src="/public/assets/images/flags/la.svg" alt="user-image"
                                            class="me-2 rounded" height="18" />
                                        <span class="align-middle">ພາສາລາວ</span>
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item notify-item language py-2"
                                        data-lang="en" title="English" @click="language('en')">
                                        <img src="/public/assets/images/flags/en.svg" alt="user-image"
                                            class="me-2 rounded" height="18" />
                                        <span class="align-middle">English</span>
                                    </a>
                                    <a href="javascript:void(0);"
                                        class="dropdown-item notify-item language py-2 disabled" data-lang="gr"
                                        title="Thai" @click="language('th')">
                                        <img src="/public/assets/images/flags/th.svg" alt="user-image"
                                            class="me-2 rounded" height="18" />
                                        <span class="align-middle">ภาษาไทย</span>
                                    </a>
                                    <a href="javascript:void(0);"
                                        class="dropdown-item notify-item language py-2 disabled" data-lang="it"
                                        title="Vietnamese" @click="language('vn')">
                                        <img src="/public/assets/images/flags/vn.svg" alt="user-image"
                                            class="me-2 rounded" height="18" />
                                        <span class="align-middle">Tiếng Việt</span>
                                    </a>
                                </div>
                            </div>

                            <div class="dropdown d-md-none topbar-head-dropdown header-item">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode"
                                    title="Scheme Mode" @click="schemeMode">
                                    <i class="bx bx-moon fs-22"></i>
                                </button>
                            </div>

                            <div class="dropdown d-md-none topbar-head-dropdown header-item">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode"
                                    data-bs-toggle="offcanvas" data-bs-target="#theme-settings-offcanvas"
                                    aria-controls="theme-settings-offcanvas">
                                    <!-- <i class="mdi mdi-spin mdi-cog-outline fs-22"></i> -->
                                    <i class="mdi mdi-cog-outline fs-22"></i>
                                </button>
                            </div>

                            <div class="ms-1 header-item d-none d-sm-flex">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                                    data-toggle="fullscreen" @click="fullscreen()">
                                    <i class="bx bx-fullscreen fs-22"></i>
                                </button>
                            </div>

                            <div class="ms-1 header-item d-none d-sm-flex">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode"
                                    title="Scheme Mode" @click="schemeMode()">
                                    <i class="bx bx-moon fs-22"></i>
                                </button>
                            </div>

                            <!-- Customizer -->
                            <div class="ms-1 header-item d-none d-sm-flex">
                                <button type="button"
                                    class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle light-dark-mode"
                                    data-bs-toggle="offcanvas" data-bs-target="#theme-settings-offcanvas"
                                    aria-controls="theme-settings-offcanvas">
                                    <!-- <i class="mdi mdi-spin mdi-cog-outline fs-22"></i> -->
                                    <i class="mdi mdi-cog-outline fs-22"></i>
                                </button>
                            </div>

                            <!-- Profile dropdown -->
                            <div class="dropdown ms-sm-3 header-item topbar-user">
                                <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="d-flex align-items-center">
                                        <img v-if="authStore.getUser.avatar" class="rounded-circle header-profile-user"
                                            :src="'assets/images/users/' +
                                                authStore.getUser.avatar
                                                " alt="Header Avatar" />
                                        <img v-else class="rounded-circle header-profile-user"
                                            src="/public/assets/images/users/avatar-1.jpg" alt="Header Avatar" />
                                        <span class="text-start ms-xl-2">
                                            <span
                                                class="d-none d-xl-inline-block ms-1 fw-medium user-name-text text-capitalize">{{
                                                    authStore.getUser.name +
                                                    " " +
                                                    authStore.getUser.surname
                                                }}</span>
                                            <span
                                                class="d-none d-xl-block ms-1 fs-12 user-name-sub-text text-capitalize">{{
                                                    authStore.getUser.role
                                                }}</span>
                                        </span>
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <h6 class="dropdown-header text-capitalize">
                                        {{ $t("welcome") }}
                                        {{ authStore.getUser.name }}
                                    </h6>
                                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="offcanvas"
                                        data-bs-target="#profile-edit-offcanvas"
                                        aria-controls="profile-edit-offcanvas"><i
                                            class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                                        <span class="align-middle">{{ $t("profile") }}</span></a>
                                    <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="offcanvas"
                                        data-bs-target="#password-change-offcanvas"
                                        aria-controls="password-change-offcanvas"><i
                                            class="mdi mdi-lock-reset text-muted fs-16 align-middle me-1"></i>
                                        <span class="align-middle">{{ $t("change-password") }}</span></a>
                                    <a class="dropdown-item"
                                        href="https://api.whatsapp.com/send?phone=8562022224209&text=Hi"><i
                                            class="mdi mdi-whatsapp text-muted fs-16 align-middle me-1"></i>
                                        <span class="align-middle">{{ $t("message") }}</span></a>
                                    <a class="dropdown-item disabled" href="#"><i
                                            class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i>
                                        <span class="align-middle">{{ $t("help") }}</span></a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" @click="logout"><i
                                            class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                                        <span class="align-middle" data-key="t-logout">{{ $t("logout") }}</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- RemoveNotificationModal
                if remove this is will be effect to Back to top buuton -->
            <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                id="NotificationModalbtn-close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mt-2 text-center">
                                <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                    colors="primary:#f7b84b,secondary:#f06548"
                                    style="width: 100px; height: 100px"></lord-icon>
                                <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                    <h4>Are you sure ?</h4>
                                    <p class="text-muted mx-4 mb-0">
                                        Are you sure you want to remove this
                                        Notification ?
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="button" class="btn w-sm btn-danger" id="delete-notification">
                                    Yes, Delete It!
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- App Menu -->
            <div>
                <sidebar />
            </div>

            <!-- Main content -->
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">
                        <!-- Starter -->
                        <!-- <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                            <h4 class="mb-sm-0">Starter</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Admin Menu</a></li>
                                <li class="breadcrumb-item active">Menu</li>
                                </ol>
                            </div>
                            </div>
                        </div>
                        </div> -->
                        <router-view></router-view>
                    </div>
                </div>
                <!-- Footer -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <!-- <script>document.write(new Date().getFullYear())</script>2024 © Velzon. -->
                                {{ $t("copyright") }} © {{ currentYear }} (v.1.0.5{{ version }})
                            </div>
                            <div class="col-sm-6">
                                <div class="text-sm-end d-none d-sm-block">
                                    {{ $t("design") }} &amp; {{ $t("developed") }}
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <div v-else>
            <router-view></router-view>
        </div>

        <!-- Components -->
        <theme />
        <profile-edit />
        <password-change />

        <!-- Start back-to-top -->
        <!-- <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top" style="display: none;">
      <i class="ri-arrow-up-line"></i>
    </button> -->

        <!-- Preloader -->
        <!-- <div id="preloader">
      <div id="status">
        <div class="spinner-border text-primary avatar-sm" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
    </div> -->
    </div>
</template>

<script>
import axios from "axios";
import { useStore } from "./stores/store.js";
import { useAuthStore } from "./stores/auth.js";
import { useToastr } from "./toastr.js";
import "ag-grid-community/styles/ag-grid.css";
import "ag-grid-community/styles/ag-theme-quartz.css";
import "ag-grid-enterprise";
import "../css/app.css";
const toastr = useToastr();

export default {
    name: "XpplAppsApp",
    setup() {
        const store = useStore();
        const authStore = useAuthStore();
        const currentYear = new Date().getFullYear();
        return { store, authStore, currentYear };
    },

    data() {
        return {
            windowWidth: window.innerWidth,
            sidebar_size: "",
        };
    },

    computed: {
        layout() {
            if (this.store.dataLayout === "horizontal") {
                return this.windowWidth <= 1200 ? "vertical" : "horizontal";
            }
            return "vertical";
        },

        sidebarSize() {
            if (this.store.dataSidebarSize === "lg") {
                return this.windowWidth >= 768 && this.windowWidth <= 1200
                    ? "sm"
                    : "lg";
            } else if (this.store.dataSidebarSize === "sm") {
                return this.windowWidth < 768 ? "lg" : "sm";
            }
        },
    },

    watch: {
        layout(newLayout) {
            document.documentElement.setAttribute("data-layout", newLayout);
        },

        sidebarSize(newSize) {
            document.documentElement.setAttribute("data-sidebar-size", newSize);

            // sidebar size.
            if (this.windowWidth < 768 && newSize === "lg") {
                this.sidebar_size = "sm";
            } else {
                this.sidebar_size = newSize;
            }
        },
    },

    mounted() {
        window.addEventListener("resize", this.handleResize);
        // Set initial attributes on mount
        this.$nextTick(() => {
            // Ensure DOM is rendered
            document.documentElement.setAttribute("data-layout", this.layout);
            document.documentElement.setAttribute(
                "data-sidebar-size",
                this.sidebarSize
            );

            if (this.windowWidth < 769 && this.sidebarSize === "lg") {
                this.sidebar_size = "sm";
            } else {
                this.sidebar_size = this.sidebarSize;
            }
        });
    },

    beforeUnmounted() {
        window.removeEventListener("resize", this.handleResize);
    },

    methods: {
        handleResize() {
            this.windowWidth = window.innerWidth;
        },

        logout() {
            axios
                .get("api/logout", {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                })
                .then((response) => {
                    if (response.data.success) {
                        this.$router.push("/login");
                        localStorage.removeItem("token");
                        localStorage.removeItem("user");
                        this.authStore.removeToken();
                        this.authStore.removeUser();
                    } else {
                        toastr.error(response.message);
                    }
                })
                .catch((error) => {
                    console.log(error.response.status);
                    if (
                        error.response.status === 500 ||
                        error.response.status === 401
                    ) {
                        this.authStore.removeToken();
                        localStorage.removeItem("token");
                        this.$router.push("/login");
                    }
                });
        },

        fullscreen() {
            document.body.classList.toggle("fullscreen-enable"),
                document.fullscreenElement ||
                    document.mozFullScreenElement ||
                    document.webkitFullscreenElement
                    ? document.cancelFullScreen
                        ? document.cancelFullScreen()
                        : document.mozCancelFullScreen
                            ? document.mozCancelFullScreen()
                            : document.webkitCancelFullScreen &&
                            document.webkitCancelFullScreen()
                    : document.documentElement.requestFullscreen
                        ? document.documentElement.requestFullscreen()
                        : document.documentElement.mozRequestFullScreen
                            ? document.documentElement.mozRequestFullScreen()
                            : document.documentElement.webkitRequestFullscreen &&
                            document.documentElement.webkitRequestFullscreen(
                                Element.ALLOW_KEYBOARD_INPUT
                            );
        },

        schemeMode() {
            document.documentElement.getAttribute("data-bs-theme") == "light"
                ? document.documentElement.setAttribute("data-bs-theme", "dark")
                : document.documentElement.setAttribute(
                    "data-bs-theme",
                    "light"
                );
        },

        sidebarCollapse() {
            this.sidebar_size = "sm";
            document.documentElement.setAttribute("data-sidebar-size", "sm");
            this.store.setCustomizer("data-sidebar-size", "sm");

            // Old script
            // if (window.innerWidth < 768) {
            //   document.documentElement.setAttribute("data-layout", "vertical")
            //   document.documentElement.setAttribute("data-sidebar-size", "lg");
            //   document.body.classList.add(
            //     "twocolumn-panel",
            //     "vertical-sidebar-enable"
            //   );
            // } else {
            //   document.documentElement.getAttribute("data-sidebar-size") == "lg" ? document.documentElement.setAttribute("data-sidebar-size", "sm") : document.documentElement.setAttribute("data-sidebar-size", "lg");
            // }
        },

        sidebarExpand() {
            if (this.windowWidth < 768) {
                document.body.classList.add(
                    "twocolumn-panel",
                    "vertical-sidebar-enable"
                );
            } else {
                this.sidebar_size = "lg";
                document.documentElement.setAttribute(
                    "data-sidebar-size",
                    "lg"
                );
                this.store.setCustomizer("data-sidebar-size", "lg");
            }
        },

        language(value) {
            this.$i18n.locale = value;
            this.store.lang = value;
        },
    },

    created() {
        this.$i18n.locale = this.store.lang;
        this.sidebarSize = this.store.dataSidebarSize;
    },
};
</script>
<style src="@vueform/multiselect/themes/default.css"></style>
