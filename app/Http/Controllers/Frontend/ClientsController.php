<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Client;
class ClientsController extends Controller {
    public function index() {
        return view('frontend.clients', [
            'clients' => Client::where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
