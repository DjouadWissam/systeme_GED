@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/chef.css') }}">

<div class="sidebar">
    <h4>Chef Département</h4>

    <a href="javascript:void(0)" onclick="showView('dashboard')">
        Dashboard
    </a>

    <a href="javascript:void(0)" onclick="showView('list')">
        Demande à signer
    </a>

    <a href="javascript:void(0)" onclick="showView('signed')">
        Documents signés
    </a>
</div>

<div class="content">

    <!-- 🟦 DASHBOARD -->
    <div id="dashboard" class="view">
        <div class="card p-4">
            <h3>Bienvenue Chef</h3>
        </div>
    </div>

    <!-- 🟩 LISTE DEMANDES -->
    <div id="list" class="view" style="display:none;">

        <div class="card p-4">

            <h4>Liste des demandes</h4>

            @forelse($demandes as $demande)

                <div class="demande-box"
                     style="border:1px solid #ddd; padding:10px; margin-bottom:10px; cursor:pointer;"
                     onclick="openDetail(
                        {{ $demande->id }},
                        '{{ $demande->document->titre ?? '' }}',
                        '{{ $demande->user->nom ?? '' }}',
                        '{{ $demande->user->prenom ?? '' }}',
                        '{{ asset($demande->pdf_path) }}'
                     )">

                    <p><b>ID:</b> {{ $demande->id }}</p>
                    <p><b>Nom:</b> {{ $demande->user->nom ?? '' }}</p>
                    <p><b>Prénom:</b> {{ $demande->user->prenom ?? '' }}</p>

                </div>

            @empty
                <p>Aucune demande</p>
            @endforelse

        </div>
    </div>

    <!-- 🟨 DETAILS -->
    <div id="detail" class="view" style="display:none;">

        <div class="card p-4">

            <button class="btn btn-secondary btn-sm" onclick="backToList()">
                ⬅️ Retour
            </button>

            <h4>Détails de la demande</h4>

            <p><b>ID:</b> <span id="d_id"></span></p>
            <p><b>Document:</b> <span id="d_doc"></span></p>
            <p><b>Nom:</b> <span id="d_nom"></span></p>
            <p><b>Prénom:</b> <span id="d_prenom"></span></p>

            <iframe id="d_pdf" width="100%" height="450px"></iframe>

            <br><br>

            <form method="POST" id="signForm">
    @csrf

    <button type="submit" class="btn btn-success">
        ✍️ Signature électronique
    </button>
</form>
            <button class="btn btn-dark">
                🧾 Cachet
            </button>

        </div>
    </div>

    <!-- 🟥 SIGNED -->
    <div id="signed" class="view" style="display:none;">

        <div class="card p-4">

            <h4>Documents signés</h4>

            @forelse($signed ?? [] as $doc)

                <div class="demande-box"
                     style="border:1px solid #ddd; padding:10px; margin-bottom:10px;">

                    <p><b>Document:</b> {{ $doc->document->titre ?? '' }}</p>
                    <p><b>Nom:</b> {{ $doc->user->nom ?? '' }}</p>

                    <span class="badge bg-success">Signé ✔️</span>

                </div>

            @empty
                <p>Aucun document signé</p>
            @endforelse

        </div>

    </div>

</div>

<!-- 🔥 SCRIPT -->
<script>

function showView(view){

    document.getElementById('dashboard').style.display = 'none';
    document.getElementById('list').style.display = 'none';
    document.getElementById('detail').style.display = 'none';
    document.getElementById('signed').style.display = 'none';

    document.getElementById(view).style.display = 'block';
}

function openDetail(id, doc, nom, prenom, pdf){

    document.getElementById('d_id').innerText = id;
    document.getElementById('d_doc').innerText = doc;
    document.getElementById('d_nom').innerText = nom;
    document.getElementById('d_prenom').innerText = prenom;

    document.getElementById('d_pdf').src = pdf;

    showView('detail');
}

function backToList(){
    showView('list');
}
window.onload = function(){
    showView('dashboard');
}
function openDetail(id, doc, nom, prenom, pdf){

    document.getElementById('d_id').innerText = id;
    document.getElementById('d_doc').innerText = doc;
    document.getElementById('d_nom').innerText = nom;
    document.getElementById('d_prenom').innerText = prenom;

    document.getElementById('d_pdf').src = pdf;

    // 🔥 هذا هو الحل المهم
    document.getElementById('signForm').action =
        '/demande/sign/' + id;

    showView('detail');
}
</script>

@endsection