@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Nouvelle commande - VoxDoc Africa')
@section('content')
@php($voice = config('voxdoc.features.voice'))
<div class="wrap page">
    <div class="page-head">
        <div><h1>Nouvelle commande</h1><p>Déposez un enregistrement : vous voyez le coût avant d'envoyer.</p></div>
    </div>
    <form method="post" action="{{ route('orders.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="create-grid">
            <div>
                <label class="drop" id="drop" for="file">
                    <span class="drop-ico">@include('voxdoc.partials.icon', ['n' => 'upload', 's' => 30])</span>
                    <strong>Déposez votre fichier ici</strong>
                    <span>ou touchez pour le choisir : cours, réunion, vidéo, vocal WhatsApp</span>
                    <input type="file" id="file" name="file" required accept="audio/*,video/*,.opus,.m4a,.amr,.3gp">
                </label>
                <div id="drop-msg" class="msg" style="margin-top:1rem" hidden></div>
                @error('file') <div class="msg msg-error" style="margin-top:1rem">{{ $message }}</div> @enderror
                <div class="file-card" id="file-card"><b id="file-name"></b><span id="file-size"></span><span id="file-dur"></span></div>

                @if ($voice)
                    <fieldset style="border:0;padding:0;margin:1.5rem 0 0">
                        <label style="display:flex;gap:.6rem;align-items:center;font-weight:700">
                            <input type="checkbox" value="1" name="want_voice" @checked(old('want_voice'))> Ajouter une version audio du résumé
                        </label>
                        <div class="choice">
                            <label><input type="radio" name="voice_gender" value="female" @checked(old('voice_gender', 'female') === 'female')><span>Voix féminine</span></label>
                            <label><input type="radio" name="voice_gender" value="male" @checked(old('voice_gender') === 'male')><span>Voix masculine</span></label>
                        </div>
                        @error('voice_gender') <div class="msg msg-error" style="margin-top:.6rem">{{ $message }}</div> @enderror
                    </fieldset>
                @endif
            </div>

            <aside class="estimate" id="estimate" data-balance="{{ auth()->user()->stt_minutes }}" data-max-min="{{ $maxMinutes }}" data-max-mb="{{ $maxFileMb }}">
                <h2>Estimation</h2>
                <div class="meter"><b></b></div>
                <dl>
                    <div><dt>Ce fichier coûte</dt><dd id="est-min">&ndash;</dd></div>
                    <div><dt>Votre solde après</dt><dd id="est-after">{{ auth()->user()->stt_minutes }} min</dd></div>
                </dl>
                <button class="btn btn-indigo" id="submit-btn" type="submit" disabled>Lancer le traitement</button>
                <p class="order-meta">{{ $maxMinutes }} minutes maximum par fichier. Les minutes sont recréditées si le traitement échoue.</p>
            </aside>
        </div>
    </form>
</div>
@endsection
