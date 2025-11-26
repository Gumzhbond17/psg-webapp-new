<template>
    <div>
        <!-- <div class="page-content"> -->
        <!-- <div class="container-fluid"> -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card rounded-0 bg-secondary-subtle mx-n4 mt-n4 border-top">
                    <div class="px-4">
                        <div class="row">
                            <div class="col-xxl-7 align-self-center">
                                <div class="py-4">
                                    <h4 class="display-6 coming-soon-text">
                                        {{ $t("psg") }}
                                    </h4>
                                    <p class="text-success fs-15 mt-3">
                                        {{ $t("new-login") }}
                                        {{ $t("contact-administrator-access") }}
                                    </p>
                                    <div class="hstack flex-wrap gap-2">
                                        <a type="button"
                                            href="mailto:chamlong.ae@phonesackgroup.com;thipphavanh.p@phonesackgroup.com;vilaisak.s@phonesackgroup.com;thaiyang.l@phonesackgroup.com?subject=Authorization%20Request"
                                            class="btn btn-info btn-label rounded-pill"><i
                                                class="ri-mail-line label-icon align-middle rounded-pill fs-16 me-2"></i>
                                            {{ $t("email") }}</a>
                                        <a type="button" href="https://api.whatsapp.com/send?phone=8562028924594"
                                            target="_blank" rel="noreferrer"
                                            class="btn btn-success btn-label rounded-pill"><i
                                                class="ri-whatsapp-line label-icon align-middle rounded-pill fs-16 me-2"></i>
                                            {{ $t("whatsapp") }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 ms-auto">
                                <div class="mb-n5 pb-1 faq-img d-none d-xxl-block text-end mt-4">
                                    <img src="/public/assets/images/psgsm.png" width="150" alt="" class="img-fluid" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-evenly mb-4">
                    <div class="col-lg-4">
                        <div class="mt-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="flex-shrink-0 me-1">
                                    <i class="ri-information-line fs-24 align-middle text-success me-1"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-16 mb-0 fw-semibold">
                                        {{ $t("about-us") }}
                                    </h5>
                                </div>
                            </div>

                            <div class="accordion accordion-border-box" id="genques-accordion">
                                <div class="accordion-item material-shadow">
                                    <h2 class="accordion-header" id="genques-headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#genques-collapseTwo"
                                            aria-expanded="false" aria-controls="genques-collapseTwo">
                                            {{ $t('what-our-company') }}
                                        </button>
                                    </h2>
                                    <div id="genques-collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="genques-headingTwo" data-bs-parent="#genques-accordion">
                                        <div class="accordion-body" style="
                                                text-align: justify;
                                                text-indent: 1.5rem;
                                            ">
                                            {{ $t("company-do-content") }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mt-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="flex-shrink-0 me-1">
                                    <i class="mdi mdi-gold fs-24 align-middle text-success me-1"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-16 mb-0 fw-semibold">
                                        {{ $t("product") }}
                                    </h5>
                                </div>
                            </div>

                            <div class="accordion accordion-border-box" id="manageaccount-accordion">
                                <div class="accordion-item material-shadow">
                                    <h2 class="accordion-header" id="manageaccount-headingOne">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#manageaccount-collapseOne"
                                            aria-expanded="false" aria-controls="manageaccount-collapseOne">
                                            {{ $t('what-our-business') }}
                                        </button>
                                    </h2>
                                    <div id="manageaccount-collapseOne" class="accordion-collapse collapse"
                                        aria-labelledby="manageaccount-headingOne"
                                        data-bs-parent="#manageaccount-accordion">
                                        <div class="accordion-body">
                                            <li class="pb-2">
                                                {{ $t("psg-wood") }}
                                            </li>
                                            <li class="pb-2">
                                                {{ $t("psg-construction") }}
                                            </li>
                                            <li class="pb-2">
                                                {{ $t("kso") }}
                                            </li>
                                            <li class="pb-2">
                                                {{ $t("ntp1") }}
                                            </li>
                                            <li class="pb-2">
                                                {{ $t("xppl") }}
                                            </li>
                                            <li class="pb-2">
                                                {{ $t("agricultural") }}
                                            </li>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mt-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="flex-shrink-0 me-1">
                                    <i class="ri-customer-service-2-line fs-24 align-middle text-success me-1"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fs-16 mb-0 fw-semibold">
                                        {{ $t("contact-us") }}
                                    </h5>
                                </div>
                            </div>

                            <div class="accordion accordion-border-box" id="privacy-accordion">
                                <div class="accordion-item material-shadow">
                                    <h2 class="accordion-header" id="privacy-headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#privacy-collapseTwo"
                                            aria-expanded="false" aria-controls="privacy-collapseTwo">
                                            {{ $t('contact-team-list') }}
                                        </button>
                                    </h2>
                                    <div id="privacy-collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="privacy-headingTwo" data-bs-parent="#privacy-accordion">
                                        <div class="accordion-body">
                                            <div>
                                                <span class="badge bg-primary-subtle text-primary mb-2">{{ $t("thipphavanh-phailoth") }},
                                                    {{ $t("tel") }}: 020 2892 4594</span>
                                            </div>
                                            <div>
                                                <span class="badge bg-primary-subtle text-primary mb-2">{{ $t("vilaisak-sophabmixay") }},
                                                    {{ $t("tel") }}: 020 5959 8689</span>
                                            </div>
                                            <div>
                                                <span class="badge bg-primary-subtle text-primary mb-2">{{ $t("chamlong-kabbuakham") }},
                                                    {{ $t("tel") }}: 020 2222 4209</span>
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

        <!-- </div> -->
        <!-- </div> -->
    </div>
</template>

<script>
export default {
    name: "PSG-App-Home",

    data() {
        return {};
    },

    mounted() { },

    methods: {},
};
</script>
