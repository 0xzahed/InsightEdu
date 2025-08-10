(function(){const e=document.getElementById("otp");e&&e.addEventListener("input",n=>{let t=n.target.value.replace(/[^0-9]/g,"");t.length>6&&(t=t.substring(0,6)),n.target.value=t})})();
