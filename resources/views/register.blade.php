<!DOCTYPE html>
 <html lang="en">
 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="img/favicon.icon" rel="icon">
   <title>Php_Care|Sign Up</title>
 </head>
 <style>
    body {
  margin: 0;
  padding: 0;
  height: 1200px;
  background: url('img/blur-hospital.jpg');
  background-repeat: no-repeat !important;
  background-size: cover;
  font-family: sans-serif;
}

.box {
  position: absolute;
  top: 60%;
  left: 50%;
  height: 650px;
  transform: translate(-50%, -50%);
  width: 25rem;
  padding: 2.5rem;
  box-shadow: 0 14px 28px rgba(0,0,0,5), 
			0 10px 10px rgba(0,0,0,5);
  box-sizing: border-box;
  background: -webkit-linear-gradient(top, rgba(0, 0, 0, 3), rgba(2, 9, 42, 0.8), rgba(10, 132, 228, 0.8));
  margin-top: 30px;
  background-size: cover;
  border-radius: 0.625rem;
}

.box h2 {
  margin: 0 0 1.875rem;
  padding: 0;
  color: #fff;
  text-align: center;
}

.box .inputBox {
  position: relative;
}

.box .inputBox input {
  width: 100%;
  padding: 0.625rem 0;
  font-size: 1rem;
  color: #fff;
  letter-spacing: 0.062rem;
  margin-bottom: 80px;
  border: none;
  border-bottom: 0.065rem solid #fff;
  outline: none;
  background:transparent;
}

.box .inputBox label {
  position: absolute;
  top: 0;
  left: 0;
  padding: 0.625rem 0;
  font-size: 1rem;
  color: #fff;
  pointer-events: none;
  transition: 0.6s;
}

.box .inputBox input:focus ~ label,
.box .inputBox input:valid ~ label,
.box .inputBox input:not([value=""]) ~ label {
  top: -1.125rem;
  left: 0;
  color: #0a84e4;
  font-size: 1rem;
}

.box input[type="submit"] {
  border: none;
  outline: none;
  color: #fff;
  background-color: #03a9f4;
  padding: 0.625rem 1.25rem;
  cursor: pointer;
  border-radius: 0.312rem;
  font-size: 1.3rem;
  
}

.box input[type="submit"]:hover {
  background-color: black;
  transition: all 0.3s ease-in-out;

}

 </style>

 <body>
    
 <div class="box">
  <h2>Sign Up</h2>
  <form method="post" action="SignUp">
    @csrf
  <div class="inputBox">
      <input type="text" name="Username" required onkeyup="this.setAttribute('value', this.value);" value="">
      <label>Username</label>
    </div>
    <div class="inputBox">
      <input type="email" name="email" required onkeyup="this.setAttribute('value', this.value);" value="">
      <label>Email</label>
    </div>
    <div class="inputBox">
      <input type="password" name="password" required value=""
             onkeyup="this.setAttribute('value', this.value);"
             pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
             title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
      <label>Password</label>
      <div class="inputBox">
      <input type="password" name="confirmpassword" required value=""
             onkeyup="this.setAttribute('value', this.value);"
             pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
             title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
      <label>Confirm Password</label>
    <input type="submit" name="sign-up" value="Sign Up">
  </form>
  </div>
  
 </body>
 </html>