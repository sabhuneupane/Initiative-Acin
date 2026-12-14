<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
class PublicationsController extends Controller { public function index(){ return view('frontend.publications'); } }