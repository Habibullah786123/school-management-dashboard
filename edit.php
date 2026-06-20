<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM addmition WHERE id='$Id'");
 $row = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            background-color: white;

        }

        h2 {
            font-size: 21px;
            font-weight: 500;
            margin-top: 20px;
        }

        .container1 {
            padding: 0%;
            padding-bottom: 35px;
            height: auto;
            width: 60%;
            background-color: rgb(255, 255, 255);
            border-radius: 5px;
            box-shadow: 0 .15rem 1.75rem 0 rgba(98, 99, 109, 0.15);
            margin-bottom: 30px;
            border: 1px solid rgb(83, 135, 180);
        }

        .container2 {
            width: 50%;
            margin-top: 20px;
            height: 60px;
            color: white;
            background-color: rgb(51, 122, 183);
        }

        h1 {
            margin-top: 20px;
            padding: 0%;
            font-weight: bold;
        }

        input[type="submit"] {
            width: 150px;
            color: rgb(20, 19, 19);
            background-color: rgb(95, 230, 95);
            font-size: medium;
            border: none;
            font-weight: 700;
            border-radius: 10px;
            height: 30px;
            margin-top: 20px;
        }

        .row {
            display: flex;
            align-items: center;
        }

        .inp {
            width: 50%;
        }
        .inp-3{
            width: 33%;
        }
        .input-text {
            width: 85%;
            height: 35px;
        }

        .inp-1 {
            width: 80%;
        }

        :placeholder-shown {
            padding-left: 10px;
        }
        .row-1 {
            overflow-x: scroll;
    margin-left: 1%;
    padding-right: 30px ;
    display: flex;
    }

    table {
        border:1px solid;
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    th, td {
        font-weight: 700;
    font-style: inherit;
    color: black;
    border: 3px solid #393c9970;
    text-align: left;
    padding: 3px;
    background-color: #eef3f1;
    }

    th {
        background-color: #546ce3;
    color: beige;
    }

    tr:hover {
        background-color: #f5f5f5;
    }
    </style>
	<title></title>
</head>
<body>
    <center>
    <div class="container1">
                    <div>
                    <form method="post" action="update.php?Id=<?php echo $Id; ?>">
                            <div class="container2" style="border-bottom: 4px solid lightgray;">
                                <h1>Update </h1>
                            </div>
                            <div class="row">
                                <div class="inp">
                                    <h2 style="margin-left: 20px;">Name </h2>
                                    <input style="border-radius: 10px;  " name="Name" type="text" placeholder="Name" 
                                        class="input-text" value="<?php echo $row['Name']; ?>"><br>
                                </div>
                                <div class="inp">
                                    <h2>Cast </h2>
                                    <input style="border-radius: 10px; " name="cast" type="text" placeholder="Cast" 
                                        class="input-text" value="<?php echo $row['cast']; ?>"><br>
                                </div>
                            </div>
                            <div class="inp-2" style="width: 100%;">
                                <h2>Email </h2>
                                <input style="border-radius: 10px; " name="email" type="email" placeholder="Email" 
                                    class="input-text"value="<?php echo $row['email']; ?>"><br>
                            </div>
                            <div class="row">
                                <div class="inp">
                                    <h2>CNIC </h2>
                                    <input style="border-radius: 10px;  " name="CNIC" type="number" placeholder="CNIC" 
                                        class="input-text"value="<?php echo $row['cnic']; ?>"><br>
                                    </div>
                             <div class="inp">
                                <h2>Father Name </h2>
                                <input style="border-radius: 10px; " name="father" type="text" placeholder="Father Name"
                                     class="input-text"value="<?php echo $row['fathername']; ?>"><br>
                            </div>
                            </div>
                            <div class="inp-2" style="width: 100%;">
                                <h2>Mobile No </h2>
                                <input style="border-radius: 10px; " name="mobile_no" type="number" placeholder="Mobile No"
                                     class="input-text"value="<?php echo $row['mobilenum']; ?>"><br>
                            </div>
                            <div class="row">
                            <div class="inp-3">
                                <h2>Country </h2>
                                <input style="border-radius: 10px; " name="country" type="text" placeholder="Country" 
                                    class="input-text"value="<?php echo $row['country']; ?>"><br>
                            </div>
                            <div class="inp-3">
                                <h2>Provine/ State </h2>
                                <input style="border-radius: 10px; " name="province" type="text" placeholder="Provine/ State"
                                     class="input-text"value="<?php echo $row['provine']; ?>"><br>
                            </div>
                            <div class="inp-3">
                                <h2>City </h2>
                                <input style="border-radius: 10px; " name="city" type="text" placeholder="City" 
                                    class="input-text"value="<?php echo $row['city']; ?>"><br>
                            </div>
                        </div>
                        <div class="row">
                            <div class="inp">
                                <h2>Home/Postal Address </h2>
                                <input style="border-radius: 10px; " name="home_address" type="text"
                                    placeholder="Home Address/ Postal Address"  class="input-text"value="<?php echo $row['homeadd']; ?>"><br>
                            </div>
                            <div class="inp">
                                <h2>Parmanent Address </h2>
                                <input style="border-radius: 10px; " name="parmanent_address" type="text"
                                    placeholder="Parmanent Address"  class="input-text"value="<?php echo $row['padd']; ?>"><br>
                            </div>
                        </div>
                            <div class="inp-1">
                                <h2>Gender </h2>
                                <input style="border-radius: 10px; " name="gender" type="text" placeholder="Gender" 
                                    class="input-text"value="<?php echo $row['gander']; ?>"><br>
                            </div> 
                            <div class="button">
                                <input type="submit" name="submit">
                            </div>
                            <a href="index.php">Back</a>
        
                    </div>
        
                    </form>
                </div>
</center>
            </body>
</html>