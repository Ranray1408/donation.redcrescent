<?php
$fields = get_fields();
$title = get_field_value($fields, 'title');
$description = get_field_value($fields, 'description');
$icons = get_field_value($fields, 'icons');
$block_bg = get_field_value($fields, 'block_bg');

$form_title = get_field_value($fields, 'form_title');

$custom_terminal = get_field_value($fields, 'custom_terminal');
$custom_terminal_id = trim((string) get_field_value($fields, 'custom_terminal_id'));

// Per-block terminal override. The attribute is skipped unless the toggle is on AND the field
// is filled: an empty one would override the global terminal with nothing and break the payment
$terminal_attr = ($custom_terminal && $custom_terminal_id !== '')
	? ' data-tt-terminal="' . esc_attr($custom_terminal_id) . '"'
	: '';

$form_fields = $fields['form_fields'] ?? null;

$period_monthly = get_field_value($form_fields, 'period_monthly');

$sum_text_title = get_field_value($form_fields, 'sum_text_title');

$price1 = get_field_value($form_fields, 'price1');
$price2 = get_field_value($form_fields, 'price2');
$price3 = get_field_value($form_fields, 'price3');

$name_text = get_field_value($form_fields, 'name_text');
$email_text = get_field_value($form_fields, 'email_text');
$phone_text = get_field_value($form_fields, 'phone_text');
$date_text = get_field_value($form_fields, 'date_text');

$checkbox_text = get_field_value($form_fields, 'checkbox_text');
$submit_text = get_field_value($form_fields, 'submit_text');

$team_member_select_label = get_field_value($form_fields, 'team_member_select_label');
$venue_select_label = get_field_value($form_fields, 'venue_select_label');

$form_text = [
	'form_title' => $form_title ?? '',
	'period_monthly' => $period_monthly ?? '',
	'sum_text_title' => $sum_text_title ?? '',
	'price1' => $price1 ?? '',
	'price2' => $price2 ?? '',
	'price3' => $price3 ?? '',
	'name_text' => $name_text ?? '',
	'email_text' => $email_text ?? '',
	'phone_text' => $phone_text ?? '',
	'date_text' => $date_text ?? '',
	'checkbox_text' => $checkbox_text ?? '',
	'submit_text' => $submit_text ?? '',
	'team_member_select_label' => $team_member_select_label ?? '',
	'venue_select_label' => $venue_select_label ?? '',
]

?>
<section class="donat-section" id="donat-subscription">
	<div class="container">
		<div class="donat-block">
			<?php if (!empty($block_bg)) : ?>
			<img src="<?php echo $block_bg; ?>" alt=""
				 class="donat-block__bg-img no-lazy skip-lazy"
				 fetchpriority="high"
				 loading="eager"
				 decoding="async">
			<?php endif; ?>

			<div class="donat-block__left-wrapper white-text" style="background-image: url(<?php echo $block_bg; ?>);">
				<?php
				if (!empty($title)) {
					echo '<h1 class="donat-block__title">' . $title . '</h1>';
				}

				if (!empty($description)) {
					echo '<div class="donat-block__description">' . $description . '</div>';
				}

				if (!empty($icons)) {
					echo '<div class="donat-block__icons-wrapper">';
					foreach ($icons as $icon) {
						if (empty($icon['icon']) || empty($icon['sum'])) continue;

						echo '<div class="donat-block__icon-item">
								<div class="donat-block__icon-img">
									<img class="style-svg" src="' . $icon['icon'] . '" alt="icon">
								</div>
								<div class="donat-block__icon-item-sum-inner">

									<p class="donat-block__icon-item-sum">' . $icon['sum'] . '</p>';

									if (!empty($icon['icon_texts'])) {
										echo '<div class="donat-block__icon-item-text-wrapper swiper js-donation-text-slider">
												<div class="swiper-wrapper">';

										foreach ($icon['icon_texts'] as $slide) {
											echo '<div class="swiper-slide">
													<p class="donat-block__icon-item-text">' . $slide['text'] . '</p>
												</div>';
										}
										echo '</div>
											</div>';
									}

						echo '</div>
							</div>';
					}
					echo '</div>';
				}
				?>
			</div>

			<div class="donat-block__right-wrapper">

				<form class="donat-block__form js-donation-subscription-form" method="POST"<?php echo $terminal_attr; ?>>
					<h3 class="donat-block__form-title"><?php echo $form_text['form_title']; ?></h3>

					<input type="hidden" name="pay-period" value="monthly">

					<div class="donat-block__form-fields-wrapper">
						<p class="donat-block__form-fields-title"><?php echo $form_text['sum_text_title']; ?></p>
						<div class="donat-block__form-radio-sum-wrapper">
							<?php
							$donat_array = [
								$form_text['price1'] . ' ₸',
								$form_text['price2'] . ' ₸',
								$form_text['price3'] . ' ₸',
							];

							foreach ($donat_array as $key => $val) {
								$checked = ($key === 0) ? 'checked' : '';
								$clear_price = preg_replace('/[^0-9]/', '', $val);

								echo '<label class="donat-block__form-radio-sum-item">
										<input type="radio" name="pay-sum" ' . $checked . ' value="' . trim($clear_price) . '">
										<span class="border-hover-effect-dark">' . $val . '</span>
									</label>';
							}
							?>
						</div>

						<?php
						$form_fields = [
							[
								'validate' => 'js-validate-name',
								'placeholder' => $form_text['name_text'],
								'name' => 'first-name',
								'required' => 'required'
							],
							[
								'validate' => 'js-validate-email',
								'placeholder' => $form_text['email_text'],
								'name' => 'email',
								'required' => 'required'
							],
							[
								'validate' => 'js-validate-phone js-phone-mask',
								'placeholder' => $form_text['phone_text'],
								'name' => 'phone',
								'required' => 'required',
								'type' => 'tel'
							],
						];
						?>
						<div class="donat-block__form-personal-info">
							<?php
							foreach ($form_fields as $key => $field) {
								$input_type = $field['type'] ?? 'text';
								echo '<label class="donat-block__input-wrapper" for="id-' . $field['name'] . '">

										<input class="' . $field['validate'] . '"
											id="id-' . $field['name'] . '"
											type="' . $input_type . '"
											name="' . $field['name'] . '"
											placeholder="' . $field['placeholder'] . '" ' . $field['required'] . '>
										</label>';
							}
							?>
							<label class="donat-block__input-wrapper date" for="id-birth-date">
								<span class="js-date-placeholder date-placeholder"><?php echo $form_text['date_text']; ?></span>
								<input
									type="date"
									id="id-birth-date"
									name="birth-date" />
							</label>

							<label class="donat-block__select-wrapper">
								<select class="donat-block__select js-sf-agent-select" name="sf_agent_id">
									<option value=""><?php echo esc_html($form_text['team_member_select_label'] ?? 'Select agent'); ?></option>
								</select>
							</label>

							<label class="donat-block__select-wrapper">
								<select class="donat-block__select js-sf-venue-select" name="sf_venue_id">
									<option value=""><?php echo esc_html($form_text['venue_select_label'] ?: 'Select venue'); ?></option>
								</select>
							</label>
						</div>

						<label class="donat-block__checkbox checkbox">
							<input checked type="checkbox" name="offer" required>
							<span class="checkbox-box"></span>
							<?php echo $form_text['checkbox_text']; ?>
						</label>
					</div>
					<button id="payButton" type="submit" class="donat-block__submit-btn green-hover icon-slide-hover-btn green-bg">
						<span class="btn-inner"></span>
						<span class="btn-text"><?php echo $form_text['submit_text']; ?></span>
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g clip-path="url(#clip0_86582_72)">
								<path d="M5 12H19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M13 18L19 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path d="M13 6L19 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<defs>
								<clipPath id="clip0_86582_72">
									<rect width="24" height="24" fill="white" />
								</clipPath>
							</defs>
						</svg>
					</button>
				</form>
			</div>
		</div>
	</div>
</section>
