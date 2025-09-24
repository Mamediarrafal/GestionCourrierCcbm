<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("transmission/add");
$can_edit = ACL::is_allowed("transmission/edit");
$can_view = ACL::is_allowed("transmission/view");
$can_delete = ACL::is_allowed("transmission/delete");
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
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title"><?php print_lang('traitement_des_transmissions'); ?></h4>
                </div>
                <div class="col-sm-3 ">
                </div>
                <div class="col-sm-4 ">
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
                                    <a class="text-decoration-none" href="<?php print_link('transmission'); ?>">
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
                                    <a class="text-decoration-none" href="<?php print_link('transmission'); ?>">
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
                            <div class="card-header h4 h4">Date Transmission</div>
                            <div class="p-2">
                                <input class="form-control datepicker"  value="<?php echo $this->set_field_value('transmission_date_transmission') ?>" type="datetime"  name="transmission_date_transmission" placeholder="<?php print_lang(''); ?>" data-enable-time="" data-date-format="Y-m-d" data-alt-format="M j, Y" data-inline="false" data-no-calendar="false" data-mode="range" />
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-header h4 h4">Etat Transmission</div>
                                <div class="p-2">
                                    <select   name="transmission_etat_transmission" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php 
                                        $transmission_etat_transmission_options = $comp_model -> transmission_transmissionetat_transmission_option_list();
                                        if(!empty($transmission_etat_transmission_options)){
                                        foreach($transmission_etat_transmission_options as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $selected = $this->set_field_selected('transmission_etat_transmission',$value);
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
                            if(!empty($_GET['transmission_date_transmission'])){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Transmission Date Transmission :</b> 
                                <?php
                                $date_val = get_value('transmission_date_transmission');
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
                                $remove_link = unset_get_value('transmission_date_transmission', $this->route->page_url);
                                ?>
                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                    &times;
                                </a>
                            </div>
                            <?php
                            }
                            ?>
                            <?php
                            if(!empty(get_value('transmission_etat_transmission'))){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Transmission Etat Transmission :</b> 
                                <?php 
                                if(get_value('transmission_etat_transmissionlabel')){
                                echo get_value('transmission_etat_transmissionlabel');
                                }
                                else{
                                echo get_value('transmission_etat_transmission');
                                }
                                $remove_link = unset_get_value('transmission_etat_transmission', $this->route->page_url);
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
                            <div id="transmission-suivi_transmissions-records">
                                <div id="page-report-body" class="table-responsive">
                                    <table class="table  table-striped table-sm text-left">
                                        <thead class="table-header bg-light">
                                            <tr>
                                                <th class="td-btn"></th>
                                                <th class="td-sno">#</th>
                                                <th  class="td-date_transmission"> <?php print_lang('date_transmission'); ?></th>
                                                <th  class="td-destinataire_identification"> <?php print_lang('auteur'); ?></th>
                                                <th  class="td-destinataire_avatar"> <?php print_lang('avatar'); ?></th>
                                                <th  class="td-fichier_soumis"> <?php print_lang('fichier_soumis'); ?></th>
                                                <th  class="td-fichier_retourne_avec_observations"> <?php print_lang('fichier_retourne_avec_observations'); ?></th>
                                                <th  class="td-destinataire2_identification"> <?php print_lang('destinataire'); ?></th>
                                                <th  class="td-destinataire2_avatar"> <?php print_lang('avatar'); ?></th>
                                                <th  class="td-date_reponse"> <?php print_lang('date_reponse'); ?></th>
                                                <th  class="td-etat_transmission_etat_transmission"> <?php print_lang('etat_transmission_'); ?></th>
                                            </tr>
                                        </thead>
                                        <?php
                                        if(!empty($records)){
                                        ?>
                                        <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach($records as $data){
                                            $rec_id = (!empty($data['idtransmission']) ? urlencode($data['idtransmission']) : null);
                                            $counter++;
                                            ?>
                                            <tr>
                                                <th class="td-sno"><?php echo $counter; ?></th>
                                                <td class="page-list-action td-btn">
                                                    <div class="dropdown" >
                                                        <button data-toggle="dropdown" class="dropdown-toggle btn btn-primary btn-sm">
                                                            <i class="material-icons">menu</i> 
                                                        </button>
                                                       
                                                       
                                                     <ul class="dropdown-menu">
                                                        <?php if($can_edit){ ?>
                                                        <a class="dropdown-item" href="<?php print_link("transmission/traiter/$rec_id"); ?>">
                                                            <i class="material-icons">edit</i> <?php print_lang('Traiter'); ?>
                                                        </a>
                                                        <?php } ?>
                                                    </ul>                                                      
                                                       
                                                       
                                                       
                                                       
                                                       
                                                    </div>
                                                </td>
                                                <td class="td-date_transmission"> <?php echo $data['date_transmission']; ?></td>
                                                <td class="td-destinataire_identification"> <?php echo $data['destinataire_identification']; ?></td>
                                                <td class="td-destinataire_avatar"><?php Html :: page_img($data['destinataire_avatar'],50,50,1); ?></td>
                                                <td class="td-fichier_soumis"><?php Html :: page_link_file($data['fichier_soumis']); ?></td>
                                                <td class="td-fichier_retourne_avec_observations"><?php Html :: page_link_file($data['fichier_retourne_avec_observations']); ?></td>
                                                <td class="td-destinataire2_identification"> <?php echo $data['destinataire2_identification']; ?></td>
                                                <td class="td-destinataire2_avatar"><?php Html :: page_img($data['destinataire2_avatar'],50,50,1); ?></td>
                                                <td class="td-date_reponse"> <?php echo $data['date_reponse']; ?></td>
                                                <td class="td-etat_transmission_etat_transmission"> <?php echo $data['etat_transmission_etat_transmission']; ?></td>
                                            </tr>
                                            <?php 
                                            }
                                            ?>
                                            <!--endrecord-->
                                        </tbody>
                                        <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                                        <?php
                                        }
                                        ?>
                                    </table>
                                    <?php 
                                    if(empty($records)){
                                    ?>
                                    <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                        <i class="material-icons">block</i> <?php print_lang('aucun_enregistrement_trouv_'); ?>
                                    </h4>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <?php
                                if( $show_footer && !empty($records)){
                                ?>
                                <div class=" border-top mt-2">
                                    <div class="row justify-content-center">    
                                        <div class="col-md-auto justify-content-center">    
                                            <div class="p-3 d-flex justify-content-between">    
                                            </div>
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
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
