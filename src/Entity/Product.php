<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups; // Import indispensable pour l'API

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Ce produit existe déjà dans votre frigo !')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['product:read'])] // Autorise l'ID en JSON
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(['product:read'])] // Autorise le nom en JSON
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['product:read'])] // Autorise la description en JSON
    private ?string $description = null;

    #[ORM\Column]
    #[Groups(['product:read'])] // Autorise le prix en JSON
    private ?float $price = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    // On ne met pas de Group ici pour éviter d'envoyer tout l'utilisateur (sécurité)
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[Groups(['product:read'])] // Autorise l'info de la tribu en JSON
    private ?Tribu $tribu = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getTribu(): ?Tribu
    {
        return $this->tribu;
    }

    public function setTribu(?Tribu $tribu): static
    {
        $this->tribu = $tribu;

        return $this;
    }
}