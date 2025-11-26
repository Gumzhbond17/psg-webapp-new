<template>
    <div>
        <starter
            v-if="view == 'name-list'"
            title="ລາຍຊື່ຜູ້ຖືກຜົນກະທົບ"
            menu="ຜົນກະທົບໂຄງການ XTPPL"
            submenu="ແຂວງເຊກອງ"
        ></starter>
        <div v-if="isLoading">
            <loading />
        </div>
        <div v-else>
            <div class="card" v-if="view == 'name-list'">
                <div class="card-header">
                    <div class="row g-4 align-items-center">
                        <div class="col-sm-auto d-inline-block">
                            <form class="app-search d-md-block py-0 ps-0">
                                <div class="position-relative">
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Search..."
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
                        <div class="col-sm-auto ms-auto">
                            <div class="hstack gap-2">
                                <button
                                    type="button"
                                    class="btn btn-info add-btn"
                                    @click="newAffectedName"
                                >
                                    <i
                                        class="ri-add-line align-bottom me-1"
                                    ></i>
                                    ເພີ່ມຜູ້ຖືກກະທົບ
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
                                            class="dropdown-item"
                                            id="menu-1"
                                            href="javascript:void(0);"
                                            @click="treatmentDetail"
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

                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table align-middle table-nowrap mb-0">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th
                                        class="position-sticky"
                                        style="left: 0px"
                                    >
                                        ຊື່ຜູ້ຖືກຜົນກະທົບ1
                                    </th>
                                    <th>ຊື່ຜູ້ຖືກຜົນກະທົບ2</th>
                                    <th>ຊື່ຜູ້ໃຫ້ສຳພາດ 1</th>
                                    <th>ສາຍຜູກພັນໃນຄອບຄົວ 1</th>
                                    <th>ຊື່ຜູ້ໃຫ້ສຳພາດ 2</th>
                                    <th>ສາຍຜູກພັນໃນຄອບຄົວ 2</th>
                                    <th>ລະຫັດຂໍ້ມູນ</th>
                                    <th>ສຳມະໂນຄົວເລກທີ</th>
                                    <th>ເຮືອນເລກທີ</th>
                                    <th>ໜ່ວຍ</th>
                                    <th>ບ້ານ</th>
                                    <th>ເມືອງ</th>
                                    <th>ແຂວງ</th>
                                    <th>ເບີໂທລະສັບ</th>
                                    <th>ຜູ້ສຳພາດ</th>
                                    <th>ວັນທີ່ສຳພາດ</th>
                                    <th>ໝາຍເຫດ</th>
                                    <th>ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="item in affectedData.data"
                                    :key="item.affected_id"
                                >
                                    <td
                                        class="position-sticky"
                                        style="
                                            left: 0px;
                                            background-color: var(
                                                --vz-secondary-bg
                                            );
                                        "
                                    >
                                        <div
                                            class="d-flex gap-2 align-items-center"
                                        >
                                            <div
                                                v-if="item.photo"
                                                class="flex-shrink-0"
                                            >
                                                <img
                                                    :src="
                                                        'assets/images/affected_people/' +
                                                        item.photo
                                                    "
                                                    alt
                                                    class="avatar-xs rounded-circle"
                                                />
                                            </div>
                                            <div v-else class="avatar-xs">
                                                <div
                                                    class="avatar-title rounded bg-success-subtle text-muted rounded-circle text-capitalize fw-medium"
                                                ></div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <a
                                                    class="link-secondary text-body text-lowercase"
                                                    href="javascript:void(0)"
                                                    @click="
                                                        viewDetail(
                                                            item.affected_id
                                                        )
                                                    "
                                                    >{{
                                                        item.affected_name1
                                                    }}</a
                                                >
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ item.affected_name2 }}</td>
                                    <td>{{ item.interviewee1 }}</td>
                                    <td>{{ item.relationship1 }}</td>
                                    <td>{{ item.interviewee2 }}</td>
                                    <td>{{ item.relationship2 }}</td>
                                    <td>{{ item.data_id }}</td>
                                    <td>{{ item.census_no }}</td>
                                    <td>{{ item.house_no }}</td>
                                    <td>{{ item.house_unit }}</td>
                                    <td>{{ item.village }}</td>
                                    <td>{{ item.district }}</td>
                                    <td>{{ item.province }}</td>
                                    <td>{{ item.phone_no }}</td>
                                    <td>{{ item.interviewer }}</td>
                                    <td>{{ item.interview_date }}</td>
                                    <td>{{ item.remarks }}</td>
                                    <td>
                                        <button
                                            class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            <i
                                                class="ri-more-fill bx bx-dots-horizontal align-middle"
                                            ></i>
                                        </button>
                                        <ul
                                            class="dropdown-menu dropdown-menu-end"
                                        >
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="javascript:void(0);"
                                                    @click="
                                                        viewDetail(
                                                            item.affected_id
                                                        )
                                                    "
                                                >
                                                    <i
                                                        class="ri-list-check align-bottom me-2 text-muted"
                                                    ></i>
                                                    ລາຍການຜົນກະທົບ
                                                </a>
                                            </li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="javascript:void(0);"
                                                    @click="
                                                        editAffectedName(
                                                            item.affected_id
                                                        )
                                                    "
                                                >
                                                    <i
                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                    ແກ້ໄຂ
                                                </a>
                                            </li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="javascript:void(0);"
                                                    @click="
                                                        deleteAffectedName(
                                                            item.affected_id
                                                        )
                                                    "
                                                >
                                                    <i
                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                    ລົບ
                                                </a>
                                            </li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="javascript:void(0);"
                                                >
                                                    <i
                                                        class="ri-attachment-line align-bottom me-2 text-muted"
                                                    ></i>
                                                    ຟາຍແນບ
                                                </a>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        <pagination
                            :pagination="affectedData"
                            @paginate="fetchAffectedData($event)"
                            :offset="4"
                        >
                        </pagination>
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
                                (view = 'name-list'),
                                    (buildingForm.building_id = '')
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
                            <span style="color: #8e97b6">ກັບຄືນລາຍການ</span>
                        </div>

                        <div class="card-body text-center">
                            <div class="position-relative d-inline-block">
                                <div v-if="affectedForm.photo">
                                    <img
                                        :src="
                                            'assets/images/affected_people/' +
                                            affectedForm.photo
                                        "
                                        alt=""
                                        class="avatar-lg rounded-circle img-thumbnail material-shadow"
                                    />
                                </div>
                                <div v-else>
                                    <img
                                        :src="photo"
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
                        <div class="card-header border-0">
                            <div class="row align-items-center gy-3">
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
                                                    !buildingDetailFilterData.length >
                                                    0
                                                "
                                                id="new-button"
                                                type="button"
                                                class="btn btn-info add-btn"
                                                @click="newButton"
                                            >
                                                <i
                                                    class="ri-add-line align-bottom me-1"
                                                ></i>
                                                ເພີ່ມ{{ activeTab }}
                                            </button>
                                            <button
                                                v-if="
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
                                                        @click="newButton"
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
                                            class="btn btn-soft-info btn-icon"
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
                                                    @click="treatmentDetail"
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
                            class="nav nav-tabs nav-tabs-custom nav-primary mb-0"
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
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table
                                            class="table align-middle table-nowrap mb-0"
                                        >
                                            <thead
                                                class="table-light text-muted"
                                            >
                                                <tr>
                                                    <th>ລຳດັບ</th>
                                                    <th>ປະເພດ</th>
                                                    <th>ລາຍການ</th>
                                                    <th>ຈຳນວນ</th>
                                                    <th>ຫົວໜ່ວຍ</th>
                                                    <th>ລວມມູນຄ່າ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in summaryData"
                                                    :key="index"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>
                                                        {{ item.category }}
                                                    </td>
                                                    <td>{{ item.item }}</td>
                                                    <td>{{ item.sum_qty }}</td>
                                                    <td>{{ item.unit }}</td>
                                                    <td>
                                                        {{
                                                            store.numInt(
                                                                item.sum_amount
                                                            )
                                                        }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td
                                                        class="fw-semibold"
                                                        colspan="3"
                                                    >
                                                        ລວມທັງໝົດ
                                                    </td>
                                                    <td class="fw-semibold">
                                                        {{
                                                            store.numInt(
                                                                summaryTotal.qty
                                                            )
                                                        }}
                                                    </td>
                                                    <td></td>
                                                    <td class="fw-semibold">
                                                        {{
                                                            store.numInt(
                                                                summaryTotal.amount
                                                            )
                                                        }}
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- ທີ່ດິນ -->
                            <div
                                class="tab-pane"
                                id="detail-content2"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table
                                            class="table align-middle table-nowrap mb-0"
                                        >
                                            <thead
                                                class="table-light text-muted"
                                            >
                                                <tr>
                                                    <th>ລຳດັບ</th>
                                                    <th>ລະຫັດທີ່ດິນ</th>
                                                    <th>ໝວດທີ່ດິນ</th>
                                                    <th>ປະເພດດິນ</th>
                                                    <th>ທີ່ຕັ້ງຂອງດິນ</th>
                                                    <th>ປະເພດເອກະສານ</th>
                                                    <th>
                                                        ເນື້ອທີ່ດິນໃນເອກະສານ
                                                    </th>
                                                    <th>ເນື້ອທີ່ດິນຕົວຈິງ</th>
                                                    <th>ຄວາມຕ່າງ</th>
                                                    <th>ລາຄາຕໍ່ຫົວໜ່ວຍ</th>
                                                    <th>ລວມມູນຄ່າ</th>
                                                    <th>ໝາຍເຫດ</th>
                                                    <th>ຈັດການ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in landFilterData"
                                                    :key="item.land_id"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>{{ item.code }}</td>
                                                    <td>
                                                        {{ item.category }}
                                                    </td>
                                                    <td>{{ item.type }}</td>
                                                    <td>
                                                        {{ item.location }}
                                                    </td>
                                                    <td>{{ item.docs }}</td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.docs_area
                                                            )
                                                        }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.actual_area
                                                            )
                                                        }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.diff_area
                                                            )
                                                        }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.unit_price
                                                            )
                                                        }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.amount
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ item.remarks }}
                                                    </td>
                                                    <td>
                                                        <button
                                                            class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                                            type="button"
                                                            data-bs-toggle="dropdown"
                                                            aria-expanded="false"
                                                        >
                                                            <i
                                                                class="ri-more-fill bx bx-dots-horizontal align-middle"
                                                            ></i>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end"
                                                            style
                                                        >
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        editLand(
                                                                            item.land_id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ແກ້ໄຂ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        deleteLand(
                                                                            item.land_id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ລົບ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                >
                                                                    <i
                                                                        class="ri-attachment-line align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ຟາຍແນບ
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- ສິ່ງປຸກສ້າງ -->
                            <div
                                class="tab-pane"
                                id="detail-content3"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table
                                            class="table align-middle table-nowrap mb-0"
                                        >
                                            <thead
                                                class="table-light text-muted"
                                            >
                                                <tr>
                                                    <th style="width: 30px">
                                                        ລຳດັບ
                                                    </th>
                                                    <th>ປະເພດສິ່ງປຸກສ້າງ</th>
                                                    <th>ປຸກສ້າງໃນປີ</th>
                                                    <th>ກ້ວາງ</th>
                                                    <th>ຍາວ</th>
                                                    <th>ສູງ</th>
                                                    <th>ຈຳນວນຊັ້ນ</th>
                                                    <th>ວັດສະດຸຫຼັກ</th>
                                                    <th>ສະພາບເຮືອນ</th>
                                                    <th>ລວມມູນຄ່າ</th>
                                                    <th>ໝາຍເຫດ</th>
                                                    <th>ຈັດການ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in buildingFilterData"
                                                    :key="item.building_id"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>
                                                        <a
                                                            class="link-secondary text-body text-lowercase"
                                                            href="javascript:void(0)"
                                                            @click="
                                                                viewBuildingDetail(
                                                                    item.building_id
                                                                )
                                                            "
                                                            >{{
                                                                item.building_type
                                                            }}</a
                                                        >
                                                    </td>
                                                    <td>
                                                        {{ item.built_year }}
                                                    </td>
                                                    <td>{{ item.width }}</td>
                                                    <td class="text-end">
                                                        {{ item.length }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{ item.height }}
                                                    </td>
                                                    <td>{{ item.floors }}</td>
                                                    <td>
                                                        {{ item.materials }}
                                                    </td>
                                                    <td>
                                                        {{ item.condition }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.amount
                                                            )
                                                        }}
                                                    </td>

                                                    <td>{{ item.remarks }}</td>
                                                    <td>
                                                        <button
                                                            class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                                            type="button"
                                                            data-bs-toggle="dropdown"
                                                            aria-expanded="false"
                                                        >
                                                            <i
                                                                class="ri-more-fill bx bx-dots-horizontal align-middle"
                                                            ></i>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end"
                                                            style
                                                        >
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        viewBuildingDetail(
                                                                            item.building_id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-list-check align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ລາຍລະອຽດສິ່ງປຸກສ້າງ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        editBuilding(
                                                                            item.building_id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ແກ້ໄຂ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        deleteBuilding(
                                                                            item.building_id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ລົບ
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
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

                                    <div class="card-body">
                                        <div
                                            class="table-responsive table-card"
                                        >
                                            <table
                                                class="table align-middle table-nowrap mb-0 border-top"
                                            >
                                                <thead
                                                    class="table-light text-muted"
                                                >
                                                    <tr>
                                                        <th style="width: 30px">
                                                            ລຳດັບ
                                                        </th>
                                                        <th>
                                                            ປະເພດສິ່ງປຸກສ້າງ
                                                        </th>
                                                        <th>ຊັ້ນ</th>
                                                        <th>ລາຍການ</th>
                                                        <th>ຂໍ້ມູນລາຍລະອຽດ</th>
                                                        <th>ຫົວໜ່ວຍ</th>
                                                        <th>ລາຄາຕໍ່ຫົວໜ່ວຍ</th>
                                                        <th>ມູນຄ່າ</th>
                                                        <th>ໝາຍເຫດ</th>
                                                        <th>ຈັດການ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr
                                                        v-for="(
                                                            item, index
                                                        ) in buildingDetailFilterData"
                                                        :key="item.id"
                                                    >
                                                        <td>{{ index + 1 }}</td>
                                                        <td>
                                                            {{
                                                                item.building_type
                                                            }}
                                                        </td>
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
                                                        <td class="text-end">
                                                            {{
                                                                store.numInt(
                                                                    item.unit_price
                                                                )
                                                            }}
                                                        </td>
                                                        <td class="text-end">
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
                                                            <button
                                                                class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                                                type="button"
                                                                data-bs-toggle="dropdown"
                                                                aria-expanded="false"
                                                            >
                                                                <i
                                                                    class="ri-more-fill bx bx-dots-horizontal align-middle"
                                                                ></i>
                                                            </button>
                                                            <ul
                                                                class="dropdown-menu dropdown-menu-end"
                                                                style
                                                            >
                                                                <li>
                                                                    <a
                                                                        class="dropdown-item"
                                                                        href="javascript:void(0);"
                                                                        @click="
                                                                            editBuildingDetail(
                                                                                item.id
                                                                            )
                                                                        "
                                                                    >
                                                                        <i
                                                                            class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                        ></i>
                                                                        ແກ້ໄຂ
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a
                                                                        class="dropdown-item"
                                                                        href="javascript:void(0);"
                                                                        @click="
                                                                            deleteBuildingDetail(
                                                                                item.id
                                                                            )
                                                                        "
                                                                    >
                                                                        <i
                                                                            class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                        ></i>
                                                                        ລົບ
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ຕົ້ນໄມ້ -->
                            <div
                                class="tab-pane"
                                id="detail-content4"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table
                                            class="table align-middle table-nowrap mb-0"
                                        >
                                            <thead
                                                class="table-light text-muted"
                                            >
                                                <tr>
                                                    <th>ລຳດັບ</th>
                                                    <th>ປະເພດຕົ້ນໄມ້</th>
                                                    <th>ລາຍການຕົ້ນໄມ້</th>
                                                    <th>ຫົວໜ່ວຍ</th>
                                                    <th>ຈຳນວນ</th>
                                                    <th>ລາຄາຕໍ່ຫົວໜ່ວຍ</th>
                                                    <th>ລວມມູນຄ່າ</th>
                                                    <th>ໝາຍເຫດ</th>
                                                    <th>ຈັດການ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in treeFilterData"
                                                    :key="item.id"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>
                                                        {{ item.category }}
                                                    </td>
                                                    <td>{{ item.item }}</td>
                                                    <td>{{ item.unit }}</td>
                                                    <td class="text-end">
                                                        {{ item.qty }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.unit_price
                                                            )
                                                        }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{
                                                            store.numDec(
                                                                item.amount
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ item.remarks }}
                                                    </td>
                                                    <td>
                                                        <button
                                                            class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                                            type="button"
                                                            data-bs-toggle="dropdown"
                                                            aria-expanded="false"
                                                        >
                                                            <i
                                                                class="ri-more-fill bx bx-dots-horizontal align-middle"
                                                            ></i>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end"
                                                            style
                                                        >
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        editTree(
                                                                            item.id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ແກ້ໄຂ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        deleteTree(
                                                                            item.id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ລົບ
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- ພືດຕ່າງໆ -->
                            <div
                                class="tab-pane"
                                id="detail-content5"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table
                                            class="table align-middle table-nowrap mb-0"
                                        >
                                            <thead
                                                class="table-light text-muted"
                                            >
                                                <tr>
                                                    <th>ລຳດັບ</th>
                                                    <th>ປະເພດພືດຕ່າງໆ</th>
                                                    <th>ລາຍການພືດຕ່າງໆ</th>
                                                    <th>ຫົວໜ່ວຍ</th>
                                                    <th>ຈຳນວນ</th>
                                                    <th>ລາຄາຕໍ່ຫົວໜ່ວຍ</th>
                                                    <th>ລວມມູນຄ່າ</th>
                                                    <th>ໝາຍເຫດ</th>
                                                    <th>ຈັດການ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(
                                                        item, index
                                                    ) in plantFilterData"
                                                    :key="item.id"
                                                >
                                                    <td>{{ index + 1 }}</td>
                                                    <td>
                                                        {{ item.category }}
                                                    </td>
                                                    <td>{{ item.item }}</td>
                                                    <td>{{ item.unit }}</td>
                                                    <td>{{ item.qty }}</td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.unit_price
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{
                                                            store.numDec(
                                                                item.amount
                                                            )
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ item.remarks }}
                                                    </td>
                                                    <td>
                                                        <button
                                                            class="btn btn-soft-success btn-icon btn-sm material-shadow-none dropdown"
                                                            type="button"
                                                            data-bs-toggle="dropdown"
                                                            aria-expanded="false"
                                                        >
                                                            <i
                                                                class="ri-more-fill bx bx-dots-horizontal align-middle"
                                                            ></i>
                                                        </button>
                                                        <ul
                                                            class="dropdown-menu dropdown-menu-end"
                                                            style
                                                        >
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        editPlant(
                                                                            item.id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ແກ້ໄຂ
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    class="dropdown-item"
                                                                    href="javascript:void(0);"
                                                                    @click="
                                                                        deletePlant(
                                                                            item.id
                                                                        )
                                                                    "
                                                                >
                                                                    <i
                                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                                    ></i>
                                                                    ລົບ
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- ເອກະສານສະຫຼຸບ -->
                            <div
                                class="tab-pane"
                                id="detail-content6"
                                role="tabpanel"
                            >
                                <div class="card-body">
                                    <div
                                        class="card-header border-bottom-dashed p-lg-3"
                                    >
                                        <div class="row align-items-center">
                                            <img
                                                class="mx-auto mb-2"
                                                src="../../../public/assets/images/xtppl_logo.png"
                                                alt=""
                                                style="
                                                    width: auto;
                                                    height: 64px;
                                                "
                                            />
                                        </div>
                                        <div class="text-center">
                                            <h5>
                                                XEKONG THERMAL POWER PLANT CO.,
                                                LTD
                                            </h5>
                                            <h6>
                                                ແບບຟອມການສຳພາດ
                                                ຂໍ້ມູນເສດຖະກິດສັງຄົມ,
                                                ລາຍລະອຽດກ່ຽວກັບ ທີ່ດິນ,
                                                ສິ່ງປຸກສ້າງ ແລະ
                                                ຊັບສິນຂອງຄົວເຮືອນທີ່ຖືກຜົນກະທົບຈາກໂຄງການ
                                                ກໍ່ສ້າງສາຍສົ່ງໄຟຟ້າແຮງສູງ 500KW
                                            </h6>
                                            <h6>
                                                ໂຮງໄຟຟ້າພະລັງງານຄວາມຮ້ອນ ເຊກອງ
                                                (XTPPL)
                                            </h6>
                                        </div>
                                    </div>

                                    <div class="card-body p-lg-3 py-4">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <img
                                                    class="rounded-circle avatar-xl material-shadow border mb-2"
                                                    :src="displayPhoto"
                                                    alt=""
                                                />
                                            </div>
                                            <div class="col-lg-5">
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ລະຫັດຂໍ້ມູນ :
                                                    </span>
                                                    <span>NAS021</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ຊື່ ແລະ ນາມສະກຸນ
                                                        (ຜູ້ທີ່ຖືກກະທົບ) 1 :
                                                    </span>
                                                    <span>ທ ພູພາ ວົງມະນີ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ຊື່ ແລະ ນາມສະກຸນ
                                                        (ຜູ້ໃຫ້ສຳພາດ) 1 :
                                                    </span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ສາຍຜູກພັນໃນຄອບຄົວ 1 :
                                                    </span>
                                                    <span>ຫົວໜ້າຄອບຄົວ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ຊື່ ແລະ ນາມສະກຸນ
                                                        (ຜູ້ທີ່ຖືກກະທົບ) 2 :
                                                    </span>
                                                    <span
                                                        >ນ ເມກຂະຫຼາ
                                                        ວົງມະນີ</span
                                                    >
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ຊື່ ແລະ ນາມສະກຸນ
                                                        (ຜູ້ໃຫ້ສຳພາດ) 2 :
                                                    </span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ສາຍຜູກພັນໃນຄອບຄົວ 2 :
                                                    </span>
                                                    <span>ເມຍ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ເບີໂທລະສັບ :
                                                    </span>
                                                    <span>020 2345 6789</span>
                                                </p>
                                            </div>
                                            <div class="col-lg-5">
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ສຳມະໂນຄົວເລກທີ :
                                                    </span>
                                                    <span>04</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ເຮືອນເລກທີ :
                                                    </span>
                                                    <span>04</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ບ້ານ :
                                                    </span>
                                                    <span>ກະມ່ວນ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ເມືອງ :
                                                    </span>
                                                    <span>ກະລຶມ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ແຂວງ :
                                                    </span>
                                                    <span>ເຊກອງ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ຜຸ້ສຳພາດ :
                                                    </span>
                                                    <span>ທ ວັນດີ ແສງມະນີ</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ວັນທີສຳພາດ :
                                                    </span>
                                                    <span>25/03/2025</span>
                                                </p>
                                                <p class="mb-1">
                                                    <span class="text-muted"
                                                        >ໝາຍເຫດ :
                                                    </span>
                                                    <span
                                                        >ຖືກຜົນກະທົບຈາກຕີນເສົາ</span
                                                    >
                                                </p>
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

        <!--Affected List Form Modal  -->
        <div
            class="modal fade"
            id="affected-list-modal"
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
                        <h5 v-if="action == 'edit'" class="modal-title">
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
                            class="nav nav-tabs nav-tabs-custom nav-success p-2 pb-0 bg-light"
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
                                            class="form-control"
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
                                            v-model.trim="affectedForm.house_no"
                                        />
                                    </div>
                                    <div class="col-lg-2 col-6">
                                        <label class="form-label">ໜ່ວຍ</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="
                                                affectedForm.house_unit
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label">
                                            ແຂວງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optProvince"
                                            v-model="affectedForm.province"
                                        />
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label">
                                            ເມືອງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optDistrict"
                                            v-model="affectedForm.district"
                                        />
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label">
                                            ບ້ານ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optVillage"
                                            v-model="affectedForm.village"
                                        />
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label"
                                            >ເບີໂທລະສັບ</label
                                        >
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="affectedForm.phone_no"
                                        />
                                    </div>
                                    <div class="col-lg-4">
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
                                            v-model="affectedForm.interviewer"
                                        />
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label">
                                            ວັນທີ່ສຳພາດ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="date-time"
                                            class="form-control flatpickr-input flatpickr-single cursor-pointer"
                                            v-model="
                                                affectedForm.interview_date
                                            "
                                        />
                                    </div>
                                    <div class="col-lg-8">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            style="height: 96px"
                                            rows="2"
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
                                                class="rounded avatar-lg aterial-shadow cursor-pointer"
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
                                    class="card-header align-items-center d-flex border-0"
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
                                                                downloadAffectedFile(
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
                                                                'new'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                deleteAffectedFile(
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
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                ປິດ
                            </button>
                            <button
                                v-if="action == 'add'"
                                type="button"
                                class="btn btn-primary"
                                :class="affectedFormValidate"
                                @click="addAffectedName"
                            >
                                ບັກທຶກຂໍ້ມູນ
                            </button>
                            <button
                                v-if="action == 'edit'"
                                type="button"
                                class="btn btn-primary"
                                :class="affectedFormValidate"
                                @click="updateAffectedName"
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
            id="land-modal"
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
                        <h5 v-if="action == 'edit'" class="modal-title">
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
                            class="nav nav-tabs nav-tabs-custom nav-success p-2 pb-0 bg-light"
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
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ລະຫັດທີ່ດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model="landForm.code"
                                        />
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ໝວດທີ່ດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandCategory"
                                            v-model="landForm.category"
                                        />
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ປະເພດດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandType"
                                            v-model="landForm.type"
                                        />
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ທີ່ຕັ້ງຂອງດິນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandLocation"
                                            v-model="landForm.location"
                                        />
                                    </div>
                                    <div class="col-lg-8">
                                        <label class="form-label">
                                            ປະເພດເອກະສານ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optLandDocs"
                                            v-model="landForm.docs"
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label"
                                            >ເນື້ອທີ່ດິນໃນເອກະສານ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="landForm.docs_area"
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label">
                                            ເນື້ອທີ່ດິນຕົວຈິງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="landForm.actual_area"
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label"
                                            >ຄວາມຕ່າງ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="landForm.diff_area"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label">
                                            ລາຄາຕໍ່ຫົວໜ່ວຍ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="landForm.unit_price"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label"
                                            >ລວມມູນຄ່າ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="landForm.amount"
                                            readonly
                                        />
                                    </div>
                                    <div class="col-lg-9">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            rows="1"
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
                                    class="card-header align-items-center d-flex border-0"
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
                                                                downloadLandFile(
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
                                                                'new'
                                                            "
                                                            href="#"
                                                            class="link-success text-decoration-none fs-16"
                                                            @click="
                                                                deleteLandFile(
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
                                type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal"
                            >
                                ປິດ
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
                                v-if="action == 'edit'"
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
            id="building-modal"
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
                            class="nav nav-tabs nav-tabs-custom nav-success p-2 pb-0 bg-light"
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
                                    <div class="col-lg-4">
                                        <label class="form-label">
                                            ປະເພດສິ່ງປຸກສ້າງ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optBuildingType"
                                            v-model="buildingForm.building_type"
                                        />
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label"
                                            >ປຸກສ້າງໃນປີ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            v-model.number="
                                                buildingForm.built_year
                                            "
                                        />
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label"
                                            >ຄວາມກ້ວາງ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            v-model.number="buildingForm.width"
                                        />
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label"
                                            >ຄວາມຍາວ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            v-model.number="buildingForm.length"
                                        />
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label"
                                            >ຄວາມສູງ</label
                                        >
                                        <input
                                            type="number"
                                            class="form-control"
                                            v-model.number="buildingForm.height"
                                        />
                                    </div>
                                    <div class="col-lg-2">
                                        <label class="form-label">
                                            ຈຳນວນຊັ້ນ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="true"
                                            :options="optNoOfFloor"
                                            v-model="buildingForm.floors"
                                        />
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
                                            v-model="buildingForm.materials"
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label">
                                            ສະພາບ
                                            <span class="text-danger">*</span>
                                        </label>
                                        <multiselect
                                            :searchable="true"
                                            :searchStart="true"
                                            :options="optConditionOfBuilding"
                                            v-model="buildingForm.condition"
                                        />
                                    </div>
                                    <div class="col-lg-3">
                                        <label class="form-label"
                                            >ລວມມູນຄ່າ</label
                                        >
                                        <cleave
                                            :options="decimal"
                                            class="form-control"
                                            v-model="buildingForm.amount"
                                        />
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label">ໝາຍເຫດ</label>
                                        <textarea
                                            class="form-control"
                                            rows="2"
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
                                        <div class="col-md-3">
                                            <label class="form-label">
                                                ລຳດັບຊັ້ນ
                                                <span class="text-danger"
                                                    >*</span
                                                >
                                            </label>
                                            <multiselect
                                                :searchable="false"
                                                :searchStart="true"
                                                :options="optFloor"
                                                v-model="
                                                    buildingDetailForm.floor_name
                                                "
                                            />
                                        </div>
                                        <div class="col-md-4">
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
                                                v-model="
                                                    buildingDetailForm.detail
                                                "
                                                @keydown.enter="
                                                    addBuildingToTemp
                                                "
                                            />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label"
                                                >ຫົວໜ່ວຍ</label
                                            >
                                            <multiselect
                                                :searchable="false"
                                                :searchStart="true"
                                                :options="optUnit"
                                                v-model="
                                                    buildingDetailForm.unit
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label"
                                                >ລາຄາຕໍ່ຫົວໜ່ວຍ</label
                                            >
                                            <cleave
                                                :options="decimal"
                                                class="form-control"
                                                v-model="
                                                    buildingDetailForm.unit_price
                                                "
                                            />
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label"
                                                >ມູນຄ່າ</label
                                            >
                                            <cleave
                                                :options="decimal"
                                                class="form-control"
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
                                                    v-model.trim="
                                                        buildingDetailForm.remarks
                                                    "
                                                />
                                            </div>
                                            <div v-else class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    v-model.trim="
                                                        buildingDetailForm.remarks
                                                    "
                                                    @keydown.enter="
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
                                ປິດ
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
            id="tree-modal"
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
                        <h5 v-if="action == 'edit'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນຕົ້ນໄມ້ {{ affectedForm.affected_name1 }}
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
                                        v-model="treeForm.category"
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
                                        v-model="treeForm.item"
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
                                        v-model.number="treeForm.qty"
                                        @keydown.enter="addTreeToTemp"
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
                                        v-model="treeForm.unit"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ລາຄາ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        v-model="treeForm.unit_price"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">ລວມມູນຄ່າ</label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="treeForm.amount"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-8 col-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <div v-if="action == 'edit'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="treeForm.remarks"
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="treeForm.remarks"
                                            @keydown.enter="addTreeToTemp"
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
                                            <td>{{ item.category }}</td>
                                            <td>{{ item.item }}</td>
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
                                ປິດ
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
                                v-if="action == 'edit'"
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
            id="plant-modal"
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
                        <h5 v-if="action == 'edit'" class="modal-title">
                            ແກ້ໄຂຂໍ້ມູນພືດຕ່າງໆ
                            {{ affectedForm.affected_name1 }}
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
                                <div class="col-lg-4">
                                    <label class="form-label">
                                        ປະເພດພືດຕ່າງໆ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="false"
                                        :searchStart="true"
                                        :options="optPlantCategory"
                                        v-model="plantForm.category"
                                    />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">
                                        ລາຍການພືດຕ່າງໆ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <multiselect
                                        :searchable="true"
                                        :searchStart="false"
                                        :options="optPlantType"
                                        v-model="plantForm.item"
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
                                        v-model.number="plantForm.qty"
                                        @keydown.enter="addPlantToTemp"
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
                                        v-model="plantForm.unit"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">
                                        ລາຄາ
                                        <span class="text-danger">*</span>
                                    </label>
                                    <cleave
                                        :options="integer"
                                        class="form-control"
                                        v-model="plantForm.unit_price"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-2 col-6">
                                    <label class="form-label">ລວມມູນຄ່າ</label>
                                    <cleave
                                        :options="decimal"
                                        class="form-control"
                                        v-model="plantForm.amount"
                                        readonly
                                    />
                                </div>
                                <div class="col-lg-8 col-12">
                                    <label class="form-label">ໝາຍເຫດ</label>
                                    <div v-if="action == 'edit'">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="plantForm.remarks"
                                        />
                                    </div>
                                    <div v-else class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            v-model.trim="plantForm.remarks"
                                            @keydown.enter="addPlantToTemp"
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
                                            <td>{{ item.category }}</td>
                                            <td>{{ item.item }}</td>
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
                                ປິດ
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
                                v-if="action == 'edit'"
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
    </div>
</template>

<script>
import axios from "axios";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
import { useToastr } from "../toastr.js";
import { useGlobalParamStore } from "../stores/globalParam";
import { debounce } from "lodash";
import Starter from "../components/starter.vue";
const toastr = useToastr();

export default {
    name: "Affected_List",
    components: {
        Starter,
    },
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
                photo: "",
                remarks: "",
                interviewer: null,
                interview_date: "",
            },
            landForm: {
                land_id: "",
                affected_id: "",
                code: "",
                category: "",
                type: "",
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
                category: "",
                item: "",
                qty: "",
                unit: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },
            treeForm: {
                id: "",
                affected_id: "",
                category: "",
                item: "",
                qty: "",
                unit: "",
                unit_price: "",
                amount: "",
                remarks: "",
            },

            buildingTemp: [],
            treeTemp: [],
            plantTemp: [],

            affectedData: [],
            affectedFileData: [],

            landData: [],
            landFileData: [],
            buildingData: [],
            buildingDetailData: [],
            treeData: [],
            plantData: [],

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

            summaryData: [],
            tempFile: [],
            view: "name-list",
            activeTab: "ທີ່ດິນ",
            action: "add",
            interviewer: "",

            search: "",
            displayPhoto:
                window.location.origin + "/assets/images/users/avatar-1.jpg",
            isLoading: false,
            isLoadingDetail: false,
        };
    },

    beforeUnmount() {
        this.debouncedSearch.cancel();
    },

    mounted() {
        const self = this;
        flatpickr(".flatpickr-single", {
            altInput: true,
            altFormat: "d-m-Y",
            defaultDate: this.globalParamStore.getTodayDate,
            disable: [
                function (date) {
                    return date > self.globalParamStore.getLastAvailableDate;
                },
            ],
        });
    },

    computed: {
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
                .filter((e) => e.category == this.landForm.category)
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
                .filter((e) => e.category == "ຈຳນວນຊັ້ນ")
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
                .filter((e) => e.category == "ລຳດັບຊັ້ນ")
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
                        e.category == this.landForm.category &&
                        e.type == this.landForm.type &&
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
                .filter((e) => e.category == this.plantForm.category)
                .map((e) => e.item);
        },

        optTreeType() {
            return (
                this.treeForm.category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
            )
                .filter(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.category
                )
                .map((e) => e.item);
        },

        treeUnitPrice() {
            return (
                (this.treeForm.category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
                ).find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.category &&
                        e.item == this.treeForm.item
                )?.unit_price || ""
            );
        },

        treeUnit() {
            return (
                (this.treeForm.category == "ຕົ້ນໄມ້ອຸດສາຫະກຳ"
                    ? this.industryTreeUnitPriceData
                    : this.agriculturalTreeUnitPriceData
                ).find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.treeForm.category &&
                        e.item == this.treeForm.item
                )?.unit || ""
            );
        },

        plantUnitPrice() {
            return (
                this.plantUnitPriceData.find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.plantForm.category &&
                        e.item == this.plantForm.item
                )?.unit_price || ""
            );
        },

        plantUnit() {
            return (
                this.plantUnitPriceData.find(
                    (e) =>
                        e.province == this.affectedForm.province &&
                        e.category == this.plantForm.category &&
                        e.item == this.plantForm.item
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
                f.interviewer.length > 0 &&
                f.interview_date
                ? ""
                : "disabled";
        },

        landFormValidate() {
            let f = this.landForm;
            return f.code &&
                f.category &&
                f.type &&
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
                    f.materials.length > 0 &&
                    f.condition &&
                    this.buildingTemp.length > 0
                    ? ""
                    : "disabled";
            } else if (this.action == "edit-building") {
                return f.building_type &&
                    f.floors &&
                    f.materials.length > 0 &&
                    f.condition
                    ? ""
                    : "disabled";
            } else if (this.action == "add-building-detail") {
                return this.buildingTemp.length > 0 ? "" : "disabled";
            } else if (this.action == "edit-building-detail") {
                return this.buildingDetailForm.floor_name &&
                    this.buildingDetailForm.item &&
                    this.buildingDetailForm.detail
                    ? ""
                    : "disabled";
            }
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
            return f.category && f.item && f.qty && f.unit_price
                ? ""
                : "disabled";
        },

        treeFormValidate() {
            return this.treeTemp.length > 0 ? "" : "disabled";
        },

        plantToTempValidate() {
            let f = this.plantForm;
            return f.category && f.item && f.qty && f.unit_price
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

        summaryData() {
            this.summaryData = [];

            const land = [];
            this.landFilterData.forEach((e) => {
                const category = e.category;

                if (!land[category]) {
                    land[category] = { count: 0, sum_amount: 0 };
                }

                land[category].count++;
                land[category].sum_amount += Number(e.amount);
            });

            for (const category in land) {
                this.summaryData.push({
                    category: "ທີ່ດິນ",
                    item: category,
                    unit: "ຕອນ",
                    count: land[category].count,
                    sum_qty: land[category].count,
                    sum_amount: land[category].sum_amount,
                });
            }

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
                this.summaryData.push({
                    category: "ສິ່ງປຸກສ້າງ",
                    item: category,
                    unit: "ຫຼັງ",
                    count: build[category].count,
                    sum_qty: build[category].count,
                    sum_amount: build[category].sum_amount,
                });
            }

            this.summaryFunction("ຕົ້ນໄມ້", this.treeFilterData, "ຕົ້ນ");
            this.summaryFunction("ພືດຕ່າງໆ", this.plantFilterData, "-");

            return this.summaryData;
        },

        summaryTotal() {
            return this.summaryData.reduce(
                (acc, item) => ({
                    qty: acc.qty + Number(item.sum_qty),
                    amount: acc.amount + Number(item.sum_amount),
                }),
                { qty: 0, amount: 0 }
            );
        },
    },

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

        search: {
            handler(newValue) {
                this.debouncedSearch(newValue);
            },
            immediate: false,
        },
    },

    methods: {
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

        async fetchAffectedData(page) {
            const response = await axios.get(
                `/api/affected/affected_people_detail?page=${page}&search=${this.search}`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this.affectedData = response.data;
        },

        async fetchAffectedFille() {
            const response = await axios.get(
                "/api/affected/affected_file_detail",
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this.affectedFileData = response.data;
        },

        async fetchLandData() {
            const response = await axios.get("/api/affected/land_detail", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.landData = response.data;
        },

        async fetchLandFileData() {
            const response = await axios.get("/api/affected/land_file_detail", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
        },

        async fetchTreeData() {
            const response = await axios.get("/api/affected/tree_detail", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.treeData = response.data;
        },

        async fetchPlantData() {
            const response = await axios.get("/api/affected/plant_detail", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.plantData = response.data;
        },

        async fetchBuildingData() {
            const response = await axios.get("/api/affected/building_data", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.buildingData = response.data;
        },

        async fetchBuildingDetailData() {
            const response = await axios.get(
                "/api/affected/building_detail_data",
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            this.buildingDetailData = response.data;
        },

        async fetchData() {
            this.isLoading = true;
            await Promise.all([
                this.fetchAffectedData(),
                this.fetchAffectedFille(),
                this.fetchLandData(),
                this.fetchLandFileData(),
                this.fetchTreeData(),
                this.fetchPlantData(),
                this.fetchBuildingData(),
                this.fetchBuildingDetailData(),
            ]);
            this.isLoading = false;
        },

        onTabSelected(tab) {
            if (this.activeTab !== tab) {
                this.activeTab = tab;
                this.buildingDetailForm.building_id = null;
            }
        },

        newAffectedName() {
            this.action = "add";
            // reset form
            Object.keys(this.affectedForm).forEach((key) => {
                this.affectedForm[key] = "";
            });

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
            $("#affected-list-modal").modal("show");
        },

        async addAffectedName() {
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
                "/api/affected/add_affected_name",
                fd,
                {
                    headers: {
                        "Content-Type": "multipart/form-data",
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );

            if (response.data.success) {
                $("#affected-list-modal").modal("hide");
                toastr.success("ເພີ່ມຂໍ້ມູນສຳເລັດແລ້ວ");
                await this.fetchAffectedData();
                await this.fetchAffectedFille();
            } else {
                toastr.error(`${response.data.message}`);
            }
        },

        editAffectedName(id) {
            this.action = "edit";
            const found = this.affectedData.data.find(
                (e) => e.affected_id == id
            );

            Object.keys(this.affectedForm).forEach((key) => {
                if (key !== "interviewer") {
                    this.affectedForm[key] = found[key];
                }
            });

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = found.interviewer
                ? found.interviewer.split(", ")
                : null;

            found.photo
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      found.photo)
                : (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/users/avatar-1.jpg");

            this.tempFile = this.affectedFileData.filter(
                (e) => e.affected_id == id
            );
            $("#affected-list-modal").modal("show");
        },

        async updateAffectedName() {
            let fd = new FormData();
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                f.note == "new" ? fd.append("files[" + i + "]", f.file) : "";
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
                    "/api/affected/update_affected_name",
                    fd,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                $("#affected-list-modal").modal("hide");
                toastr.success("ແກ້ໄຂຂໍ້ມູນສຳເລັດແລ້ວ");
                await this.fetchAffectedData();
                await this.fetchAffectedFille();
            } catch (error) {
                toastr.error("This code already exists in the database.");
            }
        },

        async deleteAffectedName(id) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບລາຍການຂໍ້ມູນນີ້ແທ້ບໍ່?"
            );
            if (confirm) {
                this.tempFile = this.affectedFileData.filter(
                    (e) => e.affected_id == id
                );
                try {
                    const response = await axios.post(
                        "/api/affected/delete_affected_name",
                        {
                            affected_id: id,
                            fileList: this.tempFile,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchAffectedData();
                    await this.fetchAffectedFille();
                    toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        async deleteAffectedFile(id, path, inx) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_affected_file",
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
                } catch (err) {
                    toastr.error(`${err}`);
                }
            }
        },

        viewDetail(id) {
            this.view = "detail";
            this.activeTab = "ສະຫຼຸບລວມ";

            const found = this.affectedData.data.find(
                (e) => e.affected_id == id
            );

            this.fillForm("affectedForm", found);
            this.interviewer = found.interviewer;

            // Split the 'interviewer' string into an array
            this.affectedForm.interviewer = found.interviewer
                ? found.interviewer.split(", ")
                : null;

            found.photo
                ? (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/affected_people/" +
                      found.photo)
                : (this.displayPhoto =
                      window.location.origin +
                      "/assets/images/users/avatar-1.jpg");
        },

        viewBuildingDetail(id) {
            this.buildingDetailForm.building_id = id;
        },

        async newButton() {
            // if (this.auth.edit == 0)
            //   return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

            this.action = "add";
            if (this.activeTab == "ທີ່ດິນ") {
                this.resetForm("landForm");
                this.tempFile = [];
                this.landForm.affected_id = this.affectedForm.affected_id;
                $("#land-modal").modal("show");
            } else if (this.activeTab == "ສິ່ງປຸກສ້າງ") {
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

                this.resetForm("buildingForm");
                Object.keys(this.buildingDetailForm).forEach((key) => {
                    key !== "building_id"
                        ? (this.buildingDetailForm[key] = null)
                        : "";
                });

                this.buildingForm.materials = [];
                this.buildingTemp = [];
                this.buildingForm.affected_id = this.affectedForm.affected_id;

                $("#building-modal").modal("show");
            } else if (this.activeTab == "ຕົ້ນໄມ້") {
                this.resetForm("treeForm");
                this.treeTemp = [];
                this.treeForm.affected_id = this.affectedForm.affected_id;
                $("#tree-modal").modal("show");
            } else if (this.activeTab == "ພືດຕ່າງໆ") {
                this.resetForm("plantForm");
                this.plantTemp = [];
                this.plantForm.affected_id = this.affectedForm.affected_id;
                $("#plant-modal").modal("show");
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
            $("#land-modal").modal("hide");
            toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            await this.fetchLandData();
            await this.fetchLandFileData();
        },

        editLand(id) {
            this.action = "edit";
            const found = this.landData.find((e) => e.land_id == id);
            Object.keys(this.landForm).forEach((key) => {
                this.landForm[key] = found[key];
            });
            this.tempFile = this.landFileData.filter((e) => e.land_id == id);
            $("#land-modal").modal("show");
        },

        async updateLand() {
            let fd = new FormData();
            for (let i = 0; i < this.tempFile.length; i++) {
                let f = this.tempFile[i];
                f.note == "new" ? fd.append("files[" + i + "]", f.file) : "";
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
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchLandData();
                await this.fetchLandFileData();
                $("#land-modal").modal("hide");
                toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                toastr.error("Error! Updating data", error);
            }
        },

        async deleteLand(id) {
            const confirm = window.confirm(
                "ທ່ານຕ້ອງການລົບລາຍການຂໍ້ມູນນີ້ແທ້ບໍ່?"
            );

            if (confirm) {
                this.tempFile = this.landFileData.filter(
                    (e) => e.land_id == id
                );
                try {
                    const response = await axios.post(
                        "/api/affected/delete_land",
                        {
                            land_id: id,
                            fileList: this.tempFile,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchLandData();
                    await this.fetchLandFileData();
                    toastr.success("ການລົບຂໍ້ມູນສຳເລັດແລ້ວ");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        async deleteLandFile(id, path, inx) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຟາຍຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_land_file",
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
                } catch (error) {
                    toastr.error("Error! Deleting file", error);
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

        removeItemFromTemp(index, form) {
            this[form].splice(index, 1);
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

        buildingDetailFilter(id) {
            this.buildingDetailFilterData = [];
            this.buildingDetailFilterData = this.buildingDetailData.filter(
                (e) => e.building_id == id
            );
        },

        addBuildingToTemp() {
            if (
                !this.buildingDetailForm.floor_name ||
                !this.buildingDetailForm.item ||
                !this.buildingDetailForm.detail
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.buildingData.some(
                    (e) =>
                        e.building_id == this.buildingForm.building_id &&
                        e.floor_name == this.buildingDetailForm.floor_name &&
                        e.item == this.buildingDetailForm.item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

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
                    this.fetchBuildingData(),
                    this.fetchBuildingDetailData(),
                ]);

                this.buildingDetailForm.building_id = Math.max(
                    ...this.buildingData.map((e) => e.building_id)
                );

                $("#building-modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editBuilding(id) {
            // if (this.auth.edit == 0)
            //   return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂ.");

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

            const found = this.buildingData.find((e) => e.building_id == id);
            this.fillForm("buildingForm", found);

            this.buildingForm.materials = found.materials
                ? found.materials.split(", ")
                : null;

            $("#building-modal").modal("show");
        },

        async updateBuilding() {
            try {
                const response = await axios.post(
                    "/api/affected/update_building",
                    this.buildingForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchBuildingData();
                $("#building-modal").modal("hide");
                toastr.success("ບັນທຶກການແກ້ໄຂສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ", error);
            }
        },

        async deleteBuilding(id) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_building",
                        { building_id: id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchBuildingData();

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
            //   return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ເພີ່ມຂໍ້ມູນ.");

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

            this.buildingTemp = [];
            $("#building-modal").modal("show");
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

                await this.fetchBuildingDetailData();

                $("#building-modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editBuildingDetail(id) {
            // if (this.auth.edit == 0)
            //   return toastr.warning("ທ່ານບໍ່ໄດ້ຮັບອະນຸຍາດໃຫ້ແກ້ໄຂ.");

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

            const found = this.buildingDetailFilterData.find((e) => e.id == id);
            this.fillForm("buildingDetailForm", found);
            this.buildingTemp = [];

            $("#building-modal").modal("show");
        },

        async updateBuildingDetail() {
            try {
                const response = await axios.post(
                    "/api/affected/update_building_detail",
                    this.buildingDetailForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.fetchBuildingDetailData();
                $("#building-modal").modal("hide");
                toastr.success("ບັນທຶກການແກ້ໄຂສຳເລັດແລ້ວ.");
            } catch (error) {
                toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ", error);
            }
        },

        async deleteBuildingDetail(id) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_building_detail",
                        { id: id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.fetchBuildingDetailData();
                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        addTreeToTemp() {
            if (
                !this.treeForm.category ||
                !this.treeForm.qty ||
                !this.treeForm.item ||
                !this.treeForm.unit_price
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.treeData.some(
                    (e) =>
                        e.affected_id == this.affectedForm.affected_id &&
                        e.category == this.treeForm.category &&
                        e.item == this.treeForm.item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.treeTemp.find(
                (e) =>
                    e.category == this.treeForm.category &&
                    e.item == this.treeForm.item
            );
            if (found) {
                found.qty += this.treeForm.qty;
                found.amount = found.qty * found.unit_price;
            } else {
                this.treeTemp.push({ ...this.treeForm });
            }

            // reset form
            Object.assign(this.treeForm, {
                item: null,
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
                $("#tree-modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
                await this.fetchTreeData();
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editTree(id) {
            this.action = "edit";
            this.treeTemp = [];
            const found = this.treeData.find((e) => e.id == id);
            Object.keys(this.treeForm).forEach((key) => {
                this.treeForm[key] = found[key];
            });
            $("#tree-modal").modal("show");
        },

        async updateTree() {
            try {
                const response = await axios.post(
                    "/api/affected/update_tree",
                    this.treeForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                $("#tree-modal").modal("hide");
                toastr.success("ແກ້ໄຂຂໍ້ມູນສົມເລັດແລ້ວ!");
                await this.fetchTreeData();
            } catch (error) {
                toastr.error("ຂໍ້ມູນຊ້ຳໃນຖານຂໍ້ມູນ, ການແກ້ໄຂບໍ່ສຳເລັດ", error);
            }
        },

        async deleteTree(id) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_tree",
                        { id: id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.fetchTreeData();
                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        addPlantToTemp() {
            if (
                !this.plantForm.category ||
                !this.plantForm.qty ||
                !this.plantForm.item ||
                !this.plantForm.unit_price
            )
                return toastr.info("ກະລຸນາເຕີມຂໍ້ມູນໃຫ້ຄົບຖ້ວນ");

            // check if already exist in database then return error
            if (
                this.plantData.some(
                    (e) =>
                        e.affected_id == this.affectedForm.affected_id &&
                        e.category == this.plantForm.category &&
                        e.item == this.plantForm.item
                )
            ) {
                return toastr.error(
                    "ຂໍ້ມູນນີ້ມີຢູ່ໃນຖານຂໍ້ມູນແລ້ວ, ກະລຸນາກວດຄືນ."
                );
            }

            // check if already in temp then add more qty and re calc for amount
            const found = this.plantTemp.find(
                (e) =>
                    e.category == this.plantForm.category &&
                    e.item == this.plantForm.item
            );
            if (found) {
                found.qty += this.plantForm.qty;
                found.amount = found.qty * found.unit_price;
            } else {
                this.plantTemp.push({ ...this.plantForm });
            }

            // reset form
            Object.assign(this.plantForm, {
                item: null,
                qty: null,
                remarks: null,
            });
        },

        async addPlant() {
            try {
                if (!this.affectedForm.affected_id)
                    return toastr.warning("You're not authorized to edit.");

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
                $("#plant-modal").modal("hide");
                toastr.success("ບັນທຶກຂໍ້ມູນສຳເລັດແລ້ວ");
                await this.fetchPlantData();
            } catch (error) {
                console.error("Error! Creating data", error);
            }
        },

        editPlant(id) {
            this.action = "edit";
            this.plantTemp = [];
            const found = this.plantData.find((e) => e.id == id);
            Object.keys(this.plantForm).forEach((key) => {
                this.plantForm[key] = found[key];
            });
            $("#plant-modal").modal("show");
        },

        async updatePlant() {
            try {
                const response = await axios.post(
                    "/api/affected/update_plant",
                    this.plantForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                $("#plant-modal").modal("hide");
                toastr.success("ອັບເດດຂໍ້ມູນສຳເລັດແລ້ວ");
                await this.fetchPlantData();
            } catch (error) {
                toastr.error("Error! Updating data", error);
            }
        },

        async deletePlant(id) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/affected/delete_plant",
                        { id: id },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.fetchPlantData();
                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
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

        notSupportedView() {
            toastr.info("File isn't viewable; please download instead.");
        },

        newPhoto() {
            this.$refs.photoFile.click();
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

        searchDebounce() {
            this.debouncedSearch = debounce((value) => {
                this.search = value;
                this.fetchAffectedData(1);
            }, 500);
        },

        summaryFunction(cate, data, unit) {
            const acc = [];
            data.forEach((e) => {
                const category = e.category;
                if (!acc[category]) {
                    acc[category] = { count: 0, sum_qty: 0, sum_amount: 0 };
                }

                acc[category].count++;
                acc[category].sum_qty += Number(e.qty);
                acc[category].sum_amount += Number(e.amount);
            });

            for (const category in acc) {
                this.summaryData.push({
                    category: cate,
                    item: category,
                    unit: unit,
                    count: acc[category].count,
                    sum_qty: acc[category].sum_qty,
                    sum_amount: acc[category].sum_amount,
                });
            }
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

    created() {
        this.fetchData();
        this.fetchLookup();
        this.searchDebounce();
    },
};
</script>
