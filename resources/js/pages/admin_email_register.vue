<template>
    <div>
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                    <h4 class="mb-sm-0">{{ $t('email-registered') }}</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="javascript: void(0);">{{ $t('menu-administration') }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $t('email') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-0 pb-0">
                <div class="row g-4 align-items-center">
                    <div class="col-sm-3">
                        <form class="app-search d-md-block py-0 ps-0">
                            <div class="position-relative">
                                <input type="text" class="form-control" :placeholder="$t('search')" v-model="search"
                                    @input="onSearch" />
                                <span class="ri-search-line search-icon search-widget-icon fs-14"></span>
                                <span
                                    class="mdi mdi-close-circle search-widget-icon search-widget-icon-close cursor-pointer d-none"
                                    id="search-close" @click="searchClear"></span>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-auto ms-auto">
                        <div class="hstack gap-2">
                            <button type="button" class="btn btn-soft-info add-btn" id="create-btn" @click="newEmail">
                                <i class="ri-add-line align-bottom me-1"></i>
                                {{ $t('add') }}
                            </button>
                            <button class="btn btn-soft-info btn-icon" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="ri-more-2-fill"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdownmenu-secondary">
                                <li>
                                    <a class="dropdown-item disabled" id="tool-1" href="javascript:void(0)"
                                        @click="editEmail"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                        {{ $t('edit') }}</a>
                                </li>
                                <li>
                                    <a class="dropdown-item disabled" id="tool-2" href="javascript:void(0)"
                                        data-bs-toggle="modal" data-bs-target="#delete-modal"><i
                                            class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
                                        {{ $t('delete') }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ag-custom-grid p-3">
                <ag-grid-vue style="height: calc(100vh - 15.5rem)" class="ag-theme-quartz" :columnDefs="columnDefs"
                    :rowData="emailList" :defaultColDef="defaultColDef" :suppressMenuHide="false"
                    :suppressCellFocus="true" animateRows="false" rowSelection="single" @rowClicked="cellCicked"
                    @cell-double-clicked="editEmail"></ag-grid-vue>
            </div>
        </div>

        <!-- Email Form Modal -->
        <div class="modal fade zoomIn" id="email-modal" data-bs-keyboard="false" tabindex="-1" aria-modal="true"
            role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="actMode == 'add'" class="modal-title">
                            {{ $t('add-email')}}
                        </h5>
                        <h5 v-if="actMode == 'edit'" class="modal-title">
                            {{ $t('edit-email')}}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">{{ $t('name') }}
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('name')"
                                    v-model.trim="emailForm.name" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">{{ $t('surname') }} </label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('surname')"
                                    v-model.trim="emailForm.surname" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ $t('email') }}
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('email')"
                                    v-model.trim="emailForm.email" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ $t('position') }} </label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('position')"
                                    v-model.trim="emailForm.position" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ $t('department') }} </label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('department')"
                                    v-model.trim="emailForm.dept" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">{{ $t('company') }}/{{ $t('office') }}
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('company') + $t('office')"
                                    v-model.trim="emailForm.office" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ $t('phone-number') }} </label>
                                <input type="text" class="form-control" :placeholder="$t('enter') + $t('phone-number')"
                                    v-model.trim="emailForm.phone" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="display: block">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                {{ $t('cancel') }}
                            </button>
                            <button v-if="actMode == 'add'" type="button" class="btn btn-success" :class="emailFormDis"
                                @click="addEmail">
                                {{ $t('save') }}
                            </button>
                            <button v-if="actMode == 'edit'" type="button" class="btn btn-success" :class="emailFormDis"
                                @click="updEmail">
                                {{ $t('save-changes') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade zoomIn" id="delete-modal" data-bs-keyboard="false" tabindex="-1" aria-modal="true"
            role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body text-center p-5">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#405189,secondary:#f06548" style="width: 90px; height: 90px"></lord-icon>
                        <div class="text-center">
                            <h4 class="fs-semibold">
                                {{ $t('asking') }}
                            </h4>
                            <p class="text-muted fs-14 mb-4 pt-1">
                                {{ $t('asking-message-delete') }}
                            </p>
                            <div class="hstack gap-2 justify-content-center remove">
                                <button class="btn btn-light" data-bs-dismiss="modal">
                                    {{ $t('cancle') }}
                                </button>
                                <button class="btn btn-soft-danger" @click="delConfirm">
                                    {{ $t('yes-delete') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import { AgGridVue } from "ag-grid-vue3";
import { useAuthStore } from "../stores/auth.js";
import { useToastr } from "../toastr.js";
const toastr = useToastr();

export default {
    name: "XpplAppAdminEmailRegister",
    components: { AgGridVue },
    setup() {
        const authStore = useAuthStore();
        return { authStore };
    },

    data() {
        return {
            columnDefs: [
                {
                    headerName: this.$t('no.'),
                    maxWidth: 80,
                    valueGetter: (params) => {
                        return params.node.rowIndex + 1;
                    },
                },
                {
                    headerName: "ID",
                    field: "id",
                    maxWidth: 50,
                    filter: "agSetColumnFilter",
                    hide: true,
                },
                {
                    headerName: this.$t('name'),
                    field: "name",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('surname'),
                    field: "surname",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('email'),
                    field: "email",
                    minWidth: 300,
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('username'),
                    field: "username",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('position'),
                    field: "position",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('department'),
                    field: "dept",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('office'),
                    field: "office",
                    filter: "agSetColumnFilter",
                },
                {
                    headerName: this.$t('phone-number'),
                    field: "phone",
                    filter: "agSetColumnFilter",
                },
            ],

            defaultColDef: {
                sortable: true,
                resizable: true,
                flex: 1,
                filterParams: { buttons: ["reset"] },
                minWidth: 120,
            },

            emailForm: {
                id: "",
                email: "",
                name: "",
                surname: "",
                position: "",
                dept: "",
                office: "",
                phone: "",
                email_ori: "",
            },
            emails: [],
            search: "",
            actMode: "",
        };
    },

    mounted() { },

    computed: {
        emailList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.emails;
            const searchFields = ["email", "name", "username"];
            return this.emails.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().includes(searchTerm)
                )
            );
        },

        emailFormDis() {
            if (
                this.emailForm.name === "" ||
                this.emailForm.email === "" ||
                this.emailForm.office === ""
            ) {
                return "disabled";
            } else {
                return "";
            }
        },
    },

    methods: {
        async getEmail() {
            const email = await axios.get("api/admin/emails", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.emails = email.data;
        },

        newEmail() {
            this.actMode = "add";
            this.emailForm.name = "";
            this.emailForm.surname = "";
            this.emailForm.email = "";
            this.emailForm.position = "";
            this.emailForm.dept = "";
            this.emailForm.office = "";
            this.emailForm.phone = "";
            $("#email-modal").modal("show");
            this.disableTool();
        },

        async addEmail() {
            const response = await axios.post(
                "api/admin/add-email",
                this.emailForm,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            if (response.data.success) {
                const email = await this.getEmail();
                this.emailForm = {};
                $("#email-modal").modal("hide");
                toastr.success("Add Successfully.");
            } else {
                toastr.error(`${response.data.message}`);
            }
        },

        cellCicked(e) {
            this.enableTool();
            this.emailForm.id = e.data.id;
            this.emailForm.email = e.data.email;
            this.emailForm.email_ori = e.data.email;
            this.emailForm.name = e.data.name;
            this.emailForm.surname = e.data.surname;
            this.emailForm.position = e.data.position;
            this.emailForm.dept = e.data.dept;
            this.emailForm.office = e.data.office;
            this.emailForm.phone = e.data.phone;
        },

        editEmail() {
            this.actMode = "edit";
            $("#email-modal").modal("show");
        },

        async updEmail() {
            try {
                const response = await axios.post(
                    "api/admin/upd-email",
                    this.emailForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                if (response.data.success) {
                    const code = await this.getEmail();
                    $("#email-modal").modal("hide");
                    toastr.success("Update Successfully.");
                    this.disableTool();
                } else {
                    toastr.error(`${response.data.message}`);
                }
            } catch (error) {
                toastr.error("This email already exists in the database.");
            }
        },

        async delConfirm() {
            const response = await axios.post(
                "api/admin/del-email",
                this.emailForm,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            if (response.data.success) {
                const code = await this.getEmail();
                $("#delete-modal").modal("hide");
                toastr.success("Delete Successfully.");
                this.disableTool();
            } else {
                toastr.error(`${response.data.message}`);
            }
        },

        onSearch() {
            this.search
                ? document
                    .getElementById("search-close")
                    .classList.remove("d-none")
                : document
                    .getElementById("search-close")
                    .classList.add("d-none");
        },

        searchClear() {
            document.getElementById("search-close").classList.add("d-none");
            this.search = "";
        },

        enableTool() {
            const elements = document.querySelectorAll('[id^="tool-"]');
            elements.forEach((e) => {
                e.classList.remove("disabled");
            });
        },

        disableTool() {
            const elements = document.querySelectorAll('[id^="tool-"]');
            elements.forEach((e) => {
                e.classList.add("disabled");
            });
        },
    },

    created() {
        this.getEmail();
    },
};
</script>
