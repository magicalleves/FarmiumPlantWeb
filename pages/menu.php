<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION["userid"])) {
    echo "<script>alert('Please log in first!'); window.location.replace('../index');</script>";
    exit();
}

$userid = $_SESSION['userid'];

$plantName = '';
$plantType = '';
$lastW = null;

$sql = "SELECT plant_named, plant_type, lastWatered FROM userPlants WHERE usersId = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$plants = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $plants[] = $row;
    }
}


mysqli_close($conn);

$today = date_create(date('Y-m-d'));
$lastDate = $lastW ? date_create($lastW) : $today;

$diff = date_diff($today, $lastDate);
$daysDiff = (int)$diff->format("%a");
$water = max(0, 7 - $daysDiff);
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

    <!-- Animate.css for lively effects -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        body,
        html {
            background-color: #E9EAE1;
            font-family: 'Arial', sans-serif;
        }

        .fade-in {
            opacity: 0;
            transform: scale(0.97);
            animation: fadeInApp 0.6s forwards;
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
            animation: fadeOutApp 0.5s forwards;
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
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
            padding: 2px;
            background-color: #fff;
            margin: 10px 0;
            cursor: pointer;
        }

        @keyframes cardFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .button-press {
            transition: transform 0.1s ease, box-shadow 0.2s ease;
        }

        .button-press:active {
            transform: scale(0.95);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .count-num {
            font-weight: bold;
        }

        #plant-dash img {
            max-height: 50px;
        }

        nav#ab {
            display: flex;
            justify-content: space-around;
        }

        nav#ab a img {
            width: 28px;
            height: 28px;
        }

        #plant-dash img {
            max-height: 120px;
            /* make plant image bigger */
            width: auto;
            animation: floatPlant 3s ease-in-out infinite;
        }

        /* subtle floating animation */
        @keyframes floatPlant {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>

<body>
    <div id="plant-menu-board" class="fade-in">
        <h1 style="color: #B09F85; font-size: 29px; font-weight: 700; margin-top: 5vh;">Your Plants</h1>

        <a href="../log/scan-plant.php"><img src="../img/plus.svg" style="position:absolute; top:5.5vh; right:27px;" class="button-press animate__animated animate__pulse animate__infinite"></a>
        <img src="../img/beta.svg" style="position:absolute; top:5.5vh; left:27px;">

        <!-- <div id="plant-dash">
            <div id="plant-stat-1" class="card animate__animated animate__fadeInUp" style="animation-delay:0.1s;">
                <img src="../img/cac.svg" style="float:right; margin-top:10%; margin-right:10px;">
                <h1 id="ph-2" style="margin-left:15px;margin-top:8px;"><?php echo $plantName; ?></h1>
                <h1 id="ph-3" style="margin-left:15px;margin-top:-8px;"><?php echo $plantType; ?></h1>

                <div id="watered">Watered <span id="watered-num" class="count-num">0</span> Days Ago</div>
                <div id="health-stat">Health OK</div>
                <h1 id="ph-4" style="margin-left:15px;margin-top:15px;">Next watering in <span id="nextwater-num" class="count-num">0</span> Days</h1>
            </div>

            <a href="../log/log-water.php" style="text-decoration:none;">
                <div id="log-watering" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.2s;">
                    <h1 style="color:#3395ED; font-weight:500; font-size:17px;">Log Watering</h1>
                    <img src="../img/plusb.svg" style="float:right;margin-left:145px;">
                </div>
            </a>

            <a href="../log/plant-health.php" style="text-decoration:none;">
                <div id="checkplant-health" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.3s;">
                    <h1 style="color:#689F28; font-weight:500; font-size:17px;">Check Plant's Health</h1>
                    <img src="../img/hg.svg" style="float:right; margin-left:90px;">
                </div>
            </a>
        </div> -->

        <div id="plant-dash">
            <?php if (!empty($plants)) : ?>
                <?php foreach ($plants as $index => $plant) :
                    $plantName = $plant['plant_named'];
                    $plantType = $plant['plant_type'];
                    $lastW = $plant['lastWatered'];

                    $today = date_create(date('Y-m-d'));
                    $lastDate = $lastW ? date_create($lastW) : $today;
                    $diff = date_diff($today, $lastDate);
                    $daysDiff = (int)$diff->format("%a");
                    $water = max(0, 7 - $daysDiff);
                ?>
                    <div id="plant-stat-1" class="card animate__animated animate__fadeInUp" style="animation-delay:<?php echo 0.1 * ($index + 1); ?>s;">
                        <img src="../img/cac.svg" style="float:right; margin-top:10%; margin-right:10px;">
                        <h1 id="ph-2" style="margin-left:15px;margin-top:8px;"><?php echo $plantName; ?></h1>
                        <h1 id="ph-3" style="margin-left:15px;margin-top:-8px;"><?php echo $plantType; ?></h1>

                        <div id="watered">Watered <span id="watered-num" class="count-num"><?php echo $daysDiff; ?></span> Days Ago</div>
                        <div id="health-stat">Health OK</div>
                        <h1 id="ph-4" style="margin-left:15px;margin-top:15px;">Next watering in <span id="nextwater-num" class="count-num"><?php echo $water; ?></span> Days</h1>
                    </div>
                <?php endforeach; ?>

                <!-- Single buttons for all plants -->
                <a href="../log/log-water.php" style="text-decoration:none;">
                    <div id="log-watering" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.2s;">
                        <h1 style="color:#3395ED; font-weight:500; font-size:17px;">Log Watering</h1>
                        <img src="../img/plusb.svg" style="float:right;margin-left:145px;">
                    </div>
                </a>

                <a href="../log/plant-health.php" style="text-decoration:none;">
                    <div id="checkplant-health" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.3s;">
                        <h1 style="color:#689F28; font-weight:500; font-size:17px;">Check Plant's Health</h1>
                        <img src="../img/hg.svg" style="float:right; margin-left:90px;">
                    </div>
                </a>

            <?php else : ?>
                <div id="no-plant" style="display:block; padding:30px;">
                    <h1 style="font-size:20px; color:#3D4D43; text-align:center;">
                        Seems like you haven't added any plants yet! Press on the "+" to add a plant.<br><br> Or reload the page
                    </h1>
                </div>
            <?php endif; ?>
        </div>



        <div id="no-plant" style="display:none; padding:30px;">
            <h1 style="font-size:20px; color:#3D4D43; text-align:center;">
                Seems like you haven't added any plants yet! Press on the "+" to add a plant.<br><br> Or reload the page
            </h1>
        </div>

        <nav id="menubar">
            <a href="menu.php" class="ab active button-press" style="margin-left:0px;"><img src="../img/home.svg"></a>
            <a href="info.php" class="ab button-press"><img src="../img/info.svg"></a>
            <a href="health.php" class="ab button-press"><img src="../img/h.svg"></a>
            <a href="settings.php" class="ab button-press"><img src="../img/settings.svg"></a>
        </nav>

        <div style="background-color:#E9EAE1; position:fixed; bottom:0; width:355px; height:14vh; z-index:-1;"></div>
    </div>

    <?php
    if (mysqli_num_rows($result) == 0) {
        echo "<script>$('#plant-dash').hide(); $('#no-plant').show();</script>";
    }
    ?>

    <script>
        $(document).ready(function() {
            // Animate number counts
            function animateNumber(id, target) {
                let count = 0;
                let interval = setInterval(() => {
                    if (count >= target) {
                        clearInterval(interval);
                        return;
                    }
                    count++;
                    document.getElementById(id).textContent = count;
                }, 100);
            }

            animateNumber("watered-num", <?php echo $daysDiff; ?>);
            animateNumber("nextwater-num", <?php echo $water; ?>);

            // Smooth navigation with fade-out
            $("#log-watering, #checkplant-health").click(function(e) {
                e.preventDefault();
                const href = $(this).parent().attr("href");
                $("#plant-menu-board").addClass("fade-out");
                setTimeout(() => {
                    window.location.href = href;
                }, 400);
            });

            $("#menubar a").click(function(e) {
                e.preventDefault();
                const href = $(this).attr("href");
                $("#plant-menu-board").addClass("fade-out");
                setTimeout(() => {
                    window.location.href = href;
                }, 400);
            });
        });
    </script>
</body>

</html>