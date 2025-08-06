<?php

namespace App\services;

use App\Models\Tache;
use Illuminate\Support\Facades\DB;

class TacheService
{
    public function index()
    {
        return Tache::with('sousTaches')->get();
    }

    public function store(array $data)
    {
        return Tache::create($data);
    }

    public function show($id)
    {
        return Tache::with('sousTaches')->findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $tache = Tache::findOrFail($id);
        $tache->update($data);
        return $tache;
    }

    public function destroy($id)
    {
        $tache = Tache::findOrFail($id);
        return $tache->delete();
    }
}
