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

    <h1 class="entity_title"><?= $category->title ?></h1>
    <div class="entity_description">
        <?= $category->description ?>
    </div>
    <div class="product_list_container">

        <?php if (empty($productListData)) : ?>

            <div class="empty_product_list">
                В данной категории товары временно отсутствуют.
            </div>

        <?php endif ?>

        <?php foreach ($productListData as $item) : ?>

            <div class="product_preview_item">
                <div class="product_img_container">
                    <img src="<?= $item->url ?>" alt="<?= $item->title ?>">
                </div>
                <p class="category_title"><b><?= $category->title ?></b></p>
                <p class="product_title"><b><?= $item->title ?></b></p>
                <div class="product_parameter_container">

                    <?php if (!empty($item->weight)) : ?>

                        <p class="product_parameter">
                            <b>
                                Вес: <?= $item->weight . ' ' . ProductParameterModel::measureWeightList()[$item->weight_measure] ?>
                            </b>
                        </p>

                    <?php endif ?>

                    <?php if (!empty($item->volume)) : ?>

                        <p class="product_parameter">
                            <b>
                                Объем: <?= $item->volume . ' ' . ProductParameterModel::measureVolumeList()[$item->volume_measure] ?>
                            </b>
                        </p>

                    <?php endif ?>

                </div>
                <p class="product_price"><b>Цена: <?= $item->price ?></b></p>
                <p class="product_stock"><b>Количество на складе: <?= $item->stock ?></b></p>
                <div class="item_preview_but_container">
                    <!-- <a href="/product/<?= $item->product_id ?>">
                        <span class="more_info_but">Подробнее</span>
                    </a> -->
                    <div class="buy_container">
                        <div class="buy_messenger_container not_active">
                            <div>
								<a href="https://wa.me/4957777777"><img src="/img/w_app.png"></a>
							</div>
                            <div>
								<a href="https://telegram.me/sevicNostra"><img src="/img/telegram.png"></a>
							</div>
                        </div>
                    <!-- <a href="https://wa.me/4957777777"> -->
                        <span class="buy_but">Купить</span>
                    <!-- </a> -->
                    </div>
                </div>
            </div>

        <?php endforeach ?>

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

    <?= script_tag('/js/front/category/main.js'); ?>

<?= $this->endSection() ?>