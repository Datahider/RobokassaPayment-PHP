<?php

namespace losthost\RobokassaPayment;

class PaymentCreator extends PaymentBase {

    public function __construct(string $shop_id, string $password1) {
        parent::__construct($shop_id, $password1);
    }

    public function generateLink(
        float $amount,
        string $description,
        array $receipt_items = [],
        array $shp_params = [],
        int $inv_id = 0,
        bool $is_test = false
    ): string {

        $params = [
            'MerchantLogin' => $this->shop_id,
            'OutSum' => $amount,
            'InvId' => $inv_id,
            'Description' => $description,
            'IsTest' => $is_test ? 1 : 0
        ];

        if (empty($receipt_items)) {
            throw new \InvalidArgumentException('Receipt items cannot be empty');
        }

        $receipt_array = ['items' => []];
        foreach ($receipt_items as $item) {
            if (!$item instanceof ReceiptItem) {
                throw new \InvalidArgumentException(
                    'All receipt items must be instances of ReceiptItem'
                );
            }
            $receipt_array['items'][] = $item->toArray();
        }

        $params['Receipt'] = $this->encodeReceipt($receipt_array);

        // Добавляем Shp_ параметры
        foreach ($shp_params as $key => $value) {
            $params["Shp_$key"] = $value;
        }

        $params['SignatureValue'] = $this->generateSignature($params);

        // Формируем URL
        $query_string = http_build_query($params);
        return "https://auth.robokassa.ru/Merchant/Index.aspx?$query_string";
    }

    #[\Override]
    protected function generateSignature(array $params): string {
        $shp_params = $this->sortShpParams($params);

        $signature_string = "{$this->shop_id}:{$params['OutSum']}:{$params['InvId']}";

        if (isset($params['Receipt'])) {
            $signature_string .= ":{$params['Receipt']}";
        }

        $signature_string .= ":{$this->password}";

        foreach ($shp_params as $key => $value) {
            $signature_string .= ":{$key}={$value}";
        }

        return strtoupper(md5($signature_string));
    }
}
