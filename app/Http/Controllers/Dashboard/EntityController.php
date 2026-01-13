<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\EntityRoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\EntityRequest;
use App\Models\Entity;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EntityController extends Controller
{
    public function index(Request $request): Response
    {
        $stats = [
            [
                'title' => 'Total',
                'value' => 0,
            ],
        ];

        $entities = Entity::query()
            ->with('roles')
            ->paginate();

        $stats[0]['value'] = $entities->count();

        return Inertia::render('dashboard/entity/index', [
            'entities' => $entities,
            'stats' => $stats,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('dashboard/entity/create', [
            'roles' => EntityRoleEnum::cases(),
        ]);
    }

    public function store(EntityRequest $request)
    {
        $created = Entity::create($request->validated());

        $created->roles()->createMany(
            collect($request->roles)->map(fn ($role) => ['name' => $role])->toArray()
        );

        return redirect()->route('dashboard.entidades.show', $created);
    }

    public function show(Entity $entity): Response
    {
        return Inertia::render('dashboard/entity/show', [
            'entity' => $entity->load('roles'),
        ]);
    }

    public function edit(Entity $entity)
    {
        return Inertia::render('dashboard/entity/create', [
            'entity' => $entity->load('roles'),
            'roles' => EntityRoleEnum::cases(),
        ]);
    }

    public function update(EntityRequest $request, Entity $entity)
    {
        $entity->update($request->validated());

        $entity->roles()->delete();

        $entity->roles()->createMany(
            collect($request->roles)->map(fn ($role) => ['name' => $role])->toArray()
        );

        return redirect()->route('dashboard.entidades.index');
    }

    public function destroy(Entity $entity)
    {
        $entity->delete();

        return redirect()->route('dashboard.entidades.index');
    }
}
