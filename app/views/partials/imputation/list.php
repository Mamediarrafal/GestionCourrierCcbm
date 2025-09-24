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
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h5 class="record-title"><?php print_lang('gestion_des_imputations'); ?></h5>
                </div>
                <div class="col-sm-4 ">
                </div>
                <div class="col-sm-3 comp-grid">
                    <a  class="btn btn-primary" href="<?php print_link("courrier") ?>">
                        <?php print_lang('retour'); ?> 
                    </a>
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
                <div class="col-sm-4 comp-grid">
                    <div class=" reset-grids">
                        <?php  
                        $this->render_page("imputation/add" , array( 'show_header' => false )); 
                        ?>
                    </div>
                </div>
                <div class="col-sm-8 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class=" animated fadeIn page-content">
                        <div id="imputation-list-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <th class="td-sno">#</th>
                                            <th  class="td-date_imputation"> <?php print_lang('date_imputation'); ?></th>
                                            <th  class="td-etat_imputation_etat_imputation"> <?php print_lang('etat_imputation'); ?></th>
                                            <th  class="td-delai_traitement"> <?php print_lang('delai_traitement_jours_'); ?></th>
                                            <th  class="td-date_limite_traite"> <?php print_lang('date_limite_traite'); ?></th>
                                            <th  class="td-niveau_de_priorite_niveau_de_priorite"> <?php print_lang('niveau_de_priorite'); ?></th>
                                            <th  class="td-ftraite"> <?php print_lang('fichier_trait_'); ?></th>
                                            <th  class="td-instructions_instruction"> <?php print_lang('instruction'); ?></th>
                                            <th  class="td-destinataire_identification"> <?php print_lang('destinataire'); ?></th>
                                            <th  class="td-destinataire_avatar"> <?php print_lang('avatar'); ?></th>
                                            <th class="td-btn"></th>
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
                                        $rec_id = (!empty($data['idimputation']) ? urlencode($data['idimputation']) : null);
                                        $counter++;
                                        ?>
                                        <tr>
                                            <th class="td-sno"><?php echo $counter; ?></th>
                                            <td class="td-date_imputation"> <?php echo $data['date_imputation']; ?></td>
                                            <td class="td-etat_imputation_etat_imputation"> <?php echo $data['etat_imputation_etat_imputation']; ?></td>
                                            <td class="td-delai_traitement"> <?php echo $data['delai_traitement']; ?></td>
                                            <td class="td-date_limite_traite"> <?php echo $data['date_limite_traite']; ?></td>
                                            <td class="td-niveau_de_priorite_niveau_de_priorite"> <?php echo $data['niveau_de_priorite_niveau_de_priorite']; ?></td>
                                            <td class="td-ftraite"><?php Html :: page_link_file($data['ftraite']); ?></td>
                                            <td class="td-instructions_instruction"> <?php echo $data['instructions_instruction']; ?></td>
                                            <td class="td-destinataire_identification"> <?php echo $data['destinataire_identification']; ?></td>
                                            <td class="td-destinataire_avatar"><?php Html :: page_img($data['destinataire_avatar'],50,50,1); ?></td>
                                            <th class="td-btn">
                                                <?php if($can_edit){ ?>
                                                <a class="btn btn-sm btn-info has-tooltip" title="<?php print_lang('modifier_cet_enregistrement'); ?>" href="<?php print_link("imputation/edit/$rec_id"); ?>">
                                                    <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                </a>
                                                <?php } ?>
                                                <?php if($can_delete){ ?>
                                                <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="<?php print_lang('supprimer_cet_enregistrement'); ?>" href="<?php print_link("imputation/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Êtes-vous sûr de vouloir supprimer cet enregistrement?" data-display-style="modal">
                                                    <i class="material-icons">clear</i>
                                                    <?php print_lang('effacer'); ?>
                                                </a>
                                                <?php } ?>
                                            </th>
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
                                            <?php if($can_delete){ ?>
                                            <button data-prompt-msg="<?php print_lang('_tes_vous_s_r_de_vouloir_supprimer_ces_enregistrements_'); ?>" data-display-style="modal" data-url="<?php print_link("imputation/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                <i class="material-icons">clear</i> <?php print_lang('supprimer_s_lectionn_e'); ?>
                                            </button>
                                            <?php } ?>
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
