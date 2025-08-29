<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
$userid = $_SESSION['userid'];

if (!isset($_SESSION["userid"])) {
    echo "<script>alert('Please log in first!'); window.location.replace('../index');</script>";
}

$sql = "SELECT username, usersEmail, password FROM users WHERE id = $userid";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['username'];
    $email = $row['usersEmail'];
    $pwd = $row['password'];
}
mysqli_close($conn);
?>
<html>

<head>
    <style>
        .container {
            display: flex;
            align-items: center;
            background-color: #E9EAE180;
            width: 280px;
            height: 55px;
            text-align: left;
            border-radius: 10px;
            margin: auto;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .container2 {
            display: flex;
            align-items: center;
            background-color: #E9EAE180;
            width: 280px;
            height: 55px;
            text-align: left;
            border-radius: 10px;
            margin: auto;
            font-size: 15px;
            margin-bottom: 10px;
        }

        label {
            text-align: left;
            margin-left: 15px;
            margin-bottom: 20px;
            margin-right: -40px;
        }

        button {
            flex: 0 0 80px;
            /* fixed width */
            margin-left: auto;
            /* push to the right */
            background-color: #B09F85;
            height: fit-content;
            width: fit-content;
            padding: 5px 0;
            color: white;
            border: none;
            border-radius: 6px;
            margin-right: 15px;
            font-size: 15px;
        }

        #cpwd {
            flex: 0 0 80px;
            /* fixed width */
            margin-left: auto;
            /* push to the right */
            background-color: #B09F85;
            height: fit-content;
            width: fit-content;
            padding: 5px 0;
            color: white;
            border: none;
            border-radius: 6px;
            margin-right: 15px;
            text-align: center;
        }

        span {
            flex: 1;
            /* occupy remaining space */
            text-align: left;
            margin-top: 20px;
            margin-right: 20px;
        }

        /*
            #input1 {
                border-radius: 3px;
                width: 150px;
                font-size: 15px;
                padding-left: 0px;
                margin-top: 20px;
                height: 5px;

            }

            input[type=text] {
                width: 100px;
                height: 5px;
            }

            input[type=text]::placeholder {
                font-size: 15px;
                padding-left: 100px;
                height: 5px;

            }*/

        #input1 {
            padding: 1px 0;
            border-radius: 3px;
            width: 150px;
            font-size: 15px;
            padding-left: 5px;
            margin-top: 20px;
            margin-left: -5px;
        }

        .txxt {
            background-color: #B09F8533;
            color: #B09F85;
            border: 1px solid #B09F85;

            padding: 1px 0;
            border-radius: 3px;
            width: 150px;
            font-size: 15px;
            padding-left: 5px;
            margin-top: 20px;
            margin-left: -5px;
        }
    </style>
    <title>Farmium</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="../img/logo.png">
    <link rel="shortcut icon" href="../img/logo.png">
    <link rel="manifest" href="../manifest.json">
    <link rel="stylesheet" href="../style.css">
    <script src="../node_modules/jquery/dist/jquery.min.js"></script>

    <style>
        .fade-in {
            opacity: 0;
            transform: scale(0.97);
            animation: fadeInApp 0.5s forwards;
        }

        @keyframes fadeInApp {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .fade-out {
            opacity: 1;
            transform: scale(1);
            animation: fadeOutApp 0.4s forwards;
        }

        @keyframes fadeOutApp {
            to {
                opacity: 0;
                transform: scale(0.97);
            }
        }

        .card {
            opacity: 0;
            transform: translateY(20px);
            animation: cardFadeIn 0.6s forwards;
        }

        @keyframes cardFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .button-press {
            transition: transform 0.1s ease;
        }

        .button-press:active {
            transform: scale(0.95);
        }
    </style>
</head>

<body>
    <div id="plant-menu-board" class="fade-in">
        <h1 style="color:#B09F85; font-size:29px; font-weight:700; margin-top:5vh;">Preferences</h1>
        <img src="../img/beta.svg" style="position:absolute; top:5.5vh; left:27px;">

        <div id="setting-box">
            <h1 style="font-size:18px; margin-left:15px;">Your Account</h1>

            <div class="container card" style="animation-delay:0.1s;">
                <label><b>Name</b></label>
                <span id='inputCont'><?php echo $name; ?></span>
                <button id='changebtn' class="button-press">Change</button>
                <button id='savebtn' class="button-press" style="display:none;">Save</button>
            </div>

            <div class="container card" style="animation-delay:0.2s;">
                <label><b>Email Address</b></label>
                <span><?php echo $email; ?></span>
            </div>

            <div class="container2 card" style="animation-delay:0.3s;">
                <label><b>Password</b></label>
                <span id='pwdicon' style='margin-right: -100px'><img src="../img/lock.svg"></span>
                <button id='changepwd' class="button-press">Change</button>
                <button id='savepwd' class="button-press" style="display:none;">Save</button>
            </div>

            <a href="../includes/logout.php" class="card button-press" style="display:block; margin-top:20px; color:#9f2828; text-align:center;">Logout</a>
        </div>

        <nav id="menubar">
            <a href="menu.php" class="ab button-press"><img src="../img/homew.svg"></a>
            <a href="info.php" class="ab button-press"><img src="../img/info.svg" style="color:#B09F85"></a>
            <a href="health.php" class="ab button-press"><img src="../img/h.svg"></a>
            <a href="settings.php" class="ab active button-press"><img src="../img/setb.svg"></a>
        </nav>
    </div>

    <script>
        $(document).ready(function() {
            $("#menubar a").click(function(e) {
                e.preventDefault();
                const href = $(this).attr("href");
                $("#plant-menu-board").addClass("fade-out");
                setTimeout(() => window.location.href = href, 300);
            });
            $(".button-press").on("mousedown", function() {
                    $(this).css("transform", "scale(0.95)");
                })
                .on("mouseup mouseleave", function() {
                    $(this).css("transform", "scale(1)");
                });
        });
    </script>
</body>

</html>