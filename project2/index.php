<?php
require_once 'config.php';

$message = '';
$errors = [];
$values = [
    'fname' => '',
    'lname' => '',
    'day' => '',
    'month' => '',
    'year' => '',
    'email' => '',
    'phone' => '',
    'gender' => '',
    'address' => '',
    'city' => '',
    'pcode' => '',
    'state' => '',
    'country' => '',
    'courses' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if ($values['fname'] === '') {
        $errors[] = 'First name is required.';
    }
    if ($values['lname'] === '') {
        $errors[] = 'Last name is required.';
    }
    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($values['phone'] === '') {
        $errors[] = 'Phone is required.';
    }

    $dob = null;
    if ($values['day'] !== '' && $values['month'] !== '' && $values['year'] !== '') {
        $dob = sprintf('%04d-%02d-%02d', $values['year'], $values['month'], $values['day']);
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO students (first_name, last_name, dob, email, phone, gender, address, city, pcode, state, country, courses) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssssss',
            $values['fname'],
            $values['lname'],
            $dob,
            $values['email'],
            $values['phone'],
            $values['gender'],
            $values['address'],
            $values['city'],
            $values['pcode'],
            $values['state'],
            $values['country'],
            $values['courses']
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Student registration saved successfully.';
            foreach ($values as $key => $value) {
                $values[$key] = '';
            }
        } else {
            $errors[] = 'Unable to save student data. Please try again.';
        }

        mysqli_stmt_close($stmt);
    }
}

function old($key)
{
    global $values;
    return htmlspecialchars($values[$key] ?? '', ENT_QUOTES);
}

function selected($key, $value)
{
    global $values;
    return $values[$key] === $value ? ' selected' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main">
        <form id="registration-form" action="index.php" method="post">
            <h2>STUDENT REGISTRATION FORM</h2>
            <?php if (!empty($message)): ?>
                <div class="form-message success"><?= htmlspecialchars($message, ENT_QUOTES) ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="form-message error"><?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES) ?></div>
            <?php endif; ?>

            <div class="input-row">
                <label for="fname" class="input-label">FIRST NAME</label>
                <input type="text" id="fname" name="fname" value="<?= old('fname') ?>">
            </div>

             <div class="input-row">
                <label for="lname" class="input-label">LAST NAME</label>
                <input type="text" id="lname" name="lname" value="<?= old('lname') ?>">
            </div>
            <div class="input-row">
                <label for="DOB" class="input-label">DATE OF BIRTH</label>
                <select name="day" id="day">
                    <option value="">Day</option>
                    <?php for ($d = 1; $d <= 31; $d++): ?>
                        <option value="<?= $d ?>"<?= selected('day', (string)$d) ?>><?= $d ?></option>
                    <?php endfor; ?>
                </select>
                 <select name="month" id="month">
                    <option value="">Month</option>
                    <?php foreach (range(1, 12) as $m): ?>
                        <option value="<?= $m ?>"<?= selected('month', (string)$m) ?>><?= DateTime::createFromFormat('!m', $m)->format('F') ?></option>
                    <?php endforeach; ?>
                </select>
                 <select name="year" id="year">
                    <option value="">Year</option>
                    <?php for ($y = date('Y'); $y >= 1900; $y--): ?>
                        <option value="<?= $y ?>"<?= selected('year', (string)$y) ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="input-row">
                <label for="email" class="input-label">EMAIL ID</label>
                <input type="text" id="email" name="email" value="<?= old('email') ?>">
            </div>
            <div class="input-row">
                <label for="phone" class="input-label">PHONE NUMBER</label>
                <input type="number" id="phone" name="phone" value="<?= old('phone') ?>">
            </div>
            <div class="input-row">
                <label for="gender" class="input-label">GENDER</label>
                <div class="radio-inputs">
                    Male<input type="radio" name="gender" value="Male"<?= $values['gender'] === 'Male' ? ' checked' : '' ?>>
                Female<input type="radio" name="gender" value="Female"<?= $values['gender'] === 'Female' ? ' checked' : '' ?>>
                </div>
            </div>
            <div class="input-row">
                <label for="address" class="input-label">ADDRESS</label>
                <textarea name="address" id="address"><?= old('address') ?></textarea>
            </div>
            <div class="input-row">
                <label for="city" class="input-label">CITY</label>
                <input type="text" id="city" name="city" value="<?= old('city') ?>">
            </div>
            <div class="input-row">
                <label for="pcode" class="input-label">PIN CODE</label>
                <input type="text" id="pcode" name="pcode" value="<?= old('pcode') ?>">
            </div>
            <div class="input-row">
                <label for="state" class="input-label">STATE</label>
                <input type="text" id="state" name="state" value="<?= old('state') ?>">
            </div>

            <div class="input-row">
                <label for="country" class="input-label">COUNTRY</label>
                <select id="country" name="country">
                    <option value="">Loading countries...</option>
                </select>
            </div>
            <div class="input-row">
                <label for="hobbies" class="input-label">HOBBIES</label>
                <div class="hobbies-checks">
                    <div>
                        Drawing &nbsp; <input type="checkbox" name="hobbies[]" value="Drawing">
                Singing&nbsp; <input type="checkbox" name="hobbies[]" value="Singing">
                Dancing &nbsp;<input type="checkbox" name="hobbies[]" value="Dancing">
                Sketching&nbsp; <input type="checkbox" name="hobbies[]" value="Sketching">
                    </div>
                
                <div>Others <input type="checkbox" name="hobbies[]" value="Others">
                <input type="text" name="other_hobby"></div>
                </div>
            </div>
            <table>
                <tr>
                    <td class="td-qualification">QUALIFICATION</td>
                    <th>S1.No</th>
                    <th>Examination</th>
                    <th>Board</th>
                    <th>Percentage</th>
                    <th>Year Of Passing</th>
                </tr>
                <tr>
                    <td></td>
                    <td>1</td>
                    <td>ClassX </td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>
                <tr>
                    <td></td>
                    <td>2</td>
                    <td>Class XII </td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>
                <tr>
                    <td></td>
                    <td>3</td>
                    <td>Graduation </td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>

                <tr>
                    <td></td>
                    <td>4</td>
                    <td>Masters </td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                    <td><input type="text"></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="td-center">(10 char max)</td>
                    <td class="td-center">(upto 2 decimal)</td>
                    <td></td>
                </tr>
            </table>
            <div class="input-row">
                <label for="courses" class="td-qualification">COURSES APPLIED FOR</label>
                BCA &nbsp; <input type="radio" name="courses" value="BCA"<?= $values['courses'] === 'BCA' ? ' checked' : '' ?>>
                B.com&nbsp;  <input type="radio" name="courses" value="B.com"<?= $values['courses'] === 'B.com' ? ' checked' : '' ?>>
                B.Sc&nbsp;  <input type="radio" name="courses" value="B.Sc"<?= $values['courses'] === 'B.Sc' ? ' checked' : '' ?>>
                B.A&nbsp;  <input type="radio" name="courses" value="B.A"<?= $values['courses'] === 'B.A' ? ' checked' : '' ?>>
            </div>
            <div id="form-message" class="form-message"></div>
            <div class="buttons">
                <input type="submit" value="Submit">
            <input type="reset" value="Reset">
            </div>
        </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
