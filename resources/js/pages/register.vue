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
            <!-- <div class="dropdown ms-auto topbar-head-dropdown header-item">
            <button type="button"
                class="btn btn-icon btn-topbar material-shadow-none btn-ghost-secondary rounded-circle"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img id="header-lang-img" :src="'/assets/images/flags/' +
                    this.store.lang +
                    '.svg'
                    " alt="no" height="20" class="rounded" />
            </button>
            <div class="dropdown-menu dropdown-menu-end" style="">
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="sp" title="Lao"
                    @click="language('la')">
                    <img src="/public/assets/images/flags/la.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">ພາສາລາວ</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="en"
                    title="English" @click="language('en')">
                    <img src="/public/assets/images/flags/en.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">English</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="gr"
                    title="Thai" @click="language('th')">
                    <img src="/public/assets/images/flags/th.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">ภาษาไทย</span>
                </a>
                <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="it"
                    title="Vietnamese" @click="language('vn')">
                    <img src="/public/assets/images/flags/vn.svg" alt="user-image" class="me-2 rounded" height="18" />
                    <span class="align-middle">Tiếng Việt</span>
                </a>
            </div> -->
        </div>
    </div>
    <div class="auth-page-wrapper pt-5">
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
                                    <h4 class="text-primary">
                                        {{ $t("register") }}
                                    </h4>
                                    <p class="text-muted">
                                        {{ $t("create-account") }}
                                    </p>
                                </div>
                                <div class="p-2 mt-4">
                                    <div class="mb-3">
                                        <label
                                            for="useremail"
                                            class="form-label text-capitalize"
                                            >{{ $t("email") }}</label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="useremail"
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
                                        <div
                                            v-if="check"
                                            class="text-danger fs-12"
                                        >
                                            {{ check }}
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
                                                id="password-input2"
                                                v-model.trim="password"
                                            />
                                            <button
                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                type="button"
                                                id="password-addon"
                                                @click="
                                                    store.showPassword(
                                                        '#password-input2'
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
                                    <div class="mb-3">
                                        <label
                                            class="form-label text-capitalize"
                                            for="password-input"
                                            >{{ $t("confirm-password") }}</label
                                        >
                                        <div
                                            class="position-relative auth-pass-inputgroup"
                                        >
                                            <input
                                                type="password"
                                                class="form-control pe-5 password-input"
                                                :placeholder="
                                                    $t('enter') +
                                                    $t('confirm-password')
                                                "
                                                id="password-input-confirm"
                                                v-model.trim="
                                                    password_confirmation
                                                "
                                                @keydown.enter="register()"
                                            />
                                            <button
                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                type="button"
                                                id="password-addon"
                                                @click="
                                                    store.showPassword(
                                                        '#password-input-confirm'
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

                                    <div class="mt-4 mb-4">
                                        <button
                                            type="button"
                                            class="btn btn-secondary btn-animation waves-effect w-100"
                                            @click="register()"
                                        >
                                            {{ $t("signup") }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                            <p class="mb-0">
                                {{ $t("have-account") }} ?
                                <router-link
                                    to="/login"
                                    class="fw-semibold text-primary text-decoration-underline"
                                    >{{ $t("signin") }}</router-link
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
import { useToastr } from "../toastr.js";
const toastr = useToastr();

export default {
    name: "PSG-App-Register",
    setup() {
        const store = useStore();
        return { store };
    },

    data() {
        return {
            email: "",
            password: "",
            password_confirmation: "",
            errors: "",
            incorrect: "",
            check: "",
        };
    },

    mounted() {},

    methods: {
        async register() {
            this.errors = "";
            this.incorrect = "";
            this.check = "";

            try {
                const response = await axios.post("api/register", {
                    email: this.email,
                    password: this.password,
                    password_confirmation: this.password_confirmation,
                });

                if (response.data.success) {
                    localStorage.setItem("remember-me", this.email);
                    this.$router.push("/login");
                    toastr.success("Sign up succesfully!");
                } else {
                    this.check = response.data.message;
                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                }
            }
        },
        language(value) {
            this.$i18n.locale = value;
            this.store.lang = value;
        },
    },
    created() {
        this.$i18n.locale = this.store.lang;
    },
};
</script>
