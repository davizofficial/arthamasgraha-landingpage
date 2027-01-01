(function ($) {
	'use strict';

	$(document).on('click', '.ag-media-upload-btn', function (e) {
		e.preventDefault();
		var btn = $(this);
		var targetKey = btn.data('target');
		var mediaType = btn.data('type');

		var frame = wp.media({
			title: 'Pilih atau Unggah Berkas Resmi',
			button: { text: 'Gunakan Berkas Ini' },
			library: mediaType ? { type: mediaType } : {},
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$('#ag_' + targetKey).val(attachment.id);

			if (mediaType === 'image') {
				$('#ag_preview_' + targetKey).html(
					'<img src="' + attachment.url + '" alt="" style="max-height:64px;border:1px solid #ccd0d4;padding:4px;background:#fff;" />'
				);
			} else {
				$('#ag_preview_' + targetKey).html(
					'<code style="display:inline-block;padding:5px 8px;">' + (attachment.filename || attachment.url) + '</code>'
				);
			}

			$('.ag-media-remove-btn[data-target="' + targetKey + '"]').show();
		});

		frame.open();
	});

	$(document).on('click', '.ag-media-remove-btn', function (e) {
		e.preventDefault();
		var targetKey = $(this).data('target');
		$('#ag_' + targetKey).val('0');
		$('#ag_preview_' + targetKey).html('<span style="color:#646970;">Belum ada berkas dipilih.</span>');
		$(this).hide();
	});
})(jQuery);
