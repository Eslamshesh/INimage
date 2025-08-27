<?php
$target_dir="upload/";
$images=[];
if(is_dir($target_dir)){
 $files=scandir($target_dir);
   foreach($files as $image){
    $filePath=$target_dir.$image;
if(in_array($image,['.','..']))continue;
if (is_file($filePath)&& @getimagesize($filePath)){
    $images[]=$image;
}

   } 
}
else{
    mkdir($target_dir,0755,true);//create if not exists 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Drive</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h1 { color: #333; }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .image-item {
            border: 1px solid #ddd;
            padding: 10px;
            width: 200px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .image-item img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
        .image-item p {
            margin: 10px 0 0;
            font-size: 0.9em;
            color: #555;
        }
        .download-btn {
            margin-top: 10px;
            padding: 8px 12px;
            background: #5cb85c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.9em;
        }
        .empty { color: #999; font-style: italic; }
        .upload-link { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>🖼️ Image Drive</h1>

    <?php if (empty($images)): ?>
        <p class="empty">No images uploaded yet.</p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $img): ?>
                <div class="image-item">
                    <img src="upload/<?= urlencode($img) ?>" alt="<?= htmlspecialchars($img) ?>">
                    <p><?= htmlspecialchars($img) ?></p>
                    <a class="download-btn" href="download.php?file=<?= urlencode($img) ?>">⬇️ Download</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="upload-link">
        <a href="uploadIMAGE.php">➕ Upload a New Image</a>
    </div>
</body>
</html>