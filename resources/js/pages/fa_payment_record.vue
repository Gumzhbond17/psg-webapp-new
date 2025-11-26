<template>
    <div>
        <div v-if="authPayment.acc == '0'">
            <h5 class="text-danger">
                ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເຂົ້າເຖິງຂໍ້ມູນນີ້!
            </h5>
        </div>
        <div v-if="authPayment.acc == '1'">
            <!-- <starter
                :title="$t('payment-record')"
                :menu="$t('payment-record')"
                :submenu="$t('fa-dept')"
            ></starter> -->
            <div v-if="isLoading">
                <loading />
            </div>
            <div v-else>
                <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="row g-4 align-items-center">
                            <div class="col-sm-auto d-inline-block">
                                <div class="flex-grow-1">
                                    <h4
                                        v-if="!dateRange?.includes(' to ')"
                                        class="card-title mb-0"
                                    >
                                        All Payment Records
                                    </h4>
                                    <h4 v-else class="card-title mb-0">
                                        Payment Record From
                                        {{
                                            store.ddmmyyyy(
                                                dateRange?.split(" to ")[0]
                                            )
                                        }}
                                        to
                                        {{
                                            store.ddmmyyyy(
                                                dateRange?.split(" to ")[1]
                                            )
                                        }}
                                    </h4>
                                    <p class="text-muted mb-0">
                                        Included pending, approved and paid
                                        payment.
                                    </p>
                                </div>
                                <!-- <form class="app-search d-md-block py-0 ps-0">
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
                                </form> -->
                            </div>
                            <div class="col-sm-auto ms-auto">
                                <div class="hstack gap-2">
                                    <button
                                        v-if="authPayment.new == '1'"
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
                                        type="button"
                                        class="btn btn-success add-btn"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#filter-offcanvas"
                                    >
                                        <i
                                            class="ri-filter-line align-bottom me-1"
                                        ></i>
                                        Filter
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
                                    >{{ pendingData.length }}</span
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
                                    v-if="approvedData.length"
                                    class="badge bg-secondary-subtle align-middle ms-1 text-secondary"
                                    >{{ approvedData.length }}</span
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
                            <div class="ag-custom-grid pb-2">
                                <ag-grid-vue
                                    class="ag-theme-quartz"
                                    style="height: calc(100vh - 15.4rem)"
                                    animateRows="false"
                                    rowSelection="single"
                                    :columnDefs="paymentColDefs"
                                    :rowData="allData"
                                    :defaultColDef="defaultColDef"
                                    :pinnedBottomRowData="currencyTotals"
                                    :getRowStyle="getRowStyle"
                                    :suppressMenuHide="false"
                                    :suppressCellFocus="true"
                                    :grandTotalRow="'bottom'"
                                ></ag-grid-vue>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content2"
                            role="tabpanel"
                        >
                            <div class="ag-custom-grid pb-2">
                                <ag-grid-vue
                                    class="ag-theme-quartz"
                                    style="height: calc(100vh - 15.4rem)"
                                    animateRows="false"
                                    rowSelection="single"
                                    :columnDefs="paymentColDefs"
                                    :rowData="pendingData"
                                    :defaultColDef="defaultColDef"
                                    :pinnedBottomRowData="currencyTotalsPending"
                                    :getRowStyle="getRowStyle"
                                    :suppressMenuHide="false"
                                    :suppressCellFocus="true"
                                    :grandTotalRow="'bottom'"
                                ></ag-grid-vue>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content3"
                            role="tabpanel"
                        >
                            <div class="ag-custom-grid">
                                <!-- <ag-grid-vue
                                    class="ag-theme-quartz"
                                    style="height: calc(100vh - 15.4rem)"
                                    animateRows="false"
                                    rowSelection="single"
                                    :columnDefs="paymentColDefs"
                                    :rowData="approvedData"
                                    :defaultColDef="defaultColDef"
                                    :pinnedBottomRowData="currencyTotalsApprove"
                                    :getRowStyle="getRowStyle"
                                    :suppressMenuHide="false"
                                    :suppressCellFocus="true"
                                    :grandTotalRow="'bottom'"
                                ></ag-grid-vue> -->
                                <ag-grid-vue
                                    class="ag-theme-quartz"
                                    domLayout='autoHeight'
                                    animateRows="false"
                                    rowSelection="single"
                                    :columnDefs="paymentColDefs"
                                    :rowData="approvedData"
                                    :defaultColDef="defaultColDef"
                                    :pinnedBottomRowData="currencyTotalsApprove"
                                    :getRowStyle="getRowStyle"
                                    :suppressMenuHide="false"
                                    :suppressCellFocus="true"
                                    :grandTotalRow="'bottom'"
                                    ></ag-grid-vue>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="payment-content4"
                            role="tabpanel"
                        >
                            <div class="ag-custom-grid pb-2">
                                <ag-grid-vue
                                    class="ag-theme-quartz"
                                    style="height: calc(100vh - 15.4rem)"
                                    animateRows="false"
                                    rowSelection="single"
                                    :columnDefs="paymentColDefs"
                                    :rowData="paidData"
                                    :defaultColDef="defaultColDef"
                                    :pinnedBottomRowData="currencyTotalsPaid"
                                    :getRowStyle="getRowStyle"
                                    :suppressMenuHide="false"
                                    :suppressCellFocus="true"
                                    :grandTotalRow="'bottom'"
                                ></ag-grid-vue>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exchange rate offcanvas -->
        <div
            class="offcanvas offcanvas-end border-0"
            tabindex="-1"
            id="exchange-offcanvas"
        >
            <div
                class="d-flex align-items-center bg-danger bg-gradient p-3 offcanvas-header"
            >
                <h5 class="m-0 me-2 text-white">{{ $t("exchange-rate") }}</h5>
                <button
                    type="button"
                    class="btn-close btn-close-white ms-auto"
                    id="customizerclose-btn"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
                ></button>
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
                            <div
                                class="simplebar-offset"
                                style="right: 0px; bottom: 0px"
                            >
                                <div
                                    class="simplebar-content-wrapper"
                                    tabindex="0"
                                    role="region"
                                    aria-label="scrollable content"
                                    style="
                                        height: 100%;
                                        overflow: hidden scroll;
                                    "
                                >
                                    <div
                                        class="simplebar-content"
                                        style="padding: 0px"
                                    >
                                        <div class="p-4">
                                            <div
                                                v-for="(
                                                    item, index
                                                ) in tempExchange"
                                                :key="item.id"
                                                class="row mb-3"
                                            >
                                                <div class="col-lg-3">
                                                    <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >{{
                                                            item.currency
                                                        }}</label
                                                    >
                                                </div>
                                                <div class="col-lg-9">
                                                    <cleave
                                                        class="form-control"
                                                        :options="decimal"
                                                        v-model="
                                                            item.exchange_rate
                                                        "
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="simplebar-placeholder"
                            style="width: 400px; height: 2960px"
                        ></div>
                    </div>
                    <div
                        class="simplebar-track simplebar-horizontal"
                        style="visibility: hidden"
                    >
                        <div
                            class="simplebar-scrollbar"
                            style="width: 0px; display: none"
                        ></div>
                    </div>
                    <div
                        class="simplebar-track simplebar-vertical"
                        style="visibility: visible"
                    >
                        <div
                            class="simplebar-scrollbar"
                            style="
                                height: 232px;
                                transform: translate3d(0px, 0px, 0px);
                                display: block;
                            "
                        ></div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-3 text-center">
                <div class="row">
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-light w-100"
                            data-bs-dismiss="offcanvas"
                        >
                            {{ $t("close") }}
                        </button>
                    </div>
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-primary w-100"
                            data-bs-dismiss="offcanvas"
                            @click="updateExchange"
                        >
                            {{ $t("save-changes") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div
            class="offcanvas offcanvas-end border-0"
            tabindex="-1"
            id="filter-offcanvas"
        >
            <div
                class="d-flex align-items-center bg-success bg-gradient p-3 offcanvas-header"
            >
                <h5 class="m-0 me-2 text-white">Filters</h5>
                <button
                    type="button"
                    class="btn-close btn-close-white ms-auto"
                    id="customizerclose-btn"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
                ></button>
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
                            <div
                                class="simplebar-offset"
                                style="right: 0px; bottom: 0px"
                            >
                                <div
                                    class="simplebar-content-wrapper"
                                    tabindex="0"
                                    role="region"
                                    aria-label="scrollable content"
                                    style="
                                        height: 100%;
                                        overflow: hidden scroll;
                                    "
                                >
                                    <div
                                        class="simplebar-content"
                                        style="padding: 0px"
                                    >
                                        <div class="p-4">
                                            <!-- <div
                                                class="d-md-block d-md-flex justify-content-start d-none"
                                            >
                                                <div class="form-check mb-2">
                                                    <input
                                                        class="form-check-input"
                                                        type="radio"
                                                        name="flexRadioDefault"
                                                        id="flexRadioDefault1"
                                                        value="approved_date"
                                                        v-model="filterByDate"
                                                        checked
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="flexRadioDefault1"
                                                    >
                                                        Approved Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-check mb-2 ms-md-2 ms-md-0"
                                                >
                                                    <input
                                                        class="form-check-input"
                                                        type="radio"
                                                        name="flexRadioDefault"
                                                        id="flexRadioDefault2"
                                                        value="payment_date"
                                                        v-model="filterByDate"
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="flexRadioDefault2"
                                                    >
                                                        Payment Date
                                                    </label>
                                                </div>
                                                <div
                                                    class="form-check mb-2 ms-md-2 ms-md-0"
                                                >
                                                    <input
                                                        class="form-check-input"
                                                        type="radio"
                                                        name="flexRadioDefault"
                                                        id="flexRadioDefault3"
                                                        value="invoice_date"
                                                        v-model="filterByDate"
                                                    />
                                                    <label
                                                        class="form-check-label"
                                                        for="flexRadioDefault3"
                                                    >
                                                        Invoice Date
                                                    </label>
                                                </div>
                                            </div> -->
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <!-- <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >Filter by
                                                        {{ dateLabel }} range
                                                    </label> -->
                                                    <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >Filter By Date Range
                                                    </label>
                                                    <input
                                                        id="date-range"
                                                        type="text"
                                                        class="form-control flatpickr-input flatpickr-range cursor-pointer"
                                                        placeholder="Select date range"
                                                        v-model="dateRange"
                                                    />
                                                </div>
                                                <div class="col-12">
                                                    <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >Companies
                                                    </label>
                                                    <multiselect
                                                        mode="tags"
                                                        :searchable="true"
                                                        :searchStart="true"
                                                        :close-on-select="false"
                                                        :options="optCompany"
                                                        placeholder="Select companies"
                                                        v-model="
                                                            filterByCompany
                                                        "
                                                    />
                                                </div>
                                                <div class="col-12 d-none">
                                                    <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >Status
                                                    </label>
                                                    <multiselect
                                                        mode="tags"
                                                        :searchable="true"
                                                        :searchStart="true"
                                                        :close-on-select="false"
                                                        :options="optStatus"
                                                        placeholder="Select status"
                                                        v-model="filterByStatus"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="simplebar-placeholder"
                            style="width: 400px; height: 2960px"
                        ></div>
                    </div>
                    <div
                        class="simplebar-track simplebar-horizontal"
                        style="visibility: hidden"
                    >
                        <div
                            class="simplebar-scrollbar"
                            style="width: 0px; display: none"
                        ></div>
                    </div>
                    <div
                        class="simplebar-track simplebar-vertical"
                        style="visibility: visible"
                    >
                        <div
                            class="simplebar-scrollbar"
                            style="
                                height: 232px;
                                transform: translate3d(0px, 0px, 0px);
                                display: block;
                            "
                        ></div>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-3 text-center">
                <div class="row">
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-light w-100"
                            data-bs-dismiss="offcanvas"
                            @click="resetFilter"
                        >
                            Reset
                        </button>
                    </div>
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-success w-100"
                            data-bs-dismiss="offcanvas"
                            @click="fetchFilterPayment"
                        >
                            Apply
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Modal -->
        <div
            class="modal fade"
            id="payment_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div
                id="tree-modal-size"
                class="modal-dialog modal-lg modal-dialog-centered"
            >
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            {{ $t("add") }}{{ $t("payment") }}
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            {{ $t("edit") }}{{ $t("payment") }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("company") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="true"
                                    :searchStart="false"
                                    :options="optCompany"
                                    :placeholder="$t('select')"
                                    v-model="paymentForm.company"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("request-no") }}
                                    <span class="text-danger">*</span></label
                                >
                                <input
                                    type="text"
                                    class="form-control text-uppercase"
                                    :placeholder="
                                        $t('enter') + $t('request-no')
                                    "
                                    v-model.trim="paymentForm.request_no"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("po-no") }}
                                </label>
                                <input
                                    type="text"
                                    class="form-control text-uppercase"
                                    :placeholder="$t('enter') + $t('po-no')"
                                    v-model.trim="paymentForm.pr_no"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">
                                    {{ $t("invoice-date") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="invoice_date"
                                    class="form-control"
                                    v-model="paymentForm.invoice_date"
                                />
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label"
                                    >{{ $t("vendor-code") }} &
                                    {{ $t("vendor-name") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="true"
                                    :searchStart="false"
                                    :options="optVendorCode"
                                    :placeholder="$t('select')"
                                    v-model="paymentForm.vendor_code"
                                />
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label"
                                    >{{ $t("descr") }}
                                    <span class="text-danger">*</span></label
                                >
                                <textarea
                                    class="form-control"
                                    rows="2"
                                    :placeholder="$t('enter') + $t('descr')"
                                    v-model.trim="paymentForm.descr"
                                ></textarea>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("currency") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="false"
                                    :searchStart="true"
                                    :options="optCurrency"
                                    :placeholder="$t('select')"
                                    v-model="paymentForm.currency"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("amount") }}
                                    <span class="text-danger">*</span></label
                                >
                                <cleave
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('amount')"
                                    v-model="paymentForm.amount"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("equivalent-usd") }}
                                </label>
                                <cleave
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('equivalent-usd')"
                                    v-model="paymentForm.equivalent_usd"
                                    readonly
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("status") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="false"
                                    :searchStart="true"
                                    :options="optStatus"
                                    :placeholder="$t('select')"
                                    v-model="paymentForm.status"
                                    @select="onSelectStatus"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("request-person") }}
                                    <span class="text-danger">*</span></label
                                >
                                <input
                                    type="text"
                                    class="form-control text-uppercase"
                                    :placeholder="
                                        $t('enter') + $t('request')
                                    "
                                    v-model.trim="paymentForm.request_person"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">
                                    {{ $t("request-date") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="invoice_date"
                                    class="form-control"
                                    v-model="paymentForm.request_date"
                                />
                            </div>
                            <div class="col-lg-6">
                                <div
                                    v-if="
                                        paymentForm.status !== 'Paid' &&
                                        paymentForm.status !== 'Approved'
                                    "
                                >
                                    <label class="form-label"
                                        >{{ $t("approved-by") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('approved-by')"
                                        readonly
                                    />
                                </div>
                                <div
                                    v-if="
                                        paymentForm.status == 'Paid' ||
                                        paymentForm.status == 'Approved'
                                    "
                                >
                                    <label class="form-label"
                                        >{{ $t("approved-by") }}
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optApprovedBy"
                                        :placeholder="$t('select')"
                                        v-model="paymentForm.approved_by"
                                    />
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div
                                    v-if="
                                        paymentForm.status !== 'Paid' &&
                                        paymentForm.status !== 'Approved'
                                    "
                                >
                                    <label class="form-label">
                                        {{ $t("approved-date") }}
                                    </label>
                                </div>
                                <div
                                    v-if="
                                        paymentForm.status == 'Paid' ||
                                        paymentForm.status == 'Approved'
                                    "
                                >
                                    <label class="form-label">
                                        {{ $t("approved-date") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                </div>
                                <input
                                    type="date"
                                    id="approved_date"
                                    class="form-control"
                                    v-model="paymentForm.approved_date"
                                />
                            </div>
                            <div class="col-lg-3">
                                <div v-if="paymentForm.status !== 'Paid'">
                                    <label class="form-label">
                                        {{ $t("payment-date") }}
                                    </label>
                                </div>
                                <div v-if="paymentForm.status == 'Paid'">
                                    <label class="form-label">
                                        {{ $t("payment-date") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                </div>
                                <input
                                    type="date"
                                    id="payment_date"
                                    class="form-control"
                                    v-model="paymentForm.payment_date"
                                />
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label"
                                    >{{ $t("remark") }}
                                </label>
                                <textarea
                                    class="form-control"
                                    rows="1"
                                    :placeholder="$t('enter') + $t('remark')"
                                    v-model.trim="paymentForm.remark"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="display: block">
                        <div class="hstack gap-2 justify-content-end">
                            <button
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                {{ $t("cancel") }}
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="paymentFormValidate"
                                @click="addPayment"
                            >
                                {{ $t("add") }}{{ $t("payment") }}
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="paymentFormValidate"
                                @click="updatePayment"
                            >
                                {{ $t("save-changes") }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirm Modal -->
        <div
            class="modal fade zoomIn"
            id="delete-modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body text-center p-5">
                        <lord-icon
                            src="https://cdn.lordicon.com/gsqxdxog.json"
                            trigger="loop"
                            colors="primary:#405189,secondary:#f06548"
                            style="width: 90px; height: 90px"
                        ></lord-icon>
                        <div class="text-center">
                            <h4 class="fs-semibold">
                                {{ $t("asking") }}
                            </h4>
                            <p class="text-muted fs-14 mb-4 pt-1">
                                {{ $t("asking-message-delete") }}
                            </p>
                            <div
                                class="hstack gap-2 justify-content-center remove"
                            >
                                <button
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    {{ $t("cancel") }}
                                </button>
                                <button
                                    class="btn btn-soft-danger"
                                    @click="deleteConfirm"
                                >
                                    {{ $t("yes") }}, {{ $t("delete") }}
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
    name: "FaPaymentRecord",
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
            defaultColDef: {
                flex: 1,
                sortable: true,
                resizable: true,
                filter: true,
                filterParams: { buttons: ["reset"] },
                minWidth: 120,
            },
            decimal: {
                numeral: true,
                numeralPositiveOnly: true,
                noImmediatePrefix: true,
                rawValueTrimPrefix: true,
                numeralIntegerScale: 15,
                numeralDecimalScale: 2,
                numeralDecimalMark: ".",
                delimiter: ",",
            },
            integer: {
                numeral: true,
                numeralPositiveOnly: true,
                noImmediatePrefix: true,
                rawValueTrimPrefix: true,
                numeralIntegerScale: 15,
                numeralDecimalScale: 0,
                numeralDecimalMark: ".",
                delimiter: ",",
            },
            columnMapping: {
                pr_no: this.$t("pr-no"),
                data_id: "ລະຫັດຂໍ້ມູນ",
                affected_name1: "ຊື່ຜູ້ຖືກຜົນກະທົບ1",
                affected_name2: "ຊື່ຜູ້ຖືກຜົນກະທົບ2",
            },

            paymentForm: {
                id: null,
                request_no: null,
                pr_no: null,
                vendor_code: null,
                descr: null,
                company: null,
                invoice_date: null,
                currency: null,
                amount: null,
                equivalent_usd: null,
                status: null,
                approved_by: null,
                approved_date: null,
                payment_date: null,
                remark: null,
            },

            codeData: [],
            exchangeData: [],
            tempExchange: [],
            paymentData: [],

            allData: [],
            pendingData: [],
            approvedData: [],
            paidData: [],

            // filterByDate: "approved_date",
            // filterByStatus: null,
            filterByCompany: null,
            dateRange: null,

            search: "",
            action: "add",
            isLoading: false,

            authPayment: {},
        };
    },

    watch: {
        equivalentUSDCalc(newVal) {
            this.paymentForm.equivalent_usd = newVal;
        },

        // dateRange(newVal) {
        //     [this.startDate, this.endDate] = newVal?.split(" to ") || [
        //         null,
        //         null,
        //     ];
        // },

        // filterByCompany(newVal) {
        //     this.filterByCompanyValue = newVal?.join(", ") || null;
        // },
    },

    computed: {
        optCompany() {
            return this.codeData
                .filter((e) => e.category == "Company" && e.active == "1")
                .map((e) => e.code);
        },

        optVendorCode() {
            return this.codeData
                .filter((e) => e.category == "Vendor" && e.active == "1")
                .map(({ code, descr_en }) => ({
                    value: code,
                    label: `${code} - ${descr_en}`,
                }));
        },

        optCurrency() {
            return this.codeData
                .filter((e) => e.category == "Currency" && e.active == "1")
                .map((e) => e.code);
        },
        optStatus() {
            return this.codeData
                .filter((e) => e.category == "Status" && e.active == "1")
                .map((e) => e.code);
        },

        optApprovedBy() {
            return this.codeData
                .filter(
                    (e) => e.category == "Authority Person" && e.active == "1"
                )
                .map((e) => e.code);
        },

        equivalentUSDCalc() {
            const rate = this.exchangeData.find(
                (e) => e.currency == this.paymentForm.currency
            );

            return rate?.exchange_rate && this.paymentForm.amount
                ? this.paymentForm.amount / rate.exchange_rate
                : "";
        },

        paymentFormValidate() {
            const f = this.paymentForm;
            if (f.status == "Pending") {
                return f.company &&
                    f.request_no &&
                    f.invoice_date &&
                    f.vendor_code &&
                    f.descr &&
                    f.currency &&
                    f.amount
                    ? ""
                    : "disabled";
            } else if (f.status == "Approved") {
                return f.company &&
                    f.request_no &&
                    f.invoice_date &&
                    f.vendor_code &&
                    f.descr &&
                    f.currency &&
                    f.amount &&
                    f.approved_by &&
                    f.approved_date
                    ? ""
                    : "disabled";
            } else if (f.status == "Paid") {
                return f.company &&
                    f.request_no &&
                    f.invoice_date &&
                    f.vendor_code &&
                    f.descr &&
                    f.currency &&
                    f.amount &&
                    f.approved_by &&
                    f.approved_date &&
                    f.payment_date
                    ? ""
                    : "disabled";
            } else {
                return f.status ? "" : "disabled";
            }
        },

        // paymentList() {
        //     const searchTerm = this.search.trim().toLowerCase();
        //     if (!searchTerm) return this.paymentData;
        //     const searchFields = [
        //         "company",
        //         "request_no",
        //         "vendor_code",
        //         "vendor_name",
        //         "status",
        //         "currency",
        //         "approved_by",
        //     ];

        //     return this.paymentData.filter((e) =>
        //         searchFields.some((field) =>
        //             e[field]?.toLowerCase().includes(searchTerm)
        //         )
        //     );
        // },

        // pendingList() {
        //     const data = this.paymentData.filter((e) => e.status == "Pending");
        //     const searchTerm = this.search.trim().toLowerCase();
        //     if (!searchTerm) return data;
        //     const searchFields = [
        //         "company",
        //         "request_no",
        //         "vendor_code",
        //         "vendor_name",
        //         "status",
        //         "currency",
        //         "approved_by",
        //     ];

        //     return data.filter((e) =>
        //         searchFields.some((field) =>
        //             e[field]?.toLowerCase().includes(searchTerm)
        //         )
        //     );
        // },

        // approvedList() {
        //     const data = this.paymentData.filter((e) => e.status == "Approved");
        //     const searchTerm = this.search.trim().toLowerCase();
        //     if (!searchTerm) return data;
        //     const searchFields = [
        //         "company",
        //         "request_no",
        //         "vendor_code",
        //         "vendor_name",
        //         "status",
        //         "currency",
        //         "approved_by",
        //     ];

        //     return data.filter((e) =>
        //         searchFields.some((field) =>
        //             e[field]?.toLowerCase().includes(searchTerm)
        //         )
        //     );
        // },

        // paidList() {
        //     const data = this.paymentData.filter((e) => e.status == "Paid");
        //     const searchTerm = this.search.trim().toLowerCase();
        //     if (!searchTerm) return data;
        //     const searchFields = [
        //         "company",
        //         "request_no",
        //         "vendor_code",
        //         "vendor_name",
        //         "status",
        //         "currency",
        //         "approved_by",
        //     ];

        //     return data.filter((e) =>
        //         searchFields.some((field) =>
        //             e[field]?.toLowerCase().includes(searchTerm)
        //         )
        //     );
        // },

        // pendingCount() {
        //     return this.pendingData.filter((e) => e.status == "Pending").length;
        // },

        // dateLabel() {
        //     return this.filterByDate
        //         .replace(/_/g, " ")
        //         .replace(/\b\w/g, (char) => char.toLowerCase());
        // },

        // approvedCount() {
        //     return this.paymentData.filter((e) => e.status == "Approved")
        //         .length;
        // },

        paymentColDefs() {
            if (!this.allData || this.allData.length == 0) return [];

            const edit = this.authPayment.edit == "1" ? true : false;
            const del = this.authPayment.del == "1" ? true : false;

            const keys = Object.keys(this.allData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: "No.",
                    maxWidth: 80,
                    pinned: "left",
                    valueGetter: (params) => {
                        if (params.node.rowPinned) {
                            return "";
                        }
                        // ກວດວ່າມີຂໍ້ມູນແທ້ຫຼືບໍ່ ກ່ອນນັບ
                        if (params.data) {
                            return params.node.rowIndex + 1;
                        }
                        return "";
                    },

                    // valueGetter: (params) => {
                    //     return params.node.rowIndex + 1;
                    // },
                    // cellClass: (params) => {
                    //     return {
                    //         Paid: "bg-success text-white",
                    //         Approved: "bg-warning text-white",
                    //         Pending: "bg-danger text-white",
                    //     }[params.data.status];
                    // },
                    // cellRenderer: (params) => {
                    //     const status = params.data.status;
                    //     const color =
                    //         status == "Pending"
                    //             ? "bg-danger-subtle text-danger"
                    //             : status == "Approved"
                    //             ? "bg-secondary-subtle text-secondary"
                    //             : "bg-success-subtle text-success";
                    //     return `<span class="badge ${color}">${
                    //         params.node.rowIndex + 1
                    //     }</span>`;
                    // },
                },
                {
                    headerName: this.$t("company"),
                    field: "company",
                },
                {
                    headerName: this.$t("request-no"),
                    field: "request_no",
                    minWidth: 150,
                },
                {
                    headerName: this.$t("pr-no"),
                    field: "pr_no",
                },
                {
                    headerName: this.$t("vendor-code"),
                    field: "vendor_code",
                    minWidth: 150,
                },
                {
                    headerName: this.$t("vendor-name"),
                    field: "descr_en",
                    minWidth: 250,
                },
                {
                    headerName: this.$t("descr"),
                    field: "descr",
                    minWidth: 350,
                },
                {
                    headerName: this.$t("invoice-date"),
                    field: "invoice_date",
                    valueFormatter: ({ value }) => {
                        return value ? moment(value).format("DD-MM-YYYY") : "";
                    },
                },
                {
                    headerName: this.$t("count-day"),
                    field: "count_day",
                    minWidth: 100,
                    valueFormatter: ({ value }) => {
                        return value ? format(value, INT_FORMAT) : "";
                    },
                },
                {
                    headerName: this.$t("currency"),
                    field: "currency",
                },
                // {
                //     headerName: this.$t("amount"),
                //     field: "amount",
                //     minWidth: 180,
                //     cellClass: "text-end",
                //     //aggFunc: "sum",
                //     // valueFormatter: (params) => {
                //     //     return params.value
                //     //         ? format(params.value, INT_FORMAT)
                //     //         : "-";
                //     // },
                //     //valueGetter: (p) => Number(p.data.amount),
                //     valueFormatter: ({ value }) => {
                //         return value ? format(value, DEC_FORMAT) : "";
                //     },
                // },
                {
                    headerName: this.$t("amount"),
                    field: "amount",
                    minWidth: 180,
                    cellClass: "text-end",
                    valueFormatter: ({ value }) => {
                        return value ? format(value, DEC_FORMAT) : "";
                    },
                    cellClassRules: {
                        'fw-bold': (params) => params.data?.isTotal === true,
                    },
                },
                {
                    headerName: this.$t("equivalent-usd"),
                    field: "equivalent_usd",
                    minWidth: 160,
                    cellClass: "text-end",
                    aggFunc: "sum",
                    valueGetter: (p) => Number(p.data.equivalent_usd),
                    valueFormatter: (params) => {
                        return params.value
                            ? format(params.value, DEC_FORMAT)
                            : "-";
                    },
                },
                {
                    headerName: this.$t("exchange-rate"),
                    field: "exchange_rate",
                    minWidth: 150,
                    cellClass: "text-end",
                    valueFormatter: (params) => {
                        return params.value
                            ? format(params.value, DEC_FORMAT)
                            : "-";
                    },
                },
                {
                    headerName: this.$t("status"),
                    field: "status",
                    // cellRenderer: (params) => {
                    //     const status = params.data.status;
                    //     const color =
                    //         status == "Pending"
                    //             ? "bg-danger-subtle text-danger"
                    //             : status == "Approved"
                    //             ? "bg-secondary-subtle text-secondary"
                    //             : "bg-success-subtle text-success";
                    //     return `<span class="badge ${color} text-uppercase">${status}</span>`;
                    // },
                },
                {
                    headerName: this.$t("approved-by"),
                    field: "approved_by",
                    minWidth: 250,
                },
                {
                    headerName: this.$t("approved-date"),
                    field: "approved_date",
                    valueFormatter: ({ value }) => {
                        return value ? moment(value).format("DD-MM-YYYY") : "";
                    },
                },
                {
                    headerName: this.$t("payment-date"),
                    field: "payment_date",
                    filter: "agSetColumnFilter",
                    valueFormatter: ({ value }) => {
                        return value ? moment(value).format("DD-MM-YYYY") : "";
                    },
                },
                {
                    headerName: this.$t("remark"),
                    field: "remark",
                },
                {
                    headerName: this.$t("created-at"),
                    field: "created_at",
                    hide: true,
                    valueFormatter: ({ value }) => {
                        return value
                            ? moment(value).format("DD-MM-YYYY HH:mm")
                            : "";
                    },
                },
                {
                    headerName: this.$t("created-by"),
                    field: "created_by",
                    hide: true,
                },
                {
                    headerName: this.$t("updated-at"),
                    field: "updated_at",
                    hide: true,
                    valueFormatter: ({ value }) => {
                        return value
                            ? moment(value).format("DD-MM-YYYY HH:mm")
                            : "";
                    },
                },
                {
                    headerName: this.$t("updated-by"),
                    field: "updated_by",
                    hide: true,
                },
                // {
                //     headerName: this.$t("action"),
                //     filter: false,
                //     sortable: false,
                //     resizable: false,
                //     suppressMovable: true,
                //     suppressMenu: true,
                //     pinned: "right",
                //     minWidth: 70,
                //     maxWidth: edit && del ? 120 : edit || del ? 90 : 70,
                //     hide: edit || del ? false : true,
                //     cellRenderer: (params) => {
                //         const button = document.createElement("button");
                //         button.type = "button";
                //         button.className =
                //             "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                //         button.innerHTML = `<i class="ri-list-check"></i>`;
                //         button.title = "Treatments";
                //         button.onclick = () => this.viewDetail(params);

                //         const buttonEdit = button.cloneNode(true);
                //         buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                //         buttonEdit.title = "Edit";
                //         buttonEdit.onclick = () => this.editPayment(params);

                //         const buttonDelete = button.cloneNode(true);
                //         buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                //         buttonDelete.title = "Delete";
                //         buttonDelete.onclick = () => this.deleteRecord(params);

                //         const div = document.createElement("div");
                //         div.className =
                //             "d-flex gap-1 email-topbar-link align-items-end";
                //         // div.append(button, buttonEdit, buttonDelete);

                //         // div.append(button);
                //         params.node.rowIndex !==
                //             params.api.getDisplayedRowCount() - 1 && edit
                //             ? div.append(buttonEdit)
                //             : "";

                //         params.node.rowIndex !==
                //             params.api.getDisplayedRowCount() - 1 && del
                //             ? div.append(buttonDelete)
                //             : "";

                //         // edit ? div.append(buttonEdit) : "";
                //         // del ? div.append(buttonDelete) : "";

                //         return div;
                //     },
                // },
                {
                    headerName: this.$t("action"),
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 120 : edit || del ? 90 : 70,
                    hide: edit || del ? false : true,
                    cellRenderer: (params) => {
                        // ບໍ່ໃຫ້ມັນ action ກັບ pinned row
                        if (params.node.rowPinned) {
                            return null;
                        }

                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-list-check"></i>`;
                        button.title = "Treatments";
                        button.onclick = () => this.viewDetail(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "Edit";
                        buttonEdit.onclick = () => this.editPayment(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        params.node.rowIndex !==
                            params.api.getDisplayedRowCount() - 1 && edit
                            ? div.append(buttonEdit)
                            : "";

                        params.node.rowIndex !==
                            params.api.getDisplayedRowCount() - 1 && del
                            ? div.append(buttonDelete)
                            : "";

                        return div;
                    },
                }

            ];
        },
        // currencyTotals() {
        //     const result = {};
        //     this.allData.forEach((row) => {
        //     if (!result[row.currency]) {
        //         result[row.currency] = 0;
        //     }
        //     result[row.currency] += parseFloat(row.amount || 0);
        //     });

        //     // ແປງ object ເປັນ array ຂອງ row ລວມ
        //     return Object.entries(result).map(([currency, total]) => ({
        //     currency: `Total (${currency})`,
        //     amount: total,
        //     }));
        // },

        currencyTotals() {
            const result = {};
            this.allData.forEach((row) => {
                if (!result[row.currency]) {
                    result[row.currency] = 0;
                }
                result[row.currency] += parseFloat(row.amount || 0);
            });

            // ແປງ object ເປັນ array ຂອງ row ລວມ
            return Object.entries(result).map(([currency, total]) => ({
                currency: `Total (${currency})`,
                amount: total,
                isTotal: true,
            }));
        },
        currencyTotalsPending() {
            const result = {};
            this.pendingData.forEach((row) => {
                if (!result[row.currency]) {
                    result[row.currency] = 0;
                }
                result[row.currency] += parseFloat(row.amount || 0);
            });

            // ແປງ object ເປັນ array ຂອງ row ລວມ
            return Object.entries(result).map(([currency, total]) => ({
                currency: `Total (${currency})`,
                amount: total,
                isTotal: true,
            }));
        },
        currencyTotalsApprove() {
            const result = {};
            this.approvedData.forEach((row) => {
                if (!result[row.currency]) {
                    result[row.currency] = 0;
                }
                result[row.currency] += parseFloat(row.amount || 0);
            });

            // ແປງ object ເປັນ array ຂອງ row ລວມ
            return Object.entries(result).map(([currency, total]) => ({
                currency: `Total (${currency})`,
                amount: total,
                isTotal: true,
            }));
        },
        currencyTotalsPaid() {
            const result = {};
            this.paidData.forEach((row) => {
                if (!result[row.currency]) {
                    result[row.currency] = 0;
                }
                result[row.currency] += parseFloat(row.amount || 0);
            });

            // ແປງ object ເປັນ array ຂອງ row ລວມ
            return Object.entries(result).map(([currency, total]) => ({
                currency: `Total (${currency})`,
                amount: total,
                isTotal: true,
            }));
        },
    },

    mounted() {
        flatpickr(".flatpickr-range", {
            altInput: true,
            mode: "range",
            altFormat: "d-m-Y",
            // defaultDate: this.dateRange,
        });
    },

    methods: {
        //ເອົາເສັ້ນ pinnedBottomRowData ອອກ, ເສັ້ນໂຕ Total ສະຫຼຸບຂອງສະກຸນເງິນ
        getRowStyle(params) {
            if (params.node.rowPinned === 'bottom') {
            return {
                borderTop: 'none',
                borderBottom: 'none',
                backgroundColor: '#f7f7f7',
                fontWeight: 'bold',
            };
            }
            return null;
        },

        onGridReady(params) {
            this.gridApi = params.api;
            this.gridColumnApi = params.columnApi;
            // ສະແດງຜົນຕາມສະກຸນເງິນ
            this.gridApi.setPinnedBottomRowData(this.currencyTotals);
        },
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
                    this.fetchFilterPayment();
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

        resetFilter() {
            this.filterByDate = "approved_date";
            this.dateRange = null;
            this.filterByCompany = null;
            this.filterByStatus = null;

            flatpickr("#date-range", {
                altInput: true,
                mode: "range",
                altFormat: "d-m-Y",
            }).clear();

            this.fetchFilterPayment();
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

        async fetchFilterPayment() {
            this.isLoading = true;

            const dateFrom = this.dateRange?.split(" to ")[0] || null;
            const dateTo = this.dateRange?.split(" to ")[1] || null;
            const company = this.filterByCompany?.join(", ") || null;
            // const status = this.filterByStatus?.join(", ") || null;

            const items = [
                {
                    item: "all",
                    dateBy: "invoice_date",
                    status: "pending,approved,paid",
                },
                { item: "pending", dateBy: "invoice_date", status: "pending" },
                {
                    item: "approved",
                    dateBy: "approved_date",
                    status: "approved",
                },
                { item: "paid", dateBy: "payment_date", status: "paid" },
            ];

            const promises = items.map((item) =>
                axios.get(
                    `/api/fa/filter_payment?from=${dateFrom}&to=${dateTo}&company=${company}&date=${item.dateBy}&status=${item.status}`,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                )
            );

            const responses = await Promise.all(promises);
            responses.forEach((response, key) => {
                this[`${this.formatItem(items[key].item)}Data`] = response.data;
            });

            this.isLoading = false;
        },

        async fetchData() {
            this.isLoading = true;
            await Promise.all([
                // this.fetchFunction("code"),
                this.fetchFunction("payment"),
            ]);
            this.isLoading = false;
        },

        async fetchAuth() {
            const items = [
                { submenu: "M04S01", item: "Payment" }
            ];

            const promises = items.map((item) =>
                axios.get(`/api/auth/auth-action?submenu=${item.submenu}`, {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                })
            );

            const responses = await Promise.all(promises);
            responses.forEach((response, key) => {
                this[`auth${items[key].item}`] = response.data[0];
                // console.log(this[`auth${items[key].item}`]);
            });
        },
    },

    async created() {
        await this.fetchAuth();
        this.fetchFilterPayment();
        this.fetchFunction("code");
        this.fetchFunction("exchange");

        // await this.fetchData();
        // await this.fetchAuthAccess();
        // await this.fetchLookup();
    },
};
</script>

<style scoped>
    ::v-deep(.ag-theme-quartz .ag-row-pinned-bottom .ag-cell) {
    border-top: none !important;
    border-bottom: none !important;
    background-color: #f7f7f7;
    font-weight: bold;
    }
</style>