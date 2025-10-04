<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1){
    header("Location: login.php");
    exit;
}

require_once 'config.php';
require_once 'TrackManager.php';
require_once 'PrizesManager.php';

$tm = new TrackManager($conn);
$pm = new PrizesManager($conn);


if(isset($_POST['add_track'])){
    $tm->create([
        'track_name'=>$_POST['track_name'],
        'track_difficulty'=>$_POST['track_difficulty'],
        'track_duration'=>$_POST['track_duration']
    ]);
}


if(isset($_GET['delete_track'])){
    $tm->delete($_GET['delete_track']);
}


if(isset($_POST['add_prize'])){
    $pm->create([
        'track_id'=>$_POST['track_id'],
        'first_place'=>$_POST['first_place'],
        'second_place'=>$_POST['second_place'],
        'third_place'=>$_POST['third_place']
    ]);
}


if(isset($_GET['delete_prize'])){
    $pm->delete($_GET['delete_prize']);
}

$tracks = $tm->read();
$prizes = $pm->read();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Admin Panel</h2>

   
    <h4 class="mt-4">Tracks</h4>
    <form method="POST" class="mb-3">
        <input type="text" name="track_name" placeholder="Track name" required>
        <input type="text" name="track_difficulty" placeholder="Difficulty" required>
        <input type="number" name="track_duration" placeholder="Duration (min)" required>
        <button type="submit" name="add_track" class="btn btn-primary btn-sm">Add Track</button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Difficulty</th><th>Duration</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach($tracks as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= $t['track_name'] ?></td>
                <td><?= $t['track_difficulty'] ?></td>
                <td><?= $t['track_duration'] ?></td>
                <td><a href="?delete_track=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

   
    <h4 class="mt-5">Prizes</h4>
    <form method="POST" class="mb-3">
        <select name="track_id" required>
            <option value="">Select Track</option>
            <?php foreach($tracks as $t): ?>
                <option value="<?= $t['id'] ?>"><?= $t['track_name'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" step="0.01" name="first_place" placeholder="1st Place" required>
        <input type="number" step="0.01" name="second_place" placeholder="2nd Place" required>
        <input type="number" step="0.01" name="third_place" placeholder="3rd Place" required>
        <button type="submit" name="add_prize" class="btn btn-primary btn-sm">Add Prize</button>
    </form>

    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Track</th><th>1st</th><th>2nd</th><th>3rd</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach($prizes as $p): 
                $trackName = $conn->query("SELECT track_name FROM tracks WHERE id=".$p['track_id'])->fetch_assoc()['track_name'];
            ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $trackName ?></td>
                <td><?= $p['first_place'] ?></td>
                <td><?= $p['second_place'] ?></td>
                <td><?= $p['third_place'] ?></td>
                <td><a href="?delete_prize=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>