<?php
echo '<pre>';
print_r($_FILES);
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['upload'])){
    $target_dir="upload/";
    $imageName = isset($_POST['image_name']) ? trim($_POST['image_name']) : '';
    $file=$_FILES['image'] ?? null;
    $errors="";
    if(!$file || $file['error']!==UPLOAD_ERR_OK){
        $errors="Error uploading image";
    }
    else{
        $originalName=basename($file['name']);
        $fileTmpPath=$file['tmp_name'];
        $fileSize=$file['size'];
        $ext=strtolower(pathinfo($originalName,PATHINFO_EXTENSION));
        $fileWithoutExt=explode('.',$originalName);
        $allowedExt=['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if(!in_array($ext,$allowedExt)){
            $errors="Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
        }
        elseif(!getimagesize($fileTmpPath)){
            $errors="the file in not valid image";
            
        }
        elseif ($fileSize > 5 * 1024 * 1024) {
            $errors = "File size must be under 5MB.";
        }
        else{
            if(!empty($_POST['image_name'])){
                $image_name=$_POST['image_name'].".".$ext;
            }
            else{
                $image_name=uniqid().".".$ext;
                
            }
            $target_file=$target_dir.$image_name;
            if( !move_uploaded_file($fileTmpPath,$target_file)){
                $errors="failed to save file";
            }
            
        }
    }
 
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="file"] { width: 100%; padding: 8px; }
        button { padding: 10px 15px; background: #007cba; color: white; border: none; cursor: pointer; }
        .message { padding: 10px; background: #dff0d8; color: #3c763d; margin: 20px 0; border: 1px solid #d6e9c6; }
        .error { background: #f2dede; color: #a94442; }
    </style>
    <title>Document</title>
</head>
<body>
     <?php if (!empty($errors)): ?>
        <div class="message <?= strpos($errors, 'Failed') || strpos($errors, 'Error') ? 'error' : '' ?>">
            <?= htmlspecialchars($errors) ?>
        </div>
    <?php endif; ?>
    <form action="" method="post" enctype="multipart/form-data">
    <div class="form-group">
            <label for="image">Image File (JPG, PNG, GIF, WEBP)</label>
            <input type="file" name="image" id="image" accept="image/*" required>
        </div>

        <div class="form-group">
            <label for="image_name">Custom Name (Optional)</label>
            <input type="text" name="image_name" id="image_name" placeholder="my-picture" maxlength="100" required>
            <small>Leave empty to keep original name.</small>
        </div>

        <button type="submit" name="upload">Upload Image</button>
    </form>
        <p><a href="index.php">→ View All Images</a></p>
</body>
</html>