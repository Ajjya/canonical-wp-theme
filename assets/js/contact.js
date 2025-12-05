"use strict";

jQuery(document).ready(function ($) {
  function Contact(){
    this.$form = $('#contact__form');
    this.$submitBtn = $('#submit-contact-form');
    this.errors = [];
    const limitSize = 2147483648;


    this.init = function(){
      const self = this;

      self.$form.on('submit', function () {
        return false;
      });
      self.$form.find('input[type="email"]').on('input', function(){
        validateEmail($(this));
      });
      self.$form.find('input[type="tel"]').on('input', function(){
        validatePhone($(this));
      });
      self.$form.find('input[type="checkbox"]').on('click', function(){
        validateCheckBox($(this));
      });
      self.$form.find('input[name="fullname"]').on('input', function(){
        validateRequired($(this));
      });
      // self.$form.find('input[name="lastname"]').on('input', function(){
      //   validateRequired($(this));
      // });
      self.$form.find('select').on('change', function(){
        validateRequired($(this));
      });
       // Check exstention is allow
      self.$form.find('.uplbtn').on('change', function() {
        $('.file_name').each(function() {
          $(this).remove();
        });
        let file = this.files[0];
        if(validateFile($(this), file) == false){
          $(this).val('');
        };
      });
      self.$form.on('click', '#remove_file', function(event) {
        event.preventDefault();
        resetFileInput();
        $('.file_name').each(function() {
          $(this).remove();
        });
        self.$form.find('.uplbtn').val('');
        return false;
      });


      self.$submitBtn.on('click', function () {
        if (!validateForm(self.$form)) {
          showWarningPopup(ln_vars.m_before_send);
          return false;
        }

        grecaptcha.ready(function () {
          grecaptcha
            .execute(recaptchaPublic[0], {
              action: 'contact_message'
            })
            .then(function (token) {
              self.sendForm(token);
            });
        });



        return false;
      });
    }

    this.init();
  }

  Contact.prototype.sendForm = function(token){

    const self = this;

    if (!token) {
      return false;
    }

    var ajaxData = new FormData(self.$form.get(0));

    ajaxData.append('token', token);
    
    var ajax = new XMLHttpRequest();
    ajax.upload.addEventListener("progress", function(event){self.__progressHandler(event, self)}, false);
    ajax.addEventListener("load", function(event){self.__completeHandler(event, self)}, false);
    ajax.addEventListener("error", self.__errorHandler, false);
    ajax.addEventListener("abort", self.__abortHandler, false);
    ajax.open("POST", pvrAjax.url, true);

    showLoader();
    ajax.send(ajaxData);

  }

  Contact.prototype.__progressHandler = function(event, self){
    //_("loaded_n_total").innerHTML = "Uploaded "+event.loaded+" bytes of "+event.total;


    // var percent = (event.loaded / event.total) * 100;
    // if(document.getElementById("progressBar")){
    //   document.getElementById("progressBar").value = Math.round(percent);
    //   document.getElementById("status").innerHTML = Math.round(percent) + '%';
    // }
  }

  Contact.prototype.__completeHandler = function(event, self){
    
    self.$form.removeClass('is-uploading');
    hideLoader();

    var data = JSON.parse(event.target.responseText);
    // console.log(data);
    if (data && data.status === 'success') {
      self.$form.trigger('reset');
      resetValidationTips();
      resetFileInput();

      let message = "<div>" + ln_vars.m_send_with_error + "</div>";
      if(self.errors.length){
        for(let i in self.errors){
          message += "<p>" + self.errors[i] + "</p>";
        }

        showWarningPopup(message);

      } else {
        showSuccessPopup(ln_vars.m_success_send);
      }
    } else if (data && data.code === 'bot_suspicion') {
      showBotSuspicionPopup();
    } else {
      showSomethingWrongPopup();
    }
  }

  Contact.prototype.__errorHandler = function(event){
    showSomethingWrongPopup();
  }
  
  Contact.prototype.__abortHandler = function(event){
    showSomethingWrongPopup();
  }
  if($('#contact__form')){
    new Contact();
  }
});

