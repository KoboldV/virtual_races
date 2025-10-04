<?php
session_start();


if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

require_once 'config.php';
require_once 'TrackManager.php';
require_once 'PrizesManager.php';
require_once 'ResultsManager.php';


$tm = new TrackManager($conn);
$pm = new PrizesManager($conn);
$rm = new ResultsManager($conn);

$tracks = $tm->read(); 
$prizes = $pm->read(); 
$results = $rm->read(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Virtual Races Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <span class="navbar-text">
      Logged in as: <?= $_SESSION['username'] ?>
    </span>
    <a href="logout.php" class="btn btn-danger ms-auto">Logout</a>
  </div>
</nav>

<div class="container mt-4">
    <h2>Available Tracks</h2>
    <div class="row">
        <?php foreach($tracks as $track): 
            $trackPrize = array_filter($prizes, fn($p) => $p['track_id'] == $track['id']);
            $trackPrize = array_values($trackPrize)[0] ?? null;
        ?>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= $track['track_name'] ?></h5>
                    <p class="card-text">
                        Difficulty: <?= $track['track_difficulty'] ?><br>
                        Duration: <?= $track['track_duration'] ?> minutes<br>
                        <?php if($trackPrize): ?>
                            Prizes:<br>
                            1st: <?= $trackPrize['first_place'] ?>€<br>
                            2nd: <?= $trackPrize['second_place'] ?>€<br>
                            3rd: <?= $trackPrize['third_place'] ?>€
                        <?php endif; ?>
                    </p>
                    <form method="POST">
                        <button type="button" class="btn btn-success" onclick="alert('Uspesna prijava!')">Prijavi se za trku</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

  
    <h2 class="mt-5">Leaderboard</h2>

<?php
// Grupisanje rezultata po trci
$groupedResults = [];
foreach($results as $r) {
    $trackRes = $conn->query("SELECT track_name FROM tracks WHERE id = ".$r['track_id']);
    $trackRow = $trackRes->fetch_assoc();
    $trackName = $trackRow['track_name'];

    $userRes = $conn->query("SELECT username FROM users WHERE id = ".$r['user_id']);
    $userRow = $userRes->fetch_assoc();

    $groupedResults[$trackName][] = [
        'username' => $userRow['username'],
        'finish_time' => $r['finish_time'],
        'position' => $r['position']
    ];
}

// Prikaz rezultata po trci
foreach($groupedResults as $trackName => $trackResults):
?>
<div class="mt-4">
    <h4><?= $trackName ?></h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Position</th>
                <th>User</th>
                <th>Finish Time</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Sortiranje po poziciji rastuće
            usort($trackResults, fn($a,$b) => $a['position'] <=> $b['position']);
            foreach($trackResults as $res): ?>
            <tr>
                <td><?= $res['position'] ?></td>
                <td><?= $res['username'] ?></td>
                <td><?= $res['finish_time'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endforeach; ?>
</body>
</html>