<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 3
declare(strict_types=1);

require __DIR__ . '/Network.php';
require __DIR__ . '/PaymentMethod.php';
require __DIR__ . '/MobileMoney.php';
require __DIR__ . '/CardPayment.php';
require __DIR__ . '/CashPayment.php';
require __DIR__ . '/BankTransfer.php';
require __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
