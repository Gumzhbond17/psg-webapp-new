<template>
    <!-- Language -->
    <div class="d-flex me-5">
        <div class="ms-auto header-item">
            <button
                type="button"
                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                title="Click to change language"
                @click="language(store.lang == 'en' ? 'la' : 'en')"
            >
                <img
                    id="header-lang-img"
                    :src="'/assets/images/flags/' + store.lang + '.svg'"
                    alt="no"
                    height="20"
                    class="rounded"
                />
            </button>
            <!-- <button type="button"
                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img id="header-lang-img" :src="'/assets/images/flags/' +
                    this.store.lang +
                    '.svg'
                    " alt="no" height="20" class="rounded" />
            </button> -->
            <!-- <div class="dropdown-menu dropdown-menu-end" style="">
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="la" title="Lao"
                    @click="language('la')">
                    <img src="/public/assets/images/flags/la.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">ພາສາລາວ</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="en"
                    title="English" @click="language('en')">
                    <img src="/public/assets/images/flags/en.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">English</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2 disabled" data-lang="th"
                    title="Thai" @click="language('th')">
                    <img src="/public/assets/images/flags/th.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">ภาษาไทย</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2 disabled" data-lang="vn"
                    title="Vietnamese" @click="language('vn')">
                    <img src="/public/assets/images/flags/vn.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">Tiếng Việt</span>
                </a>
            </div> -->
        </div>
    </div>
    <div class="auth-page-wrapper pt-5">
        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mb-4 text-white-50">
                            <div>
                                <img
                                    src="/public/assets/images/psgsm.png"
                                    alt=""
                                    height="100"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4 card-bg-fill">
                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <!-- <h3 class="text-primary">ຍິນດີຕ້ອນຮັບ</h3> -->
                                    <h3 class="text-primary">
                                        {{ $t("welcome") }}
                                    </h3>
                                    <p class="text-muted">
                                        {{ $t("sign-in-to-webapp") }}
                                    </p>
                                </div>
                                <div class="p-2 mt-4">
                                    <div class="mb-3">
                                        <label
                                            for="email"
                                            class="form-label text-capitalize"
                                            >{{ $t("email") }}</label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="email"
                                            :placeholder="
                                                $t('enter') + $t('email')
                                            "
                                            v-model.trim="email"
                                        />
                                        <div
                                            v-if="errors && errors.email"
                                            class="text-danger fs-12"
                                        >
                                            {{ errors.email[0] }}
                                        </div>
                                        <div
                                            v-if="incorrect"
                                            class="text-danger fs-12"
                                        >
                                            {{ $t("user-or-pass-is-fault") }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            class="form-label text-capitalize"
                                            for="password-input"
                                            >{{ $t("password") }}</label
                                        >
                                        <div
                                            class="position-relative auth-pass-inputgroup"
                                        >
                                            <input
                                                type="password"
                                                class="form-control pe-5 password-input"
                                                :placeholder="
                                                    $t('enter') + $t('password')
                                                "
                                                id="password-input"
                                                v-model.trim="password"
                                                @keydown.enter="login()"
                                            />
                                            <button
                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                type="button"
                                                id="password-addon"
                                                @click="
                                                    store.showPassword(
                                                        '#password-input'
                                                    )
                                                "
                                            >
                                                <i
                                                    class="ri-eye-fill align-middle"
                                                ></i>
                                            </button>
                                            <div
                                                v-if="errors && errors.password"
                                                class="text-danger fs-12"
                                            >
                                                {{ errors.password[0] }}
                                            </div>
                                            <div
                                                v-if="incorrect"
                                                class="text-danger fs-12"
                                            >
                                                {{
                                                    $t("user-or-pass-is-fault")
                                                }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            value=""
                                            id="auth-remember-check"
                                            v-model="rememberMe"
                                        />
                                        <label
                                            class="form-check-label"
                                            for="auth-remember-check"
                                            >{{ $t("remember-me") }}</label
                                        >
                                    </div>
                                    <div class="mt-4 mb-4">
                                        <button
                                            type="button"
                                            class="btn btn-success btn-animation waves-effect w-100"
                                            @click="login()"
                                        >
                                            {{ $t("signin") }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <p class="mb-0">
                                {{ $t("no-account") }}
                                <router-link
                                    to="/register"
                                    class="fw-semibold text-primary text-decoration-underline"
                                    >{{ $t("signup") }}</router-link
                                >
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                {{ $t("copyright") }} © 2025
                                <i class="mdi mdi-heart text-danger"></i>
                                {{ $t("developed") }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<script>
import axios from "axios";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
import { useToastr } from "../toastr.js";
const toastr = useToastr();

export default {
    name: "PSG-App-Login",
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
        };
    },

    data() {
        return {
            email: "",
            password: "",
            rememberMe: "",
            errors: "",
            incorrect: "",
        };
    },

    mounted() {},

    methods: {
        login() {
            this.errors = "";
            this.incorrect = "";

            axios
                .post("api/login", {
                    email: this.email,
                    password: this.password,
                })
                .then((response) => {
                    if (response.data.success) {
                        toastr.success("ເຂົ້າສູ່ລະບົບໄດ້ສຳເລັດ");
                        localStorage.setItem("token", response.data.token);
                        localStorage.setItem(
                            "user",
                            JSON.stringify(response.data.loginData)
                        );
                        this.rememberMe == true
                            ? localStorage.setItem("remember-me", this.email)
                            : localStorage.removeItem("remember-me");
                        this.$router.push("/");
                        // window.location.reload();
                    } else {
                        this.incorrect = "ເກີດຂໍ້ຜິດພາດ! ບໍ່ສາມາດເຂົ້າລະບົບໄດ້";
                    }
                })
                .catch((error) => {
                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    }
                });
        },

        language(value) {
            this.$i18n.locale = value;
            this.store.lang = value;
        },
    },

    created() {
        localStorage.getItem("remember-me")
            ? ((this.email = localStorage.getItem("remember-me")),
              (this.rememberMe = true))
            : "";
        this.$i18n.locale = this.store.lang;
    },
};
</script>
