// auth-verify-email.js
// Normalizes OTP input formatting for both verify-email variants.
(function(){
  const otp = document.getElementById('otp');
  if(!otp) return;
  otp.addEventListener('input', e => {
    let v = e.target.value.replace(/[^0-9]/g,'');
    if (v.length > 6) v = v.substring(0,6);
    e.target.value = v;
  });
})();
