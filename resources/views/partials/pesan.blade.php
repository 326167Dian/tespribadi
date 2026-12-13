@if (session('sukses'))<div class="pesan pesan-sukses">{{ session('sukses') }}</div>@endif
@if (session('error'))<div class="pesan pesan-galat">{{ session('error') }}</div>@endif
@if (session('info'))<div class="pesan pesan-info">{{ session('info') }}</div>@endif
@if ($errors->any())
    <div class="pesan pesan-galat">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif
