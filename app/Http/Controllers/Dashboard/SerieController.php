<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\SerieRequest;
use App\Models\Serie;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class SerieController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard/serie/index', [
            'series' => Serie::query()
                ->orderBy('prefix')
                ->paginate(),
        ]);
    }

    public function store(SerieRequest $request)
    {
        Serie::create($request->validated());

        return back();
    }

    public function update(SerieRequest $request, Serie $series)
    {
        if ($request->prefix !== $series->prefix && $series->invoices()->count() > 0) {
            throw ValidationException::withMessages([
                'message' => 'No se puede cambiar el prefijo porque la serie tiene facturas asociadas',
            ]);
        }

        $series->update($request->validated());

        return back();
    }

    public function destroy(Serie $series)
    {
        if ($series->invoices()->count() > 0) {
            throw ValidationException::withMessages([
                'message' => 'No se puede eliminar la serie porque tiene facturas asociadas',
            ]);
        }

        $series->delete();

        return back();
    }
}
