<div class="wrap wehf-settings">
	<h1><?php esc_html_e( 'Events & Automation', 'woocommerce-event-hooks-framework' ); ?></h1>
	<p class="description"><?php esc_html_e( 'Configure event-driven handlers for WooCommerce order hooks.', 'woocommerce-event-hooks-framework' ); ?></p>

	<form method="post" action="options.php">
		<?php settings_fields( \WEHF\Admin\Admin_Settings::OPTION_GROUP ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="wehf_threshold"><?php esc_html_e( 'High value threshold', 'woocommerce-event-hooks-framework' ); ?></label></th>
				<td>
					<input id="wehf_threshold" name="wehf_settings[high_value_threshold]" type="number" min="0" step="0.01" value="<?php echo esc_attr( $settings['high_value_threshold'] ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wehf_webhook_url"><?php esc_html_e( 'Webhook URL', 'woocommerce-event-hooks-framework' ); ?></label></th>
				<td>
					<input id="wehf_webhook_url" name="wehf_settings[webhook_url]" type="url" class="regular-text" value="<?php echo esc_attr( $settings['webhook_url'] ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="wehf_webhook_secret"><?php esc_html_e( 'Webhook secret', 'woocommerce-event-hooks-framework' ); ?></label></th>
				<td>
					<input id="wehf_webhook_secret" name="wehf_settings[webhook_secret]" type="text" class="regular-text" value="<?php echo esc_attr( $settings['webhook_secret'] ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Notify admin on high value order (email)', 'woocommerce-event-hooks-framework' ); ?></th>
				<td>
					<label>
						<input name="wehf_settings[email_high_value]" type="checkbox" <?php checked( ! empty( $settings['email_high_value'] ) ); ?> />
						<?php esc_html_e( 'Enabled', 'woocommerce-event-hooks-framework' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Send webhook on every completed order', 'woocommerce-event-hooks-framework' ); ?></th>
				<td>
					<label>
						<input name="wehf_settings[webhook_completed]" type="checkbox" <?php checked( ! empty( $settings['webhook_completed'] ) ); ?> />
						<?php esc_html_e( 'Enabled', 'woocommerce-event-hooks-framework' ); ?>
					</label>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
