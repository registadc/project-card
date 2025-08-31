<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <style>
 body {
      margin: 0;
      padding: 0;
      background-color: #fce4ec;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      padding-top: 30px;
    }
h2.title{
  text-align: center;
}
.container {
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      padding: 40px 30px;
      width: 420px;
      box-sizing: border-box;
    }

.form-container .title h2{
  text-align: center;
  margin-bottom: 20px;
  color: #c2185b;
}

.input-field {
  max-width: 380px;
  width: 100%;
  background-color: #f0f0f0;
  margin: 10px 0;
  height: 55px;
  border-radius: 55px;
  display: grid;
  grid-template-columns: 15% 85%;
  padding: 0 0.4rem;
  position: relative;
}

.input-field i {
  text-align: center;
  line-height: 55px;
  color: #acacac;
  transition: 0.5s;
  font-size: 1.1rem;
}

.input-field input {
  background: none;
  outline: none;
  border: none;
  line-height: 1;
  font-weight: 600;
  font-size: 1.1rem;
  color: #333;
}

.input-field input::placeholder {
  color: #aaa;
  font-weight: 500;
}


.input-box {
  max-width: 380px;
  width: 100%;
  height: 55px;
  background: #f0f0f0;
  border-radius: 55px;
  padding: 15px 20px;
  margin: 10px 0;
  box-sizing: border-box;
  grid-template-columns: 15% 85%;
  position: relative;
  
}

.form-container .title h2{
  text-align: center;
}

.btn{
 background-color: #c2185b;
 color: white;
 display: inline-block;
 margin: 0 auto;
 font-weight: 500;
 padding: 6px 12px;
 border: 1px solid #aaa;
 border-radius: 8px;
 transition: all 0.3s ease;
font-size: 14px;
text-decoration: none;
justify-content: center;
}

.btn:hover{
  background-color: white;
  color: #c2185b;
}




    </style>
</head>
<body>

    <div class="container">
        <div class="form-container">
             <form action="" method="POST" class="sign-up-form">
            <h2 class="title">Register</h2>
            <div class="input-field">
              <i class="fas fa-user"></i>
              <input type="text" name="nama" placeholder="Nama Lengkap" required/>
            </div>
            <div class="input-field">
              <i class="fas fa-envelope"></i>
              <input type="email" name="email" placeholder="Email" required/>
            </div>
            <div class="input-field">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" placeholder="Password" required/>
            </div>
             <div class="input-field">
              <i class="fas fa-calendar-days"></i>
              <input type="text" name="tgl_lahir" placeholder="Tanggal Lahir" required/>
            </div>

            <p>Sudah punya akun? <a href="login.php">Login</a></p>
    
          <div style="text-align: center;">
            <a href="login.php" class="btn">Simpan</a>
          </div>
          </form>
        </div>
    </div>
    
</body>
</html>