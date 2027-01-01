<?php
CLASS UserRepository {
    private pdo $myPdo;



    public function __construct(pdo $myPdo){
        $this->myPdo = $myPdo;
    }
    
    public function findByEmail(string $email){


    }



}



?>