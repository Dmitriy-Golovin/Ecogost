<?php

use CodeIgniter\I18n\Time;

helper('html');

?>

<!DOCTYPE HTML>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<?= csrf_meta() ?>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title><?= esc($title); ?></title>
		<?= $this->renderSection('description') ?>
		<link rel="shortcut icon" href="<?= getenv('app.baseURL') ?>/favicon.ico" type="image/x-icon">
		<?= link_tag('css/back_main.css', 'stylesheet', 'text/css'); ?>
		<?= $this->renderSection('style') ?>
		<?= $this->renderSection('additional') ?>
	</head>
	<body>
		<div id="main_wrapper">

			<header>

				<div class="header_container">
					<div class="logo_container">
						<a href="/">
							<img alt="Home page" class="logo_img" src="/img/logo.png">
						</a>
					</div>
                    <ul class="menu_main">
                        <li class="menu_main_item gorizontal_item <?= ($activeItem === 'users') ? ' menu_item_active' : '' ?>">
                            
							<?php if ($activeItem !== 'users') : ?>

								<a href="/admin/users">

							<?php endif ?>

                                Пользователи

							<?php if ($activeItem !== 'users') : ?>

								</a>

							<?php endif ?>
                            </a>
                        </li>
                        <li class="menu_main_item gorizontal_item <?= ($activeItem === 'categories') ? ' menu_item_active' : '' ?>">
							
							<?php if ($activeItem !== 'categories') : ?>

                            	<a href="/admin/categories">

							<?php endif ?>

                                Категории

							<?php if ($activeItem !== 'categories') : ?>

								</a>

							<?php endif ?>
                        </li>
                        <li class="menu_main_item gorizontal_item <?= ($activeItem === 'products') ? ' menu_item_active' : '' ?>">
                            
							<?php if ($activeItem !== 'products') : ?>

                            	<a href="/admin/products">

							<?php endif ?>

                                Товары
                            
							<?php if ($activeItem !== 'products') : ?>

								</a>

							<?php endif ?>
                        </li>
						<li class="menu_main_item menu_item_exist_submenu <?= (in_array($activeItem, ['slider-main']) ) ? ' menu_item_active' : '' ?>" data-active_submenu="0">
							Слайдер изображений
							<ul class="menu_item_submenu_container">
								<li class="active_burger_submenu"><a href="/admin/slider-main">Главная страница</a></li>
							</ul>
						</li>
                        <li class="menu_main_item menu_main_burger not_active">
                            <img src="/img/icon_burger_menu_light.png">
                            <ul class="menu_burger_vertical not_active not_opacity"></ul>
                        </li>
                    </ul>
                    <div class="user_info">
						<a href="/logout">
                        	<div class="logout">Выйти (<?= $user->first_name ?>)</div>
						</a>
                    </div>
				</div>

			</header>

			<div id="main_content">

				<?= $this->renderSection('content') ?>

			</div>
			
			<footer>
				<div class="f_container">
					<div class="copyright"><p>&copy; <?= Time::now()->getYear() ?> <?= getenv('app.siteURL') ?></p></div>
				</div>
			</footer>

		</div>

		<script src="/js/back/main.js"></script>
        <script src="/js/adaptiveMenu.js"></script>
		<?= $this->renderSection('script') ?>
	</body>
</html>