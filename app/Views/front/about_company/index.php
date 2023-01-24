<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="<?= $title ?>". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <h1 class="entity_title"><?= $title ?></h1>
    <div class="about_company_container">
        <div class="company_logo_container">
            <img src="/img/logo.jpg">
        </div>
        <div class="company_description">
            <p>Наша компания специализируется на заготовке и реализации натуральной продукции. Собственные заготовительные базы.</p>
            <p>Мы производим только 100% натуральные продукты и постоянно расширяем ассортимент уникальными новинками собственного авторского производства.</p>
        </div>
        <ul>
            <li><b>Сбор в экологически чистых местах</b></li>
            <li><b>Полностью натуральные продукты</b></li>
            <li><b>Сотрудничаем только с проверенными поставщиками со всего мира</b></li>
        </ul>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>



<?= $this->endSection() ?>