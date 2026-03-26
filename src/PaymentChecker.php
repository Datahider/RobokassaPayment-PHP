<?php

namespace losthost\RobokassaPayment;

class PaymentChecker extends PaymentBase {

    private float $amount;
    private int $inv_id;
    private array $shp_params = [];

    public function __construct(string $shop_id, string $password2) {
        parent::__construct($shop_id, $password2);
    }

    public function validate(array $params): bool {
        // Сохраняем параметры
        $this->amount = (float)($params['OutSum'] ?? 0);
        $this->inv_id = (int)($params['InvId'] ?? 0);

        // Извлекаем Shp_ параметры
        foreach ($params as $key => $value) {
            if (strpos($key, 'Shp_') === 0) {
                $this->shp_params[substr($key, 4)] = $value;
            }
        }

        // Проверяем подпись
        $received_signature = $params['SignatureValue'] ?? '';
        unset($params['SignatureValue']);

        $calculated_signature = $this->generateSignature($params);

        return hash_equals($received_signature, $calculated_signature);
    }

    public function getAmount(): float {
        return $this->amount;
    }

    public function getInvId(): int {
        return $this->inv_id;
    }

    public function getShp(string $key): ?string {
        return $this->shp_params[$key] ?? null;
    }

    public function getShpParams(): array {
        return $this->shp_params;
    }

    public function hasShp(string $key): bool {
        return isset($this->shp_params[$key]);
    }

    #[\Override]
    protected function generateSignature(array $params): string {
        $shp_params = $this->sortShpParams($params);

        $signature_string = "{$params['OutSum']}:{$params['InvId']}:{$this->password}";

        foreach ($shp_params as $key => $value) {
            $signature_string .= ":{$key}={$value}";
        }

        return strtoupper(md5($signature_string));
    }
}
