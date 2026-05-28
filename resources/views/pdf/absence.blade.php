<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<style>

body{
    font-family: sans-serif;
    margin:40px;
    direction:ltr;
}

.header{
    text-align:center;
    font-size:14px;
    line-height:1.8;
    font-weight:bold;
}

.title{
    text-align:center;
    margin-top:40px;
    margin-bottom:40px;
    font-size:22px;
    font-weight:bold;
    text-decoration:underline;
}

.info{
    margin-top:30px;
    font-size:18px;
    line-height:2;
}

.signature{
    margin-top:120px;
    text-align:right;
    font-size:18px;
}

.cachet{
    margin-top:40px;
    text-align:right;
}

img{
    width:120px;
}

</style>

</head>

<body>

<div class="header">

    République Algérienne Démocratique et Populaire<br>

    Ministère de l’Enseignement Supérieur et de la Recherche Scientifique<br>

    Université 20 Août 1955 - Skikda<br>

    Faculté des Sciences<br>

    Département d'informatique

</div>

<div class="title">

    Bon de Justification d'Absence

</div>

<div class="info">

    <b>Nom :</b>
    {{ $demande->user->nom }}

    <br><br>

    <b>Prénom :</b>
    {{ $demande->user->prenom }}

    <br><br>

    <b>Date :</b>
    {{ date('d/m/Y') }}

    <br><br>

    <b>Justification :</b>
    Certificat médical fourni.

</div>

<div class="signature">

    Département d'informatique

</div>



</body>
</html>