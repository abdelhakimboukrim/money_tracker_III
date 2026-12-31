<?php
declare(strict_types=1);

class category{
 private int $id;
 private int $createdBy;
 private string $Name;
 private string  $lastName ;
 
 
 public function __construct(int $id, string $name, int $createdBy){
 $this->id =$id ;
 $this->name =$name ;
 $this->createdBy = $createdBy ;
 
 }
   public function getId(): int
    {
        return $this->id;
    }

    public function getName(): array 
    {
        return $this->name;
    }

    public function setName (string $name): void
    {
        $this->Name =$name ;
       
    }
   

    public function getCreatorId(): string
    {
        return $this->createdBy;
    }

    public function setCreatorId(string $createdBy): void
    {
        $this->createdBy = $createdBy;
    }

}
?>