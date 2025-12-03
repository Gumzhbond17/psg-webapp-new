<template>
    <div>
        <div v-if="auth.acc == '0'">
            <h5 class="text-danger">
                {{ $t("not-allowed") }}
            </h5>
        </div>
        <div v-if="auth.acc == '1'">
            <starter
                :title="$t('cemeteries-sacred-list')"
                :menu="$t('xtppl-affected-project')"
                :submenu="$t('cemetery-sacred-info')"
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
                                        @click="newCemetery"
                                    >
                                        <i
                                            class="ri-add-line align-bottom me-2"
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
                            :columnDefs="defaultColDefs"
                            :rowData="cemeteryList"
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

        <!-- Cemetery Modal -->
        <div
            class="modal fade"
            id="cemetery_modal"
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
                            <!-- ເພີ່ມຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ -->
                            {{ $t("add-cemetery-sacred-info") }}
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            <!-- ແກ້ໄຂຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ -->
                            {{ $t("edit-cemetery-sacred-info") }}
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
                                    id="cemetery-modal-tab1"
                                    data-bs-toggle="tab"
                                    href="#cemetery-modal-content1"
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
                                    id="cemetery-modal-tab2"
                                    data-bs-toggle="tab"
                                    href="#cemetery-modal-content2"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    :class="cemeteryFormValid"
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
                                id="cemetery-modal-content1"
                                role="tabpanel"
                            >
                                <div class="row g-3">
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
                                            v-model="cemeteryForm.province"
                                            @select="
                                                cemeteryForm.district = null;
                                                cemeteryForm.village = null;
                                                cemeteryForm.item = null;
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
                                            v-model="cemeteryForm.district"
                                            @select="
                                                cemeteryForm.village = null;
                                                cemeteryForm.item = null;
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <label class="form-label">
                                            <!-- ບ້ານ -->
                                            {{ $t("village") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optVillage"
                                            :placeholder="$t('select')"
                                            v-model="cemeteryForm.village"
                                            @select="cemeteryForm.item = null"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ວັນທີ່ເຮັດພິທີ -->
                                            {{ $t("ceremony-date") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="date-time"
                                            class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                            v-model="cemeteryForm.date"
                                        />
                                    </div>
                                    <div class="col-lg-9">
                                        <label class="form-label">
                                            <!-- ປະເພດລາຍການ -->
                                            {{ $t("list-type") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optItem"
                                            :placeholder="$t('select')"
                                            v-model="cemeteryForm.item"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ຈຳນວນ -->
                                            {{ $t("qty") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('qty')
                                            "
                                            v-model.number="cemeteryForm.qty"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ຫົວໜ່ວຍ -->
                                            {{ $t("unit") }}
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="$t('unit')"
                                            v-model="cemeteryForm.unit"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ລາຄາທົດແທນ -->
                                            {{ $t("unit-price") }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <cleave
                                            :options="integer"
                                            class="form-control"
                                            :placeholder="$t('unit-price')"
                                            v-model="cemeteryForm.unit_price"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            <!-- ລວມມູນຄ່າ -->
                                            {{ $t("total-amount") }}
                                        </label>
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            :placeholder="$t('total-amount')"
                                            v-model="cemeteryForm.amount"
                                            readonly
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
                                            v-model="cemeteryForm.remarks"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Attachments Tab -->
                            <div
                                class="tab-pane"
                                id="cemetery-modal-content2"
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
                                                class="ri-upload-2-fill me-2 align-bottom"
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
                                                                viewCemeteryFile(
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
                                                                downloadCemeteryFile(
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
                                                                deleteCemeteryFile(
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
                                :class="cemeteryFormValid"
                                @click="addCemetery"
                            >
                                <!-- ບັນທຶກຂໍ້ມູນ -->
                                <i class="ri-save-3-fill me-2"></i
                                >{{ $t("save") }}
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="cemeteryFormValid"
                                @click="updateCemetery"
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
                                                        viewCemeteryFile(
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
                                                        downloadCemeteryFile(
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
                                    @click="deleteCemetery"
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
    name: "Cemetery_Sacred",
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
                    auth: "0",
                },
                {
                    // label: "ຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ",
                    label: "menu-forest-reserves",
                    to: "/forest-reserves",
                    auth: "1",
                },
                {
                    // label: "ຈັດການຂໍ້ມູນລະບົບ",
                    label: "menu-setting",
                    to: "/setting",
                    auth: "1",
                },
            ],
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
                province: this.$t("province"),
                district: this.$t("district"),
                village: this.$t("village"),
                date: this.$t("ceremony-date"),
                remarks: this.$t("remark"),
                unit_price: this.$t("unit-price"),
                amount: this.$t("total-amount"),
                item: this.$t("detail"),
                qty: this.$t("qty"),
                unit: this.$t("unit"),
                created_at: this.$t("created-at"),
                created_by: this.$t("created-by"),
                updated_at: this.$t("updated-at"),
                updated_by: this.$t("updated-by"),
            },

            cemeteryForm: {
                id: null,
                province: null,
                district: null,
                village: null,
                date: null,
                item: null,
                unit: null,
                qty: null,
                unit_price: null,
                amount: null,
                remarks: null,
            },

            provinceData: [],
            districtData: [],
            villageData: [],
            unitPriceData: [],

            cemeteryData: [],
            cemeteryFileData: [],

            tempFile: [],

            search: "",
            action: "add",
            isLoading: false,
            auth: {},
        };
    },

    mounted() {},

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
            const items = ["province", "district", "village", "unit_price"];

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

            console.log(this.provinceData);
            console.log(this.districtData);
            console.log(this.villageData);
            console.log(this.unitPriceData);
        },

        async fetchData() {
            this.isLoading = true;
            await Promise.all([
                this.fetchFunction("cemetery"),
                this.fetchFunction("cemetery_file"),
            ]);
            this.isLoading = false;
        },

        async fetchFunction(item) {
            const response = await axios.get(`/api/cemetery/${item}_detail`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}Data`] = response.data;
        },

        newCemetery() {
            if (this.auth.new == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            document
                .querySelectorAll('[id^="cemetery-modal-tab"]')
                .forEach((e) => {
                    e.id == "cemetery-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="cemetery-modal-content"]')
                .forEach((e) => {
                    e.id == "cemetery-modal-content1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            this.resetForm("cemeteryForm");
            this.tempFile = [];
            this.cemeteryForm.qty = 1;
            this.$refs.fileInput.value = null;

            this.cemeteryForm.date = moment(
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

            $("#cemetery_modal").modal("show");
        },

        async addCemetery() {
            let fd = new FormData();

            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                fd.append("files[" + i + "]", f.file);
            }

            Object.keys(this.cemeteryForm).forEach((key) => {
                if (this.cemeteryForm[key])
                    fd.append(key, this.cemeteryForm[key]);
            });

            // send request to insert data
            const response = await axios.post(
                "/api/cemetery/add_cemetery",
                fd,
                {
                    headers: {
                        "Content-Type": "multipart/form-data",
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );

            if (!response.data.success)
                return toastr.error(response.data.message);

            await Promise.all([
                this.fetchFunction("cemetery"),
                this.fetchFunction("cemetery_file"),
            ]);

            $("#cemetery_modal").modal("hide");
            toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
        },

        editRecord(event) {
            if (this.auth.edit == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂຂໍ້ມູນ.");

            this.action = "update";
            document
                .querySelectorAll('[id^="cemetery-modal-tab"]')
                .forEach((e) => {
                    e.id == "cemetery-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="cemetery-modal-content"]')
                .forEach((e) => {
                    e.id == "cemetery-modal-content1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            const data = event.data;
            this.fillForm("cemeteryForm", data);

            this.tempFile = this.cemeteryFileData.filter(
                (f) => f.cemetery_id == data.id
            );

            this.cemeteryForm.date = moment(data.date).format(
                "YYYY-MM-DD HH:mm"
            );

            const self = this;
            flatpickr(".flatpickr-single", {
                altInput: true,
                altFormat: "d-m-Y",
                defaultDate: this.cemeteryForm.date,
                disable: [
                    function (date) {
                        return (
                            date > self.globalParamStore.getLastAvailableDate
                        );
                    },
                ],
            });

            $("#cemetery_modal").modal("show");
        },

        async updateCemetery() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                for (let i = 0; i < this.tempFile.length; i++) {
                    let f = this.tempFile[i];
                    f.note == "new"
                        ? fd.append("files[" + i + "]", f.file)
                        : "";
                }

                Object.keys(this.cemeteryForm).forEach((key) => {
                    if (this.cemeteryForm[key])
                        fd.append(key, this.cemeteryForm[key]);
                });

                try {
                    const response = await axios.post(
                        "/api/cemetery/update_cemetery",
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
                        this.fetchFunction("cemetery"),
                        this.fetchFunction("cemetery_file"),
                    ]);

                    $("#cemetery_modal").modal("hide");
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        deleteRecord(event) {
            if (this.auth.del == 0)
                return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            this.cemeteryForm.id = event.data.id;
            this.tempFile = this.cemeteryFileData.filter(
                (e) => e.cemetery_id == event.data.id
            );

            $("#delete-modal").modal("show");
        },

        async deleteCemetery() {
            try {
                const response = await axios.post(
                    "/api/cemetery/delete_cemetery",
                    {
                        id: this.cemeteryForm.id,
                        fileList: this.tempFile,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await Promise.all([
                    this.fetchFunction("cemetery"),
                    this.fetchFunction("cemetery_file"),
                ]);

                $("#delete-modal").modal("hide");
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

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

        downloadCemeteryFile(file) {
            const url = `/api/download/cemetery_file/${file}`;
            window.location.href = url;
        },

        viewCemeteryFile(file) {
            window.open(
                window.location.origin + "/assets/images/cemetery_file/" + file,
                "_blank"
            );
        },

        async deleteCemeteryFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/cemetery/delete_cemetery_file",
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
                    await this.fetchFunction("cemetery_file");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        notSupportedView() {
            toastr.info("ບໍ່ສາມາດເບິ່ງໄຟລ໌ໄດ້; ກະລຸນາດາວໂຫຼດແທນ.");
        },

        viewAttachment(params) {
            this.tempFile = this.cemeteryFileData.filter(
                (e) => e.cemetery_id == params.data.id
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

        async fetchAuthorise() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M01S06`,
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
            this.items[1].auth = auth.data[0].M01S08;
        },
    },

    watch: {
        unitPrice(newVal) {
            this.cemeteryForm.unit_price = newVal;
        },

        unit(newVal) {
            this.cemeteryForm.unit = newVal;
        },

        amountCalc(newVal) {
            this.cemeteryForm.amount = newVal;
        },
    },

    computed: {
        cemeteryList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.cemeteryData;
            const searchFields = [
                "province",
                "district",
                "village",
                "item",
                "remarks",
            ];

            return this.cemeteryData.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().startsWith(searchTerm)
                )
            );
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
                        e.province_la == this.cemeteryForm.province &&
                        e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optVillage() {
            return this.villageData
                .filter(
                    (e) =>
                        e.province_la == this.cemeteryForm.province &&
                        e.district_la == this.cemeteryForm.district &&
                        e.active == "1"
                )
                .map((e) => e.village_la);
        },

        optItem() {
            return this.unitPriceData
                .filter(
                    (e) =>
                        e.province == this.cemeteryForm.province &&
                        e.category == "ທີ່ດິນປ່າຊ້າ ແລະ ທີ່ດິນສັກສິດ" &&
                        e.active == "1"
                )
                .map((e) => e.item);
        },

        unitPrice() {
            return (
                this.unitPriceData.find(
                    (e) =>
                        e.province == this.cemeteryForm.province &&
                        e.category == "ທີ່ດິນປ່າຊ້າ ແລະ ທີ່ດິນສັກສິດ" &&
                        e.item == this.cemeteryForm.item
                )?.unit_price || ""
            );
        },

        unit() {
            return (
                this.unitPriceData.find(
                    (e) =>
                        e.province == this.cemeteryForm.province &&
                        e.category == "ທີ່ດິນປ່າຊ້າ ແລະ ທີ່ດິນສັກສິດ" &&
                        e.item == this.cemeteryForm.item
                )?.unit || ""
            );
        },

        amountCalc() {
            return this.cemeteryForm.qty && this.cemeteryForm.unit_price
                ? this.cemeteryForm.qty * this.cemeteryForm.unit_price
                : "";
        },

        cemeteryFormValid() {
            let f = this.cemeteryForm;
            return f.province &&
                f.district &&
                f.village &&
                f.date &&
                f.item &&
                f.qty &&
                f.unit_price
                ? ""
                : "disabled";
        },

        defaultColDefs() {
            if (!this.cemeteryData || this.cemeteryData.length == 0) return [];

            const edit = this.auth.edit == "1" ? true : false;
            const del = this.auth.del == "1" ? true : false;

            const keys = Object.keys(this.cemeteryData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: this.$t("no."),
                    maxWidth: 60,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    filter: false,
                    valueGetter: (params) => {
                        return params.node.rowIndex + 1;
                    },
                },
                ...keys.map((key) => {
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
                            if (key == "amount" || key == "unit_price") {
                                return value ? format(value, INT_FORMAT) : "";
                            } else if (key.endsWith("at")) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY HH:mm")
                                    : "";
                            }
                        },
                    };
                }),
                {
                    headerName: this.$t("action"),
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
                        button.innerHTML = `<i class="ri-attachment-line"></i>`;
                        button.title = "ເບິ່ງຟາຍແນບ";
                        button.onclick = () => this.viewAttachment(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "ແກ້ໄຂຂໍ້ມູນ";
                        buttonEdit.onclick = () => this.editRecord(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "ລົບຂໍ້ມູນ";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";
                        // div.append(buttonEdit, buttonDelete);
                        edit ? div.append(buttonEdit) : "";
                        del ? div.append(buttonDelete) : "";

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
