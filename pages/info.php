<?php
session_start();

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");

$userid = $_SESSION['userid'];

if (!isset($_SESSION["userid"])) {
    echo "<script> alert('Please log in first!'); window.location.replace('../index'); </script>";
    exit();
}

// Fetch all plants for the user
$sql = "SELECT plant_named, plant_type, lastWatered, care_diff, sun_exp, watering, dangers FROM userPlants WHERE UsersId = $userid";
$result = mysqli_query($conn, $sql);

$plants = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $plants[] = $row;
    }
}

mysqli_close($conn);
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

        #plant-stat-info img {
            max-height: 140px;
            width: auto;
            animation: floatPlant 3s ease-in-out infinite;
        }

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

        #diff img,
        #sun img,
        #wtr img,
        #dangers img {
            animation: floatIcon 2.5s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-4px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>

<body>
    <div id="plant-menu-board" style="background-color:#E9EAE1;" class="fade-in">
        <h1 style="color:#B09F85; font-size:29px; font-weight:700; margin-top:5vh;">About Plants</h1>

        <a href="../log/scan-plant.php">
            <img src="../img/plus.svg" style="position:absolute; top:5.5vh; right:27px;" class="button-press animate__animated animate__pulse animate__infinite">
        </a>
        <img src="../img/beta.svg" style="position:absolute; top:5.5vh; left:27px;">

        <div id="plant-dash">
            <?php if (!empty($plants)) : ?>
                <?php foreach ($plants as $index => $plant) :
                    $plantName = $plant['plant_named'];
                    $plantType = $plant['plant_type'];
                    $carediff = $plant['care_diff'];
                    $sunexp = $plant['sun_exp'];
                    $watering = $plant['watering'];
                    $dangers = $plant['dangers'];
                ?>
                    <div id="plant-stat-1info" class="card animate__animated animate__fadeInUp" style="animation-delay: <?php echo 0.1 * ($index + 1); ?>s;">
                        <img src="../img/cact.svg" style="float: right; margin-top: 30%; margin-right: 10px;">
                        <h1 id="ph-2" style="margin-left: 15px;margin-top: 8px;"><?php echo $plantName; ?></h1>
                        <h1 id="ph-3" style="margin-left: 15px;margin-top: -8px;"><?php echo $plantType; ?></h1>

                        <div id="diff" class="card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                            <img src="../img/smile.svg" style="float: right; margin-top: 8%;margin-right: 10px;">
                            <p style="color: #3D4D43;margin-top: 3px;">Care difficulty</p>
                            <p id="difftext" style="margin-top: -15px;"><?php echo $carediff; ?></p>
                        </div>
                        <div id="sun" class="card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                            <img src="../img/sun.svg" style="float: right; margin-top: 8%;margin-right: 10px;">
                            <p style="color: #3D4D43;margin-top: 3px;">Sun Exposure</p>
                            <p style="margin-top: -15px;"><?php echo $sunexp; ?></p>
                        </div>
                        <div id="wtr" class="card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                            <img src="../img/drop.svg" style="float: right; margin-top: 8%;margin-right: 10px;">
                            <p style="color: #3D4D43;margin-top: 3px;">Watering</p>
                            <p style="margin-top: -15px;"><?php echo $watering; ?></p>
                        </div>
                        <div id="dangers" class="card animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                            <img src="../img/dang.svg" style="float: right; margin-top: 8%;margin-right: 10px;">
                            <p style="color: #3D4D43;margin-top: 3px;">Dangers</p>
                            <p style="margin-top: -15px;"><?php echo $dangers; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Single buttons for all plants -->
                <a href="../log/log-water.php" style="text-decoration: none;">
                    <div id="log-watering" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.6s;">
                        <h1 style="color: #3395ED; font-weight: 500; font-size: 17px;">Log Watering</h1>
                        <img src="../img/plusb.svg" style="float: right;margin-left: 145px;">
                    </div>
                </a>

                <a href="../log/plant-health.php" style="text-decoration: none;">
                    <div id="checkplant-health" class="button-press card animate__animated animate__fadeInUp" style="animation-delay:0.7s;">
                        <h1 style="color: #689F28; font-weight: 500; font-size: 17px;">Check Plant's Health</h1>
                        <img src="../img/hg.svg" style="float: right; margin-left: 90px;">
                    </div>
                </a>

            <?php else : ?>
                <div id="no-plant" style="display: block; padding: 30px;">
                    <h1 style="font-size: 20px; color: #3D4D43; text-align: center;">
                        Seems like you haven't added any plants yet! Press on the "+" to add a plant
                    </h1>
                </div>
            <?php endif; ?>
        </div>


        <nav id="menubar">
            <a href="menu.php" class="ab button-press"><img src="../img/homew.svg" style="margin-left:0px;"></a>
            <a href="info.php" class="ab active button-press"><img src="../img/infob.svg" style="color:#B09F85"></a>
            <a href="health.php" class="ab button-press"><img src="../img/h.svg"></a>
            <a href="settings.php" class="ab button-press"><img src="../img/settings.svg"></a>
        </nav>
    </div>

    <script>
        $(document).ready(function() {
            // Smooth navigation fade
            $("#menubar a").click(function(e) {
                e.preventDefault();
                const href = $(this).attr("href");
                $("#plant-menu-board").addClass("fade-out");
                setTimeout(() => {
                    window.location.href = href;
                }, 400);
            });

            // Fade out for log watering buttons
            $("#log-watering, #checkplant-health").click(function(e) {
                e.preventDefault();
                const href = $(this).parent().attr("href");
                $("#plant-menu-board").addClass("fade-out");
                setTimeout(() => {
                    window.location.href = href;
                }, 400);
            });
        });
    </script>

    <script src="../index.js"></script>
</body>

</html>