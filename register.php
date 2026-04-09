<?php

/* -------------------------
   DATABASE CONNECTION
------------------------- */

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "internship_db"
);

if ($conn->connect_error) {
    die("Connection Failed: "
        . $conn->connect_error);
}


/* -------------------------
   SANITIZE FUNCTION
   Prevents XSS
------------------------- */

function sanitize($data) {

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars(
        $data,
        ENT_QUOTES,
        'UTF-8'
    );

    return $data;
}


/* -------------------------
   GET FORM DATA
------------------------- */

$student_id = sanitize(
    $_POST['student_id']
);

$full_name = sanitize(
    $_POST['full_name']
);

$email = sanitize(
    $_POST['email']
);

$password = $_POST['password'];

$cnic = sanitize(
    $_POST['cnic']
);

$phone = sanitize(
    $_POST['phone']
);

$cgpa = sanitize(
    $_POST['cgpa']
);

$department = sanitize(
    $_POST['department']
);


/* -------------------------
   1. RE-VALIDATE INPUTS
------------------------- */

/* Student ID */

if (!preg_match(
"/^[A-Z]{2}[0-9]{2}-[A-Z]{3}-[0-9]{3}$/",
$student_id)) {

    die("Invalid Student ID");
}


/* Email */

if (!filter_var(
$email,
FILTER_VALIDATE_EMAIL)) {

    die("Invalid Email");
}


/* Password Strength */

if (!preg_match(
"/^(?=.*[a-z])
(?=.*[A-Z])
(?=.*\d)
(?=.*[@$!%*?&])
[A-Za-z\d@$!%*?&]{8,}$/x",
$password)) {

    die("Weak Password");
}


/* CNIC */

if (!preg_match(
"/^[0-9]{5}-[0-9]{7}-[0-9]{1}$/",
$cnic)) {

    die("Invalid CNIC");
}


/* Phone */

if (!preg_match(
"/^03[0-9]{9}$/",
$phone)) {

    die("Invalid Phone");
}


/* CGPA */

if ($cgpa < 0 || $cgpa > 4) {

    die("Invalid CGPA");
}


/* -------------------------
   7. PREVENT DUPLICATES
------------------------- */

$stmt = $conn->prepare(

"SELECT id FROM students
WHERE student_id=? OR email=?"

);

$stmt->bind_param(
"ss",
$student_id,
$email
);

$stmt->execute();

$stmt->store_result();

if ($stmt->num_rows > 0) {

    die("Student ID or Email already exists");

}

$stmt->close();


/* -------------------------
   3. HASH PASSWORD
------------------------- */

$hashed_password =
password_hash(
$password,
PASSWORD_DEFAULT
);


/* -------------------------
   4. SECURE FILE UPLOAD
------------------------- */

$target_dir = "uploads/";

/* Create folder */

if (!is_dir($target_dir)) {

    mkdir($target_dir);
}


/* Check file exists */

if (!isset($_FILES['resume'])) {

    die("Resume required");

}

$file = $_FILES['resume'];

/* File Size Check */

if ($file['size'] >
    2 * 1024 * 1024) {

    die("File too large");
}


/* File Type Check */

$file_type =
mime_content_type(
$file['tmp_name']
);

if ($file_type !=
    "application/pdf") {

    die("Only PDF allowed");

}


/* Safe File Name */

$file_name =
uniqid()
. ".pdf";

$target_file =
$target_dir
. $file_name;


/* Move File */

if (!move_uploaded_file(
$file['tmp_name'],
$target_file
)) {

    die("Upload Failed");

}


/* -------------------------
   2. PREPARED STATEMENT
------------------------- */

$stmt = $conn->prepare(

"INSERT INTO students
(student_id,
 full_name,
 email,
 password,
 cnic,
 phone,
 cgpa,
 department,
 resume)

VALUES
(?,?,?,?,?,?,?,?,?)"

);

$stmt->bind_param(

"sssssssss",

$student_id,
$full_name,
$email,
$hashed_password,
$cnic,
$phone,
$cgpa,
$department,
$target_file

);


/* Execute */

if ($stmt->execute()) {

    /* 5. ESCAPE OUTPUT */

    echo htmlspecialchars(
        "Registration Successful"
    );

}
else {

    echo htmlspecialchars(
        "Database Error"
    );

}


/* Close */

$stmt->close();
$conn->close();

?>
