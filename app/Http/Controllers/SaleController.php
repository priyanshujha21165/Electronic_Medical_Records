<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(){ $this->middleware(['auth','role:Pharmacist|Admin|Super Admin']); }

    public function create(Request $r){
        $prescription = null;
        if ($r->filled('prescription_id')) {
            $prescription = Prescription::with('items')->findOrFail($r->prescription_id);
        }
        $medicines = Medicine::orderBy('name')->get();
        return view('pharmacy.sales.create', compact('prescription','medicines'));
    }

    public function store(Request $r){
        $data = $r->validate([
            'patient_id'=>'nullable|exists:patients,id',
            'items'=>'required|array|min:1',
            'items.*.medicine_id'=>'required|exists:medicines,id',
            'items.*.qty'=>'required|integer|min:1',
            'items.*.unit_price'=>'required|numeric|min:0',
            'discount'=>'nullable|numeric|min:0'
        ]);
        $subtotal = collect($data['items'])->sum(fn($i)=>$i['qty']*$i['unit_price']);
        $discount = $data['discount'] ?? 0;
        $sale = Sale::create([
            'patient_id'=>$data['patient_id'] ?? null,
            'sold_at'=>now(),
            'subtotal'=>$subtotal,
            'discount'=>$discount,
            'total'=>$subtotal-$discount
        ]);
        foreach ($data['items'] as $it){
            SaleItem::create([
                'sale_id'=>$sale->id,
                'medicine_id'=>$it['medicine_id'],
                'qty'=>$it['qty'],
                'unit_price'=>$it['unit_price'],
                'line_total'=>$it['qty']*$it['unit_price']
            ]);
        }
        return redirect()->route('pharmacy.sales.show',$sale)->with('ok','Sale done');
    }

    public function show(Sale $sale){ return view('pharmacy.sales.show', compact('sale')); }
}
