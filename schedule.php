<?php
include("./inc/database.php");
include 'inc/header.php';
$pageTitle = "Match Schedule";

// Upcoming Matches
$upcomingMatches = $pdo->query("
    SELECT 
        m.id,
        m.team1_goals,
        m.team2_goals,
        m.match_date,
        t1.class_name AS team1_name,
        t2.class_name AS team2_name
    FROM matches m
    INNER JOIN teams t1 ON m.team1_id = t1.id
    INNER JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date > NOW()
    ORDER BY m.match_date ASC
")->fetchAll();

// Past Matches
$pastMatches = $pdo->query("
    SELECT 
        m.id,
        m.team1_goals,
        m.team2_goals,
        m.match_date,
        t1.class_name AS team1_name,
        t2.class_name AS team2_name
    FROM matches m
    INNER JOIN teams t1 ON m.team1_id = t1.id
    INNER JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date <= NOW()
    ORDER BY m.match_date DESC
")->fetchAll();
?>

<div class="card mb-4 mt-2">
    <div class="card-header ">
        <h2 class="text-center fw-bold mb-5  display-6">
            Match Schedule
        </h2>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs" id="scheduleTabs" role="tablist">
            <li class="nav-item" role="presentation">


                <button class="nav-link active" id="upcoming-tab"

                    data-bs-toggle="tab"
                    data-bs-target="#upcoming" type="button" role="tab">
                    Upcoming Matches
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="past-tab" data-bs-toggle="tab"
                    data-bs-target="#past" type="button" role="tab">
                    Recent Results
                </button>
            </li>
        </ul>

        <!-- ================= Upcoming Matches ================= -->

        <div class="tab-content p-3 border border-top-0 rounded-bottom">
            <div class="tab-pane fade show active" id="upcoming"
                role="tabpanel">
                <?php if (count($upcomingMatches) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($upcomingMatches as $match): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1"><?=
                                                        htmlspecialchars($match['team1_name']) ?> vs

                                        <?= htmlspecialchars($match['team2_name']) ?></h5>
                                    <small><?= date(
                                                'D, M j',
                                                strtotime($match['match_date'])
                                            ) ?></small>
                                </div>
                                <p class="mb-1">
                                    <span class="badge bg-info text-dark">
                                        <?= date('g:i A', strtotime($match['match_date']))
                                        ?>
                                    </span>
                                    <span class="badge bg-secondary">
                                        Field #1
                                    </span>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No upcoming matches
                        scheduled yet.</div>
                <?php endif; ?>
            </div>

            <!-- ================= Past Matches ================= -->

            <div class="tab-pane fade" id="past" role="tabpanel">
                <h4 class="fw-bold text-uppercase mb-4 border-start border-4 border-danger ps-3">
                    Recent Results
                </h4>

                <?php if (count($pastMatches) > 0): ?>
                    <div class="timeline">
                        <?php foreach ($pastMatches as $match): ?>
                            <div class="timeline-item past p-4 mb-4 rounded-4">

                                <div class="d-flex justify-content-between align-items-center flex-wrap">

                                    <div class="teams fw-semibold fs-5">
                                        <?= htmlspecialchars($match['team1_name']) ?>

                                        <span class="score mx-3 px-3 py-1 rounded-pill">
                                            <?= $match['team1_goals'] ?> - <?= $match['team2_goals'] ?>
                                        </span>

                                        <?= htmlspecialchars($match['team2_name']) ?>
                                    </div>

                                    <div class="date text-end">
                                        <div class="fw-bold text-danger">
                                            <?= date('d M Y', strtotime($match['match_date'])) ?>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border text-center">
                        No match results availableyet </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php include 'inc/footer.php'; ?>