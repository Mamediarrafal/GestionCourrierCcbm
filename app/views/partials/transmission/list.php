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
                    <h4 class="record-title"><?php print_lang('transmissions_de_documents'); ?></h4>
                </div>
                <div class="col-sm-3 ">
                    <?php if($can_add){ ?>
<a  class="btn btn btn-primary my-1" href="<?php print_link("transmission/add?idprojet=" . $_GET['idprojet']) ?>">
                        <i class="material-icons">add</i>                               
                        <?php print_lang('ajouter_une_tansmission'); ?> 
                    </a>
                    <?php } ?>
                </div>
                <div class="col-sm-4 ">
                    <a  class="btn btn-primary" href="<?php print_link("projet_de_courrier/list") ?>">
                        <?php print_lang('retour'); ?> 
                    </a>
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
                <div class="col-md-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class=" animated fadeIn page-content">
                        <div id="transmission-list-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <?php if($can_delete){ ?>
                                            <th class="td-checkbox">
                                                <label class="custom-control custom-checkbox custom-control-inline">
                                                    <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                    <span class="custom-control-label"></span>
                                                </label>
                                            </th>
                                            <?php } ?>
                                            <th class="td-sno">#</th>
                                            <th  class="td-date_transmission"> <?php print_lang('date_transmission'); ?></th>
                                            <th  class="td-destinataire_identification"> <?php print_lang('auteur'); ?></th>
                                            <th  class="td-destinataire_avatar"> <?php print_lang('avatar'); ?></th>
                                            <th  class="td-fichier_soumis"> <?php print_lang('fichier_soumis'); ?></th>
                                            <th  class="td-fichier_retourne_avec_observations"> <?php print_lang('fichier_retourne_avec_observations'); ?></th>
                                            <th  class="td-destinataire2_identification"> <?php print_lang('destinataire'); ?></th>
                                            <th  class="td-destinataire2_avatar"> <?php print_lang('avatar'); ?></th>
                                            <th  class="td-date_reponse"> <?php print_lang('date_reponse'); ?></th>
                                            <th  class="td-etat_transmission_etat_transmission"> <?php print_lang('etat_transmission'); ?></th>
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
                                        $rec_id = (!empty($data['idtransmission']) ? urlencode($data['idtransmission']) : null);
                                        $counter++;
                                        ?>
                                        <tr>
                                            <?php if($can_delete){ ?>
                                            <th class=" td-checkbox">
                                                <label class="custom-control custom-checkbox custom-control-inline">
                                                    <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['idtransmission'] ?>" type="checkbox" />
                                                        <span class="custom-control-label"></span>
                                                    </label>
                                                </th>
                                                <?php } ?>
                                                <th class="td-sno"><?php echo $counter; ?></th>
                                                <td class="td-date_transmission">
                                                    <span <?php if($can_edit){ ?> data-flatpickr="{ enableTime: false, minDate: '', maxDate: ''}" 
                                                        data-value="<?php echo $data['date_transmission']; ?>" 
                                                        data-pk="<?php echo $data['idtransmission'] ?>" 
                                                        data-url="<?php print_link("transmission/editfield/" . urlencode($data['idtransmission'])); ?>" 
                                                        data-name="date_transmission" 
                                                        data-title="Entrer Date Transmission" 
                                                        data-placement="left" 
                                                        data-toggle="click" 
                                                        data-type="flatdatetimepicker" 
                                                        data-mode="popover" 
                                                        data-showbuttons="left" 
                                                        class="is-editable" <?php } ?>>
                                                        <?php echo $data['date_transmission']; ?> 
                                                    </span>
                                                </td>
                                                <td class="td-destinataire_identification"> <?php echo $data['destinataire_identification']; ?></td>
                                                <td class="td-destinataire_avatar"><?php Html :: page_img($data['destinataire_avatar'],50,50,1); ?></td>
                                                <td class="td-fichier_soumis"><?php Html :: page_link_file($data['fichier_soumis']); ?></td>
                                                <td class="td-fichier_retourne_avec_observations"><?php Html :: page_link_file($data['fichier_retourne_avec_observations']); ?></td>
                                                <td class="td-destinataire2_identification"> <?php echo $data['destinataire2_identification']; ?></td>
                                                <td class="td-destinataire2_avatar"><?php Html :: page_img($data['destinataire2_avatar'],50,50,1); ?></td>
                                                <td class="td-date_reponse">
                                                    <span <?php if($can_edit){ ?> data-flatpickr="{ enableTime: false, minDate: '', maxDate: ''}" 
                                                        data-value="<?php echo $data['date_reponse']; ?>" 
                                                        data-pk="<?php echo $data['idtransmission'] ?>" 
                                                        data-url="<?php print_link("transmission/editfield/" . urlencode($data['idtransmission'])); ?>" 
                                                        data-name="date_reponse" 
                                                        data-title="Entrer Date Reponse" 
                                                        data-placement="left" 
                                                        data-toggle="click" 
                                                        data-type="flatdatetimepicker" 
                                                        data-mode="popover" 
                                                        data-showbuttons="left" 
                                                        class="is-editable" <?php } ?>>
                                                        <?php echo $data['date_reponse']; ?> 
                                                    </span>
                                                </td>
                                                <td class="td-etat_transmission_etat_transmission">
                                                    <span <?php if($can_edit){ ?> data-value="<?php echo $data['etat_transmission_etat_transmission']; ?>"
                                                        data-pk="<?php echo $data['idtransmission'] ?>"
                                                        data-url="<?php print_link("etat_transmission/editfield/" . urlencode($data['etat_transmission_idetat'])); ?>"
                                                        data-name="etat_transmission"
                                                        data-title="Entrer Etat Transmission"
                                                        data-placement="left"
                                                        data-toggle="click"
                                                        data-type="text"
                                                        data-mode="popover"
                                                        data-showbuttons="left"
                                                        class="is-editable" <?php } ?>>
                                                        <?php echo $data['etat_transmission_etat_transmission']; ?>
                                                    </span>
                                                </td>
                                                <th class="td-btn">
                                                    <?php if($can_view){ ?>
                                                    <a class="btn btn-sm btn-success has-tooltip" title="<?php print_lang('voir_l_enregistrement'); ?>" href="<?php print_link("transmission/view/$rec_id"); ?>">
                                                        <i class="material-icons">visibility</i> <?php print_lang('vue'); ?>
                                                    </a>
                                                    <?php } ?>
                                                    <?php if($can_edit){ ?>
                                                    <a class="btn btn-sm btn-info has-tooltip" title="<?php print_lang('modifier_cet_enregistrement'); ?>" href="<?php print_link("transmission/edit/$rec_id"); ?>">
                                                        <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                    </a>
                                                    <?php } ?>
                                                    <?php if($can_delete){ ?>
                                                    <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="<?php print_lang('supprimer_cet_enregistrement'); ?>" href="<?php print_link("transmission/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Êtes-vous sûr de vouloir supprimer cet enregistrement?" data-display-style="modal">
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
                                                <button data-prompt-msg="<?php print_lang('_tes_vous_s_r_de_vouloir_supprimer_ces_enregistrements_'); ?>" data-display-style="modal" data-url="<?php print_link("transmission/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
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
