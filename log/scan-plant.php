<?php
session_start();

//connection to db
$conn = mysqli_connect("localhost", "u739871695_farmium", "Farmium123", "u739871695_web");
$userid = $_SESSION['userid'];

//expired session user
if (!isset($_SESSION["userid"])) {
    echo "<script> alert('Please log in first!');
    window.location.replace('../index'); </script>";
    exit();
}

//delete function of plant (now delete specific plant by name)
if (isset($_POST['deletePlant'])) {
    $deletePlant = $_POST['deletePlant'];
    $plantName = $_POST['plantName'] ?? '';

    if ($deletePlant == 'deletePlant' && !empty($plantName)) {
        $stmt = mysqli_prepare($conn, "DELETE FROM userPlants WHERE usersId = ? AND plant_named = ?");
        mysqli_stmt_bind_param($stmt, "is", $userid, $plantName);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        exit("Deleted");
    }
}

//selects existing plants from db
$sql = "SELECT plant_named, plant_type, lastWatered FROM userPlants WHERE UsersId = $userid";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Farmium</title>
    <style>
        html,
        body {
            overflow-y: visible;
            font-family: Arial, sans-serif;
            background-color: #E9EAE1;
        }

        .plant {
            position: relative;
            background: #fff;
            margin: 10px;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
        }

        .plant img {
            max-height: 80px;
        }

        .dele {
            cursor: pointer;
            font-size: 14px;
            position: absolute;
            right: 15px;
            bottom: 15px;
            background-color: #9F28281A;
            height: 30px;
            width: 80px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9F2828;
            font-weight: bold;
        }

        #add-plant-btn,
        #confirm-plants {
            margin-top: 20px;
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            background: #3395ED;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        #added-plant-container {
            margin-top: 20px;
        }

        .adp-1 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }

        .plant-common-name {
            font-size: 15px;
            font-weight: 600;
            color: #3D4D43;
            margin-top: -5px;
        }
    </style>

    <!--meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="../img/logo.png">
    <link rel="shortcut icon" href="../img/logo.png">
    <link rel="manifest" href="../manifest.json">

    <!--file linked-->
    <link rel="stylesheet" href="../style.css">
    <script src="../node_modules/jquery/dist/jquery.js"></script>
    <script src="../node_modules/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css" />
</head>

<body>
    <!--background border-->
    <div id="start-plants">
        <input type="file" name="photo" id="file" onchange="return fileValidation(), sendIdentification()" style="position: absolute; left:-9999px;" required>

        <h1 style="margin-top: 5vh; color: #B09F85; font-size: 27px;">Plant manager</h1>
        <p style="color: #3D4D43; font-size: 17px; font-weight: 600; margin-top: 5vh">Let's add your plants to Farmium</p>

        <button id="add-plant-btn">Scan Plant <img src="../img/plus-white.svg" style="float:right;"></button>

        <h1 id="invt" style="margin-top:30px;">Your plants</h1>
        <div id="added-plant-container">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $plantType = $row['plant_type'];
                    $lastW = $row['lastWatered'];
                    $plantName = $row['plant_named'];

                    echo '<div class="plant animate__animated animate__fadeInUp">';
                    echo '<img src="../img/cac1.svg" style="float:right; margin-right:10px;">';
                    echo '<h1 class="adp-1">' . htmlspecialchars($plantName) . '</h1>';
                    echo '<h1 class="plant-common-name">' . htmlspecialchars($plantType) . '</h1>';
                    echo '<div class="dele" data-name="' . htmlspecialchars($plantName) . '">Delete</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>

        <button id="confirm-plants">Done</button>
    </div>

    <script src="../index.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#start-plants').addClass('animate__animated animate__fadeIn');

            function sendIdentification() {
                const files = [...document.querySelector('input[type=file]').files];
                const promises = files.map((file) => {
                    return new Promise((resolve, reject) => {
                        const reader = new FileReader();
                        reader.onload = (event) => resolve(event.target.result);
                        reader.readAsDataURL(file);
                    });
                });

                Promise.all(promises).then((base64files) => {
                    const data = {
                        api_key: "kDuvxVTXrfFfjyMrxJEziZEYRJD5zeIps1m5NQNI7oeBPlPRqD",
                        images: base64files,
                        modifiers: ["crops_fast", "similar_images"],
                        plant_language: "en",
                        plant_details: ["common_names", "url", "name_authority", "wiki_description", "taxonomy", "synonyms"],
                    };

                    fetch('https://api.plant.id/v2/identify', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(data),
                        })
                        .then(response => response.json())
                        .then(data => {
                            $("#invt").show();
                            $("#added-plant-container").show();
                            $("#confirm-plants").show();

                            var pCN = data.suggestions[0].plant_details.common_names[0] || "Unknown Plant";

                            var addedPlant = document.createElement("div");
                            addedPlant.setAttribute('class', 'plant animate__animated animate__fadeInUp');

                            var addedPI = document.createElement('img');
                            addedPI.src = '../img/cac1.svg';
                            addedPI.style.float = 'right';

                            var addedPT1 = document.createElement('h1');
                            addedPT1.setAttribute('class', 'adp-1');
                            addedPT1.innerHTML = prompt("Please enter a name for your plant", "My Plant");

                            var addedPT2 = document.createElement('h1');
                            addedPT2.setAttribute('class', 'plant-common-name');
                            addedPT2.textContent = pCN;

                            var dele = document.createElement("div");
                            dele.setAttribute('class', 'dele');
                            dele.setAttribute('data-name', addedPT1.innerHTML);
                            dele.textContent = "Delete";

                            addedPlant.appendChild(addedPI);
                            addedPlant.appendChild(addedPT1);
                            addedPlant.appendChild(addedPT2);
                            addedPlant.appendChild(dele);

                            document.getElementById("added-plant-container").appendChild(addedPlant);

                            bindDelete();
                        })
                        .catch((error) => console.error('Error:', error));
                });
            }

            function bindDelete() {
                $(".dele").off().click(function() {
                    var plantDiv = $(this).closest("div.plant");
                    var pname = $(this).data("name");

                    plantDiv.addClass('animate__animated animate__fadeOutRight');
                    setTimeout(() => {
                        plantDiv.remove();
                        $.ajax({
                            type: "POST",
                            url: "scan-plant.php",
                            data: {
                                deletePlant: 'deletePlant',
                                plantName: pname
                            }
                        });
                    }, 500);
                });
            }

            bindDelete();

            $("#confirm-plants").click(function() {
                const plants = document.querySelectorAll('#added-plant-container .plant');

                if (!plants.length) {
                    alert("You haven't added any plants! Please add one to continue");
                    return;
                }

                const plantData = Array.from(plants).map(plant => ({
                    uid: <?php echo $_SESSION["userid"]; ?>,
                    named: plant.querySelector('.adp-1').textContent,
                    scientificName: plant.querySelector('.plant-common-name').textContent
                }));

                $.ajax({
                    url: '../includes/save.php',
                    type: 'POST',
                    data: {
                        plantArray: JSON.stringify(plantData) // send as JSON string
                    },
                    success: function(response) {
                        console.log("Plants saved:", response);
                        // Now safely redirect
                        window.location.href = "../includes/gpt3-data.php";
                    },
                    error: function(xhr, status, error) {
                        console.error("Save failed:", error);
                        alert("Error saving your plants. Please try again.");
                    }
                });
            });

            $('#add-plant-btn').click(function() {
                $(this).addClass('animate__animated animate__pulse');
                setTimeout(() => {
                    $(this).removeClass('animate__animated animate__pulse');
                    $('#file').click();
                }, 500);
            });

            window.sendIdentification = sendIdentification;
        });
    </script>
</body>

</html>