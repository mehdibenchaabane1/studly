<?php

namespace App\Entity;

use App\Repository\ProjetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'En cours';

    #[ORM\ManyToOne(targetEntity: Groupe::class, inversedBy: 'projets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Groupe $groupe = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $ressources = null;

    #[ORM\Column(nullable: true)]
    private ?int $avancement = 0;

    public function __construct()
    {
        $this->statut = 'En cours';
        $this->avancement = 0;
    }
}
