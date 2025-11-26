<template>
    <div>
        <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="profile-edit-offcanvas"
            data-bs-backdrop="static">
            <div class="d-flex align-items-center bg-success bg-gradient p-3 offcanvas-header">
                <h5 class="m-0 me-2 text-white"><i class="ri-user-settings-line me-2"></i>{{ $t('edit-profile') }}</h5>
                <button type="button" class="btn-close btn-close-white ms-auto" id="customizerclose-btn"
                    data-bs-dismiss="offcanvas" aria-label="Close" @click="loading"></button>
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
                                                    <div class="text-center">
                                                        <div
                                                            class="profile-user position-relative d-inline-block mx-auto mb-4">
                                                            <img :src="displayPhoto"
                                                                class="rounded-circle avatar-xl img-thumbnail user-profile-image material-shadow cursor-pointer"
                                                                alt="" @click="newPhoto" title="ເລືອກຮູບ" />
                                                            <div class="avatar-xs p-0 rounded-circle profile-photo-edit"
                                                                title="ເລືອກຮູບ">
                                                                <input id="profile-img-file-input" type="file"
                                                                    class="profile-img-file-input" ref="photoFile"
                                                                    accept="image/*" @change="selectedPhoto" />
                                                                <label for="profile-img-file-input"
                                                                    class="profile-photo-edit avatar-xs">
                                                                    <span
                                                                        class="avatar-title rounded-circle bg-light text-body material-shadow">
                                                                        <i class="ri-image-fill"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('name') }} <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('name')"
                                                        v-model.trim="profileForm.name" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('surname') }}</label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('surname')"
                                                        v-model.trim="profileForm.surname" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('company') }} <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('company')"
                                                        v-model.trim="profileForm.company" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('department') }} <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('department')"
                                                        v-model.trim="profileForm.department" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('position') }}</label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('position')"
                                                        v-model.trim="profileForm.position" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('phone-number') }} <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('phone-number')"
                                                        v-model.trim="profileForm.phone" />
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">{{ $t('office') }} <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        :placeholder="$t('enter') + $t('office')"
                                                        v-model.trim="profileForm.office" />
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
                        <div class="simplebar-scrollbar" style="
                height: 232px;
                transform: translate3d(0px, 0px, 0px);
                display: block;
              "></div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-3 text-center">
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn btn-success w-100" id="reset-layout"
                            :class="profileFormValidation" @click="updateProfile">
                            <i class="ri-save-3-fill me-2"></i>{{ $t('save-changes') }}
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-light w-100" id="reset-layout" data-bs-dismiss="offcanvas"
                            @click="loading">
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
    name: "PSG-App-ProfileEdit",
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
        };
    },

    data() {
        return {
            profileForm: {
                id: "",
                name: "",
                surname: "",
                company: "",
                department: "",
                position: "",
                phone: "",
                avatar: "",
                office: "",
            },

            displayPhoto:
                window.location.origin + "/assets/images/users/avatar-1.jpg",
        };
    },

    mounted() { },

    computed: {
        profileFormValidation() {
            return this.profileForm.name &&
                this.profileForm.company &&
                this.profileForm.department &&
                this.profileForm.phone &&
                this.profileForm.office
                ? ""
                : "disabled";
        },
    },

    methods: {
        loading() {
            const user = JSON.parse(localStorage.getItem("user"));
            if (user) {
                user.avatar
                    ? (this.displayPhoto =
                        window.location.origin + "/assets/images/users/" + user.avatar)
                    : (this.displayPhoto =
                        window.location.origin + "/assets/images/users/avatar-1.jpg");

                Object.keys(this.profileForm).forEach((key) => {
                    this.profileForm[key] = user[key];
                });
            }
        },

        newPhoto() {
            this.$refs.photoFile.click();
        },

        language(value) {
            this.$i18n.locale = value;
            this.store.lang = value;
        },

        selectedPhoto(event) {
            this.profileForm.avatar = event.target.files[0];
            if (event.target.files[0]) {
                let reader = new FileReader();
                reader.readAsDataURL(this.profileForm.avatar);
                reader.addEventListener(
                    "load",
                    function () {
                        this.displayPhoto = reader.result;
                    }.bind(this),
                    false
                );
            }
        },

        async updateProfile() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                Object.keys(this.profileForm).forEach((key) => {
                    this.profileForm[key] && fd.append(key, this.profileForm[key]);
                });

                try {
                    const response = await axios.post("/api/auth/update_profile", fd, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    });
                    // update localstorage
                    const updated_user = await axios.get("/api/auth/me", {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    });

                    toastr.success("ແກ້ໄຂຂໍ້ມູນສຳເລັດແລ້ວ");
                    localStorage.setItem("user", JSON.stringify(updated_user.data));

                    window.location.reload();
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },
    },

    created() {
        this.loading();
        this.$i18n.locale = this.store.lang;
    },
};
</script>
