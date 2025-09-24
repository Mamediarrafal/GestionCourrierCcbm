<footer class="footer border-top">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-4">
				<div class="copyright"><?php print_lang('tous_les_droits_sont_r_serv_s'); ?> | &copy; <?php echo SITE_NAME ?> - <?php echo date('Y') ?></div>
			</div>
			<div class="col">
				<div class="footer-links text-right">
					<a href="<?php print_link('info/about'); ?>"><?php print_lang('_propos_de_nous'); ?></a> | 
					<a href="<?php print_link('info/help'); ?>"><?php print_lang('aide_et_faq'); ?></a> |
					<a href="<?php print_link('info/contact'); ?>"><?php print_lang('contactez_nous'); ?></a>  |
					<a href="<?php print_link('info/privacy_policy'); ?>"><?php print_lang('politique_de_confidentialit_'); ?></a> |
					<a href="<?php print_link('info/terms_and_conditions'); ?>"><?php print_lang('termes_et_conditions'); ?></a>
				</div>
			</div>
			
		<div class="col-sm-3">
			Language : <em><?php echo ucfirst(Lang :: get_user_language()) ?></em> <a href="<?php print_link("info/change_language") ?>" class="btn btn-secondary btn-sm">Change</a>
		</div>

		</div>
	</div>
</footer>