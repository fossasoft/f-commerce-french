<?php
// En-tête
$_['heading_title'] = 'Rappels';

// Texte
$_['text_success']        = 'Enregistré.';
$_['text_list']           = 'Rappels et avertissements de sécurité';
$_['text_add']            = 'Nouveau rappel';
$_['text_edit']           = 'Rappel';
$_['text_empty']          = 'Aucun rappel';
$_['text_empty_hint']     = 'Si un produit que vous avez vendu se révèle dangereux, créez un rappel ici. La boutique l’affiche, le produit n’est plus en vente, et tous ceux qui l’ont acheté reçoivent un e-mail.';
$_['text_type_recall']    = 'Rappel : le produit doit revenir';
$_['text_type_warning']   = 'Avertissement de sécurité : les clients doivent faire quelque chose, mais gardent le produit';
$_['text_remedy_repair']  = 'Réparation du produit';
$_['text_remedy_replace'] = 'Remplacement par un produit sûr';
$_['text_remedy_refund']  = 'Remboursement du montant payé';
$_['text_gone']           = 'Produit %s, plus dans la boutique';
$_['text_view']           = 'Le voir dans la boutique';
$_['text_buyers']         = 'Acheteurs';
$_['text_buyers_help']    = 'Tous ceux qui ont acheté l’un des produits pendant ces jours, même sans compte. La loi vous demande de les prévenir directement et sans retard.';
$_['text_buyers_off']     = 'Activez le rappel et enregistrez-le. Vous pourrez ensuite prévenir les acheteurs.';
$_['text_buyers_none']    = 'Personne n’est encore sur la liste. Le bouton ci-dessous cherche les acheteurs.';
$_['text_progress']       = '%s acheteurs sur %s ont reçu l’e-mail.';
$_['text_nobody']         = 'Personne n’a acheté ces produits pendant ces jours.';
$_['text_confirm_send']   = 'Envoyer l’avis à tous ceux qui ont acheté ces produits et ne l’ont pas encore reçu ?';
$_['text_state_told']     = 'Prévenu le %s';
$_['text_state_waiting']  = 'En attente';
$_['text_state_failed']   = 'N’a pas pu être envoyé';
$_['text_failed']         = '%s e-mails n’ont pas pu être envoyés. Appelez ces clients, ou écrivez-leur par courrier.';
$_['text_on']             = 'Activé';
$_['text_off']            = 'Désactivé';

// Onglet
$_['tab_product'] = 'Produits';
$_['tab_notice']  = 'Avis';
$_['tab_contact'] = 'Contact';

$_['text_notice_help']  = 'L’avis a la forme fixée par le droit de l’UE (règlements 2023/988 et 2024/1435). Dites clairement ce qui peut arriver. Les mots qui minimisent le danger ne sont pas permis, comme « volontaire », « par précaution », « dans de rares cas », ou le fait qu’il n’y a pas eu d’accident.';
$_['text_contact_help'] = 'Où les clients peuvent poser des questions dans leur langue : un numéro de téléphone gratuit, une adresse e-mail ou une page web. Un seul suffit.';

// Champ
$_['entry_type']      = 'De quoi s’agit-il ?';
$_['entry_product']   = 'Produits';
$_['entry_batch']     = 'Numéros de lot ou de série';
$_['entry_date_from'] = 'Vendu à partir du';
$_['entry_date_to']   = 'Vendu jusqu’au';
$_['entry_stop_sale'] = 'Arrêter la vente';
$_['entry_status']    = 'L’afficher dans la boutique';
$_['entry_name']      = 'Nom du produit dans l’avis';
$_['entry_image']     = 'Image';
$_['entry_hazard']    = 'Pourquoi ce produit est-il dangereux ?';
$_['entry_action']    = 'Que faire ?';
$_['entry_remedies']  = 'Ce que les clients peuvent choisir';
$_['entry_remedy']    = 'Plus de détails';
$_['entry_telephone'] = 'Téléphone';
$_['entry_email']     = 'E-mail';
$_['entry_url']       = 'Page web';

// Aide
$_['help_product']   = 'Saisissez quelques lettres du nom. Les variantes d’un produit viennent avec lui.';
$_['help_batch']     = 'Laissez vide si chaque exemplaire est dangereux. Dites où les clients trouvent le numéro.';
$_['help_date_from'] = 'Seuls ceux qui ont commandé à partir de ce jour reçoivent l’e-mail. Vide : tout le monde.';
$_['help_stop_sale'] = 'Les produits restent dans la boutique avec l’avis, mais personne ne peut les commander.';
$_['help_status']    = 'Affiche l’avis sur la page du produit, dans le pied de page et sur une page à part.';
$_['help_name']      = 'Avec la marque. Une langue suffit : les autres l’affichent aussi.';
$_['help_image']     = 'Idéalement avec un repère à l’endroit du numéro de lot ou de série.';
$_['help_hazard']    = 'Ce qui peut arriver, et pourquoi. Exemple : « De petites pièces peuvent se détacher. Les enfants peuvent s’étouffer avec. »';
$_['help_action']    = 'Exemple : « Cessez immédiatement d’utiliser le produit. Renvoyez-le-nous sans frais. »';
$_['help_remedies']  = 'La loi en demande au moins deux, sauf si les autres sont impossibles ou d’un coût disproportionné.';
$_['help_remedy']    = 'Comment cela se passe, combien de temps cela prend, et ce que les clients reçoivent d’autre.';

// Colonne
$_['column_name']     = 'Produit';
$_['column_type']     = 'Quoi';
$_['column_date']     = 'Date';
$_['column_buyers']   = 'Acheteurs prévenus';
$_['column_status']   = 'Affiché';
$_['column_action']   = 'Action';
$_['column_customer'] = 'Client';
$_['column_email']    = 'E-mail';
$_['column_orders']   = 'Commandes';
$_['column_state']    = 'Prévenu';

// Bouton
$_['button_send']   = 'Trouver les acheteurs et les prévenir';
$_['button_export'] = 'Télécharger la liste';

// Erreur
$_['error_warning']    = 'Vérifiez le formulaire.';
$_['error_permission'] = 'Vous n’avez pas l’autorisation de modifier les rappels !';
$_['error_name']       = 'Écrivez le nom du produit.';
$_['error_hazard']     = 'Dites pourquoi le produit est dangereux.';
$_['error_action']     = 'Dites ce que les clients doivent faire.';
$_['error_product']    = 'Choisissez au moins un produit.';
$_['error_remedies']   = 'Choisissez ce que les clients obtiennent pour un produit rappelé.';
$_['error_date']       = 'Le dernier jour est avant le premier.';
$_['error_email']      = 'Ce n’est pas une adresse e-mail.';
$_['error_url']        = 'L’adresse doit commencer par https:// ou http://';
$_['error_contact']    = 'Indiquez un numéro de téléphone, une adresse e-mail ou une page web.';
$_['error_status']     = 'Activez d’abord le rappel et enregistrez-le.';
$_['error_mail']       = 'La boutique ne peut pas encore envoyer d’e-mails. Réglez-les dans Système > Paramètres > Mail.';
