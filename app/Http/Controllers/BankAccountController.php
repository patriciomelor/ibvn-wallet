<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\BankAccount;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::latest()->get();
        return view('wallet.index', compact('accounts'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('wallet.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'bank' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'rut' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'slug' => 'required|string|max:255|unique:bank_accounts,slug',
        ]);

        // Format Chilean account data (remove dots, keep hyphens for RUT or remove as preferred)
        // Usually RUT is formatted without dots and with hyphen (e.g., 12345678-9) or just numbers
        $validated['rut'] = preg_replace('/[^0-9kK-]/', '', $validated['rut']);
        $validated['number'] = preg_replace('/[^0-9]/', '', $validated['number']);
        $validated['slug'] = Str::slug($validated['slug']);
        $validated['user_id'] = auth()->id();

        BankAccount::create($validated);

        return redirect()->route('wallet.index')->with('success', 'Cuenta creada exitosamente.');
    }

    public function show(BankAccount $bankAccount)
    {
        // Public view for QR code link
        return view('wallet.show', compact('bankAccount'));
    }

    public function edit(BankAccount $bankAccount)
    {
        $this->authorizeAdmin();
        return view('wallet.edit', compact('bankAccount'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'bank' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'rut' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'slug' => 'required|string|max:255|unique:bank_accounts,slug,' . $bankAccount->id,
        ]);

        $validated['rut'] = preg_replace('/[^0-9kK-]/', '', $validated['rut']);
        $validated['number'] = preg_replace('/[^0-9]/', '', $validated['number']);
        $validated['slug'] = Str::slug($validated['slug']);

        $bankAccount->update($validated);

        return redirect()->route('wallet.index')->with('success', 'Cuenta actualizada.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        $this->authorizeAdmin();
        $bankAccount->delete();
        return redirect()->route('wallet.index')->with('success', 'Cuenta eliminada.');
    }

    private function authorizeAdmin()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }
    }
}
