<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- テンプレートの値は呼び出し側でエスケープ済み
?><div class="gachireai-dialogue" data-gachireai-depends="article_type" data-gachireai-value="dialogue" hidden>
	<h3 class="gachireai-dialogue__title">対話型の設定</h3>
	<p class="description"><?php echo wp_kses_post( $model['dialogue_note'] ?? '' ); ?></p>
	<fieldset class="gachireai-dialogue__group">
		<legend class="gachireai-dialogue__legend">メンター（マイペルソナ）</legend>
		<p class="description">プロフィール画像をそのまま使用します（「サイト設定」タブの「サイト画像」で設定できます）。</p>
		<div class="gachireai-image">
			<div class="gachireai-image__preview">
				<?php if ( ! empty( $model['dialogue_mentor_image_url'] ) ) : ?>
					<img src="<?php echo wp_kses_post( $model['dialogue_mentor_image_url'] ); ?>" alt="">
				<?php endif; ?>
			</div>
		</div>
	</fieldset>
	<fieldset class="gachireai-dialogue__group"<?php echo wp_kses_post( ! empty( $model['dialogue_locked'] ) ? ' disabled' : '' ); ?>>
		<legend class="gachireai-dialogue__legend">メンティー（ターゲットペルソナから生成）</legend>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="gachireai-dialogue-mentee-name">名前</label></th>
				<td><input type="text" id="gachireai-dialogue-mentee-name" name="article[dialogue][mentee][name]" value="<?php echo wp_kses_post( $model['dialogue_mentee_name'] ?? '' ); ?>" class="regular-text" readonly></td>
			</tr>
			<tr>
				<th scope="row"><label for="gachireai-dialogue-mentee-gender">性別</label></th>
				<td><input type="text" id="gachireai-dialogue-mentee-gender" name="article[dialogue][mentee][gender]" value="<?php echo wp_kses_post( $model['dialogue_mentee_gender'] ?? '' ); ?>" class="regular-text" readonly></td>
			</tr>
			<tr>
				<th scope="row"><label for="gachireai-dialogue-mentee-age">年齢</label></th>
				<td><input type="text" id="gachireai-dialogue-mentee-age" name="article[dialogue][mentee][age]" value="<?php echo wp_kses_post( $model['dialogue_mentee_age'] ?? '' ); ?>" class="regular-text" readonly></td>
			</tr>
			<tr>
				<th scope="row"><label for="gachireai-dialogue-mentee-tone">口調</label></th>
				<td><input type="text" id="gachireai-dialogue-mentee-tone" name="article[dialogue][mentee][tone]" value="<?php echo wp_kses_post( $model['dialogue_mentee_tone'] ?? '' ); ?>" class="regular-text" readonly></td>
			</tr>
			<tr>
				<th scope="row">画像</th>
				<td>
					<div class="gachireai-image">
						<input type="hidden" name="article[dialogue][mentee][image]" value="<?php echo wp_kses_post( $model['dialogue_mentee_image_id'] ?? '' ); ?>" data-gachireai-image-input>
						<div class="gachireai-image__preview" data-gachireai-image-preview-box>
							<?php if ( ! empty( $model['dialogue_mentee_image_url'] ) ) : ?>
								<img src="<?php echo wp_kses_post( $model['dialogue_mentee_image_url'] ); ?>" alt="" data-gachireai-image-preview>
							<?php endif; ?>
						</div>
					</div>
				</td>
			</tr>
		</table>
		<p class="gachireai-image__actions">
			<button type="submit" class="button" name="gachireai_generate_dialogue_mentee" value="1"<?php echo wp_kses_post( ! empty( $model['dialogue_locked'] ) ? ' disabled' : '' ); ?> data-gachireai-ajax="<?php echo wp_kses_post( $model['dialogue_generate_mentee_action'] ?? '' ); ?>"><?php echo gachireai_render( 'admin/partials/button-icon', $model ); ?><?php echo wp_kses_post( $model['dialogue_generate_mentee_label'] ?? '' ); ?></button>
		</p>
		<?php if ( ! empty( $model['dialogue_messages'] ) ) : ?>
			<div class="gachireai-dialogue__messages">
				<?php foreach ( $model['dialogue_messages'] as $msg ) : ?>
					<div class="notice notice-<?php echo wp_kses_post( $msg['msg_type'] ?? '' ); ?>"><p><?php echo wp_kses_post( $msg['msg_text'] ?? '' ); ?></p></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</fieldset>
</div>
