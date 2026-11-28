@if($branches->isEmpty())
    <p>Belum ada klasifikasi.</p>
@else
    @include('master.lists.branch', ['nodes' => $branches->get('')])
@endif
