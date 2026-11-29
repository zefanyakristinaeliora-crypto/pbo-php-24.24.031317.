<?php

declare(strict_types=1);

abstract class Pengguna
{
    public function __construct(
        protected string $id,
        protected string $nama
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    abstract public function getPeran(): string;
}
