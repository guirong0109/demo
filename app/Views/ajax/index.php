<?= $this->extend('layout/templates'); ?>

<?= $this->section('content'); ?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4"><i class="fas fa-sync"></i> CRUD Ajax jQuery</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active"><?= $title; ?></li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table mr-1"></i>
                    Products Table
                </div>
                <div class="card-body">
                    <a href="" class="btn btn-primary btn-sm mb-2 add-modal"><i class="fas fa-plus-square"></i> Add data</a>

                    <div class="table-responsive view-data">
                        </div>
                </div>
            </div>
        </div>
    </main>

    <div class="view-modal" style="display: none;"></div>

    <script type="text/javascript">
        // GLOBAL AJAX SETUP: Adds CSRF token to every request automatically
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="X-CSRF-TOKEN"]').attr('content')
            }
        });

        // Function to load the products table
        function getProducts() {
            $.ajax({
                url: "<?= base_url('ajax-jquery/get_data') ?>",
                dataType: "json",
                success: function(response) {
                    $('.view-data').html(response.output);
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    console.log(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        }

        $(document).ready(function() {
            // Initial load of the table
            getProducts();

            // ADD DATA MODAL (Triggers when 'Add data' button is clicked)
            $('.add-modal').click(function(e) {
                e.preventDefault();
                $.ajax({
                    url: "<?= base_url('ajax-jquery/get_modal'); ?>",
                    dataType: "json",
                    success: function(response) {
                        $('.view-modal').html(response.output).show();
                        $('#addModal').modal('show');
                    }
                });
            });
            
            // Note: Edit and Delete are now handled by editData() and deleteData() 
            // inside view_data.php to avoid scope issues.
        });
    </script>
</div>
<?= $this->endSection(); ?>