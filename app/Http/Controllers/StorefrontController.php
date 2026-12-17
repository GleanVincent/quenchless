<?php

namespace App\Http\Controllers;

use App\Data\ProductCatalog;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'brands' => ProductCatalog::brands(),
            'highlights' => ProductCatalog::highlights(),
            'featuredProducts' => ProductCatalog::featured(4),
            'whatsappUrl' => ProductCatalog::whatsappUrl(),
        ]);
    }
}
