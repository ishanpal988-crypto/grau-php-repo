<?php
$name = trim($_POST['name'] ?? '');

if ($name === '') {
    header('Location: index.php');
    exit;
}

$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$key = strtolower(preg_replace('/\s+/', ' ', $name));

$profiles = [
    'hemit' => [
        'sentence' => "{$safeName} is a <span class=\"highlight\">tharki</span> person.",
        'badge'    => 'Special Result',
        'gradient' => 'linear-gradient(135deg, #ff416c, #ff4b2b)',
        'color'    => '#e53e3e',
        'badgeBg'  => '#ff416c',
    ],
    'sujal' => [
        'sentence' => "{$safeName} is <span class=\"highlight\">anna</span>.",
        'badge'    => 'Anna Alert',
        'gradient' => 'linear-gradient(135deg, #f7971e, #ffd200)',
        'color'    => '#b45309',
        'badgeBg'  => '#d97706',
    ],
    'nayan' => [
        'sentence' => "{$safeName} is <span class=\"highlight\">lazy Niga</span>.",
        'badge'    => 'Chill Mode',
        'gradient' => 'linear-gradient(135deg, #4b6cb7, #182848)',
        'color'    => '#3730a3',
        'badgeBg'  => '#4b6cb7',
    ],
    'ishan' => [
        'sentence' => "{$safeName} is <span class=\"highlight\">good &amp; humble</span>.",
        'badge'    => 'Respect',
        'gradient' => 'linear-gradient(135deg, #667eea, #764ba2)',
        'color'    => '#5b21b6',
        'badgeBg'  => '#667eea',
    ],
    'soham' => [
        'sentence' => "{$safeName} is <span class=\"highlight\">small Nigga</span>.",
        'badge'    => 'Mini Mode',
        'gradient' => 'linear-gradient(135deg, #00b4db, #0083b0)',
        'color'    => '#0369a1',
        'badgeBg'  => '#0083b0',
    ],
    'yash' => [
        'sentence' => "{$safeName} is <span class=\"highlight\">tharki</span>.",
        'badge'    => 'Mini Mode',
        'gradient' => 'linear-gradient(135deg, #00b4db, #0083b0)',
        'color'    => '#03a11b',
        'badgeBg'  => '#0083b0',
    ],
    'karan' => [
        'sentence'  => "{$safeName} is <span class=\"highlight\">50 rs only</span>.",
        'paragraph' => "{$safeName} is also trying to break the Bonnie Blue 1,500 men record—budget edition, still stuck on the ₹50 tier.",
        'badge'     => 'Mini Mode',
        'gradient'  => 'linear-gradient(135deg, #00b4db, #0083b0)',
        'color'     => '#03a11b',
        'badgeBg'   => '#0083b0',
    ],
    'shayam sunder' => [
        'sentence'  => "{$safeName} is <span class=\"highlight\">bat bat pa gayan dana wala person</span>.",
        'badge'     => 'Mini Mode',
        'gradient'  => 'linear-gradient(135deg, #00b4db, #0083b0)',
        'color'     => '#03a11b',
        'badgeBg'   => '#0083b0',
    ],
];

$result = $profiles[$key] ?? [
    'sentence' => "{$safeName} is a <span class=\"highlight\">good</span> person.",
    'badge'    => 'Result',
    'gradient' => 'linear-gradient(135deg, #11998e, #38ef7d)',
    'color'    => '#0f766e',
    'badgeBg'  => '#11998e',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result - <?= $safeName ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
                            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: <?= $result['gradient'] ?>;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            padding: 36px 32px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 18px;
            color: #ffffff;
            background: <?= $result['badgeBg'] ?>;
        }
        h1 {
            color: #2d3748;
            font-size: 26px;
            margin-bottom: 14px;
            line-height: 1.4;
        }
        .description {
            color: #4a5568;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .highlight {
            color: <?= $result['color'] ?>;
        }
        a.btn {
            display: inline-block;
            padding: 12px 24px;
            background: #2d3748;
            color: #ffffff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            transition: opacity 0.2s;
        }
        a.btn:hover { opacity: 0.88; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge"><?= $result['badge'] ?></div>
        <h1><?= $result['sentence'] ?></h1>
        <?php if (!empty($result['paragraph'])): ?>
            <p class="description"><?= $result['paragraph'] ?></p>
        <?php endif; ?>
        <a href="index.php" class="btn">← Try Another Name</a>
    </div>
</body>
</html>