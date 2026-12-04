<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><?php if ( ! empty( $model['license_visible'] ) ) : ?>
	<section class="gachireai-section" id="gachireai-section-license">
		<header class="gachireai-section__header">
			<h2 class="gachireai-section__title"><?php echo wp_kses_post( $model['license_title'] ?? '' ); ?></h2>
			<p class="gachireai-section__desc gachireai-section__desc--preline"><?php echo wp_kses_post( $model['license_intro'] ?? '' ); ?></p>
		</header>
		<div class="gachireai-section__main">
			<form method="post" action="<?php echo wp_kses_post( $model['license_form_action'] ?? '' ); ?>">
				<?php if ( ! empty( $model['license_hidden_fields'] ) ) : ?>
					<?php foreach ( $model['license_hidden_fields'] as $hidden ) : ?>
						<input type="hidden" name="<?php echo wp_kses_post( $hidden['name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $hidden['value'] ?? '' ); ?>">
					<?php endforeach; ?>
				<?php endif; ?>
				<div class="gachireai-block">
					<div class="gachireai-block__main">
						<table class="form-table" role="presentation">
							<tr class="gachireai-field">
								<th scope="row"><label for="gachireai-license-key"><?php echo wp_kses_post( $model['license_id_label'] ?? '' ); ?></label></th>
								<td>
									<input type="text" id="gachireai-license-key" name="<?php echo wp_kses_post( $model['license_key_name'] ?? '' ); ?>" value="<?php echo wp_kses_post( $model['license_key_value'] ?? '' ); ?>" class="gachireai-license-id">
								</td>
							</tr>
						</table>
					</div>
					<div class="gachireai-block__footer">
						<div class="gachireai-block__actions">
							<button type="submit" class="button button-primary"><?php echo wp_kses_post( $model['license_submit_label'] ?? '' ); ?></button>
							<span class="gachireai-license-status"><?php echo wp_kses_post( $model['license_status'] ?? '' ); ?></span>
							<?php if ( ! empty( $model['license_status_note'] ) ) : ?><span class="gachireai-license-status-note gachireai-license-status-note--<?php echo wp_kses_post( $model['license_status_note_level'] ?? '' ); ?>"><?php echo wp_kses_post( $model['license_status_note'] ); ?></span><?php endif; ?>
						</div>
						<div class="gachireai-block__messages">
							<?php if ( ! empty( $model['license_messages'] ) ) : ?>
								<?php foreach ( $model['license_messages'] as $msg ) : ?>
									<div class="notice inline notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p class="gachireai-notice--preline"><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</form>
		</div>
	</section>
<?php endif; ?>
