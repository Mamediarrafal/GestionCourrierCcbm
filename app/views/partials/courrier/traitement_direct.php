<?php
	// Variables are extracted in the full view
	$page_number = isset($_GET['page']) ? (int)$_GET['page'] : 1;
	$page_limit = 20; // Default limit, adjust as needed
	$order_type = (!empty($_GET['ordertype']) ? $_GET['ordertype'] : ORDER_TYPE);
	$orderby = (!empty($_GET['orderby']) ? $_GET['orderby'] : "idcourrier");
	$search = (!empty($_GET['search']) ? $_GET['search'] : "");
	$search_type = (!empty($_GET['search_type']) ? $_GET['search_type'] : "");
	$filter = (!empty($_GET['filter']) ? $_GET['filter'] : "");
	$filter_type = (!empty($_GET['filter_type']) ? $_GET['filter_type'] : "");
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12 comp-grid">
			<?php $params = []; $params["pagenumber"] = $page_number; $params["pagesize"] = $page_limit; $params["orderby"] = $orderby; $params["ordertype"] = $order_type; $params["search"] = $search; $params["search_type"] = $search_type; $params["filter"] = $filter; $params["filter_type"] = $filter_type; $params["page"] = "courrier"; $params["action"] = "traitement_direct"; $params["csrf_token"] = Csrf::$token; ?>
			<div class="page-header">
				<div class="page-title">
					<h6><?php echo $this->page_title; ?></h6>
				</div>
				<div class="page-actions">
					<a href="<?php print_link("courrier") ?>" class="btn btn-secondary">
						<i class="fa fa-arrow-left"></i> Back
					</a>
				</div>
			</div>
			<div class="page-filters layout-filters">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<div class="input-group input-group-sm">
								<div class="input-group-prepend">
									<span class="input-group-text"><i class="fa fa-search"></i></span>
								</div>
								<input type="text" class="form-control search" name="search" value="<?php echo $search; ?>" placeholder="Rechercher...">
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<select class="form-control selectpage" data-url="<?php print_link('courrier/traitement_direct/filter?csrf_token=' . Csrf::$token); ?>" name="courrier_expediteur">
								<option value="">Sélectionner Expediteur</option>
								<?php
									foreach($expediteurs as $expediteur) {
										echo "<option value='{$expediteur['idexpediteur']}'>{$expediteur['expediteur']}</option>";
									}
								?>
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<input type="text" class="form-control date-range" name="courrier_date_reception" value="" placeholder="Date de réception">
						</div>
					</div>
				</div>
			</div>
			<div class="table-responsive">
				<table class="table table-striped table-hover table-bordered">
					<thead>
						<tr>
							<th class="title">Référence</th>
							<th class="title">Date Réception</th>
							<th class="title">Numéro</th>
							<th class="title">Expéditeur</th>
							<th class="title">Intitulé</th>
							<th class="title">Objet</th>
							<th class="title">Fichier</th>
							<th class="title">État</th>
							<th class="title">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($records as $record) { ?>
						<tr>
							<td><?php echo $record['reference_courrier']; ?></td>
							<td><?php echo format_date($record['date_reception'], 'd-m-Y'); ?></td>
							<td><?php echo $record['numero_courrier']; ?></td>
							<td><?php echo $record['expediteur_nom']; ?></td>
							<td><?php echo $record['intitule']; ?></td>
							<td><?php echo $record['objet']; ?></td>
							<td>
								<?php if($record['fichier']) { ?>
									<a href="<?php print_link(UPLOAD_FILE_DIR . $record['fichier']); ?>" target="_blank" class="btn btn-sm btn-info">Voir</a>
								<?php } ?>
							</td>
							<td><?php echo $record['etat_etat']; ?></td>
							<td>
								<button type="button" class="btn btn-sm btn-success traiter-btn" data-id="<?php echo $record['idcourrier']; ?>" data-url="<?php print_link('courrier/traiter_direct/' . $record['idcourrier'] . '?csrf_token=' . Csrf::$token); ?>">
									<i class="fa fa-check"></i> Traiter
								</button>
							</td>
						</tr>
						<?php } ?>
						<?php if(empty($records)) { ?>
						<tr>
							<td colspan="9" class="text-center">Aucun courrier non imputé trouvé.</td>
						</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
			<?php if($total_page > 1) { ?>
			<div class="row">
				<div class="col-md-12">
					<div class="pagination-container">
						<?php
							echo "<nav aria-label='Pagination'><ul class='pagination justify-content-center'>";
							if($page_number > 1) {
								echo "<li class='page-item'><a class='page-link' href='" . print_link("courrier/traitement_direct?page=" . ($page_number - 1)) . "'>Précédent</a></li>";
							}
							for($i = 1; $i <= $total_page; $i++) {
								$active = ($i == $page_number) ? "active" : "";
								echo "<li class='page-item $active'><a class='page-link' href='" . print_link("courrier/traitement_direct?page=" . $i) . "'>$i</a></li>";
							}
							if($page_number < $total_page) {
								echo "<li class='page-item'><a class='page-link' href='" . print_link("courrier/traitement_direct?page=" . ($page_number + 1)) . "'>Suivant</a></li>";
							}
							echo "</ul></nav>";
						?>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
	// AJAX pour traiter un courrier
	$('.traiter-btn').on('click', function() {
		var btn = $(this);
		var id = btn.data('id');
		var url = btn.data('url');
		var originalText = btn.html();

		if(confirm('Confirmer le traitement direct de ce courrier ?')) {
			btn.html('<i class="fa fa-spinner fa-spin"></i> Traitement...').prop('disabled', true);

			$.ajax({
				url: url,
				type: 'POST',
				dataType: 'json',
				success: function(response) {
					if(response.success) {
						alert(response.message);
						btn.closest('tr').fadeOut(); // Remove row after success
						location.reload(); // Reload to update list
					} else {
						alert('Erreur: ' + response.message);
					}
				},
				error: function() {
					alert('Erreur lors du traitement.');
				},
				complete: function() {
					btn.html(originalText).prop('disabled', false);
				}
			});
		}
	});

	// Search and filters
	$('.search, .selectpage, .date-range').on('change keyup', function() {
		var formData = new FormData();
		formData.append('search', $('input[name="search"]').val() || '');
		formData.append('courrier_expediteur', $('select[name="courrier_expediteur"]').val() || '');
		formData.append('courrier_date_reception', $('input[name="courrier_date_reception"]').val() || '');
		formData.append('csrf_token', '<?php echo Csrf::$token; ?>');

		$.ajax({
			url: '<?php print_link("courrier/traitement_direct"); ?>',
			type: 'GET',
			data: formData,
			processData: false,
			contentType: false,
			success: function(html) {
				$('.table-responsive').html($(html).find('.table-responsive').html());
			}
		});
	});
});
</script>
