<nav class="navbar navbar-expand-lg bg-body-tertiary">
	  <div class="container-fluid">
	    <a class="navbar-brand" href="index.php">
	    	<img src="img/logo-solid-2-1.png" alt="logo">
	    </a>
	    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
	      <span class="navbar-toggler-icon"></span>
	    </button>
	    <div class="collapse navbar-collapse" id="navbarSupportedContent">
	      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
	        <li class="nav-item">
	          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
	        </li> 
	        <li class="nav-item">
	          <a class="nav-link" 
	             href="category.php">
	             Category</a>
	        </li>
	         <?php 
               if ($logged) {
	         ?>
	        <li class="nav-item dropdown">
	          <a class="nav-link dropdown-toggle" 
	             href="profile.php" 
	             role="button" 
	             data-bs-toggle="dropdown" 
	             aria-expanded="false">
	             <i class="fa fa-user" 
	                aria-hidden="true"></i> 
	            <?=$_SESSION['username']?>
	          </a>
	          <ul class="dropdown-menu">
				<li><a class="dropdown-item" 
	            	   href="./user/user.php">
	            	   profile</a></li>
	            <li><a class="dropdown-item" 
	            	   href="logout.php">
	            	   Logout</a></li>
	          </ul>
	        </li>
	        <?php 
               } else {
	         ?>
	         <li class="nav-item">
	          <a class="nav-link" href="login.php">Login | Signup</a>
	        </li>
	         <?php 
               }
	         ?>
	      </ul>
	      <form class="d-flex" 
	             role="search"
	             method="GET"
	             action="index.php">
	        <input class="form-control me-2" 
	               type="search"
	               name="search" 
	               placeholder="Search" 
	               aria-label="Search">

	        <button class="btn btn-outline-success" 
	                type="submit">
	                Search</button>
	      </form>
	    </div>
	  </div>
	</nav>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
	  <div class="container-fluid">
	    <a class="navbar-brand" href="index.php">
	    	<img src="img/logo-solid-2-1.png" alt="logo">
	    </a>
	    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
	      <span class="navbar-toggler-icon"></span>
	    </button>
		<div class="collapse navbar-collapse" id="navbarSupportedContent">
			<ul class="navbar-nav align-items-center flex-row gap-0 ms-auto">
			<li class="nav-item">
				<a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? ' active' : '' ?>" href="index.php">Home</a>
			</li>
			<li class="nav-separator">|</li>
			<li class="nav-item">
				<a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'category.php' ? ' active' : '' ?>" href="category.php">Category</a>
			</li>
			<li class="nav-separator">|</li>
			<?php if (isset($logged) && $logged): ?>
				<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" href="profile.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
					<i class="fa fa-user" aria-hidden="true"></i> 
					<?= htmlspecialchars($_SESSION['username']) ?>
				</a>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="./user/user.php">Profile</a></li>
					<li><a class="dropdown-item" href="logout.php">Logout</a></li>
				</ul>
				</li>
			<?php else: ?>
				<li class="nav-item">
				<a class="nav-link<?= basename($_SERVER['PHP_SELF']) == 'login.php' ? ' active' : '' ?>" href="login.php">Signin / Signup</a>
				</li>
			<?php endif; ?>
			</ul>
	<form class="d-flex" 
		role="search"
		method="GET"
		action="index.php">
	<input class="form-control me-2" 
			type="search"
			name="search" 
			placeholder="Search" 
			aria-label="Search">
	<button class="btn btn-outline-success" 
			type="submit">
			Search</button>
	</form>
	    </div>
	  </div>
	</nav>