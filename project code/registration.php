<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="rl.css">
    <?php
        session_start();

        $first_name=$last_name=$contact=$email=$password="";

        if($_SERVER['REQUEST_METHOD'] == "POST"){

            echo $_POST['first_name'],$_POST['last_name'];
            $first_name   = $_POST['first_name'];
            $last_name    = $_POST['last_name'];
            $contact = $_POST['contact'];
            $email = $_POST['email'];
            $password    = $_POST['password'];

            $_SESSION['first_name']   = $first_name;
            $_SESSION['last_name']    = $last_name;
            $_SESSION['contact'] = $contact;
            $_SESSION['email'] = $email;
            $_SESSION['password']   = $password;

            $i=0;
            foreach($_FILES['imgs']['name'] as $key=>$value)
            {
                move_uploaded_file($_FILES['imgs']['tmp_name'][$key],'imgs/'.$value);
                $stored='imgs/'.$value;
               $_SESSION['img'] = $value; 
            }
            echo $i;
        

            if(!($first_name == "" && $last_name=="" && $contact=="" && $email=="" && $password=="")){
                header('Location:http://localhost:3000/user_insert.php');
                exit();
            }
        }
        // print_r($_SESSION);

    ?>
    <script>
         function validateContact()
          {
                    let contact = document.getElementById("contact").value.trim();
                    if (contact === "") {
                        document.getElementById("contactErr").textContent = "Contact is required";
                        return false;
                    } else if (!/^[0-9]{10}$/.test(contact)) {
                        document.getElementById("contactErr").textContent = "Invalid contact number (10 digits)";
                        return false;
                    } else {
                        document.getElementById("contactErr").textContent = "";
                        return true;
                    }

            }

                   function validatemail(){
                let email = document.getElementById("email").value;

                if(email === ""){
                    document.getElementById("eemail").textContent = "E-mail is required";
                    return false;
                }
                else if(!/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/.test(email)){
                    document.getElementById("eemail").textContent = "Inappropiate email/E-mail does'nt exist";
                    return false;
                }
                else{
                    document.getElementById("eemail").textContent = "";
                    return true;
                }
            }
            
            function vpw(){
               var password = document.getElementById("password").value;

                if(password === ""){
                    document.getElementById("epw").textContent = "Paasword field required";
                    return false;
                }
               else{
                document.getElementById("epw").textContent = "";
                return true;
               }

               
            }

            function vcpw(){
                var cpw = document.getElementById("cpw").value;
                var password = document.getElementById("password").value;
 
                if(!(cpw === password)){
                    document.getElementById("ecpw").textContent = "Paasword doen't match";
                    return false;
                }
                else{                 
                       document.getElementById("ecpw").textContent = "";            
                       return true;       
                }
            }
//             function submitbtn(event) {
//     event.preventDefault();

//     let isContactValid = validateContact();
//     let isEmailValid = validatemail();
//     let isPasswordValid = vpw();
//     let isConfirmPasswordValid = vcpw();

//     console.log("Contact:", isContactValid);
//     console.log("Email:", isEmailValid);
//     console.log("Password:", isPasswordValid);
//     console.log("Confirm Password:", isConfirmPasswordValid);

//     if (isContactValid && isEmailValid && isPasswordValid && isConfirmPasswordValid) {
//        // window.location.href = "user_insert.php"; 
//     } else {
//         alert("Please correct the errors in the form.");
//     }
// }

    </script>

   
</head>
<body>

   <link href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<div class="container">
        <div class="row centered-form">
        <div class="col-xs-12 col-sm-8 col-md-4 col-sm-offset-2 col-md-offset-4">
        	<div class="panel panel-default">
        		<div class="panel-heading">
			    		<h3 class="panel-title">Register </h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" enctype="multipart/form-data">
			    			<div class="row">
			    				<div class="col-xs-6 col-sm-6 col-md-6">
			    					<div class="form-group">
			                <input type="text" name="first_name" id="first_name" class="form-control input-sm" placeholder="First Name" autofocus>
			    					</div>
			    				</div>
			    				<div class="col-xs-6 col-sm-6 col-md-6">
			    					<div class="form-group">
			    						<input type="text" name="last_name" id="last_name" class="form-control input-sm" placeholder="Last Name">
			    					</div>
			    				</div>
			    			</div>

			    			<div class="form-group">
			    				<input type="email" name="email" id="email" class="form-control input-sm" placeholder="Email Address" oninput="validatemail()"> <span id="eemail" class="err"></span>
			    			</div>

                            <div class="form-group">
			    				<input type="text" name="contact" id="contact" class="form-control input-sm" placeholder="Mobile Number" oninput="validateContact()"><span id="contactErr" class="err"></span>
			    			</div>

			    			<div class="row">
			    				<div class="col-xs-6 col-sm-6 col-md-6">
			    					<div class="form-group">
			    						<input type="password" name="password" id="password" class="form-control input-sm" placeholder="Password" oninput="vpw()"><span id="epw" class="err"></span>
			    					</div>
			    				</div>
			    				<div class="col-xs-6 col-sm-6 col-md-6">
			    					<div class="form-group">
			    						<input type="password" name="password_confirmation" id="password_confirmation" class="form-control input-sm" placeholder="Confirm Password" oninput="vcpw()"><span id="ecpw" class="err"></span>
			    					</div>
			    				</div>
                                <div class="col-xs-6 col-sm-6 col-md-6">
                                    <div class="form-group">
                                      <div style="font-weight: bold;font-size:15px;"> select profile picture </div><input type="file" name="imgs[]" id="img">
                                    </div>
                                </div>
			    			</div>
			    			
			    			<input type="submit" value="Register" class="btn btn-info btn-block">
			    		
			    		</form>
			    	</div>
	    		</div>
    		</div>
    	</div>
    </div>
</body>
</html> 

<style>
    h3{
        align-items: center;
        justify-content: center;
        display: flex;
    }
    body{
        display: flex;
        flex-direction: column;
        background-size: cover;
        background-image: url(imgs/reg1.png);
    }
    .err{
        color: red;
    }
</style>

