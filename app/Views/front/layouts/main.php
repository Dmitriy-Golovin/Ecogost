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
		<link rel="canonical" href="<?= $fullUriString ?>" />
		<link rel="shortcut icon" href="<?= getenv('app.baseURL') ?>/favicon.ico" type="image/x-icon">
		<?= link_tag('css/main.css', 'stylesheet', 'text/css'); ?>
		<?= $this->renderSection('style') ?>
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
					<div class="company_name">ЭкоСбор</div>
					<div class="contact_container">
						<div class="c_messenger">
							<div>
								<a href="https://wa.me/9177150513"><img src="/img/w_app.png"></a>
							</div>
							<div>
								<a href="https://telegram.me/merik_013<?= getenv('telegram.contact') ?>"><img src="/img/telegram.png"></a>
							</div>
							<div>
								<a href="viber://chat?number=%2B9177150513"><img src="/img/viber.png"></a>
							</div>
						</div>
						<div class="c_telephone">
							<img src="/img/telephone.png">
							<div>+7 917 715 05 13</div>
						</div>
						<div class="c_email">
							<a href="mailto:<?= getenv('email.contact') ?>"><?= getenv('email.contact') ?></a>
						</div>
					</div>
				</div>

				<?= $this->renderSection('menu_nav') ?>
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

		<script src="/js/front/main.js"></script>
		<?= $this->renderSection('script') ?>
	</body>
</html>