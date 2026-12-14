<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
class ContactController extends Controller {
    public function index() { return view('frontend.contact'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'organization'=>'nullable|string|max:255',
            'email'=>'required|email',
            'phone'=>'nullable|string|max:50',
            'country'=>'nullable|string|max:100',
            'subject'=>'nullable|string|max:255',
            'service'=>'nullable|string|max:255',
            'message'=>'required|string',
        ]);
        $data['reference_number'] = 'INQ-'.strtoupper(uniqid());
        Inquiry::create($data);
        return back()->with('success','Inquiry submitted. Reference: '.$data['reference_number']);
    }
}