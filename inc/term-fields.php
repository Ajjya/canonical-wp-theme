<?php
add_action( 'admin_enqueue_scripts', 'rudr_include_js' );
function rudr_include_js() {
  
  // I recommend to add additional conditions here
  // because we probably do not need the scripts on every admin page, right?
  
  // WordPress media uploader scripts
  if ( ! did_action( 'wp_enqueue_media' ) ) {
    wp_enqueue_media();
  }
  // our custom JS
  wp_enqueue_script( 
    'mishaupload', 
    get_stylesheet_directory_uri() . '/inc/js/author-uploader.js',
    array( 'jquery' )
  );
}

add_action( 'awesome_author_add_form_fields', 'rudr_add_term_fields' );

function rudr_add_term_fields( $taxonomy ) {
  ?>
   <p>Full description (position, speciality, expertise area, company, etc. ) of author that will appear on insight page put in description area</p>
<!--     <div class="form-field">
      <label for="rudr_text">Position</label>
      <input type="text" name="rudr_text" id="rudr_text" />
      <p>Author position and company go here.</p>
    </div>
     -->
    <div class="form-field">
      <label>Image Field</label>
      <a href="#" class="button rudr-upload">Upload image</a>
      <a href="#" class="rudr-remove" style="display:none">Remove image</a>
      <input type="hidden" name="rudr_img" value="">
    </div>
    <script type="text/javascript">
      jQuery( function( $ ){

        let numberOfTags = 0;
        let newNumberOfTags = 0;

        // when there are some terms are already created
        if( ! $( '#the-list' ).children( 'tr' ).first().hasClass( 'no-items' ) ) {
          numberOfTags = $( '#the-list' ).children( 'tr' ).length;
        }

        // after a term has been added via AJAX 
        $(document).ajaxComplete( function( event, xhr, settings ){

          newNumberOfTags = $( '#the-list' ).children('tr').length;
          if( parseInt( newNumberOfTags ) > parseInt( numberOfTags ) ) {
            // refresh the actual number of tags variable
            numberOfTags = newNumberOfTags;
        
            // empty custom fields right here
            $( '.rudr-remove' ).each( function(){
              // empty hidden field
              $(this).next().val('');
              // hide remove image button
              $(this).hide().prev().addClass( 'button' ).text( 'Upload image' );
            });
          }
        });
});
    </script>
  <?php
}

add_action( 'awesome_author_edit_form_fields', 'rudr_edit_term_fields', 10, 2 );
function rudr_edit_term_fields( $term, $taxonomy ) {

  // get meta data value
  // $text_field = get_term_meta( $term->term_id, 'rudr_text', true );
  $image_id = get_term_meta( $term->term_id, 'rudr_img', true );

  ?>
<!--   <tr class="form-field">
    <th><label for="rudr_text">Text Field</label></th>
    <td>
      <input name="rudr_text" id="rudr_text" type="text" value="<?php echo esc_attr( $text_field ) ?>" />
      <p class="description">Field description may go here.</p>
    </td>
  </tr> -->
  <tr class="form-field">
    <th>
      <label for="rudr_img">Image Field</label>
    </th>
    <td>
      <?php if( $image = wp_get_attachment_image_url( $image_id, 'medium' ) ) : ?>
        <a href="#" class="rudr-upload">
          <img src="<?php echo esc_url( $image ) ?>" />
        </a>
        <a href="#" class="rudr-remove">Remove image</a>
        <input type="hidden" name="rudr_img" value="<?php echo absint( $image_id ) ?>">
      <?php else : ?>
        <a href="#" class="button rudr-upload">Upload image</a>
        <a href="#" class="rudr-remove" style="display:none">Remove image</a>
        <input type="hidden" name="rudr_img" value="">
      <?php endif; ?>
    </td>
  </tr><?php
}

add_action( 'created_awesome_author', 'rudr_save_term_fields' );
add_action( 'edited_awesome_author', 'rudr_save_term_fields' );
function rudr_save_term_fields( $term_id ) {
  
  // update_term_meta(
  //   $term_id,
  //   'rudr_text',
  //   sanitize_text_field( $_POST[ 'rudr_text' ] )
  // );
  update_term_meta(
    $term_id,
    'rudr_img',
    absint( $_POST[ 'rudr_img' ] )
  );
  
}