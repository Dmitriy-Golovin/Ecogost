<?php

use App\Models\FileModel;

?>

<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="<?= $title ?>". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="image_slider_main_page">
        <div class="slider_container">

            <?php foreach ($sliderImageList as $index => $image) : ?>

                <div class="image_slider_container">
                    <img class="slider_image" src="<?= FileModel::preparePathToOpenFile($image->url, $image->fileType) ?>">
                    <div class="slider_image_title"><?= $image->title ?></div>
                </div>

            <?php endforeach ?>

        </div>
    </div>
    <div class="category_list_container">

        <?php foreach ($categoryListData as $item) : ?>

            <div class="category_preview_item">
                <a href="/category/<?= $item->category_id ?>">
                    <div class="category_img_container">
                        <img src="<?= $item->url ?>" alt="<?= $item->title ?>">
                    </div>
                    <p class="category_title"><b><?= $item->title ?></b></p>
                </a>
            </div>

        <?php endforeach ?>

    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <script src="/js/hidInTok.js"></script>
    <script src="/js/image_slider/ImageSlider.js"></script>
    <script src="/js/front/home/main.js"></script>

<?= $this->endSection() ?>