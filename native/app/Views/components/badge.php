<span class="badge <?= e($status === 'revisi' ? 'diajukan' : $status) ?>"><?= e($label ?? ($status === 'revisi' ? 'Perlu Revisi' : ucfirst($status))) ?></span>
