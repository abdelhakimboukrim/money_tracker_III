<?php
include "../classes/Category.php";
CLASS CategoryRepository
{
    private PDO $pdo;

    public function __construct(PDO $myPdo)
    {
        $this->pdo = $myPdo;
    }

    public function findByName(string $name , int $createrId): ?Category
    {
        $query = $this -> pdo->prepare('select * from users where name= ? and createdBy = ?');
        $query->execute([$name,$createrId]);
        $fetched = $query->fetch();
        if ($fetched) {
            $category = new Category($fetched['id'], $fetched['name'],$fetched['createdBy']);
            return $category;
        } 
        
    }
    public function findById(int $id, int $createrId): ?Category
    {
        $query = $this-> pdo->prepare('select * from categories where id = ? and and createdBy = ?');
        $query->execute([$id,$createrId]);
        $fetched = $query->fetch();
        if ($fetched) {
           $category = new Category($fetched['id'], $fetched['name'],$fetched['createdBy']);
            return $category;
        }
        
    }
    public function create(Category $newcategory){
        $name=$newCategory->getName();
        $createrId=$newCategory->getCreatorId();
       
        $password_hash =$newuser->getPassword();
        $query = $this-> pdo->prepare('insert into  categories (name,createdBy) values (?,?)');
        $query->execute([$name,$createrId]);
        
    }
}