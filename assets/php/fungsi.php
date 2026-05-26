<?php

    include 'koneksi.php';


    function tambah_data($data, $files){

            $no = $data['no'];
            $nama_proyek = $data['nama_proyek'];

            $split = explode('.', $files['img']['name']);
            $ekstensi = $split[count($split)-1];
            $gambar =$data. '.' .$ekstensi;

            $link = $data['link'];

            $dir = "../image/";
            $tmpFile = $_FILES['img']['tmp_name'];

            move_uploaded_file($tmpFile, $dir.$gambar);

            $query = "INSERT INTO projects( no, nama_proyek, gambar, link) VALUES(null, '$nama_proyek', '$gambar', '$link')";
            $sql = mysqli_query($GLOBALS['conn'], $query);

            return true;
            
    }

        function ubah_data($data, $files){

            $no = $data['no'];
            $nama_proyek = $data['nama_proyek'];
            $link = $data['link'];

            $queryShow = "SELECT * FROM projects WHERE no = '$no';";
            $sqlShow = mysqli_query($GLOBALS['conn'], $queryShow);
            $result = mysqli_fetch_assoc($sqlShow);

        if($files['img']['name'] == ""){
            $foto = $result['Gambar'];
        }else{

            $split = explode('.', $files['img']['name']);
            $ekstensi = $split[count($split)-1];

            $foto = $result['no'].'.'.$ekstensi;
            unlink("../image/".$result['Gambar']);
            move_uploaded_file($files['img']['tmp_name'], '../image/' .$foto);
        }

            $query = "UPDATE projects SET no='$no', nama_proyek='$nama_proyek', Gambar='$foto', link='$link' WHERE no='$no' ;";
            $sqli = mysqli_query($GLOBALS['conn'], $query);

            return true;

        }

        function hapus_data($data){

            $no = $data['hapus'];

            $queryShow = "SELECT * FROM projects WHERE no = '$no';";
            $sqlShow = mysqli_query($GLOBALS['conn'], $queryShow);
            $result = mysqli_fetch_assoc($sqlShow);

            unlink("../image/".$result['Gambar']);

            $query = "DELETE FROM projects WHERE no = '$no';";
            $sql = mysqli_query($GLOBALS['conn'], $query);

            return true;

        }

?>