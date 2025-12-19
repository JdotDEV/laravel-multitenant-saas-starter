<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\WorkspaceRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Workspace\StoreWorkspaceRequest;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use App\Traits\ApiResponses;

class WorkspaceController extends Controller
{
    use ApiResponses;

    public function index(Request $request): JsonResponse
    {
        return $this->success($request->user()->workspaces);
    }

    public function store(StoreWorkspaceRequest $request): JsonResponse
    {
        $workspace = Workspace::create([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        $request->user()->workspaces()->attach($workspace, ['role' => WorkspaceRole::OWNER->value]);
        $request->user()->update(['current_workspace_id' => $workspace->id]);

        return $this->success($workspace, 'Workspace created successfully', 201);
    }

    public function show(Workspace $workspace): JsonResponse
    {
        // TODO: Authorize
        return $this->success($workspace->load('users'));
    }

    public function switch(Request $request, Workspace $workspace): JsonResponse
    {
        // Validate user belongs to workspace
        if (!$request->user()->workspaces()->where('workspace_id', $workspace->id)->exists()) {
             return $this->error('You do not belong to this workspace', 403);
        }

        $request->user()->update(['current_workspace_id' => $workspace->id]);

        return $this->success($workspace, 'Switched to workspace successfully');
    }

    public function invite(InviteUserRequest $request, Workspace $workspace): JsonResponse
    {
        // TODO: Authorize using policy
        // $this->authorize('invite', $workspace);
        // Note: For now we skip strict policy call in this stub if Policy not strictly registered yet, 
        // but we should use it. Laravel policies auto-discover.

        if ($request->user()->cannot('invite', $workspace)) {
             return $this->error('Unauthorized', 403);
        }

        $user = User::where('email', $request->email)->first();
        // If user doesn't exist, we might want to create a pending invitation. 
        // For simplicity/starter, we assume user exists or invite flow sends email.
        // We will just attach if user exists.

        if (!$user) {
             return $this->error('User not found', 404);
        }

        if ($workspace->users()->where('user_id', $user->id)->exists()) {
            return $this->error('User already in workspace', 422);
        }

        $workspace->users()->attach($user, ['role' => $request->role]);

        return $this->success([], 'User invited successfully');
    }
}
