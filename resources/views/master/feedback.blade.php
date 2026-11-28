@if(session('status'))
    <p role="status" class="notice">{{ session('status') }}</p>
@endif
@if($errors->any())
    <ul role="alert" class="errors">
        @foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach
    </ul>
@endif
