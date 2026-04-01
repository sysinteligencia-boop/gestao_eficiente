<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Accessor/DAO para a entidade `users`.
 * Contém helpers de busca, criação e atualização de usuários.
 */
final class User
{
    private const ROLE_LEVELS = [
        'ADMINISTRADOR' => 100,
        'PREFEITO' => 90,
        'GESTOR' => 90,
        'SECRETARIO' => 70,
        'DIRETOR' => 50,
        'SETOR' => 50,
        'TECNICO' => 40,
    ];

    /** Retorna o nível numérico da role pelo seu `key`. */
    public static function roleLevelByKey(string $key): int
    {
        return (int)(self::ROLE_LEVELS[strtoupper($key)] ?? 0);
    }

    /** Busca usuário por id, retorna array ou null. */
    public static function findById(int $id): ?array
    {
        $row = DB::query('SELECT * FROM users WHERE id = :id LIMIT 1', ['id' => $id])->fetch();
        return $row ?: null;
    }

    public static function findWithRoleById(int $id): ?array
    {
        $row = DB::query(
            'SELECT u.*, r.`key` AS role_key, r.`name` AS role_name, r.`level` AS role_level
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id
             LIMIT 1',
            ['id' => $id]
        )->fetch();
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $row = DB::query(
            'SELECT * FROM users WHERE email = :email LIMIT 1',
            ['email' => mb_strtolower(trim($email))]
        )->fetch();
        return $row ?: null;
    }

    public static function listAll(): array
    {
        return DB::query(
            'SELECT u.id, u.role_id, u.secretaria_id, u.setor_id, u.unidade_id,
                    u.name, u.email, u.phone, u.address_full, u.job_title, u.is_active,
                    r.`name` AS role_name, r.`key` AS role_key,
                    sec.name AS secretaria_name,
                    s.name AS setor_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN secretarias sec ON sec.id = u.secretaria_id
             LEFT JOIN setores s ON s.id = u.setor_id
             ORDER BY u.name'
        )->fetchAll();
    }

    /** Cria novo usuário e retorna o id inserido. */
    public static function create(array $data): int
    {
        DB::query(
            'INSERT INTO users (role_id, secretaria_id, setor_id, unidade_id, name, email, phone, address_full, job_title, password_hash, is_active)
             VALUES (:role_id, :secretaria_id, :setor_id, :unidade_id, :name, :email, :phone, :address_full, :job_title, :password_hash, :is_active)',
            [
                'role_id' => (int)$data['role_id'],
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'unidade_id' => $data['unidade_id'] !== '' ? (int)$data['unidade_id'] : null,
                'name' => trim((string)$data['name']),
                'email' => mb_strtolower(trim((string)$data['email'])),
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'job_title' => trim((string)($data['job_title'] ?? '')) !== '' ? trim((string)$data['job_title']) : null,
                'password_hash' => (string)$data['password_hash'],
                'is_active' => (int)($data['is_active'] ?? 1),
            ]
        );
        return (int)DB::pdo()->lastInsertId();
    }

    /** Atualiza campos de perfil (nome, email, foto, senha). */
    public static function updateProfile(int $id, array $data): void
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['name'])) {
            $fields[] = 'name = :name';
            $params['name'] = trim((string)$data['name']);
        }
        if (isset($data['email'])) {
            $fields[] = 'email = :email';
            $params['email'] = mb_strtolower(trim((string)$data['email']));
        }
        if (array_key_exists('phone', $data)) {
            $fields[] = 'phone = :phone';
            $phone = trim((string)$data['phone']);
            $params['phone'] = $phone !== '' ? $phone : null;
        }
        if (array_key_exists('photo', $data)) {
            $fields[] = 'photo = :photo';
            $params['photo'] = $data['photo'] !== '' ? (string)$data['photo'] : null;
        }
        if (isset($data['password'])) {
            $fields[] = 'password_hash = :password_hash';
            $params['password_hash'] = password_hash((string)$data['password'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            return;
        }

        DB::query(
            'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id',
            $params
        );
    }

    /** Atualiza dados administrativos do usuário. */
    public static function update(int $id, array $data): void
    {
        DB::query(
            'UPDATE users
             SET role_id = :role_id,
                 secretaria_id = :secretaria_id,
                 setor_id = :setor_id,
                 unidade_id = :unidade_id,
                 name = :name,
                 email = :email,
                 phone = :phone,
                 address_full = :address_full,
                 job_title = :job_title,
                 is_active = :is_active
             WHERE id = :id',
            [
                'id' => $id,
                'role_id' => (int)$data['role_id'],
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'unidade_id' => $data['unidade_id'] !== '' ? (int)$data['unidade_id'] : null,
                'name' => trim((string)$data['name']),
                'email' => mb_strtolower(trim((string)$data['email'])),
                'phone' => trim((string)($data['phone'] ?? '')) !== '' ? trim((string)$data['phone']) : null,
                'address_full' => trim((string)($data['address_full'] ?? '')) !== '' ? trim((string)$data['address_full']) : null,
                'job_title' => trim((string)($data['job_title'] ?? '')) !== '' ? trim((string)$data['job_title']) : null,
                'is_active' => (int)($data['is_active'] ?? 1),
            ]
        );
    }

    public static function updatePassword(int $id, string $passwordHash): void
    {
        DB::query(
            'UPDATE users SET password_hash = :h WHERE id = :id',
            ['id' => $id, 'h' => $passwordHash]
        );
    }

    public static function listTechniciansBySetor(int $setorId): array
    {
        return DB::query(
            'SELECT u.id, u.name, u.setor_id, u.secretaria_id
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.`key` = "TECNICO" AND u.is_active = 1 AND u.setor_id = :sid
             ORDER BY u.name',
            ['sid' => $setorId]
        )->fetchAll();
    }

    public static function countTechniciansBySetor(int $setorId): int
    {
        $row = DB::query(
            'SELECT COUNT(*) AS c
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.`key` = "TECNICO" AND u.is_active = 1 AND u.setor_id = :sid',
            ['sid' => $setorId]
        )->fetch();
        return (int)($row['c'] ?? 0);
    }

    public static function listTechniciansBySecretaria(int $secretariaId): array
    {
        return DB::query(
            'SELECT u.id, u.name, u.secretaria_id, u.setor_id
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.`key` = "TECNICO" AND u.is_active = 1 AND u.secretaria_id = :sid
             ORDER BY u.name',
            ['sid' => $secretariaId]
        )->fetchAll();
    }

    public static function countTechniciansBySecretaria(int $secretariaId): int
    {
        $row = DB::query(
            'SELECT COUNT(*) AS c
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.`key` = "TECNICO" AND u.is_active = 1 AND u.secretaria_id = :sid',
            ['sid' => $secretariaId]
        )->fetch();
        return (int)($row['c'] ?? 0);
    }

    public static function listByRoleKey(string $roleKey): array
    {
        return DB::query(
            'SELECT u.id, u.name, u.email, u.secretaria_id, u.setor_id
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.`key` = :rk AND u.is_active = 1
             ORDER BY u.name',
            ['rk' => strtoupper($roleKey)]
        )->fetchAll();
    }
}
