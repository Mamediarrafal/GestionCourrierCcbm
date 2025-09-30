<?php 
/**
 * Imputation Page Controller
 * @category  Controller
 */
class ImputationController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "imputation";
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function index($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("imputation.idimputation", 
			"imputation.date_imputation", 
			"etat_imputation.etat_imputation AS etat_imputation_etat_imputation", 
			"imputation.delai_traitement", 
			"imputation.date_limite_traite", 
			"niveau_de_priorite.niveau_de_priorite AS niveau_de_priorite_niveau_de_priorite", 
			"imputation.idcourrier", 
			"imputation.ftraite", 
			"instructions.instruction AS instructions_instruction", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
	#Statement to execute before list record
	$idco = isset($_GET['idcourrier']) ? $_GET['idcourrier'] : NULL;
	# End of before list statement
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				imputation.idimputation LIKE ? OR 
				imputation.date_imputation LIKE ? OR 
				etat_imputation.etat_imputation LIKE ? OR 
				imputation.delai_traitement LIKE ? OR 
				imputation.date_limite_traite LIKE ? OR 
				niveau_de_priorite.niveau_de_priorite LIKE ? OR 
				imputation.etat_traitement LIKE ? OR 
				imputation.idcourrier LIKE ? OR 
				imputation.iduser LIKE ? OR 
				imputation.ftraite LIKE ? OR 
				imputation.instruction LIKE ? OR 
				instructions.instruction LIKE ? OR 
				imputation.niveau LIKE ? OR 
				imputation.origine LIKE ? OR 
				imputation.niveau_de_priorite LIKE ? OR 
				etat_imputation.idetatimputation LIKE ? OR 
				destinataire.iduser LIKE ? OR 
				destinataire.identification LIKE ? OR 
				destinataire.avatar LIKE ? OR 
				destinataire.direction LIKE ? OR 
				niveau_de_priorite.idniveau LIKE ? OR 
				instructions.idinst LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "imputation/search.php";
		}
		$db->join("etat_imputation", "imputation.etat_traitement = etat_imputation.idetatimputation", "INNER");
		$db->join("destinataire", "imputation.iduser = destinataire.iduser", "LEFT");
		$db->join("niveau_de_priorite", "imputation.niveau_de_priorite = niveau_de_priorite.idniveau", "LEFT");
		$db->join("instructions", "imputation.instruction = instructions.idinst", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("imputation.idimputation", ORDER_TYPE);
		}
		$user_direction = get_active_user('direction');
		$db->where("(
(  (".USER_ROLE."=4 ) AND  imputation.idcourrier=".$idco." AND  imputation.niveau='".(get_active_user('niveau_imputation')+1)."' AND imputation.iduser = ".USER_ID.")
OR (".USER_ROLE."=6 AND  imputation.idcourrier=".$idco.")
OR (".USER_ROLE."=5 AND  imputation.idcourrier=".$idco."  AND  imputation.niveau='".(get_active_user('niveau_imputation')+1)."' AND imputation.iduser = ".USER_ID.")
)");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = get_lang('imputation');
		$this->render_view("imputation/list.php", $data); //render the full page
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function view($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("imputation.idimputation", 
			"imputation.date_imputation", 
			"imputation.delai_traitement", 
			"imputation.etat_traitement", 
			"imputation.ftraite", 
			"imputation.instruction", 
			"imputation.date_limite_traite", 
			"imputation.niveau", 
			"imputation.origine", 
			"imputation.niveau_de_priorite", 
			"niveau_de_priorite.idniveau AS niveau_de_priorite_idniveau", 
			"niveau_de_priorite.niveau_de_priorite AS niveau_de_priorite_niveau_de_priorite", 
			"instructions.idinst AS instructions_idinst", 
			"instructions.instruction AS instructions_instruction", 
			"etat_imputation.idetatimputation AS etat_imputation_idetatimputation", 
			"etat_imputation.etat_imputation AS etat_imputation_etat_imputation", 
			"destinataire.iduser AS destinataire_iduser", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar", 
			"infos_courrier.idcourrier AS infos_courrier_idcourrier", 
			"infos_courrier.date_courrier AS infos_courrier_date_courrier", 
			"infos_courrier.date_reception AS infos_courrier_date_reception", 
			"infos_courrier.intitule AS infos_courrier_intitule", 
			"infos_courrier.fichier AS infos_courrier_fichier", 
			"infos_courrier.numero_courrier AS infos_courrier_numero_courrier", 
			"infos_courrier.date_saisie AS infos_courrier_date_saisie", 
			"infos_courrier.reference_courrier AS infos_courrier_reference_courrier", 
			"infos_courrier.nature AS infos_courrier_nature", 
			"infos_courrier.expediteur AS infos_courrier_expediteur", 
			"infos_courrier.etat AS infos_courrier_etat", 
			"instructions.idinst AS instructions_idinst", 
			"instructions.instruction AS instructions_instruction");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("imputation.idimputation", $rec_id);; //select record based on primary key
		}
		$db->join("etat_imputation", "imputation.etat_traitement = etat_imputation.idetatimputation", "INNER ");
		$db->join("destinataire", "imputation.iduser = destinataire.iduser", "LEFT ");
		$db->join("infos_courrier", "imputation.idcourrier = infos_courrier.idcourrier", "LEFT ");
		$db->join("instructions", "imputation.instruction = instructions.idinst", "LEFT ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$page_title = $this->view->page_title = get_lang('vue_imputation');
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		}
		else{
			if($db->getLastError()){
				$this->set_page_error();
			}
			else{
				$this->set_page_error(get_lang('enregistrement_non_trouv_'));
			}
		}
		return $this->render_view("imputation/view.php", $record);
	}
	/**
     * Insert new record to the database table
	 * @param $formdata array() from $_POST
     * @return BaseView
     */
	function add($formdata = null){
		if($formdata){
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$request = $this->request;
			//fillable fields
			$fields = $this->fields = array("date_imputation","date_limite_traite","delai_traitement","idcourrier","iduser","instruction","niveau_de_priorite","etat_traitement","niveau","origine");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_imputation' => 'required',
				'delai_traitement' => 'required',
				'iduser' => 'required',
				'niveau_de_priorite' => 'required',
				'etat_traitement' => 'required',
			);
			$this->sanitize_array = array(
				'date_imputation' => 'sanitize_string',
				'date_limite_traite' => 'sanitize_string',
				'delai_traitement' => 'sanitize_string',
				'idcourrier' => 'sanitize_string',
				'iduser' => 'sanitize_string',
				'instruction' => 'sanitize_string',
				'niveau_de_priorite' => 'sanitize_string',
				'etat_traitement' => 'sanitize_string',
				'niveau' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['origine'] = USER_ID;
			$division = $modeldata['division'] ?? null;
			unset($modeldata['division']);
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
		# Statement to execute after adding record
		/////////// ACTUALISER ETAT DU COURRIER
		$et = 4;
		$table_data = array(
		    "etat" =>  $et
		);
		$db->where("idcourrier", $modeldata['idcourrier']);
		$bool = $db->update("courrier", $table_data);
		//////////
		$db->where("idcourrier", $modeldata['idcourrier']);
		$num = $db->getValue("courrier", "numero_courrier");
		$db->where("idcourrier", $modeldata['idcourrier']);
		$refc = $db->getValue("courrier", "reference_courrier");
		$db->where("idcourrier", $modeldata['idcourrier']);
		$inti = $db->getValue("courrier", "intitule");
		/////////////////////
		// Temporairement commenté pour éviter l'erreur - ajouter la colonne 'division' à 'courrier' après
		// $db->where("idcourrier", $modeldata['idcourrier']);
		// $db->update("courrier", array("division" => $division));
		$today  = datetime_now();
		$action = "Imputation courrier numéro  : ".$num." intitulé :".$inti;  
		$table_data = array(
		    "userid" => get_active_user('iduser'),
		    "numero_courrier" => $num,
		    "reference_courrier" => $refc,    
		    "destinataire" =>  $modeldata['iduser'],
		    "idcourrier" => $modeldata['idcourrier'],
		    "action" => $action
		);
		$db->insert("evenement", $table_data);
//query the database and return a single field value
//////////////// NOTIFICATION PAR MAIL
  $mailer   = new Mailer;
$db->where("iduser", $modeldata['iduser']);
$to = $db->getValue("user", "emailuser");
 $mailer->send_mail($to, "Notification imputation", "Bonjour,<br> Veuuillez prendre en chrage le traitement de cette nouvelle imputation  de courrier (<a href =\"www.courrier-anaser.sn\">www.courrier-anaser.sn</a>)<br>Cordialement<br><br>SOFT COURRIER <br><br><br>Ne pas repondre a ce mail SVP");
		# End of after add statement
					$this->set_flash_msg(get_lang('enregistrement_ajout_avec_succ_s'), "success");
					return	$this->redirect("imputation/list?idcourrier=" . ($modeldata['idcourrier']));
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = get_lang('ajouter_un_nouveau');
		$this->render_view("imputation/add.php");
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function edit($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("idimputation","date_imputation","date_limite_traite","delai_traitement","idcourrier","iduser","division","ftraite","instruction","niveau_de_priorite","etat_traitement","niveau");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_imputation' => 'required',
				'delai_traitement' => 'required',
				'iduser' => 'required',
				'division' => 'required',
				'niveau_de_priorite' => 'required',
				'etat_traitement' => 'required',
			);
			$this->sanitize_array = array(
				'date_imputation' => 'sanitize_string',
				'date_limite_traite' => 'sanitize_string',
				'delai_traitement' => 'sanitize_string',
				'idcourrier' => 'sanitize_string',
				'iduser' => 'sanitize_string',
				'division' => 'sanitize_string',
				'ftraite' => 'sanitize_string',
				'instruction' => 'sanitize_string',
				'niveau_de_priorite' => 'sanitize_string',
				'etat_traitement' => 'sanitize_string',
				'niveau' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("imputation.idimputation", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
		# Statement to execute after adding record
			$db->where("idcourrier", $modeldata['idcourrier']);
$num = $db->getValue("courrier", "numero_courrier");
$db->where("idcourrier", $modeldata['idcourrier']);
$inti = $db->getValue("courrier", "intitule");
$db->where("idcourrier", $modeldata['idcourrier']);
$refc = $db->getValue("courrier", "reference_courrier");
/////////////////////
$today  = datetime_now();
$action = "Modification Imputation courrier numéro  : ".$num." intitulé :".$inti;  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $num,
    "reference_courrier" => $refc,    
    "destinataire" =>  $modeldata['iduser'],
    "idcourrier" => $modeldata['idcourrier'],
    "action" => $action
);
$db->insert("evenement", $table_data);
		# End of after update statement
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
					return $this->redirect("imputation/list?idcourrier=" . ($modeldata['idcourrier']));
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						//not an error, but no record was updated
						$page_error = get_lang('aucun_enregistrement_mis_jour');
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("imputation/list?idcourrier=" . ($modeldata['idcourrier']));
					}
				}
			}
		}
		$db->where("imputation.idimputation", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("imputation/edit.php", $data);
	}
	/**
     * Delete record from the database
	 * Support multi delete by separating record id by comma.
     * @return BaseView
     */
	function delete($rec_id = null){
		Csrf::cross_check();
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$this->rec_id = $rec_id;
		//form multiple delete, split record id separated by comma into array
		$arr_rec_id = array_map('trim', explode(",", $rec_id));
		$db->where("imputation.idimputation", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->set_flash_msg(get_lang('enregistrement_supprim_avec_succ_s'), "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("imputation");
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function traitement_imputation($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("imputation.idimputation", 
			"infos_courrier.numero_courrier AS infos_courrier_numero_courrier", 
			"infos_courrier.nature AS infos_courrier_nature", 
			"infos_courrier.date_reception AS infos_courrier_date_reception", 
			"infos_courrier.expediteur AS infos_courrier_expediteur", 
			"infos_courrier.intitule AS infos_courrier_intitule", 
			"infos_courrier.fichier AS infos_courrier_fichier", 
			"etat_imputation.etat_imputation AS etat_imputation_etat_imputation", 
			"imputation.date_imputation", 
			"imputation.delai_traitement", 
			"imputation.date_limite_traite", 
			"instructions.instruction AS instructions_instruction", 
			"imputation.idcourrier", 
			"imputation.iduser", 
			"imputation.ftraite", 
			"imputation.niveau", 
			"imputation.origine", 
			"imputation.niveau_de_priorite", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar", 
			"'Réimputer' AS reimputer");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				imputation.idimputation LIKE ? OR 
				infos_courrier.numero_courrier LIKE ? OR 
				infos_courrier.nature LIKE ? OR 
				infos_courrier.date_reception LIKE ? OR 
				infos_courrier.expediteur LIKE ? OR 
				infos_courrier.intitule LIKE ? OR 
				infos_courrier.fichier LIKE ? OR 
				etat_imputation.etat_imputation LIKE ? OR 
				imputation.date_imputation LIKE ? OR 
				imputation.delai_traitement LIKE ? OR 
				imputation.date_limite_traite LIKE ? OR 
				instructions.instruction LIKE ? OR 
				imputation.instruction LIKE ? OR 
				imputation.etat_traitement LIKE ? OR 
				imputation.idcourrier LIKE ? OR 
				imputation.iduser LIKE ? OR 
				imputation.ftraite LIKE ? OR 
				imputation.niveau LIKE ? OR 
				imputation.origine LIKE ? OR 
				imputation.niveau_de_priorite LIKE ? OR 
				etat_imputation.idetatimputation LIKE ? OR 
				destinataire.iduser LIKE ? OR 
				destinataire.identification LIKE ? OR 
				destinataire.avatar LIKE ? OR 
				infos_courrier.idcourrier LIKE ? OR 
				infos_courrier.date_courrier LIKE ? OR 
				infos_courrier.date_saisie LIKE ? OR 
				infos_courrier.reference_courrier LIKE ? OR 
				infos_courrier.etat LIKE ? OR 
				instructions.idinst LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "imputation/search.php";
		}
		$db->join("etat_imputation", "imputation.etat_traitement = etat_imputation.idetatimputation", "INNER");
		$db->join("destinataire", "imputation.iduser = destinataire.iduser", "LEFT");
		$db->join("infos_courrier", "imputation.idcourrier = infos_courrier.idcourrier", "LEFT");
		$db->join("instructions", "imputation.instruction = instructions.idinst", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("imputation.idimputation", ORDER_TYPE);
		}
		// Simplify and unify filtering to show only imputations assigned to the logged-in user
		$db->where("imputation.iduser", USER_ID);
		// Filtrer également par direction de l'utilisateur pour s'assurer que seules les imputations de la direction sont affichées
		$user_direction = get_active_user('direction');
		if($user_direction) {
			$db->where("destinataire.direction", $user_direction);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->imputation_date_imputation)){
			$vals = explode("-to-", str_replace(" ", "", $request->imputation_date_imputation));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("imputation.date_imputation BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->imputation_iduser)){
			$val = $request->imputation_iduser;
			$db->where("imputation.iduser", $val , "=");
		}
		if(!empty($request->imputation_etat_traitement)){
			$val = $request->imputation_etat_traitement;
			$db->where("imputation.etat_traitement", $val , "=");
		}
		if(!empty($request->imputation_niveau_de_priorite)){
			$val = $request->imputation_niveau_de_priorite;
			$db->where("imputation.niveau_de_priorite", $val , "=");
		}
		if(!empty($request->infos_courrier_expediteur)){
			$val = $request->infos_courrier_expediteur;
			$db->where("infos_courrier.expediteur", $val , "=");
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = get_lang('imputation');
		$this->render_view("imputation/traitement_imputation.php", $data); //render the full page
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function edit_traitement($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("idimputation","etat_traitement","idcourrier","iduser","ftraite","instruction");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'etat_traitement' => 'required',
				'idcourrier' => 'required',
			);
			$this->sanitize_array = array(
				'etat_traitement' => 'sanitize_string',
				'idcourrier' => 'sanitize_string',
				'iduser' => 'sanitize_string',
				'ftraite' => 'sanitize_string',
				'instruction' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("imputation.idimputation", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
		# Statement to execute after adding record
			$db->where("idcourrier", $modeldata['idcourrier']);
$num = $db->getValue("courrier", "numero_courrier");
$db->where("idcourrier", $modeldata['idcourrier']);
$inti = $db->getValue("courrier", "intitule");
$db->where("idcourrier", $modeldata['idcourrier']);
$refc = $db->getValue("courrier", "reference_courrier");
/////////////////////
$today  = datetime_now();
$action = "Traitement imputation courrier numéro  : ".$num." intitulé :".$inti;  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $num,
    "reference_courrier" => $refc,    
    "idcourrier" => $modeldata['idcourrier'],
    "action" => $action
);
$db->insert("evenement", $table_data);
if ($modeldata['etat_traitement']==3 and get_active_user('niveau_imputation')==1)
{
    $etat1 = 5;
    $table_data = array(
        "etat" => $etat1
    );
    $db->where("idcourrier", $modeldata['idcourrier']);
    $bool = $db->update("courrier", $table_data);
    $etat2 = 3; 
    $table_data = array(
    "etat_traitement" => $etat2
    );
    $db->where("origine", USER_ID);
    $db->where("idcourrier", $modeldata['idcourrier']);
    $bool = $db->update("imputation", $table_data);
}

// Auto-retour au chef si niveau 2 termine avec instructions
if ($modeldata['etat_traitement'] == 3 && get_active_user('niveau_imputation') == 2 && !empty($modeldata['instruction'])) {
    // Get original imputation to check compteur_retours
    $db->where('idimputation', $rec_id);
    $original_imput = $db->getOne('imputation', array('compteur_retours'));
    if ($original_imput && $original_imput['compteur_retours'] < 3) {
        $chef_id = get_chef_id($db);
        if ($chef_id) {
            // Create new imputation for chef
            $new_imput_data = array(
                'date_imputation' => datetime_now(),
                'idcourrier' => $modeldata['idcourrier'],
                'iduser' => $chef_id,
                'etat_traitement' => 4, // À valider
                'instruction' => 'Retour pour validation : ' . $modeldata['instruction'],
                'niveau' => 1,
                'origine' => USER_ID,
                'compteur_retours' => 0,
                'delai_traitement' => 7, // Default 7 days, adjust as needed
                'niveau_de_priorite' => 1 // Default priority
            );
            $new_rec_id = $db->insert('imputation', $new_imput_data);

            if ($new_rec_id) {
                // Increment compteur on original
                $db->where('idimputation', $rec_id);
                $db->update('imputation', array('compteur_retours' => $original_imput['compteur_retours'] + 1));

                // Update courrier etat to 4 (En révision)
                $db->where('idcourrier', $modeldata['idcourrier']);
                $db->update('courrier', array('etat' => 4));

                // Email to chef
                $mailer = new Mailer();
                $db->where('iduser', $chef_id);
                $chef_email = $db->getValue('user', 'emailuser');
                if ($chef_email) {
                    $mailer->send_mail($chef_email, "Retour pour validation", "Bonjour,<br> Un courrier traité nécessite votre validation : [Lien vers traitement_imputation].<br>Cordialement<br>SOFT COURRIER");
                }

                // Log
                $retour_action = "Retour automatique au chef pour validation sur courrier numéro : " . $num . " intitulé : " . $inti;
                $retour_table_data = array(
                    "userid" => USER_ID,
                    "numero_courrier" => $num,
                    "reference_courrier" => $refc,
                    "idcourrier" => $modeldata['idcourrier'],
                    "action" => $retour_action
                );
                $db->insert("evenement", $retour_table_data);
            }
        }
    }
}
		# End of after update statement
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
					return $this->redirect("imputation/traitement_imputation");
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						//not an error, but no record was updated
						$page_error = get_lang('aucun_enregistrement_mis_jour');
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("imputation/traitement_imputation");
					}
				}
			}
		}
		$db->where("imputation.idimputation", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("imputation/edit_traitement.php", $data);
	}
	/**
     * Insert new record to the database table
	 * @param $formdata array() from $_POST
     * @return BaseView
     */
	function reimputer($formdata = null){
		// Vérifier que seul un utilisateur de niveau 1 peut réimputer
		if(get_active_user('niveau_imputation') != 1){
			$this->set_page_error(get_lang('acc_s_non_autoris_'));
			return $this->redirect("imputation/traitement_imputation");
		}
		
		if($formdata){
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$request = $this->request;
			//fillable fields
			$fields = $this->fields = array("date_imputation","date_limite_traite","delai_traitement","idcourrier","iduser","division","instruction","niveau_de_priorite","etat_traitement","niveau","origine");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_imputation' => 'required',
				'delai_traitement' => 'required',
				'iduser' => 'required',
				'division' => 'required',
				'niveau_de_priorite' => 'required',
				'etat_traitement' => 'required',
			);
			$this->sanitize_array = array(
				'date_imputation' => 'sanitize_string',
				'date_limite_traite' => 'sanitize_string',
				'delai_traitement' => 'sanitize_string',
				'idcourrier' => 'sanitize_string',
				'iduser' => 'sanitize_string',
				'division' => 'sanitize_string',
				'instruction' => 'sanitize_string',
				'niveau_de_priorite' => 'sanitize_string',
				'etat_traitement' => 'sanitize_string',
				'niveau' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['origine'] = USER_ID;
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
		# Statement to execute after adding record
		/////////// ACTUALISER ETAT DU COURRIER
$et = 4;
$table_data = array(
    "etat" =>  $et
);
$db->where("idcourrier", $modeldata['idcourrier']);
$bool = $db->update("courrier", $table_data);
//////////
$db->where("idcourrier", $modeldata['idcourrier']);
$num = $db->getValue("courrier", "numero_courrier");
$db->where("idcourrier", $modeldata['idcourrier']);
$refc = $db->getValue("courrier", "reference_courrier");
$db->where("idcourrier", $modeldata['idcourrier']);
$inti = $db->getValue("courrier", "intitule");
/////////////////////
$db->where("idcourrier", $modeldata['idcourrier']);
$db->update("courrier", array("division" => $modeldata['division']));
$today  = datetime_now();
$action = "Imputation courrier numéro  : ".$num." intitulé :".$inti;  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $num,
    "reference_courrier" => $refc,    
    "destinataire" =>  $modeldata['iduser'],
    "idcourrier" => $modeldata['idcourrier'],
    "action" => $action
);
$db->insert("evenement", $table_data);
//query the database and return a single field value
		# End of after add statement
					$this->set_flash_msg(get_lang('enregistrement_ajout_avec_succ_s'), "success");
					return	$this->redirect("imputation/traitement_imputation");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = get_lang('ajouter_un_nouveau');
		$this->render_view("imputation/reimputer.php");
	}

}
