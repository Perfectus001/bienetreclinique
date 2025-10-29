@extends('back.app')
@section('title','Appointment| Demander')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Prendre rendez-vous</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">rendez-vous</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
@endsection

@section('dashboard-content')
        
                        <div class="row">
                            <div class="col-12">
                               
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="card">
                                            <div class="card-body">

                                                <div class="d-flex gap-2">
                                                    <div class="flex-grow-1">
                                                        <select id='locale-selector' class="form-select"></select>
                                                    </div>
                                                    <button class="btn font-16 btn-primary" id="btn-new-event"><i class="mdi mdi-plus-circle-outline"></i> Prendre rendez-vous</button>
                                                </div>
                                            
                                               
                                                
                                                <div id="external-events" class="mt-2">
                                                    <br>
                                                    <p class="text-muted">Pure Bien-Être Clinique propose aux enfants des soins adaptés</p>
                                                    <div class="external-event fc-event bg-success" data-class="bg-success">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>psychologique
                                                    </div>
                                                    <div class="external-event fc-event bg-info" data-class="bg-info">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>éveil sensoriel
                                                    </div>
                                                    <div class="external-event fc-event bg-warning" data-class="bg-warning">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>nutrition saine
                                                    </div>
                                                    <div class="external-event fc-event bg-danger" data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>accompagnement éducatif.
                                                    </div>
                                                </div>

                                                <div class="row justify-content-center mt-5">
                                                    <img src="assets/images/verification-img.png" alt="" class="img-fluid d-block">
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col-->

                                    <div class="col-xl-9">
                                        <div class="card">
                                            <div class="card-body">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->

                                </div> 

                                <div style='clear:both'></div>


                                <!-- Add New Event MODAL -->
                                <div class="modal fade" id="event-modal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header py-3 px-4 border-bottom-0">
                                                <h5 class="modal-title" id="modal-title">Prendez-vous</h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>

                                            </div>
                                            <div class="modal-body p-4">
                                                <form class="needs-validation"  action="{{route('personnel.appointment.update', $appointment)}}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="form-label">Nom du Tuteur/Parent:</label>
                                                                <select id="guardian_id" class="form-select" name="guardian_id">
                                                                    <option value="">-- Choisir un tuteur --</option>
                                                                    @foreach ($guardians as $guardian)
                                                                        <option value="{{ $guardian->id }}" {{ old('guardian_id', $child->guardian_id) == $guardian->id ? 'selected' : '' }}>
                                                                            {{ $guardian->full_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('guardian_id')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            @php
                                                                foreach ($guardians as $guardian) {
                                                                    if ($guardian->id == $child->guardian_id) {
                                                                        $email = $guardian->email;
                                                                    }
                                                                }
                                                            @endphp
                                                            <div class="mb-3">
                                                                <label class="form-label">Email *:</label>
                                                                <input class="form-control" placeholder="Votre email" id="email" readonly
                                                                    type="email" name="email" id="event-title" value="{{ old('email', $email) }}" required value="" />
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label for="form-label">Nom complet de l'enfant *:</label>
                                                                <select id="child_id" class="form-select" name="child_id">
                                                                    <!--<option value="" disabled selected>-- Sélectionner d'abord un tuteur --</option>-->
                                                                    <option value="{{ old('child', $child->id) }}">{{ "$child->first_name $child->last_name" }}</option>
                                                                </select>
                                                                @error('child_id')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                            <div id="loadingSpinner" class="text-center d-none">
                                                                <div class="spinner-border text-primary" role="status">
                                                                    <span class="visually-hidden">Chargement...</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Date rendez-vous *:</label>
                                                                <div class="input-group" id="datepicker1">
                                                                    <input type="text" 
                                                                        class="form-control" 
                                                                        id="verticalnav-date_naiss-input" 
                                                                        name="date_appointment"
                                                                        placeholder="dd M, yyyy"
                                                                        data-date-format="dd M, yyyy" 
                                                                        data-date-container='#datepicker1' 
                                                                        data-provide="datepicker"
                                                                        required
                                                                        value="{{ old('date_appointment', $appointment->date_appointment) }}">
                                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                                </div>
                                                                <input type="hidden" name="isActive" value="0">
                                                                <input type="hidden" name="code_appointment" value="{{ str()->random(6) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="timepicker2">L'heure de rendez-vous *</label>

                                                                <div class="input-group" id="timepicker-input-group2">
                                                                    <input id="timepicker2" type="text" class="form-control"
                                                                        name="time_appointment" data-provide="timepicker" 
                                                                        placeholder="HH:MM" required
                                                                        value="{{ old('time_appointment', $child->time_appointment) }}"/>
                                                                    <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                                                                </div>

                                                                @error('time_appointment')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Objet du rendez-vous *: </label><br>
                                                                
                                                               <textarea id="w3review" name="description" rows="3" cols="69">{{ $appointment->description }}</textarea>
                                                                
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6">
                                                         
                                                        </div>
                                                        <div class="col-6 text-end">
                                                           <!-- <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Fermer</button>-->
                                                            <input type="submit" class="btn btn-success" id="btn-save-event" value="Fixer un rendez-vous" />
">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div> <!-- end modal-content-->
                                    </div> <!-- end modal dialog-->
                                </div>
                                <!-- end modal-->

                            </div>
                        </div>

<script>
    const guardianSelect = document.getElementById('guardian_id');
    const childSelect = document.getElementById('child_id');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const emailInput = document.getElementById('email');

    guardianSelect.addEventListener('change', async function() {
        const guardianId = this.value;

        if (!guardianId) {
            childSelect.innerHTML = '<option value="">-- Sélectionnez d\'abord un tuteur --</option>';
            childSelect.disabled = true;
            emailInput.value = '';
            return;
        }

        loadingSpinner.classList.remove('d-none');
        childSelect.disabled = true;
        childSelect.innerHTML = '<option value="">Chargement...</option>';

        try {
            const url = "{{ route('personnel.appointment.get-children', ':id') }}".replace(':id', guardianId);
            const response = await fetch(url);
            
            const data = await response.json();

            childSelect.innerHTML = '<option value="">-- Choisir un enfant --</option>';
            

            emailInput.value = data.guardian['email'];

            if (data.success && data.children.length > 0) {
                data.children.forEach(child => {
                    const option = document.createElement('option');
                    option.value = child.id;
                    option.textContent = `${child.first_name} ${child.last_name}`;
                    childSelect.appendChild(option);
                });
                childSelect.disabled = false;
            } else {
                childSelect.innerHTML = '<option value="">Aucun enfant trouvé</option>';
            }
            

        } catch (error) {
            console.log(error);
            alert('Erreur lors du chargement des enfants');
        } finally {
            loadingSpinner.classList.add('d-none');
        }
    });
</script>
@endsection