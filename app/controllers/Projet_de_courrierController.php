<?php 
/**
 * Projet_de_courrier Page Controller
 * @category  Controller
 */
class Projet_de_courrierController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "projet_de_courrier";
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
		$fields = array("projet_de_courrier.idprojet", 
			"projet_de_courrier.numero_courrier", 
			"projet_de_courrier.reference_courrier", 
			"projet_de_courrier.intitule", 
			"expediteur.expediteur AS expediteur_expediteur", 
			"projet_de_courrier.auteur", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar", 
			"etat_projet_courrier.etat_projet_courrier AS etat_projet_courrier_etat_projet_courrier", 
			"projet_de_courrier.date_creation", 
			"projet_de_courrier.date_cloture", 
			"'Transmissions' AS transmissions", 
			"'Suivi des évènements' AS suivi");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				projet_de_courrier.idprojet LIKE ? OR 
				projet_de_courrier.numero_courrier LIKE ? OR 
				projet_de_courrier.reference_courrier LIKE ? OR 
				projet_de_courrier.intitule LIKE ? OR 
				expediteur.expediteur LIKE ? OR 
				projet_de_courrier.destinataire LIKE ? OR 
				projet_de_courrier.auteur LIKE ? OR 
				projet_de_courrier.etat_projet_de_courrier LIKE ? OR 
				destinataire.iduser LIKE ? OR 
				destinataire.identification LIKE ? OR 
				destinataire.avatar LIKE ? OR 
				expediteur.idexpediteur LIKE ? OR 
				expediteur.cellulaire LIKE ? OR 
				expediteur.ordinaire LIKE ? OR 
				etat_projet_courrier.idetat LIKE ? OR 
				etat_projet_courrier.etat_projet_courrier LIKE ? OR 
				projet_de_courrier.date_creation LIKE ? OR 
				projet_de_courrier.date_cloture LIKE ? OR 
				projet_de_courrier.suivi LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "projet_de_courrier/search.php";
		}
		$db->join("destinataire", "projet_de_courrier.auteur = destinataire.iduser", "LEFT");
		$db->join("expediteur", "projet_de_courrier.destinataire = expediteur.idexpediteur", "INNER");
		$db->join("etat_projet_courrier", "projet_de_courrier.etat_projet_de_courrier = etat_projet_courrier.idetat", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("projet_de_courrier.idprojet", ORDER_TYPE);
		}
		$db->where("projet_de_courrier.auteur", get_active_user('iduser') );
		$db->where(" auteur=".USER_ID);
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->projet_de_courrier_date_creation)){
			$vals = explode("-to-", str_replace(" ", "", $request->projet_de_courrier_date_creation));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("projet_de_courrier.date_creation BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->projet_de_courrier_etat_projet_de_courrier)){
			$val = $request->projet_de_courrier_etat_projet_de_courrier;
			$db->where("projet_de_courrier.etat_projet_de_courrier", $val , "=");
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
		$page_title = $this->view->page_title = get_lang('projet_de_courrier');
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("projet_de_courrier/list.php", $data); //render the full page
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
		$fields = array("projet_de_courrier.idprojet", 
			"projet_de_courrier.intitule", 
			"projet_de_courrier.destinataire", 
			"projet_de_courrier.auteur", 
			"projet_de_courrier.etat_projet_de_courrier", 
			"destinataire.iduser AS destinataire_iduser", 
			"destinataire.identification AS destinataire_identification", 
			"destinataire.avatar AS destinataire_avatar", 
			"expediteur.idexpediteur AS expediteur_idexpediteur", 
			"expediteur.expediteur AS expediteur_expediteur", 
			"expediteur.cellulaire AS expediteur_cellulaire", 
			"expediteur.ordinaire AS expediteur_ordinaire", 
			"etat_projet_courrier.idetat AS etat_projet_courrier_idetat", 
			"etat_projet_courrier.etat_projet_courrier AS etat_projet_courrier_etat_projet_courrier", 
			"projet_de_courrier.date_creation", 
			"projet_de_courrier.date_cloture", 
			"projet_de_courrier.numero_courrier", 
			"projet_de_courrier.reference_courrier");
		$db->where("projet_de_courrier.auteur", get_active_user('iduser') );
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("projet_de_courrier.idprojet", $rec_id);; //select record based on primary key
		}
		$db->join("destinataire", "projet_de_courrier.auteur = destinataire.iduser", "LEFT ");
		$db->join("expediteur", "projet_de_courrier.destinataire = expediteur.idexpediteur", "INNER ");
		$db->join("etat_projet_courrier", "projet_de_courrier.etat_projet_de_courrier = etat_projet_courrier.idetat", "INNER ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$page_title = $this->view->page_title = get_lang('vue_projet_de_courrier');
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
		return $this->render_view("projet_de_courrier/view.php", $record);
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
			$fields = $this->fields = array("date_creation","numero_courrier","reference_courrier","intitule","destinataire","auteur","etat_projet_de_courrier");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_creation' => 'required',
				'numero_courrier' => 'required',
				'intitule' => 'required',
				'destinataire' => 'required',
				'etat_projet_de_courrier' => 'required',
			);
			$this->sanitize_array = array(
				'date_creation' => 'sanitize_string',
				'numero_courrier' => 'sanitize_string',
				'reference_courrier' => 'sanitize_string',
				'intitule' => 'sanitize_string',
				'destinataire' => 'sanitize_string',
				'etat_projet_de_courrier' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['auteur'] = USER_ID;
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
		# Statement to execute after adding record
/////////////////////
$today  = datetime_now();
$action = "Insertion courrier numéro ".$modeldata['numero_courrier']." intitulé : ".$modeldata['intitule'];  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $modeldata['numero_courrier'],
    "reference_courrier" => $modeldata['reference_courrier'],
    "idcourrier" => $rec_id,
    "action" => $action
);
$db->insert("evenement", $table_data);
		# End of after add statement
					$this->set_flash_msg(get_lang('enregistrement_ajout_avec_succ_s'), "success");
					return	$this->redirect("projet_de_courrier");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = get_lang('ajouter_un_nouveau');
		$this->render_view("projet_de_courrier/add.php");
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
		$fields = $this->fields = array("idprojet","date_creation","numero_courrier","reference_courrier","date_cloture","intitule","destinataire","etat_projet_de_courrier");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'date_creation' => 'required',
				'numero_courrier' => 'required',
				'intitule' => 'required',
				'destinataire' => 'required',
				'etat_projet_de_courrier' => 'required',
			);
			$this->sanitize_array = array(
				'date_creation' => 'sanitize_string',
				'numero_courrier' => 'sanitize_string',
				'reference_courrier' => 'sanitize_string',
				'date_cloture' => 'sanitize_string',
				'intitule' => 'sanitize_string',
				'destinataire' => 'sanitize_string',
				'etat_projet_de_courrier' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
		$db->where("projet_de_courrier.auteur", get_active_user('iduser') );
				$db->where("projet_de_courrier.idprojet", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
					return $this->redirect("projet_de_courrier");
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
						return	$this->redirect("projet_de_courrier");
					}
				}
			}
		}
		$db->where("projet_de_courrier.auteur", get_active_user('iduser') );$db->where("projet_de_courrier.idprojet", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("projet_de_courrier/edit.php", $data);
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
		$db->where("projet_de_courrier.idprojet", $arr_rec_id, "in");
		$db->where("projet_de_courrier.auteur", get_active_user('iduser') );
		$bool = $db->delete($tablename);
		if($bool){
			$this->set_flash_msg(get_lang('enregistrement_supprim_avec_succ_s'), "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("projet_de_courrier");
	}
}
