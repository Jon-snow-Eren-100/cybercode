<?php

$apiKey = "AIzaSyBtc2CjfF-qajo-_CuCkljQqQdtWyORKWg";

if(isset($_POST['message'])){

    $message = $_POST['message'];
    sleep(1);
    $data = [
        "contents" => [
            [
                "parts" => [
                    [
                        "text" => "You are a coding assistant. Give explanation and example code.\n\nUser Question: " . $message
                    ]
                ]
            ]
        ]
    ];

    // ✅ Using YOUR available model
    $url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    // Local SSL Fix
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);

    if($response === false){
        echo json_encode(["error" => curl_error($ch)]);
        curl_close($ch);
        exit;
    }

    curl_close($ch);

    echo $response;
}
?>