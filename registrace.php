<?php

class registrace
{
private int $kurzId;
private int $uzivatelId;
private datetime $datum;

public function __construct(int $kurzid, int $uzivatelid, int $datumTimestamp)
{
    $kurzId = $kurzid;
    $uzivatelId = $uzivatelid;
    $datum = date('d/m/Y', $datumTimestamp);
}
public function getKurzId(): int
{
    return $this->kurzId;
}
public function getUzivatelId(): int
{
    return $this->uzivatelId;
}
public function getDatum(): datetime
{
    return $this->datum;
}
}