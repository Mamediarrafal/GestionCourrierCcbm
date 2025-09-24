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

// Récupérer les informations de l'utilisateur actuel
$user_level = get_active_user('niveau_imputation');
$user_direction = get_active_user('direction');
$user_division = get_active_user('division');
$user_name = get_active_user('identification');
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h5 class="record-title">
                        <?php
                        switch($user_level) {
                            case 1:
                                echo "Courriers - Niveau 1 (Directeurs et Coordonnateurs)";
                                break;
                            case 2:
                                echo "Courriers - Niveau 2 (Collaborateurs internes)";
                                break;
                            default:
                                echo "Courriers - Mon Niveau";
                        }
                        ?>
                    </h5>
                    <p class="text-muted">
                        <?php echo "Utilisateur: $user_name | Direction: $user_direction | Division: $user_division"; ?>
                    </p>
                </div>
                <div class="col-sm-3 ">
                    <a class="btn btn btn-primary btn-block" href="<?php print_link("courrier/add") ?>">
                        <i class="material-icons">add</i>
                        <?php print_lang('ajouter_un_courrier'); ?>
                    </a>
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
                    <div  class=" animated fadeIn page-content">
                        <div id="courrier-list-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <th class="td-sno">#</th>
                                            <th  class="td-reference_courrier"> <?php print_lang('r_f_rence'); ?></th>
                                            <th  class="td-date_courrier"> <?php print_lang('date_courrier'); ?></th>
                                            <th  class="td-date_reception"> <?php print_lang('date_r_ception'); ?></th>
                                            <th  class="td-numero_courrier"> <?php print_lang('num_ro_courrier'); ?></th>
                                            <th  class="td-expediteur"> <?php print_lang('exp_diteur'); ?></th>
                                            <th  class="td-intitule"> <?php print_lang('intitul_'); ?></th>
                                            <th  class="td-etat_etat"> <?php print_lang('_tat'); ?></th>
                                            <th  class="td-Imputation"> <?php print_lang('imputation'); ?></th>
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
                                        $rec_id = (!empty($data['idcourrier']) ? urlencode($data['idcourrier']) : null);
                                        $counter++;
                                        ?>
                                        <tr>
                                            <th class="td-sno"><?php echo $counter; ?></th>
                                            <td class="td-reference_courrier">
                                                <span <?php if($can_edit){ ?> data-value="<?php echo $data['reference_courrier']; ?>"
                                                    data-pk="<?php echo $data['idcourrier'] ?>"
                                                    data-url="<?php print_link("courrier/editfield/" . urlencode($data['idcourrier'])); ?>"
                                                    data-name="reference_courrier"
                                                    data-title="Entrer la référence"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['reference_courrier']; ?>
                                                </span>
                                            </td>
                                            <td class="td-date_courrier"> <?php echo $data['date_courrier']; ?></td>
                                            <td class="td-date_reception"> <?php echo $data['date_reception']; ?></td>
                                            <td class="td-numero_courrier"> <?php echo $data['numero_courrier']; ?></td>
                                            <td class="td-expediteur"> <?php echo $data['expediteur']; ?></td>
                                            <td class="td-intitule">
                                                <span <?php if($can_edit){ ?> data-value="<?php echo $data['intitule']; ?>"
                                                    data-pk="<?php echo $data['idcourrier'] ?>"
                                                    data-url="<?php print_link("courrier/editfield/" . urlencode($data['idcourrier'])); ?>"
                                                    data-name="intitule"
                                                    data-title="Entrer l'intitulé"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['intitule']; ?>
                                                </span>
                                            </td>
                                            <td class="td-etat_etat">
                                                <span class="badge badge-<?php echo get_etat_badge_class($data['etat']); ?>">
                                                    <?php echo $data['etat_etat']; ?>
                                                </span>
                                            </td>
                                            <td class="td-Imputation">
                                                <?php
                                                if($user_level == 1) {
                                                    echo '<button class="btn btn-sm btn-warning" onclick="imputerCourrier(' . $data['idcourrier'] . ')">
                                                        <i class="material-icons">send</i> Imputer
                                                    </button>';
                                                } elseif($user_level == 2) {
                                                    echo '<button class="btn btn-sm btn-success" onclick="traiterCourrier(' . $data['idcourrier'] . ')">
                                                        <i class="material-icons">check</i> Traiter
                                                    </button>';
                                                }
                                                ?>
                                            </td>
                                            <td class="td-btn">
                                                <div class="dropdown" >
                                                    <button data-toggle="dropdown" class="dropdown-toggle btn btn-primary btn-sm">
                                                        <i class="material-icons">menu</i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <a class="dropdown-item" href="<?php print_link("courrier/view/$rec_id"); ?>">
                                                            <i class="material-icons">visibility</i> <?php print_lang('voir'); ?>
                                                        </a>
                                                        <?php if($user_level <= 2) { ?>
                                                        <a class="dropdown-item" href="<?php print_link("courrier/edit/$rec_id"); ?>">
                                                            <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                        </a>
                                                        <?php } ?>
                                                        <a class="dropdown-item" href="<?php print_link("courrier/transmission/$rec_id"); ?>">
                                                            <i class="material-icons">forward</i> <?php print_lang('transmettre'); ?>
                                                        </a>
                                                    </ul>
                                                </div>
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

<script>
function imputerCourrier(courrierId) {
    if(confirm('Êtes-vous sûr de vouloir imputer ce courrier au niveau 2 ?')) {
        $.ajax({
            url: '<?php print_link("api/imputer_courrier/"); ?>' + courrierId,
            type: 'POST',
            success: function(response) {
                if(response.success) {
                    alert('Courrier imputé avec succès');
                    location.reload();
                } else {
                    alert('Erreur lors de l\'imputation: ' + response.message);
                }
            },
            error: function() {
                alert('Erreur de communication avec le serveur');
            }
        });
    }
}

function traiterCourrier(courrierId) {
    if(confirm('Êtes-vous sûr de vouloir marquer ce courrier comme traité ?')) {
        $.ajax({
            url: '<?php print_link("api/traiter_courrier/"); ?>' + courrierId,
            type: 'POST',
            success: function(response) {
                if(response.success) {
                    alert('Courrier traité avec succès');
                    location.reload();
                } else {
                    alert('Erreur lors du traitement: ' + response.message);
                }
            },
            error: function() {
                alert('Erreur de communication avec le serveur');
            }
        });
    }
}

// Fonction helper pour les badges d'état
function get_etat_badge_class(etat) {
    switch(etat) {
        case '1': return 'primary'; // Nouveau
        case '2': return 'warning'; // En cours
        case '3': return 'info';    // En attente
        case '4': return 'success'; // Traité
        case '5': return 'secondary'; // Archivé
        case '6': return 'danger';  // Supprimé
        default: return 'light';
    }
}
</script>
