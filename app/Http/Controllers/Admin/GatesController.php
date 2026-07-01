<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\WithdrawalGate;
use Illuminate\Http\Request;

class GatesController extends Controller {

    public function index()
    {
        return view('admin.gates.index', ['gates' => WithdrawalGate::orderBy('sort_order')->get()]);
    }

    public function store(Request $r)
    {
        $r->validate([
            'gate_type'    => 'required|string|unique:withdrawal_gates',
            'label'        => 'required|string',
            'amount_usd'   => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'instructions' => 'nullable|string',
            'sort_order'   => 'nullable|integer',
            'requires_code'=> 'nullable',
        ]);

        WithdrawalGate::create([
            'gate_type'     => $r->gate_type,
            'label'         => $r->label,
            'amount_usd'    => $r->amount_usd,
            'description'   => $r->description,
            'instructions'  => $r->instructions,
            'sort_order'    => $r->sort_order ?? 0,
            'requires_code' => $r->boolean('requires_code'),
            'is_active'     => false,
        ]);

        return back()->with('success', 'Gate created.');
    }

    public function update(Request $r, WithdrawalGate $gate)
    {
        $r->validate([
            'label'        => 'required|string|max:100',
            'amount_usd'   => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'instructions' => 'nullable|string',
            'sort_order'   => 'nullable|integer',
            'requires_code'=> 'nullable',
        ]);

        $gate->update([
            'label'         => $r->label,
            'amount_usd'    => $r->amount_usd,
            'description'   => $r->description,
            'instructions'  => $r->instructions,
            'sort_order'    => $r->sort_order ?? $gate->sort_order,
            'requires_code' => $r->boolean('requires_code'),
        ]);

        return back()->with('success', "Gate \"{$gate->label}\" updated successfully.");
    }

    public function toggle(WithdrawalGate $gate)
    {
        $gate->update(['is_active' => !$gate->is_active]);
        return back()->with('success', 'Gate ' . ($gate->fresh()->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function destroy(WithdrawalGate $gate)
    {
        $gate->delete();
        return back()->with('success', 'Gate deleted.');
    }
}
