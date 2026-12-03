<?php

class ucet
{
 private int $id;
 private string $jmeno;
 private string $heslo;
 public function __construct(int $id, string $jmeno, string $heslo)
 {
    $this -> id = $id;
    $this -> jmeno = $jmeno;
    $this -> heslo = $heslo;
 }
 public function getId(): int
 {
     return $this -> id;
 }
 public function getJmeno(): string
 {
     return $this -> jmeno;
 }
 public function getHeslo(): string
 {
     return $this -> heslo;
 }
}