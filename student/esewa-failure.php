<?php

require_once __DIR__ . '/../config/config.php';

require_student();


$transactionUuid =
    $_GET['transaction_uuid']
    ?? '';


if ($transactionUuid !== '') {

    $stmt = $pdo->prepare("
        UPDATE payments

        SET
            status = 'failed',
            remarks = 'eSewa payment failed or canceled'

        WHERE gateway = 'esewa'

        AND gateway_transaction_id =
            :transaction_uuid

        AND status = 'pending'
    ");

    $stmt->execute([
        ':transaction_uuid' =>
            $transactionUuid
    ]);
}


$_SESSION['error'] =
    'eSewa payment was canceled or failed.';


header('Location: pay-fee.php');
exit;