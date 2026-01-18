<?= $this->extend('layout/templates'); ?>

<?= $this->section('content'); ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Dashboard</h1>
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <h4 class="mb-0"><?= $total_employees ?? 0 ?></h4>
                            <div>Total Employees</div>
                        </div>
                        <div class="card-footer"><a class="small text-white" href="<?= base_url('builder') ?>">View Details</a></div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body">
                            <h4 class="mb-0"><?= $total_students ?? 0 ?></h4>
                            <div>Total Students</div>
                        </div>
                        <div class="card-footer"><a class="small text-white" href="<?= base_url('objects') ?>">View Details</a></div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <h4 class="mb-0"><?= $total_products ?? 0 ?></h4>
                            <div>Total Products</div>
                        </div>
                        <div class="card-footer"><a class="small text-white" href="<?= base_url('ajax') ?>">View Details</a></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header"><i class="fas fa-chart-area mr-1"></i>Area Chart</div>
                        <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card mb-4">
                        <div class="card-header"><i class="fas fa-chart-bar mr-1"></i>Bar Chart</div>
                        <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script>
    var chartData = <?= json_encode($graph_data ?? [0, 0, 0]); ?>;

    var ctxBar = document.getElementById("myBarChart");
    if(ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ["Employees", "Students", "Products"],
                datasets: [{
                    label: "Live Count",
                    backgroundColor: ["#007bff", "#ffc107", "#28a745"],
                    data: chartData
                }]
            }
        });
    }

    var ctxArea = document.getElementById("myAreaChart");
    if(ctxArea) {
        new Chart(ctxArea, {
            type: 'line',
            data: {
                labels: ["Employees", "Students", "Products"],
                datasets: [{
                    label: "Distribution",
                    backgroundColor: "rgba(2,117,216,0.2)",
                    borderColor: "rgba(2,117,216,1)",
                    data: chartData
                }]
            }
        });
    }
</script>

<?= $this->endSection(); ?>