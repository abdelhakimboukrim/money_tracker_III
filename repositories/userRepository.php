<?php
include "../classes/user.php";
CLASS UserRepository
{
    private pdo $myPdo;

    public function __construct(pdo $myPdo)
    {
        $this->myPdo = $myPdo;
    }

    public function findByEmail(string $email): ?user
    {
        $query = $this -> mypdo->prepare('select * from users where email = ?');
        $query->execute([$email]);
        $fetched = $query->fetch();
        if ($fetched) {
            $user = new user($fetched['id'], $fetched['firstName'], $fetched['lastName'], $fetched['email'], $fetched['password_hash']);
            return $user;
        } 
        
    }
    public function findById(int $id): ?user
    {
        $query = $this-> mypdo->prepare('select * from users where id = ?');
        $query->execute([$id]);
        $fetched = $query->fetch();
        if ($fetched) {
            $user = new user($fetched['id'], $fetched['firstName'], $fetched['lastName'], $fetched['email'], $fetched['password_hash']);
            return $user;
        }
        
    }
    public function create(user $newuser){
        $fn=$newuser->getFullName()[0];
        $ln=$newuser->getFullName()[1];
        $email=$newuser->getEmail();
        $password_hash =$newuser->getPassword();
        $query = $this-> mypdo->prepare('insert into  users (fisrtName ,lastName,email,password_hash ) values (?,?,?,?)');
        $query->execute([$fn,$ln,$email,$password_hash]);
        
    }
}

?>