<?php
// Textes de l'interface en français.
// en.php doit avoir exactement les mêmes clés.
return [
    // --- header.php ---
    'nav_accueil'     => 'Accueil',
    'nav_matchs'      => 'Matchs',
    'nav_communaute'  => 'Communauté',
    'nav_moderation'  => 'Modération',
    'nav_deconnexion' => 'Déconnexion',
    'nav_connexion'   => 'Connexion',
    'nav_inscription' => 'Créer un compte',

    // --- Textes communs à plusieurs pages ---
    'commun_rechercher'   => 'Rechercher une équipe…',
    'commun_competitions' => 'Compétitions',
    'commun_toutes_comp'  => 'Toutes les compétitions',
    'commun_avis'         => 'avis',      // "★ 4.2 · 3 avis"
    'commun_termine'      => 'Terminé',
    'commun_a_venir'      => 'À venir',
    'commun_match'        => 'match',     // singulier : "1 match"
    'commun_matchs'       => 'matchs',    // pluriel : "3 matchs"
    'commun_email'        => 'E-mail',
    'commun_mot_de_passe' => 'Mot de passe',
    'commun_connecte_toi' => 'Connecte-toi',
    'erreur_champs_vides' => 'Remplis tous les champs.',

    // --- index.php ---
    'accueil_titre_onglet'   => 'Fulltimed – Le carnet de matchs des fans',
    'accueil_badge'          => 'Le carnet de matchs des fans',
    'accueil_titre'          => 'Note chaque match. Garde ceux qui t\'ont fait vibrer.',
    'accueil_intro'          => 'Suis les matchs que tu regardes, note-les, commente-les et découvre ce que la communauté en a pensé.',
    'accueil_explorer'       => 'Explorer les matchs',
    'accueil_match_du_jour'  => 'Match du jour',
    'accueil_a_l_affiche'    => 'Matchs à l\'affiche',
    'accueil_tri_populaires' => 'Populaires',
    'accueil_tri_recents'    => 'Récents',
    'accueil_tri_mieux'      => 'Mieux notés',
    'accueil_aucun_match'    => 'Aucun match pour l\'instant.',
    'accueil_pas_note'       => 'Pas encore noté',
    'accueil_voir_plus'      => 'Voir plus de matchs →',

    // --- connexion.php ---
    'connexion_titre'       => 'Connexion',
    'connexion_intro'       => 'Content de te revoir ! Connecte-toi pour noter tes matchs et retrouver ta liste.',
    'connexion_compte_cree' => 'Ton compte est créé, tu peux te connecter.',
    'connexion_bouton'      => 'Se connecter',
    'connexion_pas_compte'  => 'Pas encore de compte ?',
    'connexion_inscris_toi' => 'Inscris-toi',
    'erreur_identifiants'   => 'E-mail ou mot de passe incorrect.',

    // --- inscription.php ---
    'inscription_titre'        => 'Créer un compte',
    'inscription_intro'        => 'Rejoins la communauté et commence ton carnet de matchs.',
    'inscription_username'     => 'Nom d\'utilisateur',
    'inscription_mdp_min'      => 'Mot de passe (8 caractères min.)',
    'inscription_confirmation' => 'Confirmer le mot de passe',
    'inscription_bouton'       => 'Créer mon compte',
    'inscription_deja_inscrit' => 'Déjà inscrit ?',
    'erreur_username_long'     => 'Le nom d\'utilisateur fait 50 caractères maximum.',
    'erreur_email_invalide'    => 'Cet e-mail n\'est pas valide.',
    'erreur_mdp_court'         => 'Le mot de passe doit faire au moins 8 caractères.',
    'erreur_mdp_differents'    => 'Les deux mots de passe ne sont pas identiques.',
    'erreur_deja_pris'         => 'Ce nom d\'utilisateur ou cet e-mail est déjà pris.',

    // --- match.php ---
    'match_introuvable_titre' => 'Match introuvable',
    'match_introuvable'       => 'Ce match n\'existe pas.',
    'match_retour_accueil'    => 'Retour à l\'accueil',
    'match_retour_matchs'     => '← Retour aux matchs',
    'match_ton_avis'          => 'Ton avis',
    'match_pas_joue'          => 'Ce match n\'a pas encore été joué. Tu pourras le noter après le coup de sifflet final.',
    'match_pour_noter'        => 'pour noter et commenter ce match.', // vient après le lien "Connecte-toi"
    'match_note'              => 'Note',
    'match_choisir'           => 'Choisir…',
    'match_commentaire'       => 'Commentaire (facultatif)',
    'match_placeholder'       => 'Qu\'as-tu pensé du match ?',
    'match_publier'           => 'Publier mon avis',
    'match_avis_communaute'   => 'Avis de la communauté',
    'match_aucun_avis'        => 'Aucun avis pour l\'instant.',
    'erreur_note'             => 'Choisis une note entre 0 et 5.',
    'erreur_commentaire_long' => 'Ton commentaire est trop long (2000 caractères max).',

    // --- matchs.php ---
    'matchs_titre'      => 'Matchs',
    'matchs_resultats'  => 'Résultats pour',
    'matchs_aujourdhui' => 'Aujourd\'hui',
    'matchs_aucun'      => 'Aucun match trouvé.',

    // --- Dates (matchs.php et FootballMatch::getDateLongue) ---
    // Jours : index = date('w') (0 = dimanche). Mois : index = date('n') (1 = janvier)
    'jours_courts' => ['DIM', 'LUN', 'MAR', 'MER', 'JEU', 'VEN', 'SAM'],
    'jours'        => ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
    'mois'         => [
        '',
        'janvier',
        'février',
        'mars',
        'avril',
        'mai',
        'juin',
        'juillet',
        'août',
        'septembre',
        'octobre',
        'novembre',
        'décembre'
    ],
    // --- profil, communauté, modération ---
    'profil_titre'       => 'Profil',
    'profil_introuvable' => 'Utilisateur introuvable.',
    'communaute_intro'   => 'Les avis de la communauté arrivent bientôt.',
    'moderation_intro'   => 'Espace réservé aux administrateurs.',
    'acces_refuse'       => 'Accès refusé.',

    // --- match.php : listes, likes, répartition, forme ---
    'match_ajouter_liste'  => 'Ma liste',
    'match_dans_liste'     => 'Dans ma liste',
    'match_favori'         => 'Favori',
    'match_a_propos'       => 'À propos du match',
    'match_tri_recents'    => 'Récents',
    'match_tri_populaires' => 'Populaires',
    'match_aimer'          => 'J\'aime',
    'match_note_moyenne'   => 'Note moyenne',
    'match_sur'            => 'sur',     // "sur 3 notes"
    'match_notes'          => 'notes',
    'match_pas_note'       => 'Pas encore de note.',
    'match_forme'          => 'Forme des équipes',
    'match_forme_aucune'   => 'Aucun match joué avant celui-ci.',
    'match_forme_legende'  => '5 derniers matchs avant celui-ci, du plus ancien au plus récent.',
    'forme_V'              => 'V',       // victoire
    'forme_N'              => 'N',       // nul
    'forme_D'              => 'D',       // défaite
    // --- e-mail de bienvenue ---
    'mail_bienvenue_sujet' => 'Bienvenue sur Fulltimed',
    'mail_bonjour'         => 'Bonjour',
    'mail_bienvenue_texte' => 'Ton compte est créé. Tu peux maintenant noter les matchs et suivre la communauté.',
];
