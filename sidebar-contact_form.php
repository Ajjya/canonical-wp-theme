<div class="form_wrap">
  <p>Kindly fill in the form below and one of our representatives will get in touch as soon as possible.</p>
  <form id="contact__form" class="contact__form" method="post" action="" enctype="multipart/form-data">
    <input type="hidden" name="action" value="send_contact_message" />
    <input type="hidden" name="source" value="<?php the_title(); ?>" />
    <input type="hidden" name="nonce_code" value="<?php echo wp_create_nonce('pvr_nonce'); ?>" />

    <div class="input_wrap pos_rel" data-aos="fade-up">
       <label for="email">Full Name</label>
      <input type="text" name="fullname" id="fullname" placeholder="Full Name" fe-name="<?php esc_html_e( 'Full Name', 'awesomegroup' ); ?>"  value="" maxlength="64" title="<?php esc_html_e( 'only letters', 'awesomegroup' ); ?>" required />
    </div>
    <div class="input_wrap pos_rel" data-aos="fade-up">
      <label for="email">Email</label>
      <input type="email" name="email" id="ltf_email" placeholder="name@email.com" fe-name="Email" value="" maxlength="64" title="<?php esc_html_e( 'wrong emai letters', 'awesomegroup' ); ?>"  required />
    </div>
    <div class="input_wrap pos_rel" data-aos="fade-up">
      <label for="phone">Contact number</label>
      <input type="tel" name="phone" id="phone" placeholder="+0 000 000 000" fe-name="<?php esc_html_e( 'Contact number', 'awesomegroup' ); ?>" value="" maxlength="64" />
    </div>
    

    <div class="textara_wrap pos_rel" data-aos="fade-up">
      <label for="message">Message</label>
      <textarea name="message" id="ltf_message" placeholder="<?php esc_html_e( 'Your Message', 'awesomegroup' ); ?>" fe-name="<?php esc_html_e( 'Your Message', 'awesomegroup' ); ?>" ></textarea>
    </div>
    <div class="pos_rel submit_btn_wrap" data-aos="fade-up">
      <input id="submit-contact-form" type="submit" value="<?php esc_html_e( 'Submit', 'awesomegroup' ); ?>" class="btn_submin btn" />
    </div>
  </form>
</div>

