<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="Авторизация на сайте. Экогост". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>
	
<div class="menu_nav_wrapper">
    <ul class="menu_nav_container">
        <li><a href="/">Главная</a></li>
        <li class="menu_separator">/</li>
        <li><a href="">Оплата и Доставка</a></li>
        <li class="menu_separator">/</li>
        <li><a href="">Контакты</a></li>
        <li class="menu_separator">/</li>
        <li><a href="">О компании</a></li>
    </ul>
    <div class="menu_burger_container">
        <div class="burger_icon"></div>
        <ul class="not_active not_height">
            <li><a href="/"><span>Главная</span></a></li>
            <li><a href=""><span>Оплата и Доставка</span></a></li>
            <li><a href=""><span>Контакты</span></a></li>
            <li><a href=""><span>О компании</span></a></li>
        <ul>
    </div>
</div>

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