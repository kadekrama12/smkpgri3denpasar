{{--
    Baris aksi pada tabel: Edit, Aktif/nonaktif, Hapus.

    <x-admin.row-actions
        :edit-route="route('admin.sejarah.edit', $item)"
        :toggle-route="route('admin.sejarah.toggle', $item)"
        :delete-route="route('admin.sejarah.destroy', $item)"
        :active="$item->is_active"
        delete-message="Yakin ingin menghapus data ini?"
    />
--}}

@props([
    'editRoute' => null,
    'toggleRoute' => null,
    'deleteRoute' => null,
    'active' => true,
    'deleteMessage' => 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<div class="d-flex align-items-center gap-1 flex-nowrap">

    @if ($editRoute && auth()->user()?->bolehFitur('update'))
        <a href="{{ $editRoute }}"
           class="btn btn-sm btn-light"
           title="Edit">
            <i class="bi bi-pencil-square text-primary"></i>
        </a>
    @endif


    @if ($toggleRoute && auth()->user()?->bolehFitur('update'))
        <form action="{{ $toggleRoute }}"
              method="POST">

            @csrf
            @method('PATCH')

            <button type="submit"
                    class="btn btn-sm btn-light"
                    title="{{ $active ? 'Nonaktifkan' : 'Aktifkan' }}">

                <i class="bi {{ $active
                        ? 'bi-toggle-on text-warning'
                        : 'bi-toggle-off text-muted' }}"></i>

            </button>

        </form>
    @endif


    @if ($deleteRoute && auth()->user()?->bolehFitur('delete'))
        <form action="{{ $deleteRoute }}"
              method="POST"
              onsubmit="return confirm(@js($deleteMessage));">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-sm btn-light"
                    title="Hapus">
                <i class="bi bi-trash text-danger"></i>
            </button>

        </form>
    @endif

</div>