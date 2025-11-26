<template>
    <div>
        <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="password-change-offcanvas"
            data-bs-backdrop="static">
            <div class="d-flex align-items-center bg-danger bg-gradient p-3 offcanvas-header">
                <h5 class="m-0 me-2 text-white"><i class="ri-lock-unlock-line me-2"></i>{{ $t('change-password') }}</h5>
                <button type="button" class="btn-close btn-close-white ms-auto" id="customizerclose-btn"
                    data-bs-dismiss="offcanvas" aria-label="Close" @click="clearForm"></button>
            </div>

            <!-- <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="offcanvasScrollingLabel">
                    ແກ້ໄຂໂປຣໄຟລ໌
                </h5>
                <button
                    type="button"
                    class="btn-close text-reset"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
                ></button>
            </div> -->

            <div class="offcanvas-body p-0">
                <div data-simplebar class="h-100 simplebar-scrollable-y">
                    <div class="simplebar-wrapper" style="margin: 0px">
                        <div class="simplebar-height-auto-observer-wrapper">
                            <div class="simplebar-height-auto-observer"></div>
                        </div>
                        <div class="simplebar-mask">
                            <div class="simplebar-offset" style="right: 0px; bottom: 0px">
                                <div class="simplebar-content-wrapper" tabindex="0" role="region"
                                    aria-label="scrollable content" style="height: 100%; overflow: hidden scroll">
                                    <div class="simplebar-content" style="padding: 0px">
                                        <div class="p-4">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label class="form-label text-capitalize" for="password-input">{{
                                                        $t('current-password') }}</label>
                                                    <div class="position-relative auth-pass-inputgroup">
                                                        <input type="password" class="form-control pe-5 password-input"
                                                            :placeholder="$t('enter') + $t('current-password')"
                                                            id="password-input" v-model.trim="current_password"
                                                            @keyup.enter="changePassword" />
                                                        <button
                                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                            type="button" id="password-addon"
                                                            @click="store.showPassword('#password-input')">
                                                            <i class="ri-eye-fill align-middle"></i>
                                                        </button>
                                                        <div v-if="errors && errors.current_password"
                                                            class="text-danger fs-12">
                                                            {{ errors.current_password[0] }}
                                                        </div>
                                                        <div v-if="incorrect" class="text-danger fs-12">
                                                            {{ $t('old-password-incorrect') }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label text-capitalize" for="password-input">{{
                                                        $t('new-password') }}</label>
                                                    <div class="position-relative auth-pass-inputgroup">
                                                        <input type="password" class="form-control pe-5 password-input"
                                                            :placeholder="$t('enter') + $t('new-password')"
                                                            id="password-input2" v-model.trim="password"
                                                            @keyup.enter="changePassword" />
                                                        <button
                                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                            type="button" id="password-addon"
                                                            @click="store.showPassword('#password-input2')">
                                                            <i class="ri-eye-fill align-middle"></i>
                                                        </button>
                                                        <div v-if="errors && errors.password" class="text-danger fs-12">
                                                            {{ errors.password[0] }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label text-capitalize" for="password-input">{{
                                                        $t('confirm-password') }}</label>
                                                    <div class="position-relative auth-pass-inputgroup">
                                                        <input type="password" class="form-control pe-5 password-input"
                                                            :placeholder="$t('enter') + $t('confirm-password')"
                                                            id="password-input-confirm"
                                                            v-model.trim="password_confirmation"
                                                            @keyup.enter="changePassword" />
                                                        <button
                                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                            type="button" id="password-addon" @click="
                                                                store.showPassword('#password-input-confirm')
                                                                ">
                                                            <i class="ri-eye-fill align-middle"></i>
                                                        </button>
                                                        <div v-if="errors && errors.password" class="text-danger fs-12">
                                                            {{ errors.password[0] }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="simplebar-placeholder" style="width: 400px; height: 2960px"></div>
                    </div>
                    <div class="simplebar-track simplebar-horizontal" style="visibility: hidden">
                        <div class="simplebar-scrollbar" style="width: 0px; display: none"></div>
                    </div>
                    <div class="simplebar-track simplebar-vertical" style="visibility: visible">
                        <div class="simplebar-scrollbar" style="height: 232px; transform: translate3d(0px, 0px, 0px); display: block;"></div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-3 text-center">
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn btn-danger w-100" @click="changePassword">
                            <i class="ri-save-3-fill me-2"></i>{{ $t('save-changes') }}
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="offcanvas" @click="clearForm">
                            <i class="ri-close-circle-fill me-2"></i>{{ $t('close-btn') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";

import { useToastr } from "../toastr.js";
const toastr = useToastr();

export default {
    name: "password_change",
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
        };
    },

    data() {
        return {
            current_password: "",
            password: "",
            password_confirmation: "",

            errors: "",
            incorrect: "",
        };
    },

    methods: {
        clearForm() {
            this.current_password = "";
            this.password = "";
            this.password_confirmation = "";
            this.errors = "";
            this.incorrect = "";

            document
                .querySelectorAll(
                    "#password-input, #password-input2, #password-input-confirm"
                )
                .forEach((el) => el.setAttribute("type", "password"));

            // document
            //     .querySelectorAll(
            //         "#password-input, #password-input2, #password-input-confirm"
            //     )
            //     .forEach((el) =>
            //         el.setAttribute(
            //             "type",
            //             el.getAttribute("type") === "password"
            //                 ? "text"
            //                 : "password"
            //         )
            //     );
        },

        async changePassword() {
            this.errors = "";
            this.incorrect = "";
            this.check = "";

            try {
                const response = await axios.post(
                    "/api/auth/change_password",
                    {
                        current_password: this.current_password,
                        password: this.password,
                        password_confirmation: this.password_confirmation,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (response.data.success) {
                    const confirm = window.confirm(
                        `ທ່ານຕ້ອງການປ່ຽນລະຫັດຜ່ານໃໝ່ແທ້ບໍ່?\nລະຫັດຜ່ານໃໝ່ແມ່ນຂອງທ່ານແມ່ນ: ${this.password}`
                    );
                    if (confirm) {
                        this.confirmChangePassword();
                    }
                } else {
                    this.incorrect = response.data.message;
                }
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                }
            }
        },

        async confirmChangePassword() {
            try {
                const response = await axios.post(
                    "/api/auth/confirm_change_password",
                    {
                        current_password: this.current_password,
                        password: this.password,
                        password_confirmation: this.password_confirmation,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (response.data.success) {
                    toastr.success("ປ່ຽນລະຫັດຜ່ານສຳເລັດແລ້ວ");
                    window.location.reload();
                } else {
                    this.incorrect = response.data.message;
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
        // this.loading();
        this.$i18n.locale = this.store.lang;
    },
};
</script>
