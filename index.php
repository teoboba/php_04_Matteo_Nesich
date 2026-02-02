
<?php 


    $users = [
  ['name' => 'Aldo',
   'surname' => 'Cariola',
   'gender' => 'M'],
];

 foreach($users as $user){

 if($user['gender'] == 'M'){
  echo "Buongiorno Sig. {$user['name']}
  {$user['surname']} ";
 }elseif ($user['gender'] == 'F'){
  echo "Buongiorno Sig.ra {$user['name']} 
  {$user['surname']} ";
 }else {
 echo "Buongiorno {$user['name']} {$user['surname']} ";
 } 

 };
