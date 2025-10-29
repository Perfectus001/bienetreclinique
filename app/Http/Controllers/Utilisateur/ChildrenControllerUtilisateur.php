<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Feeding;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ChildrenControllerUtilisateur extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $user = Auth::guard('guardian')->user();
        $children = Child::where('guardian_id', $user->id)->get();
        return view('back.children.utilisateur.index',[
            'child'=>$children
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    
        return view('back.children.utilisateur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $user = Auth::guard('guardian')->user();
        $validatedData = $request->validate([
            'firstname'=>'required|string|max:255|regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/',
            'lastname'=>'required|string|max:255|regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/',
            'date_naiss'=>'required|string',
            'sexe'=>'required|in:M,F',
            'blood_group'=>'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Inconnu',
            'activity'=>'required|string|in:regular,occasional,none',
            'feeding' => 'array',
            'school' => 'required|boolean',
            'nSchool' => 'required_if:school,1|nullable|string|max:100',
        ],
        [
        // --- Messages personnalisés ---
        'firstname.required' => 'Le prénom est obligatoire.',
        'firstname.string' => 'Le prénom doit être une chaîne de caractères.',
        'firstname.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

        'lastname.required' => 'Le nom est obligatoire.',
        'lastname.string' => 'Le nom doit être une chaîne de caractères.',
        'lastname.max' => 'Le nom ne peut pas dépasser 255 caractères.',

        'date_naiss.required' => 'La date de naissance est obligatoire.',
        'date_naiss.date' => 'La date de naissance doit être une date valide.',

        'sexe.required' => 'Le sexe est obligatoire.',
        'sexe.in' => 'Le sexe doit être M ou F.',

        'blood_group.required' => 'Le groupe sanguin est obligatoire.',

        'activity.required' => 'L’activité est obligatoire.',
        'activity.in' => 'L’activité doit être "Régulière", "Occasionnelle" ou "Aucune".',

        'school.required' => 'Veuillez indiquer si l’enfant va à l’école.',
        'nSchool.required_if' => 'Le niveau scolaire est obligatoire si l’enfant va à l’école.',
        ]);

        //Création de l'enfant

        $validatedData['firstname'] = collect(preg_split('/\s+/', trim($validatedData['firstname'])))
        ->filter()
        ->map(function ($word) {
            return collect(explode('-', $word))
                ->map(fn($part) => ucfirst(strtolower($part)))
                ->implode('-');
        })
        ->implode(' ');

        $validatedData['lastname'] = collect(preg_split('/\s+/', trim($validatedData['lastname'])))
            ->filter()
            ->map(fn($word) => strtoupper($word))
            ->implode(' ');

        if (!empty($validatedData['date_naiss'])) {
            try {
                $validatedData['date_naiss'] = Carbon::createFromFormat('d M, Y', $validatedData['date_naiss'])->format('Y-m-d');
            } catch (\Exception $e) {
                $validatedData['date_naiss'] = null;
            }
        }

        if (!$validatedData['date_naiss']) {
            //return back()->withErrors(['date_naiss' => 'Le format de la date est invalide.'])->withInput();
            echo "Le format de la date est invalide.";
        }
        if (Carbon::parse($validatedData['date_naiss'])->isFuture()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['date_naiss' => 'La date de naissance ne peut pas être dans le futur.']);
        }

        $existingChild = Child::where('guardian_id', $user->id)
            ->where('first_name', $validatedData['firstname'])
            ->where('last_name', $validatedData['lastname'])
            ->first();

        if ($existingChild) {
            return back()->withErrors([
                'firstname' => 'Vous avez déjà un enfant avec ce prénom et ce nom',
            ])->withInput();
        }

        $child= Child::create([
            'guardian_id' => $user->id,
            'first_name' => $validatedData['firstname'],
            'last_name'  => $validatedData['lastname'],
            'date_of_birth' => $validatedData['date_naiss'],
            'sex'=> $validatedData['sexe'],
            'blood_type'=> $validatedData['blood_group'],
            'is_schooled'=> $validatedData['school'],
            'school_level'=> $validatedData['nSchool'] ?? null,
            'activity'=> $validatedData['activity'],
        ]);

        //Alimentation
        if ($request->has('feeding') && is_array($request->feeding)) {
            foreach ($request->feeding as $feedingType) {
                Feeding::create([
                    'child_id' => $child->id,
                    'feeding_type' => $feedingType,
                ]);
            }
        }

        return redirect()
        ->route('utilisateur.children.index') // ou la route de ton choix
        ->with('success', 'Enregistrement fait avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Child $child)
    {
        //
        $children = Child::with(
            'guardian',
            'feedings'
        )->find($child->id);

        return view('back.children.utilisateur.show',[
            'child'=>$children
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Child $child)
    {
        //
        $children = Child::with(
            'guardian',
            'feedings'
        )->find($child->id);

        return view('back.children.utilisateur.update',[
            'child'=>$children
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Child $child)
    {
        //
        $user = Auth::guard('guardian')->user();
        $validatedData = $request->validate([
            'firstname'=>'required|string|max:255|regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/',
            'lastname'=>'required|string|max:255|regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/',
            'date_naiss'=>'required|string',
            'sexe'=>'required|in:M,F',
            'blood_group'=>'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Inconnu',
            'activity'=>'required|string|in:regular,occasional,none',
            'feeding' => 'array',
            'school' => 'required|boolean',
            'nSchool' => 'required_if:school,1|nullable|string|max:100',
        ],
        [
        // --- Messages personnalisés ---
        'firstname.required' => 'Le prénom est obligatoire.',
        'firstname.string' => 'Le prénom doit être une chaîne de caractères.',
        'firstname.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

        'lastname.required' => 'Le nom est obligatoire.',
        'lastname.string' => 'Le nom doit être une chaîne de caractères.',
        'lastname.max' => 'Le nom ne peut pas dépasser 255 caractères.',

        'date_naiss.required' => 'La date de naissance est obligatoire.',
        'date_naiss.date' => 'La date de naissance doit être une date valide.',

        'sexe.required' => 'Le sexe est obligatoire.',
        'sexe.in' => 'Le sexe doit être M ou F.',

        'blood_group.required' => 'Le groupe sanguin est obligatoire.',

        'activity.required' => 'L’activité est obligatoire.',
        'activity.in' => 'L’activité doit être "Régulière", "Occasionnelle" ou "Aucune".',

        'school.required' => 'Veuillez indiquer si l’enfant va à l’école.',
        'nSchool.required_if' => 'Le niveau scolaire est obligatoire si l’enfant va à l’école.',
        ]);

        //Création de l'enfant

        $validatedData['firstname'] = collect(preg_split('/\s+/', trim($validatedData['firstname'])))
        ->filter()
        ->map(function ($word) {
            return collect(explode('-', $word))
                ->map(fn($part) => ucfirst(strtolower($part)))
                ->implode('-');
        })
        ->implode(' ');

        $validatedData['lastname'] = collect(preg_split('/\s+/', trim($validatedData['lastname'])))
            ->filter()
            ->map(fn($word) => strtoupper($word))
            ->implode(' ');

        if (!empty($validatedData['date_naiss'])) {
            try {
                $validatedData['date_naiss'] = Carbon::createFromFormat('d M, Y', $validatedData['date_naiss'])->format('Y-m-d');
            } catch (\Exception $e) {
                $validatedData['date_naiss'] = null;
            }
        }

        if (!$validatedData['date_naiss']) {
            //return back()->withErrors(['date_naiss' => 'Le format de la date est invalide.'])->withInput();
            echo "Le format de la date est invalide.";
        }

        $child->update([
            'guardian_id' => $user->id,
            'first_name' => $validatedData['firstname'],
            'last_name'  => $validatedData['lastname'],
            'date_of_birth' => $validatedData['date_naiss'],
            'sex'=> $validatedData['sexe'],
            'blood_type'=> $validatedData['blood_group'],
            'is_schooled'=> $validatedData['school'],
            'school_level'=> $validatedData['nSchool'] ?? null,
            'activity'=> $validatedData['activity'],
        ]);

        // Mise à jour de l'alimentation (relation multiple)
        if ($request->has('feeding') && is_array($request->feeding)) {
            $newFeedings = $request->feeding;
            
            // Supprimer les alimentations qui ne sont plus sélectionnées
            $child->feedings()->whereNotIn('feeding_type', $newFeedings)->delete();
            
            // Ajouter ou conserver les alimentations sélectionnées
            foreach ($newFeedings as $feedingType) {
                $child->feedings()->firstOrCreate([
                    'child_id' => $child->id,
                    'feeding_type' => $feedingType
                ]);
            }
        } else {
            // Aucune alimentation sélectionnée, supprimer toutes
            $child->feedings()->delete();
        }

        return redirect()
        ->route('utilisateur.children.index') // ou la route de ton choix
        ->with('success', 'Mise à jour fait avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Child $child)
    {
        //
    }
}
