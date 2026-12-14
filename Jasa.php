<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa {

    use Produk;

    public function payment($payment) {
        return $payment->pay();

        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "hanya bisa va dan qris"
        };

    }

}