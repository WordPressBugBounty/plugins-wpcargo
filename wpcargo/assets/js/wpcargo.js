jQuery(function ($) {
	var settings              = window.wpcargoAJAXHandler || {};
	var AJAXURL               = settings.ajax_url;
	var pageURL               = settings.pageURL || window.location.href.split('?')[0];
	var wpcargoDateTimeFormat = settings.datetime_format;

	function removeLoader() {
		$('body .wpcargo-loading').remove();
	}

	$('#shipment-list').on('click', '.view-shipment', function (e) {
		e.preventDefault();
		var shipmentID = parseInt($(this).data('id'), 10);
		if (!shipmentID) {
			return;
		}
		$.ajax({
			type: 'POST',
			url: AJAXURL,
			data: {
				action: 'view_shipment_details',
				shipmentID: shipmentID,
				security: settings.nonce
			},
			beforeSend: function () {
				$('<div class="wpcargo-loading"></div>').text(settings.loadingText || 'Loading...').appendTo('body');
			},
			success: function (data) {
				$('#view-shipment-modal .modal-body').html(data);
				$('#view-shipment-modal').addClass('wpcargo-show-modal');
			},
			error: function () {
				$('#view-shipment-modal .modal-body').empty().append(
					$('<p class="wpcargo-error"></p>').text(settings.errorMessage || 'Error')
				);
				$('#view-shipment-modal').addClass('wpcargo-show-modal');
			},
			complete: removeLoader
		});
	});

	$('#view-shipment-modal').on('click', '.close', function (e) {
		e.preventDefault();
		$('#view-shipment-modal').removeClass('wpcargo-show-modal');
	});

	$('#wpcargo-sort-shipment').on('change', '#sort', function (e) {
		e.preventDefault();
		var url = new URL(pageURL, window.location.origin);
		url.searchParams.set('sort', $(this).val());
		window.location = url.toString();
	});

	/* TEMPORARY FOR FM AND CF */
	if ($.fn.datetimepicker && $('.wpccf-datetimepicker').length) {
		$('.wpccf-datetimepicker').datetimepicker({
			format: wpcargoDateTimeFormat
		});
	}
});
