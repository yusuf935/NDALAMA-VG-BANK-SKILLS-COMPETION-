<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ndalama Village Bank</title>
    <link rel="stylesheet" href="<?= base ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= base ?>/assets/css/dataTables.dataTables.min.css">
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
           gap: 10px;
            
        }
        .grid aside .menu a{
            border: 1px solid #ccc;
            text-decoration: none;
            color: #fff;
            padding: .7rem 6.2rem;
            border-radius: 6px;
            display: inline-block;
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
            color: #fff;
            text-align: center;
        }

        .logo{
            width: 12rem;
        }
.form h2{
    text-align: center;
    color: #fff;
}
        
    </style>
</head>
<body>
    <div class="grid">
        <aside>
            <div class="logo">
                <img src="../assets/img/ndalama_vbank_logo.png" alt="">
            </div>
            <div class="menu">
                <a href="<?= base ?>/treasure/dashboard.php" class="<?=$active?>">Home</a>
                <a href="<?= base ?>/treasure/members.php" class="<?=$active?>">Members</a>
                <a href="<?= base ?>/treasure/shares.php" class="<?=$active?>">Shares</a>
                <a href="<?= base ?>/treasure/loans.php" class="<?=$active?>">Loans</a>
                <a href="<?= base ?>/treasure/reports.php" class="<?=$active?>">Summary</a>
                <a href="<?= base ?>/logout.php">Logout</a>
            </div>
        </aside>
        <div class="main">
            