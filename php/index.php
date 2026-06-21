<?php
// --- CONFIG ---
$API_KEY = "Your_API";   // <-- Replace with your key
$MODEL = "gemini-2.0-flash";

// Function to send request to Gemini
function callGeminiAPI($imagePath, $API_KEY, $MODEL) {
    
    $prompt = "
Extract the handwritten text from this image exactly as it appears.
Do not add any explanations, headings, or formatting.
Return only the raw text, preserving line breaks and spacing.
";

    // Prepare image data
    $imageData = base64_encode(file_get_contents($imagePath));

    // JSON body
    $postData = json_encode([
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt],
                    [
                        "inline_data" => [
                            "mime_type" => "image/jpeg",
                            "data" => $imageData
                        ]
                    ]
                ]
            ]
        ]
    ]);

    // cURL request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/$MODEL:generateContent?key=$API_KEY");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        return "Curl Error: " . curl_error($ch);
    }

    curl_close($ch);

    return json_decode($response, true);
}

// Handle form submission
$extractedText = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["image"])) {
    $fileTmp = $_FILES["image"]["tmp_name"];

    if ($fileTmp) {
        $result = callGeminiAPI($fileTmp, $API_KEY, $MODEL);

        if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
            $extractedText = $result["candidates"][0]["content"]["parts"][0]["text"];
        } else {
            $extractedText = "No text detected or API error.\n\nResponse:\n" . print_r($result, true);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Handwritten Text Extractor</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { padding: 20px; background: #f3f3f3; border-radius: 10px; width: 600px; margin-top: 20px; }
        textarea { width: 100%; height: 300px; padding: 10px; font-size: 15px; }
        .btn { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2>Handwritten Text Extractor</h2>
<p>Upload a handwritten image and extract the exact text.</p>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <br><br>
    <button class="btn" type="submit">Extract Text</button>
</form>

<?php if ($extractedText): ?>
    <div class="box">
        <h3>Extracted Text:</h3>
        <textarea><?php echo htmlspecialchars($extractedText); ?></textarea>
    </div>
<?php endif; ?>

</body>
</html>
