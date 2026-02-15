<!-- HERO SECTION -->
<section class="hero-section text-white" aria-labelledby="hero-heading">

    <div class="container py-lg-5 py-1">
        <div class="row">
            <div class="col-lg-6 offset-lg-1">

                <!-- Brand and hero text -->
                <div class="py-4">

                    <img
                        src="/assets/images/hero-brand-logo.svg"
                        class="img-fluid mb-4"
                        width="250"
                        alt="Brand logo"
                        loading="eager"
                        decoding="async"
                    >

                    <p class="subheading mt-3 mb-2">
                        <?= $hero['subheading']; ?>
                    </p>

                    <!-- Main hero heading -->
                    <h1 id="hero-heading" class="title mb-md-0 mb-2">
                        <?= $hero['title1']; ?>
                    </h1>

                    <h2 class="title title-alt">
                        <?= $hero['title2']; ?>
                    </h2>

                    <p class="subtitle mt-3">
                        <?= $hero['subtitle']; ?>
                    </p>

                </div>

            </div>
        </div>
    </div>

    <!-- Bottom gradient CTA section -->
    <div class="hero-bottom text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-1">

                    <h2 class="title mb-2">
                        <?= $hero['ctaHeading']; ?>
                    </h2>

                    <p class="subheading mb-4">
                        <?= $hero['ctaSubheading']; ?>
                    </p>

                    <!-- Email form -->
                    <form
                        id="signupForm"
                        class="email-form col-lg-8 d-flex align-items-center needs-validation"
                        novalidate
                    >
                        <label for="emailInput" class="visually-hidden">
                            Email address
                        </label>

                        <input
                            type="email"
                            id="emailInput"
                            name="email"
                            class="form-control border-0 shadow-none"
                            placeholder="Enter email address"
                            autocomplete="email"
                            required
                        >

                        <button
                            type="submit"
                            class="btn signup-btn d-flex align-items-center gap-1"
                            aria-label="Sign up now"
                        >
                            Sign up now
                            <i class="bi bi-caret-right-fill" aria-hidden="true"></i>
                        </button>
                    </form>

                    <!-- Success Modal -->
                    <div
                        class="modal fade"
                        id="successModal"
                        tabindex="-1"
                        aria-labelledby="successModalTitle"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4">

                                <div class="modal-body text-center p-4">

                                    <div class="mb-3">
                                        <div
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center"
                                            style="width:60px;height:60px;background:#E01A59;color:white;font-size:28px;"
                                            aria-hidden="true"
                                        >
                                            ✓
                                        </div>
                                    </div>

                                    <h3 id="successModalTitle" class="fw-bold mb-2" style="color:#E01A59;">
                                        Success!
                                    </h3>

                                    <p class="text-muted mb-4">
                                        You’ve been signed up successfully.
                                    </p>

                                    <button
                                        class="btn signup-btn"
                                        data-bs-dismiss="modal"
                                        aria-label="Continue"
                                    >
                                        Continue
                                    </button>

                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- CTA note -->
                    <div class="d-flex flex-wrap align-items-center gap-3 mt-3">

                        <span class="beta-pill">
                            <?= $hero['ctaNote']['pillText']; ?>
                        </span>

                        <p class="mb-0 cta-text">
                            <?= $hero['ctaNote']['textBefore']; ?>
                            <?php foreach ($hero['ctaNote']['boldItems'] as $index => $item): ?>
                                <strong><?= $item; ?></strong>
                                <?php if ($index < count($hero['ctaNote']['boldItems']) - 1): ?>
                                    |
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </div>

</section>
