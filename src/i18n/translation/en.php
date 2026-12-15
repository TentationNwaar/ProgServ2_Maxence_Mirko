<?php
// Interface texts in English.
// Mêmes clés que fr.php.
return [
    // --- header.php ---
    'nav_accueil'     => 'Home',
    'nav_matchs'      => 'Matches',
    'nav_communaute'  => 'Community',
    'nav_moderation'  => 'Moderation',
    'nav_deconnexion' => 'Log out',
    'nav_connexion'   => 'Log in',
    'nav_inscription' => 'Sign up',

    // --- Textes communs à plusieurs pages ---
    'commun_rechercher'   => 'Search for a team…',
    'commun_competitions' => 'Competitions',
    'commun_toutes_comp'  => 'All competitions',
    'commun_avis'         => 'reviews',
    'commun_termine'      => 'Full time',
    'commun_a_venir'      => 'Upcoming',
    'commun_match'        => 'match',
    'commun_matchs'       => 'matches',
    'commun_email'        => 'Email',
    'commun_mot_de_passe' => 'Password',
    'commun_connecte_toi' => 'Log in',
    'erreur_champs_vides' => 'Please fill in all fields.',

    // --- index.php ---
    'accueil_titre_onglet'   => 'Fulltimed – The fans\' match diary',
    'accueil_badge'          => 'The fans\' match diary',
    'accueil_titre'          => 'Rate every match. Keep the ones that thrilled you.',
    'accueil_intro'          => 'Track the matches you watch, rate them, review them and see what the community thought.',
    'accueil_explorer'       => 'Explore matches',
    'accueil_match_du_jour'  => 'Match of the day',
    'accueil_a_l_affiche'    => 'Featured matches',
    'accueil_tri_populaires' => 'Popular',
    'accueil_tri_recents'    => 'Recent',
    'accueil_tri_mieux'      => 'Top rated',
    'accueil_aucun_match'    => 'No matches yet.',
    'accueil_pas_note'       => 'Not rated yet',
    'accueil_voir_plus'      => 'See more matches →',

    // --- connexion.php ---
    'connexion_titre'       => 'Log in',
    'connexion_intro'       => 'Welcome back! Log in to rate your matches and find your list.',
    'connexion_compte_cree' => 'Your account has been created, you can now log in.',
    'connexion_bouton'      => 'Log in',
    'connexion_pas_compte'  => 'No account yet?',
    'connexion_inscris_toi' => 'Sign up',
    'erreur_identifiants'   => 'Incorrect email or password.',

    // --- inscription.php ---
    'inscription_titre'        => 'Create an account',
    'inscription_intro'        => 'Join the community and start your match diary.',
    'inscription_username'     => 'Username',
    'inscription_mdp_min'      => 'Password (min. 8 characters)',
    'inscription_confirmation' => 'Confirm password',
    'inscription_bouton'       => 'Create my account',
    'inscription_deja_inscrit' => 'Already have an account?',
    'erreur_username_long'     => 'Username must be 50 characters or fewer.',
    'erreur_email_invalide'    => 'This email is not valid.',
    'erreur_mdp_court'         => 'Password must be at least 8 characters.',
    'erreur_mdp_differents'    => 'The two passwords do not match.',
    'erreur_deja_pris'         => 'This username or email is already taken.',

    // --- match.php ---
    'match_introuvable_titre' => 'Match not found',
    'match_introuvable'       => 'This match does not exist.',
    'match_retour_accueil'    => 'Back to home',
    'match_retour_matchs'     => '← Back to matches',
    'match_ton_avis'          => 'Your review',
    'match_pas_joue'          => 'This match hasn\'t been played yet. You can rate it after the final whistle.',
    'match_pour_noter'        => 'to rate and review this match.',
    'match_note'              => 'Rating',
    'match_choisir'           => 'Choose…',
    'match_commentaire'       => 'Comment (optional)',
    'match_placeholder'       => 'What did you think of the match?',
    'match_publier'           => 'Post my review',
    'match_avis_communaute'   => 'Community reviews',
    'match_aucun_avis'        => 'No reviews yet.',
    'erreur_note'             => 'Pick a rating between 0 and 5.',
    'erreur_commentaire_long' => 'Your comment is too long (2000 characters max).',

    // --- matchs.php ---
    'matchs_titre'      => 'Matches',
    'matchs_resultats'  => 'Results for',
    'matchs_aujourdhui' => 'Today',
    'matchs_aucun'      => 'No matches found.',

    // --- Dates ---
    'jours_courts' => ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
    'jours'        => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
    'mois'         => [
        '',
        'January',
        'February',
        'March',
        'April',
        'May',
        'June',
        'July',
        'August',
        'September',
        'October',
        'November',
        'December'
    ],
    // --- profile, community, moderation ---
    'profil_titre'       => 'Profile',
    'profil_introuvable' => 'User not found.',
    'communaute_intro'   => 'Community reviews are coming soon.',
    'moderation_intro'   => 'Area reserved for administrators.',
    'acces_refuse'       => 'Access denied.',

    // --- match.php : lists, likes, rating breakdown, form ---
    'match_ajouter_liste'  => 'My list',
    'match_dans_liste'     => 'In my list',
    'match_favori'         => 'Favourite',
    'match_a_propos'       => 'About the match',
    'match_tri_recents'    => 'Recent',
    'match_tri_populaires' => 'Popular',
    'match_aimer'          => 'Like',
    'match_note_moyenne'   => 'Average rating',
    'match_sur'            => 'from',    // "from 3 ratings"
    'match_notes'          => 'ratings',
    'match_pas_note'       => 'No ratings yet.',
    'match_forme'          => 'Team form',
    'match_forme_aucune'   => 'No matches played before this one.',
    'match_forme_legende'  => 'Last 5 matches before this one, oldest to newest.',
    'forme_V'              => 'W',       // win
    'forme_N'              => 'D',       // draw
    'forme_D'              => 'L',       // loss
    // --- welcome e-mail ---
    'mail_bienvenue_sujet' => 'Welcome to Fulltimed',
    'mail_bonjour'         => 'Hello',
    'mail_bienvenue_texte' => 'Your account has been created. You can now rate matches and follow the community.',
];
