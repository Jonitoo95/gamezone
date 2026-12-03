<?php
// Les pages sont dans assets/components/ : il faut adapter le chemin du logo.
function cheminLogoJeu($logo) {
    if (empty($logo)) {
        return '';
    }
    // Nouveau logo (mission 5), enregistré dans images/jeux/.
    if (str_starts_with($logo, 'images/jeux/')) {
        return '../../' . $logo;
    }
    // Ancien logo, rangé dans assets/images/.
    return '../images/' . $logo;
}
