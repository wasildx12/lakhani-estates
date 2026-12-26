(function ($) {
	'use strict';

	$(document).ready(function () {
		// Add Specification Row
		$('#lk-add-spec').on('click', function () {
			$('#lk-specs-repeater').append(
				'<div class="lk-repeater-row">' +
				'<input type="text" name="lk_spec_label[]" placeholder="Specification">' +
				'<input type="text" name="lk_spec_value[]" placeholder="Value">' +
				'<button type="button" class="button lk-remove-row">&times;</button>' +
				'</div>'
			);
		});

		// Add Floor Plan Card
		$('#lk-add-plan').on('click', function () {
			$('#lk-plans-repeater').append(
				'<div class="lk-plan-admin-card">' +
				'<div class="lk-plan-admin-fields">' +
				'<input type="text" name="lk_plan_title[]" placeholder="Title (e.g., Type-A · 4 Bedrooms)">' +
				'<input type="text" name="lk_plan_group[]" placeholder="Group (Unit Type / Tower Level)">' +
				'<input type="text" name="lk_plan_area[]" placeholder="Area (e.g., 2,460 sq. ft.)">' +
				'<textarea name="lk_plan_details[]" rows="3" placeholder="Room dimensions or floor notes (one per line)"></textarea>' +
				'</div>' +
				'<div class="lk-plan-admin-media">' +
				'<input type="hidden" name="lk_plan_image_id[]" class="lk-plan-img-id" value="">' +
				'<div class="lk-plan-thumb-preview"></div>' +
				'<button type="button" class="button lk-select-plan-img">Choose Floor Plan Image</button>' +
				'<button type="button" class="button lk-remove-row">Remove Plan</button>' +
				'</div></div>'
			);
		});

		// Remove Repeater Row
		$(document).on('click', '.lk-remove-row', function () {
			$(this).closest('.lk-repeater-row, .lk-plan-admin-card').remove();
		});

		// Floor Plan Media Picker
		$(document).on('click', '.lk-select-plan-img', function (e) {
			e.preventDefault();
			var card = $(this).closest('.lk-plan-admin-media');
			var frame = wp.media({
				title: 'Select Floor Plan Image',
				button: { text: 'Use This Image' },
				multiple: false
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				card.find('.lk-plan-img-id').val(att.id);
				var thumb = (att.sizes && att.sizes.medium) ? att.sizes.medium.url : att.url;
				card.find('.lk-plan-thumb-preview').html('<img src="' + thumb + '" alt="">');
			});
			frame.open();
		});

		// Multi-Image Gallery Picker
		$('#lk-add-gallery-images').on('click', function (e) {
			e.preventDefault();
			var frame = wp.media({
				title: 'Select Project Gallery Images',
				button: { text: 'Add to Gallery' },
				multiple: true
			});
			frame.on('select', function () {
				var selection = frame.state().get('selection');
				var ids = $('#lk-gallery-ids').val() ? $('#lk-gallery-ids').val().split(',').filter(Boolean) : [];
				selection.each(function (att) {
					att = att.toJSON();
					if (ids.indexOf(String(att.id)) === -1) {
						ids.push(String(att.id));
						var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
						$('#lk-gallery-preview').append(
							'<span class="lk-gal-thumb" data-id="' + att.id + '">' +
							'<img src="' + thumb + '" alt="">' +
							'<button type="button" class="lk-gal-remove">&times;</button>' +
							'</span>'
						);
					}
				});
				$('#lk-gallery-ids').val(ids.join(','));
			});
			frame.open();
		});

		$(document).on('click', '.lk-gal-remove', function () {
			var wrap = $(this).closest('.lk-gal-thumb');
			var removeId = String(wrap.data('id'));
			wrap.remove();
			var ids = $('#lk-gallery-ids').val().split(',').filter(function (v) {
				return v && v !== removeId;
			});
			$('#lk-gallery-ids').val(ids.join(','));
		});
	});
})(jQuery);
