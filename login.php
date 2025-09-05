<?php 
include 'app/connect.php';
 if(isset($_POST['submit'])){

     $username = $_POST['username'];
     $email = $_POST['email'];
     $password = $_POST['password'];
     $conformpassword = $_POST['conformpassword'];

     //$pass= password_hash($password, PASSWORD_DEFAULT);     
     $username_check = "SELECT * FROM pusers WHERE username = ?";
     $username_stmt = $conn->prepare($username_check);
     $username_stmt->bind_param("s",$username);
     $username_stmt->execute();

    $username_stmt->store_result();
    if($username_stmt->num_rows()>0){
        ?>
        <script> alert("user already registered!");</script>
        <?php

    }else{

    


         $sql = "INSERT INTO pusers(username,email,password,conformpassword	) VALUES(?,?,?,?)";

         $stmt = $conn->prepare($sql);
         $stmt->bind_param("ssss",$username,$email,$password,$conformpassword);

         $result = $stmt->execute();
             if($result){
                  header(("location: optionspage.html"));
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
            background: url('images/heee.jpg');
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
              
              
               transform: translate(0%,50%);
              border-bottom: 2px solid black;
              background: transparent;
              color: aliceblue;
        }
        #phone,#username,#email,#password,#conformpassword{
            color: black;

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
    <script type="text/javascript"  src="js/link.js" >
      

    </script>
  
    <title>Document</title>
    
</head>
<body>
    
    
        <fieldset>
            <legend ><b><h1><font color="blue">DETAILS</font></h1></b></legend>
        <form   onsubmit="return validate()"  method="post" action="login.php"  >
            <h1><u>LOG IN</u></h1>
          <input name="username" id="username" type="text" placeholder="USERNAME"  >
          
          <input name="email" id="email" type="email"  placeholder="EMAIL" required>
          <input name="password" id="password" type="password"  placeholder="PASSWORD" >
          <input name="conformpassword" id="conformpassword" type="password"  placeholder="CONFORM PASSWORD" >
         <button name="submit" type="submit">SUBMIT</button>
       
         <h2>BACK TO<a href="signin.php">signin</a></h2>
        </form>
    </fieldset>
   
    

 
</body>

</html>