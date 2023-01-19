<?php

$session = \Config\Services::session(); 

?>

<?php if (!empty($session->getFlashdata('flashSuccess'))) : ?>
	<div class="flash_success">
		<div><?= $session->getFlashdata('flashSuccess') ?></div>
	</div>

	<?php $session->remove('flashSuccess'); ?>
	<?php $session->destroy(); ?>
<?php endif ?>