/**
 * Wires up "Select Image" / "Remove" buttons to the WP Media Library
 * for every image field on the Homepage Content admin page.
 */
(function ($) {
	'use strict';

	$(document).on('click', '.trimurti-media-select', function (e) {
		e.preventDefault();
		var button = $(this);
		var wrapper = button.closest('.trimurti-image-field');
		var input = wrapper.find('input[type="hidden"]');
		var preview = wrapper.find('.trimurti-image-preview');

		var frame = wp.media({
			title: 'Select an image',
			multiple: false,
			library: { type: 'image' }
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			input.val(attachment.id);
			var src = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
			if (preview.length) {
				preview.attr('src', src).show();
			} else {
				wrapper.prepend('<img class="trimurti-image-preview" src="' + src + '" alt="" />');
			}
			wrapper.find('.trimurti-media-remove').show();
		});

		frame.open();
	});

	$(document).on('click', '.trimurti-media-remove', function (e) {
		e.preventDefault();
		var wrapper = $(this).closest('.trimurti-image-field');
		wrapper.find('input[type="hidden"]').val('0');
		wrapper.find('.trimurti-image-preview').hide();
		$(this).hide();
	});

	/**
	 * Multi-image "Gallery Images" field (used on the Gallery Item CPT
	 * edit screen). Stores a comma-separated list of attachment IDs in
	 * a hidden input, with add / preview / remove all wired to wp.media.
	 */
	function trimurtiGalleryFieldIds(field) {
		var raw = field.find('.trimurti-gallery-images-input').val();
		if (!raw) {
			return [];
		}
		return raw.split(',').filter(function (v) { return v.length; });
	}

	function trimurtiGalleryFieldSave(field, ids) {
		field.find('.trimurti-gallery-images-input').val(ids.join(','));
	}

	$(document).on('click', '.trimurti-gallery-images-add', function (e) {
		e.preventDefault();
		var button = $(this);
		var field = button.closest('.trimurti-gallery-images-field');
		var list = field.find('.trimurti-gallery-images-list');

		var frame = wp.media({
			title: 'Select or upload gallery images',
			button: { text: 'Add to Gallery' },
			multiple: true,
			library: { type: 'image' }
		});

		frame.on('select', function () {
			var selection = frame.state().get('selection');
			var ids = trimurtiGalleryFieldIds(field);

			selection.each(function (attachment) {
				var data = attachment.toJSON();
				var idStr = String(data.id);
				if (ids.indexOf(idStr) !== -1) {
					return; // Already added — skip duplicates.
				}
				ids.push(idStr);
				var src = (data.sizes && data.sizes.medium) ? data.sizes.medium.url : data.url;
				var li = $('<li></li>').attr('data-id', data.id);
				li.append($('<img />').attr('src', src).attr('alt', ''));
				li.append(
					$('<button type="button" class="trimurti-gallery-image-remove" aria-label="Remove image">&times;</button>')
				);
				list.append(li);
			});

			trimurtiGalleryFieldSave(field, ids);
		});

		frame.open();
	});

	$(document).on('click', '.trimurti-gallery-image-remove', function (e) {
		e.preventDefault();
		var li = $(this).closest('li');
		var field = li.closest('.trimurti-gallery-images-field');
		var removedId = String(li.data('id'));
		var ids = trimurtiGalleryFieldIds(field).filter(function (id) {
			return id !== removedId;
		});
		trimurtiGalleryFieldSave(field, ids);
		li.remove();
	});
})(jQuery);
