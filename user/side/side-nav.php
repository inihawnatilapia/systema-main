<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">User Dashboard
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<i class="fa fa-user" aria-hidden="true"></i>
	</header>
	<div class="body">
		<nav class="side-bar">
			<div class="user-p">
				<img src="../img/user.jpg">
				<h4><?php echo htmlspecialchars($_SESSION['username'] ?? 'user'); ?></h4>
			</div>
			<ul id="navList">
				<li>
					<a href="../index.php">
						<i class="fa fa-home" aria-hidden="true"></i>
						<span>Home</span>
					</a>
				</li>
				<li>
					<a href="schedule-user.php">
						<i class="fa fa-clock-o" aria-hidden="true"></i>
						<span>Schedule</span>
					</a>
				</li>
				<li>
					<a href="../user/user_calendar.php">
						<i class="fa fa-calendar" aria-hidden="true"></i>
						<span>Calendar</span>
					</a>
				</li>
				<li>
					<a href="../logout.php">
						<i class="fa fa-power-off" aria-hidden="true"></i>
						<span>Logout</span>
					</a>
				</li>
			</ul>
		</nav>
		<section class="section-1">

		</section>