<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("imputation/add");
$can_edit = ACL::is_allowed("imputation/edit");
$can_view = ACL::is_allowed("imputation/view");
$can_delete = ACL::is_allowed("imputation/delete");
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
                    <h5 class="record-title"><?php print_lang('traitement_des_imputations'); ?></h5>
                </div>
                <div class="col-sm-3 ">
                </div>
                <div class="col-sm-4 comp-grid">
                    <form  class="search" action="<?php print_link('imputation/traitement_imputation'); ?>" method="get">
                        <div class="input-group">
                            <input value="<?php echo get_value('search'); ?>" class="form-control" type="text" name="search"  placeholder="<?php print_lang(''); ?>" />
                                <div class="input-group-append">
                                    <button class="btn btn-primary"><i class="material-icons">search</i></button>
                                </div>
                            </div>
                        </form>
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
                    <div class="col-sm-3 comp-grid">
                        <form method="get" action="<?php print_link($current_page) ?>" class="form filter-form">
                            <div class="card mb-3">
                                <div class="card-header h4 h4">Date Imputation</div>
                                <div class="p-2">
                                    <input class="form-control datepicker"  value="<?php echo $this->set_field_value('imputation_date_imputation') ?>" type="datetime"  name="imputation_date_imputation" placeholder="<?php print_lang(''); ?>" data-enable-time="" data-date-format="Y-m-d" data-alt-format="M j, Y" data-inline="false" data-no-calendar="false" data-mode="range" />
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header h4 h4">Destinataires</div>
                                    <div class="p-2">
                                        <select   name="imputation_iduser" class="form-control custom ">
                                            <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                            <?php 
                                            $imputation_iduser_options = $comp_model -> imputation_imputationiduser_option_list();
                                            if(!empty($imputation_iduser_options)){
                                            foreach($imputation_iduser_options as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $selected = $this->set_field_selected('imputation_iduser',$value);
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
                                <div class="card mb-3">
                                    <div class="card-header h4 h4"><h5>Etat Traitement</h5></div>
                                    <div class="p-2">
                                        <select   name="imputation_etat_traitement" class="form-control custom ">
                                            <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                            <?php 
                                            $imputation_etat_traitement_options = $comp_model -> imputation_imputationetat_traitement_option_list();
                                            if(!empty($imputation_etat_traitement_options)){
                                            foreach($imputation_etat_traitement_options as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $selected = $this->set_field_selected('imputation_etat_traitement',$value);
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
                                <div class="card mb-3">
                                    <div class="card-header h4 h4">Niveau de Priorite</div>
                                    <div class="p-2">
                                        <select   name="imputation_niveau_de_priorite" class="form-control custom ">
                                            <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                            <?php 
                                            $imputation_niveau_de_priorite_options = $comp_model -> imputation_imputationniveau_de_priorite_option_list();
                                            if(!empty($imputation_niveau_de_priorite_options)){
                                            foreach($imputation_niveau_de_priorite_options as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $selected = $this->set_field_selected('imputation_niveau_de_priorite',$value);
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
                                <div class="card mb-3">
                                    <div class="card-header h4 h4">Expediteur</div>
                                    <div class="p-2">
                                        <select   name="infos_courrier_expediteur" class="form-control custom ">
                                            <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                            <?php 
                                            $infos_courrier_expediteur_options = $comp_model -> imputation_infos_courrierexpediteur_option_list();
                                            if(!empty($infos_courrier_expediteur_options)){
                                            foreach($infos_courrier_expediteur_options as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $selected = $this->set_field_selected('infos_courrier_expediteur',$value);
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
                        <div class="col-sm-9 comp-grid">
                            <?php $this :: display_page_errors(); ?>
                            <div class="filter-tags mb-2">
                                <?php
                                if(!empty($_GET['imputation_date_imputation'])){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Imputation Date Imputation :</b> 
                                    <?php
                                    $date_val = get_value('imputation_date_imputation');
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
                                    $remove_link = unset_get_value('imputation_date_imputation', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('imputation_iduser'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Imputation Iduser :</b> 
                                    <?php 
                                    if(get_value('imputation_iduserlabel')){
                                    echo get_value('imputation_iduserlabel');
                                    }
                                    else{
                                    echo get_value('imputation_iduser');
                                    }
                                    $remove_link = unset_get_value('imputation_iduser', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('imputation_etat_traitement'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Imputation Etat Traitement :</b> 
                                    <?php 
                                    if(get_value('imputation_etat_traitementlabel')){
                                    echo get_value('imputation_etat_traitementlabel');
                                    }
                                    else{
                                    echo get_value('imputation_etat_traitement');
                                    }
                                    $remove_link = unset_get_value('imputation_etat_traitement', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('imputation_niveau_de_priorite'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Imputation Niveau De Priorite :</b> 
                                    <?php 
                                    if(get_value('imputation_niveau_de_prioritelabel')){
                                    echo get_value('imputation_niveau_de_prioritelabel');
                                    }
                                    else{
                                    echo get_value('imputation_niveau_de_priorite');
                                    }
                                    $remove_link = unset_get_value('imputation_niveau_de_priorite', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('infos_courrier_expediteur'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Infos Courrier Expediteur :</b> 
                                    <?php 
                                    if(get_value('infos_courrier_expediteurlabel')){
                                    echo get_value('infos_courrier_expediteurlabel');
                                    }
                                    else{
                                    echo get_value('infos_courrier_expediteur');
                                    }
                                    $remove_link = unset_get_value('infos_courrier_expediteur', $this->route->page_url);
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
                                <div id="imputation-traitement_imputation-records">
                                    <?php
                                    if(!empty($records)){
                                    ?>
                                    <div id="page-report-body">
                                        <div class="row sm-gutters page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach($records as $data){
                                            $rec_id = (!empty($data['idimputation']) ? urlencode($data['idimputation']) : null);
                                            $counter++;
                                            ?>
                                            <div class="col-sm-6">
                                                
                                                
                                                
                                                                         
                                                
                                                
                                           <?php if($data['iduser'] == USER_ID ){ ?>
                                                <div class="arrondic p-2 mb-3 animated bounceIn">
                                          <?php } else { ?>
                                                <div class="arrondicol p-2 mb-3 animated bounceIn">
                                          <?php } ?> 
                                                    
                                                    
                                                    
                                                    
                                                    
                                                    <div class="td-btn">
                                                        <?php if($can_edit && $data['iduser'] == USER_ID ){ ?>
                                                        <a class="btn btn-sm btn-info has-tooltip" title="<?php print_lang('modifier_cet_enregistrement'); ?>" href="<?php print_link("imputation/edit_traitement/$rec_id"); ?>">
                                                            <i class="material-icons">edit</i> <?php print_lang('traiter'); ?>
                                                        </a>
                                                        <?php } ?>
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        <?php if($can_delete){ ?>
                                                        <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="<?php print_lang('supprimer_cet_enregistrement'); ?>" href="<?php print_link("imputation/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Êtes-vous sûr de vouloir supprimer cet enregistrement?" data-display-style="modal">
                                                            <i class="material-icons">clear</i>
                                                            <?php print_lang('effacer'); ?>
                                                        </a>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('numero_courrier'); ?>:  
                                                        </span>
                                                    <?php echo $data['infos_courrier_numero_courrier']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('nature'); ?>:  
                                                        </span>
                                                    <?php echo $data['infos_courrier_nature']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('date_reception'); ?>:  
                                                        </span>
                                                    <?php echo $data['infos_courrier_date_reception']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('expediteur'); ?>:  
                                                        </span>
                                                    <?php echo $data['infos_courrier_expediteur']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('objet'); ?>:  
                                                        </span>
                                                    <?php echo $data['infos_courrier_intitule']; ?></div>
                                                    <div class="mb-2">  <?php Html :: page_link_file($data['infos_courrier_fichier']); ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('etat_imputation'); ?>:  
                                                        </span>
                                                    <?php echo $data['etat_imputation_etat_imputation']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('date_imputation'); ?>:  
                                                        </span>
                                                    <?php echo $data['date_imputation']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('delai_traitement'); ?>:  
                                                        </span>
                                                    <?php echo $data['delai_traitement']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('date_limite_traitement'); ?>:  
                                                        </span>
                                                    <?php echo $data['date_limite_traite']; ?></div>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('instruction'); ?>:  
                                                        </span>
                                                    <?php echo $data['instructions_instruction']; ?></div>
                                                    <div class="mb-2">  <?php Html :: page_link_file($data['ftraite']); ?></div>
                                                    <?php if ($data['niveau_de_priorite']==1) { ?>
                                                    <span>Niveau priorité : Moyen</span>
                                                    <?php } ?>
                                                    <?php if ($data['niveau_de_priorite']==2) { ?>
                                                    <span>Niveau priorité : Haut</span>
                                                    <?php } ?>
                                                    <?php if ($data['niveau_de_priorite']==3) { ?>
                                                    <span>Niveau priorité : Très haut</span>
                                                    <?php } ?>
                                                    <div class="mb-2">  
                                                        <span class="font-weight-light text-muted ">
                                                            <?php print_lang('destinataire'); ?>:  
                                                        </span>
                                                    <?php echo $data['destinataire_identification']; ?></div>
                                                    <div class="mb-2">  <?php Html :: page_img($data['destinataire_avatar'],50,50,1); ?></div>
                                                    
                                                    
                                                    
                                                    
                                                    
                        <?php if($data['iduser'] == USER_ID && get_active_user('niveau_imputation') == 1){ ?>

                                                    <div class="mb-2">  <a href="<?php print_link("imputation/reimputer?idcourrier=" . urlencode($data['idcourrier'])) ?>"><?php echo $data['reimputer']; ?></a></div>

                        <?php } ?>
                                                    
                                                    
                                                    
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
