<?php

namespace App\Http\Controllers\Consultation;

use App\Models\Consultation;
use App\Models\Guardian;
use App\Models\Child;
use App\Models\Surgery;
use App\Models\Allergie;
use App\Models\Vaccination;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\Controller;
use App\Http\Requests\Consultation\StoreConsultationRequest;
use App\Http\Requests\Consultation\UpdateConsultationRequest;
use App\Models\Feeding;
use App\Models\Hospitalization;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {                   
        $userId = Auth::user()->id;

        $child = Child::with([
            'guardian.user',
            'hospitalizations',
            'allergies',
            'feedings',
            'familyHistories',
            'surgeries',
            'consultations',
            'vaccinations'
        ])
        ->whereHas('guardian', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->get();

        return view('back.consultation.index', compact('child'));

       // return view('back.consultation.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back.consultation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreConsultationRequest $request)
    {
        //
        // Validation de toutes les sections
        $validatedData = $request->validate([
            'firstname'=>'required|string|max:255',
            'lastname'=>'required|string|max:255',
            'date_naiss'=>'required|date',
            'sexe'=>'required|in:M,F',
            'adresse'=>'required|string|max:255',
            'activity'=>'required|string|in:regular,occasional,none',
            'sommeil'=>'required|boolean',
            'nSommeil' => 'required_if:sommeil,1|nullable|string|max:150',
            'feeding' => 'array',
            'school' => 'required|boolean',
            'nSchool' => 'required_if:school,1|nullable|string|max:100',


            //Infos tuteur
            'parentFullname' => 'required|string|max:255',
            'phone_tuteur' => 'required|string|max:20',
            'email_tuteur' => 'required|email|max:255',
            'lien_tuteur' => 'nullable|string|max:255',


            //Hospitalisation
            'hospitalise'=>'required|boolean',
            'reason'=>'required_if:hospitalise,1|nullable|string|max:255',
            'history_of_illness'=>'required_if:hospitalise,1|nullable|string',
            'hospitalization_date'=>'required_if:hospitalise,1|nullable|date',

            //Chirurgie
            'surgerie'=>'required|boolean',
            'surgerieType'=>'required_if:surgerie,1|nullable|string|max:255',
            'surgerie_date'=>'required_if:surgerie,1|nullable|date',

            //Vaccination
            'vaccination'=>'required|boolean',
            'vaccinName'=>'required_if:vaccination,1|nullable|string|max:255',
            'vaccin_date'=>'required_if:vaccination,1|nullable|date',
            'vaccinationInfo'=>'required_if:vaccination,1|nullable|string|max:255',

            //Maladie Héréditaire
            'diseaseFam'=>'required|boolean',
            'diseaseName'=>'required_if:diseaseFam,1|nullable|string|max:255',
            'family_relation'=>'required_if:diseaseFam,1|nullable|in:Père,Mère',


            //Allergie
            'allergie'=>'required|boolean',
            'allergieName'=>'required_if:allergie,1|nullable|string|max:255',
            'allergieReact'=>'required_if:allergie,1|nullable|string|max:255',
            'allergieTraitement'=>'required_if:allergie,1|nullable|string|max:255',

            //Consultation
            'symptome'=>'required|string',
            'symptome_date'=>'required|date',
            'reasonConsultation'=>'required|string',
            'appointment_date'=>'required|date',
            'appointment_time'=>'required',
            'Specific_Question'=>'nullable|string',
            'other_concerns'=>'nullable|string',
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

        'adresse.required' => "L’adresse est obligatoire.",
        'adresse.string' => "L’adresse doit être une chaîne de caractères.",
        'adresse.max' => "L’adresse ne peut pas dépasser 255 caractères.",

        'activity.required' => 'L’activité est obligatoire.',
        'activity.in' => 'L’activité doit être "Régulière", "Occasionnelle" ou "Aucune".',

        'sommeil.required' => 'Veuillez indiquer si l’enfant dort bien.',
        'nSommeil.required_if' => 'Le nombre d’heures de sommeil est obligatoire si l’enfant dort mal.',

        'school.required' => 'Veuillez indiquer si l’enfant va à l’école.',
        'nSchool.required_if' => 'Le niveau scolaire est obligatoire si l’enfant va à l’école.',

        // --- Tuteur ---
        'parentFullname.required' => 'Le nom complet du tuteur est obligatoire.',
        'phone_tuteur.required' => 'Le téléphone du tuteur est obligatoire.',
        'email_tuteur.required' => 'L’email du tuteur est obligatoire.',
        'email_tuteur.email' => 'L’email du tuteur doit être une adresse email valide.',

        // --- Hospitalisation ---
        'hospitalise.required'=>'Il est obligatoire de préciser si l\'enfant a été déjà hospitalisé.',
        'reason.required_if' => 'La raison de l’hospitalisation est obligatoire.',
        'history_of_illness.required_if' => 'L’historique médical est obligatoire si l’enfant a été hospitalisé.',
        'hospitalization_date.required_if' => 'La date d’hospitalisation est obligatoire.',

        // --- Chirurgie ---
        'surgerie.required'=>'Il est obligatoire de préciser si l\'enfant a subi une chirurgie.',
        'surgerieType.required_if' => 'Le type de chirurgie est obligatoire si l’enfant a subi une chirurgie.',
        'surgerie_date.required_if' => 'La date de chirurgie est obligatoire.',

        // --- Vaccination ---
        'vaccination.required'=>'Il est obligatoire de préciser si l\'enfant a été vacciné.',
        'vaccinName.required_if' => 'Le nom du vaccin est obligatoire.',
        'vaccin_date.required_if' => 'La date de vaccination est obligatoire.',
        'vaccinationInfo.required_if' => 'Les informations supplémentaires sur la vaccination sont obligatoires.',

        // --- Maladie héréditaire ---
        'diseaseFam.required'=>'Il est obligatoire de préciser si l\'enfant a une maladie héréditaire dans la famille.',
        'diseaseName.required_if' => 'Le nom de la maladie héréditaire est obligatoire.',
        'family_Relation.required_if' => 'Veuillez préciser de quel parent provient la maladie héréditaire.',
        'family_relation.in' => 'Le parent doit être Père ou Mère.',

        // --- Allergie ---
        'allergie.required'=>'Il est obligatoire de préciser si l\'enfant a une allergie.',
        'allergieName.required_if' => 'Le nom de l’allergie est obligatoire.',
        'allergieReact.required_if' => 'La réaction allergique est obligatoire.',
        'allergieTraitement.required_if' => 'Le traitement de l’allergie est obligatoire.',

        // --- Consultation ---
        'symptome.required' => 'Le symptôme est obligatoire.',
        'symptome_date.required' => 'La date du symptôme est obligatoire.',
        'reasonConsultation.required' => 'La raison de la consultation est obligatoire.',
        'appointment_date.required' => 'La date du rendez-vous est obligatoire.',
        'appointment_time.required' => 'L’heure du rendez-vous est obligatoire.',
        ]);
        


        //Sauvegarde des données dans la base de données

        //Création du tuteur
        $guardian = Guardian::firstOrCreate([
            'full_name' => $validatedData['parentFullname'],
            'phone'     => $validatedData['phone_tuteur'],
            'email'     => $validatedData['email_tuteur'],
            'relation'  => $validatedData['lien_tuteur'] ?? null,
            'user_id'   => Auth::user()->id,
        ]);

        //Création de l'enfant
        $child= Child::create([
            'guardian_id' => $guardian->id,
            'first_name' => $validatedData['firstname'],
            'last_name'  => $validatedData['lastname'],
            'date_of_birth' => $validatedData['date_naiss'],
            'sex'=> $validatedData['sexe'],
            'address'=> $validatedData['adresse'],
            'is_schooled'=> $validatedData['school'],
            'school_level'=> $validatedData['nSchool'] ?? null,
            'sleep_well'=> $validatedData['sommeil'],
            'sleep_hours'=> $validatedData['nSommeil'] ?? null,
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

        //Hospitalisation
        if ($request->has('hospitalise') && $request->hospitalise == 1) {
            Hospitalization::create([
                'child_id'             => $child->id,
                'reason'               => $validatedData['reason'],
                'history_of_illness'   => $validatedData['history_of_illness'],
                'hospitalization_date' => $validatedData['hospitalization_date'],
            ]);
        }
        
        
        //Chirurgie
        if ($request->has('surgerie') && $request->surgerie == 1) {
            Surgery::create([
                'child_id'     => $child->id,
                'surgery_name' => $validatedData['surgerieType'],
                'surgery_date' => $validatedData['surgerie_date'],
            ]);
        }

        //Vaccination
        if ($request->has('vaccination') && $request->vaccination == 1) {
            Vaccination::create([
                'child_id'          => $child->id,
                'vaccine_name'      => $validatedData['vaccinName'],
                'vaccination_date'  => $validatedData['vaccin_date'],
                'vadditionalInfo'   => $validatedData['vaccinationInfo'],
            ]);
        }

        if ($request->has('diseaseFam') && $request->diseaseFam == 1) {
            //Maladie Héréditaire
            $child->familyHistories()->create([
                'child_id'        => $child->id,
                'disease_name'    => $validatedData['diseaseName'],
                'family_relation' => $validatedData['family_relation'],
            ]);
        }

        //Allergie
        if ($request->has('allergie') && $request->allergie == 1) {
            Allergie::create([
                'child_id'     => $child->id,
                'allergy_name' => $validatedData['allergieName'],
                'reaction'     => $validatedData['allergieReact'],
                'treatment'    => $validatedData['allergieTraitement'],
            ]);
        }

        //Consultation
        $consultation = Consultation::create([
            'child_id'=>$child->id,
            'symptoms'=>$validatedData['symptome'],
            'symptom_start_date'=>$validatedData['symptome_date'],
            'reason'=>$validatedData['reasonConsultation'],
            'appointment_date'=>$validatedData['appointment_date'],
            'appointment_time'=>$validatedData['appointment_time'],
            'Specific_Question'=>$validatedData['Specific_Question'],
            'other_concerns'=>$validatedData['other_concerns'],
            'consultation_type'=>"online",
            'status'=>"scheduled",
        ]);

        return redirect()
        ->route('consultation.index') // ou la route de ton choix
        ->with('success', 'La consultation a été enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $consultation = Consultation::with([
            'child.guardian.user',
            'child.hospitalizations',
            'child.allergies',
            'child.feedings',
            'child.familyHistories',
            'child.surgeries',
            'child.vaccinations'
        ])->find($id);

        if (!$consultation) {
            return redirect()->back()->with('error', 'Consultation non trouvée');
        }
        
        $child = $consultation->child;

        return view('back.consultation.show', compact('child', 'consultation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $consultation = Consultation::with([
            'child.guardian.user',
            'child.hospitalizations',
            'child.allergies',
            'child.feedings',
            'child.familyHistories',
            'child.surgeries',
            'child.vaccinations'
        ])->find($id);

        if (!$consultation) {
            return redirect()->back()->with('error', 'Consultation non trouvée');
        }
        
        $child = $consultation->child;

        return view('back.consultation.update', compact('child', 'consultation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateConsultationRequest $request, $id)
    {
        $consultation = Consultation::with([
            'child.guardian',
            'child.hospitalizations',
            'child.allergies',
            'child.feedings',
            'child.familyHistories',
            'child.surgeries',
            'child.vaccinations'
        ])->find($id);

        if (!$consultation) {
            return redirect()->back()->with('error', 'Consultation non trouvée');
        }

        // Validation de toutes les sections
        $validatedData = $request->validate([
            'firstname'=>'required|string|max:255',
            'lastname'=>'required|string|max:255',
            'date_naiss'=>'required|date',
            'sexe'=>'required|in:M,F',
            'adresse'=>'required|string|max:255',
            'activity'=>'required|string|in:regular,occasional,none',
            'sommeil'=>'required|boolean',
            'nSommeil' => 'required_if:sommeil,1|nullable|string|max:150',
            'feeding' => 'array',
            'school' => 'required|boolean',
            'nSchool' => 'required_if:school,1|nullable|string|max:100',


            //Infos tuteur
            'parentFullname' => 'required|string|max:255',
            'phone_tuteur' => 'required|string|max:20',
            'email_tuteur' => 'required|email|max:255',
            'lien_tuteur' => 'nullable|string|max:255',


            //Hospitalisation
            'hospitalise'=>'required|boolean',
            'reason'=>'required_if:hospitalise,1|nullable|string|max:255',
            'history_of_illness'=>'required_if:hospitalise,1|nullable|string',
            'hospitalization_date'=>'required_if:hospitalise,1|nullable|date',

            //Chirurgie
            'surgerie'=>'required|boolean',
            'surgerieType'=>'required_if:surgerie,1|nullable|string|max:255',
            'surgerie_date'=>'required_if:surgerie,1|nullable|date',

            //Vaccination
            'vaccination'=>'required|boolean',
            'vaccinName'=>'required_if:vaccination,1|nullable|string|max:255',
            'vaccin_date'=>'required_if:vaccination,1|nullable|date',
            'vaccinationInfo'=>'required_if:vaccination,1|nullable|string|max:255',

            //Maladie Héréditaire
            'diseaseFam'=>'required|boolean',
            'diseaseName'=>'required_if:diseaseFam,1|nullable|string|max:255',
            'family_relation'=>'required_if:diseaseFam,1|nullable|in:Père,Mère',


            //Allergie
            'allergie'=>'required|boolean',
            'allergieName'=>'required_if:allergie,1|nullable|string|max:255',
            'allergieReact'=>'required_if:allergie,1|nullable|string|max:255',
            'allergieTraitement'=>'required_if:allergie,1|nullable|string|max:255',

            //Consultation
            'symptome'=>'required|string',
            'symptome_date'=>'required|date',
            'reasonConsultation'=>'required|string',
            'appointment_date'=>'required|date',
            'appointment_time'=>'required',
            'Specific_Question'=>'nullable|string',
            'other_concerns'=>'nullable|string',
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

        'adresse.required' => "L’adresse est obligatoire.",
        'adresse.string' => "L’adresse doit être une chaîne de caractères.",
        'adresse.max' => "L’adresse ne peut pas dépasser 255 caractères.",

        'activity.required' => 'L’activité est obligatoire.',
        'activity.in' => 'L’activité doit être "Régulière", "Occasionnelle" ou "Aucune".',

        'sommeil.required' => 'Veuillez indiquer si l’enfant dort bien.',
        'nSommeil.required_if' => 'Le nombre d’heures de sommeil est obligatoire si l’enfant dort mal.',

        'school.required' => 'Veuillez indiquer si l’enfant va à l’école.',
        'nSchool.required_if' => 'Le niveau scolaire est obligatoire si l’enfant va à l’école.',

        // --- Tuteur ---
        'parentFullname.required' => 'Le nom complet du tuteur est obligatoire.',
        'phone_tuteur.required' => 'Le téléphone du tuteur est obligatoire.',
        'email_tuteur.required' => 'L’email du tuteur est obligatoire.',
        'email_tuteur.email' => 'L’email du tuteur doit être une adresse email valide.',

        // --- Hospitalisation ---
        'hospitalise.required'=>'Il est obligatoire de préciser si l\'enfant a été déjà hospitalisé.',
        'reason.required_if' => 'La raison de l’hospitalisation est obligatoire.',
        'history_of_illness.required_if' => 'L’historique médical est obligatoire si l’enfant a été hospitalisé.',
        'hospitalization_date.required_if' => 'La date d’hospitalisation est obligatoire.',

        // --- Chirurgie ---
        'surgerie.required'=>'Il est obligatoire de préciser si l\'enfant a subi une chirurgie.',
        'surgerieType.required_if' => 'Le type de chirurgie est obligatoire si l’enfant a subi une chirurgie.',
        'surgerie_date.required_if' => 'La date de chirurgie est obligatoire.',

        // --- Vaccination ---
        'vaccination.required'=>'Il est obligatoire de préciser si l\'enfant a été vacciné.',
        'vaccinName.required_if' => 'Le nom du vaccin est obligatoire.',
        'vaccin_date.required_if' => 'La date de vaccination est obligatoire.',
        'vaccinationInfo.required_if' => 'Les informations supplémentaires sur la vaccination sont obligatoires.',

        // --- Maladie héréditaire ---
        'diseaseFam.required'=>'Il est obligatoire de préciser si l\'enfant a une maladie héréditaire dans la famille.',
        'diseaseName.required_if' => 'Le nom de la maladie héréditaire est obligatoire.',
        'family_Relation.required_if' => 'Veuillez préciser de quel parent provient la maladie héréditaire.',
        'family_relation.in' => 'Le parent doit être Père ou Mère.',

        // --- Allergie ---
        'allergie.required'=>'Il est obligatoire de préciser si l\'enfant a une allergie.',
        'allergieName.required_if' => 'Le nom de l’allergie est obligatoire.',
        'allergieReact.required_if' => 'La réaction allergique est obligatoire.',
        'allergieTraitement.required_if' => 'Le traitement de l’allergie est obligatoire.',

        // --- Consultation ---
        'symptome.required' => 'Le symptôme est obligatoire.',
        'symptome_date.required' => 'La date du symptôme est obligatoire.',
        'reasonConsultation.required' => 'La raison de la consultation est obligatoire.',
        'appointment_date.required' => 'La date du rendez-vous est obligatoire.',
        'appointment_time.required' => 'L’heure du rendez-vous est obligatoire.',
        ]);
        
        //Mise à jour des données dans la base de données
        $child = $consultation->child;

        // Mise à jour du Guardian
        $child->guardian->update([
            'full_name' => $validatedData['parentFullname'],
            'phone' => $validatedData['phone_tuteur'],
            'email' => $validatedData['email_tuteur'],
            'relation' => $validatedData['lien_tuteur'] ?? null,
        ]);

        // Mise à jour de l'enfant
        $child->update([
            'first_name' => $validatedData['firstname'],
            'last_name' => $validatedData['lastname'],
            'date_of_birth' => $validatedData['date_naiss'],
            'sex' => $validatedData['sexe'],
            'address' => $validatedData['adresse'],
            'is_schooled' => $validatedData['school'],
            'school_level' => $validatedData['nSchool'] ?? null,
            'sleep_well' => $validatedData['sommeil'],
            'sleep_hours' => $validatedData['nSommeil'] ?? null,
            'activity' => $validatedData['activity'],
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

        // Mise à jour Hospitalisation
        if ($request->has('hospitalise') && $request->hospitalise == 1) {
            $child->hospitalizations()->updateOrCreate(
                ['child_id' => $child->id], // Condition de recherche
                [
                    'reason' => $validatedData['reason'],
                    'history_of_illness' => $validatedData['history_of_illness'],
                    'hospitalization_date' => $validatedData['hospitalization_date'],
                ]
            );
        } else {
            // Pas d'hospitalisation, supprimer les enregistrements existants
            $child->hospitalizations()->delete();
        }

        // Mise à jour Chirurgie
        if ($request->has('surgerie') && $request->surgerie == 1) {
            $child->surgeries()->updateOrCreate(
                ['child_id' => $child->id], // Condition de recherche
                [
                    'surgery_name' => $validatedData['surgerieType'],
                    'surgery_date' => $validatedData['surgerie_date'],
                ]
            );
        } else {
            // Pas de chirurgie, supprimer les enregistrements existants
            $child->surgeries()->delete();
        }

        // Mise à jour Vaccination
        if ($request->has('vaccination') && $request->vaccination == 1) {
            $child->vaccinations()->updateOrCreate(
                ['child_id' => $child->id], // Condition de recherche
                [
                    'vaccine_name' => $validatedData['vaccinName'],
                    'vaccination_date' => $validatedData['vaccin_date'],
                    'vadditionalInfo' => $validatedData['vaccinationInfo'],
                ]
            );
        } else {
            // Vaccination pas à jour, supprimer les enregistrements existants
            $child->vaccinations()->delete();
        }

        // Mise à jour Maladie Héréditaire
        if ($request->has('diseaseFam') && $request->diseaseFam == 1) {
            $child->familyHistories()->updateOrCreate(
                ['child_id' => $child->id], // Condition de recherche
                [
                    'disease_name' => $validatedData['diseaseName'],
                    'family_relation' => $validatedData['family_relation'],
                ]
            );
        } else {
            // Pas de maladie héréditaire, supprimer les enregistrements existants
            $child->familyHistories()->delete();
        }

        // Mise à jour Allergie
        if ($request->has('allergie') && $request->allergie == 1) {
            $child->allergies()->updateOrCreate(
                ['child_id' => $child->id], // Condition de recherche
                [
                    'allergy_name' => $validatedData['allergieName'],
                    'reaction' => $validatedData['allergieReact'],
                    'treatment' => $validatedData['allergieTraitement'],
                ]
            );
        } else {
            // Pas d'allergie, supprimer les enregistrements existants
            $child->allergies()->delete();
        }

        // Mise à jour de la Consultation
        $consultation->update([
            'symptoms' => $validatedData['symptome'],
            'symptom_start_date' => $validatedData['symptome_date'],
            'reason' => $validatedData['reasonConsultation'],
            'appointment_date' => $validatedData['appointment_date'],
            'appointment_time' => $validatedData['appointment_time'],
            'Specific_Question' => $validatedData['Specific_Question'],
            'other_concerns' => $validatedData['other_concerns'],
        ]);

        return redirect()
            ->route('consultation.show', $child->id)
            ->with('success', 'La consultation a été mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
        //
    }

    public function printerFile($id){
    
        $consultation = Consultation::with([
            'child.guardian.user',
            'child.hospitalizations',
            'child.allergies',
            'child.feedings',
            'child.familyHistories',
            'child.surgeries',
            'child.vaccinations'
        ])->find($id);

        if (!$consultation) {
            return redirect()->back()->with('error', 'Consultation non trouvée');
        }

        $child = $consultation->child;

        // Générer le PDF directement
        $data = compact('child', 'consultation');
        $pdf = Pdf::loadView('back.consultation.printerFile', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('Consultation_' . $child->first_name . '_' . $child->last_name . '_' . date('d-m-Y') . '.pdf');
    }
}
