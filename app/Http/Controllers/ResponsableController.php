<?php

namespace App\Http\Controllers;

use App\Models\Responsable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Salle;

class ResponsableController extends Controller
{
    public function index()
    {
        $responsables = Responsable::all();

        return view('responsable.index', compact('responsables'));
    }

    public function create()
    {
        return view('responsable.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                'unique:responsables,email',
                'unique:clients,email',
            ],
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'responsable',
            ]);

            Responsable::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'user_id' => $user->id,
                'status' => 'approved',
            ]);
        });

        return redirect()
            ->route('responsable.index')
            ->with('success', 'Responsable créé avec succès.');
    }

    public function approve($id)
    {
        $responsable = Responsable::with('salles')->findOrFail($id);
        $responsable->update(['status' => 'approved']);

        Salle::where('responsable_id', $responsable->id)
            ->update([
                'status' => 'approved',
                'availability' => true,
            ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Demande approuvée. Le responsable peut maintenant se connecter.');
    }

    public function reject($id)
    {
        $responsable = Responsable::findOrFail($id);
        $responsable->update(['status' => 'rejected']);

        Salle::where('responsable_id', $responsable->id)
            ->update([
                'status' => 'rejected',
                'availability' => false,
            ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Demande refusée.');
    }

    public function show($id)
    {
        $responsable = Responsable::findOrFail($id);

        return view('responsable.show', compact('responsable'));
    }

    public function edit($id)
    {
        $responsable = Responsable::findOrFail($id);

        return view('responsable.edit', compact('responsable'));
    }

    public function update(Request $request, $id)
    {
        $responsable = Responsable::with('user')->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($responsable->user_id),
                Rule::unique('responsables', 'email')->ignore($responsable->id),
                'unique:clients,email',
            ],
            'password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($responsable, $data) {
            $user = $responsable->user;

            if (!$user) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'] ?? $responsable->password,
                    'role' => 'responsable',
                ]);
            }

            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => 'responsable',
            ];
            $responsableData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'user_id' => $user->id,
            ];

            if (!empty($data['password'])) {
                $userData['password'] = $data['password'];
                $responsableData['password'] = $data['password'];
            }

            $user->update($userData);
            $responsable->update($responsableData);
        });

        return redirect()
            ->route('responsable.index')
            ->with('success', 'Responsable modifié avec succès.');
    }

    public function destroy($id)
    {
        $responsable = Responsable::findOrFail($id);

        $responsable->delete();

        return redirect()
            ->route('responsable.index')
            ->with('success', 'Responsable supprimé avec succès.');
    }
}