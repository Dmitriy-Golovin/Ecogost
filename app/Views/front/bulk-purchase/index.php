<?php



?>

<?= $this->extend('front/layouts/main') ?>

<?= $this->section('description') ?>
    <meta name="description" content="Оптовые закупки - форма заполнения для обратной связи". />
<?= $this->endSection() ?>

<?= $this->section('menu_nav') ?>

    <?= $this->include('front/templates/main_menu'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div class="bulk_purchase_container">
        <?= $this->include('templates/flash_success') ?>
        <?= $this->include('templates/flash_error') ?>

        <h1 class="entity_title">Для оптовиков</h1>

        <form id="form_bulk_purchase" action="/bulk-purchase" method="post">
            <fieldset>
                <label for="name">Имя</label>
                <input type="text" class="bulk_purchase_field" id="name" name="name" required>
                <label for="phone">Телефон</label>
                <input type="tel" class="bulk_purchase_field" id="phone" name="phone" placeholder="+8 888-888-8888" pattern="\+[0-9]{1} [0-9]{3}-[0-9]{3}-[0-9]{4}" required>
                <label for="city">Город</label>
                <input type="text" class="bulk_purchase_field" id="city" name="city" required>
                <input type="button" class="button_submit" value="Отправить">
                <span class="note_form">
                    *Нажимая кнопку "Отправить", Вы подтверждаете согласие на обработку персональных данных
                </span>
            </fieldset>
        </form>
    </div>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <script src="/js/hidInTok.js"></script>
    <script src="/js/front/bulk-purchase/main.js"></script>

<?= $this->endSection() ?>