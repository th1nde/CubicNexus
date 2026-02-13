<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255,nullable: true)]
    private ?string $roles = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $pseudominecraft = null;

    #[ORM\Column(length: 255)]
    private ?string $Uuidminecraft = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $Dateinscription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Token = null;

    #[ORM\Column(nullable: true)]
    private ?int $Credit = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?array $Inventory = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getRoles(): ?string
    {
        return $this->roles;
    }

    public function setRoles(string $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPseudominecraft(): ?string
    {
        return $this->pseudominecraft;
    }

    public function setPseudominecraft(string $pseudominecraft): static
    {
        $this->pseudominecraft = $pseudominecraft;

        return $this;
    }

    public function getUuidminecraft(): ?string
    {
        return $this->Uuidminecraft;
    }

    public function setUuidminecraft(string $Uuidminecraft): static
    {
        $this->Uuidminecraft = $Uuidminecraft;

        return $this;
    }

    public function getDateinscription(): ?\DateTime
    {
        return $this->Dateinscription;
    }

    public function setDateinscription(\DateTime $Dateinscription): static
    {
        $this->Dateinscription = $Dateinscription;

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->Token;
    }

    public function setToken(?string $Token): static
    {
        $this->Token = $Token;

        return $this;
    }

    public function getCredit(): ?int
    {
        return $this->Credit;
    }

    public function setCredit(?int $Credit): static
    {
        $this->Credit = $Credit;

        return $this;
    }

    public function getInventory(): ?array
    {
        return $this->Inventory;
    }

    public function setInventory(?array $Inventory): static
    {
        $this->Inventory = $Inventory;

        return $this;
    }

    public function addItem(Item $item){

 
}

}
