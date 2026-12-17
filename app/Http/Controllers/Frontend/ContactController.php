<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ContactController extends Controller {
    public function index() {
        return view('frontend.contact', [
            'services' => Service::where('published', true)->orderBy('sort_order')->pluck('name'),
        ]);
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'subject' => 'nullable|string|max:255',
            'service' => 'nullable|string|max:255',
            'message' => 'required|string|max:10000',
        ]);
        $data['reference_number'] = 'INQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        $data['status'] = 'new';
        Inquiry::create($data);
        return back()->with('success', 'Thank you. Your inquiry has been received. Reference: '.$data['reference_number']);
    }
}
