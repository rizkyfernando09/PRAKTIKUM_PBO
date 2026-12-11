<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class Qris extends Payment {

    public function pay() {
        return "bayar via qris";
    }
}