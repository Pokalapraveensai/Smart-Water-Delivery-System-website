<?php 
include 'app/connect.php';
 if(isset($_POST['submit'])){

      $username = $_POST['username'];
      $password = $_POST['password'];
    
      $sql = "SELECT username, password FROM  pusers WHERE  username=?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("s",$username);
      $stmt->execute();

      $stmt->bind_result($db_username,$db_password);
      $stmt->fetch();
      if( $username==$db_username AND $password==$db_password){
            header(("location: optionspage.html"));
      }else{
         ?>
               <script> alert("incorrect username or password ");</script>
         <?php
      }
        
      
      
      


 }

?>


<html>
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
            background: url('images/aaa.jpg');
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
              color: bisque;
              
        }
        h2{
            color:brown;
        }
        #username,#password{
            color:white;
            padding: auto;

        }
        button{
              width: 350px;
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
     <script type="text/javascript"  src="js/link1.js" ></script>
  
    <title>Document</title>
    
</head>
<body>
    <section>
    <div>
        <fieldset>
            <legend ><b><h1><font color="blue">DETAILS</font></h1></b></legend>
        <form    onsubmit="return validate()"  method="post" action="signin.php" ><h1>
            <h1><u>SIGN IN</u></h1>
          <input name="username" id="username" type="text" placeholder="USERNAME"  >
          
        
          <input name="password" id="password" type="password"  placeholder="PASSWORD" >
          
          </h1>
         
         
            <button  name ="submit" type="submit" >SUBMIT</button>
         <h2>NEW TO PAGE?<a href="login.php">login</a></h2>
        </form>
    </fieldset>
   
      </div>
    </section>

 
</body>

</html>