<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Supplier;

class PortfolioController extends Controller
{
    public function destroy(Supplier $supplier, Portfolio $portfolio)
    {
        // Just to test scoped binding
        dd($supplier->id, $portfolio->id);
    }
}
