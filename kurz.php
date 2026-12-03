<?php

class kurz
{
private int $id;
private string $nazev;
private int $cena;
private int $misto;
 public function ___construct(int $id, string $nazev, int $cena, int $misto)
 {
     $this->id = $id;
     $this->nazev = $nazev;
     $this->cena = $cena;
     $this->misto = $misto;
 }
 public function getId(): int
 {
     return $this->id;
 }
 public function getNazev(): string
 {
     return $this->nazev;
 }
 public function getCena(): int
 {
     return $this->cena;
 }
 public function getMisto(): int
 {
     return $this->misto;
 }
}