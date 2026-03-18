<?php
/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
error_reporting(0);
get_header(); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="Content-Style-Type" content="text/css" />
<link href="style.css" rel="stylesheet" type="text/css" />
</head>

<body>
	<div id="main">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="page-404">
						<h2>Oops!</h2>
						<h5>404 error - not found.</h5>
						<a href="<?php echo LINK_URL;?>">Home</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>

<style>

* { 
	margin:0;
	padding:0;
}
html, body { 
	height:100%;
}
body { 
	background:#ffffff;
	font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
	font-size:100%; 
	line-height:1em;
	color:#afa196;
}

img {
	border:0; 
	vertical-align:top; 
	text-align:left;
}

ul, ol { 
	list-style:none;
}


.wrapper { 
	width:100%;
	overflow:hidden;
}

.page-404 {
	margin-top: 50px;
	background-color: #f8f8f8;
	text-align: center;
	padding: 60px 0;
}

.page-404 h2 {
	font-weight: 700;
	font-size: 60px;
	color: #2d2d2d;
	margin: 0 0 20px;
	padding: 0;
}

.page-404 h5 {
	font-weight: 700;
	font-size: 30px;
	color: #404040;
	margin-bottom: 40px;
}

.page-404 a {
	background-color: #ea7b23;
	color: #ffffff;
	padding: 0 75px;
	line-height: 60px;
	display: inline-block;
	cursor: pointer;
	font-weight: 700;
	font-size: 30px;
	text-decoration: none;
	border-radius: 5px;
	transition: ease-in-out .4s;
}

.page-404 a:hover {
	background-color: #ec971f;
}

@media screen and (max-width: 767px) {
	.page-404 {
		padding: 30px 0;
	}
	.page-404 h2 {
		font-size: 30px;
		margin-bottom: 10px;
	}

	.page-404 h5 {
		font-size: 20px;
		margin-bottom: 20px;
	}

	.page-404 a {
		font-size: 20px;
		line-height: 35px;
		padding: 0 20px;
	}
}


/*==========================================*/

</style>
<?php
//get_sidebar( 'content' );
//get_sidebar();
get_footer();
