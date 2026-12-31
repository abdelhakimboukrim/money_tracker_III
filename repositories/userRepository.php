<?php
include "../classes/user.php";
CLASS UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $myPdo)
    {
        $this->pdo = $myPdo;
    }

    public function findByEmail(string $email): ?User
    {
        $query = $this -> pdo->prepare('select * from users where email = ?');
        $query->execute([$email]);
        $fetched = $query->fetch();
        if ($fetched) {
            $user = new user($fetched['id'], $fetched['firstName'], $fetched['lastName'], $fetched['email'], $fetched['password_hash']);
            return $user;
        } 
        
    }
    public function findById(int $id): ?User
    {
        $query = $this-> pdo->prepare('select * from users where id = ?');
        $query->execute([$id]);
        $fetched = $query->fetch();
        if ($fetched) {
            $user = new user($fetched['id'], $fetched['firstName'], $fetched['lastName'], $fetched['email'], $fetched['password_hash']);
            return $user;
        }
        
    }
    public function create(User $newuser){
        $fn=$newuser->getFullName()[0];
        $ln=$newuser->getFullName()[1];
        $email=$newuser->getEmail();
        $password_hash =$newuser->getPassword();
        $query = $this-> pdo->prepare('insert into  users (fisrtName ,lastName,email,password_hash ) values (?,?,?,?)');
        $query->execute([$fn,$ln,$email,$password_hash]);
        
    }
}


require "../classes/user.php" ;
$mark = new user(1,"abcd","avdc","igpygpiu","goutf");
echo $mark->getFullName()[0];
?>
