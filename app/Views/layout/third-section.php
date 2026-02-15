<!-- SECTION 3 -->
<section class="section3-section pt-5" aria-labelledby="section3-heading">
    <div class="container col-lg-12 mx-auto">

        <!-- Section heading and intro -->
        <header class="mb-5">
            <h2 id="section3-heading" class="title mb-3">
                <?= $section3['heading1']; ?>
                <span class="heading2 title-alt">
                    <?= $section3['heading2']; ?>
                </span>
            </h2>

            <p class="cta-text mb-2">
                <?= $section3['text']; ?>
            </p>
        </header>

        <!-- Cards -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4"
            role="list"
            aria-label="Features"
        >
            <?php foreach ($section3['cards'] as $index => $card): ?>
                <div
                    class="text-center"
                    role="listitem"
                    data-aos="zoom-in"
                    data-aos-delay="<?= $index * 150; ?>"
                >
                    <img
                        src="<?= $card['image']; ?>"
                        alt="<?= $card['alt']; ?>"
                        class="img-fluid section3-card"
                        loading="lazy"
                        decoding="async"
                        width="300"
                        height="300"
                    >
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Centered CTA block -->
        <div class="d-flex flex-column align-items-center text-center py-5">

            <!-- CTA heading -->
            <h3 class="cta-subheading mb-4">
                <?= $section3['cta']['heading1']; ?>
                <span class="title-alt">
                    <?= $section3['cta']['heading2']; ?>
                </span>
            </h3>

            <div class="footer col-10 col-lg-6 mx-auto">

                <!-- Email form -->
                <form
                    id="signupForm"
                    class="email-form d-flex align-items-center needs-validation"
                    novalidate
                >
                    <label for="emailInputSection3" class="visually-hidden">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="emailInputSection3"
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

                                <h4 id="successModalTitle" class="fw-bold mb-2" style="color:#E01A59;">
                                    Success!
                                </h4>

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

            </div>
        </div>

    </div>
</section>
