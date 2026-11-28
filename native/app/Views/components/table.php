<div class="card" tabindex="0" role="region" aria-label="<?= e($caption) ?>"><table><caption><?= e($caption) ?></caption><thead><tr>
<?php foreach ($headers as $header): ?><th scope="col"><?= e($header) ?></th><?php endforeach; ?>
</tr></thead><tbody><?php foreach ($rows as $row): ?><tr><?php foreach ($row as $column=>$cell): ?><td data-label="<?= e($headers[$column]) ?>"><?= e($cell) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
