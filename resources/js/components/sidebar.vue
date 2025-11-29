<template>
    <div>
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img
                            src="/public/assets/images/psgn1.png"
                            alt
                            height="24"
                        />
                    </span>
                    <span class="logo-lg">
                        <img
                            src="/public/assets/images/psgn1.png"
                            alt
                            height="40"
                        />
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img
                            src="/public/assets/images/psgsm.png"
                            alt
                            height="24"
                        />
                    </span>
                    <span class="logo-lg">
                        <img
                            src="/public/assets/images/psgn1.png"
                            alt
                            height="40"
                        />
                    </span>
                </a>
                <button
                    type="button"
                    class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover"
                >
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <!-- Profile on sidebar -->
            <!-- <div class="dropdown sidebar-user m-1 rounded">
                <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-flex align-items-center gap-2">
                        <img class="rounded header-profile-user" src="/public/assets/images/users/avatar-1.jpg"
                            alt="Header Avatar" />
                        <span class="text-start">
                            <span class="d-block fw-medium sidebar-user-name-text">Chamlong</span>
                            <span class="d-block fs-14 sidebar-user-name-sub-text">
                                <i class="ri ri-circle-fill fs-10 text-success align-baseline"></i>
                                <span class="align-middle">Online</span>
                            </span>
                        </span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <h6 class="dropdown-header">Welcome Anna!</h6>
                    <a class="dropdown-item" href="pages-profile.html">
                        <i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Profile</span>
                    </a>
                    <a class="dropdown-item" href="apps-chat.html">
                        <i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Messages</span>
                    </a>
                    <a class="dropdown-item" href="apps-tasks-kanban.html">
                        <i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Taskboard</span>
                    </a>
                    <a class="dropdown-item" href="pages-faqs.html">
                        <i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Help</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="pages-profile.html">
                        <i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">
                            Balance :
                            <b>$5971.67</b>
                        </span>
                    </a>
                    <a class="dropdown-item" href="pages-profile-settings.html">
                        <span class="badge bg-success-subtle text-success mt-1 float-end">New</span>
                        <i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Settings</span>
                    </a>
                    <a class="dropdown-item" href="auth-lockscreen-basic.html">
                        <i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle">Lock screen</span>
                    </a>
                    <a class="dropdown-item" href="auth-logout-basic.html">
                        <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i>
                        <span class="align-middle" data-key="t-logout">Logout</span>
                    </a>
                </div>
            </div> -->

            <!-- Menu -->
            <div id="scrollbar">
                <div class="container-fluid">
                    <div id="two-column-menu"></div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title">
                            <span data-key="t-menu" class="pb-0">{{
                                $t("menu")
                            }}</span>
                        </li>
                        <li class="nav-item">
                            <router-link
                                class="nav-link menu-link active"
                                id="m-menu-1"
                                to="/"
                                @click="singleMenu('m-menu-1')"
                            >
                                <i class="ri-home-4-line"></i>
                                <span>{{ $t("home") }}</span>
                            </router-link>
                        </li>

                        <!-- <li v-if="auth.M01 == '1'" class="menu-title d-none">
                            <i class="ri-more-fill"></i>
                            <span data-key="t-components" class="pb-0">ຂໍ້ມູນຜົນກະທົບແລວສາຍສົ່ງ 500KW-XTPPL</span>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="widgets.html">
                                <i class="ri-account-circle-line"></i>
                                <span data-key="t-widgets"
                                    >ຂໍ້ມູນຜູ້ຖືກກະທົບ</span
                                >
                            </a>
                        </li>
                        <li class="nav-item">
                            <router-link
                                class="nav-link menu-link"
                                to="/cemetery_sacred"
                            >
                                <i class="ri-map-pin-line"></i>
                                <span data-key="t-widgets"
                                    >ຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ</span
                                >
                            </router-link>
                        </li>

                        <li v-if="auth.M01S08 == '1'" class="nav-item">
                            <router-link
                                id="m-menu-10"
                                class="nav-link menu-link"
                                to="/setting"
                                @click="mobileMode('m-menu-10')"
                            >
                                <i class="ri-settings-3-line"></i>
                                <span data-key="t-widgets"
                                    >ຈັດການຂໍ້ມູນລະບົບ</span
                                >
                            </router-link>
                        </li> -->

                        <!-- XTPPL menu -->
                        <li v-if="auth.M01 == '1'" class="nav-item">
                            <a
                                id="m-menu-2"
                                class="nav-link menu-link collapsed"
                                href="#xekong"
                                data-bs-toggle="collapse"
                                role="button"
                                aria-expanded="false"
                                @click="onMenuClick()"
                            >
                                <i class="ri-map-pin-line"></i>
                                <span data-key="t-multi-level">{{
                                    $t("menu-xtppl-project")
                                }}</span>
                            </a>
                            <div
                                class="menu-dropdown collapse"
                                id="xekong"
                                style
                            >
                                <ul class="nav nav-sm flex-column">
                                    <li
                                        v-if="auth.M01S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-2')"
                                    >
                                        <router-link
                                            to="/affected-name"
                                            class="nav-link"
                                            >{{
                                                $t("menu-affected-data")
                                            }}</router-link
                                        >
                                    </li>
                                    <li
                                        v-if="auth.M01S06 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-2')"
                                    >
                                        <router-link
                                            to="/cemetery-sacred"
                                            class="nav-link"
                                            >{{
                                                $t("menu-cemetery")
                                            }}</router-link
                                        >
                                    </li>
                                    <li
                                        v-if="auth.M01S09 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-2')"
                                    >
                                        <router-link
                                            to="/forest-reserves"
                                            class="nav-link"
                                            >{{
                                                $t("menu-forest-reserves")
                                            }}</router-link
                                        >
                                    </li>
                                    <li
                                        v-if="auth.M01S07 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-2')"
                                    >
                                        <router-link
                                            to="/setting"
                                            class="nav-link"
                                            >{{
                                                $t("menu-setting")
                                            }}</router-link
                                        >
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Finance and Accounting -->
                        <li class="menu-title d-none">
                            <i class="ri-more-fill"></i>
                            <span data-key="t-components" class="pb-0">{{
                                $t("fa-dept")
                            }}</span>
                        </li>
                        <!-- <li  class="nav-item">
                            <router-link
                                id="m-menu-5"
                                class="nav-link menu-link"
                                to="/fa-payment-record"
                                @click="singleMenu('m-menu-5')"

                            >
                                <i class="ri-file-copy-2-line"></i>
                                <span data-key="t-widgets"
                                    >{{ $t("payment-record") }}</span
                                >
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                class="nav-link menu-link"
                                to="/fa-payment-record"
                            >
                                <i class="ri-list-check"></i>
                                <span data-key="t-widgets">{{ $t("dropdown-code") }}</span>
                            </router-link>
                        </li> -->

                        <!-- Finance and Accounting -->
                        <li v-if="auth.M04 == '1'" class="nav-item">
                            <a
                                class="nav-link menu-link"
                                id="m-menu-6"
                                href="#finance-accounting"
                                data-bs-toggle="collapse"
                                role="button"
                                aria-expanded="false"
                                @click="onMenuClick()"
                            >
                                <i class="ri-money-dollar-circle-line"></i>
                                <span>{{ $t("fa-dept") }}</span>
                            </a>
                            <div
                                class="collapse menu-dropdown"
                                id="finance-accounting"
                                style
                            >
                                <ul class="nav nav-sm flex-column">
                                    <li
                                        v-if="auth.M04S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-6')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/fa-payment"
                                            >{{
                                                $t("payment-record")
                                            }}</router-link
                                        >
                                    </li>
                                    <!-- <li
                                        v-if="auth.M04S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-6')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/fa-payment-record"
                                            >{{
                                                $t("payment-record")
                                            }}-2</router-link
                                        >
                                    </li> -->
                                    <!-- <li
                                        v-if="auth.M04S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-6')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/fa-payment-records"
                                            >{{
                                                $t("payment-record")
                                            }}-3</router-link
                                        >
                                    </li> -->
                                    <li
                                        v-if="auth.M04S02 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-6')"
                                    >
                                        <router-link class="nav-link" to="/">{{
                                            $t("dropdown-code")
                                        }}</router-link>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="menu-title d-none">
                            <i class="ri-more-fill"></i>
                            <span data-key="t-components" class="pb-0">{{
                                $t("setting")
                            }}</span>
                        </li>

                        <!-- Authorization -->
                        <li v-if="auth.M02 == '1'" class="nav-item">
                            <a
                                class="nav-link menu-link"
                                id="m-menu-8"
                                href="#authorizations"
                                data-bs-toggle="collapse"
                                role="button"
                                aria-expanded="false"
                                @click="onMenuClick()"
                            >
                                <i class="ri-lock-unlock-line"></i>
                                <span>{{ $t("menu-role-permission") }}</span>
                            </a>
                            <div
                                class="collapse menu-dropdown"
                                id="authorizations"
                            >
                                <ul class="nav nav-sm flex-column">
                                    <li
                                        v-if="auth.M02S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-8')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/authorise"
                                            >{{
                                                $t("submenu-role-permission")
                                            }}</router-link
                                        >
                                    </li>
                                    <li
                                        v-if="auth.M02S06 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-8')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/fa-authorise"
                                            >{{ $t('fa-authorise') }}</router-link
                                        >
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- Admin Menu -->
                        <li v-if="auth.M03 == '1'" class="nav-item">
                            <a
                                class="nav-link menu-link"
                                id="m-menu-9"
                                href="#admin-menu"
                                data-bs-toggle="collapse"
                                role="button"
                                aria-expanded="false"
                                @click="onMenuClick()"
                            >
                                <i class="ri-macbook-line"></i>
                                <span>{{ $t("menu-administration") }}</span>
                            </a>
                            <div class="collapse menu-dropdown" id="admin-menu">
                                <ul class="nav nav-sm flex-column">
                                    <li
                                        v-if="auth.M03S01 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-9')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/admin-menu"
                                            >{{
                                                $t("submenu-manage-menu")
                                            }}</router-link
                                        >
                                    </li>
                                    <li
                                        v-if="auth.M03S02 == '1'"
                                        class="nav-item"
                                        @click="mobileMode('m-menu-9')"
                                    >
                                        <router-link
                                            class="nav-link"
                                            to="/admin-email-register"
                                            >{{
                                                $t("submenu-manage-user")
                                            }}</router-link
                                        >
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-background"></div>
        </div>
        <div class="vertical-overlay" @click="mobileMode"></div>
    </div>
</template>

<script>
import axios from "axios";
import { useAuthStore } from "../stores/auth.js";
import { useGlobalParamStore } from "../stores/globalParam";

export default {
    name: "XpplAppSidebar",
    setup() {
        return {
            authStore: useAuthStore(),
            globalParamStore: useGlobalParamStore(),
        };
    },

    data() {
        return {
            auth: [],
        };
    },

    mounted() {},

    methods: {
        authAccess() {
            axios
                .get("/api/auth/auth-access", {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                })
                .then((response) => {
                    this.auth = response.data[0];
                    // this.globalParamStore.setAuthAccess(this.auth);
                })
                .catch((error) => {
                    console.log(error);
                    if (error.response.status == 401) {
                        this.authStore.removeToken();
                        this.authStore.removeUser();
                        localStorage.removeItem("token");
                        localStorage.removeItem("user");
                        this.$router.push("/login");
                    }
                });
        },

        mobileMode(id) {
            document.body.classList.remove("vertical-sidebar-enable");

            const elements = document.querySelectorAll('[id^="m-menu-"]');
            elements.forEach((e) => {
                e.classList.remove("active");
            });

            const e = document.querySelectorAll(".nav-link.menu-link.active");
            Array.from(e).forEach(function (e) {
                e.classList.remove("active");
            });

            document.getElementById(id).classList.add("active");
        },

        singleMenu(id) {
            let c = document.querySelectorAll(".navbar-nav .collapse");
            Array.from(c).forEach(function (c) {
                c.classList.remove("show");
            });

            let e = document.querySelectorAll(".nav-link.menu-link");
            Array.from(e).forEach(function (e) {
                e.hasAttribute("aria-expanded") &&
                    e.setAttribute("aria-expanded", "false");
            });

            const elements = document.querySelectorAll('[id^="m-menu-"]');
            elements.forEach((e) => {
                e.classList.remove("active");
            });
            document.getElementById(id).classList.add("active");
            document.body.classList.remove("vertical-sidebar-enable");

            // console.log(e)
        },

        onMenuClick() {
            // const ids = ["dashboard", "adminTask", "hotel", "fuel"];
            // ids.forEach((element) => {
            //   if (element != id) {
            //     document.getElementById(element).classList.remove("show");
            //     document.querySelector("a[href='#" + element + "']").setAttribute("aria-expanded", "false");
            //   }
            // });

            var e;
            document.querySelectorAll(".navbar-nav .collapse") &&
                ((e = document.querySelectorAll(".navbar-nav .collapse")),
                Array.from(e).forEach(function (t) {
                    var a = new bootstrap.Collapse(t, { toggle: !1 });
                    t.addEventListener("show.bs.collapse", function (e) {
                        e.stopPropagation();
                        var e = t.parentElement.closest(".collapse");
                        e
                            ? ((e = e.querySelectorAll(".collapse")),
                              Array.from(e).forEach(function (e) {
                                  e = bootstrap.Collapse.getInstance(e);
                                  e !== a && e.hide();
                              }))
                            : ((e = (function (e) {
                                  for (
                                      var t = [], a = e.parentNode.firstChild;
                                      a;

                                  )
                                      1 === a.nodeType && a !== e && t.push(a),
                                          (a = a.nextSibling);
                                  return t;
                              })(t.parentElement)),
                              Array.from(e).forEach(function (e) {
                                  2 < e.childNodes.length &&
                                      e.firstElementChild.setAttribute(
                                          "aria-expanded",
                                          "false"
                                      );
                                  e = e.querySelectorAll("*[id]");
                                  Array.from(e).forEach(function (e) {
                                      e.classList.remove("show"),
                                          2 < e.childNodes.length &&
                                              ((e =
                                                  e.querySelectorAll(
                                                      "ul li a"
                                                  )),
                                              Array.from(e).forEach(function (
                                                  e
                                              ) {
                                                  e.hasAttribute(
                                                      "aria-expanded"
                                                  ) &&
                                                      e.setAttribute(
                                                          "aria-expanded",
                                                          "false"
                                                      );
                                              }));
                                  });
                              }));
                    }),
                        t.addEventListener("hide.bs.collapse", function (e) {
                            e.stopPropagation();
                            e = t.querySelectorAll(".collapse");
                            Array.from(e).forEach(function (e) {
                                (childCollapseInstance =
                                    bootstrap.Collapse.getInstance(e)).hide();
                            });
                        });
                }));
        },
    },

    created() {
        if (this.authStore.getToken) {
            this.authAccess();
        }
    },
};
</script>

<style>
*::-webkit-scrollbar {
    width: 6px;
    height: 6px;
    transition: 0.3s background;
}

::-webkit-scrollbar-thumb {
    background: #e1e6f1;
    /* border-bottom-left-radius: 10px;
  border-bottom-right-radius: 10px;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px; */
}

.vel-modal {
    background: rgb(0 0 0 / 90%) !important;
}
</style>
