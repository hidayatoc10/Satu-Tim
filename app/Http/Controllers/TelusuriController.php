<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class TelusuriController extends Controller
{
    public function index(Request $request)
    {
        $query = Content::query();

        // cari berdasarkan keyword
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->q . '%')
                    ->orWhere('deskripsi_singkat', 'like', '%' . $request->q . '%');
            });
        }

        // filter jenis/bidang
        if ($request->has('filters')) {
            $filters = $request->filters;

            $query->where(function ($q) use ($filters) {
                foreach ($filters as $f) {
                    $q->orWhere('jenis', $f)
                        ->orWhere('bidang', $f);
                }
            });
        }

        $data = $query->get();

        return view('telusuri', compact('data'));
    }
}
