<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function hasUsers(): bool
    {
        $db = Database::connection();
        return (int) $db->query('select count(*) from usuarios')->fetchColumn() > 0;
    }

    public static function attempt(string $email, string $password): bool
    {
        $db = Database::connection();
        $stmt = $db->prepare('select id, nome, email, senha_hash, ativo from usuarios where lower(email) = lower(:email) limit 1');
        $stmt->execute(['email' => trim($email)]);
        $user = $stmt->fetch();

        if (!$user || !$user['ativo'] || !password_verify($password, $user['senha_hash'])) {
            return false;
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email'],
        ];

        $update = $db->prepare('update usuarios set ultimo_acesso_em = now() where id = :id');
        $update->execute(['id' => $user['id']]);

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }

    public static function createAdmin(string $name, string $email, string $password): void
    {
        if ($name === '' || $email === '' || strlen($password) < 8) {
            throw new \InvalidArgumentException('Nome, e-mail e senha com minimo de 8 caracteres sao obrigatorios.');
        }

        $db = Database::connection();
        $stmt = $db->prepare('insert into usuarios (nome, email, senha_hash, ativo) values (:nome, :email, :senha, true)');
        $stmt->execute([
            'nome' => $name,
            'email' => $email,
            'senha' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }
}
