<?php
session_start();
header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents("php://input"), true);

$wallet = $input['wallet'] ?? '';
$message = $input['message'] ?? '';
$signatureArray = $input['signature'] ?? [];

if (!$wallet || !$message || !$signatureArray) {
    echo json_encode(['access' => false]);
    exit;
}

// ===== CONFIG =====
$TOKEN_MINT = "6uhPp5N311fFUsHWdrY3YbBxCNbmEjrKNx2BSEAdpump"; // Your SPL token
$MINIMUM_REQUIRED = 1;
$SOLANA_RPC = "https://api.mainnet-beta.solana.com";

// ===== Verify Signature =====
$signature = pack("C*", ...$signatureArray);
$publicKey = base58_decode($wallet);

if (!sodium_crypto_sign_verify_detached($signature, $message, $publicKey)) {
    echo json_encode(['access' => false]);
    exit;
}

// ===== Check SPL Token Balance =====
$request = [
    "jsonrpc" => "2.0",
    "id" => 1,
    "method" => "getTokenAccountsByOwner",
    "params" => [
        $wallet,
        ["mint" => $TOKEN_MINT],
        ["encoding" => "jsonParsed"]
    ]
];

$ch = curl_init($SOLANA_RPC);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

$balance = 0;
if (!empty($data['result']['value'])) {
    foreach ($data['result']['value'] as $account) {
        $balance += $account['account']['data']['parsed']['info']['tokenAmount']['uiAmount'];
    }
}

if ($balance >= $MINIMUM_REQUIRED) {
    // ✅ Wallet verified
    $_SESSION['verified'] = true;
    $_SESSION['wallet'] = $wallet;
    echo json_encode(['access' => true]);
} else {
    $_SESSION['verified'] = false;
    echo json_encode(['access' => false]);
}

// ===== Base58 Decode Function =====
function base58_decode($input) {
    $alphabet = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
    $base = strlen($alphabet);
    $decoded = gmp_init(0);

    for ($i = 0; $i < strlen($input); $i++) {
        $decoded = gmp_add(
            gmp_mul($decoded, $base),
            strpos($alphabet, $input[$i])
        );
    }

    $hex = gmp_strval($decoded, 16);
    return hex2bin(str_pad($hex, strlen($hex) + strlen($hex) % 2, '0', STR_PAD_LEFT));
}
