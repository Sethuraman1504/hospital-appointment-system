function validateRegister() {
    let pass = document.getElementById("password").value;
    let confirmPass = document.getElementById("confirmPassword").value;
  
    if (pass !== confirmPass) {
      alert("Passwords do not match!");
      return false;
    }
    return true;
  }
  
  function validateLogin() {
    let user = document.getElementById("loginUsername").value;
    let pass = document.getElementById("loginPassword").value;
  
    if (user === "" || pass === "") {
      alert("All fields are required!");
      return false;
    }
    return true;
  }

  
  