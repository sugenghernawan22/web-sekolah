<main id="main">

    <section class="breadcrumbs">
        <div class="container">

            <ol>
                <li><a href="<?= base_url('home'); ?>">Home</a></li>
                <li><a href="<?= base_url('gallery'); ?>">Gallery</a></li>
            </ol>
            <h2>Detail Gallery</h2>

        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Portfolio Details Section ======= -->
    <section id="portfolio-details" class="portfolio-details">
        <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-8">
                        <div class="portfolio-details-slider swiper-container">
                            <div class="swiper-wrapper align-items-center">

                                <div class="swiper-slide">
                                    <img class="img-fluid" style="max-width: 100%; max-height: 600px;" src="<?= base_url('assets/'); ?>img/gallery/<?= $data->img ?>" alt="">
                                </div>

                                <?php if (!empty($data->img1)) : ?>
                                    <div class="swiper-slide">
                                        <img class="img-fluid" style="max-width: 100%; max-height: 600px;" src="<?= base_url('assets/'); ?>img/gallery/<?= $data->img1 ?>" alt="">
                                    </div>
                                <?php endif ?>

                                <?php if (!empty($data->img2)) : ?>
                                    <div class="swiper-slide">
                                        <img class="img-fluid" style="max-width: 100%; max-height: 600px;" src="<?= base_url('assets/'); ?>img/gallery/<?= $data->img2 ?>" alt="">
                                    </div>
                                <?php endif ?>

                                <?php if (!empty($data->img3)) : ?>
                                    <div class="swiper-slide">
                                        <img class="img-fluid" style="max-width: 100%; max-height: 600px;" src="<?= base_url('assets/'); ?>img/gallery/<?= $data->img3 ?>" alt="">
                                    </div>
                                <?php endif ?>

                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="portfolio-info">
                            <h3>Informasi Gambar</h3>
                            <ul>
                                <li><strong>Kategori</strong>: <?= $data->nama_kat ?></li>
                                <li><strong>Post by</strong>: <?= ($data->nama_peng) ? $data->nama_peng : '-' ?></li>
                                <li><strong>Tanggal</strong>: <?= mediumdate_indo($data->tgl) ?></li>
                            </ul>
                        </div>
                        <div class="portfolio-description">
                            <h2><?= $data->nama ?></h2>
                            <p>
                                <?= $data->deskripsi ?>
                            </p>
                        </div>
                    </div>

                </div>.

        </div>
    </section><!-- End Portfolio Details Section -->

</main><!-- End #main -->