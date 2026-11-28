<?php
namespace Arsip\Policies;

final class WorkspacePolicy
{
    public const ROLES = ['super_admin'=>'Super Admin', 'staf'=>'Staf', 'pimpinan'=>'Pimpinan'];

    public static function allows(?array $user, array $roles): bool
    {
        return $user && $user['is_active'] && in_array($user['role'], $roles, true);
    }
}
