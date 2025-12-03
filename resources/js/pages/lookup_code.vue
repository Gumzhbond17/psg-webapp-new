<template>
    <div>
        <div v-if="auth.acc == '0'">
            <h5 class="text-danger">
                ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເຂົ້າເຖິງຂໍ້ມູນນີ້!
            </h5>
        </div>
        <div v-if="auth.acc == '1'">
            <div class="d-flex justify-content-center align-items-center vh-100" v-if="isLoading">
                <loading />
            </div>
            <div v-else>
                <!-- <div class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1"> -->
                <div class="chat-wrapper d-lg-flex gap-4">
                    <div class="chat-leftsidebar minimal-border">
                        <div class="px-4 pt-4 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="mb-4 text-truncate">
                                        ໝວດລາຍການລາຄາ
                                    </h5>
                                </div>
                                <div class="flex-shrink-0 d-none">
                                    <div
                                        data-bs-toggle="tooltip"
                                        data-bs-trigger="hover"
                                        data-bs-placement="bottom"
                                        aria-label="Add Contact"
                                        data-bs-original-title="Add Contact"
                                    >
                                        <!-- Button trigger modal -->
                                        <button
                                            type="button"
                                            class="btn btn-soft-success btn-sm material-shadow-none"
                                        >
                                            <i
                                                class="ri-add-line align-bottom"
                                            ></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <form class="app-search d-md-block py-0 mt-1">
                                <div class="position-relative">
                                    <input
                                        type="text"
                                        class="form-control bg-light border-light"
                                        placeholder="ຄົ້ນຫາໝວດລາຍການ..."
                                        v-model="search"
                                    />
                                    <span
                                        class="ri-search-line search-icon search-widget-icon fs-14"
                                    ></span>
                                    <span
                                        v-if="search"
                                        class="mdi mdi-close-circle search-widget-icon search-widget-icon-close cursor-pointer"
                                        id="search-close"
                                        @click="search = ''"
                                    ></span>
                                </div>
                            </form>
                        </div>
                        <div
                            class="chat-room-list simplebar-scrollable-y"
                            data-simplebar="init"
                        >
                            <div
                                class="simplebar-wrapper"
                                style="margin: -16px 0px 0px"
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
                                        style="right: 0px; bottom: 0px"
                                    >
                                        <div
                                            class="simplebar-content-wrapper"
                                            tabindex="0"
                                            role="region"
                                            aria-label="scrollable content"
                                            style="
                                                height: auto;
                                                overflow: hidden scroll;
                                            "
                                        >
                                            <div
                                                class="simplebar-content"
                                                style="padding: 0px 0px 0px"
                                            >
                                                <div class="chat-message-list">
                                                    <ul
                                                        class="list-unstyled chat-list chat-user-list"
                                                    >
                                                        <li
                                                            v-for="(
                                                                item, index
                                                            ) in categoryList"
                                                            :key="index"
                                                            @click="
                                                                onCategorySelected(
                                                                    item,
                                                                    index
                                                                )
                                                            "
                                                            :id="
                                                                'category' +
                                                                index
                                                            "
                                                        >
                                                            <a
                                                                href="javascript: void(0)"
                                                                class="py-2"
                                                            >
                                                                <div
                                                                    class="d-flex align-items-center"
                                                                >
                                                                    <div
                                                                        class="flex-shrink-0 chat-user-img align-self-center me-2 ms-0"
                                                                    ></div>
                                                                    <div
                                                                        class="flex-grow-1 overflow-hidden"
                                                                    >
                                                                        <p
                                                                            class="text-truncate mb-0 fs-13"
                                                                        >
                                                                            {{
                                                                                item
                                                                            }}
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="simplebar-placeholder"
                                    style="
                                        width: 300px;
                                        height: calc(100vh - 15rem);
                                    "
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail -->
                    <div
                        class="user-chat w-100 overflow-hidden minimal-border user-chat-show"
                        id="code-detail"
                    >
                        <div class="chat-content d-lg-flex">
                            <div
                                class="w-100 overflow-hidden position-relative"
                            >
                                <div class="position-relative">
                                    <div
                                        class="position-relative"
                                        id="channel-chat"
                                        style="display: block"
                                    >
                                        <div
                                            class="p-3 user-chat-topbar"
                                            style="height: 70.5px"
                                        >
                                            <div class="row align-items-center">
                                                <div class="col-sm-4 col-7">
                                                    <div
                                                        class="d-flex align-items-center"
                                                        @click="backToCategory"
                                                    >
                                                        <div
                                                            class="flex-shrink-0 d-block d-lg-none"
                                                        >
                                                            <a
                                                                href="javascript: void(0);"
                                                                class="user-chat-remove fs-18 p-1"
                                                                ><i
                                                                    class="ri-arrow-left-s-line align-bottom"
                                                                ></i
                                                            ></a>
                                                        </div>
                                                        <div
                                                            class="overflow-hidden"
                                                        >
                                                            <h5
                                                                class="text-truncate mb-0 fs-16"
                                                                id="code-title"
                                                            >
                                                                <a
                                                                    class="text-reset username"
                                                                    data-bs-toggle="offcanvas"
                                                                    href="#userProfileCanvasExample"
                                                                    aria-controls="userProfileCanvasExample"
                                                                    >{{
                                                                        category
                                                                    }}</a
                                                                >
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div
                                                    class="col-sm-8 col-5 text-end"
                                                >
                                                    <div v-if="auth.new == '1'">
                                                        <button
                                                            type="button"
                                                            class="btn btn-info add-btn"
                                                            @click="newRecord"
                                                        >
                                                            <i
                                                                class="ri-add-line align-bottom"
                                                            ></i>
                                                            ເພີ່ມລາຍການ
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="chat-conversation d-block px-0 px-lg-0 mt-lg-0"
                                            style="margin-top: 12px"
                                        >
                                            <div class="ag-custom-grid">
                                                <ag-grid-vue
                                                    class="ag-theme-quartz"
                                                    style="
                                                        height: calc(
                                                            100vh - 18.2rem
                                                        );
                                                    "
                                                    animateRows="false"
                                                    rowSelection="single"
                                                    :columnDefs="filterColDefs"
                                                    :rowData="filterData"
                                                    :defaultColDef="
                                                        defaultColDef
                                                    "
                                                    :suppressMenuHide="false"
                                                    :suppressCellFocus="true"
                                                ></ag-grid-vue>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Code Modal -->
        <div
            class="modal fade zoomIn"
            id="code_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-lg-5">
                                    <label class="form-label">
                                        ໝວດລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optCodeCategory"
                                        v-model="codeForm.category"
                                    />
                                </div>
                                <div class="col-lg-7">
                                    <label class="form-label">
                                        ລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="codeForm.code"
                                    />
                                </div>
                                <div class="col-lg-9">
                                    <label class="form-label">
                                        ຄຳອະທິບາຍ
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="codeForm.descr"
                                    />
                                </div>
                                <div class="col-lg-3">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="codeForm.active"
                                    />
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="codeFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="codeFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Province -->
        <div
            class="modal fade zoomIn"
            id="province_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="provinceForm.province"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ລະຫັດແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="
                                            provinceForm.province_code
                                        "
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="provinceForm.active"
                                    />
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="provinceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="provinceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- District -->
        <div
            class="modal fade zoomIn"
            id="district_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="districtForm.province"
                                        track-by="value"
                                        label="label"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ເມືອງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="districtForm.district"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="districtForm.active"
                                    />
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="districtFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="districtFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- village -->
        <div
            class="modal fade zoomIn"
            id="village_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="villageForm.province"
                                        @select="villageForm.district = null"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ເມືອງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optDistrict"
                                        v-model="villageForm.district"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ບ້ານ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="villageForm.village"
                                    />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="villageForm.active"
                                    />
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="villageFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="villageFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Land Unit Price -->
        <div
            class="modal fade zoomIn"
            id="land_unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="landUnitPriceForm.province"
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ໝວດໝູ່
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandCategory"
                                        v-model="landUnitPriceForm.category"
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ປະເພດດິນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandType"
                                        v-model="landUnitPriceForm.land_type"
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ເຂດທີ່ຕັ້ງຂອງດິນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandLocation"
                                        v-model="landUnitPriceForm.location"
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        ເອກະສານນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandDocs"
                                        v-model="landUnitPriceForm.docs_type"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optUnit"
                                        v-model="landUnitPriceForm.unit"
                                    />
                                </div>
                                <div class="col-md-8 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model.number="
                                            landUnitPriceForm.unit_price
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="landUnitPriceForm.active"
                                    />
                                </div>
                                <div class="col-md-12 col-6">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="landUnitPriceForm.remark"
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="landUnitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="landUnitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- agricultural modal -->
        <div
            class="modal fade zoomIn"
            id="agricultural_tree_unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.province
                                        "
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        ປະເພດຕົ້ນໄມ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optAgriculturalTreeCategory"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.category
                                        "
                                        @select="
                                            onAgriculturalTreeCategorySelect
                                        "
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label"
                                        >ລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="
                                            agriculturalTreeUnitPriceForm.item
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label"
                                        >ຄ່າຂຸດຂຸມ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.hole_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຄ່າເບ້ຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.seedling_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຄ່າບຳລຸງຮັກສາ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.maintain_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຈຳນວນປີຮັກສາ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.maintain_y
                                        "
                                    />
                                </div>
                                <div
                                    id="agicultural-input1"
                                    class="col-md-4 col-6"
                                >
                                    <label class="form-label">
                                        ຄ່າຊົດເຊີຍຕໍ່ປີ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.compensation_y
                                        "
                                    />
                                </div>
                                <div
                                    id="agicultural-input2"
                                    class="col-md-4 col-6"
                                >
                                    <label class="form-label">
                                        ຜົນຜະລິດຕໍ່ປີ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.product_kg_y
                                        "
                                    />
                                </div>
                                <div
                                    id="agicultural-input3"
                                    class="col-md-4 col-6"
                                >
                                    <label class="form-label">
                                        ລາຄາຕໍ່ກິໂລ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.price_kg
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optUnit"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.unit
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.unit_price
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="
                                            agriculturalTreeUnitPriceForm.active
                                        "
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="
                                            agriculturalTreeUnitPriceForm.remarks
                                        "
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="agriculturalTreeUnitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="agriculturalTreeUnitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- industry tree modal -->
        <div
            class="modal fade zoomIn"
            id="industry_tree_unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="
                                            industryTreeUnitPriceForm.province
                                        "
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        ປະເພດຕົ້ນໄມ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optIndustryTreeCategory"
                                        v-model="
                                            industryTreeUnitPriceForm.category
                                        "
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label"
                                        >ລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="
                                            industryTreeUnitPriceForm.item
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label"
                                        >ຄ່າຂຸດຂຸມ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            industryTreeUnitPriceForm.hole_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຄ່າເບ້ຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            industryTreeUnitPriceForm.seedling_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຄ່າບຳລຸງຮັກສາ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            industryTreeUnitPriceForm.maintain_cost
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optUnit"
                                        v-model="industryTreeUnitPriceForm.unit"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            industryTreeUnitPriceForm.unit_price
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="
                                            industryTreeUnitPriceForm.active
                                        "
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="
                                            industryTreeUnitPriceForm.remarks
                                        "
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="industryTreeUnitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="industryTreeUnitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- plants modal -->
        <div
            class="modal fade zoomIn"
            id="plant_unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="plantUnitPriceForm.province"
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        ປະເພດພືດ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optPlantCategory"
                                        v-model="plantUnitPriceForm.category"
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label"
                                        >ລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="plantUnitPriceForm.item"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optUnit"
                                        v-model="plantUnitPriceForm.unit"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="plantUnitPriceForm.unit_price"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="plantUnitPriceForm.active"
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="
                                            plantUnitPriceForm.remarks
                                        "
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="plantUnitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="plantUnitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- general unit price modal -->
        <div
            class="modal fade zoomIn"
            id="unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="unitPriceForm.province"
                                    />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">
                                        ປະເພດ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optGeneralCategory"
                                        v-model="unitPriceForm.category"
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label"
                                        >ລາຍການ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        v-model.trim="unitPriceForm.item"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optUnit"
                                        v-model="unitPriceForm.unit"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="unitPriceForm.unit_price"
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="unitPriceForm.active"
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="unitPriceForm.remarks"
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="unitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="unitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- rice product unit price modal -->
        <div
            class="modal fade zoomIn"
            id="rice_product_unit_price_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມ{{ category }}
                        </h5>
                        <h5 v-if="action == 'upd'" class="modal-title">
                            ແກ້ໄຂ{{ category }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <div
                            class="tab-pane active show"
                            id="treeModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ແຂວງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optProvince"
                                        v-model="
                                            riceProductUnitPriceForm.province
                                        "
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ເມືອງ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optRiceUnitPiceDistrict"
                                        v-model="
                                            riceProductUnitPriceForm.district
                                        "
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ເນື້ອທີ່ດິນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optRiceField"
                                        v-model="
                                            riceProductUnitPriceForm.rice_field
                                        "
                                    />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">
                                        ຜົນຜະລິດສະເລ່ຍ (ໂຕນ/ເຮັກຕາ/ປີ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        v-model.number="
                                            riceProductUnitPriceForm.product_t_ha_y
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາເຂົ້າ (ກີບ/ໂຕນ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="
                                            riceProductUnitPriceForm.unit_price_t
                                        "
                                    />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ໄລຍະຟື້ນຟູ (ປີ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        v-model.number="
                                            riceProductUnitPriceForm.recovery_period_y
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ນຳໃຊ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optActive"
                                        v-model="
                                            riceProductUnitPriceForm.active
                                        "
                                    />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        v-model.trim="
                                            riceProductUnitPriceForm.remarks
                                        "
                                    ></textarea>
                                </div>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="riceProductUnitPriceFormValid"
                                @click="addData"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'upd'"
                                type="button"
                                class="btn btn-primary"
                                :class="riceProductUnitPriceFormValid"
                                @click="updateData"
                            >
                                ອັບເດດຂໍ້ມູນ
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
                                ທ່ານຕ້ອງການລົບລາຍການນີ້ແທ້ບໍ່?
                            </h4>
                            <p class="text-muted fs-14 mb-4 pt-1">
                                ການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ.
                            </p>
                            <div
                                class="hstack gap-2 justify-content-center remove"
                            >
                                <button
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    ຍົກເລີກ
                                </button>
                                <button
                                    class="btn btn-soft-danger"
                                    @click="deleteConfirm"
                                >
                                    ແມ່ນແລ້ວ, ລົບ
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
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
import { useToastr } from "../toastr.js";
import { format } from "numerable";
import _ from "lodash";

const toastr = useToastr();
const INT_FORMAT = "0,0";
const DEC_FORMAT = "0,0.000";

export default {
    name: "LookupCode",
    components: {
        AgGridVue,
    },
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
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
            defaultColDef: {
                flex: 1,
                sortable: true,
                resizable: true,
                filterParams: { buttons: ["reset"] },
                minWidth: 120,
            },
            categoryData: [
                "ລາຍການທົ່ວໄປ",
                "ລາຍການແຂວງ",
                "ລາຍການເມືອງ",
                "ລາຍການບ້ານ",
                "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ",
                "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ",
                "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ",
                "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ",
                "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ",
                "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ",
            ],
            columnMapping: {
                id: "ລະຫັດ",
                category: "ໝວດໝູ່",
                code: "ລາຍການ",
                descr: "ຄຳອະທິບາຍ",
                active: "ນຳໃຊ້",
                province: "ແຂວງ",
                province_code: "ລະຫັດແຂວງ",
                district: "ເມືອງ",
                village: "ບ້ານ",
                type: "ປະເພດ",
                location: "ເຂດທີ່ຕັ້ງ",
                docs: "ເອກະສານ",
                unit: "ຫົວໜ່ວຍ",
                unit_price: "ລາຄາຕໍ່ຫົວໜ່ວຍ",
                remarks: "ໝາຍເຫດ",
                item: "ລາຍການ",
                hole_cost: "ຄ່າຂຸດຂຸມ",
                seedling_cost: "ຄ່າເບ້ຍ",
                maintain_cost: "ຄ່າບຳລຸງຮັກສາ",
                maintain_y: "ຈຳນວນປີຮັກສາ",
                compensation_y: "ຄ່າຊົດເຊີຍຕໍ່ປີ",
                product_kg_y: "ຜົນຜະລິດຕໍ່ປີ",
                price_kg: "ລາຄາຕໍ່ກິໂລ",
                rice_field: "ເນື້ອທີ່ດິນ",
                product_t_ha_y: "ຜົນຜະລິດສະເລ່ຍ (ໂຕນ/ເຮັກຕາ/ປີ)",
                unit_price_t: "ລາຄາເຂົ້າ (ກີບ/ໂຕນ)",
                recovery_period_y: "ໄລຍະຟື້ນຟູ (ປີ)",
            },
            codeForm: {
                id: null,
                category: null,
                code: null,
                descr: null,
                active: null,
            },
            provinceForm: {
                id: null,
                province: null,
                province_code: null,
                active: null,
            },
            districtForm: {
                id: null,
                province: null,
                district: null,
                active: null,
            },
            villageForm: {
                id: null,
                province: null,
                district: null,
                village: null,
                active: null,
            },
            landUnitPriceForm: {
                id: null,
                province: null,
                category: null,
                land_type: null,
                location: null,
                docs_type: null,
                unit: null,
                unit_price: null,
                remark: null,
                active: null,
            },
            agriculturalTreeUnitPriceForm: {
                id: null,
                province: null,
                category: null,
                item: null,
                hole_cost: null,
                seedling_cost: null,
                maintain_cost: null,
                maintain_y: null,
                compensation_y: null,
                product_kg_y: null,
                price_kg: null,
                unit: null,
                unit_price: null,
                remarks: null,
                active: null,
            },
            industryTreeUnitPriceForm: {
                id: null,
                province: null,
                category: null,
                item: null,
                hole_cost: null,
                seedling_cost: null,
                maintain_cost: null,
                unit: null,
                unit_price: null,
                remarks: null,
                active: null,
            },
            plantUnitPriceForm: {
                id: null,
                province: null,
                category: null,
                item: null,
                unit: null,
                unit_price: null,
                remarks: null,
                active: null,
            },
            riceProductUnitPriceForm: {
                id: null,
                province: null,
                district: null,
                rice_field: null,
                product_t_ha_y: null,
                unit_price_t: null,
                recovery_period_y: null,
                remarks: null,
                active: null,
            },
            unitPriceForm: {
                id: null,
                province: null,
                category: null,
                item: null,
                unit: null,
                unit_price: null,
                remarks: null,
                active: null,
            },

            codeData: [],
            provinceData: [],
            districtData: [],
            villageData: [],
            unitPriceData: [],
            landUnitPriceData: [],
            agriculturalTreeUnitPriceData: [],
            industryTreeUnitPriceData: [],
            plantUnitPriceData: [],
            riceProductUnitPriceData: [],

            filterData: [],

            search: "",
            category: "ລາຍການທົ່ວໄປ",
            action: "add",
            isLoading: false,
            auth: {},
        };
    },

    methods: {
        async fetchData() {
            this.isLoading = true;
            const items = [
                "code",
                "province",
                "district",
                "village",
                "land_unit_price",
                "agricultural_tree_unit_price",
                "industry_tree_unit_price",
                "plant_unit_price",
                "unit_price",
                "rice_product_unit_price",
            ];

            const promises = items.map((item) =>
                axios.get(`/api/lookup/${item}_detail`, {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                })
            );

            const responses = await Promise.all(promises);
            responses.forEach((response, key) => {
                this[`${this.formatItem(items[key])}Data`] = response.data;
            });
            this.isLoading = false;
        },

        onCategorySelected(item, index) {
            document
                .getElementById("code-detail")
                .classList.add("user-chat-show");

            document.querySelectorAll('[id^="category"]').forEach((e) => {
                e.classList.remove("active");
            });

            document.getElementById(`category${index}`).classList.add("active");

            this.category = item;
            switch (item) {
                case "ລາຍການທົ່ວໄປ":
                    this.filterData = this.codeData;
                    break;
                case "ລາຍການແຂວງ":
                    this.filterData = this.provinceData;
                    break;
                case "ລາຍການເມືອງ":
                    this.filterData = this.districtData;
                    break;
                case "ລາຍການບ້ານ":
                    this.filterData = this.villageData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    this.filterData = this.landUnitPriceData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    this.filterData = this.agriculturalTreeUnitPriceData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    this.filterData = this.industryTreeUnitPriceData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    this.filterData = this.plantUnitPriceData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    this.filterData = this.riceProductUnitPriceData;
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    this.filterData = this.unitPriceData;
                    break;
            }
        },

        newRecord() {
            if (this.auth.new == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            switch (this.category) {
                case "ລາຍການທົ່ວໄປ":
                    this.codeForm.code = null;
                    this.codeForm.descr = null;
                    this.codeForm.active = 1;
                    $("#code_modal").modal("show");
                    break;
                case "ລາຍການແຂວງ":
                    this.resetForm("provinceForm");
                    this.provinceForm.active = 1;
                    $("#province_modal").modal("show");
                    break;
                case "ລາຍການເມືອງ":
                    this.resetForm("districtForm");
                    this.districtForm.active = 1;
                    $("#district_modal").modal("show");
                    break;
                case "ລາຍການບ້ານ":
                    this.resetForm("villageForm");
                    this.villageForm.active = 1;
                    $("#village_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    this.resetForm("landUnitPriceForm");
                    this.landUnitPriceForm.unit = "ມ2";
                    this.landUnitPriceForm.active = 1;
                    $("#land_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    this.resetForm("agriculturalTreeUnitPriceForm");
                    this.agriculturalTreeUnitPriceForm.unit = "ຕົ້ນ";
                    this.agriculturalTreeUnitPriceForm.active = 1;
                    $("#agricultural_tree_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    this.resetForm("industryTreeUnitPriceForm");
                    this.industryTreeUnitPriceForm.category =
                        "ຕົ້ນໄມ້ອຸດສາຫະກຳ";
                    this.industryTreeUnitPriceForm.unit = "ຕົ້ນ";
                    this.industryTreeUnitPriceForm.active = 1;
                    $("#industry_tree_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    this.resetForm("plantUnitPriceForm");
                    this.plantUnitPriceForm.active = 1;
                    $("#plant_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    this.resetForm("riceProductUnitPriceForm");
                    this.riceProductUnitPriceForm.active = 1;
                    $("#rice_product_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    this.resetForm("unitPriceForm");
                    this.unitPriceForm.active = 1;
                    $("#unit_price_modal").modal("show");
                    break;
            }
        },

        async addFunction(item) {
            try {
                const response = await axios.post(
                    `/api/lookup/add_${item}`,
                    this[`${this.formatItem(item)}Form`],
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchFunction(item);
                this.filterData = this[`${this.formatItem(item)}Data`];

                $(`#${item}_modal`).modal("hide");
                toastr.success("ເພີ່ມຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async addData() {
            switch (this.category) {
                case "ລາຍການທົ່ວໄປ":
                    await this.addFunction("code");
                    break;
                case "ລາຍການແຂວງ":
                    await this.addFunction("province");
                    break;
                case "ລາຍການເມືອງ":
                    await this.addFunction("district");
                    break;
                case "ລາຍການບ້ານ":
                    await this.addFunction("village");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    await this.addFunction("land_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    await this.addFunction("agricultural_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    await this.addFunction("industry_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    await this.addFunction("plant_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    await this.addFunction("rice_product_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    await this.addFunction("unit_price");
                    break;
            }
        },

        editRecord(event) {
            if (this.auth.edit == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂຂໍ້ມູນ.");

            this.action = "upd";
            const data = event.data;
            switch (this.category) {
                case "ລາຍການທົ່ວໄປ":
                    this.fillForm("codeForm", data);
                    $("#code_modal").modal("show");
                    break;
                case "ລາຍການແຂວງ":
                    this.fillForm("provinceForm", data);
                    $("#province_modal").modal("show");
                    break;
                case "ລາຍການເມືອງ":
                    this.fillForm("districtForm", data);
                    $("#district_modal").modal("show");
                    break;
                case "ລາຍການບ້ານ":
                    this.fillForm("villageForm", data);
                    $("#village_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    this.fillForm("landUnitPriceForm", data);
                    $("#land_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    this.fillForm("agriculturalTreeUnitPriceForm", data);
                    $("#agricultural_tree_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    this.fillForm("industryTreeUnitPriceForm", data);
                    $("#industry_tree_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    this.fillForm("plantUnitPriceForm", data);
                    $("#plant_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    this.fillForm("riceProductUnitPriceForm", data);
                    $("#rice_product_unit_price_modal").modal("show");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    this.fillForm("unitPriceForm", data);
                    $("#unit_price_modal").modal("show");
                    break;
            }
        },

        async updateFunction(item) {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    await axios.post(
                        `/api/lookup/upd_${item}`,
                        this[`${this.formatItem(item)}Form`],
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction(item);
                    this.filterData = this[`${this.formatItem(item)}Data`];

                    $(`#${item}_modal`).modal("hide");
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("ແກ້ໄຂຂໍ້ມູນບໍ່ສຳເລັດ (ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ)");
                }
            }
        },

        async updateData() {
            switch (this.category) {
                case "ລາຍການທົ່ວໄປ":
                    await this.updateFunction("code");
                    break;
                case "ລາຍການແຂວງ":
                    await this.updateFunction("province");
                    break;
                case "ລາຍການເມືອງ":
                    await this.updateFunction("district");
                    break;
                case "ລາຍການບ້ານ":
                    await this.updateFunction("village");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    await this.updateFunction("land_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    await this.updateFunction("agricultural_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    await this.updateFunction("industry_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    await this.updateFunction("plant_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    await this.updateFunction("rice_product_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    await this.updateFunction("unit_price");
                    break;
            }
        },

        deleteRecord(event) {
            if (this.auth.del == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            this.codeForm.id = event.data.id;
            $("#delete-modal").modal("show");
        },

        async deleteFunction(item) {
            try {
                const response = await axios.post(
                    "/api/lookup/del_record",
                    { id: this.codeForm.id, table: item },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction(item);
                this.filterData = this[`${this.formatItem(item)}Data`];

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                console.log(error);
            }
        },

        async deleteConfirm() {
            switch (this.category) {
                case "ລາຍການທົ່ວໄປ":
                    await this.deleteFunction("code");
                    break;
                case "ລາຍການແຂວງ":
                    await this.deleteFunction("province");
                    break;
                case "ລາຍການເມືອງ":
                    await this.deleteFunction("district");
                    break;
                case "ລາຍການບ້ານ":
                    await this.deleteFunction("village");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທີ່ດິນ":
                    await this.deleteFunction("land_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ກະສິກຳ":
                    await this.deleteFunction("agricultural_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຕົ້ນໄມ້ອຸດສາຫະກຳ":
                    await this.deleteFunction("industry_tree_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນພືດຕ່າງໆ":
                    await this.deleteFunction("plant_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນຜົນຜະລິດເຂົ້າ":
                    await this.deleteFunction("rice_product_unit_price");
                    break;
                case "ລາຄາຫົວໜ່ວຍທົດແທນທົ່ວໄປ":
                    await this.deleteFunction("unit_price");
                    break;
            }
        },

        backToCategory() {
            document
                .getElementById("code-detail")
                .classList.remove("user-chat-show");
        },

        onAgriculturalTreeCategorySelect() {
            if (
                this.agriculturalTreeUnitPriceForm.category ==
                "ຕົ້ນໄມ້ກະສິກຳທີ່ບໍ່ທັນໃຫ້ຜົນຜະລິດ"
            ) {
                this.agriculturalTreeUnitPriceForm.compensation_y = null;
                this.agriculturalTreeUnitPriceForm.product_kg_y = null;
                this.agriculturalTreeUnitPriceForm.price_kg = null;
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
            const response = await axios.get(`/api/lookup/${item}_detail`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}Data`] = response.data;
        },

        pushFunction(data, item) {
            const uniqueItems = [...new Set(this[data].map((e) => e[item]))];
            uniqueItems.forEach((e) => {
                this.categoryData.push(e);
            });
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
            return typeof data[key] == "number";
        },

        formatHeaderName(key) {
            return key
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
                .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
        },

        async fetchAuthorise() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M01S07`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this.auth = response.data[0];
        },
    },

    async created() {
        await this.fetchAuthorise();
        await this.fetchData();
        this.filterData = this.codeData;
        this.onCategorySelected("ລາຍການທົ່ວໄປ", 0);
    },

    watch: {
        "agriculturalTreeUnitPriceForm.category": function () {
            const elements = document.querySelectorAll(
                '[id^="agicultural-input"]'
            );
            const hide =
                this.agriculturalTreeUnitPriceForm.category ==
                "ຕົ້ນໄມ້ກະສິກຳທີ່ບໍ່ທັນໃຫ້ຜົນຜະລິດ";
            elements.forEach((e) => e.classList.toggle("d-none", hide));
        },
    },

    computed: {
        categoryList() {
            const searchTerm = this.search.trim().toLowerCase();
            return searchTerm
                ? this.categoryData.filter((category) =>
                      category.toLowerCase().includes(searchTerm)
                  )
                : this.categoryData;
        },

        optCodeCategory() {
            const uniqueItems = [
                ...new Set(this.codeData.map((e) => e.category)),
            ];
            return _.sortBy(uniqueItems);
        },

        optActive() {
            return [
                { label: "ໃຊ້", value: 1 },
                { label: "ບໍ່ໃຊ້", value: 0 },
            ];
        },

        optProvince() {
            return this.provinceData
                .filter((e) => e.active == "1")
                .map((e) => e.province_la);
        },

        optDistrict() {
            return this.districtData
                .filter(
                    (e) =>
                        e.province_la == this.villageForm.province &&
                        e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optRiceUnitPiceDistrict() {
            return this.districtData
                .filter(
                    (e) =>
                        e.province_la ==
                            this.riceProductUnitPriceForm.province &&
                        e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optLandCategory() {
            return this.codeData
                .filter(
                    (e) =>
                        e.active == "1" &&
                        e.category == "ໝວດທີ່ດິນ" &&
                        e.code != "ທີ່ດິນປ່າຊ້າ ແລະ ດິນສັກສິດ"
                )
                .map((e) => e.code);
        },

        optLandType() {
            return this.codeData
                .filter(
                    (e) =>
                        e.active == "1" &&
                        e.category == this.landUnitPriceForm.category
                )
                .map((e) => e.code);
        },

        optLandLocation() {
            return this.codeData
                .filter(
                    (e) => e.active == "1" && e.category == "ເຂດທີ່ຕັ້ງຂອງດິນ"
                )
                .map((e) => e.code);
        },

        optLandDocs() {
            return this.codeData
                .filter(
                    (e) => e.active == "1" && e.category == "ສິດນຳໃຊ້ທີ່ດິນ"
                )
                .map((e) => e.code);
        },

        optAgriculturalTreeCategory() {
            return this.codeData
                .filter(
                    (e) =>
                        e.active == "1" &&
                        e.category == "ປະເພດຕົ້ນໄມ້" &&
                        e.code != "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                )
                .map((e) => e.code);
        },

        optIndustryTreeCategory() {
            return this.codeData
                .filter(
                    (e) =>
                        e.active == "1" &&
                        e.category == "ປະເພດຕົ້ນໄມ້" &&
                        e.code == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                )
                .map((e) => e.code);
        },

        optPlantCategory() {
            return this.codeData
                .filter((e) => e.category == "ປະເພດພືດ")
                .map((e) => e.code);
        },

        optGeneralCategory() {
            return this.codeData
                .filter(
                    (e) =>
                        e.active == "1" &&
                        e.category == "ໝວດທີ່ດິນ" &&
                        e.code == "ທີ່ດິນປ່າຊ້າ ແລະ ດິນສັກສິດ"
                )
                .map((e) => e.code);
        },

        optRiceField() {
            const uniqueItems = [
                ...new Set(
                    this.riceProductUnitPriceData.map((e) => e.rice_field)
                ),
            ];

            return _.sortBy(uniqueItems);
        },

        optUnit() {
            return this.codeData
                .filter((e) => e.active == "1" && e.category == "ຫົວໜ່ວຍ")
                .map((e) => e.code);
        },

        codeFormValid() {
            return this.codeForm.category &&
                this.codeForm.code &&
                this.codeForm.active !== null
                ? ""
                : "disabled";
        },

        provinceFormValid() {
            return this.provinceForm.province &&
                this.provinceForm.province_code &&
                this.provinceForm.active !== null
                ? ""
                : "disabled";
        },

        districtFormValid() {
            return this.districtForm.province &&
                this.districtForm.district &&
                this.districtForm.active !== null
                ? ""
                : "disabled";
        },

        villageFormValid() {
            return this.villageForm.province &&
                this.villageForm.district &&
                this.villageForm.village &&
                this.villageForm.active !== null
                ? ""
                : "disabled";
        },

        landUnitPriceFormValid() {
            return this.landUnitPriceForm.province &&
                this.landUnitPriceForm.category &&
                this.landUnitPriceForm.land_type &&
                this.landUnitPriceForm.location &&
                this.landUnitPriceForm.docs_type &&
                this.landUnitPriceForm.unit &&
                (this.landUnitPriceForm.unit_price ||
                    this.landUnitPriceForm.unit_price == "0") &&
                this.landUnitPriceForm.active !== null
                ? ""
                : "disabled";
        },

        agriculturalTreeUnitPriceFormValid() {
            const f = this.agriculturalTreeUnitPriceForm;
            const commonFields =
                f.province &&
                f.category &&
                f.item &&
                f.hole_cost &&
                f.seedling_cost &&
                f.maintain_cost &&
                f.maintain_y &&
                f.unit &&
                (f.unit_price || f.unit_price == "0") &&
                f.active !== null;
            if (f.category == "ຕົ້ນໄມ້ກະສິກຳທີ່ບໍ່ທັນໃຫ້ຜົນຜະລິດ") {
                return commonFields ? "" : "disabled";
            } else {
                return commonFields &&
                    f.compensation_y &&
                    f.product_kg_y &&
                    f.price_kg
                    ? ""
                    : "disabled";
            }
        },

        industryTreeUnitPriceFormValid() {
            const f = this.industryTreeUnitPriceForm;
            return f.province &&
                f.category &&
                f.item &&
                f.hole_cost &&
                f.seedling_cost &&
                f.maintain_cost &&
                f.unit &&
                (f.unit_price || f.unit_price == "0") &&
                f.active !== null
                ? ""
                : "disabled";
        },

        plantUnitPriceFormValid() {
            const f = this.plantUnitPriceForm;
            return f.province &&
                f.category &&
                f.item &&
                f.unit &&
                (f.unit_price || f.unit_price == "0") &&
                f.active !== null
                ? ""
                : "disabled";
        },

        unitPriceFormValid() {
            const f = this.unitPriceForm;
            return f.province &&
                f.category &&
                f.item &&
                f.unit &&
                (f.unit_price || f.unit_price == "0") &&
                f.active !== null
                ? ""
                : "disabled";
        },

        riceProductUnitPriceFormValid() {
            const f = this.riceProductUnitPriceForm;
            return f.province &&
                f.district &&
                f.rice_field &&
                f.product_t_ha_y &&
                (f.unit_price_t || f.unit_price_t == "0") &&
                f.recovery_period_y &&
                f.active !== null
                ? ""
                : "disabled";
        },

        filterColDefs() {
            if (!this.filterData || this.filterData.length == 0) {
                return [];
            }

            const edit = this.auth.edit == "1" ? true : false;
            const del = this.auth.del == "1" ? true : false;

            const keys = Object.keys(this.filterData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: "#",
                    maxWidth: 50,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    valueGetter: (params) => {
                        return params.node.rowIndex + 1;
                    },
                },

                ...keys.map((key) => {
                    // Fallback to default key if no mapping exists
                    const headerName =
                        this.columnMapping?.[key] || this.formatHeaderName(key);

                    return {
                        headerName,
                        field: key,
                        sortable: true,
                        filter: true,
                        hide: [
                            "id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (
                                key == "amount" ||
                                key == "unit_price" ||
                                key == "qty" ||
                                key == "product_kg_y" ||
                                key == "product_t_ha_y" ||
                                key == "recovery_period_y" ||
                                key.includes("cost") ||
                                key.includes("price")
                            ) {
                                return value ? format(value, INT_FORMAT) : "";
                            } else if (key == "actual_area_ha") {
                                return value ? format(value, DEC_FORMAT) : "";
                            } else if (key.endsWith("at")) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY HH:mm")
                                    : "";
                            }
                        },
                        valueGetter: (params) => {
                            if (key == "active") {
                                return params.data[key] == "1"
                                    ? "ໃຊ້"
                                    : "ບໍ່ໃຊ້";
                            }
                            return params.data[key];
                        },
                    };
                }),

                {
                    headerName: "ຈັດການ",
                    hide: edit || del ? false : true,
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 90 : edit || del ? 70 : 0,
                    cellRenderer: (params) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        button.title = "Edit";
                        button.onclick = () => this.editRecord(params);

                        // const buttonEdit = button.cloneNode(true);
                        // buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        // buttonEdit.title = "Edit";
                        // buttonEdit.onclick = () => this.editPatient(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";
                        // div.append(button, buttonDelete);
                        edit ? div.append(button) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },
    },
};
</script>

<style scoped>
.chat-leftsidebar {
    border-radius: var(--vz-border-radius) !important;
    height: calc(100vh - 11.2rem) !important;
}

.user-chat {
    border-radius: var(--vz-border-radius) !important;
}

.chat-wrapper {
    height: calc(100vh - 11.2rem) !important;
}

.chat-conversation {
    height: calc(100vh - 17rem) !important;
}

.chat-room-list {
    height: calc(100vh - 19rem) !important;
}

.chat-list > li.active a {
    color: var(--vz-blue);
    /* background-color: var(--vz-chat-secondary-bg); */
    /* font-weight: 500 !important; */
}
</style>
