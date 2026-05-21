/**
 * Common Printing functions for SIKASIR
 */

window.cetakFaktur = function (nofaktur, jenis) {
    window.open(base_url + "cetak/faktur/" + nofaktur + "/" + jenis, "_blank", "width=800,height=600");
};

window.cetakFakturQZ = function (nofaktur, jenis) {
    Swal.fire({
        title: 'Menyiapkan Printer...',
        text: 'Sedang menghubungkan ke QZ Tray',
        allowOutsideClick: false,
        showCancelButton: true,
        cancelButtonText: 'Batal',
        didOpen: () => {
            Swal.showLoading();
        }
    });

    qzHelper.connect().then(() => {
        Swal.update({ text: 'Mengambil data struk...' });

        // Fetch JSON data for sharp raw printing
        return $.get(base_url + "cetak/faktur_data/" + nofaktur);
    }).then((res) => {
        if (!res.status) throw new Error(res.message || "Gagal mengambil data");

        const p = res.pengaturan;
        const ukuran = p.ukuran_printer || '58';
        const namaPrinter = p.nama_printer || 'POS-' + ukuran;

        Swal.update({ text: 'Menyiapkan perintah ESC/POS...' });

        // Build the raw ESC/POS commands
        let rawData;
        if (ukuran === '58') {
            rawData = buildRawEscPos58(res);
        } else {
            rawData = buildRawEscPos80(res);
        }

        Swal.update({ text: 'Mengirim ke printer ' + namaPrinter + '...' });

        // 1. Try to find the printer specified in settings
        return qzHelper.findPrinter(namaPrinter).then((found) => {
            return qzHelper.printRaw(found, rawData);
        }).catch((err) => {
            // 2. If not found, try common names for thermal printers
            console.warn("Printer " + namaPrinter + " tidak ditemukan, mencoba nama alternatif...");
            return qz.printers.find().then(printers => {
                let altPrinter = printers.find(p => 
                    p.toLowerCase().includes('pos') || 
                    p.toLowerCase().includes('thermal') || 
                    p.toLowerCase().includes('bluetooth') || 
                    p.toLowerCase().includes('rp80') ||
                    p.toLowerCase().includes('xp-80')
                );
                
                if (altPrinter) {
                    console.log("Menggunakan printer alternatif:", altPrinter);
                    return qzHelper.printRaw(altPrinter, rawData);
                }
                
                // 3. Last resort: Default printer
                console.warn("Printer alternatif tidak ditemukan, mencoba Default.");
                return qzHelper.printRaw(null, rawData);
            });
        });
    }).then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Struk berhasil dicetak',
            timer: 2000,
            showConfirmButton: false
        });
    }).catch((err) => {
        console.error("Print Error:", err);
        let errorMsg = err.message || err;
        if (typeof err === 'object' && !err.message) {
            errorMsg = JSON.stringify(err);
        }
        
        Swal.fire({
            icon: 'error',
            title: 'Gagal Mencetak',
            text: 'Terjadi kesalahan: ' + errorMsg,
            footer: '<small class="text-muted">Tip: Pastikan nama printer di Control Panel mengandung kata "POS" atau "Thermal"</small>'
        });
    });
};

/**
 * Formatter for 80mm ESC/POS (Approx 42 chars wide)
 */
function buildRawEscPos80(data) {
    const p = data.pengaturan;
    const j = data.penjualan;
    const d = data.detail;
    const k = data.kasir;

    let esc = [];

    // 1. Initialize
    esc.push('\x1B\x40');

    // Kick Cash Drawer (Pin 2 & Pin 5)
    esc.push('\x1B\x70\x00\x19\xFA');
    esc.push('\x1B\x70\x01\x19\xFA');

    // 2. Header (Center)
    esc.push('\x1B\x61\x01'); // Center
    esc.push('\x1D\x21\x11'); // Double text size (Width + Height)
    esc.push('\x1B\x45\x01'); // Bold On
    esc.push(p.nama_toko.toUpperCase() + '\n');
    esc.push('\x1D\x21\x00'); // Back to normal size
    esc.push('\x1B\x45\x00'); // Bold Off
    esc.push(p.alamat + '\n');
    esc.push('Telp: ' + p.telp + '\n');
    esc.push('\x1B\x61\x00'); // Left

    esc.push('------------------------------------------------\n');

    // 3. Info
    esc.push('Faktur : ' + j.no_faktur + '\n');
    esc.push('Tanggal: ' + formatDateTime(j.tgl) + '\n');
    esc.push('Kasir  : ' + k + '\n');
    esc.push('Cust   : ' + (j.nama_pelanggan || 'Umum') + '\n');

    esc.push('------------------------------------------------\n');

    // 4. Items
    let subtotal = 0;
    d.forEach(item => {
        let sub = parseFloat(item.harga) * parseFloat(item.qty);
        subtotal += sub;

        // Item Name (Full Row)
        esc.push(item.nama_barang.toUpperCase() + '\n');

        // Qty x Price     Total (Right Aligned)
        let qtyStr = item.qty + ' ' + (item.satuan || '');
        let priceStr = formatRupiah(item.harga);
        let totalStr = formatRupiah(sub);

        // Combine with padding
        let leftPart = '  ' + qtyStr + ' x ' + priceStr;
        let rightPart = totalStr;
        let spaces = 48 - leftPart.length - rightPart.length;
        if (spaces < 1) spaces = 1;

        esc.push(leftPart + ' '.repeat(spaces) + rightPart + '\n');
    });

    esc.push('------------------------------------------------\n');

    // 5. Footer / Totals (Neatly Aligned Left & Right)
    esc.push('\x1B\x61\x00'); // Align Left (then use padding for right)

    esc.push(formatRow('Subtotal', formatRupiah(subtotal), 48));
    esc.push(formatRow('Diskon', formatRupiah(j.diskon || 0), 48));

    esc.push('\x1B\x45\x01'); // Bold Total
    esc.push('\x1D\x21\x01'); // Double height for Total
    let totalAfterDiscount = subtotal - parseFloat(j.diskon || 0);
    esc.push(formatRow('TOTAL', formatRupiah(totalAfterDiscount), 48));
    esc.push('\x1D\x21\x00'); // Normal size
    esc.push('\x1B\x45\x00'); // Bold Off

    if (j.metode != 'Kredit') {
        let bayar = parseFloat(j.bayar || j.total || 0);
        if (bayar == 0) bayar = totalAfterDiscount + parseFloat(j.kembali || 0);

        esc.push(formatRow('Tunai', formatRupiah(bayar), 48));
        esc.push(formatRow('Kembali', formatRupiah(j.kembali || 0), 48));
    } else {
        esc.push(formatRow('Sisa Tagihan', formatRupiah(j.hutang_sisa || 0), 48));
        if (j.tgl_jatuh_tempo) esc.push(formatRow('Jatuh Tempo', j.tgl_jatuh_tempo, 48));
    }

    esc.push('\x1B\x61\x01'); // Back to center
    esc.push('------------------------------------------------\n');
    esc.push('Terima kasih atas kunjungan Anda\n');
    esc.push('Barang yang sudah dibeli\n');
    esc.push('tidak dapat ditukar/dikembalikan\n');
    esc.push('\n\n\n\n');

    // 6. Cut
    esc.push('\x1D\x56\x41'); // Cut command

    return esc;
}

/**
 * Formatter for 58mm ESC/POS (Approx 32 chars wide)
 */
function buildRawEscPos58(data) {
    const p = data.pengaturan;
    const j = data.penjualan;
    const d = data.detail;
    const k = data.kasir;

    let esc = [];

    // 1. Initialize
    esc.push('\x1B\x40');

    // Kick Cash Drawer (Pin 2 & Pin 5)
    esc.push('\x1B\x70\x00\x19\xFA');
    esc.push('\x1B\x70\x01\x19\xFA');

    // 2. Header (Center)
    esc.push('\x1B\x6A\x40'); // Reverse feed 64 dots to pull paper back (Reduce top margin)
    esc.push('\x1B\x33\x1E'); // Set line spacing to 30 dots (Standard)
    esc.push('\x1B\x61\x01'); // Center
    esc.push('\x1D\x21\x11'); // Double text size (Width + Height)
    esc.push('\x1B\x45\x01'); // Bold On
    
    let namaToko = p.nama_toko.toUpperCase().replace(/@/g, '');
    esc.push(namaToko + '\n');
    
    esc.push('\x1D\x21\x00'); // Back to normal size
    esc.push('\x1B\x45\x00'); // Bold Off
    esc.push(p.alamat + '\n');
    esc.push('Telp: ' + p.telp + '\n');
    esc.push('\x1B\x33\x3C'); // Reset line spacing to default (approx 60 dots or 1/6 inch)
    esc.push('\x1B\x61\x00'); // Left

    esc.push('--------------------------------\n');

    // 3. Info
    esc.push('Faktur : ' + j.no_faktur + '\n');
    esc.push('Tanggal: ' + formatDateTime(j.tgl) + '\n');
    esc.push('Kasir  : ' + k + '\n');
    esc.push('Cust   : ' + (j.nama_pelanggan || 'Umum') + '\n');

    esc.push('--------------------------------\n');

    // 4. Items
    let subtotal = 0;
    d.forEach(item => {
        let sub = parseFloat(item.harga) * parseFloat(item.qty);
        subtotal += sub;

        // Item Name (Full Row)
        esc.push(item.nama_barang.toUpperCase() + '\n');

        // Qty x Price     Total (Right Aligned, 32 chars width)
        let qtyStr = item.qty + ' ' + (item.satuan || '');
        let priceStr = formatRupiah(item.harga);
        let totalStr = formatRupiah(sub);

        // Combine with padding
        let leftPart = '  ' + qtyStr + ' x ' + priceStr;
        let rightPart = totalStr;
        let spaces = 32 - leftPart.length - rightPart.length;
        if (spaces < 1) spaces = 1;

        esc.push(leftPart + ' '.repeat(spaces) + rightPart + '\n');
    });

    esc.push('--------------------------------\n');

    // 5. Footer / Totals (Neatly Aligned Left & Right, 32 chars width)
    esc.push('\x1B\x61\x00'); // Align Left (then use padding for right)

    esc.push(formatRow('Subtotal', formatRupiah(subtotal), 32));
    esc.push(formatRow('Diskon', formatRupiah(j.diskon || 0), 32));

    esc.push('\x1B\x45\x01'); // Bold Total
    let totalAfterDiscount = subtotal - parseFloat(j.diskon || 0);
    esc.push(formatRow('TOTAL', formatRupiah(totalAfterDiscount), 32));
    esc.push('\x1B\x45\x00'); // Bold Off

    if (j.metode != 'Kredit') {
        let bayar = parseFloat(j.bayar || j.total || 0);
        if (bayar == 0) bayar = totalAfterDiscount + parseFloat(j.kembali || 0);

        esc.push(formatRow('Tunai', formatRupiah(bayar), 32));
        esc.push(formatRow('Kembali', formatRupiah(j.kembali || 0), 32));
    } else {
        esc.push(formatRow('Sisa Tag.', formatRupiah(j.hutang_sisa || 0), 32));
        if (j.tgl_jatuh_tempo) esc.push(formatRow('Jatuh Tmp', j.tgl_jatuh_tempo, 32));
    }

    esc.push('\x1B\x61\x01'); // Back to center
    esc.push('--------------------------------\n');
    esc.push('Terima kasih atas kunjungannya\n');
    esc.push('Barang yang sudah dibeli\n');
    esc.push('tidak dapat ditukar\n');
    esc.push('\n\n\n\n\n\n');

    // 6. Cut
    esc.push('\x1D\x56\x41'); // Cut command

    return esc;
}


/** Utility Functions for Formatting **/
function formatRow(label, value, width = 42) {
    let spaces = width - label.length - value.length;
    if (spaces < 1) spaces = 1;
    return label + ' '.repeat(spaces) + value + '\n';
}

function formatRupiah(num) {
    return Number(num).toLocaleString('id-ID');
}

function formatDateTime(dateStr) {
    const d = new Date(dateStr);
    const day = String(d.getDate()).padStart(2, '0');
    const mon = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"][d.getMonth()];
    const year = d.getFullYear();
    const hour = String(new Date().getHours()).padStart(2, '0');
    const min = String(new Date().getMinutes()).padStart(2, '0');
    return `${day} ${mon} ${year} ${hour}:${min}`;
}
