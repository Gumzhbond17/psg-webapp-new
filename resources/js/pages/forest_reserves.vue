<template>
    <div>
        <div v-if="auth.acc == '0'">
            <h5 class="text-danger">
                {{ $t("not-allowed") }}
            </h5>
        </div>
        <div v-if="auth.acc == '1'">
            <starter
                :title="$t('forest-reserve-list')"
                :menu="$t('xtppl-affected-project')"
                :submenu="$t('forest-reserve-info')"
                :items="items"
            ></starter>
            <div
                class="d-flex justify-content-center align-items-center vh-100"
                v-if="isLoading"
            >
                <loading />
            </div>
            <div v-else>
                <!-- <div v-if="view == 'name'"> -->
                <div class="card">
                    <div class="card-header border-0">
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
                                        v-if="auth.new == '1'"
                                        type="button"
                                        class="btn btn-info add-btn"
                                        id="create-btn"
                                        @click="newForestReserve"
                                    >
                                        <i
                                            class="ri-add-line align-bottom me-1"
                                        ></i>
                                        <!-- ເພີ່ມຂໍ້ມູນໃໝ່ -->
                                        {{ $t("add-new") }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ag-custom-grid pb-2">
                        <ag-grid-vue
                            class="ag-theme-quartz"
                            style="height: calc(100vh - 14.8rem)"
                            animateRows="false"
                            rowSelection="single"
                            :columnDefs="columnDefs"
                            :rowData="forestReserveList"
                            :defaultColDef="defaultColDef"
                            :suppressMenuHide="false"
                            :suppressCellFocus="true"
                            @cellDoubleClicked="viewAttachment"
                        ></ag-grid-vue>
                    </div>
                </div>
                <!-- </div> -->
            </div>
        </div>

        <!-- forestReserve Modal -->
        <div
            class="modal fade"
            id="forest_reserves_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div
                        class="modal-header p-3"
                        style="padding-left: 20px !important"
                    >
                        <h5 v-if="action == 'add'" class="modal-title">
                            <!-- ເພີ່ມຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ -->
                            {{ $t("add-forest-reserve-info") }}
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            <!-- ແກ້ໄຂຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ -->
                            {{ $t("edit-forest-reserve-info") }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-content border-0">
                        <ul
                            class="nav nav-tabs nav-tabs-custom nav-success p-2 pb-0 bg-light"
                            role="tablist"
                        >
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="forest-reserve-modal-tab1"
                                    data-bs-toggle="tab"
                                    href="#forest-reserve-modal-content1"
                                    role="tab"
                                    aria-selected="true"
                                >
                                    <!-- ລາຍລະອຽດ -->
                                    {{ $t("detail") }}
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="forest-reserve-modal-tab2"
                                    data-bs-toggle="tab"
                                    href="#forest-reserve-modal-content2"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    :class="{
                                        disabled:
                                            forestFormValid === 'disabled',
                                    }"
                                >
                                    <!-- ຟາຍແນບ ຫຼື ຮູບພາບ -->
                                    {{ $t("attach-file-modal") }}
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="modal-body">
                        <div class="tab-content">
                            <div
                                class="tab-pane active show"
                                id="forest-reserve-modal-content1"
                                role="tabpanel"
                            >
                                <div class="row g-3">
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ລະຫັດ  -->
                                            {{ $t("forest-code") }}
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="forestForm.ft_code"
                                            :placeholder="$t('forest-code')"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ເລືອກປະເພດປ່າ -->
                                            {{ $t("forest-type-option") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optForestType"
                                            :placeholder="$t('select')"
                                            v-model="forestForm.forest_type"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ແຂວງ -->
                                            {{ $t("province") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optProvince"
                                            :placeholder="$t('select')"
                                            v-model="forestForm.province"
                                            @select="
                                                forestForm.district = null;
                                                forestForm.item = null;
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ເມືອງ -->
                                            {{ $t("district") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optDistrict"
                                            :placeholder="$t('select')"
                                            v-model="forestForm.district"
                                            @select="forestForm.item = null"
                                        />
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">
                                            <!-- ວັນທີ່ເລີ່ມຕົ້ນເກັບຂໍ້ມູນ -->
                                            {{ $t("startdate-collect-data") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="startdate"
                                            class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                            v-model="forestForm.startdate"
                                        />
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">
                                            <!-- ວັນທີ່ສິ້ນສຸດການເກັບຂໍ້ມູນ -->
                                            {{ $t("enddate-collect-data") }}
                                            <!-- <span class="text-danger">*</span> -->
                                        </label>
                                        <input
                                            type="text"
                                            id="enddate"
                                            class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                            v-model="forestForm.enddate"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ຈຳນວນເສົາ -->
                                            {{ $t("qty-poles") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('qty')
                                            "
                                            v-model.number="
                                                forestForm.qty_poles
                                            "
                                            min="1"
                                            step="1"
                                            @input="
                                                validateNumber(
                                                    $event,
                                                    'qty_poles'
                                                )
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ເນື້ອທີ່ແລວທັງໝົດ -->
                                            {{ $t("total-area") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <!-- <input type="number" class="form-control" placeholder="ຈຳນວນລວມ"
                                            v-model.number="forestForm.square" min="0.01" step="0.01"
                                            @input="validateNumber($event, 'square')" /> -->
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('total-area')
                                            "
                                            v-model="forestForm.square"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ໄມ້ໜ້າຕ່າງ ​(30-50cm) -->
                                            {{ $t("window-wood-30-50cm") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('qty')
                                            "
                                            v-model.number="
                                                forestForm.qty_3050cm
                                            "
                                            min="0"
                                            step="1"
                                            @input="
                                                validateNumber(
                                                    $event,
                                                    'qty_3050cm'
                                                )
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ໄມ້ໜ້າຕ່າງ ​(50cm ຂຶ້ນໄປ) -->
                                            {{ $t("window-wood-greater-50cm") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('qty')
                                            "
                                            v-model.number="
                                                forestForm.qty_greater_50cm
                                            "
                                            min="0"
                                            step="1"
                                            @input="
                                                validateNumber(
                                                    $event,
                                                    'qty_greater_50cm'
                                                )
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">
                                            <!-- ໝາຍເຫດ -->
                                            {{ $t("remark") }}
                                        </label>
                                        <textarea
                                            class="form-control"
                                            rows="2"
                                            :placeholder="
                                                $t('enter') + $t('remark')
                                            "
                                            v-model="forestForm.remark"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Attachments Tab -->
                            <div
                                class="tab-pane"
                                id="forest-reserve-modal-content2"
                                role="tabpanel"
                            >
                                <div
                                    v-if="auth.new == '1'"
                                    class="card-header align-items-center d-flex border-0 mb-2"
                                >
                                    <div class="flex-shrink-0">
                                        <button
                                            type="button"
                                            class="btn btn-soft-info btn-sm"
                                            @click="newFile()"
                                        >
                                            <i
                                                class="ri-upload-2-fill me-1 align-bottom"
                                            ></i>
                                            <!-- ອັບໂຫຼດ -->
                                            {{ $t("upload") }}
                                        </button>
                                        <input
                                            class="d-none"
                                            ref="fileInput"
                                            type="file"
                                            multiple
                                            @change="addNewFile"
                                        />
                                    </div>
                                </div>
                                <div
                                    v-if="tempFile.length > 0"
                                    class="table-responsive border"
                                >
                                    <table
                                        class="table align-middle table-borderless table-nowrap mb-0 table-sm"
                                    >
                                        <thead class="table-light text-muted">
                                            <tr>
                                                <th
                                                    class="ps-3"
                                                    style="width: 40px"
                                                >
                                                    {{ $t("no.") }}
                                                </th>
                                                <th>{{ $t("file-name") }}</th>
                                                <th>{{ $t("file-type") }}</th>
                                                <th>{{ $t("file-size") }}</th>
                                                <th>{{ $t("action") }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in tempFile"
                                                :key="index"
                                            >
                                                <td class="ps-3">
                                                    {{ index + 1 }}
                                                </td>
                                                <td>
                                                    <div
                                                        class="d-flex align-items-center"
                                                    >
                                                        <div
                                                            class="flex-shrink-0 fs-17 me-2 filelist-icon text-secondary"
                                                        >
                                                            <i
                                                                v-if="
                                                                    item.file_type ==
                                                                    'txt'
                                                                "
                                                                class="ri-file-text-fill text-info"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'docx'
                                                                "
                                                                class="ri-file-word-fill"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'xlsx'
                                                                "
                                                                class="ri-file-excel-fill text-success"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'pptx'
                                                                "
                                                                class="ri-file-ppt-fill text-danger"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'pdf'
                                                                "
                                                                class="ri-file-pdf-fill text-danger"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'jpg'
                                                                "
                                                                class="ri-image-2-fill text-success"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'jpeg'
                                                                "
                                                                class="ri-image-2-fill text-success"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'png'
                                                                "
                                                                class="ri-image-2-fill text-success"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'zip'
                                                                "
                                                                class="ri-folder-zip-line"
                                                            ></i>
                                                            <i
                                                                v-else-if="
                                                                    item.file_type ==
                                                                    'mp4'
                                                                "
                                                                class="ri-video-line"
                                                            ></i>
                                                            <i
                                                                v-else
                                                                class="ri-file-unknow-fill text-warning"
                                                            ></i>
                                                        </div>
                                                        <div
                                                            class="flex-grow-1 filelist-name"
                                                        >
                                                            {{ item.file_name }}
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ item.file_type }}</td>
                                                <td>{{ item.size }}</td>
                                                <td>
                                                    <div
                                                        class="d-flex gap-2 justify-content-start"
                                                    >
                                                        <div
                                                            v-if="
                                                                item.note ==
                                                                'new'
                                                            "
                                                        >
                                                            <a
                                                                href="#"
                                                                class="link-success text-decoration-none fs-16"
                                                                @click="
                                                                    removeFile(
                                                                        index
                                                                    )
                                                                "
                                                            >
                                                                <i
                                                                    class="ri-delete-bin-5-line text-danger"
                                                                ></i>
                                                            </a>
                                                        </div>
                                                        <a
                                                            v-if="
                                                                item.note !==
                                                                    'new' &&
                                                                (item.file_type ==
                                                                    'jpg' ||
                                                                    item.file_type ==
                                                                        'txt' ||
                                                                    item.file_type ==
                                                                        'pdf' ||
                                                                    item.file_type ==
                                                                        'jpeg' ||
                                                                    item.file_type ==
                                                                        'png')
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-14 pt-1"
                                                            @click="
                                                                viewforestReserveFile(
                                                                    item.path_name
                                                                )
                                                            "
                                                            title="View"
                                                        >
                                                            <i
                                                                class="ri-eye-line"
                                                            ></i>
                                                        </a>
                                                        <a
                                                            v-else
                                                            href="#"
                                                            class="link-success text-decoration-none fs-14 pt-1"
                                                            title="Not available to view"
                                                            @click="
                                                                notSupportedView
                                                            "
                                                        >
                                                            <i
                                                                class="ri-eye-off-line"
                                                            ></i>
                                                        </a>
                                                        <a
                                                            v-if="
                                                                item.note !==
                                                                'new'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                downloadforestReserveFile(
                                                                    item.path_name
                                                                )
                                                            "
                                                            title="Download"
                                                        >
                                                            <i
                                                                class="ri-download-2-line"
                                                            ></i>
                                                        </a>
                                                        <a
                                                            v-if="
                                                                item.note !==
                                                                    'new' &&
                                                                auth.del == '1'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                deleteforestReserveFile(
                                                                    item.id,
                                                                    item.path_name,
                                                                    index
                                                                )
                                                            "
                                                            title="Delete"
                                                        >
                                                            <i
                                                                class="ri-delete-bin-5-line"
                                                            ></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="display: block">
                        <div class="hstack gap-2 justify-content-end">
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-info"
                                :class="forestFormValid"
                                @click="addParadise"
                            >
                                <!-- ບັນທຶກຂໍ້ມູນ -->
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save") }}
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="forestFormValid"
                                @click="updateParadise"
                            >
                                <!-- ອັບເດດຂໍ້ມູນ -->
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save-changes") }}
                            </button>
                            <button
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                <!-- ຍົກເລີກ -->
                                <i class="ri-close-circle-fill me-2"></i
                                >{{ $t("cancel-btn") }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attachment Modal -->
        <div
            class="modal fade zoomIn"
            id="attachment_modal"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header p-3 border-bottom">
                        <h5 class="modal-title">
                            <!-- ຟາຍແນບ ຫຼື ຮູບພາບ -->
                            {{ $t("attach-file-modal") }}
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body p-0 pb-3">
                        <div class="table-responsive">
                            <table
                                class="table align-middle table-borderless table-nowrap mb-0 table-sm"
                            >
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th class="ps-3" style="width: 40px">
                                            {{ $t("no.") }}
                                        </th>
                                        <th>{{ $t("file-name") }}</th>
                                        <th>{{ $t("file-type") }}</th>
                                        <th>{{ $t("file-size") }}</th>
                                        <th>{{ $t("action") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(item, index) in tempFile"
                                        :key="index"
                                    >
                                        <td class="ps-3">
                                            {{ index + 1 }}
                                        </td>
                                        <td>
                                            <div
                                                class="d-flex align-items-center"
                                            >
                                                <div
                                                    class="flex-shrink-0 fs-17 me-2 filelist-icon text-secondary"
                                                >
                                                    <i
                                                        v-if="
                                                            item.file_type ==
                                                            'txt'
                                                        "
                                                        class="ri-file-text-fill text-info"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'docx'
                                                        "
                                                        class="ri-file-word-fill"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'xlsx'
                                                        "
                                                        class="ri-file-excel-fill text-success"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'pptx'
                                                        "
                                                        class="ri-file-ppt-fill text-danger"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'pdf'
                                                        "
                                                        class="ri-file-pdf-fill text-danger"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'jpg'
                                                        "
                                                        class="ri-image-2-fill text-success"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'jpeg'
                                                        "
                                                        class="ri-image-2-fill text-success"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'png'
                                                        "
                                                        class="ri-image-2-fill text-success"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'zip'
                                                        "
                                                        class="ri-folder-zip-line"
                                                    ></i>
                                                    <i
                                                        v-else-if="
                                                            item.file_type ==
                                                            'mp4'
                                                        "
                                                        class="ri-video-line"
                                                    ></i>
                                                    <i
                                                        v-else
                                                        class="ri-file-unknow-fill text-warning"
                                                    ></i>
                                                </div>
                                                <div
                                                    class="flex-grow-1 filelist-name"
                                                >
                                                    {{ item.file_name }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ item.file_type }}</td>
                                        <td>{{ item.size }}</td>
                                        <td>
                                            <div
                                                class="d-flex gap-2 justify-content-start"
                                            >
                                                <div v-if="item.note == 'new'">
                                                    <a
                                                        href="#"
                                                        class="link-success text-decoration-none fs-16"
                                                        @click="
                                                            removeFile(index)
                                                        "
                                                    >
                                                        <i
                                                            class="ri-delete-bin-5-line text-danger"
                                                        ></i>
                                                    </a>
                                                </div>
                                                <a
                                                    v-if="
                                                        item.note !== 'new' &&
                                                        (item.file_type ==
                                                            'jpg' ||
                                                            item.file_type ==
                                                                'txt' ||
                                                            item.file_type ==
                                                                'pdf' ||
                                                            item.file_type ==
                                                                'jpeg' ||
                                                            item.file_type ==
                                                                'png')
                                                    "
                                                    href="#"
                                                    class="link-success text-decoration-none fs-14 pt-1"
                                                    @click="
                                                        viewforestReserveFile(
                                                            item.path_name
                                                        )
                                                    "
                                                    title="View"
                                                >
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <a
                                                    v-else
                                                    href="#"
                                                    class="link-success text-decoration-none fs-14 pt-1"
                                                    title="Not available to view"
                                                    @click="notSupportedView"
                                                >
                                                    <i
                                                        class="ri-eye-off-line"
                                                    ></i>
                                                </a>
                                                <a
                                                    v-if="item.note !== 'new'"
                                                    href="#"
                                                    class="link-success text-decoration-none fs-16"
                                                    @click="
                                                        downloadforestReserveFile(
                                                            item.path_name
                                                        )
                                                    "
                                                    title="Download"
                                                >
                                                    <i
                                                        class="ri-download-2-line"
                                                    ></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                                <!-- ທ່ານຕ້ອງການລົບລາຍການນີ້ແທ້ບໍ່? -->
                                {{ $t("delete-warning") }}
                            </h4>
                            <p class="text-muted fs-14 mb-4 pt-1">
                                <!-- ການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ. -->
                                {{ $t("delete-confirm") }}
                            </p>
                            <div
                                class="hstack gap-2 justify-content-center remove"
                            >
                                <button
                                    class="btn btn-soft-danger"
                                    @click="deleteforestReserve"
                                >
                                    <!-- ແມ່ນແລ້ວ, ລົບ -->
                                    <i class="ri-delete-bin-5-fill me-2"></i
                                    >{{ $t("yes") }}, {{ $t("delete") }}
                                </button>
                                <button
                                    class="btn btn-light"
                                    data-bs-dismiss="modal"
                                >
                                    <!-- ຍົກເລີກ -->
                                    <i class="ri-close-circle-fill me-2"></i
                                    >{{ $t("cancel-btn") }}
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
import { useGlobalParamStore } from "../stores/globalParam";
import { format } from "numerable";
import Starter from "../components/starter.vue";

const toastr = useToastr();
const INT_FORMAT = "0,0";

export default {
    name: "forestReserve_Sacred",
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
            items: [
                {
                    // label: "ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ",
                    label: "menu-affected-data",
                    to: "/affected-name",
                    auth: "1",
                },
                {
                    // label: "ຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ",
                    label: "menu-cemetery",
                    to: "/cemetery-sacred",
                    auth: "1",
                },
                {
                    // label: "ຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ",
                    label: "menu-forest-reserves",
                    to: "/forest-reserves",
                    auth: "0",
                },
                {
                    // label: "ຈັດການຂໍ້ມູນລະບົບ",
                    label: "menu-setting",
                    to: "/setting",
                    auth: "1",
                },
            ],
            // Grid default settings moved to computed property
            gridApi: null,
            columnApi: null,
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
                ft_code: this.$t("forest-code"),
                forest_type: this.$t("forest-type"),
                province: this.$t("province"),
                district: this.$t("district"),
                startdate: this.$t("startdate-collect-data"),
                enddate: this.$t("enddate-collect-data"),
                qty_poles: this.$t("qty-poles"),
                square: this.$t("total-area"),
                qty_3050cm: this.$t("window-wood-30-50cm"),
                qty_greater_50cm: this.$t("window-wood-greater-50cm"),
                remark: this.$t("remark"),
                created_at: this.$t("created-at"),
                created_by: this.$t("created-by"),
                updated_at: this.$t("updated-at"),
                updated_by: this.$t("updated-by"),
            },

            forestForm: {
                id: null,
                ft_code: null,
                forest_type: null,
                province: null,
                district: null,
                startdate: null,
                enddate: null,
                qty_poles: 0,
                square: 0,
                qty_3050cm: 0,
                qty_greater_50cm: 0,
                remark: null,
            },

            forestTypeData: [],
            provinceData: [],
            districtData: [],

            paradiseData: [],
            paradiseFileData: [],

            tempFile: [],

            search: "",
            action: "add",
            isLoading: false,
            auth: {},
        };
    },

    methods: {
        async fetchAuth() {
            const items = [
                { submenu: "M01S01", item: "Affected" },
                { submenu: "M01S02", item: "Land" },
                { submenu: "M01S03", item: "Building" },
                { submenu: "M01S04", item: "Tree" },
                { submenu: "M01S05", item: "Rice" },
                { submenu: "M01S06", item: "CemeterySacred" },
                { submenu: "M01S07", item: "GeneralSetting" },
                { submenu: "M01S09", item: "ForestReserves" },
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

        async fetchLookup() {
            const items = ["forest_type", "province", "district"];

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

            // console.log(this.forestTypeData);
            // console.log(this.provinceData);
            // console.log(this.districtData);
        },

        async fetchData() {
            this.isLoading = true;
            await Promise.all([
                this.fetchFunction("paradise"),
                this.fetchFunction("paradise_file"),
            ]);
            this.isLoading = false;
        },

        async fetchFunction(item) {
            const response = await axios.get(`/api/paradise/${item}_detail`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}Data`] = response.data;
        },

        newForestReserve() {
            if (this.auth.new == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            document
                .querySelectorAll('[id^="forest-reserve-modal-tab"]')
                .forEach((e) => {
                    e.id == "forest-reserve-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="forest-reserve-modal-content"]')
                .forEach((e) => {
                    e.id == "forest-reserve-modal-content1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            this.resetForm("forestForm");
            this.tempFile = [];
            this.forestForm.qty = 1;
            this.$refs.fileInput.value = null;

            this.forestForm.date = moment(
                this.globalParamStore.todayDate
            ).format("YYYY-MM-DD");

            const self = this;
            flatpickr(".flatpickr-single", {
                altInput: true,
                altFormat: "d-m-Y",
                defaultDate: this.globalParamStore.getTodayDate,
                disable: [
                    function (date) {
                        return (
                            date > self.globalParamStore.getLastAvailableDate
                        );
                    },
                ],
            });

            $("#forest_reserves_modal").modal("show");
        },

        async addParadise() {
            let fd = new FormData();

            // Add files if any
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                fd.append("files[" + i + "]", f.file);
            }

            // Add form data excluding id field
            Object.keys(this.forestForm).forEach((key) => {
                if (this.forestForm[key] && key !== "id") {
                    fd.append(key, this.forestForm[key]);
                }
            });

            try {
                // send request to insert data
                const response = await axios.post(
                    "/api/paradise/add_paradise",
                    fd,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success) {
                    return toastr.error(response.data.message);
                }

                await Promise.all([
                    this.fetchFunction("paradise"),
                    this.fetchFunction("paradise_file"),
                ]);

                $("#forest_reserves_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error(error);
                toastr.error(
                    error.response?.data?.message ||
                        "ເກີດຂໍ້ຜິດພາດໃນການບັນທຶກຂໍ້ມູນ"
                );
            }
        },

        editRecord(event) {
            if (this.auth.edit == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂຂໍ້ມູນ.");

            this.action = "update";
            document
                .querySelectorAll('[id^="forest-reserve-modal-tab"]')
                .forEach((e) => {
                    e.id == "forest-reserve-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="forest-reserve-modal-content"]')
                .forEach((e) => {
                    e.id == "forest-reserve-modal-content1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            const data = event.data;
            this.fillForm("forestForm", data);

            this.tempFile = this.paradiseFileData.filter(
                (f) => f.paradise_id == data.id
            );

            // Format dates for display
            if (data.startdate) {
                this.forestForm.startdate = moment(data.startdate).format(
                    "YYYY-MM-DD"
                );
            }
            if (data.enddate) {
                this.forestForm.enddate = moment(data.enddate).format(
                    "YYYY-MM-DD"
                );
            }

            // Initialize flatpickr for both date inputs
            const self = this;
            const dateInputs = document.querySelectorAll(".flatpickr-single");
            dateInputs.forEach((input) => {
                const defaultDate = input.id.includes("startdate")
                    ? this.forestForm.startdate
                    : this.forestForm.enddate;

                flatpickr(input, {
                    altInput: true,
                    altFormat: "d-m-Y",
                    dateFormat: "Y-m-d",
                    defaultDate: defaultDate,
                    disable: [
                        function (date) {
                            return (
                                date >
                                self.globalParamStore.getLastAvailableDate
                            );
                        },
                    ],
                });
            });

            $("#forest_reserves_modal").modal("show");
            // console.log("edit data record!");
        },

        async updateParadise() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                for (let i = 0; i < this.tempFile.length; i++) {
                    let f = this.tempFile[i];
                    f.note == "new"
                        ? fd.append("files[" + i + "]", f.file)
                        : "";
                }

                Object.keys(this.forestForm).forEach((key) => {
                    if (this.forestForm[key])
                        fd.append(key, this.forestForm[key]);
                });

                try {
                    const response = await axios.post(
                        "/api/paradise/update_paradise",
                        fd,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await Promise.all([
                        this.fetchFunction("paradise"),
                        this.fetchFunction("paradise_file"),
                    ]);

                    $("#forest_reserves_modal").modal("hide");
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        deleteRecord(event) {
            if (this.auth.del == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            this.forestForm.id = event.data.id;
            this.tempFile = this.paradiseFileData.filter(
                (e) => e.paradise_id == event.data.id
            );

            $("#delete-modal").modal("show");
        },

        async deleteforestReserve() {
            try {
                const response = await axios.post(
                    "/api/paradise/delete_paradise",
                    {
                        id: this.forestForm.id,
                        fileList: this.tempFile,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await Promise.all([
                    this.fetchFunction("paradise"),
                    this.fetchFunction("paradise_file"),
                ]);

                $("#delete-modal").modal("hide");
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("ຂໍ້ມູນນີ້ມີຟາຍແນບ, ບໍ່ສາມາດລົບຂໍ້ມູນໄດ້", error);
            }
        },

        // async deleteforestReserve() {
        //     try {
        //         console.log('Deleting record:', {
        //             id: this.forestForm.id,
        //             fileList: this.tempFile
        //         });

        //         const response = await axios.post(
        //             "/api/paradise/delete_paradise",
        //             {
        //                 id: this.forestForm.id,
        //                 fileList: this.tempFile.map(file => ({
        //                     id: file.id,
        //                     path_name: file.path_name
        //                 }))
        //             },
        //             {
        //                 headers: {
        //                     Authorization: "Bearer " + this.authStore.getToken,
        //                 },
        //             }
        //         );

        //         // Check response status and data
        //         console.log('Delete Response:', response);

        //         if (!response.data.success) {
        //             toastr.error(response.data.message || "ການລົບຂໍ້ມູນບໍ່ສຳເລັດ");
        //             return;
        //         }

        //         // Refresh data after successful deletion
        //         await Promise.all([
        //             this.fetchFunction("paradise"),
        //             this.fetchFunction("paradise_file"),
        //         ]);

        //         $("#delete-modal").modal("hide");
        //         toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
        //     } catch (error) {
        //         console.error('Delete Error:', error);
        //         toastr.error(
        //             error.response?.data?.message ||
        //             "ເກີດຂໍ້ຜິດພາດໃນການລົບຂໍ້ມູນ. ກະລຸນາລອງໃໝ່ອີກຄັ້ງ"
        //         );
        //     }
        // },

        removeItemFromTemp(index, form) {
            this[form].splice(index, 1);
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

        downloadforestReserveFile(file) {
            const url = `/api/download/paradise_file/${file}`;
            window.location.href = url;
        },

        viewforestReserveFile(file) {
            window.open(
                window.location.origin + "/assets/images/paradise_file/" + file,
                "_blank"
            );
        },

        async deleteforestReserveFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/paradise/delete_paradise_file",
                        {
                            id: id,
                            path_name: path,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    this.tempFile.splice(inx, 1);
                    await this.fetchFunction("paradise_file");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        notSupportedView() {
            toastr.info("ບໍ່ສາມາດເບິ່ງໄຟລ໌ໄດ້; ກະລຸນາດາວໂຫຼດແທນ.");
        },

        viewAttachment(params) {
            this.tempFile = this.paradiseFileData.filter(
                (e) => e.paradise_id == params.data.id
            );

            this.tempFile.length > 0
                ? $("#attachment_modal").modal("show")
                : toastr.info("ບໍ່ມີຂໍ້ມູນໄຟລ໌");
        },

        newFile() {
            this.$refs.fileInput.click();
        },

        addNewFile() {
            let file = this.$refs.fileInput.files;
            for (let i = 0; i < file.length; i++) {
                let check = this.tempFile.find(
                    (e) => e.file_name == file[i].name
                );
                if (!check) {
                    this.tempFile.push({
                        file: file[i],
                        file_name: file[i].name,
                        file_type: this.store.fileType(file[i].name),
                        size: (file[i].size / 1024).toFixed(0) + " KB",
                        note: "new",
                    });
                }
            }
        },

        removeFile(index) {
            this.tempFile.splice(index, 1);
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

        validateNumber(event, field) {
            const value = event.target.value;
            if (value === "") {
                this.forestForm[field] = null;
                return;
            }

            const num = Number(value);
            if (!isNaN(num)) {
                // Ensure the value meets minimum requirements
                if (field === "qty_poles" && num < 1) {
                    this.forestForm[field] = 1;
                } else if (field === "square" && num <= 0) {
                    this.forestForm[field] = 0.01;
                } else if (
                    (field === "qty_3050cm" || field === "qty_greater_50cm") &&
                    num < 0
                ) {
                    this.forestForm[field] = 0;
                } else {
                    this.forestForm[field] = num;
                }
            }
        },

        async fetchAuthorise() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M01S09`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this.auth = response.data[0];
        },

        async fetchAuthAccess() {
            const auth = await axios.get("/api/auth/auth-access", {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this.items[0].auth = auth.data[0].M01S01;
            this.items[1].auth = auth.data[0].M01S09;
        },
    },

    watch: {
        "forestForm.forest_type": {
            handler(newVal) {
                // console.log('Forest type changed:', newVal);
                if (newVal) {
                    // Find the matching forest type from forestTypeData to get the ft_code
                    const selectedForest = this.forestTypeData.find(
                        (e) => e.forest_type_la === newVal
                    );
                    // console.log('Selected forest:', selectedForest);
                    if (selectedForest) {
                        this.forestForm.ft_code = selectedForest.ft_code;
                        console.log("Set ft_code to:", selectedForest.ft_code);
                    }
                } else {
                    this.forestForm.ft_code = null;
                    // console.log('Reset ft_code to null');
                }
            },
            immediate: true,
        },

        // Watch numeric fields for type conversion
        "forestForm.qty_poles"(val) {
            this.forestForm.qty_poles = Number(val) || null;
        },
        "forestForm.square"(val) {
            this.forestForm.square = Number(val) || null;
        },
        "forestForm.qty_3050cm"(val) {
            this.forestForm.qty_3050cm = Number(val) || null;
        },
        "forestForm.qty_greater_50cm"(val) {
            this.forestForm.qty_greater_50cm = Number(val) || null;
        },
    },

    computed: {
        forestReserveList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.paradiseData;
            const searchFields = [
                "ft_code",
                "forest_type",
                "province",
                "district",
                "remark",
            ];

            return this.paradiseData.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().startsWith(searchTerm)
                )
            );
        },

        optForestType() {
            return this.forestTypeData
                .filter((e) => e.active == "1")
                .map((e) => e.forest_type_la);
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
                        e.province_la == this.forestForm.province &&
                        e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optVillage() {
            return this.villageData
                .filter(
                    (e) =>
                        e.province_la == this.forestForm.province &&
                        e.district_la == this.forestForm.district &&
                        e.active == "1"
                )
                .map((e) => e.village_la);
        },

        forestFormValid() {
            const f = this.forestForm;
            // console.log('Form Values:', {
            //     ft_code: f.ft_code,
            //     forest_type: f.forest_type,
            //     province: f.province,
            //     district: f.district,
            //     startdate: f.startdate,
            //     qty_poles: f.qty_poles,
            //     square: f.square,
            //     qty_3050cm: f.qty_3050cm,
            //     qty_greater_50cm: f.qty_greater_50cm
            // });

            // Required fields check
            const requiredFields =
                !f.ft_code ||
                !f.forest_type ||
                !f.province ||
                !f.district ||
                !f.startdate ||
                !f.qty_poles ||
                !f.square ||
                !f.qty_3050cm ||
                !f.qty_greater_50cm;

            if (requiredFields) {
                // console.log('Failed: Required fields missing');
                return "disabled";
            }

            // Numeric fields validation
            const numericFieldsValid =
                typeof f.qty_poles === "number" &&
                typeof f.square === "number" &&
                typeof f.qty_3050cm === "number" &&
                typeof f.qty_greater_50cm === "number";

            if (!numericFieldsValid) {
                // console.log('Failed: Numeric fields invalid types', {
                //     qty_poles_type: typeof f.qty_poles,
                //     square_type: typeof f.square,
                //     qty_3050cm_type: typeof f.qty_3050cm,
                //     qty_greater_50cm_type: typeof f.qty_greater_50cm
                // });
                return "disabled";
            }

            // Value range validation
            const valuesValid =
                f.qty_poles > 0 &&
                f.square > 0 &&
                f.qty_3050cm >= 0 &&
                f.qty_greater_50cm >= 0;

            if (!valuesValid) {
                // console.log('Failed: Values out of range', {
                //     qty_poles: f.qty_poles,
                //     square: f.square,
                //     qty_3050cm: f.qty_3050cm,
                //     qty_greater_50cm: f.qty_greater_50cm
                // });
                return "disabled";
            }

            // console.log('Validation passed - form is valid');
            return "";
        },

        defaultColDef() {
            return {
                flex: 1,
                sortable: true,
                resizable: true,
                filter: true,
                filterParams: { buttons: ["reset"] },
                minWidth: 120,
            };
        },

        columnDefs() {
            if (!this.paradiseData || this.paradiseData.length == 0) return [];

            const edit = this.auth.edit == "1";
            const del = this.auth.del == "1";

            const keys = Object.keys(this.paradiseData[0]);
            return [
                {
                    headerName: this.$t("no."),
                    maxWidth: 60,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    filter: false,
                    valueGetter: (params) => params.node.rowIndex + 1,
                },
                ...keys.map((key) => {
                    const headerName =
                        this.columnMapping[key] || this.formatHeaderName(key);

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
                                [
                                    "qty_poles",
                                    "square",
                                    "qty_3050cm",
                                    "qty_greater_50cm",
                                ].includes(key)
                            ) {
                                return value ? format(value, INT_FORMAT) : "";
                            } else if (["startdate", "enddate"].includes(key)) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY")
                                    : "";
                            } else if (key.endsWith("at")) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY HH:mm")
                                    : "";
                            }
                            return value;
                        },
                    };
                }),
                {
                    headerName: this.$t("action"),
                    hide: !(edit || del),
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 90 : edit || del ? 70 : 0,
                    cellRenderer: (params) => {
                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        if (edit) {
                            const buttonEdit = document.createElement("button");
                            buttonEdit.type = "button";
                            buttonEdit.className =
                                "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                            buttonEdit.innerHTML =
                                '<i class="ri-pencil-fill"></i>';
                            buttonEdit.title = "ແກ້ໄຂຂໍ້ມູນ";
                            buttonEdit.onclick = () => this.editRecord(params);
                            div.appendChild(buttonEdit);
                        }

                        if (del) {
                            const buttonDelete =
                                document.createElement("button");
                            buttonDelete.type = "button";
                            buttonDelete.className =
                                "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                            buttonDelete.innerHTML =
                                '<i class="ri-delete-bin-fill"></i>';
                            buttonDelete.title = "ລົບຂໍ້ມູນ";
                            buttonDelete.onclick = () =>
                                this.deleteRecord(params);
                            div.appendChild(buttonDelete);
                        }

                        return div;
                    },
                },
            ];
        },
    },

    async created() {
        await this.fetchAuthorise();
        this.fetchData();
        this.fetchAuthAccess();
        this.fetchLookup();
    },
};
</script>
