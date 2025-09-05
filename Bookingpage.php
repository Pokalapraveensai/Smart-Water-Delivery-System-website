<?php 
include 'app/connect.php';
if(isset($_POST['submit'])){

    $productname = $_POST['productname'];
    $required = $_POST['required'];
    $tot_amount= $_POST['tot_amount'];


    $sql = "INSERT INTO shoping1(productname,required,tot_amount) VALUES(?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss",$productname,$required,$tot_amount);

    $result = $stmt->execute();
        if($result){
            
             header(("location: Bookingpage.php"));

         }
}
    


?>




<html >
<head>
    
    <style>
    *{
        margin: 0;
        padding: 0;
    }

		section{

            width:100%;
    
            color:black;
    
            justify-content: center;
            flex-direction: column;
            height: 195vh;
            background: url('images/w5.jpg');
              background-size: cover;
          
        }
        #tot_amount1, #tot_amount2, #tot_amount3, #tot_amount4, #tot_amount5, #tot_amount6{
              font-size: 18px;
        }
		.button2{
            float: left;
            width: 29%;
            height: 300px;
            padding:3px;
            transform: translate(29%,29%);
             border: dashed rgb(235, 72, 8);
             outline:8px solid #f8fa79;
        }
    nav{
            background: #0082e6;
            height: 80px;
            width: 100%;
        }
        label.logo1{
                     color: white;
                     font-size: 35px;
                     line-height: 80px;
                     padding: 0 100px;
                     font-weight: bold;
        }
        nav ul{
            float: right;
            margin-right: 20px;
        }
        nav ul li{
             display: inline-block;
             line-height: 80px;
             margin: 0 5px;

        }
        nav ul li a{
            color: white;
            font-size: 17px;
            padding: 7px 13px;
            border-radius: 3px;
            text-transform: uppercase;
            text-decoration: none;
        }
        a.active2,a.hover{
            background: #1b9bff;
            transition: .5s;
        }
        
        a.active3,a.hover{
            background: #1b9bff;
            transition: .5s;
        }
        .rr{
         color: #20044d;
    
        }
        button{
            background-color: #0082e6;
            font-weight: bold;

            width: 118px;
         height: 40px;
         border: none;
         font-size: 15px;
         
         color: aliceblue;
         border-radius: 5px;
         text-decoration: none;
        }
        #submit1,#submit2,#submit3,#submit4,#submit5,#submit6{

            background-color: #0082e6;
            font-weight: bold;

            width: 115px;
         height: 40px;
         border: none;
         font-size: 15px;
         
         color: aliceblue;
         border-radius: 5px;
         text-decoration: white;
        }
		



    </style>
    <title>Document</title>
</head>
<body>
    <section>
    <nav>
        <label class="logo1"> RR WATERSUPPLY</label>
        <ul>
            <li><a class="active2" href="optionspage.html"> BACK</a></li>
            
        </ul>
     </nav>
     <center><h1><font size="8" ><u>BOOKING PAGE</u></font></h1></center>
     
     <div class="button2">
        <a href=""><img src="images/sh1.jpg" width="99%" height="55%"></a>
        <h1> 1L WATER BOTTLE</h1>
        <form name="frm_fruit" method="post" action="Bookingpage.php">
         <input type="hidden" name="productname" value="WATER BOTTLE">
         <label class="booking"><b>ENTER NUMBER</b></label>
         <select name="required" onchange="calculateAmount1(this.value)" required>
         <option value="0">0</option>
         <option value="1">1</option>
         <option value="5">5</option>
         <option value="10">10</option>
         </select>
         <h1><b><font color="red">COST=20/rupees/L</font></b></h1>
         
        
            <label><b><font size="3">TOTAL AMOUNT</font></b></label>
         <input  name="tot_amount" id="tot_amount1" type="text">
         <input  onclick="change1()" id="submit1" name="submit" type="submit" value="SELECT" >
         <script>
          function change1() 
{
    var elem = document.getElementById("submit1");
    if (elem.value=="SELECT") elem.value = "SELECTED";
    else elem.value = "SELECT";
}
        </script>    
        </form>     
    </div>


        <div class="button2">
        <a href=""><img src="images/sh2.jpg" width="95%" height="55%"></a>
        <h1>WATER CAN</h1>
                        
        <form name="frm_fruit" method="post" action="Bookingpage.php">
            <input type="hidden" name="productname" value="WATERCAN">
            <label class="booking"><b>ENTER NUMBER</b></label>
            <select name="required" onchange="calculateAmount2(this.value)" required>
                <option value="0">0</option>
            <option value="1">1</option>
            <option value="5">5</option>
            <option value="10">10</option>
            <option value="10">50</option>
            </select>
            <h1><b><font color="red">COST=80/rupees</font></b></h1>
                  
                   
                 <div class="rr">
                    <label><b><font size="3">TOTAL AMOUNT</font></b></label>
    <input  name="tot_amount" id="tot_amount2" type="text">
    <input  onclick="change2()" id="submit2" name="submit" type="submit" value="SELECT" >
  </div>   
  <script>
          function change2() 
{
    var elem = document.getElementById("submit2");
    if (elem.value=="SELECT") elem.value = "SELECTED";
    else elem.value = "SELECT";
}
        </script> 
        </form>
    </div>
        <div class="button2">
        <a href=""><img src="images/sh3.jpg" width="95%" height="55%"></a>
        <h1>WATER TANK</h1>
                  
        <form name="frm_fruit" method="post" action="Bookingpage.php">
            <input type="hidden" name="productname" value="WATERTANK">
            <label class="booking"><b>ENTER NUMBER</b></label>
            <select name="required" onchange="calculateAmount3(this.value)" required>
                <option value="0">0</option>
            <option value="1">1</option>
            <option value="5">5</option>
            <option value="10">10</option>
            </select>
            <h1><b><font color="red">COST=990/rupees</font></b></h1>
        
                   
                 <div class="rr">
                     <label><b><font size="3">TOTAL AMOUNT</font></b></label>
    <input  name="tot_amount" id="tot_amount3" type="text">
    <input  onclick="change3()" id="submit3" name="submit" type="submit" value="SELECT" >
  </div>   
  <script>
          function change3() 
{
    var elem = document.getElementById("submit3");
    if (elem.value=="SELECT") elem.value = "SELECTED";
    else elem.value = "SELECT";
}
        </script> 
        </form>
    </div>
        <div class="button2">
		<a href=""><img src="images/sh4.jpg" width="95%" height="55%"></a>
		<h1>WATER PACKET BAG</h1>
    
        <form name="frm_fruit" method="post" action="Bookingpage.php">
            <input type="hidden" name="productname" value="WATERPACKET">
            <label class="booking"><b>ENTER NUMBER</b></label>
            <select name="required" onchange="calculateAmount4(this.value)" required>
                <option value="0">0</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            </select>
            <h1><b><font color="red">COST=50/rupees/BAG</font></b></h1>
                 
                      
                 <div class="rr">
                    <label><b><font size="3">TOTAL AMOUNT</font></b></label>
                   <input  name="tot_amount" id="tot_amount4" type="text">
                   <input  onclick="change4()" id="submit4" name="submit" type="submit" value="SELECT" >
                </div>
                <script>
          function change4() 
{
    var elem = document.getElementById("submit4");
    if (elem.value=="SELECT") elem.value = "SELECTED";
    else elem.value = "SELECT";
}
        </script> 
        </form> 
    </div>
		<div class="button2">
		<a href=""><img src="images/sh5.jpg" width="95%" height="55%"></a>
		<h1>250ML WATER BOTTLE</h1>
    
        <form name="frm_fruit" method="post" action="Bookingpage.php">
            <input type="hidden" name="productname" value="250MLWATER BOTTLE">
            <label class="booking"><b>ENTER NUMBER</b></label>
            <select name="required" onchange="calculateAmount5(this.value)" required>
                <option value="0">0</option>
            <option value="1">1</option>
            <option value="5">5</option>
            <option value="10">10</option>
            </select>
            <h1><b><font color="red">COST=10/rupees/500ML</font></b></h1>
                 
               
              
                 <div class="rr">
                    <label><b><font size="3">TOTAL AMOUNT</font></b></label>
             <input  name="tot_amount" id="tot_amount5" type="text">
             <input  onclick="change5()" id="submit5" name="submit" type="submit" value="SELECT" >
                </div>
                <script>
          function change5() 
{
    var elem = document.getElementById("submit5");
    if (elem.value=="SELECT") elem.value = "SELECTED";
    else elem.value = "SELECT";
}
        </script> 
        </form>    
    </div>
		<div class="button2">
		<a href=""><img src="images/sh6.png" width="95%" height="55%"></a>
		<h1>WATER PURIFIERS</h1> 
     
        <form name="frm_fruit" method="post" action="Bookingpage.php">
            <input type="hidden" name="productname" value="WATER PURIFIERS">
            <label class="booking"><b>ENTER NUMBER</b></label>
            <select name="required" onchange="calculateAmount6(this.value)" required>
                <option value="0">0</option>
            <option value="1">1</option>
            <option value="5">5</option>
            <option value="10">10</option>
            </select>
            <h1><b><font color="red">COST=550/rupees</font></b></h1>
               
                   
                 <div class="rr">
                     <label><b><font size="3">TOTAL AMOUNT</font></b></label>
                    <input  name="tot_amount" id="tot_amount6" type="text">
                    <input  onclick="change6()" id="submit6" name="submit" type="submit" value="SELECT" >
                      
  </div>
  <script>
          function change6() 
{
    var elem = document.getElementById("submit6");
    if (elem.value=="SELECT") elem.value = "SELECTED";

}
        </script> 
        </form>  
        

    
    </div>
			
    <script>
        function calculateAmount1(val){
            var tot_price=val*20;
            var divobj= document.getElementById('tot_amount1');
            divobj.value= tot_price;
        }
        function calculateAmount2(val){
            var tot_price=val*80;
            var divobj= document.getElementById('tot_amount2');
            divobj.value= tot_price;
        }
        function calculateAmount3(val){
            var tot_price=val*990;
            var divobj= document.getElementById('tot_amount3');
            divobj.value= tot_price;
        }
        function calculateAmount4(val){
            var tot_price=val*50;
            var divobj= document.getElementById('tot_amount4');
            divobj.value= tot_price;
        }
        function calculateAmount5(val){
            var tot_price=val*10;
            var divobj= document.getElementById('tot_amount5');
            divobj.value= tot_price;
        }
        function calculateAmount6(val){
            var tot_price=val*550;
            var divobj= document.getElementById('tot_amount6');
            divobj.value= tot_price;
        }
     </script>
    <a href="order1.php"><button name="button" type="button" ><b>PLASEORDER</b></button></a>
     
    </section>
    
</body>
</html>