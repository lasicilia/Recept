<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientControllers extends Controller
{
    public function index()
    {
        $clients = Client::with('user')->get();

        return view('client.index', compact('clients'));
    }

    public function create()
    {
        return view('client.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'client',
            ]);

            Client::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'user_id' => $user->id,
            ]);
        });

        return redirect()
            ->route('client.index')
            ->with('success', 'Client créé avec succès.');
    }

    public function show($id)
    {
        $client = Client::with('user')->findOrFail($id);

        return view('client.show', compact('client'));
    }

    public function edit($id)
    {
        $client = Client::with('user')->findOrFail($id);

        return view('client.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::with('user')->findOrFail($id);

        $userId = $client->user_id;

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:clients,email,' . $id,
                'unique:users,email,' . $userId,
            ],
            'password' => 'nullable|string|min:8',
        ]);

        DB::transaction(function () use ($client, $data) {
            $client->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            if ($client->user) {
                $userData = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                ];

                if (!empty($data['password'])) {
                    $userData['password'] = $data['password'];
                }

                $client->user->update($userData);
            }
        });

        return redirect()
            ->route('client.index')
            ->with('success', 'Client modifié avec succès.');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);

        $client->delete();

        return redirect()
            ->route('client.index')
            ->with('success', 'Client supprimé avec succès.');
    }
}
