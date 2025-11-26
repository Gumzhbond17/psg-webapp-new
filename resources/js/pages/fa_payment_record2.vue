<template>
    <div>
        <div v-if="auth == '0'">
            <h5 class="text-danger">
                ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເຂົ້າເຖິງຂໍ້ມູນນີ້!
            </h5>
        </div>
        <div>
            <starter
                :title="$t('payment-record')"
                :menu="$t('payment-record')"
                :submenu="$t('fa-dept')"
            ></starter>
            <div v-if="isLoading">
                <loading />
            </div>
            <div v-else>
                <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="row g-4 align-items-center">
                            <div class="col-sm-auto d-inline-block">
                                <form class="app-search d-md-block py-0 ps-0">
                                    <div class="position-relative">
                                        <input
                                            type="text"
                                            class="form-control"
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
                            </div>
                            <div class="col-sm-auto ms-auto">
                                <div class="hstack gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-info add-btn"
                                        @click="newPayment"
                                    >
                                        <i
                                            class="ri-add-line align-bottom me-1"
                                        ></i>
                                        {{ $t("add") }}{{ $t("payment") }}
                                    </button>
                                    <button
                                        class="btn btn-soft-info btn-icon"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                    >
                                        <i class="ri-settings-4-line fs-14"></i>
                                    </button>
                                    <ul
                                        class="dropdown-menu dropdown-menu-end dropdownmenu-secondary"
                                    >
                                        <li>
                                            <a
                                                id="patient-menu1"
                                                class="dropdown-item"
                                                href="javascript:void(0);"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#exchange-offcanvas"
                                                aria-controls="exchange-offcanvas"
                                                @click="addExchangeToTemp"
                                            >
                                                <i
                                                    class="ri-exchange-dollar-line align-bottom me-2"
                                                ></i>
                                                {{ $t("exchange-rate") }}
                                            </a>
                                        </li>
                                        <li>
                                            <a
                                                id="patient-menu1"
                                                class="dropdown-item disabled"
                                                href="javascript:void(0);"
                                            >
                                                <i
                                                    class="ri-file-excel-line align-bottom me-2"
                                                ></i>
                                                {{ $t("import-from-excel") }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ul
                        class="nav nav-tabs nav-tabs-custom nav-danger mb-0 border-0"
                        role="tablist"
                    >
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link py-3 active"
                                data-bs-toggle="tab"
                                id="payment-tab1"
                                href="#payment-content1"
                                role="tab"
                                aria-selected="false"
                                @click="onTabSelected('ສະຫຼຸບລວມມູນຄ່າ')"
                            >
                                <i
                                    class="ri-file-copy-2-line me-1 align-bottom"
                                ></i>
                                {{ $t("all-payment") }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link py-3"
                                data-bs-toggle="tab"
                                id="payment-tab2"
                                href="#payment-content2"
                                role="tab"
                                aria-selected="true"
                            >
                                <i class="ri-time-line me-1 align-bottom"></i>
                                {{ $t("pending") }}
                                <span
                                    class="badge bg-danger-subtle align-middle ms-1 text-danger"
                                    >{{ pendingCount }}</span
                                >
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link py-3"
                                data-bs-toggle="tab"
                                id="payment-tab3"
                                href="#payment-content3"
                                role="tab"
                                aria-selected="true"
                            >
                                <i
                                    class="ri-checkbox-circle-line me-1 align-bottom"
                                ></i>
                                {{ $t("approved") }}
                                <span
                                    v-if="approvedCount"
                                    class="badge bg-secondary-subtle align-middle ms-1 text-secondary"
                                    >{{ approvedCount }}</span
                                >
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link py-3"
                                data-bs-toggle="tab"
                                id="payment-tab4"
                                href="#payment-content4"
                                role="tab"
                                aria-selected="true"
                            >
                                <i
                                    class="ri-check-double-line me-1 align-bottom"
                                ></i>
                                {{ $t("paid") }}
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div
                            class="tab-pane active show"
                            id="payment-content1"
                            role="tabpanel"
                        >
                            <div class="card-body">
                                <div
                                    v-for="(company, index) in company"
                                    :key="index"
                                    class="table-responsive table-card pb-3"
                                >
                                    <!-- <div> -->
                                    <!-- <h5 class="card-title">
                                            {{ company }}
                                        </h5> -->
                                    <table
                                        class="table align-middle table-bordered table-nowrap border-top"
                                    >
                                        <thead class="table-light">
                                            <tr>
                                                <th
                                                    scope="col"
                                                    class="border-start-0"
                                                >
                                                    Item
                                                </th>
                                                <th scope="col">Company</th>
                                                <th scope="col">Request No.</th>
                                                <th scope="col">PR No.</th>
                                                <th scope="col">Vendor Code</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">
                                                    Invoice Date
                                                </th>
                                                <th scope="col">Currency</th>
                                                <th scope="col">Amount</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Approved By</th>
                                                <th scope="col">
                                                    Approved Date
                                                </th>
                                                <th scope="col">
                                                    Payment Date
                                                </th>
                                                <th scope="col">Remark</th>
                                                <th
                                                    scope="col"
                                                    class="border-end-0"
                                                >
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in paymentData.filter(
                                                    (item) =>
                                                        item.company === company
                                                )"
                                                :key="index"
                                            >
                                                <td
                                                    class="border-start-0"
                                                    style="width: 50px"
                                                >
                                                    {{ index + 1 }}
                                                </td>
                                                <td>{{ item.company }}</td>
                                                <td>
                                                    {{ item.request_no }}
                                                </td>
                                                <td>{{ item.pr_no }}</td>
                                                <td>
                                                    {{ item.vendor_code }}
                                                </td>
                                                <td>{{ item.descr }}</td>
                                                <td>
                                                    {{ item.invoice_date }}
                                                </td>
                                                <td>{{ item.currency }}</td>
                                                <td class="text-end">
                                                    {{
                                                        store.numInt(
                                                            item.amount
                                                        )
                                                    }}
                                                </td>
                                                <td>{{ item.status }}</td>
                                                <td>
                                                    {{ item.approved_by }}
                                                </td>
                                                <td>
                                                    {{ item.approved_date }}
                                                </td>
                                                <td>
                                                    {{ item.payment_date }}
                                                </td>
                                                <td class="border-end-0">
                                                    {{ item.Remark }}
                                                </td>

                                                <!-- <td>
                                                        <router-link
                                                            class="btn btn-sm btn-primary"
                                                            :to="{ name: 'fa_payment_record_show', params: { id: item.id } }"
                                                        >
                                                            <i
                                                                class="ri-eye-fill align-bottom me-1"
                                                            ></i>
                                                            {{ $t("view") }}
                                                        </router-link>
                                                    </td> -->
                                            </tr>
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td
                                                    colspan="8"
                                                    class="fw-bold border-start-0"
                                                >
                                                    Subtotal for {{ company }}
                                                </td>
                                                <td class="text-end fw-bold">
                                                    {{
                                                        store.numInt(
                                                            paymentData
                                                                .filter(
                                                                    (item) =>
                                                                        item.company ===
                                                                        company
                                                                )
                                                                .reduce(
                                                                    (
                                                                        total,
                                                                        item
                                                                    ) =>
                                                                        total +
                                                                        parseFloat(
                                                                            item.amount
                                                                        ),
                                                                    0
                                                                )
                                                        )
                                                    }}
                                                </td>
                                                <td
                                                    colspan="6"
                                                    class="border-end-0"
                                                ></td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                    <!-- </div> -->
                                </div>

                                <tfoot class="table-light">
                                    <tr>
                                        <td
                                            colspan="8"
                                            class="fw-bold border-start-0"
                                        >
                                            Grand Total:
                                        </td>
                                        <td class="text-end fw-bold ms-4 ps-2">
                                            {{
                                                store.numInt(
                                                    paymentData.reduce(
                                                        (total, item) =>
                                                            total +
                                                            parseFloat(
                                                                item.amount
                                                            ),
                                                        0
                                                    )
                                                )
                                            }}
                                        </td>
                                        <td
                                            colspan="6"
                                            class="border-end-0"
                                        ></td>
                                    </tr>
                                </tfoot>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content2"
                            role="tabpanel"
                        >
                            Pending
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content3"
                            role="tabpanel"
                        >
                            Approved
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content4"
                            role="tabpanel"
                        >
                            Paid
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
import { useToastr } from "../toastr.js";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
// import { useGlobalParamStore } from "../stores/globalParam.js";
import { format } from "numerable";
import _ from "lodash";

import Starter from "../components/starter.vue";

const toastr = useToastr();
const INT_FORMAT = "0,0";
const DEC_FORMAT = "0,0.00";

export default {
    name: "PsgWebappFaPaymentRecord",
    components: { AgGridVue, Starter },
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
            // globalParamStore: useGlobalParamStore(),
        };
    },

    data() {
        return {
            codeData: [],
            exchangeData: [],
            paymentData: [],

            tempExchange: [],

            search: "",
            action: "add",
            isLoading: false,

            auth: {},
        };
    },

    mounted() {},

    computed: {
        company() {
            const uniqueCompay = [
                ...new Set(this.paymentData.map((e) => e.company)),
            ];
            return _.sortBy(uniqueCompay);
        },
    },

    methods: {
        newPayment() {
            this.action = "add";
            this.resetForm("paymentForm");
            this.paymentForm.status = "Pending";
            document.getElementById("approved_date").readOnly = true;
            document.getElementById("payment_date").readOnly = true;

            $("#payment_modal").modal("show");
        },

        onSelectStatus() {
            if (
                this.paymentForm.status == "" ||
                this.paymentForm.status == "Pending"
            ) {
                this.paymentForm.approved_by = null;
                this.paymentForm.approved_date = null;
                this.paymentForm.payment_date = null;
                document.getElementById("approved_date").readOnly = true;
                document.getElementById("payment_date").readOnly = true;
            } else if (this.paymentForm.status == "Approved") {
                this.paymentForm.payment_date = null;
                document.getElementById("approved_date").readOnly = false;
                document.getElementById("payment_date").readOnly = true;
            } else if (this.paymentForm.status == "Paid") {
                document.getElementById("approved_date").readOnly = false;
                document.getElementById("payment_date").readOnly = false;
            }
        },

        async addPayment() {
            try {
                const response = await axios.post(
                    "/api/fa/add_payment",
                    this.paymentForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                $("#payment_modal").modal("hide");
                toastr.success(this.$t("add-success"));
                await this.fetchData();
            } catch (error) {
                console.error("Error:", error);
            }
        },

        editPayment(params) {
            this.action = "update";
            this.fillForm("paymentForm", params.data);
            $("#payment_modal").modal("show");
        },

        async updatePayment() {
            const confirm = window.confirm(
                this.$t("asking") + "\n" + this.$t("asking-message-edit")
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/fa/update_payment",
                        this.paymentForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#payment_modal").modal("hide");
                    toastr.success(this.$t("update-success"));
                    await this.fetchData();
                } catch (error) {
                    toastr.error(this.$t("update-error"), error);
                }
            }
        },

        deleteRecord(params) {
            this.paymentForm.id = params.data.id;
            $("#delete-modal").modal("show");
        },

        async deleteConfirm() {
            try {
                const response = await axios.post(
                    "/api/fa/delete_payment",
                    { id: this.paymentForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                $("#delete-modal").modal("hide");
                toastr.success(this.$t("delete-success"));
                await this.fetchData();
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        addExchangeToTemp() {
            this.tempExchange = [];
            this.exchangeData.forEach((e) => {
                this.tempExchange.push({
                    currency: e.currency,
                    exchange_rate: e.exchange_rate,
                });
            });
        },

        async updateExchange() {
            const confirm = window.confirm(
                this.$t("asking") + "\n" + this.$t("asking-message-edit")
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/fa/update_exchange",
                        {
                            exchangeList: this.tempExchange,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    toastr.success(this.$t("update-success"));
                    await this.fetchData();
                    await this.fetchFunction("exchange");
                } catch (error) {
                    toastr.error(this.$t("update-error"), error);
                }
            }
        },

        resetForm(form) {
            Object.keys(this[form]).forEach((key) => {
                this[form][key] = null;
            });
        },

        fillForm(form, data) {
            Object.keys(this[form]).forEach((key) => {
                this[form][key] = data[key];
            });
        },

        async fetchFunction(item) {
            const response = await axios.get(`/api/fa/${item}_detail`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}Data`] = response.data;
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

        isNumericColumn(key, data) {
            // if (typeof data[key] === "string" && !isNaN(Number(data[key]))) {
            //     data[key] = Number(data[key]);
            // }
            return typeof data[key] == "number";
        },

        formatHeaderName(key) {
            return key
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
                .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
        },

        async fetchData() {
            this.isLoading = true;
            await Promise.all([
                // this.fetchFunction("code"),
                this.fetchFunction("payment"),
            ]);
            console.log(this.paymentData);
            this.isLoading = false;
        },
    },

    async created() {
        this.fetchData();
        this.fetchFunction("code");
        this.fetchFunction("exchange");

        // await this.fetchAuth();
        // await this.fetchData();
        // await this.fetchAuthAccess();
        // await this.fetchLookup();
    },
};
</script>
