<!-- HEADER -->
<header class="app-header">
    <div class="row justify-content-end align-items-center py-3 container">
        <div class="col-lg-8 text-center">
            <h4 class="fw-bold mb-1">DIGITX4 CODES</h4>
            <small>Sales and Inventory System</small>
        </div>
        <div class="col-lg-3">
            <span id="dateTime"></span>
            <p class="m-0 p-0"><?= htmlspecialchars($_SESSION['role'] ?? 'user') ?></p>
        </div>
    </div>
    <script>
        (() => {
    const el = document.getElementById('dateTime');

    const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const months = [
        'January','February','March','April','May','June',
        'July','August','September','October','November','December'
    ];

    function updateDateTime() {
        const now = new Date();

        let hours = now.getHours();
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'pm' : 'am';
        hours = hours % 12 || 12;

        const dayName = days[now.getDay()];
        const day = now.getDate();
        const month = months[now.getMonth()];
        const year = now.getFullYear();

        el.textContent =
            `${hours}:${minutes}${ampm} ${dayName}, ${day} ${month} ${year}`;
    }

    updateDateTime();                 // initial render
    setInterval(updateDateTime, 60000); // update every minute
})();
    </script>


<!-- DESKTOP NAV -->
<nav class="icon-nav shadow-sm ">
    <div class="shadow-sm d-none d-md-flex justify-content-around container-fluid py-3 fw-bold">
        <a href="pos.php" class="flex-column p-0 m-0"><i class="bi bi-pc-display-horizontal fs-1"></i><span>POS</span></a>
        <a href="itemAvaliabel.php" class="flex-column p-0 m-0"><i class="bi bi-box fs-1"></i></i><span>Avaliable Item</span></a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' || $_SESSION['role'] === 'superadmin'): ?>
        <a href="items.php" class="flex-column p-0 m-0"><i class="bi bi-box fs-1"></i><span>Items</span></a>
        <a href="stock.php" class="flex-column p-0 m-0"><i class="bi bi-archive fs-1"></i><span>Stocks</span></a>
        <a href="sales.php" class="flex-column p-0 m-0"><i class="bi bi-graph-up fs-1"></i><span>Sales</span></a>
        <?php endif; ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
        <a href="account.php" class="flex-column p-0 m-0"><i class="bi bi-person fs-1"></i><span>Accounts</span></a>
        <a href="logs.php" class="flex-column p-0 m-0"><i class="bi bi-clock-history fs-1"></i><span>Logs</span></a>
        <?php endif; ?>
        <a href="#" class="flex-column p-0 m-0"><i class="bi bi-database fs-1"></i><span>Backup</span></a>
        <a href="admin_help.php" class="flex-column p-0 m-0"  data-bs-toggle="modal" data-bs-target="#AdminHelp"><i class="bi bi-info-circle fs-1"></i><span>Help</span></a>
        <a href="logout.php" class="flex-column p-0 m-0"><i class="bi bi-box-arrow-right fs-1"></i><span>Change User/Exit</span></a>
    </div>

    <!-- MOBILE NAV TOGGLE -->
<div class="d-md-none p-2 d-flex justify-content-between align-items-center w-100">
    <div class=" py-3">
        <h4 class="fw-bold mb-0">Menu</h4>
    </div>
    <button class="btn btn-outline-primary"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileNav">
        <i class="bi bi-list"></i>
    </button>
</div>
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">DIGITX4 CODES</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <nav class="icon-nav flex-column">
            <a href="pos"><i class="bi bi-pc-display-horizontal"></i><span>POS</span></a>
            <a href="itemAvaliabel.php"><i class="bi bi-box"></i><span>Avaliable Item</span></a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' || $_SESSION['role'] === 'superadmin'): ?>
            <a href="items.php"><i class="bi bi-box"></i><span>Items</span></a>
            <a href="stock.php"><i class="bi bi-archive"></i><span>Stocks</span></a>
            <a href="sales.php"><i class="bi bi-graph-up"></i><span>Sales</span></a>
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superadmin'): ?>
            <a href="account.php"><i class="bi bi-person"></i><span>Accounts</span></a>
            <a href="logs.php"><i class="bi bi-clock-history"></i><span>Logs</span></a>
            <?php endif; ?>
            <a href="#"><i class="bi bi-database"></i><span>Backup</span></a>
            <a href="admin_help.php" data-bs-toggle="modal" data-bs-target="#AdminHelp"><i class="bi bi-info-circle"></i><span>Help</span></a>
            <a href="logout.php"><i class="bi bi-box-arrow-right text-danger"></i><span>Change User/Exit</span></a>
        </nav>
    </div>
</div>
</nav>
</header>