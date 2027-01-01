# Name Profile Card Generator (PHP)

A lightweight PHP script that accepts a name via `POST`, normalizes casing and whitespace, matches it against a predefined profiles array (with a default fallback), and renders a styled result card with an option to return to `index.php`.

## Features

- **Input validation & redirect:** Trims `$_POST['name']` and redirects to `index.php` if empty.
- **XSS protection:** Escapes user input with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Case & spacing normalization:** Converts names to lowercase and collapses repeated whitespace using `preg_replace('/\s+/', ' ', $name)`.
- **Dynamic card theming:** Per-profile badge text, gradient background, highlight color, optional description paragraph, and default fallback profile.

## Project Structure

```text
.
├── index.php    # Form submitting `name` via POST
├── result.php   # The PHP script from this project
└── README.md
```

## Requirements

- PHP 7.4+ (uses null coalescing `??` and short array syntax `[]`)
- A local or hosted web server (Apache, Nginx, or PHP built-in server)

## Setup & Run

1. Place `result.php` and your `index.php` form in the same web root directory.
2. Start the PHP built-in server:

   ```bash
   php -S localhost:8000
   ```

3. Open `http://localhost:8000/index.php` in your browser and submit a name.

## Example `index.php`

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Name</title>
</head>
<body>
    <form action="result.php" method="POST">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" required>
        <button type="submit">Check</button>
    </form>
</body>
</html>
```

## Adding or Editing Profiles

Update the `$profiles` array in `result.php` using lowercase, single-spaced keys:

```php
'example name' => [
    'sentence'  => "{$safeName} is a <span class=\"highlight\">custom</span> entry.",
    'paragraph' => 'Optional secondary text.',
    'badge'     => 'Custom',
    'gradient'  => 'linear-gradient(135deg, #11998e, #38ef7d)',
    'color'     => '#0f766e',
    'badgeBg'   => '#11998e',
],
```

## Notes

- Because `header('Location: index.php');` runs before any HTML output, keep `result.php` free of leading whitespace or output before the opening `<?php` tag.
