$(function(){
    // Basic example (si vous l'utilisez)
    $("#basic-example").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slide"
    });

    // Vertical example avec validation
    $("#vertical-example").steps({
        headerTag: "h3",
        bodyTag: "section",
        transitionEffect: "slide",
        stepsOrientation: "vertical",
        
        // L'événement clé pour bloquer la navigation
        onStepChanging: function (event, currentIndex, newIndex) {
            // Si on va vers l'arrière, on autorise toujours
            if (newIndex < currentIndex) {
                return true;
            }
            
            // Valider la section actuelle avant de passer à la suivante
            return validateCurrentStep(currentIndex);
        },
        
        // Validation avant finalisation
        onFinishing: function (event, currentIndex) {
            return validateCurrentStep(currentIndex);
        },
        
        // Soumission du formulaire après validation réussie
        onFinished: function (event, currentIndex) {
            $("#preconsultationForm").submit();
        }
    });

    // Fonction de validation pour chaque section
    function validateCurrentStep(stepIndex) {
        var isValid = true;
        var errorMessages = [];
        
        console.log("Validation de l'étape:", stepIndex);
        
        // Récupérer la section actuelle (la structure créée par jQuery Steps)
        var currentSection = $("#vertical-example").find('.content .body').eq(stepIndex);
        
        console.log("Section trouvée:", currentSection.length, "éléments");
        
        // Trouver tous les champs requis dans cette section
        var requiredFields = currentSection.find('input[required], select[required], textarea[required]');
        
        console.log("Champs requis trouvés:", requiredFields.length);
        
        // Valider chaque champ requis
        requiredFields.each(function() {
            var field = $(this);
            var fieldName = field.attr('name');
            var fieldValue = field.val();
            var fieldType = field.attr('type');
            
            console.log("Validation du champ:", fieldName, "valeur:", fieldValue, "type:", fieldType);
            
            // Validation pour les champs texte, email, date, time, etc.
            if ((fieldType !== 'radio' && fieldType !== 'checkbox') && (!fieldValue || fieldValue.trim() === '')) {
                isValid = false;
                field.addClass('is-invalid');
                var label = currentSection.find('label[for="' + field.attr('id') + '"]').text() || fieldName;
                errorMessages.push('Le champ "' + label + '" est requis.');
                console.log("Erreur:", fieldName, "est requis");
            } else if (fieldType !== 'radio' && fieldType !== 'checkbox') {
                field.removeClass('is-invalid');
            }
        });
        
        // Validation spéciale pour les boutons radio requis
        var requiredRadioGroups = [];
        currentSection.find('input[type="radio"][required]').each(function() {
            var name = $(this).attr('name');
            if (requiredRadioGroups.indexOf(name) === -1) {
                requiredRadioGroups.push(name);
            }
        });
        
        requiredRadioGroups.forEach(function(groupName) {
            var checkedRadio = currentSection.find('input[name="' + groupName + '"]:checked');
            console.log("Groupe radio:", groupName, "coché:", checkedRadio.length);
            
            if (checkedRadio.length === 0) {
                isValid = false;
                currentSection.find('input[name="' + groupName + '"]').addClass('is-invalid');
                var label = currentSection.find('label').filter(function() {
                    return $(this).text().toLowerCase().indexOf(groupName) !== -1 || 
                           $(this).attr('for') && $(this).attr('for').indexOf(groupName) !== -1;
                }).first().text() || groupName;
                errorMessages.push('Veuillez sélectionner une option pour "' + label + '".');
                console.log("Erreur radio:", groupName, "non sélectionné");
            } else {
                currentSection.find('input[name="' + groupName + '"]').removeClass('is-invalid');
            }
        });
        
        // Validation spéciale pour l'alimentation (checkboxes feeding[])
        var feedingCheckboxes = currentSection.find('input[name="feeding[]"]');
        if (feedingCheckboxes.length > 0) {
            var feedingChecked = currentSection.find('input[name="feeding[]"]:checked');
            console.log("Checkboxes alimentation trouvées:", feedingCheckboxes.length, "cochées:", feedingChecked.length);
            
            if (feedingChecked.length === 0) {
                isValid = false;
                feedingCheckboxes.addClass('is-invalid');
                feedingCheckboxes.closest('.mb-3').addClass('feeding-error');
                errorMessages.push('Veuillez sélectionner au moins un type d\'alimentation.');
                console.log("Erreur: Aucune alimentation sélectionnée");
            } else {
                feedingCheckboxes.removeClass('is-invalid');
                feedingCheckboxes.closest('.mb-3').removeClass('feeding-error');
                console.log("Alimentation OK:", feedingChecked.length, "sélectionnée(s)");
            }
        }

        // Validation spéciale pour les formats de champs
        var formatValidationErrors = validateFieldFormats(currentSection);
        if (formatValidationErrors.length > 0) {
            isValid = false;
            errorMessages = errorMessages.concat(formatValidationErrors);
        }

        // Validation spéciale pour les dates
        var dateValidationErrors = validateDates(currentSection);
        if (dateValidationErrors.length > 0) {
            isValid = false;
            errorMessages = errorMessages.concat(dateValidationErrors);
        }

        // Validation conditionnelle
        var conditionalErrors = validateConditionalFields(currentSection);
        if (conditionalErrors.length > 0) {
            isValid = false;
            errorMessages = errorMessages.concat(conditionalErrors);
        }
        
        console.log("Résultat validation:", isValid, "erreurs:", errorMessages.length);
        
        // Afficher les erreurs si il y en a
        if (!isValid) {
            // Supprimer les anciens messages d'erreur
            currentSection.find('.validation-summary').remove();
            
            // Créer un résumé des erreurs
            var errorHtml = '<div class="alert alert-danger validation-summary mt-3"><ul class="mb-0">';
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            errorHtml += '</ul></div>';
            
            // Ajouter le résumé au début de la section
            currentSection.prepend(errorHtml);
            
            // Faire défiler vers le premier champ en erreur
            var firstError = currentSection.find('.is-invalid').first();
            if (firstError.length) {
                $('html, body').animate({
                    scrollTop: firstError.offset().top - 100
                }, 500);
                firstError.focus();
            }
        } else {
            // Supprimer les messages d'erreur s'il n'y en a plus
            currentSection.find('.validation-summary').remove();
            currentSection.find('.is-invalid').removeClass('is-invalid');
        }
        
        return isValid;
    }
    
    // Fonction pour valider les champs conditionnels
    function validateConditionalFields(currentSection) {
        var errorMessages = [];
        
        // Validation pour le niveau scolaire (si scolarisé = oui)
        var schoolRadio = currentSection.find('input[name="school"]:checked');
        if (schoolRadio.length > 0 && schoolRadio.val() === '1') {
            var nSchool = currentSection.find('select[name="nSchool"]').val();
            if (!nSchool || nSchool.trim() === '') {
                currentSection.find('select[name="nSchool"]').addClass('is-invalid');
                errorMessages.push('Le niveau scolaire est requis quand l\'enfant est scolarisé.');
            }
        }
        
        // Validation pour le niveau de sommeil (si dort bien = oui)
        var sommeilRadio = currentSection.find('input[name="sommeil"]:checked');
        if (sommeilRadio.length > 0 && sommeilRadio.val() === '1') {
            var nSommeil = currentSection.find('select[name="nSommeil"]').val();
            if (!nSommeil || nSommeil.trim() === '') {
                currentSection.find('select[name="nSommeil"]').addClass('is-invalid');
                errorMessages.push('Le niveau de sommeil est requis.');
            }
        }
        
        // Validation pour hospitalisation
        var hospitaliseRadio = currentSection.find('input[name="hospitalise"]:checked');
        if (hospitaliseRadio.length > 0 && hospitaliseRadio.val() === '1') {
            var reason = currentSection.find('input[name="reason"]').val();
            var hospitalization_date = currentSection.find('input[name="hospitalization_date"]').val();
            
            if (!reason || reason.trim() === '') {
                currentSection.find('input[name="reason"]').addClass('is-invalid');
                errorMessages.push('La raison d\'hospitalisation est requise.');
            }
            if (!hospitalization_date || hospitalization_date.trim() === '') {
                currentSection.find('input[name="hospitalization_date"]').addClass('is-invalid');
                errorMessages.push('La date d\'hospitalisation est requise.');
            }
        }
        
        // Validation pour chirurgie
        var surgerieRadio = currentSection.find('input[name="surgerie"]:checked');
        if (surgerieRadio.length > 0 && surgerieRadio.val() === '1') {
            var surgerieType = currentSection.find('input[name="surgerieType"]').val();
            var surgerie_date = currentSection.find('input[name="surgerie_date"]').val();
            
            if (!surgerieType || surgerieType.trim() === '') {
                currentSection.find('input[name="surgerieType"]').addClass('is-invalid');
                errorMessages.push('Le type de chirurgie est requis.');
            }
            if (!surgerie_date || surgerie_date.trim() === '') {
                currentSection.find('input[name="surgerie_date"]').addClass('is-invalid');
                errorMessages.push('La date de chirurgie est requise.');
            }
        }
        
        // Validation pour vaccination
        var vaccinationRadio = currentSection.find('input[name="vaccination"]:checked');
        if (vaccinationRadio.length > 0 && vaccinationRadio.val() === '1') {
            var vaccinName = currentSection.find('input[name="vaccinName"]').val();
            var vaccin_date = currentSection.find('input[name="vaccin_date"]').val();
            
            if (!vaccinName || vaccinName.trim() === '') {
                currentSection.find('input[name="vaccinName"]').addClass('is-invalid');
                errorMessages.push('Le nom du vaccin est requis.');
            }
            if (!vaccin_date || vaccin_date.trim() === '') {
                currentSection.find('input[name="vaccin_date"]').addClass('is-invalid');
                errorMessages.push('La date du vaccin est requise.');
            }
        }
        
        // Validation pour maladie familiale
        var diseaseFamRadio = currentSection.find('input[name="diseaseFam"]:checked');
        if (diseaseFamRadio.length > 0 && diseaseFamRadio.val() === '1') {
            var diseaseName = currentSection.find('input[name="diseaseName"]').val();
            var family_relation = currentSection.find('input[name="family_relation"]').val();
            
            if (!diseaseName || diseaseName.trim() === '') {
                currentSection.find('input[name="diseaseName"]').addClass('is-invalid');
                errorMessages.push('Le nom de la maladie est requis.');
            }
            if (!family_relation || family_relation.trim() === '') {
                currentSection.find('input[name="family_relation"]').addClass('is-invalid');
                errorMessages.push('L\'origine familiale est requise.');
            }
        }
        
        // Validation pour allergie
        var allergieRadio = currentSection.find('input[name="allergie"]:checked');
        if (allergieRadio.length > 0 && allergieRadio.val() === '1') {
            var allergieName = currentSection.find('input[name="allergieName"]').val();
            var allergieReact = currentSection.find('input[name="allergieReact"]').val();
            
            if (!allergieName || allergieName.trim() === '') {
                currentSection.find('input[name="allergieName"]').addClass('is-invalid');
                errorMessages.push('L\'élément d\'allergie est requis.');
            }
            if (!allergieReact || allergieReact.trim() === '') {
                currentSection.find('input[name="allergieReact"]').addClass('is-invalid');
                errorMessages.push('La réaction allergique est requise.');
            }
        }
        
        return errorMessages;
    }

    // Fonction pour valider les formats des champs
    function validateFieldFormats(currentSection) {
        var errorMessages = [];

        // 1. Validation du prénom (firstname)
        var firstnameField = currentSection.find('input[name="firstname"]');
        if (firstnameField.length > 0 && firstnameField.val()) {
            var firstname = firstnameField.val().trim();
            // Regex: Commence par majuscule, puis lettres minuscules, peut contenir espace ou tiret, pas de chiffres
            var firstnamePattern = /^[A-Z][a-z]*(\s[A-Z][a-z]*|[-][A-Z]?[a-z]*)*$/;
            
            if (!firstnamePattern.test(firstname)) {
                firstnameField.addClass('is-invalid');
                errorMessages.push('Le prénom doit commencer par une majuscule et ne peut contenir que des lettres, espaces ou tirets.');
            } else {
                firstnameField.removeClass('is-invalid');
            }
        }

        // 2. Validation du nom (lastname)
        var lastnameField = currentSection.find('input[name="lastname"]');
        if (lastnameField.length > 0 && lastnameField.val()) {
            var lastname = lastnameField.val().trim();
            // Regex: Tout en majuscules, peut contenir espace ou tiret, pas de chiffres
            var lastnamePattern = /^[A-Z]+(\s[A-Z]+|[-][A-Z]*)*$/;
            
            if (!lastnamePattern.test(lastname)) {
                lastnameField.addClass('is-invalid');
                errorMessages.push('Le nom doit être en majuscules et ne peut contenir que des lettres, espaces ou tirets.');
            } else {
                lastnameField.removeClass('is-invalid');
            }
        }

        // 4. Validation de l'adresse (au moins 3 mots)
        var adresseField = currentSection.find('input[name="adresse"]');
        if (adresseField.length > 0 && adresseField.val()) {
            var adresse = adresseField.val().trim();
            var wordCount = adresse.split(/\s+/).length;
            
            if (wordCount < 3) {
                adresseField.addClass('is-invalid');
                errorMessages.push('L\'adresse doit contenir au moins 3 mots.');
            } else {
                adresseField.removeClass('is-invalid');
            }
        }

        // 5. Validation du téléphone du tuteur (format haïtien)
        var phoneTuteurField = currentSection.find('input[name="phone_tuteur"]');
        if (phoneTuteurField.length > 0 && phoneTuteurField.val()) {
            var phone = phoneTuteurField.val().trim();
            // Format haïtien: +509 XXXX-XXXX ou 509-XXXX-XXXX ou XXXX-XXXX
            var haitiPhonePattern = /^(\+509|509)?[-\s]?[0-9]{4}[-\s]?[0-9]{4}$/;
            
            if (!haitiPhonePattern.test(phone)) {
                phoneTuteurField.addClass('is-invalid');
                errorMessages.push('Le numéro de téléphone doit respecter le format haïtien (ex: 3812-3456 ou +509 3812-3456).');
            } else {
                phoneTuteurField.removeClass('is-invalid');
            }
        }

        // 9. Validation de l'heure (incréments de 15 minutes)
        /*var appointmentTimeField = currentSection.find('input[name="appointment_time"]');
        if (appointmentTimeField.length > 0 && appointmentTimeField.val()) {
            var timeValue = appointmentTimeField.val();
            var timeParts = timeValue.split(':');
            
            if (timeParts.length === 2) {
                var minutes = parseInt(timeParts[1], 10);
                
                if (minutes % 15 !== 0) {
                    appointmentTimeField.addClass('is-invalid');
                    errorMessages.push('L\'heure doit être en incréments de 15 minutes (ex: 14:00, 14:15, 14:30, 14:45).');
                } else {
                    appointmentTimeField.removeClass('is-invalid');
                }
            }
        }*/

        return errorMessages;
    }

    // Fonction pour valider les dates
    function validateDates(currentSection) {
        var errorMessages = [];
        var today = new Date();
        today.setHours(0, 0, 0, 0);

        // Récupérer la date de naissance pour les validations relatives
        var dateNaissValue = null;
        var dateNaissField = currentSection.find('input[name="date_naiss"]');
        if (dateNaissField.length === 0) {
            // Si pas dans cette section, chercher dans tout le formulaire
            dateNaissField = $('#preconsultationForm input[name="date_naiss"]');
        }
        if (dateNaissField.length > 0 && dateNaissField.val()) {
            dateNaissValue = new Date(dateNaissField.val());
        }

        // 3. Date de naissance - ne peut pas être dans le futur et pas plus de 17 ans
        if (dateNaissField.length > 0 && dateNaissField.val()) {
            var dateNaiss = new Date(dateNaissField.val());
            var seventeenYearsAgo = new Date();
            seventeenYearsAgo.setFullYear(seventeenYearsAgo.getFullYear() - 17);
            
            if (dateNaiss > today) {
                dateNaissField.addClass('is-invalid');
                errorMessages.push('La date de naissance ne peut pas être dans le futur.');
            } else if (dateNaiss < seventeenYearsAgo) {
                dateNaissField.addClass('is-invalid');
                errorMessages.push('L\'enfant ne peut pas avoir plus de 17 ans.');
            } else {
                dateNaissField.removeClass('is-invalid');
            }
        }

        // Récupérer la date d'apparition des symptômes pour validation du rendez-vous
        var symptomeDateValue = null;
        var symptomeDateField = currentSection.find('input[name="symptome_date"]');
        if (symptomeDateField.length === 0) {
            symptomeDateField = $('#preconsultationForm input[name="symptome_date"]');
        }
        if (symptomeDateField.length > 0 && symptomeDateField.val()) {
            symptomeDateValue = new Date(symptomeDateField.val());
        }

        // 8. Date de rendez-vous - ne peut pas être inférieure à la date des symptômes et pas trop dans le futur
        var appointmentDateField = currentSection.find('input[name="appointment_date"]');
        if (appointmentDateField.length > 0 && appointmentDateField.val()) {
            var appointmentDate = new Date(appointmentDateField.val());
            var maxDate = new Date();
            maxDate.setMonth(maxDate.getMonth() + 3);
            
            if (appointmentDate < today) {
                appointmentDateField.addClass('is-invalid');
                errorMessages.push('La date de rendez-vous ne peut pas être dans le passé.');
            } else if (appointmentDate > maxDate) {
                appointmentDateField.addClass('is-invalid');
                errorMessages.push('La date de rendez-vous ne peut pas être à plus de 3 mois dans le futur.');
            } else if (symptomeDateValue && appointmentDate < symptomeDateValue) {
                appointmentDateField.addClass('is-invalid');
                errorMessages.push('La date de rendez-vous ne peut pas être antérieure à la date d\'apparition des symptômes.');
            } else {
                appointmentDateField.removeClass('is-invalid');
            }
        }

        // 6, 7. Dates d'hospitalisation, chirurgie, vaccination, symptômes - ne doivent pas être inférieures à la date de naissance
        var medicalDateFields = [
            { name: 'hospitalization_date', label: 'hospitalisation' },
            { name: 'surgerie_date', label: 'chirurgie' },
            { name: 'vaccin_date', label: 'vaccination' },
            { name: 'symptome_date', label: 'apparition des symptômes' }
        ];

        medicalDateFields.forEach(function(fieldInfo) {
            var field = currentSection.find('input[name="' + fieldInfo.name + '"]');
            if (field.length > 0 && field.val()) {
                var fieldDate = new Date(field.val());
                
                if (fieldDate > today) {
                    field.addClass('is-invalid');
                    errorMessages.push('La date de ' + fieldInfo.label + ' ne peut pas être dans le futur.');
                } else if (dateNaissValue && fieldDate < dateNaissValue) {
                    field.addClass('is-invalid');
                    errorMessages.push('La date de ' + fieldInfo.label + ' ne peut pas être antérieure à la date de naissance.');
                } else {
                    field.removeClass('is-invalid');
                }
            }
        });
        return errorMessages;
    }
});