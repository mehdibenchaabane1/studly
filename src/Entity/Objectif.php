<?php

namespace App\Entity;

use App\Repository\ObjectifRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ObjectifRepository::class)]
class Objectif
{
   #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column(length: 50)]
    private ?string $priorite = 'Moyenne';

    #[ORM\Column(length: 50)]
    private ?string $statut = 'À faire';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $pourquoi = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $impact = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'objectifs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\OneToMany(mappedBy: 'objectif', targetEntity: Tache::class)]
    private Collection $taches;

     public function __construct()
    {
        $this->taches = new ArrayCollection();
        $this->priorite = 'Moyenne';
        $this->statut = 'À faire';
    }



}

