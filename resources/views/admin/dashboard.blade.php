@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

<!-- SIDEBAR -->
<div class="sidebar">

    <h4>Administration</h4>

    <a onclick="showPage('dashboard')">Dashboard</a>

    <a onclick="showPage('demandes')">Demandes</a>

    <a onclick="showPage('documents')">Documents</a>

</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">

        <h5>Bienvenue Admin</h5>

        <div>ID Admin: {{ session('user_id') }}</div>

    </div>

    <!-- DASHBOARD -->
    <div id="dashboard">

        <div class="card-box">

            <h3>Tableau de bord</h3>

            <div class="dashboard-grid">

                <div class="card card-blue">

                    <h5>Total demandes</h5>

                    <h2>{{ count($demandes) }}</h2>

                </div>

                <div class="card card-orange">

                    <h5>En attente</h5>

                    <h2>{{ $demandes->where('statut','en_attente')->count() }}</h2>

                </div>

                <div class="card card-green">

                    <h5>Acceptées</h5>

                    <h2>{{ $demandes->where('statut','acceptee')->count() }}</h2>

                </div>

                <div class="card card-red">

                    <h5>Refusées</h5>

                    <h2>{{ $demandes->where('statut','refusee')->count() }}</h2>

                </div>

            </div>

        </div>

    </div>

    <!-- DEMANDES -->
    <div id="demandes" style="display:none;">

        <div class="card-box">

            <h4>Demandes du bureau</h4>
      @foreach($demandes as $demande)





                <div class="demande-box">

                    <p>

                        <b>ID:</b>

                        {{ $demande->id }}

                    </p>

                    <p>

                        <b>Document:</b>

                        {{ $demande->document->titre ?? 'No document' }}

                    </p>

                    <p>

                        <b>Etudiant:</b>

                        {{ $demande->user->nom ?? '' }}

                        {{ $demande->user->prenom ?? '' }}

                    </p>

                    <p>

                        <b>Statut:</b>
                       @if($demande->certificat)

                          <a href="{{ asset($demande->certificat) }}"
                            target="_blank"
                            class="btn btn-info btn-sm">

                             📎 Voir certificat

                           </a>

                           @endif
                        @if($demande->statut == 'en_attente')

                            <span class="badge bg-warning text-dark">
                                En attente
                            </span>

                        @elseif($demande->statut == 'acceptee')

                            <span class="badge bg-success">
                                Acceptée
                            </span>

                        @elseif($demande->statut == 'envoye_chef')

                            <span class="badge bg-primary">
                                Envoyé au chef
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Refusée
                            </span>

                        @endif

                    </p>

                    <!-- ACTIONS -->
                    @if($demande->statut == 'en_attente')

                        <form method="POST"
                              action="{{ route('demande.update', $demande->id) }}">

                            @csrf
                            @method('PUT')

                            <button name="statut"
                                    value="acceptee"
                                    class="btn btn-success btn-sm">

                                Valider

                            </button>

                            <button name="statut"
                                    value="refusee"
                                    class="btn btn-danger btn-sm">

                                Refuser
                                </button>
                            </form>
                        @endif
                    <!-- FLOW PDF -->
                    <div style="margin-top:10px;">

                        {{-- بعد validation --}}
                        @if($demande->statut == 'acceptee')

                            <form method="GET"
                                  action="{{ route('demande.pdf', $demande->id) }}">

                                <button type="submit"
                                        class="btn btn-primary btn-sm">

                                    📄 Générer un PDF

                                </button>

                            </form>

                        {{-- بعد génération --}}
                        @elseif($demande->statut == 'envoye_chef')

                            <a href="{{ asset($demande->pdf_path) }}"
                               target="_blank"
                               class="btn btn-success btn-sm">

                                👁 Voir PDF

                            </a>

                        @endif

                    </div>

                </div>

               
                @endforeach

        </div>

    </div>

    <!-- DOCUMENTS -->
   <div id="documents">

    <div class="card-box">

        <h4>Ajouter Document</h4>

      <form action="{{ route('documents.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="text" name="titre" required>

    <input type="file" name="pdf" required>

    <select name="type" required>
        <option value="etudiant">Étudiant</option>
        <option value="enseignant">Enseignant</option>
    </select>

    <button type="submit">
        Ajouter
    </button>

</form>
    </div>

</div>
<!-- SCRIPT -->
<script>

function showPage(page)
{
    let pages = ['dashboard','demandes','documents'];

    pages.forEach(p => {

        document.getElementById(p).style.display = 'none';

    });

    document.getElementById(page).style.display = 'block';
}

window.onload = function()
{
    showPage('dashboard');
}

</script>

@endsection