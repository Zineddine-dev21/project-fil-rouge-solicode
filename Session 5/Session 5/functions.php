<?php

function getData($fichier)
{
    $chemin = __DIR__ . "/data/" . $fichier . ".json";
    
    if (file_exists($chemin)) {
        $contenu = file_get_contents($chemin);

        return json_decode($contenu, true);
    }

    return [];
}

?>
