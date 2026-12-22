@extends('layout.main')

@section('container')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <p class="text-muted mb-0">Informasi akun dan periode kerja Anda.</p>
    </div>

    <section class="section dashboard">
        <div class="row g-4 mt-1">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 58px; height: 58px;">
                                <i class="bi bi-person-circle fs-3"></i>
                            </div>
                            <div>
                                <div class="text-muted">Selamat datang</div>
                                <h2 class="h3 mb-0">{{ $user->name ?? $user->username ?? 'Pengguna' }}</h2>
                            </div>
                        </div>
                        <p class="mb-0 text-muted">Pilih menu pada sidebar untuk mulai menggunakan aplikasi.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-building fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Cabang</div>
                                <div class="fw-semibold">{{ $user->cabang ?? '-' }}{{ !empty($branch?->brana) ? ' - '.$branch->brana : '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-calendar3 fs-4"></i>
                            </div>
                            <div>
                                <div class="text-muted small">Periode Aktif</div>
                                <div class="fw-semibold">
                                    @if($activePeriod?->periode)
                                        {{ \Carbon\Carbon::createFromFormat('Ym', (string) $activePeriod->periode)->format('m/Y') }}
                                    @else
                                        Tidak ada periode aktif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="alert alert-info d-flex align-items-start gap-3 mb-0" role="note">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>
                        <div class="fw-semibold">Mulai dari menu sidebar</div>
                        <div>Buka menu yang Anda perlukan di sebelah kiri. Menu yang tersedia mengikuti hak akses akun Anda.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
