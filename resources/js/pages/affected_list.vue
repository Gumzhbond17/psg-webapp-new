<template>
    <div>
        <div v-if="authAffected.acc == '0'">
            <h5 class="text-danger">
                ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເຂົ້າເຖິງຂໍ້ມູນນີ້!
            </h5>
        </div>
        <div v-if="authAffected.acc == '1'">
            <starter
                v-if="view == 'name-list'"
                title="ລາຍຊື່ຜູ້ຖືກຜົນກະທົບ"
                menu="ຜົນກະທົບໂຄງການ XTPPL"
                submenu="ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ"
                :items="items"
            ></starter>
            <div v-if="isLoading">
                <loading />
            </div>
            <div v-else>
                <div v-if="view == 'name-list'">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="row g-4 align-items-center">
                                <div class="col-sm-auto d-inline-block">
                                    <form
                                        class="app-search d-md-block py-0 ps-0"
                                    >
                                        <div class="position-relative">
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="ຄົ້ນຫາ..."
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
                                            v-if="authAffected.new == '1'"
                                            type="button"
                                            class="btn btn-info add-btn"
                                            id="create-btn"
                                            @click="newAffected"
                                        >
                                            <i
                                                class="ri-add-line align-bottom me-1"
                                            ></i>
                                            ເພີ່ມຜູ້ຖືກກະທົບ
                                        </button>
                                        <button
                                            class="btn btn-soft-info btn-icon d-none"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            <i
                                                class="ri-settings-4-line fs-14"
                                            ></i>
                                        </button>
                                        <ul
                                            class="dropdown-menu dropdown-menu-end dropdownmenu-secondary"
                                        >
                                            <li>
                                                <a
                                                    id="patient-menu1"
                                                    class="dropdown-item disabled"
                                                    href="javascript:void(0);"
                                                >
                                                    <i
                                                        class="ri-list-check align-bottom me-2"
                                                    ></i>
                                                    Treatments
                                                </a>
                                            </li>
                                        </ul>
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
                                rowHeight="58"
                                :columnDefs="affectedColDefs"
                                :rowData="affectedList"
                                :defaultColDef="defaultColDef"
                                :suppressMenuHide="false"
                                :suppressCellFocus="true"
                                @cellDoubleClicked="viewAttachment"
                            ></ag-grid-vue>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Affected Details -->
        <div v-if="view == 'detail'">
            <div class="row">
                <div class="col-xxl-3 col-lg-4">
                    <div class="card card-height-100">
                        <div
                            class="d-flex align-items-center cursor-pointer"
                            @click="
                                view = 'name-list';
                                buildingForm.building_id = '';
                                activeTab = '';
                            "
                        >
                            <button
                                type="button"
                                class="btn btn-sm pe-0 fs-16 header-item material-shadow-none"
                            >
                                <span
                                    class="ri-arrow-drop-left-line fs-24"
                                    style="color: #8e97b6"
                                >
                                </span>
                            </button>
                            <span class="link-secondary text-body"
                                >ກັບຄືນລາຍການ</span
                            >
                        </div>

                        <div class="card-body text-center">
                            <div class="position-relative d-inline-block">
                                <div v-if="affectedForm.photo_path">
                                    <img
                                        :src="
                                            'assets/images/affected_people/' +
                                            affectedForm.photo_path
                                        "
                                        alt=""
                                        class="avatar-lg rounded-circle img-thumbnail material-shadow"
                                    />
                                </div>
                                <div v-else>
                                    <img
                                        :src="displayPhoto"
                                        alt=""
                                        class="avatar-lg rounded-circle img-thumbnail material-shadow"
                                    />
                                </div>
                            </div>
                            <h5 class="mt-4 mb-1">
                                {{ affectedForm.affected_name1 }}
                            </h5>
                            <p>{{ affectedForm.data_id }}</p>
                            <div class="text-start mt-4">
                                <h6
                                    class="text-muted text-uppercase fw-semibold mb-4"
                                >
                                    ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ
                                </h6>
                                <div class="table-responsive table-card">
                                    <table
                                        class="table table-borderless table-sm"
                                    >
                                        <tbody>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    style="width: 110px"
                                                    scope="row"
                                                >
                                                    ຜູ້ທີ່ຖືກກະທົບ2:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.affected_name2
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ຜູ້ໃຫ້ສຳພາດ1:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.interviewee1
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ສາຍຜູກພັນ1:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.relationship1
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ຜູ້ໃຫ້ສຳພາດ2:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.interviewee2
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ສາຍຜູກພັນ1:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.relationship1
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ແຂວງ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.province }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ເມືອງ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.district }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ບ້ານ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.village }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ສຳມະໂນຄົວ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.census_no }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ເຮືອນເລກທີ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.house_no }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ໜ່ວຍ:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.house_unit
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ເບີໂທລະສັບ:
                                                </td>
                                                <td>
                                                    {{ affectedForm.phone_no }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ຜູ້ສຳພາດ:
                                                </td>
                                                <td>
                                                    {{ interviewer }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    ວັນທີ່ສຳພາດ:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.interview_date
                                                    }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- affected detail -->
                <div class="col-xxl-9 col-lg-8">
                    <div class="card card-height-100">
                        <div
                            class="card-header border-bottom-dashed header-height"
                        >
                            <div class="row gy-3">
                                <div class="col-sm">
                                    <h5 class="card-title mb-0">
                                        ລາຍການ{{ activeTab }}
                                    </h5>
                                </div>
                                <div class="col-sm-auto">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <div
                                            v-if="
                                                activeTab !== 'ສະຫຼຸບລວມ' &&
                                                activeTab !== 'ເອກະສານສະຫຼຸບ'
                                            "
                                        >
                                            <button
                                                v-if="
                                                    authNew &&
                                                    !buildingDetailFilterData.length >
                                                        0
                                                "
                                                id="new-button"
                                                type="button"
                                                class="btn btn-info add-btn"
                                                @click="newRecord"
                                            >
                                                <i
                                                    class="ri-add-line align-bottom me-1"
                                                ></i>
                                                ເພີ່ມ{{ activeTab }}
                                            </button>
                                            <button
                                                v-if="
                                                    authNew &&
                                                    buildingDetailFilterData.length >
                                                        0
                                                "
                                                id="new-building-button"
                                                type="button"
                                                class="btn btn-info add-btn"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                                <i
                                                    class="ri-add-line align-bottom me-1"
                                                ></i>
                                                ເພີ່ມລາຍການ
                                            </button>
                                            <ul
                                                class="dropdown-menu dropdown-menu-end dropdownmenu-secondary"
                                            >
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        id="menu-1"
                                                        href="javascript:void(0);"
                                                        @click="newRecord"
                                                    >
                                                        <i
                                                            class="ri-building-2-line align-bottom me-2 text-muted"
                                                        ></i>
                                                        ສິ່ງປຸກສ້າງ
                                                    </a>
                                                </li>
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        id="menu-1"
                                                        href="javascript:void(0);"
                                                        @click="
                                                            newBuildingDetail
                                                        "
                                                    >
                                                        <i
                                                            class="ri-list-check align-bottom me-2 text-muted"
                                                        ></i>
                                                        ລາຍລະອຽດສິ່ງປຸກສ້າງ
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <button
                                            class="btn btn-soft-info btn-icon d-none"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            <i
                                                class="ri-settings-4-line fs-14"
                                            ></i>
                                        </button>
                                        <ul
                                            class="dropdown-menu dropdown-menu-end dropdownmenu-secondary"
                                        >
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    id="menu-1"
                                                    href="javascript:void(0);"
                                                >
                                                    <i
                                                        class="ri-file-excel-2-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                    Export to Excel
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabs -->
                        <ul
                            class="nav nav-tabs nav-tabs-custom nav-danger mb-0 border-0"
                            role="tablist"
                        >
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3 active"
                                    data-bs-toggle="tab"
                                    id="detail-tab1"
                                    href="#detail-content1"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ສະຫຼຸບລວມ')"
                                >
                                    ສະຫຼຸບລວມ
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab2"
                                    href="#detail-content2"
                                    role="tab"
                                    aria-selected="true"
                                    @click="onTabSelected('ທີ່ດິນ')"
                                >
                                    ທີ່ດິນ
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab3"
                                    href="#detail-content3"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ສິ່ງປຸກສ້າງ')"
                                >
                                    ສິ່ງປຸກສ້າງ
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab4"
                                    href="#detail-content4"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ຕົ້ນໄມ້')"
                                >
                                    ຕົ້ນໄມ້
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab5"
                                    href="#detail-content5"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ພືດຕ່າງໆ')"
                                >
                                    ພືດຕ່າງໆ
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab6"
                                    href="#detail-content6"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ຜົນຜະລິດເຂົ້າ')"
                                >
                                    ຜົນຜະລິດເຂົ້າ
                                </a>
                            </li>

                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab7"
                                    href="#detail-content7"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="onTabSelected('ເອກະສານສະຫຼຸບ')"
                                >
                                    ເອກະສານສະຫຼຸບ
                                </a>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content">
                            <!-- ສັງລວມລາຍການ -->
                            <div
                                class="tab-pane active show"
                                id="detail-content1"
                                role="tabpanel"
                            >
                                <div class="ag-custom-grid pb-1">
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="summaryColDefs"
                                        :rowData="summaryData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                        :grandTotalRow="'bottom'"
                                    ></ag-grid-vue>
                                </div>
                            </div>

                            <!-- ທີ່ດິນ -->
                            <div
                                class="tab-pane"
                                id="detail-content2"
                                role="tabpanel"
                            >
                                <div class="ag-custom-grid pb-1">
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="filterColDefs"
                                        :rowData="filterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                        @cellDoubleClicked="viewAttachment"
                                    ></ag-grid-vue>
                                </div>
                            </div>

                            <!-- ສິ່ງປຸກສ້າງ -->
                            <div
                                class="tab-pane"
                                id="detail-content3"
                                role="tabpanel"
                            >
                                <div
                                    class="ag-custom-grid pb-1"
                                    v-if="buildingDetailFilterData.length == 0"
                                >
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="buildingColDefs"
                                        :rowData="buildingFilterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                    ></ag-grid-vue>
                                </div>
                                <div
                                    class="ag-custom-grid"
                                    v-if="buildingDetailFilterData.length > 0"
                                >
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: 250px"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="buildingColDefs"
                                        :rowData="buildingFilterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                    ></ag-grid-vue>
                                </div>
                                <div v-if="buildingDetailFilterData.length > 0">
                                    <div class="card-body mt-4 pb-2">
                                        <div
                                            class="row align-items-center gy-3"
                                        >
                                            <h5 class="card-title mb-0">
                                                ລາຍລະອຽດລາຍການສິ່ງປຸກສ້າງ
                                            </h5>
                                        </div>
                                    </div>

                                    <div class="ag-custom-grid pb-1">
                                        <ag-grid-vue
                                            class="ag-theme-quartz"
                                            style="
                                                height: calc(100vh - 33.8rem);
                                            "
                                            animateRows="false"
                                            rowSelection="single"
                                            :columnDefs="buildingDetailColDefs"
                                            :rowData="buildingDetailFilterData"
                                            :defaultColDef="defaultColDef"
                                            :suppressMenuHide="false"
                                            :suppressCellFocus="true"
                                        ></ag-grid-vue>
                                    </div>
                                </div>
                            </div>

                            <!-- ຕົ້ນໄມ້ -->
                            <div
                                class="tab-pane"
                                id="detail-content4"
                                role="tabpanel"
                            >
                                <div class="ag-custom-grid pb-1">
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="filterColDefs"
                                        :rowData="treeFilterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                    ></ag-grid-vue>
                                </div>
                            </div>

                            <!-- ພືດຕ່າງໆ -->
                            <div
                                class="tab-pane"
                                id="detail-content5"
                                role="tabpanel"
                            >
                                <div class="ag-custom-grid pb-1">
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="filterColDefs"
                                        :rowData="plantFilterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                    ></ag-grid-vue>
                                </div>
                            </div>

                            <!-- ຜົນຜະລິດເຂົ້າ -->
                            <div
                                class="tab-pane"
                                id="detail-content6"
                                role="tabpanel"
                            >
                                <div class="ag-custom-grid pb-1">
                                    <ag-grid-vue
                                        class="ag-theme-quartz"
                                        style="height: calc(100vh - 15rem)"
                                        animateRows="false"
                                        rowSelection="single"
                                        :columnDefs="filterColDefs"
                                        :rowData="riceFieldProductFilterData"
                                        :defaultColDef="defaultColDef"
                                        :suppressMenuHide="false"
                                        :suppressCellFocus="true"
                                    ></ag-grid-vue>
                                </div>
                            </div>

                            <!-- ເອກະສານສະຫຼຸບ -->
                            <div
                                class="tab-pane"
                                id="detail-content7"
                                role="tabpanel"
                            >
                                <div class="card-header border-bottom-0 pt-4">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-12">
                                            <div class="">
                                                <div
                                                    class="row align-items-center"
                                                >
                                                    <img
                                                        class="mx-auto mb-2"
                                                        src="/public/assets/images/xtppl_logo.png"
                                                        alt=""
                                                        style="
                                                            width: auto;
                                                            height: 64px;
                                                        "
                                                    />
                                                </div>
                                                <div class="text-center">
                                                    <h5>
                                                        XEKONG THERMAL POWER
                                                        PLANT CO., LTD
                                                    </h5>
                                                    <h6>
                                                        ແບບຟອມການສຳພາດ
                                                        ຂໍ້ມູນເສດຖະກິດສັງຄົມ,
                                                        ລາຍລະອຽດກ່ຽວກັບ ທີ່ດິນ,
                                                        ສິ່ງປຸກສ້າງ ແລະ
                                                        ຊັບສິນຂອງຄົວເຮືອນທີ່ຖືກຜົນກະທົບຈາກໂຄງການ
                                                        ກໍ່ສ້າງສາຍສົ່ງໄຟຟ້າແຮງສູງ
                                                        500KW
                                                    </h6>
                                                    <h6>
                                                        ໂຮງໄຟຟ້າພະລັງງານຄວາມຮ້ອນ
                                                        ເຊກອງ (XTPPL)
                                                    </h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- ຊື່ ຜູ້ຖືກຜົນກະທົບ -->
                                    <table
                                        class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                    >
                                        <thead>
                                            <tr class="bg-light">
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                    rowspan="2"
                                                >
                                                    ຊື່ ແລະ ນາມສະກຸນ
                                                    ຜູ້ທີ່ຖືກກະທົບ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                    colspan="2"
                                                >
                                                    ຜູ້ໃຫ້ສຳພາດ
                                                </th>

                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                    rowspan="2"
                                                >
                                                    ລະຫັດຂໍ້ມູນ
                                                </th>
                                            </tr>
                                            <tr class="bg-light">
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ຊື່ ແລະ ນາມສະກຸນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ສາຍຜູກພັນໃນຄອບຄົວ
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="ps-2">
                                                    1.
                                                    <span class="ps-2">{{
                                                        affectedForm.affected_name1
                                                    }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    1.
                                                    <span class="ps-2">{{
                                                        affectedForm.interviewee1
                                                    }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    {{
                                                        affectedForm.relationship1
                                                    }}
                                                </td>
                                                <td
                                                    class="fw-medium text-center align-middle"
                                                    rowspan="2"
                                                >
                                                    <span
                                                        class="fw-bold text-uppercase"
                                                        >{{
                                                            affectedForm.data_id
                                                        }}</span
                                                    >
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2">
                                                    2.
                                                    <span class="ps-1">{{
                                                        affectedForm.affected_name2
                                                    }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    2.
                                                    <span class="ps-1">{{
                                                        affectedForm.interviewee2
                                                    }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    {{
                                                        affectedForm.relationship2
                                                    }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- ຂໍ້ມູນຄົວເຮືອນ -->
                                    <div class="d-flex align-items-center mt-4">
                                        <div>
                                            <p class="mb-1 fw-bold">I.</p>
                                        </div>
                                        <div class="ms-3">
                                            <p class="mb-1 fw-semibold">
                                                ຂໍ້ມູນຄົວເຮືອນຂອງຜູ້ທີ່ຖືກຜົນກະທົບ:
                                            </p>
                                        </div>
                                    </div>
                                    <table
                                        class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                    >
                                        <thead>
                                            <tr class="bg-light">
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ລຳດັບ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ລາຍການຂໍ້ມູນຂອງຄົວເຮືອນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ລາຍລະອຽດ/ເນື້ອໃນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle"
                                                >
                                                    ຂໍ້ມູນເພີ່ມເຕີມ/ໝາຍເຫດ
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td
                                                    class="ps-2 text-center"
                                                    style="width: 50px"
                                                >
                                                    1
                                                </td>
                                                <td class="ps-2">
                                                    ສຳມະໂນຄົວເລກທີ
                                                </td>
                                                <td class="ps-2">
                                                    {{ affectedForm.census_no }}
                                                </td>
                                                <td
                                                    class="ps-2 align-top"
                                                    rowspan="7"
                                                >
                                                    {{ affectedForm.remarks }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    2
                                                </td>
                                                <td class="ps-2">ເຮືອນເລກທີ</td>
                                                <td class="ps-2">
                                                    {{ affectedForm.house_no }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    3
                                                </td>
                                                <td class="ps-2">ໜ່ວຍ</td>
                                                <td class="ps-2">
                                                    {{
                                                        affectedForm.house_unit
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    4
                                                </td>
                                                <td class="ps-2">ບ້ານ</td>
                                                <td class="ps-2">
                                                    {{ affectedForm.village }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    5
                                                </td>
                                                <td class="ps-2">ເມືອງ</td>
                                                <td class="ps-2">
                                                    {{ affectedForm.district }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    6
                                                </td>
                                                <td class="ps-2">ແຂວງ</td>
                                                <td class="ps-2">
                                                    {{ affectedForm.province }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-2 text-center">
                                                    7
                                                </td>
                                                <td class="ps-2">ເບີໂທລະສັບ</td>
                                                <td class="ps-2">
                                                    {{ affectedForm.phone_no }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- ແຕ້ມຮູບແບບຜັງປະກອບ -->
                                    <div class="d-flex align-items-center mt-4">
                                        <div>
                                            <p class="mb-1 fw-bold">1.1</p>
                                        </div>
                                        <div class="ms-3">
                                            <p class="mb-1 fw-semibold">
                                                ແຕ້ມຮູບແບບຜັງປະກອບ:
                                            </p>
                                        </div>
                                    </div>

                                    <div>ແຜນທີ່</div>

                                    <!-- ແຕ້ມຮູບແບບຜັງປະກອບ -->
                                    <div class="d-flex align-items-center mt-4">
                                        <div>
                                            <p class="mb-1 fw-bold">1.2</p>
                                        </div>
                                        <div class="ms-3">
                                            <p class="mb-1 fw-semibold">
                                                ຟອມບັນທືກການເກັບກກຳຂໍ້ມູນທີ່ດິນຖືກຜົນກະທົບໂຄງການ
                                                XTPPL:
                                            </p>
                                        </div>
                                    </div>
                                    <table
                                        class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                    >
                                        <thead>
                                            <tr class="bg-light">
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ລະຫັດຕອນດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ໝວດຕອນດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ປະເພດຕອນດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ທີ່ຕັ້ງຂອງດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ປະເພດການນຳໃຊ້ໃບຕາດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ເນື້ອທີ່ໃບຕາດິນ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ເນື້ອທີ່ຖືກຜົນກະທົບ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ປະເພດທີ່ຖືກຜົົນກະທົບ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ການຊົດເຊີຍ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ລາຄາຕໍ່ຫົວໜ່ວຍ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ມູນຄ່າ
                                                </th>
                                                <th
                                                    scope="col"
                                                    class="text-center align-middle text-wrap"
                                                >
                                                    ໝາຍເຫດ
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in landFilterData"
                                                :key="index"
                                            >
                                                <td>{{ item.land_code }}</td>
                                                <td>
                                                    {{ item.land_category }}
                                                </td>
                                                <td>{{ item.land_type }}</td>
                                                <td>{{ item.location }}</td>
                                                <td>{{ item.docs }}</td>
                                                <td>{{ item.docs_area }}</td>
                                                <td>{{ item.actual_area }}</td>
                                                <td>ຕີນເສົາ</td>
                                                <td>ເງີນ</td>
                                                <td>{{ item.unit_price }}</td>
                                                <td>{{ item.amount }}</td>
                                                <td>{{ item.remarks }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Affected Modal  -->
        <div
            class="modal fade"
            id="affected_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div
                        class="modal-header p-3"
                        style="padding-left: 20px !important"
                    >
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມຂໍ້ມູນຜູ້ຖືກກະທົບ
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນຜູ້ຖືກກະທົບ
                            {{ affectedForm.affected_name1 }}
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
                            class="nav nav-tabs nav-tabs-custom nav-danger p-2 pb-0 bg-light"
                            role="tablist"
                        >
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="affected-modal-tab1"
                                    data-bs-toggle="tab"
                                    href="#affectedModalTab1"
                                    role="tab"
                                    aria-selected="true"
                                    >ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ</a
                                >
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="affected-modal-tab2"
                                    data-bs-toggle="tab"
                                    href="#affectedModalTab2"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    :class="affectedFormValidate"
                                    >ຟາຍແນບ ຫຼື ຮູບພາບ</a
                                >
                            </li>
                        </ul>
                    </div>
                    <div class="modal-body">
                        <div class="tab-content">
                            <div
                                class="tab-pane active show"
                                id="affectedModalTab1"
                                role="tabpanel"
                            >
                                <div class="row g-3">
                                    <div class="col-lg-4">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                ຊື່ ແລະ ນາມສະກຸນ
                                                (ຜູ້ທີ່ຖືກກະທົບ) 1
                                                <span class="text-danger"
                                                    >*</span
                                                >
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="ປ້ອນຊື່ ແລະ ນາມສະກຸນ"
                                                v-model.trim="
                                                    affectedForm.affected_name1
                                                "
                                            />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"
                                                >ຊື່ ແລະ ນາມສະກຸນ
                                                (ຜູ້ທີ່ຖືກກະທົບ) 2</label
                                            >
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="ປ້ອນຊື່ ແລະ ນາມສະກຸນ"
                                                v-model.trim="
                                                    affectedForm.affected_name2
                                                "
                                            />
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="row g-3">
                                            <div
                                                class="col-lg-6 mb-3 mt-0 mt-lg-3"
                                            >
                                                <label class="form-label">
                                                    ຊື່ ແລະ ນາມສະກຸນ
                                                    (ຜູ້ໃຫ້ສຳພາດ) 1
                                                    <span class="text-danger"
                                                        >*</span
                                                    >
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນຊື່ ແລະ ນາມສະກຸນ"
                                                    v-model.trim="
                                                        affectedForm.interviewee1
                                                    "
                                                />
                                            </div>
                                            <div
                                                class="col-lg-6 mb-3 mt-0 mt-lg-3"
                                            >
                                                <label class="form-label">
                                                    ສາຍຜູກພັນໃນຄອບຄົວ 1
                                                    <span class="text-danger"
                                                        >*</span
                                                    >
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນສາຍຜູກພັນໃນຄອບຄົວ"
                                                    v-model.trim="
                                                        affectedForm.relationship1
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label"
                                                    >ຊື່ ແລະ ນາມສະກຸນ
                                                    (ຜູ້ໃຫ້ສຳພາດ) 2</label
                                                >
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນຊື່ ແລະ ນາມສະກຸນ"
                                                    v-model.trim="
                                                        affectedForm.interviewee2
                                                    "
                                                />
                                            </div>
                                            <div
                                                class="col-lg-6 mb-3 mt-0 mt-lg-3"
                                            >
                                                <label class="form-label"
                                                    >ສາຍຜູກພັນໃນຄອບຄົວ 2</label
                                                >
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນສາຍຜູກພັນໃນຄອບຄົວ"
                                                    v-model.trim="
                                                        affectedForm.relationship2
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ລະຫັດຂໍ້ມູນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control text-uppercase"
                                            placeholder="ປ້ອນລະຫັດຂໍ້ມູນ"
                                            v-model="affectedForm.data_id"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ສຳມະໂນຄົວເລກທີ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນສຳມະໂນຄົວເລກທີ"
                                            v-model.trim="
                                                affectedForm.census_no
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label"
                                            >ເຮືອນເລກທີ</label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນເຮືອນເລກທີ"
                                            v-model.trim="affectedForm.house_no"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">ໜ່ວຍ</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນໜ່ວຍ"
                                            v-model.trim="
                                                affectedForm.house_unit
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ແຂວງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optProvince"
                                            placeholder="ເລືອກແຂວງ"
                                            v-model="affectedForm.province"
                                            @select="
                                                affectedForm.district = null;
                                                affectedForm.village = null;
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ເມືອງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optDistrict"
                                            placeholder="ເລືອກເມືອງ"
                                            v-model="affectedForm.district"
                                            @select="
                                                affectedForm.village = null
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ບ້ານ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optVillage"
                                            placeholder="ເລືອກບ້ານ"
                                            v-model="affectedForm.village"
                                        />
                                    </div>
                                    <div class="col-lg-4 col-6">
                                        <label class="form-label"
                                            >ເບີໂທລະສັບ</label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນເບີໂທລະສັບ"
                                            v-model.trim="affectedForm.phone_no"
                                        />
                                    </div>
                                    <div class="col-lg-4 col-6">
                                        <label class="form-label">
                                            ຜູ້ສຳພາດ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            mode="tags"
                                            :searchable="true"
                                            :searchStart="true"
                                            :close-on-select="false"
                                            :options="optInterviewer"
                                            placeholder="ເລືອກຜູ້ສຳພາດ"
                                            v-model="affectedForm.interviewer"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">
                                            ວັນທີ່ສຳພາດ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="date-time"
                                            class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                            placeholder="ເລືອກວັນທີ່ສຳພາດ"
                                            v-model="
                                                affectedForm.interview_date
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-8">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            style="height: 72px"
                                            rows="3"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model="affectedForm.remarks"
                                        ></textarea>
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label"
                                            >ຮູບຜູ້ຖືກຜົນກະທົບ</label
                                        >
                                        <div class>
                                            <img
                                                :src="displayPhoto"
                                                alt=""
                                                class="rounded avatar-md aterial-shadow cursor-pointer"
                                                style="
                                                    border: 1px solid
                                                        var(
                                                            --vz-input-border-custom
                                                        );
                                                "
                                                @click="newPhoto"
                                                title="ເລືອກຮູບ"
                                            />
                                            <input
                                                type="file"
                                                class="d-none"
                                                ref="photoFile"
                                                accept="image/*"
                                                @change="selectedPhoto"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Attachments Tab -->
                            <div
                                class="tab-pane"
                                id="affectedModalTab2"
                                role="tabpanel"
                            >
                                <div
                                    v-if="authAffected.new == '1'"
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
                                            ອັບໂຫຼດ
                                        </button>
                                        <input
                                            class="d-none"
                                            ref="fileInput"
                                            type="file"
                                            multiple
                                            @change="addNewFile()"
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
                                                    #
                                                </th>
                                                <th>ຊື່ຟາຍ</th>
                                                <th>ປະເພດຟາຍ</th>
                                                <th>ຂະໜາດຟາຍ</th>
                                                <th>ຈັດການ</th>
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
                                                                viewAffectedFile(
                                                                    item.file_path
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
                                                                downloadAffectedFile(
                                                                    item.file_path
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
                                                                authAffected.del ==
                                                                    '1'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                deleteAffectedFile(
                                                                    item.id,
                                                                    item.file_path,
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
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-primary"
                                :class="affectedFormValidate"
                                @click="addAffected"
                            >
                                ບັກທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="affectedFormValidate"
                                @click="updateAffected"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Land use modal -->
        <div
            class="modal fade"
            id="land_modal"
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
                            ເພີ່ມຂໍ້ມູນດິນຖືກກະທົບ
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນຜູ້ຖືກກະທົບ
                            {{ affectedForm.affected_name1 }}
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
                            class="nav nav-tabs nav-tabs-custom nav-danger p-2 pb-0 bg-light"
                            role="tablist"
                        >
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="land-modal-tab1"
                                    data-bs-toggle="tab"
                                    href="#landModalTab1"
                                    role="tab"
                                    aria-selected="true"
                                    >ລາຍລະອຽດທີ່ດິນ</a
                                >
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="land-modal-tab2"
                                    data-bs-toggle="tab"
                                    href="#landModalTab2"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    :class="landFormValidate"
                                    >ຟາຍແນບ ຫຼື ຮູບພາບ</a
                                >
                            </li>
                        </ul>
                    </div>
                    <div class="modal-body">
                        <div class="tab-content">
                            <div
                                class="tab-pane active show"
                                id="landModalTab1"
                                role="tabpanel"
                            >
                                <div class="row g-3">
                                    <div class="col-lg-4 col-6">
                                        <label class="form-label">
                                            ລະຫັດທີ່ດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control text-uppercase"
                                            placeholder="ປ້ອນລະຫັດທີ່ດິນ"
                                            v-model="landForm.land_code"
                                        />
                                    </div>
                                    <div class="col-lg-4 col-6">
                                        <label class="form-label">
                                            ໝວດທີ່ດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandCategory"
                                            placeholder="ເລືອກໝວດທີ່ດິນ"
                                            v-model="landForm.land_category"
                                            @select="landForm.land_type = null"
                                        />
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">
                                            ປະເພດດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandType"
                                            placeholder="ເລືອກປະເພດດິນ"
                                            v-model="landForm.land_type"
                                        />
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <label class="form-label">
                                            ທີ່ຕັ້ງຂອງດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandLocation"
                                            placeholder="ເລືອກທີ່ຕັ້ງຂອງດິນ"
                                            v-model="landForm.location"
                                        />
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <label class="form-label">
                                            ປະເພດເອກະສານ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandDocs"
                                            placeholder="ເລືອກເອກະສານນຳໃຊ້ດິນ"
                                            v-model="landForm.docs"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-md-4">
                                        <label class="form-label"
                                            >ເນື້ອທີ່ດິນໃນເອກະສານ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ປ້ອນເນື້ອທີ່ດິນ"
                                            v-model="landForm.docs_area"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            ເນື້ອທີ່ດິນຕົວຈິງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ປ້ອນເນື້ອທີ່ດິນຕົວຈິງ"
                                            v-model="landForm.actual_area"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label"
                                            >ຄວາມຕ່າງ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ຄວາມຕ່າງ"
                                            v-model="landForm.diff_area"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            ລາຄາຕໍ່ຫົວໜ່ວຍ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ລາຄາຕໍ່ຫົວໜ່ວຍ"
                                            v-model="landForm.unit_price"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label"
                                            >ລວມມູນຄ່າ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ລວມມູນຄ່າ"
                                            v-model="landForm.amount"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-9">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            rows="1"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model="landForm.remarks"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Attachments Tab -->
                            <div
                                class="tab-pane"
                                id="landModalTab2"
                                role="tabpanel"
                            >
                                <div
                                    v-if="authNew == '1'"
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
                                            ອັບໂຫຼດ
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
                                                    #
                                                </th>
                                                <th>ຊື່ຟາຍ</th>
                                                <th>ປະເພດຟາຍ</th>
                                                <th>ຂະໜາດຟາຍ</th>
                                                <th>ຈັດການ</th>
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
                                                                viewLandFile(
                                                                    item.file_path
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
                                                                downloadLandFile(
                                                                    item.file_path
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
                                                                authDelete ==
                                                                    '1'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                deleteLandFile(
                                                                    item.id,
                                                                    item.file_path,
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
                                :class="landFormValidate"
                                @click="addLand"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="landFormValidate"
                                @click="updateLand"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Building modal -->
        <div
            class="modal fade"
            id="building_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div
                        id="building-header"
                        class="modal-header p-3"
                        style="padding-left: 20px !important"
                    >
                        <h5 id="building-title" class="modal-title">title</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-content border-0">
                        <ul
                            id="building-tab"
                            class="nav nav-tabs nav-tabs-custom nav-danger p-2 pb-0 bg-light"
                            role="tablist"
                        >
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link active"
                                    id="building-tab1"
                                    data-bs-toggle="tab"
                                    href="#building-content1"
                                    role="tab"
                                    aria-selected="true"
                                    >ສິ່ງປຸກສ້າງ</a
                                >
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link"
                                    id="building-tab2"
                                    data-bs-toggle="tab"
                                    href="#building-content2"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    :class="buildingTab1Validate"
                                    >ລາຍລະອຽດສິ່ງປຸກສ້າງ</a
                                >
                            </li>
                        </ul>
                    </div>
                    <div class="modal-body">
                        <div class="tab-content">
                            <div
                                class="tab-pane active show"
                                id="building-content1"
                                role="tabpanel"
                            >
                                <div class="row g-3">
                                    <div class="col-lg-4 col-6">
                                        <label class="form-label">
                                            ປະເພດສິ່ງປຸກສ້າງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optBuildingType"
                                            placeholder="ເລືອກສິ່ງປຸກສ້າງ"
                                            v-model="buildingForm.building_type"
                                            @select="onBuildingTypeSelected"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-6">
                                        <label class="form-label"
                                            >ປຸກສ້າງໃນປີ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            placeholder="ປີ"
                                            v-model.number="
                                                buildingForm.built_year
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-6">
                                        <label class="form-label"
                                            >ຄວາມກ້ວາງ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            placeholder="ຄວາມກ້ວາງ"
                                            v-model.number="buildingForm.width"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-6">
                                        <label class="form-label"
                                            >ຄວາມຍາວ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            placeholder="ຍາວ"
                                            v-model.number="buildingForm.length"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-md-3 col-6">
                                        <label class="form-label"
                                            >ຄວາມສູງ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            placeholder="ສູງ"
                                            v-model.number="buildingForm.height"
                                        />
                                    </div>

                                    <div class="col-lg-2 col-md-6">
                                        <label class="form-label">
                                            ຈຳນວນຊັ້ນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div
                                            v-if="
                                                buildingForm.building_type ==
                                                'ເຮືອນ'
                                            "
                                        >
                                            <multiselect
                                                :searchable="false"
                                                :searchStart="true"
                                                :options="optNoOfFloor"
                                                placeholder="ຈັກຊັ້ນ"
                                                v-model="buildingForm.floors"
                                            />
                                        </div>
                                        <div
                                            v-if="
                                                buildingForm.building_type !==
                                                'ເຮືອນ'
                                            "
                                        >
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="ຈັກຊັ້ນ"
                                                v-model="buildingForm.floors"
                                                readonly
                                            />
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ວັດສະດຸຫຼັກ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            mode="tags"
                                            :searchable="true"
                                            :searchStart="true"
                                            :close-on-select="false"
                                            :options="optMainMaterial"
                                            placeholder="ເລືອກວັດສະດຸຫຼັກ"
                                            v-model="buildingForm.materials"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label">
                                            ສະພາບ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optConditionOfBuilding"
                                            placeholder="ເລືອກສະພາບ"
                                            v-model="buildingForm.condition"
                                        />
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <label class="form-label"
                                            >ລວມມູນຄ່າ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            placeholder="ລວມມູນຄ່າ"
                                            v-model="buildingForm.amount"
                                        />
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            rows="2"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model="buildingForm.remarks"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Building Detial Tab -->
                            <div
                                class="tab-pane"
                                id="building-content2"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-lg-3 col-md-4">
                                            <label class="form-label">
                                                ລຳດັບຊັ້ນ
                                                <span class="text-danger"
                                                    >*</span
                                                >
                                            </label>
                                            <div
                                                v-if="
                                                    buildingForm.building_type ==
                                                    'ເຮືອນ'
                                                "
                                            >
                                                <multiselect
                                                    :searchable="false"
                                                    :searchStart="true"
                                                    :options="optFloor"
                                                    placeholder="ເລືອກຊັ້ນ"
                                                    v-model="
                                                        buildingDetailForm.floor_name
                                                    "
                                                />
                                            </div>
                                            <div
                                                v-if="
                                                    buildingForm.building_type !==
                                                    'ເຮືອນ'
                                                "
                                            >
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ລຳດັບຊັ້ນ"
                                                    v-model="
                                                        buildingDetailForm.floor_name
                                                    "
                                                    readonly
                                                />
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-8">
                                            <label class="form-label">
                                                ລາຍການ
                                                <span class="text-danger"
                                                    >*</span
                                                >
                                            </label>
                                            <multiselect
                                                :searchable="true"
                                                :searchStart="false"
                                                :options="optBuildingItem"
                                                placeholder="ເລືອກລາຍການ"
                                                v-model="
                                                    buildingDetailForm.item
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-5">
                                            <label class="form-label">
                                                ລາຍລະອຽດຂອງສິ່ງປຸກສ້າງ
                                                <span class="text-danger"
                                                    >*</span
                                                ></label
                                            >
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="ປ້ອນຂໍ້ມູນລາຍລະອຽດ"
                                                v-model="
                                                    buildingDetailForm.detail
                                                "
                                                @keyup.enter="addBuildingToTemp"
                                            />
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <label class="form-label"
                                                >ຫົວໜ່ວຍ</label
                                            >
                                            <multiselect
                                                :searchable="true"
                                                :searchStart="false"
                                                :options="optUnit"
                                                placeholder="ເລືອກ"
                                                v-model="
                                                    buildingDetailForm.unit
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6">
                                            <label class="form-label"
                                                >ລາຄາຕໍ່ຫົວໜ່ວຍ</label
                                            >
                                            <cleave
                                                :options="decimal"
                                                class="form-control"
                                                placeholder="ປ້ອນລາຄາຕໍ່ຫົວໜ່ວຍ"
                                                v-model="
                                                    buildingDetailForm.unit_price
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-2 col-md-4">
                                            <label class="form-label"
                                                >ມູນຄ່າ</label
                                            >
                                            <cleave
                                                :options="decimal"
                                                class="form-control"
                                                placeholder="ປ້ອນມູນຄ່າ"
                                                v-model="
                                                    buildingDetailForm.amount
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-5 col-12">
                                            <label class="form-label"
                                                >Remarks</label
                                            >
                                            <div
                                                v-if="
                                                    action ==
                                                    'edit-building-detail'
                                                "
                                            >
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນໝາຍເຫດ"
                                                    v-model.trim="
                                                        buildingDetailForm.remarks
                                                    "
                                                />
                                            </div>
                                            <div v-else class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    placeholder="ປ້ອນໝາຍເຫດ"
                                                    v-model.trim="
                                                        buildingDetailForm.remarks
                                                    "
                                                    @keyup.enter="
                                                        addBuildingToTemp
                                                    "
                                                />
                                                <button
                                                    type="button"
                                                    class="btn btn-success"
                                                    title="ເພີ່ມເຂົ້າລາຍການ"
                                                    :class="
                                                        buildingToTempValidate
                                                    "
                                                    @click="addBuildingToTemp"
                                                >
                                                    ເພີ່ມ
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Temp table -->
                                    <div
                                        v-if="buildingTemp.length > 0"
                                        class="card-body pt-3"
                                    >
                                        <div class="table-responsive">
                                            <table
                                                class="table align-middle border table-nowrap mb-0 table-sm"
                                            >
                                                <thead
                                                    class="table-light text-muted"
                                                >
                                                    <tr>
                                                        <th style="width: 30px">
                                                            #
                                                        </th>
                                                        <th>ຊັ້ນ</th>
                                                        <th>ລາຍການ</th>
                                                        <th>
                                                            ລາຍລະອຽດຂອງສິ່ງປຸກສ້າງ
                                                        </th>
                                                        <th>ຫົວໜ່ວຍ</th>
                                                        <th>ລາຄາ</th>
                                                        <th>ມູນຄ່າ</th>
                                                        <th>ໝາຍເຫດ</th>
                                                        <th>ຈັດການ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr
                                                        v-for="(
                                                            item, index
                                                        ) in buildingTemp"
                                                        :key="index"
                                                    >
                                                        <td>{{ index + 1 }}</td>
                                                        <td>
                                                            {{
                                                                item.floor_name
                                                            }}
                                                        </td>
                                                        <td>{{ item.item }}</td>
                                                        <td>
                                                            {{ item.detail }}
                                                        </td>
                                                        <td>{{ item.unit }}</td>
                                                        <td>
                                                            {{
                                                                store.numInt(
                                                                    item.unit_price
                                                                )
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                store.numInt(
                                                                    item.amount
                                                                )
                                                            }}
                                                        </td>
                                                        <td>
                                                            {{ item.remarks }}
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                                    @click="
                                                                        removeItemFromTemp(
                                                                            index,
                                                                            'buildingTemp'
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-line text-danger fs-16"
                                                                    ></i>
                                                                </button>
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
                                id="save-building"
                                type="button"
                                class="btn btn-primary"
                                :class="buildingFormValidate"
                                @click="saveBuilding"
                            >
                                context
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tree modal -->
        <div
            class="modal fade"
            id="tree_modal"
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
                            ເພີ່ມຂໍ້ມູນຕົ້ນໄມ້
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນຕົ້ນໄມ້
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
                                <div class="col-lg-4">
                                    <label class="form-label">
                                        ປະເພດຕົ້ນໄມ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="true"
                                        :options="optTreeCategory"
                                        placeholder="ເລືອກປະເພດຕົ້ນໄມ້"
                                        v-model="treeForm.tree_category"
                                        @select="treeForm.tree_item = null"
                                    />
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label">
                                        ລາຍການຕົ້ນໄມ້
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optTreeType"
                                        placeholder="ເລືອກລາຍການຕົ້ນໄມ້"
                                        v-model="treeForm.tree_item"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ຈຳນວນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        class="form-control"
                                        :options="integer"
                                        placeholder="ປ້ອນຈຳນວນ"
                                        v-model.number="treeForm.qty"
                                        @keyup.enter="addTreeToTemp"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ຫົວໜ່ວຍ"
                                        v-model="treeForm.unit"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        placeholder="ລາຄາຕໍ່ຫົວໜ່ວຍ"
                                        v-model="treeForm.unit_price"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">ລວມມູນຄ່າ</label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        placeholder="ລວມມູນຄ່າ"
                                        v-model="treeForm.amount"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-8 col-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <div v-if="action == 'update'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model="treeForm.remarks"
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model="treeForm.remarks"
                                            @keyup.enter="addTreeToTemp"
                                        />
                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            title="Add item to temp"
                                            :class="treeToTempValidate"
                                            @click="addTreeToTemp"
                                        >
                                            ເພີ່ມ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3" v-if="treeTemp.length > 0">
                            <div class="table-responsive">
                                <table
                                    class="table align-middle border table-nowrap mb-0 table-sm"
                                >
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th style="width: 30px">#</th>
                                            <th>ປະເພດຕົ້ນໄມ້</th>
                                            <th>ລາຍການຕົ້ນໄມ້</th>
                                            <th>ຈຳນວນ</th>
                                            <th>ຫົວໜ່ວຍ</th>
                                            <th>ລາຄາ</th>
                                            <th>ມູນຄ່າ</th>
                                            <th>ໝາຍເຫດ</th>
                                            <th>ຈັດການ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, index) in treeTemp"
                                            :key="index"
                                        >
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ item.tree_category }}</td>
                                            <td>{{ item.tree_item }}</td>
                                            <td>
                                                {{ store.numInt(item.qty) }}
                                            </td>
                                            <td>{{ item.unit }}</td>
                                            <td>
                                                {{
                                                    store.numInt(
                                                        item.unit_price
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                {{ store.numInt(item.amount) }}
                                            </td>
                                            <td>{{ item.remarks }}</td>
                                            <td>
                                                <div>
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                        @click="
                                                            removeItemFromTemp(
                                                                index,
                                                                'treeTemp'
                                                            )
                                                        "
                                                    >
                                                        <i
                                                            class="ri-delete-bin-line text-danger fs-16"
                                                        ></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
                                class="btn btn-primary"
                                :class="treeFormValidate"
                                @click="addTree"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="treeToTempValidate"
                                @click="updateTree"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plant modal -->
        <div
            class="modal fade"
            id="plant_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມຂໍ້ມູນພືດຕ່າງໆ
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນພືດຕ່າງໆ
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
                            id="plantModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-lg-4 col-md-12">
                                    <label class="form-label">
                                        ປະເພດພືດຕ່າງໆ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="true"
                                        :options="optPlantCategory"
                                        placeholder="ເລືອກປະເພດພືດຕ່າງໆ"
                                        v-model="plantForm.plant_category"
                                        @select="plantForm.plant_item = null"
                                    />
                                </div>
                                <div class="col-lg-4 col-md-12">
                                    <label class="form-label">
                                        ລາຍການພືດຕ່າງໆ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optPlantType"
                                        placeholder="ເລືອກລາຍການພືດຕ່າງໆ"
                                        v-model="plantForm.plant_item"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ຈຳນວນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        placeholder="ປ້ອນຈຳນວນ"
                                        v-model.number="plantForm.qty"
                                        @keyup.enter="addPlantToTemp"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ຫົວໜ່ວຍ"
                                        v-model="plantForm.unit"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ຫົວໜ່ວຍ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        placeholder="ລາຄາຕໍ່ຫົວໜ່ວຍ"
                                        v-model="plantForm.unit_price"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">ລວມມູນຄ່າ</label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        placeholder="ລວມມູນຄ່າ"
                                        v-model="plantForm.amount"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-8 col-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <div v-if="action == 'update'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model.trim="plantForm.remarks"
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="ປ້ອນໝາຍເຫດ"
                                            v-model.trim="plantForm.remarks"
                                            @keyup.enter="addPlantToTemp"
                                        />
                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            title="Add item to temp"
                                            :class="plantToTempValidate"
                                            @click="addPlantToTemp"
                                        >
                                            ເພີ່ມ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3" v-if="plantTemp.length > 0">
                            <div class="table-responsive">
                                <table
                                    class="table align-middle border table-nowrap mb-0 table-sm"
                                >
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th style="width: 30px">#</th>
                                            <th>ປະເພດພືດຕ່າງໆ</th>
                                            <th>ລາຍການພືດຕ່າງໆ</th>
                                            <th>ຈຳນວນ</th>
                                            <th>ຫົວໜ່ວຍ</th>
                                            <th>ລາຄາ</th>
                                            <th>ມູນຄ່າ</th>
                                            <th>ໝາຍເຫດ</th>
                                            <th>ຈັດການ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, index) in plantTemp"
                                            :key="index"
                                        >
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ item.plant_category }}</td>
                                            <td>{{ item.plant_item }}</td>
                                            <td>
                                                {{ store.numInt(item.qty) }}
                                            </td>
                                            <td>{{ item.unit }}</td>
                                            <td>
                                                {{
                                                    store.numInt(
                                                        item.unit_price
                                                    )
                                                }}
                                            </td>
                                            <td>
                                                {{ store.numInt(item.amount) }}
                                            </td>
                                            <td>{{ item.remarks }}</td>

                                            <td>
                                                <div>
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                        @click="
                                                            removeItemFromTemp(
                                                                index,
                                                                'plantTemp'
                                                            )
                                                        "
                                                    >
                                                        <i
                                                            class="ri-delete-bin-line text-danger fs-16"
                                                        ></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
                                class="btn btn-primary"
                                :class="plantFormValidate"
                                @click="addPlant"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="plantToTempValidate"
                                @click="updatePlant"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rice Field Product modal -->
        <div
            class="modal fade"
            id="rice_field_product_modal"
            data-bs-backdrop="static"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 v-if="action == 'add'" class="modal-title">
                            ເພີ່ມຂໍ້ມູນຜົນຜະລິດເຂົ້າ
                        </h5>
                        <h5 v-if="action == 'update'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນຜົນຜະລິດເຂົ້າ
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
                            id="plantModalTab"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-md-8 col-6">
                                    <label class="form-label">
                                        ປະເພດຜົນຜະລິດເຂົ້າ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optRiceFieldProduct"
                                        placeholder="ເລືອກປະເພດ"
                                        v-model.trim="
                                            riceFieldProductForm.rice_field
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ໄລຍະຟື້ນຟູ (ປີ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        placeholder="ໄລຍະຟື້ນຟູ"
                                        v-model.number="
                                            riceFieldProductForm.recovery_period_y
                                        "
                                        readonly
                                    />
                                </div>
                                <div class="col-md-8 col-6">
                                    <label class="form-label">
                                        ຜົນຜະລິດເຂົ້າ (ໂຕນ/ເຮັກຕາ/ປີ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        placeholder="ຜົນຜະລິດເຂົ້າ"
                                        v-model.number="
                                            riceFieldProductForm.product_t_ha_y
                                        "
                                        readonly
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລາຄາຕໍ່ໂຕນ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        placeholder="ລາຄາຕໍ່ໂຕນ"
                                        v-model.number="
                                            riceFieldProductForm.unit_price_t
                                        "
                                        readonly
                                    />
                                </div>

                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ເນື້ອທີ່ຕົວຈິງ(ຕາແມັດ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        placeholder="ປ້ອນເນື້ອທີ່"
                                        v-model.number="
                                            riceFieldProductForm.actual_area_m2
                                        "
                                    />
                                </div>
                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ເນື້ອທີ່ຕົວຈິງ(ເຮັກຕາ)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ປ້ອນເນື້ອທີ່"
                                        v-model.number="
                                            riceFieldProductForm.actual_area_ha
                                        "
                                    />
                                </div>

                                <div class="col-md-4 col-6">
                                    <label class="form-label">
                                        ລວມມູນຄ່າ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        placeholder="ລວມມູນຄ່າ"
                                        v-model.number="
                                            riceFieldProductForm.amount
                                        "
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <textarea
                                        class="form-control"
                                        rows="2"
                                        placeholder="ປ້ອນໝາຍເຫດ"
                                        v-model.trim="
                                            riceFieldProductForm.remarks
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
                                class="btn btn-primary"
                                :class="riceFieldProductFormValidate"
                                @click="addRiceFieldProduct"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'update'"
                                type="button"
                                class="btn btn-primary"
                                :class="riceFieldProductFormValidate"
                                @click="updateRiceFieldProduct"
                            >
                                ອັບເດດຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attachment View Modal -->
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
                        <h5 class="modal-title">ຟາຍແນບ ຫຼື ຮູບພາບ</h5>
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
                                        <th class="ps-3" style="width: 50px">
                                            ລຳດັບ
                                        </th>
                                        <th>ຊື່ຟາຍ</th>
                                        <th>ປະເພດຟາຍ</th>
                                        <th>ຂະໜາດຟາຍ</th>
                                        <th>ຈັດການ</th>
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
                                                        viewFile(item.file_path)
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
                                                        downloadFile(
                                                            item.file_path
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
import { useToastr } from "../toastr.js";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
import { useGlobalParamStore } from "../stores/globalParam";
import { format } from "numerable";
import _ from "lodash";

import Starter from "../components/starter.vue";

const toastr = useToastr();
const INT_FORMAT = "0,0";
const DEC_FORMAT = "0,0.000";

export default {
    name: "affected_list",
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
                    label: "ຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ",
                    to: "/cemetery_sacred",
                    auth: "0",
                },
                {
                    label: "ຈັດການຂໍ້ມູນລະບົບ",
                    to: "/setting",
                    auth: "0",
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
                project: "ໂຄງການ",
                data_id: "ລະຫັດຂໍ້ມູນ",
                affected_name1: "ຊື່ຜູ້ຖືກຜົນກະທົບ1",
                affected_name2: "ຊື່ຜູ້ຖືກຜົນກະທົບ2",
                interviewee1: "ຊື່ຜູ້ໃຫ້ສຳພາດ1",
                relationship1: "ສາຍຜູກພັນໃນຄອບຄົວ1",
                interviewee2: "ຊື່ຜູ້ໃຫ້ສຳພາດ2",
                relationship2: "ສາຍຜູກພັນໃນຄອບຄົວ2",
                census_no: "ສຳມະໂນຄົວເລກທີ",
                house_no: "ເຮືອນເລກທີ",
                house_unit: "ໜ່ວຍ",
                province: "ແຂວງ",
                district: "ເມືອງ",
                village: "ບ້ານ",
                phone_no: "ເບີໂທລະສັບ",
                remarks: "ໝາຍເຫດ",
                interviewer: "ຜູ້ສຳພາດ",
                interview_date: "ວັນທີ່ສຳພາດ",
                photo_path: "ທີ່ຢູ່ຮູບ",
                affected_id: "ລະຫັດຜູ້ຖືກຜົນກະທົບ",
                land_id: "ລະຫັດດິນ",
                land_code: "ລະຫັດທີ່ດິນ",
                land_category: "ໝວດທີ່ດິນ",
                land_type: "ປະເພດທີ່ດິນ",
                tree_category: "ປະເພດຕົ້ນໄມ້",
                plant_category: "ປະເພດພືດຕ່າງໆ",
                tree_item: "ລາຍການຕົ້ນໄມ້",
                plant_item: "ລາຍການພືດຕ່າງໆ",
                location: "ເຂດທີ່ຕັ້ງຂອງດິນ",
                docs: "ເອກະສານສິດນຳໃຊ້",
                docs_area: "ເນື້ອທີ່ໃນເອກະສານ",
                actual_area: "ເນື້ອທີ່ຕົວຈິງ",
                diff_area: "ເນື້ອທີ່ແຕກຕ່າງ",
                unit_price: "ລາຄາຕໍ່ຫົວໜ່ວຍ",
                amount: "ມູນຄ່າ",
                building_type: "ປະເພດສິ່ງປຸກສ້າງ",
                built_year: "ປີທີ່ສ້າງ",
                width: "ລວງກ້ວາງ",
                length: "ລວງຍາວ",
                height: "ຄວາມສູງ",
                floors: "ຈຳນວນຊັ້ນ",
                materials: "ວັດສະດຸຫຼັກ",
                condition: "ສະພາບ",
                item: "ລາຍການ",
                qty: "ຈຳນວນ",
                unit: "ຫົວໜ່ວຍ",
                rice_field: "ປະເພດຜົນຜະລິດເຂົ້າ",
                actual_area_ha: "ເນື້ອທີ່ຕົວຈິງ (ເຮັກຕາ)",
                actual_area_m2: "ເນື້ອທີ່ຕົວຈິງ (ຕາແມັດ)",
                product_t_ha_y: "ຜົນຜະລິດເຂົ້າ (ໂຕນ/ເຮັກຕາ/ປີ)",
                recovery_period_y: "ໄລຍະຟື້ນຟູ (ປີ)",
                unit_price_t: "ລາຄາເຂົ້າ (ກີບ/ປີ)",
                created_at: "ສ້າງວັນທີ",
                created_by: "ສ້າງໂດຍ",
                updated_at: "ແກ້ໄຂວັນທີ",
                updated_by: "ແກ້ໄຂໂດຍ",
            },
            affectedForm: {
                affected_id: "",
                data_id: "",
                project: "",
                affected_name1: "",
                affected_name2: "",
                interviewee1: "",
                relationship1: "",
                interviewee2: "",
                relationship2: "",
                census_no: "",
                house_no: "",
                house_unit: "",
                province: "",
                district: "",
                village: "",
                phone_no: "",
                photo_path: "",
                remarks: "",
                interviewer: null,
                interview_date: "",
            },
            landForm: {
                land_id: "",
                affected_id: "",
                land_code: "",
                land_category: "",
                land_type: "",
                location: "",
                docs: "",
                docs_area: "",
                actual_area: "",
                diff_area: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },
            buildingForm: {
                building_id: "",
                affected_id: "",
                building_type: "",
                built_year: "",
                width: "",
                length: "",
                height: "",
                floors: "",
                materials: null,
                condition: "",
                amount: "",
                remarks: "",
            },
            buildingDetailForm: {
                id: "",
                building_id: "",
                floor_name: "",
                item: "",
                detail: "",
                unit: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },
            plantForm: {
                id: "",
                affected_id: "",
                plant_category: "",
                plant_item: "",
                qty: "",
                unit: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },
            treeForm: {
                id: "",
                affected_id: "",
                tree_category: "",
                tree_item: "",
                qty: "",
                unit: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },
            riceFieldProductForm: {
                id: "",
                affected_id: "",
                rice_field: null,
                actual_area_ha: "",
                actual_area_m2: "",
                product_t_ha_y: "",
                unit_price_t: "",
                recovery_period_y: "",
                amount: "",
                remarks: "",
            },

            codeData: [],
            provinceData: [],
            districtData: [],
            villageData: [],
            landUnitPriceData: [],
            agriculturalTreeUnitPriceData: [],
            industryTreeUnitPriceData: [],
            plantUnitPriceData: [],
            unitPriceData: [],
            riceProductUnitPriceData: [],

            affectedData: [],
            affectedFileData: [],
            landData: [],
            landFileData: [],
            buildingData: [],
            buildingDetailData: [],
            treeData: [],
            plantData: [],
            riceFieldProductData: [],

            buildingTemp: [],
            treeTemp: [],
            plantTemp: [],

            summaryData: [],
            tempFile: [],
            filterData: [],

            view: "name-list",
            activeTab: "ສະຫຼຸບລວມ",
            action: "add",
            interviewer: "",

            search: "",
            displayPhoto:
                window.location.origin + "/assets/images/users/avatar-1.jpg",
            isLoading: false,

            authAffected: {},
            authLand: {},
            authBuilding: {},
            authTree: {},
            authPlant: {},
            authProduct: {},

            authNew: false,
            authEdit: false,
            authDelete: false,
        };
    },

    mounted() {},

    watch: {
        landUnitPrice(newVal) {
            this.landForm.unit_price = newVal;
        },

        landDiffAreaCalc(newVal) {
            this.landForm.diff_area = newVal;
        },

        landAmountCalc(newVal) {
            this.landForm.amount = newVal;
        },

        treeUnitPrice(newVal) {
            this.treeForm.unit_price = newVal;
        },

        treeUnit(newVal) {
            this.treeForm.unit = newVal;
        },

        treeAmountCalc(newVal) {
            this.treeForm.amount = newVal;
        },

        plantUnitPrice(newVal) {
            this.plantForm.unit_price = newVal;
        },

        plantUnit(newVal) {
            this.plantForm.unit = newVal;
        },

        plantAmountCalc(newVal) {
            this.plantForm.amount = newVal;
        },

        optRiceFieldCalc(newVal) {
            this.riceFieldProductForm.amount = newVal;
        },

        "riceFieldProductForm.rice_field"(newVal) {
            const data =
                this.riceProductUnitPriceData.find(
                    (e) =>
                        e.province === this.affectedForm.province &&
                        e.district === this.affectedForm.district &&
                        e.rice_field === newVal &&
                        e.active === "1"
                ) || {};

            this.riceFieldProductForm.unit_price_t = data.unit_price_t || "";
            this.riceFieldProductForm.product_t_ha_y =
                data.product_t_ha_y || "";
            this.riceFieldProductForm.recovery_period_y =
                data.recovery_period_y || "";
        },

        "riceFieldProductForm.actual_area_ha"(newVal) {
            this.riceFieldProductForm.actual_area_m2 = newVal * 10000 || "";
        },

        "riceFieldProductForm.actual_area_m2"(newVal) {
            this.riceFieldProductForm.actual_area_ha = newVal / 10000 || "";
        },
    },

    computed: {
        affectedList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.affectedData;
            const searchFields = [
                "affected_name1",
                "affected_name2",
                "data_id",
                "province",
                "district",
                "village",
                "census_no",
            ];

            return this.affectedData.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().includes(searchTerm)
                )
            );
        },

        optProvince() {
            return this.provinceData
                .filter((e) => e.active == "1")
                .map((e) => e.province);
        },

        optDistrict() {
            return this.districtData
                .filter(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.active == "1"
                )
                .map((e) => e.district);
        },

        optVillage() {
            return this.villageData
                .filter(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.district == this.affectedForm.district &&
                        e.active == "1"
                )
                .map((e) => e.village);
        },

        optInterviewer() {
            return this.codeData
                .filter((e) => e.category == "ຜູ້ສຳພາດ")
                .map((e) => e.code);
        },

        optLandCategory() {
            return this.codeData
                .filter(
                    (e) =>
                        e.category == "ໝວດທີ່ດິນ" &&
                        e.code !== "ທີ່ດິນປ່າຊ້າ ແລະ ດິນສັກສິດ"
                )
                .map((e) => e.code);
        },

        optLandType() {
            return this.codeData
                .filter((e) => e.category == this.landForm.land_category)
                .map((e) => e.code);
        },

        optLandLocation() {
            return this.codeData
                .filter((e) => e.category == "ເຂດທີ່ຕັ້ງຂອງດິນ")
                .map((e) => e.code);
        },

        optLandDocs() {
            return this.codeData
                .filter((e) => e.category == "ສິດນຳໃຊ້ທີ່ດິນ")
                .map((e) => e.code);
        },

        optBuildingType() {
            return this.codeData
                .filter((e) => e.category == "ປະເພດສິ່ງປຸກສ້າງ")
                .map((e) => e.code);
        },

        optNoOfFloor() {
            return this.codeData
                .filter((e) => e.category == "ຈຳນວນຊັ້ນ" && e.code !== "N/A")
                .map((e) => e.code);
        },

        optMainMaterial() {
            return this.codeData
                .filter((e) => e.category == "ວັດສະດຸຫຼັກ")
                .map((e) => e.code);
        },

        optConditionOfBuilding() {
            return this.codeData
                .filter((e) => e.category == "ສະພາບສິ່ງປຸກສ້າງ")
                .map((e) => e.code);
        },

        optFloor() {
            return this.codeData
                .filter((e) => e.category == "ລຳດັບຊັ້ນ" && e.code !== "N/A")
                .map((e) => e.code);
        },

        optUnit() {
            return this.codeData
                .filter((e) => e.category == "ຫົວໜ່ວຍ")
                .map((e) => e.code);
        },

        optBuildingItem() {
            return this.codeData
                .filter((e) => e.category == "ລາຍການສິ່ງປຸກສ້າງ")
                .map((e) => e.code);
        },

        landUnitPrice() {
            return (
                this.landUnitPriceData.find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.landForm.land_category &&
                        e.type == this.landForm.land_type &&
                        e.location == this.landForm.location &&
                        e.docs == this.landForm.docs
                )?.unit_price || ""
            );
        },

        landDiffAreaCalc() {
            return this.landForm.docs_area && this.landForm.actual_area
                ? this.landForm.actual_area - this.landForm.docs_area
                : "";
        },

        landAmountCalc() {
            return this.landForm.actual_area && this.landForm.unit_price
                ? this.landForm.actual_area * this.landForm.unit_price
                : "";
        },

        optTreeCategory() {
            return this.codeData
                .filter((e) => e.category == "ປະເພດຕົ້ນໄມ້")
                .map((e) => e.code);
        },

        optPlantCategory() {
            return this.codeData
                .filter((e) => e.category == "ປະເພດພືດ")
                .map((e) => e.code);
        },

        optPlantType() {
            return this.plantUnitPriceData
                .filter((e) => e.category == this.plantForm.plant_category)
                .map((e) => e.item);
        },

        optTreeType() {
            return (
                this.treeForm.tree_category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
            )
                .filter(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.tree_category
                )
                .map((e) => e.item);
        },

        treeUnitPrice() {
            return (
                (this.treeForm.tree_category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
                ).find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.tree_category &&
                        e.item == this.treeForm.tree_item
                )?.unit_price || ""
            );
        },

        treeUnit() {
            return (
                (this.treeForm.tree_category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
                ).find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.tree_category &&
                        e.item == this.treeForm.tree_item
                )?.unit || ""
            );
        },

        plantUnitPrice() {
            return (
                this.plantUnitPriceData.find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.plantForm.plant_category &&
                        e.item == this.plantForm.plant_item
                )?.unit_price || ""
            );
        },

        plantUnit() {
            return (
                this.plantUnitPriceData.find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.plantForm.plant_category &&
                        e.item == this.plantForm.plant_item
                )?.unit || ""
            );
        },

        treeAmountCalc() {
            return this.treeForm.qty && this.treeForm.unit_price
                ? this.treeForm.qty * this.treeForm.unit_price
                : "";
        },

        plantAmountCalc() {
            return this.plantForm.qty && this.plantForm.unit_price
                ? this.plantForm.qty * this.plantForm.unit_price
                : "";
        },

        optRiceFieldProduct() {
            const uniqueItems = [
                ...new Set(
                    this.riceProductUnitPriceData.map((e) => e.rice_field)
                ),
            ];
            return _.sortBy(uniqueItems);
        },

        optRiceFieldCalc() {
            return this.riceFieldProductForm.actual_area_ha &&
                this.riceFieldProductForm.product_t_ha_y &&
                this.riceFieldProductForm.recovery_period_y &&
                this.riceFieldProductForm.unit_price_t
                ? this.riceFieldProductForm.actual_area_ha *
                      this.riceFieldProductForm.product_t_ha_y *
                      this.riceFieldProductForm.recovery_period_y *
                      this.riceFieldProductForm.unit_price_t
                : "";
        },

        affectedFormValidate() {
            let f = this.affectedForm;
            return f.affected_name1 &&
                f.interviewee1 &&
                f.relationship1 &&
                f.data_id &&
                f.census_no &&
                f.province &&
                f.district &&
                f.village &&
                f.interviewer?.length > 0 &&
                f.interview_date
                ? ""
                : "disabled";
        },

        landFormValidate() {
            let f = this.landForm;
            return f.land_code &&
                f.land_category &&
                f.land_type &&
                f.location &&
                f.docs &&
                f.actual_area &&
                f.unit_price
                ? ""
                : "disabled";
        },

        buildingFormValidate() {
            let f = this.buildingForm;
            if (this.action == "add-building") {
                return f.building_type &&
                    f.floors &&
                    f.materials?.length > 0 &&
                    f.condition &&
                    this.buildingTemp?.length > 0
                    ? ""
                    : "disabled";
            } else if (this.action == "edit-building") {
                return f.building_type &&
                    f.floors &&
                    f.materials?.length > 0 &&
                    f.condition
                    ? ""
                    : "disabled";
            } else if (this.action == "add-building-detail") {
                return this.buildingTemp?.length > 0 ? "" : "disabled";
            } else if (this.action == "edit-building-detail") {
                return this.buildingDetailForm.floor_name &&
                    this.buildingDetailForm.item &&
                    this.buildingDetailForm.detail
                    ? ""
                    : "disabled";
            }
        },

        buildingTab1Validate() {
            let f = this.buildingForm;
            return f.building_type &&
                f.floors &&
                f.materials?.length > 0 &&
                f.condition
                ? ""
                : "disabled";
        },

        riceFieldProductFormValidate() {
            let f = this.riceFieldProductForm;
            return f.rice_field &&
                f.actual_area_m2 &&
                f.actual_area_ha &&
                f.product_t_ha_y &&
                f.recovery_period_y &&
                f.unit_price_t &&
                f.amount
                ? ""
                : "disabled";
        },

        buildingToTempValidate() {
            return this.buildingDetailForm.floor_name &&
                this.buildingDetailForm.item &&
                this.buildingDetailForm.detail
                ? ""
                : "disabled";
        },

        treeToTempValidate() {
            let f = this.treeForm;
            return f.tree_category && f.tree_item && f.qty && f.unit_price
                ? ""
                : "disabled";
        },

        treeFormValidate() {
            return this.treeTemp.length > 0 ? "" : "disabled";
        },

        plantToTempValidate() {
            let f = this.plantForm;
            return f.plant_category && f.plant_item && f.qty && f.unit_price
                ? ""
                : "disabled";
        },

        plantFormValidate() {
            return this.plantTemp.length > 0 ? "" : "disabled";
        },

        landFilterData() {
            return this.affectedForm.affected_id
                ? this.landData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        buildingFilterData() {
            return this.affectedForm.affected_id
                ? this.buildingData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        buildingDetailFilterData() {
            return this.buildingDetailForm.building_id
                ? this.buildingDetailData.filter(
                      (e) =>
                          e.building_id == this.buildingDetailForm.building_id
                  )
                : [];
        },

        treeFilterData() {
            return this.affectedForm.affected_id
                ? this.treeData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        plantFilterData() {
            return this.affectedForm.affected_id
                ? this.plantData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        riceFieldProductFilterData() {
            return this.affectedForm.affected_id
                ? this.riceFieldProductData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        summaryData() {
            this.summaryData = [];

            // const land = [];
            // this.landFilterData.forEach((e) => {
            //     const category = e.land_category;

            //     if (!land[category]) {
            //         land[category] = { count: 0, sum_amount: 0 };
            //     }

            //     land[category].count++;
            //     land[category].sum_amount += Number(e.amount);
            // });

            // for (const category in land) {
            //     this.summaryData.push({
            //         category: "ທີ່ດິນ",
            //         item: category,
            //         unit: "ຕອນ",
            //         count: land[category].count,
            //         sum_qty: land[category].count,
            //         sum_amount: land[category].sum_amount,
            //     });
            // }

            this.summaryFunction(
                "ທີ່ດິນ",
                "land_category",
                "actual_area",
                "amount",
                "ມ2",
                this.landFilterData
            );

            const build = [];
            this.buildingFilterData.forEach((e) => {
                const category = e.building_type;

                if (!build[category]) {
                    build[category] = { count: 0, sum_amount: 0 };
                }

                build[category].count++;
                build[category].sum_amount += Number(e.amount);
            });

            for (const category in build) {
                const unit =
                    category == "ເຮືອນ" || category == "ເຮືອນຄົວ"
                        ? "ຫຼັງ"
                        : "-";
                this.summaryData.push({
                    category: "ສິ່ງປຸກສ້າງ",
                    item: category,
                    unit: unit,
                    count: build[category].count,
                    sum_qty: build[category].count,
                    sum_amount: build[category].sum_amount,
                });
            }

            this.summaryFunction(
                "ຕົ້ນໄມ້",
                "tree_category",
                "qty",
                "amount",
                "ຕົ້ນ",
                this.treeFilterData
            );

            this.summaryFunction(
                "ພືດຕ່າງໆ",
                "plant_category",
                "qty",
                "amount",
                "-",
                this.plantFilterData
            );

            this.summaryFunction(
                "ຜົນຜະລິດເຂົ້າ",
                "rice_field",
                "actual_area_m2",
                "amount",
                "ມ2",
                this.riceFieldProductFilterData
            );

            return this.summaryData;
        },

        // summaryTotal() {
        //     return this.summaryData.reduce(
        //         (acc, item) => ({
        //             qty: acc.qty + Number(item.sum_qty),
        //             amount: acc.amount + Number(item.sum_amount),
        //         }),
        //         { qty: 0, amount: 0 }
        //     );
        // },

        affectedColDefs() {
            if (!this.affectedData || this.affectedData.length == 0) return [];

            const edit = this.authAffected.edit == "1" ? true : false;
            const del = this.authAffected.del == "1" ? true : false;

            const keys = Object.keys(this.affectedData[0]); // Extract keys dynamically from data
            return [
                {
                    // Profile picture and Avatar text
                    headerName: "ຊື່ຜູ້ຖືກຜົນກະທົບ1",
                    field: "affected_name1",
                    minWidth: 210,
                    pinned: "left",
                    filter: true,
                    cellRenderer: (params) => {
                        const container = document.createElement("div");
                        container.className = "d-flex gap-2 align-items-center";

                        const photoContainer = document.createElement("div");
                        photoContainer.className = "flex-shrink-0 avatar-xs";

                        if (params.data.photo_path) {
                            const img = document.createElement("img");
                            img.src = `assets/images/affected_people/${params.data.photo_path}`;
                            img.alt = "";
                            img.className = "avatar-xs rounded-circle";
                            photoContainer.appendChild(img);
                        } else {
                            const avatarTitle = document.createElement("div");
                            avatarTitle.className =
                                "avatar-title rounded bg-success-subtle text-muted rounded-circle text-capitalize fw-medium";
                            photoContainer.appendChild(avatarTitle);
                        }

                        const linkContainer = document.createElement("div");
                        linkContainer.className = "flex-grow-1";

                        const link = document.createElement("a");
                        link.className =
                            "link-secondary text-body text-capitalize";
                        link.href = "javascript:void(0)";
                        link.textContent = params.data.affected_name1;
                        link.onclick = () => this.viewDetail(params);

                        container.append(photoContainer, linkContainer);
                        linkContainer.appendChild(link);

                        return container;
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
                        cellClass: "text-left",
                        hide: [
                            "affected_id",
                            "project",
                            "name",
                            "surname",
                            "photo_path",
                            "patient_id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (key == "interview_date") {
                                return value
                                    ? moment(value).format("DD-MM-YYYY")
                                    : "";
                            } else if (key.endsWith("at")) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY HH:mm")
                                    : "";
                            }
                        },
                        // key == "interview_date"
                        //     ? value
                        //         ? moment(value).format("DD-MM-YYYY")
                        //         : ""
                        //     : value,
                    };
                }),

                {
                    headerName: "ຈັດການ",
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 120 : edit || del ? 90 : 70,
                    cellRenderer: (params) => {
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
                        buttonEdit.onclick = () => this.editAffected(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";
                        // div.append(button, buttonEdit, buttonDelete);

                        div.append(button);
                        edit ? div.append(buttonEdit) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },

        summaryColDefs() {
            if (!this.summaryData || this.summaryData.length == 0) return [];
            return [
                {
                    headerName: "ລໍາດັບ",
                    maxWidth: 80,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    filter: false,
                    valueGetter: (params) => {
                        // return params.node.rowIndex + 1;
                        if (
                            params.node.rowIndex ===
                            params.api.getDisplayedRowCount() - 1
                        ) {
                            return "Total";
                        }
                        return params.node.rowIndex + 1;
                    },
                    // cellRenderer: (params) => {
                    //     if (
                    //         params.node.rowIndex ===
                    //         params.api.getDisplayedRowCount() - 1
                    //     ) {
                    //         return "Total";
                    //     }
                    //     return params.value;
                    // },
                },
                {
                    headerName: "ປະເພດ",
                    field: "category",
                },
                {
                    headerName: "ລາຍລະອຽດລາຍການ",
                    field: "item",
                },
                {
                    headerName: "ລາຍການ",
                    field: "count",
                    filter: false,
                    suppressMenu: true,
                    aggFunc: "sum",
                    valueFormatter: (params) => {
                        return params.value
                            ? format(params.value, INT_FORMAT)
                            : "-";
                    },
                },
                {
                    headerName: "ຈໍານວນ",
                    field: "sum_qty",
                    filter: false,
                    suppressMenu: true,
                    aggFunc: "sum",
                    valueFormatter: (params) => {
                        return params.value
                            ? format(params.value, INT_FORMAT)
                            : "-";
                    },
                },
                {
                    headerName: "ຫົວໜ່ວຍ",
                    field: "unit",
                    filter: false,
                    suppressMenu: true,
                },
                {
                    headerName: "ມູນຄ່າ",
                    field: "sum_amount",
                    filter: false,
                    suppressMenu: true,
                    aggFunc: "sum",
                    valueFormatter: (params) => {
                        return params.value
                            ? format(params.value, INT_FORMAT)
                            : "-";
                    },
                },
            ];
        },

        buildingColDefs() {
            if (!this.buildingFilterData || this.buildingFilterData.length == 0)
                return [];

            const edit = this.authEdit;
            const del = this.authDelete;

            const keys = Object.keys(this.buildingFilterData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: "ລຳດັບ",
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
                {
                    headerName: "ປະເພດສິ່ງປຸກສ້າງ",
                    field: "building_type",
                    minWidth: 150,
                    cellRenderer: (params) => {
                        const link = document.createElement("a");
                        link.className = "link-secondary text-body";
                        link.href = "javascript:void(0)";
                        link.onclick = () => this.viewBuildingDetail(params);
                        link.textContent = params.data.building_type;
                        return link;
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
                            "affected_id",
                            "building_type",
                            "building_id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (
                                key == "amount" ||
                                key == "unit_price" ||
                                key == "qty"
                            ) {
                                return value ? format(value, INT_FORMAT) : "-";
                            } else if (key.endsWith("at")) {
                                return value
                                    ? moment(value).format("DD-MM-YYYY HH:mm")
                                    : "";
                            }
                        },
                    };
                }),
                {
                    headerName: "ຈັດການ",
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 120 : edit || del ? 90 : 70,
                    cellRenderer: (params) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-list-check"></i>`;
                        button.title = "ລາຍລະອຽດສິ່ງປຸກສ້າງ";
                        button.onclick = () => this.viewBuildingDetail(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "ແກ້ໄຂຂໍ້ມູນ";
                        buttonEdit.onclick = () => this.editBuilding(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "ລົບຂໍ້ມູນ";
                        buttonDelete.onclick = () =>
                            this.deleteBuilding(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        // div.append(button, buttonEdit, buttonDelete);
                        div.append(button);
                        edit ? div.append(buttonEdit) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },

        buildingDetailColDefs() {
            if (
                !this.buildingDetailFilterData ||
                this.buildingDetailFilterData.length == 0
            )
                return [];

            const edit = this.authEdit;
            const del = this.authDelete;

            const keys = Object.keys(this.buildingDetailFilterData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: "ລຳດັບ",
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
                            "affected_id",
                            "building_id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (
                                key == "amount" ||
                                key == "unit_price" ||
                                key == "qty"
                            ) {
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
                    headerName: "ຈັດການ",
                    hide: edit || del ? false : true,
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 90 : edit || del ? 70 : 70,
                    cellRenderer: (params) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-list-check"></i>`;
                        button.title = "ລາຍລະອຽດສິ່ງປຸກສ້າງ";
                        // button.onclick = () => this.viewBuildingDetail(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "ແກ້ໄຂຂໍ້ມູນ";
                        buttonEdit.onclick = () =>
                            this.editBuildingDetail(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "ລົບຂໍ້ມູນ";
                        buttonDelete.onclick = () =>
                            this.deleteBuildingDetail(params);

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

        filterColDefs() {
            this.filterData =
                {
                    ທີ່ດິນ: this.landFilterData,
                    ຕົ້ນໄມ້: this.treeFilterData,
                    ພືດຕ່າງໆ: this.plantFilterData,
                    ຜົນຜະລິດເຂົ້າ: this.riceFieldProductFilterData,
                }[this.activeTab] || [];

            const edit = this.authEdit;
            const del = this.authDelete;

            if (!this.filterData || this.filterData.length == 0) return [];

            const keys = Object.keys(this.filterData[0]); // Extract keys dynamically from data
            return [
                {
                    headerName: "ລຳດັບ",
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
                        // filter: ![
                        //     "width",
                        //     "length",
                        //     "amount",
                        //     "remarks",
                        // ].includes(key),
                        hide: [
                            "id",
                            "affected_id",
                            "land_id",
                            "building_id",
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
                                key.endsWith("area") ||
                                key.startsWith("unit_price")
                                // key.startsWith("actual")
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

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "Edit";
                        buttonEdit.onclick = () => this.editPatient(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        // div.append(button, buttonEdit, buttonDelete);
                        edit ? div.append(button) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },
    },

    methods: {
        async fetchAuthFunction() {
            const items = [
                { submenu: "M01S01", item: "Affected" },
                { submenu: "M01S02", item: "Land" },
                { submenu: "M01S03", item: "Building" },
                { submenu: "M01S04", item: "Tree" },
                { submenu: "M01S05", item: "Plant" },
                { submenu: "M01S06", item: "Product" },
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
            });
        },

        async fetchLookup() {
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
        },

        async fetchData() {
            this.isLoading = true;
            const items = [
                "affected",
                "affected_file",
                "land",
                "land_file",
                "building",
                "building_detail",
                "tree",
                "plant",
                "rice_field_product",
            ];

            const promises = items.map((item) =>
                axios.get(`/api/affected/${item}_detail`, {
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

        viewDetail(event) {
            this.view = "detail";
            this.activeTab = "ສະຫຼຸບລວມ";

            const data = event.data;
            this.fillForm("affectedForm", data);
            this.interviewer = data.interviewer;

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = data.interviewer
                ? data.interviewer.split(", ")
                : null;

            data.photo_path
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      data.photo_path)
                : (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/users/avatar-1.jpg");
        },

        viewBuildingDetail(event) {
            this.buildingForm.building_type = event.data.building_type;
            this.buildingForm.floors = event.data.floors;
            this.buildingForm.building_id = event.data.building_id;
            this.buildingDetailForm.building_id = event.data.building_id;
        },

        onTabSelected(tab) {
            if (this.activeTab !== tab) {
                this.activeTab = tab;
                this.buildingDetailForm.building_id = null;
            }

            const auth = {
                ທີ່ດິນ: this.authLand,
                ສິ່ງປຸກສ້າງ: this.authBuilding,
                ຕົ້ນໄມ້: this.authTree,
                ພືດຕ່າງໆ: this.authPlant,
                ຜົນຜະລິດເຂົ້າ: this.authProduct,
            };

            this.authNew = auth[tab].new == "1";
            this.authEdit = auth[tab].edit == "1";
            this.authDelete = auth[tab].del == "1";
        },

        // filterFunction(item) {
        //     this.filterData = this.affectedForm.affected_id
        //         ? this[`${this.formatItem(item)}Data`].filter(
        //               (e) => e.affected_id == this.affectedForm.affected_id
        //           )
        //         : [];
        // },

        newAffected() {
            // if (this.auth.new == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            document
                .querySelectorAll('[id^="affected-modal-tab"]')
                .forEach((e) => {
                    e.id == "affected-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="affectedModalTab"]')
                .forEach((e) => {
                    e.id == "affectedModalTab1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            this.resetForm("affectedForm");

            this.affectedForm.interviewer = [];
            this.tempFile = [];
            this.displayPhoto =
                window.location.origin + "/assets/images/users/avatar-1.jpg";

            this.$refs.fileInput.value = null;
            this.$refs.photoFile.value = null;

            //set default date
            this.affectedForm.interview_date = moment(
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

            $("#affected_modal").modal("show");
        },

        async addAffected() {
            let fd = new FormData();

            // append files to temp
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                fd.append("files[" + i + "]", f.file);
            }

            // append data to form
            let f = this.affectedForm;
            Object.keys(f).forEach((key) => {
                key !== "interviewer" && f[key] && fd.append(key, f[key]);
            });

            f.interviewer
                ? fd.append("interviewer", f.interviewer.join(", "))
                : "";

            // send request to insert
            const response = await axios.post(
                "/api/affected/add_affected",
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

            await this.fetchFunction("affected");
            await this.fetchFunction("affected_file");
            this.search = this.affectedForm.affected_name1;

            $("#affected_modal").modal("hide");
            toastr.success("ເພີ່ມຂໍ້ມູນສຳເລັດແລ້ວ");
        },

        editAffected(event) {
            // if (this.auth.edit == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂຂໍ້ມູນ.");

            this.action = "update";
            document
                .querySelectorAll('[id^="affected-modal-tab"]')
                .forEach((e) => {
                    e.id == "affected-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="affectedModalTab"]')
                .forEach((e) => {
                    e.id == "affectedModalTab1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            const data = event.data;
            this.fillForm("affectedForm", data);

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = data.interviewer
                ? data.interviewer.split(", ")
                : null;

            data.photo_path
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      data.photo_path)
                : (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/users/avatar-1.jpg");

            this.tempFile = this.affectedFileData.filter(
                (e) => e.affected_id == data.affected_id
            );

            this.affectedForm.interview_date = moment(
                data.interview_date
            ).format("YYYY-MM-DD HH:mm");

            const self = this;
            flatpickr(".flatpickr-single", {
                altInput: true,
                altFormat: "d-m-Y",
                defaultDate: this.affectedForm.interview_date,
                disable: [
                    function (date) {
                        return (
                            date > self.globalParamStore.getLastAvailableDate
                        );
                    },
                ],
            });

            $("#affected_modal").modal("show");
        },

        async updateAffected() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                for (let i = 0; i < this.tempFile.length; i++) {
                    let f = this.tempFile[i];
                    f.note == "new"
                        ? fd.append("files[" + i + "]", f.file)
                        : "";
                }

                let f = this.affectedForm;
                Object.keys(f).forEach((key) => {
                    key !== "interviewer" && f[key] && fd.append(key, f[key]);
                });

                f.interviewer
                    ? fd.append("interviewer", f.interviewer.join(", "))
                    : "";

                try {
                    const response = await axios.post(
                        "/api/affected/update_affected",
                        fd,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.fetchFunction("affected");
                    await this.fetchFunction("affected_file");

                    $("#affected_modal").modal("hide");
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteAffected() {
            try {
                const response = await axios.post(
                    "/api/affected/delete_affected",
                    {
                        affected_id: this.affectedForm.affected_id,
                        fileList: this.tempFile,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("affected");
                await this.fetchFunction("affected_file");
                $("#delete-modal").modal("hide");
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (err) {
                toastr.error(`${err}`);
            }
        },

        newRecord() {
            // if (this.auth.new == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            switch (this.activeTab) {
                case "ທີ່ດິນ":
                    document
                        .querySelectorAll('[id^="land-modal-tab"]')
                        .forEach((e) => {
                            e.id == "land-modal-tab1"
                                ? e.classList.add("active")
                                : e.classList.remove("active");
                        });

                    document
                        .querySelectorAll('[id^="landModalTab"]')
                        .forEach((e) => {
                            e.id == "landModalTab1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.resetForm("landForm");
                    this.tempFile = [];
                    this.landForm.affected_id = this.affectedForm.affected_id;
                    this.landForm.land_code =
                        this.affectedForm.data_id +
                        "-L" +
                        parseInt(this.landFilterData.length + 1);

                    $("#land_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "add-building";
                    document
                        .getElementById("building-tab")
                        .classList.remove("d-none");
                    document
                        .getElementById("building-header")
                        .classList.remove("bg-light");

                    document.getElementById("building-title").textContent =
                        "ເພີ່ມຂໍ້ມູນສິ່ງປຸກສ້າງ";
                    document.getElementById("save-building").textContent =
                        "ບັນທຶກຂໍ້ມູນ";
                    document
                        .querySelectorAll('[id^="building-tab"]')
                        .forEach((e) => {
                            e.classList.remove("d-none");
                        });
                    document
                        .querySelectorAll('[id^="building-tab"]')
                        .forEach((e) => {
                            e.id == "building-tab1"
                                ? e.classList.add("active")
                                : e.classList.remove("active");
                        });
                    document
                        .querySelectorAll('[id^="building-content"]')
                        .forEach((e) => {
                            e.id == "building-content1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    // clear building form except building_id
                    Object.keys(this.buildingForm).forEach((key) => {
                        key !== "building_id"
                            ? (this.buildingForm[key] = null)
                            : "";
                    });

                    // clear building detail form except building_id
                    Object.keys(this.buildingDetailForm).forEach((key) => {
                        key !== "building_id"
                            ? (this.buildingDetailForm[key] = null)
                            : "";
                    });

                    this.buildingForm.materials = [];
                    this.buildingTemp = [];
                    this.buildingForm.affected_id =
                        this.affectedForm.affected_id;

                    $("#building_modal").modal("show");
                    break;

                case "ຕົ້ນໄມ້":
                    this.resetForm("treeForm");
                    this.treeTemp = [];
                    this.treeForm.affected_id = this.affectedForm.affected_id;
                    $("#tree_modal").modal("show");
                    break;
                case "ພືດຕ່າງໆ":
                    this.resetForm("plantForm");
                    this.plantTemp = [];
                    this.plantForm.affected_id = this.affectedForm.affected_id;
                    $("#plant_modal").modal("show");
                    break;
                case "ຜົນຜະລິດເຂົ້າ":
                    this.resetForm("riceFieldProductForm");
                    this.riceFieldProductForm.affected_id =
                        this.affectedForm.affected_id;
                    $("#rice_field_product_modal").modal("show");
                    break;
            }
        },

        editRecord(event) {
            // if (this.auth.edit == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂຂໍ້ມູນ.");

            this.action = "update";
            const data = event.data;

            switch (this.activeTab) {
                case "ທີ່ດິນ":
                    document
                        .querySelectorAll('[id^="land-modal-tab"]')
                        .forEach((e) => {
                            e.id == "land-modal-tab1"
                                ? e.classList.add("active")
                                : e.classList.remove("active");
                        });

                    document
                        .querySelectorAll('[id^="landModalTab"]')
                        .forEach((e) => {
                            e.id == "landModalTab1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.fillForm("landForm", data);
                    this.tempFile = this.landFileData.filter(
                        (e) => e.land_id == data.land_id
                    );

                    $("#land_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "edit-building";
                    document
                        .getElementById("building-tab")
                        .classList.add("d-none");
                    document
                        .getElementById("building-header")
                        .classList.add("bg-light");
                    document.getElementById("building-title").textContent =
                        "ແກ້ໄຂຂໍ້ມູນສິ່ງປຸກສ້າງ";

                    document.getElementById("save-building").textContent =
                        "ບັນທຶກການແກ້ໄຂ";

                    document
                        .querySelectorAll('[id^="building-tab"]')
                        .forEach((e) => e.classList.add("d-none"));

                    document
                        .querySelectorAll('[id^="building-content"]')
                        .forEach((e) => {
                            e.id == "building-content1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.fillForm("buildingForm", data);
                    this.buildingForm.materials = data.materials
                        ? data.materials.split(", ")
                        : null;

                    $("#building_modal").modal("show");
                    break;

                case "ຕົ້ນໄມ້":
                    this.treeTemp = [];
                    this.fillForm("treeForm", data);
                    $("#tree_modal").modal("show");
                    break;

                case "ພືດຕ່າງໆ":
                    this.plantTemp = [];
                    this.fillForm("plantForm", data);
                    $("#plant_modal").modal("show");
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    // this.riceFieldProductForm.rice_field = data.rice_field;

                    this.fillForm("riceFieldProductForm", data);

                    console.log(this.riceFieldProductForm);

                    $("#rice_field_product_modal").modal("show");
                    break;
            }
        },

        async addLand() {
            let fd = new FormData();

            // append files to temp
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                fd.append("files[" + i + "]", f.file);
            }

            // append data to form
            let f = this.landForm;
            Object.keys(f).forEach((key) => {
                if (f[key]) fd.append(key, f[key]);
            });

            // send request to insert data
            const response = await axios.post("/api/affected/add_land", fd, {
                headers: {
                    "Content-Type": "multipart/form-data",
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });

            if (!response.data.success)
                return toastr.error(response.data.message);

            await this.fetchFunction("land");
            await this.fetchFunction("land_file");

            $("#land_modal").modal("hide");
            toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
        },

        async updateLand() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                for (let i = 0; i < this.tempFile.length; i++) {
                    let f = this.tempFile[i];
                    f.note == "new"
                        ? fd.append("files[" + i + "]", f.file)
                        : "";
                }

                let f = this.landForm;
                Object.keys(f).forEach((key) => {
                    if (f[key]) fd.append(key, f[key]);
                });

                try {
                    const response = await axios.post(
                        "/api/affected/update_land",
                        fd,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("land");
                    await this.fetchFunction("land_file");

                    $("#land_modal").modal("hide");
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteLand() {
            try {
                const response = await axios.post(
                    "/api/affected/delete_land",
                    {
                        land_id: this.landForm.land_id,
                        fileList: this.tempFile,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("land");
                await this.fetchFunction("land_file");

                $("#delete-modal").modal("hide");
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        addBuildingToTemp() {
            if (
                !this.buildingDetailForm.floor_name ||
                !this.buildingDetailForm.item ||
                !this.buildingDetailForm.detail
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check floor
            const floors = this.buildingForm.floors?.match(/\d+/);
            const floor_n = this.buildingDetailForm.floor_name?.match(/\d+/);

            if (floor_n?.[0] > floors?.[0])
                return toastr.error(
                    "ທ່ານໃສ່ລຳດັບຊັ້ນຫຼາຍກ່ວາຕົວຈິງ, ກະລຸນາກວດຄືນ."
                );

            // check if already exist in database then return error
            const exists = this.buildingDetailData.find(
                (e) =>
                    e.building_id == this.buildingForm.building_id &&
                    e.floor_name == this.buildingDetailForm.floor_name &&
                    e.item == this.buildingDetailForm.item
            );
            if (exists)
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );

            // check if already in temp then add more qty and re calc for amount
            const found = this.buildingTemp.find(
                (e) =>
                    e.floor_name == this.buildingDetailForm.floor_name &&
                    e.item == this.buildingDetailForm.item
            );
            if (found) {
                toastr.error(
                    "ຂໍ້ມູນນີ້ໄດ້ຖືກເພີ່ມເຂົ້າໄປໃນຟາຍຊົວຄາວແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            } else {
                this.buildingTemp.push({ ...this.buildingDetailForm });

                // reset form
                Object.keys(this.buildingDetailForm).forEach((key) => {
                    key !== "building_id" && key !== "floor_name"
                        ? (this.buildingDetailForm[key] = null)
                        : "";
                });
            }
        },

        async saveBuilding() {
            const actions = {
                "add-building": this.addBuilding,
                "edit-building": this.updateBuilding,
                "add-building-detail": this.addBuildingDetail,
                "edit-building-detail": this.updateBuildingDetail,
            };

            if (actions[this.action]) {
                await actions[this.action]();
            }
        },

        async addBuilding() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add_building",
                    {
                        affectedId: this.affectedForm.affected_id,
                        building: this.buildingForm,
                        buildingDetail: this.buildingTemp,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                await Promise.all([
                    this.fetchFunction("building"),
                    this.fetchFunction("building_detail"),
                ]);

                this.buildingDetailForm.building_id = Math.max(
                    ...this.buildingData.map((e) => e.building_id)
                );

                $("#building_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editBuilding(event) {
            // if (this.auth.edit == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂ.");

            this.action = "edit-building";
            document.getElementById("building-tab").classList.add("d-none");
            document
                .getElementById("building-header")
                .classList.add("bg-light");

            document.getElementById("building-title").textContent =
                "ແກ້ໄຂຂໍ້ມູນສິ່ງປຸກສ້າງ";

            document.getElementById("save-building").textContent =
                "ບັນທຶກການແກ້ໄຂ";

            document
                .querySelectorAll('[id^="building-tab"]')
                .forEach((e) => e.classList.add("d-none"));

            document
                .querySelectorAll('[id^="building-content"]')
                .forEach((e) => {
                    e.id == "building-content1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            const data = event.data;
            this.fillForm("buildingForm", data);

            this.buildingForm.materials = data.materials
                ? data.materials.split(", ")
                : null;

            $("#building_modal").modal("show");
        },

        async updateBuilding() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update_building",
                        this.buildingForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.fetchFunction("building");

                    $("#building_modal").modal("hide");
                    toastr.success("ບັນທຶກການແກ້ໄຂສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error(
                        "ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ",
                        error
                    );
                }
            }
        },

        async deleteBuilding(event) {
            // if (this.auth.del == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_building",
                        { building_id: event.data.building_id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("building");

                    this.buildingDetailForm.building_id = Math.min(
                        ...this.buildingFilterData.map((e) => e.building_id)
                    );

                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        newBuildingDetail() {
            // if (this.auth.new == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add-building-detail";
            document.getElementById("building-tab").classList.add("d-none");
            document
                .getElementById("building-header")
                .classList.add("bg-light");

            document.getElementById("building-title").textContent =
                "ເພີ່ມຂໍ້ມູນລາຍການສິ່ງປຸກສ້າງ";

            document.getElementById("save-building").textContent =
                "ບັນທຶກຂໍ້ມູນ";

            document
                .querySelectorAll('[id^="building-tab"]')
                .forEach((e) => e.classList.add("d-none"));

            document
                .querySelectorAll('[id^="building-content"]')
                .forEach((e) => {
                    e.id == "building-content2"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            Object.keys(this.buildingDetailForm).forEach((key) => {
                key !== "building_id"
                    ? (this.buildingDetailForm[key] = null)
                    : "";
            });

            // find building type incase of user click on create building and select 'ເຮືອນ' then cancel
            // then we have to re assign the building type to original data
            const item = this.buildingData.find(
                (e) => e.building_id == this.buildingDetailForm.building_id
            );
            this.buildingForm.building_type = item.building_type;
            if (item.building_type !== "ເຮືອນ") {
                this.buildingDetailForm.floor_name = "N/A";
            }

            this.buildingTemp = [];
            $("#building_modal").modal("show");
        },

        async addBuildingDetail() {
            try {
                if (!this.buildingDetailForm.building_id)
                    return toastr.warning("ບໍ່ມີລະຫັດສິ່ງປຸກສ້າງ.");

                const response = await axios.post(
                    "api/affected/add_building_detail",
                    {
                        building_id: this.buildingDetailForm.building_id,
                        buildingDetail: this.buildingTemp,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchFunction("building_detail");

                $("#building_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editBuildingDetail(event) {
            // if (this.auth.edit == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂ.");

            this.action = "edit-building-detail";
            document.getElementById("building-tab").classList.add("d-none");
            document
                .getElementById("building-header")
                .classList.add("bg-light");

            document.getElementById("building-title").textContent =
                "ແກ້ໄຂຂໍ້ມູນລາຍການສິ່ງປຸກສ້າງ";

            document.getElementById("save-building").textContent =
                "ບັນທຶກການແກ້ໄຂ";

            document
                .querySelectorAll('[id^="building-tab"]')
                .forEach((e) => e.classList.add("d-none"));

            document
                .querySelectorAll('[id^="building-content"]')
                .forEach((e) => {
                    e.id == "building-content2"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            const data = event.data;

            // find building type incase of user click on create building and select 'ເຮືອນ' then cancel
            // then we have to re assign the building type to original data
            const item = this.buildingData.find(
                (e) => e.building_id == this.buildingDetailForm.building_id
            );
            this.buildingForm.building_type = item.building_type;

            this.fillForm("buildingDetailForm", data);
            this.buildingTemp = [];

            $("#building_modal").modal("show");
        },

        async updateBuildingDetail() {
            const floors = this.buildingForm.floors?.match(/\d+/);
            const floor_n = this.buildingDetailForm.floor_name?.match(/\d+/);

            if (floor_n?.[0] > floors?.[0])
                return toastr.error(
                    "ທ່ານໃສ່ລຳດັບຊັ້ນຫຼາຍກ່ວາຕົວຈິງ, ກະລຸນາກວດຄືນ."
                );

            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update_building_detail",
                        this.buildingDetailForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("building_detail");

                    $("#building_modal").modal("hide");
                    toastr.success("ບັນທຶກການແກ້ໄຂສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error(
                        "ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ",
                        error
                    );
                }
            }
        },

        async deleteBuildingDetail(event) {
            // if (this.auth.del == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_building_detail",
                        { id: event.data.id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("building_detail");
                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        addTreeToTemp() {
            if (
                !this.treeForm.tree_category ||
                !this.treeForm.qty ||
                !this.treeForm.tree_item ||
                !this.treeForm.unit_price
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.treeData.some(
                    (e) =>
                        e.affected_id == this.affectedForm.affected_id &&
                        e.tree_category == this.treeForm.tree_category &&
                        e.tree_item == this.treeForm.tree_item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.treeTemp.find(
                (e) =>
                    e.tree_category == this.treeForm.tree_category &&
                    e.tree_item == this.treeForm.tree_item
            );
            if (found) {
                found.qty += this.treeForm.qty;
                found.amount = found.qty * found.unit_price;
            } else {
                this.treeTemp.push({ ...this.treeForm });
            }

            // reset form
            Object.assign(this.treeForm, {
                tree_item: null,
                qty: null,
                remarks: null,
            });
        },

        async addTree() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add_tree",
                    {
                        affectedId: this.affectedForm.affected_id,
                        treeList: this.treeTemp,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchFunction("tree");

                $("#tree_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateTree() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update_tree",
                        this.treeForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("tree");

                    $("#tree_modal").modal("hide");
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteTree() {
            try {
                const response = await axios.post(
                    "/api/affected/delete_tree",
                    { id: this.treeForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchFunction("tree");

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        addPlantToTemp() {
            if (
                !this.plantForm.plant_category ||
                !this.plantForm.qty ||
                !this.plantForm.plant_item ||
                !this.plantForm.unit_price
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.plantData.some(
                    (e) =>
                        e.affected_id == this.affectedForm.affected_id &&
                        e.plant_category == this.plantForm.plant_category &&
                        e.plant_item == this.plantForm.plant_item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.plantTemp.find(
                (e) =>
                    e.plant_category == this.plantForm.plant_category &&
                    e.plant_item == this.plantForm.plant_item
            );
            if (found) {
                found.qty += this.plantForm.qty;
                found.amount = found.qty * found.unit_price;
            } else {
                this.plantTemp.push({ ...this.plantForm });
            }

            // reset form
            Object.assign(this.plantForm, {
                plant_item: null,
                qty: null,
                remarks: null,
            });
        },

        async addPlant() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add_plant",
                    {
                        affectedId: this.affectedForm.affected_id,
                        plantList: this.plantTemp,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchFunction("plant");

                $("#plant_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updatePlant() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update_plant",
                        this.plantForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.fetchFunction("plant");

                    $("#plant_modal").modal("hide");
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deletePlant(id) {
            try {
                const response = await axios.post(
                    "/api/affected/delete_plant",
                    { id: this.plantForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchFunction("plant");

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        async deleteRiceFieldProduct(id) {
            try {
                const response = await axios.post(
                    "/api/affected/delete_rice_field_product",
                    { id: this.riceFieldProductForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchFunction("rice_field_product");

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        async addRiceFieldProduct() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add_rice_field_product",
                    this.riceFieldProductForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchFunction("rice_field_product");

                $("#rice_field_product_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateRiceFieldProduct() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update_rice_field_product",
                        this.riceFieldProductForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchFunction("rice_field_product");

                    $("#rice_field_product_modal").modal("hide");
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        deleteRecord(event) {
            // if (this.auth.del == 0)
            //     return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ລົບຂໍ້ມູນ.");

            const data = event.data;
            switch (this.activeTab) {
                case "ທີ່ດິນ":
                    this.landForm.land_id = data.land_id;
                    this.tempFile = this.landFileData.filter(
                        (e) => e.land_id == data.land_id
                    );
                    break;

                case "ຕົ້ນໄມ້":
                    this.treeForm.id = data.id;
                    break;

                case "ພືດຕ່າງໆ":
                    this.plantForm.id = data.id;
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    this.riceFieldProductForm.id = data.id;
                    break;

                default:
                    this.affectedForm.affected_id = data.affected_id;
                    this.tempFile = this.affectedFileData.filter(
                        (e) => e.affected_id == data.affected_id
                    );
                    break;
            }

            $("#delete-modal").modal("show");
        },

        async deleteConfirm() {
            switch (this.activeTab) {
                case "ທີ່ດິນ":
                    await this.deleteLand();
                    break;

                case "ຕົ້ນໄມ້":
                    await this.deleteTree();
                    break;

                case "ພືດຕ່າງໆ":
                    await this.deletePlant();
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    await this.deleteRiceFieldProduct();
                    break;

                default:
                    await this.deleteAffected();
                    break;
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

        async fetchFunction(item) {
            const response = await axios.get(`/api/affected/${item}_detail`, {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this[`${this.formatItem(item)}Data`] = response.data;
        },

        summaryFunction(cate, groupBy, sum1, sum2, unit, data) {
            const acc = [];
            data.forEach((e) => {
                const category = e[groupBy];
                if (!acc[category]) {
                    acc[category] = { count: 0, sum_qty: 0, sum_amount: 0 };
                }

                acc[category].count++;
                acc[category].sum_qty += Number(e[sum1]);
                acc[category].sum_amount += Number(e[sum2]);
            });

            for (const category in acc) {
                const un = category == "ຕົ້ນກາເຟ" ? "ຕົ້ນ" : unit;
                this.summaryData.push({
                    category: cate,
                    item: category,
                    unit: un,
                    count: acc[category].count,
                    sum_qty: acc[category].sum_qty,
                    sum_amount: acc[category].sum_amount,
                });
            }
        },

        downloadAffectedFile(file) {
            const url = `/api/download/affected_file/${file}`;
            window.location.href = url;
        },

        viewAffectedFile(file) {
            window.open(
                window.location.origin + "/assets/images/affected_file/" + file,
                "_blank"
            );
        },

        async deleteAffectedFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_affected_file",
                        {
                            id: id,
                            file_path: path,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    this.tempFile.splice(inx, 1);
                    await this.fetchFunction("affected_file");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        downloadLandFile(file) {
            const url = `/api/download/land_file/${file}`;
            window.location.href = url;
        },

        viewLandFile(file) {
            window.open(
                window.location.origin + "/assets/images/land_file/" + file,
                "_blank"
            );
        },

        async deleteLandFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_land_file",
                        {
                            id: id,
                            file_path: path,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    this.tempFile.splice(inx, 1);
                    await this.fetchFunction("land_file");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        

        onBuildingTypeSelected() {
            this.buildingForm.floors = null;
            this.buildingDetailForm.floor_name = null;

            if (this.buildingForm.building_type !== "ເຮືອນ") {
                this.buildingForm.floors = "N/A";
                this.buildingDetailForm.floor_name = "N/A";
            }
        },

        notSupportedView() {
            toastr.info("ບໍ່ສາມາດເບິ່ງໄຟລ໌ໄດ້; ກະລຸນາດາວໂຫຼດແທນ.");
        },

        newPhoto() {
            this.$refs.photoFile.click();
        },

        viewAttachment(params) {
            if (this.activeTab == "ທີ່ດິນ") {
                this.tempFile = this.landFileData.filter(
                    (e) => e.land_id == params.data.land_id
                );
            } else {
                this.tempFile = this.affectedFileData.filter(
                    (e) => e.affected_id == params.data.affected_id
                );
            }

            this.tempFile.length > 0
                ? $("#attachment_modal").modal("show")
                : toastr.info("ບໍ່ມີຂໍ້ມູນໄຟລ໌");
        },

        viewFile(file) {
            if (this.activeTab == "ທີ່ດິນ") {
                this.viewLandFile(file);
            } else {
                this.viewAffectedFile(file);
            }
        },

        downloadFile(file) {
            if (this.activeTab == "ທີ່ດິນ") {
                this.downloadLandFile(file);
            } else {
                this.downloadAffectedFile(file);
            }
        },

        selectedPhoto(event) {
            this.affectedForm.photo_path = event.target.files[0];
            if (event.target.files[0]) {
                let reader = new FileReader();
                reader.readAsDataURL(this.affectedForm.photo_path);
                reader.addEventListener(
                    "load",
                    function () {
                        this.displayPhoto = reader.result;
                    }.bind(this),
                    false
                );
            }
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

        isNumericColumn(key, data) {
            // if (typeof data[key] === "string" && !isNaN(Number(data[key]))) {
            //     data[key] = Number(data[key]);
            // }
            // console.log(typeof data[key] == "number");
            return typeof data[key] == "number";
        },

        formatHeaderName(key) {
            return key
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
                .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
        },

        async fetchAuthAccess() {
            const auth = await axios.get("/api/auth/auth-access", {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            this.items[0].auth = auth.data[0].M01S07;
            this.items[1].auth = auth.data[0].M01S08;
        },
    },

    async created() {
        await this.fetchAuthFunction();
        await this.fetchData();
        await this.fetchAuthAccess();
        await this.fetchLookup();
    },
};
</script>

<style scoped>
@media screen and (min-width: 575px) {
    .header-height {
        height: auto !important;
    }
}

@media screen and (min-width: 576px) {
    .header-height {
        height: 4.407rem !important;
    }
}
</style>
