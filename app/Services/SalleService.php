<?php

namespace App\Services;

use App\Models\Salle;

class SalleService
{
    public function getAll(array $filters = [])
    {
        $query = Salle::with('categorie');
        $this->applyFilters($query, $filters);

        return $query->latest()->paginate(8)->withQueryString();
    }

    public function getForResponsable($responsable, array $filters = [])
    {
        $query = $responsable->salles()->with('categorie');
        $this->applyFilters($query, $filters);

        return $query->latest()->paginate(8)->withQueryString();
    }

    private function applyFilters($query, array $filters): void
    {
        if (($filters['status'] ?? null) === 'approved') {
            $query->where('status', 'approved');
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($rooms) use ($search) {
                $rooms->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['categorie_id'])) {
            $query->where('categorie_id', $filters['categorie_id']);
        }

        if (!empty($filters['capacity'])) {
            $query->where('capacity', '>=', $filters['capacity']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (!empty($filters['guests'])) {
            $query->where('capacity', '>=', $filters['guests']);
        }

        if (!empty($filters['date'])) {
            $date = $filters['date'];
            $query->whereDoesntHave('reservations', function ($reservations) use ($date) {
                $reservations->whereIn('status', ['pending', 'success'])
                    ->whereDate('start_date', '<=', $date)
                    ->whereDate('end_date', '>=', $date);
            });
        }
    }

    public function getFeatured($limit = 4)
    {
        return Salle::with('categorie')
            ->where('status', 'approved')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getById($id)
    {
        return Salle::with('categorie')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Salle::create($data);
    }

    public function update($id, array $data)
    {
        $salle = Salle::findOrFail($id);
        $salle->update($data);

        return $salle;
    }

    public function delete($id)
    {
        $salle = Salle::findOrFail($id);
        $salle->delete();

        return true;
    }

    public function getByCategoryId($categoryId)
    {
        return Salle::where('categorie_id', $categoryId)
            ->where('status', 'approved')
            ->with('categorie')
            ->latest()
            ->paginate(8)
            ->withQueryString();
    }
}
