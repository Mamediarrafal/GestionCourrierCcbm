<?php 
/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController{
	
	/**
     * user_login_value_exist Model Action
     * @return array
     */
	function user_login_value_exist($val){
		$db = $this->GetModel();
		$db->where("login", $val);
		$exist = $db->has("user");
		return $exist;
	}

	/**
     * user_emailuser_value_exist Model Action
     * @return array
     */
	function user_emailuser_value_exist($val){
		$db = $this->GetModel();
		$db->where("emailuser", $val);
		$exist = $db->has("user");
		return $exist;
	}

	/**
     * user_user_role_id_option_list Model Action
     * @return array
     */
	function user_user_role_id_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT role_id AS value, role_name AS label FROM roles";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_niveau_imputation_option_list Model Action
     * @return array
     */
	function user_niveau_imputation_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idniveau AS value,niveau_imputation AS label FROM niveau_imputation ORDER BY idniveau";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_direction_option_list Model Action
     * @return array
     */
	function user_direction_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddirection AS value,direction AS label FROM direction ORDER BY direction";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_division_option_list Model Action
     * @return array
     */
	function user_division_option_list($lookup_direction){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddivision AS value,division AS label FROM division WHERE direction= ? ORDER BY iddivision" ;
		$queryparams = array($lookup_direction);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_expediteur_option_list Model Action
     * @return array
     */
	function courrier_expediteur_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT expediteur AS value,expediteur AS label FROM courrier  GROUP BY expediteur ORDER BY expediteur";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_nature_option_list Model Action
     * @return array
     */
	function courrier_nature_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idnature AS value,nature AS label FROM nature_courrier";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sens_option_list Model Action
     * @return array
     */
	function courrier_sens_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idsens AS value,sens AS label FROM sens";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_numero_courrier_value_exist Model Action
     * @return array
     */
	function courrier_numero_courrier_value_exist($val){
		$db = $this->GetModel();
		$db->where("numero_courrier", $val);
		$exist = $db->has("courrier");
		return $exist;
	}

	/**
     * courrier_numero_courrier_default_value Model Action
     * @return Value
     */
	function courrier_numero_courrier_default_value(){
		$db = $this->GetModel();
		$sqltext = "SELECT  CONCAT('ADM',10000+count(c.idcourrier)+1,'-', MOD(year(CURRENT_DATE()),2000)) FROM courrier AS c";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * courrier_etat_option_list Model Action
     * @return array
     */
	function courrier_etat_option_list(){
		$db = $this->GetModel();
		// Modification : Supprimer la jointure avec droit_select pour l'admin
		if(USER_ROLE == 1){ // Si c'est l'admin
			$sqltext = "SELECT idetat AS value, etat AS label FROM etat ORDER BY idetat";
			$queryparams = null;
		} else {
			// Garder la requête originale pour les autres rôles
			$sqltext = "SELECT ds.etat_courrier as value, e.etat as label FROM etat AS e JOIN droit_select AS ds ON e.idetat=ds.etat_courrier WHERE ds.roles = ? ORDER BY ds.etat_courrier";
			$queryparams = array(USER_ROLE);
		}
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * expediteur_expediteur_value_exist Model Action
     * @return array
     */
	function expediteur_expediteur_value_exist($val){
		$db = $this->GetModel();
		$db->where("expediteur", $val);
		$exist = $db->has("expediteur");
		return $exist;
	}

	/**
     * imputation_etat_traitement_option_list Model Action
     * @return array
     */
	function imputation_etat_traitement_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetatimputation AS value,etat_imputation AS label FROM etat_imputation ORDER BY idetatimputation ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_instruction_option_list Model Action
     * @return array
     */
	function imputation_instruction_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idinst AS value,instruction AS label FROM instructions ORDER BY idinst";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_niveau_de_priorite_option_list Model Action
     * @return array
     */
	function imputation_niveau_de_priorite_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idniveau AS value,niveau_de_priorite AS label FROM niveau_de_priorite ORDER BY idniveau";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_iduser_option_list Model Action
     * @return array
     */
	function imputation_iduser_option_list(){
		$db = $this->GetModel();
		// Modification : Ajouter l'admin (USER_ROLE == 1) pour voir tous les utilisateurs
		if(USER_ROLE == 1){
			$sqltext = "SELECT DISTINCT iduser AS value, identification AS label, division AS division, direction AS direction FROM user ORDER BY identification ASC";
			$queryparams = null;
		} else {
			$sqltext = "SELECT DISTINCT iduser AS value,identification AS label, division AS division, direction AS direction FROM user where 
  (
  ((".USER_ROLE."= 4 OR ".USER_ROLE."= 33 ) AND niveau_imputation= 1 and iduser NOT IN (select iduser from imputation where idcourrier= ? and (etat_traitement=1 OR etat_traitement=6) ))
    OR
   (".USER_ROLE."= 5 AND niveau_imputation= 2  AND direction= ? and iduser NOT IN (select iduser from imputation where idcourrier= ? and (etat_traitement=1 OR etat_traitement=6) ) )

)

 ORDER BY identification ASC"        ;
			$queryparams = array($_GET['idcourrier'],get_active_user('direction'),$_GET['idcourrier']);
		}
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_niveau_default_value Model Action
     * @return Value
     */
	function imputation_niveau_default_value(){
		$db = $this->GetModel();
		$sqltext = "SELECT  COALESCE(u.niveau_imputation,0)+1 FROM user AS u where iduser = ?" ;
		$queryparams = array(USER_ID);
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * imputation_idcourrier_option_list Model Action
     * @return array
     */
	function imputation_idcourrier_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT idcourrier AS value , idcourrier AS label FROM imputation ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_iduser_option_list_2 Model Action
     * @return array
     */
	function imputation_iduser_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iduser AS value,identification AS label FROM user where user_role_id = ? ORDER BY identification ASC" ;
		$queryparams = array(5);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * boite_idrangee_option_list Model Action
     * @return array
     */
	function boite_idrangee_option_list($lookup_idarmoire){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idrangee AS value,rangee AS label FROM rangee WHERE idarmoire= ? ORDER BY rangee ASC" ;
		$queryparams = array($lookup_idarmoire);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * boite_idarmoire_option_list Model Action
     * @return array
     */
	function boite_idarmoire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,armoire AS label FROM armoire";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * rangee_idarmoire_option_list Model Action
     * @return array
     */
	function rangee_idarmoire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,armoire AS label FROM armoire ORDER BY armoire ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * roles_courrier_roles_option_list Model Action
     * @return array
     */
	function roles_courrier_roles_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles ORDER BY role_id ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * roles_courrier_etat_option_list Model Action
     * @return array
     */
	function roles_courrier_etat_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat AS label FROM etat ORDER BY idetat ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_lister_roles_option_list Model Action
     * @return array
     */
	function droit_lister_roles_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles ORDER BY role_id";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_lister_etat_courrier_option_list Model Action
     * @return array
     */
	function droit_lister_etat_courrier_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat AS label FROM etat ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_select_roles_option_list Model Action
     * @return array
     */
	function droit_select_roles_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles ORDER BY role_id";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_select_etat_courrier_option_list Model Action
     * @return array
     */
	function droit_select_etat_courrier_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat AS label FROM etat ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * division_direction_option_list Model Action
     * @return array
     */
	function division_direction_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddirection AS value,direction AS label FROM direction ORDER BY direction";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sortant_destinataire_option_list Model Action
     * @return array
     */
	function courrier_sortant_destinataire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idexpediteur AS value,expediteur AS label FROM expediteur ORDER BY expediteur";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sortant_nature_option_list Model Action
     * @return array
     */
	function courrier_sortant_nature_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idnature AS value,nature AS label FROM nature_courrier ORDER BY nature";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sortant_en_reponse_courrier_numero_option_list Model Action
     * @return array
     */
	function courrier_sortant_en_reponse_courrier_numero_option_list($lookup_destinataire){
		$db = $this->GetModel();
		// Correction: filtrer par destinataire au lieu d'expediteur
		$sqltext = "SELECT  DISTINCT idcourrier AS value,intitule AS label FROM courrier WHERE destinataire= ? ORDER BY intitule" ;
		$queryparams = array($lookup_destinataire);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sortant_projet_de_courrier_option_list Model Action
     * @return array
     */
	function courrier_sortant_projet_de_courrier_option_list($lookup_destinataire){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idprojet AS value,intitule AS label FROM projet_de_courrier WHERE destinataire= ? ORDER BY intitule" ;
		$queryparams = array($lookup_destinataire);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * projet_de_courrier_destinataire_option_list Model Action
     * @return array
     */
	function projet_de_courrier_destinataire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idexpediteur AS value,expediteur AS label FROM expediteur ORDER BY expediteur";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * projet_de_courrier_etat_projet_de_courrier_option_list Model Action
     * @return array
     */
	function projet_de_courrier_etat_projet_de_courrier_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat_projet_courrier AS label FROM etat_projet_courrier ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * transmission_etat_transmission_option_list Model Action
     * @return array
     */
	function transmission_etat_transmission_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat_transmission AS label FROM etat_transmission ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * transmission_destinataire_option_list Model Action
     * @return array
     */
	function transmission_destinataire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iduser AS value,identification AS label FROM destinataire where iduser<>? ORDER BY identification" ;
		$queryparams = array(USER_ID);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_userniveau_imputation_option_list Model Action
     * @return array
     */
	function user_userniveau_imputation_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idniveau AS value,niveau_imputation AS label FROM niveau_imputation ORDER BY idniveau";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_userdirection_option_list Model Action
     * @return array
     */
	function user_userdirection_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddirection AS value,direction AS label FROM direction ORDER BY iddirection";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_useruser_role_id_option_list Model Action
     * @return array
     */
	function user_useruser_role_id_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles ORDER BY role_name";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_courrieretat_option_list Model Action
     * @return array
     */
	function courrier_courrieretat_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  ds.etat_courrier as value , e.etat as label  FROM etat AS e JOIN droit_select AS ds ON e.idetat=ds.etat_courrier WHERE  (ds.roles  = ? ) order by ds.etat_courrier" ;
		$queryparams = array(USER_ROLE);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_courrierexpediteur_option_list Model Action
     * @return array
     */
	function courrier_courrierexpediteur_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idexpediteur AS value,expediteur AS label FROM expediteur ORDER BY expediteur";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);

		// Nettoyer les caractères spéciaux HTML pour éviter les problèmes d'affichage
		if(!empty($arr)){
			foreach($arr as &$option){
				if(isset($option['label'])){
					$option['label'] = html_entity_decode($option['label'], ENT_QUOTES, 'UTF-8');
				}
			}
		}

		return $arr;
	}

	/**
     * courrier_courrierdivision_option_list Model Action
     * @return array
     */
	function courrier_courrierdivision_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddivision AS value,division AS label, direction AS direction FROM division ORDER BY division";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_imputationiduser_option_list Model Action
     * @return array
     */
	function imputation_imputationiduser_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT i.iduser as value , CONCAT(u.identification,' ',u.poste) as label FROM imputation AS i JOIN user AS u ON i.iduser=u.iduser where i.iduser = ? or i.origine = ?" ;
		$queryparams = array(USER_ID, USER_ID);
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_imputationetat_traitement_option_list Model Action
     * @return array
     */
	function imputation_imputationetat_traitement_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetatimputation AS value,etat_imputation AS label FROM etat_imputation ORDER BY idetatimputation";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_imputationniveau_de_priorite_option_list Model Action
     * @return array
     */
	function imputation_imputationniveau_de_priorite_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  ndp.idniveau as value, ndp.niveau_de_priorite as label FROM niveau_de_priorite AS ndp";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * imputation_infos_courrierexpediteur_option_list Model Action
     * @return array
     */
	function imputation_infos_courrierexpediteur_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  e.idexpediteur as value, e.expediteur as label  FROM expediteur AS e";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_lister_droit_listerroles_option_list Model Action
     * @return array
     */
	function droit_lister_droit_listerroles_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  r.role_id as value , r.role_name as label  FROM roles AS r";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * droit_select_droit_selectroles_option_list Model Action
     * @return array
     */
	function droit_select_droit_selectroles_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles ORDER BY role_id";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * division_divisiondirection_option_list Model Action
     * @return array
     */
	function division_divisiondirection_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT iddirection AS value,direction AS label FROM direction ORDER BY direction";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * courrier_sortant_courrier_sortantdestinataire_option_list Model Action
     * @return array
     */
	function courrier_sortant_courrier_sortantdestinataire_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idexpediteur AS value,expediteur AS label FROM expediteur ORDER BY idexpediteur";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * projet_de_courrier_projet_de_courrieretat_projet_de_courrier_option_list Model Action
     * @return array
     */
	function projet_de_courrier_projet_de_courrieretat_projet_de_courrier_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat_projet_courrier AS label FROM etat_projet_courrier ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * transmission_transmissionetat_transmission_option_list Model Action
     * @return array
     */
	function transmission_transmissionetat_transmission_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT idetat AS value,etat_transmission AS label FROM etat_transmission ORDER BY idetat";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * getcount_imputationsenattente Model Action
     * @return Value
     */
	function getcount_imputationsenattente(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM imputations_en_attente";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * getcount_imputationenretard Model Action
     * @return Value
     */
	function getcount_imputationenretard(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM imputation_en_retard";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
	* barchart_h6etatdetraitementducourrierh6 Model Action
	* @return array
	*/
	function barchart_h6etatdetraitementducourrierh6(){
		
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT  count(c.idcourrier) as Nombre, e.etat FROM courrier AS c JOIN etat AS e ON c.etat=e.idetat group by e.etat";
		$queryparams = null;
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'Nombre');
		$dataset_labels =  array_column($dataset1, 'etat');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_h6etatdetraitementimputationsh6 Model Action
	* @return array
	*/
	function barchart_h6etatdetraitementimputationsh6(){
		
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT  COUNT(idimputation) AS count_of_idimputation, etat_imputation FROM imputation, etat_imputation where imputation.etat_traitement=etat_imputation.idetatimputation GROUP BY imputation.etat_traitement";
		$queryparams = null;
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'count_of_idimputation');
		$dataset_labels =  array_column($dataset1, 'etat_imputation');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* piechart_h6courrierpartypeh6 Model Action
	* @return array
	*/
	function piechart_h6courrierpartypeh6(){
		
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT  count(c.idcourrier) as Nombre, nc.nature FROM courrier AS c JOIN nature_courrier AS nc ON c.nature=nc.idnature group by nc.nature";
		$queryparams = null;
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'Nombre');
		$dataset_labels =  array_column($dataset1, 'nature');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* piechart_h6courrierparsensh6 Model Action
	* @return array
	*/
	function piechart_h6courrierparsensh6(){
		
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT count(c.idcourrier) as Nombre, nc.sens FROM courrier AS c JOIN sens AS nc ON c.sens=nc.idsens group by nc.sens";
		$queryparams = null;
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'Nombre');
		$dataset_labels =  array_column($dataset1, 'sens');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
     * getcount_gestiondesutilisateurs Model Action
     * @return Value
     */
	function getcount_gestiondesutilisateurs(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM user";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * getcount_expediteur Model Action
     * @return Value
     */
	function getcount_expediteur(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM expediteur";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

}
