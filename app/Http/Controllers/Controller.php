<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Hanya pemilik data atau admin yang boleh mengubah; selain itu 403.
    protected function authorizeOwner($ownerId): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->role === 'admin' || (int) $user->id === (int) $ownerId), 403);
    }
}
