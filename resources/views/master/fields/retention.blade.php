<x-field name="name" label="Nama jadwal" :value="$record->name" maxlength="150" required />
<x-field name="active_years" label="Masa aktif (tahun)" type="number" min="0" :value="$record->active_years" required />
<x-field name="inactive_years" label="Masa inaktif (tahun)" type="number" min="0" :value="$record->inactive_years" required />
<x-select-field name="final_disposition" label="Nasib akhir" :value="$record->final_disposition" placeholder="Pilih nasib akhir"
    :options="config('archive.dispositions')" required />
<label for="notes">Catatan (opsional)</label>
<textarea id="notes" name="notes" rows="4" maxlength="16000">{{ is_string(old('notes', $record->notes)) ? old('notes', $record->notes) : '' }}</textarea>
