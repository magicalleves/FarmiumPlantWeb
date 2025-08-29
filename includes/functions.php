<?php

/* empty input for signup */
function emptyInputSignup($name, $email, $pwd)
{
    return (empty($name) || empty($email) || empty($pwd));
}

/* incorrect email */
function invalidEmail($email)
{
    return (!filter_var($email, FILTER_VALIDATE_EMAIL));
}

/* empty input for login */
function emptyInputLogin($email, $pwd)
{
    return (empty($email) || empty($pwd));
}

/* checks for existing credentials */
function uidExists($conn, $email)
{
    $sql  = "SELECT * FROM users WHERE usersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../index.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        return $row;
    } else {
        return false;
    }

    mysqli_stmt_close($stmt);
}

/* logs in user */
function loginUser($conn, $email, $pwd)
{
    $uidExists = uidExists($conn, $email);

    /* wrong login */
    if ($uidExists === false) {
        header("location: ../index.php?error=wronglogin");
        exit();
    }

    $pwdHashed = $uidExists["password"];
    $checkPwd = password_verify($pwd, $pwdHashed);

    /* wrong password */
    if ($checkPwd === false) {
        header("location: ../index.php?error=wrongpassword");
        exit();
    }
    /* logs user in */ else if ($checkPwd === true) {
        session_start();
        $_SESSION["userid"] = $uidExists["id"];
        $_SESSION["useruid"] = $uidExists["usersEmail"];

        // ✅ Update last login time
        $time = date('Y-m-d H:i:s');
        $sql = "UPDATE users SET last_login = ? WHERE id = ?";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "si", $time, $uidExists["id"]);
            mysqli_stmt_execute($stmt);
        }

        // ✅ Redirect user after login
        header("location: ../pages/menu.php");
        exit();
    }
}
