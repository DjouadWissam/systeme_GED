@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/etudiant.css') }}">

<div class="main">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>🎓 Etudiant</h3>

        <button onclick="showPage('dashboard', this)" class="active">Dashboard</button>
        <button onclick="showPage('demandes', this)">Mes demandes</button>
        <button onclick="showPage('new', this)">Nouvelle demande</button>
        <button onclick="showPage('documents', this)">Documents disponibles</button>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="wrapper">
        <!-- DASHBOARD -->
        <div id="dashboard">

            <h2>Dashboard</h2>
          
            <div class="dashboard-grid">

                <div class="card blue">
                    <h4>Total de demandes</h4>
                    <h2>{{ count($demandes) }}</h2>
                </div>

                <div class="card orange">
                    <h4>En attente</h4>
                    <h2>{{ $demandes->where('statut','en_attente')->count() }}</h2>
                </div>

                <div class="card green">
                    <h4>Validées</h4>
                    <h2>{{ $demandes->where('statut','acceptee')->count() }}</h2>
                </div>

            </div>
            
        </div>

        <!-- MES DEMANDES -->
        <div id="demandes" style="display:none;">

            <h2>Mes demandes</h2>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($demandes as $demande)
                        <tr>
                            <td>{{ $demande->document->titre }}</td>
                            <td>
                                <span class="status {{ $demande->statut }}">
                                    {{ $demande->statut }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>

        <!-- NEW -->
       <div class="form-wrapper" id="new" style="display:none;">

    <div class="form-box">

        <h2>Nouvelle demande</h2>

       <form method="POST"
      action="{{ route('demande.store') }}"
      enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Choisir un document</label>
               <select name="document_id" id="documentSelect" onchange="toggleCertificat()">
                    @foreach($documents as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->titre }}</option>
                    @endforeach
                </select>
                <div id="certificatBox" style="display:none; margin-top:10px;">

    <label>Scanner certificat médical</label>

    <input type="file" name="certificat">

</div>
            </div>

            <button class="btn">Envoyer</button>
        </form>

    </div>

</div>
        <!-- DOCS -->
        <div id="documents" style="display:none;">

    <h2>Documents disponibles</h2>

    @php
        $signedDocs = $demandes->where('statut', 'signe');
    @endphp

    @forelse($signedDocs as $doc)

        <div class="card" style="padding:15px; margin-bottom:15px;">

            <h4>
                {{ $doc->document->titre }}
            </h4>

            <a href="{{ asset($doc->signed_pdf) }}"
               target="_blank"
               class="btn">

               📄 Télécharger PDF

            </a>

        </div>

    @empty

        <p>Aucun document signé disponible</p>

    @endforelse

</div>
</div>
    </div>
</div>

<script>
function showPage(page, el) {

    let pages = ['dashboard','demandes','new','documents'];

    pages.forEach(p=>{
        document.getElementById(p).style.display='none';
    });

    document.getElementById(page).style.display='block';

    document.querySelectorAll('.sidebar button').forEach(btn=>{
        btn.classList.remove('active');
    });

    el.classList.add('active');
}
function toggleCertificat(){

    let select =
        document.getElementById('documentSelect');

    let text =
        select.options[select.selectedIndex].text;

    let box =
        document.getElementById('certificatBox');

    if(text.toLowerCase().includes("certificat d'absence")){

    box.style.display = 'block';

}else{

    box.style.display = 'none';

}
}
</script>

@endsection