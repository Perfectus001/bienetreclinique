<?php

namespace App\Http\Controllers\Personnel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guardian;
use App\Models\Child;
use App\Models\Consultation;
use App\Notifications\NewConsultationNotification;
use App\Models\User;
use App\Notifications\ConsultationStatusChanged;

class ConsultationControllerPersonnel extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $children = Child::with([
            'guardian',
            'hospitalizations',
            'allergies',
            'feedings',
            'familyHistories',
            'surgeries',
            'consultations',
            'vaccinations'
        ])
        ->whereHas('consultations')
        ->get();

        return view('back.consultation.personnel.index', [
            'child' => $children
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $guardians = Guardian::all();
        return view('back.consultation.personnel.create', [
            'guardians' => $guardians
        ]);
    }

    public function storeSecond(Request $request)
    {
        //
        $request->validate([
            'child_id' => 'required|string|max:10',
        ]);

        // Vérifier si l'enfant a déjà un rendez-vous de consultation en attente
        $existingConsultation = Consultation::where('child_id', $request['child_id'])
            ->where('status', 'scheduled')
            ->first();

        if ($existingConsultation) {
            return redirect()
                ->route('utilisateur.consultation.show', $existingConsultation)
                ->with('error', "Cet enfant a déjà un rendez-vous de consultation en attente.");
        }

        $child = Child::with([
            'hospitalizations',
            'allergies',
            'feedings',
            'familyHistories',
            'surgeries',
            'vaccinations'
        ])->find($request->child_id);

        //Passer les données à la vue
        return view('back.consultation.personnel.create', [
            'child' => $child
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
                // Validation de toutes les sections
        $validatedData = $request->validate([

            'child_id'=>'required|string',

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
            'sommeil'=>'required|boolean',
            'nSommeil' => 'required_if:sommeil,1|nullable|string|max:150',
            'symptome'=>'required|string',
            'symptome_date'=>'required|date',
            'reasonConsultation'=>'required|string',
            'appointment_date'=>'required|date',
            'appointment_time'=>'required',
            'Specific_Question'=>'nullable|string',
            'other_concerns'=>'nullable|string',
        ],
        [
        // --- Messages personnalisés ---\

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
        'sommeil.required' => 'Veuillez indiquer si l’enfant dort bien.',
        'nSommeil.required_if' => 'Le nombre d’heures de sommeil est obligatoire si l’enfant dort mal.',
        'symptome.required' => 'Le symptôme est obligatoire.',
        'symptome_date.required' => 'La date du symptôme est obligatoire.',
        'reasonConsultation.required' => 'La raison de la consultation est obligatoire.',
        'appointment_date.required' => 'La date du rendez-vous est obligatoire.',
        'appointment_time.required' => 'L’heure du rendez-vous est obligatoire.',
        ]);

        $child = Child::find($validatedData['child_id']);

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
        $consultation = Consultation::create([
            'child_id'=>$child->id,
            'sleep_well'=> $validatedData['sommeil'],
            'sleep_hours'=> $validatedData['nSommeil'] ?? null,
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

            $admin = User::where('role', 'admin')->first();
            if ($admin) {
                $admin->notify(new NewConsultationNotification($consultation));
            }

        return redirect()
            ->route('personnel.consultation.index')
            ->with('success', 'La consultation a été enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Consultation $consultation)
    {

        // Récupération directe de l'enfant lié à la consultation
        $child = Child::with([
            'guardian',
            'hospitalizations',
            'allergies',
            'feedings',
            'familyHistories',
            'surgeries',
            'consultations',
            'vaccinations'
        ])
        ->where('id', $consultation->child_id)
        ->firstOrFail(); // renvoie 404 si aucun résultat trouvé

        // Retourne la vue avec les données
        return view('back.consultation.personnel.show', compact('child', 'consultation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consultation $consultation)
    {
        //

        if ($consultation->status != 'scheduled') {
            return redirect()
                ->route('utilisateur.consultation.show', $consultation)
                ->with('error', "Seul un rendez-vous de consultation en attente peut etre modifier.");
        }

        // Récupération directe de l'enfant lié à la consultation
        $child = Child::with([
            'guardian',
            'hospitalizations',
            'allergies',
            'feedings',
            'familyHistories',
            'surgeries',
            'consultations',
            'vaccinations'
        ])
        ->where('id', $consultation->child_id)
        ->firstOrFail(); // renvoie 404 si aucun résultat trouvé

        // Retourne la vue avec les données
        
        return view('back.consultation.personnel.update', 
        [
            'child' => $child,
            'consultation' => $consultation
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        // Validation de toutes les sections
        $validatedData = $request->validate([

            'child_id'=>'required|string',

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
            'sommeil'=>'required|boolean',
            'nSommeil' => 'required_if:sommeil,0|nullable|string|max:150',
            'symptome'=>'required|string',
            'symptome_date'=>'required|date',
            'reasonConsultation'=>'required|string',
            'appointment_date'=>'required|date',
            'appointment_time'=>'required',
            'Specific_Question'=>'nullable|string',
            'other_concerns'=>'nullable|string',
        ],
        [
        // --- Messages personnalisés ---\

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
        'sommeil.required' => 'Veuillez indiquer si l’enfant dort bien.',
        'nSommeil.required_if' => 'Le nombre d’heures de sommeil est obligatoire si l’enfant dort mal.',
        'symptome.required' => 'Le symptôme est obligatoire.',
        'symptome_date.required' => 'La date du symptôme est obligatoire.',
        'reasonConsultation.required' => 'La raison de la consultation est obligatoire.',
        'appointment_date.required' => 'La date du rendez-vous est obligatoire.',
        'appointment_time.required' => 'L’heure du rendez-vous est obligatoire.',
        ]);

        $child = Child::find($validatedData['child_id']);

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
            'child_id'=>$child->id,
            'sleeps_well'=> $validatedData['sommeil'],
            'sleep_hours'=> $validatedData['nSommeil'] ?? null,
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
            ->route('personnel.consultation.index')
            ->with('success', 'La consultation a été mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function validateConsultation(Consultation $consultation)
    {
        $consultation->update(['status' => 'done',]);

        //Notification au tuteur
        $guardian = $consultation->child->guardian ?? null;
        if ($guardian) {
            $guardian->notify(new ConsultationStatusChanged($consultation, 'done'));
        }

        return redirect()
            ->route('personnel.consultation.index')
            ->with('success', 'Le rendez-vous de consultation a été approuvé avec succès.');
    }

    public function unvalidateConsultation(Consultation $consultation)
    {
        $consultation->update(['status' => 'canceled',]);

        $guardian = $consultation->child->guardian ?? null;
        if ($guardian) {
            $guardian->notify(new ConsultationStatusChanged($consultation, 'canceled'));
        }

        return redirect()
            ->route('personnel.consultation.index')
            ->with('success', 'Le rendez-vous de consultation a été annulé avec succès.');
    }

    public function getChildren(Guardian $guardian)
    {
        $children = $guardian->children()
                            ->select('id', 'first_name', 'last_name', 'date_of_birth')
                            ->get();

        return response()->json([
            'success' => true,
            'children' => $children,
        ]);
    }


}
