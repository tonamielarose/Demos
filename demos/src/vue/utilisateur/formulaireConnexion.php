<form method="GET" action="" class="col-12 col-md-8 col-lg-6">
    <fieldset class="border p-4 rounded bg-white shadow-sm">
        <input type="hidden" name="controleur" value="utilisateur">
        <input type="hidden" name="action" value="connecter">

        <legend class="fs-4 mb-3">Connexion :</legend>

        <div class="row mb-3">
            <label class="col-sm-auto col-form-label" for="login">Identifiant : </label>
            <div class="col-sm">
                <input class="form-control" type="text" placeholder="Entrez votre identifiant" name="login" id="login" required/>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-auto col-form-label" for="mdp_id">Mot de passe : </label>
            <div class="col-sm">
                <input class="form-control" type="password" name="mdp" id="mdp_id" placeholder="Entrez votre mot de passe" required/>
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex">
            <input class="btn btn-primary" type="submit" value="Connexion"/>
        </div>
    </fieldset>
</form>

<div class="text-center mt-3">
    <p>Pas encore de compte ? <a href="?controleur=utilisateur&action=afficherFormulaireCreation">S'inscrire</a>
    </p>
</div>