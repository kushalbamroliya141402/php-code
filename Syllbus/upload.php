<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['fileToUpload'])) {
        $file = $_FILES['fileToUpload'];

        if ($file['error'] === UPLOAD_ERR_OK) {
            $fileName = htmlspecialchars($file['name']);
            echo "File uploaded successfully: " . $fileName;
        } else {
            echo "Error uploading file. Error code: " . $file['error'];
        }
    } else {
        echo "No file was uploaded.";
    }
} else {
    echo "Please upload a file using the form.";
}
?>
