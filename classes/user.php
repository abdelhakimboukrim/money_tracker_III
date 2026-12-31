<?php
declare(type_strict=1);

class User{
 private int $id;
 private string $firtName;
 private string  $lastName ;
 private  string $email;
 private string $password_hash;
 
 public function __construct($id,$firtName,$lastName,$email,$password_hash){

 }

}
?>
