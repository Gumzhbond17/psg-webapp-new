<template>
    <div>
        <div class="row g-xl-3 g-lg-3">
            <div class="col-xl-3 col-lg-4">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex border-0">
                        <h4 class="card-title mb-0 flex-grow-1">Username</h4>
                        <!-- <div>
                                <button
                                    type="button"
                                    class="btn btn-soft-secondary btn-sm material-shadow-none btn-link"
                                    @click="menuListOpen()"
                                >
                                    <i class="ri-add-line align-bottom me-1"></i
                                    >ເພີ່ມເມນູຫຼັກ
                                </button>
                            </div> -->
                    </div>

                    <div class="accordion accordion-flush filter-accordion">
                        <div class="card-body pt-2">
                            <form class="app-search d-md-block pt-0">
                                <div class="position-relative">
                                    <input
                                        type="text"
                                        class="form-control bg-light border-0"
                                        :placeholder="$t('search')"
                                        v-model="search"
                                    />
                                    <span
                                        class="ri-search-line search-icon search-widget-icon fs-14"
                                    ></span>
                                    <span
                                        v-if="search"
                                        class="mdi mdi-close-circle search-widget-icon search-widget-icon-close cursor-pointer"
                                        @click="search = ''"
                                    ></span>
                                </div>
                            </form>
                            <div>
                                <div class="card-body p-0">
                                    <div class="">
                                        <div
                                            data-simplebar="init"
                                            style="
                                                max-height: calc(100vh - 16rem);
                                            "
                                            class="px-3 simplebar-scrollable-y"
                                        >
                                            <div
                                                class="simplebar-wrapper"
                                                style="margin: 0px"
                                            >
                                                <div
                                                    class="simplebar-height-auto-observer-wrapper"
                                                >
                                                    <div
                                                        class="simplebar-height-auto-observer"
                                                    ></div>
                                                </div>
                                                <div class="simplebar-mask">
                                                    <div
                                                        class="simplebar-offset"
                                                        style="
                                                            right: 0px;
                                                            bottom: 0px;
                                                        "
                                                    >
                                                        <div
                                                            class="simplebar-content-wrapper"
                                                            tabindex="0"
                                                            role="region"
                                                            aria-label="scrollable content"
                                                            style="
                                                                height: auto;
                                                                overflow: hidden
                                                                    scroll;
                                                            "
                                                        >
                                                            <div
                                                                class="simplebar-content"
                                                                style="
                                                                    padding: 0px;
                                                                "
                                                            >
                                                                <ul
                                                                    class="list-unstyled filter-list"
                                                                >
                                                                    <li
                                                                        v-for="(
                                                                            item,
                                                                            index
                                                                        ) in userList"
                                                                        :key="
                                                                            index
                                                                        "
                                                                    >
                                                                        <a
                                                                            href="#"
                                                                            class="d-flex py-1 align-items-center ps-1"
                                                                            :id="
                                                                                index
                                                                            "
                                                                        >
                                                                            <div
                                                                                class="flex-grow-1"
                                                                                @click="
                                                                                    userSelected(
                                                                                        index,
                                                                                        item.userid
                                                                                    )
                                                                                "
                                                                            >
                                                                                <h6
                                                                                    class="listname mb-1 text-capitalize"
                                                                                >
                                                                                    {{
                                                                                        item.name
                                                                                    }}
                                                                                    {{
                                                                                        item.surname
                                                                                    }}
                                                                                </h6>
                                                                            </div>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div
                                                    class="simplebar-placeholder"
                                                    style="
                                                        width: 599px;
                                                        height: calc(
                                                            100vh - 16rem
                                                        );
                                                    "
                                                ></div>
                                            </div>
                                            <div
                                                class="simplebar-track simplebar-horizontal"
                                                style="visibility: hidden"
                                            >
                                                <div
                                                    class="simplebar-scrollbar"
                                                    style="
                                                        width: 0px;
                                                        display: none;
                                                    "
                                                ></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-9 col-lg-8">
                <div class="card card-height-100">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">
                            Companies authorise list
                        </h4>
                        <div
                            style="height: 27.063px"
                            v-if="filtered.some((item) => item.rec)"
                        >
                            <button
                                class="btn btn-sm btn-soft-danger material-shadow-none me-2"
                                id="remove-actions"
                                style="display: block"
                                @click="deleteAuthorise"
                            >
                                <i class="ri-delete-bin-2-line"></i>
                            </button>
                        </div>
                        <div style="height: 27.063px">
                            <button
                                v-if="userid"
                                type="button"
                                class="btn btn-soft-secondary btn-sm material-shadow-none"
                                @click="itemListOpen"
                            >
                                <i class="ri-add-line align-bottom"></i>Add New
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-card">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead
                                    class="table-light align-middle"
                                    style="height: 36px"
                                >
                                    <tr>
                                        <th style="width: 50px">
                                            <div
                                                class="form-check form-check-info"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    v-model="selectAllRec"
                                                    id="rectableCheck"
                                                    @click="selectAllRecord"
                                                />
                                            </div>
                                        </th>
                                        <th>#</th>
                                        <th>Code</th>
                                        <th>Company Name</th>
                                        <th style="width: 90px">
                                            <div
                                                class="form-check form-check-info"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    v-model="selectAllAcc"
                                                    id="acctableCheck"
                                                    @click="onSelectAll('acc')"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="acctableCheck"
                                                >
                                                    <span
                                                        class="ms-2 fw-semibold"
                                                        >Access</span
                                                    >
                                                </label>
                                            </div>
                                        </th>
                                        <th style="width: 90px">
                                            <div
                                                class="form-check form-check-info"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    v-model="selectAllNew"
                                                    id="newtableCheck"
                                                    @click="onSelectAll('new')"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="newtableCheck"
                                                >
                                                    <span
                                                        class="ms-2 fw-semibold"
                                                        >Add</span
                                                    >
                                                </label>
                                            </div>
                                        </th>
                                        <th style="width: 90px">
                                            <div
                                                class="form-check form-check-info"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    v-model="selectAllEdit"
                                                    id="edittableCheck"
                                                    @click="onSelectAll('edit')"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="edittableCheck"
                                                >
                                                    <span
                                                        class="ms-2 fw-semibold"
                                                        >Edit</span
                                                    >
                                                </label>
                                            </div>
                                        </th>
                                        <th style="width: 90px">
                                            <div
                                                class="form-check form-check-info"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    v-model="selectAllDel"
                                                    id="deltableCheck"
                                                    @click="onSelectAll('del')"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="deltableCheck"
                                                >
                                                    <span
                                                        class="ms-2 fw-semibold"
                                                        >Delete</span
                                                    >
                                                </label>
                                            </div>
                                        </th>
                                        <!-- <th style="width: 90px">
                                                <div
                                                    class="form-check form-check-info"
                                                >
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        v-model="selectAllDef"
                                                        id="deftableCheck"
                                                        @click="
                                                            onSelectAll('def')
                                                        "
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="deftableCheck"
                                                    >
                                                        <span
                                                            class="ms-2 fw-semibold"
                                                            >Default</span
                                                        >
                                                    </label>
                                                </div>
                                            </th> -->
                                        <th
                                            v-if="authSubmenuDelete == '1'"
                                            scope="col"
                                        >
                                            ຈັດການ
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(item, index) in filtered"
                                        :key="index"
                                    >
                                        <td>
                                            <div
                                                class="form-check form-check-info p-0 pe-2"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="formCheckboxRight"
                                                    :id="'check-' + index"
                                                    v-model="item.rec"
                                                    @change="
                                                        $emit(
                                                            'input',
                                                            $event.target
                                                                .checked
                                                        )
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                    :for="'check-' + index"
                                                ></label>
                                            </div>
                                        </td>
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ item.company_code }}</td>
                                        <td>{{ item.company_en }}</td>
                                        <td>
                                            <div
                                                class="form-check form-check-info p-0"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="formCheckboxRight"
                                                    :id="'check-' + index"
                                                    v-model="item.acc"
                                                    @change="
                                                        $emit(
                                                            'input',
                                                            $event.target
                                                                .checked
                                                        ),
                                                            updateAuthorise(
                                                                item.id
                                                            )
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                    :for="'check-' + index"
                                                ></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-check-info p-0"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="formCheckboxRight"
                                                    :id="'check-' + index"
                                                    v-model="item.new"
                                                    @change="
                                                        $emit(
                                                            'input',
                                                            $event.target
                                                                .checked
                                                        ),
                                                            updateAuthorise(
                                                                item.id
                                                            )
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                    :for="'check-' + index"
                                                ></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-check-info p-0"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="formCheckboxRight"
                                                    :id="'check-' + index"
                                                    v-model="item.edit"
                                                    @change="
                                                        $emit(
                                                            'input',
                                                            $event.target
                                                                .checked
                                                        ),
                                                            updateAuthorise(
                                                                item.id
                                                            )
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                    :for="'check-' + index"
                                                ></label>
                                            </div>
                                        </td>
                                        <td>
                                            <div
                                                class="form-check form-check-info p-0"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="formCheckboxRight"
                                                    :id="'check-' + index"
                                                    v-model="item.del"
                                                    @change="
                                                        $emit(
                                                            'input',
                                                            $event.target
                                                                .checked
                                                        ),
                                                            updateAuthorise(
                                                                item.id
                                                            )
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                    :for="'check-' + index"
                                                ></label>
                                            </div>
                                        </td>
                                        <!-- <td>
                                                <div
                                                    class="form-check form-check-info p-0"
                                                >
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        name="formCheckboxRight"
                                                        :id="'check-' + index"
                                                        v-model="item.def"
                                                        @change="
                                                            $emit(
                                                                'input',
                                                                $event.target
                                                                    .checked
                                                            ),
                                                                updatePermission(
                                                                    item.id
                                                                )
                                                        "
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        :for="'check-' + index"
                                                    ></label>
                                                </div>
                                            </td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Item List Modal -->
        <div
            class="modal fade zoomIn"
            id="item-list-modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
            aria-hidden="true"
        >
            <div
                class="modal-dialog modal-dialog-centered modal-md"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">
                            Add company to authorise list
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                            id="close-modal"
                        ></button>
                    </div>
                    <div class="modal-body pb-0">
                        <label
                            class="list-group-itemn form-check form-check-info"
                            v-if="itemList.length > 0"
                        >
                            <input
                                class="form-check-input"
                                type="checkbox"
                                v-model="selectAll"
                                @click="selectAllItem"
                            />
                            <span
                                v-if="selectAll"
                                class="cursor-pointer mg-t-2 text-danger fw-semibold"
                                title="Select/Unselect"
                                >Unselect All</span
                            >
                            <span
                                v-else
                                class="cursor-pointer mg-t-2 text-primary fw-semibold"
                                title="Select/Unselect all"
                                >Select All</span
                            >
                        </label>
                        <div v-else>
                            <div class="mg-t-2 text-danger">
                                There is no any company left.
                            </div>
                        </div>
                        <ul
                            class="ps-0"
                            data-simplebar
                            style="min-height: 100px; max-height: 350px"
                        >
                            <li
                                v-for="(item, index) in itemList"
                                :key="index"
                                class="text-capitalize"
                                style="list-style: none"
                            >
                                <div class="form-check form-check-info">
                                    <label
                                        class="list-group-item pt-1"
                                        style="font-weight: 400"
                                    >
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            :value="item.value"
                                            v-model="selectedList"
                                        />
                                        <span class="cursor-pointer">{{
                                            item.name
                                        }}</span>
                                        <span class="text-muted">
                                            - {{ item.descr }}</span
                                        >
                                    </label>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="modal-footer" style="display: block">
                        <div class="hstack gap-2 justify-content-end">
                            <button
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                Close
                            </button>
                            <button
                                type="button"
                                class="btn btn-info"
                                :class="
                                    selectedList.length > 0 ? '' : 'disabled'
                                "
                                @click="addAuthorise"
                            >
                                Add Company
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import { useToastr } from "../toastr.js";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
const toastr = useToastr();

export default {
    name: "PsgWebappFaAuthorise",
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
        };
    },

    data() {
        return {
            faLkpCompany: [],

            authoriseNameList: [],
            authoriseDetail: [],

            filtered: [],
            userid: null,

            selectAll: false,
            itemList: [],
            selectedList: [],

            selectAllAcc: false,
            selectAllNew: false,
            selectAllEdit: false,
            selectAllDel: false,
            selectAllDef: false,
            selectAllRec: false,

            search: "",
        };
    },

    mounted() {},

    watch: {
        authAcc(newVal) {
            this.filtered.length > 0 && newVal == this.filtered.length
                ? (this.selectAllAcc = true)
                : (this.selectAllAcc = false);
        },

        authNew(newVal) {
            this.filtered.length > 0 && newVal == this.filtered.length
                ? (this.selectAllNew = true)
                : (this.selectAllNew = false);
        },

        authEdit(newVal) {
            this.filtered.length > 0 && newVal == this.filtered.length
                ? (this.selectAllEdit = true)
                : (this.selectAllEdit = false);
        },

        authDel(newVal) {
            this.filtered.length > 0 && newVal == this.filtered.length
                ? (this.selectAllDel = true)
                : (this.selectAllDel = false);
        },

        authRec(newVal) {
            this.filtered.length > 0 && newVal == this.filtered.length
                ? (this.selectAllRec = true)
                : (this.selectAllRec = false);
        },

        selectedList(newVal) {
            newVal.length > 0 && newVal.length == this.itemList.length
                ? (this.selectAll = true)
                : (this.selectAll = false);
        },
    },

    computed: {
        userList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.authoriseNameList;
            const searchFields = ["name"];

            return this.authoriseNameList.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().startsWith(searchTerm)
                )
            );
        },

        authAcc() {
            return this.filtered.filter((e) => e.acc).length;
        },

        authNew() {
            return this.filtered.filter((e) => e.new).length;
        },

        authEdit() {
            return this.filtered.filter((e) => e.edit).length;
        },

        authDel() {
            return this.filtered.filter((e) => e.del).length;
        },

        authRec() {
            return this.filtered.filter((e) => e.rec).length;
        },
    },

    methods: {
        userSelected(inx, id) {
            this.userid = id;
            const elements = document.querySelectorAll(".filter-list, .active");
            elements.forEach((e) => {
                e.classList.remove("active");
            });
            document.getElementById(inx).classList.add("active");
            this.filterData();
        },

        filterData() {
            this.filtered = this.authoriseDetail
                .filter((e) => e.userid == this.userid)
                .map((e) => ({
                    id: e.id,
                    userid: e.userid,
                    company_code: e.company_code,
                    company_en: e.company_en,
                    company_id: e.company_id,
                    acc: !!parseInt(e.acc),
                    new: !!parseInt(e.new),
                    edit: !!parseInt(e.edit),
                    del: !!parseInt(e.del),
                    rec: !!parseInt(e.rec),
                }));

            const count = this.filtered.length;
            const items = ["acc", "new", "edit", "del", "rec"];
            if (count > 0) {
                items.forEach((item) => {
                    const selectAll = `selectAll${
                        item.charAt(0).toUpperCase() + item.slice(1)
                    }`;
                    const auth = this.filtered.filter((e) => e[item]).length;

                    auth == count
                        ? (this[selectAll] = true)
                        : (this[selectAll] = false);
                });
            } else {
                items.forEach((item) => {
                    const selectAll = `selectAll${
                        item.charAt(0).toUpperCase() + item.slice(1)
                    }`;
                    this[selectAll] = false;
                });
            }
        },

        itemListOpen() {
            this.selectAll = false;
            this.itemList = [];
            this.selectedList = [];

            const added = new Set(this.filtered.map((e) => e.company_id));
            const leftItems = this.faLkpCompany.filter((e) => !added.has(e.id));

            this.itemList = leftItems.map((e) => ({
                value: e.id,
                name: e.company_code,
                descr: e.company_en,
            }));
            $("#item-list-modal").modal("show");
        },

        selectAllRecord() {
            const toggleState = !this.selectAllRec;
            this.filtered.forEach((e) => {
                e.rec = toggleState;
            });
        },

        selectAllItem() {
            this.selectedList = this.selectAll
                ? []
                : this.itemList.map((e) => e.value);
        },

        async onSelectAll(item) {
            const toggleState =
                !this[
                    `selectAll${item.charAt(0).toUpperCase() + item.slice(1)}`
                ];
            this.filtered.forEach((e) => {
                e[item] = toggleState;
            });

            try {
                const response = await axios.post(
                    "/api/fa/update_authorise",
                    { list: this.filtered },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("authorise_detail");
                this.filterData();
            } catch (error) {
                console.log(error);
            }
        },

        async addAuthorise() {
            $("#item-list-modal").modal("hide");
            try {
                const response = await axios.post(
                    "/api/fa/add_authorise",
                    {
                        userid: this.userid,
                        list: this.selectedList,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("authorise_detail");
                this.filterData();
            } catch (error) {
                console.log(error);
            }
        },

        async updateAuthorise(id) {
            try {
                let items = this.filtered.filter((e) => e.id == id);
                const response = await axios.post(
                    "/api/fa/update_authorise",
                    {
                        list: items,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("authorise_detail");
                this.filterData();
            } catch (error) {
                console.log(error);
            }
        },

        async deleteAuthorise() {
            const Confirm = window.confirm(
                "Are you sure you want to delete?\nThis will delete the permission in the database."
            );
            if (!Confirm) return;

            try {
                const response = await axios.post(
                    "/api/fa/delete_authorise",
                    {
                        list: this.filtered.filter((e) => e.rec),
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("authorise_detail");
                this.filterData();
            } catch (error) {
                console.log(error);
            }
        },

        async fetchTable(table) {
            const response = await axios.get(
                `/api/fa/fetch_table?table=${table}`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this[this.formatItem(table)] = response.data;
        },

        async fetchFunction(item) {
            const response = await axios.get(`/api/fa/${item}`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[this.formatItem(item)] = response.data;
        },

        formatItem(key) {
            return key
                .replace(/_/g, " ")
                .replace(/-/g, " ")
                .replace(/([a-z])([A-Z])/g, "$1 $2")
                .replace(/\b\w/g, (char) => char.toUpperCase())
                .replace(/ /g, "")
                .replace(/\b\w/g, (char) => char.toLowerCase());
        },
    },

    async created() {
        // await this.fetchFunction("authorise_user");
        this.fetchFunction("authorise_name_list");
        this.fetchFunction("authorise_detail");
        this.fetchTable("fa_lkp_company");
    },
};
</script>
