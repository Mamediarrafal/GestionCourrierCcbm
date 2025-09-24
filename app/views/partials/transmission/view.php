<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("transmission/add");
$can_edit = ACL::is_allowed("transmission/edit");
$can_view = ACL::is_allowed("transmission/view");
$can_delete = ACL::is_allowed("transmission/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data Information from Controller
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title"><?php print_lang('vue_transmission'); ?></h4>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="card animated fadeIn page-content">
                        <?php
                        $counter = 0;
                        if(!empty($data)){
                        $rec_id = (!empty($data['idtransmission']) ? urlencode($data['idtransmission']) : null);
                        $counter++;
                        ?>
                        <div id="page-report-body" class="">
                            <table class="table table-hover table-borderless table-striped">
                                <!-- Table Body Start -->
                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                    <tr  class="td-auteur">
                                        <th class="title"> <?php print_lang('auteur'); ?>: </th>
                                        <td class="value"> <?php echo $data['auteur']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire">
                                        <th class="title"> <?php print_lang('destinataire'); ?>: </th>
                                        <td class="value"> <?php echo $data['destinataire']; ?></td>
                                    </tr>
                                    <div><?php echo $data['commentaires']; ?></div>
                                    <tr  class="td-fichier_soumis">
                                        <th class="title"> <?php print_lang('fichier_soumis'); ?>: </th>
                                        <td class="value">
                                            <span <?php if($can_edit){ ?> data-value="<?php echo $data['fichier_soumis']; ?>" 
                                                data-pk="<?php echo $data['idtransmission'] ?>" 
                                                data-url="<?php print_link("transmission/editfield/" . urlencode($data['idtransmission'])); ?>" 
                                                data-name="fichier_soumis" 
                                                data-title="Feuilleter..." 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="text" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" <?php } ?>>
                                                <?php echo $data['fichier_soumis']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-fichier_retourne_avec_observations">
                                        <th class="title"> <?php print_lang('fichier_retourne_avec_observations'); ?>: </th>
                                        <td class="value">
                                            <span <?php if($can_edit){ ?> data-value="<?php echo $data['fichier_retourne_avec_observations']; ?>" 
                                                data-pk="<?php echo $data['idtransmission'] ?>" 
                                                data-url="<?php print_link("transmission/editfield/" . urlencode($data['idtransmission'])); ?>" 
                                                data-name="fichier_retourne_avec_observations" 
                                                data-title="Feuilleter..." 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="text" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" <?php } ?>>
                                                <?php echo $data['fichier_retourne_avec_observations']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-etat_transmission">
                                        <th class="title"> <?php print_lang('etat_transmission'); ?>: </th>
                                        <td class="value">
                                            <span <?php if($can_edit){ ?> data-source='<?php print_link('api/json/transmission_etat_transmission_option_list'); ?>' 
                                                data-value="<?php echo $data['etat_transmission']; ?>" 
                                                data-pk="<?php echo $data['idtransmission'] ?>" 
                                                data-url="<?php print_link("transmission/editfield/" . urlencode($data['idtransmission'])); ?>" 
                                                data-name="etat_transmission" 
                                                data-title="Sélectionnez une valeur" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="select" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" <?php } ?>>
                                                <?php echo $data['etat_transmission']; ?> 
                                            </span>
                                        </td>
                                    </tr>
                                    <tr  class="td-date_transmission">
                                        <th class="title"> <?php print_lang('date_transmission'); ?>: </th>
                                        <td class="value">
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
                                    </tr>
                                    <tr  class="td-date_reponse">
                                        <th class="title"> <?php print_lang('date_reponse'); ?>: </th>
                                        <td class="value">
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
                                    </tr>
                                    <tr  class="td-destinataire_iduser">
                                        <th class="title"> <?php print_lang('destinataire_iduser'); ?>: </th>
                                        <td class="value"> <?php echo $data['destinataire_iduser']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire_identification">
                                        <th class="title"> <?php print_lang('destinataire_identification'); ?>: </th>
                                        <td class="value"> <?php echo $data['destinataire_identification']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire_avatar">
                                        <th class="title"> <?php print_lang('destinataire_avatar'); ?>: </th>
                                        <td class="value"><?php Html :: page_img($data['destinataire_avatar'],400,400,1); ?></td>
                                    </tr>
                                    <tr  class="td-etat_transmission_idetat">
                                        <th class="title"> <?php print_lang('etat_transmission_idetat'); ?>: </th>
                                        <td class="value"> <?php echo $data['etat_transmission_idetat']; ?></td>
                                    </tr>
                                    <tr  class="td-etat_transmission_etat_transmission">
                                        <th class="title"> <?php print_lang('etat_transmission_etat_transmission'); ?>: </th>
                                        <td class="value"> <?php echo $data['etat_transmission_etat_transmission']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire2_iduser">
                                        <th class="title"> <?php print_lang('destinataire2_iduser'); ?>: </th>
                                        <td class="value"> <?php echo $data['destinataire2_iduser']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire2_identification">
                                        <th class="title"> <?php print_lang('destinataire2_identification'); ?>: </th>
                                        <td class="value"> <?php echo $data['destinataire2_identification']; ?></td>
                                    </tr>
                                    <tr  class="td-destinataire2_avatar">
                                        <th class="title"> <?php print_lang('destinataire2_avatar'); ?>: </th>
                                        <td class="value"><?php Html :: page_img($data['destinataire2_avatar'],400,400,1); ?></td>
                                    </tr>
                                </tbody>
                                <!-- Table Body End -->
                            </table>
                        </div>
                        <div class="p-3 d-flex">
                            <div class="dropup export-btn-holder mx-1">
                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="material-icons">save</i> <?php print_lang('exportation'); ?>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                        </a>
                                        <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                                            </a>
                                            <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                            <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank">
                                                <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                                                </a>
                                                <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                                <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank">
                                                    <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                                                    </a>
                                                    <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                                    <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank">
                                                        <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                                                        </a>
                                                    </div>
                                                </div>
                                                <?php if($can_edit){ ?>
                                                <a class="btn btn-sm btn-info"  href="<?php print_link("transmission/edit/$rec_id"); ?>">
                                                    <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                </a>
                                                <?php } ?>
                                                <?php if($can_delete){ ?>
                                                <a class="btn btn-sm btn-danger record-delete-btn mx-1"  href="<?php print_link("transmission/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Êtes-vous sûr de vouloir supprimer cet enregistrement?" data-display-style="modal">
                                                    <i class="material-icons">clear</i> <?php print_lang('effacer'); ?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                            <?php
                                            }
                                            else{
                                            ?>
                                            <!-- Empty Record Message -->
                                            <div class="text-muted p-3">
                                                <i class="material-icons">block</i> <?php print_lang('aucun_enregistrement_trouv_'); ?>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
