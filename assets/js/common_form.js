"use strict";

  function getURLParameters(paramName) {
    var sURL = window.document.URL.toString();

    if (sURL.indexOf('?') > 0) {
      var arrParams = sURL.split('?');
      var arrURLParams = arrParams[1].split('&');
      var arrParamNames = new Array(arrURLParams.length);
      var arrParamValues = new Array(arrURLParams.length);
      var i = 0;

      for (i = 0; i < arrURLParams.length; i++) {
        var sParam = arrURLParams[i].split('=');
        arrParamNames[i] = sParam[0];
        if (sParam[1] != '') arrParamValues[i] = unescape(sParam[1]);
        else arrParamValues[i] = 'No Value';
      }

      for (i = 0; i < arrURLParams.length; i++) {
        if (arrParamNames[i] == paramName) {
          return arrParamValues[i];
        }
      }

      return undefined;
    }
  }

  function resetFileInput() {
    $('.file_name').each(function() {
      $(this).remove();
    });
    $('.file_err_mess').each(function() {
      $(this).remove();
    });
  }
  function resetValidationTips() {
    var $inputs = $('input[type="text"], input[type="number"], input[type="tel"], input[type="email"], input[type="password"], textarea');
    $inputs.removeClass('fe_error');
    $inputs.removeClass('fe_checked');
    $inputs.removeAttr('data-original-title').removeAttr('title');
    var $customInp = $('input[type="radio"], input[type="checkbox"], select, input[name="signature"], input[type="file"]');
    $customInp.parent().removeClass('fe_error');
    $customInp.parent().removeClass('fe_checked');
    $customInp.parent().removeAttr('data-original-title').removeAttr('title');
    $('.err_mes').each(function() {
      $(this).remove();
    });

  }

  function validateForm($form) {
    var isValid = true;
    var uplfiles = $form.find('.uplbtn');
    uplfiles.each(function() {
      if ($(this).parent().hasClass('fe_error')) {
        isValid = false;
      }
    });
    resetValidationTips();
   
    var inputs = $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="password"], textarea');
    var emails = $form.find('input[type="email"]');
    var numbers = $form.find('input[type="number"]');
    var phones = $form.find('input[type="tel"]');
    var radios = $form.find('input[type="radio"]');
    var checkinputs = $form.find('input[type="checkbox"]');
    var selects = $form.find('select');
    
   
    inputs.each(function() {
      var $input = $(this);
      if ($input.prop('required') && $input.val().trim() === '') {
        $input.removeClass('fe_checked');
        $input.addClass('fe_error');
        $input.attr('data-original-title', ln_vars.m_field_required).attr('title', ln_vars.m_field_required);
        $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
        isValid = false;
      } else{
        if (!$input.hasClass('fe_error')) {
          $input.addClass('fe_checked');
        }
      }
    });
    emails.each(function() {
      var $email = $(this);

      if ($email.val().trim() !== '' && $email.val().search(/^[^@]{2,}[@]{1}[^@]+[./]{1}[^@]+$/) === -1) {
        $email.removeClass('fe_checked');
        $email.addClass('fe_error');
        $email.attr('data-original-title', ln_vars.m_not_valid_email).attr('title', ln_vars.m_not_valid_email);
        $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (!$email.hasClass('fe_error')) {
          $email.addClass('fe_checked');
        }
      }
    });
    numbers.each(function() {
      var $number = $(this);
      var value = $number.val();
      var min = $number.prop('min');
      var max = $number.prop('max');

      if ($number.prop('required') && value.trim() === '') {
        $number.removeClass('fe_checked');
        $number.addClass('fe_error');
        $number.attr('data-original-title', ln_vars.m_not_valid_number).attr('title', ln_vars.m_not_valid_number);
        $(this).parent().append('<span class="err_mes">'+ $number.attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (value.trim() !== '' && value.search(/^-?[\d]+$/) === -1 && value.search(/^-?[\d]+[,\.]?[\d]+$/) === -1) {
          $number.removeClass('fe_checked');
          $number.addClass('fe_error');
          $number.attr('data-original-title', ln_vars.m_not_valid_number).attr('title', ln_vars.m_not_valid_number);
          $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
          isValid = false;
        } else if (min !== undefined && parseFloat(value) < parseFloat(min)) {
          $number.removeClass('fe_checked');
          $number.addClass('fe_error');
          $number.attr('data-original-title', ln_vars.m_min_val + min).attr('title', ln_vars.m_min_val + min);
          $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
          isValid = false;
        } else if (max !== undefined && parseFloat(value) > parseFloat(max)) {
          $number.removeClass('fe_checked');
          $number.addClass('fe_error');
          $number.attr('data-original-title', ln_vars.m_max_val + max).attr('title', ln_vars.m_max_val + max);
          $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
          isValid = false;
        } else {
          if (!$number.hasClass('fe_error')) {
            $number.addClass('fe_checked');
          }
        }
      }
    });
    phones.each(function() {
      var $phone = $(this);

      if ($phone.val().trim() !== '' && $phone.val().search(/^[)(\d\s+-]+$/) === -1) {
        $phone.removeClass('fe_checked');
        $phone.addClass('fe_error');
        $phone.attr('data-original-title', ln_vars.m_not_valid_val_only_digits).attr('title', ln_vars.m_not_valid_val_only_digits);
        $(this).parent().append('<span class="err_mes">'+ $(this).attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (!$phone.hasClass('fe_error')) {
          $phone.addClass('fe_checked');
        }
      }
    });
    checkinputs.each(function() {
      if ($(this).prop('required') && !$('input[name="' + this.name + '"]').is(':checked')) {
        $(this).parent().removeClass('fe_checked');
        $(this).parent().addClass('fe_error');
        $(this).parent().attr('data-original-title', ln_vars.m_check_required).attr('title', ln_vars.m_check_required);
        $(this).parent().append('<span class="err_mes">'+ $(this).parent().attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (!$(this).parent().hasClass('fe_error')) {
          $(this).parent().addClass('fe_checked');
        }
      }
    });
    radios.each(function() {
      if ($(this).prop('required') && !$('input[name="' + this.name + '"]').is(':checked')) {
        $(this).parent().removeClass('fe_checked');
        $(this).parent().addClass('fe_error');
        $(this).parent().attr('data-original-title', ln_vars.m_field_required).attr('title', ln_vars.m_field_required);
        $(this).parent().append('<span class="err_mes">'+ $(this).parent().attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (!$(this).parent().hasClass('fe_error')) {
          $(this).parent().addClass('fe_checked');
        }
      }
    });
    selects.each(function() {
      var $select = $(this);
   
      if ($select.prop('required') && $select.find('option:selected') && $select.find('option:selected').val() == '') {
        $select.parent().removeClass('fe_checked');
        $select.parent().addClass('fe_error');
        $select.parent().attr('data-original-title', ln_vars.m_field_required).attr('title', ln_vars.m_field_required);
        $(this).parent().append('<span class="err_mes">'+ $(this).parent().attr('data-original-title') +'</span>');
        isValid = false;
      } else {
        if (!$select.parent().hasClass('fe_error')) {
          $select.parent().addClass('fe_checked');
        }
      }
    });
    return isValid;
  }

  function validateCheckBox($checkinput) {
    $checkinput.parent().removeClass('fe_error');
    $checkinput.parent().removeClass('fe_checked');
    $checkinput.parent().removeAttr('data-original-title').removeAttr('title');
    $checkinput.parent().find('.err_mes').remove();
    var isValid = true;
    if ($(this).prop('required') && !$checkinput.is(':checked')) {
      $checkinput.parent().removeClass('fe_checked');
      $checkinput.parent().addClass('fe_error');
      $checkinput.parent().attr('data-original-title', ln_vars.m_field_required).attr('title', ln_vars.m_field_required);
      $checkinput.parent().append('<span class="err_mes">'+ $checkinput.parent().attr('data-original-title') +'</span>');
      isValid = false;
    } else {
      if (!$checkinput.parent().hasClass('fe_error')) {
        $checkinput.parent().addClass('fe_checked');
      }
    }
    return isValid;
  }
  function validateFile($uplbtn, file) {

    const limitSize = 2147483648;
    let fileType = file.type;
    console.log();
    let match = [
      'application/pdf',
      'image/png',
      'image/jpeg',
      'application/msword',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
      'application/vnd.ms-excel',
      'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      'text/plain',
      'application/zip'
    ];

    $uplbtn.parent().removeClass('fe_error');
    $uplbtn.parent().removeClass('fe_checked');
    $uplbtn.parent().find('.file_err_mes').remove();
    var isValid = true;
    let err_file_mess = '';
    if (file.size > limitSize) {
      isValid = false;
      err_file_mess += ln_vars.m_max_file_size;
    }
    if(!(fileType == match[0] ||
          fileType == match[1] ||
          fileType == match[2] ||
          fileType == match[3] ||
          fileType == match[4] ||
          fileType == match[5] ||
          fileType == match[6] ||
          fileType == match[7] ||
          fileType == match[8] ) 
    ) {
      isValid = false;
      err_file_mess += ln_vars.m_files_format;
    }
    if (isValid) {
      $uplbtn.parent().addClass('fe_checked');
      $uplbtn.parent().append(`<div class="file_name">${file.name}<a class="del_btn" title="remove file" href="" id="remove_file">x</a></div>`);

    } else{
      $uplbtn.parent().removeClass('fe_checked');
      $uplbtn.parent().addClass('fe_error');
      $uplbtn.parent().append('<span class="file_err_mes">'+ err_file_mess +'</span>');
      isValid = false;
    }
    return isValid;

  }
  function validateRequired($input) {
    $input.removeClass('fe_error');
    $input.removeClass('fe_checked');
    $input.removeAttr('data-original-title').removeAttr('title');
    $input.parent().find('.err_mes').remove();
    var isValid = true;
    if ($input.prop('required') && $input.val().trim() === '') {
      $input.removeClass('fe_checked');
      $input.addClass('fe_error');
      $input.attr('data-original-title', ln_vars.m_val_required).attr('title', ln_vars.m_val_required);
      $input.parent().append('<span class="err_mes">'+ $input.attr('data-original-title') +'</span>');
      isValid = false;
    } else { 
      $input.addClass('fe_checked');
    }
    return isValid;
  }
  function validateEmail($email) {
    $email.removeClass('fe_error');
    $email.removeClass('fe_checked');
    $email.removeAttr('data-original-title').removeAttr('title');
    $email.parent().find('.err_mes').remove();
    var isValid = true;
    if ($email.prop('required') && $email.val().trim() === '') {
      $email.removeClass('fe_checked');
      $email.addClass('fe_error');
      $email.attr('data-original-title', ln_vars.m_not_valid_email).attr('title', ln_vars.m_not_valid_email);
      $email.parent().append('<span class="err_mes">'+ $email.attr('data-original-title') +'</span>');
      isValid = false;
    } else if ($email.val().trim() !== '' && $email.val().search(/^[^@]{2,}[@]{1}[^@]+[./]{1}[^@]+$/) === -1) {
      $email.removeClass('fe_checked');
      $email.addClass('fe_error');
      $email.attr('data-original-title', ln_vars.m_not_valid_email).attr('title', ln_vars.m_not_valid_email);
      $email.parent().append('<span class="err_mes">'+ $email.attr('data-original-title') +'</span>');
      isValid = false;
    } else { 
      $email.addClass('fe_checked');
    }
    return isValid;
  }
  function validatePhone($phone) {
    $phone.removeClass('fe_error');
    $phone.removeClass('fe_checked');
    $phone.removeAttr('data-original-title').removeAttr('title');
    $phone.parent().find('.err_mes').remove();
    var isValid = true;
    if ($phone.prop('required') && $phone.val().trim() === '') {
      $phone.removeClass('fe_checked');
      $phone.addClass('fe_error');
      $phone.attr('data-original-title', ln_vars.m_not_valid_phone).attr('title', ln_vars.m_not_valid_phone);
      $phone.parent().append('<span class="err_mes">'+ $phone.attr('data-original-title') +'</span>');
      isValid = false;
    } else if ($phone.val().trim() !== '' && $phone.val().search(/^[)(\d\s+-]+$/) === -1) {
      $phone.removeClass('fe_checked');
      $phone.addClass('fe_error');
      $phone.attr('data-original-title', ln_vars.m_not_valid_phone_only_digits).attr('title', ln_vars.m_not_valid_phone_only_digits);
      $phone.parent().append('<span class="err_mes">'+ $phone.attr('data-original-title') +'</span>');
      isValid = false;
    } else {
      $phone.addClass('fe_checked');
    }
    return isValid;
  }
  function validateFormPasswords($form) {
    resetValidationTips();
    var passwords = $form.find('input[type="password"]');
    var isValid = true;
    passwords.each(function() {
      var $password = $(this);

      if ($password.val().trim() !== '' && $password.val().search(/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/) === -1) {
        $password.addClass('fe_error');
        $password.attr('data-original-title', ln_vars.m_password_format).attr('title', ln_vars.m_password_format);
        isValid = false;
      }
    });
    return isValid;
  }

  function validateFormPasswordsEquality(curPasswdSel, confPasswdSel) {
    resetValidationTips();
    var curPasswd = $(curPasswdSel);
    var confPasswd = $(confPasswdSel);
    var isValid = true;

    if (curPasswd.val().trim() !== '' && curPasswd.val().trim() !== confPasswd.val().trim()) {
      curPasswd.addClass('fe_error');
      confPasswd.addClass('fe_error');
      curPasswd.attr('data-original-title', ln_vars.m_not_eq_pass).attr('title', ln_vars.m_not_eq_pass);
      confPasswd.attr('data-original-title', ln_vars.m_not_eq_pass).attr('title', ln_vars.m_not_eq_pass);
      isValid = false;
    }

    return isValid;
  }

  function showSuccessPopup(message, callback) {
    Swal.fire({
      html: message,
      confirmButtonColor: '#29cb97'
    }).then(function() {
      if (typeof callback === 'function') {
        callback();
      }
    });
  }

  function showWarningPopup(message, callback) {
    Swal.fire({
      icon: 'warning',
      html: message,
      confirmButtonColor: '#ff8033'
    }).then(function() {
      if (typeof callback === 'function') {
        callback();
      }
    });
  }

  function showErrorPopup(message, callback) {
    Swal.fire({
      icon: 'error',
      html: message,
      confirmButtonColor: '#f32f2f'
    }).then(function() {
      if (typeof callback === 'function') {
        callback();
      }
    });
  }

  function showSomethingWrongPopup(callback) {
    showErrorPopup(ln_vars.m_smthg_wrong, callback);
  }

  function showBotSuspicionPopup(callback) {
    showWarningPopup(ln_vars.m_bot_suspect, callback);
  } 


