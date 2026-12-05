/**
 * xBack WordPress Dashboard Settings UI controller.
 * Handles 1-click preset sync, live range outputs, wpColorPicker, and wp.media.
 */
(function ($) {
	'use strict';

	$(function () {
		var data = window.xbackAdminData || {};
		var presets = data.presets || {};

		$('.xb-color-picker').wpColorPicker();

		function syncRangeOutputs() {
			$('.xb-range-row input[type="range"]').each(function () {
				var $input = $(this);
				var unit = $input.data('unit') || '';
				$input.siblings('output').text($input.val() + unit);
			});
		}

		$('.xb-range-row input[type="range"]').on('input change', syncRangeOutputs);
		syncRangeOutputs();

		$('.xb-preset-radio').on('change', function () {
			var slug = $(this).val();
			var preset = presets[slug];

			$('.xb-preset-tile').removeClass('is-selected');
			$(this).closest('.xb-preset-tile').addClass('is-selected');

			if (!preset) {
				return;
			}

			$('#xb-borderless').prop('checked', Number(preset.borderless) === 1);
			$('#xb-ambient-glow').prop('checked', Number(preset.ambient_glow) === 1);
			$('#xb-box-radius').val(preset.box_radius);
			$('#xb-glass-opacity').val(preset.glass_opacity);
			$('#xb-glass-blur').val(preset.glass_blur);
			syncRangeOutputs();

			var colorKeys = ['canvas_bg', 'surface_bg', 'accent', 'accent_hover', 'heading', 'body', 'muted'];
			colorKeys.forEach(function (key) {
				if (preset[key]) {
					$('#xb-color-' + key).wpColorPicker('color', preset[key]);
				}
			});
		});

		var mediaFrame = null;
		var $avatarId = $('#xb-avatar-id');
		var $avatarPreview = $('#xb-avatar-preview');
		var $avatarClear = $('#xb-avatar-clear');

		$('#xb-avatar-select').on('click', function (event) {
			event.preventDefault();
			if (mediaFrame) {
				mediaFrame.open();
				return;
			}
			mediaFrame = wp.media({
				title: data.mediaTitle || 'Select Image',
				button: { text: data.mediaButton || 'Use Image' },
				library: { type: 'image' },
				multiple: false
			});

			mediaFrame.on('select', function () {
				var attachment = mediaFrame.state().get('selection').first().toJSON();
				var thumbUrl = (attachment.sizes && attachment.sizes.thumbnail) ? attachment.sizes.thumbnail.url : attachment.url;
				$avatarId.val(attachment.id);
				$avatarPreview.empty().append(
					$('<img/>', {
						src: thumbUrl,
						alt: '',
						width: 48,
						height: 48
					})
				);
				$avatarClear.prop('disabled', false);
			});

			mediaFrame.open();
		});

		$avatarClear.on('click', function (event) {
			event.preventDefault();
			$avatarId.val('0');
			$avatarClear.prop('disabled', true);
			$avatarPreview.find('img').css('opacity', '0.4');
		});
	});
})(jQuery);
