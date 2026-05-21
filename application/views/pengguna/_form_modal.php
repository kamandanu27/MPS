<div class="modal fade" id="modalPengguna" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formPengguna">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Pengguna</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="id">
          <div class="form-group">
            <label>Nama Pengguna</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control" autocomplete="new-password">
          </div>

          <div class="form-group">
            <label>Role</label>
            <select name="role" id="role" class="form-control" required>
              <option value="kasir">Kasir</option>
              <option value="admin">Admin</option>
              <option value="manager">Manager</option>
            </select>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status" id="status" class="form-control" required>
              <option value="1">Aktif</option>
              <option value="2">Tidak Aktif</option>
            </select>
          </div>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
