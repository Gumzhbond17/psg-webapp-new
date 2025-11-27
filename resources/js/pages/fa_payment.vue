<template>
    <div>
        <div v-if="isLoading">
            <loading />
        </div>
        <div v-else>
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="row g-4">
                        <div class="col-sm-auto d-inline-block">
                            <div class="flex-grow-1">
                                <div class="flex-grow-1">
                                    <h4 class="card-title mb-0 fw-semibold">
                                        {{ activeTab }}
                                    </h4>
                                    <div v-if="!filterRange">
                                        <p class="text-muted mb-0">
                                            <!-- All data in the system. -->
                                            {{ $t("all-data-system") }}
                                        </p>
                                    </div>
                                    <div v-else>
                                        <p
                                            v-if="filterRange?.split(' to ')[1]"
                                            class="text-muted mb-0"
                                        >
                                            Filtered results from
                                            {{
                                                store.fullMDY(
                                                    filterRange?.split(
                                                        " to "
                                                    )[0]
                                                )
                                            }}
                                            to
                                            {{
                                                store.fullMDY(
                                                    filterRange?.split(
                                                        " to "
                                                    )[1]
                                                )
                                            }}.
                                        </p>
                                        <p v-else class="text-muted mb-0">
                                            Filtered results on
                                            {{
                                                store.fullMDY(
                                                    filterRange?.split(
                                                        " to "
                                                    )[0]
                                                )
                                            }}.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-auto ms-auto">
                            <div class="hstack gap-2">
                                <button
                                    v-if="
                                        authoriseUser.some((e) => e.new == '1')
                                    "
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
                                    @click="filterOpen"
                                >
                                    <i
                                        class="ri-filter-3-fill align-bottom me-1"
                                    ></i>
                                    <!-- Filters -->
                                    {{ $t("filter") }}
                                </button>
                                <button
                                    class="btn btn-soft-info btn-icon"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    <i class="ri-more-2-fill fs-14"></i>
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
                                            @click="exchangeRateOpen"
                                        >
                                            <i
                                                class="ri-exchange-dollar-line align-bottom me-2 text-muted"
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
                    class="nav nav-tabs nav-tabs-custom nav-secondary mb-0 border-0"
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
                            tabindex="-1"
                            @click="onTabSelected('All Payments')"
                        >
                            <i class="ri-file-copy-2-line align-bottom"></i>
                            {{ $t("all-payment") }}
                            <span
                                v-if="paymentAll.length"
                                class="badge bg-success-subtle align-middle ms-1 text-body"
                                >{{ paymentAll.length }}</span
                            >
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
                            @click="onTabSelected('Pending Payments')"
                        >
                            <i class="ri-time-line align-bottom"></i>
                            {{ $t("pending") }}
                            <span
                                v-if="paymentPending.length"
                                class="badge bg-danger-subtle align-middle ms-1 text-danger"
                                >{{ paymentPending.length }}</span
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
                            @click="onTabSelected('Requested Payments')"
                        >
                            <i class="ri-checkbox-line align-bottom"></i>
                            {{ $t("requested") }}
                            <span
                                v-if="paymentRequest.length"
                                class="badge bg-primary-subtle align-middle ms-1 text-primary"
                                >{{ paymentRequest.length }}</span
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
                            @click="onTabSelected('Approved Payments')"
                        >
                            <i
                                class="ri-checkbox-multiple-line align-bottom"
                            ></i>
                            {{ $t("approved") }}
                            <span
                                v-if="paymentApprove.length"
                                class="badge bg-secondary-subtle align-middle ms-1 text-secondary"
                                >{{ paymentApprove.length }}</span
                            >
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a
                            class="nav-link py-3"
                            data-bs-toggle="tab"
                            id="payment-tab5"
                            href="#payment-content5"
                            role="tab"
                            aria-selected="true"
                            @click="onTabSelected('Released Payments')"
                        >
                            <i class="ri-check-double-line align-bottom"></i>
                            {{ $t("paid") }}
                            <span
                                v-if="paymentReleased.length"
                                class="badge bg-success-subtle align-middle ms-1 text-success"
                                >{{ paymentReleased.length }}</span
                            >
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div
                        class="tab-pane active show"
                        id="payment-content1"
                        role="tabpanel"
                    >
                        <!-- domLayout="autoHeight" -->
                        <div class="fa-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 15.4rem)"
                                animateRows="false"
                                :columnDefs="columnDefs"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                :rowData="paymentAll"
                                :headerHeight="35"
                                :rowHeight="32"
                                :defaultColDef="defaultColDef"
                                :autoGroupColumnDef="autoGroupColumnDef"
                                :groupDefaultExpanded="1"
                                :suppressAggFuncInHeader="true"
                                :groupRowTotal="true"
                                :grandTotalRow="'bottom'"
                            ></ag-grid-vue>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment-content2" role="tabpanel">
                        <div class="fa-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 15.4rem)"
                                animateRows="false"
                                :columnDefs="columnDefs"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                :rowData="paymentPending"
                                :headerHeight="35"
                                :rowHeight="32"
                                :defaultColDef="defaultColDef"
                                :autoGroupColumnDef="autoGroupColumnDef"
                                :groupDefaultExpanded="1"
                                :suppressAggFuncInHeader="true"
                                :groupRowTotal="true"
                                :grandTotalRow="'bottom'"
                            ></ag-grid-vue>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment-content3" role="tabpanel">
                        <div class="fa-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 15.4rem)"
                                animateRows="false"
                                :columnDefs="columnDefs"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                :rowData="paymentRequest"
                                :headerHeight="35"
                                :rowHeight="32"
                                :defaultColDef="defaultColDef"
                                :autoGroupColumnDef="autoGroupColumnDef"
                                :groupDefaultExpanded="1"
                                :suppressAggFuncInHeader="true"
                                :groupRowTotal="true"
                                :grandTotalRow="'bottom'"
                            ></ag-grid-vue>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment-content4" role="tabpanel">
                        <div class="fa-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 15.4rem)"
                                animateRows="false"
                                :columnDefs="columnDefs"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                :rowData="paymentApprove"
                                :headerHeight="35"
                                :rowHeight="32"
                                :defaultColDef="defaultColDef"
                                :autoGroupColumnDef="autoGroupColumnDef"
                                :groupDefaultExpanded="1"
                                :suppressAggFuncInHeader="true"
                                :groupRowTotal="true"
                                :grandTotalRow="'bottom'"
                            ></ag-grid-vue>
                        </div>
                    </div>
                    <div class="tab-pane" id="payment-content5" role="tabpanel">
                        <div class="fa-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 15.4rem)"
                                animateRows="false"
                                :columnDefs="columnDefs"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                :rowData="paymentReleased"
                                :headerHeight="35"
                                :rowHeight="32"
                                :defaultColDef="defaultColDef"
                                :autoGroupColumnDef="autoGroupColumnDef"
                                :groupDefaultExpanded="1"
                                :suppressAggFuncInHeader="true"
                                :groupRowTotal="true"
                                :grandTotalRow="'bottom'"
                            ></ag-grid-vue>
                        </div>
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
            <div class="offcanvas-header bg-light">
                <h5 class="offcanvas-title" id="offcanvasExampleLabel">
                    Payment Fliters
                </h5>
                <button
                    type="button"
                    class="btn-close text-reset"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"
                ></button>
            </div>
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
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label
                                                        for="nameInput"
                                                        class="form-label col-form-label"
                                                        >Date | Date Range
                                                    </label>
                                                    <input
                                                        id="date-range"
                                                        type="text"
                                                        class="form-control flatpickr-input flatpickr-range cursor-pointer"
                                                        placeholder="Select a date/date range"
                                                        v-model="dateRange"
                                                    />
                                                </div>
                                                <div class="col-12">
                                                    <div
                                                        class="form-check form-check-info mt-2"
                                                    >
                                                        <label
                                                            class="list-group-item"
                                                        >
                                                            <input
                                                                class="form-check-input"
                                                                type="checkbox"
                                                                v-model="
                                                                    selectAll
                                                                "
                                                                @click="
                                                                    selectAllItem
                                                                "
                                                            />
                                                            <span
                                                                v-if="selectAll"
                                                                class="cursor-pointer mg-t-2 text-danger fw-semibold"
                                                                >Unselect all
                                                                Companies</span
                                                            >
                                                            <span
                                                                v-else
                                                                class="cursor-pointer mg-t-2 text-primary fw-semibold"
                                                                >Select all
                                                                Companies</span
                                                            >
                                                        </label>
                                                    </div>
                                                    <!-- <div v-else>No data</div> -->
                                                    <ul
                                                        class="ps-0"
                                                        data-simplebar
                                                    >
                                                        <li
                                                            v-for="(
                                                                item, index
                                                            ) in authoriseUser.filter(
                                                                (e) =>
                                                                    e.acc == '1'
                                                            )"
                                                            :key="index"
                                                            class="text-capitalize overflow-hidden text-truncate"
                                                            style="
                                                                list-style: none;
                                                            "
                                                        >
                                                            <div
                                                                class="form-check form-check-info"
                                                            >
                                                                <label
                                                                    class="list-group-item pt-1"
                                                                    style="
                                                                        font-weight: 400;
                                                                    "
                                                                >
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="checkbox"
                                                                        :value="
                                                                            item.company_id
                                                                        "
                                                                        v-model="
                                                                            selectedList
                                                                        "
                                                                    />
                                                                    <span
                                                                        class="cursor-pointer"
                                                                        >{{
                                                                            item.company_code
                                                                        }}
                                                                    </span>
                                                                    <span
                                                                        class="text-muted"
                                                                    >
                                                                        -
                                                                        {{
                                                                            item.company_en
                                                                        }}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </li>
                                                    </ul>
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
                            @click="clearFilter"
                        >
                            Clear Filters
                        </button>
                    </div>
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-success w-100"
                            data-bs-dismiss="offcanvas"
                            :class="validateFilter"
                            @click="filterSubmit"
                        >
                            Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exchange Rate -->
        <div
            class="offcanvas offcanvas-end border-0"
            tabindex="-1"
            id="exchange-offcanvas"
        >
            <div
                class="d-flex align-items-center bg-danger bg-gradient p-4 offcanvas-header"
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
                                                ) in tempExchangeRate"
                                                :key="index"
                                                class="row mb-2"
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
                            class="btn btn-primary w-100"
                            data-bs-dismiss="offcanvas"
                            @click="updateExchange"
                        >
                            <i class="ri-save-3-fill me-2"></i
                            >{{ $t("save-changes") }}
                        </button>
                    </div>
                    <div class="col-6">
                        <button
                            type="button"
                            class="btn btn-light w-100"
                            data-bs-dismiss="offcanvas"
                        >
                            <i class="ri-close-circle-fill me-2"></i
                            >{{ $t("close") }}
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
                class="modal-dialog modal-xl modal-dialog-centered"
            >
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'new'" class="modal-title">
                            {{ $t("add") }}{{ $t("payment") }}
                        </h5>
                        <h5 v-if="action == 'edit'" class="modal-title">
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
                                    >{{ $t("request-no") }}
                                    <!-- <span class="text-danger">*</span> -->
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    :placeholder="
                                        $t('enter') + $t('request-no')
                                    "
                                    v-model.trim="frmPayment.request_no"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("po-no") }}
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('po-no')"
                                    v-model.trim="frmPayment.po_no"
                                />
                            </div>
                            <div class="col-lg-6">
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
                                    v-model="frmPayment.vendor_id"
                                />
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label"
                                    >{{ $t("payment-desc") }}
                                    <span class="text-danger">*</span></label
                                >
                                <textarea
                                    class="form-control"
                                    rows="2"
                                    :placeholder="$t('enter') + $t('descr')"
                                    v-model.trim="frmPayment.descr"
                                    maxlength="500"
                                ></textarea>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label"
                                    >{{ $t("company") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="true"
                                    :searchStart="false"
                                    :options="optCompany"
                                    :placeholder="$t('select')"
                                    v-model="frmPayment.company_id"
                                />
                            </div>

                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("currency") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="true"
                                    :searchStart="true"
                                    :options="optCurrency"
                                    :placeholder="$t('select')"
                                    v-model="frmPayment.currency"
                                    @select="onCurrencySelected"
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
                                    v-model="frmPayment.amount"
                                />
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label"
                                    >{{ $t("exchange-rate") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <cleave
                                    id="amount"
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('amount')"
                                    v-model="frmPayment.exchange_rate"
                                />
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label"
                                    >{{ $t("equivalent-usd") }}
                                </label>
                                <cleave
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('equivalent-usd')"
                                    v-model="frmPayment.equivalent_usd"
                                    readonly
                                />
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label"
                                    >Payment {{ $t("status") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="false"
                                    :searchStart="true"
                                    :options="optStatus"
                                    :placeholder="$t('select')"
                                    v-model="frmPayment.payment_status"
                                    @select="onStatusSelected"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label"
                                    >{{ $t("requested-person") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status !==
                                            'Pending'
                                        "
                                        class="text-danger"
                                        >*</span
                                    ></label
                                >
                                <input
                                    type="text"
                                    id="requested-by"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('request')"
                                    v-model.trim="frmPayment.requested_by"
                                />
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label">
                                    {{ $t("request-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status !==
                                            'Pending'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="requested-date"
                                    class="form-control"
                                    v-model="frmPayment.requested_date"
                                />
                            </div>
                            <div class="col-lg-2">
                                <div
                                    v-if="
                                        frmPayment.payment_status !==
                                            'Released' &&
                                        frmPayment.payment_status !== 'Approved'
                                    "
                                >
                                    <label class="form-label"
                                        >{{ $t("approved-by") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('approved-by')"
                                        disabled
                                    />
                                </div>
                                <div
                                    v-if="
                                        frmPayment.payment_status ==
                                            'Released' ||
                                        frmPayment.payment_status == 'Approved'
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
                                        v-model="frmPayment.approved_by"
                                    />
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">
                                    {{ $t("approved-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status ==
                                                'Released' ||
                                            frmPayment.payment_status ==
                                                'Approved'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="approved-date"
                                    class="form-control"
                                    v-model="frmPayment.approved_date"
                                />
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label">
                                    {{ $t("payment-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status ==
                                            'Released'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="released-date"
                                    class="form-control"
                                    v-model="frmPayment.released_date"
                                />
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label"
                                    >{{ $t("remark") }}
                                </label>
                                <textarea
                                    class="form-control"
                                    rows="1"
                                    :placeholder="$t('enter') + $t('remark')"
                                    v-model.trim="frmPayment.remark"
                                    maxlength="250"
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
                                <i class="ri-close-circle-fill me-2"></i
                                >{{ $t("close") }}
                            </button>
                            <button
                                v-if="action == 'new'"
                                type="button"
                                class="btn btn-info"
                                :class="validateFrmPayment"
                                @click="addPayment"
                            >
                                <!-- {{ $t("add") }}{{ $t("payment") }} -->
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save") }}
                            </button>
                            <button
                                v-if="action == 'edit'"
                                type="button"
                                class="btn btn-primary"
                                :class="validateFrmPayment"
                                @click="updatePayment"
                            >
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save-changes") }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status-modal -->
        <div
            class="modal fade zoomIn"
            id="status-modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div
                id="tree-modal-size"
                class="modal-dialog modal-md modal-dialog-centered"
            >
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title">
                            <!-- Update Payment Status -->
                            {{ $t("update-payment-status") }}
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
                            <div class="col-lg-6 col-6">
                                <label class="form-label"
                                    >{{ $t("status") + $t("payment") }}
                                    <span class="text-danger">*</span></label
                                >
                                <multiselect
                                    :searchable="false"
                                    :searchStart="true"
                                    :options="optStatus"
                                    :placeholder="$t('select')"
                                    v-model="frmPayment.payment_status"
                                    @select="onUpdateStatusSelected"
                                />
                            </div>
                            <div class="col-lg-6 col-6">
                                <label class="form-label"
                                    >{{ $t("requested-person") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status !==
                                            'Pending'
                                        "
                                        class="text-danger"
                                        >*</span
                                    ></label
                                >
                                <input
                                    type="text"
                                    id="update-requested-by"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('request')"
                                    v-model.trim="frmPayment.requested_by"
                                />
                            </div>
                            <div class="col-lg-6 col-6">
                                <label class="form-label">
                                    {{ $t("request-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status !==
                                            'Pending'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="update-requested-date"
                                    class="form-control"
                                    v-model="frmPayment.requested_date"
                                />
                            </div>
                            <div class="col-lg-6 col-6">
                                <div
                                    v-if="
                                        frmPayment.payment_status !==
                                            'Released' &&
                                        frmPayment.payment_status !== 'Approved'
                                    "
                                >
                                    <label class="form-label"
                                        >{{ $t("approved-by") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('approved-by')"
                                        disabled
                                    />
                                </div>
                                <div
                                    v-if="
                                        frmPayment.payment_status ==
                                            'Released' ||
                                        frmPayment.payment_status == 'Approved'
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
                                        v-model="frmPayment.approved_by"
                                    />
                                </div>
                            </div>
                            <div class="col-lg-6 col-6">
                                <label class="form-label">
                                    {{ $t("approved-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status ==
                                                'Released' ||
                                            frmPayment.payment_status ==
                                                'Approved'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="update-approved-date"
                                    class="form-control"
                                    v-model="frmPayment.approved_date"
                                />
                            </div>
                            <div class="col-lg-6 col-6">
                                <label class="form-label">
                                    {{ $t("payment-date") }}
                                    <span
                                        v-if="
                                            frmPayment.payment_status ==
                                            'Released'
                                        "
                                        class="text-danger"
                                        >*</span
                                    >
                                </label>
                                <input
                                    type="date"
                                    id="update-released-date"
                                    class="form-control"
                                    v-model="frmPayment.released_date"
                                />
                            </div>
                            <div class="col-lg-12 col-12">
                                <label class="form-label"
                                    >{{ $t("remark") }}
                                </label>
                                <textarea
                                    class="form-control"
                                    rows="1"
                                    :placeholder="$t('enter') + $t('remark')"
                                    v-model.trim="frmPayment.remark"
                                    maxlength="250"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="display: block">
                        <div class="hstack gap-2 justify-content-end">
                            <button
                                type="button"
                                class="btn btn-primary"
                                :class="validateStatusUpdate"
                                @click="updatePaymentStatus"
                            >
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save-changes") }}
                            </button>
                            <button
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                <i class="ri-close-circle-fill me-2"></i
                                >{{ $t("close") }}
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
                                    class="btn btn-soft-danger"
                                    @click="deleteConfirm"
                                >
                                    <i class="ri-delete-bin-5-fill me-2"></i
                                    >{{ $t("yes") }}, {{ $t("delete") }}
                                </button>
                                <button
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    <i class="ri-close-circle-fill me-2"></i
                                    >{{ $t("cancel") }}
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
import { useGlobalParamStore } from "../stores/globalParam.ts";
import { format } from "numerable";
import _ from "lodash";
import Starter from "../components/starter.vue";

const toastr = useToastr();
const INT_FORMAT = "0,0";
const DEC_FORMAT = "0,0.00";
export default {
    name: "PsgWebappFaPayment",
    components: { AgGridVue, Starter },
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
            globalParamStore: useGlobalParamStore(),
        };
    },

    data() {
        return {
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
            defaultColDef: {
                flex: 1,
                minWidth: 120,
                sortable: true,
                resizable: true,
                suppressMovable: true,
                suppressMenu: true,
                filterParams: { buttons: ["reset"] },
            },

            autoGroupColumnDef: {
                minWidth: 100,
                headerName: this.$t("company"),
                // headerName: "Company",
                // cellRendererParams: {
                //     suppressCount: true,
                // },
                pinned: "left",
                width: 120,
            },

            frmPayment: {
                id: null,
                request_no: null,
                po_no: null,
                vendor_id: null,
                descr: null,
                company_id: null,
                currency: null,
                amount: null,
                exchange_rate: null,
                equivalent_usd: null,
                payment_status: null,
                requested_by: null,
                requested_date: null,
                approved_by: null,
                approved_date: null,
                released_date: null,
                remark: null,
            },

            authoriseUser: [],
            paymentAll: [],
            paymentPending: [],
            paymentRequest: [],
            paymentApprove: [],
            paymentReleased: [],

            lkpCode: [],
            lkpCompany: [],
            lkpVendor: [],
            exchangeRate: [],

            dateRange: null,
            dateFr: null,
            dateTo: null,
            filterRange: null,
            filterCompany: null,

            selectAll: false,
            selectedList: [],
            tempExchangeRate: [],
            activeTab: null,
            search: "",
            action: "add",
            isLoading: false,
        };
    },

    mounted() {
        const disabledDate = new Date(
            this.globalParamStore.getLastAvailableDate
        );
        const maxDate = Math.max(disabledDate);
        flatpickr("#date-range", {
            altInput: true,
            mode: "range",
            altFormat: "d-m-Y",
            maxDate,
        });
    },

    watch: {
        selectedList(newVal) {
            newVal.length > 0 &&
            newVal.length ==
                this.authoriseUser.filter((e) => e.acc == "1").length
                ? (this.selectAll = true)
                : (this.selectAll = false);
        },

        "frmPayment.exchange_rate"(newVal) {
            this.frmPayment.equivalent_usd = this.frmPayment.amount / newVal;
        },

        "frmPayment.amount"(newVal) {
            this.frmPayment.equivalent_usd =
                newVal / this.frmPayment.exchange_rate;
        },
    },

    computed: {
        optCompany() {
            const companySet = new Set(
                this.authoriseUser
                    .filter((e) => e.new == "1")
                    .map((e) => e.company_id)
            );

            return this.lkpCompany
                .filter((e) => companySet.has(e.id))
                .map((e) => ({
                    value: e.id,
                    label: e.company_code + " - " + e.company_en,
                }));
        },

        optVendorCode() {
            return this.lkpVendor
                .filter((e) => e.active == "1")
                .map((e) => ({
                    value: e.id,
                    label: e.vendor_code + " - " + e.descr_en,
                }));
        },

        optCurrency() {
            return this.lkpCode
                .filter((e) => e.category == "Currency" && e.active == "1")
                .map(({ code, descr_en }) => ({
                    value: code,
                    label: `${code} - ${descr_en}`,
                }));
        },

        optStatus() {
            return this.lkpCode
                .filter(
                    (e) => e.category == "Payment Status" && e.active == "1"
                )
                .map((e) => e.code);
        },

        optApprovedBy() {
            return this.lkpCode
                .filter(
                    (e) => e.category == "Authority Person" && e.active == "1"
                )
                .map((e) => e.code);
        },

        validateFilter() {
            return this.dateFr && this.dateTo && this.selectedList.length > 0
                ? ""
                : "disabled";
        },

        validateFrmPayment() {
            const f = this.frmPayment;
            const requiredFields = [
                "vendor_id",
                "descr",
                "company_id",
                "currency",
                "exchange_rate",
                "amount",
                "payment_status",
            ];
            const extraFields =
                f.payment_status == "Requested"
                    ? ["requested_by", "requested_date"]
                    : f.payment_status == "Approved"
                    ? [
                          "requested_by",
                          "requested_date",
                          "approved_by",
                          "approved_date",
                      ]
                    : f.payment_status == "Released"
                    ? [
                          "requested_by",
                          "requested_date",
                          "approved_by",
                          "approved_date",
                          "released_date",
                      ]
                    : [];
            return requiredFields.concat(extraFields).every((key) => f[key])
                ? ""
                : "disabled";
        },

        validateStatusUpdate() {
            const f = this.frmPayment;
            const requiredFields = ["payment_status"];
            const extraFields =
                f.payment_status == "Requested"
                    ? ["requested_by", "requested_date"]
                    : f.payment_status == "Approved"
                    ? [
                          "requested_by",
                          "requested_date",
                          "approved_by",
                          "approved_date",
                      ]
                    : f.payment_status == "Released"
                    ? [
                          "requested_by",
                          "requested_date",
                          "approved_by",
                          "approved_date",
                          "released_date",
                      ]
                    : [];
            return requiredFields.concat(extraFields).every((key) => f[key])
                ? ""
                : "disabled";
        },

        columnDefs() {
            const edit = this.authoriseUser.some((e) => e.edit == "1");
            const del = this.authoriseUser.some((e) => e.del == "1");

            const currencyDefault = ["USD", "THB", "LAK"];
            const currencySet = new Set(
                this.paymentAll.length
                    ? Object.keys(this.paymentAll[0]).filter(
                          (key) =>
                              this.lkpCode.some(
                                  (e) =>
                                      e.category == "Currency" && e.code == key
                              ) && !currencyDefault.includes(key)
                      )
                    : []
            );
            const currency = currencyDefault.concat(Array.from(currencySet));

            return [
                {
                    headerName: this.$t("company-code"),
                    field: "company_code",
                    sortable: true,
                    filter: true,
                    rowGroup: true,
                    hide: true,
                    minWidth: 100,
                },
                {
                    headerName: this.$t("request-no"),
                    field: "request_no",
                    sortable: true,
                    filter: true,
                    minWidth: 120,
                },
                {
                    headerName: this.$t("po-no"),
                    field: "po_no",
                    sortable: true,
                    filter: true,
                    minWidth: 100,
                },
                {
                    headerName: this.$t("vendor-code"),
                    field: "vendor_code",
                    sortable: true,
                    filter: true,
                    minWidth: 100,
                },
                {
                    headerName: this.$t("vendor-name"),
                    field: "vendor_name",
                    sortable: true,
                    filter: true,
                    minWidth: 200,
                },
                {
                    headerName: this.$t("descr"),
                    field: "descr",
                    sortable: true,
                    filter: true,
                    minWidth: 220,
                },
                {
                    headerName: this.$t("status"),
                    field: "payment_status",
                    sortable: true,
                    filter: true,
                    minWidth: 100,
                    cellRenderer: (params) => {
                        const status = params.data?.payment_status || "";
                        const color =
                            status == "Pending"
                                ? "bg-danger-subtle text-danger"
                                : status == "Requested"
                                ? "bg-primary-subtle text-primary"
                                : status == "Approved"
                                ? "bg-info-subtle text-info"
                                : status == "Released"
                                ? "bg-success-subtle text-success"
                                : "";

                        const link = document.createElement("a");
                        link.className =
                            "link-secondary badge fs-11 fw-medium py-1 " +
                            color;
                        link.href = "javascript:void(0)";
                        link.textContent = status;
                        link.onclick = () => this.updateStatusOpen(params);
                        return link;
                    },
                },
                {
                    headerName: this.$t("payment-origin-currency"),
                    children: [
                        // Dynamic Currency Columns
                        ...currency.map((currency) => ({
                            headerName: currency,
                            field: currency,
                            sortable: true,
                            aggFunc: "sum",
                            cellClass: "text-end",
                            valueGetter: (params) =>
                                Number(params.data?.[currency] || 0),
                            valueFormatter: (params) => {
                                return format(params.value || null, DEC_FORMAT);
                            },
                        })),
                        // {
                        //     headerName: "USD",
                        //     field: "USD",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.USD),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                        // {
                        //     headerName: "THB",
                        //     field: "THB",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.THB),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                        // {
                        //     headerName: "LAK",
                        //     field: "LAK",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.LAK),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                        // {
                        //     headerName: "VND",
                        //     field: "VND",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.VND),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                        // {
                        //     headerName: "CNY",
                        //     field: "CNY",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.CNY),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                        // {
                        //     headerName: "AUD",
                        //     field: "AUD",
                        //     sortable: true,
                        //     aggFunc: "sum",
                        //     cellClass: "text-end",
                        //     valueGetter: (params) => Number(params.data.AUD),
                        //     valueFormatter: (params) => {
                        //         return format(params.value || null, DEC_FORMAT);
                        //     },
                        // },
                    ],
                },
                {
                    headerName: this.$t("exchange-rate"),
                    field: "exchange_rate",
                    sortable: true,
                    cellClass: "text-end",
                    valueFormatter: (params) => {
                        return format(params.value || null, DEC_FORMAT);
                    },
                    hide: true,
                },
                {
                    headerName: this.$t("equivalent-usd"),
                    field: "equivalent_usd",
                    sortable: true,
                    aggFunc: "sum",
                    cellClass: "text-end",
                    valueGetter: (params) => Number(params.data.equivalent_usd),
                    valueFormatter: (params) => {
                        return format(params.value || null, DEC_FORMAT);
                    },
                },
                {
                    headerName: this.$t("requested-person"),
                    children: [
                        {
                            headerName: this.$t("name"),
                            field: "requested_by",
                            sortable: true,
                            filter: true,
                        },
                        {
                            headerName: this.$t("request-date"),
                            field: "requested_date",
                            sortable: true,
                            cellClass: "text-center",
                            valueFormatter: ({ value }) => {
                                return value
                                    ? moment(value).format("DD-MM-YYYY")
                                    : "";
                            },
                        },
                    ],
                },
                {
                    headerName: this.$t("approved-by"),
                    children: [
                        {
                            headerName: this.$t("name"),
                            field: "approved_by",
                            sortable: true,
                            filter: true,
                        },
                        {
                            headerName: this.$t("approved-date"),
                            field: "approved_date",
                            sortable: true,
                            cellClass: "text-center",
                            valueFormatter: ({ value }) => {
                                return value
                                    ? moment(value).format("DD-MM-YYYY")
                                    : "";
                            },
                        },
                    ],
                },
                {
                    headerName: this.$t("payment-date"),
                    field: "released_date",
                    sortable: true,
                    cellClass: "text-center",
                    valueFormatter: ({ value }) => {
                        return value ? moment(value).format("DD-MM-YYYY") : "";
                    },
                },
                {
                    headerName: this.$t("remark"),
                    field: "remark",
                    sortable: true,
                    filter: true,
                },
                {
                    headerName: this.$t("created-by"),
                    field: "created_by",
                    sortable: true,
                    filter: true,
                    hide: true,
                },
                {
                    headerName: this.$t("created-at"),
                    field: "created_at",
                    sortable: true,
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
                    sortable: true,
                    filter: true,
                    hide: true,
                },
                {
                    headerName: this.$t("updated-at"),
                    field: "updated_at",
                    sortable: true,
                    hide: true,
                    valueFormatter: ({ value }) => {
                        return value
                            ? moment(value).format("DD-MM-YYYY HH:mm")
                            : "";
                    },
                },
                {
                    headerName: this.$t("action"),
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 90 : edit || del ? 70 : 0,
                    hide: edit || del ? false : true,
                    cellRenderer: (params) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-list-check"></i>`;
                        button.title = "Treatments";
                        button.onclick = () => this.viewDetail(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-line"></i>`;
                        buttonEdit.title = "Edit";
                        buttonEdit.onclick = () => this.editPayment(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-line"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        params.data?.payment_status && edit
                            ? div.append(buttonEdit)
                            : "";
                        params.data?.payment_status && del
                            ? div.append(buttonDelete)
                            : "";

                        return div;
                    },
                },
            ];
        },
    },

    methods: {
        async fetchLookup() {
            const tables = [
                { table: "fa_lkp_code", data: "lkpCode" },
                { table: "fa_lkp_company", data: "lkpCompany" },
                { table: "fa_lkp_vendor", data: "lkpVendor" },
                { table: "fa_exchange_rate", data: "exchangeRate" },
            ];

            const promises = tables.map((item) =>
                axios.get(`/api/fa/fetch_table?table=${item.table}`, {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                })
            );
            const responses = await Promise.all(promises);
            responses.forEach((response, key) => {
                this[this.formatItem(tables[key].data)] = response.data;
            });
        },

        async fetchPayment() {
            const items = [
                {
                    name: "paymentAll",
                    dateCol: "created_at",
                    status: "Pending,Requested,Approved,Released",
                },
                {
                    name: "paymentPending",
                    dateCol: "created_at",
                    status: "Pending",
                },
                {
                    name: "paymentRequest",
                    dateCol: "requested_date",
                    status: "Requested",
                },
                {
                    name: "paymentApprove",
                    dateCol: "approved_date",
                    status: "Approved",
                },
                {
                    name: "paymentReleased",
                    dateCol: "released_date",
                    status: "Released",
                },
            ];
            const promises = items.map((item) =>
                axios.get(
                    `/api/fa/payment_detail?dateFr=${this.dateFr}&dateTo=${this.dateTo}&company=${this.selectedList}&dateCol=${item.dateCol}&status=${item.status}`,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                )
            );
            const responses = await Promise.all(promises);
            responses.forEach((response, key) => {
                this[this.formatItem(items[key].name)] = response.data;
            });
        },

        async fetchData() {
            this.isLoading = true;
            await this.fetchFunction("authorise_user");

            this.dateFr = "2020-01-01";
            this.dateTo = moment().format("YYYY-MM-DD");

            this.selectedList =
                this.authoriseUser
                    .filter((e) => e.acc == "1")
                    .map((e) => e.company_id)
                    .join(",") || null;

            await this.fetchPayment();
            await this.fetchLookup();

            this.activeTab = "All Payments";
            this.isLoading = false;
        },

        filterOpen() {
            const authAccess = this.authoriseUser
                .filter((e) => e.acc == "1")
                .map((e) => e.company_id);

            this.selectedList = this.filterCompany || authAccess;
            this.dateRange = this.filterRange || null;
            const disabledDate = new Date(
                this.globalParamStore.getLastAvailableDate
            );
            const maxDate = Math.max(disabledDate);
            flatpickr("#date-range", {
                altInput: true,
                mode: "range",
                altFormat: "d-m-Y",
                maxDate,
                defaultDate: this.dateRange,
            }).setDate(this.dateRange);

            $("#filter-offcanvas").offcanvas("show");
        },

        async filterSubmit() {
            this.isLoading = true;

            const [from, to] = this.dateRange?.split(" to ") || [
                this.dateFr,
                this.dateTo,
            ];
            this.dateFr = from;
            this.dateTo = to || from;

            this.filterRange = this.dateRange;
            this.filterCompany = this.selectedList;
            await this.fetchPayment();

            this.activeTab = "All Payments";
            this.isLoading = false;
        },

        async clearFilter() {
            this.dateRange = null;
            this.filterRange = null;
            this.filterCompany = null;

            const disabledDate = new Date(
                this.globalParamStore.getLastAvailableDate
            );
            const maxDate = Math.max(disabledDate);
            flatpickr("#date-range", {
                altInput: true,
                mode: "range",
                altFormat: "d-m-Y",
                maxDate,
            }).clear();

            this.isLoading = true;
            this.dateFr = "2020-01-01";
            this.dateTo = moment().format("YYYY-MM-DD");

            this.selectedList =
                this.authoriseUser
                    .filter((e) => e.acc == "1")
                    .map((e) => e.company_id)
                    .join(",") || null;

            await this.fetchPayment();
            this.activeTab = "All Payments";
            this.isLoading = false;
        },

        selectAllItem() {
            this.selectedList = this.selectAll
                ? []
                : this.authoriseUser.map((e) => e.company_id);
        },

        exchangeRateOpen() {
            this.tempExchangeRate = [];
            const currencySet = new Set(
                this.lkpCode
                    .filter(
                        (e) => e.category === "Currency" && e.active === "1"
                    )
                    .map((e) => e.code)
            );
            this.tempExchangeRate = this.exchangeRate
                .filter((e) => currencySet.has(e.currency))
                .map((e) => ({
                    currency: e.currency,
                    exchange_rate: e.exchange_rate,
                }));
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
                            list: this.tempExchangeRate,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    toastr.success(this.$t("update-success"));
                    await this.fetchTable("fa_exchange_rate", "exchangeRate");
                } catch (error) {
                    toastr.error(this.$t("update-error"), error);
                }
            }
        },

        newPayment() {
            this.action = "new";
            this.resetForm("frmPayment");
            this.frmPayment.payment_status = "Pending";

            const disableIds = [
                "requested-by",
                "requested-date",
                "approved-date",
                "released-date",
            ];
            disableIds.forEach(
                (id) => (document.getElementById(id).disabled = true)
            );

            $("#payment_modal").modal("show");
        },

        onCurrencySelected() {
            this.frmPayment.exchange_rate =
                this.exchangeRate.find(
                    (e) => e.currency == this.frmPayment.currency
                )?.exchange_rate || 1;
        },

        onStatusSelected() {
            const f = this.frmPayment;
            const disableIds = [
                "requested-by",
                "requested-date",
                "approved-date",
                "released-date",
            ];
            disableIds.forEach(
                (id) => (document.getElementById(id).disabled = true)
            );

            if (f.payment_status == "Requested") {
                f.approved_by = null;
                f.approved_date = null;
                f.released_date = null;
                disableIds
                    .slice(0, 2)
                    .forEach(
                        (id) => (document.getElementById(id).disabled = false)
                    );
            } else if (f.payment_status == "Approved") {
                f.released_date = null;
                disableIds
                    .slice(0, 3)
                    .forEach(
                        (id) => (document.getElementById(id).disabled = false)
                    );
            } else if (f.payment_status == "Released") {
                disableIds.forEach(
                    (id) => (document.getElementById(id).disabled = false)
                );
            } else {
                f.requested_by = null;
                f.requested_date = null;
                f.approved_by = null;
                f.approved_date = null;
                f.released_date = null;
                disableIds.forEach(
                    (id) => (document.getElementById(id).disabled = true)
                );
            }
        },

        async addPayment() {
            if (
                !this.authoriseUser.some(
                    (e) =>
                        e.new == "1" &&
                        e.company_id === this.frmPayment.company_id
                )
            )
                return toastr.warning(
                    "You don't have permission to add to this company."
                );

            try {
                const response = await axios.post(
                    "/api/fa/add_payment",
                    this.frmPayment,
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

                // this.isLoading = true;
                await this.fetchPayment();
                // this.isLoading = false;
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editPayment(params) {
            this.action = "edit";
            if (
                !this.authoriseUser.some(
                    (e) =>
                        e.edit == "1" && e.company_id === params.data.company_id
                )
            )
                return toastr.warning(
                    "You don't have permission to edit data for this company."
                );

            this.fillForm("frmPayment", params.data);
            this.frmPayment.currency = this.exchangeRate.find(
                (e) => params.data[e.currency] != null
            )?.currency;
            this.frmPayment.amount = params.data[this.frmPayment.currency];

            this.onStatusSelected();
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
                        this.frmPayment,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#payment_modal").modal("hide");
                    toastr.success(this.$t("update-success"));

                    await this.fetchPayment();
                } catch (error) {
                    toastr.error(this.$t("update-error"), error);
                }
            }
        },

        deleteRecord(params) {
            if (
                !this.authoriseUser.some(
                    (e) =>
                        e.del == "1" && e.company_id == params.data.company_id
                )
            )
                return toastr.warning(
                    "You don't have permission to delete data for this company."
                );

            this.frmPayment.id = params.data.id;
            $("#delete-modal").modal("show");
        },

        async deleteConfirm() {
            try {
                const response = await axios.post(
                    "/api/fa/delete_payment",
                    { id: this.frmPayment.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                $("#delete-modal").modal("hide");
                toastr.success(this.$t("delete-success"));
                await this.fetchPayment();
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        updateStatusOpen(params) {
            if (
                !this.authoriseUser.some(
                    (e) =>
                        e.edit == "1" && e.company_id === params.data.company_id
                )
            )
                return toastr.warning(
                    "You don't have permission to edit data for this company."
                );

            if (params.data.payment_status == "Released")
                return toastr.info(
                    "This payment is already released. You can't update status."
                );

            this.fillForm("frmPayment", params.data);

            this.onUpdateStatusSelected();
            $("#status-modal").modal("show");
        },

        onUpdateStatusSelected() {
            const f = this.frmPayment;
            const disableIds = [
                "update-requested-by",
                "update-requested-date",
                "update-approved-date",
                "update-released-date",
            ];
            disableIds.forEach(
                (id) => (document.getElementById(id).disabled = true)
            );

            if (f.payment_status == "Requested") {
                f.approved_by = null;
                f.approved_date = null;
                f.released_date = null;
                disableIds
                    .slice(0, 2)
                    .forEach(
                        (id) => (document.getElementById(id).disabled = false)
                    );
            } else if (f.payment_status == "Approved") {
                f.released_date = null;
                disableIds
                    .slice(0, 3)
                    .forEach(
                        (id) => (document.getElementById(id).disabled = false)
                    );
            } else if (f.payment_status == "Released") {
                disableIds.forEach(
                    (id) => (document.getElementById(id).disabled = false)
                );
            } else {
                f.requested_by = null;
                f.requested_date = null;
                f.approved_by = null;
                f.approved_date = null;
                f.released_date = null;
                disableIds.forEach(
                    (id) => (document.getElementById(id).disabled = true)
                );
            }
        },

        async updatePaymentStatus() {
            // const confirm = window.confirm(
            //     this.$t("asking") + "\n" + this.$t("asking-message-edit")
            // );
            // if (confirm) {
            try {
                const response = await axios.post(
                    "/api/fa/update_payment_status",
                    this.frmPayment,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                $("#status-modal").modal("hide");
                toastr.success(this.$t("update-success"));

                await this.fetchPayment();
            } catch (error) {
                toastr.error(this.$t("update-error"), error);
            }
            // }
        },

        onTabSelected(tab) {
            if (this.activeTab !== tab) {
                this.activeTab = tab;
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

        async fetchTable(table, data) {
            const response = await axios.get(
                `/api/fa/fetch_table?table=${table}`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this[data] = response.data;
        },

        async fetchFunction(item) {
            const response = await axios.get(`/api/fa/${item}`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}`] = response.data;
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

        formatHeaderName(key) {
            return key
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
                .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
        },
    },

    async created() {
        await this.fetchData();
        // await this.fetchLookup();
    },
};
</script>

<style scoped>
/* .form-control:disabled {
    background-color: var(--vz-tertiary-bg);
    background-color: var(--vz-input-bg-custom) !important;
    opacity: 1;
} */
</style>
