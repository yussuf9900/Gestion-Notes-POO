<?php

declare(strict_types=1);

namespace App\Entity;

class Utilisateur
{
    private int $id;
    private string $nomcomplet;
    private string $login;
    private string $password;
    private Role $role;
    private ?string $nom = null;
    private ?string $prenom = null;
    private ?string $email = null;
    private ?string $telephone = null;

    public function __construct(
        string $nomcomplet,
        string $login,
        string $password,
        Role $role,
        ?string $nom = null,
        ?string $prenom = null,
        ?string $email = null,
        ?string $telephone = null
    ) {
        $this->nomcomplet = $nomcomplet;
        $this->login = $login;
        $this->password = $password;
        $this->role = $role;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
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

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function getInitiales(): string
    {
        if (!empty($this->prenom) && !empty($this->nom)) {
            return strtoupper(mb_substr($this->prenom, 0, 1) . mb_substr($this->nom, 0, 1));
        }

        $parts = explode(' ', trim($this->nomcomplet));
        $init = '';
        foreach ($parts as $p) {
            if (!empty($p)) {
                $init .= mb_substr($p, 0, 1);
            }
        }
        return strtoupper(mb_substr($init, 0, 2));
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

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $nomcomplet = $obj->nomcomplet ?? $obj->nomutilisateur ?? $obj->nomUtilisateur ?? '';
        $login = $obj->login ?? '';
        $password = $obj->password ?? '';
        $nom = $obj->nom ?? null;
        $prenom = $obj->prenom ?? null;
        $email = $obj->email ?? null;
        $telephone = $obj->telephone ?? null;

        $utilisateur = new self(
            nomcomplet: $nomcomplet,
            login: $login,
            password: $password,
            role: Role::toEntity($obj),
            nom: $nom,
            prenom: $prenom,
            email: $email,
            telephone: $telephone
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
