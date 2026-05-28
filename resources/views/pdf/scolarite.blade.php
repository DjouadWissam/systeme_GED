<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">

<style>

@font-face{
    font-family:'Amiri';
    src:url("{{ storage_path('fonts/Amiri-Regular.ttf') }}") format("truetype");
}

@page{
    margin:14mm;
}

body{
    font-family:'Amiri';
    direction:rtl;
    unicode-bidi:embed;
    color:#000;
    margin:0;
    padding:0;
    font-size:14px;
}

/* ================= HEADER ================= */

.header{
    border-bottom:1px solid #999;
    padding-bottom:10px;
}

.header-table{
    width:100%;
    border-collapse:collapse;
}

.left{
    width:20%;
    text-align:left;
    vertical-align:top;
}

.center{
    width:60%;
    text-align:center;
    vertical-align:top;
}

.right{
    width:20%;
    text-align:right;
    vertical-align:top;
}

.logo{
    width:90px;
}

.ar{
    font-size:15px;
    font-weight:bold;
    line-height:1.3;
}

.fr{
    font-size:12px;
    direction:ltr;
    line-height:1.3;
}

.uni-left{
    margin-top:8px;
    font-size:12px;
}

.uni-right{
    margin-top:8px;
    font-size:13px;
}

/* ================= TITLE ================= */

.title{
    text-align:center;
    margin-top:70px;
    margin-bottom:70px;
    font-size:30px;
    font-weight:bold;
    text-decoration:underline;
}

/* ================= CONTENT ================= */

.content{
    width:88%;
    margin:auto;
    font-size:18px;
    line-height:2;
}

.row{
    margin-bottom:5px;
}

.label{
    display:inline-block;
    min-width:170px;
    font-weight:bold;
}

.value{
    font-weight:bold;
}

/* ================= SIGNATURE ================= */

.signature{
    margin-top:90px;
    padding-right:70px;
    font-size:20px;
    font-weight:bold;
}

/* ================= FOOTER ================= */

.footer{
    position:fixed;
    bottom:10px;
    right:0;
    left:0;
    border-top:1px solid #999;
    padding-top:12px;
    text-align:center;
    font-size:13px;
}

.footer-date{
    position:absolute;
    left:10px;
    bottom:0;
    font-size:11px;
}

.qr{
    position:absolute;
    right:10px;
    bottom:0;
    width:45px;
}

</style>

</head>

<body>

<!-- ================= HEADER ================= -->

<div class="header">

<table class="header-table">

<tr>

<td class="left">

<img src="{{ public_path('images/logo.png') }}" class="logo">

<div class="uni-left">
université de skikda
</div>

</td>

<td class="center">

<div class="ar">
الجمهورية الجزائرية الديمقراطية الشعبية
</div>

<div class="fr">
République Algérienne Démocratique et Populaire
</div>

<div class="ar">
وزارة التعليم العالي والبحث العلمي
</div>

<div class="fr">
Ministère de l’Enseignement Supérieur et de la Recherche Scientifique
</div>

</td>

<td class="right">

<div class="uni-right">
جامعة سكيكدة
</div>

</td>

</tr>

</table>

</div>

<!-- ================= TITLE ================= -->

<div class="title">
شهادة مدرسية
</div>

<!-- ================= CONTENT ================= -->

<div class="content">

<div class="row">

<span class="label">
الطالب(ة):
</span>

<span class="value">
{{ $demande->user->nom }}
{{ $demande->user->prenom }}
</span>

</div>

<div class="row">

<span class="label">
المولود(ة) في :
</span>

<span class="value">
{{ date('Y/m/d', strtotime($demande->user->date_naissance)) }}
</span>

<span style="padding-right:60px;" class="value">
{{ $demande->user->lieu_naissance }}
</span>

</div>

<div class="row">

<span class="label">
رقم التسجيل :
{{ $demande->user->id }}
</span>

<span class="value">
{{ $demande->user->matricule }}
</span>

</div>

<div class="row">

مسجل(ة) بالمؤسسة لمتابعة دراسته(ها) الجامعية في :

</div>

<div class="row">

<span class="label">
السنة :
</span>

<span class="value">
{{ $demande->user->annee }}
</span>

</div>

<div class="row">

<span class="label">
الميدان :
</span>

<span class="value">
{{ $demande->user->filiere }}
</span>

</div>

<div class="row">

<span class="label">
الشعبة :
</span>

<span class="value">
{{ $demande->user->specialite }}
</span>

</div>

<div class="row">

<span class="label">
خلال السنة الجامعية :
</span>

<span class="value">
{{ date('Y')-1 }} - {{ date('Y') }}
</span>

</div>
</div>

<!-- ================= SIGNATURE ================= -->
<div class="signature">
الإمضاء
</div>



<div style="position:absolute; bottom:30px; left:20px;">
    {!! QrCode::size(70)->generate(url('/documents/'.$demande->document->id)) !!}
</div>

</body>
</html>