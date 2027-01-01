<?php
declare(strict_types=1);

class User{
 private int $id;
 private string $firtName;
 private string  $lastName ;
 private  string $email;
 private string $password_hash;
 
 public function __construct(int $id, string $first, string $last , string $email,string $password_hash){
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
        return [$this-> firstName,$this-> lastName];
    }

    public function setFullName(string $first,string $last): void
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


    public function getPassword(): string
    {
        return $this->password_hash;
    }

    public function setPassword(string $password_hash): void
    {
        $this->password_hash = $password_hash;
    }
    

}

?>
