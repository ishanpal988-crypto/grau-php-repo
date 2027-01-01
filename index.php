<?php
$quickNames = ['Hemit', 'Sujal', 'Nayan', 'Ishan', 'Soham', 'Yash', 'Karan'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Describe a Person</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 20px;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        h2 {
            color: #2d3748;
            margin-bottom: 8px;
        }
        p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 22px;
        }
        label {
            display: block;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
            margin-bottom: 14px;
        }
        input[type="text"]:focus {
            border-color: #667eea;
        }
        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-bottom: 20px;
        }
        .chip {
            border: 1px solid #cbd5e0;
            background: #f7fafc;
            color: #2d3748;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        .chip:hover {
            background: #667eea;
            color: #ffffff;
            border-color: #667eea;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }
        button[type="submit"]:hover { opacity: 0.92; }
        button[type="submit"]:active { transform: scale(0.98); }
    </style>
</head>
<body>
    <div class="card">
        <h2>Describe a Person</h2>
        <p>Enter a name or pick one below to see the result.</p>

        <form method="POST" action="result.php">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. Karan" required>

            <div class="chips">
                <?php foreach ($quickNames as $quickName): ?>
                    <button type="button" class="chip" data-name="<?= htmlspecialchars($quickName, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($quickName, ENT_QUOTES, 'UTF-8') ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <button type="submit">Check Result</button>
        </form>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        document.querySelectorAll('.chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                nameInput.value = chip.dataset.name;
                nameInput.focus();
            });
        });
    </script>
</body>
</html>