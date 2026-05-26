<!DOCTYPE html>

<?php

    include 'koneksi.php';
 
        $no =  '';
        $nama_proyek = ''; 
        $link = '';

    if(isset($_GET['ubah'])){
            $no = $_GET['ubah'];      

            $query = "SELECT * FROM projects WHERE No = '$no';";
            $sql = mysqli_query($conn, $query);

            $result = mysqli_fetch_assoc($sql);

            $no = $result['No'];
            $nama_proyek = $result['Nama_Proyek']; 
            $link = $result['Link'];

    }
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    
<!--Navbar-->

<nav class="navbar bg-body-tertiary mb-4">

    <div class="container-fluid">

        <a class="navbar-brand" href="#"> 
            WELCOME
        </a>

    </div>

</nav>

<!--Akhir Navbar-->



    <!-- Isi Field pada Tabe -->

        <div class="container">

            <form method="POST" action="proses.php" enctype="multipart/form-data">

            <input type="hidden" value="<?php echo $no; ?>" name="no">

    <!-- No -->   

                <div class="mb-3 row">

                    <label for="no" class="col-sm-2 col-form-label">No</label>

                    <div class="col-sm-10">

                        <input required type="no" 
                                name="no" class="form-control" 
                                id="no" 
                                placeholder="ex: 1" 
                                value = "<?php echo $no; ?>"
                        >
                    </div>

                </div>

    <!-- Nama -->

                <div class="mb-3 row">

                    <label for="name" class="col-sm-2 col-form-label">Nama Proyek</label>

                    <div class="col-sm-10">

                        <input required  type="text" 
                                name="nama_proyek"  
                                class="form-control" 
                                id="name" 
                                placeholder="nama proyek" 
                                value = "<?php echo $nama_proyek; ?>"
                        >

                    </div>

                </div>

    <!-- Gambar -->

                <div class="mb-3 row">

                    <label for="img" class="col-sm-2 col-form-label">Gambar</label>

                    <div class="col-sm-10">

                        <input 
                                <?php if(!isset($_GET['ubah'])) {echo "required";} ?>  
                                class="form-control" 
                                name="img" 
                                type="file" 
                                id="img" 
                                accept="image/*"
                        >

                    </div>

                </div>

    <!-- Link -->

                <div class="mb-3 row">

                        <label for="link" class="col-sm-2 col-form-label">Link</label>

                        <div class="col-sm-10">

                            <input required type="text" 
                                    name="link"  
                                    class="form-control" 
                                    id="link"
                                    placeholder="nama proyek" 
                                    value="<?php echo $link; ?>"
                            >

                        </div>

                </div>
    
    <!-- Aksi -->

                <div class="mb-3 row mt-5">

                    <div class="col">

                    <?php

                    if(isset($_GET['ubah'])){

                    ?>
                        
                        <button type="submit" 
                                name="aksi" 
                                value="edit"
                                class="btn btn-primary">
                                <i class="bi bi-envelope-plus"></i> 
                                Simpan Perubhan
                        </button>


                    <?php

                        }else{

                    ?>

                    <button  type="submit" 
                            name="aksi" 
                            value="add" 
                            class="btn btn-primary">
                            <i class="bi bi-envelope-plus"></i> 
                            Tambahkan
                </button>  

                    <?php

                        }

                    ?>


                        <a href="dashboard.php" 
                            type="button"
                            class="btn btn-danger">
                            <i class="bi bi-box-arrow-left"></i>
                            Batal
                        </a>

                        </div>    

                </div>

    </div>

            </form>

    </div>

</body>
</html>