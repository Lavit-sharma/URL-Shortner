<?php
require_once __DIR__ . '/UrlController.php';
$controller = new UrlController();
$short_url = '';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $long_url = $_POST['long_url'] ?? '';
    $result = $controller->shorten($long_url);
    $short_url = $result['short_url'] ?? '';
}
if ($method === 'GET' && isset($_GET['u'])) {
    $controller->redirect($_GET['u']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>URL Shortener</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 400px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            margin-bottom: 15px;
            font-size: 14px;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #4facfe;
        }
        button {
            background: #4facfe;
            color: #fff;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }
        button:hover {
            background: #00c6ff;
        }
        .result {
            margin-top: 20px;
            background: #f4f9ff;
            padding: 15px;
            border: 1px solid #cce5ff;
            border-radius: 8px;
            word-wrap: break-word;
        }
        .result a {
            color: #007bff;
            font-weight: bold;
            text-decoration: none;
        }
        .result a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>URL Shortener</h2>
        <form method="POST" action="index.php">
            <input type="text" name="long_url" placeholder="Enter long URL..." required>
            <button type="submit">Shorten</button>
        </form>

        <?php if (!empty($short_url)) : ?>
            <div class="result">
                Short URL: <br>
                <a href="<?= $short_url ?>" target="_blank"><?= $short_url ?></a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
