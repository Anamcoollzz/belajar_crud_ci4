<?php

namespace App\Libraries;

use CodeIgniter\Shield\Entities\User;

class LaravelLikeAuth
{
    private static ?self $instance = null;

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    /** Login attempt */
    public function attempt(array $credentials): bool
    {
        $auth = service('auth');
        return $auth->attempt($credentials);
    }

    /** Apakah sudah login */
    public function check(): bool
    {
        // return service('auth')->check();
        // dd(service('auth'));
        return service('auth')->loggedIn();
    }

    /** Belum login? */
    public function guest(): bool
    {
        return ! $this->check();
    }

    /** Ambil user aktif */
    public function user(): ?User
    {
        return service('auth')->user();
    }

    /** Ambil ID user aktif */
    public function id(): ?int
    {
        return service('auth')->id();
    }

    /** Paksa login user tertentu */
    public function login(User $user): void
    {
        service('auth')->login($user);
    }

    /** Logout */
    public function logout(): void
    {
        service('auth')->logout();
    }

    /** Cek role (jika pakai groups) */
    public function hasRole(string $group): bool
    {
        $user = $this->user();
        return $user ? $user->inGroup($group) : false;
    }

    /** Cek permission */
    public function can(string $permission): bool
    {
        $user = $this->user();
        return $user ? $user->can($permission) : false;
    }
}
