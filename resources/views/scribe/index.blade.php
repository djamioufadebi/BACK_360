<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title> API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://127.0.0.1:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.2.1.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.2.1.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-administration-annonces" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-annonces">
                    <a href="#administration-annonces">Administration - Annonces</a>
                </li>
                                    <ul id="tocify-subheader-administration-annonces" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-annonces-GETapi-v1-announces">
                                <a href="#administration-annonces-GETapi-v1-announces">Obtenir toutes les annonces

Récupère la liste paginée des annonces avec une recherche optionnelle par titre et une personnalisation de la pagination.
L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-POSTapi-v1-announces">
                                <a href="#administration-annonces-POSTapi-v1-announces">Créer une annonce

Crée une nouvelle annonce avec les données fournies, en validant les entrées via un FormRequest.
Le slug est généré automatiquement à partir du titre.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-PUTapi-v1-announces--id-">
                                <a href="#administration-annonces-PUTapi-v1-announces--id-">Mettre à jour une annonce

Met à jour les informations d'une annonce existante par son slug.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-DELETEapi-v1-announces--id-">
                                <a href="#administration-annonces-DELETEapi-v1-announces--id-">Supprimer une annonce

Supprime une annonce spécifique par son slug.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-GETapi-v1-announces--uuid-">
                                <a href="#administration-annonces-GETapi-v1-announces--uuid-">Afficher une annonce

Récupère les détails d'une annonce spécifique par son slug.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-PUTapi-v1-announces--uuid--publish">
                                <a href="#administration-annonces-PUTapi-v1-announces--uuid--publish">Publier une annonce

Publie une annonce en définissant la date de publication à maintenant.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-PUTapi-v1-announces--uuid--disable">
                                <a href="#administration-annonces-PUTapi-v1-announces--uuid--disable">Désactiver une annonce

Désactive une annonce en mettant is_active à false.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-annonces-PUTapi-v1-announces--uuid--archive">
                                <a href="#administration-annonces-PUTapi-v1-announces--uuid--archive">Archiver une annonce

Archive une annonce en mettant is_archived à true.</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-discussions" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-discussions">
                    <a href="#administration-discussions">Administration - Discussions</a>
                </li>
                                    <ul id="tocify-subheader-administration-discussions" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-obtenir-la-liste-des-discussions">
                                <a href="#administration-discussions-gestion-des-discussions-obtenir-la-liste-des-discussions">Gestion des discussions
Obtenir la liste des discussions</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-obtenir-la-liste-des-discussions" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-GETapi-v1-discussions">
                                            <a href="#administration-discussions-GETapi-v1-discussions">GET api/v1/discussions</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-creer-une-discussion">
                                <a href="#administration-discussions-gestion-des-discussions-creer-une-discussion">Gestion des discussions
Créer une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-creer-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-POSTapi-v1-discussions">
                                            <a href="#administration-discussions-POSTapi-v1-discussions">POST api/v1/discussions</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-afficher-une-discussion">
                                <a href="#administration-discussions-gestion-des-discussions-afficher-une-discussion">Gestion des discussions
Afficher une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-afficher-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-GETapi-v1-discussions--id-">
                                            <a href="#administration-discussions-GETapi-v1-discussions--id-">GET api/v1/discussions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-mettre-a-jour-une-discussion">
                                <a href="#administration-discussions-gestion-des-discussions-mettre-a-jour-une-discussion">Gestion des discussions
Mettre à jour une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-mettre-a-jour-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-PUTapi-v1-discussions--id-">
                                            <a href="#administration-discussions-PUTapi-v1-discussions--id-">PUT api/v1/discussions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-supprimer-une-discussion">
                                <a href="#administration-discussions-gestion-des-discussions-supprimer-une-discussion">Gestion des discussions
Supprimer une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-supprimer-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-DELETEapi-v1-discussions--id-">
                                            <a href="#administration-discussions-DELETEapi-v1-discussions--id-">DELETE api/v1/discussions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-discussions-obtenir-tous-les-messages-dune-discussion">
                                <a href="#administration-discussions-gestion-des-discussions-obtenir-tous-les-messages-dune-discussion">Gestion des discussions
Obtenir tous les messages d'une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-discussions-obtenir-tous-les-messages-dune-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-GETapi-v1-discussions--discussion--messages">
                                            <a href="#administration-discussions-GETapi-v1-discussions--discussion--messages">GET api/v1/discussions/{discussion}/messages</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-messages-obtenir-un-message-de-discussion">
                                <a href="#administration-discussions-gestion-des-messages-obtenir-un-message-de-discussion">Gestion des messages
Obtenir un message de discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-messages-obtenir-un-message-de-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-GETapi-v1-discussions--discussion_id--messages--id-">
                                            <a href="#administration-discussions-GETapi-v1-discussions--discussion_id--messages--id-">GET api/v1/discussions/{discussion_id}/messages/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-messages-envoyer-un-message">
                                <a href="#administration-discussions-gestion-des-messages-envoyer-un-message">Gestion des messages
Envoyer un message</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-messages-envoyer-un-message" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-POSTapi-v1-discussions--discussion--messages">
                                            <a href="#administration-discussions-POSTapi-v1-discussions--discussion--messages">POST api/v1/discussions/{discussion}/messages</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-messages-mettre-a-jour-un-message">
                                <a href="#administration-discussions-gestion-des-messages-mettre-a-jour-un-message">Gestion des messages
Mettre à jour un message</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-messages-mettre-a-jour-un-message" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-PUTapi-v1-discussions--discussion_id--messages--id--update">
                                            <a href="#administration-discussions-PUTapi-v1-discussions--discussion_id--messages--id--update">PUT api/v1/discussions/{discussion_id}/messages/{id}/update</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-messages-supprimer-un-message-de-discussion">
                                <a href="#administration-discussions-gestion-des-messages-supprimer-un-message-de-discussion">Gestion des messages
Supprimer un message de discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-messages-supprimer-un-message-de-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-DELETEapi-v1-discussions--discussion--messages--message--delete">
                                            <a href="#administration-discussions-DELETEapi-v1-discussions--discussion--messages--message--delete">DELETE api/v1/discussions/{discussion}/messages/{message}/delete</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-participants-ajouter-des-participants-a-une-discussion">
                                <a href="#administration-discussions-gestion-des-participants-ajouter-des-participants-a-une-discussion">Gestion des participants
Ajouter des participants à une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-participants-ajouter-des-participants-a-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-POSTapi-v1-discussions--discussion--participants">
                                            <a href="#administration-discussions-POSTapi-v1-discussions--discussion--participants">POST api/v1/discussions/{discussion}/participants</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-des-participants-supprimer-un-participant-dune-discussion">
                                <a href="#administration-discussions-gestion-des-participants-supprimer-un-participant-dune-discussion">Gestion des participants
Supprimer un participant d'une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-des-participants-supprimer-un-participant-dune-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-DELETEapi-v1-discussions--discussion--participants--employeeId-">
                                            <a href="#administration-discussions-DELETEapi-v1-discussions--discussion--participants--employeeId-">DELETE api/v1/discussions/{discussion}/participants/{employeeId}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-recherche-rechercher-des-messages-dans-une-discussion">
                                <a href="#administration-discussions-recherche-rechercher-des-messages-dans-une-discussion">Recherche
Rechercher des messages dans une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-recherche-rechercher-des-messages-dans-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-GETapi-v1-discussions--discussion--search">
                                            <a href="#administration-discussions-GETapi-v1-discussions--discussion--search">GET api/v1/discussions/{discussion}/search</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-discussions-gestion-archiver-une-discussion">
                                <a href="#administration-discussions-gestion-archiver-une-discussion">Gestion
Archiver une discussion</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-discussions-gestion-archiver-une-discussion" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-discussions-PUTapi-v1-discussions--discussion--archive">
                                            <a href="#administration-discussions-PUTapi-v1-discussions--discussion--archive">PUT api/v1/discussions/{discussion}/archive</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-departements" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-departements">
                    <a href="#administration-departements">Administration - Départements</a>
                </li>
                                    <ul id="tocify-subheader-administration-departements" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-departements-gestion-des-departements-afficher-un-departement-recupere-les-details-dun-departement-specifique-par-son-uuid">
                                <a href="#administration-departements-gestion-des-departements-afficher-un-departement-recupere-les-details-dun-departement-specifique-par-son-uuid">Gestion des départements

Afficher un département

Récupère les détails d'un département spécifique par son UUID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-departements-gestion-des-departements-afficher-un-departement-recupere-les-details-dun-departement-specifique-par-son-uuid" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-departements-GETapi-v1-admin-departments--department_uuid-">
                                            <a href="#administration-departements-GETapi-v1-admin-departments--department_uuid-">GET api/v1/admin/departments/{department_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-departements-gestion-des-departements-mettre-a-jour-un-departement-met-a-jour-les-informations-dun-departement-existant">
                                <a href="#administration-departements-gestion-des-departements-mettre-a-jour-un-departement-met-a-jour-les-informations-dun-departement-existant">Gestion des départements

Mettre à jour un département

Met à jour les informations d'un département existant.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-departements-gestion-des-departements-mettre-a-jour-un-departement-met-a-jour-les-informations-dun-departement-existant" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-departements-PUTapi-v1-admin-departments--department_uuid-">
                                            <a href="#administration-departements-PUTapi-v1-admin-departments--department_uuid-">PUT api/v1/admin/departments/{department_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-departements-gestion-des-departements-supprimer-un-departement-supprime-un-departement-specifique-par-son-uuid">
                                <a href="#administration-departements-gestion-des-departements-supprimer-un-departement-supprime-un-departement-specifique-par-son-uuid">Gestion des départements

Supprimer un département

Supprime un département spécifique par son UUID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-departements-gestion-des-departements-supprimer-un-departement-supprime-un-departement-specifique-par-son-uuid" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-departements-DELETEapi-v1-admin-departments--department_uuid-">
                                            <a href="#administration-departements-DELETEapi-v1-admin-departments--department_uuid-">DELETE api/v1/admin/departments/{department_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-departements-gestion-des-departements-creer-un-departement-cree-un-nouveau-departement-avec-les-donnees-fournies">
                                <a href="#administration-departements-gestion-des-departements-creer-un-departement-cree-un-nouveau-departement-avec-les-donnees-fournies">Gestion des départements

Créer un département

Crée un nouveau département avec les données fournies.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-departements-gestion-des-departements-creer-un-departement-cree-un-nouveau-departement-avec-les-donnees-fournies" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-departements-POSTapi-v1-admin-departments">
                                            <a href="#administration-departements-POSTapi-v1-admin-departments">POST api/v1/admin/departments</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-departements-gestion-des-departements-afficher-la-liste-des-departements-recupere-la-liste-paginee-des-departements">
                                <a href="#administration-departements-gestion-des-departements-afficher-la-liste-des-departements-recupere-la-liste-paginee-des-departements">Gestion des départements

Afficher la liste des départements

Récupère la liste paginée des départements.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-departements-gestion-des-departements-afficher-la-liste-des-departements-recupere-la-liste-paginee-des-departements" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-departements-GETapi-v1-admin-departments">
                                            <a href="#administration-departements-GETapi-v1-admin-departments">GET api/v1/admin/departments</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-employes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-employes">
                    <a href="#administration-employes">Administration - Employés</a>
                </li>
                                    <ul id="tocify-subheader-administration-employes" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-afficher-la-liste-des-employes-recupere-la-liste-paginee-des-employes-avec-une-recherche-optionnelle">
                                <a href="#administration-employes-gestion-des-employes-afficher-la-liste-des-employes-recupere-la-liste-paginee-des-employes-avec-une-recherche-optionnelle">Gestion des employés

Afficher la liste des employés

Récupère la liste paginée des employés avec une recherche optionnelle.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-afficher-la-liste-des-employes-recupere-la-liste-paginee-des-employes-avec-une-recherche-optionnelle" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-GETapi-v1-admin-employees">
                                            <a href="#administration-employes-GETapi-v1-admin-employees">GET api/v1/admin/employees</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-creer-un-employe-cree-un-nouvel-employe-avec-les-donnees-fournies-si-system-access-est-true-un-utilisateur-associe-est-cree">
                                <a href="#administration-employes-gestion-des-employes-creer-un-employe-cree-un-nouvel-employe-avec-les-donnees-fournies-si-system-access-est-true-un-utilisateur-associe-est-cree">Gestion des employés

Créer un employé

Crée un nouvel employé avec les données fournies. Si system_access est true, un utilisateur associé est créé.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-creer-un-employe-cree-un-nouvel-employe-avec-les-donnees-fournies-si-system-access-est-true-un-utilisateur-associe-est-cree" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-POSTapi-v1-admin-employees">
                                            <a href="#administration-employes-POSTapi-v1-admin-employees">POST api/v1/admin/employees</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-afficher-un-employe-recupere-les-details-dun-employe-specifique-par-son-uuid">
                                <a href="#administration-employes-gestion-des-employes-afficher-un-employe-recupere-les-details-dun-employe-specifique-par-son-uuid">Gestion des employés

Afficher un employé

Récupère les détails d'un employé spécifique par son UUID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-afficher-un-employe-recupere-les-details-dun-employe-specifique-par-son-uuid" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-GETapi-v1-admin-employees--employee_uuid-">
                                            <a href="#administration-employes-GETapi-v1-admin-employees--employee_uuid-">GET api/v1/admin/employees/{employee_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-afficher-les-donnees-pour-ledition-dun-employe-recupere-les-donnees-dun-employe-pour-ledition">
                                <a href="#administration-employes-gestion-des-employes-afficher-les-donnees-pour-ledition-dun-employe-recupere-les-donnees-dun-employe-pour-ledition">Gestion des employés

Afficher les données pour l'édition d'un employé

Récupère les données d'un employé pour l'édition.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-afficher-les-donnees-pour-ledition-dun-employe-recupere-les-donnees-dun-employe-pour-ledition" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-GETapi-v1-admin-employees--employee_uuid--edit">
                                            <a href="#administration-employes-GETapi-v1-admin-employees--employee_uuid--edit">GET api/v1/admin/employees/{employee_uuid}/edit</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-mettre-a-jour-un-employe-met-a-jour-les-informations-dun-employe-existant-si-system-access-passe-de-0-a-1-un-utilisateur-est-cree-de-1-a-0-lutilisateur-est-supprime">
                                <a href="#administration-employes-gestion-des-employes-mettre-a-jour-un-employe-met-a-jour-les-informations-dun-employe-existant-si-system-access-passe-de-0-a-1-un-utilisateur-est-cree-de-1-a-0-lutilisateur-est-supprime">Gestion des employés

Mettre à jour un employé

Met à jour les informations d'un employé existant. Si system_access passe de 0 à 1, un utilisateur est créé ; de 1 à 0, l'utilisateur est supprimé.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-mettre-a-jour-un-employe-met-a-jour-les-informations-dun-employe-existant-si-system-access-passe-de-0-a-1-un-utilisateur-est-cree-de-1-a-0-lutilisateur-est-supprime" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-PUTapi-v1-admin-employees--employee_uuid-">
                                            <a href="#administration-employes-PUTapi-v1-admin-employees--employee_uuid-">PUT api/v1/admin/employees/{employee_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-employes-gestion-des-employes-supprimer-un-employe-supprime-un-employe-specifique-par-son-uuid">
                                <a href="#administration-employes-gestion-des-employes-supprimer-un-employe-supprime-un-employe-specifique-par-son-uuid">Gestion des employés

Supprimer un employé

Supprime un employé spécifique par son UUID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-employes-gestion-des-employes-supprimer-un-employe-supprime-un-employe-specifique-par-son-uuid" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-employes-DELETEapi-v1-admin-employees--employee_uuid-">
                                            <a href="#administration-employes-DELETEapi-v1-admin-employees--employee_uuid-">DELETE api/v1/admin/employees/{employee_uuid}</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-groupes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-groupes">
                    <a href="#administration-groupes">Administration - Groupes</a>
                </li>
                                    <ul id="tocify-subheader-administration-groupes" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-groupes-GETapi-v1-admin-groups">
                                <a href="#administration-groupes-GETapi-v1-admin-groups">Obtenir tous les groupes

Récupère la liste paginée des groupes avec une recherche optionnelle par nom et une personnalisation de la pagination.
L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-POSTapi-v1-admin-groups">
                                <a href="#administration-groupes-POSTapi-v1-admin-groups">Créer un groupe

Crée un nouveau groupe avec les données fournies, en validant les entrées via un FormRequest.
L'UUID est généré automatiquement par le modèle.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-groupes-afficher-un-groupe-recupere-les-details-dun-groupe-specifique-par-son-id">
                                <a href="#administration-groupes-gestion-des-groupes-afficher-un-groupe-recupere-les-details-dun-groupe-specifique-par-son-id">Gestion des groupes

Afficher un groupe

Récupère les détails d'un groupe spécifique par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-groupes-afficher-un-groupe-recupere-les-details-dun-groupe-specifique-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-GETapi-v1-admin-groups--uuid-">
                                            <a href="#administration-groupes-GETapi-v1-admin-groups--uuid-">GET api/v1/admin/groups/{uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-groupes-mettre-a-jour-un-groupe-met-a-jour-les-informations-dun-groupe-existant-par-son-uuid">
                                <a href="#administration-groupes-gestion-des-groupes-mettre-a-jour-un-groupe-met-a-jour-les-informations-dun-groupe-existant-par-son-uuid">Gestion des groupes

Mettre à jour un groupe

Met à jour les informations d'un groupe existant par son UUID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-groupes-mettre-a-jour-un-groupe-met-a-jour-les-informations-dun-groupe-existant-par-son-uuid" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-PUTapi-v1-admin-groups--uuid-">
                                            <a href="#administration-groupes-PUTapi-v1-admin-groups--uuid-">PUT api/v1/admin/groups/{uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-groupes-supprimer-un-groupe-supprime-un-groupe-specifique-par-son-uuid-en-supprimant-egalement-les-associations-avec-les-employes">
                                <a href="#administration-groupes-gestion-des-groupes-supprimer-un-groupe-supprime-un-groupe-specifique-par-son-uuid-en-supprimant-egalement-les-associations-avec-les-employes">Gestion des groupes

Supprimer un groupe

Supprime un groupe spécifique par son UUID, en supprimant également les associations avec les employés.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-groupes-supprimer-un-groupe-supprime-un-groupe-specifique-par-son-uuid-en-supprimant-egalement-les-associations-avec-les-employes" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-DELETEapi-v1-admin-groups--uuid-">
                                            <a href="#administration-groupes-DELETEapi-v1-admin-groups--uuid-">DELETE api/v1/admin/groups/{uuid}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-employes-dans-les-groupes-ajouter-un-employe-a-un-groupe-ajoute-un-employe-specifique-a-un-groupe">
                                <a href="#administration-groupes-gestion-des-employes-dans-les-groupes-ajouter-un-employe-a-un-groupe-ajoute-un-employe-specifique-a-un-groupe">Gestion des employés dans les groupes

Ajouter un employé à un groupe

Ajoute un employé spécifique à un groupe.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-employes-dans-les-groupes-ajouter-un-employe-a-un-groupe-ajoute-un-employe-specifique-a-un-groupe" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-POSTapi-v1-admin-groups--group_uuid--employees">
                                            <a href="#administration-groupes-POSTapi-v1-admin-groups--group_uuid--employees">POST api/v1/admin/groups/{group_uuid}/employees</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-un-employe-dun-groupe-supprime-un-employe-specifique-dun-groupe-en-utilisant-les-uuid-respectifs">
                                <a href="#administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-un-employe-dun-groupe-supprime-un-employe-specifique-dun-groupe-en-utilisant-les-uuid-respectifs">Gestion des employés dans les groupes

Supprimer un employé d'un groupe

Supprime un employé spécifique d'un groupe en utilisant les UUID respectifs.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-un-employe-dun-groupe-supprime-un-employe-specifique-dun-groupe-en-utilisant-les-uuid-respectifs" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">
                                            <a href="#administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">DELETE api/v1/admin/groups/{group_uuid}/employees/{employee}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-plusieurs-employes-dun-groupe-supprime-plusieurs-employes-dun-groupe-en-utilisant-leurs-uuids">
                                <a href="#administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-plusieurs-employes-dun-groupe-supprime-plusieurs-employes-dun-groupe-en-utilisant-leurs-uuids">Gestion des employés dans les groupes

Supprimer plusieurs employés d'un groupe

Supprime plusieurs employés d'un groupe en utilisant leurs UUIDs.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-plusieurs-employes-dun-groupe-supprime-plusieurs-employes-dun-groupe-en-utilisant-leurs-uuids" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees">
                                            <a href="#administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees">DELETE api/v1/admin/groups/{group_uuid}/employees</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-messages" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-messages">
                    <a href="#administration-messages">Administration - Messages</a>
                </li>
                                    <ul id="tocify-subheader-administration-messages" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-messages-gestion-des-messages-afficher-un-message">
                                <a href="#administration-messages-gestion-des-messages-afficher-un-message">Gestion des messages
Afficher un message</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-messages-gestion-des-messages-afficher-un-message" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-messages-GETapi-v1-messages--id-">
                                            <a href="#administration-messages-GETapi-v1-messages--id-">GET api/v1/messages/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-messages-gestion-des-messages-mettre-a-jour-un-message">
                                <a href="#administration-messages-gestion-des-messages-mettre-a-jour-un-message">Gestion des messages
Mettre à jour un message</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-messages-gestion-des-messages-mettre-a-jour-un-message" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-messages-PUTapi-v1-messages--id-">
                                            <a href="#administration-messages-PUTapi-v1-messages--id-">PUT api/v1/messages/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-messages-gestion-des-messages-supprimer-un-message">
                                <a href="#administration-messages-gestion-des-messages-supprimer-un-message">Gestion des messages
Supprimer un message</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-messages-gestion-des-messages-supprimer-un-message" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-messages-DELETEapi-v1-messages--id-">
                                            <a href="#administration-messages-DELETEapi-v1-messages--id-">DELETE api/v1/messages/{id}</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-notes-de-service" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-notes-de-service">
                    <a href="#administration-notes-de-service">Administration - Notes de service</a>
                </li>
                                    <ul id="tocify-subheader-administration-notes-de-service" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-notes-de-service-GETapi-v1-services-notes">
                                <a href="#administration-notes-de-service-GETapi-v1-services-notes">Obtenir toutes les notes

Récupère la liste paginée des notes avec une recherche optionnelle par titre et une personnalisation de la pagination.
L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-POSTapi-v1-services-notes">
                                <a href="#administration-notes-de-service-POSTapi-v1-services-notes">Créer une note
Crée une nouvelle note avec les données fournies, en gérant les destinataires selon audience_type.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--id-">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--id-">Mettre à jour une note
Met à jour les informations d'une note existante par son UUID, en gérant les destinataires.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-DELETEapi-v1-services-notes--id-">
                                <a href="#administration-notes-de-service-DELETEapi-v1-services-notes--id-">Supprimer une note

Supprime une note spécifique par son UUID, en supprimant également les associations avec les destinataires.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-GETapi-v1-services-notes--uuid-">
                                <a href="#administration-notes-de-service-GETapi-v1-services-notes--uuid-">Afficher une note

Récupère les détails d'une note spécifique par son UUID, incluant les destinataires.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--uuid--add-recipients">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--uuid--add-recipients">Ajouter des destinataires à une note
Ajoute de nouveaux destinataires à une note existante.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--uuid--remove-recipients">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--uuid--remove-recipients">Retirer des destinataires d'une note
Retire des destinataires spécifiques d'une note existante.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--uuid--publish">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--uuid--publish">Publier une note

Publie une note en définissant la date de publication à maintenant.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--uuid--disable">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--uuid--disable">Désactiver une note

Désactive une note en mettant is_active à false.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes--uuid--enable">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes--uuid--enable">Activer une note

Active une note en mettant is_active à true.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-notes-de-service-PUTapi-v1-services-notes-check-expired">
                                <a href="#administration-notes-de-service-PUTapi-v1-services-notes-check-expired">Vérifier et désactiver les notes expirées manuellement</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-permissions" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-permissions">
                    <a href="#administration-permissions">Administration - Permissions</a>
                </li>
                                    <ul id="tocify-subheader-administration-permissions" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-permissions-gestion-des-permissions-obtenir-le-detail-dune-permission-ce-point-de-terminaison-permet-davoir-le-detail-dune-permission-specifique-par-son-id">
                                <a href="#administration-permissions-gestion-des-permissions-obtenir-le-detail-dune-permission-ce-point-de-terminaison-permet-davoir-le-detail-dune-permission-specifique-par-son-id">Gestion des permissions

Obtenir le détail d'une permission

Ce point de terminaison permet d'avoir le détail d'une permission spécifique par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-permissions-gestion-des-permissions-obtenir-le-detail-dune-permission-ce-point-de-terminaison-permet-davoir-le-detail-dune-permission-specifique-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-permissions-GETapi-v1-admin-permissions--id-">
                                            <a href="#administration-permissions-GETapi-v1-admin-permissions--id-">GET api/v1/admin/permissions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-permissions-gestion-des-permissions-mettre-a-jour-une-permission-ce-point-de-terminaison-permet-de-mettre-a-jour-les-informations-dune-permission-existante">
                                <a href="#administration-permissions-gestion-des-permissions-mettre-a-jour-une-permission-ce-point-de-terminaison-permet-de-mettre-a-jour-les-informations-dune-permission-existante">Gestion des permissions

Mettre à jour une permission

Ce point de terminaison permet de mettre à jour les informations d'une permission existante.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-permissions-gestion-des-permissions-mettre-a-jour-une-permission-ce-point-de-terminaison-permet-de-mettre-a-jour-les-informations-dune-permission-existante" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-permissions-PUTapi-v1-admin-permissions--id-">
                                            <a href="#administration-permissions-PUTapi-v1-admin-permissions--id-">PUT api/v1/admin/permissions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-permissions-gestion-des-permissions-supprimer-une-permission-ce-point-de-terminaison-permet-de-supprimer-une-permission-specifique-par-son-id">
                                <a href="#administration-permissions-gestion-des-permissions-supprimer-une-permission-ce-point-de-terminaison-permet-de-supprimer-une-permission-specifique-par-son-id">Gestion des permissions

Supprimer une permission

Ce point de terminaison permet de supprimer une permission spécifique par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-permissions-gestion-des-permissions-supprimer-une-permission-ce-point-de-terminaison-permet-de-supprimer-une-permission-specifique-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-permissions-DELETEapi-v1-admin-permissions--id-">
                                            <a href="#administration-permissions-DELETEapi-v1-admin-permissions--id-">DELETE api/v1/admin/permissions/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-permissions-gestion-des-permissions-obtenir-toutes-les-permissions-ce-point-de-terminaison-permet-dacceder-a-la-liste-paginee-des-permissions-disponibles">
                                <a href="#administration-permissions-gestion-des-permissions-obtenir-toutes-les-permissions-ce-point-de-terminaison-permet-dacceder-a-la-liste-paginee-des-permissions-disponibles">Gestion des permissions

Obtenir toutes les permissions

Ce point de terminaison permet d'accéder à la liste paginée des permissions disponibles.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-permissions-gestion-des-permissions-obtenir-toutes-les-permissions-ce-point-de-terminaison-permet-dacceder-a-la-liste-paginee-des-permissions-disponibles" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-permissions-GETapi-v1-admin-permissions">
                                            <a href="#administration-permissions-GETapi-v1-admin-permissions">GET api/v1/admin/permissions</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-permissions-gestion-des-permissions-ajouter-une-permission-ce-point-de-terminaison-permet-dajouter-une-nouvelle-permission">
                                <a href="#administration-permissions-gestion-des-permissions-ajouter-une-permission-ce-point-de-terminaison-permet-dajouter-une-nouvelle-permission">Gestion des permissions

Ajouter une permission

Ce point de terminaison permet d'ajouter une nouvelle permission.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-permissions-gestion-des-permissions-ajouter-une-permission-ce-point-de-terminaison-permet-dajouter-une-nouvelle-permission" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-permissions-POSTapi-v1-admin-permissions">
                                            <a href="#administration-permissions-POSTapi-v1-admin-permissions">POST api/v1/admin/permissions</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-administration-evenements" class="tocify-header">
                <li class="tocify-item level-1" data-unique="administration-evenements">
                    <a href="#administration-evenements">Administration - Événements</a>
                </li>
                                    <ul id="tocify-subheader-administration-evenements" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="administration-evenements-GETapi-v1-events">
                                <a href="#administration-evenements-GETapi-v1-events">Obtenir tous les événements

Récupère la liste paginée des événements avec une recherche optionnelle par titre et une personnalisation de la pagination.
L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-POSTapi-v1-events">
                                <a href="#administration-evenements-POSTapi-v1-events">Créer un événement

Crée un nouvel événement avec les données fournies, en validant les entrées via un FormRequest.
L'UUID est généré automatiquement par le modèle.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-PUTapi-v1-events--id-">
                                <a href="#administration-evenements-PUTapi-v1-events--id-">Mettre à jour un événement

Met à jour les informations d'un événement existant par son UUID.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-DELETEapi-v1-events--id-">
                                <a href="#administration-evenements-DELETEapi-v1-events--id-">Supprimer un événement

Supprime un événement spécifique par son UUID, en supprimant également les associations avec les participants.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-GETapi-v1-events--uuid-">
                                <a href="#administration-evenements-GETapi-v1-events--uuid-">Afficher un événement

Récupère les détails d'un événement spécifique par son UUID, incluant les participants.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-PUTapi-v1-events--uuid--publish">
                                <a href="#administration-evenements-PUTapi-v1-events--uuid--publish">Publier un événement

Publie un événement en définissant la date de début à maintenant et le statut à "published".</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-PUTapi-v1-events--uuid--disable">
                                <a href="#administration-evenements-PUTapi-v1-events--uuid--disable">Désactiver un événement

Désactive un événement en mettant is_active à false.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-PUTapi-v1-events--uuid--complete">
                                <a href="#administration-evenements-PUTapi-v1-events--uuid--complete">Compléter un événement

Marque un événement comme terminé en mettant le statut à "completed".</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-POSTapi-v1-events--uuid--participants">
                                <a href="#administration-evenements-POSTapi-v1-events--uuid--participants">Ajouter des participants à un événement

Ajoute un ou plusieurs participants (employés) à un événement spécifique.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-DELETEapi-v1-events--uuid--participants--participantId-">
                                <a href="#administration-evenements-DELETEapi-v1-events--uuid--participants--participantId-">Supprimer un participant d'un événement

Supprime un participant spécifique d'un événement.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-creer-un-rapport-pour-un-evenement-cree-un-nouveau-rapport-pour-un-evenement-specifique">
                                <a href="#administration-evenements-gestion-des-rapports-creer-un-rapport-pour-un-evenement-cree-un-nouveau-rapport-pour-un-evenement-specifique">Gestion des rapports

Créer un rapport pour un événement

Crée un nouveau rapport pour un événement spécifique.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-creer-un-rapport-pour-un-evenement-cree-un-nouveau-rapport-pour-un-evenement-specifique" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-POSTapi-v1-events--uuid--reports">
                                            <a href="#administration-evenements-POSTapi-v1-events--uuid--reports">POST api/v1/events/{uuid}/reports</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-obtenir-tous-les-rapports-dun-evenement-recupere-la-liste-paginee-des-rapports-pour-un-evenement-specifique">
                                <a href="#administration-evenements-gestion-des-rapports-obtenir-tous-les-rapports-dun-evenement-recupere-la-liste-paginee-des-rapports-pour-un-evenement-specifique">Gestion des rapports

Obtenir tous les rapports d'un événement

Récupère la liste paginée des rapports pour un événement spécifique.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-obtenir-tous-les-rapports-dun-evenement-recupere-la-liste-paginee-des-rapports-pour-un-evenement-specifique" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-GETapi-v1-events--uuid--reports">
                                            <a href="#administration-evenements-GETapi-v1-events--uuid--reports">GET api/v1/events/{uuid}/reports</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-afficher-un-rapport-recupere-les-details-dun-rapport-specifique-par-son-id">
                                <a href="#administration-evenements-gestion-des-rapports-afficher-un-rapport-recupere-les-details-dun-rapport-specifique-par-son-id">Gestion des rapports

Afficher un rapport

Récupère les détails d'un rapport spécifique par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-afficher-un-rapport-recupere-les-details-dun-rapport-specifique-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-GETapi-v1-events--uuid--reports--id-">
                                            <a href="#administration-evenements-GETapi-v1-events--uuid--reports--id-">GET api/v1/events/{uuid}/reports/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-mettre-a-jour-un-rapport-met-a-jour-les-informations-dun-rapport-existant-par-son-id">
                                <a href="#administration-evenements-gestion-des-rapports-mettre-a-jour-un-rapport-met-a-jour-les-informations-dun-rapport-existant-par-son-id">Gestion des rapports

Mettre à jour un rapport

Met à jour les informations d'un rapport existant par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-mettre-a-jour-un-rapport-met-a-jour-les-informations-dun-rapport-existant-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-PUTapi-v1-events--uuid--reports--id-">
                                            <a href="#administration-evenements-PUTapi-v1-events--uuid--reports--id-">PUT api/v1/events/{uuid}/reports/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-supprimer-un-rapport-supprime-un-rapport-specifique-par-son-id">
                                <a href="#administration-evenements-gestion-des-rapports-supprimer-un-rapport-supprime-un-rapport-specifique-par-son-id">Gestion des rapports

Supprimer un rapport

Supprime un rapport spécifique par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-supprimer-un-rapport-supprime-un-rapport-specifique-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-DELETEapi-v1-events--uuid--reports--id-">
                                            <a href="#administration-evenements-DELETEapi-v1-events--uuid--reports--id-">DELETE api/v1/events/{uuid}/reports/{id}</a>
                                        </li>
                                                                    </ul>
                                                                                <li class="tocify-item level-2" data-unique="administration-evenements-gestion-des-rapports-valider-un-rapport-permet-de-valider-un-rapport-devenement-par-son-id">
                                <a href="#administration-evenements-gestion-des-rapports-valider-un-rapport-permet-de-valider-un-rapport-devenement-par-son-id">Gestion des rapports

Valider un rapport

Permet de valider un rapport d'événement par son ID.</a>
                            </li>
                                                            <ul id="tocify-subheader-administration-evenements-gestion-des-rapports-valider-un-rapport-permet-de-valider-un-rapport-devenement-par-son-id" class="tocify-subheader">
                                                                            <li class="tocify-item level-3" data-unique="administration-evenements-PUTapi-v1-events--uuid--reports--reportId--validate">
                                            <a href="#administration-evenements-PUTapi-v1-events--uuid--reports--reportId--validate">PUT api/v1/events/{uuid}/reports/{reportId}/validate</a>
                                        </li>
                                                                    </ul>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-authentification" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentification">
                    <a href="#authentification">Authentification</a>
                </li>
                                    <ul id="tocify-subheader-authentification" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="authentification-POSTapi-login">
                                <a href="#authentification-POSTapi-login">Authentifier un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentification-POSTapi-logout">
                                <a href="#authentification-POSTapi-logout">Déconnecter un utilisateur</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-email-verify--id---hash-">
                                <a href="#endpoints-GETapi-email-verify--id---hash-">GET api/email/verify/{id}/{hash}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-email-resend">
                                <a href="#endpoints-POSTapi-email-resend">POST api/email/resend</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-announces--uuid--enable">
                                <a href="#endpoints-PUTapi-v1-announces--uuid--enable">PUT api/v1/announces/{uuid}/enable</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-events--uuid--enable">
                                <a href="#endpoints-PUTapi-v1-events--uuid--enable">Activer un événement</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">
                                <a href="#endpoints-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">PUT api/v1/discussions/{discussion}/messages/{message}/mark-as-read</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-discussions--discussion--messages--message--disable">
                                <a href="#endpoints-PUTapi-v1-discussions--discussion--messages--message--disable">PUT api/v1/discussions/{discussion}/messages/{message}/disable</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-discussions--discussion--messages--message--enable">
                                <a href="#endpoints-PUTapi-v1-discussions--discussion--messages--message--enable">PUT api/v1/discussions/{discussion}/messages/{message}/enable</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-discussions--discussion--unread-messages">
                                <a href="#endpoints-GETapi-v1-discussions--discussion--unread-messages">GET api/v1/discussions/{discussion}/unread-messages</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-messages">
                                <a href="#endpoints-GETapi-v1-messages">GET api/v1/messages</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-gestion-des-utilisateurs" class="tocify-header">
                <li class="tocify-item level-1" data-unique="gestion-des-utilisateurs">
                    <a href="#gestion-des-utilisateurs">Gestion des utilisateurs</a>
                </li>
                                    <ul id="tocify-subheader-gestion-des-utilisateurs" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-POSTapi-forgot-password">
                                <a href="#gestion-des-utilisateurs-POSTapi-forgot-password">Demande de réinitialisation du mot de passe</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-POSTapi-change-password">
                                <a href="#gestion-des-utilisateurs-POSTapi-change-password">Définir le mot de passe</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-GETapi-v1-users-me">
                                <a href="#gestion-des-utilisateurs-GETapi-v1-users-me">Obtenir le profil de l'utilisateur connecté</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-GETapi-v1-admin-users-me">
                                <a href="#gestion-des-utilisateurs-GETapi-v1-admin-users-me">Obtenir le profil de l'utilisateur connecté</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-GETapi-v1-admin-users--user_uuid-">
                                <a href="#gestion-des-utilisateurs-GETapi-v1-admin-users--user_uuid-">Obtenir le détail d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-PUTapi-v1-admin-users--user_uuid-">
                                <a href="#gestion-des-utilisateurs-PUTapi-v1-admin-users--user_uuid-">Mettre à jour un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-DELETEapi-v1-admin-users--user_uuid-">
                                <a href="#gestion-des-utilisateurs-DELETEapi-v1-admin-users--user_uuid-">Supprimer un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-GETapi-v1-admin-users">
                                <a href="#gestion-des-utilisateurs-GETapi-v1-admin-users">Obtenir tous les utilisateurs</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-POSTapi-v1-admin-users">
                                <a href="#gestion-des-utilisateurs-POSTapi-v1-admin-users">Ajouter un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gestion-des-utilisateurs-POSTapi-v1-admin-reset-password">
                                <a href="#gestion-des-utilisateurs-POSTapi-v1-admin-reset-password">Réinitialiser le mot de passe d'un utilisateur</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-roles-and-permissions" class="tocify-header">
                <li class="tocify-item level-1" data-unique="roles-and-permissions">
                    <a href="#roles-and-permissions">Roles and Permissions</a>
                </li>
                                    <ul id="tocify-subheader-roles-and-permissions" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="roles-and-permissions-GETapi-v1-admin-roles--id-">
                                <a href="#roles-and-permissions-GETapi-v1-admin-roles--id-">Obtenir le détail d'un rôle</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="roles-and-permissions-PUTapi-v1-admin-roles--id-">
                                <a href="#roles-and-permissions-PUTapi-v1-admin-roles--id-">Obtenir la mise à jour d'une permission</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="roles-and-permissions-DELETEapi-v1-admin-roles--id-">
                                <a href="#roles-and-permissions-DELETEapi-v1-admin-roles--id-">Obtenir la suppression d'un rôle</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="roles-and-permissions-GETapi-v1-admin-roles">
                                <a href="#roles-and-permissions-GETapi-v1-admin-roles">Obtenir tous les rôles</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="roles-and-permissions-POSTapi-v1-admin-roles">
                                <a href="#roles-and-permissions-POSTapi-v1-admin-roles">Ajouter un rôle</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: August 20, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://127.0.0.1:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="administration-annonces">Administration - Annonces</h1>

    

                                <h2 id="administration-annonces-GETapi-v1-announces">Obtenir toutes les annonces

Récupère la liste paginée des annonces avec une recherche optionnelle par titre et une personnalisation de la pagination.
L&#039;endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-announces">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/announces?search=consequatur&amp;per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-announces">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des annonces&quot;,
    &quot;data&quot;: {
        &quot;data&quot;: [
            {
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
                &quot;id&quot;: 1,
                &quot;title&quot;: &quot;Mise &agrave; jour syst&egrave;me&quot;,
                &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
                &quot;content&quot;: &quot;Mise &agrave; jour pr&eacute;vue &agrave; 14h&quot;,
                &quot;priority&quot;: &quot;high&quot;,
                &quot;category&quot;: &quot;IT&quot;,
                &quot;visibility_scope&quot;: &quot;internal&quot;,
                &quot;target_departments&quot;: null,
                &quot;published_by&quot;: 1,
                &quot;publish_at&quot;: &quot;2025-08-12T14:00:00Z&quot;,
                &quot;expiration_date&quot;: &quot;2025-08-15T00:00:00Z&quot;,
                &quot;is_archived&quot;: false,
                &quot;file_path&quot;: null,
                &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
                &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;
            }
        ],
        &quot;links&quot;: {
            &quot;first&quot;: &quot;http://your-app.test/api/announces?page=1&quot;,
            &quot;last&quot;: &quot;http://your-app.test/api/announces?page=2&quot;,
            &quot;prev&quot;: null,
            &quot;next&quot;: &quot;http://your-app.test/api/announces?page=2&quot;
        },
        &quot;meta&quot;: {
            &quot;current_page&quot;: 1,
            &quot;from&quot;: 1,
            &quot;last_page&quot;: 2,
            &quot;path&quot;: &quot;http://your-app.test/api/announces&quot;,
            &quot;per_page&quot;: 10,
            &quot;to&quot;: 10,
            &quot;total&quot;: 15
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-announces" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-announces"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-announces"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-announces" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-announces">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-announces" data-method="GET"
      data-path="api/v1/announces"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-announces', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-announces"
                    onclick="tryItOut('GETapi-v1-announces');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-announces"
                    onclick="cancelTryOut('GETapi-v1-announces');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-announces"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/announces</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-announces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-announces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-announces"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par titre. Exemple: Mise à jour Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-announces"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-announces"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-announces"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                    <h2 id="administration-annonces-POSTapi-v1-announces">Créer une annonce

Crée une nouvelle annonce avec les données fournies, en validant les entrées via un FormRequest.
Le slug est généré automatiquement à partir du titre.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-announces">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/announces" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"content\": \"consequatur\",
    \"priority\": \"consequatur\",
    \"category\": \"consequatur\",
    \"visibility_scope\": \"consequatur\",
    \"target_departments\": \"consequatur\",
    \"publish_at\": \"consequatur\",
    \"is_active\": true,
    \"expiration_date\": \"consequatur\",
    \"is_archived\": false,
    \"file_path\": \"consequatur\",
    \"published_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "content": "consequatur",
    "priority": "consequatur",
    "category": "consequatur",
    "visibility_scope": "consequatur",
    "target_departments": "consequatur",
    "publish_at": "consequatur",
    "is_active": true,
    "expiration_date": "consequatur",
    "is_archived": false,
    "file_path": "consequatur",
    "published_by": 17
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-announces">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce cr&eacute;&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mise &agrave; jour syst&egrave;me&quot;,
        &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
        &quot;content&quot;: &quot;Mise &agrave; jour pr&eacute;vue &agrave; 14h&quot;,
        &quot;priority&quot;: &quot;high&quot;,
        &quot;category&quot;: &quot;IT&quot;,
        &quot;visibility_scope&quot;: &quot;internal&quot;,
        &quot;target_departments&quot;: null,
        &quot;published_by&quot;: 1,
        &quot;publish_at&quot;: &quot;2025-08-12T14:00:00Z&quot;,
        &quot;expiration_date&quot;: &quot;2025-08-15T00:00:00Z&quot;,
        &quot;is_archived&quot;: false,
        &quot;file_path&quot;: null,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;title&quot;: [
            &quot;Le champ titre est requis.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-announces" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-announces"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-announces"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-announces" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-announces">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-announces" data-method="POST"
      data-path="api/v1/announces"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-announces', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-announces"
                    onclick="tryItOut('POSTapi-v1-announces');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-announces"
                    onclick="cancelTryOut('POSTapi-v1-announces');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-announces"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/announces</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-announces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-announces"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Le titre de l'annonce. Max 255 caractères. Exemple: Mise à jour système Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Le contenu de l'annonce. Exemple: Mise à jour prévue à 14h Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>priority</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="priority"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Priorité. Valeurs possibles: low, medium, high. Exemple: high Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Catégorie. Exemple: IT Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>visibility_scope</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="visibility_scope"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Portée. Valeurs possibles: public, internal, department. Exemple: internal Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_departments</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="target_departments"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Départements cibles. Exemple: [&quot;IT&quot;, &quot;HR&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>publish_at</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="publish_at"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>Date de publication. Exemple: 2025-08-12T14:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-announces" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-v1-announces"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-announces" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-v1-announces"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>expiration_date</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="expiration_date"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Date d'expiration. Exemple: 2025-08-15T00:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_archived</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-announces" style="display: none">
            <input type="radio" name="is_archived"
                   value="true"
                   data-endpoint="POSTapi-v1-announces"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-announces" style="display: none">
            <input type="radio" name="is_archived"
                   value="false"
                   data-endpoint="POSTapi-v1-announces"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Statut archivé. Par défaut: false. Exemple: false Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="file_path"                data-endpoint="POSTapi-v1-announces"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Chemin du fichier joint. Exemple: /uploads/file.pdf Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="published_by"                data-endpoint="POSTapi-v1-announces"
               value="17"
               data-component="body">
    <br>
<p>L'ID de l'utilisateur publiant. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                    <h2 id="administration-annonces-PUTapi-v1-announces--id-">Mettre à jour une annonce

Met à jour les informations d&#039;une annonce existante par son slug.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-announces--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/announces/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"content\": \"consequatur\",
    \"priority\": \"consequatur\",
    \"category\": \"consequatur\",
    \"visibility_scope\": \"consequatur\",
    \"target_departments\": \"consequatur\",
    \"is_published\": false,
    \"is_active\": true,
    \"published_by\": 17,
    \"publish_at\": \"consequatur\",
    \"expiration_date\": \"consequatur\",
    \"is_archived\": false,
    \"file_path\": \"consequatur\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "content": "consequatur",
    "priority": "consequatur",
    "category": "consequatur",
    "visibility_scope": "consequatur",
    "target_departments": "consequatur",
    "is_published": false,
    "is_active": true,
    "published_by": 17,
    "publish_at": "consequatur",
    "expiration_date": "consequatur",
    "is_archived": false,
    "file_path": "consequatur"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-announces--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce mise &agrave; jour avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mise &agrave; jour syst&egrave;me v2&quot;,
        &quot;slug&quot;: &quot;mise-a-jour-systeme-v2&quot;,
        &quot;content&quot;: &quot;Mise &agrave; jour report&eacute;e &agrave; 15h&quot;,
        &quot;priority&quot;: &quot;medium&quot;,
        &quot;category&quot;: &quot;IT&quot;,
        &quot;visibility_scope&quot;: &quot;department&quot;,
        &quot;target_departments&quot;: [
            &quot;IT&quot;,
            &quot;HR&quot;
        ],
        &quot;published_by&quot;: 1,
        &quot;publish_at&quot;: &quot;2025-08-12T15:00:00Z&quot;,
        &quot;expiration_date&quot;: &quot;2025-08-16T00:00:00Z&quot;,
        &quot;is_archived&quot;: true,
        &quot;file_path&quot;: &quot;/uploads/file2.pdf&quot;,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:05:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;title&quot;: [
            &quot;Le champ titre doit &ecirc;tre une cha&icirc;ne de caract&egrave;res.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-announces--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-announces--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-announces--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-announces--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-announces--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-announces--id-" data-method="PUT"
      data-path="api/v1/announces/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-announces--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-announces--id-"
                    onclick="tryItOut('PUTapi-v1-announces--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-announces--id-"
                    onclick="cancelTryOut('PUTapi-v1-announces--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-announces--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/announces/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/announces/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-announces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-announces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the announce. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau titre. Max 255 caractères. Exemple: Mise à jour système v2 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau contenu. Exemple: Mise à jour reportée à 15h Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>priority</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="priority"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle priorité. Valeurs possibles: low, medium, high. Exemple: medium Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle catégorie. Exemple: IT Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>visibility_scope</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="visibility_scope"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle portée. Valeurs possibles: public, internal, department. Exemple: department Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>target_departments</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="target_departments"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveaux départements cibles. Exemple: [&quot;IT&quot;, &quot;HR&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_published</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_published"
                   value="true"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_published"
                   value="false"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="published_by"                data-endpoint="PUTapi-v1-announces--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable L'ID de l'utilisateur publiant. Exemple: 1 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>publish_at</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="publish_at"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date de publication. Exemple: 2025-08-12T15:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>expiration_date</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="expiration_date"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date d'expiration. Exemple: 2025-08-16T00:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_archived</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_archived"
                   value="true"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-announces--id-" style="display: none">
            <input type="radio" name="is_archived"
                   value="false"
                   data-endpoint="PUTapi-v1-announces--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Statut archivé. Exemple: true Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>file_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="file_path"                data-endpoint="PUTapi-v1-announces--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau chemin du fichier. Exemple: /uploads/file2.pdf Example: <code>consequatur</code></p>
        </div>
        </form>

                    <h2 id="administration-annonces-DELETEapi-v1-announces--id-">Supprimer une annonce

Supprime une annonce spécifique par son slug.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-announces--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/announces/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-announces--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce supprim&eacute;e avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Annonce non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-announces--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-announces--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-announces--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-announces--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-announces--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-announces--id-" data-method="DELETE"
      data-path="api/v1/announces/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-announces--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-announces--id-"
                    onclick="tryItOut('DELETEapi-v1-announces--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-announces--id-"
                    onclick="cancelTryOut('DELETEapi-v1-announces--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-announces--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/announces/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-announces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-announces--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-announces--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the announce. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="DELETEapi-v1-announces--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="administration-annonces-GETapi-v1-announces--uuid-">Afficher une annonce

Récupère les détails d&#039;une annonce spécifique par son slug.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-announces--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-announces--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;tails de l&#039;annonce&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mise &agrave; jour syst&egrave;me&quot;,
        &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
        &quot;content&quot;: &quot;Mise &agrave; jour pr&eacute;vue &agrave; 14h&quot;,
        &quot;priority&quot;: &quot;high&quot;,
        &quot;category&quot;: &quot;IT&quot;,
        &quot;visibility_scope&quot;: &quot;internal&quot;,
        &quot;target_departments&quot;: null,
        &quot;published_by&quot;: 1,
        &quot;publish_at&quot;: &quot;2025-08-12T14:00:00Z&quot;,
        &quot;expiration_date&quot;: &quot;2025-08-15T00:00:00Z&quot;,
        &quot;is_archived&quot;: false,
        &quot;file_path&quot;: null,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Annonce non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-announces--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-announces--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-announces--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-announces--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-announces--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-announces--uuid-" data-method="GET"
      data-path="api/v1/announces/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-announces--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-announces--uuid-"
                    onclick="tryItOut('GETapi-v1-announces--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-announces--uuid-"
                    onclick="cancelTryOut('GETapi-v1-announces--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-announces--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/announces/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-announces--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-announces--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-announces--uuid-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-v1-announces--uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="administration-annonces-PUTapi-v1-announces--uuid--publish">Publier une annonce

Publie une annonce en définissant la date de publication à maintenant.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-announces--uuid--publish">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/publish" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/publish"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-announces--uuid--publish">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce publi&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
        &quot;publish_at&quot;: &quot;2025-08-12T15:20:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Annonce non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-announces--uuid--publish" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-announces--uuid--publish"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-announces--uuid--publish"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-announces--uuid--publish" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-announces--uuid--publish">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-announces--uuid--publish" data-method="PUT"
      data-path="api/v1/announces/{uuid}/publish"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-announces--uuid--publish', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-announces--uuid--publish"
                    onclick="tryItOut('PUTapi-v1-announces--uuid--publish');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-announces--uuid--publish"
                    onclick="cancelTryOut('PUTapi-v1-announces--uuid--publish');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-announces--uuid--publish"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/announces/{uuid}/publish</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-announces--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-announces--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-announces--uuid--publish"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-announces--uuid--publish"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="administration-annonces-PUTapi-v1-announces--uuid--disable">Désactiver une annonce

Désactive une annonce en mettant is_active à false.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-announces--uuid--disable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/disable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/disable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-announces--uuid--disable">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce d&eacute;sactiv&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
        &quot;is_active&quot;: false
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Annonce non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-announces--uuid--disable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-announces--uuid--disable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-announces--uuid--disable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-announces--uuid--disable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-announces--uuid--disable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-announces--uuid--disable" data-method="PUT"
      data-path="api/v1/announces/{uuid}/disable"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-announces--uuid--disable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-announces--uuid--disable"
                    onclick="tryItOut('PUTapi-v1-announces--uuid--disable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-announces--uuid--disable"
                    onclick="cancelTryOut('PUTapi-v1-announces--uuid--disable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-announces--uuid--disable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/announces/{uuid}/disable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-announces--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-announces--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-announces--uuid--disable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-announces--uuid--disable"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="administration-annonces-PUTapi-v1-announces--uuid--archive">Archiver une annonce

Archive une annonce en mettant is_archived à true.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-announces--uuid--archive">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/archive" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/archive"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-announces--uuid--archive">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Annonce archiv&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;slug&quot;: &quot;mise-a-jour-systeme&quot;,
        &quot;is_archived&quot;: true
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Annonce non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-announces--uuid--archive" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-announces--uuid--archive"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-announces--uuid--archive"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-announces--uuid--archive" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-announces--uuid--archive">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-announces--uuid--archive" data-method="PUT"
      data-path="api/v1/announces/{uuid}/archive"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-announces--uuid--archive', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-announces--uuid--archive"
                    onclick="tryItOut('PUTapi-v1-announces--uuid--archive');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-announces--uuid--archive"
                    onclick="cancelTryOut('PUTapi-v1-announces--uuid--archive');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-announces--uuid--archive"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/announces/{uuid}/archive</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-announces--uuid--archive"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-announces--uuid--archive"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-announces--uuid--archive"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="PUTapi-v1-announces--uuid--archive"
               value="consequatur"
               data-component="url">
    <br>
<p>Le slug de l'annonce. Exemple: mise-a-jour-systeme Example: <code>consequatur</code></p>
            </div>
                    </form>

                <h1 id="administration-discussions">Administration - Discussions</h1>

    

                        <h2 id="administration-discussions-gestion-des-discussions-obtenir-la-liste-des-discussions">Gestion des discussions
Obtenir la liste des discussions</h2>
                                                    <h2 id="administration-discussions-GETapi-v1-discussions">GET api/v1/discussions</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-discussions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions?per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions"
);

const params = {
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Liste des discussions&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions" data-method="GET"
      data-path="api/v1/discussions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions"
                    onclick="tryItOut('GETapi-v1-discussions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions"
                    onclick="cancelTryOut('GETapi-v1-discussions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-discussions"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-discussions"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-discussions"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                                <h2 id="administration-discussions-gestion-des-discussions-creer-une-discussion">Gestion des discussions
Créer une discussion</h2>
                                                    <h2 id="administration-discussions-POSTapi-v1-discussions">POST api/v1/discussions</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-discussions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/discussions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-discussions">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Discussion cr&eacute;&eacute;e&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: false, &quot;message&quot;: &quot;Validation &eacute;chou&eacute;e&quot;, &quot;errors&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-discussions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-discussions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-discussions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-discussions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-discussions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-discussions" data-method="POST"
      data-path="api/v1/discussions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-discussions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-discussions"
                    onclick="tryItOut('POSTapi-v1-discussions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-discussions"
                    onclick="cancelTryOut('POSTapi-v1-discussions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-discussions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/discussions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-discussions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-discussions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-discussions"
               value="consequatur"
               data-component="body">
    <br>
<p>Titre de la discussion. Exemple: Réunion d'équipe Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-discussions"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="POSTapi-v1-discussions"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="POSTapi-v1-discussions"
               data-component="body">
    <br>
<p>IDs des employés participants. Exemple: [1, 2]</p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-des-discussions-afficher-une-discussion">Gestion des discussions
Afficher une discussion</h2>
                                                    <h2 id="administration-discussions-GETapi-v1-discussions--id-">GET api/v1/discussions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-discussions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;D&eacute;tails de la discussion&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions--id-" data-method="GET"
      data-path="api/v1/discussions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions--id-"
                    onclick="tryItOut('GETapi-v1-discussions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions--id-"
                    onclick="cancelTryOut('GETapi-v1-discussions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="GETapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-gestion-des-discussions-mettre-a-jour-une-discussion">Gestion des discussions
Mettre à jour une discussion</h2>
                                                    <h2 id="administration-discussions-PUTapi-v1-discussions--id-">PUT api/v1/discussions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-discussions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Discussion mise &agrave; jour&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: false, &quot;message&quot;: &quot;Validation &eacute;chou&eacute;e&quot;, &quot;errors&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-discussions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--id-" data-method="PUT"
      data-path="api/v1/discussions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--id-"
                    onclick="tryItOut('PUTapi-v1-discussions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--id-"
                    onclick="cancelTryOut('PUTapi-v1-discussions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/discussions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v1-discussions--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau titre. Exemple: Réunion d'équipe v2 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-discussions--id-"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="PUTapi-v1-discussions--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="PUTapi-v1-discussions--id-"
               data-component="body">
    <br>
<p>nullable Nouveaux IDs des employés. Exemple: [1, 3]</p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-des-discussions-supprimer-une-discussion">Gestion des discussions
Supprimer une discussion</h2>
                                                    <h2 id="administration-discussions-DELETEapi-v1-discussions--id-">DELETE api/v1/discussions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-discussions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-discussions--id-">
            <blockquote>
            <p>Example response (204):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-discussions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-discussions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-discussions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-discussions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-discussions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-discussions--id-" data-method="DELETE"
      data-path="api/v1/discussions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-discussions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-discussions--id-"
                    onclick="tryItOut('DELETEapi-v1-discussions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-discussions--id-"
                    onclick="cancelTryOut('DELETEapi-v1-discussions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-discussions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/discussions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-discussions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="DELETEapi-v1-discussions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-gestion-des-discussions-obtenir-tous-les-messages-dune-discussion">Gestion des discussions
Obtenir tous les messages d&#039;une discussion</h2>
                                                    <h2 id="administration-discussions-GETapi-v1-discussions--discussion--messages">GET api/v1/discussions/{discussion}/messages</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-discussions--discussion--messages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions--discussion--messages">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Liste des messages&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions--discussion--messages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions--discussion--messages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions--discussion--messages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions--discussion--messages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions--discussion--messages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions--discussion--messages" data-method="GET"
      data-path="api/v1/discussions/{discussion}/messages"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions--discussion--messages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions--discussion--messages"
                    onclick="tryItOut('GETapi-v1-discussions--discussion--messages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions--discussion--messages"
                    onclick="cancelTryOut('GETapi-v1-discussions--discussion--messages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions--discussion--messages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions/{discussion}/messages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions--discussion--messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions--discussion--messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="GETapi-v1-discussions--discussion--messages"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-gestion-des-messages-obtenir-un-message-de-discussion">Gestion des messages
Obtenir un message de discussion</h2>
                                                    <h2 id="administration-discussions-GETapi-v1-discussions--discussion_id--messages--id-">GET api/v1/discussions/{discussion_id}/messages/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-discussions--discussion_id--messages--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions--discussion_id--messages--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Message r&eacute;cup&eacute;r&eacute;&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions--discussion_id--messages--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions--discussion_id--messages--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions--discussion_id--messages--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions--discussion_id--messages--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions--discussion_id--messages--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions--discussion_id--messages--id-" data-method="GET"
      data-path="api/v1/discussions/{discussion_id}/messages/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions--discussion_id--messages--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions--discussion_id--messages--id-"
                    onclick="tryItOut('GETapi-v1-discussions--discussion_id--messages--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions--discussion_id--messages--id-"
                    onclick="cancelTryOut('GETapi-v1-discussions--discussion_id--messages--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions--discussion_id--messages--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions/{discussion_id}/messages/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion_id"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the message. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="GETapi-v1-discussions--discussion_id--messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-gestion-des-messages-envoyer-un-message">Gestion des messages
Envoyer un message</h2>
                                                    <h2 id="administration-discussions-POSTapi-v1-discussions--discussion--messages">POST api/v1/discussions/{discussion}/messages</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-discussions--discussion--messages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"content\": \"consequatur\",
    \"attachments\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "content": "consequatur",
    "attachments": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-discussions--discussion--messages">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Message envoy&eacute;&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-discussions--discussion--messages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-discussions--discussion--messages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-discussions--discussion--messages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-discussions--discussion--messages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-discussions--discussion--messages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-discussions--discussion--messages" data-method="POST"
      data-path="api/v1/discussions/{discussion}/messages"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-discussions--discussion--messages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-discussions--discussion--messages"
                    onclick="tryItOut('POSTapi-v1-discussions--discussion--messages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-discussions--discussion--messages"
                    onclick="cancelTryOut('POSTapi-v1-discussions--discussion--messages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-discussions--discussion--messages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/discussions/{discussion}/messages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               value="consequatur"
               data-component="body">
    <br>
<p>Contenu du message. Exemple: Bonjour tout le monde Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>attachments</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="attachments[0]"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               data-component="body">
        <input type="text" style="display: none"
               name="attachments[1]"                data-endpoint="POSTapi-v1-discussions--discussion--messages"
               data-component="body">
    <br>
<p>nullable Chemins des pièces jointes. Exemple: [&quot;/uploads/file1.pdf&quot;]</p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-des-messages-mettre-a-jour-un-message">Gestion des messages
Mettre à jour un message</h2>
                                                    <h2 id="administration-discussions-PUTapi-v1-discussions--discussion_id--messages--id--update">PUT api/v1/discussions/{discussion_id}/messages/{id}/update</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-discussions--discussion_id--messages--id--update">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/update" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"content\": \"consequatur\",
    \"attachments\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/update"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "content": "consequatur",
    "attachments": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--discussion_id--messages--id--update">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Message mis &agrave; jour&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-discussions--discussion_id--messages--id--update" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--discussion_id--messages--id--update"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--discussion_id--messages--id--update"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--discussion_id--messages--id--update" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--discussion_id--messages--id--update">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--discussion_id--messages--id--update" data-method="PUT"
      data-path="api/v1/discussions/{discussion_id}/messages/{id}/update"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--discussion_id--messages--id--update', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--discussion_id--messages--id--update"
                    onclick="tryItOut('PUTapi-v1-discussions--discussion_id--messages--id--update');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--discussion_id--messages--id--update"
                    onclick="cancelTryOut('PUTapi-v1-discussions--discussion_id--messages--id--update');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--discussion_id--messages--id--update"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{discussion_id}/messages/{id}/update</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion_id"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the message. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau contenu. Exemple: Message modifié Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>attachments</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="attachments[0]"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               data-component="body">
        <input type="text" style="display: none"
               name="attachments[1]"                data-endpoint="PUTapi-v1-discussions--discussion_id--messages--id--update"
               data-component="body">
    <br>
<p>nullable Nouveaux chemins des pièces jointes. Exemple: [&quot;/uploads/file2.pdf&quot;]</p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-des-messages-supprimer-un-message-de-discussion">Gestion des messages
Supprimer un message de discussion</h2>
                                                    <h2 id="administration-discussions-DELETEapi-v1-discussions--discussion--messages--message--delete">DELETE api/v1/discussions/{discussion}/messages/{message}/delete</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-discussions--discussion--messages--message--delete">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/delete" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/delete"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-discussions--discussion--messages--message--delete">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Message r&eacute;cup&eacute;r&eacute;&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-discussions--discussion--messages--message--delete" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-discussions--discussion--messages--message--delete"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-discussions--discussion--messages--message--delete"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-discussions--discussion--messages--message--delete" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-discussions--discussion--messages--message--delete">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-discussions--discussion--messages--message--delete" data-method="DELETE"
      data-path="api/v1/discussions/{discussion}/messages/{message}/delete"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-discussions--discussion--messages--message--delete', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-discussions--discussion--messages--message--delete"
                    onclick="tryItOut('DELETEapi-v1-discussions--discussion--messages--message--delete');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-discussions--discussion--messages--message--delete"
                    onclick="cancelTryOut('DELETEapi-v1-discussions--discussion--messages--message--delete');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-discussions--discussion--messages--message--delete"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/discussions/{discussion}/messages/{message}/delete</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-discussions--discussion--messages--message--delete"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-discussions--discussion--messages--message--delete"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="DELETEapi-v1-discussions--discussion--messages--message--delete"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="DELETEapi-v1-discussions--discussion--messages--message--delete"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-gestion-des-participants-ajouter-des-participants-a-une-discussion">Gestion des participants
Ajouter des participants à une discussion</h2>
                                                    <h2 id="administration-discussions-POSTapi-v1-discussions--discussion--participants">POST api/v1/discussions/{discussion}/participants</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-discussions--discussion--participants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/participants" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/participants"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-discussions--discussion--participants">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Participants ajout&eacute;s&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-discussions--discussion--participants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-discussions--discussion--participants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-discussions--discussion--participants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-discussions--discussion--participants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-discussions--discussion--participants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-discussions--discussion--participants" data-method="POST"
      data-path="api/v1/discussions/{discussion}/participants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-discussions--discussion--participants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-discussions--discussion--participants"
                    onclick="tryItOut('POSTapi-v1-discussions--discussion--participants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-discussions--discussion--participants"
                    onclick="cancelTryOut('POSTapi-v1-discussions--discussion--participants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-discussions--discussion--participants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/discussions/{discussion}/participants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="POSTapi-v1-discussions--discussion--participants"
               data-component="body">
    <br>
<p>IDs des employés à ajouter. Exemple: [1, 2]</p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-des-participants-supprimer-un-participant-dune-discussion">Gestion des participants
Supprimer un participant d&#039;une discussion</h2>
                                                    <h2 id="administration-discussions-DELETEapi-v1-discussions--discussion--participants--employeeId-">DELETE api/v1/discussions/{discussion}/participants/{employeeId}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-discussions--discussion--participants--employeeId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/participants/17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/participants/17"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-discussions--discussion--participants--employeeId-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Participant supprim&eacute;&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion ou participant non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-discussions--discussion--participants--employeeId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-discussions--discussion--participants--employeeId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-discussions--discussion--participants--employeeId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-discussions--discussion--participants--employeeId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-discussions--discussion--participants--employeeId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-discussions--discussion--participants--employeeId-" data-method="DELETE"
      data-path="api/v1/discussions/{discussion}/participants/{employeeId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-discussions--discussion--participants--employeeId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-discussions--discussion--participants--employeeId-"
                    onclick="tryItOut('DELETEapi-v1-discussions--discussion--participants--employeeId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-discussions--discussion--participants--employeeId-"
                    onclick="cancelTryOut('DELETEapi-v1-discussions--discussion--participants--employeeId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-discussions--discussion--participants--employeeId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/discussions/{discussion}/participants/{employeeId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-discussions--discussion--participants--employeeId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-discussions--discussion--participants--employeeId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="DELETEapi-v1-discussions--discussion--participants--employeeId-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employeeId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employeeId"                data-endpoint="DELETEapi-v1-discussions--discussion--participants--employeeId-"
               value="17"
               data-component="url">
    <br>
<p>L'ID de l\'employé à supprimer. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-discussions-recherche-rechercher-des-messages-dans-une-discussion">Recherche
Rechercher des messages dans une discussion</h2>
                                                    <h2 id="administration-discussions-GETapi-v1-discussions--discussion--search">GET api/v1/discussions/{discussion}/search</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-discussions--discussion--search">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions/consequatur/search?query=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"query\": \"vmqeopfuudtdsufvyvddq\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/search"
);

const params = {
    "query": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "query": "vmqeopfuudtdsufvyvddq"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions--discussion--search">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;R&eacute;sultats de recherche&quot;, &quot;data&quot;: [...] }</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions--discussion--search" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions--discussion--search"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions--discussion--search"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions--discussion--search" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions--discussion--search">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions--discussion--search" data-method="GET"
      data-path="api/v1/discussions/{discussion}/search"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions--discussion--search', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions--discussion--search"
                    onclick="tryItOut('GETapi-v1-discussions--discussion--search');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions--discussion--search"
                    onclick="cancelTryOut('GETapi-v1-discussions--discussion--search');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions--discussion--search"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions/{discussion}/search</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions--discussion--search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions--discussion--search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="GETapi-v1-discussions--discussion--search"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>query</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="query"                data-endpoint="GETapi-v1-discussions--discussion--search"
               value="consequatur"
               data-component="query">
    <br>
<p>Terme de recherche dans les messages. Exemple: réunion Example: <code>consequatur</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>query</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="query"                data-endpoint="GETapi-v1-discussions--discussion--search"
               value="vmqeopfuudtdsufvyvddq"
               data-component="body">
    <br>
<p>validation.max. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
        </div>
        </form>

                                <h2 id="administration-discussions-gestion-archiver-une-discussion">Gestion
Archiver une discussion</h2>
                                                    <h2 id="administration-discussions-PUTapi-v1-discussions--discussion--archive">PUT api/v1/discussions/{discussion}/archive</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-discussions--discussion--archive">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/archive" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/archive"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--discussion--archive">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Discussion archiv&eacute;e&quot;, &quot;data&quot;: {...} }</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Discussion non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-discussions--discussion--archive" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--discussion--archive"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--discussion--archive"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--discussion--archive" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--discussion--archive">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--discussion--archive" data-method="PUT"
      data-path="api/v1/discussions/{discussion}/archive"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--discussion--archive', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--discussion--archive"
                    onclick="tryItOut('PUTapi-v1-discussions--discussion--archive');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--discussion--archive"
                    onclick="cancelTryOut('PUTapi-v1-discussions--discussion--archive');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--discussion--archive"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{discussion}/archive</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--discussion--archive"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--discussion--archive"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--discussion--archive"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de la discussion. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                <h1 id="administration-departements">Administration - Départements</h1>

    

                        <h2 id="administration-departements-gestion-des-departements-afficher-un-departement-recupere-les-details-dun-departement-specifique-par-son-uuid">Gestion des départements

Afficher un département

Récupère les détails d&#039;un département spécifique par son UUID.</h2>
                                                    <h2 id="administration-departements-GETapi-v1-admin-departments--department_uuid-">GET api/v1/admin/departments/{department_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-departments--department_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-departments--department_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;partement trouv&eacute;.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;name&quot;: &quot;IT Department&quot;,
        &quot;description&quot;: &quot;D&eacute;partement informatique&quot;,
        &quot;department_manager&quot;: &quot;Alice Smith&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;D&eacute;partement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-departments--department_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-departments--department_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-departments--department_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-departments--department_uuid-" data-method="GET"
      data-path="api/v1/admin/departments/{department_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-departments--department_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-departments--department_uuid-"
                    onclick="tryItOut('GETapi-v1-admin-departments--department_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-departments--department_uuid-"
                    onclick="cancelTryOut('GETapi-v1-admin-departments--department_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-departments--department_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/departments/{department_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="GETapi-v1-admin-departments--department_uuid-"
               value="f49ee6e0-8914-43b4-aae7-b1532d18557d"
               data-component="url">
    <br>
<p>Example: <code>f49ee6e0-8914-43b4-aae7-b1532d18557d</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department"                data-endpoint="GETapi-v1-admin-departments--department_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-departements-gestion-des-departements-mettre-a-jour-un-departement-met-a-jour-les-informations-dun-departement-existant">Gestion des départements

Mettre à jour un département

Met à jour les informations d&#039;un département existant.</h2>
                                                    <h2 id="administration-departements-PUTapi-v1-admin-departments--department_uuid-">PUT api/v1/admin/departments/{department_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-admin-departments--department_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"code\": \"dtdsufvyvddqamniihfqc\",
    \"department_manager\": \"consequatur\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "code": "dtdsufvyvddqamniihfqc",
    "department_manager": "consequatur"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-departments--department_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;partement mis &agrave; jour avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;name&quot;: &quot;IT Department Updated&quot;,
        &quot;description&quot;: &quot;D&eacute;partement informatique mis &agrave; jour&quot;,
        &quot;department_manager&quot;: &quot;Bob Johnson&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-departments--department_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-departments--department_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-departments--department_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-departments--department_uuid-" data-method="PUT"
      data-path="api/v1/admin/departments/{department_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-departments--department_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-departments--department_uuid-"
                    onclick="tryItOut('PUTapi-v1-admin-departments--department_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-departments--department_uuid-"
                    onclick="cancelTryOut('PUTapi-v1-admin-departments--department_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-departments--department_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/departments/{department_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="f49ee6e0-8914-43b4-aae7-b1532d18557d"
               data-component="url">
    <br>
<p>Example: <code>f49ee6e0-8914-43b4-aae7-b1532d18557d</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nouveau nom du département. Exemple: IT Department Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable La nouvelle description. Exemple: Département informatique mis à jour Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="code"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="dtdsufvyvddqamniihfqc"
               data-component="body">
    <br>
<p>validation.max. Example: <code>dtdsufvyvddqamniihfqc</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_manager</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="department_manager"                data-endpoint="PUTapi-v1-admin-departments--department_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau gestionnaire. Exemple: Bob Johnson Example: <code>consequatur</code></p>
        </div>
        </form>

                                <h2 id="administration-departements-gestion-des-departements-supprimer-un-departement-supprime-un-departement-specifique-par-son-uuid">Gestion des départements

Supprimer un département

Supprime un département spécifique par son UUID.</h2>
                                                    <h2 id="administration-departements-DELETEapi-v1-admin-departments--department_uuid-">DELETE api/v1/admin/departments/{department_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-departments--department_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/departments/f49ee6e0-8914-43b4-aae7-b1532d18557d"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-departments--department_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;partement supprim&eacute; avec succ&egrave;s.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;D&eacute;partement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-departments--department_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-departments--department_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-departments--department_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-departments--department_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-departments--department_uuid-" data-method="DELETE"
      data-path="api/v1/admin/departments/{department_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-departments--department_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-departments--department_uuid-"
                    onclick="tryItOut('DELETEapi-v1-admin-departments--department_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-departments--department_uuid-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-departments--department_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-departments--department_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/departments/{department_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-departments--department_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="DELETEapi-v1-admin-departments--department_uuid-"
               value="f49ee6e0-8914-43b4-aae7-b1532d18557d"
               data-component="url">
    <br>
<p>Example: <code>f49ee6e0-8914-43b4-aae7-b1532d18557d</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>department</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department"                data-endpoint="DELETEapi-v1-admin-departments--department_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-departements-gestion-des-departements-creer-un-departement-cree-un-nouveau-departement-avec-les-donnees-fournies">Gestion des départements

Créer un département

Crée un nouveau département avec les données fournies.</h2>
                                                    <h2 id="administration-departements-POSTapi-v1-admin-departments">POST api/v1/admin/departments</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-admin-departments">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/departments" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"code\": \"dtdsufvyvddqamniihfqc\",
    \"department_manager\": \"consequatur\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/departments"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "code": "dtdsufvyvddqamniihfqc",
    "department_manager": "consequatur"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-departments">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;partement cr&eacute;&eacute; avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;name&quot;: &quot;IT Department&quot;,
        &quot;description&quot;: &quot;D&eacute;partement informatique&quot;,
        &quot;department_manager&quot;: &quot;Alice Smith&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-departments" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-departments"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-departments"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-departments" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-departments">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-departments" data-method="POST"
      data-path="api/v1/admin/departments"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-departments', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-departments"
                    onclick="tryItOut('POSTapi-v1-admin-departments');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-departments"
                    onclick="cancelTryOut('POSTapi-v1-admin-departments');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-departments"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/departments</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-departments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-departments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-admin-departments"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nom du département. Exemple: IT Department Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-admin-departments"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable La description du département. Exemple: Département informatique Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="code"                data-endpoint="POSTapi-v1-admin-departments"
               value="dtdsufvyvddqamniihfqc"
               data-component="body">
    <br>
<p>validation.max. Example: <code>dtdsufvyvddqamniihfqc</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_manager</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="department_manager"                data-endpoint="POSTapi-v1-admin-departments"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nom du gestionnaire. Exemple: Alice Smith Example: <code>consequatur</code></p>
        </div>
        </form>

                                <h2 id="administration-departements-gestion-des-departements-afficher-la-liste-des-departements-recupere-la-liste-paginee-des-departements">Gestion des départements

Afficher la liste des départements

Récupère la liste paginée des départements.</h2>
                                                    <h2 id="administration-departements-GETapi-v1-admin-departments">GET api/v1/admin/departments</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-departments">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/departments?search=consequatur&amp;per_page=17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/departments"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-departments">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Liste des d&eacute;partements.&quot;,
  &quot;data&quot;: {
    &quot;data&quot;: [
      {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;name&quot;: &quot;IT Department&quot;,
        &quot;description&quot;: &quot;D&eacute;partement informatique&quot;,
        &quot;department_manager&quot;: &quot;Alice Smith&quot;
      }
    ],
    &quot;links&quot;: {...},
    &quot;meta&quot;: {...}
  }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-departments" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-departments"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-departments"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-departments" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-departments">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-departments" data-method="GET"
      data-path="api/v1/admin/departments"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-departments', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-departments"
                    onclick="tryItOut('GETapi-v1-admin-departments');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-departments"
                    onclick="cancelTryOut('GETapi-v1-admin-departments');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-departments"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/departments</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-departments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-departments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-admin-departments"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par nom. Exemple: IT Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-admin-departments"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Exemple: 10 Example: <code>17</code></p>
            </div>
                </form>

                <h1 id="administration-employes">Administration - Employés</h1>

    

                        <h2 id="administration-employes-gestion-des-employes-afficher-la-liste-des-employes-recupere-la-liste-paginee-des-employes-avec-une-recherche-optionnelle">Gestion des employés

Afficher la liste des employés

Récupère la liste paginée des employés avec une recherche optionnelle.</h2>
                                                    <h2 id="administration-employes-GETapi-v1-admin-employees">GET api/v1/admin/employees</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-employees">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/employees?search=consequatur&amp;per_page=17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-employees">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Liste des employ&eacute;s.&quot;,
  &quot;data&quot;: {
    &quot;data&quot;: [
      {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
        &quot;last_name&quot;: &quot;Doe&quot;,
        &quot;first_name&quot;: &quot;John&quot;,
        &quot;phone&quot;: &quot;+1234567890&quot;,
        &quot;matricule&quot;: &quot;EMP001&quot;
      }
    ],
    &quot;links&quot;: {...},
    &quot;meta&quot;: {...}
  }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-employees" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-employees"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-employees"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-employees" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-employees">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-employees" data-method="GET"
      data-path="api/v1/admin/employees"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-employees', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-employees"
                    onclick="tryItOut('GETapi-v1-admin-employees');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-employees"
                    onclick="cancelTryOut('GETapi-v1-admin-employees');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-employees"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/employees</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-admin-employees"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par nom, prénom ou matricule. Exemple: John Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-admin-employees"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Exemple: 10 Example: <code>17</code></p>
            </div>
                </form>

                                <h2 id="administration-employes-gestion-des-employes-creer-un-employe-cree-un-nouvel-employe-avec-les-donnees-fournies-si-system-access-est-true-un-utilisateur-associe-est-cree">Gestion des employés

Créer un employé

Crée un nouvel employé avec les données fournies. Si system_access est true, un utilisateur associé est créé.</h2>
                                                    <h2 id="administration-employes-POSTapi-v1-admin-employees">POST api/v1/admin/employees</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-admin-employees">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/employees" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"department_uuid\": \"66529e01-d113-3473-8d6f-9e11e09332ea\",
    \"matricule\": \"consequatur\",
    \"cnss_number\": \"consequatur\",
    \"last_name\": \"consequatur\",
    \"first_name\": \"consequatur\",
    \"email\": \"qkunze@example.com\",
    \"phone\": \"consequatur\",
    \"ifu\": \"consequatur\",
    \"marital_status\": \"consequatur\",
    \"sex\": \"consequatur\",
    \"address\": \"consequatur\",
    \"seniority\": \"consequatur\",
    \"picture_path\": \"consequatur\",
    \"nationality\": \"consequatur\",
    \"contact_person\": \"consequatur\",
    \"active\": false,
    \"system_access\": false,
    \"birthday\": \"consequatur\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "department_uuid": "66529e01-d113-3473-8d6f-9e11e09332ea",
    "matricule": "consequatur",
    "cnss_number": "consequatur",
    "last_name": "consequatur",
    "first_name": "consequatur",
    "email": "qkunze@example.com",
    "phone": "consequatur",
    "ifu": "consequatur",
    "marital_status": "consequatur",
    "sex": "consequatur",
    "address": "consequatur",
    "seniority": "consequatur",
    "picture_path": "consequatur",
    "nationality": "consequatur",
    "contact_person": "consequatur",
    "active": false,
    "system_access": false,
    "birthday": "consequatur"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-employees">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; cr&eacute;&eacute; avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
        &quot;last_name&quot;: &quot;Doe&quot;,
        &quot;first_name&quot;: &quot;John&quot;,
        &quot;phone&quot;: &quot;+1234567890&quot;,
        &quot;matricule&quot;: &quot;EMP001&quot;,
        &quot;user&quot;: {
            &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440002&quot;,
            &quot;last_name&quot;: &quot;Doe&quot;,
            &quot;first_name&quot;: &quot;John&quot;,
            &quot;email&quot;: &quot;john.doe@inov360.com&quot;,
            &quot;temp_pwd&quot;: &quot;X7k9pLm2&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-employees" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-employees"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-employees"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-employees" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-employees">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-employees" data-method="POST"
      data-path="api/v1/admin/employees"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-employees', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-employees"
                    onclick="tryItOut('POSTapi-v1-admin-employees');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-employees"
                    onclick="cancelTryOut('POSTapi-v1-admin-employees');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-employees"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/employees</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="POSTapi-v1-admin-employees"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="body">
    <br>
<p>L'UUID du département. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>matricule</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="matricule"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le matricule unique. Exemple: EMP001 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cnss_number</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cnss_number"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le numéro CNSS. Exemple: CNSS123456 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>last_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="last_name"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nom de l'employé. Exemple: Doe Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>first_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="first_name"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le prénom de l'employé. Exemple: John Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-admin-employees"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>L'email de l'employé. Exemple: john.doe@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le numéro de téléphone. Exemple: +1234567890 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ifu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ifu"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>Le numéro IFU. Exemple: IFU789012 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>marital_status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="marital_status"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Statut marital (single, married, divorced, widowed). Exemple: single Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sex</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sex"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Sexe (M, F). Exemple: M Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>address</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="address"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Adresse. Exemple: 123 Rue Example Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>seniority</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="seniority"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Date d'ancienneté. Exemple: 2020-01-01 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>picture_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="picture_path"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Chemin de la photo. Exemple: /storage/photos/john.jpg Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nationality</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="nationality"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nationalité. Exemple: French Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>roles</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="roles[0]"                data-endpoint="POSTapi-v1-admin-employees"
               data-component="body">
        <input type="text" style="display: none"
               name="roles[1]"                data-endpoint="POSTapi-v1-admin-employees"
               data-component="body">
    <br>
<p>The <code>name</code> of an existing record in the roles table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>contact_person</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="contact_person"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Personne à contacter. Exemple: Jane Doe Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-admin-employees" style="display: none">
            <input type="radio" name="active"
                   value="true"
                   data-endpoint="POSTapi-v1-admin-employees"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-admin-employees" style="display: none">
            <input type="radio" name="active"
                   value="false"
                   data-endpoint="POSTapi-v1-admin-employees"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Statut actif. Exemple: true Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>system_access</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-admin-employees" style="display: none">
            <input type="radio" name="system_access"
                   value="true"
                   data-endpoint="POSTapi-v1-admin-employees"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-admin-employees" style="display: none">
            <input type="radio" name="system_access"
                   value="false"
                   data-endpoint="POSTapi-v1-admin-employees"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Accès système (0 pour non, 1 pour oui). Exemple: true Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>birthday</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="birthday"                data-endpoint="POSTapi-v1-admin-employees"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable La date de naissance. Exemple: 1990-01-01 Example: <code>consequatur</code></p>
        </div>
        </form>

                                <h2 id="administration-employes-gestion-des-employes-afficher-un-employe-recupere-les-details-dun-employe-specifique-par-son-uuid">Gestion des employés

Afficher un employé

Récupère les détails d&#039;un employé spécifique par son UUID.</h2>
                                                    <h2 id="administration-employes-GETapi-v1-admin-employees--employee_uuid-">GET api/v1/admin/employees/{employee_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-employees--employee_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-employees--employee_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; trouv&eacute;.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
        &quot;last_name&quot;: &quot;Doe&quot;,
        &quot;first_name&quot;: &quot;John&quot;,
        &quot;phone&quot;: &quot;+1234567890&quot;,
        &quot;matricule&quot;: &quot;EMP001&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Employ&eacute; non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-employees--employee_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-employees--employee_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-employees--employee_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-employees--employee_uuid-" data-method="GET"
      data-path="api/v1/admin/employees/{employee_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-employees--employee_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-employees--employee_uuid-"
                    onclick="tryItOut('GETapi-v1-admin-employees--employee_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-employees--employee_uuid-"
                    onclick="cancelTryOut('GETapi-v1-admin-employees--employee_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-employees--employee_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/employees/{employee_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuid"                data-endpoint="GETapi-v1-admin-employees--employee_uuid-"
               value="2d8833aa-9fab-4af9-8176-f6afde88f647"
               data-component="url">
    <br>
<p>Example: <code>2d8833aa-9fab-4af9-8176-f6afde88f647</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee"                data-endpoint="GETapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-employes-gestion-des-employes-afficher-les-donnees-pour-ledition-dun-employe-recupere-les-donnees-dun-employe-pour-ledition">Gestion des employés

Afficher les données pour l&#039;édition d&#039;un employé

Récupère les données d&#039;un employé pour l&#039;édition.</h2>
                                                    <h2 id="administration-employes-GETapi-v1-admin-employees--employee_uuid--edit">GET api/v1/admin/employees/{employee_uuid}/edit</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-employees--employee_uuid--edit">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647/edit" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647/edit"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-employees--employee_uuid--edit">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Donn&eacute;es de l&#039;employ&eacute; pour &eacute;dition.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
        &quot;last_name&quot;: &quot;Doe&quot;,
        &quot;first_name&quot;: &quot;John&quot;,
        &quot;phone&quot;: &quot;+1234567890&quot;,
        &quot;matricule&quot;: &quot;EMP001&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Employ&eacute; non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-employees--employee_uuid--edit" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-employees--employee_uuid--edit"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-employees--employee_uuid--edit"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-employees--employee_uuid--edit" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-employees--employee_uuid--edit">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-employees--employee_uuid--edit" data-method="GET"
      data-path="api/v1/admin/employees/{employee_uuid}/edit"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-employees--employee_uuid--edit', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-employees--employee_uuid--edit"
                    onclick="tryItOut('GETapi-v1-admin-employees--employee_uuid--edit');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-employees--employee_uuid--edit"
                    onclick="cancelTryOut('GETapi-v1-admin-employees--employee_uuid--edit');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-employees--employee_uuid--edit"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/employees/{employee_uuid}/edit</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-employees--employee_uuid--edit"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-employees--employee_uuid--edit"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuid"                data-endpoint="GETapi-v1-admin-employees--employee_uuid--edit"
               value="2d8833aa-9fab-4af9-8176-f6afde88f647"
               data-component="url">
    <br>
<p>Example: <code>2d8833aa-9fab-4af9-8176-f6afde88f647</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee"                data-endpoint="GETapi-v1-admin-employees--employee_uuid--edit"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-employes-gestion-des-employes-mettre-a-jour-un-employe-met-a-jour-les-informations-dun-employe-existant-si-system-access-passe-de-0-a-1-un-utilisateur-est-cree-de-1-a-0-lutilisateur-est-supprime">Gestion des employés

Mettre à jour un employé

Met à jour les informations d&#039;un employé existant. Si system_access passe de 0 à 1, un utilisateur est créé ; de 1 à 0, l&#039;utilisateur est supprimé.</h2>
                                                    <h2 id="administration-employes-PUTapi-v1-admin-employees--employee_uuid-">PUT api/v1/admin/employees/{employee_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-admin-employees--employee_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"last_name\": \"consequatur\",
    \"first_name\": \"consequatur\",
    \"phone\": \"consequatur\",
    \"birthday\": \"consequatur\",
    \"email\": \"qkunze@example.com\",
    \"department_uuid\": \"consequatur\",
    \"matricule\": \"consequatur\",
    \"cnss_number\": \"consequatur\",
    \"ifu\": \"consequatur\",
    \"marital_status\": \"consequatur\",
    \"sex\": \"consequatur\",
    \"address\": \"consequatur\",
    \"seniority\": \"consequatur\",
    \"picture_path\": \"consequatur\",
    \"nationality\": \"consequatur\",
    \"contact_person\": \"consequatur\",
    \"active\": false,
    \"system_access\": false,
    \"department_id\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "last_name": "consequatur",
    "first_name": "consequatur",
    "phone": "consequatur",
    "birthday": "consequatur",
    "email": "qkunze@example.com",
    "department_uuid": "consequatur",
    "matricule": "consequatur",
    "cnss_number": "consequatur",
    "ifu": "consequatur",
    "marital_status": "consequatur",
    "sex": "consequatur",
    "address": "consequatur",
    "seniority": "consequatur",
    "picture_path": "consequatur",
    "nationality": "consequatur",
    "contact_person": "consequatur",
    "active": false,
    "system_access": false,
    "department_id": 17
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-employees--employee_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; mis &agrave; jour avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
        &quot;last_name&quot;: &quot;DoeUpdated&quot;,
        &quot;first_name&quot;: &quot;JohnUpdated&quot;,
        &quot;phone&quot;: &quot;+0987654321&quot;,
        &quot;matricule&quot;: &quot;EMP001Updated&quot;,
        &quot;user&quot;: {
            &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440002&quot;,
            &quot;last_name&quot;: &quot;DoeUpdated&quot;,
            &quot;first_name&quot;: &quot;JohnUpdated&quot;,
            &quot;email&quot;: &quot;john.doe.updated@inov360.com&quot;,
            &quot;temp_pwd&quot;: &quot;X7k9pLm2&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-employees--employee_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-employees--employee_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-employees--employee_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-employees--employee_uuid-" data-method="PUT"
      data-path="api/v1/admin/employees/{employee_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-employees--employee_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-employees--employee_uuid-"
                    onclick="tryItOut('PUTapi-v1-admin-employees--employee_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-employees--employee_uuid-"
                    onclick="cancelTryOut('PUTapi-v1-admin-employees--employee_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-employees--employee_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/employees/{employee_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuid"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="2d8833aa-9fab-4af9-8176-f6afde88f647"
               data-component="url">
    <br>
<p>Example: <code>2d8833aa-9fab-4af9-8176-f6afde88f647</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>last_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="last_name"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau nom. Exemple: DoeUpdated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>first_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="first_name"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau prénom. Exemple: JohnUpdated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau numéro de téléphone. Exemple: +0987654321 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>birthday</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="birthday"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable La nouvelle date de naissance. Exemple: 1990-01-01 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>nullable Le nouvel email. Exemple: john.doe.updated@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the departments table. Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>matricule</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="matricule"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau matricule. Exemple: EMP001Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cnss_number</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="cnss_number"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau numéro CNSS. Exemple: CNSS123456Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ifu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="ifu"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau numéro IFU. Exemple: IFU789012Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>marital_status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="marital_status"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Statut marital (single, married, divorced, widowed). Exemple: married Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sex</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sex"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Sexe (M, F). Exemple: M Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>address</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="address"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle adresse. Exemple: 124 Rue Example Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>seniority</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="seniority"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date d'ancienneté. Exemple: 2021-01-01 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>picture_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="picture_path"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau chemin de la photo. Exemple: /storage/photos/john_updated.jpg Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nationality</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="nationality"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle nationalité. Exemple: French Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>contact_person</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="contact_person"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle personne à contacter. Exemple: Jane Doe Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-admin-employees--employee_uuid-" style="display: none">
            <input type="radio" name="active"
                   value="true"
                   data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-admin-employees--employee_uuid-" style="display: none">
            <input type="radio" name="active"
                   value="false"
                   data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Nouveau statut actif. Exemple: true Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>system_access</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-admin-employees--employee_uuid-" style="display: none">
            <input type="radio" name="system_access"
                   value="true"
                   data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-admin-employees--employee_uuid-" style="display: none">
            <input type="radio" name="system_access"
                   value="false"
                   data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>nullable Nouvel accès système (0 pour non, 1 pour oui). Exemple: false Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="department_id"                data-endpoint="PUTapi-v1-admin-employees--employee_uuid-"
               value="17"
               data-component="body">
    <br>
<p>nullable L'ID du nouveau département. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-employes-gestion-des-employes-supprimer-un-employe-supprime-un-employe-specifique-par-son-uuid">Gestion des employés

Supprimer un employé

Supprime un employé spécifique par son UUID.</h2>
                                                    <h2 id="administration-employes-DELETEapi-v1-admin-employees--employee_uuid-">DELETE api/v1/admin/employees/{employee_uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-employees--employee_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/employees/2d8833aa-9fab-4af9-8176-f6afde88f647"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-employees--employee_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; supprim&eacute; avec succ&egrave;s.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Employ&eacute; non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-employees--employee_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-employees--employee_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-employees--employee_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-employees--employee_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-employees--employee_uuid-" data-method="DELETE"
      data-path="api/v1/admin/employees/{employee_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-employees--employee_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-employees--employee_uuid-"
                    onclick="tryItOut('DELETEapi-v1-admin-employees--employee_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-employees--employee_uuid-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-employees--employee_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-employees--employee_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/employees/{employee_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-employees--employee_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuid"                data-endpoint="DELETEapi-v1-admin-employees--employee_uuid-"
               value="2d8833aa-9fab-4af9-8176-f6afde88f647"
               data-component="url">
    <br>
<p>Example: <code>2d8833aa-9fab-4af9-8176-f6afde88f647</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee"                data-endpoint="DELETEapi-v1-admin-employees--employee_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>consequatur</code></p>
            </div>
                    </form>

                <h1 id="administration-groupes">Administration - Groupes</h1>

    

                                <h2 id="administration-groupes-GETapi-v1-admin-groups">Obtenir tous les groupes

Récupère la liste paginée des groupes avec une recherche optionnelle par nom et une personnalisation de la pagination.
L&#039;endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-groups">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/groups?search=consequatur&amp;per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-groups">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des groupes&quot;,
    &quot;data&quot;: {
        &quot;data&quot;: [
            {
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;IT Team&quot;,
                &quot;description&quot;: &quot;&Eacute;quipe informatique&quot;,
                &quot;created_by&quot;: 1,
                &quot;created_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
                &quot;updated_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
                &quot;employees&quot;: []
            }
        ],
        &quot;links&quot;: {
            &quot;first&quot;: &quot;http://your-app.test/api/groups?page=1&quot;,
            &quot;last&quot;: &quot;http://your-app.test/api/groups?page=2&quot;,
            &quot;prev&quot;: null,
            &quot;next&quot;: &quot;http://your-app.test/api/groups?page=2&quot;
        },
        &quot;meta&quot;: {
            &quot;current_page&quot;: 1,
            &quot;from&quot;: 1,
            &quot;last_page&quot;: 2,
            &quot;path&quot;: &quot;http://your-app.test/api/groups&quot;,
            &quot;per_page&quot;: 10,
            &quot;to&quot;: 10,
            &quot;total&quot;: 15
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-groups" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-groups"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-groups"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-groups" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-groups">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-groups" data-method="GET"
      data-path="api/v1/admin/groups"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-groups', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-groups"
                    onclick="tryItOut('GETapi-v1-admin-groups');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-groups"
                    onclick="cancelTryOut('GETapi-v1-admin-groups');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-groups"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/groups</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-admin-groups"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par nom ou description. Exemple: IT Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-admin-groups"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-admin-groups"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: name, created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-admin-groups"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                    <h2 id="administration-groupes-POSTapi-v1-admin-groups">Créer un groupe

Crée un nouveau groupe avec les données fournies, en validant les entrées via un FormRequest.
L&#039;UUID est généré automatiquement par le modèle.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-admin-groups">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/groups" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"created_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "created_by": 17
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-groups">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Groupe cr&eacute;&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;IT Team&quot;,
        &quot;description&quot;: &quot;&Eacute;quipe informatique&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-11T06:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;name&quot;: [
            &quot;Le champ nom est requis.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-groups" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-groups"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-groups"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-groups" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-groups">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-groups" data-method="POST"
      data-path="api/v1/admin/groups"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-groups', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-groups"
                    onclick="tryItOut('POSTapi-v1-admin-groups');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-groups"
                    onclick="cancelTryOut('POSTapi-v1-admin-groups');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-groups"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/groups</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-groups"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-admin-groups"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nom du groupe. Max 100 caractères. Exemple: IT Team Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-admin-groups"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable La description du groupe. Exemple: Équipe informatique Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-admin-groups"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-admin-groups"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="created_by"                data-endpoint="POSTapi-v1-admin-groups"
               value="17"
               data-component="body">
    <br>
<p>L'ID de l'utilisateur créateur. Doit exister dans la table users. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-groupes-gestion-des-groupes-afficher-un-groupe-recupere-les-details-dun-groupe-specifique-par-son-id">Gestion des groupes

Afficher un groupe

Récupère les détails d&#039;un groupe spécifique par son ID.</h2>
                                                    <h2 id="administration-groupes-GETapi-v1-admin-groups--uuid-">GET api/v1/admin/groups/{uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-groups--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-groups--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;tails du groupe&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;IT Team&quot;,
        &quot;description&quot;: &quot;&Eacute;quipe informatique&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
        &quot;employees&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
                &quot;last_name&quot;: &quot;Doe&quot;,
                &quot;first_name&quot;: &quot;John&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Groupe non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-groups--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-groups--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-groups--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-groups--uuid-" data-method="GET"
      data-path="api/v1/admin/groups/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-groups--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-groups--uuid-"
                    onclick="tryItOut('GETapi-v1-admin-groups--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-groups--uuid-"
                    onclick="cancelTryOut('GETapi-v1-admin-groups--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-groups--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/groups/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-admin-groups--uuid-"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="GETapi-v1-admin-groups--uuid-"
               value="17"
               data-component="url">
    <br>
<p>L'ID du groupe. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-groupes-gestion-des-groupes-mettre-a-jour-un-groupe-met-a-jour-les-informations-dun-groupe-existant-par-son-uuid">Gestion des groupes

Mettre à jour un groupe

Met à jour les informations d&#039;un groupe existant par son UUID.</h2>
                                                    <h2 id="administration-groupes-PUTapi-v1-admin-groups--uuid-">PUT api/v1/admin/groups/{uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-admin-groups--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"created_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "created_by": 17
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-groups--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Groupe mis &agrave; jour avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;IT Team Updated&quot;,
        &quot;description&quot;: &quot;&Eacute;quipe informatique mise &agrave; jour&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-11T06:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-11T06:00:01Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;name&quot;: [
            &quot;Le champ nom doit &ecirc;tre une cha&icirc;ne de caract&egrave;res.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-groups--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-groups--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-groups--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-groups--uuid-" data-method="PUT"
      data-path="api/v1/admin/groups/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-groups--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-groups--uuid-"
                    onclick="tryItOut('PUTapi-v1-admin-groups--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-groups--uuid-"
                    onclick="cancelTryOut('PUTapi-v1-admin-groups--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-groups--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/groups/{uuid}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/admin/groups/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau nom du groupe. Max 100 caractères. Exemple: IT Team Updated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable La nouvelle description. Exemple: Équipe informatique mise à jour Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="created_by"                data-endpoint="PUTapi-v1-admin-groups--uuid-"
               value="17"
               data-component="body">
    <br>
<p>nullable L'ID de l'utilisateur créateur. Doit exister dans la table users. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-groupes-gestion-des-groupes-supprimer-un-groupe-supprime-un-groupe-specifique-par-son-uuid-en-supprimant-egalement-les-associations-avec-les-employes">Gestion des groupes

Supprimer un groupe

Supprime un groupe spécifique par son UUID, en supprimant également les associations avec les employés.</h2>
                                                    <h2 id="administration-groupes-DELETEapi-v1-admin-groups--uuid-">DELETE api/v1/admin/groups/{uuid}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-groups--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-groups--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Groupe supprim&eacute; avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Groupe non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-groups--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-groups--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-groups--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-groups--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-groups--uuid-" data-method="DELETE"
      data-path="api/v1/admin/groups/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-groups--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-groups--uuid-"
                    onclick="tryItOut('DELETEapi-v1-admin-groups--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-groups--uuid-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-groups--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-groups--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/groups/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-groups--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="DELETEapi-v1-admin-groups--uuid-"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group"                data-endpoint="DELETEapi-v1-admin-groups--uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-groupes-gestion-des-employes-dans-les-groupes-ajouter-un-employe-a-un-groupe-ajoute-un-employe-specifique-a-un-groupe">Gestion des employés dans les groupes

Ajouter un employé à un groupe

Ajoute un employé spécifique à un groupe.</h2>
                                                    <h2 id="administration-groupes-POSTapi-v1-admin-groups--group_uuid--employees">POST api/v1/admin/groups/{group_uuid}/employees</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-admin-groups--group_uuid--employees">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_id\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_id": 17
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-groups--group_uuid--employees">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; ajout&eacute; au groupe avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;IT Team&quot;,
        &quot;employees&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
                &quot;last_name&quot;: &quot;Doe&quot;,
                &quot;first_name&quot;: &quot;John&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Groupe ou employ&eacute; non trouv&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;L&#039;employ&eacute; est d&eacute;j&agrave; dans ce groupe.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-groups--group_uuid--employees" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-groups--group_uuid--employees"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-groups--group_uuid--employees"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-groups--group_uuid--employees" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-groups--group_uuid--employees">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-groups--group_uuid--employees" data-method="POST"
      data-path="api/v1/admin/groups/{group_uuid}/employees"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-groups--group_uuid--employees', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-groups--group_uuid--employees"
                    onclick="tryItOut('POSTapi-v1-admin-groups--group_uuid--employees');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-groups--group_uuid--employees"
                    onclick="cancelTryOut('POSTapi-v1-admin-groups--group_uuid--employees');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-groups--group_uuid--employees"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/groups/{group_uuid}/employees</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group_uuid"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="group"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               value="17"
               data-component="url">
    <br>
<p>L'ID du groupe. Exemple: 1 Example: <code>17</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_id"                data-endpoint="POSTapi-v1-admin-groups--group_uuid--employees"
               value="17"
               data-component="body">
    <br>
<p>L'ID de l'employé. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-un-employe-dun-groupe-supprime-un-employe-specifique-dun-groupe-en-utilisant-les-uuid-respectifs">Gestion des employés dans les groupes

Supprimer un employé d&#039;un groupe

Supprime un employé spécifique d&#039;un groupe en utilisant les UUID respectifs.</h2>
                                                    <h2 id="administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">DELETE api/v1/admin/groups/{group_uuid}/employees/{employee}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute; supprim&eacute; du groupe avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Groupe ou employ&eacute; non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-groups--group_uuid--employees--employee-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-groups--group_uuid--employees--employee-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-groups--group_uuid--employees--employee-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-groups--group_uuid--employees--employee-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-groups--group_uuid--employees--employee-" data-method="DELETE"
      data-path="api/v1/admin/groups/{group_uuid}/employees/{employee}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-groups--group_uuid--employees--employee-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
                    onclick="tryItOut('DELETEapi-v1-admin-groups--group_uuid--employees--employee-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-groups--group_uuid--employees--employee-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/groups/{group_uuid}/employees/{employee}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group_uuid"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>employee</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'employé. Exemple: 550e8400-e29b-41d4-a716-446655440001 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees--employee-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-groupes-gestion-des-employes-dans-les-groupes-supprimer-plusieurs-employes-dun-groupe-supprime-plusieurs-employes-dun-groupe-en-utilisant-leurs-uuids">Gestion des employés dans les groupes

Supprimer plusieurs employés d&#039;un groupe

Supprime plusieurs employés d&#039;un groupe en utilisant leurs UUIDs.</h2>
                                                    <h2 id="administration-groupes-DELETEapi-v1-admin-groups--group_uuid--employees">DELETE api/v1/admin/groups/{group_uuid}/employees</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-groups--group_uuid--employees">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_uuids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/groups/47d7bdcb-393a-4362-aab0-2d8f40598475/employees"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_uuids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "DELETE",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-groups--group_uuid--employees">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Employ&eacute;s supprim&eacute;s du groupe avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Groupe ou employ&eacute;(s) non trouv&eacute;(s).&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
&quot;success&quot;: false,
&quot;message&quot;: &quot;Validation error&quot;,
&quot;errors&quot;: {...}
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-groups--group_uuid--employees" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-groups--group_uuid--employees"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-groups--group_uuid--employees"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-groups--group_uuid--employees" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-groups--group_uuid--employees">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-groups--group_uuid--employees" data-method="DELETE"
      data-path="api/v1/admin/groups/{group_uuid}/employees"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-groups--group_uuid--employees', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-groups--group_uuid--employees"
                    onclick="tryItOut('DELETEapi-v1-admin-groups--group_uuid--employees');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-groups--group_uuid--employees"
                    onclick="cancelTryOut('DELETEapi-v1-admin-groups--group_uuid--employees');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-groups--group_uuid--employees"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/groups/{group_uuid}/employees</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group_uuid"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               value="47d7bdcb-393a-4362-aab0-2d8f40598475"
               data-component="url">
    <br>
<p>Example: <code>47d7bdcb-393a-4362-aab0-2d8f40598475</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>group</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="group"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du groupe. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="DELETEapi-v1-admin-groups--group_uuid--employees"
               data-component="body">
    <br>
<p>Les UUIDs des employés à supprimer. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440001&quot;, &quot;2d8833aa-9fab-4...&quot;]</p>
        </div>
        </form>

                <h1 id="administration-messages">Administration - Messages</h1>

    

                        <h2 id="administration-messages-gestion-des-messages-afficher-un-message">Gestion des messages
Afficher un message</h2>
                                                    <h2 id="administration-messages-GETapi-v1-messages--id-">GET api/v1/messages/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-messages--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/messages/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/messages/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-messages--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;D&eacute;tails du message&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-messages--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-messages--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-messages--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-messages--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-messages--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-messages--id-" data-method="GET"
      data-path="api/v1/messages/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-messages--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-messages--id-"
                    onclick="tryItOut('GETapi-v1-messages--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-messages--id-"
                    onclick="cancelTryOut('GETapi-v1-messages--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-messages--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/messages/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the message. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="GETapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                                <h2 id="administration-messages-gestion-des-messages-mettre-a-jour-un-message">Gestion des messages
Mettre à jour un message</h2>
                                                    <h2 id="administration-messages-PUTapi-v1-messages--id-">PUT api/v1/messages/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-messages--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/messages/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"content\": \"consequatur\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/messages/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "content": "consequatur"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-messages--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ &quot;success&quot;: true, &quot;message&quot;: &quot;Message mis &agrave; jour&quot;, &quot;data&quot;: {...} }</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-messages--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-messages--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-messages--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-messages--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-messages--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-messages--id-" data-method="PUT"
      data-path="api/v1/messages/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-messages--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-messages--id-"
                    onclick="tryItOut('PUTapi-v1-messages--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-messages--id-"
                    onclick="cancelTryOut('PUTapi-v1-messages--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-messages--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/messages/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/messages/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the message. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="PUTapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v1-messages--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau contenu. Exemple: Message modifié Example: <code>consequatur</code></p>
        </div>
        </form>

                                <h2 id="administration-messages-gestion-des-messages-supprimer-un-message">Gestion des messages
Supprimer un message</h2>
                                                    <h2 id="administration-messages-DELETEapi-v1-messages--id-">DELETE api/v1/messages/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-messages--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/messages/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/messages/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-messages--id-">
            <blockquote>
            <p>Example response (204):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Message non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-messages--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-messages--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-messages--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-messages--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-messages--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-messages--id-" data-method="DELETE"
      data-path="api/v1/messages/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-messages--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-messages--id-"
                    onclick="tryItOut('DELETEapi-v1-messages--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-messages--id-"
                    onclick="cancelTryOut('DELETEapi-v1-messages--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-messages--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/messages/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-messages--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the message. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="DELETEapi-v1-messages--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID du message. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                <h1 id="administration-notes-de-service">Administration - Notes de service</h1>

    

                                <h2 id="administration-notes-de-service-GETapi-v1-services-notes">Obtenir toutes les notes

Récupère la liste paginée des notes avec une recherche optionnelle par titre et une personnalisation de la pagination.
L&#039;endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-services-notes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/services-notes?search=consequatur&amp;per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-services-notes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des notes&quot;,
    &quot;data&quot;: {
        &quot;data&quot;: [
            {
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
                &quot;id&quot;: 1,
                &quot;title&quot;: &quot;Note hebdo&quot;,
                &quot;content&quot;: &quot;R&eacute;union &agrave; 10h&quot;,
                &quot;audience_type&quot;: &quot;all&quot;,
                &quot;published_at&quot;: &quot;2025-08-12T10:00:00Z&quot;,
                &quot;expiration_date&quot;: &quot;2025-08-15T00:00:00Z&quot;,
                &quot;created_by&quot;: 1,
                &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
                &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
                &quot;recipients&quot;: []
            }
        ],
        &quot;links&quot;: {
            &quot;first&quot;: &quot;http://your-app.test/api/services-notes?page=1&quot;,
            &quot;last&quot;: &quot;http://your-app.test/api/services-notes?page=2&quot;,
            &quot;prev&quot;: null,
            &quot;next&quot;: &quot;http://your-app.test/api/services-notes?page=2&quot;
        },
        &quot;meta&quot;: {
            &quot;current_page&quot;: 1,
            &quot;from&quot;: 1,
            &quot;last_page&quot;: 2,
            &quot;path&quot;: &quot;http://your-app.test/api/services-notes&quot;,
            &quot;per_page&quot;: 10,
            &quot;to&quot;: 10,
            &quot;total&quot;: 15
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-services-notes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-services-notes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-services-notes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-services-notes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-services-notes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-services-notes" data-method="GET"
      data-path="api/v1/services-notes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-services-notes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-services-notes"
                    onclick="tryItOut('GETapi-v1-services-notes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-services-notes"
                    onclick="cancelTryOut('GETapi-v1-services-notes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-services-notes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/services-notes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-services-notes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-services-notes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-services-notes"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par titre. Exemple: Réunion Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-services-notes"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-services-notes"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-services-notes"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                    <h2 id="administration-notes-de-service-POSTapi-v1-services-notes">Créer une note
Crée une nouvelle note avec les données fournies, en gérant les destinataires selon audience_type.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-services-notes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/services-notes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"content\": \"consequatur\",
    \"audience_type\": \"consequatur\",
    \"published_at\": \"consequatur\",
    \"is_published\": true,
    \"expiration_date\": \"consequatur\",
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "content": "consequatur",
    "audience_type": "consequatur",
    "published_at": "consequatur",
    "is_published": true,
    "expiration_date": "consequatur",
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-services-notes">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Note cr&eacute;&eacute;e avec succ&egrave;s&quot;,
  &quot;data&quot;: ServiceNoteResource
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;title&quot;: [
            &quot;Le champ titre est obligatoire.&quot;
        ],
        &quot;content&quot;: [
            &quot;Le champ contenu est obligatoire.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-services-notes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-services-notes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-services-notes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-services-notes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-services-notes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-services-notes" data-method="POST"
      data-path="api/v1/services-notes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-services-notes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-services-notes"
                    onclick="tryItOut('POSTapi-v1-services-notes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-services-notes"
                    onclick="cancelTryOut('POSTapi-v1-services-notes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-services-notes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/services-notes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-services-notes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-services-notes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-services-notes"
               value="consequatur"
               data-component="body">
    <br>
<p>Le titre de la note. Max 255 caractères. Exemple: Note hebdo Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-v1-services-notes"
               value="consequatur"
               data-component="body">
    <br>
<p>Le contenu de la note. Exemple: Réunion à 10h Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>audience_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="audience_type"                data-endpoint="POSTapi-v1-services-notes"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Type d'audience. Valeurs possibles: all, department, specific. Par défaut: all. Exemple: all Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="POSTapi-v1-services-notes"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Date de publication. Exemple: 2025-08-12T10:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_published</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-services-notes" style="display: none">
            <input type="radio" name="is_published"
                   value="true"
                   data-endpoint="POSTapi-v1-services-notes"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-services-notes" style="display: none">
            <input type="radio" name="is_published"
                   value="false"
                   data-endpoint="POSTapi-v1-services-notes"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>expiration_date</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="expiration_date"                data-endpoint="POSTapi-v1-services-notes"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Date d'expiration. Exemple: 2025-08-15T00:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-services-notes"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-services-notes"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="POSTapi-v1-services-notes"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="POSTapi-v1-services-notes"
               data-component="body">
    <br>
<p>nullable IDs des employés pour audience_type=specific. Exemple: [1, 2]</p>
        </div>
        </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--id-">Mettre à jour une note
Met à jour les informations d&#039;une note existante par son UUID, en gérant les destinataires.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"content\": \"consequatur\",
    \"audience_type\": \"consequatur\",
    \"published_at\": \"consequatur\",
    \"expiration_date\": \"consequatur\",
    \"employee_uuids\": [
        \"consequatur\"
    ],
    \"employee_uuids_to_remove\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "content": "consequatur",
    "audience_type": "consequatur",
    "published_at": "consequatur",
    "expiration_date": "consequatur",
    "employee_uuids": [
        "consequatur"
    ],
    "employee_uuids_to_remove": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Note mise &agrave; jour avec succ&egrave;s&quot;,
  &quot;data&quot;: ServiceNoteResource
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: false,
  &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
  &quot;errors&quot;: {...}
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--id-" data-method="PUT"
      data-path="api/v1/services-notes/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--id-"
                    onclick="tryItOut('PUTapi-v1-services-notes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--id-"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/services-notes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the services note. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau titre de la note. Max 255 caractères. Exemple: Note hebdo mise à jour Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau contenu. Exemple: Réunion reportée à 11h Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>audience_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="audience_type"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau type d'audience. Valeurs possibles: all, department, specific. Exemple: department Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>published_at</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="published_at"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date de publication. Exemple: 2025-08-12T11:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>expiration_date</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="expiration_date"                data-endpoint="PUTapi-v1-services-notes--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date d'expiration. Exemple: 2025-08-16T00:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-services-notes--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-services-notes--id-"
               data-component="body">
    <br>
<p>nullable IDs des employés à ajouter pour audience_type=specific. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440001&quot;, &quot;550e8400-e29b-41d4-a716-446655440002&quot;]</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids_to_remove</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids_to_remove[0]"                data-endpoint="PUTapi-v1-services-notes--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids_to_remove[1]"                data-endpoint="PUTapi-v1-services-notes--id-"
               data-component="body">
    <br>
<p>nullable IDs des employés à retirer. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440003&quot;]</p>
        </div>
        </form>

                    <h2 id="administration-notes-de-service-DELETEapi-v1-services-notes--id-">Supprimer une note

Supprime une note spécifique par son UUID, en supprimant également les associations avec les destinataires.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-services-notes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/services-notes/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-services-notes--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Note supprim&eacute;e avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Note non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-services-notes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-services-notes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-services-notes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-services-notes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-services-notes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-services-notes--id-" data-method="DELETE"
      data-path="api/v1/services-notes/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-services-notes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-services-notes--id-"
                    onclick="tryItOut('DELETEapi-v1-services-notes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-services-notes--id-"
                    onclick="cancelTryOut('DELETEapi-v1-services-notes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-services-notes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/services-notes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-services-notes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-services-notes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-services-notes--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the services note. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="DELETEapi-v1-services-notes--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-notes-de-service-GETapi-v1-services-notes--uuid-">Afficher une note

Récupère les détails d&#039;une note spécifique par son UUID, incluant les destinataires.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-services-notes--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-services-notes--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;tails de la note&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Note hebdo&quot;,
        &quot;content&quot;: &quot;R&eacute;union &agrave; 10h&quot;,
        &quot;audience_type&quot;: &quot;all&quot;,
        &quot;published_at&quot;: &quot;2025-08-12T10:00:00Z&quot;,
        &quot;expiration_date&quot;: &quot;2025-08-15T00:00:00Z&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;recipients&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
                &quot;last_name&quot;: &quot;Doe&quot;,
                &quot;first_name&quot;: &quot;John&quot;,
                &quot;seen_at&quot;: &quot;2025-08-12T10:30:00Z&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Note non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-services-notes--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-services-notes--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-services-notes--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-services-notes--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-services-notes--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-services-notes--uuid-" data-method="GET"
      data-path="api/v1/services-notes/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-services-notes--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-services-notes--uuid-"
                    onclick="tryItOut('GETapi-v1-services-notes--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-services-notes--uuid-"
                    onclick="cancelTryOut('GETapi-v1-services-notes--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-services-notes--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/services-notes/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-services-notes--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-services-notes--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-services-notes--uuid-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--uuid--add-recipients">Ajouter des destinataires à une note
Ajoute de nouveaux destinataires à une note existante.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--uuid--add-recipients">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/add-recipients" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/add-recipients"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--uuid--add-recipients">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Participants ajout&eacute;s avec succ&egrave;s&quot;,
  &quot;data&quot;: ServiceNoteResource
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Impossible d&#039;ajouter les participants.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--uuid--add-recipients" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--uuid--add-recipients"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--uuid--add-recipients"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--uuid--add-recipients" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--uuid--add-recipients">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--uuid--add-recipients" data-method="PUT"
      data-path="api/v1/services-notes/{uuid}/add-recipients"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--uuid--add-recipients', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--uuid--add-recipients"
                    onclick="tryItOut('PUTapi-v1-services-notes--uuid--add-recipients');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--uuid--add-recipients"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--uuid--add-recipients');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--uuid--add-recipients"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{uuid}/add-recipients</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="PUTapi-v1-services-notes--uuid--add-recipients"
               data-component="body">
    <br>
<p>IDs des employés à ajouter. Exemple: [1, 2]</p>
        </div>
        </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--uuid--remove-recipients">Retirer des destinataires d&#039;une note
Retire des destinataires spécifiques d&#039;une note existante.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--uuid--remove-recipients">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/remove-recipients" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_ids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/remove-recipients"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_ids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--uuid--remove-recipients">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Participants retir&eacute;s avec succ&egrave;s&quot;,
  &quot;data&quot;: ServiceNoteResource
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Impossible de retirer les participants.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--uuid--remove-recipients" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--uuid--remove-recipients"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--uuid--remove-recipients"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--uuid--remove-recipients" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--uuid--remove-recipients">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--uuid--remove-recipients" data-method="PUT"
      data-path="api/v1/services-notes/{uuid}/remove-recipients"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--uuid--remove-recipients', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--uuid--remove-recipients"
                    onclick="tryItOut('PUTapi-v1-services-notes--uuid--remove-recipients');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--uuid--remove-recipients"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--uuid--remove-recipients');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--uuid--remove-recipients"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{uuid}/remove-recipients</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_ids[0]"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_ids[1]"                data-endpoint="PUTapi-v1-services-notes--uuid--remove-recipients"
               data-component="body">
    <br>
<p>IDs des employés à retirer. Exemple: [1, 2]</p>
        </div>
        </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--uuid--publish">Publier une note

Publie une note en définissant la date de publication à maintenant.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--uuid--publish">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/publish" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_uuids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/publish"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_uuids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--uuid--publish">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Note publi&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;published_at&quot;: &quot;2025-08-12T15:20:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Note non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--uuid--publish" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--uuid--publish"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--uuid--publish"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--uuid--publish" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--uuid--publish">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--uuid--publish" data-method="PUT"
      data-path="api/v1/services-notes/{uuid}/publish"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--uuid--publish', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--uuid--publish"
                    onclick="tryItOut('PUTapi-v1-services-notes--uuid--publish');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--uuid--publish"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--uuid--publish');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--uuid--publish"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{uuid}/publish</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--uuid--publish"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-services-notes--uuid--publish"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-services-notes--uuid--publish"
               data-component="body">
    <br>
<p>nullable Les identifiants des employés à publier. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440001&quot;, &quot;550e8400-e29b-41d4-a716-446655440002&quot;]</p>
        </div>
        </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--uuid--disable">Désactiver une note

Désactive une note en mettant is_active à false.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--uuid--disable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/disable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/disable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--uuid--disable">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Note d&eacute;sactiv&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;is_active&quot;: false
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Note non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--uuid--disable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--uuid--disable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--uuid--disable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--uuid--disable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--uuid--disable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--uuid--disable" data-method="PUT"
      data-path="api/v1/services-notes/{uuid}/disable"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--uuid--disable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--uuid--disable"
                    onclick="tryItOut('PUTapi-v1-services-notes--uuid--disable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--uuid--disable"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--uuid--disable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--uuid--disable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{uuid}/disable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--uuid--disable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes--uuid--enable">Activer une note

Active une note en mettant is_active à true.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes--uuid--enable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/enable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/66529e01-d113-3473-8d6f-9e11e09332ea/enable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes--uuid--enable">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Note activ&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;is_active&quot;: true
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Note non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes--uuid--enable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes--uuid--enable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes--uuid--enable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes--uuid--enable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes--uuid--enable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes--uuid--enable" data-method="PUT"
      data-path="api/v1/services-notes/{uuid}/enable"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes--uuid--enable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes--uuid--enable"
                    onclick="tryItOut('PUTapi-v1-services-notes--uuid--enable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes--uuid--enable"
                    onclick="cancelTryOut('PUTapi-v1-services-notes--uuid--enable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes--uuid--enable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/{uuid}/enable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-services-notes--uuid--enable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de la note. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-notes-de-service-PUTapi-v1-services-notes-check-expired">Vérifier et désactiver les notes expirées manuellement</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-services-notes-check-expired">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/services-notes/check-expired" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/services-notes/check-expired"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services-notes-check-expired">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;V&eacute;rification termin&eacute;e&quot;,
    &quot;data&quot;: {
        &quot;expired_count&quot;: 0
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services-notes-check-expired" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services-notes-check-expired"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services-notes-check-expired"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services-notes-check-expired" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services-notes-check-expired">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services-notes-check-expired" data-method="PUT"
      data-path="api/v1/services-notes/check-expired"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services-notes-check-expired', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services-notes-check-expired"
                    onclick="tryItOut('PUTapi-v1-services-notes-check-expired');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services-notes-check-expired"
                    onclick="cancelTryOut('PUTapi-v1-services-notes-check-expired');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services-notes-check-expired"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services-notes/check-expired</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services-notes-check-expired"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services-notes-check-expired"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="administration-permissions">Administration - Permissions</h1>

    

                        <h2 id="administration-permissions-gestion-des-permissions-obtenir-le-detail-dune-permission-ce-point-de-terminaison-permet-davoir-le-detail-dune-permission-specifique-par-son-id">Gestion des permissions

Obtenir le détail d&#039;une permission

Ce point de terminaison permet d&#039;avoir le détail d&#039;une permission spécifique par son ID.</h2>
                                                    <h2 id="administration-permissions-GETapi-v1-admin-permissions--id-">GET api/v1/admin/permissions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-permissions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/permissions/17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/permissions/17"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-permissions--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;create_user&quot;,
        &quot;guard_name&quot;: &quot;api&quot;,
        &quot;description&quot;: &quot;Permet de cr&eacute;er un utilisateur&quot;,
        &quot;created_at&quot;: &quot;2025-08-06T12:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-06T12:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Permission non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-permissions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-permissions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-permissions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-permissions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-permissions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-permissions--id-" data-method="GET"
      data-path="api/v1/admin/permissions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-permissions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-permissions--id-"
                    onclick="tryItOut('GETapi-v1-admin-permissions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-permissions--id-"
                    onclick="cancelTryOut('GETapi-v1-admin-permissions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-permissions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/permissions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-admin-permissions--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID de la permission. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-permissions-gestion-des-permissions-mettre-a-jour-une-permission-ce-point-de-terminaison-permet-de-mettre-a-jour-les-informations-dune-permission-existante">Gestion des permissions

Mettre à jour une permission

Ce point de terminaison permet de mettre à jour les informations d&#039;une permission existante.</h2>
                                                    <h2 id="administration-permissions-PUTapi-v1-admin-permissions--id-">PUT api/v1/admin/permissions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-admin-permissions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/permissions/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"guard_name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/permissions/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "guard_name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor."
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-permissions--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Permission mise &agrave; jour avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;update_user&quot;,
        &quot;guard_name&quot;: &quot;api&quot;,
        &quot;description&quot;: &quot;Permet de mettre &agrave; jour un utilisateur&quot;,
        &quot;created_at&quot;: &quot;2025-08-06T12:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-06T12:00:01Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Permission non trouv&eacute;e.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-admin-permissions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-permissions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-permissions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-permissions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-permissions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-permissions--id-" data-method="PUT"
      data-path="api/v1/admin/permissions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-permissions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-permissions--id-"
                    onclick="tryItOut('PUTapi-v1-admin-permissions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-permissions--id-"
                    onclick="cancelTryOut('PUTapi-v1-admin-permissions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-permissions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/permissions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the permission. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>permission_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="permission_id"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID de la permission à mettre à jour. Exemple: 1 Example: <code>17</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau nom de la permission. Exemple: update_user Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>guard_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="guard_name"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau garde de la permission. Exemple: api Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-admin-permissions--id-"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable Nouvelle description de la permission. Exemple: Permet de mettre à jour un utilisateur Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
        </form>

                                <h2 id="administration-permissions-gestion-des-permissions-supprimer-une-permission-ce-point-de-terminaison-permet-de-supprimer-une-permission-specifique-par-son-id">Gestion des permissions

Supprimer une permission

Ce point de terminaison permet de supprimer une permission spécifique par son ID.</h2>
                                                    <h2 id="administration-permissions-DELETEapi-v1-admin-permissions--id-">DELETE api/v1/admin/permissions/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-admin-permissions--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/permissions/17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/permissions/17"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-permissions--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Permission supprim&eacute;e avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Permission non trouv&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-permissions--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-permissions--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-permissions--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-permissions--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-permissions--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-permissions--id-" data-method="DELETE"
      data-path="api/v1/admin/permissions/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-permissions--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-permissions--id-"
                    onclick="tryItOut('DELETEapi-v1-admin-permissions--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-permissions--id-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-permissions--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-permissions--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/permissions/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-permissions--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-admin-permissions--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID de la permission à supprimer. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-permissions-gestion-des-permissions-obtenir-toutes-les-permissions-ce-point-de-terminaison-permet-dacceder-a-la-liste-paginee-des-permissions-disponibles">Gestion des permissions

Obtenir toutes les permissions

Ce point de terminaison permet d&#039;accéder à la liste paginée des permissions disponibles.</h2>
                                                    <h2 id="administration-permissions-GETapi-v1-admin-permissions">GET api/v1/admin/permissions</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-admin-permissions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/permissions?per_page=17&amp;search=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/permissions"
);

const params = {
    "per_page": "17",
    "search": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-permissions">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
  &quot;success&quot;: true,
  &quot;message&quot;: &quot;Liste des permissions&quot;,
  &quot;data&quot;: {
    &quot;data&quot;: [
      {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;create_user&quot;,
        &quot;guard_name&quot;: &quot;api&quot;,
        &quot;created_at&quot;: &quot;2025-08-06T12:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-06T12:00:00Z&quot;
      }
    ],
    &quot;links&quot;: {...},
    &quot;meta&quot;: {...}
  }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non authentifi&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-permissions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-permissions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-permissions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-permissions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-permissions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-permissions" data-method="GET"
      data-path="api/v1/admin/permissions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-permissions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-permissions"
                    onclick="tryItOut('GETapi-v1-admin-permissions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-permissions"
                    onclick="cancelTryOut('GETapi-v1-admin-permissions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-permissions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/permissions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-permissions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-permissions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-admin-permissions"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Exemple: 10 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-admin-permissions"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par nom de permission. Exemple: create_user Example: <code>consequatur</code></p>
            </div>
                </form>

                                <h2 id="administration-permissions-gestion-des-permissions-ajouter-une-permission-ce-point-de-terminaison-permet-dajouter-une-nouvelle-permission">Gestion des permissions

Ajouter une permission

Ce point de terminaison permet d&#039;ajouter une nouvelle permission.</h2>
                                                    <h2 id="administration-permissions-POSTapi-v1-admin-permissions">POST api/v1/admin/permissions</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-admin-permissions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/permissions" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"consequatur\",
    \"guard_name\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/permissions"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "consequatur",
    "guard_name": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor."
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-permissions">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Permission cr&eacute;&eacute;e avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;create_user&quot;,
        &quot;guard_name&quot;: &quot;api&quot;,
        &quot;description&quot;: &quot;Permet de cr&eacute;er un utilisateur&quot;,
        &quot;created_at&quot;: &quot;2025-08-06T12:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-06T12:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-permissions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-permissions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-permissions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-permissions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-permissions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-permissions" data-method="POST"
      data-path="api/v1/admin/permissions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-permissions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-permissions"
                    onclick="tryItOut('POSTapi-v1-admin-permissions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-permissions"
                    onclick="cancelTryOut('POSTapi-v1-admin-permissions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-permissions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/permissions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-permissions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-permissions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-admin-permissions"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nom de la permission. Exemple: create_user Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>guard_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="guard_name"                data-endpoint="POSTapi-v1-admin-permissions"
               value="consequatur"
               data-component="body">
    <br>
<p>Le garde de la permission (ex. api). Exemple: api Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-admin-permissions"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable Description de la permission. Exemple: Permet de créer un utilisateur Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
        </form>

                <h1 id="administration-evenements">Administration - Événements</h1>

    

                                <h2 id="administration-evenements-GETapi-v1-events">Obtenir tous les événements

Récupère la liste paginée des événements avec une recherche optionnelle par titre et une personnalisation de la pagination.
L&#039;endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-events">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/events?search=consequatur&amp;per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-events">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des &eacute;v&eacute;nements&quot;,
    &quot;data&quot;: {
        &quot;data&quot;: [
            {
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
                &quot;id&quot;: 1,
                &quot;title&quot;: &quot;R&eacute;union hebdo&quot;,
                &quot;description&quot;: &quot;Point sur les projets&quot;,
                &quot;type&quot;: &quot;meeting&quot;,
                &quot;status&quot;: &quot;published&quot;,
                &quot;location&quot;: &quot;Salle A&quot;,
                &quot;start_time&quot;: &quot;2025-08-12T10:00:00Z&quot;,
                &quot;end_time&quot;: &quot;2025-08-12T11:00:00Z&quot;,
                &quot;duration_minutes&quot;: 60,
                &quot;participants_limit&quot;: 10,
                &quot;host_id&quot;: 1,
                &quot;event_tags&quot;: [
                    &quot;projet&quot;,
                    &quot;&eacute;quipe&quot;
                ],
                &quot;created_by&quot;: 1,
                &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
                &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
                &quot;recipients&quot;: []
            }
        ],
        &quot;links&quot;: {
            &quot;first&quot;: &quot;http://your-app.test/api/events?page=1&quot;,
            &quot;last&quot;: &quot;http://your-app.test/api/events?page=2&quot;,
            &quot;prev&quot;: null,
            &quot;next&quot;: &quot;http://your-app.test/api/events?page=2&quot;
        },
        &quot;meta&quot;: {
            &quot;current_page&quot;: 1,
            &quot;from&quot;: 1,
            &quot;last_page&quot;: 2,
            &quot;path&quot;: &quot;http://your-app.test/api/events&quot;,
            &quot;per_page&quot;: 10,
            &quot;to&quot;: 10,
            &quot;total&quot;: 15
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-events" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-events"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-events"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-events" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-events">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-events" data-method="GET"
      data-path="api/v1/events"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-events', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-events"
                    onclick="tryItOut('GETapi-v1-events');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-events"
                    onclick="cancelTryOut('GETapi-v1-events');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-events"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/events</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-events"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-events"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-events"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par titre. Exemple: Réunion Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-events"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-events"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: title, created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-events"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                    <h2 id="administration-evenements-POSTapi-v1-events">Créer un événement

Crée un nouvel événement avec les données fournies, en validant les entrées via un FormRequest.
L&#039;UUID est généré automatiquement par le modèle.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-events">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/events" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"type\": \"consequatur\",
    \"status\": \"consequatur\",
    \"location\": \"consequatur\",
    \"start_time\": \"consequatur\",
    \"end_time\": \"consequatur\",
    \"duration_minutes\": 17,
    \"participants_limit\": 17,
    \"host_id\": \"consequatur\",
    \"event_tags\": \"consequatur\",
    \"employee_uuids\": [
        \"consequatur\"
    ],
    \"is_started\": false,
    \"is_published\": true,
    \"is_active\": false,
    \"is_archived\": true,
    \"archived_at\": \"2025-08-20T10:22:49\",
    \"archived_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "type": "consequatur",
    "status": "consequatur",
    "location": "consequatur",
    "start_time": "consequatur",
    "end_time": "consequatur",
    "duration_minutes": 17,
    "participants_limit": 17,
    "host_id": "consequatur",
    "event_tags": "consequatur",
    "employee_uuids": [
        "consequatur"
    ],
    "is_started": false,
    "is_published": true,
    "is_active": false,
    "is_archived": true,
    "archived_at": "2025-08-20T10:22:49",
    "archived_by": 17
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-events">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement cr&eacute;&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;R&eacute;union hebdo&quot;,
        &quot;description&quot;: &quot;Point sur les projets&quot;,
        &quot;type&quot;: &quot;meeting&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;location&quot;: &quot;Salle A&quot;,
        &quot;start_time&quot;: &quot;2025-08-12T10:00:00Z&quot;,
        &quot;end_time&quot;: &quot;2025-08-12T11:00:00Z&quot;,
        &quot;duration_minutes&quot;: 60,
        &quot;participants_limit&quot;: 10,
        &quot;host_id&quot;: 1,
        &quot;event_tags&quot;: [
            &quot;projet&quot;,
            &quot;&eacute;quipe&quot;
        ],
        &quot;created_by&quot;: 1,
        &quot;updated_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;title&quot;: [
            &quot;Le champ titre est requis.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-events" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-events"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-events"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-events" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-events">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-events" data-method="POST"
      data-path="api/v1/events"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-events', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-events"
                    onclick="tryItOut('POSTapi-v1-events');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-events"
                    onclick="cancelTryOut('POSTapi-v1-events');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-events"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/events</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-events"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-events"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Le titre de l'événement. Max 255 caractères. Exemple: Réunion hebdo Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-events"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>La description. Exemple: Point sur les projets Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Type d'événement. Valeurs possibles: meeting, training. Exemple: meeting Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Statut. Valeurs possibles: draft, published, completed. Exemple: published Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>location</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="location"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Lieu. Exemple: Salle A Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_time</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_time"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Date et heure de début. Exemple: 2025-08-12T10:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_time</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_time"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>Date et heure de fin. Exemple: 2025-08-12T11:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>duration_minutes</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="duration_minutes"                data-endpoint="POSTapi-v1-events"
               value="17"
               data-component="body">
    <br>
<p>nullable Durée en minutes. Exemple: 60 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>participants_limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="participants_limit"                data-endpoint="POSTapi-v1-events"
               value="17"
               data-component="body">
    <br>
<p>nullable Limite de participants. Exemple: 10 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>host_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="host_id"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>ID de l'hôte. Exemple: &quot;550e8400-e29b-41d4-a716-446655440000&quot; Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>event_tags</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="event_tags"                data-endpoint="POSTapi-v1-events"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Tags. Exemple: [&quot;projet&quot;, &quot;équipe&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-events"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-events"
               data-component="body">
    <br>
<p>nullable Liste des UUID des employés à ajouter. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440001&quot;, &quot;550e8400-e29b-41d4-a716-446655440002&quot;]</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_started</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_started"
                   value="true"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_started"
                   value="false"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_published</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_published"
                   value="true"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_published"
                   value="false"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_archived</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_archived"
                   value="true"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-events" style="display: none">
            <input type="radio" name="is_archived"
                   value="false"
                   data-endpoint="POSTapi-v1-events"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>archived_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="archived_at"                data-endpoint="POSTapi-v1-events"
               value="2025-08-20T10:22:49"
               data-component="body">
    <br>
<p>validation.date. Example: <code>2025-08-20T10:22:49</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>archived_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="archived_by"                data-endpoint="POSTapi-v1-events"
               value="17"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the employees table. Example: <code>17</code></p>
        </div>
        </form>

                    <h2 id="administration-evenements-PUTapi-v1-events--id-">Mettre à jour un événement

Met à jour les informations d&#039;un événement existant par son UUID.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"consequatur\",
    \"description\": \"Dolores dolorum amet iste laborum eius est dolor.\",
    \"type\": \"consequatur\",
    \"status\": \"consequatur\",
    \"location\": \"consequatur\",
    \"start_time\": \"consequatur\",
    \"end_time\": \"consequatur\",
    \"duration_minutes\": 17,
    \"participants_limit\": 17,
    \"host_id\": 17,
    \"event_tags\": \"consequatur\",
    \"created_by\": 17,
    \"employee_ids\": [
        17
    ],
    \"is_started\": false,
    \"is_published\": true,
    \"is_active\": false,
    \"is_archived\": true,
    \"archived_at\": \"2025-08-20T10:22:49\",
    \"archived_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "consequatur",
    "description": "Dolores dolorum amet iste laborum eius est dolor.",
    "type": "consequatur",
    "status": "consequatur",
    "location": "consequatur",
    "start_time": "consequatur",
    "end_time": "consequatur",
    "duration_minutes": 17,
    "participants_limit": 17,
    "host_id": 17,
    "event_tags": "consequatur",
    "created_by": 17,
    "employee_ids": [
        17
    ],
    "is_started": false,
    "is_published": true,
    "is_active": false,
    "is_archived": true,
    "archived_at": "2025-08-20T10:22:49",
    "archived_by": 17
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement mis &agrave; jour avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;R&eacute;union hebdo v2&quot;,
        &quot;description&quot;: &quot;Point sur les projets v2&quot;,
        &quot;type&quot;: &quot;training&quot;,
        &quot;status&quot;: &quot;completed&quot;,
        &quot;location&quot;: &quot;Salle B&quot;,
        &quot;start_time&quot;: &quot;2025-08-12T11:00:00Z&quot;,
        &quot;end_time&quot;: &quot;2025-08-12T12:00:00Z&quot;,
        &quot;duration_minutes&quot;: 60,
        &quot;participants_limit&quot;: 15,
        &quot;host_id&quot;: 2,
        &quot;event_tags&quot;: [
            &quot;projet&quot;,
            &quot;formation&quot;
        ],
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:05:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;title&quot;: [
            &quot;Le champ titre doit &ecirc;tre une cha&icirc;ne de caract&egrave;res.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--id-" data-method="PUT"
      data-path="api/v1/events/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--id-"
                    onclick="tryItOut('PUTapi-v1-events--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--id-"
                    onclick="cancelTryOut('PUTapi-v1-events--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/events/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the event. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau titre. Max 255 caractères. Exemple: Réunion hebdo v2 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-events--id-"
               value="Dolores dolorum amet iste laborum eius est dolor."
               data-component="body">
    <br>
<p>nullable Nouvelle description. Exemple: Point sur les projets v2 Example: <code>Dolores dolorum amet iste laborum eius est dolor.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau type. Valeurs possibles: meeting, training. Exemple: training Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau statut. Valeurs possibles: draft, published, completed. Exemple: completed Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>location</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="location"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau lieu. Exemple: Salle B Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_time</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="start_time"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date de début. Exemple: 2025-08-12T11:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_time</code></b>&nbsp;&nbsp;
<small>timestamp</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="end_time"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle date de fin. Exemple: 2025-08-12T12:00:00Z Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>duration_minutes</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="duration_minutes"                data-endpoint="PUTapi-v1-events--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvelle durée. Exemple: 60 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>participants_limit</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="participants_limit"                data-endpoint="PUTapi-v1-events--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvelle limite. Exemple: 15 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>host_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="host_id"                data-endpoint="PUTapi-v1-events--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvel ID de l'hôte. Exemple: 2 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>event_tags</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="event_tags"                data-endpoint="PUTapi-v1-events--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveaux tags. Exemple: [&quot;projet&quot;, &quot;formation&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="created_by"                data-endpoint="PUTapi-v1-events--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvel ID de l'utilisateur créateur. Exemple: 1 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="employee_ids[0]"                data-endpoint="PUTapi-v1-events--id-"
               data-component="body">
        <input type="number" style="display: none"
               name="employee_ids[1]"                data-endpoint="PUTapi-v1-events--id-"
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_started</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_started"
                   value="true"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_started"
                   value="false"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_published</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_published"
                   value="true"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_published"
                   value="false"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_archived</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_archived"
                   value="true"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-v1-events--id-" style="display: none">
            <input type="radio" name="is_archived"
                   value="false"
                   data-endpoint="PUTapi-v1-events--id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>archived_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="archived_at"                data-endpoint="PUTapi-v1-events--id-"
               value="2025-08-20T10:22:49"
               data-component="body">
    <br>
<p>validation.date. Example: <code>2025-08-20T10:22:49</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>archived_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="archived_by"                data-endpoint="PUTapi-v1-events--id-"
               value="17"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the employees table. Example: <code>17</code></p>
        </div>
        </form>

                    <h2 id="administration-evenements-DELETEapi-v1-events--id-">Supprimer un événement

Supprime un événement spécifique par son UUID, en supprimant également les associations avec les participants.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-events--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/events/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-events--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement supprim&eacute; avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-events--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-events--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-events--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-events--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-events--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-events--id-" data-method="DELETE"
      data-path="api/v1/events/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-events--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-events--id-"
                    onclick="tryItOut('DELETEapi-v1-events--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-events--id-"
                    onclick="cancelTryOut('DELETEapi-v1-events--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-events--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/events/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-events--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-events--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-events--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the event. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="DELETEapi-v1-events--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-evenements-GETapi-v1-events--uuid-">Afficher un événement

Récupère les détails d&#039;un événement spécifique par son UUID, incluant les participants.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-events--uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-events--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;tails de l&#039;&eacute;v&eacute;nement&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;R&eacute;union hebdo&quot;,
        &quot;description&quot;: &quot;Point sur les projets&quot;,
        &quot;type&quot;: &quot;meeting&quot;,
        &quot;status&quot;: &quot;published&quot;,
        &quot;location&quot;: &quot;Salle A&quot;,
        &quot;start_time&quot;: &quot;2025-08-12T10:00:00Z&quot;,
        &quot;end_time&quot;: &quot;2025-08-12T11:00:00Z&quot;,
        &quot;duration_minutes&quot;: 60,
        &quot;participants_limit&quot;: 10,
        &quot;host_id&quot;: 1,
        &quot;event_tags&quot;: [
            &quot;projet&quot;,
            &quot;&eacute;quipe&quot;
        ],
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:00:00Z&quot;,
        &quot;recipients&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
                &quot;last_name&quot;: &quot;Doe&quot;,
                &quot;first_name&quot;: &quot;John&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-events--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-events--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-events--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-events--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-events--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-events--uuid-" data-method="GET"
      data-path="api/v1/events/{uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-events--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-events--uuid-"
                    onclick="tryItOut('GETapi-v1-events--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-events--uuid-"
                    onclick="cancelTryOut('GETapi-v1-events--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-events--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/events/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-events--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-events--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-events--uuid-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-evenements-PUTapi-v1-events--uuid--publish">Publier un événement

Publie un événement en définissant la date de début à maintenant et le statut à &quot;published&quot;.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--uuid--publish">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/publish" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"uuid\": \"consequatur\",
    \"employee_uuids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/publish"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "uuid": "consequatur",
    "employee_uuids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--publish">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement publi&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;start_time&quot;: &quot;2025-08-12T15:20:00Z&quot;,
        &quot;status&quot;: &quot;published&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--publish" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--publish"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--publish"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--publish" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--publish">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--publish" data-method="PUT"
      data-path="api/v1/events/{uuid}/publish"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--publish', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--publish"
                    onclick="tryItOut('PUTapi-v1-events--uuid--publish');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--publish"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--publish');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--publish"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/publish</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--publish"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--publish"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--publish"
               value="consequatur"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the events table. Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="PUTapi-v1-events--uuid--publish"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="PUTapi-v1-events--uuid--publish"
               data-component="body">
    <br>
<p>The <code>uuid</code> of an existing record in the employees table.</p>
        </div>
        </form>

                    <h2 id="administration-evenements-PUTapi-v1-events--uuid--disable">Désactiver un événement

Désactive un événement en mettant is_active à false.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--uuid--disable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/disable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/disable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--disable">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement d&eacute;sactiv&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;is_active&quot;: false
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--disable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--disable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--disable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--disable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--disable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--disable" data-method="PUT"
      data-path="api/v1/events/{uuid}/disable"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--disable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--disable"
                    onclick="tryItOut('PUTapi-v1-events--uuid--disable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--disable"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--disable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--disable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/disable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--disable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-evenements-PUTapi-v1-events--uuid--complete">Compléter un événement

Marque un événement comme terminé en mettant le statut à &quot;completed&quot;.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--uuid--complete">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/complete" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/complete"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--complete">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement compl&eacute;t&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;status&quot;: &quot;completed&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--complete" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--complete"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--complete"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--complete" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--complete">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--complete" data-method="PUT"
      data-path="api/v1/events/{uuid}/complete"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--complete', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--complete"
                    onclick="tryItOut('PUTapi-v1-events--uuid--complete');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--complete"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--complete');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--complete"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/complete</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--complete"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--complete"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--complete"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="administration-evenements-POSTapi-v1-events--uuid--participants">Ajouter des participants à un événement

Ajoute un ou plusieurs participants (employés) à un événement spécifique.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-events--uuid--participants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/participants" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"employee_uuids\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/participants"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "employee_uuids": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-events--uuid--participants">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Participants ajout&eacute;s avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;recipients&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440001&quot;,
                &quot;last_name&quot;: &quot;Doe&quot;,
                &quot;first_name&quot;: &quot;John&quot;
            },
            {
                &quot;id&quot;: 2,
                &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440002&quot;,
                &quot;last_name&quot;: &quot;Smith&quot;,
                &quot;first_name&quot;: &quot;Jane&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;employee_uuids&quot;: [
            &quot;La liste des UUID est requise.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-events--uuid--participants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-events--uuid--participants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-events--uuid--participants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-events--uuid--participants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-events--uuid--participants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-events--uuid--participants" data-method="POST"
      data-path="api/v1/events/{uuid}/participants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-events--uuid--participants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-events--uuid--participants"
                    onclick="tryItOut('POSTapi-v1-events--uuid--participants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-events--uuid--participants"
                    onclick="cancelTryOut('POSTapi-v1-events--uuid--participants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-events--uuid--participants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/events/{uuid}/participants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-events--uuid--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-events--uuid--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="POSTapi-v1-events--uuid--participants"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employee_uuids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employee_uuids[0]"                data-endpoint="POSTapi-v1-events--uuid--participants"
               data-component="body">
        <input type="text" style="display: none"
               name="employee_uuids[1]"                data-endpoint="POSTapi-v1-events--uuid--participants"
               data-component="body">
    <br>
<p>Liste des UUID des employés à ajouter. Exemple: [&quot;550e8400-e29b-41d4-a716-446655440001&quot;, &quot;550e8400-e29b-41d4-a716-446655440002&quot;]</p>
        </div>
        </form>

                    <h2 id="administration-evenements-DELETEapi-v1-events--uuid--participants--participantId-">Supprimer un participant d&#039;un événement

Supprime un participant spécifique d&#039;un événement.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-events--uuid--participants--participantId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/participants/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/participants/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-events--uuid--participants--participantId-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Participant supprim&eacute; avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement ou participant non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-events--uuid--participants--participantId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-events--uuid--participants--participantId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-events--uuid--participants--participantId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-events--uuid--participants--participantId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-events--uuid--participants--participantId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-events--uuid--participants--participantId-" data-method="DELETE"
      data-path="api/v1/events/{uuid}/participants/{participantId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-events--uuid--participants--participantId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-events--uuid--participants--participantId-"
                    onclick="tryItOut('DELETEapi-v1-events--uuid--participants--participantId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-events--uuid--participants--participantId-"
                    onclick="cancelTryOut('DELETEapi-v1-events--uuid--participants--participantId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-events--uuid--participants--participantId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/events/{uuid}/participants/{participantId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-events--uuid--participants--participantId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-events--uuid--participants--participantId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="DELETEapi-v1-events--uuid--participants--participantId-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>participantId</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="participantId"                data-endpoint="DELETEapi-v1-events--uuid--participants--participantId-"
               value="consequatur"
               data-component="url">
    <br>
<p>Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>participantUuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="participantUuid"                data-endpoint="DELETEapi-v1-events--uuid--participants--participantId-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'employé à supprimer. Exemple: &quot;550e8400-e29b-41d4-a716-446655440001&quot; Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                                <h2 id="administration-evenements-gestion-des-rapports-creer-un-rapport-pour-un-evenement-cree-un-nouveau-rapport-pour-un-evenement-specifique">Gestion des rapports

Créer un rapport pour un événement

Crée un nouveau rapport pour un événement spécifique.</h2>
                                                    <h2 id="administration-evenements-POSTapi-v1-events--uuid--reports">POST api/v1/events/{uuid}/reports</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-events--uuid--reports">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"summary\": \"consequatur\",
    \"agenda_items\": \"consequatur\",
    \"decisions\": \"consequatur\",
    \"participants_list\": \"consequatur\",
    \"satisfaction_rating\": 17,
    \"feedback_summary\": \"consequatur\",
    \"follow_up_actions\": \"consequatur\",
    \"tags\": \"consequatur\",
    \"document_path\": \"consequatur\",
    \"attendance_sheet\": \"consequatur\",
    \"created_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "summary": "consequatur",
    "agenda_items": "consequatur",
    "decisions": "consequatur",
    "participants_list": "consequatur",
    "satisfaction_rating": 17,
    "feedback_summary": "consequatur",
    "follow_up_actions": "consequatur",
    "tags": "consequatur",
    "document_path": "consequatur",
    "attendance_sheet": "consequatur",
    "created_by": 17
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-events--uuid--reports">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Rapport cr&eacute;&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;event_id&quot;: 1,
        &quot;summary&quot;: &quot;R&eacute;union productive&quot;,
        &quot;agenda_items&quot;: [
            &quot;Point 1&quot;,
            &quot;Point 2&quot;
        ],
        &quot;decisions&quot;: [
            &quot;D&eacute;cision 1&quot;
        ],
        &quot;participants_list&quot;: [
            1,
            2
        ],
        &quot;satisfaction_rating&quot;: 4,
        &quot;feedback_summary&quot;: &quot;Retours positifs&quot;,
        &quot;follow_up_actions&quot;: [
            &quot;Action 1&quot;
        ],
        &quot;tags&quot;: [
            &quot;projet&quot;
        ],
        &quot;document_path&quot;: &quot;/uploads/report.pdf&quot;,
        &quot;attendance_sheet&quot;: &quot;/uploads/attendance.pdf&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:10:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:10:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Les donn&eacute;es fournies ne sont pas valides.&quot;,
    &quot;errors&quot;: {
        &quot;summary&quot;: [
            &quot;Le champ r&eacute;sum&eacute; est requis.&quot;
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-events--uuid--reports" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-events--uuid--reports"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-events--uuid--reports"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-events--uuid--reports" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-events--uuid--reports">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-events--uuid--reports" data-method="POST"
      data-path="api/v1/events/{uuid}/reports"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-events--uuid--reports', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-events--uuid--reports"
                    onclick="tryItOut('POSTapi-v1-events--uuid--reports');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-events--uuid--reports"
                    onclick="cancelTryOut('POSTapi-v1-events--uuid--reports');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-events--uuid--reports"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/events/{uuid}/reports</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>summary</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="summary"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>Résumé. Exemple: Réunion productive Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>agenda_items</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="agenda_items"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>Points de l'ordre du jour. Exemple: [&quot;Point 1&quot;, &quot;Point 2&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>decisions</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="decisions"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>Décisions. Exemple: [&quot;Décision 1&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>participants_list</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="participants_list"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>Liste des participants. Exemple: [1, 2] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>satisfaction_rating</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="satisfaction_rating"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="17"
               data-component="body">
    <br>
<p>nullable Note de satisfaction (1-5). Exemple: 4 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>feedback_summary</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="feedback_summary"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Résumé des retours. Exemple: Retours positifs Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>follow_up_actions</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="follow_up_actions"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Actions à suivre. Exemple: [&quot;Action 1&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="tags"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Tags. Exemple: [&quot;projet&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>document_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="document_path"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Chemin du document. Exemple: /uploads/report.pdf Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>attendance_sheet</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="attendance_sheet"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Feuille de présence. Exemple: /uploads/attendance.pdf Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="created_by"                data-endpoint="POSTapi-v1-events--uuid--reports"
               value="17"
               data-component="body">
    <br>
<p>ID de l'utilisateur créateur. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-evenements-gestion-des-rapports-obtenir-tous-les-rapports-dun-evenement-recupere-la-liste-paginee-des-rapports-pour-un-evenement-specifique">Gestion des rapports

Obtenir tous les rapports d&#039;un événement

Récupère la liste paginée des rapports pour un événement spécifique.</h2>
                                                    <h2 id="administration-evenements-GETapi-v1-events--uuid--reports">GET api/v1/events/{uuid}/reports</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-events--uuid--reports">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports?per_page=17&amp;sort_by=consequatur&amp;sort_order=consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports"
);

const params = {
    "per_page": "17",
    "sort_by": "consequatur",
    "sort_order": "consequatur",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-events--uuid--reports">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des rapports&quot;,
    &quot;data&quot;: {
        &quot;data&quot;: [
            {
                &quot;id&quot;: 1,
                &quot;event_id&quot;: 1,
                &quot;summary&quot;: &quot;R&eacute;union productive&quot;,
                &quot;agenda_items&quot;: [
                    &quot;Point 1&quot;,
                    &quot;Point 2&quot;
                ],
                &quot;decisions&quot;: [
                    &quot;D&eacute;cision 1&quot;
                ],
                &quot;participants_list&quot;: [
                    1,
                    2
                ],
                &quot;satisfaction_rating&quot;: 4,
                &quot;feedback_summary&quot;: &quot;Retours positifs&quot;,
                &quot;follow_up_actions&quot;: [
                    &quot;Action 1&quot;
                ],
                &quot;tags&quot;: [
                    &quot;projet&quot;
                ],
                &quot;document_path&quot;: &quot;/uploads/report.pdf&quot;,
                &quot;attendance_sheet&quot;: &quot;/uploads/attendance.pdf&quot;,
                &quot;created_by&quot;: 1,
                &quot;created_at&quot;: &quot;2025-08-12T09:10:00Z&quot;,
                &quot;updated_at&quot;: &quot;2025-08-12T09:10:00Z&quot;
            }
        ],
        &quot;links&quot;: {
            &quot;first&quot;: &quot;http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports?page=1&quot;,
            &quot;last&quot;: &quot;http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports?page=1&quot;,
            &quot;prev&quot;: null,
            &quot;next&quot;: null
        },
        &quot;meta&quot;: {
            &quot;current_page&quot;: 1,
            &quot;from&quot;: 1,
            &quot;last_page&quot;: 1,
            &quot;path&quot;: &quot;http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports&quot;,
            &quot;per_page&quot;: 10,
            &quot;to&quot;: 1,
            &quot;total&quot;: 1
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-events--uuid--reports" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-events--uuid--reports"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-events--uuid--reports"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-events--uuid--reports" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-events--uuid--reports">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-events--uuid--reports" data-method="GET"
      data-path="api/v1/events/{uuid}/reports"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-events--uuid--reports', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-events--uuid--reports"
                    onclick="tryItOut('GETapi-v1-events--uuid--reports');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-events--uuid--reports"
                    onclick="cancelTryOut('GETapi-v1-events--uuid--reports');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-events--uuid--reports"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/events/{uuid}/reports</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15 Example: <code>17</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_by"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="query">
    <br>
<p>Champ de tri. Valeurs possibles: created_at, updated_at. Par défaut: created_at Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort_order</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sort_order"                data-endpoint="GETapi-v1-events--uuid--reports"
               value="consequatur"
               data-component="query">
    <br>
<p>Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc Example: <code>consequatur</code></p>
            </div>
                </form>

                                <h2 id="administration-evenements-gestion-des-rapports-afficher-un-rapport-recupere-les-details-dun-rapport-specifique-par-son-id">Gestion des rapports

Afficher un rapport

Récupère les détails d&#039;un rapport spécifique par son ID.</h2>
                                                    <h2 id="administration-evenements-GETapi-v1-events--uuid--reports--id-">GET api/v1/events/{uuid}/reports/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-events--uuid--reports--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-events--uuid--reports--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;tails du rapport&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;event_id&quot;: 1,
        &quot;summary&quot;: &quot;R&eacute;union productive&quot;,
        &quot;agenda_items&quot;: [
            &quot;Point 1&quot;,
            &quot;Point 2&quot;
        ],
        &quot;decisions&quot;: [
            &quot;D&eacute;cision 1&quot;
        ],
        &quot;participants_list&quot;: [
            1,
            2
        ],
        &quot;satisfaction_rating&quot;: 4,
        &quot;feedback_summary&quot;: &quot;Retours positifs&quot;,
        &quot;follow_up_actions&quot;: [
            &quot;Action 1&quot;
        ],
        &quot;tags&quot;: [
            &quot;projet&quot;
        ],
        &quot;document_path&quot;: &quot;/uploads/report.pdf&quot;,
        &quot;attendance_sheet&quot;: &quot;/uploads/attendance.pdf&quot;,
        &quot;created_by&quot;: 1,
        &quot;created_at&quot;: &quot;2025-08-12T09:10:00Z&quot;,
        &quot;updated_at&quot;: &quot;2025-08-12T09:10:00Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Rapport non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-events--uuid--reports--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-events--uuid--reports--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-events--uuid--reports--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-events--uuid--reports--id-" data-method="GET"
      data-path="api/v1/events/{uuid}/reports/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-events--uuid--reports--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-events--uuid--reports--id-"
                    onclick="tryItOut('GETapi-v1-events--uuid--reports--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-events--uuid--reports--id-"
                    onclick="cancelTryOut('GETapi-v1-events--uuid--reports--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-events--uuid--reports--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/events/{uuid}/reports/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the report. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>report</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="report"                data-endpoint="GETapi-v1-events--uuid--reports--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID du rapport. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-evenements-gestion-des-rapports-mettre-a-jour-un-rapport-met-a-jour-les-informations-dun-rapport-existant-par-son-id">Gestion des rapports

Mettre à jour un rapport

Met à jour les informations d&#039;un rapport existant par son ID.</h2>
                                                    <h2 id="administration-evenements-PUTapi-v1-events--uuid--reports--id-">PUT api/v1/events/{uuid}/reports/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--uuid--reports--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"summary\": \"consequatur\",
    \"agenda_items\": \"consequatur\",
    \"decisions\": \"consequatur\",
    \"participants_list\": \"consequatur\",
    \"satisfaction_rating\": 17,
    \"feedback_summary\": \"consequatur\",
    \"follow_up_actions\": \"consequatur\",
    \"tags\": \"consequatur\",
    \"document_path\": \"consequatur\",
    \"attendance_sheet\": \"consequatur\",
    \"created_by\": 17
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "summary": "consequatur",
    "agenda_items": "consequatur",
    "decisions": "consequatur",
    "participants_list": "consequatur",
    "satisfaction_rating": 17,
    "feedback_summary": "consequatur",
    "follow_up_actions": "consequatur",
    "tags": "consequatur",
    "document_path": "consequatur",
    "attendance_sheet": "consequatur",
    "created_by": 17
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--reports--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ ... }</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ ... }</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{ ... }</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--reports--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--reports--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--reports--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--reports--id-" data-method="PUT"
      data-path="api/v1/events/{uuid}/reports/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--reports--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--reports--id-"
                    onclick="tryItOut('PUTapi-v1-events--uuid--reports--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--reports--id-"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--reports--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--reports--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/reports/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/events/{uuid}/reports/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the report. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>report</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="report"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID du rapport. Exemple: 1 Example: <code>17</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>summary</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="summary"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau résumé. Exemple: Réunion productive v2 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>agenda_items</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="agenda_items"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveaux points de l'ordre du jour. Exemple: [&quot;Point 1&quot;, &quot;Point 3&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>decisions</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="decisions"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelles décisions. Exemple: [&quot;Décision 2&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>participants_list</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="participants_list"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle liste des participants. Exemple: [1, 3] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>satisfaction_rating</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="satisfaction_rating"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvelle note de satisfaction (1-5). Exemple: 5 Example: <code>17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>feedback_summary</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="feedback_summary"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau résumé des retours. Exemple: Retours très positifs Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>follow_up_actions</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="follow_up_actions"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelles actions à suivre. Exemple: [&quot;Action 2&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>json</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="tags"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveaux tags. Exemple: [&quot;projet&quot;, &quot;urgence&quot;] Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>document_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="document_path"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouveau chemin du document. Exemple: /uploads/report_v2.pdf Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>attendance_sheet</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="attendance_sheet"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Nouvelle feuille de présence. Exemple: /uploads/attendance_v2.pdf Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>created_by</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="created_by"                data-endpoint="PUTapi-v1-events--uuid--reports--id-"
               value="17"
               data-component="body">
    <br>
<p>nullable Nouvel ID de l'utilisateur créateur. Exemple: 1 Example: <code>17</code></p>
        </div>
        </form>

                                <h2 id="administration-evenements-gestion-des-rapports-supprimer-un-rapport-supprime-un-rapport-specifique-par-son-id">Gestion des rapports

Supprimer un rapport

Supprime un rapport spécifique par son ID.</h2>
                                                    <h2 id="administration-evenements-DELETEapi-v1-events--uuid--reports--id-">DELETE api/v1/events/{uuid}/reports/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-events--uuid--reports--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-events--uuid--reports--id-">
            <blockquote>
            <p>Example response (204):</p>
        </blockquote>
                <pre>
<code>Empty response</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Non autoris&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Rapport non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-events--uuid--reports--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-events--uuid--reports--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-events--uuid--reports--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-events--uuid--reports--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-events--uuid--reports--id-" data-method="DELETE"
      data-path="api/v1/events/{uuid}/reports/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-events--uuid--reports--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-events--uuid--reports--id-"
                    onclick="tryItOut('DELETEapi-v1-events--uuid--reports--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-events--uuid--reports--id-"
                    onclick="cancelTryOut('DELETEapi-v1-events--uuid--reports--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-events--uuid--reports--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/events/{uuid}/reports/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the report. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>report</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="report"                data-endpoint="DELETEapi-v1-events--uuid--reports--id-"
               value="17"
               data-component="url">
    <br>
<p>L'ID du rapport. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                                <h2 id="administration-evenements-gestion-des-rapports-valider-un-rapport-permet-de-valider-un-rapport-devenement-par-son-id">Gestion des rapports

Valider un rapport

Permet de valider un rapport d&#039;événement par son ID.</h2>
                                                    <h2 id="administration-evenements-PUTapi-v1-events--uuid--reports--reportId--validate">PUT api/v1/events/{uuid}/reports/{reportId}/validate</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-events--uuid--reports--reportId--validate">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur/validate" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/reports/consequatur/validate"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--reports--reportId--validate">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Rapport valid&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 1,
        &quot;validated&quot;: true
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Rapport non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--reports--reportId--validate" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--reports--reportId--validate"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--reports--reportId--validate"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--reports--reportId--validate" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--reports--reportId--validate">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--reports--reportId--validate" data-method="PUT"
      data-path="api/v1/events/{uuid}/reports/{reportId}/validate"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--reports--reportId--validate', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--reports--reportId--validate"
                    onclick="tryItOut('PUTapi-v1-events--uuid--reports--reportId--validate');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--reports--reportId--validate"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--reports--reportId--validate');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--reports--reportId--validate"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/reports/{reportId}/validate</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>reportId</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="reportId"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="consequatur"
               data-component="url">
    <br>
<p>Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>event</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="event"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>report</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="report"                data-endpoint="PUTapi-v1-events--uuid--reports--reportId--validate"
               value="17"
               data-component="url">
    <br>
<p>L'ID du rapport. Exemple: 1 Example: <code>17</code></p>
            </div>
                    </form>

                <h1 id="authentification">Authentification</h1>

    <p>APIs pour la gestion de l'authentification</p>

                                <h2 id="authentification-POSTapi-login">Authentifier un utilisateur</h2>

<p>
</p>

<p>Authentifie un utilisateur et retourne un token d'accès JWT.</p>

<span id="example-requests-POSTapi-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\",
    \"password\": \"O[2UZ5ij-e\\/dl4m{o,\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com",
    "password": "O[2UZ5ij-e\/dl4m{o,"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-login">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Connexion r&eacute;ussie.&quot;,
    &quot;data&quot;: {
        &quot;access_token&quot;: &quot;eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...&quot;,
        &quot;token_type&quot;: &quot;Bearer&quot;,
        &quot;expires_in&quot;: 3600,
        &quot;user&quot;: {
            &quot;email&quot;: &quot;admin@inov360.com&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Email et/ou mot de passe incorrects.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue lors de la connexion.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-login" data-method="POST"
      data-path="api/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-login"
                    onclick="tryItOut('POSTapi-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-login"
                    onclick="cancelTryOut('POSTapi-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-login"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>L'adresse email de l'utilisateur. Exemple: admin@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-login"
               value="O[2UZ5ij-e/dl4m{o,"
               data-component="body">
    <br>
<p>Le mot de passe (min. 8 caractères). Exemple: Admin@2025 Example: <code>O[2UZ5ij-e/dl4m{o,</code></p>
        </div>
        </form>

                    <h2 id="authentification-POSTapi-logout">Déconnecter un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Ce point de terminaison permet de déconnecter un utilisateur authentifié en révoquant son token d'accès.</p>
<h3>Prérequis</h3>
<ul>
<li>L'utilisateur doit être authentifié avec un token JWT valide.</li>
</ul>

<span id="example-requests-POSTapi-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/logout" \
    --header "Authorization: required Token JWT pour l\&amp;#039;authentification. Exemple: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9..." \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/logout"
);

const headers = {
    "Authorization": "required Token JWT pour l&amp;#039;authentification. Exemple: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-logout">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;D&eacute;connexion r&eacute;ussie.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non authentifi&eacute;.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Une erreur est survenue lors de la d&eacute;connexion.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-logout" data-method="POST"
      data-path="api/logout"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-logout"
                    onclick="tryItOut('POSTapi-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-logout"
                    onclick="cancelTryOut('POSTapi-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-logout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-logout"
               value="required Token JWT pour l'authentification. Exemple: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9..."
               data-component="header">
    <br>
<p>Example: <code>required Token JWT pour l'authentification. Exemple: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-email-verify--id---hash-">GET api/email/verify/{id}/{hash}</h2>

<p>
</p>



<span id="example-requests-GETapi-email-verify--id---hash-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/email/verify/consequatur/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/email/verify/consequatur/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-email-verify--id---hash-">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-ratelimit-limit: 60
x-ratelimit-remaining: 59
x-content-type-options: nosniff
x-frame-options: DENY
content-security-policy: default-src &#039;self&#039;;script-src &#039;self&#039;;style-src &#039;self&#039;;img-src &#039;self&#039; data: https://bpt001.s3.eu-central-003.backblazeb2.com;font-src &#039;self&#039;;connect-src &#039;self&#039;;frame-ancestors &#039;self&#039;;form-action &#039;self&#039;;object-src &#039;none&#039;;base-uri &#039;self&#039;;
vary: Origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Une erreur interne est survenue. Veuillez r&eacute;essayer.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-email-verify--id---hash-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-email-verify--id---hash-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-email-verify--id---hash-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-email-verify--id---hash-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-email-verify--id---hash-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-email-verify--id---hash-" data-method="GET"
      data-path="api/email/verify/{id}/{hash}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-email-verify--id---hash-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-email-verify--id---hash-"
                    onclick="tryItOut('GETapi-email-verify--id---hash-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-email-verify--id---hash-"
                    onclick="cancelTryOut('GETapi-email-verify--id---hash-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-email-verify--id---hash-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/email/verify/{id}/{hash}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-email-verify--id---hash-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the verify. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hash</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hash"                data-endpoint="GETapi-email-verify--id---hash-"
               value="consequatur"
               data-component="url">
    <br>
<p>Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-email-resend">POST api/email/resend</h2>

<p>
</p>



<span id="example-requests-POSTapi-email-resend">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/email/resend" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/email/resend"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-email-resend">
</span>
<span id="execution-results-POSTapi-email-resend" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-email-resend"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-email-resend"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-email-resend" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-email-resend">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-email-resend" data-method="POST"
      data-path="api/email/resend"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-email-resend', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-email-resend"
                    onclick="tryItOut('POSTapi-email-resend');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-email-resend"
                    onclick="cancelTryOut('POSTapi-email-resend');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-email-resend"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/email/resend</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-email-resend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-email-resend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-PUTapi-v1-announces--uuid--enable">PUT api/v1/announces/{uuid}/enable</h2>

<p>
</p>



<span id="example-requests-PUTapi-v1-announces--uuid--enable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/enable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/announces/66529e01-d113-3473-8d6f-9e11e09332ea/enable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-announces--uuid--enable">
</span>
<span id="execution-results-PUTapi-v1-announces--uuid--enable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-announces--uuid--enable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-announces--uuid--enable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-announces--uuid--enable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-announces--uuid--enable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-announces--uuid--enable" data-method="PUT"
      data-path="api/v1/announces/{uuid}/enable"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-announces--uuid--enable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-announces--uuid--enable"
                    onclick="tryItOut('PUTapi-v1-announces--uuid--enable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-announces--uuid--enable"
                    onclick="cancelTryOut('PUTapi-v1-announces--uuid--enable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-announces--uuid--enable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/announces/{uuid}/enable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-announces--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-announces--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-announces--uuid--enable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-v1-events--uuid--enable">Activer un événement</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Active un événement en mettant is_active à true.</p>

<span id="example-requests-PUTapi-v1-events--uuid--enable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/enable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/events/66529e01-d113-3473-8d6f-9e11e09332ea/enable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-events--uuid--enable">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement activ&eacute; avec succ&egrave;s&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;is_active&quot;: true
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;&Eacute;v&eacute;nement non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-events--uuid--enable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-events--uuid--enable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-events--uuid--enable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-events--uuid--enable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-events--uuid--enable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-events--uuid--enable" data-method="PUT"
      data-path="api/v1/events/{uuid}/enable"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-events--uuid--enable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-events--uuid--enable"
                    onclick="tryItOut('PUTapi-v1-events--uuid--enable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-events--uuid--enable"
                    onclick="cancelTryOut('PUTapi-v1-events--uuid--enable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-events--uuid--enable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/events/{uuid}/enable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-events--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-events--uuid--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="PUTapi-v1-events--uuid--enable"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="url">
    <br>
<p>L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">PUT api/v1/discussions/{discussion}/messages/{message}/mark-as-read</h2>

<p>
</p>



<span id="example-requests-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/mark-as-read" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/mark-as-read"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">
</span>
<span id="execution-results-PUTapi-v1-discussions--discussion--messages--message--mark-as-read" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--discussion--messages--message--mark-as-read"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--discussion--messages--message--mark-as-read" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--discussion--messages--message--mark-as-read">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--discussion--messages--message--mark-as-read" data-method="PUT"
      data-path="api/v1/discussions/{discussion}/messages/{message}/mark-as-read"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--discussion--messages--message--mark-as-read', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
                    onclick="tryItOut('PUTapi-v1-discussions--discussion--messages--message--mark-as-read');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
                    onclick="cancelTryOut('PUTapi-v1-discussions--discussion--messages--message--mark-as-read');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{discussion}/messages/{message}/mark-as-read</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
               value="consequatur"
               data-component="url">
    <br>
<p>The discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--mark-as-read"
               value="consequatur"
               data-component="url">
    <br>
<p>The message. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-v1-discussions--discussion--messages--message--disable">PUT api/v1/discussions/{discussion}/messages/{message}/disable</h2>

<p>
</p>



<span id="example-requests-PUTapi-v1-discussions--discussion--messages--message--disable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/disable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/disable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--discussion--messages--message--disable">
</span>
<span id="execution-results-PUTapi-v1-discussions--discussion--messages--message--disable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--discussion--messages--message--disable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--discussion--messages--message--disable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--discussion--messages--message--disable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--discussion--messages--message--disable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--discussion--messages--message--disable" data-method="PUT"
      data-path="api/v1/discussions/{discussion}/messages/{message}/disable"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--discussion--messages--message--disable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--discussion--messages--message--disable"
                    onclick="tryItOut('PUTapi-v1-discussions--discussion--messages--message--disable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--discussion--messages--message--disable"
                    onclick="cancelTryOut('PUTapi-v1-discussions--discussion--messages--message--disable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--discussion--messages--message--disable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{discussion}/messages/{message}/disable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--disable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--disable"
               value="consequatur"
               data-component="url">
    <br>
<p>The discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--disable"
               value="consequatur"
               data-component="url">
    <br>
<p>The message. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-v1-discussions--discussion--messages--message--enable">PUT api/v1/discussions/{discussion}/messages/{message}/enable</h2>

<p>
</p>



<span id="example-requests-PUTapi-v1-discussions--discussion--messages--message--enable">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/enable" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/messages/consequatur/enable"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-discussions--discussion--messages--message--enable">
</span>
<span id="execution-results-PUTapi-v1-discussions--discussion--messages--message--enable" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-discussions--discussion--messages--message--enable"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-discussions--discussion--messages--message--enable"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-discussions--discussion--messages--message--enable" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-discussions--discussion--messages--message--enable">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-discussions--discussion--messages--message--enable" data-method="PUT"
      data-path="api/v1/discussions/{discussion}/messages/{message}/enable"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-discussions--discussion--messages--message--enable', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-discussions--discussion--messages--message--enable"
                    onclick="tryItOut('PUTapi-v1-discussions--discussion--messages--message--enable');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-discussions--discussion--messages--message--enable"
                    onclick="cancelTryOut('PUTapi-v1-discussions--discussion--messages--message--enable');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-discussions--discussion--messages--message--enable"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/discussions/{discussion}/messages/{message}/enable</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--enable"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--enable"
               value="consequatur"
               data-component="url">
    <br>
<p>The discussion. Example: <code>consequatur</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="PUTapi-v1-discussions--discussion--messages--message--enable"
               value="consequatur"
               data-component="url">
    <br>
<p>The message. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-discussions--discussion--unread-messages">GET api/v1/discussions/{discussion}/unread-messages</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-discussions--discussion--unread-messages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/discussions/consequatur/unread-messages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/discussions/consequatur/unread-messages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-discussions--discussion--unread-messages">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-content-type-options: nosniff
x-frame-options: DENY
content-security-policy: default-src &#039;self&#039;;script-src &#039;self&#039;;style-src &#039;self&#039;;img-src &#039;self&#039; data: https://bpt001.s3.eu-central-003.backblazeb2.com;font-src &#039;self&#039;;connect-src &#039;self&#039;;frame-ancestors &#039;self&#039;;form-action &#039;self&#039;;object-src &#039;none&#039;;base-uri &#039;self&#039;;
vary: Origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Une erreur interne est survenue. Veuillez r&eacute;essayer.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-discussions--discussion--unread-messages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-discussions--discussion--unread-messages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-discussions--discussion--unread-messages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-discussions--discussion--unread-messages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-discussions--discussion--unread-messages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-discussions--discussion--unread-messages" data-method="GET"
      data-path="api/v1/discussions/{discussion}/unread-messages"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-discussions--discussion--unread-messages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-discussions--discussion--unread-messages"
                    onclick="tryItOut('GETapi-v1-discussions--discussion--unread-messages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-discussions--discussion--unread-messages"
                    onclick="cancelTryOut('GETapi-v1-discussions--discussion--unread-messages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-discussions--discussion--unread-messages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/discussions/{discussion}/unread-messages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-discussions--discussion--unread-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-discussions--discussion--unread-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>discussion</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="discussion"                data-endpoint="GETapi-v1-discussions--discussion--unread-messages"
               value="consequatur"
               data-component="url">
    <br>
<p>The discussion. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-messages">GET api/v1/messages</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-messages">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/messages" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/messages"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-messages">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-content-type-options: nosniff
x-frame-options: DENY
content-security-policy: default-src &#039;self&#039;;script-src &#039;self&#039;;style-src &#039;self&#039;;img-src &#039;self&#039; data: https://bpt001.s3.eu-central-003.backblazeb2.com;font-src &#039;self&#039;;connect-src &#039;self&#039;;frame-ancestors &#039;self&#039;;form-action &#039;self&#039;;object-src &#039;none&#039;;base-uri &#039;self&#039;;
vary: Origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Une erreur interne est survenue. Veuillez r&eacute;essayer.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-messages" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-messages"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-messages"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-messages" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-messages">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-messages" data-method="GET"
      data-path="api/v1/messages"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-messages', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-messages"
                    onclick="tryItOut('GETapi-v1-messages');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-messages"
                    onclick="cancelTryOut('GETapi-v1-messages');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-messages"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/messages</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-messages"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="gestion-des-utilisateurs">Gestion des utilisateurs</h1>

    <p>Ces points de terminaisons permettent de gérer les utilisateurs de l'application.</p>

                                <h2 id="gestion-des-utilisateurs-POSTapi-forgot-password">Demande de réinitialisation du mot de passe</h2>

<p>
</p>

<p>Permet à un utilisateur de demander la réinitialisation de son mot de passe.</p>

<span id="example-requests-POSTapi-forgot-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/forgot-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/forgot-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-forgot-password">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Demande de r&eacute;initialisation de votre mot de passe envoy&eacute;e avec succ&egrave;s.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-forgot-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-forgot-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-forgot-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-forgot-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-forgot-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-forgot-password" data-method="POST"
      data-path="api/forgot-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-forgot-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-forgot-password"
                    onclick="tryItOut('POSTapi-forgot-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-forgot-password"
                    onclick="cancelTryOut('POSTapi-forgot-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-forgot-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/forgot-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-forgot-password"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>L'email de l'utilisateur. Exemple: user@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
        </form>

                    <h2 id="gestion-des-utilisateurs-POSTapi-change-password">Définir le mot de passe</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Permet à l'utilisateur de définir son propre mot de passe.</p>

<span id="example-requests-POSTapi-change-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/change-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"current_password\": \"consequatur\",
    \"new_password\": \"consequatur\",
    \"uuid\": \"66529e01-d113-3473-8d6f-9e11e09332ea\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/change-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "current_password": "consequatur",
    "new_password": "consequatur",
    "uuid": "66529e01-d113-3473-8d6f-9e11e09332ea"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-change-password">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Mot de passe mis &agrave; jour avec succ&egrave;s.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Le mot de passe actuel est incorrect.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-change-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-change-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-change-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-change-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-change-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-change-password" data-method="POST"
      data-path="api/change-password"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-change-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-change-password"
                    onclick="tryItOut('POSTapi-change-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-change-password"
                    onclick="cancelTryOut('POSTapi-change-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-change-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/change-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>current_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="current_password"                data-endpoint="POSTapi-change-password"
               value="consequatur"
               data-component="body">
    <br>
<p>Le mot de passe actuel. Exemple: Admin@2025 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>new_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="new_password"                data-endpoint="POSTapi-change-password"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nouveau mot de passe (min. 8 caractères). Exemple: NewPass@2025 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="POSTapi-change-password"
               value="66529e01-d113-3473-8d6f-9e11e09332ea"
               data-component="body">
    <br>
<p>L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>66529e01-d113-3473-8d6f-9e11e09332ea</code></p>
        </div>
        </form>

                    <h2 id="gestion-des-utilisateurs-GETapi-v1-users-me">Obtenir le profil de l&#039;utilisateur connecté</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Récupère les informations de l'utilisateur actuellement authentifié.</p>

<span id="example-requests-GETapi-v1-users-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/users/me" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/users/me"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-users-me">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Profil utilisateur.&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;email&quot;: &quot;admin@inov360.com&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non authentifi&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-users-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-users-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-users-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-users-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-users-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-users-me" data-method="GET"
      data-path="api/v1/users/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-users-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-users-me"
                    onclick="tryItOut('GETapi-v1-users-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-users-me"
                    onclick="cancelTryOut('GETapi-v1-users-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-users-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/users/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="gestion-des-utilisateurs-GETapi-v1-admin-users-me">Obtenir le profil de l&#039;utilisateur connecté</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Récupère les informations de l'utilisateur actuellement authentifié.</p>

<span id="example-requests-GETapi-v1-admin-users-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/users/me" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users/me"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-users-me">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Profil utilisateur.&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;email&quot;: &quot;admin@inov360.com&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non authentifi&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-users-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-users-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-users-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-users-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-users-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-users-me" data-method="GET"
      data-path="api/v1/admin/users/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-users-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-users-me"
                    onclick="tryItOut('GETapi-v1-admin-users-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-users-me"
                    onclick="cancelTryOut('GETapi-v1-admin-users-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-users-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/users/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-users-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="gestion-des-utilisateurs-GETapi-v1-admin-users--user_uuid-">Obtenir le détail d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Récupère les détails d'un utilisateur spécifique par son UUID.</p>

<span id="example-requests-GETapi-v1-admin-users--user_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-users--user_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Utilisateur trouv&eacute;.&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;last_name&quot;: &quot;Admin&quot;,
        &quot;first_name&quot;: &quot;System&quot;,
        &quot;email&quot;: &quot;admin@inov360.com&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-users--user_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-users--user_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-users--user_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-users--user_uuid-" data-method="GET"
      data-path="api/v1/admin/users/{user_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-users--user_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-users--user_uuid-"
                    onclick="tryItOut('GETapi-v1-admin-users--user_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-users--user_uuid-"
                    onclick="cancelTryOut('GETapi-v1-admin-users--user_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-users--user_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/users/{user_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user_uuid"                data-endpoint="GETapi-v1-admin-users--user_uuid-"
               value="2603e409-5607-4ac4-979e-76980a2df2f5"
               data-component="url">
    <br>
<p>Example: <code>2603e409-5607-4ac4-979e-76980a2df2f5</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user"                data-endpoint="GETapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="gestion-des-utilisateurs-PUTapi-v1-admin-users--user_uuid-">Mettre à jour un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Met à jour les informations d'un utilisateur existant.</p>

<span id="example-requests-PUTapi-v1-admin-users--user_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"last_name\": \"consequatur\",
    \"first_name\": \"consequatur\",
    \"phone\": \"consequatur\",
    \"birthday\": \"2082-12-11\",
    \"email\": \"qkunze@example.com\",
    \"department_uuid\": \"consequatur\",
    \"roles\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "last_name": "consequatur",
    "first_name": "consequatur",
    "phone": "consequatur",
    "birthday": "2082-12-11",
    "email": "qkunze@example.com",
    "department_uuid": "consequatur",
    "roles": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-users--user_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Utilisateur mis &agrave; jour avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;last_name&quot;: &quot;AdminUpdated&quot;,
        &quot;first_name&quot;: &quot;SystemUpdated&quot;,
        &quot;email&quot;: &quot;admin.updated@inov360.com&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-users--user_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-users--user_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-users--user_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-users--user_uuid-" data-method="PUT"
      data-path="api/v1/admin/users/{user_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-users--user_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-users--user_uuid-"
                    onclick="tryItOut('PUTapi-v1-admin-users--user_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-users--user_uuid-"
                    onclick="cancelTryOut('PUTapi-v1-admin-users--user_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-users--user_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/users/{user_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user_uuid"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="2603e409-5607-4ac4-979e-76980a2df2f5"
               data-component="url">
    <br>
<p>Example: <code>2603e409-5607-4ac4-979e-76980a2df2f5</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>last_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="last_name"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau nom. Exemple: AdminUpdated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>first_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="first_name"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau prénom. Exemple: SystemUpdated Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable Le nouveau numéro de téléphone. Exemple: +0987654321 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>birthday</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="birthday"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="2082-12-11"
               data-component="body">
    <br>
<p>validation.before validation.after. Example: <code>2082-12-11</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>nullable Le nouvel email. Exemple: admin.updated@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="body">
    <br>
<p>Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email_verified_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="email_verified_at"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>roles</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="roles[0]"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               data-component="body">
        <input type="text" style="display: none"
               name="roles[1]"                data-endpoint="PUTapi-v1-admin-users--user_uuid-"
               data-component="body">
    <br>
<p>nullable Les nouveaux rôles. Exemple: [&quot;admin&quot;]</p>
        </div>
        </form>

                    <h2 id="gestion-des-utilisateurs-DELETEapi-v1-admin-users--user_uuid-">Supprimer un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Supprime un utilisateur et ses données associées.</p>

<span id="example-requests-DELETEapi-v1-admin-users--user_uuid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users/2603e409-5607-4ac4-979e-76980a2df2f5"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-users--user_uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Utilisateur supprim&eacute; avec succ&egrave;s.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-users--user_uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-users--user_uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-users--user_uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-users--user_uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-users--user_uuid-" data-method="DELETE"
      data-path="api/v1/admin/users/{user_uuid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-users--user_uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-users--user_uuid-"
                    onclick="tryItOut('DELETEapi-v1-admin-users--user_uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-users--user_uuid-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-users--user_uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-users--user_uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/users/{user_uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-users--user_uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user_uuid"                data-endpoint="DELETEapi-v1-admin-users--user_uuid-"
               value="2603e409-5607-4ac4-979e-76980a2df2f5"
               data-component="url">
    <br>
<p>Example: <code>2603e409-5607-4ac4-979e-76980a2df2f5</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="user"                data-endpoint="DELETEapi-v1-admin-users--user_uuid-"
               value="consequatur"
               data-component="url">
    <br>
<p>L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000 Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="gestion-des-utilisateurs-GETapi-v1-admin-users">Obtenir tous les utilisateurs</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Récupère la liste de tous les utilisateurs avec leurs rôles et informations associées.</p>

<span id="example-requests-GETapi-v1-admin-users">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/users?search=consequatur&amp;per_page=17" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users"
);

const params = {
    "search": "consequatur",
    "per_page": "17",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-users">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Liste des utilisateurs.&quot;,
    &quot;data&quot;: [
        {
            &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
            &quot;last_name&quot;: &quot;Admin&quot;,
            &quot;first_name&quot;: &quot;System&quot;,
            &quot;email&quot;: &quot;admin@inov360.com&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-users" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-users"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-users"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-users" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-users">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-users" data-method="GET"
      data-path="api/v1/admin/users"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-users', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-users"
                    onclick="tryItOut('GETapi-v1-admin-users');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-users"
                    onclick="cancelTryOut('GETapi-v1-admin-users');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-users"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/users</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-admin-users"
               value="consequatur"
               data-component="query">
    <br>
<p>Recherche par nom, prénom ou email. Exemple: admin Example: <code>consequatur</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-admin-users"
               value="17"
               data-component="query">
    <br>
<p>Nombre d'utilisateurs par page. Exemple: 10 Example: <code>17</code></p>
            </div>
                </form>

                    <h2 id="gestion-des-utilisateurs-POSTapi-v1-admin-users">Ajouter un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Crée un nouvel utilisateur avec un mot de passe temporaire et attribue des rôles.</p>

<span id="example-requests-POSTapi-v1-admin-users">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/users" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"last_name\": \"consequatur\",
    \"first_name\": \"consequatur\",
    \"phone\": \"consequatur\",
    \"birthday\": \"consequatur\",
    \"email\": \"qkunze@example.com\",
    \"department_uuid\": \"consequatur\",
    \"roles\": [
        \"consequatur\"
    ],
    \"matricule\": \"mqeopfuudtdsufvyvddqa\",
    \"cnss_number\": \"mniihfqcoynlazghdtqtq\",
    \"ifu\": \"xbajwbpilpmufinllwloa\",
    \"marital_status\": \"married\",
    \"sex\": \"F\",
    \"address\": \"consequatur\",
    \"seniority\": \"2025-08-20T10:22:48\",
    \"picture_path\": \"mqeopfuudtdsufvyvddqa\",
    \"nationality\": \"mniihfqcoynlazghdtqtq\",
    \"contact_person\": \"xbajwbpilpmufinllwloa\",
    \"active\": false,
    \"system_access\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/users"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "last_name": "consequatur",
    "first_name": "consequatur",
    "phone": "consequatur",
    "birthday": "consequatur",
    "email": "qkunze@example.com",
    "department_uuid": "consequatur",
    "roles": [
        "consequatur"
    ],
    "matricule": "mqeopfuudtdsufvyvddqa",
    "cnss_number": "mniihfqcoynlazghdtqtq",
    "ifu": "xbajwbpilpmufinllwloa",
    "marital_status": "married",
    "sex": "F",
    "address": "consequatur",
    "seniority": "2025-08-20T10:22:48",
    "picture_path": "mqeopfuudtdsufvyvddqa",
    "nationality": "mniihfqcoynlazghdtqtq",
    "contact_person": "xbajwbpilpmufinllwloa",
    "active": false,
    "system_access": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-users">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Utilisateur cr&eacute;&eacute; avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;uuid&quot;: &quot;550e8400-e29b-41d4-a716-446655440000&quot;,
        &quot;last_name&quot;: &quot;Admin&quot;,
        &quot;first_name&quot;: &quot;System&quot;,
        &quot;email&quot;: &quot;user@inov360.com&quot;,
        &quot;temp_pwd&quot;: &quot;X7k9pLm2&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (422):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Cette adresse mail est d&eacute;j&agrave; utilis&eacute;e.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-users" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-users"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-users"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-users" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-users">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-users" data-method="POST"
      data-path="api/v1/admin/users"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-users', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-users"
                    onclick="tryItOut('POSTapi-v1-admin-users');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-users"
                    onclick="cancelTryOut('POSTapi-v1-admin-users');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-users"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/users</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>last_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="last_name"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>Le nom de l'utilisateur. Exemple: Admin Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>first_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="first_name"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>Le prénom de l'utilisateur. Exemple: System Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>Le numéro de téléphone. Exemple: +1234567890 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>birthday</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="birthday"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>nullable La date de naissance. Exemple: 1990-01-01 Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-admin-users"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>L'email de l'utilisateur. Exemple: user@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>department_uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="department_uuid"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>roles</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="roles[0]"                data-endpoint="POSTapi-v1-admin-users"
               data-component="body">
        <input type="text" style="display: none"
               name="roles[1]"                data-endpoint="POSTapi-v1-admin-users"
               data-component="body">
    <br>
<p>Les rôles à attribuer. Exemple: [&quot;admin&quot;, &quot;seller&quot;]</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email_verified_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="email_verified_at"                data-endpoint="POSTapi-v1-admin-users"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>matricule</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="matricule"                data-endpoint="POSTapi-v1-admin-users"
               value="mqeopfuudtdsufvyvddqa"
               data-component="body">
    <br>
<p>validation.max. Example: <code>mqeopfuudtdsufvyvddqa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cnss_number</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cnss_number"                data-endpoint="POSTapi-v1-admin-users"
               value="mniihfqcoynlazghdtqtq"
               data-component="body">
    <br>
<p>validation.max. Example: <code>mniihfqcoynlazghdtqtq</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ifu</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ifu"                data-endpoint="POSTapi-v1-admin-users"
               value="xbajwbpilpmufinllwloa"
               data-component="body">
    <br>
<p>validation.max. Example: <code>xbajwbpilpmufinllwloa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>marital_status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="marital_status"                data-endpoint="POSTapi-v1-admin-users"
               value="married"
               data-component="body">
    <br>
<p>Example: <code>married</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>single</code></li> <li><code>married</code></li> <li><code>divorced</code></li> <li><code>widowed</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>sex</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="sex"                data-endpoint="POSTapi-v1-admin-users"
               value="F"
               data-component="body">
    <br>
<p>Example: <code>F</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>M</code></li> <li><code>F</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>address</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="address"                data-endpoint="POSTapi-v1-admin-users"
               value="consequatur"
               data-component="body">
    <br>
<p>Example: <code>consequatur</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>seniority</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="seniority"                data-endpoint="POSTapi-v1-admin-users"
               value="2025-08-20T10:22:48"
               data-component="body">
    <br>
<p>validation.date. Example: <code>2025-08-20T10:22:48</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>picture_path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="picture_path"                data-endpoint="POSTapi-v1-admin-users"
               value="mqeopfuudtdsufvyvddqa"
               data-component="body">
    <br>
<p>validation.max. Example: <code>mqeopfuudtdsufvyvddqa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nationality</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="nationality"                data-endpoint="POSTapi-v1-admin-users"
               value="mniihfqcoynlazghdtqtq"
               data-component="body">
    <br>
<p>validation.max. Example: <code>mniihfqcoynlazghdtqtq</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>contact_person</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="contact_person"                data-endpoint="POSTapi-v1-admin-users"
               value="xbajwbpilpmufinllwloa"
               data-component="body">
    <br>
<p>validation.max. Example: <code>xbajwbpilpmufinllwloa</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-admin-users" style="display: none">
            <input type="radio" name="active"
                   value="true"
                   data-endpoint="POSTapi-v1-admin-users"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-admin-users" style="display: none">
            <input type="radio" name="active"
                   value="false"
                   data-endpoint="POSTapi-v1-admin-users"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>system_access</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-v1-admin-users" style="display: none">
            <input type="radio" name="system_access"
                   value="true"
                   data-endpoint="POSTapi-v1-admin-users"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-v1-admin-users" style="display: none">
            <input type="radio" name="system_access"
                   value="false"
                   data-endpoint="POSTapi-v1-admin-users"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="gestion-des-utilisateurs-POSTapi-v1-admin-reset-password">Réinitialiser le mot de passe d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Permet à un administrateur de réinitialiser le mot de passe d'un utilisateur.</p>

<span id="example-requests-POSTapi-v1-admin-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"qkunze@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "qkunze@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-reset-password">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Mot de passe utilisateur r&eacute;initialis&eacute; avec succ&egrave;s.&quot;,
    &quot;data&quot;: {
        &quot;temp_password&quot;: &quot;X7k9pLm2&quot;,
        &quot;email&quot;: &quot;user@inov360.com&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Utilisateur non trouv&eacute;.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-admin-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-reset-password" data-method="POST"
      data-path="api/v1/admin/reset-password"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-reset-password"
                    onclick="tryItOut('POSTapi-v1-admin-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-reset-password"
                    onclick="cancelTryOut('POSTapi-v1-admin-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-admin-reset-password"
               value="qkunze@example.com"
               data-component="body">
    <br>
<p>L'email de l'utilisateur. Exemple: user@inov360.com Example: <code>qkunze@example.com</code></p>
        </div>
        </form>

                <h1 id="roles-and-permissions">Roles and Permissions</h1>

    <p>Ces points de terminaisons permettent de gérer les roles and permissions.</p>

                                <h2 id="roles-and-permissions-GETapi-v1-admin-roles--id-">Obtenir le détail d&#039;un rôle</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Ce point de terminaison permet d'avoir le détail d'un rôle.</p>

<span id="example-requests-GETapi-v1-admin-roles--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/roles/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/roles/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-roles--id-">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-content-type-options: nosniff
x-frame-options: DENY
content-security-policy: default-src &#039;self&#039;;script-src &#039;self&#039;;style-src &#039;self&#039;;img-src &#039;self&#039; data: https://bpt001.s3.eu-central-003.backblazeb2.com;font-src &#039;self&#039;;connect-src &#039;self&#039;;frame-ancestors &#039;self&#039;;form-action &#039;self&#039;;object-src &#039;none&#039;;base-uri &#039;self&#039;;
vary: Origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Une erreur interne est survenue. Veuillez r&eacute;essayer.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-roles--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-roles--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-roles--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-roles--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-roles--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-roles--id-" data-method="GET"
      data-path="api/v1/admin/roles/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-roles--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-roles--id-"
                    onclick="tryItOut('GETapi-v1-admin-roles--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-roles--id-"
                    onclick="cancelTryOut('GETapi-v1-admin-roles--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-roles--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/roles/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-admin-roles--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="roles-and-permissions-PUTapi-v1-admin-roles--id-">Obtenir la mise à jour d&#039;une permission</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Ce point de terminaison permet de mettre à jour les informations d'un rôle.</p>

<span id="example-requests-PUTapi-v1-admin-roles--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://127.0.0.1:8000/api/v1/admin/roles/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"label\": \"vmqeopfuudtdsufvyvddq\",
    \"guard_name\": \"amniihfqc\",
    \"permissions\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/roles/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "label": "vmqeopfuudtdsufvyvddq",
    "guard_name": "amniihfqc",
    "permissions": [
        "consequatur"
    ]
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-admin-roles--id-">
</span>
<span id="execution-results-PUTapi-v1-admin-roles--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-admin-roles--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-admin-roles--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-admin-roles--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-admin-roles--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-admin-roles--id-" data-method="PUT"
      data-path="api/v1/admin/roles/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-admin-roles--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-admin-roles--id-"
                    onclick="tryItOut('PUTapi-v1-admin-roles--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-admin-roles--id-"
                    onclick="cancelTryOut('PUTapi-v1-admin-roles--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-admin-roles--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/admin/roles/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="PUTapi-v1-admin-roles--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>consequatur</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>label</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="label"                data-endpoint="PUTapi-v1-admin-roles--id-"
               value="vmqeopfuudtdsufvyvddq"
               data-component="body">
    <br>
<p>validation.max. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>guard_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="guard_name"                data-endpoint="PUTapi-v1-admin-roles--id-"
               value="amniihfqc"
               data-component="body">
    <br>
<p>validation.max. Example: <code>amniihfqc</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>permissions</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="permissions[0]"                data-endpoint="PUTapi-v1-admin-roles--id-"
               data-component="body">
        <input type="text" style="display: none"
               name="permissions[1]"                data-endpoint="PUTapi-v1-admin-roles--id-"
               data-component="body">
    <br>
<p>The <code>name</code> of an existing record in the permissions table.</p>
        </div>
        </form>

                    <h2 id="roles-and-permissions-DELETEapi-v1-admin-roles--id-">Obtenir la suppression d&#039;un rôle</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Ce point de terminaison permet de supprimer un rôle.</p>

<span id="example-requests-DELETEapi-v1-admin-roles--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://127.0.0.1:8000/api/v1/admin/roles/consequatur" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/roles/consequatur"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-admin-roles--id-">
</span>
<span id="execution-results-DELETEapi-v1-admin-roles--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-admin-roles--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-admin-roles--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-admin-roles--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-admin-roles--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-admin-roles--id-" data-method="DELETE"
      data-path="api/v1/admin/roles/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-admin-roles--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-admin-roles--id-"
                    onclick="tryItOut('DELETEapi-v1-admin-roles--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-admin-roles--id-"
                    onclick="cancelTryOut('DELETEapi-v1-admin-roles--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-admin-roles--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/admin/roles/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-admin-roles--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="DELETEapi-v1-admin-roles--id-"
               value="consequatur"
               data-component="url">
    <br>
<p>The ID of the role. Example: <code>consequatur</code></p>
            </div>
                    </form>

                    <h2 id="roles-and-permissions-GETapi-v1-admin-roles">Obtenir tous les rôles</h2>

<p>
</p>

<p>Ce point de terminaison permet d'accéder à la liste des roles</p>

<span id="example-requests-GETapi-v1-admin-roles">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://127.0.0.1:8000/api/v1/admin/roles" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/roles"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-admin-roles">
            <blockquote>
            <p>Example response (500):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
x-content-type-options: nosniff
x-frame-options: DENY
content-security-policy: default-src &#039;self&#039;;script-src &#039;self&#039;;style-src &#039;self&#039;;img-src &#039;self&#039; data: https://bpt001.s3.eu-central-003.backblazeb2.com;font-src &#039;self&#039;;connect-src &#039;self&#039;;frame-ancestors &#039;self&#039;;form-action &#039;self&#039;;object-src &#039;none&#039;;base-uri &#039;self&#039;;
vary: Origin
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Une erreur interne est survenue. Veuillez r&eacute;essayer.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-admin-roles" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-admin-roles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-admin-roles"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-admin-roles" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-admin-roles">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-admin-roles" data-method="GET"
      data-path="api/v1/admin/roles"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-admin-roles', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-admin-roles"
                    onclick="tryItOut('GETapi-v1-admin-roles');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-admin-roles"
                    onclick="cancelTryOut('GETapi-v1-admin-roles');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-admin-roles"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/admin/roles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-admin-roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-admin-roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="roles-and-permissions-POSTapi-v1-admin-roles">Ajouter un rôle</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Ce point de terminaison permet d'ajouter un rôle.</p>

<span id="example-requests-POSTapi-v1-admin-roles">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://127.0.0.1:8000/api/v1/admin/roles" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"label\": \"vmqeopfuudtdsufvyvddq\",
    \"guard_name\": \"amniihfqc\",
    \"permissions\": [
        \"consequatur\"
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://127.0.0.1:8000/api/v1/admin/roles"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "label": "vmqeopfuudtdsufvyvddq",
    "guard_name": "amniihfqc",
    "permissions": [
        "consequatur"
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-admin-roles">
</span>
<span id="execution-results-POSTapi-v1-admin-roles" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-admin-roles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-admin-roles"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-admin-roles" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-admin-roles">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-admin-roles" data-method="POST"
      data-path="api/v1/admin/roles"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-admin-roles', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-admin-roles"
                    onclick="tryItOut('POSTapi-v1-admin-roles');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-admin-roles"
                    onclick="cancelTryOut('POSTapi-v1-admin-roles');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-admin-roles"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/admin/roles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-admin-roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-admin-roles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>label</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="label"                data-endpoint="POSTapi-v1-admin-roles"
               value="vmqeopfuudtdsufvyvddq"
               data-component="body">
    <br>
<p>validation.max. Example: <code>vmqeopfuudtdsufvyvddq</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>guard_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="guard_name"                data-endpoint="POSTapi-v1-admin-roles"
               value="amniihfqc"
               data-component="body">
    <br>
<p>validation.max. Example: <code>amniihfqc</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>permissions</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="permissions[0]"                data-endpoint="POSTapi-v1-admin-roles"
               data-component="body">
        <input type="text" style="display: none"
               name="permissions[1]"                data-endpoint="POSTapi-v1-admin-roles"
               data-component="body">
    <br>
<p>The <code>name</code> of an existing record in the permissions table.</p>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
