<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Dashboard Klinik — KHP Vet</title>
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/dashboard-admin.css')); ?>">
</head>
<body>
<div class="shell">

    
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo"><img src="<?php echo e(asset('assets/images/logo-khp-vet.png')); ?>" alt="Logo KHP Vet"></span>
            <span class="brand-name">KHP Vet</span>
        </div>

        <nav class="menu">
            <p class="menu-label">Ringkasan</p>
            <a href="<?php echo e(route('dashboard.index')); ?>" class="active">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>

            <p class="menu-label">Manajemen</p>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                Jadwal Dokter
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                Verifikasi Booking
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                Manajemen Antrean
            </a>

            <p class="menu-label">Transaksi</p>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/></svg>
                Rekap Rating Dokter
            </a>
            <a href="#">
                <svg class="ic" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
                Laporan
            </a>
        </nav>

        <div class="sidebar-bottom menu">
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    
    <div class="main">
        <header class="topbar">
            <div class="crumb">Klinik / Dashboard</div>
            <div class="top-right">
                <label class="search">
                    <svg class="ic" style="width:15px;height:15px" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari booking, pemilik...">
                </label>
                <span class="bell" aria-label="Notifikasi">
                    <svg class="ic" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                </span>
                <div class="profile">
                    <div class="avatar"><?php echo e($initials); ?></div>
                    <div>
                        <div class="profile-name"><?php echo e($user->name); ?></div>
                        <div class="profile-role">Admin Klinik</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>Dashboard Klinik</h1>
                    <p><?php echo e($today); ?> · Ringkasan aktivitas klinik hari ini.</p>
                </div>
                <a href="#" class="btn-outline">
                    Lihat Laporan
                    <svg class="ic" viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
            </div>

            
            <section class="stats">
                <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card stat">
                        <div>
                            <div class="label"><?php echo e($s['label']); ?></div>
                            <div class="value"><?php echo e($s['value']); ?></div>
                            <div class="note"><?php echo e($s['note']); ?></div>
                        </div>
                        <span class="stat-icon tone-<?php echo e($s['tone']); ?>">
                            <?php switch($s['icon']):
                                case ('calendar'): ?>
                                    <svg class="ic" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <?php break; ?>
                                <?php case ('clipboard'): ?>
                                    <svg class="ic" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
                                    <?php break; ?>
                                <?php case ('list'): ?>
                                    <svg class="ic" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                                    <?php break; ?>
                                <?php case ('check'): ?>
                                    <svg class="ic" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                    <?php break; ?>
                            <?php endswitch; ?>
                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </section>

            
            <section class="grid-2">
                <div class="card panel">
                    <h2>Tren Booking</h2>
                    <p class="sub"><?php echo e($chart['range']); ?></p>

                    <div class="chart-meta">
                        <span>Jumlah booking</span>
                        <span class="legend"><i></i> Booking masuk</span>
                    </div>

                    <div class="chart">
                        <div class="chart-y">
                            <span>40</span><span>30</span><span>20</span><span>10</span><span>0</span>
                        </div>
                        <div class="chart-body">
                            <div class="plot">
                                <?php $__currentLoopData = [0, 25, 50, 75, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="gl" style="top: <?php echo e($top); ?>%"></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <svg viewBox="0 0 1000 200" preserveAspectRatio="none" aria-label="Grafik tren booking">
                                    <defs>
                                        <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0" stop-color="#14b8a6" stop-opacity=".18"/>
                                            <stop offset="1" stop-color="#14b8a6" stop-opacity=".04"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="<?php echo e($chart['area']); ?>" fill="url(#areaFill)"/>
                                    <path d="<?php echo e($chart['line']); ?>" fill="none" stroke="#14b8a6" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                                </svg>
                            </div>
                            <div class="chart-x">
                                <?php $__currentLoopData = $chart['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span style="left: <?php echo e($i * 100 / (count($chart['labels']) - 1)); ?>%"><?php echo e($label); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card panel activity">
                    <h2>Aktivitas hari ini</h2>
                    <div class="row">
                        <span>Menunggu verifikasi</span>
                        <span class="pill pill-wait">Menunggu</span>
                    </div>
                    <div class="big"><?php echo e($pending); ?> booking</div>
                    <p class="hint">Verifikasi data sebelum jadwal kunjungan dimulai.</p>
                    <a href="#" class="btn-primary">
                        Periksa Booking
                        <svg class="ic" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </section>

            
            <section class="card table-card">
                <h2>Booking Terbaru</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Booking / Hewan</th>
                                <th>Dokter</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="code"><?php echo e($b['kode']); ?></div>
                                        <div class="meta"><?php echo e($b['hewan']); ?></div>
                                    </td>
                                    <td><?php echo e($b['dokter']); ?></td>
                                    <td>
                                        <div><?php echo e($b['tanggal']); ?></div>
                                        <div class="meta"><?php echo e($b['jam']); ?></div>
                                    </td>
                                    <td><span class="pill pill-<?php echo e($b['tone']); ?>"><?php echo e($b['status']); ?></span></td>
                                    <td><a href="#" class="act">Periksa →</a></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <a href="#" class="all-link">Lihat semua booking →</a>
            </section>
        </main>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\project_nadhilah_admin\resources\views/admin/klinik/dashboard.blade.php ENDPATH**/ ?>