<?php
declare(type_strict=1);

class User{
 private int $id;
 private string $firtName;
 private string  $lastName ;
 private  string $email;
 private string $password_hash;
 
 public function __construct($id,$first,$last,$email,$password_hash){
 $this->id =$id ;
 $this->firstName =$first ;
 $this->lastName = $last ;
 $this-> email=$email;
 $this -> password_hash =$password_hash;
 }
   public function getId(): int
    {
        return $this->id;
    }

    public function getFullName(): array 
    {
        return [$this-> firstName,this-> lastName];
    }

    public function setfullName(string $first,string $last): void
    {
        $this->firstName =$first ;
        $this->lastName = $last ;
    }
   

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

}
?>
