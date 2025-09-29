<?php 
/**
 * Transmission Page Controller
 * @category  Controller
 */
class TransmissionController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "transmission";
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
		$fields = array("transmission.idtransmission",
			"transmission.date_transmission",
			"destinataire.identification AS destinataire_identification",
			"destinataire.avatar AS destinataire_avatar",
			"transmission.fichier_soumis",
			"transmission.fichier_retourne_avec_observations",
			"transmission.idprojet",
			"destinataire2.identification AS destinataire2_identification",
			"destinataire2.avatar AS destinataire2_avatar",
			"transmission.date_reponse",
			"etat_transmission.etat_transmission AS etat_transmission_etat_transmission",
			"etat_transmission.idetat AS etat_transmission_idetat");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				transmission.idtransmission LIKE ? OR 
				transmission.date_transmission LIKE ? OR 
				destinataire.identification LIKE ? OR 
				destinataire.avatar LIKE ? OR 
				transmission.auteur LIKE ? OR 
				transmission.destinataire LIKE ? OR 
				transmission.fichier_soumis LIKE ? OR 
				transmission.fichier_retourne_avec_observations LIKE ? OR 
				transmission.commentaires LIKE ? OR 
				transmission.etat_transmission LIKE ? OR 
				transmission.idprojet LIKE ? OR 
				destinataire.iduser LIKE ? OR 
				etat_transmission.idetat LIKE ? OR 
				destinataire2.iduser LIKE ? OR 
				destinataire2.identification LIKE ? OR 
				destinataire2.avatar LIKE ? OR 
				transmission.date_reponse LIKE ? OR 
				etat_transmission.etat_transmission LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "transmission/search.php";
		}
		$db->join("destinataire", "transmission.auteur = destinataire.iduser", "LEFT");
		$db->join("etat_transmission", "transmission.etat_transmission = etat_transmission.idetat", "LEFT");
		$db->join("destinataire AS destinataire2", "transmission.destinataire = destinataire2.iduser", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("transmission.idtransmission", ORDER_TYPE);
		}
		$db->where(" idprojet=".$_GET['idprojet']);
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
		$page_title = $this->view->page_title = get_lang('transmission');
		$this->render_view("transmission/list.php", $data); //render the full page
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
		$fields = array("transmission.idtransmission", 
			"transmission.auteur", 
			"transmission.destinataire", 
			"transmission.commentaires", 
			"transmission.fichier_soumis", 
			"transmission.fichier_retourne_avec_observations", 
			"transmission.etat_transmission", 
			"transmission.idprojet", 
			"transmission.date_transmission", 
			"transmission.date_reponse", 
			"destinataire.iduser AS destinataire_iduser", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar", 
			"etat_transmission.idetat AS etat_transmission_idetat", 
			"etat_transmission.etat_transmission AS etat_transmission_etat_transmission", 
			"destinataire2.iduser AS destinataire2_iduser", 
			"destinataire2.identification AS destinataire2_identification", 
			"destinataire2.avatar AS destinataire2_avatar");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("transmission.idtransmission", $rec_id);; //select record based on primary key
		}
		$db->join("destinataire", "transmission.auteur = destinataire.iduser", "LEFT ");
		$db->join("etat_transmission", "transmission.etat_transmission = etat_transmission.idetat", "LEFT ");
		$db->join("destinataire AS destinataire2", "transmission.destinataire = destinataire2.iduser", "LEFT ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$page_title = $this->view->page_title = get_lang('vue_transmission');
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
		return $this->render_view("transmission/view.php", $record);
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
			$fields = $this->fields = array("auteur","date_transmission","destinataire","fichier_soumis","etat_transmission","commentaires","idprojet");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_transmission' => 'required',
				'destinataire' => 'required',
				'fichier_soumis' => 'required',
				'etat_transmission' => 'required',
			);
			$this->sanitize_array = array(
				'date_transmission' => 'sanitize_string',
				'destinataire' => 'sanitize_string',
				'fichier_soumis' => 'sanitize_string',
				'etat_transmission' => 'sanitize_string',
				'idprojet' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['auteur'] = USER_ID;
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
		# Statement to execute after adding record
		$db->where("idprojet", $modeldata['idprojet']);
$num = $db->getValue("projet_de_courrier", "numero_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$refc = $db->getValue("projet_de_courrier", "reference_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$inti = $db->getValue("projet_de_courrier", "intitule");
/////////////////////
$today  = datetime_now();
$action = "Transmission envoyée sur projet de courrier  intitulé :".$inti;  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $num,
    "reference_courrier" => $refc,    
    "destinataire" =>  $modeldata['destinataire'],
    "idcourrier" => $modeldata['idprojet'],
    "action" => $action
);
$db->insert("evenement", $table_data);
		# End of after add statement
					$this->set_flash_msg(get_lang('enregistrement_ajout_avec_succ_s'), "success");
					return	$this->redirect("transmission/list?idprojet=" . urlencode($modeldata['idprojet']));
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = get_lang('ajouter_un_nouveau');
		$this->render_view("transmission/add.php");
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
		$fields = $this->fields = array("idtransmission","date_transmission","date_reponse","fichier_soumis","fichier_retourne_avec_observations","etat_transmission","commentaires","idprojet");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_transmission' => 'required',
				'fichier_soumis' => 'required',
				'etat_transmission' => 'required',
			);
			$this->sanitize_array = array(
				'date_transmission' => 'sanitize_string',
				'date_reponse' => 'sanitize_string',
				'fichier_soumis' => 'sanitize_string',
				'fichier_retourne_avec_observations' => 'sanitize_string',
				'etat_transmission' => 'sanitize_string',
				'idprojet' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				// Set destinataire to current user to keep courrier visible in suivi_transmissions
				$modeldata['destinataire'] = USER_ID;
				$db->where("transmission.idtransmission", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				error_log("TransmissionController::edit update result: " . ($bool ? "success" : "failure") . ", rows affected: " . $numRows);
				error_log("Modeldata destinataire: " . $modeldata['destinataire']);
				if($bool && $numRows){
		# Statement to execute after adding record
			$db->where("idprojet", $modeldata['idprojet']);
$num = $db->getValue("projet_de_courrier", "numero_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$refc = $db->getValue("projet_de_courrier", "reference_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$inti = $db->getValue("projet_de_courrier", "intitule");
/////////////////////
$today  = datetime_now();
$action = "Transmission corrigée sur projet de courrier intitulé :".$inti;  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $num,
    "reference_courrier" => $refc,    
    "destinataire" =>  $modeldata['destinataire'],
    "idcourrier" => $modeldata['idprojet'],
    "action" => $action
);
$db->insert("evenement", $table_data);
		# End of after update statement
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
					return $this->redirect("transmission/suivi_transmissions?idprojet=" . urlencode($modeldata['idprojet']));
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
						return	$this->redirect("transmission/suivi_transmissions?idprojet=" . urlencode($modeldata['idprojet']));
					}
				}
			}
		}
		$db->where("transmission.idtransmission", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("transmission/edit.php", $data);
	}
	/**
     * Update single field
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function editfield($rec_id = null, $formdata = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		//editable fields
		$fields = $this->fields = array("idtransmission","date_transmission","date_reponse","fichier_soumis","fichier_retourne_avec_observations","etat_transmission","commentaires","idprojet");
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
				'date_transmission' => 'required',
				'fichier_soumis' => 'required',
				'etat_transmission' => 'required',
			);
			$this->sanitize_array = array(
				'date_transmission' => 'sanitize_string',
				'date_reponse' => 'sanitize_string',
				'fichier_soumis' => 'sanitize_string',
				'fichier_retourne_avec_observations' => 'sanitize_string',
				'etat_transmission' => 'sanitize_string',
				'idprojet' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				// Set destinataire to current user to keep courrier visible in suivi_transmissions
				$modeldata['destinataire'] = USER_ID;
				$db->where("transmission.idtransmission", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				error_log("TransmissionController::editfield update result: " . ($bool ? "success" : "failure") . ", rows affected: " . $numRows);
				error_log("Modeldata destinataire: " . $modeldata['destinataire']);
				if($bool && $numRows){
					return render_json(
						array(
							'num_rows' =>$numRows,
							'rec_id' =>$rec_id,
						)
					);
				}
				else{
					if($db->getLastError()){
						$page_error = $db->getLastError();
					}
					elseif(!$numRows){
						$page_error = get_lang('aucun_enregistrement_mis_jour');
					}
					render_error($page_error);
				}
			}
			else{
				render_error($this->view->page_error);
			}
		}
		return null;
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
		$db->where("transmission.idtransmission", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->set_flash_msg(get_lang('enregistrement_supprim_avec_succ_s'), "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("transmission");
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function suivi_transmissions($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("transmission.idtransmission",
			"transmission.date_transmission",
			"destinataire.identification AS destinataire_identification",
			"destinataire.avatar AS destinataire_avatar",
			"transmission.fichier_soumis",
			"transmission.fichier_retourne_avec_observations",
			"transmission.idprojet",
			"destinataire2.identification AS destinataire2_identification",
			"destinataire2.avatar AS destinataire2_avatar",
			"transmission.date_reponse",
			"etat_transmission.etat_transmission AS etat_transmission_etat_transmission",
			"etat_transmission.idetat AS etat_transmission_idetat");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				transmission.idtransmission LIKE ? OR 
				transmission.date_transmission LIKE ? OR 
				destinataire.identification LIKE ? OR 
				destinataire.avatar LIKE ? OR 
				transmission.auteur LIKE ? OR 
				transmission.destinataire LIKE ? OR 
				transmission.fichier_soumis LIKE ? OR 
				transmission.fichier_retourne_avec_observations LIKE ? OR 
				transmission.commentaires LIKE ? OR 
				transmission.etat_transmission LIKE ? OR 
				transmission.idprojet LIKE ? OR 
				destinataire.iduser LIKE ? OR 
				etat_transmission.idetat LIKE ? OR 
				destinataire2.iduser LIKE ? OR 
				destinataire2.identification LIKE ? OR 
				destinataire2.avatar LIKE ? OR 
				transmission.date_reponse LIKE ? OR 
				etat_transmission.etat_transmission LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "transmission/search.php";
		}
		$db->join("destinataire", "transmission.auteur = destinataire.iduser", "LEFT");
		$db->join("etat_transmission", "transmission.etat_transmission = etat_transmission.idetat", "LEFT");
		$db->join("destinataire AS destinataire2", "transmission.destinataire = destinataire2.iduser", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("transmission.idtransmission", ORDER_TYPE);
		}
		// Ajout debug USER_ID et idprojet
		error_log("USER_ID: " . USER_ID);
		error_log("idprojet: " . (isset($_GET['idprojet']) ? $_GET['idprojet'] : 'non défini'));
		$db->where(" destinataire=".USER_ID);
		if(!empty($_GET['idprojet'])){
			$db->where(" idprojet=".$_GET['idprojet']);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->transmission_date_transmission)){
			$vals = explode("-to-", str_replace(" ", "", $request->transmission_date_transmission));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("transmission.date_transmission BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->transmission_etat_transmission)){
			$val = $request->transmission_etat_transmission;
			$db->where("transmission.etat_transmission", $val , "=");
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
		$page_title = $this->view->page_title = get_lang('transmission');
		$this->render_view("transmission/suivi_transmissions.php", $data); //render the full page
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function traiter($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("idtransmission","date_reponse","fichier_retourne_avec_observations","etat_transmission","commentaires","idprojet");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_reponse' => 'required',
				'fichier_retourne_avec_observations' => 'required',
				'etat_transmission' => 'required',
			);
			$this->sanitize_array = array(
				'date_reponse' => 'sanitize_string',
				'fichier_retourne_avec_observations' => 'sanitize_string',
				'etat_transmission' => 'sanitize_string',
				'idprojet' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				// Set destinataire to current user to keep courrier visible in suivi_transmissions
				$modeldata['destinataire'] = USER_ID;
				$db->where("transmission.idtransmission", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
		# Statement to execute after adding record
			$db->where("idprojet", $modeldata['idprojet']);
$num = $db->getValue("projet_de_courrier", "numero_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$refc = $db->getValue("projet_de_courrier", "reference_courrier");
$db->where("idprojet", $modeldata['idprojet']);
$inti = $db->getValue("projet_de_courrier", "intitule");
/////////////////////
if ($modeldata['idprojet']=="2")
{
    $today  = datetime_now();
    $action = "Transmission traitée et renvoyée sur projet de courrier intitulé :".$inti;  
    $table_data = array(
        "userid" => get_active_user('iduser'),
        "numero_courrier" => $num,
        "reference_courrier" => $refc,    
        "idcourrier" => $modeldata['idprojet'],
        "action" => $action
    );
    $db->insert("evenement", $table_data);
}

// Auto-archivage si etat_transmission = 3 (Approuvé)
if ($modeldata['etat_transmission'] == 3) {
    $db->where('idcourrier', $modeldata['idprojet']);
    $db->update('courrier', array(
        'etat' => 6,
        'date_archivage' => datetime_now(),
        'archive_par' => USER_ID
    ));

    // Log archivage
    $archive_action = "Archivage final du courrier numéro : " . $num . " intitulé : " . $inti;
    $archive_table_data = array(
        "userid" => USER_ID,
        "numero_courrier" => $num,
        "reference_courrier" => $refc,
        "idcourrier" => $modeldata['idprojet'],
        "action" => $archive_action
    );
    $db->insert("evenement", $archive_table_data);
}
		# End of after update statement
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
return $this->redirect("transmission/suivi_transmissions?idprojet=" . urlencode($modeldata['idprojet']));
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
						return	$this->redirect("transmission/suivi_transmissions");
					}
				}
			}
		}
		$db->where("transmission.idtransmission", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("transmission/traiter.php", $data);
	}
}
