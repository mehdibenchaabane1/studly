<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $motDePasse = null;

    #[ORM\Column(length: 50)]
    private ?string $role = null;

    #[ORM\Column(nullable: true)]
    private ?string $photoProfil = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeImmutable $date_inscription = null;


    #[ORM\Column(type: "datetime", nullable: true)]
    private ?\DateTimeImmutable $dernier_login = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = 'Actif';
    //RELATIONS:
    #[ORM\OneToMany(mappedBy: "utilisateur", targetEntity: Action::class)]
    private Collection $actions;

     #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Objectif::class)]
    private Collection $objectifs;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Membre::class)]
    private Collection $membres;

    public function __construct()
    {
        $this->actions = new ArrayCollection();
        $this->objectifs = new ArrayCollection();
        $this->membres = new ArrayCollection();
        $this->date_inscription = new \DateTimeImmutable();
    }
}