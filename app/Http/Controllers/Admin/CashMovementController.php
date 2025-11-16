<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class CashMovementController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->get('date');
        $query = CashMovement::orderByDesc('movement_date')->orderByDesc('id');
        if ($date) {
            $query->where('movement_date', $date);
        }
        $movements = $query->paginate(20)->withQueryString();
        return view('admin.cash.index', [
            'movements' => $movements,
            'date' => $date,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'movement_date' => ['required','date'],
            'type' => ['required','in:in,out'],
            'amount' => ['required','numeric','min:0'],
            'category' => ['nullable','string','max:120'],
            'description' => ['nullable','string'],
        ]);

        CashMovement::create($data);
        return redirect()->back()->with('success','Kasa hareketi eklendi.');
    }

    public function destroy(CashMovement $cashMovement): RedirectResponse
    {
        $cashMovement->delete();
        return redirect()->back()->with('success','Kasa hareketi silindi.');
    }
}

