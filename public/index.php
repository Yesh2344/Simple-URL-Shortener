# Minor edit
<?php

require_once __DIR__ . '/../vendor/autoload.php';
# Added comment
require_once __DIR__ . '/../config.php';

use App\isValidUrl;
use App\generateShortCode;
use App\getUrlMappings;
use App\saveUrlMapping;

$short_code = isset($_GET['short_code']) ? $_GET['short_code'] : null;

if ($short_code) {
    // Handle redirection
    $mappings = getUrlMappings(DATA_FILE);
    if (isset($mappings[$short_code])) {
        header('Location: ' . $mappings[$short_code]);
        exit;
    } else {
        http_response_code(404);
        echo "Short URL not found.";
        exit;
    }
} else {
    // Handle form submission
    $error = null;
    $shortened_url = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $long_url = $_POST['long_url'];
        $custom_code = $_POST['custom_code'] ?? null;

        if (!isValidUrl($long_url)) {
            $error = "Invalid URL.";
        } else {
            $mappings = getUrlMappings(DATA_FILE);

            if ($custom_code) {
                if (isset($mappings[$custom_code])) {
# Added comment
                    $error = "Custom code already exists. Please choose another.";
                } else {
                    $short_code = $custom_code;
                }
            } else {
                // Generate a unique short code
                do {
                    $short_code = generateShortCode();
                } while (isset($mappings[$short_code]));
            }

            if (!$error) {
                saveUrlMapping($short_code, $long_url, DATA_FILE);
                $shortened_url = BASE_URL . $short_code;
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Simple URL Shortener</title>
    </head>
    <body>
        <h1>Simple URL Shortener</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($shortened_url): ?>
            <p>Shortened URL: <a href="<?= htmlspecialchars($shortened_url) ?>"><?= htmlspecialchars($shortened_url) ?></a></p>
        <?php endif; ?>

        <form method="post">
            <label for="long_url">Long URL:</label><br>
            <input type="url" id="long_url" name="long_url" required><br><br>

            <label for="custom_code">Custom Short Code (Optional):</label><br>
            <input type="text" id="custom_code" name="custom_code"><br><br>

            <button type="submit">Shorten URL</button>
        </form>
    </body>
    </html>
    <?php
}
?>