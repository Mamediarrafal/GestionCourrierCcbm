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
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h5 class="record-title"><?php print_lang('niveau_imputation'); ?></h5>
                </div>
                <div class="col-sm-3 ">
                    <a class="btn btn btn-primary btn-block" href="<?php print_link("niveau_imputation/add") ?>">
                        <i class="material-icons">add</i>
                        <?php print_lang('ajouter_un_nouveau_niveau'); ?>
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
                        <div id="niveau_imputation-list-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <th class="td-sno">#</th>
                                            <th  class="td-niveau_imputation"> <?php print_lang('niveau_d_imputation'); ?></th>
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
                                        $rec_id = (!empty($data['idniveau']) ? urlencode($data['idniveau']) : null);
                                        $counter++;
                                        ?>
                                        <tr>
                                            <th class="td-sno"><?php echo $counter; ?></th>
                                            <td class="td-niveau_imputation">
                                                <?php echo $data['niveau_imputation']; ?>
                                            </td>
                                            <td class="td-btn">
                                                <div class="dropdown" >
                                                    <button data-toggle="dropdown" class="dropdown-toggle btn btn-primary btn-sm">
                                                        <i class="material-icons">menu</i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <a class="dropdown-item" href="<?php print_link("niveau_imputation/view/$rec_id"); ?>">
                                                            <i class="material-icons">visibility</i> <?php print_lang('voir'); ?>
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link("niveau_imputation/edit/$rec_id"); ?>">
                                                            <i class="material-icons">edit</i> <?php print_lang('modifier'); ?>
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link("niveau_imputation/delete/$rec_id"); ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');">
                                                            <i class="material-icons">delete</i> <?php print_lang('supprimer'); ?>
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
