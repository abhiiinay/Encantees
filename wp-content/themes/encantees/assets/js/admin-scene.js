/**
 * Products → Edit → Home page scene: Choose picture and Remove buttons.
 */
(function ($) {
	'use strict';

	$(document).on('click', '.enc-scene-pick', function (e) {
		e.preventDefault();
		var box = $(this).closest('.enc-scene-image');
		var frame = wp.media({
			title: box.data('title'),
			library: { type: 'image' },
			button: { text: box.data('button') },
			multiple: false
		});
		frame.on('select', function () {
			var picked = frame.state().get('selection').first().toJSON();
			var url = picked.sizes && picked.sizes.thumbnail ? picked.sizes.thumbnail.url : picked.url;
			box.find('input[type="hidden"]').val(picked.id).trigger('change');
			box.find('.enc-scene-image__preview').empty().append(
				$('<img>', { src: url, alt: '' }).css({ display: 'block', maxWidth: '90px', height: 'auto', margin: '0 0 8px', borderRadius: '6px', background: '#eee' })
			);
			box.addClass('has-image');
		});
		frame.open();
	});

	$(document).on('click', '.enc-scene-remove', function (e) {
		e.preventDefault();
		var box = $(this).closest('.enc-scene-image');
		box.find('input[type="hidden"]').val('').trigger('change');
		box.find('.enc-scene-image__preview').empty();
		box.removeClass('has-image');
	});
})(jQuery);
