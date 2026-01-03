    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <meta name="description" content="">
        <meta name="author" content="">
        <link rel="icon" href="favicon.ico">
        <link rel="canonical" href="https://getbootstrap.com/docs/3.3/examples/navbar-fixed-top/">
        <title>Point of Sales</title>

        <!-- Bootstrap core CSS -->
        <link href="<?php echo base_url();?>/assets/css/bootstrap.min.css" rel="stylesheet">

        <!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
        <link href="<?php echo base_url();?>assets/css/ie10-viewport-bug-workaround.css" rel="stylesheet">

        <!-- Custom styles for this template -->
        <link href="<?php echo base_url();?>navbar-fixed-top.css" rel="stylesheet">

        <style>
    .navbar-default {
        background-color: #fc87a2ff !important;
        border-color: #f3b1c3 !important;
    }
    .navbar-default .navbar-brand,
    .navbar-default .navbar-nav > li > a {
        color: #fff !important;
    }
    .navbar-default .navbar-nav > li > a:hover,
    .navbar-default .navbar-nav > .open > a {
        background-color: #fda8bfff !important;
        color: #fff !important;
    }
    .navbar-default .navbar-toggle .icon-bar { background-color: white !important; }
    </style>


        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!--[if lt IE 9]>
        <script src="https://cdn.jsdelivr.net/npm/html5shiv@3.7.3/dist/html5shiv.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/respond.js@1.4.2/dest/respond.min.js"></script>
        <![endif]-->
    </head>

    <body>
        <!-- Fixed navbar -->
        <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#" style="font-weight: 800; font-size:20px;">Meichie Cosmetic</a>
            </div>
            <div id="navbar" class="navbar-collapse collapse">
            <ul class="nav navbar-nav">
                <li><?php echo anchor('Kategori','Kategori Barang');?></li>
                <li><?php echo anchor('barang','Data Barang');?></li>
                <li><?php echo anchor('operator','Operator Sistem');?></li>
                <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Transaksi<span class="caret"></span></a>
                <ul class="dropdown-menu">
                    <li><?php echo anchor('transaksi','Form Transaksi');?></li>
                    <li><?php echo anchor('transaksi/laporan','Laporan Transaksi');?></li>
                    <li><?php echo anchor('transaksi/Excel','Laporan Excel');?></li>
                    <li><?php echo anchor('transaksi/PDF','Laporan PDF');?></li>
                </ul>
                </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <li><?php echo anchor('auth/logout','Logout');?></li>
            </ul>
            </div><!--/.nav-collapse -->
        </div>
        </nav>

        <div class="container" style="padding-top: 70px;">
        <?php echo $contents;?>
        </div>

        <!-- Bootstrap core JavaScript
        ================================================== -->
        <!-- Placed at the end of the document so the pages load faster -->
        <script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
        <script src="<?= base_url('assets/js/bootstrap.min.js'); ?>"></script>
    </body>
    </html>
