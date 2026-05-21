/**
 * QZ Tray Helper for SIKASIR
 * Manages connection and printing configurations.
 */
var qzHelper = (function () {

    // ==========================================
    // SECURITY SETUP (REQUIRED BY OFFICIAL QZ)
    // ==========================================
    qz.security.setCertificatePromise(function (resolve, reject) {
        fetch(base_url + "digital-certificate.txt?v=" + new Date().getTime())
            .then(res => res.text())
            .then(resolve)
            .catch(reject);
    });

    qz.security.setSignaturePromise(function (toSign) {
        return function (resolve, reject) {
            fetch(base_url + "sign.php", {
                method: "POST",
                body: toSign
            })
                .then(res => res.text())
                .then(resolve)
                .catch(reject);
        };
    });

    qz.security.setSignatureAlgorithm("SHA512"); // Force QZ to use SHA512 to match the updated sign.php

    function connect() {
        if (qz.websocket.isActive()) {
            return Promise.resolve();
        }

        // Try both localhost and common network names
        var options = {
            host: ['localhost', location.hostname],
            retries: 0
        };

        return qz.websocket.connect(options).catch(function (err) {
            Swal.fire({
                icon: 'error',
                title: 'QZ Tray Tidak Terdeteksi',
                text: 'Pastikan aplikasi QZ Tray sudah dijalankan di komputer ini.',
                footer: '<a href="https://qz.io/download/" target="_blank">Download QZ Tray</a>'
            });
            throw err;
        });
    }

    function printHTML(printerName, htmlData, options) {
        console.log("QZ Preparing to print to:", printerName || "Default");

        // Configuration optimized for 80mm POS-80
        var configOptions = {
            size: { width: 80, height: 297 }, // 80mm width
            units: 'mm',
            colorType: 'grayscale',
            interpolation: 'nearest-neighbor',
            margins: 0,
            encoding: 'GB18030' // Crucial for many Indonesian POS printers
        };

        // Merge custom options if any
        if (options) {
            for (var key in options) {
                configOptions[key] = options[key];
            }
        }

        var config = qz.configs.create(printerName, configOptions);

        var data = [{
            type: 'pixel',
            format: 'html',
            flavor: 'plain',
            data: htmlData
        }];

        return qz.print(config, data);
    }

    function findPrinter(name) {
        console.log("QZ Finding printer containing:", name);
        if (!name) return Promise.resolve(null);

        return qz.printers.find(name).then(function (found) {
            console.log("QZ Printer found:", found);
            return found;
        });
    }

    function printRaw(printerName, rawData, options) {
        console.log("QZ Preparing raw print to:", printerName || "Default");

        var configOptions = {
            encoding: 'GB18030'
        };

        if (options) {
            for (var key in options) {
                configOptions[key] = options[key];
            }
        }

        var config = qz.configs.create(printerName, configOptions);

        // QZ expects an array of strings/hex for raw
        return qz.print(config, rawData);
    }

    return {
        connect: connect,
        printHTML: printHTML,
        printRaw: printRaw,
        findPrinter: findPrinter
    };

})();
