<?php
/**
 * Menu Items
 * All Project Menu
 * @category  Menu List
 */

class Menu{
	
	
			public static $navbarsideleft = array(
		array(
			'path' => 'home', 
			'label' => 'Accueil', 
			'icon' => '<i class="material-icons ">home</i>'
		),
		
		array(
			'path' => 'courrier', 
			'label' => 'Courrier entrant', 
			'icon' => '<i class="material-icons ">fast_rewind</i>'
		),
		
		array(
			'path' => 'courrier/list_par_direction', 
			'label' => 'Courriers par Direction', 
			'icon' => '<i class="material-icons ">view_list</i>'
		),
		
		array(
			'path' => 'courrier/traitement', 
			'label' => 'Traitement Courriers', 
			'icon' => '<i class="material-icons">build</i>'
		),
		
		array(
			'path' => 'user', 
			'label' => 'Gestion des utilisateurs', 
			'icon' => '<i class="material-icons ">perm_identity</i>'
		),
		
		array(
			'path' => 'imputation/traitement_imputation', 
			'label' => 'Traitement des imputations', 
			'icon' => '<i class="material-icons ">create</i>'
		),
		
		array(
			'path' => 'imputations_en_attente', 
			'label' => 'Imputations En Attente', 
			'icon' => '<i class="material-icons ">dialer_sip</i>'
		),
		
		array(
			'path' => 'imputation_en_retard', 
			'label' => 'Imputations En Retard', 
			'icon' => '<i class="material-icons ">access_alarms</i>'
		),
		
		array(
			'path' => 'courrier/recherche',
			'label' => 'Recherche',
			'icon' => '<i class="material-icons ">gps_not_fixed</i>'
		),

		array(
			'path' => 'courrier/archives',
			'label' => 'Archives',
			'icon' => '<i class="material-icons ">archive</i>'
		),

		array(
			'path' => 'evenement',
			'label' => 'Suivi des évènements',
			'icon' => '<i class="material-icons ">visibility</i>'
		),
		
		array(
			'path' => 'courrier_sortant',
			'label' => 'Courrier sortant',
			'icon' => '<i class="material-icons ">fast_forward</i>'
		),

		array(
			'path' => 'courrier/traitement_direct',
			'label' => 'Traitement courriers',
			'icon' => '<i class="material-icons ">create</i>'
		)
	);
		
			public static $navbartopleft = array(
		array(
			'path' => 'droit_lister', 
			'label' => 'Paramétrage', 
			'icon' => '<i class="material-icons ">youtube_searched_for</i>',
'submenu' => array(
		array(
			'path' => 'direction', 
			'label' => 'Les Directions', 
			'icon' => '<i class="material-icons ">account_balance</i>'
		),
		
		array(
			'path' => 'division', 
			'label' => 'Les Divisions', 
			'icon' => '<i class="material-icons ">account_box</i>'
		),
		
		array(
			'path' => 'niveau_imputation', 
			'label' => 'les Niveaux imputation', 
			'icon' => '<i class="material-icons ">call_split</i>'
		),
		
		array(
			'path' => 'niveau_de_priorite', 
			'label' => 'Niveau De Priorite', 
			'icon' => '<i class="material-icons ">priority_high</i>'
		),
		
		array(
			'path' => 'roles', 
			'label' => 'Les profils', 
			'icon' => '<i class="material-icons ">accessibility</i>'
		),
		
		array(
			'path' => 'etat', 
			'label' => 'Etat courrier', 
			'icon' => '<i class="material-icons ">system_update</i>'
		),
		
		array(
			'path' => 'etat_projet_courrier', 
			'label' => 'Etat projet dec courrier', 
			'icon' => '<i class="material-icons ">assistant_photo</i>'
		),
		
		array(
			'path' => 'droit_lister', 
			'label' => 'Workflow', 
			'icon' => '<i class="material-icons ">settings_input_component</i>',
'submenu' => array(
		array(
			'path' => 'droit_lister', 
			'label' => 'Accèe en affichage', 
			'icon' => ''
		),
		
		array(
			'path' => 'droit_select', 
			'label' => 'Accès en sélection', 
			'icon' => ''
		)
	)
		)
	)
		),
		
		array(
			'path' => 'projet_de_courrier', 
			'label' => 'Projets de courrier', 
			'icon' => '<i class="material-icons ">border_color</i>',
'submenu' => array(
		array(
			'path' => 'projet_de_courrier', 
			'label' => 'Mes projets de courrier', 
			'icon' => '<i class="material-icons ">border_color</i>'
		),
		
		array(
			'path' => 'transmission/suivi_transmissions', 
			'label' => 'Traitement des Transmissions', 
			'icon' => '<i class="material-icons ">autorenew</i>'
		)
	)
		)
	);
		
	
	
			public static $accuse_de_reception = array(
		array(
			"value" => "0", 
			"label" => "Non", 
		),
		array(
			"value" => "1", 
			"label" => "Oui", 
		),);
		
}