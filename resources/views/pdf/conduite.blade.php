<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">

<style>

@font-face{
    font-family:'Amiri';
    src: url("{{ storage_path('fonts/Amiri-Regular.ttf') }}") format("truetype");
}

@page{
    margin:14mm 16mm;
}

body{
    font-family:'Amiri';
    direction:rtl;
    unicode-bidi:embed;
    margin:0;
    padding:0;
    color:#000;
    font-size:14px;
}

/* ================= HEADER ================= */

.country{
    text-align:center;
    line-height:1.2;
    margin-bottom:10px;
}

.country .ar{
    font-weight:bold;
    font-size:15px;
}

.country .fr{
    font-size:12px;
    direction:ltr;
}

.info-table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.left{
    width:35%;
    text-align:left;
    direction:ltr;
    vertical-align:top;
    font-size:11px;
    line-height:1.2;
}

.center{
    width:30%;
    text-align:center;
    vertical-align:top;
}

.right{
    width:35%;
    text-align:right;
    vertical-align:top;
    font-size:11px;
    line-height:1.4;
}

.logo{
    width:75px;
}

.separator{
    border-bottom:1px solid #666;
    margin-top:12px;
    margin-bottom:55px;
}

/* ================= TITLE ================= */

.title{
    text-align:center;
    font-size:24px;
    font-weight:bold;
    text-decoration:underline;
    margin-bottom:70px;
}

/* ================= CONTENT ================= */

.content{
    direction:rtl;
    text-align:right;
    font-size:17px;
    line-height:2;
    padding-right:40px;
    padding-left:40px;
}

.content .center-text{
    text-align:center;
}

.space-top{
    margin-top:25px;
}

/* ================= FOOTER ================= */

.footer-date{
    margin-top:90px;
    text-align:center;
    font-size:16px;
}

.signature{
    margin-top:80px;
    text-align:right;
    padding-right:100px;
    font-size:18px;
    font-weight:bold;
}

</style>

</head>

<body>

<!-- ================= HEADER ================= -->

<div class="country">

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

</div>

<table class="info-table">

<tr>

<td class="left">
UNIVERSITE 20 Août 1955 - SKIKDA <br>
Faculté des Sciences <br>
Département SNV
</td>

<td class="center">
<img src="{{ public_path('images/logo.png') }}" class="logo">
</td>

<td class="right">
جامعة 20 أوت 1955 - سكيكدة <br>
كلية العلوم <br>
قسم علوم الطبيعة والحياة
</td>

</tr>

</table>

<div class="separator"></div>

<!-- ================= TITLE ================= -->

<div class="title">
شهادة حسن السيرة
</div>

<!-- ================= CONTENT ================= -->

<div class="content">

<div class="center-text">
يشهد رئيس(ة) قسم علوم الطبيعة والحياة أن:
</div>

<div class="space-top">
الطالب(ة):
<span style="padding-right:20px;">
{{ $demande->user->nom }}
{{ $demande->user->prenom }}
</span>
</div>

<div>
المولود(ة) في:
<span style="padding-right:15px;">
{{ date('d/m/Y', strtotime($demande->user->date_naissance)) }}
</span>

بـ :
<span>
{{ $demande->user->lieu_naissance }}
</span>
</div>

<div class="space-top">

زاولت دراستها بـ :

<strong>
{{ $demande->user->annee ?? '-' }}
</strong>
<br>
تخصص :

<strong>
{{ $demande->user->filiere ?? '-' }}
</strong>

@if($demande->user->specialite)

(
<strong>
{{ $demande->user->specialite }}
</strong>
)

@endif
<br>
خلال السنة الجامعية :

<strong>
<br>
خلال السنة الجامعية :

<strong>
{{ date('Y')-1 }} - {{ date('Y') }}
</strong>

</div>
</strong>

</div>

<div class="center-text space-top">
لم تتعرض لأي عقوبة تأديبية خلال فترة الدراسة التي قضتها بالقسم.
</div>

</div>

<!-- ================= FOOTER ================= -->

<div class="footer-date">
حرر بسكيكدة في :
{{ \Carbon\Carbon::parse($demande->created_pdf_at)->format('d/m/Y') }}
</div>

<div class="signature">
رئيس القسم
</div>

<div style="position:absolute; bottom:30px; left:20px;">
    {!! QrCode::size(70)->generate(url('/documents/'.$demande->document->id)) !!}
</div>

</body>
</html>