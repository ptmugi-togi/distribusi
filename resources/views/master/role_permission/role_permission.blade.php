@extends('layout.main')

@section('container')

<main id="main" class="main">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="pagetitle mb-0">
            <h1>Role & Route Permission</h1>
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Master</li>
                    <li class="breadcrumb-item active">Role Permission</li>
                </ol>
            </nav>
        </div>
        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
            <i class="bi bi-plus-circle me-1"></i> Tambah Master Menu / Route
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="section">
        <div class="card">
            <div class="card-body">
                <!-- Nav Tabs Cabang -->
                <ul class="nav nav-tabs nav-tabs-bordered" id="branchTab" role="tablist">
                    @foreach($cabangs as $index => $cabang)
                        @php $cabangSlug = Str::slug($cabang); @endphp
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $index === 0 ? 'active' : '' }}"
                                    id="tab-{{ $cabangSlug }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#cabang-{{ $cabangSlug }}"
                                    type="button"
                                    role="tab">
                                <i class="bi bi-building me-1"></i> Cabang {{ $cabang }}
                            </button>
                        </li>
                    @endforeach
                </ul>

                <!-- Tab Content Per Cabang -->
                <div class="tab-content pt-3" id="branchTabContent">
                    @foreach($cabangs as $index => $cabang)
                        @php
                            $cabangSlug  = Str::slug($cabang);
                            $cabangRoles = $rolesByCabang->get($cabang, collect());
                        @endphp

                        <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="cabang-{{ $cabangSlug }}" role="tabpanel">
                            <div class="accordion accordion-flush" id="accordion-{{ $cabangSlug }}">
                                @forelse($cabangRoles as $rIndex => $rItem)
                                    @php
                                        $accId     = $cabangSlug . '-' . $rIndex;
                                        $roleTitle = $rItem->level . ($rItem->role ? ' (' . $rItem->role . ')' : '');
                                    @endphp
                                    <div class="accordion-item border rounded mb-2">
                                        <h2 class="accordion-header" id="heading-{{ $accId }}">
                                            <button class="accordion-button {{ $rIndex !== 0 ? 'collapsed' : '' }} px-3"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse-{{ $accId }}">
                                                <i class="bi bi-shield-check me-2 {{ $cabang === 'PST' ? 'text-primary' : 'text-success' }}"></i>
                                                <strong>{{ $roleTitle }} - {{ $cabang }}</strong>
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $accId }}"
                                             class="accordion-collapse collapse {{ $rIndex === 0 ? 'show' : '' }}"
                                             data-bs-parent="#accordion-{{ $cabangSlug }}">
                                            <div class="accordion-body">
                                                <form action="{{ route('roles.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="cabang" value="{{ $cabang }}">
                                                    <input type="hidden" name="level" value="{{ $rItem->level }}">
                                                    <input type="hidden" name="role" value="{{ $rItem->role }}">

                                                    @include('master.role_permission.table_matrix', [
                                                        'branch'      => $cabang,
                                                        'level'       => $rItem->level,
                                                        'role'        => $rItem->role,
                                                        'menus'       => $menus,
                                                        'permissions' => $permissions,
                                                    ])

                                                    <div class="d-flex justify-content-end mt-3">
                                                        <button type="submit" class="btn btn-primary btn-sm">
                                                            <i class="bi bi-save me-1"></i> Simpan Permission {{ $roleTitle }} ({{ $cabang }})
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="alert alert-info mb-0">
                                        <i class="bi bi-info-circle me-1"></i> Tidak ada user dengan level/role selain IT di cabang <strong>{{ $cabang }}</strong>.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Tambah Master Menu / Route (Select2) -->
    <div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('roles.menu.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-square me-1"></i> Tambah Route Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Route (Cari dengan mengetik)</label>
                        <select name="route_name" id="selectRouteMenu" class="form-select" style="width: 100%;" required>
                            <option value="" data-uri="">-- Ketik nama route / URL --</option>
                            @foreach($availableRoutes as $rt)
                                <option value="{{ $rt['name'] }}" data-uri="{{ $rt['uri'] }}">
                                    [{{ $rt['method'] }}] {{ $rt['name'] }} — {{ $rt['uri'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama Menu / Aksi (Tampil di Matrix)</label>
                        <input type="text" name="name" id="inputMenuName" class="form-control" placeholder="Contoh: BBK - Create / Tambah" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">URL Path</label>
                        <input type="text" name="url" id="inputMenuUrl" class="form-control bg-light" readonly required>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-2">
                            <label class="form-label fw-semibold">Kategori / Modul</label>
                            <input type="text" name="group_name" class="form-control" placeholder="MASTER / LOGISTIC / F & A / TEKNIK">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" name="order_no" class="form-control" value="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Route</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    window.addEventListener('load', function () {
        function initRolePermissionPage() {
            // Inisialisasi Select2 saat modal dibuka
            $('#modalTambahMenu').on('shown.bs.modal', function () {
                $('#selectRouteMenu').select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $('#modalTambahMenu'),
                    placeholder: 'Ketik nama route atau URL',
                    allowClear: true,
                    width: '100%'
                });
            });

            // Auto-fill URL & Nama Menu saat route dipilih
            $('#selectRouteMenu').on('change', function () {
                var selected  = $(this).find(':selected');
                var uri       = selected.data('uri') || '';
                var routeName = $(this).val() || '';

                $('#inputMenuUrl').val(uri);

                if (routeName) {
                    var formatted = routeName
                        .replace(/\./g, ' - ')
                        .replace(/[-_]/g, ' ')
                        .replace(/\b\w/g, function (l) { return l.toUpperCase(); });
                    $('#inputMenuName').val(formatted);
                } else {
                    $('#inputMenuName').val('');
                }
            });

            // Izinkan Semua per Role
            $('.check-all-col').on('change', function () {
                var groupClass = $(this).data('group');
                $('.' + groupClass + ':visible').prop('checked', $(this).prop('checked'));
            });

            // Live Search Filter untuk table matrix
            $('.matrix-search-input').on('keyup', function () {
                var value   = $(this).val().toLowerCase();
                var tableId = $(this).data('table');
                $('#' + tableId + ' tbody tr.matrix-row').filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        }
        initRolePermissionPage();
    });
</script>
@endsection