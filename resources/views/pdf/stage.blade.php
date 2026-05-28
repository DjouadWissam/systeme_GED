<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<style>

@page {
    margin: 12mm;
}
@font-face {
    font-family: 'Amiri';
    src: url("{{ public_path('fonts/Amiri-Regular.ttf') }}") format('truetype');
}

body{
   font-family: 'Amiri', DejaVu Sans;
    font-size:14px;
    line-height:1.7;
}

/* TOP CENTER TITLE */
.header-top{
    text-align:center;
    font-size:16px;
    font-weight:bold;
}

.header-ar{
    text-align:center;
    direction: rtl;
    margin-top:5px;
}

/* HEADER BLOCK */
.top{
    width:100%;
    margin-top:10px;
}

.top td{
    width:33%;
    vertical-align:top;
}

.left{
    text-align:left;
}

.center{
    text-align:center;
}

.right{
    text-align:right;
    direction: rtl;
}

/* LOGO */
.logo{
    width:80px;
}

/* LINE */
hr{
    margin:10px 0;
}

/* META */
.meta{
    width:100%;
}

.meta td{
    width:50%;
}

.meta-left{
    text-align:left;
}

.meta-right{
    text-align:right;
}

/* TITLE */
.title{
    text-align:center;
    font-size:20px;
    font-weight:bold;
    margin:20px 0;
}

/* INFO */
.info{
    margin-left:20px;
}

/* FOOTER */
.footer{
    margin-top:60px;
    width:100%;
}

.footer td{
    width:50%;
    text-align:center;
}

</style>

</head>

<body>

<!-- CENTER HEADER -->
<div class="header-top">
People Democratic Republic of Algeria<br>

<div class="header-ar">
وزارة التعليم العالي والبحث العلمي
</div>
Ministry of Higher Education and Scientific Research
</div>

<!-- BLOCK -->
<table class="top">
<tr>

<td class="left">
University of Skikda<br>
Faculty of Sciences<br>
Department of Computer Science
</td>

<td class="center">
<img src="{{ public_path('images/logo.png') }}" class="logo">
</td>

<td class="right">
جامعة سكيكدة<br>
كلية العلوم<br>
قسم الإعلام الآلي
</td>

</tr>
</table>

<hr>

<!-- META -->
<table class="meta">
<tr>
<td class="meta-left">
Skikda, le..................2026<br>
N°...................2026
</td>

<td class="meta-right">
A Madame / Monsieur le directeur de ....................
</td>
</tr>
</table>

<!-- TITLE -->
<div class="title">
Objet : Demande de placement en stage pratique
</div>

<!-- TEXT -->
<p>
Dans le cadre du renforcement de ses acquis pédagogiques, nous vous sollicitons de bien vouloir placer en stage pratique, au sein de votre établissement, l’étudiant(e) :
</p>

<!-- INFO -->
<div class="info">

<p>
    <b>Nom et Prénom :</b>
    <strong>
        {{ strtoupper($demande->user->nom) }}
        {{ strtoupper($demande->user->prenom) }}
    </strong>
</p>

<p>
    <b>Date de naissance :</b>
    <strong>
        {{ date('d/m/Y', strtotime($demande->user->date_naissance)) }}
        à
        {{ $demande->user->lieu_naissance }}
    </strong>
</p>
<p>
    <b>Filière / Spécialité :</b>
    <strong>
        {{ $demande->user->filiere }}
        /
        {{ $demande->user->specialite }}
    </strong>
</p>

<p>
    <b>Niveau actuel des études :</b>
    <strong>
        {{ $demande->user->annee }}
    </strong>
</p>

<p>
<b>Période demandée de stage :</b>
<strong>
@php
$debut = \Carbon\Carbon::today();
$fin = $debut->copy()->addMonth();
@endphp

du {{ $debut->format('d / m / Y') }}
au {{ $fin->format('d / m / Y') }}
</strong>
</p>

</div>

<p>
Par ailleurs, nous vous sollicitons de bien vouloir signer la convention de stage, présentée ci-joint à la présente demande en deux exemplaires, dont la conclusion est nécessaire pour le placement de l’étudiant(e).
</p>

<p>
En attente de votre réponse, veuillez agréer, Madame/Monsieur le directeur, mes sincères salutations.
</p>

<!-- FOOTER -->
<table class="footer">
<tr>
<td>Avis du directeur d’établissement</td>
<td>Le chef du département</td>
</tr>
</table>

<div style="position:absolute; bottom:30px; left:20px;">
    {!! QrCode::size(70)->generate(url('/documents/'.$demande->document->id)) !!}
</div>
</body>
</html>