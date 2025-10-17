<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct(){ $this->middleware(['auth','role:Doctor|Admin|Super Admin']); }

    public function create(Appointment $appointment){
        abort_unless($appointment->doctor_id === auth()->id(), 403);
        return view('doctor.prescriptions.create', [
            'appointment'=>$appointment,
            'patient'=>$appointment->patient,
            'medicines'=>Medicine::orderBy('name')->get()
        ]);
    }

    public function store(Request $r, Appointment $appointment){
        abort_unless($appointment->doctor_id === auth()->id(), 403);
        $pres = Prescription::create([
            'appointment_id'=>$appointment->id,
            'doctor_id'=>auth()->id(),
            'patient_id'=>$appointment->patient_id,
            'remarks'=>$r->input('remarks')
        ]);

        foreach ($r->input('items',[]) as $it){
            if(!empty($it['medicine_name'])){
                PrescriptionItem::create([
                    'prescription_id'=>$pres->id,
                    'medicine_id'=>$it['medicine_id'] ?? null,
                    'medicine_name'=>$it['medicine_name'],
                    'dosage'=>$it['dosage'] ?? null,
                    'frequency'=>$it['frequency'] ?? null,
                    'duration'=>$it['duration'] ?? null,
                ]);
            }
        }
        return redirect()->route('doctor.appointments')->with('ok','Prescription saved');
    }
}
