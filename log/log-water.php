<?php
session_start();

// db connection
$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
$userid = $_SESSION['userid'];

// expired user session
if (!isset($_SESSION["userid"])) {
  echo "<script> alert('Please log in first!'); window.location.replace('../index'); </script>";
  exit();
}

// db existing plants
$sql = "SELECT plant_named, plant_type, lastWatered FROM userPlants WHERE UsersId = $userid";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $plantType = $row['plant_type'];
    $lastW = $row['lastWatered'];
    $plantName = $row['plant_named'];
  }
}

// Close the database connection
mysqli_close($conn);

$today = date_create(date('Y-m-d'));
$lastDate = date_create($lastW);
$diff = date_diff($today, $lastDate);
$water = max(0, 7 - (int)$diff->format("%a"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Farmium</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="icon" href="../img/logo.png">
  <link rel="shortcut icon" href="../img/logo.png">
  <link rel="manifest" href="../manifest.json">

  <link rel="stylesheet" href="../style.css">
  <script src="../node_modules/jquery/dist/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css" />

  <style>
    /* Fade and slide animations */
    .fade-in {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInApp 0.6s forwards;
    }

    @keyframes fadeInApp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-out {
      opacity: 1;
      transform: translateY(0);
      animation: fadeOutApp 0.5s forwards;
    }

    @keyframes fadeOutApp {
      to {
        opacity: 0;
        transform: translateY(-20px);
      }
    }

    .slide-left {
      opacity: 0;
      transform: translateX(-50px);
      animation: slideLeft 0.6s forwards;
    }

    @keyframes slideLeft {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .slide-right {
      opacity: 0;
      transform: translateX(50px);
      animation: slideRight 0.6s forwards;
    }

    @keyframes slideRight {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .button-press {
      transition: transform 0.1s ease;
    }

    .button-press:active {
      transform: scale(0.95);
    }

    #log-water-btn {
      background-color: #B09F85;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
    }

    #log-water-btn img {
      margin-left: 10px;
      vertical-align: middle;
    }
  </style>
</head>

<body>
  <div id="watering-start" class="fade-in" style="position: relative;">
    <h1 class="slide-left" style="margin-top: 5vh; color: #B09F85; font-size: 27px;">Choose your plant</h1>

    <img src="../img/arrowleft.svg" onclick="history.back();" class="slide-left" style="position: absolute; top: 5.5vh; left: 1vw; cursor:pointer;">

    <div id="plant-stat-1" class="fade-in" style="height: 230px; margin-top: 30px; padding: 20px; background-color: #E9EAE1; border-radius: 15px;">

      <form id="time-form1" action="../includes/time.php" method="post">

        <h1 style="font-size: 18px; font-weight: 600; color: #3D4D43;"><?php echo $plantName; ?></h1>

        <h1 style="font-size: 16px; font-weight: 300; color: #3D4D43;"><?php echo $plantType; ?></h1>

        <div id="watered" style="display: flex; align-items: center;font-size: 15px;">
          <img src="../img/drop.svg" style="margin-right: 5px;">Watered <?php echo $diff->format("%a"); ?> Days Ago
        </div>

        <div id="health-stat" style="display: flex; align-items: center;font-size: 15px;">
          <img src="../img/dropg.svg" style="width: 16px;margin-left: 2px; margin-right: 5px;">Can be watered
        </div>

        <h1 id="ph-4" style="margin-top: 9px;">Next watering in <?php echo $water; ?> Day<?php echo $water > 1 ? 's' : ''; ?></h1>

        <button id="log-water-btn" class="button-press">Log watering <img src="../img/dropw.svg"></button>
      </form>

    </div>

  </div>

  <script>
    $(document).ready(function() {
      $("#log-water-btn").click(function(e) {
        e.preventDefault();
        $(this).addClass("fade-out");
        setTimeout(() => {
          $("#time-form1").submit();
        }, 400);
      });
    });
  </script>
</body>

</html>