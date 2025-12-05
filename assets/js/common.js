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

function showSuccessPopup(message, callback) {
  Swal.fire({
    html: message,
    confirmButtonColor: '#29cb97'
  }).then(function () {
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
  }).then(function () {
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
  }).then(function () {
    if (typeof callback === 'function') {
      callback();
    }
  });
}

function showSomethingWrongPopup(callback) {
  showErrorPopup('Something wrong.', callback);
}

function showBotSuspicionPopup(callback) {
  showWarningPopup('Suspicious activity from your IP.<br />Please try later.', callback);
}
