<?php $notif = notif_siswa() ?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-custome sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('siswa') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">siswa</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= ($menu == 'dashboard') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu
    </div>
    
    <li class="nav-item <?= ($this->uri->segment('2') == 'payout') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/payout'); ?>">
            <i class="fas fa-fw fa-money-bill"></i>
            <span>Transaksi </span>
        </a>
    </li>

    <li class="nav-item <?= ($menu == 'mapel') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/mapel'); ?>">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Jadwal Pelajaran</span>
        </a>
    </li>

    <li class="nav-item <?= ($menu == 'absensi') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/absensi'); ?>">
            <i class="fas fa-fw fa-qrcode"></i>
            <span>Absensi</span>
        </a>
    </li>

    <li class="nav-item <?= ($menu == 'menu-1') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/konseling'); ?>">
            <i class="fas fa-fw fa-comments"></i>
            <span>Konseling</span> &nbsp;
            <?php if($notif->notif_konseling) : ?>
                <span class="badge badge-danger" style="font-size: 10px;"><?= $notif->notif_konseling ?></span>
            <?php endif ?>
        </a>
    </li>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item <?= ($menu == 'menu-2') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/perizinan') ?>">
            <i class="fas fa-fw fa-sticky-note"></i>
            <span>Perizinan</span> &nbsp;
            <?php if($notif->notif_izin) : ?>
                <span class="badge badge-danger" style="font-size: 10px;"><?= $notif->notif_izin ?></span>
            <?php endif ?>
        </a>
    </li>

    <li class="nav-item <?= ($menu == 'menu-5') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/pelanggaran'); ?>">
            <i class="fas fa-fw fa-ban"></i>
            <span>Pelanggaran</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Setting
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item <?= ($menu == 'menu-3') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/profile') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>ProfIle</span>
        </a>
    </li>

    <li class="nav-item <?= ($menu == 'menu-4') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('siswa/edit_pass') ?>">
            <i class="fas fa-fw fa-cog"></i>
            <span>Password</span>
        </a>
    </li>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->