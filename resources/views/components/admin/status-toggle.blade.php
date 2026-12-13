@props(['type', 'model'])
{{-- Visible/hidden pill that flips is_active. --}}
<form method="POST" action="{{ route('admin.toggle', [$type, $model->id]) }}">
    @csrf @method('PATCH')
    <button type="submit" role="switch" aria-checked="{{ $model->is_active ? 'true' : 'false' }}"
        title="{{ $model->is_active ? 'Visible on the site. Click to hide.' : 'Hidden. Click to show on the site.' }}"
        @class([
            'badge cursor-pointer border transition',
            'border-lime/40 bg-[#F2F9E8] text-[#3F6B12] hover:bg-[#E6F3D3]' => $model->is_active,
            'border-navy/12 bg-page text-navy/55 hover:bg-white' => ! $model->is_active,
        ])>
        <span @class(['size-1.5 rounded-full', 'bg-lime' => $model->is_active, 'bg-navy/30' => ! $model->is_active])></span>
        {{ $model->is_active ? 'Visible' : 'Hidden' }}
    </button>
</form>
