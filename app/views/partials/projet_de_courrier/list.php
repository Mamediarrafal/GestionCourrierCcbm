<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("projet_de_courrier/add");
$can_edit = ACL::is_allowed("projet_de_courrier/edit");
$can_view = ACL::is_allowed("projet_de_courrier/view");
$can_delete = ACL::is_allowed("projet_de_courrier/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "list-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data From Controller
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_footer = $this->show_footer;
$show_pagination = $this->show_pagination;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="grid" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title"><?php print_lang('suivi_des_projets_de_courrier'); ?></h4>
                </div>
                <div class="col-sm-3 ">
                    <?php if($can_add){ ?>
                    <a  class="btn btn btn-primary my-1" href="<?php print_link("projet_de_courrier/add") ?>">
                        <i class="material-icons">add</i>                               
                        <?php print_lang('ajouter_un_nouveau'); ?> 
                    </a>
                    <?php } ?>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link('projet_de_courrier'); ?>" method="get">
                        <div class="input-group">
                            <input value="<?php echo get_value('search'); ?>" class="form-control" type="text" name="search"  placeholder="<?php print_lang('chercher'); ?>" />
                                <div class="input-group-append">
                                    <button class="btn btn-primary"><i class="material-icons">search</i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 comp-grid">
                        <div class="">
                            <!-- Page bread crumbs components-->
                            <?php
                            if(!empty($field_name) || !empty($_GET['search'])){
                            ?>
                            <hr class="sm d-block d-sm-none" />
                            <nav class="page-header-breadcrumbs mt-2" aria-label="breadcrumb">
                                <ul class="breadcrumb m-0 p-1">
                                    <?php
                                    if(!empty($field_name)){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('projet_de_courrier'); ?>">
                                            <i class="material-icons">arrow_back</i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <?php echo (get_value("tag") ? get_value("tag")  :  make_readable($field_name)); ?>
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold">
                                        <?php echo (get_value("label") ? get_value("label")  :  make_readable(urldecode($field_value))); ?>
                                    </li>
                                    <?php 
                                    }   
                                    ?>
                                    <?php
                                    if(get_value("search")){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('projet_de_courrier'); ?>">
                                            <i class="material-icons">arrow_back</i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-capitalize">
                                        <?php print_lang('chercher'); ?>
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold"><?php echo get_value("search"); ?></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </nav>
                            <!--End of Page bread crumbs components-->
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
        <div  class="">
            <div class="container-fluid">
                <div class="row ">
                    <div class="col-sm-2 comp-grid">
                        <form method="get" action="<?php print_link($current_page) ?>" class="form filter-form">
                            <div class="card mb-3">
                                <div class="card-header h4 h4">Date Création</div>
                                <div class="p-2">
                                    <input class="form-control datepicker"  value="<?php echo $this->set_field_value('projet_de_courrier_date_creation') ?>" type="datetime"  name="projet_de_courrier_date_creation" placeholder="<?php print_lang(''); ?>" data-enable-time="" data-date-format="Y-m-d" data-alt-format="M j, Y" data-inline="false" data-no-calendar="false" data-mode="range" />
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header h4 h4">Etat</div>
                                    <div class="p-2">
                                        <select   name="projet_de_courrier_etat_projet_de_courrier" class="form-control custom ">
                                            <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                            <?php 
                                            $projet_de_courrier_etat_projet_de_courrier_options = $comp_model -> projet_de_courrier_projet_de_courrieretat_projet_de_courrier_option_list();
                                            if(!empty($projet_de_courrier_etat_projet_de_courrier_options)){
                                            foreach($projet_de_courrier_etat_projet_de_courrier_options as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $selected = $this->set_field_selected('projet_de_courrier_etat_projet_de_courrier',$value);
                                            ?>
                                            <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                <?php echo $label; ?>
                                            </option>
                                            <?php
                                            }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr />
                                <div class="form-group text-center">
                                    <button class="btn btn-primary">Filter</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-sm-10 comp-grid">
                            <?php $this :: display_page_errors(); ?>
                            <div class="filter-tags mb-2">
                                <?php
                                if(!empty($_GET['projet_de_courrier_date_creation'])){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Projet De Courrier Date Creation :</b> 
                                    <?php
                                    $date_val = get_value('projet_de_courrier_date_creation');
                                    $formated_date = "";
                                    if(str_contains('-to-', $date_val)){
                                    //if value is a range date
                                    $vals = explode('-to-' , str_replace(' ' , '' , $date_val));
                                    $startdate = $vals[0];
                                    $enddate = $vals[1];
                                    $formated_date = format_date($startdate, 'jS F, Y') . ' <span class="text-muted">&#10148;</span> ' . format_date($enddate, 'jS F, Y');
                                    }
                                    elseif(str_contains(',', $date_val)){
                                    //multi date values
                                    $vals = explode(',' , str_replace(' ' , '' , $date_val));
                                    $formated_arrs = array_map(function($date){return format_date($date, 'jS F, Y');}, $vals);
                                    $formated_date = implode(' <span class="text-info">&#11161;</span> ', $formated_arrs);
                                    }
                                    else{
                                    $formated_date = format_date($date_val, 'jS F, Y');
                                    }
                                    echo  $formated_date;
                                    $remove_link = unset_get_value('projet_de_courrier_date_creation', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('projet_de_courrier_etat_projet_de_courrier'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Projet De Courrier Etat Projet De Courrier :</b> 
                                    <?php 
                                    if(get_value('projet_de_courrier_etat_projet_de_courrierlabel')){
                                    echo get_value('projet_de_courrier_etat_projet_de_courrierlabel');
                                    }
                                    else{
                                    echo get_value('projet_de_courrier_etat_projet_de_courrier');
                                    }
                                    $remove_link = unset_get_value('projet_de_courrier_etat_projet_de_courrier', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                            </div>
                            <div  class=" animated fadeIn page-content">
                                <div id="projet_de_courrier-list-records">
                                    <?php
                                    if(!empty($records)){
                                    ?>
                                    <div id="page-report-body">
                                        <div class="row sm-gutters page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach($records as $data){
                                            $rec_id = (!empty($data['idprojet']) ? urlencode($data['idprojet']) : null);
                                            $counter++;
                                            ?>
                                            <div class="col-sm-6">
                                                <div class="arrondi p-2 mb-3 animated bounceIn">
                                                    <div class="dropdown dropup td-btn"  >
                                                        <button data-toggle="dropdown" class="btn btn-flat btn-sm">
                                                            <i class="material-icons">more_vert</i> 
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <?php if($can_view){ ?>
                                                            <a class="dropdown-item" href="<?php print_link("projet_de_courrier/view/$rec_id"); ?>">
                                                                <i class="material-icons">visibility</i> <?php print_lang('vue'); ?> 
                                                            </a>
                                                            <?php } ?>
                                                            <?php if($can_edit){ ?>
                                                            <a class="dropdown-item" href="<?php print_link("projet_de_courrier/edit/$rec_id"); ?>">
                                                                <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                            </a>
                                                            <?php } ?>
                                                            <?php if($can_delete){ ?>
                                                            <a  class="dropdown-item record-delete-btn" href="<?php print_link("projet_de_courrier/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Êtes-vous sûr de vouloir supprimer cet enregistrement?" data-display-style="modal">
                                                                <i class="material-icons">clear</i> <?php print_lang('effacer'); ?> 
                                                            </a>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('numero_courrier'); ?>:  
                                                        </span>
                                                    <?php echo $data['numero_courrier']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('reference_courrier'); ?>:  
                                                        </span>
                                                    <?php echo $data['reference_courrier']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('intitule'); ?>:  
                                                        </span>
                                                    <?php echo $data['intitule']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('destinataire'); ?>:  
                                                        </span>
                                                    <?php echo $data['expediteur_expediteur']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('auteur'); ?>:  
                                                        </span>
                                                    <?php echo $data['destinataire_identification']; ?></div>
                                                    <div class="mb-2">  <?php Html :: page_img($data['destinataire_avatar'],50,50,1); ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('etat_projet_de_courrier'); ?>:  
                                                        </span>
                                                    <?php echo $data['etat_projet_courrier_etat_projet_courrier']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('date_creation'); ?>:  
                                                        </span>
                                                    <?php echo $data['date_creation']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('date_cloture'); ?>:  
                                                        </span>
                                                    <?php echo $data['date_cloture']; ?></div>
                                                    <div class="mb-2">  <a href="<?php print_link("transmission/list?idprojet=" . urlencode($data['idprojet'])) ?>"><?php echo $data['transmissions']; ?></a></div>
                                                    <div class="mb-2">  <a href="<?php print_link("evenement/suivi2?idcourrier=" . urlencode($data['idprojet'])) ?>"><?php echo $data['suivi']; ?></a></div>
                                                </div>
                                            </div>
                                            <?php 
                                            }
                                            ?>
                                            <!--endrecord-->
                                        </div>
                                        <div class="row sm-gutters search-data" id="search-data-<?php echo $page_element_id; ?>"></div>
                                        <div>
                                        </div>
                                    </div>
                                    <?php
                                    if($show_footer == true){
                                    ?>
                                    <div class=" border-top mt-2">
                                        <div class="row justify-content-center">    
                                            <div class="col-md-auto">   
                                            </div>
                                            <div class="col">   
                                                <?php
                                                if($show_pagination == true){
                                                $pager = new Pagination($total_records, $record_count);
                                                $pager->route = $this->route;
                                                $pager->show_page_count = true;
                                                $pager->show_record_count = true;
                                                $pager->show_page_limit =true;
                                                $pager->limit_count = $this->limit_count;
                                                $pager->show_page_number_list = true;
                                                $pager->pager_link_range=5;
                                                $pager->render();
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    }
                                    else{
                                    ?>
                                    <div class="text-muted  animated bounce p-3">
                                        <h4><i class="material-icons">block</i> <?php print_lang('aucun_enregistrement_trouv_'); ?></h4>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
