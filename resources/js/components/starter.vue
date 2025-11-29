<template>
    <div class="row">
        <div class="col-12">
            <div
                class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent"
            >
                <h4 class="mb-sm-0" id="starter">{{ title }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li if class="breadcrumb-item">
                            <a
                                class="link-secondary text-body"
                                href="javascript: void(0);"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                >{{ menu }}</a
                            >

                            <ul
                                v-if="items.length > 0"
                                class="dropdown-menu dropdown-menu-start"
                            >
                                <li v-for="(item, index) in items" :key="index">
                                    <router-link
                                        :to="item.to"
                                        class="dropdown-item"
                                        :class="
                                            item.auth == '1' ? '' : 'disabled'
                                        "
                                    >
                                        {{ $t(item.label) }}
                                    </router-link>
                                </li>
                            </ul>
                        </li>

                        <li class="breadcrumb-item active">
                            {{ submenu }}
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
import { RouterLink } from "vue-router";

interface ItemProps {
    label: string;
    to: string;
    auth: string;
}

export default {
    name: "Starter",
    props: {
        title: {
            type: String,
            required: false,
            default: "",
        },

        menu: {
            type: String,
            required: false,
            default: "",
        },

        submenu: {
            type: String,
            required: false,
            default: "",
        },

        items: {
            type: Array<ItemProps>,
            required: false,
            default: [],
        },
    },
    components: {
        RouterLink,
    },
};
</script>
