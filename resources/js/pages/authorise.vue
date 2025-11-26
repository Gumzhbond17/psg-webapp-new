<template>
    <div>
        <div v-if="loading">
            <loading />
        </div>
        <div v-else>
            <!-- User list -->
            <div v-if="display == 'users'">
                <div class="card">
                    <div
                        class="card-header d-flex align-items-lg-center flex-lg-row flex-column"
                    >
                        <div class="flex-grow-1">
                            <h4 class="card-title mb-0">{{ $t('title-user-list') }}</h4>
                            <p class="text-muted mb-0">
                                {{ $t('user-registered-list') }}
                            </p>
                        </div>
                        <div class="mt-3 mt-lg-0">
                            <div class="row g-3 mb-0 align-items-center">
                                <div class="col-sm-auto">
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
                                                id="search-close"
                                                @click="search = ''"
                                            ></span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive table-card">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">{{ $t('username') }}</th>
                                        <th scope="col">{{ $t('name') }}</th>
                                        <th scope="col">{{ $t('surname') }}</th>
                                        <th scope="col">{{ $t('company') }}</th>
                                        <th scope="col">{{ $t('department') }}</th>
                                        <th scope="col">{{ $t('position') }}</th>
                                        <th scope="col">{{ $t('email') }}</th>
                                        <th scope="col">{{ $t('phone-number') }}</th>
                                        <th scope="col">{{ $t('status') }}</th>
                                        <th scope="col">{{ $t('role') }}</th>
                                        <th scope="col">{{ $t('action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="item in userData.data"
                                        :key="item.id"
                                    >
                                        <td>
                                            <div
                                                class="d-flex gap-2 align-items-center"
                                            >
                                                <div
                                                    v-if="item.avatar"
                                                    class="flex-shrink-0"
                                                >
                                                    <img
                                                        :src="
                                                            'assets/images/users/' +
                                                            item.avatar
                                                        "
                                                        alt=""
                                                        class="avatar-xs rounded-circle"
                                                    />
                                                </div>
                                                <div v-else class="avatar-xs">
                                                    <div
                                                        class="avatar-title rounded bg-success-subtle text-muted rounded-circle text-capitalize fw-medium fs-11"
                                                    >
                                                        {{
                                                            avatarText(
                                                                item.username,
                                                                item.surname
                                                            )
                                                        }}
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <a
                                                        class="link-secondary text-body text-lowercase"
                                                        href="javascript:void(0)"
                                                        @click="
                                                            userSelected(
                                                                item.username,
                                                                item.id
                                                            )
                                                        "
                                                        >{{ item.username }}</a
                                                    >
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ item.name }}</td>
                                        <td>{{ item.surname }}</td>
                                        <td>{{ item.company }}</td>
                                        <td>{{ item.department }}</td>
                                        <td>{{ item.position }}</td>
                                        <td>{{ item.email }}</td>
                                        <td>{{ item.phone }}</td>
                                        <td>{{ item.status }}</td>
                                        <td>{{ item.role }}</td>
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
                                                style=""
                                            >
                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="javascript:void(0);"
                                                        @click="
                                                            userSelected(
                                                                item.username,
                                                                item.id
                                                            )
                                                        "
                                                        ><i
                                                            class="ri-lock-unlock-line align-bottom me-2 text-muted"
                                                        ></i>
                                                        ໃຫ້ສິດນຳໃຊ້</a
                                                    >
                                                </li>
                                                <li v-if="authReset == '1'">
                                                    <a
                                                        class="dropdown-item"
                                                        href="javascript:void(0);"
                                                        @click="
                                                            onResetPassword(
                                                                item.id
                                                            )
                                                        "
                                                        ><i
                                                            class="mdi mdi-lock-reset align-bottom me-2 text-muted"
                                                        ></i>
                                                        ຣີເຊັດລະຫັດຜ່ານ</a
                                                    >
                                                </li>
                                                <li v-if="authEdit == '1'">
                                                    <a
                                                        class="dropdown-item"
                                                        href="javascript:void(0);"
                                                        @click="
                                                            editStatusRole(
                                                                item.id
                                                            )
                                                        "
                                                        ><i
                                                            class="mdi mdi-account-edit align-bottom me-2 text-muted"
                                                        ></i>
                                                        ແກ້ໄຂສະຖານະ ແລະ
                                                        ບົດບາດ</a
                                                    >
                                                </li>
                                                <li v-if="authDelete == '1'">
                                                    <a
                                                        class="dropdown-item"
                                                        href="javascript:void(0);"
                                                        @click="
                                                            deleteteUser(
                                                                item.id
                                                            )
                                                        "
                                                        ><i
                                                            class="ri-delete-bin-line align-bottom me-2 text-muted"
                                                        ></i>
                                                        ລົບບັນຊີ</a
                                                    >
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <pagination
                                :pagination="userData"
                                @paginate="getUsers($event)"
                                :offset="4"
                            ></pagination>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authorise -->
            <div v-if="display == 'auth'">
                <div class="row mb-3 pb-1">
                    <div class="col-12">
                        <div
                            class="d-flex align-items-lg-center flex-lg-row flex-column"
                        >
                            <div class="flex-grow-1">
                                <h4
                                    id="authorise-header"
                                    class="fs-16 mb-1 text-capitalize"
                                >
                                    ການໃຫ້ສິດນຳໃຊ້ສໍາລັບ ທ່ານ {{ authFor }}
                                </h4>
                                <p class="text-muted mb-0">
                                    ການໃຫ້ສິດເມນູ ແລະ ເມນູຍ່ອຍ.
                                </p>
                            </div>
                            <div class="mt-3 mt-lg-0">
                                <form action="javascript:void(0);">
                                    <div
                                        class="row g-2 mb-0 align-items-center"
                                    >
                                        <!-- <div class="col-auto">
                                                <button type="button" class="btn btn-soft-info material-shadow-none" @click="authSave()"><i class="ri-save-3-line me-1 align-bottom"></i> Save</button>
                                                </div> -->
                                        <!-- <div class="col-auto">
                                                <button type="button" class="btn btn-soft-success btn-icon waves-effect material-shadow-none waves-light layout-rightside-btn" @click="display = 'users'" title="Back to users"><i class="ri-arrow-go-back-line fs-16"></i></button>
                                                </div> -->
                                        <button
                                            type="button"
                                            class="btn btn-success material-shadow-none"
                                            @click="display = 'users'"
                                        >
                                            <i
                                                class="ri-arrow-left-s-line me-1 align-bottom"
                                            ></i
                                            >ກັບຄືນລາຍການ
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-xl-3 g-lg-3">
                    <div class="col-xl-3 col-lg-4">
                        <div class="card card-height-100">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">
                                    ເມນູຫຼັກ
                                </h4>
                                <div>
                                    <button
                                        type="button"
                                        class="btn btn-soft-secondary btn-sm material-shadow-none btn-link"
                                        @click="menuListOpen()"
                                    >
                                        <i
                                            class="ri-add-line align-bottom me-1"
                                        ></i
                                        >ເພີ່ມເມນູຫຼັກ
                                    </button>
                                </div>
                            </div>
                            <div
                                class="accordion accordion-flush filter-accordion"
                            >
                                <div class="card-body">
                                    <div>
                                        <ul
                                            class="list-unstyled mb-0 filter-list"
                                        >
                                            <li
                                                v-for="(
                                                    item, index
                                                ) in authMenuFilter"
                                                :key="index"
                                            >
                                                <a
                                                    href="#"
                                                    class="d-flex py-1 align-items-center"
                                                    :id="index"
                                                >
                                                    <div
                                                        class="flex-grow-1"
                                                        @click="
                                                            menuSelected(
                                                                index,
                                                                item.menu
                                                            )
                                                        "
                                                    >
                                                        <h5
                                                            class="fs-13 mb-0 listname"
                                                        >
                                                            {{ item.name }}
                                                        </h5>
                                                    </div>
                                                    <!-- <div class="form-check form-switch p-0">
                                                            <input class="form-check-input" type="checkbox" role="switch" :id="'switch-' + inx" v-model="item.acc" @change='$emit("input", $event.target.checked)'>
                                                            <label class="form-check-label" :for="'switch-' + inx"></label>
                                                        </div> -->
                                                    <div class="form-check p-0">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            name="formCheckboxRight"
                                                            :id="
                                                                'check-' + index
                                                            "
                                                            v-model="item.acc"
                                                            @change="
                                                                $emit(
                                                                    'input',
                                                                    $event
                                                                        .target
                                                                        .checked
                                                                ),
                                                                    updateMenu(
                                                                        item.menu
                                                                    )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            :for="
                                                                'check-' + index
                                                            "
                                                        ></label>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submenu -->
                    <div class="col-xl-9 col-lg-8">
                        <div class="card card-height-100">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">
                                    ເມນູຍ່ອຍ
                                </h4>
                                <div style="height: 27.063px">
                                    <button
                                        v-if="menu"
                                        type="button"
                                        class="btn btn-soft-secondary btn-sm material-shadow-none"
                                        @click="subListOpen()"
                                    >
                                        <i class="ri-add-line align-bottom"></i
                                        >ເພີ່ມເມນູຍ່ອຍ
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive table-card">
                                    <table
                                        class="table align-middle table-nowrap mb-0"
                                    >
                                        <thead class="table-light">
                                            <tr>
                                                <th>ລະຫັດ ເມນູຫຼັກ</th>
                                                <th>ລະຫັດ ເມນູຍ່ອຍ</th>
                                                <th>ຊື່ ເມນູຍ່ອຍ</th>
                                                <th>
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input text-danger"
                                                            type="checkbox"
                                                            v-model="
                                                                selectAllAcc
                                                            "
                                                            id="acctableCheck"
                                                            @click="
                                                                onSelectAll(
                                                                    'acc'
                                                                )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            for="acctableCheck"
                                                        >
                                                            <span
                                                                class="ms-2 fw-semibold"
                                                                >ສິດເຂົ້າເຖິງຂໍ້ມູນ</span
                                                            >
                                                        </label>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            v-model="
                                                                selectAllNew
                                                            "
                                                            id="newtableCheck"
                                                            @click="
                                                                onSelectAll(
                                                                    'new'
                                                                )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            for="newtableCheck"
                                                        >
                                                            <span
                                                                class="ms-2 fw-semibold"
                                                                >ສິດເພີ່ມຂໍ້ມູນ</span
                                                            >
                                                        </label>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            v-model="
                                                                selectAllEdit
                                                            "
                                                            id="edittableCheck"
                                                            @click="
                                                                onSelectAll(
                                                                    'edit'
                                                                )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            for="edittableCheck"
                                                        >
                                                            <span
                                                                class="ms-2 fw-semibold"
                                                                >ສິດແກ້ໄຂຂໍ້ມູນ</span
                                                            >
                                                        </label>
                                                    </div>
                                                </th>
                                                <th>
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            v-model="
                                                                selectAllDel
                                                            "
                                                            id="deltableCheck"
                                                            @click="
                                                                onSelectAll(
                                                                    'del'
                                                                )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            for="deltableCheck"
                                                        >
                                                            <span
                                                                class="ms-2 fw-semibold"
                                                                >ສິດລົບຂໍ້ມູນ</span
                                                            >
                                                        </label>
                                                    </div>
                                                </th>
                                                <th
                                                    v-if="
                                                        authSubmenuDelete == '1'
                                                    "
                                                    scope="col"
                                                >
                                                    ຈັດການ
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in authSubFilter"
                                                :key="index"
                                            >
                                                <td>{{ item.menu }}</td>
                                                <td>{{ item.sub }}</td>
                                                <td>{{ item.name }}</td>
                                                <td>
                                                    <div class="form-check p-0">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            name="formCheckboxRight"
                                                            :id="
                                                                'check-' + index
                                                            "
                                                            v-model="item.acc"
                                                            @change="
                                                                $emit(
                                                                    'input',
                                                                    $event
                                                                        .target
                                                                        .checked
                                                                ),
                                                                    updateSub(
                                                                        item.sub
                                                                    )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            :for="
                                                                'check-' + index
                                                            "
                                                        ></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check p-0">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            name="formCheckboxRight"
                                                            :id="
                                                                'check-' + index
                                                            "
                                                            v-model="item.new"
                                                            @change="
                                                                $emit(
                                                                    'input',
                                                                    $event
                                                                        .target
                                                                        .checked
                                                                ),
                                                                    updateSub(
                                                                        item.sub
                                                                    )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            :for="
                                                                'check-' + index
                                                            "
                                                        ></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check p-0">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            name="formCheckboxRight"
                                                            :id="
                                                                'check-' + index
                                                            "
                                                            v-model="item.edit"
                                                            @change="
                                                                $emit(
                                                                    'input',
                                                                    $event
                                                                        .target
                                                                        .checked
                                                                ),
                                                                    updateSub(
                                                                        item.sub
                                                                    )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            :for="
                                                                'check-' + index
                                                            "
                                                        ></label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check p-0">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            name="formCheckboxRight"
                                                            :id="
                                                                'check-' + index
                                                            "
                                                            v-model="item.del"
                                                            @change="
                                                                $emit(
                                                                    'input',
                                                                    $event
                                                                        .target
                                                                        .checked
                                                                ),
                                                                    updateSub(
                                                                        item.sub
                                                                    )
                                                            "
                                                        />
                                                        <label
                                                            class="form-check-label"
                                                            :for="
                                                                'check-' + index
                                                            "
                                                        ></label>
                                                    </div>
                                                </td>

                                                <td
                                                    v-if="
                                                        authSubmenuDelete == '1'
                                                    "
                                                >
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
                                                        style=""
                                                    >
                                                        <li>
                                                            <a
                                                                class="dropdown-item"
                                                                href="javascript:void(0);"
                                                                @click="
                                                                    deleteteSubmenu(
                                                                        item.id,
                                                                        index
                                                                    )
                                                                "
                                                                ><i
                                                                    class="ri-delete-bin-line align-bottom me-2 text-muted"
                                                                ></i>
                                                                ລົບລາຍການເມນູຍ່ອຍ</a
                                                            >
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
                </div>
            </div>
        </div>

        <!-- Menu list Modal -->
        <div
            class="modal fade zoomIn"
            id="modal-item-list"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
            aria-hidden="true"
        >
            <div
                class="modal-dialog modal-dialog-centered modal-sm"
                role="document"
            >
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5
                            v-if="addMode == 'menu'"
                            class="modal-title"
                            id="exampleModalLabel"
                        >
                            ເມນູຫຼັກ
                        </h5>
                        <h5 v-else class="modal-title" id="exampleModalLabel">
                            ເມນູຍ່ອຍ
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
                            v-if="itemList.length > 0"
                            class="list-group-item"
                        >
                            <input
                                class="form-check-input"
                                type="checkbox"
                                v-model="selectAll"
                                @click="selectAllItems()"
                            />
                            <span
                                v-if="selectAll"
                                class="ms-2 cursor-pointer mg-t-2 text-danger tx-hover"
                                title="Select/Unselect"
                                >ຍົກເລີກທັງໝົດ</span
                            >
                            <span
                                v-else
                                class="ms-2 cursor-pointer mg-t-2 text-primary tx-hover"
                                title="Select/Unselect all"
                                >ເລືອກທັງໝົດ</span
                            >
                        </label>
                        <div v-else>
                            <div
                                v-if="addMode == 'menu'"
                                class="mg-t-2 text-danger"
                            >
                                ບໍ່ມີເມນູຫຼັກເຫຼືອຢູ່.
                            </div>
                            <div v-else class="mg-t-2 text-danger">
                                ບໍ່ມີເມນູຍ່ອຍເຫຼືອຢູ່.
                            </div>
                        </div>
                        <ul
                            class="ps-0"
                            data-simplebar
                            style="min-height: 100px; max-height: 300px"
                        >
                            <li
                                v-for="(item, index) in itemList"
                                :key="index"
                                class="text-capitalize"
                                style="list-style: none"
                            >
                                <label
                                    class="list-group-item pt-1"
                                    style="font-weight: 400"
                                >
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        :value="item.value"
                                        v-model="itemSelected"
                                    />
                                    <span
                                        class="ms-2 cursor-pointer tx-14 tx-hover"
                                        >{{ item.name }}</span
                                    >
                                </label>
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
                                ຍົກເລີກ
                            </button>
                            <button
                                v-if="addMode == 'menu'"
                                type="button"
                                class="btn btn-info"
                                :class="menuListDis"
                                @click="addMenu()"
                            >
                                ເພີ່ມເມນູຫຼັກ
                            </button>
                            <button
                                v-else
                                type="button"
                                class="btn btn-info"
                                :class="menuListDis"
                                @click="addSubmenu()"
                            >
                                ເພີ່ມເມນູຍ່ອຍ
                            </button>
                            <!-- <button type="button" class="btn btn-success" id="edit-btn">Update</button> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Status and Role Modal -->
        <div
            class="modal fade zoomIn"
            id="modal-edit-status-role"
            data-bs-keyboard="false"
            tabindex="-1"
            aria-modal="true"
            role="dialog"
        >
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title">ປ່ຽນສະຖານະ ແລະ ບົດບາດ</h5>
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
                                    <label
                                        class="form-label"
                                        for="password-input"
                                        >ສະຖານະ</label
                                    >
                                    <div
                                        class="position-relative auth-pass-inputgroup"
                                    >
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="false"
                                            :options="['active', 'inactive']"
                                            v-model="statusRoleForm.status"
                                        />
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label
                                        class="form-label"
                                        for="password-input"
                                        >ບົດບາດ</label
                                    >
                                    <div
                                        class="position-relative auth-pass-inputgroup"
                                    >
                                        <multiselect
                                            :searchable="false"
                                            :searchStart="false"
                                            :options="['user', 'admin']"
                                            v-model="statusRoleForm.role"
                                        />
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
                                type="button"
                                class="btn btn-primary"
                                :class="statusRoleFormValidate"
                                @click="updateStatusRole"
                            >
                                ບັນທຶກຂໍ້ມູນ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reset Password Modal -->
        <div
            class="modal fade"
            id="modal-reset-password"
            data-bs-backdrop="static"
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
                            src="https://cdn.lordicon.com/lbjtvqiv.json"
                            trigger="loop"
                            colors="primary:#405189,secondary:#f06548"
                            style="width: 90px; height: 90px"
                        ></lord-icon>
                        <div class="text-center">
                            <h4 class="fs-semibold">
                                ທ່ານຕ້ອງການຣີເຊັດລະຫັດຜ່ານຂອງຜູ້ໃຊ້ນີ້ແທ້ບໍ່?
                            </h4>
                            <p class="text-muted fs-14 mb-4 pt-1">
                                ລະຫັດຜ່ານໃໝ່ແມ່ນ:
                                <span class="fw-semibold text-danger">{{
                                    resetPassword.password
                                }}</span>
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
                                    @click="confirmResetPassword"
                                >
                                    ແມ່ນແລ້ວ, ຣີເຊັດ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirm Modal -->
        <div
            class="modal fade zoomIn"
            id="modal-delete"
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
                                ທ່ານຕ້ອງການລົບບັນຊີຜູ້ໃຊ້ນີ້ແທ້ບໍ່?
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
                                    @click="confirmDelete"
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
import axios, { all } from "axios";
import { useStore } from "../stores/store.js";
import { useAuthStore } from "../stores/auth.js";
import { debounce, slice } from "lodash";
import { useToastr } from "../toastr.js";
const toastr = useToastr();

export default {
    name: "XpplAppAuthorise",
    setup() {
        return {
            store: useStore(),
            authStore: useAuthStore(),
        };
    },

    data() {
        return {
            userData: [],
            lkpMenu: [],
            lkpSub: [],
            authMenuData: [],
            authSubData: [],
            authMenuFilter: [],
            authSubFilter: [],
            lkpSubFilter: [],

            selectAll: false,
            itemList: [],
            itemSelected: [],

            userId: "",
            username: "",
            menu: "",
            addMode: "",
            search: "",
            authFor: "",
            display: "users",
            loading: false,

            selectAllAcc: false,
            selectAllNew: false,
            selectAllEdit: false,
            selectAllDel: false,

            resetPassword: {
                id: "",
                password: "",
                email: "",
            },

            statusRoleForm: {
                id: "",
                status: null,
                role: null,
            },

            authRole: "",
            authReset: "",
            authEdit: "",
            authDelete: "",
            authSubmenuDelete: "",
        };
    },

    mounted() {},

    beforeUnmount() {
        this.debouncedSearch.cancel();
    },

    computed: {
        menuListDis() {
            if (this.itemSelected.length == 0) {
                return "disabled";
            } else {
                return "";
            }
        },

        authAccSub() {
            return this.authSubFilter.filter((e) => e.acc).length;
        },
        authNewSub() {
            return this.authSubFilter.filter((e) => e.new).length;
        },
        authEditSub() {
            return this.authSubFilter.filter((e) => e.edit).length;
        },
        authDelSub() {
            return this.authSubFilter.filter((e) => e.del).length;
        },

        statusRoleFormValidate() {
            return this.statusRoleForm.status && this.statusRoleForm.role
                ? ""
                : "disabled";
        },
    },

    watch: {
        search: {
            handler(newValue) {
                this.debouncedSearch(newValue);
            },
            immediate: false,
        },

        authAccSub: {
            handler(newValue) {
                if (newValue == this.authSubFilter.length) {
                    this.selectAllAcc = true;
                } else {
                    this.selectAllAcc = false;
                }
            },
        },
        authNewSub: {
            handler(newValue) {
                if (newValue == this.authSubFilter.length) {
                    this.selectAllNew = true;
                } else {
                    this.selectAllNew = false;
                }
            },
        },
        authEditSub: {
            handler(newValue) {
                if (newValue == this.authSubFilter.length) {
                    this.selectAllEdit = true;
                } else {
                    this.selectAllEdit = false;
                }
            },
        },
        authDelSub: {
            handler(newValue) {
                if (newValue == this.authSubFilter.length) {
                    this.selectAllDel = true;
                } else {
                    this.selectAllDel = false;
                }
            },
        },
    },

    methods: {
        async onLoad() {
            this.loading = true;

            await this.fetchUserRole();
            await this.fetchAuthoriseReset();
            await this.fetchAuthoriseEdit();
            await this.fetchAuthoriseDelete();
            await this.fetchSubmenuDelete();

            await this.getUsers();
            const menus = await axios.get("api/auth/code-menu", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.lkpMenu = menus.data;

            const subs = await axios.get("api/auth/code-submenu", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.lkpSub = subs.data;

            await this.getAuthMenu();
            await this.getAuthSub();

            this.loading = false;
        },

        async getUsers(page) {
            try {
                const users = await axios.get(
                    `api/auth/users?page=${page}&search=${this.search}`,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                this.userData = users.data;
            } catch (error) {
                console.log(error);
                if (error.response.status == 401) {
                    this.authStore.removeToken();
                    this.authStore.removeUser();
                    localStorage.removeItem("token");
                    localStorage.removeItem("user");
                    this.$router.push("/login");
                }
            }
        },

        async getAuthMenu() {
            const autMenu = await axios.get("api/auth/auth-menu", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.authMenuData = autMenu.data;
        },

        async getAuthSub() {
            const autSub = await axios.get("api/auth/auth-submenu", {
                headers: { Authorization: "Bearer " + this.authStore.getToken },
            });
            this.authSubData = autSub.data;
        },

        selectAllItems() {
            this.itemSelected = [];
            if (!this.selectAll) {
                for (let i in this.itemList) {
                    this.itemSelected.push(this.itemList[i].value);
                }
            }
        },

        async onSelectAll(item) {
            const toggleState =
                !this[
                    `selectAll${item.charAt(0).toUpperCase() + item.slice(1)}`
                ];
            this.authSubFilter.forEach((e) => {
                e[item] = toggleState;
            });

            try {
                const response = await axios.post(
                    "/api/auth/update_auth_submenu",
                    { user_id: this.userId, sublist: this.authSubFilter },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.getAuthSub();
                let items = this.authSubData.filter(
                    (i) => i.user_id == this.userId && i.menu == this.menu
                );
                this.authSubFilter = [];
                items.forEach((e) => {
                    this.authSubFilter.push({
                        id: e.id,
                        menu: e.menu,
                        sub: e.sub,
                        name: e.name,
                        acc: !!parseInt(e.acc),
                        new: !!parseInt(e.new),
                        edit: !!parseInt(e.edit),
                        del: !!parseInt(e.del),
                    });
                });
            } catch (error) {
                console.log(error);
            }
        },

        async userSelected(user, id) {
            this.display = "auth";
            this.username = user;
            this.authMenuFilter = [];
            this.authSubFilter = [];
            this.userId = id;
            this.menu = "";

            const items = this.authMenuData.filter((e) => e.user_id == id);
            items.forEach((e) => {
                this.authMenuFilter.push({
                    menu: e.menu,
                    name: e.name,
                    acc: !!parseInt(e.acc),
                });
            });

            let name = this.userData.data.find((e) => e.id == id);
            this.authFor = name.name + " " + name.surname;
        },

        async menuSelected(index, menu) {
            const elements = document.querySelectorAll(".filter-list, .active");
            elements.forEach((e) => {
                e.classList.remove("active");
            });
            document.getElementById(index).classList.add("active");

            this.menu = menu;
            this.authSubFilter = [];

            let item = this.authSubData.filter(
                (i) => i.user_id == this.userId && i.menu == menu
            );

            item.forEach((e) => {
                this.authSubFilter.push({
                    id: e.id,
                    menu: e.menu,
                    sub: e.sub,
                    name: e.name,
                    acc: !!parseInt(e.acc),
                    new: !!parseInt(e.new),
                    edit: !!parseInt(e.edit),
                    del: !!parseInt(e.del),
                });
            });

            //get the submenu to compare
            this.lkpSubFilter = [];
            let lkpSub = this.lkpSub.filter((i) => i.menu == menu);
            lkpSub.forEach((e) => {
                this.lkpSubFilter.push({
                    value: e.sub,
                    name: e.name,
                });
            });
        },

        menuListOpen() {
            this.addMode = "menu";
            this.selectAll = false;
            this.itemSelected = [];
            this.itemList = [];

            //get menu list to compare
            let tmp = [];
            this.authMenuFilter.forEach((e) => {
                tmp.push({
                    value: e.menu,
                    name: e.name,
                });
            });

            function filterUniqueObjects(objectArray, compareArray) {
                const uniqueValues = new Set(
                    compareArray.map((obj) => JSON.stringify(obj))
                );
                return objectArray.filter(
                    (object) => !uniqueValues.has(JSON.stringify(object))
                );
            }

            // if (this.userRole == "1") {
            const filteredObjects = filterUniqueObjects(this.lkpMenu, tmp);
            filteredObjects.forEach((e) => {
                this.itemList.push({
                    value: e.value,
                    name: e.name,
                });
            });
            // } else {
            //     const item = this.lkpMenu.filter((e) => e.value !== "M03");
            //     const filteredObjects = filterUniqueObjects(item, tmp);
            //     filteredObjects.forEach((e) => {
            //         this.itemList.push({
            //             value: e.value,
            //             name: e.name,
            //         });
            //     });
            // }

            $("#modal-item-list").modal("show");
        },

        addMenu() {
            $("#modal-item-list").modal("hide");
            this.itemSelected.forEach((e) => {
                let n = this.lkpMenu.find((i) => i.value == e); //get menu name from lookup code
                this.authMenuFilter.push({
                    menu: e,
                    name: n.name,
                    acc: true,
                });
            });

            // save into sql database
            axios
                .post(
                    "api/auth/add-auth-menu",
                    {
                        user_id: this.userId,
                        menuList: this.itemSelected,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                )
                .then((response) => {
                    this.getAuthMenu();
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        updateMenu(menu) {
            let item = this.authMenuFilter.find((i) => i.menu == menu);
            axios
                .post(
                    "api/auth/upd-auth-menu",
                    {
                        user_id: this.userId,
                        menu: item.menu,
                        acc: item.acc,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                )
                .then((response) => {
                    this.getAuthMenu();
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        subListOpen() {
            this.addMode = "sub";
            this.selectAll = false;
            this.itemSelected = [];
            this.itemList = [];

            let tmp = [];
            this.authSubFilter.forEach((e) => {
                tmp.push({
                    value: e.sub,
                    name: e.name,
                });
            });

            function filterUniqueObjects(objectArray, compareArray) {
                const uniqueValues = new Set(
                    compareArray.map((obj) => JSON.stringify(obj))
                );
                return objectArray.filter(
                    (object) => !uniqueValues.has(JSON.stringify(object))
                );
            }

            if (this.userRole == "1") {
                const filteredObjects = filterUniqueObjects(
                    this.lkpSubFilter,
                    tmp
                );
                filteredObjects.forEach((e) => {
                    this.itemList.push({
                        value: e.value,
                        name: e.name,
                    });
                });
            } else {
                const item = this.lkpSubFilter.filter(
                    (e) =>
                        ![
                            "M02S02",
                            "M02S03",
                            "M02S04",
                            "M02S05",
                            "M03S01",
                        ].includes(e.value)
                );

                const filteredObjects = filterUniqueObjects(item, tmp);
                filteredObjects.forEach((e) => {
                    this.itemList.push({
                        value: e.value,
                        name: e.name,
                    });
                });
            }

            // const filteredObjects = filterUniqueObjects(this.lkpSubFilter, tmp);
            // filteredObjects.forEach((e) => {
            //     this.itemList.push({
            //         value: e.value,
            //         name: e.name,
            //     });
            // });

            $("#modal-item-list").modal("show");
        },

        async addSubmenu() {
            $("#modal-item-list").modal("hide");
            this.itemSelected.forEach((e) => {
                let n = this.lkpSub.find((i) => i.sub == e); //get menu name from lookup code
                this.authSubFilter.push({
                    menu: n.menu,
                    sub: e,
                    name: n.name,
                    acc: true,
                    new: false,
                    edit: false,
                    del: false,
                });
            });

            // save into sql database
            const response = await axios.post(
                "api/auth/add-auth-submenu",
                {
                    user_id: this.userId,
                    subList: this.authSubFilter,
                },
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );

            await this.getAuthSub();
            let item = this.authSubData.filter(
                (i) => i.user_id == this.userId && i.menu == this.menu
            );
            this.authSubFilter = [];
            item.forEach((e) => {
                this.authSubFilter.push({
                    id: e.id,
                    menu: e.menu,
                    sub: e.sub,
                    name: e.name,
                    acc: !!parseInt(e.acc),
                    new: !!parseInt(e.new),
                    edit: !!parseInt(e.edit),
                    del: !!parseInt(e.del),
                });
            });
        },

        async updateSub(sub) {
            let item = this.authSubFilter.find((i) => i.sub == sub);

            const response = await axios.post(
                "/api/auth/upd-auth-submenu",
                {
                    user_id: this.userId,
                    menu: item.menu,
                    sub: item.sub,
                    acc: item.acc,
                    new: item.new,
                    edit: item.edit,
                    del: item.del,
                },
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );

            await this.getAuthSub();
            let item2 = this.authSubData.filter(
                (i) => i.user_id == this.userId && i.menu == this.menu
            );
            this.authSubFilter = [];
            item2.forEach((e) => {
                this.authSubFilter.push({
                    id: e.id,
                    menu: e.menu,
                    sub: e.sub,
                    name: e.name,
                    acc: !!parseInt(e.acc),
                    new: !!parseInt(e.new),
                    edit: !!parseInt(e.edit),
                    del: !!parseInt(e.del),
                });
            });
        },

        onResetPassword(id) {
            const length = 8;
            const characters =
                "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@#$";

            // const characters =
            //     "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()_+=-`~[]\{}|;':\",./<>?";

            let random_password = "";
            for (let i = 0; i < length; i++) {
                const randomIndex = Math.floor(
                    Math.random() * characters.length
                );
                random_password += characters.charAt(randomIndex);
            }

            this.resetPassword.id = id;
            this.resetPassword.password = random_password.trim();
            this.resetPassword.email = this.userData.data.find(
                (e) => e.id == id
            ).email;

            $("#modal-reset-password").modal("show");
        },

        async confirmResetPassword() {
            try {
                const response = axios.post(
                    "/api/auth/reset_password",
                    {
                        user_id: this.resetPassword.id,
                        password: this.resetPassword.password,
                    },
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );

                await this.getUsers();

                $("#modal-reset-password").modal("hide");
                toastr.success("ຣີເຊັດລະຫັດຜ່ານສຳເລັດແລ້ວ");

                // Construct the mailto link for sending an email
                // const recipientEmails = [
                //     "chamlong.ae@phonesackgroup.com",
                //     "thipphavanh.p@phonesackgroup.com",
                //     "vilaisak.s@phonesackgroup.com",
                //     "thaiyang.l@phonesackgroup.com",
                // ];

                const recipientEmails = [this.resetPassword.email];

                const subject = "Password Reset";
                const body =
                    "Dear User,\n\nYour password has been reset to:  " +
                    this.resetPassword.password +
                    `\n\nPlease log in to https://xtppl.phonesackgroup.com/` +
                    "\n\nBest regards,\nPSG Dev Team";

                const mailtoLink = `mailto:${recipientEmails.join(
                    "; "
                )}?subject=${encodeURIComponent(
                    subject
                )}&body=${encodeURIComponent(body)}`;

                // Open the default email client with the pre-filled information
                window.location.href = mailtoLink;
            } catch (error) {
                console.log(error);
            }
        },

        async editStatusRole(id) {
            const item = this.userData.data.find((i) => i.id == id);
            this.statusRoleForm.id = item.id;
            this.statusRoleForm.status = item.status;
            this.statusRoleForm.role = item.role;

            $("#modal-edit-status-role").modal("show");
        },

        async updateStatusRole() {
            const confirm = window.confirm("ທ່ານຕ້ອງການແກ້ໄຂຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/auth/upddate_status_role",
                        this.statusRoleForm,
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );
                    await this.getUsers();
                    $("#modal-edit-status-role").modal("hide");
                    toastr.success("ແກ້ໄຂສະຖານະ ແລະ ບົດບາດສຳເລັດແລ້ວ");
                } catch (error) {
                    console.log(error);
                }
            }
        },

        deleteteUser(id) {
            this.statusRoleForm.id = id;
            $("#modal-delete").modal("show");
        },

        async confirmDelete() {
            try {
                const response = await axios.post(
                    "/api/auth/delete_user",
                    this.statusRoleForm,
                    {
                        headers: {
                            Authorization: "Bearer " + this.authStore.getToken,
                        },
                    }
                );
                await this.getUsers();
                $("#modal-delete").modal("hide");
                toastr.success("ລົບລາຍຊືີຜູ້ໃຊ້ສຳເລັດແລ້ວ");
            } catch (error) {
                console.log(error);
            }
        },

        async deleteteSubmenu(id, inx) {
            const confirm = window.confirm("ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ບໍ່?");
            if (confirm) {
                try {
                    const response = await axios.post(
                        "/api/auth/delete_submenu",
                        {
                            id: id,
                        },
                        {
                            headers: {
                                Authorization:
                                    "Bearer " + this.authStore.getToken,
                            },
                        }
                    );

                    await this.getAuthSub();
                    this.authSubFilter.splice(inx, 1);

                    toastr.success("ລົບຂໍ້ມູນສຳເລັດແລ້ວ.");
                } catch (error) {
                    toastr.error("Error! Deleting data", error);
                }
            }
        },

        searchDebounce() {
            this.debouncedSearch = debounce((value) => {
                this.search = value;
                this.getUsers(1);
            }, 500);
        },

        avatarText(n, s) {
            if (s) {
                return n.substring(0, 1) + s.substring(0, 1);
            } else {
                return n.substring(0, 2);
            }
        },

        async fetchAuthoriseReset() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M02S02`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            const data = response.data[0];
            if (data) {
                this.authReset = data.acc;
            }
        },

        async fetchAuthoriseEdit() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M02S03`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            const data = response.data[0];
            if (data) {
                this.authEdit = data.acc;
            }
        },

        async fetchAuthoriseDelete() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M02S04`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            const data = response.data[0];
            if (data) {
                this.authDelete = data.acc;
            }
        },

        async fetchSubmenuDelete() {
            const response = await axios.get(
                `api/auth/auth-action?submenu=M02S05`,
                {
                    headers: {
                        Authorization: "Bearer " + this.authStore.getToken,
                    },
                }
            );
            const data = response.data[0];
            if (data) {
                this.authSubmenuDelete = data.acc;
            }
        },

        async fetchUserRole() {
            const response = await axios.get("/api/auth/auth-access", {
                headers: {
                    Authorization: "Bearer " + this.authStore.getToken,
                },
            });
            const data = response.data[0];
            this.userRole = data.role;
        },
    },

    async created() {
        this.onLoad();
        this.searchDebounce();
    },
};
</script>
