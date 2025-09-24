<?php
$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="edit"  data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title"><?php print_lang('fiche_user'); ?></h4>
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
                <div class="col-md-7 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="bg-light p-3 animated fadeIn page-content">
                        <form novalidate  id="" role="form" enctype="multipart/form-data"  class="form page-form form-horizontal needs-validation" action="<?php print_link("user/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                            <div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="identification"><?php print_lang('identification'); ?> <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-identification"  value="<?php  echo $data['identification']; ?>" type="text" placeholder="<?php print_lang('entrer_identification'); ?>"  required="" name="identification"  class="form-control " />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <label class="control-label" for="poste"><?php print_lang('poste'); ?> <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <div class="">
                                                    <input id="ctrl-poste"  value="<?php  echo $data['poste']; ?>" type="text" placeholder="<?php print_lang('entrer_poste'); ?>"  required="" name="poste"  class="form-control " />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group ">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <label class="control-label" for="login"><?php print_lang('login'); ?> <span class="text-danger">*</span></label>
                                                </div>
                                                <div class="col-sm-8">
                                                    <div class="">
                                                        <input id="ctrl-login"  value="<?php  echo $data['login']; ?>" type="text" placeholder="<?php print_lang('entrer_login'); ?>"  required="" name="login"  data-url="api/json/user_login_value_exist/" data-loading-msg="<?php print_lang('v_rifier_les_disponibilit_s_'); ?>" data-available-msg="<?php print_lang('disponible'); ?>" data-unavailable-msg="<?php print_lang('indisponible'); ?>" class="form-control  ctrl-check-duplicate" />
                                                            <div class="check-status"></div> 
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                            <div class="form-group ">
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="emailuser"><?php print_lang('emailuser'); ?> <span class="text-danger">*</span></label>
                                                    </div>
                                                    <div class="col-sm-8">
                                                        <div class="">
                                                            <input id="ctrl-emailuser"  value="<?php  echo $data['emailuser']; ?>" type="email" placeholder="<?php print_lang('entrer_emailuser'); ?>"  required="" name="emailuser"  class="form-control " />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="cellulaire"><?php print_lang('cellulaire'); ?> </label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <input id="ctrl-cellulaire"  value="<?php  echo $data['cellulaire']; ?>" type="text" placeholder="<?php print_lang('entrer_cellulaire'); ?>"  name="cellulaire"  class="form-control " />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="direction"><?php print_lang('direction'); ?> <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <select required id="ctrl-direction" name="direction" placeholder="<?php print_lang('s_lectionnez_une_valeur'); ?>" class="custom-select">
                                                                    <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                                                    <?php
                                                                    $rec = $data['direction'];
                                                                    $direction_options = $comp_model->user_direction_option_list();
                                                                    if(!empty($direction_options)){
                                                                    foreach($direction_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="division"><?php print_lang('division'); ?> </label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <select id="ctrl-division" name="division" placeholder="<?php print_lang('s_lectionnez_une_valeur'); ?>" class="custom-select">
                                                                    <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                                                    <?php
                                                                    $rec = $data['division'];
                                                                    $division_options = $comp_model->user_division_option_list($data['direction']);
                                                                    if(!empty($division_options)){
                                                                    foreach($division_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="niveau_imputation"><?php print_lang('niveau_imputation'); ?> </label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <select id="ctrl-niveau_imputation" name="niveau_imputation" placeholder="<?php print_lang('s_lectionnez_une_valeur'); ?>" class="custom-select">
                                                                    <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                                                    <?php
                                                                    $rec = $data['niveau_imputation'];
                                                                    $niveau_imputation_options = $comp_model->user_niveau_imputation_option_list();
                                                                    if(!empty($niveau_imputation_options)){
                                                                    foreach($niveau_imputation_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="user_role_id"><?php print_lang('profil'); ?> <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <select required id="ctrl-user_role_id" data-url="api/json/user_user_role_id_option_list/" data-loading-msg="<?php print_lang('chargement_des_options'); ?>" name="user_role_id" class="form-control custom ">
                                                                    <option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>
                                                                    <?php
                                                                    $user_role_id_options = $comp_model->user_user_role_id_option_list();
                                                                    $field_value = $data['user_role_id'];
                                                                    if(!empty($user_role_id_options)){
                                                                    foreach($user_role_id_options as $option){
                                                                    $value = $option['value'];
                                                                    $label = $option['label'];
                                                                    $selected = ($value == $field_value ? 'selected' : null);
                                                                    ?>
                                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                                        <?php echo $label; ?>
                                                                    </option>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <input type="hidden" name="current_user_role_id" value="<?php echo $data['user_role_id']; ?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="avatar"><?php print_lang('avatar'); ?> <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="">
                                                                <div class="dropzone required" input="#ctrl-avatar" fieldname="avatar"    data-multiple="false" dropmsg="<?php print_lang('choose_files_or_drag_and_drop_files_to_upload'); ?>"    btntext="<?php print_lang('feuilleter'); ?>" extensions=".jpg,.png,.gif,.jpeg" filesize="3" maximum="1">
                                                                    <input name="avatar" id="ctrl-avatar" required="" class="dropzone-input form-control" value="<?php  echo $data['avatar']; ?>" type="text"  />
                                                                        <!--<div class="invalid-feedback animated bounceIn text-center"><?php print_lang('veuillez_choisir_un_fichier'); ?></div>-->
                                                                        <div class="dz-file-limit animated bounceIn text-center text-danger"></div>
                                                                    </div>
                                                                </div>
                                                                <?php Html :: uploaded_files_list($data['avatar'], '#ctrl-avatar'); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-ajax-status"></div>
                                                <div class="form-group text-center">
                                                    <button class="btn btn-primary" type="submit">
                                                        <?php print_lang('r_viser'); ?>
                                                        <i class="material-icons">send</i>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <script>
                        $(document).ready(function(){
                            $('#ctrl-direction').change(function(){
                                var direction_id = $(this).val();
                                if(direction_id){
                                    $.ajax({
                                        type: 'GET',
                                        url: 'api/json/user_division_option_list/' + direction_id,
                                        success: function(data){
                                            var division_select = $('#ctrl-division');
                                            division_select.empty();
                                            division_select.append('<option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>');
                                            if(data && data.length > 0){
                                                data.forEach(function(option){
                                                    division_select.append('<option value="' + option.value + '">' + option.label + '</option>');
                                                });
                                            }
                                        }
                                    });
                                } else {
                                    $('#ctrl-division').empty().append('<option value=""><?php print_lang('s_lectionnez_une_valeur'); ?></option>');
                                }
                            });
                        });
                    </script>
