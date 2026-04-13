<html>
    <head>
        	<link rel="stylesheet" href="<?php $_SERVER['DOCUMENT_ROOT'] ?>/boots.css">
        	
   <style>

.video-container {
  position: relative;
  width: 100%;
  height: 500px; /* Or 100vh for full screen */
  overflow: hidden; /* Hides video parts that exceed the container size */
}

.background-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover; /* Acts like background-size: cover */
  z-index: -1; /* Places the video behind the content */
}

.content {
  position: relative;
  z-index: 1; /* Ensures content is on top */
  color: white;
  text-align: center;
}


</style>

   
    </head>
    <body>



<!--
<video width="100%" height="340" controls>
<source src="videolar/1.mp4" type="video/mp4">
<source src="videolar/1.ogg" type="video/ogg">
Tarayıcınız bu özelliği desteklemiyor.
</video>
-->




<div class="video-container">
  <!-- The Video -->
  <video autoplay muted loop playsinline class="background-video">
    <source src="videolar/2.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Overlay Content -->
  <div class="content">
    <h1>Dışarıya Kapalı, Güvene Açık</h1>
    <p>Huzur İçeride, Gürültü Dışarıda...</p>
  </div>
</div>











</body>
</html>