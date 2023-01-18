<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

    <div class="main_home_box">
        <div class="home_box">
            <div class="list_item">
                <div class="list_item_title">Пользователи</div>
                <div class="data_container">
                    <div>всего: <?= $userCount ?></div>
                </div>
            </div>
            <div class="list_item">
                <div class="list_item_title">Категории</div>
                <div class="data_container">
                    <div>всего: <?= $categoryCount ?></div>
                </div>
            </div>
            <div class="list_item">
                <div class="list_item_title">Товары</div>
                <div class="data_container">
                    <div>всего: <?= $productCount ?></div>
                </div>
            </div>
        </div>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>



<?= $this->endSection() ?>