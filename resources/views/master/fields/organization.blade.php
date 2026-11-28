<x-field name="code" label="Kode unit" :value="$record->code" maxlength="20" required />
<x-field name="name" label="Nama unit" :value="$record->name" maxlength="150" required />
<x-select-field name="parent_id" label="Unit induk" :value="$record->parent_id" placeholder="Unit teratas"
    :options="$parents->except($record->id)->mapWithKeys(fn ($unit) => [$unit->id => $unit->code.' · '.$unit->name])" />
