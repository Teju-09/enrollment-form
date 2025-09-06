<?php
$errors = [];
$data = [
    'name' => '',
    'student_id' => '',
    'dob' => '',
    'age' => '',
    'course' => '',
    'skills' => [],
    'state' => '',
    'university' => '',
];

$states = [
    '' => '-- Select State --',
    'Punjab' => 'Punjab',
    'Maharashtra' => 'Maharashtra',
    'Tamil Nadu' => 'Tamil Nadu',
];

// Sample universities per state
$universities_by_state = [
    'Punjab' => [
        'Panjab University',
        'Lovely Professional University',
        'Punjab Agricultural University'
    ],
    'Maharashtra' => [
        'University of Mumbai',
        'Savitribai Phule Pune University',
        'IIT Bombay'
    ],
    'Tamil Nadu' => [
        'University of Madras',
        'Anna University',
        'IIT Madras'
    ],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = array_merge($data, array_intersect_key($_POST, $data));
    $data['skills'] = $_POST['skills'] ?? [];

    // File upload
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir);
        $targetFile = $uploadDir . basename($_FILES['payment_proof']['name']);
        if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
            $errors['payment_proof'] = "Upload failed.";
        }
    } else {
        $errors['payment_proof'] = "Upload required.";
    }

    // Validation
    if (!preg_match("/^[a-zA-Z\s]+$/", $data['name'])) {
        $errors['name'] = "Enter valid name.";
    }
    if (!ctype_digit($data['student_id'])) {
        $errors['student_id'] = "Admission number must be numeric.";
    }
    if (empty($data['dob'])) $errors['dob'] = "DOB required.";
    if (!is_numeric($data['age']) || $data['age'] < 0) {
        $errors['age'] = "Invalid age.";
    }
    if (empty($data['course'])) $errors['course'] = "Select course.";
    if (empty($data['state'])) $errors['state'] = "Select state.";
    if (empty($data['university'])) $errors['university'] = "Select university.";

    if (empty($errors)) {
        $entry = implode(", ", [
            $data['name'],
            $data['student_id'],
            $data['dob'],
            $data['age'],
            $data['course'],
            $data['state'],
            $data['university'],
            "Skills: " . implode('|', $data['skills']),
            "Payment File: " . ($targetFile ?? '')
        ]) . "\n";
        file_put_contents("submissions.txt", $entry, FILE_APPEND);

        echo "<p style='color:black; font-size:20px; font-family:Segoe UI,Tahoma,sans-serif; font-weight:bold;'>Form submitted successfully ✅</p>";
        foreach ($data as $k => $v) $data[$k] = is_array($v) ? [] : '';
    }
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Enrollment Form</title>
<style>
body {
    margin:0; padding:20px; font-family:Arial;
    background:url('https://cdn.pixabay.com/photo/2017/04/05/04/44/background-2203989_1280.jpg')no-repeat center center fixed;
    background-size:cover;
}
form { max-width:600px; margin:auto; background:white; padding:20px; border-radius:8px; box-shadow:0 0 25px rgba(0,0,0,0.6); }
label { font-weight:bold; margin-bottom:6px; display:block; }
input, select { width:100%; padding:8px; margin-bottom:12px; border:1px solid #ccc; border-radius:4px; }
.error { color:red; font-size:0.9em; margin-bottom:10px; }
.skill-group input { width:90%; display:inline-block; }
.add-skill { margin-bottom:15px; background:#007BFF; color:white; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; }
.add-skill:hover { background:#0056b3; }
button { padding:10px 15px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; font-size:1em; }
</style>
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <label>Name</label>
    <input type="text" name="name" value="<?= e($data['name']); ?>">
    <?= isset($errors['name']) ? "<div class='error'>" . e($errors['name']) . "</div>" : "" ?>

    <label>Admission Number</label>
    <input type="text" name="student_id" value="<?= e($data['student_id']); ?>">
    <?= isset($errors['student_id']) ? "<div class='error'>" . e($errors['student_id']) . "</div>" : "" ?>

    <label>Date of Birth</label>
    <input type="date" name="dob" id="dob" value="<?= e($data['dob']); ?>" onchange="calculateAge()">
    <?= isset($errors['dob']) ? "<div class='error'>" . e($errors['dob']) . "</div>" : "" ?>

    <label>Age</label>
    <input type="text" name="age" id="age" readonly value="<?= e($data['age']); ?>">
    <?= isset($errors['age']) ? "<div class='error'>" . e($errors['age']) . "</div>" : "" ?>

    <label>Course</label>
    <select name="course">
        <option value="">-- Select Course --</option>
        <?php foreach (['Web Development','Data Science','AI & ML','Cyber Security'] as $c): ?>
        <option <?= $data['course']===$c ? 'selected' : '' ?>><?= $c ?></option>
        <?php endforeach; ?>
    </select>
    <?= isset($errors['course']) ? "<div class='error'>" . e($errors['course']) . "</div>" : "" ?>

    <label>State</label>
    <select name="state" id="state" onchange="updateUniversities()">
        <?php foreach ($states as $key => $label): ?>
        <option value="<?= e($key) ?>" <?= $data['state']===$key ? 'selected':'' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <?= isset($errors['state']) ? "<div class='error'>" . e($errors['state']) . "</div>" : "" ?>

    <label>University</label>
    <select name="university" id="university">
        <option value="">-- Select University --</option>
    </select>
    <?= isset($errors['university']) ? "<div class='error'>" . e($errors['university']) . "</div>" : "" ?>

    <label>Skills</label>
    <div id="skills-container"><div class="skill-group"><input type="text" name="skills[]" placeholder="Enter a skill"></div></div>
    <button type="button" class="add-skill" onclick="addSkill()">Add Another Skill</button>

    <label>Upload Payment Proof</label>
    <input type="file" name="payment_proof">
    <?= isset($errors['payment_proof']) ? "<div class='error'>" . e($errors['payment_proof']) . "</div>" : "" ?>

    <button type="submit">Submit</button>
</form>

<script>
const universitiesByState = <?= json_encode($universities_by_state) ?>;

function calculateAge() {
    const dob = document.getElementById('dob').value;
    if (!dob) return;
    const diff = new Date() - new Date(dob);
    document.getElementById('age').value = Math.floor(diff / (365.25*24*60*60*1000));
}

function addSkill() {
    const div = document.createElement('div');
    div.className = 'skill-group';
    div.innerHTML = '<input type="text" name="skills[]" placeholder="Enter a skill">';
    document.getElementById('skills-container').appendChild(div);
}

function updateUniversities() {
    const state = document.getElementById('state').value;
    const uniSelect = document.getElementById('university');
    uniSelect.innerHTML = '<option value="">-- Select University --</option>';
    if (universitiesByState[state]) {
        universitiesByState[state].forEach(u => {
            const opt = document.createElement('option');
            opt.value = opt.text = u;
            uniSelect.appendChild(opt);
        });
    }
    uniSelect.value = "<?= e($data['university']) ?>";
}

// Initialize if previously selected
if ("<?= e($data['state']) ?>") {
    updateUniversities();
}
</script>
</body>
</html>


