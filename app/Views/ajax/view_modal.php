<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-plus"></i> Add Products</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?= form_open('ajax-jquery/save_data', ['class' => 'form-add']); ?>
            <?= csrf_field(); ?> <div class="modal-body">
                <div class="form-group row">
                    <label for="name" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="name" name="name">
                        <div class="invalid-feedback errorName"></div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="description" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                        <textarea name="description" id="description" cols="80" rows="4" class="form-control"></textarea>
                        <div class="invalid-feedback errorDesc"></div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="price" class="col-sm-2 col-form-label">Price</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="price" name="price">
                        <div class="invalid-feedback errorPrice"></div>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="date" class="col-sm-2 col-form-label">Date</label>
                    <div class="col-sm-10">
                        <input type="date" class="form-control" id="date" name="date">
                        <div class="invalid-feedback errorDate"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm btn-save">Save</button>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.form-add').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: "post",
                url: $(this).attr('action'),
                data: $(this).serialize(), // Automatically includes csrf_field() from above
                dataType: "json",
                beforeSend: function() {
                    // Corrected typo: 'disabled' instead of 'disable'
                    $('.btn-save').attr('disabled', 'disabled'); 
                    $('.btn-save').html('<i class="fas fa-spin fa-spinner"></i> Saving...');
                },
                complete: function() {
                    $('.btn-save').removeAttr('disabled');
                    $('.btn-save').html('Save');
                },
                success: function(response) {
                    if (response.error) {
                        // Clear previous errors first
                        $('.form-control').removeClass('is-invalid');
                        $('.invalid-feedback').html('');

                        if (response.error.name) {
                            $('#name').addClass('is-invalid');
                            $('.errorName').html(response.error.name);
                        }
                        if (response.error.description) {
                            $('#description').addClass('is-invalid');
                            $('.errorDesc').html(response.error.description);
                        }
                        if (response.error.price) {
                            $('#price').addClass('is-invalid');
                            $('.errorPrice').html(response.error.price);
                        }
                        if (response.error.date) {
                            $('#date').addClass('is-invalid');
                            $('.errorDate').html(response.error.date);
                        }
                    } else {
                        // SweetAlert Success
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.success,
                            showConfirmButton: false,
                            timer: 1800
                        });

                        $('#addModal').modal('hide');
                        getProducts(); // Refresh the table list
                    }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    // Log error to console for easier debugging
                    console.error(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                    alert("A server error occurred. Please check the console (F12) for details.");
                }
            });
            return false;
        });
    });
</script>