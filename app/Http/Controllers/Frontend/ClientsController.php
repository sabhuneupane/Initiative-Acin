<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
class ClientsController extends Controller { public function index(){ return view('frontend.clients'); } }