<?php
// --------------------------
// Step 1: Define form fields
// --------------------------
$formFields = [
    "name" => [
        "type" => "text",
        "label" => "Full Name",
        "required" => true
    ],
    "email" => [
        "type" => "email",
        "label" => "Email Address",
        "required" => true
    ],
    "age" => [
        "type" => "number",
        "label" => "Age",
        "required" => false
    ],
    "password" => [
        "type" => "password",
        "label" => "Password",
        "required" => true
    ]
];

// --------------------------
// Step 2: Initialize errors
// --------------------------
$errors = [];
$values = [];

// --------------------------
// Step 3: Handle form submit
// --------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($formFields as $name => $field) {
        $value = trim($_POST[$name] ?? "");
        $values[$name] = $value;

        // Required field check
        if ($field["required"] && empty($value)) {
            $errors[$name] = $field["label"] . " is required.";
        }

        // Email validation
        if ($field["type"] === "email" && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$name] = "Invalid email format.";
        }

        // Age validation (number check)
        if ($field["type"] === "number" && !empty($value) && !is_numeric($value)) {
            $errors[$name] = "Age must be a number.";
        }
    }

    // If no errors → Success
    if (empty($errors)) {
        echo "<h3 style='color:green;'>Form submitted successfully!</h3>";
        echo "<pre>";
        print_r($values);
        echo "</pre>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Form Builder</title>
</head>
<body>
    <h2>Dynamic PHP Form</h2>
    <form method="post">
        <?php foreach ($formFields as $name => $field): ?>
            <label><?= $field["label"] ?>:</label><br>
            <input type="<?= $field["type"] ?>" 
                   name="<?= $name ?>" 
                   value="<?= htmlspecialchars($values[$name] ?? "") ?>">
            <span style="color:red;">
                <?= $errors[$name] ?? "" ?>
            </span>
            <br><br>
        <?php endforeach; ?>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
