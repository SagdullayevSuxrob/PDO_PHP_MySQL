<!-- PDO PHP va MySql ni birga ishlatishni o'ganish -->
<?php
 
require 'database.php';

// $stmt = $pdo->query('SELECT * FROM users');
// $stmt->setFetchMode(PDO::FETCH_ASSOC );

$sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
$stmt = $pdo->prepare($sql);
$stmt->execute([ 
    'name' => 'Suxrob', 
    'email' => 'suxrobsagdullayev5@gmail.com' 
]); 
// $users = $stmt->fetchAll();

/* foreach ( $users as $user){
    echo $user ["name"] . "<br>";
} */

var_dump ($users);

?>