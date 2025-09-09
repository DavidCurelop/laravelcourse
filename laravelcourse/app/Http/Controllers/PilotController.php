<?php

namespace App\Http\Controllers;

use App\Models\Pilot;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PilotController extends Controller
{
    public function home(): View
    {
        $viewData = [
            'title'    => 'Pilotos',
            'subtitle' => 'Inicio',
        ];

        return view('home')->with('viewData', $viewData);
    }

    public function create(): View
    {
        $viewData = [
            'title'    => 'Pilotos',
            'subtitle' => 'Registrar piloto',
        ];

        return view('pilots.create')->with('viewData', $viewData);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'city'        => ['required', 'in:LA,Tokio'],
            'nitro_level' => ['required', 'integer', 'min:0'],
        ]);

        Pilot::create($data);

        return back()->with('status', 'Piloto registrado');
    }

    public function index(Request $request): View
    {
        $pilots = Pilot::orderBy('nitro_level')->get();

        $viewData = [
            'title'        => 'Pilotos',
            'subtitle'     => 'Listado',
            'pilots'       => $pilots,
        ];

        return view('pilots.index')->with('viewData', $viewData);
    }

    public function stats(Request $request): View
    {
        $byCity = Pilot::selectRaw('city, COUNT(*) as total')->groupBy('city')->pluck('total', 'city');
        $avgNitro = (float) Pilot::avg('nitro_level');

        $viewData = [
            'title'    => 'Pilotos',
            'subtitle' => 'Estadísticas',
            'counts'   => ['LA' => $byCity['LA'] ?? 0, 'Tokio' => $byCity['Tokio'] ?? 0],
            'avgNitro' => $avgNitro,
        ];

        return view('pilots.stats')->with('viewData', $viewData);
    }
}
