<?php

namespace App\Policies;

use App\Models\Store;
use App\Models\User;

class StorePolicy
{
    public function viewAny(User $user)
    {
        // tout le monde peut voir la liste, mais filtrée dans le controller
        return $user->hasAnyRole(['admin', 'manager', 'user']);
    }

    public function view(User $user, Store $store)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        // manager et user ne voient que leur company
        return $store->company_id === $user->company_id;
    }

    public function create(User $user)
    {
        // admin + manager peuvent créer
        if ($user->hasRole('admin')) return true;

        if ($user->hasRole('manager')) {
            return $store->company_id === $user->company_id;
        }

        return false;
    }

    public function update(User $user, Store $store)
    {


        if ($user->hasRole('admin')) {
            return true;
        }

        // manager peut modifier uniquement les stores de sa company
        if ($user->hasRole('manager')) {
            return $store->company_id === $user->company_id;
        }

        // user normal → jamais
        return false;
    }

    public function delete(User $user, Store $store)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        // manager peut supprimer uniquement les stores de sa company
        if ($user->hasRole('manager')) {
            return $store->company_id === $user->company_id;
        }

        // user normal → jamais
        return false;
    }
}
