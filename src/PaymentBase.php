<?php

namespace losthost\RobokassaPayment;

abstract class PaymentBase {

    protected string $shop_id;
    protected string $password;

    public function __construct(string $shop_id, string $password) {
        $this->shop_id = $shop_id;
        $this->password = $password;
    }

    abstract protected function generateSignature(array $params): string;

    protected function encodeReceipt(array $receipt): string {
        $receipt_json = json_encode($receipt, JSON_UNESCAPED_UNICODE);
        return urlencode(urlencode($receipt_json));
    }

    protected function sortShpParams(array $params): array {
        $shp_params = [];
        foreach ($params as $key => $value) {
            if (strpos($key, 'Shp_') === 0) {
                $shp_params[$key] = $value;
            }
        }
        ksort($shp_params);
        return $shp_params;
    }
}
