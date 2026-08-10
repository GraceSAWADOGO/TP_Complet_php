<?php
include'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $firstname=trim($_POST['firstname']??'');
    $lastname=trim($_POST['lastname']??'');
    $age=trim($_POST['age']??'');
    $niveau=trim($_POST['niveau']??'');

    if($firstname===''||$lastname===''||$age==='' || $niveau===''){
        echo"All fields are required.";
    }elseif(!is_numeric($age)||$age<=0){
        echo"Please enter a valid age.";
    }else{
        $stmt=$pdo->prepare("INSERT INTO etudiants (firstname,lastname,age,niveau) VALUES (?,?,?,?)");
        $stmt->execute([$firstname,$lastname,$age,$niveau]);
        echo"Student ".htmlspecialchars($firstname.' '.$lastname,ENT_QUOTES,'UTF-8')." added successfully.";
    }
}
?>