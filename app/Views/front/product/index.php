<?php

use App\Models\ProductParameterModel;

?>

<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="<?= $title ?>". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <h1 class="entity_title"><?= $product->title ?></h1>

    <div class="product_container">
        <div class="product_image_info">
            <div class="product_image_container">
                <div class="product_image_preview">
                    <img src="<?= $product->fileUrl ?>" alt="<?= $product->title ?>">
                </div>
                <div class="product_image_swiper_container">
                    <div class="image_swiper" style="left: 0">
                        <img src="<?= $product->fileUrl ?>" alt="<?= $product->title ?>">

                        <?php foreach ($product->file_secondary as $img) : ?>

                            <img src="<?= $img->fileUrl ?>" alt="<?= $product->title ?>">

                        <?php endforeach ?>
                    </div>
                </div>
            </div>
            <div class="product_info_container">
                <p class="price"><?= $product->price ?> руб.</p>
                <div class="buy">
                    <span>Купить:</span>
                    <div class="buy_messenger_container">
                        <div>
                            <a href="https://wa.me/9177150513"><img src="/img/w_app.png"></a>
                        </div>
                        <div>
                            <a href="https://telegram.me/merik_013"><img src="/img/telegram.png"></a>
                        </div>
                    </div>
                </div>
                <p class="stock">В наличии: <?= $product->stock ?></p>

                <?php if (!empty($product->weight)) : ?>

                    <p class="product_parameter">
                        Вес: <?= $product->weight . ' ' . ProductParameterModel::measureWeightList()[$product->weight_measure] ?>
                    </p>

                    <?php endif ?>

                    <?php if (!empty($product->volume)) : ?>

                    <p class="product_parameter">
                        Объем: <?= $product->volume . ' ' . ProductParameterModel::measureVolumeList()[$product->volume_measure] ?>
                    </p>

                <?php endif ?>
            </div>
        </div>
        <div class="product_description">
            <h2>О товаре</h2>
            <?= $product->description ?>
        </div>
    </div>

    <div class="modal product_image_full">
        <div class="modal_box">
            <span class="modal_image_close">
                <img src="/img/close_slide_modal_black.png">
            </span>
            <img class="image_full" src="">
        </div>
    </div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <?= script_tag('/js/front/product/main.js'); ?>

<?= $this->endSection() ?>