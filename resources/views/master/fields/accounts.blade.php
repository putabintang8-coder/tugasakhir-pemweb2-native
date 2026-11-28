<x-field name="name" label="Nama lengkap" :value="$record->name" maxlength="150" required />
<x-field name="email" label="Email instansi" type="email" :value="$record->email" maxlength="150" required />
<x-select-field name="role_id" label="Peran" :value="$record->role_id" placeholder="Pilih peran"
    :options="$roles->mapWithKeys(fn ($role) => [$role->id => $role->label])" required />
<x-select-field name="unit_id" label="Unit kerja" :value="$record->unit_id" placeholder="Pilih unit kerja"
    :options="$units->mapWithKeys(fn ($unit) => [$unit->id => $unit->code.' · '.$unit->name])" required />
<x-select-field name="is_active" label="Status akun" :value="(int) ($record->is_active ?? true)"
    :options="[1 => 'Aktif', 0 => 'Nonaktif']" required />
@if($record->exists)<p>Kosongkan kedua kolom kata sandi untuk mempertahankan kata sandi saat ini.</p>@endif
<x-field name="password" label="Kata sandi (minimal 12 karakter)" type="password" autocomplete="new-password" minlength="12" maxlength="72" :required="!$record->exists" />
<x-field name="password_confirmation" label="Konfirmasi kata sandi" type="password" autocomplete="new-password" :required="!$record->exists" />
