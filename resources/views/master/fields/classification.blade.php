<x-field name="code" label="Kode klasifikasi" :value="$record->code" maxlength="30" required />
<x-field name="name" label="Nama klasifikasi" :value="$record->name" maxlength="150" required />
<x-select-field name="parent_id" label="Klasifikasi induk" :value="$record->parent_id" placeholder="Klasifikasi teratas"
    :options="$parents->except($record->id)->mapWithKeys(fn ($parent) => [$parent->id => $parent->code.' · '.$parent->name])" />
<x-select-field name="retention_schedule_id" label="Jadwal retensi" :value="$record->retention_schedule_id"
    placeholder="Belum ditetapkan" :options="$schedules->pluck('name', 'id')" />
