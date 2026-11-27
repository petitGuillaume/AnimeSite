<!DOCTYPE html>
<html>

<head>
  <title>Rajout Anime</title>
  <link href="ressource/css/rajout_anime.css" rel="stylesheet">

</head>

<body>
    <div class="FormPage">
        <div class="firstLignRajout">
        <div class="form-item">
            <h2>Ajouter un nouvel Anime</h2>

            <form method="post" action="index.php?rajout_anime" enctype="multipart/form-data">
                <div class="firstBlock">
                    <div class="middle">
                        <label>Nom (Japonais):</label>
                        <input type="text" name="name_jp" required><br>

                        <label>Nom (Français):</label>
                        <input type="text" name="name_fr" required><br>

                        <label>Image:</label>
                        <input type="file" name="image" accept=".png, .jpg, .jpeg" required><br>
                    </div>
                    <div class="middle">
                        <label>Synopsis:</label>
                        <textarea name="synopsis" required></textarea><br>

                        <label>Year:</label>
                        <input type="number" name="year" value="1950" required><br>
                    </div>
                </div>

                <div class="firstBlock">
                    <div class="middle">

                        <label>Nombre d'Episodes:</label>
                        <input type="number" name="nb_episodes" min="0" value="0" required><br>

                        <label>Nombre d'OAV:</label>
                        <input type="number" name="nb_oav" min="0" value="0" required><br>

                        <label>Nombre de Films:</label>
                        <input type="number" name="nb_film" min="0" value="0" required><br>
                    </div>

                    <div class="middle">

                        <label>Univers:</label>
                        <select name="id_univers" required>
                            <option value="">Select an option</option>
                            <!-- Populate options with univers from the database -->
                            <?php
                            // Database connection parameters

                            // Check connection
// Récupération des univers
$sql = "SELECT * FROM univers ORDER BY Name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo '<option value="' . htmlspecialchars($row['ID']) . '">'
       . htmlspecialchars($row['Name'])
       . '</option>';
}

                            ?>
                        </select><br>
                        <label>Studio:</label>
                        <select name="id_studio" required>
                            <option value="">Select an option</option>
                            <!-- Populate options with studios from the database -->
                            <?php
                            // Create connection (if you haven't already)
                            $sql = "SELECT * FROM Studios ORDER BY Name ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des studios : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des studios</option>';
}
                            ?>
                        </select><br>
                        <label>créateur:</label>
                        <select name="id_createur" required>
                            <option value="">Select an option</option>
                            <!-- Populate options with studios from the database -->
                            <?php
                            $sql = "SELECT * FROM createurs ORDER BY Name ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des créateurs : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des créateurs</option>';
}
                            ?>
                        </select><br>
                    </div>
                </div>


                <label>Source Anime :</label>
                <select name="id_source">
                    <option value="">Select an option</option>
                    <!-- Populate options with anime from the database -->
                    <?php
                    // Create connection (if you haven't already)
                  $sql = "SELECT * FROM anime ORDER BY Name_Fr ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name_Fr'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des animes : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des animes</option>';
}
                    ?>
                </select><br>

                <label>Anime Type:</label>
                <input type="text" name="anime_type" required><br>



                <label>Genres:</label>
                <div class="BlocGenreRajout">
                    <?php
                   $sql = "SELECT * FROM Genres";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo "
        <div class='MiniBlocGenreRajout'>
            <input type='checkbox' name='genres[]' value='" . htmlspecialchars($row['ID']) . "'>
            " . htmlspecialchars($row['name']) . "
        </div>";
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des genres : ' . $e->getMessage());
    echo "Erreur de chargement des genres.";
}
                    ?>
                </div>


                <input type="hidden" name="form_type" value="add_anime">
                <input type="submit" value="Submit">
            </form>
        </div>

        
        <div class="form-item">

            <h2>Add New film</h2>
            <form method="post" action="index.php?rajout_anime" enctype="multipart/form-data">
            <div class="firstBlock">
                    <div class="middle">
                    <label>Nom (Japonais):</label>
                        <input type="text" name="name_jp" required><br>

                        <label>Nom (Français):</label>
                        <input type="text" name="name_fr" required><br><br>

                <label>Image:</label>
                <input type="file" name="image" accept=".png, .jpg, .jpeg" required><br>
                </div>
                <div class="middle">
                    <label>Synopsis:</label>
                    <textarea name="synopsis_film" required></textarea><br>
                
                    
                    <label>Year:</label>
                    <input type="number" name="year_film" required><br>
                </div>
                </div>
                <div class="SecondBlock">
                    <div class="middle">
                <label>Univers:</label>
                <select name="id_univers" required>
                    <option value="">Select an option</option>
                    <!-- Populate options with univers from the database -->
                    <?php
                    // Database connection parameters
         try {
    $sql = "SELECT * FROM univers ORDER BY Name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des univers : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des univers</option>';
}

                    ?>
                </select><br>
                <label>Studio:</label>
                <select name="id_studio" required>
                    <option value="">Select an option</option>
                    <!-- Populate options with studios from the database -->
                    <?php
                    // Create connection (if you haven't already)
      try {
    $sql = "SELECT * FROM Studios ORDER BY Name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des studios : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des studios</option>';
}
                    ?>
                </select><br>
            <label>créateur:</label>
                <select name="id_createur" required>
                    <option value="">Select an option</option>
                    <!-- Populate options with studios from the database -->
                    <?php
                    // Create connection (if you haven't already)
                   try {
    $sql = "SELECT * FROM createurs ORDER BY Name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des créateurs : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des créateurs</option>';
}
                    ?>
                </select><br>
                </div>
                    <div class="middle">
                <label>Source Anime :</label>
                <select name="id_source">
                    <option value="">Select an option</option>
                    <!-- Populate options with anime from the database -->
                    <?php
                    // Create connection (if you haven't already)
                   try {
    $sql = "SELECT * FROM anime ORDER BY Name_Fr ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<option value="' . htmlspecialchars($row['ID']) . '">'
           . htmlspecialchars($row['Name_Fr'])
           . '</option>';
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des animes : ' . $e->getMessage());
    echo '<option value="">Erreur de chargement des animes</option>';
}
                    ?>
                </select><br>

                    </div></div>

                <label>Genres:</label>
                <div class="BlocGenreRajout">
                <?php
                // Create connection (if you haven't already)
try {
    $sql = "SELECT * FROM Genres";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

        echo "<div class='MiniBlocGenreRajout'>
                <input type='checkbox' name='genres[]' value='" . htmlspecialchars($row['ID']) . "'>
                " . htmlspecialchars($row['name']) . "
              </div>";
    }

} catch (PDOException $e) {
    error_log('Erreur lors de la récupération des genres : ' . $e->getMessage());
    echo "Erreur de chargement des genres.";
}
                ?>

            </div>

                <input type="hidden" name="form_type" value="add_film">
                <input type="submit" value="Submit">
            </form>

        </div>

        </div>


<div class="SecondLignRajout">
        <div class="form-item">

            <h2>Ajouter un Univers</h2>
            <form action="index.php?rajout_anime" method="post">
                <label>Nom de l'Univers</label>
                <input type="text" name="univers_name" required><br>
                <input type="hidden" name="form_type" value="add_univers">
                <input type="submit" name="submit" value="Ajouter">
            </form>
        </div>

        <div class="form-item">

            <h2>Ajouter un studios</h2>
            <form action="index.php?rajout_anime" method="post">
                <label>Nom du studios:</label>
                <input type="text" name="studios_name" required><br>
                <input type="hidden" name="form_type" value="add_studios">
                <input type="submit" name="submit" value="Ajouter">
            </form>
        </div>
        <div class="form-item">

            <h2>Ajouter un createur</h2>
            <form action="index.php?rajout_anime" method="post">
                <label>Nom du createur:</label>
                <input type="text" name="createur_name" required><br>
                <input type="hidden" name="form_type" value="add_createur">
                <input type="submit" name="submit" value="Ajouter">
            </form>
        </div>

        <div class="form-item">

            <h2>Ajouter un genre</h2>
            <form action="index.php?rajout_anime" method="post">
                <label>Nom du genre:</label>
                <input type="text" name="genre_name" required><br>
                <input type="hidden" name="form_type" value="add_genre">
                <input type="submit" name="submit" value="Ajouter">
            </form>
        </div>
</div>
    </div>

</body>

</html>

<!---------
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const fileInput = document.getElementById("fileInput");
        const transferButton = document.getElementById("transferButton");

        transferButton.addEventListener("click", function () {
            const selectedFile = fileInput.files[0];
            if (selectedFile) {
                const formData = new FormData();
                formData.append("file", selectedFile);
                fetch("url_du_script_de_traitement_sur_le_serveur", {
                    method: "POST",
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log("Transfert réussi :", data);
                    })
                    .catch(error => {
                        console.error("Erreur de transfert :", error);
                    });
            }
        });
    });
</script>