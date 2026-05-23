@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/enseignant.css') }}">

<div class="main">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>👨‍🏫 Enseignant</h3>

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
                        <h4>Total</h4>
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

            <!-- DEMANDES -->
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
                            @foreach($demandes as $d)
                            <tr>
                                <td>{{ $d->document->titre }}</td>
                                <td>
                                    <span class="status {{ $d->statut }}">
                                        {{ $d->statut }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- NEW (FORM في الوسط) -->
            <div class="form-wrapper" id="new" style="display:none;">

                <div class="form-box">

                    <h2>Nouvelle demande</h2>

                    <form method="POST" action="{{ route('demande.store') }}">
                        @csrf

                        <div class="form-group">
                            <label>Choisir un document</label>
                            <select name="document_id">
                                @foreach($documents as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->titre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button class="btn">Envoyer</button>
                    </form>

                </div>

            </div>

            <!-- DOCUMENTS -->
             <div id="documents" style="display:none;">
            <h2>Documents disponibles</h2>
             
        </div>

        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
function showPage(page, el){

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
</script>

@endsection