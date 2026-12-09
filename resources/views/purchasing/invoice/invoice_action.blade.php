<a href="{{ route('invoice.detail', $invno) }}" class="badge bg-primary" data-tooltip="true" data-bs-placement="top" title="Detail">
    <i class="bi bi-info-circle"></i>
</a>
<a href="{{ route('invoice.edit', $invno) }}" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit">
    <i class="bi bi-pencil"></i>
</a>
<form action="{{ route('invoice.delete', $invno) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <a href="#" class="badge bg-danger btn-delete-inv" data-invno="{{ $invno }}" data-tooltip="true" data-bs-placement="top" title="Delete" style="cursor: pointer;">
        <i class="bi bi-trash"></i>
    </a>
</form>
