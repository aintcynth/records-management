<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap-4.3.1-dist\css\bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="CSS/style.css">
    <link rel="icon" href="IMG/PNG/tesda_logo.png" type="image/png">
    <title>Documents Tracking System</title>
    <style>
/* Loading Overlay Configuration */
.loading-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.95);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  z-index: 10;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s ease-in-out;
}

/* State toggle rule triggered via Javascript */
.loginbox.is-loading .loading-overlay {
  opacity: 1;
  pointer-events: auto;
}
</style>
  </head>
  
  
  <body>
    <div class="login-wrap">
      <div class="loginbox" id="loginCard">
        <img src="IMG/PNG/tesda_logo.png" class="avatar" alt="">

        <div class="text-center">
          <h5 class="mb-3 mt-3">Documents Tracking System</h5>
          <p class="text-muted mb-4" style="margin-top:-4px;">TESDA Cagayan Provincial Office - Region II</p>
        </div>

        <!-- Smooth Loading Screen Overlay Container -->
        <div class="loading-overlay" id="loadingOverlay">
          <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <h5 class="text-primary font-weight-bold mt-3 mb-1">Signing In</h5>
          <p class="text-muted small">Verifying credentials, please wait...</p>
        </div>

        <form action="login.php" method="post" id="loginForm">
          <div class="form-group">
            <label class="sr-only" for="username">Username</label>
            <input id="username" name="username" type="text" class="form-control" placeholder="Username" autocomplete="username" required>
          </div>

          <div class="form-group">
            <label class="sr-only" for="password">Password</label>
            <input id="password" name="password" type="password" class="form-control" placeholder="Password" autocomplete="current-password" required>
          </div>

          <?php if (isset($_GET['error'])): ?>
            <div class="text-center mb-2" style="color:red;">
              <?php
                $err = $_GET['error'];
                if ($err === 'invalidlogin') echo 'Invalid username or password.';
                else if ($err === 'emptyfields') echo 'Please enter username and password.';
                else if ($err === 'unauthorized') echo 'Please login to continue.';
                else if ($err === 'sqlerror') echo 'Server error. Please try again.';
                else echo 'Login failed.';
              ?>
            </div>
          <?php endif; ?>

          <button type="submit" class="btn btn-primary btn-lg btn-block">Login</button>
        </form>

        <div class="text-center mt-3">
          <small>&copy; TESDA Cagayan Provincial Office - Region II 2019</small>
        </div>
      </div>
    </div>

  <script>
  document.getElementById('loginForm').addEventListener('submit', function(e) {
    // 1. Intercept standard submit flow to let the animation play out
    e.preventDefault();
    
    // 2. Add loading state framework rules over your loginbox element card
    document.getElementById('loginCard').classList.add('is-loading');
    
    // 3. Pause momentarily for a natural response flow, then push variables to production
    setTimeout(() => {
       this.submit(); 
    }, 1500); 
  });
</script>
  	

 
 

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="bootstrap-4.3.1-dist\js\bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>