<?php

namespace App\Entity;

class Utilisateur
{
    private int $id;
    private string $nomcomplet;
    private string $login;
    private string $password;
    private Role $role;

    public function __construct(string $nomcomplet, string $login, string $password, Role $role)
    {
        $this->nomcomplet = $nomcomplet;
        $this->login = $login;
        $this->password = $password;
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNomComplet(): string
    {
        return $this->nomcomplet;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomComplet(string $nomcomplet): void
    {
        $this->nomcomplet = $nomcomplet;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $nom = $obj->nomutilisateur ?? $obj->nomUtilisateur ?? $obj->nomcomplet ?? '';
        $login = $obj->login ?? '';
        $password = $obj->password ?? '';

        $utilisateur = new self(
            nomcomplet: $nom,
            login: $login,
            password: $password,
            role: Role::toEntity($obj)
        );

        if (isset($obj->utilisateur_id)) {
            $utilisateur->setId((int)$obj->utilisateur_id);
        } elseif (isset($obj->id_utilisateur)) {
            $utilisateur->setId((int)$obj->id_utilisateur);
        } elseif (isset($obj->id)) {
            $utilisateur->setId((int)$obj->id);
        }

        return $utilisateur;
    }
}
