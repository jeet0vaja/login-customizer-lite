jQuery(document).ready(function ($) {
	// Color picker
	$('.lcl-color-field').wpColorPicker();

	// Media uploader
	$('.lcl-upload-btn').on('click', function (e) {
		e.preventDefault();
		var button = $(this);
		var inputField = button.prev('input');
		var frame = wp.media({
			title: 'Select or Upload Image',
			button: { text: 'Use this image' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			inputField.val(attachment.url);
		});

		frame.open();
	});
});
