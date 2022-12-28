<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(7);
?>

<nav class="pagination_box" aria-label="<?= lang('Pager.pageNavigation') ?>">
	<ul class="pagination">
		<?php if ($pager->hasPrevious()) : ?>
			<li>
				<a href="<?= $pager->getFirst() ?>" aria-label="Первая">
					<span aria-hidden="true">Первая</span>
				</a>
			</li>
			<li>
				<a href="<?= $pager->getPrevious() ?>" aria-label="Предыдущая">
					<span aria-hidden="true"><</span>
				</a>
			</li>
		<?php endif ?>

		<?php foreach ($pager->links() as $link) : ?>
			<li class="<?= $link['active'] ? 'active' : '' ?>">

				<?php if (!$link['active']) : ?>

					<a href="<?= $link['uri'] ?>">

				<?php endif ?>

					<?= $link['title'] ?>

				<?php if (!$link['active']) : ?>

					</a>

				<?php endif ?>
			</li>
		<?php endforeach ?>

		<?php if ($pager->hasNext()) : ?>
			<li>
				<a href="<?= $pager->getNext() ?>" aria-label="Следующая">
					<span aria-hidden="true">></span>
				</a>
			</li>
			<li>
				<a href="<?= $pager->getLast() ?>" aria-label="Последняя">
					<span aria-hidden="true">Последняя</span>
				</a>
			</li>
		<?php endif ?>
	</ul>
</nav>
