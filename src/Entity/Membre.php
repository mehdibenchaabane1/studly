<?php

namespace App\Entity;

use App\Repository\MembreRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MembreRepository::class)]
class Membre
{
   #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'membres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\ManyToOne(targetEntity: Groupe::class, inversedBy: 'membres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Groupe $groupe = null;

    #[ORM\Column(length: 50)]
    private ?string $role = 'Membre';

    #[ORM\Column(nullable: true)]
    private ?int $participation = 0;

    #[ORM\Column(nullable: true)]
    private ?int $points_gamification = 0;

    public function __construct()
    {
        $this->role = 'Membre';
        $this->participation = 0;
        $this->points_gamification = 0;
    }
}
