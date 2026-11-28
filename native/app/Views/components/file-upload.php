<div class="upload-box">
<label for="<?= e($id) ?>"><?= e($label) ?></label><input type="file" id="<?= e($id) ?>" name="<?= e($name ?? $id) ?>" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" aria-describedby="<?= e($id) ?>-help">
<small id="<?= e($id) ?>-help">Pilih PDF, DOCX, XLSX, JPG, atau PNG ke sini.</small></div>
