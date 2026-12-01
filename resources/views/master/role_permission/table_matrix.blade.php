@php
    $uniqueSlug = Str::slug($branch . '-' . $level . '-' . ($role ?? 'none'));
@endphp

<div class="row mb-2 align-items-center">
    <div class="col-md-5 ms-auto">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
            <input type="text"
                   class="form-control matrix-search-input"
                   data-table="table-{{ $uniqueSlug }}"
                   placeholder="Cari nama menu, kategori, atau route...">
        </div>
    </div>
</div>

<div class="table-responsive" style="max-height: 460px; overflow-y: auto;">
    <table class="table table-bordered table-hover align-middle mb-0" id="table-{{ $uniqueSlug }}">
        <thead class="table-light sticky-top" style="z-index: 1;">
            <tr>
                <th style="width: 35%;">Nama Menu / Aksi</th>
                <th style="width: 43%;">Route & URL</th>
                <th class="text-center" style="width: 22%;">
                    <div class="form-check d-inline-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input check-all-col"
                               type="checkbox"
                               data-group="perm-{{ $uniqueSlug }}"
                               id="all-{{ $uniqueSlug }}">
                        <label class="form-check-label fw-bold" for="all-{{ $uniqueSlug }}">
                            Izinkan Semua
                        </label>
                    </div>
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
                @php
                    $key = $branch . '|' . $level . '|' . ($role ?? '') . '|' . $menu->id;
                    $perm = $permissions->get($key);
                    $isAllowed = $perm && $perm->can_access == 1;
                @endphp
                <tr class="matrix-row">
                    <td>
                        @if($menu->group_name)
                            <span class="badge bg-secondary me-1">{{ $menu->group_name }}</span>
                        @endif
                        <strong>{{ $menu->name }}</strong>
                    </td>
                    <td>
                        <code class="text-primary">{{ $menu->route_name }}</code>
                        <small class="text-muted d-block">{{ $menu->url }}</small>
                    </td>
                    <td class="text-center">
                        <div class="form-check form-switch d-inline-block mb-0">
                            <input class="form-check-input perm-item perm-{{ $uniqueSlug }}"
                                type="checkbox"
                                role="switch"
                                name="permissions[{{ $menu->id }}][can_access]"
                                value="1"
                                {{ $isAllowed ? 'checked' : '' }}>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted py-3">
                        Belum ada menu/route yang terdaftar. Klik tombol <strong>+ Tambah Master Menu</strong> di pojok kanan atas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>