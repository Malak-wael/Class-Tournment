<?php
include './inc/header.php';
include("./inc/database.php");

?>
<h3 class="text-white bg-primary p-3 rounded mb-4 mt-4 text-center">Matches Management</h3>
<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $team1_id = $_POST["team1_id"];
    $team2_id = $_POST["team2_id"];
    $team1_goals = $_POST["team1_goals"];
    $team2_goals = $_POST["team2_goals"];
    $match_date = $_POST["match_date"];

    // 1️⃣ INSERT MATCH
    $stmt = $pdo->prepare("INSERT INTO matches 
    (team1_id, team2_id, team1_goals, team2_goals, match_date) 
    VALUES (?,?,?,?,?)");
    $stmt->execute([$team1_id, $team2_id, $team1_goals, $team2_goals, $match_date]);


    // 2️⃣ حساب النقاط
    $pointsforTeam1 = 0;
    $pointsforTeam2 = 0;

    if ($team1_goals > $team2_goals) {
        $pointsforTeam1 = 3;
    } elseif ($team1_goals == $team2_goals) {
        $pointsforTeam1 = 1;
        $pointsforTeam2 = 1;
    } else {
        $pointsforTeam2 = 3;
    }


    // 3️⃣ UPDATE TEAM 1
    $stmt = $pdo->prepare("UPDATE teams 
        SET points = points + ?, 
            goals_scored = goals_scored + ?, 
            goals_against = goals_against + ? 
        WHERE id = ?");
    $stmt->execute([$pointsforTeam1, $team1_goals, $team2_goals, $team1_id]);


    // 4️⃣ UPDATE TEAM 2
    $stmt->execute([$pointsforTeam2, $team2_goals, $team1_goals, $team2_id]);


    // 5️⃣ Redirect في الآخر
    header("Location: matches.php");
}
?>
<form method="post" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <select name="team1_id" class="form-select">
                <?php
                $teams = $pdo->query('SELECT * from teams');
                foreach ($teams as $team): ?>
                    <option value="<?= $team['id'] ?>"><?= $team['class_name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-1">
            <input type="number" class="form-control" name="team1_goals">
        </div>
        <div class="col-md-1">
            <input type="number" class="form-control" name="team2_goals">
        </div>
        <div class="col-md-3">
            <select name="team2_id" class="form-select">
                <?php
                $teams = $pdo->query('SELECT * from teams');
                foreach ($teams as $team): ?>
                    <option value="<?= $team['id'] ?>"><?= $team['class_name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" name="match_date">
        </div>
        <div class="col-md-1">
            <button class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
<?php
$matches = $pdo->query('SELECT team1.class_name AS team1name , team2.class_name AS team2name ,matches.match_date ,matches.team1_goals ,
matches.team2_goals FROM  matches LEFT JOIN teams AS team1 ON team1.id=matches.team1_id
LEFT JOIN teams AS team2 ON team2.id=matches.team2_id');

?>
<table class="table table-dark table-hover">
    <thead>
        <tr>
            <td>Class Name</td>
            <td>Points</td>
            <td>Goals For</td>
            <td>Actions</td>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($matches as $match): ?>

            <tr>
                <td><?= $match['match_date'] ?></td>
                <td><?= $match['team1name'] ?> vs<?= $match['team2name'] ?></td>
                <td><?= $match['team1_goals'] ?>vs<?= $match['team2_goals'] ?></td>
                <td>
                    <a class="btn btn-primary" href="">Edit</a>
                    <a class="btn btn-danger" href="">Delete</a>
                </td>
            </tr>
        <?php endforeach ?>

    </tbody>

</table>
<?php
include './inc/footer.php'
?>