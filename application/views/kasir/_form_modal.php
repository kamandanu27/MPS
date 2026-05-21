<!-- ╔══════════════════════════════════════════════════════╗
     ║  PAYMENT MODAL  —  doBayarKasir                      ║
     ╚══════════════════════════════════════════════════════╝ -->
<div class="modal fade" id="doBayarKasir" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document" style="max-width:440px">
    <div class="modal-content shadow-lg" style="border-radius:18px;overflow:hidden;border:none;">

      <!-- Header -->
      <div style="background:linear-gradient(135deg,#10b981,#059669);padding:18px 22px 16px;color:#fff;">
        <div class="d-flex align-items-center justify-content-between">
          <div>
            <div style="font-size:.75rem;font-weight:600;opacity:.8;letter-spacing:.06em;text-transform:uppercase;margin-bottom:2px">Konfirmasi Transaksi</div>
            <div style="font-size:1.05rem;font-weight:800;letter-spacing:.3px">
              <i class="fas fa-check-circle mr-1"></i> Proses Pembayaran
            </div>
          </div>
          <button type="button" data-dismiss="modal" style="background:rgba(255,255,255,.15);border:none;border-radius:8px;color:#fff;width:32px;height:32px;font-size:1.1rem;display:flex;align-items:center;justify-content:center;cursor:pointer;">
            &times;
          </button>
        </div>
      </div>

      <form id="formBayarkasir">
        <div class="modal-body" style="padding:20px 22px 10px;background:#fff;">

          <!-- Hidden Fields -->
          <input type="hidden" id="no_faktur" name="no_faktur">
          <input type="hidden" id="diskon_clean" name="diskon_clean">
          <input type="hidden" id="metode" name="metode" value="Tunai">

          <!-- Receipt Summary -->
          <div style="background:#f8fafc;border-radius:12px;padding:14px 16px;margin-bottom:16px;border:1px solid #e2e8f0;">
            <div class="d-flex justify-content-between mb-2" style="font-size:.82rem;">
              <span class="text-muted font-weight-bold">No. Faktur</span>
              <strong id="m-invoice" style="color:#3b82f6;letter-spacing:.3px">---</strong>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size:.82rem;">
              <span class="text-muted font-weight-bold">Pelanggan</span>
              <strong id="m-pelanggan" class="text-dark">---</strong>
            </div>
            <hr style="margin:10px 0;border-color:#e2e8f0;">
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-muted font-weight-bold" style="font-size:.85rem;">Grand Total</span>
              <span id="m-grand-total" style="font-size:1.4rem;font-weight:900;color:#10b981;font-variant-numeric:tabular-nums;">Rp 0</span>
            </div>
          </div>

          <!-- Payment Method Tabs -->
          <div style="margin-bottom:14px;">
            <div style="font-size:.73rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.07em;margin-bottom:8px;">Metode Pembayaran</div>
            <div style="display:flex;gap:8px;">
              <button type="button" class="metode-tab-btn active" data-metode="Tunai">
                <i class="fas fa-money-bill-wave mr-1" style="color:#10b981"></i> Tunai
              </button>
              <button type="button" class="metode-tab-btn" data-metode="Transfer">
                <i class="fas fa-university mr-1" style="color:#3b82f6"></i> Transfer
              </button>
              <button type="button" class="metode-tab-btn" data-metode="Kredit">
                <i class="fas fa-file-alt mr-1" style="color:#f59e0b"></i> Kredit
              </button>
            </div>
          </div>

          <!-- Tunai Section -->
          <div id="tunai-section">
            <div style="margin-bottom:10px;">
              <label style="font-size:.78rem;font-weight:700;color:#64748b;margin-bottom:4px;display:block;text-transform:uppercase;letter-spacing:.05em;">
                <i class="fas fa-money-bill-alt mr-1 text-success"></i>Uang Diterima (Rp)
              </label>
              <input type="text" id="uang_diterima" autocomplete="off"
                     style="width:100%;border:2px solid #e2e8f0;border-radius:10px;padding:10px 14px;font-size:1.2rem;font-weight:800;text-align:right;outline:none;transition:all .2s;color:#1e293b;"
                     placeholder="0">
            </div>
            <div style="background:#f0fdf4;border-radius:10px;padding:12px 16px;display:flex;justify-content:space-between;align-items:center;border:1px solid #bbf7d0;">
              <span style="font-size:.82rem;font-weight:700;color:#166534;">Kembalian</span>
              <strong id="m-kembalian" style="font-size:1.1rem;font-weight:900;color:#15803d;font-variant-numeric:tabular-nums;">Rp 0</strong>
            </div>
          </div>

          <!-- Kredit Section -->
          <div id="kredit-section" style="display:none; margin-bottom:10px;">
            <label style="font-size:.78rem;font-weight:700;color:#64748b;margin-bottom:4px;display:block;text-transform:uppercase;letter-spacing:.05em;">
              <i class="far fa-calendar-alt mr-1 text-warning"></i>Tanggal Jatuh Tempo
            </label>
            <input type="date" id="tgl_jatuh_tempo" name="tgl_jatuh_tempo"
                   style="width:100%;border:2px solid #e2e8f0;border-radius:10px;padding:10px 14px;font-size:1.1rem;font-weight:600;outline:none;transition:all .2s;color:#1e293b; background: #fffbeb; border-color: #fde68a;">
          </div>

        </div><!-- /modal-body -->

        <div class="modal-footer" style="background:#f8fafc;padding:14px 22px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
          <button type="button" data-dismiss="modal" style="background:none;border:none;color:#94a3b8;font-weight:600;font-size:.85rem;cursor:pointer;padding:8px 12px;border-radius:8px;transition:all .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='none'">
            Batal
          </button>
          <button type="submit" id="btn-submit-bayar"
                  style="background:linear-gradient(135deg,#10b981,#059669);border:none;border-radius:10px;color:#fff;font-weight:800;font-size:.92rem;padding:11px 28px;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(16,185,129,.3);">
            <i class="fas fa-check-circle mr-1"></i> Simpan Transaksi
          </button>
        </div>

      </form><!-- /formBayarkasir -->
    </div><!-- /modal-content -->
  </div><!-- /modal-dialog -->
</div><!-- /#doBayarKasir -->

<!-- ╔══════════════════════════════════════════════════════╗
     ║  EDIT QTY MODAL  —  modalEdit                        ║
     ╚══════════════════════════════════════════════════════╝ -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <form id="formEditbarang">
      <div class="modal-content shadow-sm" style="border-radius:14px;overflow:hidden;border:none;">
        <div class="modal-header" style="background:#1e293b;border:none;padding:14px 18px;">
          <h6 class="modal-title text-white font-weight-bold m-0"><i class="fas fa-edit mr-1 text-primary"></i>Edit Jumlah</h6>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body py-3 px-4">
          <p id="edit-item-name" class="font-weight-bold text-dark mb-3 small"></p>
          <div class="form-group mb-2">
            <input type="hidden" name="id_modal" id="id_modal">
            <input type="hidden" name="harga_jual_modal" id="harga_jual_modal">
            <label class="small text-muted font-weight-bold">JUMLAH (QTY)</label>
            <input type="number" name="qty_modal" id="qty_modal" class="form-control form-control-lg text-center font-weight-bold" min="1" required>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0 pb-3 px-4">
          <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-primary font-weight-bold px-4"><i class="fas fa-save mr-1"></i>Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<style>
/* Payment method tab buttons */
.metode-tab-btn {
    flex: 1;
    padding: 8px 10px;
    border-radius: 9px;
    border: 2px solid #e2e8f0;
    background: #f8fafc;
    font-size: .8rem;
    font-weight: 700;
    color: #64748b;
    cursor: pointer;
    transition: all .2s;
}
.metode-tab-btn.active {
    border-color: #10b981;
    background: #f0fdf4;
    color: #065f46;
}
.metode-tab-btn[data-metode="Transfer"].active { border-color: #3b82f6; background: #eff6ff; color: #1e40af; }
.metode-tab-btn[data-metode="Kredit"].active   { border-color: #f59e0b; background: #fffbeb; color: #92400e; }

#uang_diterima:focus { border-color: #10b981 !important; box-shadow: 0 0 0 4px rgba(16,185,129,.12); }
</style>