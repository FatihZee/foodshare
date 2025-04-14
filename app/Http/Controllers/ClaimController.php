<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function index()
    {
        $claims = Claim::all();
        return view('claims.index', compact('claims'));
    }

    public function create()
    {
        return view('claims.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'donation_id' => 'required|exists:donations,id',
            'queue_number' => 'required|integer',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);

        Claim::create($validated);

        return redirect()->route('claims.index')->with('success', 'Claim berhasil ditambahkan.');
    }

    public function show(Claim $claim)
    {
        return view('claims.show', compact('claim'));
    }

    public function edit(Claim $claim)
    {
        return view('claims.edit', compact('claim'));
    }

    public function update(Request $request, Claim $claim)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'donation_id' => 'required|exists:donations,id',
            'queue_number' => 'required|integer',
            'status' => 'required|string',
            'claim_time' => 'required|date',
        ]);

        $claim->update($validated);

        return redirect()->route('claims.index')->with('success', 'Claim berhasil diperbarui.');
    }

    public function destroy(Claim $claim)
    {
        $claim->delete();

        return redirect()->route('claims.index')->with('success', 'Claim berhasil dihapus.');
    }
}