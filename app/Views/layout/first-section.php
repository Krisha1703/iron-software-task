<!-- SECTION 1 -->
<section class="section-default position-relative py-lg-5" aria-labelledby="section1-heading">
    <div class="container my-5">

        <!-- Section heading -->
        <header class="text-center">
            <div class="position-relative d-inline-block mb-4">

                <h2 id="section1-heading" class="title mb-0 pe-5">
                    <?= $section1['heading']; ?>
                </hh2>

                <!-- Decorative badge -->
                <img
                    src="/assets/images/comming-soon-badge.svg"
                    alt="Coming soon badge"
                    class="heading-icon position-absolute top-50 translate-middle-y"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        </header>

        <!-- Tags list -->
        <div
            class="d-flex justify-content-between align-items-center flex-wrap mb-4 tag-wrapper"
            role="list"
            aria-label="Feature tags"
        >
            <?php foreach ($section1['tags'] as $tag): ?>
                <span class="tag-item cta-text" role="listitem">
                    <span class="hashtag" aria-hidden="true">#</span>
                    <span class="tag-text"><?= $tag; ?></span>
                </span>
            <?php endforeach; ?>
        </div>

        <!-- Section content -->
        <div class="section-content">
            <p class="cta-text">
                <?= $section1['text1']; ?>
            </p>

            <p class="cta-text">
                <?= $section1['text2']; ?>
            </p>
        </div>

    </div>
</section>
