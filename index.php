<?php
include("./inc/header.php");
include("./inc/database.php");






?>


<div class="container mt-5">
    <h2 class="mb-4">Football Matches Schedule</h2>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Team 1</th>
                <th>Team 2</th>
                <th>Date</th>
                <th>Time</th>
                <th>Stadium</th>
                <th>Score</th>
                <th>action</th>

            </tr>
        </thead>
        <tbody>
            <?php foreach($matches as $match): ?>
            <tr>
                <td><?= $match['id'] ?></td>
                <td><?= $match['team1'] ?></td>
                <td><?= $match['team2'] ?></td>
                <td><?= $match['date'] ?></td>
                <td><?= $match['time'] ?></td>
                <td><?= $match['stadium'] ?></td>
                <td><?= $match['score1'] ?> - <?= $match['score2'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
include './inc/footer.php'
?>