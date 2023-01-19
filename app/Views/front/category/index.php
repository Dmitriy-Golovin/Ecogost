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
                <div class="item_preview_but_container">
                    <!-- <a href="/product/<?= $item->product_id ?>">
                        <span class="more_info_but">Подробнее</span>
                    </a> -->
                    <a href="https://wa.me/4957777777">
                        <span class="buy_but">Купить</span>
                    </a>
                </div>
            </div>

        <?php endforeach ?>

    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    

<?= $this->endSection() ?>