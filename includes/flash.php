<?php if ($m = flash('success')): ?><div class="toast success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="toast danger"><?= e($m) ?></div><?php endif; ?>
