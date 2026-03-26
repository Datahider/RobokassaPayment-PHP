<?php

namespace losthost\RobokassaPayment\Test;

use PHPUnit\Framework\TestCase;
use losthost\RobokassaPayment\PaymentCreator;
use losthost\RobokassaPayment\ReceiptItem;

class PaymentCreatorTest extends TestCase {

    public function testNonReceiptItemThrowsException() {
        $creator = new PaymentCreator(ROBOKASSA_LOGIN, ROBOKASSA_PASSWORD1);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('All receipt items must be instances of ReceiptItem');

        $creator->generateLink(
            990.0,
            'Тест',
            [new \stdClass()], // не ReceiptItem
            [],
            123,
            true
        );
    }
    
    public function testEmptyReceiptThrowsException() {
        $creator = new PaymentCreator(ROBOKASSA_LOGIN, ROBOKASSA_PASSWORD1);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Receipt items cannot be empty');

        $creator->generateLink(
            990.0,
            'Тест',
            [], // не ReceiptItem
            [],
            123,
            true
        );
    }
    

    public function testGenerateLinkWithReceipt() {
        $creator = new PaymentCreator(ROBOKASSA_LOGIN, ROBOKASSA_PASSWORD1);

        $receipt_items = [
            new ReceiptItem('Доступ к системе на 1 год', 990.0, 1, 'none'),
            new ReceiptItem('Дополнительная услуга', 100.0, 1, 'vat20')
        ];

        $link = $creator->generateLink(
            1090.0,
            'Оплата с чеком',
            $receipt_items,
            ['test' => 'value'],
            67890,
            true
        );

        $this->assertStringContainsString('Receipt=', $link);
        $this->assertStringContainsString('SignatureValue=', $link);

        // Проверяем что Receipt закодирован
        parse_str(parse_url($link, PHP_URL_QUERY), $params);
        $this->assertArrayHasKey('Receipt', $params);
        $this->assertNotEmpty($params['Receipt']);
        
        echo "\nСгенерированная ссылка: " . $link . "\n";
        echo "Пожалуйста, проверьте ссылку вручную";
        
    }
    

}
