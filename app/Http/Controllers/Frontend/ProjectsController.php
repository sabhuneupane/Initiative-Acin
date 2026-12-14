<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
class ProjectsController extends Controller { public function index(){ return view('frontend.projects'); } }