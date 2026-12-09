<a href="{{ route('vendor.show', $vendor->supno) }}" class="badge bg-primary" data-tooltip="true" data-bs-placement="top" title="Detail">
    <i class="bi bi-info-circle"></i>
</a>
<a href="{{ route('vendor.edit', $vendor->supno) }}" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit">
    <i class="bi bi-pencil"></i>
</a>
<form action="{{ route('vendor.destroy', $vendor->supno) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <a href="#" class="badge bg-danger btn-delete-vendor" data-name="{{ $vendor->supno }} - {{ $vendor->supna }}" data-tooltip="true" data-bs-placement="top" title="Hapus" style="cursor: pointer;">
        <i class="bi bi-trash"></i>
    </a>
</form>
