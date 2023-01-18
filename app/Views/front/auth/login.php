<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="Авторизация на сайте. Экогост". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="login_container">
        <?= $this->include('templates/error_single') ?>
        <h2>Авторизация</h2>
        <form id="form_login" action="/login" method="post">
            <fieldset>
                <input type="text" id="email_field" name="email" class="login_field" placeholder="email" tabindex="1">
                <input type="password" id="password_field" name="password" class="login_field" placeholder="пароль" tabindex="2">
            </fieldset>
            <div class="notice_el not_active_notice">Введите email и пароль</div>
            <input type="button" class="button_login" value="Войти">
        </form>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <script src="/js/hidInTok.js"></script>
    <script src="/js/front/login.js"></script>

<?= $this->endSection() ?>