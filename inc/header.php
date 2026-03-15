<?php

$total_members = $conn->prepare("SELECT COUNT(*) FROM members");
$total_members->execute();
$total_members->store_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ndalama Village Bank</title>
    <link rel="stylesheet" href="<?= base ?>/assets/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="<?= base ?>/assets/css/bootstrap.min.css">
    <style>
        body{
            margin: 0;
        }
        .grid{
            display: grid;
            grid-template-columns: 300px 1fr;
        }
        .grid .logo {
            padding: 10px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fff;
            margin: 20px;
            border-radius: 6px;

        }
        .grid .logo img{
            width: 130px;
        }
        .grid aside{
            background: #2f43cf;
            height: 100vh;
        }
        .grid aside .menu{
           display: flex;
           align-items: center;
           justify-content: center;
           flex-direction: column;
            
        }
        .grid aside .menu a{
            border: 1px solid #ccc;
            text-decoration: none;
            color: #fff;
            padding: .7rem 6.2rem;
            border-radius: 6px;
        }
        .grid aside .menu a:hover{
            background: #fff;
            color: #000;
        }
        .grid .main{
            padding: 10px;
        }
        .grid .main .box-grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, 30rem);
            gap: 20px;
        }
        .grid .main .box{
            padding: 10px;
            background: #2f43cf;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="grid">
        <aside>
            <div class="logo">
                <img src="<?= base ?>/assets/img/ndalama_vbank_logo.png" class="rounded" alt="">
            </div>
            <div class="menu">
                <a href="<?=base?>" class="mt-2">Summary</a><br>
                <a href="<?=base?>/login.php" class="mt-2">login</a>
            </div>
        </aside>
        <div class="main">

            
