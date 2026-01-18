<div class="table-responsive">
    <table class="table table-bordered" id="getProductsTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Date</th>
                <th>Option</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            // Check if data exists before looping to prevent errors
            if (!empty($data_products)) :
                foreach ($data_products as $datas) : ?>
                    <tr>
                        <td width="1%"><?= $no++; ?></td>
                        <td><?= esc($datas['name']); ?></td>
                        <td><?= esc($datas['description']); ?></td>
                        <td><?= esc($datas['price']); ?></td>
                        <td><?= esc($datas['date']); ?></td>
                        <td class="text-center" width="20%">
                            <button class="btn btn-success btn-sm mb-1" onclick="editData('<?= $datas['id']; ?>')">
                                Update
                            </button>
                            <button class="btn btn-danger btn-sm mb-1" onclick="deleteData('<?= $datas['id']; ?>')">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" class="text-center">No data found in database.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#getProductsTable').DataTable();
    });

    function editData(id) {
        console.log("Edit ID: " + id);
        $.ajax({
            type: "post",
            url: "<?= base_url('ajax-jquery/get_modal_edit'); ?>",
            data: { id: id },
            dataType: "json",
            success: function(response) {
                if (response.output) {
                    $('.view-modal').html(response.output).show();
                    $('#editModal').modal('show');
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }

    function deleteData(id) {
        console.log("Delete ID: " + id);
        // Use standard confirm to ensure it works without external libraries
        if (confirm("Are you sure you want to delete this product?")) {
            $.ajax({
                type: "post",
                url: "<?= base_url('ajax-jquery/delete_data'); ?>",
                data: { id: id },
                dataType: "json",
                success: function(response) {
                    if (response.output) {
                        alert(response.output);
                        getProducts(); // This refreshes the table
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert("Delete failed. Check console for error.");
                }
            });
        }
    }
</script>