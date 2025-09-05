<?php 
include 'app/connect.php';
 if(isset($_POST['submit'])){

     $username = $_POST['username'];
     $phoneno = $_POST['phoneno'];
     $address = $_POST['address'];


     $username_check = "SELECT * FROM pusers WHERE username = ?";
     $username_stmt = $conn->prepare($username_check);
     $username_stmt->bind_param("s",$username);
     $username_stmt->execute();

    $username_stmt->store_result();
    if($username_stmt->num_rows()!=1){
        ?>
        <script> alert("username is incorrect!");</script>
        <?php

    }else{
     
         $sql = "INSERT INTO porders(username,phoneno,address) VALUES(?,?,?)";

         $stmt = $conn->prepare($sql);
         $stmt->bind_param("sss",$username,$phoneno,$address);

         $result = $stmt->execute();
             if($result){
                  ?>
                  <script>   window.open("https://pay.google.com/about"); </script>
                  <?php
              }
            }
    }     
?>
<html >
<head>
    
    
    <style>
    

        *{
            margin: 0px;
            padding: 0px;
        }
        body{
            display:flex ;
            justify-content: center;
            flex-direction: column;
            height: 100vh;
            background: url('images/w8.jpg');
              background-size: cover;
        }
        form {
            margin-top: 50px;
            text-align: center;
        }
        fieldset{
            margin-left: 35%;
            margin-right: 35%;
            border-radius: 8px;
            border-color: rgb(35, 238, 245);
            border-width: 9px;
        }
    
        input{
              display: block;
              width: 350px;
              height: 40px;
              margin: 20px;
              border: none;
              outline: none;
              font-size: 18px;
              font-weight: bold;
              
               transform: translate(0%,50%);
              border-bottom: 2px solid black;
              background: transparent;
              color: white;
        }
        #phone,#username,#email,#password,#conformpassword{
            color: white;

        }
        button{
              width: 280px;
              height: 40px;
              font-size: 20px;
              background-color: blue;
              border: none;
              color: aliceblue;     
              margin-top: 20px;
        }
        form h1{
            margin-bottom: 30px;
        }
        ::placeholder{
            color: black;
            
        }
        .er button{
            color: aliceblue;
        }

    </style>
    <script type="text/javascript"  src="js/order.js" >
      

    </script>
  
    <title>Document</title>
    
</head>
<body>
    
    
        <fieldset>
            <legend ><b><h1><font color="white"><u>DETAILS</u></font></h1></b></legend>
        <form   onsubmit="return validate()"  method="post" action="order1.php"  >
            <h1><font color="white"><u>ORDER</u></font></h1>
          <input  name="username" id="username" type="text" placeholder="USERNAME"  > 
          <input name="phoneno" id="phoneno" type="number"  placeholder="PHONENO" >
          <input name="address" id="address" type="address"  placeholder="ADDRESS" >
         <button  name="submit" type="submit">PROCEED TO PAY</button>
       
         
        </form>
    </fieldset>
   
    

 
</body>

</html>