$(document).ready(function() {
    var $nSchoolDiv = $('#nSchoolDiv');

    // Masquer au départ
    $nSchoolDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='school']:checked").val() === '1') {
        $nSchoolDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='school']").on('change', function() {
        if ($(this).val() === '1') {
            $nSchoolDiv.show();
        } else {
            $nSchoolDiv.hide();
        }
});

$(document).ready(function() {
    var $nSommeilDiv = $('#nSommeilDiv');

    // Masquer au départ
    $nSommeilDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='sommeil']:checked").val() === '0') {
        $nSommeilDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='sommeil']").on('change', function() {
        if ($(this).val() === '0') {
            $nSommeilDiv.show();
        } else {
            $nSommeilDiv.hide();
        }
    });
});


$(document).ready(function() {
    var $reasonDiv = $('#reasonDiv');
    var $hospitalization_dateDiv = $('#hospitalization_dateDiv');
    var $history_of_illnessDiv = $('#history_of_illnessDiv'); 

    // Masquer au départ
    $reasonDiv.hide();
    $hospitalization_dateDiv.hide();
    $history_of_illnessDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='hospitalise']:checked").val() === '1') {
        $reasonDiv.show();
        $hospitalization_dateDiv.show();
        $history_of_illnessDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='hospitalise']").on('change', function() {
        if ($(this).val() === '1') {
            $reasonDiv.show();
            $hospitalization_dateDiv.show();
            $history_of_illnessDiv.show();
        } else {
            $reasonDiv.hide();
            $hospitalization_dateDiv.hide();
            $history_of_illnessDiv.hide();
        }
    });
});

$(document).ready(function() {
    var $surgerieTypeDiv = $('#surgerieTypeDiv');
    var $surgerie_dateDiv = $('#surgerie_dateDiv');

    // Masquer au départ
    $surgerieTypeDiv.hide();
    $surgerie_dateDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='surgerie']:checked").val() === '1') {
        $surgerieTypeDiv.show();
        $surgerie_dateDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='surgerie']").on('change', function() {
        if ($(this).val() === '1') {
            $surgerieTypeDiv.show();
            $surgerie_dateDiv.show();
        } else {
            $surgerieTypeDiv.hide();
            $surgerie_dateDiv.hide();
        }
    });
});

$(document).ready(function() {
    var $vaccinNameDiv = $('#vaccinNameDiv');
    var $vaccin_dateDiv = $('#vaccin_dateDiv');
    var $vaccinationInfoDiv = $('#vaccinationInfoDiv');

    // Masquer au départ
    $vaccinNameDiv.hide();
    $vaccin_dateDiv.hide();
    $vaccinationInfoDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='vaccination']:checked").val() === '1') {
        $vaccinNameDiv.show();
        $vaccin_dateDiv.show();
        $vaccinationInfoDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='vaccination']").on('change', function() {
        if ($(this).val() === '1') {
            $vaccinNameDiv.show();
            $vaccin_dateDiv.show();
            $vaccinationInfoDiv.show();
        } else {
            $vaccinNameDiv.hide();
            $vaccin_dateDiv.hide();
            $vaccinationInfoDiv.hide();
        }
    });
});

$(document).ready(function() {
    var $diseaseNameDiv = $('#diseaseNameDiv');
    var $family_relationDiv = $('#family_relationDiv');

    // Masquer au départ
    $diseaseNameDiv.hide();
    $family_relationDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='diseaseFam']:checked").val() === '1') {
        $diseaseNameDiv.show();
        $family_relationDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='diseaseFam']").on('change', function() {
        if ($(this).val() === '1') {
            $diseaseNameDiv.show();
            $family_relationDiv.show();
        } else {
            $diseaseNameDiv.hide();
            $family_relationDiv.hide();
        }
    });
});

$(document).ready(function() {
    var $allergieNameDiv = $('#allergieNameDiv');
    var $allergieReactDiv = $('#allergieReactDiv');
    var $allergieTraitementDiv = $('#allergieTraitementDiv');

    // Masquer au départ
    $allergieNameDiv.hide();
    $allergieReactDiv.hide();
    $allergieTraitementDiv.hide();

    // Vérifier si un radio est déjà coché (utile après un old() ou reload)
    if ($("input[name='allergie']:checked").val() === '1') {
        $allergieNameDiv.show();
        $allergieReactDiv.show();
        $allergieTraitementDiv.show();
    }

    // Écouter le changement des radios
    $("input[name='allergie']").on('change', function() {
        if ($(this).val() === '1') {
            $allergieNameDiv.show();
            $allergieReactDiv.show();
            $allergieTraitementDiv.show();
        } else {
            $allergieNameDiv.hide();
            $allergieReactDiv.hide();
            $allergieTraitementDiv.hide();
        }
    });
});
});



////////////////////////////
// Attendre que le wizard soit complètement initialisé

//////////////////