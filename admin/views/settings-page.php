<div class="wrap lcl-settings">
	<h1><?php echo esc_html__( 'Login Customizer Lite', 'login-customizer-lite' ); ?></h1>
	<form method="post" action="options.php">
		<?php settings_fields( 'lcl_settings_group' ); ?>
		<?php $settings = get_option( 'lcl_settings', [] ); ?>

		<table class="form-table">
			<tr>
				<th scope="row"><?php esc_html_e( 'Logo Image', 'login-customizer-lite' ); ?></th>
				<td>
					<input type="text" id="lcl_logo" name="lcl_settings[logo]" value="<?php echo esc_attr( $settings['logo'] ?? '' ); ?>" class="regular-text" />
					<button type="button" class="button lcl-upload-btn"><?php esc_html_e( 'Upload', 'login-customizer-lite' ); ?></button>
				</td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Background Image', 'login-customizer-lite' ); ?></th>
				<td>
					<input type="text" id="lcl_bg_image" name="lcl_settings[bg_image]" value="<?php echo esc_attr( $settings['bg_image'] ?? '' ); ?>" class="regular-text" />
					<button type="button" class="button lcl-upload-btn"><?php esc_html_e( 'Upload', 'login-customizer-lite' ); ?></button>
				</td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Background Color', 'login-customizer-lite' ); ?></th>
				<td><input type="text" class="lcl-color-field" name="lcl_settings[bg_color]" value="<?php echo esc_attr( $settings['bg_color'] ?? '#ffffff' ); ?>" /></td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Form Background Color', 'login-customizer-lite' ); ?></th>
				<td><input type="text" class="lcl-color-field" name="lcl_settings[form_bg_color]" value="<?php echo esc_attr( $settings['form_bg_color'] ?? '#ffffff' ); ?>" /></td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Form Text Color', 'login-customizer-lite' ); ?></th>
				<td><input type="text" class="lcl-color-field" name="lcl_settings[form_text_color]" value="<?php echo esc_attr( $settings['form_text_color'] ?? '#000000' ); ?>" /></td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Button Color', 'login-customizer-lite' ); ?></th>
				<td><input type="text" class="lcl-color-field" name="lcl_settings[btn_color]" value="<?php echo esc_attr( $settings['btn_color'] ?? '#2271b1' ); ?>" /></td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Hide "Remember Me"', 'login-customizer-lite' ); ?></th>
				<td><label><input type="checkbox" name="lcl_settings[hide_remember_me]" value="1" <?php checked( ! empty( $settings['hide_remember_me'] ) ); ?> /> <?php esc_html_e( 'Hide the Remember Me checkbox', 'login-customizer-lite' ); ?></label></td>
			</tr>

			<tr>
				<th><?php esc_html_e( 'Hide "Lost your password?" link', 'login-customizer-lite' ); ?></th>
				<td><label><input type="checkbox" name="lcl_settings[hide_lost_password]" value="1" <?php checked( ! empty( $settings['hide_lost_password'] ) ); ?> /> <?php esc_html_e( 'Hide the Lost Password link', 'login-customizer-lite' ); ?></label></td>
			</tr>
		</table>

		<?php submit_button( __( 'Save Settings', 'login-customizer-lite' ) ); ?>
	</form>
</div>
