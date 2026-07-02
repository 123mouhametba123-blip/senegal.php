<?php
function saveClient(){
    global $clients;
    do{
        $errors = [];
        $nom = saisie("Entrer votre nom:");
        required($nom,$errors,"Le nom est obligatoire","nom");
        $telephone = saisie("Entrer le telephone: ");
        required($telephone,$errors,"Le telephone est obligatoire","tel");
        unique($clients,$telephone,$errors,"Le telephone exist deja","tel");
        $adress = saisie("Entrer votre address");
        showError($errors);
    }while(count($errors)!=0);

    $newClient =[
        'nomPrenom'=>$nom,'tel'=>$telephone,'address'=>$adress
    ];

    $clients []=$newClient;

}
function saveProduct(){
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Entrez le libellé: ");
        required($libelle,$errors,"Le libellé est obligatoire");
        unique($products,$libelle,$errors,"Ce libellé existe déjà");
        showError($errors);
    } while (count($errors)!= 0);
    $newProduct=[
        "ref"=>genererReference($products),
        "libele" => $libelle,
    ];
    $products[] = $newProduct;
    var_dump($products);


    
    

}
