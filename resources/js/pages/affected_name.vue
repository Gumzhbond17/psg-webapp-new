<template>
    <div>
        <div
            class="d-flex justify-content-center align-items-center vh-100"
            v-if="isLoading"
        >
            <loading />
        </div>
        <div v-else>
            <div v-if="!authAffected.acc">
                <h5 class="text-danger">
                    {{ $t("not-allowed") }}
                </h5>
            </div>
            <div v-else>
                <!-- <starter
                    v-if="view == 'name'"
                    :title="$t('affected-list')"
                    :menu="$t('xtppl-affected-project')"
                    :submenu="$t('affected-information')"
                    :items="items"
                ></starter> -->
                <div v-if="view == 'name'">
                    <div class="card">
                        <div class="card-header border-0">
                            <div class="row g-4 align-items-center">
                                <div class="col-sm-3">
                                    <form
                                        class="app-search d-md-block py-0 ps-0"
                                    >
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
                                            v-if="authAffected.new"
                                            type="button"
                                            class="btn btn-info add-btn"
                                            @click="newAffected"
                                        >
                                            <i
                                                class="ri-add-line align-bottom me-2"
                                            ></i>
                                            <!-- <span v-if="$i18n.locale == 'en'">Add New</span>
                                                <span v-else>ເພີ່ມລາຍການໃໝ່</span> -->
                                            {{ $t("add-new") }}
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-success text-capitalize"
                                            data-bs-toggle="offcanvas"
                                            data-bs-target="#filter-offcanvas"
                                            @click="filterOpen"
                                        >
                                            <i
                                                class="ri-filter-3-fill align-bottom me-1"
                                            ></i>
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
                                            class="dropdown-menu"
                                            aria-labelledby="dropdownMenuButton1"
                                            style=""
                                        >
                                            <!-- <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="javascript:void(0);"
                                                        :class="
                                                            rowDragData.length
                                                                ? ''
                                                                : 'disabled'
                                                        "
                                                        @click="saveRearrangedOrder"
                                                    >
                                                        <i
                                                            class="ri-sort-asc align-bottom me-2 text-muted"
                                                        ></i>
                                                        {{
                                                            $t("save_rearrangement")
                                                        }}
                                                    </a>
                                                </li> -->
                                            <!-- <li class="dropdown-divider"></li> -->
                                            <li
                                                v-for="value in items"
                                                :key="value"
                                            >
                                                <router-link
                                                    class="dropdown-item"
                                                    :to="value.to"
                                                    :class="
                                                        value.auth
                                                            ? ''
                                                            : 'disabled'
                                                    "
                                                >
                                                    {{ $t(value.label) }}
                                                </router-link>
                                            </li>
                                            <!-- <li>
                                                <router-link
                                                    class="dropdown-item"
                                                    :to="items[1].to"
                                                    :class="
                                                        items[1].auth
                                                            ? ''
                                                            : 'disabled'
                                                    "
                                                >
                                                    <i
                                                        class="ri-fingerprint-2-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                    {{ items[1].label }}
                                                </router-link>
                                            </li> -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ag-custom-grid pb-2">
                            <ag-grid-vue
                                class="ag-theme-quartz"
                                style="height: calc(100vh - 12.3rem)"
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

        <!-- Details -->
        <div v-if="view == 'detail'">
            <div class="row">
                <div class="col-xxl-3 col-lg-4 d-print-none">
                    <div class="card card-height-100">
                        <div class="d-flex align-items-center p-3 pb-0">
                            <button
                                type="button"
                                class="btn btn-light btn-label previestab"
                                data-previous="pills-bill-info-tab"
                                @click="
                                    view = 'name';
                                    buildingForm.building_id = '';
                                    activeTab = '';
                                "
                            >
                                <i
                                    class="ri-arrow-left-line label-icon align-middle fs-16 me-2"
                                ></i
                                >{{ $t("back") }}
                            </button>
                            <!-- <button
                                type="button"
                                class="btn btn-sm pe-0 fs-16 header-item material-shadow-none"
                            >
                                <span
                                    class="ri-arrow-drop-left-line fs-24"
                                    style="color: #8e97b6"
                                >
                                </span>
                            </button>
                            <span class="link-secondary text-body">{{
                                $t("back")
                            }}</span> -->
                        </div>

                        <div class="card-body text-center">
                            <div class="position-relative d-inline-block">
                                <img
                                    :src="displayPhoto"
                                    alt=""
                                    class="avatar-lg rounded-circle img-thumbnail material-shadow"
                                    :class="
                                        affectedForm.photo
                                            ? 'cursor-pointer'
                                            : ''
                                    "
                                    :title="
                                        affectedForm.photo ? 'ເບີ່ງຮູບພາບ' : ''
                                    "
                                    @click="
                                        affectedForm.photo
                                            ? (visibleImg = true)
                                            : ''
                                    "
                                />
                            </div>
                            <h5 class="mt-3 mb-1 fw-semibold">
                                {{ affectedForm.affected_fullname_1st }}
                            </h5>
                            <p>{{ affectedForm.data_id }}</p>
                            <div class="text-start mt-2">
                                <h6
                                    class="text-muted text-uppercase fw-semibold mb-4"
                                >
                                    {{ $t("affected-information") }}
                                </h6>
                                <div class="table-responsive table-card">
                                    <table
                                        class="table table-borderless table-sm"
                                    >
                                        <tbody>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("affected-village")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.affected_village
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("affected-district")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.affected_district
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("affected-province")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.affected_province
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("affected-type") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_note
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("interviewees-1") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.interviewee_1st
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("affected-person-2")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.affected_fullname_2nd
                                                    }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("relationship-1") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.relationship_1st
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("interviewees-2") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.interviewee_2nd
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("relationship-2") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.relationship_2nd
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("current-village") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_village
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("current-district")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_district
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{
                                                        $t("current-province")
                                                    }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_province
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("census-no") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_census_no
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("house-no") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_house_no
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("unit") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        affectedForm.residence_house_unit
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("phone-number") }}:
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
                                                    {{ $t("interviewer") }}:
                                                </td>
                                                <td>
                                                    {{ interviewerText }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                    class="fw-medium"
                                                    scope="row"
                                                >
                                                    {{ $t("interview-date") }}:
                                                </td>
                                                <td>
                                                    {{
                                                        store.fullMonth(
                                                            affectedForm.interview_date
                                                        )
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
                            class="card-header border-bottom-dashed header-height d-print-none"
                        >
                            <div class="row gy-3">
                                <div class="col-sm">
                                    <!-- <h5 class="card-title mb-0" v-if="$i18n.locale !== 'en'">
                                        ລາຍການ{{ activeTab }}
                                    </h5> -->

                                    <h5
                                        class="card-title mb-0"
                                        v-if="activeTab == 'ສະຫຼຸບລວມມູນຄ່າ'"
                                    >
                                        {{ $t("title-tab-summary") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="activeTab == 'ທີ່ດິນຖືກຜົນກະທົບ'"
                                    >
                                        {{ $t("title-tab-land") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="
                                            activeTab == 'ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ'
                                        "
                                    >
                                        {{ $t("title-tab-tree") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="activeTab == 'ຜົນຜະລິດເຂົ້າ'"
                                    >
                                        {{ $t("title-tab-product") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="activeTab == 'ສິ່ງປຸກສ້າງ'"
                                    >
                                        {{ $t("title-tab-building") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="
                                            activeTab ==
                                            'ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ'
                                        "
                                    >
                                        {{ $t("title-asset-declaration-form") }}
                                    </h5>
                                    <h5
                                        class="card-title mb-0"
                                        v-if="
                                            activeTab ==
                                            'ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ'
                                        "
                                    >
                                        {{
                                            $t(
                                                "title-compensation-confirmation-form"
                                            )
                                        }}
                                    </h5>
                                </div>
                                <div class="col-sm-auto">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <div
                                            v-if="
                                                activeTab !==
                                                    'ສະຫຼຸບລວມມູນຄ່າ' &&
                                                activeTab !==
                                                    'ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ' &&
                                                activeTab !==
                                                    'ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ'
                                            "
                                        >
                                            <!-- v-if="
                                                (authNew &&
                                                    activeTab !==
                                                        'ທີ່ດິນຖືກຜົນກະທົບ' &&
                                                    activeTab !==
                                                        'ສິ່ງປຸກສ້າງ') ||
                                                !landFilterData.length >
                                                    0 ||
                                                !buildingFilterData.length >
                                                    0
                                            " -->
                                            <button
                                                v-if="authNew"
                                                id="new-button"
                                                type="button"
                                                class="btn btn-info add-btn"
                                                @click="newRecord"
                                            >
                                                <i
                                                    class="ri-add-line align-bottom me-2"
                                                ></i>
                                                <!-- <span v-if="$i18n.locale == 'en'">Add New</span>
                                                <span v-else>ເພີ່ມລາຍການໃໝ່</span> -->
                                                {{ $t("add-new") }}
                                            </button>
                                            <button
                                                v-if="
                                                    authNew &&
                                                    activeTab ==
                                                        'ທີ່ດິນຖືກຜົນກະທົບ' &&
                                                    landFilterData.length > 0
                                                "
                                                id="new-building-button"
                                                type="button"
                                                class="btn btn-info add-btn d-none"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                            >
                                                <i
                                                    class="ri-add-line align-bottom me-2"
                                                ></i>
                                                {{ $t("add-new") }}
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
                                                            class="ri-map-line align-bottom me-2 text-muted"
                                                        ></i>
                                                        {{ $t("land") }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        id="menu-2"
                                                        href="javascript:void(0);"
                                                    >
                                                        <i
                                                            class="ri-map-2-line align-bottom me-2 text-muted"
                                                        ></i>
                                                        {{ $t("land-type") }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabs -->
                        <ul
                            class="nav nav-tabs nav-tabs-custom nav-danger mb-0 border-0 d-print-none"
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
                                    @click="onTabSelected('ສະຫຼຸບລວມມູນຄ່າ')"
                                >
                                    <!-- ສະຫຼຸບລວມມູນຄ່າ -->
                                    {{ $t("tab-summary") }}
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
                                    @click="onTabSelected('ທີ່ດິນຖືກຜົນກະທົບ')"
                                >
                                    <!-- ທີ່ດິນຖືກຜົນກະທົບ -->
                                    {{ $t("tab-land") }}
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
                                    @click="
                                        onTabSelected('ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ')
                                    "
                                >
                                    <!-- ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ -->
                                    {{ $t("tab-tree") }}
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
                                    @click="onTabSelected('ຜົນຜະລິດເຂົ້າ')"
                                >
                                    <!-- ຜົນຜະລິດເຂົ້າ -->
                                    {{ $t("tab-product") }}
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
                                    @click="onTabSelected('ສິ່ງປຸກສ້າງ')"
                                >
                                    <!-- ສິ່ງປຸກສ້າງ -->
                                    {{ $t("tab-building") }}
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
                                    @click="
                                        onTabSelected(
                                            'ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ'
                                        )
                                    "
                                >
                                    <!-- ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ -->
                                    {{ $t("asset-declaration-form") }}
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a
                                    class="nav-link py-3"
                                    data-bs-toggle="tab"
                                    id="detail-tab6"
                                    href="#detail-content7"
                                    role="tab"
                                    aria-selected="false"
                                    tabindex="-1"
                                    @click="
                                        onTabSelected(
                                            'ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ'
                                        )
                                    "
                                >
                                    <!-- ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ -->
                                    {{ $t("compensation-confirmation-form") }}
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
                                        :rowData="summaryTotal"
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
                                <div class="mt-5" v-if="isFetchLoading">
                                    <loading />
                                </div>
                                <div v-else>
                                    <div class="ag-custom-grid pb-1">
                                        <ag-grid-vue
                                            class="ag-theme-quartz"
                                            style="height: 202px"
                                            animateRows="false"
                                            rowSelection="single"
                                            :columnDefs="filterColDefs2"
                                            :rowData="landFilterData"
                                            :defaultColDef="defaultColDef"
                                            :suppressMenuHide="false"
                                            :suppressCellFocus="true"
                                            @cellDoubleClicked="viewAttachment"
                                        ></ag-grid-vue>
                                    </div>
                                    <div
                                        v-if="landDetailFilterData?.length > 0"
                                    >
                                        <div class="card-body mt-4 pb-2">
                                            <div
                                                class="row align-items-center gy-3"
                                            >
                                                <h5 class="card-title">
                                                    {{
                                                        $t(
                                                            "type-of-land-affected"
                                                        )
                                                    }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="ag-custom-grid pb-1">
                                            <ag-grid-vue
                                                class="ag-theme-quartz"
                                                style="
                                                    height: calc(
                                                        100vh - 31.5rem
                                                    );
                                                "
                                                animateRows="false"
                                                rowSelection="single"
                                                :columnDefs="filterColDefs"
                                                :rowData="filterData"
                                                :defaultColDef="defaultColDef"
                                                :suppressMenuHide="false"
                                                :suppressCellFocus="true"
                                            ></ag-grid-vue>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ -->
                            <div
                                class="tab-pane"
                                id="detail-content3"
                                role="tabpanel"
                            >
                                <div v-if="isFetchLoading">
                                    <loading />
                                </div>
                                <div v-else>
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
                                        ></ag-grid-vue>
                                    </div>
                                </div>
                            </div>
                            <!-- ຜົນຜະລິດເຂົ້າ -->
                            <div
                                class="tab-pane"
                                id="detail-content4"
                                role="tabpanel"
                            >
                                <div v-if="isFetchLoading">
                                    <loading />
                                </div>
                                <div v-else>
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
                                        ></ag-grid-vue>
                                    </div>
                                </div>
                            </div>
                            <!-- ສິ່ງປຸກສ້າງ -->
                            <div
                                class="tab-pane"
                                id="detail-content5"
                                role="tabpanel"
                            >
                                <div v-if="isFetchLoading">
                                    <loading />
                                </div>
                                <div v-else>
                                    <div class="ag-custom-grid pb-1">
                                        <ag-grid-vue
                                            class="ag-theme-quartz"
                                            style="height: 202px"
                                            animateRows="false"
                                            rowSelection="single"
                                            :columnDefs="filterColDefs2"
                                            :rowData="buildingFilterData"
                                            :defaultColDef="defaultColDef"
                                            :suppressMenuHide="false"
                                            :suppressCellFocus="true"
                                            @cellDoubleClicked="viewAttachment"
                                        ></ag-grid-vue>
                                    </div>
                                    <div
                                        v-if="landDetailFilterData?.length > 0"
                                    >
                                        <div class="card-body mt-4 pb-2">
                                            <div
                                                class="row align-items-center gy-3"
                                            >
                                                <h5 class="card-title">
                                                    {{
                                                        $t(
                                                            "construction-item-details"
                                                        )
                                                    }}
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="ag-custom-grid pb-1">
                                            <ag-grid-vue
                                                class="ag-theme-quartz"
                                                style="
                                                    height: calc(
                                                        100vh - 31.5rem
                                                    );
                                                "
                                                animateRows="false"
                                                rowSelection="single"
                                                :columnDefs="filterColDefs"
                                                :rowData="filterData"
                                                :defaultColDef="defaultColDef"
                                                :suppressMenuHide="false"
                                                :suppressCellFocus="true"
                                            ></ag-grid-vue>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ -->
                            <div
                                class="d-flex justify-content-end align-items-center p-4"
                            >
                                <button
                                    @click="printAssetForm()"
                                    class="btn btn-primary"
                                >
                                    <i
                                        class="ri-printer-fill text-white fs-16"
                                    ></i
                                    >&nbsp;&nbsp;{{ $t("print") }}
                                </button>
                            </div>

                            <div
                                class="tab-pane"
                                id="detail-content6"
                                role="tabpanel"
                            >
                                <div
                                    class="overflow-auto"
                                    style="height: calc(100vh - 15rem)"
                                >
                                    <div id="print-area-asset-form">
                                        <div
                                            class="card-header border-bottom-0 pt-2"
                                        >
                                            <div
                                                class="row justify-content-center"
                                            >
                                                <div class="col-lg-12">
                                                    <div
                                                        class="row align-items-center"
                                                    >
                                                        <img
                                                            class="mx-auto mb-2"
                                                            src="/public/assets/images/xtppl_logo.png"
                                                            alt=""
                                                            style="
                                                                width: auto;
                                                                height: 84px;
                                                            "
                                                        />
                                                    </div>
                                                    <div class="text-center">
                                                        <h5 class="mb-3">
                                                            {{ $t("xtppl") }}
                                                        </h5>
                                                        <h6 class="mb-3">
                                                            {{
                                                                $t(
                                                                    "xtppl-summary-docs"
                                                                )
                                                            }}
                                                        </h6>
                                                        <p>
                                                            ເລີ່ມເກັບກຳຂໍ້ມູນຈາກວັນທີ
                                                            .........../........../...............
                                                            ຫາ
                                                            .........../........../...............
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <!-- ຊື່ຜູ້ຖືກຜົນກະທົບ -->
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
                                                            <!-- ຊື່ ແລະ ນາມສະກຸນ ຜູ້ທີ່ຖືກກະທົບ -->
                                                            {{
                                                                $t(
                                                                    "affected-person"
                                                                )
                                                            }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                            colspan="2"
                                                        >
                                                            {{
                                                                $t(
                                                                    "interviewee"
                                                                )
                                                            }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                            rowspan="2"
                                                        >
                                                            {{ $t("data-id") }}
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-light">
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            {{ $t("fullname") }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            {{
                                                                $t(
                                                                    "relationship"
                                                                )
                                                            }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="ps-2">
                                                            1.
                                                            <span
                                                                class="ps-2"
                                                                >{{
                                                                    affectedForm.affected_fullname_1st
                                                                }}</span
                                                            >
                                                        </td>
                                                        <td class="ps-2">
                                                            1.
                                                            <span
                                                                class="ps-2"
                                                                >{{
                                                                    affectedForm.interviewee_1st
                                                                }}</span
                                                            >
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.relationship_1st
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
                                                            <span
                                                                class="ps-1"
                                                                >{{
                                                                    affectedForm.affected_fullname_2nd
                                                                }}</span
                                                            >
                                                        </td>
                                                        <td class="ps-2">
                                                            2.
                                                            <span
                                                                class="ps-1"
                                                                >{{
                                                                    affectedForm.interviewee_2nd
                                                                }}</span
                                                            >
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.relationship_2nd
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <!-- ຂໍ້ມູນຄົວເຮືອນ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        I.
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        {{
                                                            $t(
                                                                "basic-family-info"
                                                            )
                                                        }}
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
                                                            {{ $t("no.") }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            {{
                                                                $t(
                                                                    "household-data-list"
                                                                )
                                                            }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            {{
                                                                $t(
                                                                    "detail-content"
                                                                )
                                                            }}
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            {{
                                                                $t(
                                                                    "more-info-remark"
                                                                )
                                                            }}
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
                                                            {{
                                                                $t("census-no")
                                                            }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_census_no
                                                            }}
                                                        </td>
                                                        <td
                                                            class="ps-2 text-center align-middle"
                                                            rowspan="7"
                                                        >
                                                            {{
                                                                affectedForm.residence_note
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            2
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("house-no") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_house_no
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            3
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("unit") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_house_unit
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            4
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("village") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_village
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            5
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("district") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_district
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            6
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("province") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_province
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            7
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                $t(
                                                                    "phone-number"
                                                                )
                                                            }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.phone_no
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        II.
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        {{
                                                            $t(
                                                                "calculate-compensation"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- ແຕ້ມຮູບແບບຜັງປະກອບ -->
                                            <div
                                                class="d-flex align-items-center"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.1
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        {{
                                                            $t(
                                                                "draw-schematic-diagram"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- <div>ແຜນທີ່</div> -->
                                            <div class="col">
                                                <div class="card">
                                                    <div
                                                        class="card-body"
                                                        style="
                                                            height: 18rem;
                                                            width: 100%;
                                                        "
                                                    ></div>
                                                </div>
                                            </div>
                                            <!-- ຄິດໄລ່ຊົດເຊີຍທີ່ດິນ -->
                                            <div
                                                class="d-flex align-items-center mt-4 break-page"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.2
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        {{
                                                            $t("calc-comp-land")
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-code"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-dt-code"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-category"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-location"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "land-title-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "affected-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "pay-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "affected-area-m2"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in landDetailFilterData"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.land_code
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.land_dt_code
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.land_category
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.land_type
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.location
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.docs_type
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.com_type
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.pay_type
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.affected_area
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="11"
                                                                class="fw-bold"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        landTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ຄິດໄລ່ຊົດເຊີຍຕົ້ນໄມ້ກະສິກໍາ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.3
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        {{
                                                            $t(
                                                                "calc-comp-tree-agriculture"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "tree-cate"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "tree-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{ $t("type") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{ $t("unit") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{ $t("qty") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category.startsWith(
                                                                        'ຕົ້ນໄມ້ກະສິກຳ'
                                                                    )
                                                            )"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.category
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ item.item }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.type }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.unit }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.qty
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category.startsWith(
                                                                        'ຕົ້ນໄມ້ກະສິກຳ'
                                                                    )
                                                            ).length > 0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="7"
                                                                class="fw-bold"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        agriculturalTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="9"
                                                                class="fw-medium text-center text-danger text-danger"
                                                            >
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ປະເພດຕົໍ້ນໄມ້ອຸດສະຫະກໍາ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.4
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ຄິດໄລ່ຊົດເຊີຍປະເພດຕົ້ນໄມ້ອຸດສາຫະກຳ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-tree-industry"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ໝວດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-cate"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດ -->
                                                                {{ $t("type") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຫົວໜ່ວຍ -->
                                                                {{ $t("unit") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຈຳນວນ -->
                                                                {{ $t("qty") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຄາ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ຕົ້ນໄມ້ອຸດສາຫະກຳ'
                                                            )"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.category
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ item.item }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.type }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.unit }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.qty
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ຕົ້ນໄມ້ອຸດສາຫະກຳ'
                                                            ).length > 0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="7"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມມູນຄ່າລາຍການທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        industrialTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="9"
                                                                class="fw-medium text-center text-danger text-danger"
                                                            >
                                                                <!-- ບໍ່ມີລາຍການ -->
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ປະເພດພືດທາດແປ້ງ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.5
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ຄິດໄລ່ຊົດເຊີຍປະເພດພືດທາດແປ້ງ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-starch-plant"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ໝວດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-cate"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດ -->
                                                                {{ $t("type") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຫົວໜ່ວຍ -->
                                                                {{ $t("unit") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຈຳນວນ -->
                                                                {{ $t("qty") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຄາ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ພືດທາດແປ້ງ'
                                                            )"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.category
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ item.item }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.type }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.unit }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.qty
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ພືດທາດແປ້ງ'
                                                            ).length > 0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="7"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມມູນຄ່່າລາຍການທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        starchPlantTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="9"
                                                                class="fw-medium text-center text-danger text-danger"
                                                            >
                                                                <!-- ບໍ່ມີລາຍການຂໍ້ມູນ -->
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ປະເພດໄມ້ປ່ອງ ໂກນເຜ ີ່ງ ແລະ ພືດລົໍ້ມລຸກຊະນິດອືີ່ນໆ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.6
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ຄິດໄລ່ຊົດເຊີຍປະເພດໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກຊະນິດອື່ນໆ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-bamboo-woody-plant"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ໝວດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-cate"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດຕົ້ນໄມ້ -->
                                                                {{
                                                                    $t(
                                                                        "tree-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດ -->
                                                                {{ $t("type") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຫົວໜ່ວຍ -->
                                                                {{ $t("unit") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຈຳນວນ -->
                                                                {{ $t("qty") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຄາ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ'
                                                            )"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.category
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ item.item }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.type }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.unit }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.qty
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            treePlantFilterData.filter(
                                                                (e) =>
                                                                    e.category ==
                                                                    'ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ'
                                                            ).length > 0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="7"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມມູນຄ່າລາຍການທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        bambooOtherTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="9"
                                                                class="fw-medium text-center text-danger"
                                                            >
                                                                <!-- ບໍ່ມີລາຍການຂໍ້ມູນ -->
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ຜົນຜະລິດເຂົ້າ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.7
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ຄິດໄລ່ຊົດເຊີຍຜົນຜະລິດເຂົ້າ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-rice-produce"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດຜົນຜະລິດ-->
                                                                {{
                                                                    $t(
                                                                        "rice-field"
                                                                    )
                                                                }}
                                                            </th>
                                                            <!-- <th
                                                            scope="col"
                                                            class="text-center align-middle text-wrap"
                                                        >
                                                            {{
                                                                $t(
                                                                    "yield-ton-ha-year"
                                                                )
                                                            }}
                                                        </th> -->
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ໄລ່ຍະຟື້ນຟູ (ປີ) -->
                                                                {{
                                                                    $t(
                                                                        "recovery-period-year"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ເນື້ອທີ່ (ມ2) -->
                                                                {{
                                                                    $t(
                                                                        "actual-area-m2"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ເນື້ອທີ່ (ເຮັກຕາ) -->
                                                                ຜົນຜະລິດຕົວຈິງ
                                                                (ໂຕນ)
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຄາເຂົ້າ (ກີບ/ໂຕນ) -->
                                                                {{
                                                                    $t(
                                                                        "rice-price-ton"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in riceProductFilterData"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.rice_field
                                                                }}
                                                            </td>
                                                            <!-- <td class="text-center">
                                                            {{
                                                                item.yield_ton_ha_year
                                                            }}
                                                        </td> -->
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{
                                                                    item.recovery_period_year
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.actual_area_m2
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    parseFloat(
                                                                        item.yield_ton_year
                                                                    ).toFixed(4)
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.rice_price_ton
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            riceProductFilterData.length >
                                                            0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="6"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມມູນຄ່າລາຍການທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        riceProductTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="8"
                                                                class="fw-medium text-center text-danger"
                                                            >
                                                                <!-- ບໍ່ມີລາຍການຂໍ້ມູນ -->
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <!-- ສິ່ງປຸກສ້າງ -->
                                            <div
                                                class="d-flex align-items-center mt-4"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        2.8
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ຄິດໄລ່ຊົດເຊີຍປະເພດສິ່ງປຸກສ້າງ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-building"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ປະເພດສິ່ງປຸກສ້າງ -->
                                                                {{
                                                                    $t(
                                                                        "build-type"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຍການສິ່ງປຸກສ້າງ -->
                                                                {{
                                                                    $t(
                                                                        "title-tab-building"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຫົວໜ່ວຍ -->
                                                                {{ $t("unit") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ຈຳນວນ -->
                                                                {{ $t("qty") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຄາ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-price"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="(
                                                                item, index
                                                            ) in buildingDetailFilterData"
                                                            :key="index"
                                                        >
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ index + 1 }}
                                                            </td>
                                                            <td>
                                                                {{
                                                                    item.building_type
                                                                }}
                                                            </td>
                                                            <td>
                                                                {{ item.item }}
                                                            </td>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                {{ item.unit }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                                v-if="
                                                                    item.unit ==
                                                                    [
                                                                        'ມຍ',
                                                                        'ຊຸດ',
                                                                        'ຂຸມ',
                                                                        'ຈຸດ',
                                                                        'ເສົາ',
                                                                        'ລຳ',
                                                                        'ຫຼັກ',
                                                                        'ແຜ່ນ',
                                                                        'ຕີນ',
                                                                        'ໂຕ',
                                                                    ]
                                                                "
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.length_m
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                                v-if="
                                                                    item.unit ==
                                                                    'ມ2'
                                                                "
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.area_m2
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                                v-if="
                                                                    item.unit ==
                                                                    'ມ3'
                                                                "
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.volume_m3
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.length_m
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.unit_price
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        item.amount
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        v-if="
                                                            buildingDetailFilterData.length >
                                                            0
                                                        "
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="6"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມມູນຄ່າລາຍການທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-amount"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        buildingTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                    <tfoot
                                                        v-else
                                                        class="border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="8"
                                                                class="fw-medium text-center text-danger"
                                                            >
                                                                <!-- ບໍ່ມີລາຍການຂໍ້ມູນ -->
                                                                {{
                                                                    $t(
                                                                        "no-items"
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>

                                            <!-- ສັງລວມມູນຄ່າການຊົດເຊີຍທັງໝົດ -->
                                            <div
                                                class="d-flex align-items-center mt-4 break-page"
                                            >
                                                <div>
                                                    <p class="mb-1 fw-bold">
                                                        III.
                                                    </p>
                                                </div>
                                                <div class="ms-3">
                                                    <p class="mb-1 fw-semibold">
                                                        <!-- ລວມມູນຄ່າການຊົດເຊີຍທັງໝົດ -->
                                                        {{
                                                            $t(
                                                                "calc-comp-summarize-total"
                                                            )
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຍການ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-item"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                1
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍທີ່ດິນຖືກຜົນກະທົບ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-land-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        landTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                2
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດຕົ້ນໄມ້ກະສິກຳ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-tree-agri-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        agriculturalTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                3
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດຕົ້ນໄມ້ອຸດສາຫະກຳ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-tree-indus-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        industrialTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                4
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດພືດທາດແປ້ງ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-starch-plant-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        starchPlantTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                5
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດໄມ້ປ່ອງ ໂກນເຜີ່ງ ແລະ ພືດລົ້ມລຸກຊະນິດອື່ນໆ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-bamboo-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        bambooOtherTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                6
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍຜົນຜະລິດເຂົ້າ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-rice-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        riceProductTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                7
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດສິ່ງປຸກສ້າງ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-build-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        buildingTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="2"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມການຊົດເຊີຍທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-calc-compensation"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        landTotal +
                                                                            agriculturalTotal +
                                                                            industrialTotal +
                                                                            starchPlantTotal +
                                                                            bambooOtherTotal +
                                                                            riceProductTotal +
                                                                            buildingTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <p>
                                                    ມູນຄ່າທັງໝົດເປັນຕົວໜັງສື:
                                                    <span class="fw-bold">{{
                                                        totalNumber2word()
                                                    }}</span>
                                                </p>
                                                <!-- <p>
                                                    ຂ້າພະເຈົ້າຂໍຢັ້ງຢືນວ່າ
                                                    ຈຳນວນເງິນທີ່ທາງໂຄງການຊົດເຊີຍໃຫ້ແມ່ນຖືກຕ້ອງຕາມການຂື້ນທະບຽນຊັບສິນທີ່ຖືກຜົນກະທົບທັງໝົດຕາມຫົວໜ່ວຍລາຄາຊົດເຊີຍທີ່ໄດ້ກຳນົດໄວ້ໃນຂໍ້ຕົກລົງສະບັບທີ:
                                                    .........................................
                                                </p>
                                                <p>
                                                    ວັນທີ່ໄດ້ຮັບເງິນຊົດເຊີຍ
                                                    ............../............../.....................
                                                </p> -->
                                                <p>
                                                    ໝາຍເຫດ:
                                                    ຂໍ້ມູນລາຍລະອຽດເບິ່ງເອກະສານຄັດຕິດມາພ້ອມນີ້
                                                </p>
                                                <p>
                                                    ການຊົດເຊີຍອີງຕາມຂໍ້ຕົກລົງຂອງທ່ານເຈົ້າແຂວງ
                                                    {{ $t("province") }}
                                                    {{
                                                        affectedForm.residence_province
                                                    }}
                                                    ສະບັບເລກທີ 834/ຈຂ.ສວ,
                                                    ລົງວັນທີ 3 ມິຖຸນາ 2025
                                                </p>
                                                <p>
                                                    ຂໍ້ມູນຊັບສິນ ແລະ
                                                    ມູນຄ່າຊົດເຊີຍຂ້າງເທິງນີ້
                                                    ແມ່ນໄດ້ອ່ານຜ່ານເຈົ້າຂອງຊັບສິນ
                                                    ແລະ
                                                    ໄດ້ຕົກລົງເຫັນດີເປັນເອກະພາບກັນແລ້ວ.
                                                    ດັ່ງນັ້ນ,
                                                    ຈິ່ງໄດ້ເຮັດເອກະສານສະບັບນີ້ໄວ້ເພື່ອເປັນຫຼັກຖານ
                                                    ແລະ
                                                    ມີຜົນສັກສິດນຳໃຊ້ໄດ້ນັບແຕ່ມື້ລົງລາຍເຊັນເປັນຕົ້ນໄປ.
                                                </p>
                                            </div>
                                            <div class="mt-3">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ພະແນກສັງຄົມ ແລະ
                                                            ສິ່ງແວດລ້ອມ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຜູ້ກວດກາ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຜູ້ຄິດໄລ່
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ນາຍບ້ານ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ວິຊາການຊີ້ນຳພາກສະໜາມເມືອງ/ແຂວງ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ນາຍບ້ານ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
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
                            <!-- ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ -->
                            <div
                                class="d-flex justify-content-end align-items-center p-1"
                            >
                                <button
                                    @click="printCompensationForm()"
                                    class="btn btn-success"
                                >
                                    <i
                                        class="ri-printer-fill text-white fs-16"
                                    ></i
                                    >&nbsp;&nbsp;{{ $t("print") }}
                                </button>
                            </div>

                            <div
                                class="tab-pane"
                                id="detail-content7"
                                role="tabpanel"
                            >
                                <div
                                    class="overflow-auto"
                                    style="height: calc(100vh - 15rem)"
                                >
                                    <div id="print-area-compensation-form">
                                        <div
                                            class="card-header border-bottom-0"
                                        >
                                            <div
                                                class="row justify-content-center"
                                            >
                                                <div
                                                    class="row align-items-center"
                                                >
                                                    <img
                                                        class="mx-auto mb-2"
                                                        src="/public/assets/images/laos.png"
                                                        alt=""
                                                        style="
                                                            width: auto;
                                                            height: 74px;
                                                        "
                                                    />
                                                </div>
                                                <div class="text-center">
                                                    <h6>
                                                        ສາທາລະນະລັດ ປະຊາທິປະໄຕ
                                                        ປະຊາຊົນລາວ
                                                    </h6>
                                                    <h6>
                                                        ສັນຕິພາບ ເອກະລາດ
                                                        ປະຊາທິປະໄຕ ເອກະພາບ
                                                        ວັດທະນະຖາວອນ
                                                    </h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <img
                                                    class="mb-1"
                                                    src="/public/assets/images/xtppl-thermal-logo.png"
                                                    alt=""
                                                    style="
                                                        width: auto;
                                                        height: 45px;
                                                    "
                                                />
                                            </div>
                                            <div class="row text-center">
                                                <h4>ໃບຢັ້ງຢືນ</h4>
                                                <h6>
                                                    ການຮັບເງິນຄ່າຊົດເຊີຍຜົນກະທົບຈາກການກໍ່ສ້າງສາຍສົ່ງໄຟຟ້າແຮງສູງ
                                                    500 ກິໂລໂວ່ນ (XTPPL)
                                                </h6>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <!-- ຂໍ້ມູນລາຍລະອຽດຄອບຄົວ -->
                                            <table
                                                class="table table-hover table-responsive table-sm"
                                            >
                                                <thead>
                                                    <tr class="bg-light">
                                                        <th
                                                            scope="col"
                                                        >
                                                            ລຳດັບ
                                                        </th>
                                                        <th
                                                            scope="col"
                                                        >
                                                            ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ/ຜູ້ໃຫ້ສຳພາດ
                                                        </th>
                                                        <th
                                                            scope="col"
                                                        >
                                                            ລາຍລະອຽດ/ເນື້ອໃນ
                                                        </th>
                                                        <th
                                                            scope="col"
                                                            class="text-center align-middle"
                                                        >
                                                            ຮູບພາບ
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
                                                            ລະຫັດຄົວເຮືອນ
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.data_id
                                                            }}
                                                        </td>
                                                        <td
                                                            class="ps-2 text-center align-middle"
                                                            rowspan="7"
                                                        >
                                                            ສະແດງຮູບພາບ
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            2
                                                        </td>
                                                        <td class="ps-2">
                                                            ຊື່ຜົວ
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.interviewee_1st
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            3
                                                        </td>
                                                        <td class="ps-2">
                                                            ຊື່ເມຍ
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.interviewee_2nd
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            4
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("village") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_village
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            5
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("district") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_district
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            6
                                                        </td>
                                                        <td class="ps-2">
                                                            {{ $t("province") }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.residence_province
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <!-- <tr>
                                                        <td
                                                            class="ps-2 text-center"
                                                        >
                                                            7
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                $t(
                                                                    "phone-number"
                                                                )
                                                            }}
                                                        </td>
                                                        <td class="ps-2">
                                                            {{
                                                                affectedForm.phone_no
                                                            }}
                                                        </td>
                                                    </tr> -->
                                                </tbody>
                                            </table>
                                            <!-- ສັງລວມມູນຄ່າການຊົດເຊີຍທັງໝົດ -->
                                            <div
                                                class="d-flex align-items-center mt-2"
                                            >
                                                <p class="mb-1 fw-semibold">
                                                    <!-- ລວມມູນຄ່າການຊົດເຊີຍທັງໝົດ -->
                                                    {{
                                                        $t(
                                                            "calc-comp-summarize-total"
                                                        )
                                                    }}
                                                </p>
                                            </div>
                                            <div class="table-responsive">
                                                <table
                                                    class="table align-middle table-bordered table-sm table-nowrap border-dark mb-0"
                                                >
                                                    <thead>
                                                        <tr class="bg-light">
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle"
                                                                style="
                                                                    width: 50px;
                                                                "
                                                            >
                                                                <!-- ລຳດັບ -->
                                                                {{ $t("no.") }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ລາຍການ -->
                                                                {{
                                                                    $t(
                                                                        "sub-table-head-item"
                                                                    )
                                                                }}
                                                            </th>
                                                            <th
                                                                scope="col"
                                                                class="text-center align-middle text-wrap"
                                                            >
                                                                <!-- ມູນຄ່າ -->
                                                                {{
                                                                    $t("amount")
                                                                }}
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                1
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍທີ່ດິນຖືກຜົນກະທົບ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-land-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        landTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                2
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດຕົ້ນໄມ້ກະສິກຳ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-tree-agri-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        agriculturalTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                3
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດຕົ້ນໄມ້ອຸດສາຫະກຳ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-tree-indus-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        industrialTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                4
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດພືດທາດແປ້ງ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-starch-plant-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        starchPlantTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                5
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດໄມ້ປ່ອງ ໂກນເຜີ່ງ ແລະ ພືດລົ້ມລຸກຊະນິດອື່ນໆ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-bamboo-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        bambooOtherTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                6
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍຜົນຜະລິດເຂົ້າ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-rice-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        riceProductTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td
                                                                class="text-center"
                                                            >
                                                                7
                                                            </td>
                                                            <td>
                                                                <!-- ຄ່າຊົດເຊີຍປະເພດສິ່ງປຸກສ້າງ -->
                                                                {{
                                                                    $t(
                                                                        "calc-comp-build-value"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        buildingTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot
                                                        class="table-light border border-dark"
                                                    >
                                                        <tr>
                                                            <td
                                                                colspan="2"
                                                                class="fw-bold"
                                                            >
                                                                <!-- ລວມການຊົດເຊີຍທັງໝົດ -->
                                                                {{
                                                                    $t(
                                                                        "total-calc-compensation"
                                                                    )
                                                                }}
                                                            </td>
                                                            <td
                                                                class="fw-bold text-end"
                                                            >
                                                                {{
                                                                    store.numInt(
                                                                        landTotal +
                                                                            agriculturalTotal +
                                                                            industrialTotal +
                                                                            starchPlantTotal +
                                                                            bambooOtherTotal +
                                                                            riceProductTotal +
                                                                            buildingTotal
                                                                    )
                                                                }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <p>
                                                    ມູນຄ່າທັງໝົດເປັນຕົວໜັງສື:
                                                    <span class="fw-bold">{{
                                                        totalNumber2word()
                                                    }}</span>
                                                </p>
                                                <p>
                                                    ຂ້າພະເຈົ້າຂໍຢັ້ງຢືນວ່າ
                                                    ຈຳນວນເງິນທີ່ທາງໂຄງການຊົດເຊີຍໃຫ້ແມ່ນຖືກຕ້ອງຕາມການຂື້ນທະບຽນຊັບສິນທີ່ຖືກຜົນກະທົບທັງໝົດຕາມຫົວໜ່ວຍລາຄາຊົດເຊີຍທີ່ໄດ້ກຳນົດໄວ້ໃນຂໍ້ຕົກລົງສະບັບທີ:
                                                    .........................................
                                                </p>
                                                <p>
                                                    ວັນທີ່ໄດ້ຮັບເງິນຊົດເຊີຍ
                                                    ............../............../.....................
                                                </p>
                                                <!-- <p>
                                                    ໝາຍເຫດ:
                                                    ຂໍ້ມູນລາຍລະອຽດເບິ່ງເອກະສານຄັດຕິດມາພ້ອມນີ້
                                                </p>
                                                <p>
                                                    ການຊົດເຊີຍອີງຕາມຂໍ້ຕົກລົງຂອງທ່ານເຈົ້າແຂວງ
                                                    {{ $t("province") }}
                                                    {{
                                                        affectedForm.residence_province
                                                    }}
                                                    ສະບັບເລກທີ 834/ຈຂ.ສວ,
                                                    ລົງວັນທີ 3 ມິຖຸນາ 2025
                                                </p>
                                                <p>
                                                    ຂໍ້ມູນຊັບສິນ ແລະ
                                                    ມູນຄ່າຊົດເຊີຍຂ້າງເທິງນີ້
                                                    ແມ່ນໄດ້ອ່ານຜ່ານເຈົ້າຂອງຊັບສິນ
                                                    ແລະ
                                                    ໄດ້ຕົກລົງເຫັນດີເປັນເອກະພາບກັນແລ້ວ.
                                                    ດັ່ງນັ້ນ,
                                                    ຈິ່ງໄດ້ເຮັດເອກະສານສະບັບນີ້ໄວ້ເພື່ອເປັນຫຼັກຖານ
                                                    ແລະ
                                                    ມີຜົນສັກສິດນຳໃຊ້ໄດ້ນັບແຕ່ມື້ລົງລາຍເຊັນເປັນຕົ້ນໄປ.
                                                </p> -->
                                            </div>
                                            <div class="mt-3">
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຢັ້ງຢືນໂດຍນາຍບ້ານ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຢັ້ງຢືນໂດຍວິຊາການພາກລັດ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຜູ້ມອບເງິນ(ບໍລິສັດ)
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ເຈົ້າຂອງຊັບສິນ
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col"></div>
                                                    <div class="col">
                                                        <p
                                                            class="text-center fw-bold fs-14"
                                                        >
                                                            ຄະນະກອງເລຂາ(RMU)
                                                        </p>
                                                        <div class="card">
                                                            <div
                                                                style="
                                                                    border: 1px
                                                                        solid
                                                                        black;
                                                                    width: 100%;
                                                                    height: 10rem;
                                                                "
                                                            ></div>
                                                        </div>
                                                    </div>
                                                    <div class="col"></div>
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
        </div>
    </div>

    <!-- Affected Name Modal  -->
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
                        {{ $t("add-affected-data-modal") }}
                    </h5>
                    <h5 v-if="action == 'update'" class="modal-title">
                        {{ $t("edit-affected-data-modal") }}
                        {{ affectedForm.affected_fullname_1st }}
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
                                href="#affected-modal-cont1"
                                role="tab"
                                aria-selected="true"
                                >{{ $t("affected-info-modal") }}</a
                            >
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link"
                                id="affected-modal-tab2"
                                data-bs-toggle="tab"
                                href="#affected-modal-cont2"
                                role="tab"
                                aria-selected="true"
                                >{{ $t("current-bank-tab") }}</a
                            >
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link"
                                id="affected-modal-tab3"
                                data-bs-toggle="tab"
                                href="#affected-modal-cont3"
                                role="tab"
                                aria-selected="true"
                                >{{ $t("attach-file-modal") }}</a
                            >
                        </li>
                    </ul>
                </div>
                <div class="modal-body">
                    <div class="tab-content">
                        <div
                            class="tab-pane active show"
                            id="affected-modal-cont1"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-xl-2 col-lg-3 mb-3 mb-xl-0">
                                    <div
                                        class="d-flex justify-content-center align-items-center h-100"
                                    >
                                        <img
                                            class="avatar-xl rounded-circle material-shadow cursor-pointer border"
                                            :src="displayPhoto"
                                            alt=""
                                            @click="newPhoto"
                                            title="Choose Photo"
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
                                <div class="col-xl-10 col-lg-9">
                                    <div class="row g-3">
                                        <div class="col-xl-4">
                                            <div class="row g-3">
                                                <div
                                                    class="col-xl-12 col-lg-6 col-6"
                                                >
                                                    <label class="form-label"
                                                        >{{
                                                            $t(
                                                                "affected-person-1"
                                                            )
                                                        }}
                                                        <span
                                                            class="text-danger"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('fullname')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.affected_fullname_1st
                                                        "
                                                    />
                                                </div>
                                                <div
                                                    class="col-xl-12 col-lg-6 col-6"
                                                >
                                                    <label class="form-label">{{
                                                        $t("affected-person-2")
                                                    }}</label>
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('fullname')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.affected_fullname_2nd
                                                        "
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-8 col-lg-12">
                                            <div class="row g-3">
                                                <div
                                                    class="col-xl-6 col-lg-6 col-6"
                                                >
                                                    <label class="form-label"
                                                        >{{
                                                            $t("interviewees-1")
                                                        }}
                                                        <span
                                                            class="text-danger"
                                                            >*</span
                                                        >
                                                    </label>
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('fullname')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.interviewee_1st
                                                        "
                                                    />
                                                </div>
                                                <div
                                                    class="col-xl-6 col-lg-6 col-6"
                                                >
                                                    <label class="form-label"
                                                        >{{
                                                            $t("relationship-1")
                                                        }}
                                                        <span
                                                            class="text-danger"
                                                            >*</span
                                                        ></label
                                                    >
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('relationship-1')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.relationship_1st
                                                        "
                                                    />
                                                </div>
                                                <div
                                                    class="col-xl-6 col-lg-6 col-6"
                                                >
                                                    <label class="form-label"
                                                        >{{
                                                            $t("interviewees-2")
                                                        }}
                                                    </label>
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('fullname')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.interviewee_2nd
                                                        "
                                                    />
                                                </div>
                                                <div
                                                    class="col-xl-6 col-lg-6 col-6"
                                                >
                                                    <label class="form-label">{{
                                                        $t("relationship-2")
                                                    }}</label>
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        :placeholder="
                                                            $t('enter') +
                                                            $t('relationship-2')
                                                        "
                                                        v-model.trim="
                                                            affectedForm.relationship_2nd
                                                        "
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-lg-3">
                                    <label class="form-label"
                                        >{{ $t("affected-code") }}
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <div>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') +
                                                $t('affected-code')
                                            "
                                            v-model.trim="affectedForm.data_id"
                                        />
                                    </div>
                                    <!-- <div v-if="action == 'update'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="affectedForm.data_id"
                                            disabled
                                        />
                                    </div> -->
                                </div>
                                <div class="col-xl-10 col-lg-9">
                                    <div class="row g-3">
                                        <div class="col-xl-4 col-lg-4 col-6">
                                            <label class="form-label"
                                                >{{ $t("affected-province") }}
                                                <span class="text-danger"
                                                    >*</span
                                                ></label
                                            >
                                            <div>
                                                <multiselect
                                                    :searchable="false"
                                                    :searchStart="true"
                                                    :options="optProvince"
                                                    :placeholder="
                                                        $t('select') +
                                                        $t('prov')
                                                    "
                                                    v-model="
                                                        affectedForm.affected_province
                                                    "
                                                    @select="
                                                        affectedForm.affected_district =
                                                            null;
                                                        affectedForm.affected_village =
                                                            null;
                                                    "
                                                />
                                            </div>
                                            <!-- <div v-if="action == 'update'">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    v-model="
                                                        affectedForm.affected_province
                                                    "
                                                    disabled
                                                />
                                            </div> -->
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-6">
                                            <label class="form-label"
                                                >{{ $t("affected-district") }}
                                                <span class="text-danger"
                                                    >*</span
                                                ></label
                                            >
                                            <div>
                                                <multiselect
                                                    :searchable="true"
                                                    :searchStart="false"
                                                    :options="optDistrict"
                                                    :placeholder="
                                                        $t('select') +
                                                        $t('dist')
                                                    "
                                                    v-model="
                                                        affectedForm.affected_district
                                                    "
                                                    @select="
                                                        affectedForm.affected_village =
                                                            null
                                                    "
                                                />
                                            </div>
                                            <!-- <div v-if="action == 'update'">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    v-model="
                                                        affectedForm.affected_district
                                                    "
                                                    disabled
                                                />
                                            </div> -->
                                        </div>
                                        <div class="col-xl-4 col-lg-4">
                                            <label class="form-label"
                                                >{{ $t("affected-village") }}
                                                <span class="text-danger"
                                                    >*</span
                                                ></label
                                            >
                                            <multiselect
                                                :searchable="true"
                                                :searchStart="false"
                                                :options="optVillage"
                                                :placeholder="
                                                    $t('select') + $t('vill')
                                                "
                                                v-model="
                                                    affectedForm.affected_village
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-lg-3">
                                    <label class="form-label"
                                        >{{ $t("interview-date") }}
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <input
                                        type="text"
                                        id="interview-date"
                                        class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                        :placeholder="
                                            $t('select') + $t('interview-date')
                                        "
                                        v-model="affectedForm.interview_date"
                                    />
                                </div>
                                <div class="col-xl-10 col-lg-9">
                                    <div class="row g-3">
                                        <div class="col-xl-4 col-12">
                                            <label class="form-label"
                                                >{{ $t("interviewer") }}
                                                <span class="text-danger"
                                                    >*</span
                                                ></label
                                            >
                                            <multiselect
                                                mode="tags"
                                                :searchable="true"
                                                :searchStart="true"
                                                :close-on-select="false"
                                                :options="optInterviewer"
                                                :placeholder="
                                                    $t('select') +
                                                    $t('interviewer')
                                                "
                                                v-model="
                                                    affectedForm.interviewer
                                                "
                                            />
                                        </div>
                                        <div class="col-xl-8 col-12">
                                            <label class="form-label">{{
                                                $t("remark")
                                            }}</label>
                                            <textarea
                                                class="form-control"
                                                rows="1"
                                                :placeholder="
                                                    $t('enter') + $t('remark')
                                                "
                                                v-model.trim="
                                                    affectedForm.remark
                                                "
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="affected-modal-cont2"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-xl-3 col-lg-4">
                                    <label class="form-label"
                                        >{{ $t("affected-type") }}
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="true"
                                        :options="affectedTypeData"
                                        :placeholder="$t('select')"
                                        v-model="affectedForm.residence_note"
                                        @select="
                                            affectedForm.residence_province =
                                                null;
                                            affectedForm.residence_district =
                                                null;
                                            affectedForm.residence_village =
                                                null;
                                        "
                                    />
                                </div>
                                <div class="col-xl-3 col-lg-4 col-6">
                                    <div
                                        v-if="
                                            affectedForm.residence_note ==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label"
                                            >{{ $t("current-province") }}
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="false"
                                            :options="optProvince2"
                                            :placeholder="
                                                $t('select') + $t('prov')
                                            "
                                            v-model="
                                                affectedForm.residence_province
                                            "
                                            @select="
                                                affectedForm.residence_district =
                                                    null
                                            "
                                        />
                                    </div>
                                    <div
                                        v-if="
                                            affectedForm.residence_note !==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label">{{
                                            $t("current-province")
                                        }}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('current-province')
                                            "
                                            v-model.trim="
                                                affectedForm.residence_province
                                            "
                                            disabled
                                        />
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4 col-6">
                                    <div
                                        v-if="
                                            affectedForm.residence_note ==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label"
                                            >{{ $t("current-district") }}
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="false"
                                            :options="optDistrict2"
                                            :placeholder="
                                                $t('select') + $t('dist')
                                            "
                                            v-model="
                                                affectedForm.residence_district
                                            "
                                        />
                                    </div>
                                    <div
                                        v-if="
                                            affectedForm.residence_note !==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label">{{
                                            $t("current-district")
                                        }}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('current-district')
                                            "
                                            v-model.trim="
                                                affectedForm.residence_district
                                            "
                                            disabled
                                        />
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-4">
                                    <div
                                        v-if="
                                            affectedForm.residence_note ==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label"
                                            >{{ $t("current-village") }}
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('vill')
                                            "
                                            v-model.trim="
                                                affectedForm.residence_village
                                            "
                                        />
                                    </div>
                                    <div
                                        v-if="
                                            affectedForm.residence_note !==
                                            'ຢູ່ນອກບ້ານຖືກຜົນກະທົບ'
                                        "
                                    >
                                        <label class="form-label">{{
                                            $t("current-village")
                                        }}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="$t('current-village')"
                                            v-model.trim="
                                                affectedForm.residence_village
                                            "
                                            disabled
                                        />
                                    </div>
                                </div>
                                <div class="col-xl-2 col-lg-3">
                                    <label class="form-label"
                                        >{{ $t("census-no") }}
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('census-no')
                                        "
                                        v-model.trim="
                                            affectedForm.residence_census_no
                                        "
                                    />
                                </div>
                                <div class="col-xl-2 col-lg-3">
                                    <label class="form-label">{{
                                        $t("house-unit")
                                    }}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('house-unit')
                                        "
                                        v-model.trim="
                                            affectedForm.residence_house_unit
                                        "
                                    />
                                </div>
                                <div class="col-xl-2 col-lg-3">
                                    <label class="form-label">{{
                                        $t("house-no")
                                    }}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('house-no')
                                        "
                                        v-model.trim="
                                            affectedForm.residence_house_no
                                        "
                                    />
                                </div>
                                <div class="col-xl-6 col-lg-4 col-6">
                                    <label class="form-label">{{
                                        $t("phone-number")
                                    }}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('phone-number')
                                        "
                                        v-model.trim="affectedForm.phone_no"
                                    />
                                </div>
                                <div class="col-lg-4 col-12">
                                    <label class="form-label text-capitalize">
                                        {{ $t("bank_name") }}
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optBankName"
                                        :placeholder="$t('select')"
                                        v-model="affectedForm.bank_name"
                                    />
                                </div>
                                <div class="col-lg-4 col-6">
                                    <label class="form-label text-capitalize">
                                        {{ $t("account_name") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('account_name')
                                        "
                                        v-model="affectedForm.account_name"
                                    />
                                </div>
                                <div class="col-lg-4 col-6">
                                    <label class="form-label text-capitalize">
                                        {{ $t("account_no") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('account_no')
                                        "
                                        v-model="affectedForm.account_no"
                                    />
                                </div>
                            </div>
                        </div>
                        <div
                            class="tab-pane"
                            id="affected-modal-cont3"
                            role="tabpanel"
                        >
                            <div
                                v-if="authAffected.new"
                                class="card-header align-items-center d-flex border-0 mb-2"
                            >
                                <div class="flex-shrink-0">
                                    <button
                                        type="button"
                                        class="btn btn-soft-info btn-sm me-2"
                                        @click="newFile()"
                                    >
                                        <i
                                            class="ri-upload-2-fill me-1 align-bottom"
                                        ></i>
                                        {{ $t("upload") }}
                                    </button>
                                    <input
                                        class="d-none"
                                        ref="fileInput"
                                        type="file"
                                        multiple
                                        @change="addNewFile()"
                                    />
                                    <button
                                        type="button"
                                        class="btn btn-soft-success btn-sm"
                                        @click="multipleImg = true"
                                        v-if="multiplePhoto?.length > 0"
                                    >
                                        <i
                                            class="ri-image-line me-1 align-bottom"
                                        ></i>
                                        {{ $t("view-photo") }}
                                    </button>
                                </div>
                            </div>

                            <div
                                v-if="tempFile.length > 0"
                                class="table-responsive border"
                            >
                                <table
                                    class="table align-middle table-borderless table-nowrap mb-0 table-sm"
                                >
                                    <thead class="table-light">
                                        <tr>
                                            <th
                                                class="ps-3 fw-500"
                                                style="width: 40px"
                                            >
                                                #
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-name") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-type") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-size") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("action") }}
                                            </th>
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
                                                    <div
                                                        v-if="
                                                            item.note == 'new'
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
                                                            item.note !== 'new'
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
                            v-if="action == 'add'"
                            type="button"
                            class="btn btn-info"
                            :class="affectedFormValidate"
                            @click="addAffected"
                        >
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'update'"
                            type="button"
                            class="btn btn-primary"
                            :class="affectedFormValidate"
                            @click="updateAffected"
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
                            >{{ $t("cancel") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Land Modal -->
    <div
        class="modal fade"
        id="land_modal"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-modal="true"
        role="dialog"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div
                    id="land-modal-header"
                    class="modal-header p-3"
                    style="padding-left: 20px !important"
                >
                    <h5 id="land-modal-title" class="modal-title">
                        <!-- ເພີ່ມຂໍ້ມູນທີ່ດິນທີ່ຖືກຜົນກະທົບ -->
                        {{ $t("add-new-land-data") }}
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
                        id="land-modal-tab"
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
                                >{{ $t("plot-info-tab") }}</a
                            >
                        </li>
                        <li id="land-tab2" class="nav-item" role="presentation">
                            <a
                                class="nav-link"
                                id="land-modal-tab2"
                                data-bs-toggle="tab"
                                href="#landModalTab2"
                                role="tab"
                                aria-selected="false"
                                tabindex="-1"
                                :class="landFormValidate"
                                >{{ $t("land-type-info-tab") }}</a
                            >
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link"
                                id="land-modal-tab3"
                                data-bs-toggle="tab"
                                href="#landModalTab3"
                                role="tab"
                                aria-selected="false"
                                tabindex="-1"
                                :class="landFormValidate"
                                >{{ $t("attach-file-modal") }}</a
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
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        {{ $t("land-code") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('land-code')
                                        "
                                        v-model="landForm.land_code"
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        {{ $t("land-title-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div v-if="action == 'add-land'">
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandDocs"
                                            :placeholder="$t('select')"
                                            v-model="landForm.docs_type"
                                            @select="tempList = []"
                                        />
                                    </div>
                                    <div v-if="action == 'edit-land'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="landForm.docs_type"
                                            disabled
                                        />
                                    </div>
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        {{ $t("land-location") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div v-if="action == 'add-land'">
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandLocation"
                                            :placeholder="$t('select')"
                                            v-model="landForm.location"
                                            @select="tempList = []"
                                        />
                                    </div>
                                    <div v-if="action == 'edit-land'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="landForm.location"
                                            disabled
                                        />
                                    </div>
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        {{ $t("area-land-title-deed") }}
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') +
                                            $t('area-land-title-deed')
                                        "
                                        v-model.number="landForm.docs_area"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        {{ $t("total-affected-area") }}
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') +
                                            $t('total-affected-area')
                                        "
                                        v-model.number="
                                            landForm.total_affected_area
                                        "
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        {{ $t("land-owner") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('land-owner')
                                        "
                                        v-model.trim="landForm.landowner"
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        {{ $t("collected-by") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('collected-by')
                                        "
                                        v-model.trim="landForm.collected_by"
                                    />
                                </div>
                                <div class="col-lg-6 col-6">
                                    <label class="form-label">
                                        {{ $t("remark") }}
                                    </label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        :placeholder="
                                            $t('enter') + $t('remark')
                                        "
                                        v-model.trim="landForm.remark"
                                        maxlength="255"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div
                            class="tab-pane active show"
                            id="landModalTab2"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-xl-2 col-6">
                                    <label class="form-label">
                                        {{ $t("land-dt-code") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('land-dt-code')
                                        "
                                        v-model.trim="
                                            landDetailForm.land_dt_code
                                        "
                                    />
                                </div>
                                <div class="col-xl-3 col-6">
                                    <label class="form-label text-capitalize">
                                        {{ $t("docs_type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('pay-type')"
                                        v-model.trim="landForm.docs_type"
                                        disabled
                                    />
                                </div>
                                <div class="col-xl-3 col-6">
                                    <label class="form-label">
                                        {{ $t("land-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandType"
                                        :placeholder="$t('select')"
                                        v-model="landDetailForm.land_type"
                                    />
                                </div>
                                <div class="col-xl-2 col-6">
                                    <label class="form-label">
                                        {{ $t("affected-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optComType"
                                        :placeholder="$t('select')"
                                        v-model="landDetailForm.com_type"
                                    />
                                </div>
                                <div class="col-xl-2 col-6">
                                    <label class="form-label text-capitalize">
                                        {{ $t("pay_type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optPayType"
                                        :placeholder="$t('select')"
                                        v-model="landDetailForm.pay_type"
                                        @select="onLandPayTypeChange"
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        {{ $t("actual-affected-area") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('square')
                                        "
                                        v-model.number="
                                            landDetailForm.affected_area
                                        "
                                    />
                                </div>
                                <!-- <div class="col-xl-2 col-6">
                                    <label class="form-label">
                                        {{ $t("pay-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('pay-type')"
                                        v-model.trim="landDetailForm.pay_type"
                                        disabled
                                    />
                                </div> -->
                                <div class="col-xl-2 col-6">
                                    <label class="form-label">
                                        {{ $t("unit-price") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        :placeholder="$t('unit-price')"
                                        v-model="landDetailForm.unit_price"
                                        disabled
                                    />
                                </div>
                                <div class="col-xl-2 col-6">
                                    <label class="form-label">
                                        {{ $t("total-amount") }}
                                    </label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        :placeholder="$t('total-amount')"
                                        v-model="landDetailForm.amount"
                                        disabled
                                    />
                                </div>
                                <div class="col-xl-2 col-6">
                                    <label class="form-label text-capitalize">
                                        {{ $t("tower_no") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="ປ້ອນ ນ້ຳເບີເສົາ"
                                        v-model.trim="landDetailForm.tower_no"
                                    />
                                </div>
                                <div class="col-xl-4 col-6">
                                    <label class="form-label">
                                        {{ $t("coordinate") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('coordinate')
                                        "
                                        v-model.trim="landDetailForm.coordinate"
                                    />
                                </div>
                                <div class="col-xl-12 col-12">
                                    <label class="form-label">
                                        {{ $t("remark") }}
                                    </label>
                                    <div v-if="action == 'edit-land-detail'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('remark')
                                            "
                                            v-model.trim="landDetailForm.remark"
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('remark')
                                            "
                                            v-model.trim="landDetailForm.remark"
                                            @keyup.enter="addLandDetailToTemp"
                                        />
                                        <button
                                            type="button"
                                            class="btn btn-soft-info"
                                            title="Add item to temp"
                                            :class="landDetailFormValidate"
                                            style="
                                                border: 1px solid
                                                    var(
                                                        --vz-input-border-custom
                                                    );
                                            "
                                            @click="addLandDetailToTemp"
                                        >
                                            <i
                                                class="ri-add-circle-fill me-1"
                                            ></i>
                                            {{ $t("add") }}
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12" v-if="landPriceData">
                                    <h2
                                        class="accordion-header"
                                        id="genques-headingTwo"
                                    >
                                        <button
                                            class="accordion-button collapsed text-body link-secondary"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#genques-collapseTwo"
                                            aria-expanded="false"
                                            aria-controls="genques-collapseTwo"
                                        >
                                            <i
                                                class="ri-information-line fs-15 align-middle text-success me-2"
                                            ></i>
                                            {{ $t("land-price-unit-data") }}
                                        </button>
                                    </h2>
                                    <div
                                        id="genques-collapseTwo"
                                        class="accordion-collapse collapse"
                                        aria-labelledby="genques-headingTwo"
                                        data-bs-parent="#genques-accordion"
                                    >
                                        <div
                                            class="accordion-body"
                                            style="
                                                text-align: justify;
                                                text-indent: 1.5rem;
                                            "
                                        >
                                            <div class="mt-2">
                                                <div
                                                    v-for="(
                                                        key, value
                                                    ) in landPriceData"
                                                    :key="value"
                                                >
                                                    <p
                                                        class="mb-0 text-capitalize text-muted"
                                                        v-if="
                                                            value != 'id' &&
                                                            value !=
                                                                'province' &&
                                                            value != 'active' &&
                                                            !value.endsWith(
                                                                '_at'
                                                            ) &&
                                                            !value.endsWith(
                                                                '_by'
                                                            )
                                                        "
                                                    >
                                                        {{ value }}:
                                                        {{
                                                            !isNaN(
                                                                Number(key)
                                                            ) && key !== ""
                                                                ? Number(
                                                                      key
                                                                  ).toLocaleString(
                                                                      "en"
                                                                  )
                                                                : key
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="tempList?.length > 0">
                                    <div class="table-responsive">
                                        <table
                                            class="table align-middle table-bordered table-nowrap mb-0 table-sm"
                                        >
                                            <thead class="table-light">
                                                <tr>
                                                    <th
                                                        class="fw-500"
                                                        style="width: 30px"
                                                    >
                                                        #
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ລະຫັດຕອນດິນ -->
                                                        {{ $t("land-code") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ລະຫັດປະເພດຕອນດິນ -->
                                                        {{ $t("land-dt-code") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ປະເພດການນຳໃຊ້ໃບຕາດິນ -->
                                                        {{
                                                            $t(
                                                                "land-title-type"
                                                            )
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ໝວດທີ່ດິນ -->
                                                        {{
                                                            $t("land-category")
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ປະເພດທີ່ດິນ -->
                                                        {{ $t("land-type") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ທີ່ຕັ້ງຂອງດິນ -->
                                                        {{
                                                            $t("land-location")
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ປະເພດກະທົບ -->
                                                        {{
                                                            $t("affected-type")
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ການຊົດເຊີຍ -->
                                                        {{ $t("pay-type") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ເນື້ອທີ່ຕົວຈິງ -->
                                                        {{
                                                            $t(
                                                                "actual-affected-area"
                                                            )
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ລາຄາຕໍ່ໜ່ວຍ -->
                                                        {{ $t("unit-price") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ມູນຄ່າ -->
                                                        {{ $t("total-amount") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ໝາຍເຫດ -->
                                                        {{ $t("remark") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຈັດການ -->
                                                        {{ $t("action") }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in tempList"
                                                    :key="index"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>
                                                        {{ item.land_code }}
                                                    </td>
                                                    <td>
                                                        {{ item.land_dt_code }}
                                                    </td>
                                                    <td>
                                                        {{ item.docs_type }}
                                                    </td>
                                                    <td>
                                                        {{ item.land_category }}
                                                    </td>
                                                    <td>
                                                        {{ item.land_type }}
                                                    </td>
                                                    <td>
                                                        {{ item.location }}
                                                    </td>
                                                    <td>
                                                        {{ item.com_type }}
                                                    </td>
                                                    <td>
                                                        {{ item.pay_type }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numInt(
                                                                item.affected_area
                                                            )
                                                        }}
                                                    </td>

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
                                                        {{ item.remark }}
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                                @click="
                                                                    removeItemFromTemp(
                                                                        index,
                                                                        'tempList'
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

                        <!-- Attachments Tab -->
                        <div
                            class="tab-pane"
                            id="landModalTab3"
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
                                            class="ri-upload-2-fill me-2 align-bottom"
                                        ></i>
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
                                    <thead class="table-light">
                                        <tr>
                                            <th
                                                class="ps-3 fw-500"
                                                style="width: 40px"
                                            >
                                                #
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-name") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-type") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-size") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("action") }}
                                            </th>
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
                                                    <div
                                                        v-if="
                                                            item.note == 'new'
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
                                                            item.note !== 'new'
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
                                                            authDelete == '1'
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
                            v-if="action == 'add-land'"
                            type="button"
                            class="btn btn-info"
                            :class="[landFormValidate, tempListValidate]"
                            @click="addLand"
                        >
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'add-land-detail'"
                            type="button"
                            class="btn btn-info"
                            :class="tempListValidate"
                            @click="addLandDetail"
                        >
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'edit-land'"
                            type="button"
                            class="btn btn-primary"
                            :class="landFormValidate"
                            @click="updateLand"
                        >
                            <i class="ri-save-3-fill me-2"></i
                            >{{ $t("save-changes") }}
                        </button>
                        <button
                            v-if="action == 'edit-land-detail'"
                            type="button"
                            class="btn btn-primary"
                            :class="landDetailFormValidate"
                            @click="updateLandDetail"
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
                            >{{ $t("cancel-btn") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- tree plant modal -->
    <div
        class="modal fade"
        id="tree_plant_modal"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-modal="true"
        role="dialog"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 id="tree-modal-title" class="modal-title">
                        <!-- ເພີ່ມຂໍ້ມູນລາຍການຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ -->
                        {{ $t("add-tree-plant") }}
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
                        <div class="col-lg-3 col-6">
                            <label class="form-label">
                                <!-- ລະຫັດຕອນດິນ -->
                                {{ $t("land-dt-code") }}
                                <span class="text-danger">*</span>
                            </label>
                            <multiselect
                                :searchable="false"
                                :searchStart="false"
                                :options="optLandDtId"
                                :placeholder="$t('select')"
                                v-model="treePlantForm.land_dt_id"
                            />
                        </div>
                        <div class="col-lg-3 col-6">
                            <label class="form-label">
                                <!-- ປະເພດຕົ້ນໄມ້ -->
                                {{ $t("tree-type") }}
                                <span class="text-danger">*</span>
                            </label>
                            <multiselect
                                :searchable="false"
                                :searchStart="false"
                                :options="[
                                    'ຕົ້ນໄມ້ກະສິກຳ',
                                    'ຕົ້ນໄມ້ອຸດສາຫະກຳ',
                                    'ພືດທາດແປ້ງ',
                                    'ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ',
                                ]"
                                :placeholder="$t('select')"
                                v-model="treeCategory"
                                @select="onTreeCategorySelected"
                            />
                        </div>
                        <div class="col-lg-4 col-6">
                            <label class="form-label">
                                {{ $t("tree-item") }}
                                <span class="text-danger">*</span>
                            </label>
                            <multiselect
                                :searchable="true"
                                :searchStart="false"
                                :options="optTreePlantItem"
                                :placeholder="$t('select')"
                                v-model="treePlantForm.item"
                                @select="onTreeItemSelected"
                            />
                        </div>
                        <div class="col-lg-2 col-6">
                            <label class="form-label">
                                {{ $t("type") }}
                                <span class="text-danger">*</span>
                            </label>
                            <multiselect
                                :searchable="false"
                                :searchStart="true"
                                :options="optTreePlantType"
                                :placeholder="$t('select')"
                                v-model="treePlantForm.type"
                                @select="onTreeTypeSelected"
                            />
                        </div>
                        <div
                            class="col-lg-2 col-6"
                            v-if="treePlantForm.item != 'ມັນຕົ້ນດິບ'"
                        >
                            <label class="form-label">
                                {{ $t("qty") }} ({{ treePlantForm.unit }})
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                id="tree-qty"
                                type="number"
                                class="form-control"
                                placeholder="ຈຳນວນ"
                                v-model.number="treePlantForm.qty"
                                @keyup.enter="addTreePlantToTemp"
                            />
                        </div>
                        <div
                            class="col-lg-2 col-6"
                            v-if="treePlantForm.item == 'ມັນຕົ້ນດິບ'"
                        >
                            <label class="form-label">
                                ເນື້ອທີ່ (ມ²)
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                class="form-control"
                                placeholder="ເນື້ອທີ່"
                                v-model.number="treePlantForm.area_m2"
                                @input="calcActualProductKg"
                            />
                        </div>
                        <div
                            class="col-lg-2 col-6"
                            v-if="treePlantForm.item == 'ມັນຕົ້ນດິບ'"
                        >
                            <label class="form-label">
                                ຜົນຜະລິດຕົວຈິງ (ກິໂລ)
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="ຜົນຜະລິດຕົວຈິງ"
                                v-model="treePlantForm.qty"
                                disabled
                            />
                        </div>
                        <!-- <div class="col-lg-2 col-6">
                            <label class="form-label">
                                {{ $t("unit") }}
                                <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="ຫົວໜ່ວຍ"
                                v-model="treePlantForm.unit"
                                disabled
                            />
                        </div> -->
                        <div class="col-lg-2 col-6">
                            <label class="form-label">
                                {{ $t("unit-price") }} (ກີບ/{{
                                    treePlantForm.unit
                                }})
                                <span class="text-danger">*</span>
                            </label>
                            <div v-if="treePlantForm.type !== '>20 ຊມ'">
                                <cleave
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('unit-price')"
                                    v-model.number="treePlantForm.unit_price"
                                    disabled
                                />
                            </div>
                            <div v-if="treePlantForm.type == '>20 ຊມ'">
                                <input
                                    type="number"
                                    class="form-control"
                                    :placeholder="
                                        $t('enter') + $t('unit-price')
                                    "
                                    v-model.number="treePlantForm.unit_price"
                                />
                            </div>
                        </div>
                        <div class="col-lg-2 col-6">
                            <label class="form-label">
                                {{ $t("total-amount") }}
                            </label>
                            <cleave
                                :options="decimal"
                                class="form-control"
                                :placeholder="$t('total-amount')"
                                v-model.number="treePlantForm.amount"
                                disabled
                            />
                        </div>
                        <div
                            :class="
                                treePlantForm.item == 'ມັນຕົ້ນດິບ'
                                    ? 'col-lg-4 col-12'
                                    : 'col-lg-6 col-12'
                            "
                        >
                            <label class="form-label">
                                {{ $t("remark") }}
                            </label>
                            <div v-if="action == 'update'">
                                <input
                                    type="text"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('remark')"
                                    v-model="treePlantForm.remark"
                                />
                            </div>
                            <div v-else class="input-group">
                                <input
                                    type="text"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('remark')"
                                    v-model="treePlantForm.remark"
                                    @keyup.enter="addTreePlantToTemp"
                                />
                                <button
                                    type="button"
                                    class="btn btn-soft-info"
                                    title="Add item to temp"
                                    :class="addToTempListValidate"
                                    style="
                                        border: 1px solid
                                            var(--vz-input-border-custom);
                                    "
                                    @click="addTreePlantToTemp"
                                >
                                    <i class="ri-add-circle-fill me-1"></i>
                                    {{ $t("add") }}
                                </button>
                            </div>
                        </div>

                        <!-- Price info -->
                        <div
                            class="col-12"
                            v-if="treePlantForm.type && treePlantForm.item"
                        >
                            <h2
                                class="accordion-header"
                                id="genques-headingTwo"
                            >
                                <button
                                    class="accordion-button collapsed text-body link-secondary"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#genques-collapseTwo"
                                    aria-expanded="false"
                                    aria-controls="genques-collapseTwo"
                                >
                                    <i
                                        class="ri-information-line fs-15 align-middle text-success me-2"
                                    ></i>
                                    <!-- ຂໍ້ມູນຫົວໜ່ວຍລາຄາ -->
                                    {{ $t("price-unit-data") }}
                                </button>
                            </h2>
                            <div
                                id="genques-collapseTwo"
                                class="accordion-collapse collapse"
                                aria-labelledby="genques-headingTwo"
                                data-bs-parent="#genques-accordion"
                            >
                                <div
                                    class="accordion-body"
                                    style="
                                        text-align: justify;
                                        text-indent: 1.5rem;
                                    "
                                >
                                    <div class="mt-2">
                                        <div
                                            v-for="(
                                                key, value
                                            ) in treePlantPriceData"
                                            :key="value"
                                        >
                                            <p
                                                class="mb-0 text-capitalize text-muted"
                                                v-if="
                                                    value != 'id' &&
                                                    value != 'province' &&
                                                    value != 'active' &&
                                                    !value.endsWith('_at') &&
                                                    !value.endsWith('_by')
                                                "
                                            >
                                                {{ value }}:
                                                {{
                                                    !isNaN(Number(key)) &&
                                                    key !== ""
                                                        ? Number(
                                                              key
                                                          ).toLocaleString("en")
                                                        : key
                                                }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="tempList?.length > 0">
                            <div class="table-responsive">
                                <table
                                    class="table align-middle table-bordered table-nowrap mb-0 table-sm"
                                >
                                    <thead class="table-light">
                                        <tr>
                                            <th
                                                class="fw-500"
                                                style="width: 30px"
                                            >
                                                #
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("land-dt-id") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("tree-type") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("tree-item") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("age-type") }}
                                            </th>
                                            <th class="fw-500">ເນື້ອທີ່</th>
                                            <th class="fw-500">
                                                {{ $t("sub-table-head-qty") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("sub-table-head-unit") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("sub-table-head-price") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("sub-table-head-total") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("remark") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("action") }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, index) in tempList"
                                            :key="index"
                                        >
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                {{ item.land_dt_code }}
                                            </td>
                                            <td>{{ item.category }}</td>
                                            <td>{{ item.item }}</td>
                                            <td>{{ item.type }}</td>
                                            <td>
                                                {{ store.numInt(item.area_m2) }}
                                            </td>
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
                                            <td>{{ item.remark }}</td>
                                            <td>
                                                <div>
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                        @click="
                                                            removeItemFromTemp(
                                                                index,
                                                                'tempList'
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
                <div class="modal-footer" style="display: block">
                    <div class="hstack gap-2 justify-content-end">
                        <button
                            v-if="action == 'add'"
                            type="button"
                            class="btn btn-info"
                            :class="tempListValidate"
                            @click="addTreePlant"
                        >
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'update'"
                            type="button"
                            class="btn btn-primary"
                            :class="addToTempListValidate"
                            @click="updateTreePlant"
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
                            >{{ $t("cancel-btn") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rice Product modal -->
    <div
        class="modal fade"
        id="rice_product_modal"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-modal="true"
        role="dialog"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 v-if="action == 'add'" class="modal-title">
                        <!-- ເພີ່ມຂໍ້ມູນຜົນຜະລິດເຂົ້າ -->
                        {{ $t("add-rice-product") }}
                    </h5>
                    <h5 v-if="action == 'update'" class="modal-title">
                        <!-- ແກ້ໄຂຂໍ້ມູນຜົນຜະລິດເຂົ້າ -->
                        {{ $t("edit-rice-product") }}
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
                            <div class="col-lg-3 col-6">
                                <label class="form-label">
                                    <!-- ລະຫັດປະເພດຕອນດິນ -->
                                    {{ $t("land-dt-code") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <multiselect
                                    :searchable="false"
                                    :searchStart="false"
                                    :options="optLandDtId"
                                    :placeholder="$t('select')"
                                    v-model="riceProductForm.land_dt_id"
                                />
                            </div>
                            <div class="col-lg-3 col-6">
                                <label class="form-label">
                                    <!-- ປະເພດ -->
                                    {{ $t("type") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <multiselect
                                    :searchable="true"
                                    :searchStart="false"
                                    :options="optRiceFieldProduct"
                                    :placeholder="$t('select')"
                                    v-model.trim="riceProductForm.rice_field"
                                />
                            </div>
                            <div class="col-lg-2 col-6">
                                <label class="form-label">
                                    <!-- ເນື້ອທີ່ກະທົບຕົວຈິງ (ຕາແມັດ) -->
                                    {{ $t("actual-affected-area") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('square')"
                                    v-model.number="
                                        riceProductForm.actual_area_m2
                                    "
                                    @input="calculateAreaHa"
                                    @keyup.enter="addRiceProductToTemp"
                                />
                            </div>
                            <div class="col-lg-2 col-6">
                                <label class="form-label">
                                    {{ $t("actual-affected-area-ha") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('ha')"
                                    v-model.number="
                                        riceProductForm.actual_area_ha
                                    "
                                    @input="calculateAreaM2"
                                    @keyup.enter="addRiceProductToTemp"
                                    disabled
                                />
                            </div>
                            <div class="col-lg-2 col-6">
                                <label class="form-label text-capitalize">
                                    {{ $t("yield_ton_year") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    class="form-control"
                                    placeholder="ຜົນຜະລິດຕໍ່ປີ (ໂຕນ)"
                                    v-model.number="
                                        riceProductForm.yield_ton_year
                                    "
                                    disabled
                                />
                            </div>
                            <div class="col-lg-3 col-6">
                                <label class="form-label">
                                    <!-- ລວມມູນຄ່າ -->
                                    {{ $t("total-value") }}
                                    <span class="text-danger">*</span>
                                </label>
                                <cleave
                                    :options="decimal"
                                    class="form-control"
                                    :placeholder="$t('total-value')"
                                    v-model.number="riceProductForm.amount"
                                    disabled
                                />
                            </div>
                            <div class="col-lg-3 col-6">
                                <label class="form-label">
                                    <!-- ເນື້ອທີ່ໃນໃບຕາດິນ (ເຮັກຕາ) -->
                                    {{ $t("area-land-title-deed-ha") }}
                                </label>
                                <input
                                    type="number"
                                    class="form-control"
                                    :placeholder="$t('enter') + $t('square')"
                                    v-model.number="
                                        riceProductForm.docs_area_ha
                                    "
                                />
                            </div>
                            <div class="col-lg-6 col-12">
                                <label class="form-label">
                                    <!-- ໝາຍເຫດ -->
                                    {{ $t("remark") }}
                                </label>
                                <div v-if="action == 'update'">
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('remark')
                                        "
                                        v-model.trim="riceProductForm.remark"
                                    />
                                </div>
                                <div v-else class="input-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('remark')
                                        "
                                        v-model.trim="riceProductForm.remark"
                                        @keyup.enter="addRiceProductToTemp"
                                    />
                                    <button
                                        type="button"
                                        class="btn btn-soft-info"
                                        title="Add item to temp"
                                        :class="riceProductFormValidate"
                                        style="
                                            border: 1px solid
                                                var(--vz-input-border-custom);
                                        "
                                        @click="addRiceProductToTemp"
                                    >
                                        <i class="ri-add-circle-fill me-1"></i>
                                        {{ $t("add") }}
                                    </button>
                                </div>
                            </div>

                            <div v-if="ricePriceData" class="col-12">
                                <h2
                                    class="accordion-header"
                                    id="genques-headingTwo"
                                >
                                    <button
                                        class="accordion-button collapsed text-body link-secondary"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#genques-collapseTwo"
                                        aria-expanded="false"
                                        aria-controls="genques-collapseTwo"
                                    >
                                        <i
                                            class="ri-information-line fs-15 align-middle text-success me-2"
                                        ></i>
                                        <!-- ຂໍ້ມູນຫົວໜ່ວຍລາຄາ -->
                                        {{ $t("price-unit-data") }}
                                    </button>
                                </h2>
                                <div
                                    id="genques-collapseTwo"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="genques-headingTwo"
                                    data-bs-parent="#genques-accordion"
                                >
                                    <div
                                        class="accordion-body"
                                        style="
                                            text-align: justify;
                                            text-indent: 1.5rem;
                                        "
                                    >
                                        <div class="mt-2">
                                            <!-- <p class="mb-0">ສູດຄິດໄລ່:</p> -->
                                            <!-- <div>
                                                <p class="mb-2">
                                                    ສະມັດຕະພາບເຂົ້າສະເລຍ
                                                    <span class="text-muted"
                                                        >(ໂຕນ/ເຮັກຕາ/ປີ)</span
                                                    >
                                                    x ເນື້ອທີ່
                                                    <span class="text-muted"
                                                        >(ເຮັກຕາ)</span
                                                    >
                                                    x ລາຄາເຂົ້າ
                                                    <span class="text-muted"
                                                        >(ກີບ/ໂຕນ)</span
                                                    >
                                                    x ໄລຍະຟື້ນຟູ
                                                    <span class="text-muted"
                                                        >(ປີ)</span
                                                    >
                                                </p>
                                            </div> -->
                                            <!-- <p class="mb-0">ແທນຄ່າຕາມສູດ:</p> -->
                                            <!-- <div>
                                                <p class="">
                                                    {{
                                                        ricePriceData.yield_ton_ha_year
                                                    }}
                                                    x
                                                    {{
                                                        riceProductForm.actual_area_ha
                                                    }}
                                                    x
                                                    {{
                                                        ricePriceData.rice_price_ton
                                                    }}
                                                    x
                                                    {{
                                                        ricePriceData.recovery_period_year
                                                    }}
                                                    =
                                                    {{
                                                        store.numInt(
                                                            riceProductForm.amount
                                                        )
                                                    }}
                                                </p>
                                            </div> -->

                                            <div
                                                v-for="(
                                                    key, value
                                                ) in ricePriceData"
                                                :key="value"
                                            >
                                                <p
                                                    class="mb-0 text-capitalize text-muted"
                                                    v-if="
                                                        value != 'id' &&
                                                        value != 'active' &&
                                                        !value.endsWith(
                                                            '_at'
                                                        ) &&
                                                        !value.endsWith('_by')
                                                    "
                                                >
                                                    {{ $t(value) }}:
                                                    <span
                                                        class="text-dark ms-1"
                                                    >
                                                        {{
                                                            !isNaN(
                                                                Number(key)
                                                            ) && key !== ""
                                                                ? Number(
                                                                      key
                                                                  ).toLocaleString(
                                                                      "en"
                                                                  )
                                                                : key
                                                        }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- {{ riceProductForm }} -->
                            <div v-if="tempList?.length > 0">
                                <div class="table-responsive">
                                    <table
                                        class="table align-middle table-bordered table-nowrap mb-0 table-sm"
                                    >
                                        <thead class="table-light">
                                            <tr>
                                                <th
                                                    class="fw-500"
                                                    style="width: 30px"
                                                >
                                                    {{ $t("no.") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("land-dt-code") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("type") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{
                                                        $t("yield-ton-ha-year")
                                                    }}
                                                </th>
                                                <th class="fw-500">
                                                    ຜົນຜະລິດຕໍ່ປີ (ໂຕນ)
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("rice-price-ton") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{
                                                        $t(
                                                            "recovery-period-year"
                                                        )
                                                    }}
                                                </th>
                                                <th class="fw-500">
                                                    {{
                                                        $t(
                                                            "area-land-title-deed-ha"
                                                        )
                                                    }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("actual-area-m2") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("actual-area-ha") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("total-value") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("remark") }}
                                                </th>
                                                <th class="fw-500">
                                                    {{ $t("action") }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in tempList"
                                                :key="index"
                                            >
                                                <td>{{ index + 1 }}</td>
                                                <td>
                                                    {{ item.land_dt_code }}
                                                </td>
                                                <td>
                                                    {{ item.rice_field }}
                                                </td>
                                                <td>
                                                    {{ item.yield_ton_ha_year }}
                                                </td>
                                                <td>
                                                    {{ item.yield_ton_year }}
                                                </td>
                                                <td>
                                                    {{
                                                        store.numInt(
                                                            item.rice_price_ton
                                                        )
                                                    }}
                                                </td>
                                                <td>
                                                    {{
                                                        item.recovery_period_year
                                                    }}
                                                </td>
                                                <td>
                                                    {{ item.docs_area_ha }}
                                                </td>
                                                <td>
                                                    {{
                                                        store.numDec(
                                                            item.actual_area_m2
                                                        )
                                                    }}
                                                </td>
                                                <td>
                                                    {{ item.actual_area_ha }}
                                                </td>

                                                <td>
                                                    {{
                                                        store.numInt(
                                                            item.amount
                                                        )
                                                    }}
                                                </td>
                                                <td>{{ item.remark }}</td>
                                                <td>
                                                    <div>
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                            @click="
                                                                removeItemFromTemp(
                                                                    index,
                                                                    'tempList'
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
                <div class="modal-footer" style="display: block">
                    <div class="hstack gap-2 justify-content-end">
                        <button
                            v-if="action == 'add'"
                            type="button"
                            class="btn btn-primary"
                            :class="tempListValidate"
                            @click="addRiceProduct"
                        >
                            <!-- ບັນທຶກຂໍ້ມູນ -->
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'update'"
                            type="button"
                            class="btn btn-primary"
                            :class="riceProductFormValidate"
                            @click="updateRiceProduct"
                        >
                            <!-- ອັບເດດຂໍ້ມູນ -->
                            <i class="ri-edit-box-fill"></i>{{ $t("upd-btn") }}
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

    <!-- Building Modal -->
    <div
        class="modal fade"
        id="building_modal"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-modal="true"
        role="dialog"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div
                    id="building-modal-header"
                    class="modal-header p-3"
                    style="padding-left: 20px !important"
                >
                    <h5 id="building-modal-title" class="modal-title">
                        <!-- ເພີ່ມຂໍ້ມູນສິ່ງປຸກສ້າງ -->
                        {{ $t("add-building-info") }}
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
                        id="building-modal-tab"
                        class="nav nav-tabs nav-tabs-custom nav-danger p-2 pb-0 bg-light"
                        role="tablist"
                    >
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link active"
                                id="building-modal-tab1"
                                data-bs-toggle="tab"
                                href="#buildingModalTab1"
                                role="tab"
                                aria-selected="true"
                            >
                                <!-- ຂໍ້ມູນສິ່ງປຸກສ້າງ -->
                                {{ $t("building-info") }}
                            </a>
                        </li>
                        <li
                            id="building-tab2"
                            class="nav-item"
                            role="presentation"
                        >
                            <a
                                class="nav-link"
                                id="building-modal-tab2"
                                data-bs-toggle="tab"
                                href="#buildingModalTab2"
                                role="tab"
                                aria-selected="false"
                                tabindex="-1"
                                :class="buildingFormValidate"
                            >
                                <!-- ລາຍລະອຽດສິ່ງປຸກສ້າງ -->
                                {{ $t("building-detail") }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a
                                class="nav-link"
                                id="building-modal-tab3"
                                data-bs-toggle="tab"
                                href="#buildingModalTab3"
                                role="tab"
                                aria-selected="false"
                                tabindex="-1"
                                :class="tempListValidate"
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
                            id="buildingModalTab1"
                            role="tabpanel"
                        >
                            <div class="row g-3">
                                <div class="col-lg-3 col-12">
                                    <label class="form-label">
                                        <!-- ລະຫັດປະເພດຕອນດິນ -->
                                        {{ $t("land-dt-code") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="false"
                                        :options="optLandDtId"
                                        :placeholder="$t('select')"
                                        v-model="buildingForm.land_dt_id"
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        <!-- ລະຫັດສິ່ງປຸກສ້າງ -->
                                        {{ $t("build-code") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('build-code')
                                        "
                                        v-model="buildingForm.building_code"
                                    />
                                </div>
                                <div class="col-lg-6 col-6">
                                    <label class="form-label">
                                        <!-- ປະເພດສິ່ງປຸກສ້າງ -->
                                        {{ $t("build-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="
                                            $t('enter') + $t('build-type')
                                        "
                                        v-model="buildingForm.building_type"
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        <!-- ຈຸດພິກັດ E -->
                                        {{ $t("east") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('enter') + $t('east')"
                                        v-model.trim="buildingForm.easting"
                                    />
                                </div>
                                <div class="col-lg-3 col-6">
                                    <label class="form-label">
                                        <!-- ຈຸດພິກັດ N -->
                                        {{ $t("north") }}
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        :placeholder="$t('enter') + $t('north')"
                                        v-model.trim="buildingForm.northing"
                                    />
                                </div>
                                <div class="col-lg-6 col-12">
                                    <label class="form-label">
                                        <!-- ໝາຍເຫດ -->
                                        {{ $t("remark") }}
                                    </label>
                                    <textarea
                                        class="form-control"
                                        rows="1"
                                        :placeholder="
                                            $t('enter') + $t('remark')
                                        "
                                        v-model="buildingForm.remark"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div
                            class="tab-pane"
                            id="buildingModalTab2"
                            role="tabpanel"
                        >
                            <!-- Base Switchs -->
                            <div class="form-check form-switch mb-3">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="flexSwitchCheckDefault"
                                    v-model="buildingDetailMode"
                                    @click="
                                        buildingDetailForm.item = null;
                                        buildingDetailForm.unit_price = null;
                                    "
                                />
                                <label
                                    class="form-check-label"
                                    for="flexSwitchCheckDefault"
                                    >ອື່ນໆ (ບໍ່ມີໃນລາຍການສິ່ງປຸກສ້າງ)</label
                                >
                            </div>

                            <div class="row g-3">
                                <div class="col-lg-4 col-6">
                                    <label class="form-label">
                                        <!-- ປະເພດສິ່ງປຸກສ້າງ -->
                                        {{ $t("build-type") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optBuildingType"
                                        :placeholder="$t('select')"
                                        v-model="
                                            buildingDetailForm.building_type
                                        "
                                        @select="onBuildingTypeSelected"
                                    />
                                </div>
                                <div class="col-lg-5 col-6">
                                    <label class="form-label">
                                        <!-- ລາຍການສິ່ງປຸກສ້າງ -->
                                        {{ $t("title-tab-building") }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div v-if="!buildingDetailMode">
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="false"
                                            :options="optBuildingItem"
                                            :placeholder="$t('select')"
                                            v-model="buildingDetailForm.item"
                                            @select="onBuildingItemSelected"
                                        />
                                    </div>
                                    <div v-if="buildingDetailMode">
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') +
                                                $t('title-tab-building')
                                            "
                                            maxlength="255"
                                            v-model.trim="
                                                buildingDetailForm.item
                                            "
                                        />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="row g-3">
                                        <div class="col-lg-6 col-6">
                                            <label class="form-label">
                                                <!-- ຫົວໜ່ວຍ -->
                                                {{ $t("unit") }}
                                                <span class="text-danger"
                                                    >*</span
                                                >
                                            </label>
                                            <div
                                                v-if="
                                                    buildingDetailForm.building_type !==
                                                    'ອາຄານແບບໄລ່ແຍກ ຫຼື ອື່ນໆ'
                                                "
                                            >
                                                <input
                                                    id="buildUnit"
                                                    type="text"
                                                    class="form-control"
                                                    :placeholder="$t('unit')"
                                                    v-model="
                                                        buildingDetailForm.unit
                                                    "
                                                    disabled
                                                />
                                            </div>
                                            <div
                                                v-if="
                                                    buildingDetailForm.building_type ==
                                                    'ອາຄານແບບໄລ່ແຍກ ຫຼື ອື່ນໆ'
                                                "
                                            >
                                                <multiselect
                                                    :searchable="false"
                                                    :searchStart="false"
                                                    :options="units"
                                                    :placeholder="$t('option')"
                                                    v-model="
                                                        buildingDetailForm.unit
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-6">
                                            <div
                                                v-if="
                                                    buildingDetailForm.building_type ==
                                                    'ເຮືອນ'
                                                "
                                            >
                                                <label class="form-label">
                                                    <!-- ອັດຕາລາຄາ -->
                                                    {{ $t("rate") }}
                                                    <span class="text-danger"
                                                        >*</span
                                                    >
                                                </label>
                                                <multiselect
                                                    id="buildRate"
                                                    :searchable="false"
                                                    :searchStart="false"
                                                    :options="[
                                                        'ຕ່ຳ',
                                                        'ກາງ',
                                                        'ສູງ',
                                                    ]"
                                                    :placeholder="$t('select')"
                                                    v-model="
                                                        buildingDetailForm.rate
                                                    "
                                                    @select="
                                                        onBuildingRateSelected
                                                    "
                                                />
                                            </div>
                                            <div
                                                v-if="
                                                    buildingDetailForm.building_type !==
                                                    'ເຮືອນ'
                                                "
                                            >
                                                <label class="form-label">
                                                    <!-- ອັດຕາລາຄາ -->
                                                    {{ $t("rate") }}
                                                </label>
                                                <input
                                                    id="buildUnit"
                                                    type="text"
                                                    class="form-control"
                                                    :placeholder="$t('rate')"
                                                    disabled
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-1 col-6 mt-3">
                                    <label class="form-label">
                                        <!-- ຄວາມກ້ວາງ -->
                                        {{ $t("width") }}
                                    </label>
                                    <input
                                        id="buildWidth"
                                        type="number"
                                        class="form-control"
                                        :placeholder="$t('width')"
                                        maxlength="5"
                                        title="Enter to insert"
                                        v-model.number="
                                            buildingDetailForm.width_m
                                        "
                                        @keyup.enter="addBuildingDetailToTemp"
                                        disabled
                                    />
                                </div>
                                <div class="col-lg-1 col-6 mt-3">
                                    <label class="form-label">
                                        <!-- ຄວາມຍາວ -->
                                        {{ $t("length") }}
                                    </label>
                                    <input
                                        id="buildLength"
                                        type="number"
                                        class="form-control"
                                        :placeholder="$t('length')"
                                        maxlength="5"
                                        v-model.number="
                                            buildingDetailForm.length_m
                                        "
                                        @keyup.enter="addBuildingDetailToTemp"
                                        disabled
                                    />
                                </div>
                                <div class="col-lg-1 col-6 mt-3">
                                    <label class="form-label">
                                        <!-- ຄວາມສູງ -->
                                        {{ $t("height") }}
                                    </label>
                                    <input
                                        id="buildHeight"
                                        type="number"
                                        class="form-control"
                                        :placeholder="$t('height')"
                                        maxlength="3"
                                        v-model.number="
                                            buildingDetailForm.height_m
                                        "
                                        @keyup.enter="addBuildingDetailToTemp"
                                        disabled
                                    />
                                </div>
                                <div class="col-lg-1 col-6 mt-3">
                                    <label class="form-label">
                                        <!-- ເນື້ອທີ່ -->
                                        {{ $t("square") }}
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        :placeholder="$t('square')"
                                        v-model.number="
                                            buildingDetailForm.area_m2
                                        "
                                        disabled
                                    />
                                </div>

                                <div class="col-lg-5">
                                    <div class="row g-3">
                                        <div class="col-lg-4 col-6 mt-3">
                                            <label class="form-label">
                                                <!-- ບໍລິມາດ -->
                                                {{ $t("volume") }}
                                            </label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                :placeholder="$t('volume')"
                                                v-model.number="
                                                    buildingDetailForm.volume_m3
                                                "
                                                disabled
                                            />
                                        </div>
                                        <div class="col-lg-4 col-6 mt-3">
                                            <label class="form-label">
                                                <!-- ລາຄາຕໍ່ຫົວໜ່ວຍ -->
                                                {{ $t("unit-price") }}
                                            </label>
                                            <cleave
                                                id="buildUnitPrice"
                                                :options="integer"
                                                class="form-control"
                                                :placeholder="$t('unit-price')"
                                                maxlength="12"
                                                v-model="
                                                    buildingDetailForm.unit_price
                                                "
                                                disabled
                                            />
                                        </div>
                                        <div class="col-lg-4 mt-3">
                                            <label class="form-label">
                                                <!-- ມູນຄ່າ -->
                                                {{ $t("amount") }}
                                            </label>
                                            <cleave
                                                :options="decimal"
                                                class="form-control"
                                                :placeholder="$t('amount')"
                                                v-model="
                                                    buildingDetailForm.amount
                                                "
                                                disabled
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 mt-3">
                                    <label class="form-label">
                                        <!-- ໝາຍເຫດ -->
                                        {{ $t("remark") }}
                                    </label>
                                    <div
                                        v-if="action == 'edit-building-detail'"
                                    >
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('remark')
                                            "
                                            v-model.trim="
                                                buildingDetailForm.remark
                                            "
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            :placeholder="
                                                $t('enter') + $t('remark')
                                            "
                                            v-model.trim="
                                                buildingDetailForm.remark
                                            "
                                            @keyup.enter="
                                                addBuildingDetailToTemp
                                            "
                                        />
                                        <button
                                            type="button"
                                            class="btn btn-soft-info"
                                            title="Add item to temp"
                                            :class="buildingDetailFormValidate"
                                            style="
                                                border: 1px solid
                                                    var(
                                                        --vz-input-border-custom
                                                    );
                                            "
                                            @click="addBuildingDetailToTemp"
                                        >
                                            <!-- ເພີ່ມ -->
                                            {{ $t("add") }}
                                        </button>
                                    </div>
                                </div>

                                <!-- Price Info -->
                                <div
                                    class="col-12 mt-3"
                                    v-if="
                                        buildingDetailForm.unit_price &&
                                        !buildingDetailMode
                                    "
                                >
                                    <h2
                                        class="accordion-header"
                                        id="genques-headingTwo"
                                    >
                                        <button
                                            class="accordion-button collapsed text-body link-secondary"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#genques-collapseTwo"
                                            aria-expanded="false"
                                            aria-controls="genques-collapseTwo"
                                        >
                                            <i
                                                class="ri-information-line fs-15 align-middle text-success me-2"
                                            ></i>
                                            <!-- ຂໍ້ມູນຫົວໜ່ວຍລາຄາ -->
                                            {{ $t("price-unit-data") }}
                                        </button>
                                    </h2>
                                    <div
                                        id="genques-collapseTwo"
                                        class="accordion-collapse collapse"
                                        aria-labelledby="genques-headingTwo"
                                        data-bs-parent="#genques-accordion"
                                    >
                                        <div
                                            class="accordion-body"
                                            style="
                                                text-align: justify;
                                                text-indent: 1.5rem;
                                            "
                                        >
                                            <div class="mt-2">
                                                <div
                                                    v-for="(
                                                        key, value
                                                    ) in buildingPriceData"
                                                    :key="value"
                                                >
                                                    <p
                                                        class="mb-0 text-capitalize text-muted"
                                                        v-if="
                                                            value != 'id' &&
                                                            value !=
                                                                'province' &&
                                                            value != 'active' &&
                                                            !value.endsWith(
                                                                '_at'
                                                            ) &&
                                                            !value.endsWith(
                                                                '_by'
                                                            )
                                                        "
                                                    >
                                                        {{ value }}:
                                                        {{
                                                            !isNaN(
                                                                Number(key)
                                                            ) && key !== ""
                                                                ? Number(
                                                                      key
                                                                  ).toLocaleString(
                                                                      "en"
                                                                  )
                                                                : key
                                                        }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Temp List -->
                                <div v-if="tempList?.length > 0">
                                    <div class="table-responsive mt-2">
                                        <table
                                            class="table align-middle table-bordered table-nowrap mb-0 table-sm"
                                        >
                                            <thead class="table-light">
                                                <tr>
                                                    <th
                                                        class="fw-500"
                                                        style="width: 30px"
                                                    >
                                                        {{ $t("no.") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ປະເພດສິ່ງປຸກສ້າງ -->
                                                        {{ $t("build-type") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ລາຍການສິ່ງປຸກສ້າງ -->
                                                        {{
                                                            $t(
                                                                "title-tab-building"
                                                            )
                                                        }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຫົວໜ່ວຍ -->
                                                        {{ $t("unit") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ອັດຕາລາຄາ -->
                                                        {{ $t("rate") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຄວາມກ້ວາງ -->
                                                        {{ $t("width") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຄວາມຍາວ -->
                                                        {{ $t("length") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຄວາມສູງ -->
                                                        {{ $t("height") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ເນື້ອທີ່ -->
                                                        {{ $t("square") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ບໍລິມາດ -->
                                                        {{ $t("volume") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ລາຄາຕໍ່ຫົວໜ່ວຍ -->
                                                        {{ $t("unit-price") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ມູນຄ່າ -->
                                                        {{ $t("amount") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ໝາຍເຫດ -->
                                                        {{ $t("remark") }}
                                                    </th>
                                                    <th class="fw-500">
                                                        <!-- ຈັດການ -->
                                                        {{ $t("action") }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in tempList"
                                                    :key="index"
                                                >
                                                    <td>
                                                        {{ index + 1 }}
                                                    </td>
                                                    <td>
                                                        {{ item.building_type }}
                                                    </td>
                                                    <td>
                                                        {{ item.item }}
                                                    </td>
                                                    <td>
                                                        {{ item.unit }}
                                                    </td>
                                                    <td>
                                                        {{ item.rate }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.width_m
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.length_m
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.height_m
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.area_m2
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.volume_m3
                                                            )
                                                        }}
                                                    </td>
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
                                                        {{ item.remark }}
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-icon text-muted btn-sm material-shadow-none"
                                                                @click="
                                                                    removeItemFromTemp(
                                                                        index,
                                                                        'tempList'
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

                        <!-- Attachments Tab -->
                        <div
                            class="tab-pane"
                            id="buildingModalTab3"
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
                                            class="ri-upload-2-fill me-2 align-bottom"
                                        ></i>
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
                                    <thead class="table-light">
                                        <tr>
                                            <th
                                                class="ps-3 fw-500"
                                                style="width: 40px"
                                            >
                                                {{ $t("no.") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-name") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-type") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("file-size") }}
                                            </th>
                                            <th class="fw-500">
                                                {{ $t("action") }}
                                            </th>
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
                                                    <div
                                                        v-if="
                                                            item.note == 'new'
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
                                                            viewBuildingFile(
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
                                                            item.note !== 'new'
                                                        "
                                                        href="#"
                                                        class="link-success text-decoration-none fs-16"
                                                        @click="
                                                            downloadBuildingFile(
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
                                                            authDelete == '1'
                                                        "
                                                        href="#"
                                                        class="link-success text-decoration-none fs-16"
                                                        @click="
                                                            deleteBuildingFile(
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
                            v-if="action == 'add-building'"
                            type="button"
                            class="btn btn-info"
                            :class="[buildingFormValidate, tempListValidate]"
                            @click="addBuilding"
                        >
                            <!-- ບັນທຶກຂໍ້ມູນ -->
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'add-building-detail'"
                            type="button"
                            class="btn btn-info"
                            :class="tempListValidate"
                            @click="addBuildingDetail"
                        >
                            <!-- ບັນທຶກຂໍ້ມູນ -->
                            <i class="ri-save-3-fill me-2"></i>{{ $t("save") }}
                        </button>
                        <button
                            v-if="action == 'edit-building'"
                            type="button"
                            class="btn btn-primary"
                            :class="buildingFormValidate"
                            @click="updateBuilding"
                        >
                            <!-- ບັນທຶກການແກ້ໄຂ -->
                            <i class="ri-save-3-fill me-2"></i
                            >{{ $t("save-changes") }}
                        </button>
                        <button
                            v-if="action == 'edit-building-detail'"
                            type="button"
                            class="btn btn-primary"
                            :class="buildingDetailFormValidate"
                            @click="updateBuildingDetail"
                        >
                            <!-- ບັນທຶກການແກ້ໄຂ -->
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
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 fw-500" style="width: 50px">
                                        {{ $t("no.") }}
                                    </th>
                                    <th class="fw-500">
                                        {{ $t("file-name") }}
                                    </th>
                                    <th class="fw-500">
                                        {{ $t("file-type") }}
                                    </th>
                                    <th class="fw-500">
                                        {{ $t("file-size") }}
                                    </th>
                                    <th class="fw-500">
                                        {{ $t("action") }}
                                    </th>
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
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="flex-shrink-0 fs-17 me-2 filelist-icon text-secondary"
                                            >
                                                <i
                                                    v-if="
                                                        item.file_type == 'txt'
                                                    "
                                                    class="ri-file-text-fill text-info"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'docx'
                                                    "
                                                    class="ri-file-word-fill"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'xlsx'
                                                    "
                                                    class="ri-file-excel-fill text-success"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'pptx'
                                                    "
                                                    class="ri-file-ppt-fill text-danger"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'pdf'
                                                    "
                                                    class="ri-file-pdf-fill text-danger"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'jpg'
                                                    "
                                                    class="ri-image-2-fill text-success"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'jpeg'
                                                    "
                                                    class="ri-image-2-fill text-success"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'png'
                                                    "
                                                    class="ri-image-2-fill text-success"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'zip'
                                                    "
                                                    class="ri-folder-zip-line"
                                                ></i>
                                                <i
                                                    v-else-if="
                                                        item.file_type == 'mp4'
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
                                                    (item.file_type == 'jpg' ||
                                                        item.file_type ==
                                                            'txt' ||
                                                        item.file_type ==
                                                            'pdf' ||
                                                        item.file_type ==
                                                            'jpeg' ||
                                                        item.file_type == 'png')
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
                                                <i class="ri-eye-off-line"></i>
                                            </a>
                                            <a
                                                v-if="item.note !== 'new'"
                                                href="#"
                                                class="link-success text-decoration-none fs-16"
                                                @click="
                                                    downloadFile(item.file_path)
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
                            <!-- ການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ -->
                            {{ $t("delete-confirm") }}
                        </p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button
                                class="btn btn-soft-danger"
                                @click="deleteConfirm"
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

    <!-- Filter -->
    <div
        class="offcanvas offcanvas-end border-0"
        tabindex="-1"
        id="filter-offcanvas"
    >
        <div class="offcanvas-header bg-light">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">
                ກັ່ນກອງຂໍ້ມູນຜູ້ຖືກຜນກະທົບ
                <!-- {{ $t("employee_filter_header") }} -->
            </h5>
            <button
                type="button"
                class="btn-close text-reset"
                data-bs-dismiss="offcanvas"
                aria-label="Close"
            ></button>
        </div>

        <div class="offcanvas-body">
            <div class="mb-4">
                <div class="form-check form-check-success">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="affected-type-select"
                        v-model="isSelectAllAffectedType"
                        @click="selectAllAffectedType"
                    />
                    <label
                        class="form-label text-muted text-uppercase fw-semibold mb-1"
                        for="affected-type-select"
                    >
                        ປະເພດຖືກຜົນກະທົບ
                    </label>
                </div>
                <div class="row g-1">
                    <div
                        class="col-lg-6"
                        v-for="item in this.affectedTypeData"
                        :key="item"
                    >
                        <div class="form-check form-check-info">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                :id="`affected-type-${item}`"
                                :value="item"
                                v-model="selectedAffectedType"
                            />
                            <label
                                class="form-check-label"
                                :for="`affected-type-${item}`"
                                >{{ item }}</label
                            >
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <div class="form-check form-check-success">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="province-select"
                        v-model="isSelectAllProvince"
                        @click="selectAllProvince"
                    />
                    <label
                        class="form-label text-muted text-uppercase fw-semibold mb-1"
                        for="province-select"
                    >
                        ລາຍການແຂວງ
                    </label>
                </div>
                <div class="row g-1">
                    <div
                        class="col-lg-6"
                        v-for="item in optProvince"
                        :key="item"
                    >
                        <div class="form-check form-check-info">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                :id="`province-${item}`"
                                :value="item"
                                v-model="selectedProvince"
                            />
                            <label
                                class="form-check-label"
                                :for="`province-${item}`"
                                >{{ item }}</label
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="form-check form-check-success">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="district-select"
                        v-model="isSelectAllDistrict"
                        @click="selectAllDistrict"
                    />
                    <label
                        class="form-label text-muted text-uppercase fw-semibold mb-1"
                        for="district-select"
                    >
                        ລາຍການເມືອງ
                    </label>
                </div>
                <div class="row g-1">
                    <div
                        class="col-lg-6"
                        v-for="item in districtList"
                        :key="item"
                    >
                        <div class="form-check form-check-info">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                :id="`district-${item}`"
                                :value="item"
                                v-model="selectedDistrict"
                            />
                            <label
                                class="form-check-label"
                                :for="`district-${item}`"
                                >{{ item }}</label
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{ selectedProvince }} -->
        <!-- {{ selectedDistrict }} -->

        <div class="offcanvas-footer border-top p-3 text-center">
            <div class="row">
                <div class="col-6">
                    <button
                        type="button"
                        class="btn btn-light w-100"
                        data-bs-dismiss="offcanvas"
                        @click="filterReset"
                    >
                        <i class="ri-refresh-line align-bottom me-1"></i>
                        {{ $t("clear-filter") }}
                    </button>
                </div>
                <div class="col-6">
                    <button
                        type="button"
                        class="btn btn-success w-100 text-capitalize"
                        data-bs-dismiss="offcanvas"
                        :class="
                            selectedAffectedType?.length > 0 &&
                            selectedProvince?.length > 0 &&
                            selectedDistrict?.length > 0
                                ? ''
                                : 'disabled'
                        "
                        @click="filterSubmit"
                    >
                        <i class="ri-filter-3-line align-bottom me-1"></i>
                        {{ $t("filter") }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <vue-easy-lightbox
        :visible="visibleImg"
        :imgs="displayPhoto"
        :index="0"
        @hide="visibleImg = false"
    ></vue-easy-lightbox>

    <vue-easy-lightbox
        :visible="multipleImg"
        :imgs="multiplePhoto"
        :index="0"
        @hide="multipleImg = false"
    ></vue-easy-lightbox>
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
import numberToWord from "../num2word.js";

import Starter from "../components/starter.vue";

import { Printd } from "printd";

const toastr = useToastr();
const INT_FORMAT = "0,0";
const DEC_FORMAT = "0,0.0000";
export default {
    name: "affected_name",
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
            units: [
                "ມຍ",
                "ມ2",
                "ມ3",
                "ຊຸດ",
                "ຂຸມ",
                "ຈຸດ",
                "ເສົາ",
                "ລຳ",
                "ຫຼັກ",
                "ແຜ່ນ",
                "ຕີນ",
                "ໂຕ",
            ],
            items: [
                // {
                //     // label: "ຂໍ້ມູນຜູ້ຖືກຜົນກະທົບ",
                //     label: this.$t("menu-affected-data"),
                //     to: "/affected-name",
                //     auth: false,
                // },
                {
                    // label: "ຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ",
                    label: "menu-cemetery",
                    to: "/cemetery-sacred",
                    auth: false,
                },
                {
                    // label: "ຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ",
                    label: "menu-forest-reserves",
                    to: "/forest-reserves",
                    auth: false,
                },
                {
                    // label: "ຈັດການຂໍ້ມູນລະບົບ",
                    label: "menu-setting",
                    to: "/setting",
                    auth: false,
                },
            ],

            defaultColDef: {
                flex: 1,
                sortable: true,
                resizable: true,
                filter: true,
                suppressMovable: true,
                suppressMenu: true,
                headerClass: "text-capitalize",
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

            affectedForm: {
                affected_id: null,
                data_id: null,
                affected_project: null,
                affected_village: null,
                affected_district: null,
                affected_province: null,
                affected_fullname_1st: null,
                affected_fullname_2nd: null,
                interviewee_1st: null,
                relationship_1st: null,
                interviewee_2nd: null,
                relationship_2nd: null,
                residence_note: null,
                residence_village: null,
                residence_district: null,
                residence_province: null,
                residence_house_unit: null,
                residence_house_no: null,
                residence_census_no: null,
                phone_no: null,
                photo: null,
                interviewer: null,
                interview_date: null,
                remark: null,
                bank_name: null,
                account_name: null,
                account_no: null,
            },

            landForm: {
                land_id: null,
                affected_id: null,
                land_code: null,
                docs_type: null,
                docs_area: null,
                landowner: null,
                collected_by: null,
                total_affected_area: null,
                location: null,
                remark: null,
            },

            landDetailForm: {
                land_dt_id: null,
                land_id: null,
                land_dt_code: null,
                com_type: null,
                tower_no: null,
                land_type: null,
                land_category: null,
                pay_type: null,
                coordinate: null,
                affected_area: null,
                unit_price: null,
                amount: null,
                remark: null,
            },

            treePlantForm: {
                id: null,
                land_dt_id: null,
                category: null,
                item: null,
                type: null,
                area_m2: null,
                qty: null,
                unit: null,
                unit_price: null,
                amount: null,
                remark: null,
                product_kg_ha: null,
            },

            riceProductForm: {
                id: null,
                land_dt_id: null,
                rice_field: null,
                docs_area_ha: null,
                actual_area_m2: null,
                actual_area_ha: null,
                yield_ton_ha_year: null,
                yield_ton_year: null,
                rice_price_ton: null,
                recovery_period_year: null,
                amount: null,
                remark: null,
            },

            buildingForm: {
                building_id: null,
                land_dt_id: null,
                building_code: null,
                building_type: null,
                easting: null,
                northing: null,
                remark: null,
            },

            buildingDetailForm: {
                id: null,
                building_id: null,
                building_type: null,
                item: null,
                unit: null,
                rate: null,
                length_m: null,
                width_m: null,
                height_m: null,
                area_m2: null,
                volume_m3: null,
                unit_price: null,
                amount: null,
                remark: null,
            },

            lkpCode: [],
            lkpProvince: [],
            lkpDistrict: [],
            lkpVillage: [],

            priceLand: [],
            priceAgriculturalTree: [],
            priceIndustrialTree: [],
            priceStarchPlant: [],
            priceBambooOtherPlant: [],
            priceRiceProduct: [],
            priceBuilding: [],

            affectedData: [],
            affectedFileData: [],
            landData: [],
            landFileData: [],
            landDetailData: [],
            treePlantData: [],
            riceProductData: [],
            buildingData: [],
            buildingFileData: [],
            buildingDetailData: [],

            tempList: [],
            tempFile: [],
            filterData: [],
            filterData2: [],
            summaryData: [],

            displayPhoto:
                window.location.origin + "/assets/images/users/avatar-1.jpg",
            visibleImg: false,

            multipleImg: false,
            multiplePhoto: [],

            isLoading: false,
            affectedTypeData: ["ຢູ່ໃນບ້ານຖືກຜົນກະທົບ", "ຢູ່ນອກບ້ານຖືກຜົນກະທົບ"],

            interviewerText: "",
            search: "",
            view: "name",
            activeTab: this.$t("summarize-value"),
            action: "add",
            treeCategory: null,

            isSelectAllAffectedType: false,
            selectedAffectedType: [],
            isSelectAllProvince: false,
            selectedProvince: [],
            isSelectAllDistrict: false,
            selectedDistrict: [],

            authAffected: {},
            authBuilding: {},
            authLand: {},
            authTree: {},
            authRice: {},

            authNew: false,
            authEdit: false,
            authDelete: false,

            buildingDetailMode: false,
            isFetchLoading: false,
        };
    },

    mounted() {},

    methods: {
        printAssetForm() {
            const d = new Printd();
            d.print(document.getElementById("print-area-asset-form"), [
                "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css",
                `@media print {
                    .break-page {
                    page-break-before: always;
                }
                }`,
            ]);
        },
        printCompensationForm() {
            const d = new Printd();
            d.print(document.getElementById("print-area-compensation-form"), [
                "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css",
                `@media print {
                    .break-page {
                    page-break-before: always;
                }
                }`,
            ]);
        },
        totalNumber2word() {
            const total2word =
                this.landTotal +
                this.agriculturalTotal +
                this.industrialTotal +
                this.starchPlantTotal +
                this.bambooOtherTotal +
                this.riceProductTotal +
                this.buildingTotal;
            console.log(total2word);
            return numberToWord.num2wordLa(total2word, "LAK");
        },
        async fetchCRUD() {
            const items = [
                { submenu: "M01S01", data: "authAffected" },
                { submenu: "M01S02", data: "authLand" },
                { submenu: "M01S03", data: "authBuilding" },
                { submenu: "M01S04", data: "authTree" },
                { submenu: "M01S05", data: "authRice" },
            ];
            const responses = await Promise.all(
                items.map((item) => this.$api.fetchAuthCRUD(item.submenu))
            );

            responses.forEach((response, key) => {
                const dataObj = items[key].data;
                Object.entries(response).forEach(([key, value]) => {
                    this[dataObj][key] = !isNaN(value)
                        ? !!parseInt(value)
                        : value;
                });
            });
        },

        async fetchAuthAccess() {
            const acc = await this.$api.fetchAuthAccess();
            this.items[0].auth = !!parseInt(acc.M01S06); //ຂໍ້ມູນດິນປ່າຊ້າ ແລະ ດິນສັກສິດ
            this.items[1].auth = !!parseInt(acc.M01S09); //ຂໍ້ມູນເຂດສະຫງວນ 3 ປະເພດປ່າ
            this.items[2].auth = !!parseInt(acc.M01S07); //ຈັດການຂໍ້ມູນລະບົບ
        },

        async fetchLookup() {
            const tables = [
                "es_lkp_code",
                "es_price_land",
                "es_price_agricultural_tree",
                "es_price_industrial_tree",
                "es_price_starch_plant",
                "es_price_bamboo_other_plant",
                "es_price_rice_product",
                "es_price_building",
            ];

            const responses = await Promise.all(
                tables.map((item) => this.$api.fetchTable(item))
            );

            responses.forEach((response, key) => {
                const dataObj = this.$api.formatItem(
                    tables[key].replace(/es_/g, "")
                );
                this[dataObj] = response;
            });

            this.lkpVillage = await this.$api.fetchApi(
                "affected/village-lookup"
            );
        },

        async fetchData() {
            this.isLoading = true;

            await this.fetchCRUD();
            if (!this.authAffected.acc) return (this.isLoading = false);

            this.lkpProvince = await this.$api.fetchTable("es_lkp_province");
            this.lkpDistrict = await this.$api.fetchApi(
                "affected/district-lookup"
            );

            // affected type
            const defaultAffectedType = this.affectedTypeData.map(
                (value) => value
            );
            const filteredAffectedType = localStorage.getItem(
                "filtered-affected-type"
            );
            this.selectedAffectedType =
                JSON.parse(filteredAffectedType) || defaultAffectedType;

            // province
            const defaultProvince = this.lkpProvince
                .filter((e) => e.active == "1")
                .map((e) => e.province_la);
            const filteredProvince = localStorage.getItem("filtered-province");
            this.selectedProvince =
                JSON.parse(filteredProvince) || defaultProvince;

            // district
            const defaultDistrict = this.lkpDistrict
                .filter((e) => e.active == "1")
                .map((e) => e.district_la);
            const filteredDistrict = localStorage.getItem("filtered-district");
            this.selectedDistrict =
                JSON.parse(filteredDistrict) || defaultDistrict;

            // send request
            const promises = [
                this.fetchDataFunction("affected-data"),
                this.fetchDataFunction("affected-file-data"),
                this.fetchDataFunction("land-data"),
                this.fetchDataFunction("land-file-data"),
                this.fetchDataFunction("land-detail-data"),
                this.fetchDataFunction("tree-plant-data"),
                this.fetchDataFunction("rice-product-data"),
                this.fetchDataFunction("building-data"),
                this.fetchDataFunction("building-file-data"),
                this.fetchDataFunction("building-detail-data"),
            ];
            await Promise.all(promises);
            this.isLoading = false;

            await this.fetchLookup();
            await this.fetchAuthAccess();
        },

        newAffected() {
            this.action = "add";
            document
                .querySelectorAll('[id^="affected-modal-tab"]')
                .forEach((e) => {
                    e.id == "affected-modal-tab1"
                        ? e.classList.add("active")
                        : e.classList.remove("active");
                });

            document
                .querySelectorAll('[id^="affected-modal-cont"]')
                .forEach((e) => {
                    e.id == "affected-modal-cont1"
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
            // this.affectedForm.residence_note = "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ";

            const self = this;
            flatpickr("#interview-date", {
                altInput: true,
                altFormat: "d-m-Y",
                // defaultDate: this.globalParamStore.getTodayDate,
                disable: [
                    function (date) {
                        return (
                            date > self.globalParamStore.getLastAvailableDate
                        );
                    },
                ],
            }).clear();

            //set default date
            // this.affectedForm.interview_date = moment(
            //     this.globalParamStore.todayDate
            // ).format("YYYY-MM-DD");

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
                "/api/affected/add-affected",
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
                this.fetchDataFunction("affected-data"),
                this.fetchDataFunction("affected-file-data"),
            ]);

            this.search = this.affectedForm.affected_fullname_1st;
            $("#affected_modal").modal("hide");
            toastr.success("ເພີ່ມຂໍ້ມູນສຳເລັດແລ້ວ");
        },

        editAffected(params) {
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
                .querySelectorAll('[id^="affected-modal-cont"]')
                .forEach((e) => {
                    e.id == "affected-modal-cont1"
                        ? e.classList.add("active", "show")
                        : e.classList.remove("active", "show");
                });

            this.$refs.fileInput.value = null;
            this.$refs.photoFile.value = null;

            const data = params.data;
            this.fillForm("affectedForm", data);

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = data.interviewer
                ? data.interviewer.split(", ")
                : null;

            data.photo
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      data.photo)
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

            //set multiple photo
            this.multiplePhoto = this.tempFile
                .filter((e) =>
                    ["jpeg", "jpg", "png", "gif", "svg"].includes(e.file_type)
                )
                .map((e) => ({
                    title:
                        "ລະຫັດຜູຸ້ືກຜົນກະທົບ: " +
                        this.affectedForm.data_id +
                        " - " +
                        e.file_name,
                    src:
                        window.location.origin +
                        "/assets/images/affected_file/" +
                        e.file_path,
                }));

            $("#affected_modal").modal("show");
        },

        async updateAffected() {
            // check if province changed
            const origProvince =
                this.affectedData.find(
                    (e) => e.affected_id == this.affectedForm.affected_id
                )?.affected_province || "";

            const landDetail = this.landDetailData.filter(
                (e) => e.affected_id == this.affectedForm.affected_id
            ).length;

            // check if province changed and there is land detail
            if (
                origProvince !== this.affectedForm.affected_province &&
                landDetail > 0
            ) {
                return toastr.error(
                    "ທ່ານບໍ່ສາມາດປ່ຽນຊື່ແຂວງທີ່ຖືກຜົນກະທົບໄດ້ເນືອງຈາກວ່າທ່ານໄດ້ມີຂໍ້ມູນການຄິດໄລ່ໃນລາຍການຕ່າງໆຕາມແຂວງນີ້ແລ້ວເພາະວ່າຫົວໜ່ວຍລາຄາຂອງແຕ່ລະແຂວງມີຄວາມແຕກຕ່າງກັນ."
                );
            }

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
                        "/api/affected/update-affected",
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
                        this.fetchDataFunction("affected-data"),
                        this.fetchDataFunction("affected-file-data"),
                    ]);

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
                    "/api/affected/delete-affected",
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

                await Promise.all([
                    this.fetchDataFunction("affected-data"),
                    this.fetchDataFunction("affected-file-data"),
                ]);

                $("#delete-modal").modal("hide");
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (err) {
                toastr.error(`${err}`);
            }
        },

        async deleteAffectedFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete-affected-file",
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
                    await this.fetchDataFunction("affected-file-data");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        onTabSelected(tab) {
            if (this.activeTab !== tab) {
                this.activeTab = tab;
                // this.buildingDetailForm.building_id = null;
            }

            if (
                tab !== "ສະຫຼຸບລວມມູນຄ່າ" &&
                tab !== "ແບບຟອມແຈ້ງຊັບສິນແຕ່ລະຄອບຄົວ" &&
                tab !== "ແບບຟອມຢັ້ງຢືນການຮັບເງິນຊົດເຊີຍ"
            ) {
                const auth = {
                    ທີ່ດິນຖືກຜົນກະທົບ: this.authLand,
                    "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ": this.authTree,
                    ຜົນຜະລິດເຂົ້າ: this.authRice,
                    ສິ່ງປຸກສ້າງ: this.authBuilding,
                };

                this.authNew = auth[tab].new == true;
                this.authEdit = auth[tab].edit == true;
                this.authDelete = auth[tab].del == true;
            }
        },

        newRecord() {
            this.action = "add";
            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "add-land";

                    document
                        .getElementById("land-modal-tab")
                        .classList.remove("d-none");

                    document
                        .getElementById("land-modal-header")
                        .classList.remove("bg-light");

                    document.getElementById("land-modal-title").textContent =
                        this.$t("add-new-land-data");
                    // document.getElementById("land-modal-title").textContent = "ເພີ່ມຂໍ້ມູນທີ່ດິນຖືກຜົນກະທົບ";

                    document
                        .querySelectorAll('[id^="land-tab2"]')
                        .forEach((e) => e.classList.remove("d-none"));

                    document
                        .querySelectorAll('[id^="land-modal-tab3"]')
                        .forEach((e) => e.classList.add("disabled"));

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
                    this.resetForm("landDetailForm");
                    this.landDetailForm.tower_no = "AT-";
                    this.tempFile = [];
                    this.tempList = [];
                    this.$refs.fileInput.value = null;

                    this.landForm.affected_id = this.affectedForm.affected_id;

                    const id = (this.landForm.land_code =
                        this.affectedForm.data_id +
                        "-L" +
                        parseInt(this.landFilterData.length + 1));

                    this.landDetailForm.land_dt_code =
                        this.landForm.land_code + "-1";

                    $("#land_modal").modal("show");
                    break;

                case "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ":
                    document.getElementById("tree-modal-title").textContent =
                        "ເພີ່ມລາຍການຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ";
                    this.resetForm("treePlantForm");
                    this.treeCategory = null;
                    this.tempList = [];
                    $("#tree_plant_modal").modal("show");
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    this.resetForm("riceProductForm");
                    this.tempList = [];
                    $("#rice_product_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "add-building";
                    this.buildingDetailMode = false;

                    document
                        .getElementById("building-modal-tab")
                        .classList.remove("d-none");

                    document
                        .getElementById("building-modal-header")
                        .classList.remove("bg-light");

                    document.getElementById(
                        "building-modal-title"
                    ).textContent = "ເພີ່ມຂໍ້ມູນສິ່ງປຸກສ້າງ";

                    document
                        .querySelectorAll('[id^="building-tab2"]')
                        .forEach((e) => e.classList.remove("d-none"));

                    document
                        .querySelectorAll('[id^="building-modal-tab3"]')
                        .forEach((e) => e.classList.add("disabled"));

                    document
                        .querySelectorAll('[id^="building-modal-tab"]')
                        .forEach((e) => {
                            e.id == "building-modal-tab1"
                                ? e.classList.add("active")
                                : e.classList.remove("active");
                        });

                    document
                        .querySelectorAll('[id^="buildingModalTab"]')
                        .forEach((e) => {
                            e.id == "buildingModalTab1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    // // clear building form except building_id
                    // Object.keys(this.buildingForm).forEach((key) => {
                    //     key !== "building_id"
                    //         ? (this.buildingForm[key] = null)
                    //         : "";
                    // });

                    // // clear building detail form except building_id
                    // Object.keys(this.buildingDetailForm).forEach((key) => {
                    //     key !== "building_id"
                    //         ? (this.buildingDetailForm[key] = null)
                    //         : "";
                    // });

                    this.resetForm("buildingForm");
                    this.resetForm("buildingDetailForm");
                    this.tempFile = [];
                    this.tempList = [];

                    $("#building_modal").modal("show");
                    break;
            }
        },

        newRecord2(params) {
            this.action = "add";
            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "add-land-detail";

                    document
                        .getElementById("land-modal-tab")
                        .classList.add("d-none");

                    document
                        .getElementById("land-modal-header")
                        .classList.add("bg-light");

                    document.getElementById("land-modal-title").textContent =
                        "ເພີ່ມລາຍການປະເພດຕອນດິນ " + params.data.land_code;

                    document
                        .querySelectorAll('[id^="landModalTab"]')
                        .forEach((e) => {
                            e.id == "landModalTab2"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.resetForm("landDetailForm");
                    this.landDetailForm.tower_no = "AT-";
                    this.tempList = [];

                    this.fillForm("landForm", params.data);
                    this.landDetailForm.land_id = params.data.land_id;

                    const count = this.landDetailFilterData.filter(
                        (e) => e.land_id == params.data.land_id
                    );

                    this.landDetailForm.land_dt_code =
                        params.data.land_code +
                        "-" +
                        parseInt(count.length + 1);

                    $("#land_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "add-building-detail";
                    this.buildingDetailMode = false;
                    document
                        .getElementById("building-modal-tab")
                        .classList.add("d-none");

                    document
                        .getElementById("building-modal-header")
                        .classList.add("bg-light");

                    document.getElementById(
                        "building-modal-title"
                    ).textContent =
                        "ເພີ່ມລາຍການສິ່ງປຸກສ້າງ " + params.data.building_code;

                    document
                        .querySelectorAll('[id^="buildingModalTab"]')
                        .forEach((e) => {
                            e.id == "buildingModalTab2"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.resetForm("buildingDetailForm");
                    this.tempList = [];
                    this.buildingDetailForm.building_id =
                        params.data.building_id;

                    $("#building_modal").modal("show");
            }
        },

        editRecord(params) {
            this.action = "update";
            const data = params.data;

            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "edit-land-detail";

                    document
                        .getElementById("land-modal-tab")
                        .classList.add("d-none");

                    document
                        .getElementById("land-modal-header")
                        .classList.add("bg-light");

                    document.getElementById("land-modal-title").textContent =
                        "ແກ້ໄຂລາຍການປະເພດຕອນດິນ";

                    document
                        .querySelectorAll('[id^="landModalTab"]')
                        .forEach((e) => {
                            e.id == "landModalTab2"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.tempList = [];
                    const found = this.landFilterData.find(
                        (e) => e.land_id == data.land_id
                    );
                    this.fillForm("landForm", found);
                    this.fillForm("landDetailForm", data);

                    $("#land_modal").modal("show");
                    break;

                case "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ":
                    this.tempList = [];
                    this.treeCategory = data.category.startsWith(
                        "ຕົ້ນໄມ້ກະສິກຳ"
                    )
                        ? "ຕົ້ນໄມ້ກະສິກຳ"
                        : data.category;

                    document.getElementById("tree-modal-title").textContent =
                        "ແກ້ໄຂລາຍການ" + data.category;

                    this.fillForm("treePlantForm", data);

                    const product_kg_ha =
                        this.priceStarchPlant.find(
                            (e) =>
                                e.province ==
                                    this.affectedForm.affected_province &&
                                e.item == this.treePlantForm.item
                        )?.product_kg_ha || null;
                    this.treePlantForm.product_kg_ha = product_kg_ha;

                    $("#tree_plant_modal").modal("show");
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    this.tempList = [];
                    this.fillForm("riceProductForm", data);

                    $("#rice_product_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "edit-building-detail";
                    this.buildingDetailMode = false;

                    document
                        .getElementById("building-modal-tab")
                        .classList.add("d-none");

                    document
                        .getElementById("building-modal-header")
                        .classList.add("bg-light");

                    document.getElementById(
                        "building-modal-title"
                    ).textContent = "ແກ້ໄຂລາຍການສິ່ງປຸກສ້າງ";

                    document
                        .querySelectorAll('[id^="buildingModalTab"]')
                        .forEach((e) => {
                            e.id == "buildingModalTab2"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.tempList = [];
                    this.fillForm("buildingDetailForm", data);
                    this.buildingDetailMode = !this.priceBuilding.find(
                        (e) => e.item === data.item
                    );

                    $("#building_modal").modal("show");
                    break;
            }
        },

        editRecord2(params) {
            this.action = "update";
            const data = params.data;

            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "edit-land";
                    document
                        .getElementById("land-modal-tab")
                        .classList.remove("d-none");

                    document
                        .getElementById("land-modal-header")
                        .classList.remove("bg-light");

                    document.getElementById("land-modal-title").textContent =
                        "ແກ້ໄຂຂໍ້ມູນທີ່ດິນຖືກຜົນກະທົບ";

                    document
                        .querySelectorAll('[id^="land-tab2"]')
                        .forEach((e) => e.classList.add("d-none"));

                    document
                        .querySelectorAll('[id^="land-modal-tab3"]')
                        .forEach((e) => e.classList.remove("disabled"));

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

                    this.$refs.fileInput.value = null;
                    this.fillForm("landForm", data);
                    this.tempFile = this.landFileData.filter(
                        (e) => e.land_id == data.land_id
                    );

                    $("#land_modal").modal("show");
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "edit-building";
                    document
                        .getElementById("building-modal-tab")
                        .classList.remove("d-none");

                    document
                        .getElementById("building-modal-header")
                        .classList.remove("bg-light");

                    document.getElementById(
                        "building-modal-title"
                    ).textContent = "ແກ້ໄຂຂໍ້ມູນສິ່ງປຸກສ້າງ";

                    document
                        .querySelectorAll('[id^="building-tab2"]')
                        .forEach((e) => e.classList.add("d-none"));

                    document
                        .querySelectorAll('[id^="building-modal-tab3"]')
                        .forEach((e) => e.classList.remove("disabled"));

                    document
                        .querySelectorAll('[id^="building-modal-tab"]')
                        .forEach((e) => {
                            e.id == "building-modal-tab1"
                                ? e.classList.add("active")
                                : e.classList.remove("active");
                        });

                    document
                        .querySelectorAll('[id^="buildingModalTab"]')
                        .forEach((e) => {
                            e.id == "buildingModalTab1"
                                ? e.classList.add("active", "show")
                                : e.classList.remove("active", "show");
                        });

                    this.$refs.fileInput.value = null;
                    this.fillForm("buildingForm", data);
                    this.tempFile = this.buildingFileData.filter(
                        (e) => e.building_id == data.building_id
                    );

                    $("#building_modal").modal("show");
                    break;
            }
        },

        deleteRecord(params) {
            this.action = "delete";

            const data = params.data;
            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "delete-land-detail";
                    this.landDetailForm.land_dt_id = data.land_dt_id;
                    break;

                case "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ":
                    this.treePlantForm.id = data.id;
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    this.riceProductForm.id = data.id;
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "delete-building-detail";
                    this.buildingDetailForm.id = data.id;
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

        deleteRecord2(params) {
            this.action = "delete";

            const data = params.data;
            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    this.action = "delete-land";
                    this.landForm.land_id = data.land_id;
                    this.tempFile = this.landFileData.filter(
                        (e) => e.land_id == data.land_id
                    );
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    this.action = "delete-building";
                    this.buildingForm.building_id = data.building_id;
                    this.tempFile = this.buildingFileData.filter(
                        (e) => e.building_id == data.building_id
                    );
                    break;
            }

            $("#delete-modal").modal("show");
        },

        async deleteConfirm() {
            switch (this.activeTab) {
                case "ທີ່ດິນຖືກຜົນກະທົບ":
                    await (this.action === "delete-land"
                        ? this.deleteLand()
                        : this.deleteLandDetail());
                    break;

                case "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ":
                    await this.deleteTreePlant();
                    break;

                case "ຜົນຜະລິດເຂົ້າ":
                    await this.deleteRiceProduct();
                    break;

                case "ສິ່ງປຸກສ້າງ":
                    await (this.action === "delete-building"
                        ? this.deleteBuilding()
                        : this.deleteBuildingDetail());
                    break;

                default:
                    await this.deleteAffected();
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

            // append land detail data to form
            this.tempList.forEach((item, index) => {
                Object.entries(item).forEach(([key, value]) => {
                    fd.append(`landDetail[${index}][${key}]`, value);
                });
            });

            // send request to insert data
            const response = await axios.post("/api/affected/add-land", fd, {
                headers: {
                    "Content-Type": "multipart/form-data",
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });

            if (!response.data.success)
                return toastr.error(response.data.message);

            $("#land_modal").modal("hide");
            this.isFetchLoading = true;
            await Promise.all([
                this.fetchDataFunction("land-data"),
                this.fetchDataFunction("land-detail-data"),
                this.fetchDataFunction("land-file-data"),
            ]);
            this.isFetchLoading = false;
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
                        "/api/affected/update-land",
                        fd,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#land_modal").modal("hide");
                    this.isFetchLoading = true;
                    await Promise.all([
                        this.fetchDataFunction("land-data"),
                        this.fetchDataFunction("land-file-data"),
                        this.fetchDataFunction("land-detail-data"),
                    ]);
                    this.isFetchLoading = false;
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteLand() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-land",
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

                $("#delete-modal").modal("hide");
                this.isFetchLoading = true;
                await Promise.all([
                    this.fetchDataFunction("land-data"),
                    this.fetchDataFunction("land-file-data"),
                    this.fetchDataFunction("land-detail-data"),
                    this.fetchDataFunction("tree-plant-data"),
                    this.fetchDataFunction("rice-product-data"),
                    this.fetchDataFunction("building-data"),
                    this.fetchDataFunction("building-detail-data"),
                ]);
                this.isFetchLoading = false;
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        async deleteLandFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete-land-file",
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
                    await this.fetchDataFunction("land-file-data");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        async addLandDetail() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add-land-detail",
                    {
                        dataList: this.tempList,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                $("#land_modal").modal("hide");
                this.isFetchLoading = true;
                await this.fetchDataFunction("land-detail-data");
                this.isFetchLoading = false;
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateLandDetail() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update-land-detail",
                        this.landDetailForm,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#land_modal").modal("hide");
                    console.log(this.selectedAffectedType);
                    console.log(this.selectedProvince);
                    console.log(this.selectedDistrict);

                    await this.fetchDataFunction("land-detail-data");

                    this.isFetchLoading = true;
                    await Promise.all([
                        this.fetchDataFunction("land-detail-data"),
                        this.fetchDataFunction("tree-plant-data"),
                        this.fetchDataFunction("rice-product-data"),
                        this.fetchDataFunction("building-data"),
                        this.fetchDataFunction("building-detail-data"),
                    ]);
                    this.isFetchLoading = false;
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async addBuilding() {
            let fd = new FormData();

            // append files to temp
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                fd.append("files[" + i + "]", f.file);
            }

            // append building data to form
            Object.keys(this.buildingForm).forEach((key) => {
                if (this.buildingForm[key])
                    fd.append(key, this.buildingForm[key]);
            });

            // append building detail data to form
            this.tempList.forEach((item, index) => {
                Object.entries(item).forEach(([key, value]) => {
                    fd.append(`buildingDetail[${index}][${key}]`, value);
                });
            });

            // send request to insert data
            const response = await axios.post(
                "/api/affected/add-building",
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

            $("#building_modal").modal("hide");
            this.isFetchLoading = true;
            await Promise.all([
                this.fetchDataFunction("building-data"),
                this.fetchDataFunction("building-detail-data"),
                this.fetchDataFunction("building-file-data"),
            ]);
            this.isFetchLoading = false;
            toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
        },

        async updateBuilding() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                let fd = new FormData();
                for (let i = 0; i < this.tempFile.length; i++) {
                    let f = this.tempFile[i];
                    f.note == "new"
                        ? fd.append("files[" + i + "]", f.file)
                        : "";
                }

                Object.keys(this.buildingForm).forEach((key) => {
                    if (this.buildingForm[key])
                        fd.append(key, this.buildingForm[key]);
                });

                try {
                    const response = await axios.post(
                        "/api/affected/update-building",
                        fd,
                        {
                            headers: {
                                "Content-Type": "multipart/form-data",
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#building_modal").modal("hide");
                    this.isFetchLoading = true;
                    await Promise.all([
                        this.fetchDataFunction("building-data"),
                        this.fetchDataFunction("building-detail-data"),
                        this.fetchDataFunction("building-file-data"),
                    ]);
                    this.isFetchLoading = false;
                    toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteBuilding() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-building",
                    {
                        building_id: this.buildingForm.building_id,
                        fileList: this.tempFile,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                $("#delete-modal").modal("hide");
                this.isFetchLoading = true;
                await Promise.all([
                    this.fetchDataFunction("building-data"),
                    this.fetchDataFunction("building-detail-data"),
                    this.fetchDataFunction("building-file-data"),
                ]);
                this.isFetchLoading = false;
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        async addBuildingDetail() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add-building-detail",
                    {
                        dataList: this.tempList,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                $("#building_modal").modal("hide");
                this.isFetchLoading = true;
                await this.fetchDataFunction("building-detail-data");
                this.isFetchLoading = false;
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateBuildingDetail() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update-building-detail",
                        this.buildingDetailForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#building_modal").modal("hide");
                    this.isFetchLoading = true;
                    await this.fetchDataFunction("building-detail-data");
                    this.isFetchLoading = false;
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteBuildingDetail() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-building-detail",
                    {
                        id: this.buildingDetailForm.id,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                $("#delete-modal").modal("hide");
                this.isFetchLoading = true;
                await this.fetchDataFunction("building-detail-data");
                this.isFetchLoading = false;
                toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        calculateAreaHa() {
            this.riceProductForm.actual_area_ha = this.riceProductForm
                .actual_area_m2
                ? this.riceProductForm.actual_area_m2 / 10000
                : null;

            const calculatedYield =
                (this.riceProductForm.actual_area_m2 / 10000) *
                this.riceProductForm.yield_ton_ha_year;

            this.riceProductForm.yield_ton_year =
                Math.round(calculatedYield * 100000) / 100000;
        },

        calculateAreaM2() {
            this.riceProductForm.actual_area_m2 = this.riceProductForm
                .actual_area_ha
                ? this.riceProductForm.actual_area_ha * 10000
                : null;
        },

        calcActualProductKg() {
            const calc =
                (this.treePlantForm.product_kg_ha / 10000) *
                this.treePlantForm.area_m2;
            this.treePlantForm.qty = Math.round(calc * 10000) / 10000;
        },

        async addRiceProduct() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add-rice-product",
                    {
                        dataList: this.tempList,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                await this.fetchDataFunction("rice-product-data");
                $("#rice_product_modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateRiceProduct() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update-rice-product",
                        this.riceProductForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#rice_product_modal").modal("hide");
                    this.isFetchLoading = true;
                    await this.fetchDataFunction("rice-product-data");
                    this.isFetchLoading = false;
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteRiceProduct() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-rice-product",
                    { id: this.riceProductForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchDataFunction("rice-product-data");

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        async deleteLandDetail() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-land-detail",
                    { id: this.landDetailForm.land_dt_id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchDataFunction("land-detail-data");

                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("Error! Deleting data", error);
            }
        },

        addLandDetailToTemp() {
            const f = this.landDetailForm;
            if (
                !f.land_dt_code ||
                !f.com_type ||
                !f.land_type ||
                !f.land_category ||
                !f.pay_type ||
                !f.affected_area ||
                !f.unit_price
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.landDetailData.some(
                    (e) =>
                        e.land_id == f.land_id &&
                        e.land_dt_code == f.land_dt_code
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.tempList.find(
                (e) =>
                    e.land_id == f.land_id && e.land_dt_code == f.land_dt_code
            );
            if (found) {
                return toastr.error(
                    "ລະຫັດປະເພດຕອນດິນນີ້ມີແລ້ວດ້ານລຸ່ມ, ກະລຸນາກວດຄືນ"
                );
            } else {
                this.tempList.push({
                    ...f,
                    land_code: this.landForm.land_code,
                    docs_type: this.landForm.docs_type,
                    location: this.landForm.location,
                });

                const match = this.landDetailForm.land_dt_code.match(/(\d+)$/);
                const lastNo = Number(match[1]) + 1;
                this.landDetailForm.land_dt_code =
                    this.landForm.land_code + "-" + lastNo;
            }

            // reset form
            Object.assign(f, {
                affected_area: null,
                remark: null,
            });
        },

        addTreePlantToTemp() {
            const f = this.treePlantForm;
            if (
                !f.land_dt_id ||
                !f.category ||
                !f.item ||
                !f.type ||
                !f.qty ||
                !f.unit ||
                !f.unit_price ||
                !this.treeCategory
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.treePlantData.some(
                    (e) =>
                        e.affected_id == this.affectedForm.affected_id &&
                        e.land_dt_id == f.land_dt_id &&
                        e.category == f.category &&
                        e.item == f.item &&
                        e.type == f.type
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.tempList.find(
                (e) =>
                    e.land_dt_id == f.land_dt_id &&
                    e.category == f.category &&
                    e.item == f.item &&
                    e.type == f.type
            );
            if (found) {
                found.qty += f.qty;
                found.amount = found.qty * found.unit_price;
            } else {
                const landCode = this.landDetailFilterData.find(
                    (e) => e.land_dt_id == f.land_dt_id
                );
                this.tempList.push({
                    ...f,
                    land_dt_code: landCode.land_dt_code,
                });
            }

            // reset form
            if (
                this.treeCategory == "ພືດທາດແປ້ງ" ||
                this.treeCategory == "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ"
            ) {
                Object.assign(f, {
                    item: null,
                    area_m2: null,
                    qty: null,
                    remark: null,
                });
            } else {
                Object.assign(f, {
                    type: null,
                    qty: null,
                    remark: null,
                });
            }
        },

        addRiceProductToTemp() {
            const f = this.riceProductForm;
            if (
                !f.land_dt_id ||
                !f.rice_field ||
                !f.actual_area_m2 ||
                !f.actual_area_ha ||
                !f.yield_ton_ha_year ||
                !f.rice_price_ton ||
                !f.recovery_period_year
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.riceProductData.some(
                    (e) =>
                        e.land_dt_id == f.land_dt_id &&
                        e.rice_field == f.rice_field
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.tempList.find(
                (e) =>
                    e.land_dt_id == f.land_dt_id && e.rice_field == f.rice_field
            );
            if (found) {
                return toastr.error("ຂໍ້ມູນນີ້ມີແລ້ວດ້ານລຸ່ມ, ກະລຸນາກວດຄືນ.");
            } else {
                const landCode = this.landDetailFilterData.find(
                    (e) => e.land_dt_id == f.land_dt_id
                );
                this.tempList.push({
                    ...f,
                    land_dt_code: landCode.land_dt_code,
                });
            }

            // reset form
            Object.assign(f, {
                rice_field: null,
                actual_area_m2: null,
                actual_area_ha: null,
                remark: null,
            });
        },
        addBuildingDetailToTemp() {
            // alert("hahahah");
            if (!!this.buildingDetailFormValidate)
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");
            // check if already exist in database then return error
            const f = this.buildingDetailForm;
            if (
                this.buildingDetailData.some(
                    (e) =>
                        e.building_id == f.building_id &&
                        e.building_type == f.building_type &&
                        e.item == f.item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.tempList.find(
                (e) =>
                    e.building_id == f.building_id &&
                    e.building_type == f.building_type &&
                    e.item == f.item
            );
            if (found) {
                return toastr.error("ຂໍ້ມູນນີ້ມີແລ້ວດ້ານລຸ່ມ, ກະລຸນາກວດຄືນ.");
            } else {
                this.tempList.push({ ...f });
            }

            // reset form
            Object.assign(f, {
                item: null,
                width_m: null,
                length_m: null,
                height_m: null,
            });
        },

        onBuildingTypeSelected() {
            this.buildingDetailForm.building_type == "ອາຄານແບບໄລ່ແຍກ ຫຼື ອື່ນໆ"
                ? (this.buildingDetailMode = true)
                : (this.buildingDetailMode = false);

            Object.assign(this.buildingDetailForm, {
                item: null,
                unit: null,
                rate: null,
            });

            this.buildingDetailForm.unit =
                this.priceBuilding.find(
                    (e) =>
                        e.province === this.affectedForm.affected_province &&
                        e.building_type ===
                            this.buildingDetailForm.building_type
                )?.unit || null;
        },

        onBuildingItemSelected() {
            const { building_type, unit, rate } = this.buildingDetailForm;
            const elementId =
                building_type !== "ເຮືອນ"
                    ? { ມຍ: "buildLength", ມ2: "buildWidth" }[unit]
                    : rate !== ""
                    ? "buildWidth"
                    : null;
            if (elementId) document.getElementById(elementId).focus();
        },

        onBuildingRateSelected() {
            document.getElementById("buildWidth").focus();
        },

        onTreeCategorySelected() {
            this.treePlantForm.item = null;
            this.treePlantForm.qty = null;

            this.treePlantForm.type =
                this.treeCategory == "ພືດທາດແປ້ງ" ||
                this.treeCategory == "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ"
                    ? "ໃຫ້ຜົນຜະລິດ"
                    : null;
        },

        onTreeItemSelected() {
            this.treePlantForm.qty = null;

            if (
                this.treeCategory == "ພືດທາດແປ້ງ" ||
                this.treeCategory == "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ"
            ) {
                this.treePlantForm.type = "ໃຫ້ຜົນຜະລິດ";
                document.getElementById("tree-qty").focus();
            } else {
                this.treePlantForm.type = null;
            }
        },

        onTreeTypeSelected() {
            document.getElementById("tree-qty").focus();
        },

        async addTreePlant() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("ບໍ່ມີລະຫັດຂອງຜູ້ຖືກກະທົບ.");

                const response = await axios.post(
                    "api/affected/add-tree-plant",
                    {
                        affectedId: this.affectedForm.affected_id,
                        dataList: this.tempList,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                if (!response.data.success)
                    return toastr.error(response.data.message);

                $("#tree_plant_modal").modal("hide");
                this.isFetchLoading = true;
                await this.fetchDataFunction("tree-plant-data");
                this.isFetchLoading = false;
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        async updateTreePlant() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/update-tree-plant",
                        this.treePlantForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    $("#tree_plant_modal").modal("hide");
                    this.isFetchLoading = true;
                    await this.fetchDataFunction("tree-plant-data");
                    this.isFetchLoading = false;
                    toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                } catch (error) {
                    toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ");
                }
            }
        },

        async deleteTreePlant() {
            try {
                const response = await axios.post(
                    "/api/affected/delete-tree-plant",
                    { id: this.treePlantForm.id },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.fetchDataFunction("tree-plant-data");
                $("#delete-modal").modal("hide");
                toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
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

        // async fetchFunction(item) {
        //     const response = await axios.get(`/api/affected/${item}_detail`, {
        //         headers: {
        //             Authorization: "Bearer " + this.authStore.getToken,
        //         },
        //     });
        //     this[`${this.formatItem(item)}Data`] = response.data;
        // },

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
                        "/api/affected/delete-land-file",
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
                    await this.fetchDataFunction("land-file-data");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        downloadBuildingFile(file) {
            const url = `/api/download/building_file/${file}`;
            window.location.href = url;
        },

        viewBuildingFile(file) {
            window.open(
                window.location.origin + "/assets/images/building_file/" + file,
                "_blank"
            );
        },

        async deleteBuildingFile(id, path, inx) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?\nການລົບຂອງທ່ານຈະລົບຂໍ້ມູນອອກຈາກຖານຂໍ້ມູນ."
            );
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete-building-file",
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
                    await this.fetchDataFunction("building-file-data");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        onLandPayTypeChange() {
            setTimeout(() => {
                if (!this.landDetailForm.unit_price)
                    return toastr.warning(
                        "ບໍ່ມີຂໍ້ມູນຫົວໜ່ວຍລາຄາສຳລັບລາຍການນີ້."
                    );
            }, 500);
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
                    (e) => e.affected_id == params.data.id
                );
            }

            this.tempFile.length > 0
                ? $("#attachment_modal").modal("show")
                : toastr.info("ບໍ່ມີຂໍ້ມູນໄຟລ໌");
        },

        downloadAffectedFile(file) {
            const url = `/api/download/affected_file/${file}`;
            window.location.href = url;
        },

        viewDetail(params) {
            this.view = "detail";
            this.activeTab = "ສະຫຼຸບລວມມູນຄ່າ";

            const data = params.data;
            this.fillForm("affectedForm", data);
            this.interviewerText = data.interviewer;

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = data.interviewer
                ? data.interviewer.split(", ")
                : null;

            data.photo
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      data.photo)
                : (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/users/avatar-1.jpg");
        },

        viewAffectedFile(file) {
            window.open(
                window.location.origin + "/assets/images/affected_file/" + file,
                "_blank"
            );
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
            this.affectedForm.photo = event.target.files[0];
            if (event.target.files[0]) {
                let reader = new FileReader();
                reader.readAsDataURL(this.affectedForm.photo);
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
            return typeof data[key] == "number";
        },

        formatHeaderName(key) {
            return key
                .replace(/_/g, " ") // Replace underscores with spaces
                .replace(/([a-z])([A-Z])/g, "$1 $2") // Add space before capital letters
                .replace(/\b\w/g, (char) => char.toUpperCase()); // Capitalize first letters
        },

        selectAllAffectedType() {
            this.selectedAffectedType = this.isSelectAllAffectedType
                ? []
                : this.affectedTypeData.map((value) => value);
        },

        selectAllProvince() {
            this.selectedProvince = this.isSelectAllProvince
                ? []
                : this.optProvince.map((value) => value);
        },

        selectAllDistrict() {
            this.selectedDistrict = this.isSelectAllDistrict
                ? []
                : this.districtList.map((value) => value);
        },

        filterOpen() {
            // this.searchDivision = "";

            const defaultAffectedType = this.affectedTypeData.map(
                (value) => value
            );
            const filteredAffectedType = localStorage.getItem(
                "filtered-affected-type"
            );
            this.selectedAffectedType =
                JSON.parse(filteredAffectedType) || defaultAffectedType;

            const defaultProvince = this.optProvince.map((value) => value);
            const filteredProvince = localStorage.getItem("filtered-province");
            this.selectedProvince =
                JSON.parse(filteredProvince) || defaultProvince;

            const defaultDistrict = this.districtList.map((value) => value);
            const filteredDistrict = localStorage.getItem("filtered-district");
            this.selectedDistrict =
                JSON.parse(filteredDistrict) || defaultDistrict;

            $("#filter-offcanvas").offcanvas("show");
        },

        async filterSubmit() {
            localStorage.setItem(
                "filtered-affected-type",
                JSON.stringify(this.selectedAffectedType)
            );

            localStorage.setItem(
                "filtered-province",
                JSON.stringify(this.selectedProvince)
            );

            localStorage.setItem(
                "filtered-district",
                JSON.stringify(this.selectedDistrict)
            );

            this.isLoading = true;
            const promises = [
                this.fetchDataFunction("affected-data"),
                this.fetchDataFunction("land-data"),
                this.fetchDataFunction("land-file-data"),
                this.fetchDataFunction("land-detail-data"),
                this.fetchDataFunction("tree-plant-data"),
                this.fetchDataFunction("rice-product-data"),
                this.fetchDataFunction("building-data"),
                this.fetchDataFunction("building-file-data"),
                this.fetchDataFunction("building-detail-data"),
            ];
            await Promise.all(promises);
            this.isLoading = false;
        },

        async filterReset() {
            localStorage.removeItem("filtered-affected-type");
            localStorage.removeItem("filtered-province");
            localStorage.removeItem("filtered-district");

            this.selectedAffectedType = this.affectedTypeData.map(
                (value) => value
            );

            this.selectedProvince = this.lkpProvince
                .filter((e) => e.active == "1")
                .map((e) => e.province_la);

            this.selectedDistrict = this.lkpDistrict
                .filter((e) => e.active == "1")
                .map((e) => e.district_la);

            this.isLoading = true;
            const promises = [
                this.fetchDataFunction("affected-data"),
                this.fetchDataFunction("land-data"),
                this.fetchDataFunction("land-file-data"),
                this.fetchDataFunction("land-detail-data"),
                this.fetchDataFunction("tree-plant-data"),
                this.fetchDataFunction("rice-product-data"),
                this.fetchDataFunction("building-data"),
                this.fetchDataFunction("building-file-data"),
                this.fetchDataFunction("building-detail-data"),
            ];
            await Promise.all(promises);
            this.isLoading = false;
        },

        async fetchDataFunction(item) {
            const affectedType = this.selectedAffectedType;
            const province = this.selectedProvince;
            const district = this.selectedDistrict;

            const response = await axios.get(
                `/api/affected/${item}?affectedType=${affectedType}&province=${province}&district=${district}`,
                {
                    headers: {
                        Authorization: `Bearer  ${this.authStore.getToken}`,
                    },
                }
            );
            this[this.$api.formatItem(item)] = response.data;
        },

        viewImage(params) {
            this.visibleImg = true;
            this.displayPhoto =
                window.location.origin +
                "/assets/images/affected_people/" +
                params.data.photo;
        },
    },

    async created() {
        await this.fetchData();
    },

    watch: {
        selectedAffectedType(newVal) {
            newVal?.length > 0 && newVal.length == this.affectedTypeData.length
                ? (this.isSelectAllAffectedType = true)
                : (this.isSelectAllAffectedType = false);
        },

        selectedProvince(newVal) {
            newVal?.length > 0 && newVal.length == this.optProvince.length
                ? (this.isSelectAllProvince = true)
                : (this.isSelectAllProvince = false);

            const defaultDistrict = this.districtList.map((value) => value);
            const filteredDistrict = localStorage.getItem("filtered-district");
            this.selectedDistrict =
                JSON.parse(filteredDistrict) || defaultDistrict;

            const oldSelectedDistrict = new Set(this.selectedDistrict);
            const newList = this.districtList
                .filter((e) => oldSelectedDistrict.has(e))
                .map((e) => e);

            this.selectedDistrict = newList;
        },

        selectedDistrict(newVal) {
            newVal?.length > 0 && newVal.length == this.districtList.length
                ? (this.isSelectAllDistrict = true)
                : (this.isSelectAllDistrict = false);
        },

        landCategory(newVal) {
            this.landDetailForm.land_category = newVal;
        },

        // payType(newVal) {
        //     this.landDetailForm.pay_type = newVal;
        // },

        landUnitPrice(newVal) {
            this.landDetailForm.unit_price = newVal;
        },

        landAmountCalc(newVal) {
            this.landDetailForm.amount = newVal;
        },

        treePlantCategory(newVal) {
            this.treePlantForm.category = newVal;
        },

        treePlantUnit(newVal) {
            this.treePlantForm.unit = newVal;
        },

        treePlantUnitPrice(newVal) {
            newVal ? (this.treePlantForm.unit_price = newVal) : null;
        },

        treePlantProduct(newVal) {
            this.treePlantForm.product_kg_ha = newVal;
        },

        treePlantAmountCalc(newVal) {
            this.treePlantForm.amount = newVal;
        },

        riceAmountCalc(newVal) {
            this.riceProductForm.amount = newVal;
        },

        // areaHectareCalc(newVal) {
        //     this.riceProductForm.actual_area_ha = newVal;
        // },

        // actualRiceYieldCalc(newVal) {
        //     this.riceProductForm.yield_ton_year = newVal;
        // },

        "affectedForm.affected_province"(newVal) {
            this.affectedForm.residence_note === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                ? (this.affectedForm.residence_province = newVal)
                : null;
        },

        "affectedForm.affected_district"(newVal) {
            this.affectedForm.residence_note === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                ? (this.affectedForm.residence_district = newVal)
                : null;
        },

        "affectedForm.affected_village"(newVal) {
            this.affectedForm.residence_note === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                ? (this.affectedForm.residence_village = newVal)
                : null;
        },

        "affectedForm.residence_note"(newVal) {
            this.affectedForm.residence_province =
                newVal === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                    ? this.affectedForm.affected_province
                    : null;

            this.affectedForm.residence_district =
                newVal === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                    ? this.affectedForm.affected_district
                    : null;

            this.affectedForm.residence_village =
                newVal === "ຢູ່ໃນບ້ານຖືກຜົນກະທົບ"
                    ? this.affectedForm.affected_village
                    : null;
        },

        "riceProductForm.rice_field"(newVal) {
            const data =
                this.priceRiceProduct.find(
                    (e) =>
                        e.province == this.affectedForm.affected_province &&
                        e.district == this.affectedForm.affected_district &&
                        e.rice_field == newVal &&
                        e.active == "1"
                ) || {};

            this.riceProductForm.rice_price_ton = data.rice_price_ton || "";
            this.riceProductForm.yield_ton_ha_year =
                data.yield_ton_ha_year || "";

            this.riceProductForm.recovery_period_year =
                data.recovery_period_year || "";
        },

        // buildingUnit(newVal) {
        //     console.log("unit:", newVal);

        //     newVal
        //         ? (this.buildingDetailForm.unit = newVal)
        //         : this.buildingDetailForm.unit;
        // },

        buildingUnitPrice(newVal) {
            newVal
                ? (this.buildingDetailForm.unit_price = newVal)
                : this.buildingDetailForm.unit_price;
        },

        buildingAreaCalc(newVal) {
            this.buildingDetailForm.area_m2 = newVal;
        },

        buildingVolumeCalc(newVal) {
            this.buildingDetailForm.volume_m3 = newVal;
        },

        buildingAmountCalc(newVal) {
            this.buildingDetailForm.amount = newVal;
        },

        buildingDetailMode(newVal) {
            document.getElementById("buildUnitPrice").disabled = !newVal;
        },

        "buildingDetailForm.unit"(newVal) {
            // disable fields
            const elements = ["buildLength", "buildWidth", "buildHeight"];
            const conditions = {
                ມຍ: [false, true, true],
                ມ2: [false, false, true],
                ມ3: [false, false, false],
                ຊຸດ: [false, true, true],
                ຂຸມ: [false, true, true],
                ຈຸດ: [false, true, true],
                ເສົາ: [false, true, true],
                ລຳ: [false, true, true],
                ຫຼັກ: [false, true, true],
                ແຜ່ນ: [false, true, true],
                ຕີນ: [false, true, true],
                ໂຕ: [false, true, true],
            };
            const states = conditions[newVal] || [true, true, true];
            elements.forEach((id, index) => {
                document.getElementById(id).disabled = states[index];
            });

            // reset fields
            const resetFields = {
                ມຍ: ["width_m", "height_m"],
                ມ2: ["height_m"],
            };
            (resetFields[this.buildingDetailForm.unit] || []).forEach(
                (field) => {
                    this.buildingDetailForm[field] = null;
                }
            );
        },
    },

    computed: {
        affectedList() {
            const searchTerm = this.search.trim().toLowerCase();
            if (!searchTerm) return this.affectedData;
            const searchFields = [
                "affected_fullname_1st",
                "affected_fullname_2nd",
                "data_id",
                "affected_province",
                "affected_district",
                "affected_village",
                "residence_census_no",
            ];

            return this.affectedData.filter((e) =>
                searchFields.some((field) =>
                    e[field]?.toLowerCase().startsWith(searchTerm)
                )
            );
        },

        districtList() {
            const targetProvinces = new Set(this.selectedProvince);
            return this.lkpDistrict
                .filter(
                    (e) => targetProvinces.has(e.province_la) && e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optProvince() {
            return this.lkpProvince
                .filter((e) => e.active == "1")
                .map((e) => e.province_la);
        },

        optProvince2() {
            return this.lkpProvince.map((e) => e.province_la);
        },

        optDistrict() {
            return this.lkpDistrict
                .filter(
                    (e) =>
                        e.province_la == this.affectedForm.affected_province &&
                        e.active == "1"
                )
                .map((e) => e.district_la);
        },

        optDistrict2() {
            return this.lkpDistrict
                .filter(
                    (e) => e.province_la == this.affectedForm.residence_province
                )
                .map((e) => e.district_la);
        },

        optVillage() {
            return this.lkpVillage
                .filter(
                    (e) =>
                        e.province_la == this.affectedForm.affected_province &&
                        e.district_la == this.affectedForm.affected_district &&
                        e.active == "1"
                )
                .map((e) => e.village_la);
        },

        optInterviewer() {
            return this.lkpCode
                .filter((e) => e.category == "ຜູ້ສຳພາດ")
                .map((e) => e.code);
        },

        optBankName() {
            return _.sortBy(
                this.lkpCode
                    .filter((e) => e.category == "ທະນາຄານ" && e.active == "1")
                    .map((e) => e.code)
            );
        },

        optLandDocs() {
            return this.lkpCode
                .filter(
                    (e) => e.category == "ສິດນຳໃຊ້ທີ່ດິນ" && e.active == "1"
                )
                .map((e) => e.code);
        },

        optLandLocation() {
            const uniqueLocation = [
                ...new Set(
                    this.priceLand
                        .filter(
                            (e) =>
                                e.province ==
                                this.affectedForm.affected_province
                        )
                        .map((e) => e.location)
                ),
            ];
            return _.sortBy(uniqueLocation);
        },

        optLandId() {
            return this.landFilterData
                .filter((e) => e.affected_id == this.affectedForm.affected_id)
                .map((e) => ({
                    value: e.land_id,
                    label: e.land_code,
                }));
        },

        optLandDtId() {
            return this.landDetailFilterData
                .filter((e) => e.affected_id == this.affectedForm.affected_id)
                .map((e) => ({
                    value: e.land_dt_id,
                    label: e.land_dt_code,
                }));
        },

        optComType() {
            const uniqueCompact = [
                ...new Set(
                    this.priceLand
                        .filter(
                            (e) =>
                                e.province ==
                                this.affectedForm.affected_province
                        )
                        .map((e) => e.com_type)
                ),
            ];
            return _.sortBy(uniqueCompact);
        },

        optLandType() {
            const uniqueLandType = [
                ...new Set(
                    this.priceLand
                        .filter(
                            (e) =>
                                e.province ==
                                this.affectedForm.affected_province
                        )
                        .map((e) => e.land_type)
                ),
            ];
            return _.sortBy(uniqueLandType);
        },

        landCategory() {
            return (
                this.priceLand.find(
                    (e) =>
                        e.province == this.affectedForm.affected_province &&
                        e.land_type == this.landDetailForm.land_type
                )?.category || ""
            );
        },

        // payType() {
        //     return (
        //         this.priceLand.find(
        //             (e) =>
        //                 e.province == this.affectedForm.affected_province &&
        //                 e.com_type == this.landDetailForm.com_type
        //         )?.pay_type || null
        //     );
        // },

        optPayType() {
            return this.lkpCode
                .filter((e) => e.category == "ການຊົດເຊີຍ" && e.active == "1")
                .map((e) => e.code);
        },

        landUnitPrice() {
            if (this.landDetailForm.pay_type === "ບໍ່ຊົດເຊີຍ") {
                return 0;
            } else {
                return (
                    this.priceLand.find(
                        (e) =>
                            e.province == this.affectedForm.affected_province &&
                            e.docs_type == this.landForm.docs_type &&
                            e.location == this.landForm.location &&
                            e.category == this.landDetailForm.land_category &&
                            e.land_type == this.landDetailForm.land_type &&
                            e.com_type == this.landDetailForm.com_type &&
                            e.pay_type == this.landDetailForm.pay_type
                    )?.unit_price || ""
                );
            }
        },

        landAmountCalc() {
            if (this.landDetailForm.pay_type === "ບໍ່ຊົດເຊີຍ") {
                return 0;
            } else {
                const rawCalc =
                    this.landDetailForm.affected_area &&
                    this.landDetailForm.unit_price
                        ? this.landDetailForm.affected_area *
                          this.landDetailForm.unit_price
                        : "";

                return Math.round(rawCalc * 100) / 100;
            }
        },

        landPriceData() {
            const data = this.priceLand.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.docs_type == this.landForm.docs_type &&
                    e.location == this.landForm.location &&
                    e.category == this.landDetailForm.land_category &&
                    e.land_type == this.landDetailForm.land_type &&
                    e.com_type == this.landDetailForm.com_type &&
                    e.pay_type == this.landDetailForm.pay_type
            );
            return data || null;
        },

        optTreePlantItem() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniqueItems = [
                ...new Set(
                    data
                        .filter(
                            (e) =>
                                e.province ==
                                this.affectedForm.affected_province
                        )
                        .map((e) => e.item)
                ),
            ];
            return _.sortBy(uniqueItems);
        },

        optTreePlantType() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniqueItems = [
                ...new Set(
                    data
                        .filter(
                            (e) =>
                                e.province ==
                                    this.affectedForm.affected_province &&
                                this.treePlantForm.item == e.item
                        )
                        .map((e) => ({
                            value: e.type,
                            label: e.type,
                            sort:
                                e.type == "ປູກໃໝ່"
                                    ? 0
                                    : e.type == "ໃຫ້ຜົນຜະລິດ"
                                    ? 6
                                    : e.type == ">20 ຊມ"
                                    ? 7
                                    : Number(e.type.split(" ")[0]),
                        }))
                ),
            ];
            return _.sortBy(uniqueItems, "sort");
        },

        treePlantCategory() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniqueCategory = data.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.item == this.treePlantForm.item &&
                    e.type == this.treePlantForm.type
            )?.category;
            return uniqueCategory || null;
        },

        treePlantUnit() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniqueUnit = data.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.item == this.treePlantForm.item &&
                    e.type == this.treePlantForm.type
            )?.unit;
            return uniqueUnit || null;
        },

        treePlantProduct() {
            return (
                this.priceStarchPlant.find(
                    (e) =>
                        e.province == this.affectedForm.affected_province &&
                        e.item == this.treePlantForm.item
                )?.product_kg_ha || null
            );
        },

        treePlantUnitPrice() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniquePrice = data.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.item == this.treePlantForm.item &&
                    e.type == this.treePlantForm.type
            )?.unit_price;
            return uniquePrice || null;
        },

        treePlantPriceData() {
            const data =
                {
                    ຕົ້ນໄມ້ກະສິກຳ: this.priceAgriculturalTree,
                    ຕົ້ນໄມ້ອຸດສາຫະກຳ: this.priceIndustrialTree,
                    ພືດທາດແປ້ງ: this.priceStarchPlant,
                    "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ": this.priceBambooOtherPlant,
                }[this.treeCategory] || [];

            const uniquePrice = data.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.item == this.treePlantForm.item &&
                    e.type == this.treePlantForm.type
            );
            return uniquePrice || null;
        },

        treePlantAmountCalc() {
            const f = this.treePlantForm;
            const rawCalc = f.qty && f.unit_price ? f.qty * f.unit_price : "";
            return Math.round(rawCalc * 100) / 100;
        },

        optRiceFieldProduct() {
            const uniqueItems = [
                ...new Set(this.priceRiceProduct.map((e) => e.rice_field)),
            ];
            return _.sortBy(uniqueItems);
        },

        riceAmountCalc() {
            const rawCalc =
                this.riceProductForm.actual_area_ha &&
                this.riceProductForm.yield_ton_ha_year &&
                this.riceProductForm.recovery_period_year &&
                this.riceProductForm.rice_price_ton
                    ? this.riceProductForm.actual_area_ha *
                      this.riceProductForm.yield_ton_ha_year *
                      this.riceProductForm.recovery_period_year *
                      this.riceProductForm.rice_price_ton
                    : null;
            return Math.round(rawCalc * 100) / 100;
        },

        // areaHectareCalc() {
        //     return this.riceProductForm.actual_area_m2
        //         ? this.riceProductForm.actual_area_m2 / 10000
        //         : null;
        // },

        // actualRiceYieldCalc() {
        //     const rawCalc =
        //         this.riceProductForm.actual_area_m2 &&
        //         this.riceProductForm.yield_ton_ha_year
        //             ? (this.riceProductForm.actual_area_m2 / 10000) *
        //               this.riceProductForm.yield_ton_ha_year
        //             : null;
        //     return Math.round(rawCalc * 1000000) / 1000000;
        // },

        ricePriceData() {
            const data = this.priceRiceProduct.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.district == this.affectedForm.affected_district &&
                    e.rice_field == this.riceProductForm.rice_field &&
                    e.active == "1"
            );
            return data || null;
        },

        optBuildingType() {
            const uniqueItems = [
                ...new Set(this.priceBuilding.map((e) => e.building_type)),
                "ອາຄານແບບໄລ່ແຍກ ຫຼື ອື່ນໆ",
            ];
            return uniqueItems;
        },

        optBuildingItem() {
            const uniqueItems = [
                ...new Set(
                    this.priceBuilding
                        .filter(
                            (e) =>
                                e.province ==
                                    this.affectedForm.affected_province &&
                                e.building_type ==
                                    this.buildingDetailForm.building_type &&
                                e.active == "1"
                        )
                        .map((e) => e.item)
                ),
            ];
            return uniqueItems;
        },

        // buildingUnit() {
        //     return (
        //         this.priceBuilding.find(
        //             (e) =>
        //                 e.province == this.affectedForm.affected_province &&
        //                 e.building_type ==
        //                     this.buildingDetailForm.building_type
        //         )?.unit || null
        //     );
        // },

        buildingUnitPrice() {
            return (
                this.priceBuilding.find(
                    (e) =>
                        e.province == this.affectedForm.affected_province &&
                        e.building_type ==
                            this.buildingDetailForm.building_type &&
                        e.item == this.buildingDetailForm.item &&
                        (this.buildingDetailForm.building_type == "ເຮືອນ"
                            ? e.rate == this.buildingDetailForm.rate
                            : true)
                )?.unit_price || null
            );
        },

        buildingAreaCalc() {
            const rawCalc =
                this.buildingDetailForm.width_m &&
                this.buildingDetailForm.length_m
                    ? this.buildingDetailForm.width_m *
                      this.buildingDetailForm.length_m
                    : "";

            return Math.round(rawCalc * 100) / 100;
        },

        buildingVolumeCalc() {
            const rawCalc =
                this.buildingDetailForm.width_m &&
                this.buildingDetailForm.length_m &&
                this.buildingDetailForm.height_m
                    ? this.buildingDetailForm.width_m *
                      this.buildingDetailForm.length_m *
                      this.buildingDetailForm.height_m
                    : "";

            return Math.round(rawCalc * 100) / 100;
        },

        buildingAmountCalc() {
            const rawCalc =
                (this.buildingDetailForm.unit_price || 0) *
                ({
                    ມຍ: this.buildingDetailForm.length_m,
                    ມ2: this.buildingDetailForm.area_m2,
                    ມ3: this.buildingDetailForm.volume_m3,
                    ຊຸດ: this.buildingDetailForm.length_m,
                    ຂຸມ: this.buildingDetailForm.length_m,
                    ຈຸດ: this.buildingDetailForm.length_m,
                    ເສົາ: this.buildingDetailForm.length_m,
                    ລຳ: this.buildingDetailForm.length_m,
                    ຫຼັກ: this.buildingDetailForm.length_m,
                    ແຜ່ນ: this.buildingDetailForm.length_m,
                    ຕີນ: this.buildingDetailForm.length_m,
                    ໂຕ: this.buildingDetailForm.length_m,
                }[this.buildingDetailForm.unit] || 0);

            return Math.round(rawCalc * 100) / 100;
        },

        buildingPriceData() {
            const data = this.priceBuilding.find(
                (e) =>
                    e.province == this.affectedForm.affected_province &&
                    e.building_type == this.buildingDetailForm.building_type &&
                    e.item == this.buildingDetailForm.item &&
                    (this.buildingDetailForm.building_type == "ເຮືອນ"
                        ? e.rate == this.buildingDetailForm.rate
                        : true)
            );
            return data || null;
        },

        landFilterData() {
            return this.affectedForm.affected_id
                ? this.landData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        landDetailFilterData() {
            return this.affectedForm.affected_id
                ? this.landDetailData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        treePlantFilterData() {
            console.log(
                "this.treePlantData",
                this.affectedForm.affected_id,
                this.treePlantData
            );
            return this.affectedForm.affected_id
                ? this.treePlantData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        riceProductFilterData() {
            return this.affectedForm.affected_id
                ? this.riceProductData.filter(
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
            return this.affectedForm.affected_id
                ? this.buildingDetailData.filter(
                      (e) => e.affected_id == this.affectedForm.affected_id
                  )
                : [];
        },

        landTotal() {
            return this.landDetailFilterData.reduce(
                (acc, item) => acc + Number(item.amount),
                0
            );
        },

        agriculturalTotal() {
            return this.treePlantFilterData.reduce(
                (acc, item) =>
                    item.category.startsWith("ຕົ້ນໄມ້ກະສິກຳ")
                        ? acc + Number(item.amount)
                        : acc,
                0
            );
        },

        industrialTotal() {
            return this.treePlantFilterData.reduce(
                (acc, item) =>
                    item.category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                        ? acc + Number(item.amount)
                        : acc,
                0
            );
        },

        starchPlantTotal() {
            return this.treePlantFilterData.reduce(
                (acc, item) =>
                    item.category == "ພືດທາດແປ້ງ"
                        ? acc + Number(item.amount)
                        : acc,
                0
            );
        },

        bambooOtherTotal() {
            return this.treePlantFilterData.reduce(
                (acc, item) =>
                    item.category == "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ"
                        ? acc + Number(item.amount)
                        : acc,
                0
            );
        },

        riceProductTotal() {
            return this.riceProductFilterData.reduce(
                (acc, item) => acc + Number(item.amount),
                0
            );
        },

        buildingTotal() {
            return this.buildingDetailFilterData.reduce(
                (acc, item) => acc + Number(item.amount),
                0
            );
        },

        summaryTotal() {
            this.summaryData = [];

            // Land summary
            const land = [];
            this.landDetailFilterData.forEach((e) => {
                const category = e.land_category;

                if (!land[category]) {
                    land[category] = {
                        count: 0,
                        sum_qty: 0,
                        sum_amount: 0,
                    };
                }

                land[category].count++;
                land[category].sum_qty += Number(e.affected_area);
                land[category].sum_amount += Number(e.amount);
            });

            for (const category in land) {
                this.summaryData.push({
                    category: "ທີ່ດິນຖືກຜົນກະທົບ",
                    item: category,
                    unit: "ມ2",
                    count: land[category].count,
                    sum_qty: land[category].sum_qty,
                    sum_amount: land[category].sum_amount,
                });
            }

            // Tree Plant summary
            const treePlant = [];
            this.treePlantFilterData.forEach((e) => {
                const category = e.category;

                if (!treePlant[category]) {
                    treePlant[category] = {
                        count: 0,
                        sum_qty: 0,
                        sum_amount: 0,
                    };
                }

                treePlant[category].count++;
                treePlant[category].sum_qty += Number(e.qty);
                treePlant[category].sum_amount += Number(e.amount);
            });

            for (const category in treePlant) {
                const unit =
                    category == "ພືດທາດແປ້ງ" ||
                    category == "ໄມ້ປ່ອງ ແລະ ພືດລົ້ມລຸກ"
                        ? "-"
                        : "ຕົ້ນ";
                this.summaryData.push({
                    category: "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ",
                    item: category,
                    unit: unit,
                    count: treePlant[category].count,
                    sum_qty: treePlant[category].sum_qty,
                    sum_amount: treePlant[category].sum_amount,
                });
            }

            // Rice Product summary
            this.summaryFunction(
                "ຜົນຜະລິດເຂົ້າ",
                "rice_field",
                "actual_area_m2",
                "amount",
                "ມ2",
                this.riceProductFilterData
            );

            // Building summary
            const building = [];
            this.buildingDetailFilterData.forEach((e) => {
                const category = e.building_type;

                if (!building[category]) {
                    building[category] = {
                        count: 0,
                        sum_qty: 0,
                        sum_amount: 0,
                    };
                }

                const sum_field =
                    e.unit == "ມຍ"
                        ? e.length_m
                        : e.unit == "ມ2"
                        ? e.area_m2
                        : e.volume_m3;

                const units = e.unit !== "ມ3" ? e.unit : "-";

                building[category].count++;
                building[category].sum_qty += Number(sum_field);
                building[category].sum_amount += Number(e.amount);
                building[category].unit = units;
            });

            for (const category in building) {
                this.summaryData.push({
                    category: "ສິ່ງປຸກສ້າງ",
                    item: category,
                    unit: building[category].unit,
                    count: building[category].count,
                    sum_qty: building[category].sum_qty,
                    sum_amount: building[category].sum_amount,
                });
            }

            return this.summaryData;
        },

        affectedFormValidate() {
            const f = this.affectedForm;
            return f.affected_fullname_1st &&
                f.interviewee_1st &&
                f.relationship_1st &&
                f.data_id &&
                f.affected_province &&
                f.affected_district &&
                f.affected_village &&
                f.residence_note &&
                f.residence_province &&
                f.residence_district &&
                f.residence_village &&
                f.residence_census_no &&
                f.interview_date &&
                f.interviewer?.length > 0
                ? ""
                : "disabled";
        },

        landFormValidate() {
            const f = this.landForm;
            return f.land_code && f.docs_type && f.location ? "" : "disabled";
        },

        landDetailFormValidate() {
            const f = this.landDetailForm;
            return f.land_dt_code &&
                f.com_type &&
                f.land_type &&
                f.land_category &&
                f.pay_type &&
                f.affected_area &&
                f.unit_price
                ? ""
                : "disabled";
        },

        addToTempListValidate() {
            const f = this.treePlantForm;
            return f.land_dt_id &&
                f.category &&
                f.item &&
                f.type &&
                f.qty &&
                f.unit_price &&
                f.unit &&
                this.treeCategory
                ? ""
                : "disabled";
        },

        riceProductFormValidate() {
            let f = this.riceProductForm;
            return f.land_dt_id &&
                f.rice_field &&
                f.actual_area_m2 &&
                f.actual_area_ha &&
                f.yield_ton_ha_year &&
                f.rice_price_ton &&
                f.recovery_period_year
                ? ""
                : "disabled";
        },

        buildingFormValidate() {
            const f = this.buildingForm;
            return f.land_dt_id && f.building_code && f.building_type
                ? ""
                : "disabled";
        },

        buildingDetailFormValidate() {
            const f = this.buildingDetailForm;
            const valid =
                f.building_type &&
                f.item &&
                f.unit &&
                (f.building_type == "ເຮືອນ"
                    ? f.rate && f.area_m2
                    : this.units.includes(f.unit)) &&
                f.unit_price;
            return valid ? "" : "disabled";
        },

        tempListValidate() {
            return this.tempList.length > 0 ? "" : "disabled";
        },

        affectedColDefs() {
            if (!this.affectedData || this.affectedData.length == 0) return [];

            const edit = this.authAffected.edit;
            const del = this.authAffected.del;

            const keys = Object.keys(this.affectedData[0]); // Extract keys dynamically from data
            return [
                {
                    // Profile picture and Avatar text
                    headerName: this.$t("affected-person-1"),
                    field: "affected_fullname_1st",
                    minWidth: 220,
                    pinned: "left",
                    filter: true,
                    cellRenderer: (params) => {
                        const container = document.createElement("div");
                        container.className = "d-flex gap-2 align-items-center";

                        const photoContainer = document.createElement("div");
                        photoContainer.className = "flex-shrink-0 avatar-xs";

                        if (params.data.photo) {
                            const img = document.createElement("img");
                            img.src = `assets/images/affected_people/${params.data.photo}`;
                            img.alt = "";
                            img.className =
                                "avatar-xs rounded-circle cursor-pointer";
                            img.title = "ເບິ່ງຮູບພາບ";
                            img.addEventListener("click", () =>
                                this.viewImage(params)
                            );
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
                            "link-secondary text-body text-capitalize fw-semibold";
                        link.href = "javascript:void(0)";
                        link.textContent = params.data.affected_fullname_1st;
                        link.onclick = () => this.viewDetail(params);

                        container.append(photoContainer, linkContainer);
                        linkContainer.appendChild(link);

                        return container;
                    },
                },
                ...keys.map((key) => {
                    // Fallback to default key if no mapping exists
                    // const headerName = this.columnMapping?.[key] || this.formatHeaderName(key);
                    const headerName = this.formatHeaderName(this.$t(key));
                    return {
                        headerName,
                        field: key.replace(
                            /_(en|la)$/,
                            `_${this.$i18n.locale}`
                        ),
                        sortable: true,
                        filter: true,
                        cellClass: "text-left",
                        minWidth: key == "data_id" ? 150 : 120,
                        hide: [
                            "affected_id",
                            "affected_project",
                            "affected_fullname_1st",
                            "photo",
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
                    };
                }),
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

        filterColDefs() {
            this.filterData =
                {
                    ທີ່ດິນຖືກຜົນກະທົບ: this.landDetailFilterData,
                    "ຕົ້ນໄມ້ ແລະ ພືດຕ່າງໆ": this.treePlantFilterData,
                    ຜົນຜະລິດເຂົ້າ: this.riceProductFilterData,
                    ສິ່ງປຸກສ້າງ: this.buildingDetailFilterData,
                }[this.activeTab] || [];

            const edit = this.authEdit;
            const del = this.authDelete;

            if (!this.filterData || this.filterData.length == 0) return [];

            const keys = Object.keys(this.filterData[0]); // Extract keys dynamically from data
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
                    const headerName = this.formatHeaderName(this.$t(key));

                    return {
                        headerName,
                        field: key.replace(
                            /_(en|la)$/,
                            `_${this.$i18n.locale}`
                        ),
                        sortable: true,
                        filter: true,
                        minWidth:
                            key == "land_code" ||
                            key == "land_dt_code" ||
                            key == "category"
                                ? 180
                                : key == "docs_type"
                                ? 200
                                : 120,
                        hide: [
                            "id",
                            "affected_id",
                            "land_id",
                            "land_code",
                            "docs_type",
                            "docs_area",
                            "location",
                            "land_dt_id",
                            "building_id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (
                                key == "amount" ||
                                key == "qty" ||
                                key == "actual_area_m2" ||
                                key.endsWith("area") ||
                                key.includes("price")
                                // key.startsWith("actual")
                            ) {
                                return value ? format(value, INT_FORMAT) : "";
                            } else if (key.endsWith("ha")) {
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
                        button.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        button.title = "Edit";
                        button.onclick = () => this.editRecord(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "Edit";
                        buttonEdit.onclick = () => this.editRecord(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        // div.append(button, buttonEdit, buttonDelete);
                        edit ? div.append(buttonEdit) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },

        filterColDefs2() {
            this.filterData2 =
                {
                    ທີ່ດິນຖືກຜົນກະທົບ: this.landFilterData,
                    ສິ່ງປຸກສ້າງ: this.buildingFilterData,
                }[this.activeTab] || [];

            const add = this.authNew;
            const edit = this.authEdit;
            const del = this.authDelete;

            if (!this.filterData2 || this.filterData2.length == 0) return [];

            const keys = Object.keys(this.filterData2[0]); // Extract keys dynamically from data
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
                    const headerName = this.formatHeaderName(this.$t(key));

                    return {
                        headerName,
                        field: key.replace(
                            /_(en|la)$/,
                            `_${this.$i18n.locale}`
                        ),
                        sortable: true,
                        filter: true,
                        minWidth:
                            key == "land_code" ||
                            key == "land_dt_code" ||
                            key == "category"
                                ? 180
                                : key == "docs_type"
                                ? 200
                                : 120,
                        hide: [
                            "id",
                            "affected_id",
                            "land_id",
                            "land_dt_id",
                            "building_id",
                            "created_at",
                            "updated_at",
                            "created_by",
                            "updated_by",
                        ].includes(key),
                        valueFormatter: ({ value }) => {
                            if (
                                key == "amount" ||
                                key == "qty" ||
                                key == "actual_area_m2" ||
                                key.endsWith("area") ||
                                key.includes("price")
                                // key.startsWith("actual")
                            ) {
                                return value ? format(value, INT_FORMAT) : "";
                            } else if (key.endsWith("ha")) {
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
                    headerName: this.$t("action"),
                    hide: add || edit || del ? false : true,
                    filter: false,
                    sortable: false,
                    resizable: false,
                    suppressMovable: true,
                    suppressMenu: true,
                    pinned: "right",
                    minWidth: 70,
                    maxWidth: edit && del ? 120 : edit || del ? 90 : 70,
                    // maxWidth: edit && del ? 90 : edit || del ? 70 : 0,
                    cellRenderer: (params) => {
                        const button = document.createElement("button");
                        button.type = "button";
                        button.className =
                            "btn btn-soft-success btn-icon btn-sm material-shadow-none";
                        button.innerHTML = `<i class="ri-add-line"></i>`;
                        button.title = "Edit";
                        button.onclick = () => this.newRecord2(params);

                        const buttonEdit = button.cloneNode(true);
                        buttonEdit.innerHTML = `<i class="ri-pencil-fill"></i>`;
                        buttonEdit.title = "Edit";
                        buttonEdit.onclick = () => this.editRecord2(params);

                        const buttonDelete = button.cloneNode(true);
                        buttonDelete.innerHTML = `<i class="ri-delete-bin-fill"></i>`;
                        buttonDelete.title = "Delete";
                        buttonDelete.onclick = () => this.deleteRecord2(params);

                        const div = document.createElement("div");
                        div.className =
                            "d-flex gap-1 email-topbar-link align-items-end";

                        // div.append(button, buttonEdit, buttonDelete);
                        add ? div.append(button) : "";
                        edit ? div.append(buttonEdit) : "";
                        del ? div.append(buttonDelete) : "";

                        return div;
                    },
                },
            ];
        },

        summaryColDefs() {
            if (!this.summaryTotal || this.summaryTotal.length == 0) return [];
            return [
                {
                    headerName: this.$t("sub-table-head-no"),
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
                            return this.$t("sub-table-head-total");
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
                    headerName: this.$t("sub-table-head-category"),
                    field: "category",
                    minWidth: 150,
                },
                {
                    headerName: this.$t("sub-table-head-item"),
                    field: "item",
                    minWidth: 200,
                },
                {
                    headerName: this.$t("sub-table-head-qty-item"),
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
                    headerName: this.$t("sub-table-head-qty"),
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
                    headerName: this.$t("sub-table-head-unit"),
                    field: "unit",
                    filter: false,
                    suppressMenu: true,
                },
                {
                    headerName: this.$t("sub-table-head-sum-qty"),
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

.bg-none {
    background-color: transparent !important;
}

.fw-500 {
    font-weight: 500 !important;
}
</style>
