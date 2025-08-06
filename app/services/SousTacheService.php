<?php

namespace App\services;

use App\Models\SousTache;
use Illuminate\Support\Facades\DB;

class SousTacheService
{
    public function index()
    {
        return SousTache::all();
    }

    public function store(array $data)
    {
        return SousTache::create($data);
    }

    public function show($id)
    {
        return SousTache::findOrFail($id);
    }

    public function update(array $data, $id)
    {
        $sousTache = SousTache::findOrFail($id);
        $sousTache->update($data);
        return $sousTache;
    }

    public function destroy($id)
    {
        $sousTache = SousTache::findOrFail($id);
        return $sousTache->delete();
    }
}
