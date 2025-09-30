 <?php 
/**
 * Courrier Page Controller
 * @category  Controller
 */
class CourrierController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "courrier";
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
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
		"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"courrier.etat",
			"etat.etat AS etat_etat",
			"'IMPUTATIONS' AS Imputation");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				droit_lister.iddroit_lister LIKE ? OR 
				droit_lister.roles LIKE ? OR 
				droit_lister.etat_courrier LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		// Appliquer le filtrage hiérarchique selon le niveau de l'utilisateur
		$this->applyHierarchicalFiltering($db, $request);

		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_etat)){
			$val = $request->courrier_etat;
			$db->where("courrier.etat", $val , "=");
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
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
		$page_title = $this->view->page_title = get_lang('gestion_courrier');
		$this->render_view("courrier/list.php", $data); //render the full page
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
		$fields = array("courrier.idcourrier", 
			"courrier.date_courrier", 
			"courrier.date_reception", 
			"courrier.expediteur", 
			"courrier.intitule", 
			"courrier.objet", 
			"courrier.fichier", 
			"courrier.sens", 
			"courrier.nature", 
			"courrier.etat", 
			"etat.idetat AS etat_idetat", 
			"etat.etat AS etat_etat", 
			"droit_lister.iddroit_lister AS droit_lister_iddroit_lister", 
			"droit_lister.roles AS droit_lister_roles", 
			"droit_lister.etat_courrier AS droit_lister_etat_courrier", 
			"courrier.numero_courrier", 
			"courrier.date_saisie", 
			"courrier.reference_courrier");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("courrier.idcourrier", $rec_id);; //select record based on primary key
		}
		$db->join("etat", "courrier.etat = etat.idetat", "INNER ");
		$db->join("droit_lister", "courrier.etat = droit_lister.etat_courrier", "LEFT ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$page_title = $this->view->page_title = get_lang('vue_courrier');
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
		return $this->render_view("courrier/view.php", $record);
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
			$fields = $this->fields = array("sens","nature","reference_courrier","date_courrier","date_reception","numero_courrier","expediteur","intitule","objet","fichier");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'sens' => 'required',
				'nature' => 'required',
				'reference_courrier' => 'required',
				'date_courrier' => 'required',
				'date_reception' => 'required',
				'numero_courrier' => 'required',
				'expediteur' => 'required',
				'intitule' => 'required',
				'objet' => 'required',
				'fichier' => 'required',
			);
			$this->sanitize_array = array(
				'sens' => 'sanitize_string',
				'nature' => 'sanitize_string',
				'reference_courrier' => 'sanitize_string',
				'date_courrier' => 'sanitize_string',
				'date_reception' => 'sanitize_string',
				'numero_courrier' => 'sanitize_string',
				'expediteur' => 'sanitize_string',
				'intitule' => 'sanitize_string',
				'fichier' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			//Check if Duplicate Record Already Exit In The Database
			$db->where("numero_courrier", $modeldata['numero_courrier']);
			if($db->has($tablename)){
				$this->view->page_error[] = $modeldata['numero_courrier'].get_lang('_existe_d_j_');
			} 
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
					return	$this->redirect("courrier");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = get_lang('ajouter_un_nouveau');
		$this->render_view("courrier/add.php");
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
		$fields = $this->fields = array("idcourrier","etat","nature","reference_courrier","date_courrier","date_reception","numero_courrier","expediteur","intitule","objet","fichier");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'etat' => 'required',
				'nature' => 'required',
				'reference_courrier' => 'required',
				'date_courrier' => 'required',
				'date_reception' => 'required',
				'numero_courrier' => 'required',
				'expediteur' => 'required',
				'intitule' => 'required',
				'objet' => 'required',
				'fichier' => 'required',
			);
			$this->sanitize_array = array(
				'etat' => 'sanitize_string',
				'nature' => 'sanitize_string',
				'reference_courrier' => 'sanitize_string',
				'date_courrier' => 'sanitize_string',
				'date_reception' => 'sanitize_string',
				'numero_courrier' => 'sanitize_string',
				'expediteur' => 'sanitize_string',
				'intitule' => 'sanitize_string',
				'fichier' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			//Check if Duplicate Record Already Exit In The Database
			if(isset($modeldata['numero_courrier'])){
				$db->where("numero_courrier", $modeldata['numero_courrier'])->where("idcourrier", $rec_id, "!=");
				if($db->has($tablename)){
					$this->view->page_error[] = $modeldata['numero_courrier'].get_lang('_existe_d_j_');
				}
			} 
			if($this->validated()){
				$db->where("courrier.idcourrier", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
		# Statement to execute after adding record
/////////////////////
$today  = datetime_now();
$action = "Modification- Transmission courrier numéro ".$modeldata['numero_courrier']." intitulé : ".$modeldata['intitule'];  
$table_data = array(
    "userid" => get_active_user('iduser'),
    "numero_courrier" => $modeldata['numero_courrier'],
    "reference_courrier" => $modeldata['reference_courrier'],
    "idcourrier" => $rec_id,
    "action" => $action
);
$db->insert("evenement", $table_data);
		# End of after update statement
					$this->set_flash_msg(get_lang('enregistrement_mis_jour_avec_succ_s'), "success");
					return $this->redirect("courrier");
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
						return	$this->redirect("courrier");
					}
				}
			}
		}
		$db->where("courrier.idcourrier", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = get_lang('modifier');
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("courrier/edit.php", $data);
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
		$db->where("courrier.idcourrier", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->set_flash_msg(get_lang('enregistrement_supprim_avec_succ_s'), "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("courrier");
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function courriersaimputer($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
			"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"etat.etat AS etat_etat",
			"CONCAT('Imputer-',idcourrier) AS Imputer");
		$pagination = $this->get_pagination(2000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				roles_courrier.id LIKE ? OR 
				roles_courrier.roles LIKE ? OR 
				roles_courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				courrier.Imputer LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		// Appliquer le filtrage hiérarchique selon le niveau de l'utilisateur
		$this->applyHierarchicalFiltering($db, $request);

		$db->join("roles_courrier", "courrier.etat = roles_courrier.etat", "INNER");
		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		$db->where("(roles_courrier.roles = ? OR courrier.etat = 3)", array(USER_ROLE));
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
		$page_title = $this->view->page_title = get_lang('gestion_courrier');
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("courrier/courriersaimputer.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function courrier_sauve($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier", 
			"courrier.date_courrier", 
			"courrier.date_reception", 
			"courrier.intitule", 
			"courrier.objet", 
			"courrier.fichier", 
			"etat.etat AS etat_etat", 
			"'IMPUTATIONS' AS Imputation", 
			"courrier.numero_courrier", 
			"courrier.date_saisie", 
			"courrier.reference_courrier");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				roles_courrier.id LIKE ? OR 
				roles_courrier.roles LIKE ? OR 
				roles_courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				courrier.Imputation LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.reference_courrier LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		$db->join("roles_courrier", "courrier.etat = roles_courrier.etat", "INNER");
		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		$db->where(" roles_courrier.roles='".USER_ROLE."'");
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
		$page_title = $this->view->page_title = get_lang('gestion_courrier');
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("courrier/courrier_sauve.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function recherche($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier", 
			"courrier.reference_courrier", 
			"courrier.numero_courrier", 
			"courrier.date_saisie", 
			"courrier.date_courrier", 
			"courrier.date_reception", 
			"courrier.expediteur", 
			"courrier.intitule", 
			"courrier.objet", 
			"courrier.fichier", 
			"etat.etat AS etat_etat", 
			"'Suivi évènements' AS suivi");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				droit_lister.iddroit_lister LIKE ? OR 
				droit_lister.roles LIKE ? OR 
				droit_lister.etat_courrier LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		// Filtrer d'abord par les droits d'accès avant la jointure
		$db->where("courrier.etat<>6");
		$db->join("droit_lister", "courrier.etat = droit_lister.etat_courrier", "LEFT");
		$db->where("droit_lister.roles", USER_ROLE);
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_date_reception)){
			$vals = explode("-to-", str_replace(" ", "", $request->courrier_date_reception));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("courrier.date_reception BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
		}
		if(!empty($request->courrier_etat)){
			$val = $request->courrier_etat;
			$db->where("courrier.etat", $val , "=");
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
		$page_title = $this->view->page_title = get_lang('gestion_courrier');
		$this->render_view("courrier/recherche.php", $data); //render the full page
	}

	/**
     * List page records for Courriers par Direction
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function list_par_direction($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
			"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"courrier.etat",
			"etat.etat AS etat_etat",
			"imputation.date_imputation",
			"imputation.delai_traitement",
			"imputation.date_limite_traite",
			"etat_imputation.etat_imputation AS etat_traitement_etat",
			"instructions.instruction AS instructions_instruction",
			"niveau_de_priorite.niveau_de_priorite AS priorite_niveau",
			"imputation.idimputation",
			"'Courriers par Direction' AS view_mode");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				droit_lister.iddroit_lister LIKE ? OR 
				droit_lister.roles LIKE ? OR 
				droit_lister.etat_courrier LIKE ? OR
				imputation.date_imputation LIKE ? OR
				imputation.delai_traitement LIKE ? OR
				imputation.date_limite_traite LIKE ? OR
				etat_imputation.etat_imputation LIKE ? OR
				instructions.instruction LIKE ? OR
				niveau_de_priorite.niveau_de_priorite LIKE ? OR
				imputation.idimputation LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}

		// Appliquer le filtrage hiérarchique selon le niveau de l'utilisateur
		$this->applyHierarchicalFiltering($db, $request);

		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		$db->join("imputation", "courrier.idcourrier = imputation.idcourrier", "LEFT");
		$db->join("user", "imputation.iduser = user.iduser", "LEFT");
		$db->join("etat_imputation", "imputation.etat_traitement = etat_imputation.idetatimputation", "LEFT");
		$db->join("instructions", "imputation.instruction = instructions.idinst", "LEFT");
		$db->join("niveau_de_priorite", "imputation.niveau_de_priorite = niveau_de_priorite.idniveau", "LEFT");
		$db->where("courrier.etat <> 6");
		$user_direction = get_active_user('direction');
		$user_division = get_active_user('division');
		$db->where("(imputation.iduser = ? OR courrier.direction = ? OR courrier.division = ?)", array(USER_ID, $user_direction, $user_division));
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("courrier.idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_etat)){
			$val = $request->courrier_etat;
			$db->where("courrier.etat", $val , "=");
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
		}
		if(!empty($request->courrier_division)){
			$val = $request->courrier_division;
			$db->where("courrier.division", $val , "=");
		}
		if(!empty($request->imputation_date_imputation)){
			$vals = explode("-to-", str_replace(" ", "", $request->imputation_date_imputation));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("imputation.date_imputation BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->imputation_etat_traitement)){
			$val = $request->imputation_etat_traitement;
			$db->where("imputation.etat_traitement", $val , "=");
		}
		if(!empty($request->imputation_niveau_de_priorite)){
			$val = $request->imputation_niveau_de_priorite;
			$db->where("imputation.niveau_de_priorite", $val , "=");
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		if(	!empty($records)){
			foreach($records as &$record){
				$record['date_courrier'] = format_date($record['date_courrier'],'d-m-Y');
				$record['date_reception'] = format_date($record['date_reception'],'d-m-Y');
				$record['date_saisie'] = format_date($record['date_saisie'],'d-m-Y');
				if(!empty($record['date_imputation'])) {
					$record['date_imputation'] = format_date($record['date_imputation'],'d-m-Y');
				}
				if(!empty($record['date_limite_traite'])) {
					$record['date_limite_traite'] = format_date($record['date_limite_traite'],'d-m-Y');
				}
			}
		}
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = get_lang('courriers_par_direction');
		// Vérifier si la vue partielle existe et l'utiliser à la place de la vue normale
		$partial_view_path = "partials/courrier/list_par_direction.php";
		if(file_exists(ROOT . "app/views/" . $partial_view_path)){
			$this->render_view($partial_view_path, $data);
		} else {
			$this->render_view("courrier/list_par_direction.php", $data);
		}
	}

	/**
     * List page records for Traitement Courriers (for Directeur Général)
     * Filter for etat=5 (pending processing), hierarchical filtering
     * @param $fieldname (filter record by a field)
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function traitement($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
			"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"courrier.etat",
			"etat.etat AS etat_etat",
			"imputation.date_imputation",
			"imputation.delai_traitement",
			"imputation.date_limite_traite",
			"etat_imputation.etat_imputation AS etat_traitement_etat",
			"instructions.instruction AS instructions_instruction",
			"niveau_de_priorite.niveau_de_priorite AS priorite_niveau",
			"imputation.idimputation",
			"'Traitement Courriers' AS view_mode");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search);
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				droit_lister.iddroit_lister LIKE ? OR 
				droit_lister.roles LIKE ? OR 
				droit_lister.etat_courrier LIKE ? OR
				imputation.date_imputation LIKE ? OR
				imputation.delai_traitement LIKE ? OR
				imputation.date_limite_traite LIKE ? OR
				etat_imputation.etat_imputation LIKE ? OR
				instructions.instruction LIKE ? OR
				niveau_de_priorite.niveau_de_priorite LIKE ? OR
				imputation.idimputation LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}

		// Appliquer le filtrage hiérarchique selon le niveau de l'utilisateur
		$this->applyHierarchicalFiltering($db, $request);

		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		$db->join("imputation", "courrier.idcourrier = imputation.idcourrier", "LEFT");
		$db->join("user", "imputation.iduser = user.iduser", "LEFT");
		$db->join("etat_imputation", "imputation.etat_traitement = etat_imputation.idetatimputation", "LEFT");
		$db->join("instructions", "imputation.instruction = instructions.idinst", "LEFT");
		$db->join("niveau_de_priorite", "imputation.niveau_de_priorite = niveau_de_priorite.idniveau", "LEFT");
		$db->where("courrier.etat <> 6");
		$db->where("courrier.etat IN (4,5)"); // En cours or pending processing for director
		if(USER_ROLE == 1 || USER_ROLE == 33 || USER_ROLE == 5){
			// For admin/director roles, show all
		} else {
			$user_direction = get_active_user('direction');
			if($user_direction) {
				$db->where("courrier.direction", $user_direction);
			}
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("courrier.idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_etat)){
			$val = $request->courrier_etat;
			$db->where("courrier.etat", $val , "=");
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
		}
		if(!empty($request->courrier_division)){
			$val = $request->courrier_division;
			$db->where("courrier.division", $val , "=");
		}
		if(!empty($request->imputation_date_imputation)){
			$vals = explode("-to-", str_replace(" ", "", $request->imputation_date_imputation));
			$startdate = $vals[0];
			$enddate = $vals[1];
			$db->where("imputation.date_imputation BETWEEN '$startdate' AND '$enddate'");
		}
		if(!empty($request->imputation_etat_traitement)){
			$val = $request->imputation_etat_traitement;
			$db->where("imputation.etat_traitement", $val , "=");
		}
		if(!empty($request->imputation_niveau_de_priorite)){
			$val = $request->imputation_niveau_de_priorite;
			$db->where("imputation.niveau_de_priorite", $val , "=");
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		if(	!empty($records)){
			foreach($records as &$record){
				$record['date_courrier'] = format_date($record['date_courrier'],'d-m-Y');
				$record['date_reception'] = format_date($record['date_reception'],'d-m-Y');
				$record['date_saisie'] = format_date($record['date_saisie'],'d-m-Y');
				if(!empty($record['date_imputation'])) {
					$record['date_imputation'] = format_date($record['date_imputation'],'d-m-Y');
				}
				if(!empty($record['date_limite_traite'])) {
					$record['date_limite_traite'] = format_date($record['date_limite_traite'],'d-m-Y');
				}
			}
		}
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = get_lang('traitement_courriers');
		$this->render_view("courrier/traitement.php", $data); //render the full page
	}

	/**
     * List unimputed courriers (etat=1) for direct treatment by directeur général (role 33)
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function traitement_direct($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
			"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"etat.etat AS etat_etat",
			"CONCAT('Traiter-',idcourrier) AS Traiter");
		$pagination = $this->get_pagination(2000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				courrier.idcourrier LIKE ? OR 
				courrier.reference_courrier LIKE ? OR 
				courrier.date_courrier LIKE ? OR 
				courrier.date_reception LIKE ? OR 
				courrier.numero_courrier LIKE ? OR 
				courrier.date_saisie LIKE ? OR 
				courrier.expediteur LIKE ? OR 
				courrier.intitule LIKE ? OR 
				courrier.objet LIKE ? OR 
				courrier.fichier LIKE ? OR 
				courrier.sens LIKE ? OR 
				courrier.nature LIKE ? OR 
				courrier.date_deleted LIKE ? OR 
				courrier.is_deleted LIKE ? OR 
				courrier.etat LIKE ? OR 
				etat.idetat LIKE ? OR 
				etat.etat LIKE ? OR 
				courrier.Traiter LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		// Appliquer le filtrage hiérarchique seulement si pas role 33 (bypass complet pour directeur général)
		if(USER_ROLE != 33) {
			$this->applyHierarchicalFiltering($db, $request);
		}
		// Filtrer sur etat=1 pour tous (mais role 33 voit tout sans restriction hiérarchique)
		$db->where("courrier.etat", 1);

		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("idcourrier", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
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
		$page_title = get_lang('traitement_courriers_direct');
		$this->view->page_title = $page_title;
		$data->page_title = $page_title;
		$data->report_filename = date('Y-m-d') . '-' . $page_title;
		$data->report_title = $page_title;
		$data->report_layout = "report_layout.php";
		$data->report_paper_size = "A4";
		$data->report_orientation = "portrait";
		$data->search_template = "courrier/search.php";

		// Fetch expediteurs for the filter dropdown
		$db_exped = $this->GetModel();
		$expediteurs = $db_exped->get("expediteur", null, array("idexpediteur", "expediteur"));
		$data->expediteurs = $expediteurs;

		$this->render_view("courrier/traitement_direct.php", $data); //render the full page
	}

	/**
     * Traiter un courrier directement (pour directeur général, role 33)
     * @param $courrier_id ID du courrier à traiter
     * @return JSON response
     */
	function traiter_direct($courrier_id = null) {
		if(!$courrier_id) {
			$response = array('success' => false, 'message' => 'ID du courrier manquant');
			echo json_encode($response);
			return;
		}

		// Vérifier que l'utilisateur est directeur général (role 33)
		if(USER_ROLE != 33) {
			$response = array('success' => false, 'message' => 'Vous n\'avez pas les droits pour traiter directement ce courrier');
			echo json_encode($response);
			return;
		}

		$db = $this->GetModel();

		// Récupérer les informations du courrier
		$db->where("idcourrier", $courrier_id);
		$courrier = $db->getOne("courrier", array("idcourrier", "numero_courrier", "intitule", "etat"));

		if(!$courrier) {
			$response = array('success' => false, 'message' => 'Courrier non trouvé');
			echo json_encode($response);
			return;
		}

		// Vérifier que le courrier est non imputé (etat=1)
		if($courrier['etat'] != 1) {
			$response = array('success' => false, 'message' => 'Ce courrier ne peut pas être traité directement (doit être non imputé)');
			echo json_encode($response);
			return;
		}

		// Mettre à jour l'état du courrier à traité (etat=4)
		$db->where("idcourrier", $courrier_id);
		$update_data = array(
			'etat' => 4, // État traité
			'traite_par' => USER_ID,
			'date_traitement' => datetime_now()
		);

		$bool = $db->update("courrier", $update_data);

		if($bool) {
			// Log de l'action dans evenement
			$action = "Traitement direct du courrier numéro " . $courrier['numero_courrier'] . " intitulé : " . $courrier['intitule'];
			$table_data = array(
				"userid" => get_active_user('iduser'),
				"numero_courrier" => $courrier['numero_courrier'],
				"reference_courrier" => $courrier['reference_courrier'] ?? '',
				"idcourrier" => $courrier_id,
				"action" => $action
			);
			$db->insert("evenement", $table_data);

			$response = array('success' => true, 'message' => 'Courrier traité directement avec succès');
		} else {
			$response = array('success' => false, 'message' => 'Erreur lors du traitement direct du courrier');
		}

		echo json_encode($response);
	}

	/**
     * Apply hierarchical filtering based on user level
     * @param $db Database object
     * @param $request Request object
     */
	private function applyHierarchicalFiltering($db, $request) {
		$user_level = get_active_user('niveau_imputation');
		$user_direction = get_active_user('direction');
		$user_division = get_active_user('division');
		$user_role = USER_ROLE;

		// Join avec les tables nécessaires
		$db->join("etat as etat_filter", "courrier.etat = etat_filter.idetat", "LEFT");
		$db->join("droit_lister", "courrier.etat = droit_lister.etat_courrier", "LEFT");

		// Filtrer d'abord par les droits d'accès avant la jointure
		$db->where("courrier.etat<>6");

		// L'ADMINISTRATEUR (role_id = 1) A ACCÈS À TOUS LES COURRIERS
		if($user_role == 1) {
			// L'administrateur peut voir tous les courriers sans restriction
			// Ne filtrer que les enregistrements qui ont des droits d'accès OU qui n'ont pas besoin de droits spécifiques
			$db->where("(droit_lister.roles = ? OR droit_lister.roles IS NULL OR droit_lister.roles = '*')", array($user_role));
			return; // Sortir de la fonction pour l'admin
		}

		// Ne filtrer que les enregistrements qui ont des droits d'accès OU qui n'ont pas besoin de droits spécifiques
		$db->where("(droit_lister.roles = ? OR droit_lister.roles IS NULL)", array($user_role));

		// Filtrage hiérarchique selon le niveau de l'utilisateur (SAUF POUR L'ADMIN)
		switch($user_level) {
			case 1: // Niveau 1 - Directeurs et Coordonnateurs
				// Peuvent voir tous les courriers de leur direction, sauf pour le rôle 5 (Directeur)
				if($user_role != 5 && $user_direction) {
					$db->where("courrier.direction", $user_direction);
				}
				break;

			case 2: // Niveau 2 - Collaborateurs internes
				// Peuvent voir les courriers qui leur sont assignés ou de leur division
				if($user_division) {
					$db->where("courrier.division", $user_division);
				}
				// Removed reference to non-existent 'courrier.assigne_a' column
				// $db->where("(courrier.assigne_a = ? OR courrier.division = ?)", array(USER_ID, $user_division));
				break;

			default: // Full access ou autres niveaux
				// Pas de filtrage supplémentaire
				break;
		}

		// Appliquer le filtrage par direction pour tous les utilisateurs non-admin et non-directeur général
		if($user_role != 1 && $user_role != 5 && $user_direction) {
			$db->where("(courrier.direction = ? OR imputation.iduser = ?)", array($user_direction, USER_ID));
		}
	}

	/**
     * Imputer un courrier au niveau 2
     * @param $courrier_id ID du courrier à imputer
     * @return JSON response
     */
	function imputer_courrier($courrier_id = null) {
		if(!$courrier_id) {
			$this->set_flash_msg("ID du courrier manquant", "danger");
			return $this->redirect("courrier");
		}

		$db = $this->GetModel();
		$user_level = get_active_user('niveau_imputation');

		// Vérifier que l'utilisateur a le droit d'imputer (niveau 1)
		if($user_level != 1) {
			$response = array('success' => false, 'message' => 'Vous n\'avez pas les droits pour imputer ce courrier');
			echo json_encode($response);
			return;
		}

		// Récupérer les informations du courrier
		$db->where("idcourrier", $courrier_id);
		$courrier = $db->getOne("courrier", array("idcourrier", "numero_courrier", "intitule", "etat"));

		if(!$courrier) {
			$response = array('success' => false, 'message' => 'Courrier non trouvé');
			echo json_encode($response);
			return;
		}

		// Vérifier que le courrier est dans un état imputable
		if($courrier['etat'] != 1) { // 1 = Nouveau
			$response = array('success' => false, 'message' => 'Ce courrier ne peut pas être imputé dans son état actuel');
			echo json_encode($response);
			return;
		}

		// Mettre à jour l'état du courrier (par exemple état 2 = Imputé)
		$db->where("idcourrier", $courrier_id);
		$update_data = array(
			'etat' => 2, // État imputé
			'impute_par' => USER_ID,
			'date_imputation' => datetime_now()
		);

		$bool = $db->update("courrier", $update_data);

		if($bool) {
			// Log de l'action
			$action = "Imputation du courrier numéro " . $courrier['numero_courrier'] . " intitulé : " . $courrier['intitule'];
			$table_data = array(
				"userid" => get_active_user('iduser'),
				"numero_courrier" => $courrier['numero_courrier'],
				"idcourrier" => $courrier_id,
				"action" => $action
			);
			$db->insert("evenement", $table_data);

			$response = array('success' => true, 'message' => 'Courrier imputé avec succès');
		} else {
			$response = array('success' => false, 'message' => 'Erreur lors de l\'imputation du courrier');
		}

		echo json_encode($response);
	}

	/**
     * Traiter un courrier (niveau 2)
     * @param $courrier_id ID du courrier à traiter
     * @return JSON response
     */
	function traiter_courrier($courrier_id = null) {
		if(!$courrier_id) {
			$this->set_flash_msg("ID du courrier manquant", "danger");
			return $this->redirect("courrier");
		}

		$db = $this->GetModel();
		$user_level = get_active_user('niveau_imputation');

		// Vérifier que l'utilisateur a le droit de traiter (niveau 2)
		if($user_level != 2) {
			$response = array('success' => false, 'message' => 'Vous n\'avez pas les droits pour traiter ce courrier');
			echo json_encode($response);
			return;
		}

		// Récupérer les informations du courrier
		$db->where("idcourrier", $courrier_id);
		$courrier = $db->getOne("courrier", array("idcourrier", "numero_courrier", "intitule", "etat", "assigne_a"));

		if(!$courrier) {
			$response = array('success' => false, 'message' => 'Courrier non trouvé');
			echo json_encode($response);
			return;
		}

		// Vérifier que le courrier est assigné à l'utilisateur ou qu'il peut le traiter
		if($courrier['assigne_a'] != USER_ID && $courrier['etat'] != 2) {
			$response = array('success' => false, 'message' => 'Ce courrier ne vous est pas assigné ou n\'est pas dans un état traitable');
			echo json_encode($response);
			return;
		}

		// Mettre à jour l'état du courrier (par exemple état 4 = Traité)
		$db->where("idcourrier", $courrier_id);
		$update_data = array(
			'etat' => 4, // État traité
			'traite_par' => USER_ID,
			'date_traitement' => datetime_now()
		);

		$bool = $db->update("courrier", $update_data);

		if($bool) {
			// Log de l'action
			$action = "Traitement du courrier numéro " . $courrier['numero_courrier'] . " intitulé : " . $courrier['intitule'];
			$table_data = array(
				"userid" => get_active_user('iduser'),
				"numero_courrier" => $courrier['numero_courrier'],
				"idcourrier" => $courrier_id,
				"action" => $action
			);
			$db->insert("evenement", $table_data);

			$response = array('success' => true, 'message' => 'Courrier traité avec succès');
		} else {
			$response = array('success' => false, 'message' => 'Erreur lors du traitement du courrier');
		}

		echo json_encode($response);
	}

	/**
     * Transmettre avec imputation (après validation etat=5)
     * @param $idcourrier ID du courrier
     * @return JSON response
     */
	function transmettre_avec_imputation($idcourrier = null) {
		if(!$idcourrier) {
			$response = array('success' => false, 'message' => 'ID du courrier manquant');
			echo json_encode($response);
			return;
		}

		$db = $this->GetModel();
		$formdata = $this->request->params; // Assume POST data

		// Vérifier etat=5 et droits (niveau 1)
		$db->where('idcourrier', $idcourrier);
		$courrier = $db->getOne('courrier', array('idcourrier', 'numero_courrier', 'intitule', 'etat'));
		if(!$courrier || $courrier['etat'] != 5 || get_active_user('niveau_imputation') != 1) {
			$response = array('success' => false, 'message' => 'Courrier non éligible pour transmission');
			echo json_encode($response);
			return;
		}

		$destinataire_id = isset($formdata['iduser']) ? $formdata['iduser'] : null;
		$fichier = isset($formdata['fichier']) ? $formdata['fichier'] : null;
		$commentaires = isset($formdata['commentaires']) ? $formdata['commentaires'] : '';

		if($destinataire_id) {
			// Créer imputation pour destinataire (niveau 2)
			$imput_data = array(
				'date_imputation' => datetime_now(),
				'idcourrier' => $idcourrier,
				'iduser' => $destinataire_id,
				'etat_traitement' => 1, // En attente
				'instruction' => $commentaires,
				'niveau' => 2,
				'origine' => USER_ID,
				'delai_traitement' => 7,
				'niveau_de_priorite' => 1,
				'compteur_retours' => 0
			);
			$db->insert('imputation', $imput_data);

			// Créer transmission
			$trans_data = array(
				'idprojet' => $idcourrier, // Use idprojet as per table
				'destinataire' => $destinataire_id, // destinataire
				'fichier_soumis' => $fichier,
				'commentaires' => $commentaires,
				'etat_transmission' => 1, // Envoyé
				'date_transmission' => datetime_now(),
				'auteur' => USER_ID
			);
			$db->insert('transmission', $trans_data); // Assume table 'transmission'

			// Update courrier etat=4 (en traitement)
			$db->where('idcourrier', $idcourrier);
			$db->update('courrier', array('etat' => 4));

			// Email
			$mailer = new Mailer();
			$db->where('iduser', $destinataire_id);
			$email = $db->getValue('user', 'emailuser');
			if($email) {
				$mailer->send_mail($email, "Transmission courrier", "Bonjour,<br> Courrier transmis pour traitement : [Lien].<br>Cordialement<br>SOFT COURRIER");
			}

			// Log
			$action = "Transmission avec imputation du courrier numéro " . $courrier['numero_courrier'];
			$table_data = array(
				"userid" => USER_ID,
				"numero_courrier" => $courrier['numero_courrier'],
				"idcourrier" => $idcourrier,
				"action" => $action
			);
			$db->insert("evenement", $table_data);

			$response = array('success' => true, 'message' => 'Transmission et imputation créées');
		} else {
			// Archivage si pas de destinataire
			$db->where('idcourrier', $idcourrier);
			$db->update('courrier', array(
				'etat' => 6,
				'date_archivage' => datetime_now(),
				'archive_par' => USER_ID
			));

			// Log archivage
			$action = "Archivage final du courrier numéro " . $courrier['numero_courrier'];
			$table_data = array(
				"userid" => USER_ID,
				"numero_courrier" => $courrier['numero_courrier'],
				"idcourrier" => $idcourrier,
				"action" => $action
			);
			$db->insert("evenement", $table_data);

			$response = array('success' => true, 'message' => 'Courrier archivé');
		}

		echo json_encode($response);
	}

	/**
     * List archived courriers (etat=6)
     * @param $fieldname (filter record by a field)
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function archives($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("courrier.idcourrier",
			"courrier.reference_courrier",
		"courrier.date_courrier",
			"courrier.date_reception",
			"courrier.numero_courrier",
			"courrier.date_saisie",
			"expediteur.expediteur AS expediteur_nom",
			"courrier.intitule",
			"courrier.objet",
			"courrier.fichier",
			"courrier.etat",
			"etat.etat AS etat_etat",
			"courrier.date_archivage",
			"courrier.archive_par");
		$pagination = $this->get_pagination(1000); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search);
			$search_condition = "(
				courrier.idcourrier LIKE ? OR
				courrier.reference_courrier LIKE ? OR
				courrier.date_courrier LIKE ? OR
				courrier.date_reception LIKE ? OR
				courrier.numero_courrier LIKE ? OR
				courrier.date_saisie LIKE ? OR
				courrier.expediteur LIKE ? OR
				courrier.intitule LIKE ? OR
				courrier.objet LIKE ? OR
				courrier.fichier LIKE ? OR
				courrier.sens LIKE ? OR
				courrier.nature LIKE ? OR
				courrier.date_deleted LIKE ? OR
				courrier.is_deleted LIKE ? OR
				courrier.etat LIKE ? OR
				etat.idetat LIKE ? OR
				etat.etat LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "courrier/search.php";
		}
		// Appliquer le filtrage hiérarchique selon le niveau de l'utilisateur
		$this->applyHierarchicalFiltering($db, $request);

		$db->join("etat", "courrier.etat = etat.idetat", "INNER");
		$db->join("expediteur", "courrier.expediteur = expediteur.idexpediteur", "LEFT");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("courrier.date_archivage", "DESC");
		}
		$db->groupBy("courrier.idcourrier");
		$db->where("courrier.etat", 6); // Only archived
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->courrier_etat)){
			$val = $request->courrier_etat;
			$db->where("courrier.etat", $val , "=");
		}
		if(!empty($request->courrier_expediteur)){
			$val = $request->courrier_expediteur;
			$db->where("courrier.expediteur", $val , "=");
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
		$page_title = $this->view->page_title = get_lang('archives_courrier');
		$this->render_view("courrier/archives.php", $data); //render the full page
	}
}
