<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="<?= $title ?>". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <h1 class="entity_title">Оплата и Доставка</h1>
    <div class="payment_delivery_container">
        <ul>
            <li>Отправка осуществляется  только после 100 % предоплаты за Товар.</li>
            <li>Отправка в этот же день, после оплаты Товара Покупателем.</li>
            <li>Доставка любой удобной Вам ТК, Почтой России или др. службой доставки.</li>
            <li>Доставка по всей России и стран СНГ.</li>
            <li>В среднем срок доставки составляет 3 - 7 дней в зависимости от Вашего региона.</li>
        </ul>
    </div>
    <h1 class="entity_title">Условия заказа</h1>
    <div class="payment_delivery_container">
        <p>Заказ можно оформить любым удобным вам способом:</p>
        <ul>
            <li>
                <span>WhatsАpp: +7 917 715 05 13</span>
                <a href="https://wa.me/9177150513"><img src="/img/w_app.png"></a>
            </li>
            <li>
                <span>Telegram: +7 917 715 05 13</span>
                <a href="https://telegram.me/<?= getenv('telegram.contact') ?>"><img src="/img/telegram.png"></a>
            </li>
            <li>
                <span>Viber: +7 917 715 05 13</span>
                <a href="viber://chat?number=%2B9177150513"><img src="/img/viber.png"></a>
            </li>
            <li>
                <span>Телефон: +7 917 715 05 13</span>
                <img class="payment_delivery_tel" src="/img/telephone.png">
            </li>
        </ul>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>



<?= $this->endSection() ?>