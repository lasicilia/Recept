<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\SalleService;
use App\Models\Responsable;
use Illuminate\Http\Request;
use App\Models\Salle;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class SalleController extends Controller
{
    protected $salleService;
    protected $categoryService;

    public function __construct(
        SalleService $salleService,
        CategoryService $categoryService
    ) {
        $this->salleService = $salleService;
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:255',
            'categorie_id' => 'nullable|integer|exists:categories,id',
            'capacity' => 'nullable|integer|min:1',
            'max_price' => 'nullable|numeric|min:0',
            'city' => 'nullable|string|max:255',
            'date' => 'nullable|date|after_or_equal:today',
            'guests' => 'nullable|integer|min:1',
        ]);

        if (Auth::check() && Auth::user()->role === 'responsable') {
            $responsable = Auth::user()->responsable;
            $salles = $responsable
                ? $this->salleService->getForResponsable($responsable, $filters)
                : Salle::whereRaw('1 = 0')->paginate(8);
        } elseif (!Auth::check() || Auth::user()->role !== 'admin') {
            $filters['status'] = 'approved';
            $salles = $this->salleService->getAll($filters);
        } else {
            $salles = $this->salleService->getAll($filters);
        }

        $categories = $this->categoryService->getAll();

        return view('salle.index', compact('salles', 'categories'));
    }

    public function show($id)
    {
        $salle = $this->salleService->getById($id);

        if (Auth::check() && Auth::user()->role === 'responsable') {
            $this->authorizeSalle($salle);
        }

        if (
            (!Auth::check() || Auth::user()->role === 'client')
            && $salle->status !== 'approved'
        ) {
            abort(404);
        }

        return view('salle.show', compact('salle'));
    }

    public function create()
    {
        $categories = $this->categoryService->getAll();

        $responsables = Auth::user()->role === 'admin'
            ? Responsable::all()
            : collect();

        return view('salle.create', compact('categories', 'responsables'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'installment_count' => 'required|integer|min:1|max:12',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'gamme' => ['required', Rule::in(['standard', 'vip'])],
            'requires_caution' => 'nullable|boolean',
            'caution_amount' => 'nullable|numeric|min:0',
        ]);

        $data['gamme'] = $request->gamme;
        $data['installment_count'] = $request->installment_count;
        $data['status'] = 'approved';
        $data['availability'] = true;
        $data['requires_caution'] = $request->boolean('requires_caution');
        $data['caution_amount'] = $request->boolean('requires_caution')
            ? $request->caution_amount
            : null;

        if (Auth::user()->role === 'admin') {
            $request->validate([
                'responsable_id' => 'required|exists:responsables,id',
            ]);

            $data['responsable_id'] = $request->responsable_id;
        } else {
            $responsable = Responsable::where(
                'user_id',
                Auth::id()
            )->firstOrFail();

            $data['responsable_id'] = $responsable->id;
        }

        $this->salleService->create($data);

        return $this->redirectAfterSalleAction('Salle créée avec succès.');
    }

    public function registrationForm()
    {
        $categories = $this->categoryService->getAll();

        return view('salle.registration', compact('categories'));
    }

    public function submitRegistration(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'installment_count' => 'required|integer|min:1|max:12',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'categorie_id' => 'required|exists:categories,id',
            'gamme' => ['required', Rule::in(['standard', 'vip'])],
            'requires_caution' => 'required|boolean',
            'caution_amount' => 'nullable|required_if:requires_caution,1|numeric|min:0',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:5120',
            'responsable_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                'unique:responsables,email',
                'unique:clients,email',
            ],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('salles', 'public');
            }
        }

        DB::transaction(function () use ($data, $imagePaths) {
            $user = \App\Models\User::create([
                'name' => $data['responsable_name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'responsable',
            ]);

            $responsable = Responsable::create([
                'name' => $data['responsable_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'],
                'user_id' => $user->id,
                'status' => 'pending',
            ]);

            Salle::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'capacity' => $data['capacity'],
                'price' => $data['price'],
                'installment_count' => $data['installment_count'],
                'address' => $data['address'],
                'city' => $data['city'],
                'categorie_id' => $data['categorie_id'],
                'gamme' => $data['gamme'],
                'requires_caution' => (bool) $data['requires_caution'],
                'caution_amount' => $data['requires_caution'] ? $data['caution_amount'] : null,
                'responsable_id' => $responsable->id,
                'status' => 'pending',
                'availability' => false,
                'image' => $imagePaths[0] ?? null,
                'images' => $imagePaths,
            ]);
        });

        return redirect()
            ->route('login')
            ->with('success', 'Votre demande a été envoyée. Elle sera publiée après validation par l’administrateur.');
    }

    public function edit($id)
    {
        $salle = Salle::findOrFail($id);

        $this->authorizeSalle($salle);

        $categories = $this->categoryService->getAll();

        $responsables = Auth::user()->role === 'admin'
            ? Responsable::all()
            : collect();

        return view('salle.edit', compact(
            'salle',
            'categories',
            'responsables'
        ));
    }

    public function update(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);

        $this->authorizeSalle($salle);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'installment_count' => 'required|integer|min:1|max:12',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'gamme' => ['required', Rule::in(['standard', 'vip'])],
            'requires_caution' => 'nullable|boolean',
            'caution_amount' => 'nullable|numeric|min:0',
        ]);

        $data['gamme'] = $request->gamme;
        $data['installment_count'] = $request->installment_count;
        $data['requires_caution'] = $request->boolean('requires_caution');
        $data['caution_amount'] = $request->boolean('requires_caution')
            ? $request->caution_amount
            : null;

        if (Auth::user()->role === 'admin') {
            $request->validate([
                'responsable_id' => 'required|exists:responsables,id',
            ]);

            $data['responsable_id'] = $request->responsable_id;
        }

        $salle = $this->salleService->update($id, $data);

        if (Auth::user()->role === 'admin') {
            Reservation::where('salle_id', $salle->id)
                ->update(['responsable_id' => $salle->responsable_id]);
        }

        return $this->redirectAfterSalleAction('Salle mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $salle = Salle::findOrFail($id);

        $this->authorizeSalle($salle);

        if ($salle->reservations()->exists()) {
            return back()->with(
                'error',
                'Cette salle ne peut pas être supprimée car elle possède déjà des réservations.'
            );
        }

        $this->salleService->delete($id);

        return $this->redirectAfterSalleAction('Salle supprimée avec succès.');
    }

    private function authorizeSalle(Salle $salle)
    {
        if (Auth::user()->role === 'admin') {
            return;
        }

        $responsable = Responsable::where(
            'user_id',
            Auth::id()
        )->firstOrFail();

        abort_unless(
            $salle->responsable_id == $responsable->id,
            403,
            'Vous ne pouvez pas gérer cette salle.'
        );
    }

    private function redirectAfterSalleAction(string $message)
    {
        $route = Auth::user()->role === 'admin'
            ? 'admin.dashboard'
            : 'responsable.dashboard';

        return redirect()
            ->route($route)
            ->with('success', $message);
    }
}

