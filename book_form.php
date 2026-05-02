 <?php

     $connection=mysqli_connect('localhost','root','','book_db');

    if(isset($_POST['send'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        $adress=$_POST['adress'];
        $location=$_POST['location'];
        $guests=$_POST['guests'];
        $arrivals=$_POST['arrivals'];
        $leaving=$_POST['leaving'];

        $request="INSERT INTO book_form(`id`,`name`,`email`,`phone`,`adress`,`location`,`guests`,`arrivals`,`leaving`) 
                    VALUES('$name','$email','$phone','$adress','$location','$guests','$arrivals','$leaving')";
        
        mysqli_query($connection,$request);

        header('location:book.php');
        
    }
    else{
        echo 'something went wrong try again';
    }
?>

 
