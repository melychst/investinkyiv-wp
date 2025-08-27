<section class="form-section">
    <div class="container">
        <div class="form-wrap contacts-form">
            <?php $form_shortcode = get_field('contact_form_shortcode'); ?>
            <?php echo do_shortcode( $form_shortcode ); ?>
        </div>       
    </div>
</section>