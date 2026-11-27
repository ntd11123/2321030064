<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=hello, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
       // code php viết ở đây
       // in ra màn hình 
       echo "Hello World <br>";
       
       // bien $
       $hoTen = "Thai Duong";
       $tuoi = 21;
       echo $hoTen . " " . $tuoi . " tuổi";

       // + - * / %
       $soThuNhat = 10;
       $soThuHai = 5;
       $ketQua = $soThuNhat - $soThuHai;
       echo $ketQua . "<br>";

       // += -= *= /= %=
       $soThuNhat %= $soThuHai;
       echo $soThuNhat . "<br>";

       $diem = 5;
       if( $diem < 4){
           echo "F";
       } 
       elseif( $diem >= 4 && $diem < 5 ){
           echo "D";
       }
       elseif( $diem >=5 && $diem < 7){
           echo "C";
       }
        elseif( $diem >= 7 && $diem < 8){
           echo "A";
       }
       else {
           echo "qua môn!";
       }

       // switch case
       $color = "red";
         switch($color){
              case "red":
                echo "<br>";
                echo "is red";
                break;
              case "blue":
                echo "<br>";
                echo "is blue";
                break;
              default:
                echo "<br>";
                echo "no color";
         }

         for ($i = 0; $i < 100 ; $i++){
            echo $i . "<br>";
         }
        // mảng

    ?>
</body>
</html>