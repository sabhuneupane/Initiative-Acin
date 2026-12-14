<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
class TeamController extends Controller { public function index(){ return view('frontend.team'); } }