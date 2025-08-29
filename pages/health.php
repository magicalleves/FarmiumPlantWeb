<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION["userid"])) {
    echo "<script> alert('Please log in first!'); window.location.replace('../index'); </script>";
    exit;
}

$userid = $_SESSION['userid'];

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
if (!$conn) die("DB connection failed: " . mysqli_connect_error());

$sql = "SELECT plant_named, plant_type, lastWatered, next_watering FROM userPlants WHERE UsersId = $userid LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $plantType = $row['plant_type'];
    $lastW = $row['lastWatered'];
    $plantName = $row['plant_named'];
    $nextwatering = $row['next_watering'];
} else {
    $plantType = $lastW = $plantName = $nextwatering = null;
}

// Update next watering date
$newNextWatering = date('Y-m-d', strtotime('+3 days'));
$query = "UPDATE userPlants SET next_watering = '$newNextWatering' WHERE usersId = $userid";
mysqli_query($conn, $query);

mysqli_close($conn);

$today = date_create();
if ($lastW) {
    $lastDate = date_create($lastW);
    $diff = date_diff($today, $lastDate);
    $water = $diff->format("%a");
} else {
    $water = "N/A";
}
?>
<html>

<head>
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
    <div id="plant-menu-board" class="fade-in" style="background-color:#E9EAE1;">
        <h1 style="color:#B09F85; font-size:29px; font-weight:700; margin-top:5vh;">Plant Activity</h1>
        <a href="../log/scan-plant.php"><img src="../img/plus.svg" class="button-press" style="position:absolute; top:5.5vh; right:27px;"></a>
        <img src="../img/beta.svg" style="position:absolute; top:5.5vh; left:27px;">

        <div id="plant-dash">
            <div id="plant-stat-1health" class="card" style="animation-delay:0.1s;">
                <img src="../img/caccut.svg" style="float:right; width:55px;margin-top:-5px; margin-right:10px;z-index:1;">
                <h1 id="ph-2" style="margin-left:15px;margin-top:8px;"><?php echo $plantName; ?></h1>
                <h1 id="ph-3" style="margin-left:15px;margin-top:-8px;"><?php echo $plantType; ?></h1>

                <div id="info-bg">
                    <div id="next-watering" class="card" style="animation-delay:0.2s; width:255px; position:relative; background:none; color:#3D4D43; font-size:15px;">
                        <p>Last watered</p>
                        <p class="bttn" style="position:absolute; right:0; top:42px;"><?php echo $water; ?> Days Ago</p>
                    </div>
                    <div id="next-watering" class="card" style="animation-delay:0.3s; width:255px; position:relative; background:none; margin-top:-5px; color:#3D4D43;">
                        <p>Last health check</p>
                        <p class="bttn" style="position:absolute; right:0; top:42px; background-color:#689F28;"><?php echo $water; ?> Days Ago</p>
                    </div>
                </div>

                <div id="next-watering" class="card" style="animation-delay:0.4s; position:relative; width:265px; font-size:15px;">
                    <p>Next watering</p>
                    <p class="bttn" style="position:absolute; right:0; top:42px;"><?php echo $nextwatering; ?> Days</p>
                </div>
                <div id="next-watering" class="card" style="animation-delay:0.5s; background-color:#689F281A; color:#689F28; font-size:15px; position:relative; width:265px;">
                    <p>Plant health</p>
                    <p class="bttn" style="position:absolute; right:0; top:42px; background-color:#689F28;">OK</p>
                </div>

                <a href="../log/log-water.php" class="card button-press" style="animation-delay:0.6s; text-decoration:none;">
                    <div id="log-waterings1">Log watering <img src="../img/dropw.svg" style="float:right"></div>
                </a>

                <a href="../log/plant-health.php" class="card button-press" style="animation-delay:0.7s; text-decoration:none;">
                    <div id="PH1">Check plant health <img src="../img/h.svg" style="float:right"></div>
                </a>
            </div>

            <div id="no-plant" style="display:none; padding:30px;">
                <h1 style="font-size:20px; color:#3D4D43; text-align:center;">Seems like you haven't added any plants yet! Press on the "+" to add a plant</h1>
            </div>

            <nav id="menubar">
                <a href="menu.php" class="ab button-press"><img src="../img/homew.svg"></a>
                <a href="info.php" class="ab button-press"><img src="../img/info.svg" style="color:#B09F85"></a>
                <a href="health.php" class="ab active button-press"><img src="../img/hb.svg"></a>
                <a href="settings.php" class="ab button-press"><img src="../img/settings.svg"></a>
            </nav>
        </div>

        <?php if (mysqli_num_rows($result) == 0) {
            echo "<script>$('#plant-stat-1health').hide(); $('#no-plant').show();</script>";
        } ?>
    </div>

    <script>
        $(document).ready(function() {
            // Smooth navigation fade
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