<?php
declare(strict_types=1);

class category{
 private int $id;
 private int $createdBy;
 private string $Name;

 
 
 public function __construct(int $id, string $name, int $createdBy){
 $this->id =$id ;
 $this->name =$name ;
 $this->createdBy = $createdBy ;
 
 }
   public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string 
    {
        return $this->name;
    }

    public function setName (string $name): void
    {
        $this->Name =$name ;
       
    }
   

    public function getCreatorId(): int
    {
        return $this->createdBy;
    }

    public function setCreatorId(int $createdBy): void
    {
        $this->createdBy = $createdBy;
    }

}
?>