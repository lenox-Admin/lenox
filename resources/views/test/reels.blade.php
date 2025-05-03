<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reel Viewer</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background: #f5f5f5;
      }
      .reel-container {
        max-width: 500px;
        margin: 20px auto;
        background: white;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }
      .reel-container iframe {
        width: 100%;
        height: 600px;
        border: none;
      }
    </style>
  </head>
  <body>
    <h1>Reel Viewer</h1>
 
    <!-- Instagram Reel -->
    <div class="reel-container">
      <blockquote
        class="instagram-media"
        data-instgrm-permalink="https://www.instagram.com/reel/DJL-XTTSorw/?utm_source=ig_web_copy_link"
        data-instgrm-version="14"
        style="width: 100%"
      ></blockquote>
    </div>
 
    <!-- TikTok Reel -->
    <div class="reel-container">
      <blockquote
        class="tiktok-embed"
        cite="https://www.tiktok.com/@scout2015/video/7498852985586355487?is_from_webapp=1"
        data-video-id="YOUR_VIDEO_ID_HERE"
        style="width: 100%; height: 600px"
      >
        <section></section>
      </blockquote>
    </div>
 
    <!-- Instagram Embed Script -->
    <script async src="https://www.instagram.com/embed.js"></script>
 
    <!-- TikTok Embed Script -->
    <script async src="https://www.tiktok.com/embed.js"></script>
  </body>
</html>