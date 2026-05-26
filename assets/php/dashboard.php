<?php


include 'koneksi.php';

session_start();


$query = "SELECT * FROM projects";
$sql = mysqli_query($conn, $query);
$no = 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!--datatables--->
    <link rel="stylesheet" href="datatables/datatables.css">
    <script type="text/javascript" src="datatables/datatables.js"></script>

    <title>Document</title>
</head>
<body>
    
<!--Navbar-->

<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"> WELCOME
    </a>
  </div>
</nav>

<!--Akhir Navbar-->


    <!--Judul-->
    
        <div class="container">

            <h1 class="mt-4">Admin Table</h1>

            <figure>

                <blockquote class="blockquote">

                    <p>Contains data that has been stored in the database</p>

                </blockquote>

                <figcaption class="blockquote-footer">

                    <cite title="Source Title">Personal Proyek</cite>

                </figcaption>

            </figure>

                <a href="kelola.php" 
                    type="button" 
                    class="btn btn-primary mb-4"> 

                    <i class="bi bi-bookmark-plus"></i> 
                    Tambah Data
                </a>

        <?php

            if(isset($_SESSION['eksekusi'])):

        ?>

                <div class="alert alert-warning alert-dismissible fade show" role="alert">

                        <strong>

                                <?php

                                echo $_SESSION['eksekusi'];

                                ?>

                        </strong>

                        <button type="button" 
                            class="btn-close" 
                            data-bs-dismiss="alert" 
                            aria-label="Close">
                        </button>

                </div>
                        
                    <?php

                    session_destroy();
                    endif;

                    ?>

    <!-- Isi Field pada Tabel -->

        <div class="table-responsive mt-5">

            <table class="table align-middle table-bordered table-hover">

                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Proyek</th>
                        <th>Gambar</th>
                        <th>Link</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


            <tbody>

        <?php

            while($result = mysqli_fetch_assoc($sql)){

        ?>

    <!-- Id -->
            <tr class="text-center">

                <td>

                    <?php echo ++$no; ?>.

                </td>
    
    <!-- Nama -->

                <td>

                    <?php echo $result['Nama_Proyek']; ?>

                </td>

    <!-- Gambar -->

                <td>

                    <img src="../image/<?php echo $result['Gambar']; ?>" width="300px">

                </td>  

    <!-- Link -->

                <td>

                    <a href="<?php echo $result['Link']; ?>" 
                        target="_blank" 
                        style="text-decoration:none; color:black;">

                            <?php echo $result['Link']; ?>

                    </a>

                </td>

    <!-- Aksi dan Button -->

                <td>

                    <a href="kelola.php?ubah=<?php echo $result['No']; ?>" 
                        type="button" 
                        class="btn btn-success">

                    <i class="bi bi-pencil-square"></i>
                    </a>

                    <a href="proses.php?hapus=<?php echo $result['No']; ?>" 
                        type="button" 
                        class="btn btn-danger" 
                        onclick= "return confirm ('Apakah anda yakin ingin menghapus data ini ?')">
                    
                    <i class="bi bi-trash3"></i>
                    </a>
                    
                </td>

            </tr> 

                <?php

                    }
                    
                ?>

                </tbody>

            </table>

        </div>

    <!-- Button -->

                <a href="logout.php" 
                    type="button" 
                    class="btn btn-warning mt-4">
                
                <i class="bi bi-box-arrow-left"></i> 
                Logout               
                </a>
    </div>

<!--Akhir Judul-->


</body>
</html>