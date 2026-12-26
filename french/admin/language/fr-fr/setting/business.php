<?php
// En-tête
$_['heading_title']    = 'Factures';

// Texte
$_['text_success']     = 'Succès : vous avez modifié les paramètres de facturation !';
$_['text_edit']        = 'Modifier les paramètres de facturation';
$_['text_off']         = 'Ne pas demander';
$_['text_optional']    = 'Facultatif';
$_['text_required']    = 'Obligatoire';

// Onglet
$_['tab_field']        = 'Détails';
$_['tab_vat']          = 'Numéro de TVA';

// Champ
$_['entry_store']      = 'Magasin';
$_['entry_status']     = 'Proposer une facture au moment de commander';
$_['entry_address']    = 'Adresse de l’entreprise';
$_['entry_tax_office'] = 'Centre des impôts';
$_['entry_activity']   = 'Activité de l’entreprise';
$_['entry_vies']       = 'Vérifier dans VIES';
$_['entry_strict']     = 'Numéros valides seulement';
$_['entry_exempt']     = 'Pas de taxe pour les entreprises de l’UE';

// Aide
$_['help_status']      = 'Les clients choisissent un reçu ou une facture. Une facture a toujours besoin du nom de l’entreprise et du numéro de TVA.';
$_['help_tax_office']  = 'Les factures grecques en ont besoin. Le nom n’est pas vérifié.';
$_['help_vies']        = 'VIES est le registre gratuit de la Commission européenne. Il remplit aussi le nom et l’adresse de l’entreprise pour la plupart des pays.';
$_['help_strict']      = 'Une commande avec un numéro inconnu de VIES est refusée. Si VIES ne répond pas, la commande continue, et vous voyez que le numéro n’a pas été vérifié.';
$_['help_exempt']      = 'Une entreprise d’un autre pays de l’UE avec un numéro valide ne paie pas de taxe quand la commande part vers un autre pays de l’UE. Demandez d’abord à votre comptable.';

// Erreur
$_['error_permission'] = 'Attention : vous n’avez pas l’autorisation de modifier les paramètres de facturation !';
$_['error_warning']    = 'Attention : vérifiez bien le formulaire, il contient des erreurs !';
$_['error_vies']       = 'Activez ceci : les réglages ci-dessous en ont besoin.';
