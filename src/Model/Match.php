<?php

class Rencontre
{
    private int $id;
    private string $adversaire;
    private DateTime $date;
    private float $prix;
    private bool $disponible;

    public function __construct(
        int $id, 
        string $adversaire, 
        DateTime $date, 
        float $prix, 
        bool $disponible = true
    ) {
        $this->id = $id;
        $this->setAdversaire($adversaire);
        $this->setDate($date);
        $this->setPrix($prix);
        $this->setDisponible($disponible);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAdversaire(): string
    {
        return $this->adversaire;
    }

    public function setAdversaire(string $adversaire): void
    {
        if (trim($adversaire) === '') {
            throw new InvalidArgumentException("Le nom de l'adversaire ne peut pas être vide.");
        }
        $this->adversaire = $adversaire;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): void
    {
        $this->date = $date;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): void
    {
        if ($prix < 0) {
            throw new InvalidArgumentException('Le prix ne peut pas être négatif.');
        }
        $this->prix = $prix;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): void
    {
        $this->disponible = $disponible;
    }

    public function getDescription(): string
    {
        return $this->adversaire . ' (' . $this->date->format('d/m/Y') . ')';
    }
}