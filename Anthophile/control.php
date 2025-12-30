<?php

include_once('model.php');  // Load model

class control extends model
{

    function __construct()
    {

        session_start();
        parent::__construct();

        if (!isset($_SERVER['PATH_INFO'])) {
            $url = "/";
        } else {
            $url = $_SERVER['PATH_INFO'];
        }

        switch ($url) {

            case '/':
            case '/index':
                $cate_arr = $this->select('categories');
                $mng_fertilizer = $this->select('fertilizers');
                $mng_gifts = $this->select('gifts');
                $mng_planters = $this->select('planters');
                $mng_plants = $this->select('plants');
                $mng_seeds = $this->select('seeds');
                 $mng_offers = $this->select('offers');
                 $mng_assor = $this->select('accessories');
                include_once('index.php');
                break;

            case '/accessories':




                include_once('accessories.php');
                break;

            case '/cart':

                
                include_once('cart.php');
                break;

            case'/favourite':
                include_once('favourite.php');
                break;

            case '/contact':

                if (isset($_POST['submit'])) {

                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $subject = $_POST['subject'];
                    $message = $_POST['message'];

                    $arr = array(
                        "name" => $name,
                        "email" => $email,
                        "subject" => $subject,
                        "message" => $message
                    );

                    $run = $this->insert('contact_queries', $arr);

                    if ($run) {
                        echo "Contact Submitted Success";
                    } else {
                        echo "Not Success";
                    }
                }

                include_once('contact.php');
                break;



            case '/fertilizers':
                include_once('fertilizers.php');
                break;

            case '/gardening':
                include_once('gardening.php');
                break;

            case '/seeds':
                include_once('seeds.php');
                break;

            case '/gifts':
                include_once('gifts.php');
                break;

            case '/offer':
                include_once('offer.php');
                break;

            case '/planters':
                include_once('planters.php');
                break;

            case '/plants':
            $mng_plants = $this->select('plants');
	if(isset($_REQUEST['submit']))
				{
					$cate_id=$_REQUEST['cate_id'];
					$where=array('cate_id'=>$cate_id);
					$res=$this->select_where('products',$where);
					while($fetch=$res->fetch_object())           // fetch all data which query generate
					{
						$prod_arr[]=$fetch;
					}
				}
				else
				{
					$prod_arr=$this->select('products');
				}
                include_once('plants.php');
                break;


            /* ---------------- LOGIN ------------------ */


            case '/login':

                if (isset($_POST['submit'])) {
                    $email = $_POST['email'];
                    $password = $_POST['password']; // same as DB

                    $where = array(
                        "email" => $email,
                        "password" => $password
                    );

                    $run = $this->select_where('customers', $where);

                    if ($run && $run->num_rows == 1) {
                        $fetch = $run->fetch_object();

                        $_SESSION['full_name'] = $fetch->full_name;
                        $_SESSION['customer_id'] = $fetch->customer_id;

                        echo "<script>
        alert('Login Success');
        window.location='index';
        </script>";
                    } else {
                        echo "<script>alert('Login Failed');</script>";
                    }
                }



                include_once('login.php');


                break;

            case '/cust_logout':
                unset($_SESSION['full_name']);
                unset($_SESSION['Customer_id']);
                echo "<script>
					alert('Logout Success');
					window.location='index';
					</script>";
                break;


            case '/profile':
                $where = array('full_name' => $_SESSION['full_name']);
                $res = $this->select_where('customers', $where);
                $fetch = $res->fetch_object();
                include_once('profile.php');
                break;




            case '/edit_profile':

                if (isset($_REQUEST['edit_cust'])) {
                    $customer_id = $_REQUEST['edit_cust'];

                    $where = array('customer_id' => $customer_id);
                    $res = $this->select_where('customers', $where);

                    $fetch = $res->fetch_object();

                    if (isset($_REQUEST['save'])) {
                        $customer_id = $_REQUEST['edit_cust'];

                        $arr = array(
                            "full_name" => $_REQUEST['full_name'],
                            "email" => $_REQUEST['email'],
                            "phone" => $_REQUEST['phone'],
                            "address" => $_REQUEST['address']
                        );

                        $where = array("customer_id" => $customer_id);

                        $res = $this->update('customers', $arr, $where);

                        if ($res) {
                            echo "<script>
                alert('Profile Updated Successfully');
                window.location='profile';
            </script>";
                        }
                    }

                    include_once('edit_profile.php');
                    break;




                }


                include_once('edit_profile.php');
                break;


	case '/Add':
        
         

            /* ---------------- REGISTER ------------------ */
  case '/register':

    if(isset($_SESSION['Customer_id']))
 {

    echo "<script>
        window.location='index';
    </script>";
 }
 else{

 
    if (isset($_REQUEST['submit'])) {

        $full_name = $_REQUEST['full_name'];
        $email     = $_REQUEST['email'];
        $phone     = $_REQUEST['phone'];
        $password  = $_REQUEST['password'];
        $address   = $_REQUEST['address'];

        $arr = array(
            "full_name" => $full_name,
            "email" => $email,
            "phone" => $phone,
            "password" => $password,
            "address" => $address
        );

        $run = $this->insert('customers', $arr);

        if ($run) {
            echo "<script>
                alert('Register Successfully');
                window.location='index';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Register Failed');
            </script>";
        }
    }
 }
    include_once("register.php");
    break;

  
        

                
}
} 

} 
// end class



$obj = new control();

?>