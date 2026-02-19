<?php
// Replace with your PayMongo Secret Key
$secretKey = "sk_test_9w5cwCD5VKQPUYuX6xYSRdY9";

// 1. Collect amount (Default to 100 if empty, PayMongo minimum)
$userInput = isset($_POST['amount']) ? $_POST['amount'] : 100;
$amount = $userInput * 100; 

// 2. Prepare Payload
$data = [
    "data" => [
        "attributes" => [
            "amount"      => $amount,
            "currency"    => "PHP",
            "description" => "App Payment",
            "remarks"     => "Kodular Transaction"
        ]
    ]
];

// 3. Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/links");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($secretKey . ":")
]);

// Bypass SSL for local testing if needed
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
curl_close($ch);

$response = json_decode($result, true);

// 4. THE REDIRECT LOGIC
if (isset($response['data']['attributes']['checkout_url'])) {
    $url = $response['data']['attributes']['checkout_url'];
    
    // Redirect the browser to PayMongo
    header("Location: " . $url);
    exit(); 
} else {
    // Only echo if there is an error
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Could not create link", "details" => $response]);
}
?>