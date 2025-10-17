<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function __construct(){ $this->middleware(['auth','role:Pharmacist|Admin|Super Admin']); }

    public function index(){ $medicines = Medicine::latest()->paginate(10); return view('pharmacy.medicines.index', compact('medicines')); }
    public function create(){ return view('pharmacy.medicines.create'); }

    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required','sku'=>'required|unique:medicines,sku',
            'sale_price'=>'required|numeric','purchase_price'=>'nullable|numeric',
            'stock'=>'nullable|integer'
        ]);
        Medicine::create($data);
        return redirect()->route('pharmacy.medicines.index')->with('ok','Medicine added');
    }
}
