<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="<?= $title ?>". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <h1 class="entity_title"><?= $title ?></h1>
    <div class="contact_list_container">
        <p>
            <span>WhatsАpp: +7 917 715 05 13</span>
            <a href="https://wa.me/9177150513"><img src="/img/w_app.png"></a>
        </p>
        <p>
            <span>Telegram: +7 917 715 05 13</span>
            <a href="https://telegram.me/<?= getenv('telegram.contact') ?>"><img src="/img/telegram.png"></a>
        </p>
        <p>
            <span>Viber: +7 917 715 05 13</span>
            <a href="viber://chat?number=%2B9177150513"><img src="/img/viber.png"></a>
        </p>
        <p>
            <span>Телефон: +7 917 715 05 13</span>
            <img src="/img/telephone.png">
        </p>
        <p>
            <span>Email:</span>
            <a class="c_email_link" href="mailto:<?= getenv('email.contact') ?>"><?= getenv('email.contact') ?></a>
        </p>
        <p class="contact_schedule">График работы: с 10:00 до 22:00. Без выходных.</p>
        <p><b>Прием заказов круглосуточно.</b></p>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>



<?= $this->endSection() ?>