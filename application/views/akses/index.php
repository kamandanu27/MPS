<?php
$data['title'] = $judul;
$this->load->view('layouts/header', $data);
$this->load->view('layouts/sidebar');
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="font-weight-bold"><i class="fas fa-user-shield mr-2 text-primary"></i> Management Akses Role</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      
      <!-- Role Selection Tabs -->
      <div class="card card-primary card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
          <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
            <?php foreach($roles as $role): ?>
            <li class="nav-item">
              <a class="nav-link <?= $role_aktif == $role ? 'active' : '' ?>" 
                 href="<?= site_url('akses/index/'.$role) ?>" 
                 style="text-transform: capitalize;">
                 <i class="fas fa-user-tag mr-1"></i> <?= $role ?>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="card-body">
          <div class="alert alert-info shadow-sm">
            <i class="fas fa-info-circle mr-2"></i> Perubahan pada hak akses akan langsung berdampak pada menu sidebar dan akses fitur user terkait.
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-striped border">
              <thead class="bg-light">
                <tr>
                  <th width="30%">Modul / Fitur</th>
                  <th class="text-center">Lihat (View)</th>
                  <th class="text-center">Tambah (Add)</th>
                  <th class="text-center">Edit</th>
                  <th class="text-center">Hapus (Delete)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($access_list as $row): ?>
                <tr>
                  <td class="font-weight-bold text-dark">
                    <span style="text-transform: capitalize;"><?= str_replace('_', ' ', $row->module) ?></span>
                  </td>
                  <td class="text-center">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input switch-access" 
                             id="view_<?= $row->id ?>" data-id="<?= $row->id ?>" data-field="can_view" 
                             <?= $row->can_view ? 'checked' : '' ?> <?= $role_aktif == 'admin' ? 'disabled' : '' ?>>
                      <label class="custom-control-label" for="view_<?= $row->id ?>"></label>
                    </div>
                  </td>
                  <td class="text-center">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input switch-access" 
                             id="add_<?= $row->id ?>" data-id="<?= $row->id ?>" data-field="can_add" 
                             <?= $row->can_add ? 'checked' : '' ?> <?= $role_aktif == 'admin' ? 'disabled' : '' ?>>
                      <label class="custom-control-label" for="add_<?= $row->id ?>"></label>
                    </div>
                  </td>
                  <td class="text-center">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input switch-access" 
                             id="edit_<?= $row->id ?>" data-id="<?= $row->id ?>" data-field="can_edit" 
                             <?= $row->can_edit ? 'checked' : '' ?> <?= $role_aktif == 'admin' ? 'disabled' : '' ?>>
                      <label class="custom-control-label" for="edit_<?= $row->id ?>"></label>
                    </div>
                  </td>
                  <td class="text-center">
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input switch-access" 
                             id="delete_<?= $row->id ?>" data-id="<?= $row->id ?>" data-field="can_delete" 
                             <?= $row->can_delete ? 'checked' : '' ?> <?= $role_aktif == 'admin' ? 'disabled' : '' ?>>
                      <label class="custom-control-label" for="delete_<?= $row->id ?>"></label>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          
          <?php if($role_aktif == 'admin'): ?>
          <p class="text-muted mt-3 small">
            *Role <strong>Admin</strong> memiliki akses mutlak ke semua modul dan tidak dapat diubah demi keamanan sistem.
          </p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </section>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
$(function() {
  $('.switch-access').change(function() {
    let id = $(this).data('id');
    let field = $(this).data('field');
    let value = $(this).is(':checked') ? 1 : 0;

    $.ajax({
      url: '<?= site_url("akses/update") ?>',
      type: 'POST',
      data: { id: id, field: field, value: value },
      dataType: 'JSON',
      success: function(res) {
        if(res.status) {
          toastr.success('Hak akses diperbarui');
        } else {
          toastr.error('Gagal memperbarui hak akses');
        }
      }
    });
  });
});
</script>
