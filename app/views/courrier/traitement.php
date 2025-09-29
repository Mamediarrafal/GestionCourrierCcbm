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
                    <h5 class="record-title"><?php print_lang('traitement_courriers'); ?></h5>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link('courrier/traitement'); ?>" method="get">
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
                                        <a class="text-decoration-none" href="<?php print_link('courrier/traitement'); ?>">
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
                                        <a class="text-decoration-none" href="<?php print_link('courrier/traitement'); ?>">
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
                                <div class="card-header h4 h4"><h5>Etat Courrier </h5></div>
                                <div class="p-2">
                                    <select   name="courrier_etat" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php 
                                        $courrier_etat_options = $comp_model -> courrier_courrieretat_option_list();
                                        if(!empty($courrier_etat_options)){
                                        foreach($courrier_etat_options as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $selected = $this->set_field_selected('courrier_etat',$value);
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
                                <div class="card-header h4 h4"><h5>Expediteur</h5></div>
                                <div class="p-2">
                                    <select   name="courrier_expediteur" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php 
                                        $courrier_expediteur_options = $comp_model -> courrier_courrierexpediteur_option_list();
                                        if(!empty($courrier_expediteur_options)){
                                        foreach($courrier_expediteur_options as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $selected = $this->set_field_selected('courrier_expediteur',$value);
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
                                <div class="card-header h4 h4"><h5>Division</h5></div>
                                <div class="p-2">
                                    <select   name="courrier_division" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php
                                        $courrier_division_options = $comp_model -> courrier_courrierdivision_option_list();
                                        if(!empty($courrier_division_options)){
                                        foreach($courrier_division_options as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $selected = $this->set_field_selected('courrier_division',$value);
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
                                <div class="card-header h4 h4"><h5>Date Imputation</h5></div>
                                <div class="p-2">
                                    <input name="imputation_date_imputation" class="form-control datepicker" data-range="true" data-multiple-separator="-to-" placeholder="Date Imputation" value="<?php echo get_value('imputation_date_imputation'); ?>" />
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-header h4 h4"><h5>Etat Traitement</h5></div>
                                <div class="p-2">
                                    <select   name="imputation_etat_traitement" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php
                                        $imputation_etat_traitement_options = $comp_model -> imputation_etat_traitement_option_list();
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
                                <div class="card-header h4 h4"><h5>Niveau Priorité</h5></div>
                                <div class="p-2">
                                    <select   name="imputation_niveau_de_priorite" class="form-control custom ">
                                        <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                        <?php
                                        $imputation_niveau_de_priorite_options = $comp_model -> imputation_niveau_de_priorite_option_list();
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
                            if(!empty(get_value('courrier_etat'))){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Courrier Etat :</b> 
                                <?php 
                                if(get_value('courrier_etatlabel')){
                                echo get_value('courrier_etatlabel');
                                }
                                else{
                                echo get_value('courrier_etat');
                                }
                                $remove_link = unset_get_value('courrier_etat', $this->route->page_url);
                                ?>
                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                    &times;
                                </a>
                            </div>
                            <?php
                            }
                            ?>
                            <?php
                            if(!empty(get_value('courrier_expediteur'))){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Courrier Expediteur :</b> 
                                <?php 
                                if(get_value('courrier_expediteurlabel')){
                                echo get_value('courrier_expediteurlabel');
                                }
                                else{
                                echo get_value('courrier_expediteur');
                                }
                                $remove_link = unset_get_value('courrier_expediteur', $this->route->page_url);
                                ?>
                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                    &times;
                                </a>
                            </div>
                            <?php
                            }
                            ?>
                            <?php
                            if(!empty(get_value('courrier_division'))){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Courrier Division :</b> 
                                <?php 
                                if(get_value('courrier_divisionlabel')){
                                echo get_value('courrier_divisionlabel');
                                }
                                else{
                                echo get_value('courrier_division');
                                }
                                $remove_link = unset_get_value('courrier_division', $this->route->page_url);
                                ?>
                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                    &times;
                                </a>
                            </div>
                            <?php
                            }
                            ?>
                            <?php
                            if(!empty(get_value('imputation_date_imputation'))){
                            ?>
                            <div class="filter-chip card bg-light">
                                <b>Date Imputation :</b> 
                                <?php echo get_value('imputation_date_imputation'); ?>
                                <?php $remove_link = unset_get_value('imputation_date_imputation', $this->route->page_url); ?>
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
                                <b>Etat Traitement :</b> 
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
                                <b>Niveau Priorité :</b> 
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
                        </div>
                        <div  class=" animated fadeIn page-content">
                            <div id="courrier-list-records">
                                <div id="page-report-body" class="table-responsive">
                                    <table class="table  table-striped table-sm text-left">
                                        <thead class="table-header bg-light">
                                            <tr>
                                                <th class="td-sno">#</th>
                                                <th  class="td-numero_courrier"> <?php print_lang('numero_courrier'); ?></th>
                                                <th  class="td-date_reception"> <?php print_lang('date_reception'); ?></th>
                                                <th  class="td-expediteur"> <?php print_lang('exp_diteur_origine'); ?></th>
                                                <th  class="td-intitule"> <?php print_lang('intitule'); ?></th>
                                                <th  class="td-fichier"> <?php print_lang('fichier'); ?></th>
                                                <th  class="td-etat_etat"> <?php print_lang('etat_courrier'); ?></th>
                                                <th  class="td-date_imputation"> Date Imputation</th>
                                                <th  class="td-delai_traitement"> Délai Traitement</th>
                                                <th  class="td-date_limite_traite"> Date Limite</th>
                                                <th  class="td-instructions_instruction"> Instructions</th>
                                                <th  class="td-etat_traitement_etat"> Etat Traitement</th>
                                                <th  class="td-priorite_niveau"> Priorité</th>
                                                <th  class="td-action"> Action</th>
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
                                            $rec_id = (!empty($data['idcourrier']) ? urlencode($data['idcourrier']) : null);
                                            $counter++;
                                            ?>
                                            <tr>
                                                <th class="td-sno"><?php echo $counter; ?></th>
                                                <td class="td-numero_courrier"> <?php echo $data['numero_courrier']; ?></td>
                                                <td class="td-date_reception"> <?php echo $data['date_reception']; ?></td>
                                                <td class="td-expediteur"> <?php echo $data['expediteur_nom']; ?></td>
                                                <td class="td-intitule"> <?php echo $data['intitule']; ?></td>
                                                <td class="td-fichier"><?php Html :: page_link_file($data['fichier']); ?></td>
                                                <td class="td-etat_etat"> <?php echo $data['etat_etat']; ?></td>
                                                <td class="td-date_imputation"> <?php echo $data['date_imputation']; ?></td>
                                                <td class="td-delai_traitement"> <?php echo $data['delai_traitement']; ?></td>
                                                <td class="td-date_limite_traite"> <?php echo $data['date_limite_traite']; ?></td>
                                                <td class="td-instructions_instruction"> <?php echo $data['instructions_instruction']; ?></td>
                                                <td class="td-etat_traitement_etat"> <?php echo $data['etat_traitement_etat']; ?></td>
                                                <td class="td-priorite_niveau"> <?php echo $data['priorite_niveau']; ?></td>
                                                <td class="td-action">
                                                    <?php if(in_array($data['etat_traitement_etat'], ['En attente', 'En cours'])): ?>
                                                        <a href="<?php print_link("imputation/edit_traitement/" . $data['idimputation']); ?>" class="btn btn-sm btn-primary">Traiter</a>
                                                    <?php endif; ?>
                                                </td>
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
