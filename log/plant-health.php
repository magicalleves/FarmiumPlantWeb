<?php
session_start();

$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");

$userid = $_SESSION['userid'];

if (!isset($_SESSION["userid"])) {
  echo "<script>
        alert('Please log in first!');
        window.location.replace('../index');
    </script>";
}

if (isset($_POST['deletePlant'])) {
  $deletePlant = $_POST['deletePlant'];

  if ($deletePlant == 'deletePlant') {
    deletePlant();
  }
}

function deletePlant()
{
  $conn = mysqli_connect("localhost", "u682141182_farmium", "Farmium123", "u682141182_webapp");
  $userid = $_SESSION['userid'];
  $sql = "DELETE FROM userPlants WHERE usersId = $userid";
  mysqli_query($conn, $sql);
}

$sql = "SELECT plant_named, plant_type, lastWatered FROM userPlants WHERE UsersId = $userid";
$result = mysqli_query($conn, $sql);

$plants = [];
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $plants[] = $row;
  }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmium</title>

  <!-- Favicon -->
  <link rel="icon" href="../img/logo.png">
  <link rel="shortcut icon" href="../img/logo.png">
  <link rel="manifest" href="../manifest.json">

  <!-- CSS -->
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <!-- jQuery -->
  <script src="../node_modules/jquery/dist/jquery.min.js"></script>

  <style>
    html,
    body {
      overflow-y: visible;
    }

    .plant {
      position: relative;
    }

    #plant-score-percentage {
      color: #3D4D43;
      font-size: 27px;
      font-weight: 600;
      margin-top: 1vh;
      display: none;
    }

    .dele {
      color: red;
      cursor: pointer;
      text-decoration: underline;
      font-size: 14px;
      font-weight: 100;
      position: absolute;
      right: 60px;
      bottom: 20%;
    }

    .ko-progress-circle {
      margin: 20px auto;
      width: 120px;
      height: 120px;
      background-color: #d9d9d9;
      border-radius: 50%;
      position: absolute;
      top: 45vh;
      display: none;
    }

    .ko-progress-circle .ko-progress-circle__slice,
    .ko-progress-circle .ko-progress-circle__fill {
      width: 120px;
      height: 120px;
      position: absolute;
      border-radius: 50%;
      transition: transform 1s ease-out;
    }

    .ko-progress-circle .ko-progress-circle__slice {
      clip: rect(0px, 120px, 120px, 60px);
    }

    .ko-progress-circle .ko-progress-circle__slice .ko-progress-circle__fill {
      clip: rect(0px, 60px, 120px, 0px);
      background-color: #3D4D43;
    }

    .ko-progress-circle .ko-progress-circle__overlay {
      width: 105px;
      height: 105px;
      position: absolute;
      margin-left: 7.5px;
      margin-top: 7.5px;
      background-color: #fbfbfb;
      border-radius: 50%;
    }

    /* Add a smooth fade-in animation for elements */
    .fade-in {
      display: block;
      animation: fadeIn 1s forwards;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    button {
      cursor: pointer;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      background-color: #B09F85;
      color: white;
      font-weight: 600;
      margin-top: 2vh;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    #confirm-plants {
      display: none;
      margin-top: 2vh;
    }
  </style>
</head>

<body>
  <div id="start-plants" style="position: relative">
    <input type="file" name="photo" id="file" onchange="return fileValidation(), sendIdentification()" style="position: absolute;" required>

    <img src="../img/arrowleft.svg" onclick="history.back()" style="position: absolute; top: 5.5vh; left: 1vw;">
    <h1 style="margin-top: 5vh; color: #B09F85; font-size: 27px;">Plant Health Check</h1>
    <p style="color: #3D4D43; font-size: 17px; font-weight: 600; margin-top: 10vh" id="scan-text">Scan your plant to check its health</p>
    <p style="color: #3D4D43; font-size: 27px; font-weight: 600; margin-top: 10vh; display: none;" id="plant-score">Your Plant score</p>
    <button id="add-plant-btn">Scan Plant <img src="../img/plus-white.svg" style="float:right;"></button>

    <div class="ko-progress-circle" data-progress="0">
      <div class="ko-circle">
        <div class="full ko-progress-circle__slice">
          <div class="ko-progress-circle__fill"></div>
        </div>
        <div class="ko-progress-circle__slice">
          <div class="ko-progress-circle__fill"></div>
          <div class="ko-progress-circle__fill ko-progress-circle__bar"></div>
        </div>
      </div>
      <div class="ko-progress-circle__overlay"></div>
    </div>

    <div id="plant-score-percentage"></div>
    <button id="confirm-plants" onclick="nextp()">Done</button>
  </div>

  <script src="../index.js"></script>

  <script type="text/javascript">
    // Trigger file input
    $('#add-plant-btn').click(function() {
      $('#file').click();
    });

    function sendIdentification() {
      const files = [...document.querySelector('input[type=file]').files];
      const promises = files.map(file => {
        return new Promise((resolve, reject) => {
          const reader = new FileReader();
          reader.onload = event => resolve(event.target.result);
          reader.readAsDataURL(file);
        });
      });

      Promise.all(promises).then(base64files => {
        const data = {
          api_key: "kDuvxVTXrfFfjyMrxJEziZEYRJD5zeIps1m5NQNI7oeBPlPRqD",
          images: base64files,
          modifiers: ["crops_fast", "similar_images"],
          language: "en",
          disease_details: ["cause", "common_names", "classification", "description", "treatment", "url"]
        };

        fetch('https://api.plant.id/v2/health_assessment', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
          })
          .then(response => response.json())
          .then(data => {
            console.log('Success Plant.id API:', data);

            $("#scan-text").hide();
            $("#add-plant-btn").hide();

            $("#plant-score").addClass("animate__animated animate__fadeIn").show();
            $("#plant-score-percentage").addClass("animate__animated animate__fadeIn").show();
            $(".ko-progress-circle").addClass("animate__animated animate__zoomIn").show();

            let perct = data.health_assessment.is_healthy_probability;
            let percentage = Math.floor(perct * 100);

            $(".ko-progress-circle").attr('data-progress', percentage);
            $("#plant-score-percentage").text(percentage + "%");

            $("#confirm-plants").addClass("animate__animated animate__fadeIn").show();

            // Save to last_healthcheck.php
            $.ajax({
              url: "../includes/last_healthcheck.php",
              type: "POST",
              data: {
                percentage: percentage
              },
              success: function(response) {
                console.log(response);
              },
              error: function(xhr, status, error) {
                console.error(error);
              }
            });
          })
          .catch(error => console.error('Error:', error));
      });
    }
  </script>
</body>

</html>