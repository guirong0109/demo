<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Core</div>
                    <a class="nav-link" href="<?= base_url('dashboard') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    
                    <div class="sb-sidenav-menu-heading">CRUD</div>
                    <a class="nav-link" href="<?= base_url('builder') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-database"></i></div>
                        Query Builder
                    </a>
                    <a class="nav-link" href="<?= base_url('objects') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-cube"></i></div>
                        Object Model
                    </a>
                    <a class="nav-link" href="<?= base_url('ajax-jquery') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-sync"></i></div>
                        Ajax jQuery
                    </a>

                    <div class="sb-sidenav-menu-heading">Session</div>
                    <a class="nav-link text-danger" href="<?= base_url('logout') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt text-danger"></i></div>
                        Logout
                    </a>
                    <div class="sb-sidenav-menu-heading">REPORT</div>
                    <a class="nav-link" href="<?= base_url('export-pdf') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-pdf text-danger"></i></div>
                        PDF
                    </a>
                    <a class="nav-link" href="<?= base_url('export-excel') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-excel text-success"></i></div>
                        EXCEL
</a>
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as:</div>
                User
            </div>
        </nav>
    </div>
</div>