<?php
// Handle form submission
$errors = [];
$data = [
    'firstname' => '',
    'lastname' => '',
    'email' => '',
    'mobile' => '',
    'password' => '',
    'gender' => '',
    'terms' => 0,
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Trim and sanitize input
    $data['firstname'] = trim($_POST['firstname'] ?? '');
    $data['lastname']  = trim($_POST['lastname'] ?? '');
    $data['email']     = trim($_POST['email'] ?? '');
    $data['mobile']    = trim($_POST['mobile'] ?? '');
    $data['password']  = trim($_POST['password'] ?? '');
    $data['gender']    = $_POST['gender'] ?? '';
    $data['terms']     = isset($_POST['terms']) ? 1 : 0;

    // Validation
    if (empty($data['firstname']) || !preg_match("/^[a-zA-Z]+$/", $data['firstname'])) {
        $errors['firstname'] = "Enter a valid first name (letters only)";
    }
    if (empty($data['lastname']) || !preg_match("/^[a-zA-Z]+$/", $data['lastname'])) {
        $errors['lastname'] = "Enter a valid last name (letters only)";
    }
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email address";
    }
    if (empty($data['mobile']) || !preg_match("/^[0-9]{10}$/", $data['mobile'])) {
        $errors['mobile'] = "Enter a valid 10-digit mobile number";
    }
    if (empty($data['password']) || strlen($data['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }
    if (empty($data['gender'])) {
        $errors['gender'] = "Please select a gender";
    }
    if (!$data['terms']) {
        $errors['terms'] = "You must accept terms & conditions";
    }

    // Store in file if valid
    if (empty($errors)) {
        $file = fopen("submissions.txt", "a");
        // Store password securely? Here it's just stored as plain text — consider hashing in real apps
        fwrite($file, implode(", ", [
            $data['firstname'],
            $data['lastname'],
            $data['email'],
            $data['mobile'],
            $data['password'],
            $data['gender'],
            $data['terms'] ? 'Accepted Terms' : 'Did not accept Terms'
        ]) . "\n");
        fclose($file);

        echo "<p style='color:green;'>Form submitted successfully ✅</p>";
        // Clear form data after successful submission
        $data = [
            'firstname' => '',
            'lastname' => '',
            'email' => '',
            'mobile' => '',
            'password' => '',
            'gender' => '',
            'terms' => 0,
        ];
    }
}

// A helper function to safely output values
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Dynamic Form Builder</title>
    <style>
        body {
            margin: 0; padding: 20px; font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        form {
            max-width: 400px; margin: auto;
            background: green; padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block; margin-bottom: 5px; font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%; padding: 8px; margin-bottom: 10px;
            border: 1px solid #ccc; border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="checkbox"] {
            margin-right: 5px;
        }
        .error {
            color: red; font-size: 0.9em; margin-bottom: 10px;
        }
        button {
            padding: 10px 15px; background-color: #28a745;
            color: white; border: none; border-radius: 4px;
            cursor: pointer; font-size: 1em;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<form method="post" action="">
    <label for="firstname">First Name</label>
    <input type="text" id="firstname" name="firstname" value="<?= e($data['firstname']); ?>" />
    <?php if(isset($errors['firstname'])): ?><div class="error"><?= e($errors['firstname']); ?></div><?php endif; ?>

    <label for="lastname">Last Name</label>
    <input type="text" id="lastname" name="lastname" value="<?= e($data['lastname']); ?>" />
    <?php if(isset($errors['lastname'])): ?><div class="error"><?= e($errors['lastname']); ?></div><?php endif; ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($data['email']); ?>" />
    <?php if(isset($errors['email'])): ?><div class="error"><?= e($errors['email']); ?></div><?php endif; ?>

    <label for="mobile">Mobile Number</label>
    <input type="text" id="mobile" name="mobile" value="<?= e($data['mobile']); ?>" />
    <?php if(isset($errors['mobile'])): ?><div class="error"><?= e($errors['mobile']); ?></div><?php endif; ?>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" value="" />
    <?php if(isset($errors['password'])): ?><div class="error"><?= e($errors['password']); ?></div><?php endif; ?>

    <label for="gender">Gender</label>
    <select id="gender" name="gender">
        <option value="">-- Select Gender --</option>
        <option value="male" <?= $data['gender'] === 'male' ? 'selected' : '' ?>>Male</option>
        <option value="female" <?= $data['gender'] === 'female' ? 'selected' : '' ?>>Female</option>
        <option value="other" <?= $data['gender'] === 'other' ? 'selected' : '' ?>>Other</option>
    </select>
    <?php if(isset($errors['gender'])): ?><div class="error"><?= e($errors['gender']); ?></div><?php endif; ?>

    <label>
        <input type="checkbox" name="terms" value="1" <?= $data['terms'] ? 'checked' : '' ?> />
        I accept the terms & conditions
    </label>
    <?php if(isset($errors['terms'])): ?><div class="error"><?= e($errors['terms']); ?></div><?php endif; ?>

    <button type="submit">Submit</button>
</form>

</body>
</html>
