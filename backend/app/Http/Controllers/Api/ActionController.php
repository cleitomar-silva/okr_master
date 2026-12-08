<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Support\OkrStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActionController extends Controller
{
    use EnforcesCompanyAccess;

    public function index(Request $request): JsonResponse
    {
        $request->validate(['objective_id' => 'required|integer|exists:objectives,id']);
        $this->assertCompanyAccess($request, $this->companyOfObjective($request->integer('objective_id')));

        $actions = Action::with('users:id,name', 'initiatives:id,action_id,name,completed')
            ->where('objective_id', $request->integer('objective_id'))
            ->orderBy('name')
            ->get()
            ->map(fn (Action $a) => $this->serialize($a));

        return response()->json(['status' => 'ok', 'data' => ['actions' => $actions]]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->assertCanEditOkr($request);

        $validated = $request->validate([
            'objective_id' => 'required|integer|exists:objectives,id',
            'name' => 'required|string|max:255',
            'status' => ['sometimes', 'string', Rule::in(OkrStatus::ALL)],
            'start_date' => 'nullable|date',
            'end_date' => ['nullable', 'date', Rule::when($request->filled('start_date'), 'after_or_equal:start_date')],
            'planned_value' => 'nullable|numeric|min:0',
            'realized_value' => 'nullable|numeric|min:0',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        $this->assertCompanyAccess($request, $this->companyOfObjective($validated['objective_id']));

        $action = Action::create($validated);
        $action->users()->sync($validated['user_ids'] ?? []);

        return response()->json(['status' => 'ok', 'data' => ['action' => $this->serialize($action->fresh('users:id,name', 'initiatives'))]]);
    }

    public function update(Request $request, Action $action): JsonResponse
    {
        $this->assertCanEditOkr($request);
        $this->assertCompanyAccess($request, $this->companyOfAction($action->id));

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => ['sometimes', 'string', Rule::in(OkrStatus::ALL)],
            'start_date' => 'nullable|date',
            'end_date' => ['nullable', 'date', Rule::when($request->filled('start_date'), 'after_or_equal:start_date')],
            'planned_value' => 'nullable|numeric|min:0',
            'realized_value' => 'nullable|numeric|min:0',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        $beforeUserIds = $action->users()->pluck('users.id')->all();

        $action->update($validated);
        $action->users()->sync($validated['user_ids']);

        $action->recordAuditRelationChange($beforeUserIds, $validated['user_ids'], 'responsaveis');

        return response()->json(['status' => 'ok', 'data' => ['action' => $this->serialize($action->fresh('users:id,name', 'initiatives'))]]);
    }

    public function destroy(Request $request, Action $action): JsonResponse
    {
        $this->assertCanDeleteOkr($request);
        $this->assertCompanyAccess($request, $this->companyOfAction($action->id));

        $initiativeCount = $action->initiatives()->count();
        $action->delete();

        return response()->json([
            'status' => 'ok',
            'data' => [
                'impact' => [
                    'message' => "Ação excluída. {$initiativeCount} Iniciativa(s) foram preservadas (exclusão lógica).",
                ],
            ],
        ]);
    }

    public function toggle(Request $request, Action $action): JsonResponse
    {
        $user = $request->user();
        $this->assertCompanyAccess($request, $this->companyOfAction($action->id));

        $linked = $action->users->contains('id', $user->id);

        if (! $user->canManageOkr() && ! $linked) {
            abort(403, 'Você só pode marcar ações às quais está vinculado.');
        }

        $action->update(['completed' => ! $action->completed]);

        return response()->json(['status' => 'ok', 'data' => ['action' => $this->serialize($action->fresh('users:id,name', 'initiatives'))]]);
    }

    private function serialize(Action $action): array
    {
        return [
            'id' => $action->id,
            'name' => $action->name,
            'status' => $action->status,
            'start_date' => $action->start_date?->format('Y-m-d'),
            'end_date' => $action->end_date?->format('Y-m-d'),
            'planned_value' => $action->planned_value,
            'realized_value' => $action->realized_value,
            'completed' => (bool) $action->completed,
            'progress' => $action->progress(),
            'users' => $action->users,
            'initiatives' => $action->initiatives->map(fn ($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'completed' => (bool) $i->completed,
            ]),
        ];
    }
}
