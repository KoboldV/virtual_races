<?php


require_once 'config.php';
require_once 'CRUDInterface.php';
require_once 'UserManager.php';

$um = new UserManager($conn);



$testUser = [ 
    'username' => "Marko",
    'email' => "markoma@gmail.com",
    'password' => "sifra123"
];



//  $um -> create($testUser);

// $testUser1 = [
// 'username' => "test2",
//     'email' => "test2@email.com",
//     'password' => "testpass1"
// ];

// // $um -> create($testUser1);

$users =$um->read();

if(count($users)===0) {

echo "<br> No users in this table <br>";
}else{
    echo "<br> Printing users: <br>";
    foreach($users as $u) {
        echo " ID:" . $u['id'] . "  | Username: " . $u['username']. " | Email:" . $u['email']  . "<br>";
    }
};

// $um->delete(1);
// echo " <br> Deleted user with Id 1";

// $um->delete(2);

// echo " <br> Deleted user with Id 2";


// $um-> delete(25);


// echo " <br> All users deleted";

?>