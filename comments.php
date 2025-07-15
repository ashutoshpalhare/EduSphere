<?php
/**
 * The template for displaying comments.
 *
 * @package Trimurti
 */

if ( post_password_required() ) {
	return;
}
?>

<div class="comments-area" id="comments">

	<?php if ( have_comments() ) : ?>
		<h2 style="margin-bottom:1.5rem;">
			<?php
			$count = get_comments_number();
			printf(
				/* translators: %s: number of comments */
				esc_html( _n( '%s Comment', '%s Comments', $count, 'trimurti' ) ),
				esc_html( number_format_i18n( $count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php esc_html_e( 'Comments are closed.', 'trimurti' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'Leave a Comment', 'trimurti' ),
		'class_submit'       => 'submit btn btn-primary',
		'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Comment', 'trimurti' ) . '</label><textarea id="comment" name="comment" rows="6" required></textarea></p>',
	) );
	?>
</div>
