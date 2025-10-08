<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>

<?php
// wirte a php program for print previous semester result using variables & constrants ;
$sub = array("Python", "Java", "C++");
$mark = array(50,84,63);
$PF = array("pass", "pass", "fail");
?>


<table class="table">
  <thead>
    <tr>
    <th scope="col">Subject</th>
    <th scope="col">Marks</th>
    <th scope="col">Pass/Fail</th>
    </tr>
  </thead>
  <tbody>

  <?php for($i=0; $i<=2; $i++):?>
    <tr>
      <th scope="row"><?= $sub[$i]?></th>
      <td><?= $mark[$i]?></td>
      <td><?= $PF[$i]?></td>
    </tr>
    <!-- <?= "<br>"?> -->
 <?php endfor;?>
  </tbody>
</table>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>

