<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuickAccessMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuickAccessMenuController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $available = QuickAccessMenu::availableItems($request->user());
        $validated = $request->validate([
            'items' => ['present', 'array', 'list', 'max:'.count($available)],
            'items.*' => ['required', 'string', 'distinct:strict', Rule::in(array_keys($available))],
        ]);

        QuickAccessMenu::upsert([
            'user_id' => $request->user()->getKey(),
            'items' => json_encode($validated['items'], JSON_THROW_ON_ERROR),
        ], ['user_id'], ['items']);

        return response()->json($validated);
    }
}
