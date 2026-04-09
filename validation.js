function validateForm() {

    let studentID = document.getElementById("student_id").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirmPassword =
        document.getElementById("confirm_password").value;
    let cnic = document.getElementById("cnic").value;
    let phone = document.getElementById("phone").value;
    let cgpa = document.getElementById("cgpa").value;
    let resume =
        document.getElementById("resume").files[0];

        function checkEmailAvailability() {

    let email =
        document.getElementById("email").value;

    let xhr = new XMLHttpRequest();

    xhr.open(
        "GET",
        "check_email.php?email=" + email,
        true
    );

    xhr.onreadystatechange = function () {

        if (xhr.readyState == 4 &&
            xhr.status == 200) {

            document.getElementById(
                "emailStatus"
            ).innerHTML = xhr.responseText;

        }

    };

    xhr.send();
}


    /* -------------------------------
       1. Student ID Validation
       Format: FA21-BCS-001
    --------------------------------*/

    let studentPattern =
        /^[A-Z]{2}[0-9]{2}-[A-Z]{3}-[0-9]{3}$/;

    if (!studentPattern.test(studentID)) {
        alert("Invalid Student ID Format");
        return false;
    }

    /* -------------------------------
       2. Email Validation
    --------------------------------*/

    let emailPattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Invalid Email Format");
        return false;
    }

    /* -------------------------------
       3. Password Strength
    --------------------------------*/

    let passwordPattern =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

    if (!passwordPattern.test(password)) {
        alert("Password must be strong");
        return false;
    }

    /* Confirm Password */

    if (password !== confirmPassword) {
        alert("Passwords do not match");
        return false;
    }

    /* -------------------------------
       4. CGPA Validation
       Range: 0.00 – 4.00
    --------------------------------*/

    let cgpaValue = parseFloat(cgpa);

    if (cgpaValue < 0 || cgpaValue > 4) {
        alert("CGPA must be between 0.00 and 4.00");
        return false;
    }

    /* -------------------------------
       5. CNIC Validation
       Format: 12345-1234567-1
    --------------------------------*/

    let cnicPattern =
        /^[0-9]{5}-[0-9]{7}-[0-9]{1}$/;

    if (!cnicPattern.test(cnic)) {
        alert("Invalid CNIC Format");
        return false;
    }

    /* -------------------------------
       6. Phone Validation
       Format: 03XXXXXXXXX
    --------------------------------*/

    let phonePattern =
        /^03[0-9]{9}$/;

    if (!phonePattern.test(phone)) {
        alert("Invalid Phone Number");
        return false;
    }

    /* -------------------------------
       7. Resume Validation
       PDF + Size < 2MB
    --------------------------------*/

    if (resume) {

        let fileType = resume.type;
        let fileSize = resume.size;

        if (fileType !== "application/pdf") {
            alert("Resume must be PDF");
            return false;
        }

        if (fileSize > 2 * 1024 * 1024) {
            alert("File size must be < 2MB");
            return false;
        }

    } else {

        alert("Please upload Resume");
        return false;

    }

    return true;
}
