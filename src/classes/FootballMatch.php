<?php

/**
 * Représente un match, avec ses équipes, sa compétition et ses notes.
 * (Nommée FootballMatch car "match" est un mot réservé en PHP 8.)
 */
class FootballMatch {
    public function __construct(
        private int $id,
        private string $dateHeure,
        private ?int $scoreDomicile,
        private ?int $scoreExterieur,
        private string $equipeDomicile,
        private string $equipeExterieur,
        private string $competition,
        private ?float $moyenne,
        private int $nbAvis,
        private ?string $description = null,

        private int $idEquipeDomicile = 0,
        private int $idEquipeExterieur = 0,
    ) {
    }


    public function getId(): int {
        return $this->id;
    }
    public function getEquipeDomicile(): string {
        return $this->equipeDomicile;
    }
    public function getEquipeExterieur(): string {
        return $this->equipeExterieur;
    }
    public function getCompetition(): string {
        return $this->competition;
    }
    public function getMoyenne(): ?float {
        return $this->moyenne;
    }
    public function getNbAvis(): int {
        return $this->nbAvis;
    }
    public function getDescription(): ?string {
        return $this->description;
    }
    public function getDateHeure(): string {
        return $this->dateHeure;
    }
    public function getIdEquipeDomicile(): int {
        return $this->idEquipeDomicile;
    }
    public function getIdEquipeExterieur(): int {
        return $this->idEquipeExterieur;
    }

    public function estJoue(): bool {
        return $this->scoreDomicile !== null;
    }

    public function aDesAvis(): bool {
        return $this->nbAvis > 0;
    }
    public function getHeure(): string {
        return date('H:i', strtotime($this->dateHeure));
    }

    /** "3 – 1", ou "vs" si le match n'est pas encore joué */
    public function getScore(): string {
        if (!$this->estJoue()) {
            return 'vs';
        }
        return $this->scoreDomicile . ' – ' . $this->scoreExterieur;
    }

    /** "Dimanche 4 octobre 2026 · 21:00" */
    public function getDateLongue(array $jours, array $mois): string {
        $timestamp = strtotime($this->dateHeure);

        return $jours[date('w', $timestamp)] . ' ' . date('j', $timestamp) . ' '
            . $mois[date('n', $timestamp)] . ' ' . date('Y', $timestamp) . ' · ' . date('H:i', $timestamp);
    }

    /** "04.10 · 21:00" */
    public function getDateCourte(): string {
        return date('d.m · H:i', strtotime($this->dateHeure));
    }
}
