<?php

namespace App\Policies;

use App\Enums\WorkspaceRole;
use App\Models\User;
use App\Models\Workspace;

class WorkspacePolicy
{
// ... (omitted parts managed by start/end line)
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Workspace $workspace): bool
    {
        return $workspace->users()
            ->where('user_id', $user->id)
            ->wherePivotIn('role', [WorkspaceRole::OWNER->value, WorkspaceRole::ADMIN->value])
            ->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Workspace $workspace): bool
    {
        return $workspace->users()
            ->where('user_id', $user->id)
            ->wherePivot('role', WorkspaceRole::OWNER->value)
            ->exists();
    }

    /**
     * Determine whether the user can invite users to the model.
     */
    public function invite(User $user, Workspace $workspace): bool
    {
        return $workspace->users()
            ->where('user_id', $user->id)
            ->wherePivotIn('role', [WorkspaceRole::OWNER->value, WorkspaceRole::ADMIN->value])
            ->exists();
    }
}
