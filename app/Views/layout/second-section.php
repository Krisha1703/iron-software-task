<!-- SECTION 2 -->
<section class="section2 py-lg-5 py-2" aria-labelledby="section2-heading">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row align-items-center gap-4">

            <!-- Illustration -->
            <div class="col-lg-4 text-center">
                <img
                    src="/assets/images/html-to-pdf.svg"
                    alt="Illustration showing HTML to PDF conversion"
                    class="img-fluid"
                    loading="lazy"
                    decoding="async"
                    width="400"
                    height="400"
                >
            </div>

            <!-- Text content -->
            <div class="col-lg-7">
                <header>
                    <h2 id="section2-heading" class="mb-3 title">
                        <?= $section2['heading1']; ?>
                        <span class="heading2 title-alt">
                            <?= $section2['heading2']; ?>
                        </span>
                    </h2>
                </header>

                <div class="section-content">
                    <p class="cta-text">
                        <?= $section2['text1']; ?>
                    </p>

                    <p class="cta-text">
                        <?= $section2['text2']; ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
